<div>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.index') }}" class="text-gray-400 hover:text-white transition-colors">
                البلاغات
            </a>
            <span class="text-gray-600">/</span>
            <span>بلاغ #{{ $incident->id }}</span>
        </div>
        <div>
            <a href="{{ route('reports.print', $incident) }}" target="_blank" class="flex items-center gap-2 bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white px-4 py-2 rounded-lg text-sm transition-colors border border-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>طباعة التقرير</span>
            </a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Main Details (Left Col) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-lg">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-white mb-2">{{ $incident->subject }}</h2>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="text-gray-500">{{ $incident->created_at->format('Y-m-d H:i') }}</span>
                            <span class="text-gray-700">|</span>
                            <span class="text-gray-400">النوع: {{ $incident->type }}</span>
                        </div>
                    </div>
                     @switch($incident->status)
                        @case('pending') <span class="bg-yellow-500/10 text-yellow-500 px-3 py-1 rounded-full text-sm font-bold border border-yellow-500/20">جديد</span> @break
                        @case('investigating') <span class="bg-blue-500/10 text-blue-500 px-3 py-1 rounded-full text-sm font-bold border border-blue-500/20">جاري التحقيق</span> @break
                        @case('resolved') <span class="bg-green-500/10 text-green-500 px-3 py-1 rounded-full text-sm font-bold border border-green-500/20">محسوم</span> @break
                        @case('closed') <span class="bg-gray-700 text-gray-400 px-3 py-1 rounded-full text-sm font-bold border border-gray-600">مغلق</span> @break
                    @endswitch
                </div>

                <div class="prose prose-invert max-w-none">
                    <h3 class="text-gray-300 font-bold mb-2">تفاصيل الواقعة:</h3>
                    <p class="text-gray-400 leading-relaxed whitespace-pre-line bg-gray-950/50 p-4 rounded-lg border border-gray-800">
                        {{ $incident->description }}
                    </p>
                </div>
            </div>

            <!-- User Info -->
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-lg flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-secondary/20 flex items-center justify-center text-secondary font-bold text-xl">
                    {{ substr($incident->user->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-white font-bold">{{ $incident->user->name }}</h3>
                    <p class="text-gray-500 text-sm">{{ $incident->user->email }}</p>
                </div>
                <div class="mr-auto">
                    <a href="mailto:{{ $incident->user->email }}" class="text-gray-400 hover:text-white border border-gray-700 hover:bg-gray-800 px-3 py-1 rounded transition-colors text-sm">
                        مراسلة
                    </a>
                </div>
            </div>
        </div>

        <!-- Action Panel (Right Col) -->
        <div class="space-y-6">
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-lg">
                <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-800 pb-2 flex justify-between items-center">
                    <span>إجراءات إدارية</span>
                    <a href="{{ route('reports.print', $incident) }}" target="_blank" class="text-xs bg-gray-800 hover:bg-white hover:text-gray-900 border border-gray-700 text-gray-300 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2-2v4h10z" />
                        </svg>
                        طباعة
                    </a>
                </h3>
                
                 @if (session('status') === 'incident-updated')
                    <div class="mb-4 bg-green-500/10 text-green-400 p-3 rounded-lg text-sm border border-green-500/20">
                        {{ __('تم تحديث حالة البلاغ بنجاح.') }}
                    </div>
                @endif

                <form wire:submit="updateStatus" class="space-y-4">
                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">تحديث الحالة</label>
                        <select wire:model="status" class="w-full bg-gray-950 border-gray-700 text-white rounded-lg focus:border-secondary focus:ring-secondary">
                            <option value="pending">جديد (Pending)</option>
                            <option value="investigating">جاري التحقيق (Investigating)</option>
                            <option value="resolved">محسوم (Resolved)</option>
                            <option value="closed">مغلق (Closed)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm font-medium mb-1">ملاحظات الإدارة (للمستخدم)</label>
                        <textarea wire:model="admin_notes" rows="4" class="w-full bg-gray-950 border-gray-700 text-white rounded-lg focus:border-secondary focus:ring-secondary placeholder-gray-600" placeholder="اكتب ملاحظات ستظهر للمستخدم..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-secondary hover:bg-blue-600 text-white font-bold py-2 rounded-lg transition-colors shadow-lg shadow-secondary/20">
                        حفظ التغييرات
                    </button>
                </form>
            </div>
            <!-- Chat Component -->
            <livewire:incident-chat :incident="$incident" />
        </div>
    </div>
</div>
