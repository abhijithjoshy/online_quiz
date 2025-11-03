<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Quiz - {{ $title ?? '' }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/quiz.css') }}" rel="stylesheet">
</head>
<body class="bg-gradient min-h-screen d-flex align-center justify-center p-4">
    @include('partials.topbar')
    <div class="auth-card">
        {{ $slot }}
    </div>
</body>
</html>