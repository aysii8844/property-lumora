<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumora Residence | Premium Modern Housing</title>
    <meta name="description" content="Discover Lumora Residence, a premium modern housing concept with elegant design, complete facilities, and comfortable living.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="bg-slate-50 text-slate-700 font-[Inter]">

    <div id="loader" class="fixed inset-0 z-[999] flex items-center justify-center bg-white transition-opacity duration-500">
        <div class="h-12 w-12 animate-spin rounded-full border-4 border-slate-200 border-t-yellow-500"></div>
    </div>

    @yield('content')

</body>
</html>