# Weather Report App

A small weather dashboard built with HTML, CSS, JavaScript, and PHP.
It fetches live weather data from the OpenWeatherMap API and can store
weather records in a MySQL database for later viewing.

## Features

- Search weather by city name
- Toggle between Celsius and Fahrenheit
- View current conditions, feels-like temperature, humidity, wind speed, and pressure
- Show a past-weather table from a PHP/MySQL backend
- Responsive card-based UI with temperature-based background colors

## Project Files

- `Baiju Pandit.html` - main weather dashboard
- `Baiju_Pandit.js` - client-side weather logic
- `Baiju_pandit.css` - extra styling for the app
- `insert_weather_data.php` - inserts or updates weather data in MySQL
- `past.php` - displays stored weather history

## Requirements

- A modern web browser
- PHP 7+ or newer
- MySQL or MariaDB
- Internet access for the OpenWeatherMap API and external fonts/icons

## Setup

### 1. Place the project in a PHP-capable web server

Run the files through a local server such as XAMPP, WAMP, MAMP, Laragon, or the PHP built-in server.
Opening the HTML file directly in the browser may work for the frontend, but the PHP pages require a server.

### 2. Configure the database

Create a database named `weather_data`, then create a table like this:

```sql
CREATE TABLE weather_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATETIME NOT NULL,
    city VARCHAR(100) NOT NULL,
    temp_c DECIMAL(10,2) NOT NULL,
    wind_kph DECIMAL(10,2) NOT NULL,
    humidity DECIMAL(10,2) NOT NULL,
    description VARCHAR(255) NOT NULL
);
```

### 3. Update database credentials if needed

In `insert_weather_data.php` and `past.php`, update the MySQL host, username, password, and database name if your local setup uses different values.

### 4. Verify the OpenWeatherMap API key

The current API key is hardcoded in `Baiju_Pandit.js`. If you want to use your own key, replace the `API_KEY` value in that file.

## Running the App

### Frontend

Open `Baiju Pandit.html` through your local server.

### Past weather page

Use the "View Past Weather Data" button from the main page, or open `past.php` directly through the server.

## Notes

- The app defaults to `Kolar` when it loads.
- The current code has a filename mismatch in `past.php`:
  - the "BACK TO HOME" button points to `Baiju_Kumar_Pandit.html`
  - the actual main file in this repo is `Baiju Pandit.html`
- `Baiju_pandit.css` contains styling that overlaps with inline styles in the HTML file.
- `insert_weather_data.php` expects JSON input with these fields:
  - `city`
  - `temp_c`
  - `wind_kph`
  - `humidity`
  - `description`

## Example JSON Payload

```json
{
  "city": "Kolar",
  "temp_c": 28.5,
  "wind_kph": 11.2,
  "humidity": 74,
  "description": "clear sky"
}
```

## Troubleshooting

- If weather data does not load, check the browser console for API errors.
- If `past.php` shows no data, confirm the database exists and the `weather_data` table has rows for the selected city.
- If PHP pages fail to load, make sure you are visiting them through `http://localhost/...` and not via `file://`.

