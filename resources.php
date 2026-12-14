<?php
// Connect to the Orbital Command database.
require_once "database.php";

// Retrieve the current station resources.
$result = $connection->query("SELECT * FROM resources LIMIT 1");

// Store the resource information.
$resources = $result->fetch_assoc();

// Check whether resources were found.
if (!$resources) {
    die("No station resources were found.");
}

// Calculate the percentage of each resource.
$oxygen = (int)$resources["oxygen"];
$energy = (int)$resources["energy"];
$food = (int)$resources["food"];
$crew = (int)$resources["crew"];

// Check whether any resources are running low.
$lowResources = [];

if ($oxygen < 40) {
    $lowResources[] = "Oxygen";
}

if ($energy < 40) {
    $lowResources[] = "Energy";
}

if ($food < 40) {
    $lowResources[] = "Food";
}

// Set the resource condition message.
if (count($lowResources) > 0) {
    $resourceStatus = "Warning: Low " . implode(", ", $lowResources);
} else {
    $resourceStatus = "All station resources are at healthy levels.";
}

// Close the database connection.
$connection->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Station Resources | Orbital Command</title>

    <link rel="stylesheet" href="style.css">

    <style>
        /* Main page design */
        body {
            background-color: #101827;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        header {
            background-color: #17263D;
            padding: 20px;
            text-align: center;
        }

        nav a {
            color: #63B8FF;
            text-decoration: none;
            margin: 12px;
        }

        nav a:hover {
            color: white;
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }

        .resource-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .resource-card {
            background-color: #1E304B;
            border: 1px solid #3475B8;
            border-radius: 10px;
            padding: 20px;
            flex: 1 1 180px;
            text-align: center;
        }

        .resource-card h3 {
            color: #63B8FF;
        }

        .resource-value {
            font-size: 28px;
            font-weight: bold;
        }

        .resource-value.warning {
            color: #FF7777;
        }

        .resource-value.safe {
            color: #65DB9A;
        }

        .progress-background {
            background-color: #34445C;
            border-radius: 10px;
            height: 12px;
            overflow: hidden;
            margin-top: 15px;
        }

        .progress-bar {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s;
        }

        .progress-bar.warning {
            background-color: #FF7777;
        }

        .progress-bar.safe {
            background-color: #3498DB;
        }

        .resource-info {
            background-color: #1E304B;
            border-radius: 10px;
            padding: 20px;
            margin-top: 25px;
        }

        .resource-status {
            border-left: 5px solid #65DB9A;
            background-color: #1E304B;
            border-radius: 8px;
            padding: 20px;
            margin-top: 25px;
        }

        .resource-status.warning {
            border-left-color: #FF7777;
        }

        .resource-status.warning p {
            color: #FF9999;
        }

        .status-safe {
            color: #65DB9A;
        }

        .status-warning {
            color: #FF7777;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #9BAFC8;
        }

        @media (max-width: 600px) {
            nav a {
                display: inline-block;
                margin: 8px;
            }
        }
    </style>
</head>

<body>

    <!-- Website header and navigation -->
    <header>
        <h1>ORBITAL COMMAND</h1>
        <p>Space Station Management System</p>

        <nav>
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="resources.php">Resources</a>
            <a href="emergencies.php">Emergencies</a>
            <a href="station-status.php">Station Status</a>
        </nav>
    </header>

    <main>

        <!-- Page introduction -->
        <h2>Station Resource Management</h2>

        <p>
            Monitor the station's available supplies and energy.
            Keeping these resources at healthy levels is important
            for the survival of the crew.
        </p>

        <!-- Display current resource levels -->
        <div class="resource-container">

            <!-- Oxygen information -->
            <div class="resource-card">

                <h3>Oxygen Supply</h3>

                <p class="resource-value <?php echo $oxygen < 40 ? 'warning' : 'safe'; ?>">
                    <?php echo $oxygen; ?>%
                </p>

                <div class="progress-background">
                    <div class="progress-bar <?php echo $oxygen < 40 ? 'warning' : 'safe'; ?>"
                         style="width: <?php echo max(0, min(100, $oxygen)); ?>%;">
                    </div>
                </div>

                <p>Available oxygen in the station.</p>

            </div>

            <!-- Energy information -->
            <div class="resource-card">

                <h3>Energy Supply</h3>

                <p class="resource-value <?php echo $energy < 40 ? 'warning' : 'safe'; ?>">
                    <?php echo $energy; ?>%
                </p>

                <div class="progress-background">
                    <div class="progress-bar <?php echo $energy < 40 ? 'warning' : 'safe'; ?>"
                         style="width: <?php echo max(0, min(100, $energy)); ?>%;">
                    </div>
                </div>

                <p>Current station power capacity.</p>

            </div>

            <!-- Food information -->
            <div class="resource-card">

                <h3>Food Supply</h3>

                <p class="resource-value <?php echo $food < 40 ? 'warning' : 'safe'; ?>">
                    <?php echo $food; ?>%
                </p>

                <div class="progress-background">
                    <div class="progress-bar <?php echo $food < 40 ? 'warning' : 'safe'; ?>"
                         style="width: <?php echo max(0, min(100, $food)); ?>%;">
                    </div>
                </div>

                <p>Available food for station crew.</p>

            </div>

            <!-- Crew information -->
            <div class="resource-card">

                <h3>Crew Members</h3>

                <p class="resource-value safe">
                    <?php echo $crew; ?>
                </p>

                <p>Currently assigned to the station.</p>

            </div>

        </div>

        <!-- Overall resource condition -->
        <div class="resource-status <?php echo count($lowResources) > 0 ? 'warning' : ''; ?>">

            <h2>Resource Condition</h2>

            <p class="<?php echo count($lowResources) > 0 ? 'status-warning' : 'status-safe'; ?>">
                <?php echo htmlspecialchars($resourceStatus); ?>
            </p>

            <?php if (count($lowResources) > 0): ?>

                <p>
                    Visit the Emergency Management Center to review
                    station warnings and respond to active emergencies.
                </p>

            <?php else: ?>

                <p>
                    All monitored resources are currently above the
                    critical warning threshold.
                </p>

            <?php endif; ?>

        </div>

        <!-- Resource management information -->
        <div class="resource-info">

            <h2>Resource Management</h2>

            <p>
                Station resources are monitored through the Orbital
                Command dashboard. Oxygen, energy, and food levels
                can be increased using the dashboard controls.
            </p>

            <p>
                Remember to monitor supply levels regularly to
                maintain safe station operations.
            </p>

            <p>
                <a href="dashboard.php" style="color: #63B8FF;">
                    Return to Dashboard
                </a>
            </p>

            <p>
                <a href="emergencies.php" style="color: #63B8FF;">
                    Open Emergency Management
                </a>
            </p>

        </div>

    </main>

    <footer>
        <p>&copy; 2026 Orbital Command</p>
    </footer>

</body>
</html>