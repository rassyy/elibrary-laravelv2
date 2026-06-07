<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Error' }} — Pustanova</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-sans antialiased min-h-screen flex items-center justify-center p-4 selection:bg-accent/20">
    <div class="max-w-lg w-full bg-surface-container-lowest rounded-3xl p-8 lg:p-12 border border-outline-variant/30 shadow-dropdown text-center transform transition-all duration-500 hover:scale-[1.01]">
        {{ $slot }}
    </div>
</body>
</html>
