<div>
    <x-slot name="header">إدارة البلاغات</x-slot>

    <!-- Search Tool -->
    <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">
        <div class="relative w-full md:w-96">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" 
                   class="block w-full pl-10 pr-3 py-2 border border-gray-700 rounded-lg leading-5 bg-gray-900 text-gray-300 placeholder-gray-500 focus:outline-none focus:bg-gray-800 focus:border-secondary focus:ring-secondary sm:text-sm transition duration-150 ease-in-out" 
                   placeholder="بحث برقم البلاغ أو المستخدم...">
        </div>
        
        <div class="text-gray-400 text-sm">
            إجمالي البلاغات: <span class="font-bold text-white">{{ $reports->total() }}</span>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-950 text-gray-400 text-sm uppercase">
                    <tr>
                        <th class="px-6 py-4 font-medium">رقم مرجعي</th>
                        <th class="px-6 py-4 font-medium">المستخدم</th>
                        <th class="px-6 py-4 font-medium">الموضوع</th>
                        <th class="px-6 py-4 font-medium">النوع</th>
                        <th class="px-6 py-4 font-medium">الحالة</th>
                        <th class="px-6 py-4 font-medium">تاريخ التقديم</th>
                        <th class="px-6 py-4 font-medium text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-gray-300">
                    @forelse($reports as $report)
                        <tr class="hover:bg-gray-800/50 transition-colors" wire:key="report-{{ $report->id }}">
                            <td class="px-6 py-4 font-mono text-secondary">#{{ $report->id }}</td>
                            <td class="px-6 py-4 font-medium text-white flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-gray-700 flex items-center justify-center text-xs">
                                    {{ substr($report->user->name, 0, 1) }}
                                </div>
                                {{ $report->user->name }}
                            </td>
                            <td class="px-6 py-4">{{ Str::limit($report->subject, 30) }}</td>
                            <td class="px-6 py-4">
                                @switch($report->type)
                                    @case('financial') <span class="text-red-400 text-xs">مالي</span> @break
                                    @case('blackmail') <span class="text-orange-400 text-xs">ابتزاز</span> @break
                                    @case('phishing') <span class="text-purple-400 text-xs">تصيد</span> @break
                                    @default <span class="text-gray-400 text-xs">أخرى</span>
                                @endswitch
                            </td>
                            <td class="px-6 py-4">
                                @switch($report->status)
                                    @case('pending')
                                        <span class="px-2 py-1 text-xs font-bold rounded-full bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">جديد</span>
                                        @break
                                    @case('investigating')
                                        <span class="px-2 py-1 text-xs font-bold rounded-full bg-blue-500/10 text-blue-500 border border-blue-500/20">جاري التحقيق</span>
                                        @break
                                    @case('resolved')
                                        <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-500/10 text-green-500 border border-green-500/20">محسوم</span>
                                        @break
                                    @case('closed')
                                        <span class="px-2 py-1 text-xs font-bold rounded-full bg-gray-700 text-gray-400 border border-gray-600">مغلق</span>
                                        @break
                                @endswitch
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500" dir="ltr">{{ $report->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4 text-center flex justify-center gap-2">
                                <a href="{{ route('admin.reports.show', $report) }}" 
                                   wire:navigate
                                   class="bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 hover:text-blue-300 px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1 group">
                                    <span>عرض</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <button wire:click="confirmDelete({{ $report->id }})" 
                                        class="text-red-400 hover:text-red-300 hover:bg-red-500/10 p-2 rounded-lg transition-colors" 
                                        title="حذف">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                لا يوجد بلاغات لعرضها.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($reports->hasPages())
           <div class="px-6 py-4 border-t border-gray-800 bg-gray-900">
               {{ $reports->links() }}
           </div>
        @endif
    </div>


    <!-- Delete Confirmation Modal -->
    <x-confirmation-modal name="confirm-report-deletion" type="danger">
        <x-slot name="title">
            {{ __('حذف البلاغ') }}
        </x-slot>

        <x-slot name="content">
            {{ __('هل أنت متأكد أنك تريد حذف هذا البلاغ؟ لا يمكن التراجع عن هذا الإجراء.') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('close-modal', 'confirm-report-deletion')" wire:loading.attr="disabled">
                {{ __('إلغاء') }}
            </x-secondary-button>

            <x-danger-button class="mr-3" wire:click="deleteReport" wire:loading.attr="disabled">
                {{ __('حذف البلاغ') }}
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
