<?php
$fileName = 'data.json';

function formatTime($seconds) {
    if ($seconds >= 99999) return "N/A";
    $mins = floor($seconds / 60);
    $secs = fmod($seconds, 60);
    return sprintf("%d:%06.3f", $mins, $secs);
}

function formatKm($meters) {
    return number_format($meters / 1000, 2) . " km";
}

echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TinyPedal Stats Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a; --card: #1e293b; --accent: #38bdf8;
            --text: #f1f5f9; --text-muted: #94a3b8; --win: #22c55e;
        }
        body { background: var(--bg); color: var(--text); font-family: "Inter", sans-serif; margin: 0; padding: 20px; line-height: 1.5; }
        
        a { color: var(--accent); text-decoration: none; transition: 0.2s; font-weight: 600; }
        a:hover { opacity: 0.8; text-decoration: underline; }

        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; border-bottom: 1px solid #334155; padding-bottom: 20px; }
        .header-titles h1 { font-weight: 800; text-transform: uppercase; letter-spacing: -1px; margin: 0; color: var(--accent); line-height: 1; }
        .header-titles h3 { margin: 10px 0 0 0; font-size: 0.9rem; font-weight: 400; color: var(--text-muted); }
        
        /* Global Totals */
        .totals-bar { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .total-box { background: linear-gradient(145deg, #1e293b, #0f172a); padding: 15px; border-radius: 12px; border: 1px solid #334155; text-align: center; }
        .total-box span { display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; }
        .total-box strong { font-size: 1.4rem; color: var(--accent); }

        /* Filter Bar */
        .filter-bar { display: flex; align-items: flex-end; gap: 15px; margin-bottom: 30px; background: var(--card); padding: 15px; border-radius: 8px; border: 1px solid #334155; }
        .filter-group { display: flex; flex-direction: column; gap: 5px; }
        .filter-group label { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: var(--text-muted); }
        select { background: #0f172a; color: white; border: 1px solid #475569; padding: 8px 12px; border-radius: 4px; font-family: inherit; }
        .btn-reset { background: #334155; color: white; border: none; padding: 9px 15px; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 0.8rem; }
        .btn-reset:hover { background: #475569; }

        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .track-card { background: var(--card); border-radius: 12px; padding: 20px; border: 1px solid #334155; }
        .track-card.hidden { display: none; }
        .track-name { font-size: 1.1rem; font-weight: 700; margin-bottom: 15px; border-bottom: 1px solid #334155; padding-bottom: 8px; }
        
        .car-row { background: #0f172a; padding: 12px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #1e293b; }
        .car-row.hidden { display: none; }
        .car-class { color: var(--accent); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; margin-bottom: 8px; display: block; }
        
        .stats-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        .stats-table td { padding: 4px 0; }
        .label { color: var(--text-muted); }
        .val { text-align: right; font-weight: 600; font-family: monospace; }
        .pb-val { color: var(--win); }

        .badge-row { margin-top: 10px; display: flex; flex-wrap: wrap; gap: 8px; }
        .badge { font-size: 0.65rem; padding: 2px 8px; border-radius: 4px; font-weight: 800; background: #334155; }
        .badge.win { background: var(--win); color: #052e16; }
        
        @media (max-width: 600px) { .header, .filter-bar { flex-direction: column; align-items: stretch; } }
    </style>
</head>
<body>';

if (!file_exists($fileName)) { echo "<h1>No Data Received Yet</h1>"; exit; }

$data = json_decode(file_get_contents($fileName), true);
ksort($data);

// Calculate Global Totals & Unique Classes
$totals = ['dist' => 0, 'races' => 0, 'wins' => 0, 'pods' => 0, 'valid' => 0];
$classesList = [];

foreach ($data as $track => $classes) {
    foreach ($classes as $className => $s) {
        $totals['dist'] += $s['meters'];
        $totals['races'] += ($s['races'] ?? 0);
        $totals['wins'] += ($s['wins'] ?? 0);
        $totals['pods'] += ($s['podiums'] ?? 0);
        $totals['valid'] += $s['valid'];
        $classesList[] = $className;
    }
}
$classesList = array_unique($classesList);
asort($classesList);

$lastUpdate = date("H:i:s", filemtime($fileName));

echo '<div class="header">
        <div class="header-titles">
            <h1>TinyPedal Stats</h1>
            <h3>by Matt Bushell &bull; <a href="https://kardiak.co.uk" target="_blank">kardiak.co.uk</a></h3>
        </div>
        <div style="text-align:right">
            <span style="font-weight:700; color:var(--accent)">Last Sync: ' . $lastUpdate . '</span><br>
            <a href="javascript:location.reload()" style="font-size:0.8rem">Refresh Page</a>
        </div>
      </div>';

// --- TOTALS BAR ---
echo '<div class="totals-bar">
        <div class="total-box"><span>Total Distance</span><strong>' . formatKm($totals['dist']) . '</strong></div>
        <div class="total-box"><span>Total Races</span><strong>' . $totals['races'] . '</strong></div>
        <div class="total-box"><span>Total Wins</span><strong style="color:var(--win)">' . $totals['wins'] . '</strong></div>
        <div class="total-box"><span>Total Podiums</span><strong style="color:#fbbf24">' . $totals['pods'] . '</strong></div>
        <div class="total-box"><span>Valid Laps</span><strong>' . $totals['valid'] . '</strong></div>
      </div>';

// --- FILTER BAR ---
echo '<div class="filter-bar">
        <div class="filter-group">
            <label>Track Search</label>
            <select id="trackFilter" onchange="applyFilters()">
                <option value="all">All Tracks</option>';
                foreach (array_keys($data) as $t) echo "<option value='".htmlspecialchars($t)."'>".htmlspecialchars($t)."</option>";
echo '      </select>
        </div>
        <div class="filter-group">
            <label>Car Class</label>
            <select id="classFilter" onchange="applyFilters()">
                <option value="all">All Classes</option>';
                foreach ($classesList as $c) echo "<option value='".htmlspecialchars($c)."'>".htmlspecialchars($c)."</option>";
echo '      </select>
        </div>
        <button class="btn-reset" onclick="resetFilters()">Reset</button>
      </div>';

echo '<div class="grid" id="statsGrid">';
foreach ($data as $track => $classes) {
    echo '<div class="track-card" data-track="'.htmlspecialchars($track).'">';
    echo '<div class="track-name">' . htmlspecialchars($track) . '</div>';
    foreach ($classes as $className => $s) {
        echo '<div class="car-row" data-class="'.htmlspecialchars($className).'">';
        echo '<span class="car-class">' . htmlspecialchars($className) . '</span>';
        echo '<table class="stats-table">';
        echo '<tr><td class="label">Personal Best</td><td class="val pb-val">' . formatTime($s['pb']) . '</td></tr>';
        if(isset($s['qb']) && $s['qb'] < 99999) echo '<tr><td class="label">Qualy Best</td><td class="val">' . formatTime($s['qb']) . '</td></tr>';
        if(isset($s['rb']) && $s['rb'] < 99999) echo '<tr><td class="label">Race Best</td><td class="val">' . formatTime($s['rb']) . '</td></tr>';
        echo '<tr><td class="label">Distance</td><td class="val">' . formatKm($s['meters']) . '</td></tr>';
        echo '<tr><td class="label">Valid Laps</td><td class="val">' . $s['valid'] . '</td></tr>';
        echo '<tr><td class="label">Invalid Laps</td><td class="val" style="color:#ef4444">' . $s['invalid'] . '</td></tr>';
        echo '</table>';
        if (($s['wins']??0) > 0 || ($s['races']??0) > 0 || ($s['podiums']??0) > 0) {
            echo '<div class="badge-row">';
            if ($s['races'] > 0) echo '<span class="badge">RACES: ' . $s['races'] . '</span>';
            if ($s['wins'] > 0) echo '<span class="badge win">WINS: ' . $s['wins'] . '</span>';
            if ($s['podiums'] > 0) echo '<span class="badge" style="background:#fbbf24; color:#451a03">PODIUMS: ' . $s['podiums'] . '</span>';
            echo '</div>';
        }
        echo '</div>';
    }
    echo '</div>';
}
echo '</div>';

echo '<script>
function applyFilters() {
    const trackVal = document.getElementById("trackFilter").value;
    const classVal = document.getElementById("classFilter").value;
    document.querySelectorAll(".track-card").forEach(card => {
        const trackMatch = (trackVal === "all" || card.getAttribute("data-track") === trackVal);
        let visibleRows = 0;
        card.querySelectorAll(".car-row").forEach(row => {
            const classMatch = (classVal === "all" || row.getAttribute("data-class") === classVal);
            if (classMatch) { row.classList.remove("hidden"); visibleRows++; } 
            else { row.classList.add("hidden"); }
        });
        if (trackMatch && visibleRows > 0) card.classList.remove("hidden");
        else card.classList.add("hidden");
    });
}
function resetFilters() {
    document.getElementById("trackFilter").value = "all";
    document.getElementById("classFilter").value = "all";
    applyFilters();
}
</script></body></html>';