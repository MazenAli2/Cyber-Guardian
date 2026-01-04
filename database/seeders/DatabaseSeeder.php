<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Cleanup Old Data
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        \App\Models\Incident::truncate();
        \App\Models\Article::truncate();
        \App\Models\Message::truncate();
        \Illuminate\Support\Facades\DB::table('notifications')->truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Default Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@cyber.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        $user = User::create([
            'name' => 'مستخدم افتراضي',
            'email' => 'user@cyber.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
        ]);

        // 3. Realistic Incidents
        \App\Models\Incident::create([
            'user_id' => $user->id,
            'subject' => 'تعرضت لابتزاز إلكتروني عبر واتساب',
            'description' => 'قام شخص مجهول بمراسلتي عبر واتساب وتهديدي بنشر صور خاصة إذا لم أقم بتحويل مبلغ مالي قدره 5000 ريال. لدي صور للمحادثة ورقم الهاتف.',
            'type' => 'blackmail',
            'status' => 'investigating',
        ]);

        \App\Models\Incident::create([
            'user_id' => $user->id,
            'subject' => 'سرقة حساب بنكي',
            'description' => 'لاحظت عمليات سحب غير معروفة من بطاقتي الائتمانية بعد الشراء من موقع مشبوه يدعي بيع عطور مخفضة. المبلغ المسروق 1200 ريال.',
            'type' => 'financial',
            'status' => 'pending',
        ]);

        \App\Models\Incident::create([
            'user_id' => $user->id,
            'subject' => 'رسائل تصيد تنتحل صفة البريد',
            'description' => 'وصلتني رسالة نصية تدعي أنها من البريد السعودي وتطلب سداد رسوم جمركية عبر رابط مشبوه. قمت بفتح الرابط ولكن لم أدخل بياناتي.',
            'type' => 'phishing',
            'status' => 'resolved',
        ]);

        \App\Models\Incident::create([
            'user_id' => $user->id,
            'subject' => 'اختراق حساب انستقرام',
            'description' => 'تم تغيير كلمة المرور والبريد الإلكتروني لحسابي التجاري في انستقرام. الحساب يحتوي على 50 ألف متابع ويتم استغلاله الآن في نشر إعلانات احتيالية.',
            'type' => 'hacking',
            'status' => 'pending',
        ]);

        // 4. Educational Articles
        \App\Models\Article::create([
            'user_id' => $admin->id,
            'title' => 'كيف تحمي نفسك من الابتزاز الإلكتروني؟',
            'slug' => \Illuminate\Support\Str::slug('كيف تحمي نفسك من الابتزاز الإلكتروني؟' . '-' . uniqid()),
            'content' => 'الابتزاز الإلكتروني هو جريمة يعاقب عليها القانون. لحماية نفسك: لا تشارك صوراً خاصة مع غرباء، قم بتأمين حساباتك بالتحقق الثنائي، وإذا تعرضت للابتزاز لا تدفع ولا تتفاوض وتواصل فوراً مع الجهات المختصة.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        \App\Models\Article::create([
            'user_id' => $admin->id,
            'title' => 'علامات تدل على أن الرابط "تصيد واحتيال"',
            'slug' => \Illuminate\Support\Str::slug('علامات تدل على أن الرابط تصيد واحتيال' . '-' . uniqid()),
            'content' => '1. الأخطاء الإملائية في الرابط. 2. طلب بيانات حساسة بشكل عاجل. 3. العروض الخيالية (ربحت مليون دولار). 4. الرسائل التي تثير الهلع (تم إيقاف حسابك البنكي). تأكد دائماً من المصدر الرسمي.',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);

        \App\Models\Article::create([
            'user_id' => $admin->id,
            'title' => 'أهمية تفعيل التحقق بخطوتين (2FA)',
            'slug' => \Illuminate\Support\Str::slug('أهمية تفعيل التحقق بخطوتين - 2fa' . '-' . uniqid()),
            'content' => 'كلمة المرور وحدها لم تعد كافية. تفعيل التحقق بخطوتين يضيف طبقة حماية إضافية عن طريق طلب رمز يصل لهاتفك عند تسجيل الدخول الجديد، مما يمنع المخترقين من الوصول لحسابك حتى لو سرقوا كلمة المرور.',
            'is_published' => true,
            'published_at' => now()->subDays(2),
        ]);
        
        \App\Models\Article::create([
            'user_id' => $admin->id,
            'title' => 'نصائح الشراء الآمن عبر الإنترنت',
            'slug' => \Illuminate\Support\Str::slug('نصائح الشراء الآمن عبر الإنترنت' . '-' . uniqid()),
            'content' => 'تسوق فقط من مواقع موثوقة ومعروفة. تأكد من وجود رمز القفل (HTTPS) في شريط العنوان. لا تحفظ بيانات بطاقتك في المواقع غير الآمنة. راجع كشف حسابك البنكي دورياً.',
            'is_published' => true,
            'published_at' => now()->subDays(5),
        ]);
    }
}
