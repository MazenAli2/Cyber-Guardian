<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header -->
        <div class="flex items-center justify-between px-4 sm:px-0">
            <div class="flex items-center gap-4">
                <a href="{{ route('report.index') }}" wire:navigate class="p-2 bg-gray-900 rounded-lg text-gray-400 hover:text-white border border-gray-800 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h2 class="text-2xl font-bold text-white">
                    {{ __('تفاصيل البلاغ') }} <span class="text-secondary font-mono text-lg">#{{ $incident->id }}</span>
                </h2>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="{{ route('reports.print', $incident) }}" target="_blank" class="flex items-center gap-2 bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white px-4 py-2 rounded-lg text-sm transition-colors border border-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>طباعة</span>
                </a>
                
                <div class="px-3 py-1 rounded-full text-sm font-medium border
                    {{ $incident->status === 'resolved' ? 'bg-green-500/10 text-green-400 border-green-500/20' : 
                       ($incident->status === 'closed' ? 'bg-gray-700 text-gray-400 border-gray-600' : 
                       ($incident->status === 'investigating' ? 'bg-blue-500/10 text-blue-400 border-blue-500/20' : 
                       'bg-yellow-500/10 text-yellow-500 border-yellow-500/20')) }}">
                    @switch($incident->status)
                        @case('financial') مالي @break
                        @case('investigating') جاري التحقيق @break
                        @case('resolved') تم الحل @break
                        @case('closed') مغلق @break
                        @default قيد الانتظار
                    @endswitch
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Report Details Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Main Info Card -->
                <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden p-6 shadow-xl">
                    <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-800 pb-2">{{ $incident->subject }}</h3>
                    
                    <div class="prose prose-invert max-w-none text-gray-300">
                        <p>{{ $incident->description }}</p>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-4 text-sm text-gray-500">
                        <div class="flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span>{{ $incident->type }}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $incident->created_at->format('Y-m-d H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Updates / Admin Notes -->
                @if($incident->admin_notes)
                    <div class="bg-blue-900/20 border border-blue-800 rounded-xl overflow-hidden p-6 shadow-lg">
                        <h3 class="text-lg font-bold text-blue-400 mb-2 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ __('ملاحظات المشرف') }}
                        </h3>
                        <p class="text-gray-300">{{ $incident->admin_notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Chat Column -->
            <div class="lg:col-span-1">
                <livewire:incident-chat :incident="$incident" />
            </div>
        </div>
    </div>
</div>
