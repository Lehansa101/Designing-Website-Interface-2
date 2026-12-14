<?php
// Connect to the Orbital Command database.
require_once "database.php";

// Only allow POST requests.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: emergencies.php");
    exit;
}

// Get the emergency action from the form.
$action = $_POST["action"] ?? "";
$emergencyID = isset($_POST["emergency_id"]) ? (int)$_POST["emergency_id"] : 0;

// Define the emergencies and the resources they affect.
$emergencyTypes = [
    "oxygen" => [
        "name" => "Oxygen Leak",
        "description" => "An oxygen leak has been detected in the station.",
        "resource" => "oxygen"
    ],
    "power" => [
        "name" => "Power Failure",
        "description" => "A power failure has reduced the station's energy supply.",
        "resource" => "energy"
    ],
    "food" => [
        "name" => "Food Shortage",
        "description" => "A food shortage has affected the station's supplies.",
        "resource" => "food"
    ]
];

// Simulate a new emergency.
if ($action === "simulate") {

    // Check that the selected emergency type is valid.
    $type = $_POST["emergency_type"] ?? "";

    if (!isset($emergencyTypes[$type])) {
        die("Invalid emergency type.");
    }

    $emergency = $emergencyTypes[$type];
    $resource = $emergency["resource"];

    // Check whether this emergency is already active.
    $check = $connection->prepare(
        "SELECT id FROM emergencies WHERE emergency_name = ? AND status = 'Active' LIMIT 1"
    );

    $check->bind_param("s", $emergency["name"]);
    $check->execute();
    $existingEmergency = $check->get_result();

    if ($existingEmergency->num_rows > 0) {
        $check->close();
        $connection->close();
        header("Location: emergencies.php?message=already_active");
        exit;
    }

    $check->close();

    // Reduce the affected resource by 15 points.
    $update = $connection->query(
        "UPDATE resources SET $resource = GREATEST($resource - 15, 0) LIMIT 1"
    );

    if (!$update) {
        die("Could not update the station resources.");
    }

    // Save the emergency in the database.
    $insert = $connection->prepare(
        "INSERT INTO emergencies (emergency_name, description, status)
         VALUES (?, ?, 'Active')"
    );

    $insert->bind_param(
        "ss",
        $emergency["name"],
        $emergency["description"]
    );

    if (!$insert->execute()) {
        die("Could not save the emergency.");
    }

    $insert->close();

// Resolve an active emergency.
} elseif ($action === "resolve") {

    // Find the selected active emergency.
    $find = $connection->prepare(
        "SELECT emergency_name FROM emergencies WHERE id = ? AND status = 'Active' LIMIT 1"
    );

    $find->bind_param("i", $emergencyID);
    $find->execute();
    $result = $find->get_result();
    $emergencyRow = $result->fetch_assoc();
    $find->close();

    if (!$emergencyRow) {
        $connection->close();
        header("Location: emergencies.php?message=not_found");
        exit;
    }

    // Match the emergency to its affected resource.
    $resource = null;

    foreach ($emergencyTypes as $type) {
        if ($type["name"] === $emergencyRow["emergency_name"]) {
            $resource = $type["resource"];
            break;
        }
    }

    if ($resource === null) {
        die("Unknown emergency type.");
    }

    // Restore 15 points to the affected resource.
    $update = $connection->query(
        "UPDATE resources SET $resource = LEAST($resource + 15, 100) LIMIT 1"
    );

    if (!$update) {
        die("Could not restore the station resources.");
    }

    // Mark the emergency as resolved.
    $resolve = $connection->prepare(
        "UPDATE emergencies SET status = 'Resolved' WHERE id = ? AND status = 'Active'"
    );

    $resolve->bind_param("i", $emergencyID);
    $resolve->execute();
    $resolve->close();

} else {
    $connection->close();
    die("Invalid emergency action.");
}

// Close the database connection.
$connection->close();

// Return to the emergencies page.
header("Location: emergencies.php?message=success");
exit;
?>
