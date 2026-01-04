<div>
    <x-slot name="header">نظرة عامة</x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl shadow-lg">
            <h3 class="text-gray-500 text-sm font-medium mb-1">إجمالي المستخدمين</h3>
            <div class="flex items-center gap-2">
                <span class="text-4xl font-bold text-white">{{ $users_count }}</span>
                <span class="text-green-500 text-sm bg-green-500/10 px-2 py-0.5 rounded-full">+12%</span>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl shadow-lg">
             <h3 class="text-gray-500 text-sm font-medium mb-1">بلاغات جديدة</h3>
            <div class="flex items-center gap-2">
                <span class="text-4xl font-bold text-white">0</span>
                <span class="text-gray-600 text-sm">لا يوجد بلاغات</span>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl shadow-lg">
             <h3 class="text-gray-500 text-sm font-medium mb-1">حالة النظام</h3>
            <div class="flex items-center gap-2">
                <span class="text-xl font-bold text-green-400">آمن ومستقر</span>
                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
            </div>
        </div>
    </div>
    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <!-- Incident Types Chart -->
        <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl shadow-lg"
             x-data="{
                init() {
                    new Chart(this.$refs.typesChart, {
                        type: 'doughnut',
                        data: {
                            labels: ['مالي', 'ابتزاز', 'تصيد', 'أخرى'],
                            datasets: [{
                                data: [
                                    {{ $incident_types['financial'] ?? 0 }},
                                    {{ $incident_types['blackmail'] ?? 0 }},
                                    {{ $incident_types['phishing'] ?? 0 }},
                                    {{ $incident_types['other'] ?? 0 }}
                                ],
                                backgroundColor: [
                                    'rgba(239, 68, 68, 0.7)',  // Red (Financial)
                                    'rgba(249, 115, 22, 0.7)', // Orange (Blackmail)
                                    'rgba(168, 85, 247, 0.7)', // Purple (Phishing)
                                    'rgba(75, 85, 99, 0.7)'   // Gray (Other)
                                ],
                                borderColor: 'rgba(17, 24, 39, 1)', // Dark border
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: { color: '#9ca3af', font: { family: 'inherit' } }
                                },
                                title: {
                                    display: true,
                                    text: 'توزيع أنواع الجرائم',
                                    color: '#fff',
                                    font: { size: 16, family: 'inherit' }
                                }
                            }
                        }
                    });
                }
             }">
            <canvas x-ref="typesChart"></canvas>
        </div>

        <!-- Monthly Trend Chart -->
        <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl shadow-lg"
             x-data="{
                init() {
                    new Chart(this.$refs.trendChart, {
                        type: 'line',
                        data: {
                            labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
                            datasets: [{
                                label: 'عدد البلاغات',
                                data: @json(collect(range(1, 12))->map(fn($m) => $monthly_trend->get($m) ?? 0)),
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(75, 85, 99, 0.2)' },
                                    ticks: { color: '#9ca3af', stepSize: 1 }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { color: '#9ca3af' }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                title: {
                                    display: true,
                                    text: 'إحصائيات البلاغات خلال العام',
                                    color: '#fff',
                                    font: { size: 16, family: 'inherit' }
                                }
                            }
                        }
                    });
                }
             }">
            <canvas x-ref="trendChart"></canvas>
        </div>
    </div>
    <!-- Latest Users Table -->
    <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-800 flex justify-between items-center">
            <h3 class="text-lg font-bold text-white">أحدث المستخدمين</h3>
            <a href="#" class="text-sm text-secondary hover:text-blue-400">عرض الكل</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-950 text-gray-400 text-sm uppercase">
                    <tr>
                        <th class="px-6 py-4 font-medium">الاسم</th>
                        <th class="px-6 py-4 font-medium">البريد الإلكتروني</th>
                        <th class="px-6 py-4 font-medium">تاريخ التسجيل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-gray-300">
                    @forelse($latest_users as $user)
                        <tr class="hover:bg-gray-800/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-white">{{ $user->name }}</td>
                            <td class="px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500" dir="ltr">{{ $user->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                لا يوجد مستخدمين حتى الآن.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
