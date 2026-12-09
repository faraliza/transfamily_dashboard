<?php
/** CONTROLLER Content: daftar, tambah, ubah, hapus, dan detail konten (caption + hashtag). */
class ContentController extends Controller
{
    public function index(): void
    {
        $filters = ['q' => $this->query('q'), 'platform' => $this->query('platform'), 'status' => $this->query('status')];
        $this->view('contents/index', [
            'title'   => 'Daftar Konten',
            'active'  => 'contents',
            'items'   => Content::search(Auth::id(), $filters),
            'filters' => $filters,
            'bestId'  => Content::bestId(Auth::id()),
            'lists'   => Config::get('lists'),
        ]);
    }

    public function create(): void
    {
        $date = $this->query('date');
        $d = DateTime::createFromFormat('Y-m-d', $date);
        $this->form(null, ($d !== false && $d->format('Y-m-d') === $date) ? $date : date('Y-m-d'));
    }

    public function edit(): void
    {
        $this->form($this->findOrFail((int) $this->query('id')));
    }

    public function show(): void
    {
        $c = $this->findOrFail((int) $this->query('id'));
        $this->view('contents/show', [
            'title'    => $c['title'],
            'active'   => 'contents',
            'c'        => $c,
            'statuses' => Config::get('lists.statuses'),
        ]);
    }

    public function store(): void
    {
        [$data, $errors] = $this->collect();
        if ($errors) {
            Session::flash('error', implode(' ', $errors));
            Session::flash('old', $_POST);
            $this->redirect('contents/create');
        }
        $id = Content::create(Auth::id(), $data);
        Session::flash('success', 'Konten berhasil ditambahkan.');
        $this->redirect('contents/show', ['id' => $id]);
    }

    public function update(): void
    {
        $id = (int) $this->post('id');
        $this->findOrFail($id);
        [$data, $errors] = $this->collect();
        if ($errors) {
            Session::flash('error', implode(' ', $errors));
            Session::flash('old', $_POST);
            $this->redirect('contents/edit', ['id' => $id]);
        }
        Content::update(Auth::id(), $id, $data);
        Session::flash('success', 'Perubahan konten disimpan.');
        $this->redirect('contents/show', ['id' => $id]);
    }

    public function delete(): void
    {
        $id = (int) $this->post('id');
        $this->findOrFail($id);
        Content::delete(Auth::id(), $id);
        Session::flash('success', 'Konten dihapus.');
        $this->redirect('contents');
    }

    /** Ubah status cepat (dipanggil JavaScript, balasan JSON). */
    public function status(): void
    {
        $id = (int) $this->post('id');
        $status = $this->post('status');
        if (!in_array($status, Config::get('lists.statuses'), true) || !Content::find(Auth::id(), $id)) {
            $this->json(['ok' => false, 'message' => 'Status atau konten tidak valid.'], 422);
        }
        Content::setStatus(Auth::id(), $id, $status);
        $this->json(['ok' => true, 'status' => $status]);
    }

    // ---------------------------------------------------------------- helper

    private function form(?array $content, ?string $defaultDate = null): void
    {
        $this->view('contents/form', [
            'title'       => $content ? 'Edit Konten' : 'Tambah Konten',
            'active'      => $content ? 'contents' : 'create',
            'content'     => $content,
            'defaultDate' => $defaultDate ?? date('Y-m-d'),
            'lists'       => Config::get('lists'),
            'suggestions' => Config::get('hashtag_suggestions'),
            'scripts'     => ['editor.js', 'hashtags.js'],
        ]);
    }

    private function findOrFail(int $id): array
    {
        $c = $id > 0 ? Content::find(Auth::id(), $id) : null;
        if (!$c) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Konten tidak ditemukan', 'active' => 'contents']);
            exit;
        }
        return $c;
    }

    /** Membaca dan memvalidasi isi form. Mengembalikan [data, daftarError]. */
    private function collect(): array
    {
        $lists  = Config::get('lists');
        $errors = [];

        $title = $this->post('title');
        if ($title === '') {
            $errors[] = 'Judul wajib diisi.';
        } elseif (mb_strlen($title) > 140) {
            $errors[] = 'Judul maksimal 140 karakter.';
        }

        $platform = $this->post('platform');
        $pillar   = $this->post('pillar');
        $status   = $this->post('status');
        if (!in_array($platform, $lists['platforms'], true)) { $errors[] = 'Platform tidak valid.'; }
        if (!in_array($pillar, $lists['pillars'], true))     { $errors[] = 'Pilar konten tidak valid.'; }
        if (!in_array($status, $lists['statuses'], true))    { $errors[] = 'Status tidak valid.'; }

        $date = $this->post('scheduled_date');
        $time = $this->post('scheduled_time', '09:00');
        $dt   = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $time);
        $dtErrors = DateTime::getLastErrors();
        if ($dt === false || ($dtErrors !== false && ($dtErrors['warning_count'] > 0 || $dtErrors['error_count'] > 0))) {
            $errors[] = 'Tanggal atau jam tayang tidak valid.';
        }

        $url = $this->post('video_url');
        if ($url !== '' && (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url))) {
            $errors[] = 'Link video harus diawali http:// atau https://';
        }

        $data = [
            'title'        => $title,
            'platform'     => $platform,
            'pillar'       => $pillar,
            'status'       => $status,
            'scheduled_at' => $dt !== false ? $dt->format('Y-m-d H:i:00') : null,
            'video_url'    => $url !== '' ? $url : null,
            'caption'      => safe_html(isset($_POST['caption']) && is_string($_POST['caption']) ? $_POST['caption'] : ''),
            'hashtags'     => normalize_hashtags($this->post('hashtags')),
        ];
        foreach (['views', 'likes', 'comments', 'shares', 'saves', 'leads', 'revenue'] as $f) {
            $data[$f] = (int) preg_replace('/\D/', '', $this->post($f, '0'));
        }
        return [$data, $errors];
    }
}
