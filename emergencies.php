<?php
// Start the session.
session_start();

// Get the current username.
$username = $_SESSION["username"] ?? "Commander";

// Connect to the Orbital Command database.
require_once "database.php";

// Retrieve current station resources.
$result = $connection->query("SELECT * FROM resources LIMIT 1");
$resources = $result->fetch_assoc();

// Check whether resource information exists.
if (!$resources) {
    die("No station resources were found.");
}

// Store resource values.
$oxygen = (int)$resources["oxygen"];
$energy = (int)$resources["energy"];
$food = (int)$resources["food"];

// Set up emergency messages.
$oxygenEmergency = $oxygen < 40;
$energyEmergency = $energy < 40;
$foodEmergency = $food < 40;

// Retrieve saved emergency records.
$emergencyResult = $connection->query(
    "SELECT * FROM emergencies ORDER BY created_at DESC"
);

// Get the active emergencies.
$activeResult = $connection->query(
    "SELECT * FROM emergencies WHERE status = 'Active' ORDER BY created_at DESC"
);

// Close the database connection.
$connection->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Station Emergencies | Orbital Command</title>

    <!-- Load the website stylesheet. -->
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

        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }

        .emergency-card {
            background-color: #1E304B;
            border: 1px solid #3475B8;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .emergency-card h3 {
            color: #63B8FF;
        }

        .warning {
            color: #FF7777;
            font-weight: bold;
        }

        .safe {
            color: #65DB9A;
            font-weight: bold;
        }

        button {
            background-color: #2879C7;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #459CEB;
        }

        .status-box {
            background-color: #1E304B;
            border-radius: 10px;
            padding: 20px;
            margin-top: 25px;
        }

        .message {
            background-color: #1E304B;
            border: 1px solid #3475B8;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .active-emergency {
            border-left: 5px solid #FF7777;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #17263D;
            border-radius: 5px;
        }

        .resolved {
            color: #65DB9A;
            font-weight: bold;
        }

        .emergency-form {
            margin-top: 10px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #9BAFC8;
        }
    </style>
</head>

<body>

    <!-- Website header and navigation -->
    <header>
        <h1>ORBITAL COMMAND</h1>
        <p>Space Station Management System</p>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="resources.php">Resources</a>
            <a href="emergencies.php">Emergencies</a>
        </nav>
    </header>

    <main>

        <!-- Welcome message -->
        <h2>Emergency Management Center</h2>

        <p>
            Commander <?php echo htmlspecialchars($username); ?>,
            monitor station warnings and manage emergency situations.
        </p>

        <!-- Display action messages. -->
        <?php if (isset($_GET["message"])): ?>

            <div class="message">

                <?php if ($_GET["message"] === "success"): ?>
                    <p class="safe">Emergency action completed successfully!</p>

                <?php elseif ($_GET["message"] === "already_active"): ?>
                    <p class="warning">This emergency is already active!</p>

                <?php elseif ($_GET["message"] === "not_found"): ?>
                    <p class="warning">The selected active emergency could not be found.</p>

                <?php endif; ?>

            </div>

        <?php endif; ?>

        <!-- Oxygen emergency -->
        <div class="emergency-card">

            <h3>Oxygen System</h3>

            <p>Current oxygen level: <?php echo $oxygen; ?>%</p>

            <?php if ($oxygenEmergency): ?>
                <p class="warning">WARNING: Oxygen levels are critically low!</p>
            <?php else: ?>
                <p class="safe">Oxygen levels are currently stable.</p>
            <?php endif; ?>

            <form class="emergency-form" action="handle-emergency.php" method="POST">
                <input type="hidden" name="action" value="simulate">
                <input type="hidden" name="emergency_type" value="oxygen">

                <button type="submit">Simulate Oxygen Leak</button>
            </form>

        </div>

        <!-- Energy emergency -->
        <div class="emergency-card">

            <h3>Power System</h3>

            <p>Current energy level: <?php echo $energy; ?>%</p>

            <?php if ($energyEmergency): ?>
                <p class="warning">WARNING: Station power is running low!</p>
            <?php else: ?>
                <p class="safe">Power systems are currently stable.</p>
            <?php endif; ?>

            <form class="emergency-form" action="handle-emergency.php" method="POST">
                <input type="hidden" name="action" value="simulate">
                <input type="hidden" name="emergency_type" value="power">

                <button type="submit">Simulate Power Failure</button>
            </form>

        </div>

        <!-- Food emergency -->
        <div class="emergency-card">

            <h3>Food Supply</h3>

            <p>Current food level: <?php echo $food; ?>%</p>

            <?php if ($foodEmergency): ?>
                <p class="warning">WARNING: Food supplies are running low!</p>
            <?php else: ?>
                <p class="safe">Food supplies are currently stable.</p>
            <?php endif; ?>

            <form class="emergency-form" action="handle-emergency.php" method="POST">
                <input type="hidden" name="action" value="simulate">
                <input type="hidden" name="emergency_type" value="food">

                <button type="submit">Simulate Food Shortage</button>
            </form>

        </div>

        <!-- Active emergency list -->
        <div class="status-box">

            <h2>Active Emergencies</h2>

            <?php if ($activeResult->num_rows > 0): ?>

                <?php while ($emergency = $activeResult->fetch_assoc()): ?>

                    <div class="active-emergency">

                        <h3><?php echo htmlspecialchars($emergency["emergency_name"]); ?></h3>

                        <p>
                            <?php echo htmlspecialchars($emergency["description"]); ?>
                        </p>

                        <p class="warning">Status: Active</p>

                        <p>
                            Reported:
                            <?php echo htmlspecialchars($emergency["created_at"]); ?>
                        </p>

                        <form action="handle-emergency.php" method="POST">

                            <input type="hidden" name="action" value="resolve">

                            <input
                                type="hidden"
                                name="emergency_id"
                                value="<?php echo (int)$emergency["id"]; ?>"
                            >

                            <button type="submit">Resolve Emergency</button>

                        </form>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p class="safe">There are currently no active emergencies.</p>

            <?php endif; ?>

        </div>

        <!-- Emergency history -->
        <div class="status-box">

            <h2>Emergency History</h2>

            <?php if ($emergencyResult->num_rows > 0): ?>

                <?php while ($emergency = $emergencyResult->fetch_assoc()): ?>

                    <p>
                        <strong>
                            <?php echo htmlspecialchars($emergency["emergency_name"]); ?>
                        </strong>

                        -
                        <?php echo htmlspecialchars($emergency["status"]); ?>

                        -
                        <?php echo htmlspecialchars($emergency["created_at"]); ?>
                    </p>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No emergency records have been created yet.</p>

            <?php endif; ?>

        </div>

        <!-- Emergency response information -->
        <div class="status-box">

            <h2>Emergency Response Instructions</h2>

            <p>1. Monitor oxygen levels and inspect life support systems.</p>

            <p>2. Check the station power system if energy levels decrease.</p>

            <p>3. Monitor food supplies to make sure the crew has enough provisions.</p>

            <p>4. Resolve active emergencies after restoring station resources.</p>

            <button onclick="window.location.href='dashboard.php'">
                Return to Dashboard
            </button>

        </div>

    </main>

    <footer>
        <p>&copy; 2026 Orbital Command</p>
    </footer>

</body>
</html>
