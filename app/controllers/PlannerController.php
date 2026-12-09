<?php
/** CONTROLLER Planner: papan jadwal 7 hari + pindah jadwal dengan drag and drop. */
class PlannerController extends Controller
{
    public function index(): void
    {
        $start = $this->query('start');
        if (!$this->validDate($start)) {
            $start = date('Y-m-d');
        }
        $end = date('Y-m-d', strtotime($start . ' +6 days'));

        $byDay = [];
        foreach (Content::range(Auth::id(), $start, $end) as $c) {
            $byDay[substr($c['scheduled_at'], 0, 10)][] = $c;
        }
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $d = date('Y-m-d', strtotime("$start +$i days"));
            $days[] = ['date' => $d, 'items' => $byDay[$d] ?? []];
        }

        $this->view('planner/index', [
            'title'  => 'Planner 7 Hari',
            'active' => 'planner',
            'days'   => $days,
            'start'  => $start,
            'end'    => $end,
            'prev'   => date('Y-m-d', strtotime($start . ' -7 days')),
            'next'   => date('Y-m-d', strtotime($start . ' +7 days')),
            'isToday' => $start === date('Y-m-d'),
            'scripts' => ['planner.js'],
        ]);
    }

    /** Dipanggil JavaScript saat kartu konten diseret ke hari lain. Jam tayang tetap. */
    public function move(): void
    {
        $id   = (int) $this->post('id');
        $date = $this->post('date');
        $c    = $this->validDate($date) ? Content::find(Auth::id(), $id) : null;
        if (!$c) {
            $this->json(['ok' => false, 'message' => 'Konten atau tanggal tidak valid.'], 422);
        }
        $time = substr($c['scheduled_at'], 11, 8);
        Content::setSchedule(Auth::id(), $id, $date . ' ' . $time);
        $this->json(['ok' => true, 'date' => $date]);
    }

    private function validDate(string $s): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $s);
        return $d !== false && $d->format('Y-m-d') === $s;
    }
}
