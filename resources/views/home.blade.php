<x-portfolio-layout>

<div class="min-h-screen bg-white dark:bg-gray-900">

    {{-- HERO --}}
<section id="home" class="bg-gradient-to-br from-blue-700 via-indigo-700 to-purple-800 text-white">

    <div class="max-w-7xl mx-auto px-6 py-20">

        <div class="grid lg:grid-cols-2 gap-12 items-center">

            {{-- Kiri --}}
            <div>

                <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur text-sm mb-6">
                    👋 Welcome To My Portfolio
                </span>

                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-4">
                    Hi, I'm
                    <span class="text-yellow-300">
                        {{ $user->profile->username ?? $user->name }}
                    </span>
                </h1>

                <h2 class="text-xl md:text-2xl text-blue-100 mb-4">
                    {{ $user->profile->short_bio ?? 'Full Stack Developer' }}
                </h2>

                <p class="text-blue-100 leading-relaxed max-w-2xl mb-8">
                    {{ $user->about->professional_vision ?? 'Laravel • Filament • MySQL • TailwindCSS' }}
                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="#projects"
                       class="bg-yellow-400 text-black px-6 py-3 rounded-xl font-semibold hover:bg-yellow-300 transition">
                        🚀 View Projects
                    </a>

                    <a href="#contact"
                       class="border border-white px-6 py-3 rounded-xl hover:bg-white hover:text-black transition">
                        📞 Contact Me
                    </a>

                </div>

            </div>

            {{-- Kanan --}}
            <div class="flex justify-center">

                <div class="relative">

                    <div class="absolute inset-0 bg-yellow-400 rounded-full blur-3xl opacity-20"></div>

                    <div class="relative w-72 h-72 rounded-full overflow-hidden border-8 border-white shadow-2xl">

                        @if($user->profile && $user->profile->photo_profile)

                            <img
                                src="{{ asset('storage/' . $user->profile->photo_profile) }}"
                                alt="Profile"
                                class="w-full h-full object-cover">

                        @else

                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=500"
                                alt="Profile"
                                class="w-full h-full object-cover">

                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16">

            <div class="bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
                <div class="text-3xl font-bold">
                    {{ $user->projects->count() }}
                </div>
                <div class="text-blue-100 mt-2">
                    📊 Projects
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
                <div class="text-3xl font-bold">
                    {{ $user->skills->count() }}
                </div>
                <div class="text-blue-100 mt-2">
                    ⚡ Skills
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
                <div class="text-3xl font-bold">
                    {{ $user->experiences->count() }}
                </div>
                <div class="text-blue-100 mt-2">
                    💼 Experiences
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
                <div class="text-3xl font-bold">
                    {{ $user->contacts->count() }}
                </div>
                <div class="text-blue-100 mt-2">
                    📞 Contacts
                </div>
            </div>

        </div>

    </div>

</section>

    {{-- ABOUT --}}
    <section id="about" class="max-w-7xl mx-auto px-6 py-16">

        <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 shadow">

            <h2 class="text-3xl font-bold mb-6 dark:text-white">
                About Me
            </h2>

            <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-4">
                {{ $user->about->description ?? 'Saya adalah siswa Rekayasa Perangkat Lunak (RPL) yang memiliki ketertarikan pada dunia Web Development. Saya aktif mempelajari Laravel, Filament, MySQL, dan TailwindCSS untuk membangun aplikasi web yang modern dan responsif.

Melalui berbagai proyek yang saya kerjakan, saya terus mengembangkan kemampuan dalam pemrograman, desain database, dan pengembangan antarmuka pengguna. Saya memiliki semangat belajar yang tinggi dan selalu tertarik untuk mencoba teknologi baru dalam dunia pengembangan perangkat lunak.

Tujuan saya adalah menjadi seorang Full Stack Developer yang mampu menciptakan solusi digital yang bermanfaat dan berkualitas.
' }}
            </p>

            <div class="grid md:grid-cols-3 gap-6 mt-8">

                <div>
                    <h4 class="font-bold text-blue-600">Vision</h4>
                    <p>{{ $user->about->professional_vision ?? 'Menjadi Full Stack Developer profesional yang mampu menciptakan aplikasi web modern, inovatif, dan bermanfaat bagi banyak orang.' }}</p>
                </div>

                <div>
                    <h4 class="font-bold text-blue-600">Mission</h4>
                    <p>{{ $user->about->mission ?? '• Mengembangkan kemampuan di bidang Web Development secara berkelanjutan.   
• Mempelajari teknologi terbaru untuk meningkatkan kualitas aplikasi.
• Membangun proyek yang bermanfaat dan memiliki nilai nyata.
• Menciptakan pengalaman pengguna yang nyaman dan responsif.' }}</p>
                </div>

                <div>
                    <h4 class="font-bold text-blue-600">Location</h4>
                    <p>{{ $user->about->location ?? 'Tasikmalaya, Jawa Barat, Indonesia' }}</p>
                </div>

            </div>

        </div>

    </section>

    {{-- SKILLS --}}
<section id="skills" class="py-16 bg-white dark:bg-gray-900">

    <div class="max-w-6xl mx-auto px-6">

        <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-10 text-center">
            Skills & Expertise
        </h2>

        <div class="space-y-6">

            @forelse ($user->skills as $skill)

                <div>

                    <div class="flex justify-between mb-1">

                        <span class="text-gray-700 dark:text-gray-200 font-medium">
                            {{ $skill->skill_name }}
                        </span>

                        <span class="text-gray-500 dark:text-gray-400">
                            {{ $skill->proficiency_level }}%
                        </span>

                    </div>

                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">

                        <div
                            class="skill-bar bg-gradient-to-r from-blue-500 to-indigo-600 h-3 rounded-full"
                            data-width="{{ $skill->proficiency_level }}%"
                            style="width: {{ $skill->proficiency_level }}%">
                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center text-gray-500">
                    Belum ada data skill.
                </div>

            @endforelse

        </div>

    </div>

</section>

    {{-- EXPERIENCE --}}
    <section id="experience" class="max-w-7xl mx-auto px-6 py-16">

        <h2 class="text-3xl font-bold mb-8 dark:text-white">
            Experience
        </h2>

        <div class="space-y-6">

            @forelse($user->experiences as $experience)

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">

                    <h3 class="text-xl font-bold dark:text-white">
                        {{ $experience->position_title }}
                    </h3>

                    <p class="text-blue-600 font-medium">
                        {{ $experience->organization_name }}
                    </p>

                    <p class="mt-3 text-gray-600 dark:text-gray-300">
                        {{ $experience->description }}
                    </p>

                </div>

            @empty

                <p>Belum ada pengalaman.</p>

            @endforelse

        </div>

    </section>

    {{-- PROJECTS --}}
    <section id="projects" class="max-w-7xl mx-auto px-6 py-16">

        <h2 class="text-3xl font-bold mb-8 dark:text-white">
            Projects
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            @forelse($user->projects as $project)

                <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow">

                    @if($project->thumbnail)

    <img
        src="{{ asset($project->thumbnail) }}"
        alt="{{ $project->project_title }}"
        class="w-full h-52 object-cover">

@endif

                    <div class="p-6">

                        <span class="inline-block bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm mb-3">
                            {{ $project->project_type }}
                        </span>

                        <h3 class="font-bold text-xl dark:text-white">
                            {{ $project->project_title }}
                        </h3>

                        <p class="text-gray-600 dark:text-gray-300 mt-3">
                            {{ Str::limit($project->description, 120) }}
                        </p>

                    </div>

                </div>

            @empty

                <p>Belum ada project.</p>

            @endforelse

        </div>

    </section>

    {{-- CONTACT --}}
<section id="contact" class="py-20 bg-gray-50 dark:bg-slate-800">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-12">

            <h2 class="text-4xl font-bold mb-4 dark:text-white">
                Let's Work Together
            </h2>

            <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                Saya terbuka untuk kolaborasi, project freelance,
                maupun kesempatan kerja di bidang Web Development.
            </p>

        </div>

        <div class="grid md:grid-cols-3 gap-8">

            @foreach($user->contacts as $contact)

                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-8 hover:-translate-y-2 hover:shadow-2xl transition duration-300">

                    <div class="text-4xl mb-4">

                        @if(strtolower($contact->contact_type) == 'email')
                            📧
                        @elseif(strtolower($contact->contact_type) == 'whatsapp')
                            📱
                        @elseif(strtolower($contact->contact_type) == 'instagram')
                            📸
                        @elseif(strtolower($contact->contact_type) == 'linkedin')
                            💼
                        @elseif(strtolower($contact->contact_type) == 'github')
                            💻
                        @else
                            🌐
                        @endif

                    </div>

                    <h3 class="text-xl font-bold text-blue-600 mb-3">
                        {{ $contact->contact_type }}
                    </h3>

                    <p class="text-gray-700 dark:text-gray-300 break-all">
                        {{ $contact->contact_value }}
                    </p>

                </div>

            @endforeach

        </div>

        <div class="flex flex-wrap justify-center gap-4 mt-12">

    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=raulataufik@gmail.com"
   target="_blank"
   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-semibold transition">
    📧 Send Email
</a>

    <a href="https://wa.me/6285931995953"
   target="_blank"
   class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-xl font-semibold transition">
    💬 Chat WhatsApp
</a>

</div>

    </div>

</section>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const bars = document.querySelectorAll(".skill-bar");

    bars.forEach(el => {
        el.style.width = "0%";
    });

    setTimeout(() => {
        bars.forEach(el => {
            el.style.transition = "width 1.2s ease-in-out";
            el.style.width = el.getAttribute("data-width");
        });
    }, 200);
});
</script>

</x-portfolio-layout>