<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Flash Message -->
        @if (session('status') === 'report-submitted')
            <div class="mb-6 bg-green-900/50 border border-green-700 text-green-200 p-4 rounded-lg flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ __('تم استلام بلاغك بنجاح. سيتم مراجعته من قبل فريقنا قريباً.') }}</span>
            </div>
        @endif

        <div class="flex justify-between items-center mb-6 px-4 sm:px-0">
            <h2 class="text-2xl font-bold text-white">{{ __('بلاغاتي') }}</h2>
            <a href="{{ route('report.create') }}" wire:navigate class="bg-secondary hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                </svg>
                {{ __('بلاغ جديد') }}
            </a>
        </div>

        <div class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-xl border border-gray-800">
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm text-gray-400">
                    <thead class="bg-gray-950 text-gray-200 uppercase font-medium">
                        <tr>
                            <th class="px-6 py-4">{{ __('رقم البلاغ') }}</th>
                            <th class="px-6 py-4">{{ __('الموضوع') }}</th>
                            <th class="px-6 py-4">{{ __('النوع') }}</th>
                            <th class="px-6 py-4">{{ __('تاريخ التقديم') }}</th>
                            <th class="px-6 py-4">{{ __('الحالة') }}</th>
                            <th class="px-6 py-4 text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @forelse ($reports as $report)
                            <tr class="hover:bg-gray-800/50 transition-colors group">
                                <td class="px-6 py-4 font-mono text-secondary">
                                    <a href="{{ route('report.show', $report) }}" wire:navigate class="hover:underline">#{{ $report->id }}</a>
                                </td>
                                <td class="px-6 py-4 font-medium text-white">
                                    <a href="{{ route('report.show', $report) }}" wire:navigate class="hover:text-secondary transition-colors">{{ $report->subject }}</a>
                                </td>
                                <td class="px-6 py-4">
                                    @switch($report->type)
                                        @case('financial') <span class="bg-red-500/10 text-red-400 px-2 py-1 rounded border border-red-500/20">مالي</span> @break
                                        @case('blackmail') <span class="bg-orange-500/10 text-orange-400 px-2 py-1 rounded border border-orange-500/20">ابتزاز</span> @break
                                        @case('phishing') <span class="bg-purple-500/10 text-purple-400 px-2 py-1 rounded border border-purple-500/20">تصيد</span> @break
                                        @default <span class="bg-gray-700 text-gray-300 px-2 py-1 rounded border border-gray-600">أخرى</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4" dir="ltr">{{ $report->created_at->format('Y-m-d') }}</td>
                                <td class="px-6 py-4">
                                    @switch($report->status)
                                        @case('pending')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                                قيد الانتظار
                                            </span>
                                            @break
                                        @case('investigating')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                                                جاري التحقيق
                                            </span>
                                            @break
                                        @case('resolved')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-green-500/10 text-green-400 border border-green-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                                                تم الحل
                                            </span>
                                            @break
                                        @case('closed')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-gray-700 text-gray-400 border border-gray-600">
                                                مغلق
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('report.show', $report) }}" wire:navigate class="bg-gray-800 hover:bg-secondary text-gray-300 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all inline-flex items-center gap-1 group-hover:scale-105">
                                        <span>عرض التفاصيل</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="h-12 w-12 text-gray-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414.414l5 5a1 1 0 01.414 1.414V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-lg font-medium">لا توجد بلاغات حتى الآن</p>
                                        <p class="text-sm">إذا كنت ضحية للاحتيال، لا تتردد في تقديم بلاغ جديد.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($reports->hasPages())
                <div class="bg-gray-900 px-6 py-4 border-t border-gray-800">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
