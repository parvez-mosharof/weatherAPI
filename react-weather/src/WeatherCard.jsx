function WeatherCard({ weather }) {
  return (
    <div
      style={{
        border: "1px solid #ddd",
        padding: "16px",
        marginTop: "16px",
        width: "250px",
      }}
    >
      <h3>{weather.city}</h3>
      <p>🌡 Temp: {weather.temperature} °C</p>
      <p>☁ Condition: {weather.condition}</p>
      <p>💧 Humidity: {weather.humidity}%</p>
    </div>
  );
}

export default WeatherCard;
