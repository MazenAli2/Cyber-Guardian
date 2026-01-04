<div>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.articles.index') }}" class="text-gray-400 hover:text-white transition-colors">
                المحتوى التعليمي
            </a>
            <span class="text-gray-600">/</span>
            <span>تعديل المقال</span>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form wire:submit="save" class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg p-6 space-y-6">
            
            <!-- Title -->
            <div>
                <x-input-label for="title" :value="__('عنوان المقال')" />
                <x-text-input wire:model="title" id="title" class="block mt-1 w-full" type="text" required />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category -->
                <div>
                    <x-input-label for="category" :value="__('التصنيف')" />
                    <select wire:model="category" id="category" class="block mt-1 w-full bg-gray-800 border-gray-700 text-white focus:border-secondary focus:ring-secondary rounded-lg shadow-sm">
                        <option value="general">عام</option>
                        <option value="news">أخبار</option>
                        <option value="security">أمن سيبراني</option>
                        <option value="fraud">طرق احتيال</option>
                    </select>
                    <x-input-error :messages="$errors->get('category')" class="mt-2" />
                </div>

                <!-- Status -->
                <div class="flex items-center mt-8">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="is_published" class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-800 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-secondary"></div>
                        <span class="ms-3 text-sm font-medium text-gray-300">نشر فوراً</span>
                    </label>
                </div>
            </div>

            <!-- Image -->
            <div>
                <x-input-label for="image" :value="__('صورة المقال')" />
                <input type="file" wire:model="image" id="image" class="block mt-1 w-full text-sm text-gray-400
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-gray-800 file:text-white
                    hover:file:bg-gray-700
                "/>
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                
                @if ($image) 
                    <div class="mt-4">
                        <span class="block text-xs text-gray-500 mb-1">معاينة الصورة الجديدة:</span>
                        <img src="{{ $image->temporaryUrl() }}" class="w-48 h-32 object-cover rounded-lg border border-gray-700">
                    </div>
                @elseif($article->image_path)
                    <div class="mt-4">
                        <span class="block text-xs text-gray-500 mb-1">الصورة الحالية:</span>
                        <img src="{{ Storage::url($article->image_path) }}" class="w-48 h-32 object-cover rounded-lg border border-gray-700">
                    </div>
                @endif
            </div>

            <!-- Content -->
            <div>
                <x-input-label for="content" :value="__('المحتوى')" />
                <textarea wire:model="content" id="content" rows="10" class="block mt-1 w-full bg-gray-800 border-gray-700 text-white focus:border-secondary focus:ring-secondary rounded-lg shadow-sm placeholder-gray-500" placeholder="اكتب محتوى المقال هنا..."></textarea>
                <x-input-error :messages="$errors->get('content')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-800">
                <a href="{{ route('admin.articles.index') }}" class="text-gray-400 hover:text-white transition-colors">إلغاء</a>
                <x-primary-button>
                    {{ __('حفظ التغييرات') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
