<x-portfolio-layout>
    <div class="min-h-[60vh] flex flex-col items-center justify-center text-center px-4 py-16">
        
        <h1 class="text-9xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 tracking-tighter animate-bounce">
            404
        </h1>

        <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mt-4">
            Page Not Found
        </h3>
        
        <p class="text-gray-500 mt-2 max-w-sm text-sm md:text-base">
            Maaf, halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan.
        </p>

        <div class="mt-8">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-2xl shadow-lg shadow-blue-500/20 transition-all duration-200 hover:-translate-y-0.5 text-sm">
                🏠 Back Home
            </a>
        </div>

    </div>
</x-portfolio-layout>