<div>
    <x-slot name="header">إدارة المستخدمين</x-slot>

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
                   placeholder="بحث بالاسم أو البريد...">
        </div>
        
        <div class="text-gray-400 text-sm">
            إجمالي المستخدمين: <span class="font-bold text-white">{{ $users->total() }}</span>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-950 text-gray-400 text-sm uppercase">
                    <tr>
                        <th class="px-6 py-4 font-medium">الاسم</th>
                        <th class="px-6 py-4 font-medium">البريد الإلكتروني</th>
                        <th class="px-6 py-4 font-medium">نوع الحساب</th>
                        <th class="px-6 py-4 font-medium">تاريخ الانضمام</th>
                        <th class="px-6 py-4 font-medium text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-gray-300">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-800/50 transition-colors {{ $user->is_banned ? 'bg-red-900/10' : '' }}" wire:key="user-{{ $user->id }}">
                            <td class="px-6 py-4 font-medium text-white flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center text-secondary text-xs font-bold">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                {{ $user->name }}
                            </td>
                            <td class="px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                @if($user->is_banned)
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-red-500/10 text-red-500 border border-red-500/20">محظور</span>
                                @elseif($user->is_admin)
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-500/10 text-green-500 border border-green-500/20">مدير نظام</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20">مستخدم</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500" dir="ltr">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($user->id !== auth()->id())
                                    <div class="flex items-center justify-center gap-1">
                                        <!-- Toggle Admin -->
                                        <button wire:click="toggleAdmin({{ $user->id }})" 
                                                class="p-2 rounded-lg transition-colors {{ $user->is_admin ? 'text-green-400 hover:bg-green-500/10' : 'text-gray-500 hover:text-green-400 hover:bg-gray-800' }}"
                                                title="{{ $user->is_admin ? 'إلغاء الصلاحيات' : 'ترقية لمدير' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="{{ $user->is_admin ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                            </svg>
                                        </button>

                                        <!-- Toggle Ban -->
                                        <button wire:click="toggleBan({{ $user->id }})" 
                                                wire:confirm="{{ $user->is_banned ? 'هل أنت متأكد من إلغاء حظر هذا المستخدم؟' : 'هل أنت متأكد من حظر هذا المستخدم؟ سيتم تسجيل خروجه فوراً.' }}"
                                                class="p-2 rounded-lg transition-colors {{ $user->is_banned ? 'text-yellow-500 hover:bg-yellow-500/10' : 'text-gray-500 hover:text-red-400 hover:bg-gray-800' }}"
                                                title="{{ $user->is_banned ? 'إلغاء الحظر' : 'حظر المستخدم' }}">
                                            @if($user->is_banned)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                </svg>
                                            @endif
                                        </button>

                                        <!-- Delete -->
                                        <button wire:click="confirmDelete({{ $user->id }})" 
                                                class="text-red-400 hover:text-red-300 hover:bg-red-500/10 p-2 rounded-lg transition-colors" 
                                                title="حذف المستخدم">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-12 h-12 mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    <p class="text-lg font-medium">لا توجد نتائج مطابقة</p>
                                    <p class="text-sm">جرب البحث بكلمات مختلفة</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
           <div class="px-6 py-4 border-t border-gray-800 bg-gray-900">
               {{ $users->links() }}
           </div>
        @endif
    </div>
    <!-- Delete Confirmation Modal -->
    <x-confirmation-modal name="confirm-user-deletion" type="danger">
        <x-slot name="title">
            {{ __('حذف المستخدم') }}
        </x-slot>

        <x-slot name="content">
            {{ __('هل أنت متأكد أنك تريد حذف هذا المستخدم؟ سيتم حذف جميع البيانات المتعلقة به نهائياً. لا يمكن التراجع عن هذا الإجراء.') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$dispatch('close-modal', 'confirm-user-deletion')" wire:loading.attr="disabled">
                {{ __('إلغاء') }}
            </x-secondary-button>

            <x-danger-button class="mr-3" wire:click="deleteUser" wire:loading.attr="disabled">
                {{ __('حذف المستخدم') }}
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
