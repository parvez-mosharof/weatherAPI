MyWeatherApp A simple and clean Laravel-based weather application that fetches real-time weather information using the **OpenWeather API**.



Features
- Search weather by city name  
- Displays temperature, weather description, and basic info  
- Error handling for invalid city names  
- Clean and minimal UI  
- Built with Laravel + Guzzle HTTP Client  

Technologies Used
- **Laravel 10/11+**
- **PHP 8+**
- **Guzzle HTTP Client**
- **OpenWeather API**
- **Blade Templates**

 Installation

Clone the repository
```bash
git clone https://github.com/yourusername/myweatherapp.git
cd myweatherapp
```
Install dependencies
```bash
composer install
```

Copy environment file
```bash
cp .env.example .env
```

Generate app key
```bash
php artisan key:generate
```

Add OpenWeather API key in `.env`
```
OPENWEATHER_API_KEY=your_api_key_here
```

Running the Application
```bash
php artisan serve
```

Open your browser:
```
http://127.0.0.1:8000/
```

Search weather by city:
```
http://127.0.0.1:8000/weather?city=Dhaka
```

Error Handling
If a user enters an invalid city name, the app will display a friendly message:

```
City not found. Please enter a valid city name.
```

---

Project Structure
```
app/
 └── Http/
      └── Controllers/
           └── WeatherController.php

resources/
 └── views/
      └── weather.blade.php
```

Contributing
Feel free to fork this repository and submit pull requests.

License
This project is open-source and available under the MIT License.
