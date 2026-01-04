<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Welcome Banner -->
        <div class="relative overflow-hidden bg-gradient-to-r from-secondary to-blue-600 rounded-2xl shadow-xl p-8 md:p-12">
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-black/10 rounded-full blur-3xl"></div>
            </div>
            
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h2 class="text-3xl font-bold text-white mb-2">مرحباً، {{ auth()->user()->name }} 👋</h2>
                    <p class="text-blue-100 text-lg max-w-xl">
                        نحن هنا لمساعدتك. إذا واجهت أي تهديد أمني، لا تتردد في تقديم بلاغ فوري.
                    </p>
                </div>
                <a href="{{ route('report.create') }}" class="bg-white text-secondary hover:bg-gray-100 font-bold py-3 px-6 rounded-xl shadow-lg transition-transform hover:-translate-y-1 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    تقديم بلاغ جديد
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Reports -->
            <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl shadow-lg flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm font-medium mb-1">إجمالي البلاغات</p>
                    <h3 class="text-3xl font-bold text-white">{{ $stats['total'] }}</h3>
                </div>
                <div class="w-12 h-12 bg-gray-800 rounded-xl flex items-center justify-center text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414.414l5 5a1 1 0 01.414 1.414V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>

            <!-- Active Reports -->
            <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl shadow-lg flex items-center justify-between hover:border-yellow-500/30 transition-colors">
                <div>
                    <p class="text-yellow-500/80 text-sm font-medium mb-1">بلاغات نشطة</p>
                    <h3 class="text-3xl font-bold text-white">{{ $stats['active'] }}</h3>
                </div>
                <div class="w-12 h-12 bg-yellow-500/10 rounded-xl flex items-center justify-center text-yellow-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <!-- Resolved Reports -->
            <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl shadow-lg flex items-center justify-between hover:border-green-500/30 transition-colors">
                <div>
                    <p class="text-green-500/80 text-sm font-medium mb-1">بلاغات مكتملة</p>
                    <h3 class="text-3xl font-bold text-white">{{ $stats['resolved'] }}</h3>
                </div>
                <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center text-green-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Activity (Reports) -->
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">آخر النشاطات</h3>
                    <a href="{{ route('report.index') }}" class="text-sm text-secondary hover:text-white transition-colors">عرض كل البلاغات</a>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    @if($recent_reports->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-right">
                                <thead class="bg-gray-950 text-gray-400 text-xs uppercase font-semibold">
                                    <tr>
                                        <th class="px-6 py-4">الموضوع</th>
                                        <th class="px-6 py-4">الحالة</th>
                                        <th class="px-6 py-4">التاريخ</th>
                                        <th class="px-6 py-4 text-center">التفاصيل</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-800 text-gray-300 text-sm">
                                    @foreach($recent_reports as $report)
                                        <tr class="hover:bg-gray-800/50 transition-colors">
                                            <td class="px-6 py-4 font-medium text-white">{{ $report->subject }}</td>
                                            <td class="px-6 py-4">
                                                @switch($report->status)
                                                    @case('pending') <span class="bg-yellow-500/10 text-yellow-500 px-2 py-1 rounded-md text-xs border border-yellow-500/20">قيد الانتظار</span> @break
                                                    @case('investigating') <span class="bg-blue-500/10 text-blue-500 px-2 py-1 rounded-md text-xs border border-blue-500/20">جاري التحقيق</span> @break
                                                    @case('resolved') <span class="bg-green-500/10 text-green-500 px-2 py-1 rounded-md text-xs border border-green-500/20">محسوم</span> @break
                                                    @case('closed') <span class="bg-gray-500/10 text-gray-400 px-2 py-1 rounded-md text-xs border border-gray-500/20">مغلق</span> @break
                                                @endswitch
                                            </td>
                                            <td class="px-6 py-4 text-gray-500" dir="ltr">{{ $report->created_at->diffForHumans() }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <a href="{{ route('report.show', $report) }}" wire:navigate class="text-gray-400 hover:text-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-8 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <p>لا يوجد بلاغات حديثة.</p>
                            <a href="{{ route('report.create') }}" class="text-secondary hover:text-white mt-2 block font-medium">ابدأ بتقديم بلاغ</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Educational Content (Sidebar Style) -->
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">تثقيف أمني</h3>
                    <a href="{{ url('/#articles') }}" class="text-sm text-secondary hover:text-white transition-colors">المزيد</a>
                </div>

                <div class="space-y-4">
                    @forelse($articles as $article)
                        <article class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden shadow-lg hover:border-secondary/30 transition-all group">
                             <div class="relative h-32 overflow-hidden">
                                @if($article->image_path)
                                    <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-700"></div>
                                @endif
                            </div>
                            <div class="p-4">
                                <span class="bg-gray-800 text-gray-400 text-[10px] px-2 py-0.5 rounded border border-gray-700 mb-2 inline-block">{{ $article->category }}</span>
                                <h4 class="font-bold text-white mb-2 line-clamp-1 group-hover:text-secondary transition-colors">{{ $article->title }}</h4>
                                <a href="{{ url('/#articles') }}" class="text-xs text-gray-500 hover:text-white flex items-center gap-1">
                                    اقرأ المقال
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 rtl:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @empty
                         <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 text-center text-gray-500">
                            لا يوجد مقالات حالياً.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
