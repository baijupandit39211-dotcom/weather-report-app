<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Previous Week Data</title>
    <style>
        body {
            background-color: black;
            color: #00468B;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }

        h1 {
            color: black;
            margin-top: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            text-align: left;
            padding: 8px;
            background-color: #87CEFA;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        th {
            background-color: darkblue;
            color: white;
        }

        .weather-app {
            background-color: #00468B;
            border: antiquewhite;
            color: black;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: large;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 24px;
            margin-top: -10rem;
        }

        form button[type="submit"] {
            background-color: #00468B;
            border: none;
            color: white;
            padding: 10px;
            text-align: center;
            display: inline-block;
            font-size: 12px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <button class="weather-app" onclick="location.href='Baiju_Kumar_Pandit.html'">BACK TO HOME</button>
        <h1>PAST WEATHER DATA</h1>

        <table id="weather-data-table">
            <tr>
                <th>Date Time</th>
                <th>City Name</th>
                <th>Temperature (°C)</th>
                <th>Wind (km/h)</th>
                <th>Humidity (%)</th>
                <th>Description</th>
            </tr>

            <?php
            // Error reporting for debugging
            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            // Database credentials
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "weather_data";

            // Create a connection to the database
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check the connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Specify the city and time range
            $city = "Kolar"; // Update as per the city you need
            $sevenDaysAgo = date('Y-m-d H:i:s', strtotime('-7 days'));

            // SQL query to retrieve the weather data
            $sql = "SELECT * FROM weather_data WHERE city='$city' AND date >= '$sevenDaysAgo' ORDER BY date DESC";
            $result = $conn->query($sql);

            // Check if the query returned any results
            if ($result->num_rows > 0) {
                // Loop through the results and output them in the table
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['city'] . "</td>";
                    echo "<td>" . $row['temp_c'] . "</td>";
                    echo "<td>" . $row['wind_kph'] . "</td>";
                    echo "<td>" . $row['humidity'] . "</td>";
                    echo "<td>" . $row['description'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No weather data found for the past seven days in " . $city . "</td></tr>";
            }

            // Close the database connection
            $conn->close();
            ?>
        </table>
    </div>
</body>

</html>
