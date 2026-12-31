<?php
/**
 * Daily progress summary and 7-day bar chart.
 */
function progress(int $uid): void {
    // Collect the last 7 days (today is last)
    $days = [];
    for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i day"));
        $days[$d] = q('SELECT active,rest FROM time_log WHERE user_id=? AND day=?', [$uid, $d])->fetch() ?: ['active'=>0,'rest'=>0];
    }
    $t = $days[date('Y-m-d')]; $net = $t['active'] - $t['rest'];
    $max = max(1, ...array_map(fn($r) => max($r['active'], $r['rest']), array_values($days)));
    // Summary numbers, then one pair of bars per day
    echo '<section><h2>Daily progress</h2>' . '<dl>';
    echo '<div><dt>Worked today</dt><dd>' . hm($t['active']) . '</dd></div>';
    echo '<div><dt>Rest today</dt><dd>' . hm($t['rest']) . '</dd></div>';
    echo '<div><dt>Earned</dt><dd>' . money($t['active']) . '</dd></div>';
    echo '<div><dt>Lost to rest</dt><dd>' . money($t['rest']) . '</dd></div>';
    echo '<div><dt>' . ($net >= 0 ? 'Profit' : 'Loss') . '</dt><dd>' . money(abs($net)) . '</dd></div></dl><div class="chart">';
    foreach ($days as $d => $r) {
        echo '<figure title="' . e("$d: worked " . hm($r['active']) . ', rest ' . hm($r['rest'])) . '"><div>';
        echo '<i style="height:' . round($r['active'] / $max * 100) . '%"></i><i class="r" style="height:' . round($r['rest'] / $max * 100) . '%"></i>';
        echo '</div><figcaption>' . date('D', strtotime($d)) . '<br>' . money($r['active']) . '</figcaption></figure>';
    }
    echo '</div><p class="key"><i></i> Worked <i class="r"></i> Rest (last 7 days)</p></section>';
}
