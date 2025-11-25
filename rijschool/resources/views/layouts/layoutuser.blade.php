<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100">

<!-- Navbar -->
@include('partials.user-navbar')

<!-- Content -->
<div class="container mx-auto py-12">
    @yield('content')
</div>

</body>
</html>
