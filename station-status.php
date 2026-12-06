
<?php
// Store the station information in XML format.
// Each XML line has a comment explaining what it does.
$stationXML = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<!-- This is the main element containing all station information. -->
<station>
    <!-- This identifies the name of the space station. -->
    <name>Orbital Command</name>
    <!-- This stores the current oxygen level as a percentage. -->
    <oxygen>85</oxygen>
    <!-- This stores the current energy level as a percentage. -->
    <energy>72</energy>
    <!-- This stores the current food supply as a percentage. -->
    <food>90</food>
    <!-- This stores the number of crew members on board. -->
    <crew>12</crew>
    <!-- This describes the station's current overall condition. -->
    <status>All Systems Operational</status>
</station>
XML;

// Convert the XML information into an object PHP can use.
$station = simplexml_load_string($stationXML);

// Create a list of resources to display on the page.
$resources = [
    "Oxygen" => (int) $station->oxygen,
    "Energy" => (int) $station->energy,
    "Food" => (int) $station->food
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Sets the character encoding for the webpage. -->
    <meta charset="UTF-8">

    <!-- Makes the page adjust to different screen sizes. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Sets the title displayed in the browser tab. -->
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

        /* Styles the navigation bar at the top. */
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

        /* Centers the main page content. */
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

        /* Creates a responsive grid for the resource cards. */
        .resource-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        /* Styles each individual resource card. */
        .card {
            background: #142b48;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #24618a;
        }

        /* Highlights the resource values. */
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
    </nav>

    <!-- Contains the main station information. -->
    <main class="container">

        <h1><?php echo htmlspecialchars($station->name); ?> Status</h1>

        <p style="text-align:center;">
            Monitor your station's resources and current condition.
        </p>

        <!-- Displays each resource using information loaded from XML. -->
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

        <!-- Displays the number of crew members from the XML data. -->
        <section class="crew">
            <h2>Crew Members</h2>
            <div class="value">
                <?php echo (int) $station->crew; ?>
            </div>
            <p>Currently aboard the station</p>
        </section>

        <!-- Displays the station's current condition. -->
        <section class="status">
            <h2>Station Condition</h2>
            <p><?php echo htmlspecialchars($station->status); ?></p>
        </section>

    </main>

</body>
</html>
