<div>
    <x-slot name="header">إدارة المحتوى التعليمي</x-slot>

    <!-- Search & Create -->
    <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">
        <div class="relative w-full md:w-96">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" 
                   class="block w-full pl-10 pr-3 py-2 border border-gray-700 rounded-lg leading-5 bg-gray-900 text-gray-300 placeholder-gray-500 focus:outline-none focus:bg-gray-800 focus:border-secondary focus:ring-secondary sm:text-sm transition duration-150 ease-in-out" 
                   placeholder="بحث بعنوان المقال...">
        </div>
        
        <a href="{{ route('admin.articles.create') }}" class="bg-secondary hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
            </svg>
            إضافة مقال
        </a>
    </div>

    <!-- Articles Table -->
    <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-950 text-gray-400 text-sm uppercase">
                    <tr>
                        <th class="px-6 py-4 font-medium">الصورة</th>
                        <th class="px-6 py-4 font-medium">العنوان</th>
                        <th class="px-6 py-4 font-medium">الحالة</th>
                        <th class="px-6 py-4 font-medium">نشر بتاريخ</th>
                        <th class="px-6 py-4 font-medium text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-gray-300">
                    @forelse($articles as $article)
                        <tr class="hover:bg-gray-800/50 transition-colors" wire:key="article-{{ $article->id }}">
                            <td class="px-6 py-4">
                                @if($article->image_path)
                                    <img src="{{ Storage::url($article->image_path) }}" class="w-16 h-10 object-cover rounded-lg border border-gray-700" alt="Thumbnail">
                                @else
                                    <div class="w-16 h-10 bg-gray-800 rounded-lg border border-gray-700 flex items-center justify-center text-gray-500 text-xs">
                                        لا صورة
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-white">{{ Str::limit($article->title, 40) }}</td>
                            <td class="px-6 py-4">
                                <button wire:click="togglePublished({{ $article->id }})" 
                                        class="px-2 py-1 text-xs font-bold rounded-full transition-colors {{ $article->is_published ? 'bg-green-500/10 text-green-500 border border-green-500/20 hover:bg-green-500/20' : 'bg-gray-700 text-gray-400 border border-gray-600 hover:bg-gray-600' }}">
                                    {{ $article->is_published ? 'منشور' : 'مسودة' }}
                                </button>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500" dir="ltr">
                                {{ $article->published_at ? $article->published_at->format('Y-m-d') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-center flex justify-center gap-2">
                                <a href="{{ route('admin.articles.edit', $article) }}" 
                                   class="text-blue-400 hover:text-blue-300 hover:bg-blue-500/10 p-2 rounded-lg transition-colors" 
                                   title="تعديل">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <button wire:click="confirmDelete({{ $article->id }})" 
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
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                لا يوجد مقالات لعرضها.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($articles->hasPages())
           <div class="px-6 py-4 border-t border-gray-800 bg-gray-900">
               {{ $articles->links() }}
           </div>
        @endif
    </div>


    <!-- Delete Confirmation Modal -->
    <x-confirmation-modal name="confirm-article-deletion" type="danger">
        <x-slot name="title">
            {{ __('حذف المقال') }}
        </x-slot>

        <x-slot name="content">
            {{ __('هل أنت متأكد أنك تريد حذف هذا المقال؟ لا يمكن التراجع عن هذا الإجراء.') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('close-modal', 'confirm-article-deletion')" wire:loading.attr="disabled">
                {{ __('إلغاء') }}
            </x-secondary-button>

            <x-danger-button class="mr-3" wire:click="deleteArticle" wire:loading.attr="disabled">
                {{ __('حذف المقال') }}
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
