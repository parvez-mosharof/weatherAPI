<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SEEEarth</title>

    <!-- CSRF TOKEN (THIS FIXES LOGOUT) -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- React CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/static/css/main.e6c13ad2.css') }}">
</head>
<body>

    <div id="root"></div>

    <!-- React JS -->
    <script src="{{ asset('frontend/static/js/main.f0426859.js') }}" defer></script>

</body>
</html>
