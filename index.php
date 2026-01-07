<?php
// Function to calculate electricity usage and cost
function calculateElectricity($voltage, $current, $rate, $hours) {
    // Power in Watts
    $power = $voltage * $current;

    // Energy in kilowatt-hours (kWh)
    // Convert watts to kilowatt-hours by dividing by 1000
    $energy = ($power * $hours) / 1000;

    // Total charge in RM (rate is in sen)
    $total = $energy * ($rate / 100);

    return [
        "power" => $power,
        "energy" => $energy,
        "total" => $total
    ];
}

$resultHour = null;
$resultDay = null;

// Check if form is submitted
if (isset($_POST['calculate'])) {
    $voltage = $_POST['voltage'];
    $current = $_POST['current'];
    $rate = $_POST['rate'];

    // Calculate per hour and per day
    $resultHour = calculateElectricity($voltage, $current, $rate, 1);
    $resultDay = calculateElectricity($voltage, $current, $rate, 24);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electricity Consumption Calculator</title>

    <!-- Bootstrap 4 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Electricity Consumption Calculator</h2>

    <!-- Input Form -->
    <form method="POST" class="card p-4">
        <div class="form-group">
            <label>Voltage (V)</label>
            <input type="number" step="any" name="voltage" class="form-control" 
       value="<?= $_POST['voltage'] ?? '' ?>" required>

        </div>

        <div class="form-group">
            <label>Current (A)</label>
            <input type="number" step="any" name="current" class="form-control" 
       value="<?= $_POST['current'] ?? '' ?>" required>

        </div>

        <div class="form-group">
            <label>Current Rate (sen / kWh)</label>
            <input type="number" step="any" name="rate" class="form-control" 
       value="<?= $_POST['rate'] ?? '' ?>" required>

        </div>

        <button type="submit" name="calculate" class="btn btn-info btn-block">
            Calculate
        </button>
    </form>

    <!-- Result Section -->
    <?php if ($resultHour && $resultDay): ?>
    <div class="card mt-4 p-4">
        <h4>Results</h4>

        <p><strong>Power:</strong> <?= $resultHour['power'] ?> W</p>

        <hr>

        <h5>Per Hour</h5>
        <p>Energy: <?= round($resultHour['energy'], 4) ?> kWh</p>
        <p>Total Charge: RM <?= round($resultHour['total'], 2) ?></p>

        <hr>

        <h5>Per Day (24 Hours)</h5>
        <p>Energy: <?= round($resultDay['energy'], 4) ?> kWh</p>
        <p>Total Charge: RM <?= round($resultDay['total'], 2) ?></p>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
