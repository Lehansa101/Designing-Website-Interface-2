<?php
// Start the session so the website can recognize the user.
session_start();

// Set a default username for visitors who are not logged in.
$username = $_SESSION["username"] ?? "Commander";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Set the character encoding for the webpage. -->
    <meta charset="UTF-8">

    <!-- Make the website responsive on different screen sizes. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Set the browser tab title. -->
    <title>Orbital Command | Home</title>

    <!-- Load the jQuery library. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        /* Set the overall appearance of the webpage. */
        body {
            background-color: #101827;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* Style the website navigation header. */
        header {
            background-color: #17263D;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        /* Style the website name. */
        header h2 {
            color: #63B8FF;
            margin: 0;
        }

        /* Style the navigation links. */
        nav a {
            color: white;
            text-decoration: none;
            margin: 12px;
            font-size: 15px;
        }

        /* Change navigation link color when hovered over. */
        nav a:hover {
            color: #63B8FF;
        }

        /* Create the main homepage welcome section. */
        .hero {
            text-align: center;
            padding: 100px 20px;
            max-width: 900px;
            margin: auto;
        }

        /* Style the main homepage heading. */
        .hero h1 {
            font-size: 45px;
            color: #63B8FF;
            margin-bottom: 15px;
        }

        /* Style the homepage description. */
        .hero p {
            color: #C4D4E8;
            font-size: 18px;
            line-height: 1.7;
        }

        /* Style the commander welcome message. */
        .commander {
            color: #65DB9A;
            font-size: 20px;
            font-weight: bold;
        }

        /* Style the main dashboard button. */
        .start-button {
            display: inline-block;
            background-color: #2879C7;
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 7px;
            margin-top: 25px;
            font-size: 16px;
        }

        /* Add a hover effect to the dashboard button. */
        .start-button:hover {
            background-color: #459CEB;
        }

        /* Create the information section below the welcome area. */
        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 30px;
        }

        /* Style each information card. */
        .feature-card {
            background-color: #1E304B;
            border: 1px solid #3475B8;
            border-radius: 10px;
            padding: 25px;
            width: 220px;
            text-align: center;
        }

        /* Style the feature card headings. */
        .feature-card h3 {
            color: #63B8FF;
        }

        /* Style the footer. */
        footer {
            text-align: center;
            padding: 20px;
            color: #9BAFC8;
            margin-top: 40px;
        }

        /* Adjust the homepage for smaller screens. */
        @media (max-width: 600px) {
            .hero h1 {
                font-size: 32px;
            }

            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                display: inline-block;
                margin: 8px;
            }
        }
    </style>
</head>

<body>

    <!-- Website header and navigation menu. -->
    <header>
        <h2>ORBITAL COMMAND</h2>

        <nav>
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="resources.php">Resources</a>
            <a href="emergencies.php">Emergencies</a>
            <a href="station-status.php">Station Status</a>
        </nav>
    </header>

    <!-- Main welcome section of the homepage. -->
    <section class="hero">

        <p class="commander">
            Welcome, Commander <?php echo htmlspecialchars($username); ?>!
        </p>

        <h1>WELCOME TO ORBITAL COMMAND</h1>

        <p>
            Your mission is to manage a space station,
            protect your crew, and maintain essential
            resources while exploring the challenges
            of life beyond Earth.
        </p>

        <p>
            Monitor oxygen, energy, food supplies,
            crew information, and station conditions
            through your personal command center.
        </p>

        <!-- Take the user to the station dashboard. -->
        <a href="dashboard.php" class="start-button">
            Enter Command Center
        </a>

    </section>

    <!-- Introduce the main features of the application. -->
    <section class="features">

        <div class="feature-card">
            <h3>Resource Management</h3>
            <p>Monitor and maintain your station's essential supplies.</p>
        </div>

        <div class="feature-card">
            <h3>Crew Management</h3>
            <p>Keep track of your crew members and their safety.</p>
        </div>

        <div class="feature-card">
            <h3>Emergency Response</h3>
            <p>Respond to unexpected situations and protect your station.</p>
        </div>

        <div class="feature-card">
            <h3>Station Monitoring</h3>
            <p>View live station information and monitor system conditions.</p>
        </div>

    </section>

    <!-- Website footer. -->
    <footer>
        <p>&copy; 2026 Orbital Command | Space Station Management System</p>
    </footer>

</body>
</html>