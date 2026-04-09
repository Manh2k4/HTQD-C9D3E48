<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Cổng Thông Tin Thăm Thân</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Montserrat:wght@600;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('winsbank-express-frontend/css/auth.css') }}">
    @include('auth.lib')
</head>

<body class="auth-page">
    <div class="main-container">
        @yield('content')
    </div>
    @stack('scripts')
</body>

</html>
