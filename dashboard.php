<?php
// Start the session so we can identify the user.
session_start();

// Use a default username if nobody is logged in.
$username = $_SESSION["username"] ?? "Commander";

// Connect to the Orbital Command database.
require_once "database.php";

// Retrieve the station's resource information from MySQL.
$result = $connection->query("SELECT * FROM resources LIMIT 1");

// Get the resource information as an associative array.
$resources = $result->fetch_assoc();

// Check whether resource information was found.
if (!$resources) {
    die("No station resources were found in the database.");
}

// Store resource values as integers.
$oxygen = (int)$resources["oxygen"];
$energy = (int)$resources["energy"];
$food = (int)$resources["food"];
$crew = (int)$resources["crew"];

// Check whether any resource is running low.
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

// Set the station's overall condition.
if (count($lowResources) > 0) {
    $stationStatus = "Warning: Low " . implode(", ", $lowResources);
} else {
    $stationStatus = "All station systems are operating normally.";
}

// Close the database connection.
$connection->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Station Dashboard | Orbital Command</title>

    <link rel="stylesheet" href="style.css">

    <!-- Load the jQuery library. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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

        button {
            background-color: #2879C7;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }

        button:hover {
            background-color: #459CEB;
        }

        button:disabled {
            background-color: #52657A;
            cursor: not-allowed;
        }

        .status {
            background-color: #1E304B;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
            border-left: 5px solid #65DB9A;
        }

        .status.warning {
            border-left-color: #FF7777;
        }

        .status.warning p {
            color: #FF9999;
        }

        .quick-links {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
        }

        .quick-link {
            background-color: #1E304B;
            border: 1px solid #3475B8;
            border-radius: 10px;
            padding: 20px;
            flex: 1 1 200px;
            text-decoration: none;
            color: white;
        }

        .quick-link h3 {
            color: #63B8FF;
        }

        .quick-link:hover {
            background-color: #263E5E;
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
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="resources.php">Resources</a>
            <a href="emergencies.php">Emergencies</a>
            <a href="station-status.php">Station Status</a>
        </nav>
    </header>

    <main>

        <!-- Welcome message -->
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>

        <p>Monitor your station and keep your crew safe.</p>

        <!-- Station resource information retrieved from MySQL -->
        <h2>Station Resources</h2>

        <div class="resource-container">

            <div class="resource-card">
                <h3>Oxygen</h3>

                <p id="oxygen" class="resource-value <?php echo $oxygen < 40 ? 'warning' : 'safe'; ?>">
                    <?php echo $oxygen; ?>%
                </p>

                <button id="oxygenButton">Increase Oxygen</button>
            </div>

            <div class="resource-card">
                <h3>Energy</h3>

                <p id="energy" class="resource-value <?php echo $energy < 40 ? 'warning' : 'safe'; ?>">
                    <?php echo $energy; ?>%
                </p>

                <button id="energyButton">Increase Energy</button>
            </div>

            <div class="resource-card">
                <h3>Food</h3>

                <p id="food" class="resource-value <?php echo $food < 40 ? 'warning' : 'safe'; ?>">
                    <?php echo $food; ?>%
                </p>

                <button id="foodButton">Increase Food</button>
            </div>

            <div class="resource-card">
                <h3>Crew Members</h3>

                <p class="resource-value">
                    <?php echo $crew; ?>
                </p>
            </div>

        </div>

        <!-- Station status section -->
        <div class="status <?php echo count($lowResources) > 0 ? 'warning' : ''; ?>">

            <h2>Station Status</h2>

            <p id="stationStatus">
                <?php echo htmlspecialchars($stationStatus); ?>
            </p>

            <button id="statusButton">Hide Station Status</button>

        </div>

        <!-- Quick navigation links -->
        <h2>Command Center</h2>

        <section class="quick-links">

            <a href="resources.php" class="quick-link">
                <h3>Resource Monitoring</h3>
                <p>View detailed station resource information.</p>
            </a>

            <a href="emergencies.php" class="quick-link">
                <h3>Emergency Management</h3>
                <p>Simulate and resolve station emergencies.</p>
            </a>

            <a href="station-status.php" class="quick-link">
                <h3>Station Status</h3>
                <p>View live station information through XML.</p>
            </a>

        </section>

    </main>

    <footer>
        <p>&copy; 2026 Orbital Command</p>
    </footer>

    <!-- jQuery code for interactive dashboard features -->
    <script>

        // Wait until the webpage is fully loaded.
        $(document).ready(function() {

            // Store the current resource values.
            let currentResources = {
                oxygen: <?php echo $oxygen; ?>,
                energy: <?php echo $energy; ?>,
                food: <?php echo $food; ?>
            };

            // Function to update the station's condition.
            function updateStationStatus() {

                // Create a list of resources that are running low.
                let lowResources = [];

                if (currentResources.oxygen < 40) {
                    lowResources.push("Oxygen");
                }

                if (currentResources.energy < 40) {
                    lowResources.push("Energy");
                }

                if (currentResources.food < 40) {
                    lowResources.push("Food");
                }

                // Display the correct station condition.
                if (lowResources.length > 0) {

                    $("#stationStatus").text(
                        "Warning: Low " + lowResources.join(", ")
                    );

                    $(".status").addClass("warning");

                } else {

                    $("#stationStatus").text(
                        "All station systems are operating normally."
                    );

                    $(".status").removeClass("warning");

                }
            }

            // Function to increase a resource and save it in MySQL.
            function increaseResource(resource) {

                $("#" + resource + "Button").prop("disabled", true);

                $.ajax({
                    url: "update-resources.php",
                    type: "POST",
                    data: {
                        resource: resource
                    },
                    dataType: "json",

                    success: function(response) {

                        if (response.success) {

                            // Save the new resource value.
                            currentResources[resource] = Number(response.value);

                            // Update the resource displayed on the page.
                            $("#" + resource)
                                .text(response.value + "%")
                                .removeClass("warning safe")
                                .addClass(response.value < 40 ? "warning" : "safe");

                            // Update the station condition.
                            updateStationStatus();

                        } else {

                            alert(response.message);

                        }
                    },

                    error: function() {

                        alert("Unable to update the resource. Please try again.");

                    },

                    complete: function() {

                        $("#" + resource + "Button").prop("disabled", false);

                    }
                });
            }

            // Increase oxygen when the Oxygen button is clicked.
            $("#oxygenButton").click(function() {
                increaseResource("oxygen");
            });

            // Increase energy when the Energy button is clicked.
            $("#energyButton").click(function() {
                increaseResource("energy");
            });

            // Increase food when the Food button is clicked.
            $("#foodButton").click(function() {
                increaseResource("food");
            });

            // Show or hide station status.
            $("#statusButton").click(function() {

                $("#stationStatus").slideToggle();

                if ($("#stationStatus").is(":visible")) {

                    $("#statusButton").text("Hide Station Status");

                } else {

                    $("#statusButton").text("Show Station Status");

                }
            });

        });

    </script>

</body>
</html>
