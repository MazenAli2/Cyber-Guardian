<div class="bg-slate-950 min-h-screen text-white relative overflow-hidden">
    <!-- Background Gradients -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <div class="absolute -top-1/2 -left-1/4 w-[1200px] h-[1200px] bg-indigo-900/10 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 right-0 w-[800px] h-[800px] bg-secondary/10 rounded-full blur-3xl opacity-30"></div>
    </div>

    <!-- Header / Navbar -->
    <nav class="absolute top-0 left-0 w-full z-50 px-6 py-6" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-gradient-to-br from-secondary to-blue-600 rounded-lg flex items-center justify-center shadow-lg shadow-secondary/20 transition-transform group-hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <span class="font-bold text-xl tracking-tight">سايبر <span class="text-secondary">جارديان</span></span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-white font-medium border-b-2 border-secondary">الرئيسية</a>
                <a href="{{ route('articles.index') }}" class="text-gray-300 hover:text-white transition-colors font-medium">المحتوى التعليمي</a>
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
                <a href="{{ route('home') }}" class="text-secondary font-medium">الرئيسية</a>
                <a href="{{ route('articles.index') }}" class="text-gray-300 hover:text-white transition-colors">المحتوى التعليمي</a>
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

    <!-- Hero Section -->
    <section class="relative z-10 pt-32 pb-20 px-6 sm:px-12 text-center max-w-7xl mx-auto">
        <span class="inline-block py-1 px-3 rounded-full bg-secondary/10 text-secondary border border-secondary/20 text-sm font-semibold mb-6 animate-fade-in-up">
            🛡️ منصتك الأولى للأمان الرقمي
        </span>
        <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight tracking-tight">
            حماية ذكية لمستقبل <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondary to-purple-500">أكثر أماناً</span>
        </h1>
        <p class="text-xl text-gray-400 mb-10 max-w-2xl mx-auto leading-relaxed">
            سايبر جاردين يقدم لك أدوات متقدمة للإبلاغ عن الجرائم الإلكترونية، ومحتوى تعليمي لرفع وعيك الأمني، ومجتمع يدعمك في مواجهة التهديدات.
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-8 py-4 bg-secondary hover:bg-blue-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-secondary/25 text-lg">
                    لوحة التحكم
                </a>
            @else
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 bg-secondary hover:bg-blue-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-secondary/25 text-lg">
                    ابدأ الحماية الآن
                </a>
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 bg-gray-800 hover:bg-gray-700 text-white font-bold rounded-xl transition-all border border-gray-700 text-lg">
                    تسجيل الدخول
                </a>
            @endauth
        </div>

        <!-- Stats/Trusted By -->
        <div class="mt-16 pt-8 border-t border-gray-800 grid grid-cols-2 md:grid-cols-4 gap-8 opacity-70">
            <div>
                <span class="block text-3xl font-bold text-white mb-1">+1000</span>
                <span class="text-sm text-gray-500">بلاغ تم حله</span>
            </div>
            <div>
                <span class="block text-3xl font-bold text-white mb-1">24/7</span>
                <span class="text-sm text-gray-500">دعم متواصل</span>
            </div>
            <div>
                <span class="block text-3xl font-bold text-white mb-1">100%</span>
                <span class="text-sm text-gray-500">خصوصية تامة</span>
            </div>
            <div>
                <span class="block text-3xl font-bold text-white mb-1">+50</span>
                <span class="text-sm text-gray-500">مقال تعليمي</span>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20 bg-gray-900/50 relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">خدمات متكاملة لحمايتك</h2>
                <p class="text-gray-400">نقدم لك مجموعة من الأدوات التي تجعل تجربتك الرقمية أكثر أماناً.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <a href="{{ route('report.create') }}" class="block bg-gray-950 p-8 rounded-2xl border border-gray-800 hover:border-red-500/50 hover:shadow-lg hover:shadow-red-900/10 transition-all hover:-translate-y-1 group relative">
                    <div class="w-14 h-14 bg-red-500/10 rounded-xl flex items-center justify-center mb-6 text-red-500 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 group-hover:text-red-400 transition-colors">نظام البلاغات</h3>
                    <p class="text-gray-400 leading-relaxed mb-6">
                        تعرضت للاحتيال؟ قدم بلاغاً فورياً عبر نظامنا الآمن، وسيقوم فريقنا المختص بمتابعة الحالة وتقديم الدعم اللازم.
                    </p>
                    <div class="inline-flex items-center text-red-500 font-bold text-sm group-hover:text-red-400 transition-colors">
                        اضغط لتقديم بلاغ
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 rtl:rotate-180 transition-transform group-hover:-translate-x-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </a>

                <a href="{{ route('articles.index') }}" class="block bg-gray-950 p-8 rounded-2xl border border-gray-800 hover:border-blue-500/50 hover:shadow-lg hover:shadow-blue-900/10 transition-all hover:-translate-y-1 group relative">
                    <div class="w-14 h-14 bg-blue-500/10 rounded-xl flex items-center justify-center mb-6 text-blue-500 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 6.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 6.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 6.253" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 group-hover:text-blue-400 transition-colors">المحتوى التعليمي</h3>
                    <p class="text-gray-400 leading-relaxed mb-6">
                        مكتبة متجددة من المقالات والنصائح لرفع وعيك حول أحدث أساليب الاحتيال.
                    </p>
                    <div class="inline-flex items-center text-blue-500 font-bold text-sm group-hover:text-blue-400 transition-colors">
                        تصفح المقالات
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 rtl:rotate-180 transition-transform group-hover:-translate-x-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </a>

                <!-- Feature 3 -->
                <div class="bg-gray-950 p-8 rounded-2xl border border-gray-800 hover:border-secondary/50 transition-colors group">
                    <div class="w-14 h-14 bg-green-500/10 rounded-xl flex items-center justify-center mb-6 text-green-500 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">خصوصية وأمان</h3>
                    <p class="text-gray-400 leading-relaxed">
                        بياناتك مشفرة ومحمية بالكامل. نحن نلتزم بأعلى معايير الخصوصية لضمان سرية معلوماتك وبلاغاتك.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Articles -->
    @if($articles->count() > 0)
    <section id="articles" class="py-20 relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-2">أحدث المقالات</h2>
                    <p class="text-gray-400">ابق على اطلاع بآخر أخبار الأمن السيبراني.</p>
                </div>
                <a href="{{ route('articles.index') }}" class="text-secondary hover:text-white transition-colors flex items-center gap-1 font-medium">
                    عرض الكل
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 rtl:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($articles as $article)
                    <article class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden hover:-translate-y-2 transition-transform duration-300 shadow-xl group">
                        <div class="relative h-48 overflow-hidden">
                            @if($article->image_path)
                                <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-700"></div>
                            @endif
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="bg-gray-800 text-gray-300 text-xs px-2 py-1 rounded-md border border-gray-700">{{ $article->category }}</span>
                                <span class="text-gray-500 text-xs">• {{ $article->published_at ? $article->published_at->diffForHumans() : '' }}</span>
                            </div>
                            <h3 class="text-xl font-bold mb-2 line-clamp-1 group-hover:text-secondary transition-colors">{{ $article->title }}</h3>
                            <p class="text-gray-400 text-sm line-clamp-3 leading-relaxed mb-4">
                                {{ Str::limit(strip_tags($article->content), 100) }}
                            </p>
                            @auth
                                <span class="text-secondary text-sm font-medium flex items-center gap-1 group-hover:gap-2 transition-all">
                                    اقرأ المزيد
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 rtl:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Footer -->
    <footer class="bg-gray-950 border-t border-gray-900 py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-1">
                 <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-secondary to-blue-600 rounded flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-white">Cyber Guardian</span>
                </div>
                <p class="text-gray-500 text-sm leading-relaxed">
                    منصة متكاملة تهدف لرفع الوعي الأمني ومكافحة الجرائم الإلكترونية في العالم العربي.
                </p>
            </div>
            
            <div>
                <h4 class="text-white font-bold mb-4">روابط سريعة</h4>
                <ul class="space-y-2 text-sm text-gray-500">
                    <li><a href="#" class="hover:text-secondary transition-colors">عن المنصة</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-secondary transition-colors">إنشاء حساب</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-secondary transition-colors">تسجيل الدخول</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4">الدعم والمساعدة</h4>
                <ul class="space-y-2 text-sm text-gray-500">
                    <li><a href="#" class="hover:text-secondary transition-colors">مركز المساعدة</a></li>
                    <li><a href="#" class="hover:text-secondary transition-colors">اتصل بنا</a></li>
                    <li><a href="#" class="hover:text-secondary transition-colors">الإبلاغ عن خلل</a></li>
                </ul>
            </div>

             <div>
                <h4 class="text-white font-bold mb-4">تابعنا</h4>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 bg-gray-900 rounded-full flex items-center justify-center text-gray-400 hover:text-white hover:bg-secondary transition-all">
                        <span class="sr-only">Twitter</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-12 pt-8 border-t border-gray-900 text-center text-gray-600 text-sm">
            &copy; {{ date('Y') }} Cyber Guardian. جميع الحقوق محفوظة.
        </div>
    </footer>
</div>
