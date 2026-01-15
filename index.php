<?php
$zones = [
    "Asia/Dhaka" => "Dhaka",
    "Europe/London" => "London",
    "America/New_York" => "New York",
    "Asia/Dubai" => "Dubai"
];

$times = [];
foreach ($zones as $zone => $label) {
    date_default_timezone_set($zone);
    $times[] = [
        "label" => $label,
        "hour"  => date("h"),
        "minute"=> date("i"),
        "second"=> date("s"),
        "ampm"  => date("A"),
        "date"  => date("l, d F Y")
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>World Clock Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h1 class="title">The Time Is Now!</h1>

    <div class="clock-grid">
        <?php foreach ($times as $i => $t): ?>
            <div class="clock-container" data-index="<?= $i ?>">
                <h2><?= $t["label"] ?></h2>

                <div class="clock">
                    <span class="hour"><?= $t["hour"] ?></span>
                    <span class="colon">:</span>
                    <span class="minute"><?= $t["minute"] ?></span>
                    <span class="colon">:</span>
                    <span class="second"><?= $t["second"] ?></span>
                    <span class="ampm"><?= $t["ampm"] ?></span>
                </div>

                <!-- 📅 Date -->
                <div class="date"><?= $t["date"] ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
const clocks = <?= json_encode($times); ?>;
</script>
<script src="script.js"></script>

</body>
</html>
