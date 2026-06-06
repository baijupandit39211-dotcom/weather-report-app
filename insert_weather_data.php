<?php
// Retrieve POST data
$data = json_decode(file_get_contents("php://input"), true);

// Connect to your database
$servername = "localhost"; // Replace with your database server name
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "weather_data"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // If connection fails, print error message and stop execution
    die("Connection failed: " . $conn->connect_error);
}

// Check if there is existing data for today's date and the given city
$today = date('Y-m-d'); // Get today's date in YYYY-MM-DD format
$city = $data['city']; // Extract 'city' from POST data

// Prepare and execute SQL statement to count existing records
$stmt = $conn->prepare("SELECT COUNT(*) FROM weather_data WHERE DATE(date) = ? AND city = ?");
$stmt->bind_param("ss", $today, $city); // Bind parameters to the prepared statement
$stmt->execute(); // Execute the prepared statement
$stmt->bind_result($count); // Bind result variables
$stmt->fetch(); // Fetch the result into $count variable
$stmt->close(); // Close the prepared statement

// Determine whether to update or insert data based on existing records
if ($count > 0) {
    // Update existing data if records exist for today's date and city
    $stmt = $conn->prepare("UPDATE weather_data SET temp_c = ?, wind_kph = ?, humidity = ?, description = ? WHERE DATE(date) = ? AND city = ?");
    $stmt->bind_param("dddsss", $temp_c, $wind_kph, $humidity, $description, $today, $city); // Bind parameters for update statement
} else {
    // Insert new data if no records exist for today's date and city
    $stmt = $conn->prepare("INSERT INTO weather_data (date, city, temp_c, wind_kph, humidity, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssddds", $date, $city, $temp_c, $wind_kph, $humidity, $description); // Bind parameters for insert statement
}

// Set parameters for SQL statement
$date = date('Y-m-d H:i:s'); // Current date and time in YYYY-MM-DD HH:MM:SS format
$temp_c = $data['temp_c']; // Extract 'temp_c' from POST data
$wind_kph = $data['wind_kph']; // Extract 'wind_kph' from POST data
$humidity = $data['humidity']; // Extract 'humidity' from POST data
$description = $data['description']; // Extract 'description' from POST data

// Execute the prepared statement
$stmt->execute(); // Execute the prepared statement

// Close statement and connection
$stmt->close(); // Close the prepared statement
$conn->close(); // Close the database connection

// Return success response
echo json_encode(array("status" => "success")); // Return JSON-encoded success response
?>
