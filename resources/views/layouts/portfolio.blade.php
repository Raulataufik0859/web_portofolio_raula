<!DOCTYPE html>

<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Raulast Portfolio') }}</title>

```
@vite(['resources/css/app.css', 'resources/js/app.js'])

<script>
    if (
        localStorage.getItem('theme') === 'dark' ||
        (
            !localStorage.getItem('theme') &&
            window.matchMedia('(prefers-color-scheme: dark)').matches
        )
    ) {
        document.documentElement.classList.add('dark');
    }
</script>
```
<style>
.nav-link.active {
    color: #facc15;
    font-weight: 700;
}
</style>

</head>

<body class="bg-gray-50 dark:bg-slate-900 text-gray-900 dark:text-white transition duration-300">

```
@php
    $profile = \App\Models\Profile::first();
@endphp

<!-- Navbar -->
<nav class="bg-blue-600 dark:bg-slate-950 text-white sticky top-0 z-50 shadow-md">

    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- Logo -->
        <div class="flex items-center gap-3">

            @if($profile && $profile->photo_profile)

                <img
                    src="{{ asset('storage/' . $profile->photo_profile) }}"
                    alt="Profile"
                    class="w-10 h-10 rounded-full object-cover border-2 border-white">

            @else

                <div class="w-10 h-10 rounded-full bg-white text-blue-600 flex items-center justify-center font-bold">
                    R
                </div>

            @endif

            <div>

                <h1 class="font-bold text-lg">
                    {{ $profile->username ?? 'Raulast Portfolio' }}
                </h1>

            </div>

        </div>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-6 font-medium">

            <a href="#home" class="nav-link hover:text-yellow-300 transition">
    🏠 Home
</a>

            <a href="#about"
   class="nav-link hover:text-yellow-300 transition">
   👤 About
</a>

<a href="#skills"
   class="nav-link hover:text-yellow-300 transition">
   ⚡ Skills
</a>

<a href="#experience"
   class="nav-link hover:text-yellow-300 transition">
   💼 Experience
</a>

<a href="#projects"
   class="nav-link hover:text-yellow-300 transition">
   📁 Projects
</a>

<a href="#contact"
   class="nav-link hover:text-yellow-300 transition">
   📞 Contact
</a>

            <a href="/admin"
               class="bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                🖥️ Dashboard
            </a>

            <button
                id="theme-toggle"
                class="bg-white/20 px-3 py-2 rounded-lg hover:bg-white/30 transition">

                🌙

            </button>

        </div>

        <!-- Mobile Button -->
        <button
            id="mobile-menu-button"
            class="md:hidden text-2xl">

            ☰

        </button>

    </div>

    <!-- Mobile Menu -->
    <div
        id="mobile-menu"
        class="hidden md:hidden bg-blue-700 dark:bg-slate-900 px-6 py-4 space-y-3">

        <a href="#about" class="nav-link hover:text-yellow-300 transition">
    👤 About
</a>

<a href="#skills" class="nav-link hover:text-yellow-300 transition">
    ⚡ Skills
</a>

<a href="#experience" class="nav-link hover:text-yellow-300 transition">
    💼 Experience
</a>

<a href="#projects" class="nav-link hover:text-yellow-300 transition">
    📁 Projects
</a>

<a href="#contact" class="nav-link hover:text-yellow-300 transition">
    📞 Contact
</a>

        <a href="/admin" class="block hover:text-yellow-300">
            🖥️ Dashboard
        </a>

    </div>

</nav>

<!-- Main Content -->
<main>
    {{ $slot }}
</main>

<!-- Footer -->
<footer class="bg-slate-950 text-gray-400 py-8 text-center border-t border-slate-800">

    <div class="font-bold text-white text-lg mb-2">
        &lt;/&gt; {{ $profile->username ?? 'Raulast Portfolio' }}
    </div>

    <p class="text-sm mb-2">
        Laravel Developer • Web Designer • Portfolio Website
    </p>

    <p class="text-xs">
        © {{ date('Y') }} All Rights Reserved.
    </p>

</footer>

<!-- Mobile Menu -->
<script>

    const mobileButton =
        document.getElementById('mobile-menu-button');

    const mobileMenu =
        document.getElementById('mobile-menu');

    mobileButton?.addEventListener('click', () => {

        mobileMenu.classList.toggle('hidden');

    });

</script>

<!-- Dark Mode -->
<script>

    const themeToggle =
        document.getElementById('theme-toggle');

    themeToggle?.addEventListener('click', () => {

        document.documentElement.classList.toggle('dark');

        if (
            document.documentElement.classList.contains('dark')
        ) {

            localStorage.setItem('theme', 'dark');

        } else {

            localStorage.setItem('theme', 'light');

        }

    });

</script>
```
<script>

const mobileBtn =
    document.getElementById('mobile-menu-button');

const mobileMenu =
    document.getElementById('mobile-menu');

mobileBtn.addEventListener('click', () => {

    mobileMenu.classList.toggle('hidden');

});

</script>

<script>

document.addEventListener("DOMContentLoaded", () => {

    const sections = document.querySelectorAll("section[id]");
    const navLinks = document.querySelectorAll(".nav-link");

    window.addEventListener("scroll", () => {

        let current = "";

        sections.forEach(section => {

            const sectionTop = section.offsetTop - 120;
            const sectionHeight = section.clientHeight;

            if (window.scrollY >= sectionTop) {
                current = section.getAttribute("id");
            }

        });

        navLinks.forEach(link => {

            link.classList.remove("active");

            if (
                link.getAttribute("href") === "#" + current
            ) {
                link.classList.add("active");
            }

        });

    });

});

</script>

</body>
</html>
