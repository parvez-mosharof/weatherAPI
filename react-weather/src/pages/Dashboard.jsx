import { useEffect, useState } from "react";
import WeatherCard from "../WeatherCard";

export default function Dashboard() {
  const [city, setCity] = useState("dhaka");
  const [weather, setWeather] = useState(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  const fetchWeather = async () => {
    try {
      setLoading(true);
      setError("");

      const response = await fetch(
        `http://127.0.0.1:8000/api/weather?city=${city}`,
        { credentials: "include" }
      );

      if (!response.ok) throw new Error("City not found");

      const data = await response.json();
      setWeather(data);
    } catch (err) {
      setError(err.message);
      setWeather(null);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchWeather();
  }, []);

  return (
    <main style={{ padding: "20px" }}>
      <h1>🌤 Dashboard</h1>

      <div style={{ marginBottom: "16px" }}>
        <input
          value={city}
          onChange={(e) => setCity(e.target.value)}
          style={{ padding: "8px", marginRight: "8px" }}
        />
        <button onClick={fetchWeather} style={{ padding: "8px 12px" }}>
          Search
        </button>
      </div>

      {loading && <p>Loading...</p>}
      {error && <p style={{ color: "red" }}>{error}</p>}
      {weather && <WeatherCard weather={weather} />}
    </main>
  );
}
