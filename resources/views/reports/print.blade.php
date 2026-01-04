<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تقرير بلاغ #{{ $incident->id }} - Cyber Guardian</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .shadow-lg, .shadow-xl, .shadow-md {
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="bg-white text-gray-900 font-sans p-8 md:p-12">
    
    <!-- Action Bar (Hidden in Print) -->
    <div class="no-print fixed top-6 left-6 z-50">
        <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold shadow-lg hover:bg-blue-700 transition flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            طباعة التقرير
        </button>
    </div>

    <!-- Report Header -->
    <div class="border-b-2 border-gray-800 pb-6 mb-8 flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-black mb-2">Cyber Guardian</h1>
            <p class="text-gray-600 text-sm">منصة مكافحة الجرائم الإلكترونية</p>
        </div>
        <div class="text-left">
            <h2 class="text-xl font-bold text-gray-800">تقرير بلاغ حادثة</h2>
            <p class="text-gray-500 font-mono mt-1">#{{ $incident->id }}</p>
            <p class="text-gray-500 text-sm mt-1">تاريخ: {{ now()->format('Y-m-d H:i') }}</p>
        </div>
    </div>

    <!-- Incident Details -->
    <div class="grid grid-cols-2 gap-8 mb-8">
        <div class="space-y-4">
            <div>
                <h3 class="font-bold text-gray-500 text-sm uppercase mb-1">صاحب البلاغ</h3>
                <p class="text-lg font-bold">{{ $incident->user->name }}</p>
                <p class="text-gray-600">{{ $incident->user->email }}</p>
            </div>
            
            <div>
                <h3 class="font-bold text-gray-500 text-sm uppercase mb-1">تفاصيل الحادثة</h3>
                <div class="flex gap-4 mb-2">
                    <span class="block font-bold">النوع:</span>
                    <span>
                         @switch($incident->type)
                            @case('financial') احتيال مالي @break
                            @case('blackmail') ابتزاز @break
                            @case('phishing') تصيد إلكتروني @break
                            @default أخرى
                        @endswitch
                    </span>
                </div>
                <div class="flex gap-4">
                    <span class="block font-bold">الحالة:</span>
                    <span>
                         @switch($incident->status)
                            @case('pending') جديد @break
                            @case('investigating') جاري التحقيق @break
                            @case('resolved') تم الحل @break
                            @case('closed') مغلق @break
                        @endswitch
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Description -->
    <div class="mb-10">
        <h3 class="font-bold text-gray-800 border-b border-gray-200 pb-2 mb-4 text-lg">الموضوع والوصف</h3>
        <h4 class="font-bold text-xl mb-3">{{ $incident->subject }}</h4>
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 text-gray-800 leading-relaxed text-justify">
            {{ $incident->description }}
        </div>
    </div>

    <!-- Chat History -->
    @if($incident->messages->count() > 0)
    <div class="mb-10">
        <h3 class="font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6 text-lg">سجل المحادثة والإجراءات</h3>
        <div class="space-y-6">
            @foreach($incident->messages as $message)
                <div class="flex gap-4 {{ $message->is_admin_reply ? 'bg-blue-50/50' : '' }} p-4 rounded-lg border border-gray-100">
                    <div class="w-24 text-gray-500 text-xs font-mono pt-1">
                        {{ $message->created_at->format('Y-m-d') }}
                        <br>
                        {{ $message->created_at->format('H:i') }}
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-sm mb-1 {{ $message->is_admin_reply ? 'text-blue-600' : 'text-gray-700' }}">
                            {{ $message->is_admin_reply ? 'الدعم الفني (Admin)' : $incident->user->name }}
                        </p>
                        
                        @if($message->body)
                            <p class="text-gray-800">{{ $message->body }}</p>
                        @endif

                        @if($message->attachment_path)
                            <div class="mt-2 text-sm text-gray-500 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                </svg>
                                [مرفق: {{ basename($message->attachment_path) }}]
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Footer -->
    <div class="mt-12 pt-6 border-t border-gray-200 text-center text-gray-500 text-sm">
        <p>تم استخراج هذا التقرير من منصة Cyber Guardian الرقمية.</p>
        <p class="mt-1">report_id: {{ $incident->id }} | signature: {{ md5($incident->created_at . $incident->id) }}</p>
    </div>

    <script>
        // Auto print on load (Optional, maybe better to let user click)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
