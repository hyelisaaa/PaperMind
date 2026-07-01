<!DOCTYPE html>
<html>

<head>
    <title>PaperMind</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#e8ede9] min-h-screen">

    <!-- Navbar -->
    <nav class="bg-[#2a7c6f] px-8 py-3 flex justify-between items-center">

        <div class="flex items-center gap-3 text-white">
            <div class="bg-white w-8 h-8 rounded flex items-center justify-center">
                <i class="ti ti-layout-grid text-[#2a7c6f]"></i>
            </div>

            <span class="font-medium">
                PaperMind
            </span>
        </div>

        <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center">
            <i class="ti ti-user text-white"></i>
        </div>

    </nav>

    <!-- Content -->
    <main class="max-w-6xl mx-auto px-6 py-10">
        @yield('content')
    </main>

</body>

</html>