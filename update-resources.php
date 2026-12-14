<?php
// Connect to the Orbital Command database.
require_once "database.php";

// Check which resource the user wants to increase.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["resource"])) {

    // Get the resource name from the request.
    $resource = $_POST["resource"];

    // Only allow oxygen, energy, and food to be updated.
    $allowedResources = ["oxygen", "energy", "food"];

    if (in_array($resource, $allowedResources, true)) {

        // Increase the selected resource by 5 without exceeding 100.
        $sql = "UPDATE resources
                SET $resource = LEAST($resource + 5, 100)
                LIMIT 1";

        // Run the database update.
        if ($connection->query($sql)) {

            // Retrieve the updated resource value.
            $result = $connection->query("SELECT $resource FROM resources LIMIT 1");
            $row = $result->fetch_assoc();

            // Return the updated value as JSON.
            echo json_encode([
                "success" => true,
                "value" => (int)$row[$resource]
            ]);

        } else {

            // Return an error if the update fails.
            echo json_encode([
                "success" => false,
                "message" => "Could not update the resource."
            ]);
        }

    } else {

        // Reject resource names that are not allowed.
        echo json_encode([
            "success" => false,
            "message" => "Invalid resource."
        ]);
    }

} else {

    // Reject requests that are not POST requests.
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
}

// Close the database connection.
$connection->close();
?>
