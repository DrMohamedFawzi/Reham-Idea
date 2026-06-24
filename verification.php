<?php 
session_start(); 

// 1. استدعاء ملف الاتصال بقاعدة البيانات لربط الواجهة برمجياً حركياً
require_once 'db.php'; 

$flash = null; 
if (isset($_SESSION['flash'])) { 
    $flash = $_SESSION['flash']; 
    unset($_SESSION['flash']); 
} 

// معرف المستخدم الافتراضي (سيتم ربطه بـ $_SESSION['user_id'] الحقيقي بعد بناء صفحة auth.php)
$user_id = $_SESSION['user_id'] ?? 1;

// 2. جلب المستندات الحقيقية المرفوعة لهذا المستخدم من قاعدة البيانات
try {
    $stmt = $pdo->prepare("SELECT * FROM `verification_documents` WHERE `user_id` = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $db_docs = $stmt->fetchAll();
} catch (\PDOException $e) {
    $db_docs = []; // مصفوفة فارغة في حال حدوث خطأ أو عدم وجود الجداول بعد
}

// 3. هيكلة البيانات الافتراضية لدمجها مع الحالات القادمة من قاعدة البيانات بمرونة
$default_keys = [
    'id_card'   => ['name' => 'الهوية الشخصية / جواز السفر', 'icon' => 'fa-solid fa-id-card'],
    'team_cv'   => ['name' => 'السيرة الذاتية لخبراء وفريق العمل', 'icon' => 'fa-solid fa-users-gear'],
    'ownership' => ['name' => 'مستند إثبات ملكية الفكرة / براءة الفكرة', 'icon' => 'fa-solid fa-certificate']
];

$docs = [];
$total_accepted = 0;

foreach ($default_keys as $key => $meta) {
    // البحث داخل قاعدة البيانات عن الملف المرفوع المطابق للمفتاح الحركي الحالي
    $found_index = array_search($key, array_column($db_docs, 'doc_key'));
    
    if ($found_index !== false) {
        $current_status = $db_docs[$found_index]['status'];
        if ($current_status === 'مقبول') {
            $total_accepted++;
        }
        $docs[] = [
            'key'    => $key,
            'name'   => $meta['name'],
            'status' => $current_status,
            'icon'   => $meta['icon']
        ];
    } else {
        // حالة افتراضية ناعمة ومنظمة للمستخدم الذي لم يقم بالرفع لأول مرة
        $docs[] = [
            'key'    => $key,
            'name'   => $meta['name'],
            'status' => 'لم يتم الرفع بعد', 
            'icon'   => $meta['icon']
        ];
    }
}

// حساب حالة التوثيق الإجمالية للحساب
$is_fully_verified = ($total_accepted === count($default_keys));

// دالة متطورة لتخصيص الأوسمة بناءً على حالة المستند بصرياً
function statusBadge(string $status): array { 
    $status = trim($status); 
    return match($status) { 
        'مقبول' => [
            'class' => 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20',
            'icon' => 'fa-solid fa-circle-check',
            'label' => $status
        ], 
        'مرفوض' => [
            'class' => 'bg-error/10 text-error border-error/20',
            'icon' => 'fa-solid fa-circle-xmark',
            'label' => $status
        ], 
        'قيد المراجعة' => [
            'class' => 'bg-amber-500/10 text-amber-600 border-amber-500/20',
            'icon' => 'fa-solid fa-spinner animate-spin',
            'label' => $status
        ],
        default => [
            'class' => 'bg-base-300 text-base-content/60 border-base-300',
            'icon' => 'fa-regular fa-folder-open',
            'label' => $status
        ], 
    }; 
} 
?> 
<!doctype html> 
<html lang="ar" dir="rtl" data-theme="light"> 
<head> 
    <meta charset="utf-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" /> 
    <title>التحقق من الهوية والملفات الرسمية - ريهام</title> 
    
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" /> 
    <script src="https://cdn.tailwindcss.com"></script> 
    
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            scroll-behavior: smooth;
        }
        .file-input-wrapper:focus-within {
            border-color: var(--p);
            background-color: rgba(var(--p), 0.02);
        }
    </style>
</head> 
<body class="min-h-screen bg-base-200/60 antialiased overflow-x-hidden"> 

    <div class="drawer lg:drawer-open"> 
        <input id="sidebar-drawer" type="checkbox" class="drawer-toggle" /> 
        
        <div class="drawer-content flex flex-col min-w-0"> 
            
            <div class="navbar bg-base-100 border-b border-base-300/60 px-4 md:px-8 sticky top-0 z-40 backdrop-blur-md bg-white/80"> 
                <div class="navbar-start"> 
                    <label for="sidebar-drawer" class="btn btn-ghost btn-circle lg:hidden text-primary">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </label> 
                    <div class="flex items-center gap-2 mr-2">
                        <div class="p-1.5 bg-primary/10 text-primary rounded-lg hidden sm:block">
                            <i class="fa-solid fa-id-card-clip text-sm"></i>
                        </div>
                        <span class="font-black text-xl bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">توثيق الحساب والملفات</span> 
                    </div>
                </div> 
                <div class="navbar-end gap-2"> 
                    <a class="btn btn-ghost btn-sm rounded-xl gap-2 font-bold" href="dashboard.php">
                        <i class="fa-solid fa-gauge-high text-xs opacity-70"></i>
                        <span>لوحة التحكم</span>
                    </a> 
                </div> 
            </div> 
            
            <main class="p-4 md:p-8 space-y-6 max-w-[1400px] w-full mx-auto"> 
                
                <?php if ($flash): ?> 
                    <div class="alert alert-success shadow-lg border border-success/20 rounded-2xl p-4" data-aos="fade-down">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span class="font-semibold"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></span>
                    </div> 
                <?php endif; ?> 
                
                <div class="card bg-base-100 border border-base-300/40 p-5 rounded-2xl shadow-sm" data-aos="fade-up" data-aos-duration="500">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl <?= $is_fully_verified ? 'bg-emerald-500/10 text-emerald-500' : 'bg-amber-500/10 text-amber-500'; ?> flex items-center justify-center text-xl">
                                <i class="fa-solid <?= $is_fully_verified ? 'fa-shield-check' : 'fa-shield-halved'; ?>"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-black text-base-content/90">مستوى أمان وتوثيق فكرة المشروع</h2>
                                <p class="text-xs text-base-content/60 mt-0.5">يتطلب النظام اكتمال مراجعة كافة الملفات للحصول على شارة الحساب الموثق والمؤهل للمنح.</p>
                            </div>
                        </div>
                        
                        <?php if ($is_fully_verified): ?>
                            <span class="badge border font-black px-3.5 py-4 rounded-xl text-xs gap-1.5 bg-emerald-500/10 text-emerald-600 border-emerald-500/20">
                                <i class="fa-solid fa-badge-check text-[10px]"></i> حساب موثق بالكامل قانونياً
                            </span>
                        <?php else: ?>
                            <span class="badge border font-black px-3.5 py-4 rounded-xl text-xs gap-1.5 bg-amber-500/10 text-amber-600 border-amber-500/20">
                                <i class="fa-solid fa-triangle-exclamation text-[10px]"></i> قيد التدقيق والمراجعة
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start"> 
                    
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl lg:col-span-1" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100"> 
                        <div class="card-body p-5 sm:p-6"> 
                            <h2 class="text-base font-black flex items-center gap-2 text-base-content/90 border-b border-base-300/40 pb-3">
                                <i class="fa-solid fa-cloud-arrow-up text-primary"></i>
                                <span>مركز رفع المستندات الرسمية</span>
                            </h2> 
                            <p class="text-xs opacity-60 leading-relaxed mt-1">يرجى إرفاق نسخ واضحة ومحدثة لضمان سرعة معالجة وتدقيق الطلب من اللجنة المختصة.</p> 
                            
                            <form method="post" action="verification_action.php" enctype="multipart/form-data" class="mt-4 space-y-4"> 
                                
                                <label class="form-control w-full file-input-wrapper transition-all border border-base-300 p-3 rounded-xl bg-base-200/30"> 
                                    <div class="label pt-0"><span class="label-text font-bold text-xs text-base-content/80">الهوية الشخصية / جواز السفر</span></div> 
                                    <input class="file-input file-input-bordered file-input-sm w-full rounded-lg text-xs" type="file" name="id_card" accept="image/*,application/pdf" /> 
                                    <div class="text-[10px] opacity-40 mt-1.5"><i class="fa-solid fa-circle-info"></i> الصيغ المدعومة: PDF, PNG, JPG بحد أقصى 5 ميجابايت</div>
                                </label> 
                                
                                <label class="form-control w-full file-input-wrapper transition-all border border-base-300 p-3 rounded-xl bg-base-200/30"> 
                                    <div class="label pt-0"><span class="label-text font-bold text-xs text-base-content/80">السيرة الذاتية لخبراء وفريق العمل</span></div> 
                                    <input class="file-input file-input-bordered file-input-sm w-full rounded-lg text-xs" type="file" name="team_cv" accept="image/*,application/pdf" /> 
                                    <div class="text-[10px] opacity-40 mt-1.5"><i class="fa-solid fa-circle-info"></i> الصيغ المدعومة: PDF, PNG, JPG بحد أقصى 5 ميجابايت</div>
                                </label> 
                                
                                <label class="form-control w-full file-input-wrapper transition-all border border-base-300 p-3 rounded-xl bg-base-200/30"> 
                                    <div class="label pt-0"><span class="label-text font-bold text-xs text-base-content/80">مستند إثبات ملكية الفكرة / براءة الفكرة</span></div> 
                                    <input class="file-input file-input-bordered file-input-sm w-full rounded-lg text-xs" type="file" name="ownership" accept="image/*,application/pdf" /> 
                                    <div class="text-[10px] opacity-40 mt-1.5"><i class="fa-solid fa-circle-info"></i> الصيغ المدعومة: PDF, PNG, JPG بحد أقصى 5 ميجابايت</div>
                                </label> 
                                
                                <button class="btn btn-primary rounded-xl font-bold btn-block gap-2 shadow-sm shadow-primary/5 mt-2" type="submit">
                                    <span>بدء معالجة ورفع الملفات</span>
                                    <i class="fa-solid fa-arrow-up-from-bracket text-xs"></i>
                                </button> 
                            </form> 
                        </div> 
                    </div> 
                    
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl lg:col-span-2" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200"> 
                        <div class="card-body p-5 sm:p-6"> 
                            <h2 class="text-base font-black flex items-center gap-2 text-base-content/90">
                                <i class="fa-solid fa-list-check text-secondary"></i>
                                <span>سجل تدقيق حالة المراجعة الحية</span>
                            </h2> 
                            <p class="text-xs opacity-60 mt-1">تابع حالة كل ملف مرفوع بشكل فوري والقرارات المتخذة من قبل المسؤولين الماليين والقانونيين للمنصة.</p> 
                            
                            <div class="overflow-x-auto mt-4 border border-base-300/40 rounded-xl"> 
                                <table class="table w-full"> 
                                    <thead> 
                                        <tr class="bg-base-200/60 text-base-content/80 font-bold"> 
                                            <th>نوع المستند الرسمي</th> 
                                            <th class="text-center">حالة التدقيق الحالية</th> 
                                            <th class="text-center">الإجراءات المتاحة</th> 
                                        </tr> 
                                    </thead> 
                                    <tbody class="divide-y divide-base-300/30"> 
                                        <?php foreach ($docs as $d): ?> 
                                            <?php $b = statusBadge($d['status']); ?> 
                                            <tr class="hover:bg-base-200/30 transition-colors"> 
                                                <td class="font-bold text-xs sm:text-sm text-base-content/90 flex items-center gap-2.5 py-4">
                                                    <i class="<?= $d['icon'] ?> opacity-50 text-base"></i>
                                                    <span><?= htmlspecialchars($d['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                                </td> 
                                                <td class="text-center py-4"> 
                                                    <span class="badge border font-black text-xs px-2.5 py-3 rounded-lg gap-1.5 <?= $b['class'] ?>">
                                                        <i class="<?= $b['icon'] ?> text-[10px]"></i>
                                                        <?= htmlspecialchars($b['label'], ENT_QUOTES, 'UTF-8') ?>
                                                    </span> 
                                                </td> 
                                                <td class="text-center py-4"> 
                                                    <button class="btn btn-xs sm:btn-sm btn-outline border-base-300 rounded-lg px-3 font-semibold transition-all" 
                                                            type="button" 
                                                            onclick="alert('سيقوم نظام الملفات الآمن لعرض النسخة المرفوعة، أو إتاحة خيار استبدال الملف الحالي حال كونه مرفوضاً.')">
                                                        <span>معاينة أو تعديل</span>
                                                    </button> 
                                                </td> 
                                            </tr> 
                                        <?php endforeach; ?> 
                                    </tbody> 
                                </table> 
                            </div> 
                            
                            <div class="alert alert-info bg-primary/5 border border-primary/10 rounded-xl p-4 mt-6"> 
                                <i class="fa-solid fa-circle-info text-primary text-lg"></i>
                                <span class="text-xs sm:text-sm leading-relaxed text-base-content/80 font-medium">
                                    علامة التوثيق وشارة الأمان <b>(Account Verified)</b> سيتم تفعيلها تلقائياً على واجهة مشروعك العامة فور تحول حالة جميع المستندات المطلوبة أعلاه إلى الحالة <b>مقبول</b>.
                                </span> 
                            </div> 
                        </div> 
                    </div> 
                </div> 
                
                <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between pt-4"> 
                    <a href="mentors.php" class="btn btn-outline border-base-300 rounded-xl px-6 font-bold transition-all gap-2">
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                        <span>الخطوة السابقة: غرف الخبراء</span>
                    </a> 
                    <a href="opportunities.php" class="btn btn-secondary rounded-xl px-8 font-bold shadow-md shadow-secondary/10 transition-all gap-2">
                        <span>الذهاب إلى قنوات الفرص</span>
                        <i class="fa-solid fa-angles-left text-xs"></i>
                    </a> 
                </div> 
            </main> 
        </div> 
        
        <div class="drawer-side z-50"> 
            <label for="sidebar-drawer" class="drawer-overlay"></label> 
            <aside class="menu p-4 w-76 min-h-full bg-base-100 border-l border-base-300/60 flex flex-col justify-between shadow-xl lg:shadow-none"> 
                <div>
                    <div class="flex items-center gap-2 px-2 py-4 mb-6 border-b border-b-base-300/40"> 
                        <div class="p-2 bg-primary text-primary-content rounded-xl shadow-md"><i class="fa-solid fa-rocket text-sm"></i></div>
                        <div class="text-right">
                            <div class="text-xl font-black tracking-wide bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">منصة ريهام</div> 
                            <div class="text-[10px] opacity-50 tracking-wider font-semibold">REHAM MANAGEMENT PLATFORM</div>
                        </div>
                    </div> 
                    
                    <ul class="space-y-1.5 font-medium text-base-content/80"> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="dashboard.php"><i class="fa-solid fa-gauge text-base opacity-75"></i> الرئيسية</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="project-info.php"><i class="fa-solid fa-lightbulb text-base opacity-75"></i> معلومات وفكرة المشروع</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="business-plan.php"><i class="fa-solid fa-file-signature text-base opacity-75"></i> خطة العمل والملفات</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="readiness.php"><i class="fa-solid fa-chart-pie text-base opacity-75"></i> تحليل الجاهزية والتقييم</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="opportunities.php"><i class="fa-solid fa-gift text-base opacity-75"></i> قنوات الفرص والمنح</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="mentors.php"><i class="fa-solid fa-comments-toggle text-base opacity-75"></i> غرف الخبراء والاستشارات</a></li> 
                        <li><a class="active bg-primary text-primary-content rounded-xl p-3 flex items-center gap-3 shadow-md shadow-primary/10" href="verification.php"><i class="fa-solid fa-id-card-clip text-base"></i> التحقق وتوثيق الهوية</a></li> 
                    </ul> 
                </div> 
                
                <div class="pt-4 border-t border-base-300/40"> 
                    <a class="btn btn-outline btn-error btn-sm btn-block rounded-xl gap-2 transition-all" href="auth.php">
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                        <span>تبديل الحساب أو خروج</span>
                    </a> 
                </div> 
            </aside> 
        </div> 
    </div> 

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            mirror: false
        });
    </script>
</body> 
</html>
