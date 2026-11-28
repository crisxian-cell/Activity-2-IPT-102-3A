<?php
// Read the subjects from the JSON file
$jsonFile = "subjects.json";
$jsonData = file_get_contents($jsonFile);
$subjects = json_decode($jsonData, true);

// Check if the JSON file is valid
if ($subjects === null) {
    die("Error reading subjects.json");
}

// If units is given in the URL, return filtered subjects as JSON
if (isset($_GET["units"])) {
    $units = (int) $_GET["units"];
    $filteredSubjects = [];

    foreach ($subjects as $subject) {
        if ($subject["units"] == $units) {
            $filteredSubjects[] = $subject;
        }
    }

    header("Content-Type: application/json");
    echo json_encode($filteredSubjects, JSON_PRETTY_PRINT);
    exit;
}

// Display all subjects in an HTML table
$totalUnits = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Subjects</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 10px; text-align: left; }
        th { background-color: #eeeeee; }
    </style>
</head>
<body>
    <h2>My Subject List</h2>

    <table>
        <tr>
            <th>Code</th>
            <th>Title</th>
            <th>Units</th>
            <th>Day</th>
            <th>Time</th>
        </tr>

        <?php foreach ($subjects as $subject): ?>
            <tr>
                <td><?php echo htmlspecialchars($subject["code"]); ?></td>
                <td><?php echo htmlspecialchars($subject["title"]); ?></td>
                <td><?php echo htmlspecialchars($subject["units"]); ?></td>
                <td><?php echo htmlspecialchars($subject["schedule"]["day"]); ?></td>
                <td><?php echo htmlspecialchars($subject["schedule"]["time"]); ?></td>
            </tr>
            <?php $totalUnits += $subject["units"]; ?>
        <?php endforeach; ?>
    </table>

    <h3>Total Units: <?php echo $totalUnits; ?></h3>
    <p>To see only 3-unit subjects, open: <b>subjects.php?units=3</b></p>
</body>
</html>
