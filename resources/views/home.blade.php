<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroControl — Управління фермою майбутнього</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80&w=2000');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">

<!-- NAVBAR -->
<nav class="absolute top-0 left-0 w-full p-4 md:p-6 flex justify-between items-center z-10">
    <div class="text-white font-bold text-lg md:text-2xl tracking-wider">
        AGRO<span class="text-green-400"></span>
    </div>
 <button onclick="window.location='{{ route('admin') }}'" 
    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold transition shadow-lg">
    Адмін Панель
</button>
</nav>

<!-- HERO -->
<header class="hero-bg min-h-screen flex items-center justify-center text-center text-white px-4">
    <div class="max-w-4xl">
        <h1 class="text-3xl sm:text-4xl md:text-7xl font-extrabold mb-4 md:mb-6 leading-tight">
            Цифрова екосистема вашого господарства
        </h1>
        <p class="text-base sm:text-lg md:text-2xl mb-6 md:mb-10 text-gray-200">
            Повний контроль від посіву до врожаю. Облік полів, техніки та ресурсів в одному додатку.
        </p>
        <button class="bg-white text-green-800 px-6 py-2 md:px-8 md:py-3 rounded-full font-bold text-sm md:text-lg hover:bg-gray-100 transition">
            Спробувати
        </button>
    </div>
</header>

<!-- FEATURES -->
<section class="py-12 md:py-20 px-4 md:px-6 max-w-7xl mx-auto">
    <h2 class="text-2xl md:text-4xl font-bold text-center text-gray-800 mb-10 md:mb-16">
        Чому обирають нашу систему?
    </h2>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 md:gap-12">

        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border hover:shadow-md transition">
            <div class="text-green-500 mb-4 text-3xl md:text-4xl">🗺️</div>
            <h3 class="text-lg md:text-xl font-bold mb-3">Точна картографія (GIS)</h3>
            <p class="text-gray-600">
                Візуалізація полів та контроль меж у реальному часі.
            </p>
        </div>

        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border hover:shadow-md transition">
            <div class="text-green-500 mb-4 text-3xl md:text-4xl">🚜</div>
            <h3 class="text-lg md:text-xl font-bold mb-3">Розумне управління</h3>
            <p class="text-gray-600">
                Планування робіт і контроль ресурсів без втрат.
            </p>
        </div>

        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border hover:shadow-md transition">
            <div class="text-green-500 mb-4 text-3xl md:text-4xl">📊</div>
            <h3 class="text-lg md:text-xl font-bold mb-3">Аналіз врожаю</h3>
            <p class="text-gray-600">
                Розрахунок ефективності та прибутковості кожного поля.
            </p>
        </div>

    </div>
</section>
<!-- TEAM -->
<section class="bg-white py-12 md:py-20 px-4 md:px-6 border-t">
    <div class="max-w-5xl mx-auto">

        <h2 class="text-2xl md:text-3xl font-bold text-center text-gray-800 mb-10">
            Команда розробників
        </h2>

        <!-- IT -->
        <p class="text-gray-500 text-center mb-6 uppercase text-sm md:text-base">
            Комп'ютерні науки
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-10">

            <div class="p-6 rounded-xl bg-gray-50 text-center">
                <div class="w-16 h-16 bg-green-600 rounded-full mx-auto mb-3 flex items-center justify-center text-white font-bold">ПО</div>
                <h3 class="font-bold">Петришин Олександр</h3>
                <p class="text-green-600 text-sm">Frontend</p>
            </div>

            <div class="p-6 rounded-xl bg-gray-50 text-center">
                <div class="w-16 h-16 bg-green-600 rounded-full mx-auto mb-3 flex items-center justify-center text-white font-bold">ПА</div>
                <h3 class="font-bold">Петро Адріанов</h3>
                <p class="text-green-600 text-sm">Backend</p>
            </div>

            <div class="p-6 rounded-xl bg-gray-50 text-center">
                <div class="w-16 h-16 bg-green-600 rounded-full mx-auto mb-3 flex items-center justify-center text-white font-bold">МО</div>
                <h3 class="font-bold">Мединський Олександр</h3>
                <p class="text-green-600 text-sm">UI / Графіки</p>
            </div>

        </div>

        <!-- AGRONOMY -->
        <p class="text-gray-500 text-center mb-6 uppercase text-sm md:text-base">
            Агрономія
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">

            <div class="p-6 rounded-xl bg-gray-50 text-center">
                <div class="w-16 h-16 bg-green-600 rounded-full mx-auto mb-3 flex items-center justify-center text-white font-bold">ГМ</div>
                <h3 class="font-bold">Гацко Марія</h3>
                <p class="text-green-600 text-sm">Аналіз ґрунтів</p>
            </div>

            <div class="p-6 rounded-xl bg-gray-50 text-center">
                <div class="w-16 h-16 bg-green-600 rounded-full mx-auto mb-3 flex items-center justify-center text-white font-bold">ТД</div>
                <h3 class="font-bold">Тетерук Дмитро</h3>
                <p class="text-green-600 text-sm">Планування посівів</p>
            </div>

        </div>

        <!-- ECONOMICS -->
        <p class="text-gray-500 text-center mb-6 uppercase text-sm md:text-base">
            Економіка
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div class="p-6 rounded-xl bg-gray-50 text-center">
                <div class="w-16 h-16 bg-green-600 rounded-full mx-auto mb-3 flex items-center justify-center text-white font-bold">ПВ</div>
                <h3 class="font-bold">Погорєлова Валерія</h3>
                <p class="text-green-600 text-sm">Аналіз прибутку</p>
            </div>

        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-400 py-6 md:py-10 text-center text-sm md:text-base">
    <p>&copy; 2026 AgroControl System</p>
</footer>

</body>
</html>