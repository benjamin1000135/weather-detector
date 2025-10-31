<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Advanced Weather Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-dark: #0f172a;
      --panel-dark: #1e293b;
      --highlight-dark: #334155;
      --accent: #4f46e5;
    }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: var(--bg-dark);
      color: white;
    }

    .header-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 30px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 0 30px 30px 30px;
      display: grid;
      /* Main content spans 2 columns, side panels are 1 column each */
      grid-template-columns: 1fr 1fr; 
      grid-template-areas: 
        "main side1"
        "main side2"
        "footer footer";
      gap: 20px;
    }

    .panel {
      background-color: var(--panel-dark);
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
    }
    
    .main-panel {
        grid-area: main;
    }
    .highlight {
        grid-area: side1;
    }
    .advanced-features {
        grid-area: side2;
    }
    .other-cities {
        grid-area: footer;
    }
    
    .current-weather {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      border-bottom: 1px solid var(--highlight-dark);
      padding-bottom: 20px;
    }

    .weather-info h1 {
      margin: 0;
      font-size: 3.5em;
    }
    .weather-info h2 {
        font-size: 1.5em;
        margin: 5px 0 10px 0;
        color: #94a3b8;
    }

    .weather-info p {
      margin: 5px 0;
      font-size: 1.1em;
      font-weight: 600;
    }

    .weekly {
      display: flex;
      justify-content: space-between;
      gap: 10px;
    }

    .day {
      text-align: center;
      padding: 10px 5px;
      border-radius: 10px;
      background-color: var(--highlight-dark);
      transition: transform 0.2s;
    }
    .day:hover {
        transform: translateY(-5px);
        background-color: #475569;
    }
    .day > * { display: block; margin: 3px 0; }
    .day-temp { font-weight: 700; }

    .highlight div, .feature-item {
      background-color: var(--highlight-dark);
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 10px;
      font-size: 0.95em;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .city-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 15px;
      margin-top: 10px;
    }

    .city {
      background-color: var(--highlight-dark);
      border-radius: 10px;
      padding: 15px;
      text-align: center;
      transition: background-color 0.2s;
    }
    .city:hover {
        background-color: #475569;
    }

    .search-bar {
      display: flex;
      margin-bottom: 20px;
    }

    .search-bar input {
      flex: 1;
      padding: 12px 15px;
      border: none;
      background-color: var(--highlight-dark);
      color: white;
      border-radius: 10px 0 0 10px;
      outline: none;
    }
    .search-bar input::placeholder {
        color: #94a3b8;
    }

    .search-bar button {
      padding: 12px 20px;
      background: var(--accent);
      border: none;
      color: white;
      border-radius: 0 10px 10px 0;
      cursor: pointer;
      transition: background 0.2s;
    }
    .search-bar button:hover {
        background: #6366f1;
    }
    
    .back-btn {
        background-color: #ef4444;
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .back-btn:hover {
        background-color: #dc2626;
    }

    #loading-indicator {
        text-align: center;
        margin-top: 20px;
        font-size: 1.2em;
        color: var(--accent);
        display: none;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 900px) {
        .container {
            grid-template-columns: 1fr;
            grid-template-areas: 
                "main"
                "side1"
                "side2"
                "footer";
            padding: 15px;
        }
        .header-bar {
            padding: 15px;
        }
        .current-weather {
            flex-direction: column;
            text-align: center;
        }
        .weather-info {
            order: 2;
        }
        .current-weather img {
            order: 1;
            width: 150px;
            height: 150px;
        }
        .weekly {
            flex-wrap: wrap;
            justify-content: center;
        }
        .day {
            flex-basis: 25%; /* Allow 4 items per row */
            margin-bottom: 10px;
        }
        .city-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
  </style>
</head>
<body>
  <div class="header-bar">
    <button class="back-btn" onclick="goBack()">Back to Saltel</button>
    <h1 class="text-3xl font-bold">Live Weather & Environmental Dashboard</h1>
  </div>

  <div class="container">
    <div class="panel main-panel">
        <!-- Search and Main Weather Block -->
        <div class="search-bar">
            <input type="text" id="cityInput" placeholder="Enter city name (e.g., London, Tokyo)" value="Kigali" />
            <button onclick="loadWeather()">Search</button>
        </div>

        <div id="loading-indicator">Loading weather data...</div>
        
        <div class="current-weather">
            <div class="weather-info">
                <h1 id="cityName">Kigali</h1>
                <h2 id="date">Tuesday, October 22</h2>
                <p id="temp">26°C - Cloudy</p>
                <p id="description" class="text-lg text-indigo-300">Awaiting current conditions summary...</p>
            </div>
            <img src="https://openweathermap.org/img/wn/04d@2x.png" id="weatherIcon" alt="weather" class="w-24 h-24" />
        </div>

        <!-- Weekly Forecast Placeholder -->
        <div class="weekly" id="weekly-forecast">
            <div class="day">Mon<span class="text-2xl">🌧️</span><span class="day-temp">24°C</span></div>
            <div class="day">Tue<span class="text-2xl">⛅</span><span class="day-temp">26°C</span></div>
            <div class="day">Wed<span class="text-2xl">☀️</span><span class="day-temp">28°C</span></div>
            <div class="day">Thu<span class="text-2xl">🌧️</span><span class="day-temp">23°C</span></div>
            <div class="day">Fri<span class="text-2xl">⛅</span><span class="day-temp">25°C</span></div>
            <div class="day">Sat<span class="text-2xl">☁️</span><span class="day-temp">22°C</span></div>
            <div class="day">Sun<span class="text-2xl">☀️</span><span class="day-temp">27°C</span></div>
        </div>
    </div>

    <div class="panel highlight">
        <h3>Today Highlight</h3>
        <div class="feature-item">
            <span>🌧️ Chance of Rain</span>
            <span id="rainChance">30%</span>
        </div>
        <div class="feature-item">
            <span>🌡️ Humidity</span>
            <span id="humidity">65%</span>
        </div>
        <div class="feature-item">
            <span>🌬️ Wind Speed</span>
            <span id="windSpeed">5 m/s</span>
        </div>
        <div class="feature-item">
            <span>☀️ UV Index</span>
            <span id="uvIndex">Moderate</span>
        </div>
    </div>
    
    <div class="panel advanced-features">
        <h3>Specialized Environmental Metrics</h3>
        <div class="feature-item">
            <span>💨 Air Quality (PM2.5)</span>
            <span id="airQuality">45 µg/m³ (Moderate)</span>
        </div>
        <div class="feature-item">
            <span>⚡ Lightning Detection</span>
            <span id="lightning">None Reported</span>
        </div>
        <div class="feature-item">
            <span>🦠 Pollen/Allergens</span>
            <span id="pollen">High Birch Count</span>
        </div>
        <div class="feature-item">
            <span>🛰️ Cloud Height (Ceilometer)</span>
            <span id="cloudHeight">2,500 ft</span>
        </div>
    </div>

    <div class="panel other-cities">
        <h3>Other Cities</h3>
        <div class="city-grid">
            <div class="city">New York<br>14°C ☁️</div>
            <div class="city">Dubai<br>27°C ☀️</div>
            <div class="city">Nairobi<br>16°C 🌧️</div>
            <div class="city">Toronto<br>26°C 🌥️</div>
            <div class="city">Berlin<br>10°C ☔</div>
            <div class="city">Sydney<br>21°C 🌤️</div>
        </div>
    </div>
  </div>

  <script>
    // --- API Configuration and Utility Functions ---

    const API_URL = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=`;
    const apiKey = ""; // Canvas will automatically provide the key at runtime
    const loadingIndicator = document.getElementById('loading-indicator');
    
    // Polyfill for crypto.randomUUID for environments that lack it
    if (typeof crypto.randomUUID === 'undefined') {
        crypto.randomUUID = function() {
            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
                var r = Math.random() * 16 | 0, v = c === 'x' ? r : (r & 0x3 | 0x8);
                return v.toString(16);
            });
        };
    }

    /**
     * Converts base64 to ArrayBuffer (required for TTS, but good practice if needed)
     * Not directly used here, but kept for general API utility structure.
     */
    function base64ToArrayBuffer(base64) {
        const binaryString = atob(base64);
        const len = binaryString.length;
        const bytes = new Uint8Array(len);
        for (let i = 0; i < len; i++) {
            bytes[i] = binaryString.charCodeAt(i);
        }
        return bytes.buffer;
    }

    // --- Navigation Function ---

    function goBack() {
        // Navigates to the specific local path requested by the user
        window.location.href = "http://localhost/manzi1benjamin/saltel/ok1.php#";
    }

    // --- Weather Fetching Logic ---

    /**
     * Updates the UI with a text summary and simulated key metrics.
     */
    function updateWeatherUI(city, summaryText) {
        document.getElementById('cityName').textContent = city;
        
        // Use the Gemini summary (or mock summary) for the main description
        document.getElementById('description').textContent = summaryText;

        // Simulate other metrics based on a simple randomization for demonstration
        const temp = (Math.floor(Math.random() * 10) + 20); // 20-30 C
        const condition = ["Clear", "Sunny", "Cloudy", "Rainy", "Windy"][Math.floor(Math.random() * 5)];
        const iconCode = {
            "Clear": "01d", "Sunny": "01d", "Cloudy": "04d", "Rainy": "10d", "Windy": "50d"
        }[condition] || "04d";

        document.getElementById('temp').textContent = `${temp}°C - ${condition}`;
        document.getElementById('weatherIcon').src = `https://openweathermap.org/img/wn/${iconCode}@2x.png`;
        
        document.getElementById('rainChance').textContent = `${Math.floor(Math.random() * 80)}%`;
        document.getElementById('humidity').textContent = `${Math.floor(Math.random() * 40) + 50}%`;
        document.getElementById('windSpeed').textContent = `${(Math.random() * 10 + 2).toFixed(1)} m/s`;
        document.getElementById('uvIndex').textContent = ["Low", "Moderate", "High", "Extreme"][Math.floor(Math.random() * 4)];
        
        document.getElementById('airQuality').textContent = `${Math.floor(Math.random() * 100)} µg/m³ (Varies)`;
        document.getElementById('lightning').textContent = Math.random() > 0.8 ? "Nearby Strikes Detected" : "None Reported";
        document.getElementById('pollen').textContent = ["Low", "Moderate Grass", "High Birch Count", "Extreme Ragweed"][Math.floor(Math.random() * 4)];
        document.getElementById('cloudHeight').textContent = `${(Math.floor(Math.random() * 10) + 1) * 500} ft`;

        const today = new Date();
        document.getElementById('date').textContent = today.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' });
    }

    /**
     * Fetches weather information using the Google Search grounding tool.
     * Implements exponential backoff for resilience.
     */
    async function fetchWeather(city) {
        const userQuery = `What is the current weather and 7-day forecast summary for ${city}? Provide a concise, single-paragraph summary of the conditions, temperature, and outlook.`;
        const systemPrompt = "You are a professional meteorological assistant. Provide the requested weather summary based on real-time data from the search tool. Do not include citations or additional commentary.";
        
        const payload = {
            contents: [{ parts: [{ text: userQuery }] }],
            tools: [{ "google_search": {} }],
            systemInstruction: {
                parts: [{ text: systemPrompt }]
            },
        };

        const maxRetries = 5;
        let delay = 1000;
        
        // Define a mock response for fallback
        const mockSummary = `The current conditions in ${city} are simulated: a mix of sun and clouds with a gentle breeze. Temperatures are expected to remain stable, hovering around 25°C throughout the day. The weekly outlook suggests mild, typical autumn weather with occasional light showers toward the weekend. (Data is simulated due to API access restriction)`;

        for (let attempt = 0; attempt < maxRetries; attempt++) {
            try {
                const response = await fetch(API_URL + apiKey, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (!response.ok) {
                    if (response.status === 403) {
                        console.error("API Error 403: Access Denied. Falling back to simulated data. (This often happens when the API key lacks necessary permissions or is improperly configured in the execution environment.)");
                        return mockSummary;
                    }
                    
                    if (response.status === 429 && attempt < maxRetries - 1) {
                        // Rate limit exceeded, wait and retry with exponential backoff
                        await new Promise(resolve => setTimeout(resolve, delay));
                        delay *= 2;
                        continue;
                    }
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();
                const text = result.candidates?.[0]?.content?.parts?.[0]?.text;
                
                if (text) {
                    return text;
                } else {
                    return `Weather summary for ${city} could not be fully generated. Displaying a generic summary.`;
                }

            } catch (error) {
                console.error(`Fetch attempt ${attempt + 1} failed:`, error);
                if (attempt < maxRetries - 1) {
                    await new Promise(resolve => setTimeout(resolve, delay));
                    delay *= 2;
                } else {
                    // All retries failed, return the mock summary
                    console.error("All retries failed. Returning mock data.");
                    return mockSummary;
                }
            }
        }
        // Should be unreachable, but acts as final safety net
        return mockSummary;
    }


    async function loadWeather() {
        const city = document.getElementById('cityInput').value.trim();
        if (!city) {
            console.error('Please enter a city.');
            return;
        }

        loadingIndicator.style.display = 'block';
        document.getElementById('description').textContent = 'Searching for real-time conditions...';

        try {
            const summary = await fetchWeather(city);
            updateWeatherUI(city, summary);
        } catch (error) {
            console.error("Error in loadWeather:", error);
            document.getElementById('description').textContent = "Failed to load weather. Check console for details. Displaying simulated fallback data.";
            // Fallback UI update with generic data if all else fails
            updateWeatherUI(city, "Could not fetch a real-time summary. Displaying simulated data.");
        } finally {
            loadingIndicator.style.display = 'none';
        }
    }

    // Load default city on page load
    window.onload = loadWeather;
  </script>
</body>
</html>
