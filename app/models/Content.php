<?php
/** MODEL Content: semua query ke tabel contents. Semua data dibatasi per user_id. */
class Content extends Model
{
    /** Kolom yang boleh diisi dari form. */
    private const FIELDS = ['title', 'platform', 'pillar', 'status', 'scheduled_at', 'video_url', 'caption', 'hashtags',
                            'views', 'likes', 'comments', 'shares', 'saves', 'leads', 'revenue'];

    public static function search(int $uid, array $f = []): array
    {
        $sql = 'SELECT * FROM contents WHERE user_id = :uid';
        $p = [':uid' => $uid];
        if (!empty($f['q'])) {
            $sql .= ' AND title LIKE :q';
            $p[':q'] = '%' . $f['q'] . '%';
        }
        if (!empty($f['platform'])) {
            $sql .= ' AND platform = :pl';
            $p[':pl'] = $f['platform'];
        }
        if (!empty($f['status'])) {
            $sql .= ' AND status = :st';
            $p[':st'] = $f['status'];
        }
        $sql .= ' ORDER BY scheduled_at DESC';
        $st = self::db()->prepare($sql);
        $st->execute($p);
        return $st->fetchAll();
    }

    public static function find(int $uid, int $id): ?array
    {
        $st = self::db()->prepare('SELECT * FROM contents WHERE id = :id AND user_id = :uid LIMIT 1');
        $st->execute([':id' => $id, ':uid' => $uid]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(int $uid, array $d): int
    {
        $cols = implode(', ', self::FIELDS);
        $marks = implode(', ', array_map(fn($f) => ':' . $f, self::FIELDS));
        $st = self::db()->prepare("INSERT INTO contents (user_id, $cols) VALUES (:uid, $marks)");
        $st->execute(self::bind($d) + [':uid' => $uid]);
        return (int) self::db()->lastInsertId();
    }

    public static function update(int $uid, int $id, array $d): void
    {
        $set = implode(', ', array_map(fn($f) => "$f = :$f", self::FIELDS));
        $st = self::db()->prepare("UPDATE contents SET $set WHERE id = :id AND user_id = :uid");
        $st->execute(self::bind($d) + [':id' => $id, ':uid' => $uid]);
    }

    public static function delete(int $uid, int $id): void
    {
        $st = self::db()->prepare('DELETE FROM contents WHERE id = :id AND user_id = :uid');
        $st->execute([':id' => $id, ':uid' => $uid]);
    }

    public static function setStatus(int $uid, int $id, string $status): void
    {
        $st = self::db()->prepare('UPDATE contents SET status = :s WHERE id = :id AND user_id = :uid');
        $st->execute([':s' => $status, ':id' => $id, ':uid' => $uid]);
    }

    public static function setSchedule(int $uid, int $id, string $datetime): void
    {
        $st = self::db()->prepare('UPDATE contents SET scheduled_at = :d WHERE id = :id AND user_id = :uid');
        $st->execute([':d' => $datetime, ':id' => $id, ':uid' => $uid]);
    }

    /** Konten yang dijadwalkan dari tanggal $from sampai $to (format Y-m-d, inklusif), urut jam. */
    public static function range(int $uid, string $from, string $to): array
    {
        $st = self::db()->prepare('SELECT * FROM contents WHERE user_id = :uid AND scheduled_at >= :f AND scheduled_at < DATE_ADD(:t, INTERVAL 1 DAY) ORDER BY scheduled_at ASC');
        $st->execute([':uid' => $uid, ':f' => $from . ' 00:00:00', ':t' => $to . ' 00:00:00']);
        return $st->fetchAll();
    }

    /** Konten belum tayang yang dijadwalkan mulai hari ini. */
    public static function upcoming(int $uid, int $limit = 5): array
    {
        $limit = max(1, (int) $limit);
        $st = self::db()->prepare("SELECT * FROM contents WHERE user_id = :uid AND status <> 'Published' AND scheduled_at >= CURDATE() ORDER BY scheduled_at ASC LIMIT $limit");
        $st->execute([':uid' => $uid]);
        return $st->fetchAll();
    }

    public static function stats(int $uid): array
    {
        $st = self::db()->prepare("SELECT COUNT(*) AS total,
            COALESCE(SUM(status = 'Published'), 0) AS published,
            COALESCE(SUM(status = 'Siap Tayang'), 0) AS ready,
            COALESCE(SUM(status IN ('Ide','Brief')), 0) AS ideas,
            COALESCE(SUM(views), 0) AS views, COALESCE(SUM(likes), 0) AS likes, COALESCE(SUM(comments), 0) AS comments,
            COALESCE(SUM(shares), 0) AS shares, COALESCE(SUM(saves), 0) AS saves,
            COALESCE(SUM(leads), 0) AS leads, COALESCE(SUM(revenue), 0) AS revenue
            FROM contents WHERE user_id = :uid");
        $st->execute([':uid' => $uid]);
        $r = array_map('intval', $st->fetch());
        $r['pct'] = $r['total'] > 0 ? (int) round($r['published'] / $r['total'] * 100) : 0;
        $inter = $r['likes'] + $r['comments'] + $r['shares'] + $r['saves'];
        $r['eng'] = $r['views'] > 0 ? number_format($inter / $r['views'] * 100, 1, '.', '') . '%' : '-';
        return $r;
    }

    /** Ringkasan 6 bulan terakhir (urut dari lama ke baru). */
    public static function monthly(int $uid): array
    {
        $st = self::db()->prepare("SELECT DATE_FORMAT(scheduled_at, '%Y-%m') AS ym, COUNT(*) AS planned,
            SUM(status = 'Published') AS published, SUM(views) AS views, SUM(revenue) AS revenue
            FROM contents WHERE user_id = :uid GROUP BY ym ORDER BY ym DESC LIMIT 6");
        $st->execute([':uid' => $uid]);
        $rows = array_reverse($st->fetchAll());
        foreach ($rows as &$r) {
            $r = ['ym' => $r['ym'], 'planned' => (int) $r['planned'], 'published' => (int) $r['published'], 'views' => (int) $r['views'], 'revenue' => (int) $r['revenue']];
        }
        return $rows;
    }

    public static function byPlatform(int $uid): array
    {
        $st = self::db()->prepare('SELECT platform, COUNT(*) AS n, COALESCE(SUM(views), 0) AS views FROM contents WHERE user_id = :uid GROUP BY platform ORDER BY views DESC, n DESC');
        $st->execute([':uid' => $uid]);
        return $st->fetchAll();
    }

    /** @return array<string,int> status => jumlah */
    public static function statusCounts(int $uid): array
    {
        $st = self::db()->prepare('SELECT status, COUNT(*) AS n FROM contents WHERE user_id = :uid GROUP BY status');
        $st->execute([':uid' => $uid]);
        $out = [];
        foreach ($st->fetchAll() as $r) {
            $out[$r['status']] = (int) $r['n'];
        }
        return $out;
    }

    public static function bestId(int $uid): int
    {
        $st = self::db()->prepare('SELECT id FROM contents WHERE user_id = :uid AND views > 0 ORDER BY views DESC LIMIT 1');
        $st->execute([':uid' => $uid]);
        return (int) ($st->fetchColumn() ?: 0);
    }

    private static function bind(array $d): array
    {
        $out = [];
        foreach (self::FIELDS as $f) {
            $out[':' . $f] = $d[$f] ?? null;
        }
        return $out;
    }
}
