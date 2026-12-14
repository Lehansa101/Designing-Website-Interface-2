<?php
// Connect to the Orbital Command database.
require_once "database.php";

// Retrieve the current station information from MySQL.
$result = $connection->query("SELECT * FROM resources LIMIT 1");

// Convert the database result into an associative array.
$resourcesData = $result->fetch_assoc();

// Check whether station information exists.
if (!$resourcesData) {
    die("No station resources were found.");
}

// Store the database values.
$oxygen = (int)$resourcesData["oxygen"];
$energy = (int)$resourcesData["energy"];
$food = (int)$resourcesData["food"];
$crew = (int)$resourcesData["crew"];

// Close the database connection.
$connection->close();

// Determine the station's overall condition.
if ($oxygen < 40 || $energy < 40 || $food < 40) {
    $stationStatus = "Warning: Station Resources Are Low";
} else {
    $stationStatus = "All Systems Operational";
}

// Store the live station information in XML format.
$stationXML = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<!-- This XML document contains the current station information. -->
<station>
    <name>Orbital Command</name>
    <oxygen>$oxygen</oxygen>
    <energy>$energy</energy>
    <food>$food</food>
    <crew>$crew</crew>
    <status>$stationStatus</status>
</station>
XML;

// Convert the XML information into a PHP object.
$station = simplexml_load_string($stationXML);

// Create a list of resources to display.
$resources = [
    "Oxygen" => (int)$station->oxygen,
    "Energy" => (int)$station->energy,
    "Food" => (int)$station->food
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Station Status | Orbital Command</title>

    <style>
        /* Sets the overall appearance of the webpage. */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #081426;
            color: white;
        }

        /* Styles the navigation bar. */
        nav {
            background: #102541;
            padding: 20px;
            text-align: center;
        }

        /* Styles the navigation links. */
        nav a {
            color: #55c8ff;
            text-decoration: none;
            margin: 15px;
        }

        /* Centers the main content. */
        .container {
            width: 85%;
            max-width: 1000px;
            margin: 40px auto;
        }

        /* Styles the main heading. */
        h1 {
            color: #55c8ff;
            text-align: center;
        }

        /* Creates a responsive resource grid. */
        .resource-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        /* Styles each resource card. */
        .card {
            background: #142b48;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #24618a;
        }

        /* Highlights resource values. */
        .value {
            color: #55c8ff;
            font-size: 32px;
            font-weight: bold;
        }

        /* Styles the station status message. */
        .status {
            background: #123b36;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-top: 30px;
            color: #7fffd4;
        }

        /* Styles the warning condition. */
        .status.warning {
            background: #482323;
            color: #ff9999;
        }

        /* Styles the crew information section. */
        .crew {
            background: #142b48;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
        }

        /* Adjusts spacing for smaller screens. */
        @media (max-width: 600px) {
            .container {
                width: 92%;
            }

            nav a {
                display: inline-block;
                margin: 8px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation links help users move around the website. -->
    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="station-status.php">Station Status</a>
        <a href="resources.php">Resources</a>
        <a href="emergencies.php">Emergencies</a>
    </nav>

    <!-- Contains the main station information. -->
    <main class="container">

        <h1><?php echo htmlspecialchars($station->name); ?> Status</h1>

        <p style="text-align:center;">
            Monitor your station's live resources and current condition.
        </p>

        <!-- Displays resources using information loaded from XML. -->
        <section class="resource-grid">

            <?php foreach ($resources as $name => $value): ?>

                <div class="card">
                    <h2><?php echo htmlspecialchars($name); ?></h2>

                    <div class="value">
                        <?php echo $value; ?>%
                    </div>

                    <p>Current Resource Level</p>
                </div>

            <?php endforeach; ?>

        </section>

        <!-- Displays the number of crew members. -->
        <section class="crew">

            <h2>Crew Members</h2>

            <div class="value">
                <?php echo (int)$station->crew; ?>
            </div>

            <p>Currently aboard the station</p>

        </section>

        <!-- Displays the station's current condition. -->
        <section class="status <?php echo ($stationStatus !== "All Systems Operational") ? "warning" : ""; ?>">

            <h2>Station Condition</h2>

            <p><?php echo htmlspecialchars($station->status); ?></p>

        </section>

    </main>

</body>
</html>
