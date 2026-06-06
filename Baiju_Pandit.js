// State variables for current city and units
let currCity = "Kolar";
let units = "metric";

// Select DOM elements
const city = document.querySelector(".weather__city");
const datetime = document.querySelector(".weather__datetime");
const weatherForecast = document.querySelector('.weather__forecast');
const weatherTemperature = document.querySelector(".weather__temperature");
const weatherIcon = document.querySelector(".weather__icon");
const weatherRealFeel = document.querySelector(".weather__realfeel-value");
const weatherHumidity = document.querySelector(".weather__humidity-value");
const weatherPressure = document.querySelector(".weather__pressure-value");
const weatherWind = document.querySelector(".weather__wind-value");
const searchForm = document.querySelector(".weather__search");
const searchInput = document.querySelector(".weather__searchform");
const searchButton = document.querySelector(".weather__searchbutton");
const celsiusBtn = document.querySelector(".weather_unit_celsius");
const fahrenheitBtn = document.querySelector(".weather_unit_fahrenheit");

// API Key
const API_KEY = '4fb8fb79d572fd2a0d2cb660ad52426e';

// Event listeners
searchForm.addEventListener('submit', handleSearch);
searchButton.addEventListener('click', handleSearch);
celsiusBtn.addEventListener('click', () => setUnit("metric"));
fahrenheitBtn.addEventListener('click', () => setUnit("imperial"));

// Handle search
function handleSearch(e) {
    e.preventDefault();
    currCity = searchInput.value.trim();
    if (currCity) getWeather();
    searchInput.value = "";
}

// Set unit and update weather
function setUnit(newUnit) {
    if (units !== newUnit) {
        units = newUnit;
        getWeather();
    }
}

// Fetch weather data from the API
async function getWeather() {
    try {
        const response = await fetch(`https://api.openweathermap.org/data/2.5/weather?q=${currCity}&appid=${API_KEY}&units=${units}`);
        if (!response.ok) throw new Error('City not found');
        const data = await response.json();
        displayWeatherData(data);
    } catch (error) {
        console.error('There was an error:', error);
        displayError();
    }
}

// Display weather data on the webpage
function displayWeatherData(data) {
    city.textContent = `${data.name}, ${convertCountryCode(data.sys.country)}`;
    datetime.textContent = convertTimeStamp(data.dt, data.timezone);
    weatherForecast.textContent = data.weather[0].description;
    weatherTemperature.innerHTML = `${data.main.temp.toFixed(1)}&deg;${units === 'metric' ? 'C' : 'F'}`;
    weatherIcon.innerHTML = `<img src="${getWeatherIconUrl(data.weather[0].icon)}" alt="Weather icon" />`;
    weatherRealFeel.textContent = `${data.main.feels_like.toFixed(1)}°${units === 'metric' ? 'C' : 'F'}`;
    weatherHumidity.textContent = `${data.main.humidity}%`;
    weatherPressure.textContent = `${data.main.pressure} hPa`;
    weatherWind.textContent = units === 'metric' ? `${data.wind.speed.toFixed(1)} m/s` : `${(data.wind.speed * 2.237).toFixed(1)} mph`;

    // Change background gradient based on temperature
    setBackgroundGradient(data.main.temp);
}

// Display error message when city is not found
function displayError() {
    city.textContent = 'City not found';
    [datetime, weatherForecast, weatherTemperature, weatherIcon, weatherRealFeel, weatherHumidity, weatherPressure, weatherWind].forEach(el => el.textContent = '');
}

// Convert timestamp to local time considering the timezone
function convertTimeStamp(timestamp, timezone) {
    const date = new Date((timestamp + timezone) * 1000);
    const options = {
        weekday: "long",
        day: "numeric",
        month: "long",
        year: "numeric",
        hour: "numeric",
        minute: "numeric",
        timeZone: "UTC",
        hour12: true
    };
    return date.toLocaleString("en-US", options);
}

// Convert country code to country name
function convertCountryCode(country) {
    let regionNames = new Intl.DisplayNames(["en"], { type: "region" });
    return regionNames.of(country);
}

// Get weather icon URL
function getWeatherIconUrl(iconCode) {
    return `http://openweathermap.org/img/wn/${iconCode}@2x.png`;
}

// Set background gradient based on temperature
function setBackgroundGradient(temperature) {
    let color1, color2;
    if (temperature < 0) {
        color1 = '#7EB6FF';
        color2 = '#5D7EFF';
    } else if (temperature < 10) {
        color1 = '#89CFF0';
        color2 = '#6495ED';
    } else if (temperature < 20) {
        color1 = '#98FB98';
        color2 = '#3CB371';
    } else if (temperature < 30) {
        color1 = '#FFFF00';
        color2 = '#FFA500';
    } else {
        color1 = '#FF6347';
        color2 = '#FF4500';
    }
    document.body.style.background = `linear-gradient(135deg, ${color1}, ${color2})`;
}

// Fetch weather data when the page loads
window.addEventListener('load', getWeather);

// Add shake animation to search input on empty submission
searchForm.addEventListener('submit', (e) => {
    if (searchInput.value.trim() === '') {
        e.preventDefault();
        searchInput.classList.add('shake');
        setTimeout(() => searchInput.classList.remove('shake'), 500);
    }
});

// Add loading indicator
function showLoading() {
    weatherIcon.innerHTML = '<div class="loading"></div>';
}

function hideLoading() {
    weatherIcon.innerHTML = '';
}

// Update getWeather function to show/hide loading
async function getWeather() {
    showLoading();
    try {
        const response = await fetch(`https://api.openweathermap.org/data/2.5/weather?q=${currCity}&appid=${API_KEY}&units=${units}`);
        if (!response.ok) throw new Error('City not found');
        const data = await response.json();
        displayWeatherData(data);
    } catch (error) {
        console.error('There was an error:', error);
        displayError();
    } finally {
        hideLoading();
    }
}