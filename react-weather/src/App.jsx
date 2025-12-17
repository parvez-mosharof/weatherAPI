import { useEffect, useState } from "react";
import WeatherCard from "./WeatherCard";
import Header from "./components/Header"; // adjust path if necessary

function App() {
  const [city, setCity] = useState("dhaka");
  const [weather, setWeather] = useState(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  // Fetch weather from Laravel API
  const fetchWeather = async () => {
    try {
      setLoading(true);
      setError("");

      const response = await fetch(
        `http://127.0.0.1:8000/api/weather?city=${city}`,
        { credentials: "include" } // include session cookies if needed
      );

      if (!response.ok) {
        throw new Error("City not found");
      }

      const data = await response.json();
      setWeather(data);
    } catch (err) {
      setError(err.message);
      setWeather(null);
    } finally {
      setLoading(false);
    }
  };

  // Fetch default city weather on page load
  useEffect(() => {
    fetchWeather();
  }, []);

  return (
    <div>
      {/* Header with login/logout/profile */}
      <Header />

      <main style={{ padding: "20px" }}>
        <h1 style={{ marginBottom: "16px" }}>🌤 Weather App (Laravel API)</h1>

        {/* Search */}
        <div style={{ marginBottom: "16px" }}>
          <input
            type="text"
            placeholder="Enter city"
            value={city}
            onChange={(e) => setCity(e.target.value)}
            style={{ padding: "8px", marginRight: "8px", width: "200px" }}
          />
          <button onClick={fetchWeather} style={{ padding: "8px 12px" }}>
            Search
          </button>
        </div>

        {/* Loading/Error */}
        {loading && <p>Loading...</p>}
        {error && <p style={{ color: "red" }}>{error}</p>}

        {/* Weather Card */}
        {weather && <WeatherCard weather={weather} />}
      </main>
    </div>
  );
}

export default App;
