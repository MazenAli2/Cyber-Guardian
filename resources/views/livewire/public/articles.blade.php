<div class="bg-slate-950 min-h-screen text-white relative overflow-hidden">
    <!-- Background Gradients -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-0 left-0 w-[800px] h-[800px] bg-indigo-900/10 rounded-full blur-3xl opacity-30"></div>
        <div class="absolute bottom-0 right-0 w-[800px] h-[800px] bg-secondary/10 rounded-full blur-3xl opacity-30"></div>
    </div>

    <!-- Header / Navbar -->
    <nav class="absolute top-0 left-0 w-full z-50 px-6 py-6" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-gradient-to-br from-secondary to-blue-600 rounded-lg flex items-center justify-center shadow-lg shadow-secondary/20 transition-transform group-hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <span class="font-bold text-xl tracking-tight">سايبر <span class="text-secondary">جارديان</span></span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors font-medium">الرئيسية</a>
                <a href="{{ route('articles.index') }}" class="text-white font-medium border-b-2 border-secondary">المحتوى التعليمي</a>
            </div>

            <!-- Auth Buttons -->
            <div class="hidden md:flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg transition-all border border-gray-700 font-medium">
                        لوحة التحكم
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition-colors font-medium">تسجيل الدخول</a>
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-secondary hover:bg-blue-600 text-white rounded-lg transition-all shadow-lg shadow-secondary/20 font-bold">
                        حساب جديد
                    </a>
                @endauth
            </div>
             <!-- Mobile Menu Button -->
             <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-white focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition class="absolute top-20 left-0 w-full bg-gray-900 border-b border-gray-800 p-6 md:hidden shadow-xl">
             <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors font-medium">الرئيسية</a>
                <a href="{{ route('articles.index') }}" class="text-secondary font-medium">المحتوى التعليمي</a>
                <hr class="border-gray-800">
                @auth
                     <a href="{{ route('dashboard') }}" class="text-white">لوحة التحكم</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300">تسجيل الدخول</a>
                    <a href="{{ route('register') }}" class="text-secondary">حساب جديد</a>
                @endauth
             </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="pt-32 pb-20 px-6 max-w-7xl mx-auto relative z-10">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">المحتوى التعليمي</h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">تصفح أحدث المقالات والنصائح لتعزيز أمانك الرقمي.</p>
        </div>

        <!-- Search -->
        <div class="max-w-xl mx-auto mb-16 relative">
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" class="block w-full pr-10 pl-3 py-3 border border-gray-700 rounded-xl leading-5 bg-gray-900/80 text-gray-300 placeholder-gray-500 focus:outline-none focus:bg-gray-900 focus:border-secondary focus:ring-secondary sm:text-lg transition shadow-lg" placeholder="ابحث عن موضوع...">
        </div>

        <!-- Articles Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($articles as $article)
                <article class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden hover:-translate-y-2 transition-transform duration-300 shadow-xl group flex flex-col h-full">
                    <div class="relative h-48 overflow-hidden shrink-0">
                        @if($article->image_path)
                            <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-700 flex items-center justify-center">
                                <span class="text-gray-600 text-4xl">📚</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-gray-800 text-gray-300 text-xs px-2 py-1 rounded-md border border-gray-700">{{ $article->category }}</span>
                            <span class="text-gray-500 text-xs">• {{ $article->published_at ? $article->published_at->diffForHumans() : '' }}</span>
                        </div>
                        <h3 class="text-xl font-bold mb-2 line-clamp-2 group-hover:text-secondary transition-colors">{{ $article->title }}</h3>
                        <p class="text-gray-400 text-sm line-clamp-3 leading-relaxed mb-4 flex-1">
                            {{ Str::limit(strip_tags($article->content), 120) }}
                        </p>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-20 text-center">
                    <div class="inline-block p-6 rounded-full bg-gray-900 mb-4">
                        <svg class="w-12 h-12 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                     <p class="text-gray-500 text-lg">لم يتم العثور على مقالات تطابق بحثك.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $articles->links() }}
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-950 border-t border-gray-900 py-12 relative z-10 mt-20">
        <div class="max-w-7xl mx-auto px-6 text-center text-gray-600 text-sm">
            &copy; {{ date('Y') }} Cyber Guardian. جميع الحقوق محفوظة.
        </div>
    </footer>
</div>
