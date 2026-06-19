<x-filament::section>

    <div class="grid md:grid-cols-2 gap-8 items-center">

        <div>

            <h1 class="text-4xl font-bold">
                🚀 Portfolio Dashboard
            </h1>

            <p class="mt-3 text-gray-500">
                Selamat datang kembali.
                Kelola seluruh data portfolio Anda
                dengan mudah menggunakan Filament Admin Panel.
            </p>

            <div class="mt-5 flex gap-3">

                <a href="/"
                   target="_blank"
                   class="px-4 py-2 rounded-lg bg-primary-600 text-white">

                    View Website

                </a>

                <a href="/admin/projects"
                   class="px-4 py-2 rounded-lg bg-success-600 text-white">

                    Manage Projects

                </a>

            </div>

        </div>

        <div class="flex justify-center items-center">

    <div class="relative">

        <div class="absolute inset-0 bg-primary-500 blur-3xl opacity-30 rounded-full"></div>

        <img
            src="{{ asset('images/profile.jpg') }}"
            class="relative w-52 h-52 object-cover rounded-3xl shadow-2xl border-4 border-white">

    </div>

</div>

    </div>

</x-filament::section>