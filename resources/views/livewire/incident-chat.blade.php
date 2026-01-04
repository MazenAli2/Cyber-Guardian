<div class="flex flex-col h-[500px] bg-gray-900 border border-gray-800 rounded-xl overflow-hidden shadow-2xl">
    <!-- Chat Header -->
    <div class="px-6 py-4 bg-gray-950 border-b border-gray-800 flex items-center justify-between">
        <h3 class="font-bold text-gray-100 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            {{ __('المحادثة المباشرة') }}
        </h3>
    </div>

    <!-- Messages Area -->
    <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-900/50" id="chat-messages">
        @forelse ($messages as $message)
            <div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="flex items-end max-w-[80%] {{ $message->user_id === auth()->id() ? 'flex-row-reverse' : 'flex-row' }} gap-2">
                    <!-- Avatar -->
                    <div class="flex-shrink-0">
                        @if ($message->user->profile_photo_path)
                            <img src="{{ asset('storage/' . $message->user->profile_photo_path) }}" class="h-8 w-8 rounded-full border border-gray-700 object-cover" alt="{{ $message->user->name }}">
                        @else
                            <div class="h-8 w-8 rounded-full bg-gray-800 border border-gray-700 flex items-center justify-center text-xs text-gray-400 font-bold">
                                {{ substr($message->user->name, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <!-- Message Bubble -->
                    <div class="px-4 py-2 rounded-2xl text-sm shadow-md {{ $message->user_id === auth()->id() ? 'bg-secondary text-white rounded-br-none' : 'bg-gray-800 text-gray-200 rounded-bl-none border border-gray-700' }}">
                        @if($message->attachment_path)
                            <div class="mb-2">
                                @php
                                    $extension = pathinfo($message->attachment_path, PATHINFO_EXTENSION);
                                    $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                                @endphp

                                @if($isImage)
                                    <a href="{{ Storage::url($message->attachment_path) }}" target="_blank" class="block">
                                        <img src="{{ Storage::url($message->attachment_path) }}" class="max-w-[200px] rounded-lg border border-white/10 hover:opacity-90 transition-opacity" alt="مرفق">
                                    </a>
                                @else
                                    <a href="{{ Storage::url($message->attachment_path) }}" target="_blank" class="flex items-center gap-2 p-2 bg-black/20 rounded-lg hover:bg-black/30 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                        </svg>
                                        <div class="text-xs">
                                            <p class="font-bold truncate max-w-[150px]">ملف مرفق</p>
                                            <span class="opacity-75 uppercase">{{ $extension }}</span>
                                        </div>
                                    </a>
                                @endif
                            </div>
                        @endif

                        @if($message->body)
                            <p>{{ $message->body }}</p>
                        @endif
                        
                        <span class="text-[10px] {{ $message->user_id === auth()->id() ? 'text-blue-100' : 'text-gray-500' }} block mt-1 opacity-75">
                            {{ $message->created_at->format('H:i') }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center h-full text-gray-500 opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                <p>{{ __('لا توجد رسائل بعد. ابدأ المحادثة!') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Input Area -->
    <div class="p-4 bg-gray-950 border-t border-gray-800">
        <!-- Attachment Preview -->
        @if ($attachment)
            <div class="mb-3 p-2 bg-gray-900 border border-gray-800 rounded-lg flex items-center justify-between animate-pulse">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                    </svg>
                    <span class="text-sm text-gray-300 truncate max-w-[200px]">
                        {{ $attachment->getClientOriginalName() }}
                    </span>
                </div>
                <button wire:click="$set('attachment', null)" type="button" class="text-gray-500 hover:text-red-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        <form wire:submit="sendMessage" class="flex gap-2 items-end">
            <!-- File Input Trigger -->
            <div class="relative">
                <input type="file" wire:model="attachment" id="file-upload" class="hidden">
                <label for="file-upload" class="p-3 mb-0.5 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 cursor-pointer transition-colors block border border-transparent hover:border-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                    </svg>
                </label>
            </div>

            <input type="text"
                wire:model="body"
                placeholder="{{ __('اكتب رسالتك هنا...') }}"
                class="flex-1 bg-gray-900 border-gray-800 text-white rounded-lg focus:border-secondary focus:ring-secondary placeholder-gray-600 py-3"
                autocomplete="off"
            >
            
            <button type="submit"
                class="px-4 py-3 bg-secondary hover:bg-blue-600 text-white rounded-lg transition-colors flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                wire:loading.attr="disabled"
                wire:target="sendMessage, attachment"
            >
                <div wire:loading.remove wire:target="sendMessage, attachment">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform rotate-90 rtl:-rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </div>
                
                <div wire:loading wire:target="sendMessage, attachment">
                    <svg class="animate-spin h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
            </button>
        </form>
    </div>
</div>
