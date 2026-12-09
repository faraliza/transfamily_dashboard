<?php
/** FUNGSI BANTU yang dipakai di view dan controller. */

/** Escape teks sebelum ditampilkan di HTML (mencegah XSS). Pakai e() untuk semua data pengguna. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string
{
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
}

/** url('contents/edit', ['id' => 3]) -> /.../index.php?r=contents%2Fedit&id=3 */
function url(string $route = 'dashboard', array $params = []): string
{
    return base_url() . '/index.php?' . http_build_query(array_merge(['r' => $route], $params));
}

function asset(string $path): string
{
    return base_url() . '/assets/' . ltrim($path, '/');
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

/** Data form yang dikirim sebelumnya (dipakai saat validasi gagal agar isian tidak hilang). */
function old(string $key, $default = '')
{
    static $data = null;
    if ($data === null) {
        $data = Session::flash('old') ?? [];
    }
    return array_key_exists($key, $data) ? $data[$key] : $default;
}

function fmt($n): string
{
    return number_format((float) $n, 0, ',', '.');
}

function rupiah($n): string
{
    return 'Rp ' . fmt($n);
}

const DAY_NAMES   = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const DAY_SHORT   = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
const MONTH_NAMES = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

function day_name(string $ymd): string
{
    return DAY_NAMES[(int) date('w', strtotime($ymd))];
}

function day_short(string $ymd): string
{
    return DAY_SHORT[(int) date('w', strtotime($ymd))];
}

function month_name(string $ymd): string
{
    return MONTH_NAMES[(int) date('n', strtotime($ymd)) - 1];
}

function month_short(string $ymd): string
{
    return substr(month_name($ymd), 0, 3);
}

/** 2026-12-04 -> 04/12/2026 */
function dmy(?string $date): string
{
    return $date ? date('d/m/Y', strtotime($date)) : '-';
}

function greeting(): string
{
    $h = (int) date('G');
    $g = $h < 11 ? 'pagi' : ($h < 15 ? 'siang' : ($h < 18 ? 'sore' : 'malam'));
    return 'Selamat ' . $g;
}

function status_class(string $status): string
{
    return 'st-' . ($status === 'Siap Tayang' ? 'Siap' : $status);
}

function engagement(array $c): string
{
    $views = (int) $c['views'];
    if ($views <= 0) {
        return '-';
    }
    $sum = (int) $c['likes'] + (int) $c['comments'] + (int) $c['shares'] + (int) $c['saves'];
    return number_format($sum / $views * 100, 1, '.', '') . '%';
}

function platform_icon(string $platform): string
{
    $map = ['Instagram' => 'camera', 'TikTok' => 'music', 'Facebook' => 'thumb', 'WhatsApp Status' => 'chat', 'YouTube' => 'play', 'Website/Blog' => 'globe', 'Google Business Profile' => 'pin'];
    return $map[$platform] ?? 'film';
}

/** Ikon garis SVG (tanpa emoji). Contoh: <?= icon('plus', 18) ?> */
function icon(string $name, int $size = 18): string
{
    static $paths = [
        'film'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 5v14M17 5v14M3 9h4M3 15h4M17 9h4M17 15h4"/>',
        'check'    => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.5"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'eye'      => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'eyeoff'   => '<path d="M3 3l18 18M10.6 6.1A10 10 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.7A17 17 0 0 0 2 12s3.6 7 10 7c1.6 0 3-.4 4.3-1M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
        'heart'    => '<path d="M12 20s-7-4.4-9-9.2C1.8 7.6 3.8 4.5 7 4.5c2 0 3.5 1 5 3 1.5-2 3-3 5-3 3.2 0 5.2 3.1 4 6.3-2 4.8-9 9.2-9 9.2z"/>',
        'coin'     => '<circle cx="12" cy="12" r="9"/><path d="M14.5 9.2c-.5-.8-1.5-1.2-2.5-1.2-1.5 0-2.5.8-2.5 2s1 1.6 2.5 2 2.5.8 2.5 2-1 2-2.5 2c-1 0-2-.4-2.5-1.2M12 6v2M12 16v2"/>',
        'camera'   => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8"/>',
        'music'    => '<path d="M9 18V5l11-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="17" cy="16" r="3"/>',
        'thumb'    => '<path d="M7 11v9H4v-9h3zM7 11l4-7c1.5 0 2.5 1 2.2 2.5L12.5 9H19a2 2 0 0 1 2 2.3l-1.2 6.5A2 2 0 0 1 17.8 20H7"/>',
        'chat'     => '<path d="M4 5h16v11H9l-5 4V5z"/>',
        'play'     => '<circle cx="12" cy="12" r="9"/><path d="M10 8.5v7l6-3.5-6-3.5z"/>',
        'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
        'pin'      => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'bulb'     => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 11c.7.6 1 1.3 1 2h5c0-.7.3-1.4 1-2A6 6 0 0 0 12 3z"/>',
        'grid'     => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'list'     => '<path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
        'copy'     => '<rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/>',
        'edit'     => '<path d="M4 20h4L19 9l-4-4L4 16v4zM13.5 6.5l4 4"/>',
        'trash'    => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        'logout'   => '<path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M16 8l4 4-4 4M20 12H9"/>',
        'flame'    => '<path d="M12 21c4 0 6-2.5 6-6 0-3-2-5-3-8-2 1-3 3-3 5-1-1-2-2-2-4-3 2-4 5-4 7 0 3.5 2 6 6 6z"/>',
        'link'     => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
        'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="i" style="width:' . $size . 'px;height:' . $size . 'px" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

/**
 * Membersihkan HTML caption dari rich text editor: hanya tag aman yang diizinkan,
 * semua atribut dibuang (mencegah script berbahaya).
 */
function safe_html(?string $html): string
{
    $html = (string) $html;
    $html = strip_tags($html, '<b><strong><i><em><u><s><br><p><div><ul><ol><li>');
    $html = preg_replace('/<br\b[^>]*>/i', '<br>', $html);
    $html = preg_replace('/<(\/?)(b|strong|i|em|u|s|p|div|ul|ol|li)\b[^>]*>/i', '<$1$2>', $html);
    return mb_substr($html, 0, 8000);
}

/** Caption HTML -> teks biasa (untuk tombol "Salin caption" dan ringkasan). */
function caption_text(?string $html): string
{
    $t = preg_replace('/<\s*br\s*\/?>/i', "\n", (string) $html);
    $t = preg_replace('/<\/(p|div|li)>/i', "\n", $t);
    $t = preg_replace('/<li[^>]*>/i', '- ', $t);
    $t = html_entity_decode(strip_tags($t), ENT_QUOTES, 'UTF-8');
    $t = preg_replace("/\n{3,}/", "\n\n", $t);
    return trim($t);
}

function excerpt(?string $html, int $len = 90): string
{
    $t = preg_replace('/\s+/', ' ', caption_text($html));
    return mb_strlen($t) > $len ? mb_substr($t, 0, $len - 1) . '…' : $t;
}

/** "#Kue Natal, brownies" -> "#kuenatal #brownies" (huruf kecil, tanpa simbol, maksimal 30). */
function normalize_hashtags(string $raw): string
{
    $out = [];
    foreach (preg_split('/[\s,]+/u', $raw, -1, PREG_SPLIT_NO_EMPTY) as $part) {
        $tag = preg_replace('/[^\p{L}\p{N}_]/u', '', ltrim($part, '#'));
        if ($tag !== '') {
            $out['#' . mb_strtolower($tag)] = true;
        }
        if (count($out) >= 30) {
            break;
        }
    }
    return implode(' ', array_keys($out));
}

/** Garis tren mini (SVG) untuk kartu angka. Nilai 0 diabaikan. */
function spark(array $series): string
{
    $v = array_values(array_filter(array_map('floatval', $series), fn($x) => $x > 0));
    if (count($v) < 2) {
        return '';
    }
    $w = 100; $h = 34; $max = max($v); $min = min($v); $span = ($max - $min) ?: 1;
    $pts = [];
    foreach ($v as $i => $val) {
        $x = $i * $w / (count($v) - 1);
        $y = $h - 5 - ($val - $min) / $span * ($h - 12);
        $pts[] = round($x, 1) . ',' . round($y, 1);
    }
    return '<svg class="spark" viewBox="0 0 ' . $w . ' ' . $h . '" preserveAspectRatio="none" aria-hidden="true"><polyline points="' . implode(' ', $pts) . '" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg>';
}

/** Lencana persen perubahan dibanding bulan sebelumnya (hanya bulan yang berisi data). */
function change_badge(array $series): string
{
    $v = array_values(array_filter(array_map('floatval', $series), fn($x) => $x > 0));
    $n = count($v);
    if ($n < 2) {
        return '';
    }
    $p = (int) round(($v[$n - 1] - $v[$n - 2]) / $v[$n - 2] * 100);
    return '<span class="badge ' . ($p >= 0 ? 'up' : 'down') . '" title="Dibanding bulan sebelumnya">' . ($p >= 0 ? '+' : '') . $p . '%</span>';
}
