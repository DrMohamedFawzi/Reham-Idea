<?php
// ============================================================
//  db.php — اتصال ذكي بقاعدة البيانات مع fallback آمن
// ============================================================

$host    = '127.0.0.1';  // استخدام IP مباشرة بدلاً من localhost لتجنب مشكلة IPv6
$port    = '3306';
$db      = 'reham_platform';
$user    = 'root';
$pass    = '';           // كلمة مرور root في XAMPP فارغة افتراضياً
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::ATTR_TIMEOUT            => 5,    // timeout بعد 5 ثوانٍ بدل الانتظار الأبدي
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // ==============================================================
    //  رسالة خطأ ودية للمطور بدلاً من رسالة تقنية مخيفة
    // ==============================================================
    $errCode = $e->getCode();
    $errMsg  = $e->getMessage();

    // خطأ الاتصال (MySQL مغلق أو خاطئ)
    if (in_array($errCode, ['2002', 2002, 'HY000'])) {
        $userMsg = "⚠️ تعذّر الاتصال بقاعدة البيانات — تأكد من تشغيل <strong>MySQL</strong> في XAMPP Control Panel.";
    }
    // قاعدة البيانات غير موجودة
    elseif ($errCode == 1049) {
        $userMsg = "⚠️ قاعدة البيانات <code>$db</code> غير موجودة — قم بإنشائها أولاً عبر phpMyAdmin أو تشغيل <code>schema.sql</code>.";
    }
    // بيانات دخول خاطئة
    elseif ($errCode == 1045) {
        $userMsg = "⚠️ كلمة مرور MySQL خاطئة — تحقق من بيانات الاتصال في <code>db.php</code>.";
    }
    else {
        $userMsg = "⚠️ خطأ في قاعدة البيانات: <code>" . htmlspecialchars($errMsg) . "</code>";
    }

    // عرض صفحة خطأ جميلة بدلاً من die() القبيحة
    http_response_code(503);
    echo <<<HTML
    <!doctype html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>خطأ في الاتصال — ريهام</title>
        <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>body{font-family:'Tajawal',sans-serif;}</style>
    </head>
    <body class="min-h-screen bg-base-200 flex items-center justify-center p-6">
        <div class="max-w-lg w-full text-center space-y-6">
            <div class="text-6xl">🔌</div>
            <h1 class="text-2xl font-black text-error">فشل الاتصال بقاعدة البيانات</h1>
            <div class="alert alert-error rounded-2xl text-right shadow-lg">
                <i class="fa-solid fa-circle-xmark text-xl shrink-0"></i>
                <span class="text-sm">{$userMsg}</span>
            </div>
            <div class="card bg-base-100 rounded-2xl shadow p-6 text-right space-y-3">
                <p class="font-bold text-base-content flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-primary"></i> خطوات الحل:
                </p>
                <ol class="space-y-2 text-sm text-base-content/70 list-decimal list-inside">
                    <li>افتح <strong>XAMPP Control Panel</strong></li>
                    <li>اضغط <strong>Start</strong> بجانب <strong>MySQL</strong></li>
                    <li>إن استمر الخطأ: افتح phpMyAdmin وأنشئ قاعدة بيانات <code class="badge badge-ghost">reham_platform</code></li>
                    <li>شغّل ملف <code class="badge badge-ghost">schema.sql</code> داخل phpMyAdmin</li>
                </ol>
            </div>
            <a href="javascript:location.reload()" class="btn btn-primary rounded-xl gap-2 shadow-lg">
                <i class="fa-solid fa-rotate-right"></i> إعادة المحاولة
            </a>
        </div>
    </body>
    </html>
    HTML;
    exit();
}
