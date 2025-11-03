<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Quiz</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/quiz.css') }}" rel="stylesheet">
</head>
<body class="bg-gradient">
    <!-- TOPBAR -->
    @include('partials.topbar')

    <!-- MAIN CONTENT -->
    <div class="container py-8">
        @yield('content')
    </div>
</body>
</html>