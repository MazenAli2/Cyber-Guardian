<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-xl border border-gray-800">
            <div class="p-6 text-gray-100">
                <header class="mb-6">
                    <h2 class="text-lg font-medium text-white">
                        {{ __('تقديم بلاغ جديد') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-400">
                        {{ __('يرجى ملء النموذج أدناه بدقة لمساعدتنا في معالجة طلبك بأسرع وقت.') }}
                    </p>
                </header>

                <form wire:submit="save" class="space-y-6">
                    
                    <!-- Subject -->
                    <div>
                        <x-input-label for="subject" :value="__('موضوع البلاغ')" />
                        <x-text-input wire:model="subject" id="subject" class="block mt-1 w-full" type="text" placeholder="مثال: تعرضت للاحتيال عبر واتساب" required autofocus />
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </div>

                    <!-- Type -->
                    <div>
                        <x-input-label for="type" :value="__('نوع الاحتيال')" />
                        <select wire:model="type" id="type" class="block mt-1 w-full bg-gray-800 border-gray-700 text-white focus:border-secondary focus:ring-secondary rounded-lg shadow-sm">
                            <option value="financial">احتيال مالي</option>
                            <option value="blackmail">بتزاز إلكتروني</option>
                            <option value="phishing">رسائل تصيد (Phishing)</option>
                            <option value="other">أخرى</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div>
                        <x-input-label for="description" :value="__('تفاصيل الواقعة')" />
                        <textarea wire:model="description" id="description" rows="5" class="block mt-1 w-full bg-gray-800 border-gray-700 text-white focus:border-secondary focus:ring-secondary rounded-lg shadow-sm placeholder-gray-500" placeholder="اشرح بالتفصيل ما حدث، بما في ذلك التواريخ وأي معلومات قد تساعد في التحقيق..."></textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>
                            {{ __('إرسال البلاغ') }}
                        </x-primary-button>

                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-400 hover:text-white underline">
                            {{ __('إلغاء') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
