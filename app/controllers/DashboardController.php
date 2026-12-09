<?php
/** CONTROLLER Dashboard: ringkasan, kalender 7 hari, grafik. */
class DashboardController extends Controller
{
    public function index(): void
    {
        $uid     = Auth::id();
        $stats   = Content::stats($uid);
        $monthly = Content::monthly($uid);
        $today   = date('Y-m-d');

        // 7 hari ke depan (hari ini + 6)
        $byDay = [];
        foreach (Content::range($uid, $today, date('Y-m-d', strtotime('+6 days'))) as $c) {
            $byDay[substr($c['scheduled_at'], 0, 10)][] = $c;
        }
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $d = date('Y-m-d', strtotime("+$i days"));
            $days[] = ['date' => $d, 'items' => $byDay[$d] ?? []];
        }

        $platforms = Content::byPlatform($uid);

        $this->view('dashboard/index', [
            'title'     => 'Dashboard',
            'active'    => 'dashboard',
            'stats'     => $stats,
            'monthly'   => $monthly,
            'days'      => $days,
            'upcoming'  => Content::upcoming($uid, 5),
            'counts'    => Content::statusCounts($uid),
            'platforms' => $platforms,
            'topPlatforms' => array_slice(array_column($platforms, 'platform'), 0, 4),
            'statuses'  => Config::get('lists.statuses'),
        ]);
    }
}
