A full-stack weather application built with Laravel (backend API) and React (frontend UI). The React frontend has been integrated into the Laravel project, replacing Blade templates, and is served via public/frontend.

Tech Stack: Laravel 10, PHP 8+, React (Create React App), OpenWeather API, Axios/Fetch API, CORS enabled, Composer & NPM.

What’s Added / Changed: Created React app (react-weather) and connected it to Laravel Weather API; built reusable components (e.g., WeatherCard.jsx); added search functionality; copied React build into public/frontend; updated Laravel routes (web.php) to serve React at /; cleared old Blade templates; fixed CORS; committed production-ready React build; removed nested Git repository from React source; .gitignore updated to ignore node_modules and unnecessary build folders.


How to Run Locally:

Clone the repository:

git clone https://github.com/YOUR_USERNAME/weatherAPI.git
cd weatherAPI


Install Laravel dependencies:

composer install
cp .env.example .env
php artisan key:generate


Add your OpenWeather API key in .env:

OPENWEATHER_API_KEY=your_api_key_here


Run Laravel server:

php artisan serve


Open http://127.0.0.1:8000 in browser — React frontend will appear and fetch data from the Laravel API.

Features: Search weather by city; display temperature, humidity, wind speed; responsive React frontend; Laravel REST API backend; production-ready React build included.

Author: Parvez Mosharof — Full-stack developer (Laravel + React), GitHub: https://github.com/parvez-mosharof
