
<?php
// Start the session so we can identify the user.
session_start();

// For this assignment, use a default username if nobody is logged in.
$username = $_SESSION["username"] ?? "Commander";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Station Dashboard | Orbital Command</title>

    <!-- Load the website stylesheet. -->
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

        .status {
            background-color: #1E304B;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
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
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
        <p>Monitor your station and keep your crew safe.</p>

        <!-- Station resource information -->
        <h2>Station Resources</h2>

        <div class="resource-container">

            <div class="resource-card">
                <h3>Oxygen</h3>
                <p id="oxygen">85%</p>
                <button id="oxygenButton">Increase Oxygen</button>
            </div>

            <div class="resource-card">
                <h3>Energy</h3>
                <p id="energy">72%</p>
                <button id="energyButton">Increase Energy</button>
            </div>

            <div class="resource-card">
                <h3>Food</h3>
                <p id="food">90%</p>
                <button id="foodButton">Increase Food</button>
            </div>

            <div class="resource-card">
                <h3>Crew Members</h3>
                <p>12</p>
            </div>

        </div>

        <!-- Station status section -->
        <div class="status">

            <h2>Station Status</h2>

            <p id="stationStatus">
                All station systems are operating normally.
            </p>

            <button id="statusButton">Hide Station Status</button>

        </div>

    </main>

    <footer>
        <p>&copy; 2026 Orbital Command</p>
    </footer>


    <!-- jQuery code for interactive dashboard features -->
    <script>

        // Wait until the webpage is fully loaded before running jQuery.
        $(document).ready(function() {

            // When the Oxygen button is clicked, increase oxygen by 5%.
            $("#oxygenButton").click(function() {

                // Get the current oxygen percentage from the page.
                let oxygen = parseInt($("#oxygen").text());

                // Increase the oxygen amount by 5, but do not exceed 100.
                oxygen = Math.min(oxygen + 5, 100);

                // Update the oxygen percentage displayed on the page.
                $("#oxygen").text(oxygen + "%");

            });

            // When the Energy button is clicked, increase energy by 5%.
            $("#energyButton").click(function() {

                // Get the current energy percentage from the page.
                let energy = parseInt($("#energy").text());

                // Increase the energy amount by 5, but do not exceed 100.
                energy = Math.min(energy + 5, 100);

                // Update the energy percentage displayed on the page.
                $("#energy").text(energy + "%");

            });

            // When the Food button is clicked, increase food by 5%.
            $("#foodButton").click(function() {

                // Get the current food percentage from the page.
                let food = parseInt($("#food").text());

                // Increase the food amount by 5, but do not exceed 100.
                food = Math.min(food + 5, 100);

                // Update the food percentage displayed on the page.
                $("#food").text(food + "%");

            });

            // When the status button is clicked, show or hide the station status.
            $("#statusButton").click(function() {

                // Use the jQuery slideToggle effect to show or hide the status.
                $("#stationStatus").slideToggle();

                // Check whether the status is currently visible.
                if ($("#stationStatus").is(":visible")) {

                    // Change the button text to indicate that it can hide the status.
                    $("#statusButton").text("Hide Station Status");

                } else {

                    // Change the button text to indicate that it can show the status.
                    $("#statusButton").text("Show Station Status");

                }

            });

        });

    </script>

</body>
</html>
