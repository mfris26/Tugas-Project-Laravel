<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel 11 + Tailwind v4</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    @include('layouts.navbar')

    <section>
        <div class="max-w-7xl mx-auto px-6 py-20 mt-16">
            <h1 class="text-4xl font-bold mb-6">ini page About Me</h1>
            <p class="text-lg text-gray-700">This is the about page of my portfolio website built with Laravel 11 and
                Tailwind CSS v4. Here you can learn more about me and my background.</p>
        </div>
    </section>

    <script>
        const menuBtn = document.getElementById("menuBtn");
        const mobileMenu = document.getElementById("mobileMenu");

        menuBtn.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    </script>
</body>


</html>
