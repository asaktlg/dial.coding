<?php
// ========================
// Database connection
// ========================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "barangay_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set timezone to Philippines
$conn->query("SET time_zone = '+08:00'");

// ========================
// Filters
// ========================
$sentimentFilter = $_GET['sentiment'] ?? 'All';
$serviceFilter = $_GET['service'] ?? 'All';
$dateFilter = $_GET['date_filter'] ?? 'All';
$specificDate = $_GET['specific_date'] ?? '';

$where = [];

if ($sentimentFilter !== 'All') {
    $where[] = "sentiment = '" . $conn->real_escape_string($sentimentFilter) . "'";
}

if ($serviceFilter !== 'All') {
    $where[] = "service = '" . $conn->real_escape_string($serviceFilter) . "'";
}

// Date filter logic
switch ($dateFilter) {
    case 'Today':
        $where[] = "DATE(submitted_at) = CURDATE()";
        break;
    case 'Week':
        $where[] = "YEARWEEK(submitted_at, 1) = YEARWEEK(CURDATE(), 1)";
        break;
    case 'Month':
        $where[] = "YEAR(submitted_at) = YEAR(CURDATE()) AND MONTH(submitted_at) = MONTH(CURDATE())";
        break;
    case 'Year':
        $where[] = "YEAR(submitted_at) = YEAR(CURDATE())";
        break;
}

if (!empty($specificDate)) {
    $where[] = "DATE(submitted_at) = '" . $conn->real_escape_string($specificDate) . "'";
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// ========================
// Fetch feedback
// ========================
$sql = "SELECT service, feedback, sentiment, submitted_at 
        FROM tbl_feedback 
        $whereClause 
        ORDER BY submitted_at DESC";
$result = $conn->query($sql);
$feedbacks = $result->fetch_all(MYSQLI_ASSOC);

// ========================
// Sentiment counts
// ========================
$countSql = "SELECT sentiment, COUNT(*) as count 
             FROM tbl_feedback 
             $whereClause 
             GROUP BY sentiment";

$countResult = $conn->query($countSql);
$sentimentCounts = ['Positive' => 0, 'Negative' => 0, 'Neutral' => 0];

while ($row = $countResult->fetch_assoc()) {
    $sentimentCounts[$row['sentiment']] = $row['count'];
}

// ========================
// Feedback counts for bar chart
// ========================
$baseWhere = $whereClause ? "$whereClause AND" : "WHERE";

$todayCount  = $conn->query("SELECT COUNT(*) as c FROM tbl_feedback $baseWhere DATE(submitted_at) = CURDATE()")->fetch_assoc()['c'];
$weekCount   = $conn->query("SELECT COUNT(*) as c FROM tbl_feedback $baseWhere YEARWEEK(submitted_at, 1) = YEARWEEK(CURDATE(), 1)")->fetch_assoc()['c'];
$monthCount  = $conn->query("SELECT COUNT(*) as c FROM tbl_feedback $baseWhere YEAR(submitted_at) = YEAR(CURDATE()) AND MONTH(submitted_at) = MONTH(CURDATE())")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Barangay Palanginan Feedback</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body { 
        font-family: Arial, sans-serif; 
        background: #f4f4f4; 
        margin: 0; 
        padding: 20px; 
    }

    h2 { color: #333; margin-bottom: 18px; }

    .filters { 
        display: flex; 
        flex-wrap: wrap; 
        gap: 10px; 
        margin-bottom: 18px; 
        align-items: center;
    }

    select, input[type="date"] {
        padding: 8px; 
        border: 1px solid #ccc; 
        border-radius: 4px;
        font-size: 14px;
    }

    button { 
        padding: 8px 15px; 
        background: #007bff; 
        color: white; 
        border: none; 
        border-radius: 4px; 
        cursor: pointer; 
    }

    button:hover { background: #0056b3; }

    /* === MEDIUM CHART AREA === */
    .charts { 
        display: flex; 
        flex-wrap: wrap; 
        gap: 18px; 
        margin-bottom: 22px; 
        align-items: flex-start;
    }

    /* Medium chart containers */
    .chart-container { 
        flex: 1; 
        min-width: 330px;       /* allows stacking on narrow screens */
        max-width: 520px;       /* medium maximum width */
        height: 360px;          /* medium container height */
        background: #fff; 
        padding: 18px; 
        border-radius: 8px; 
        box-shadow: 0 2px 6px rgba(0,0,0,0.08); 
        text-align: center;
        box-sizing: border-box;
    }

    /* Force canvas (graph) to medium size */
    .chart-container canvas {
        height: 280px !important;  /* medium canvas height */
        width: 100% !important;
    }

    /* Table */
    .table-container { 
        background: #fff; 
        border-radius: 8px; 
        padding: 18px; 
        box-shadow: 0 2px 6px rgba(0,0,0,0.08); 
        max-height: 420px; 
        overflow-y: auto; 
    }

    table { 
        width: 100%; 
        border-collapse: collapse; 
        font-size: 14px;
    }

    th, td { 
        border: 1px solid #e6e6e6; 
        padding: 8px; 
        text-align: left; 
        vertical-align: top;
    }

    th { 
        background: #333; 
        color: #fff; 
        font-weight: 600;
    }

    tr:nth-child(even) { 
        background: #fafafa; 
    }

    /* Responsive tweaks */
    @media (max-width: 900px) {
        .chart-container { max-width: 100%; height: 320px; }
        .chart-container canvas { height: 240px !important; }
    }

    @media (max-width: 480px) {
        .filters { gap: 8px; }
        select, input[type="date"], button { font-size: 13px; padding: 7px; }
        .chart-container { height: 300px; padding: 12px; }
        .chart-container canvas { height: 200px !important; }
        .table-container { max-height: 300px; padding: 12px; }
    }
</style>
</head>

<body>

<h2>Admin Dashboard - Feedback Analysis</h2>

<form method="GET" class="filters">

    <select name="sentiment">
        <option value="All" <?= $sentimentFilter=='All'?'selected':'' ?>>All Sentiments</option>
        <option value="Positive" <?= $sentimentFilter=='Positive'?'selected':'' ?>>Positive</option>
        <option value="Negative" <?= $sentimentFilter=='Negative'?'selected':'' ?>>Negative</option>
        <option value="Neutral" <?= $sentimentFilter=='Neutral'?'selected':'' ?>>Neutral</option>
    </select>

    <select name="service">
        <option value="All" <?= $serviceFilter=='All'?'selected':'' ?>>All Services</option>
        <?php
        $services = [
            "Peace and Order Services",
            "Health and Nutrition Services",
            "Waste Management Services",
            "Farmers and Fisheries Welfare",
            "Administrative Services",
            "Lupon Services / Mediation Process",
            "Youth and Sports Services",
            "Infrastructure Development",
            "Disaster Management Services",
            "Educational Services"
        ];

        foreach ($services as $srv) {
            $sel = ($serviceFilter == $srv) ? "selected" : "";
            echo "<option value='".htmlspecialchars($srv, ENT_QUOTES)."' $sel>".htmlspecialchars($srv)."</option>";
        }
        ?>
    </select>

    <select name="date_filter">
        <option value="All" <?= $dateFilter=='All'?'selected':'' ?>>All Time</option>
        <option value="Today" <?= $dateFilter=='Today'?'selected':'' ?>>Today</option>
        <option value="Week" <?= $dateFilter=='Week'?'selected':'' ?>>This Week</option>
        <option value="Month" <?= $dateFilter=='Month'?'selected':'' ?>>This Month</option>
        <option value="Year" <?= $dateFilter=='Year'?'selected':'' ?>>This Year</option>
    </select>

    <input type="date" name="specific_date" value="<?= htmlspecialchars($specificDate) ?>">

    <button type="submit">Filter</button>

</form>

<!-- Charts -->
<div class="charts">

    <div class="chart-container">
        <h3 style="font-size:16px; margin-bottom: 10px;">Sentiment Distribution</h3>
        <canvas id="pieChart"></canvas>
    </div>

    <div class="chart-container">
        <h3 style="font-size:16px; margin-bottom: 10px;">Feedback Submissions</h3>
        <canvas id="barChart"></canvas>
    </div>

</div>

<!-- Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Service</th>
                <th>Feedback</th>
                <th>Sentiment</th>
                <th>Date Submitted</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($feedbacks) > 0): ?>
                <?php foreach ($feedbacks as $fb): ?>
                    <tr>
                        <td><?= htmlspecialchars($fb['service']) ?></td>
                        <td><?= nl2br(htmlspecialchars($fb['feedback'])) ?></td>
                        <td><?= htmlspecialchars($fb['sentiment']) ?></td>
                        <td><?= htmlspecialchars($fb['submitted_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" style="text-align:center;">No feedback found for selected filters.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<script>
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Positive', 'Negative', 'Neutral'],
        datasets: [{
            data: [
                <?= (int)($sentimentCounts['Positive'] ?? 0) ?>,
                <?= (int)($sentimentCounts['Negative'] ?? 0) ?>,
                <?= (int)($sentimentCounts['Neutral'] ?? 0) ?>
            ],
            backgroundColor: ['#4caf50', '#f44336', '#ff9800']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Today', 'This Week', 'This Month'],
        datasets: [{
            label: 'Feedback Count',
            data: [<?= (int)$todayCount ?>, <?= (int)$weekCount ?>, <?= (int)$monthCount ?>],
            backgroundColor: ['#2196f3', '#673ab7', '#009688']
        }]
    },
    options: { 
        responsive: true,
        maintainAspectRatio: false,
        scales: { 
            y: { beginAtZero: true } 
        } 
    }
});
</script>

</body>
</html>
