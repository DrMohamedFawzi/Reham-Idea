<?php
session_start();

// 1. استدعاء ملف الاتصال بقاعدة البيانات لربط الواجهة برمجياً حركياً
require_once 'db.php';

// حماية الصفحة: تأمين الجلسة ومنع دخول الزوار غير المسجلين
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash'] = "يرجى تسجيل الدخول أولاً للوصول إلى أدوات صياغة المشروع.";
    $_SESSION['flash_type'] = "warning";
header("Location: auth.php?tab=login");
    exit();
}

$user_id = $_SESSION['user_id'];

// معالجة رسائل الفلاش التنبيهية الذكية
$flash = null;
$flashType = 'success';
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    $flashType = $_SESSION['flash_type'] ?? 'success';
    unset($_SESSION['flash'], $_SESSION['flash_type']);
}

// 2. جلب البيانات الحقيقية المخزنة للمشروع الخاص بهذا المستخدم من قاعدة البيانات
$project_data = [
    'title'    => '',
    'sector'   => '',
    'summary'  => '',
    'problem'  => '',
    'solution' => ''
];

try {
    $stmt = $pdo->prepare("SELECT * FROM `projects` WHERE `user_id` = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $res = $stmt->fetch();
    
    if ($res) {
        $project_data = $res; // تعبئة المصفوفة بالبيانات الحية من قاعدة البيانات ليراها المستخدم داخل الصناديق
    }
} catch (\PDOException $e) {
    // معالجة صامتة في حال عدم وجود سجلات مسبقة
}

// قائمة قطاعات العمل المدعومة في النظام للمطابقة السلسة
$sectors = [
    'تقني / برمجيات' => '💡 تقني / برمجيات وأنظمة ذكية',
    'تجارة إلكترونية' => '🛒 تجارة إلكترونية ومنصات بيع',
    'صحي / طبي' => '🏥 صحي / طبي ورعاية رقمية',
    'تعليمي / تربوي' => '🎓 تعليمي / تربوي وتطوير مهارات',
    'صناعي / إنتاجي' => '🏭 صناعي / خطوط إنتاج وتشغيل',
    'خدمي / عام' => '🛠️ خدمي / أعمال عامة ولوجستية'
];
?>
<!doctype html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>إعداد وصياغة الفكرة والمشروع - منصة ريهام</title>
    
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
        .form-control-wrapper:focus-within {
            border-color: var(--p);
            background-color: rgba(var(--p), 0.01);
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
                            <i class="fa-solid fa-lightbulb text-sm"></i>
                        </div>
                        <span class="font-black text-xl bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">تطوير بيانات الفكرة الريادية</span>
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
                    <div id="flash-alert" class="alert alert-<?= $flashType === 'error' ? 'error' : 'success' ?> shadow-lg border border-base-300/20 rounded-2xl p-4 flex items-center justify-between transition-all duration-500" data-aos="fade-down">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid <?= $flashType === 'error' ? 'fa-circle-xmark text-error' : 'fa-circle-check text-success' ?> text-xl"></i>
                            <span class="font-semibold"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <button onclick="document.getElementById('flash-alert').remove()" class="btn btn-sm btn-ghost btn-circle">✕</button>
                    </div>
                <?php endif; ?>
                
                <div class="card bg-base-100 border border-base-300/40 p-5 rounded-2xl shadow-sm" data-aos="fade-up" data-aos-duration="500">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-xl">
                                <i class="fa-solid fa-brain-circuit"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-black text-base-content/90">محرك الصياغة والهندسة التحليلية</h2>
                                <p class="text-xs text-base-content/60 mt-0.5">املأ التفاصيل والمحاور الأساسية لمشروعك لتمكين خوارزمية التقييم من بناء خطة العمل والملف الاستثماري بدقة.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6">
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                        <div class="card-body p-5 sm:p-8">
                            
                            <form method="post" action="project_info_action.php" class="space-y-6">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <label class="form-control w-full form-control-wrapper transition-all border border-base-300 p-4 rounded-xl bg-base-200/20">
                                        <div class="label pt-0"><span class="label-text font-bold text-xs text-base-content/80">اسم المشروع المقترح</span></div>
                                        <input class="input input-bordered input-sm sm:input-md w-full rounded-lg text-sm focus:outline-none" 
                                               type="text" 
                                               name="title" 
                                               required 
                                               value="<?= htmlspecialchars($project_data['title'], ENT_QUOTES, 'UTF-8') ?>" 
                                               placeholder="مثال: منصة ريهام، تطبيق الإمداد الذكي..." />
                                    </label>

                                    <label class="form-control w-full form-control-wrapper transition-all border border-base-300 p-4 rounded-xl bg-base-200/20">
                                        <div class="label pt-0"><span class="label-text font-bold text-xs text-base-content/80">مجال وقطاع العمل الاستراتيجي</span></div>
                                        <select class="select select-bordered select-sm sm:select-md w-full rounded-lg text-sm bg-base-100 focus:outline-none" name="sector" required>
                                            <option value="" disabled <?= empty($project_data['sector']) ? 'selected' : '' ?>>اختر قطاع المشروع...</option>
                                            <?php foreach ($sectors as $val => $label): ?>
                                                <option value="<?= $val ?>" <?= $project_data['sector'] === $val ? 'selected' : '' ?>><?= $label ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                </div>

                                <label class="form-control w-full form-control-wrapper transition-all border border-base-300 p-4 rounded-xl bg-base-200/20">
                                    <div class="label pt-0"><span class="label-text font-bold text-xs text-base-content/80">ملخص فكرة وثقافة المشروع العامة</span></div>
                                    <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-28 focus:outline-none leading-relaxed" 
                                              name="summary" 
                                              required 
                                              placeholder="صف فكرتك الجوهرية بوضوح؛ ما هو نظام العمل، وكيف ستجلب المنصة عوائد مالية تشغيلية مستدامة؟..."><?= htmlspecialchars($project_data['summary'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </label>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <label class="form-control w-full form-control-wrapper transition-all border border-base-300 p-4 rounded-xl bg-base-200/20">
                                        <div class="label pt-0"><span class="label-text font-bold text-xs text-error/90"><i class="fa-solid fa-triangle-exclamation ml-1"></i> المشكلة والفجوة في السوق</span></div>
                                        <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-32 focus:outline-none leading-relaxed" 
                                                  name="problem" 
                                                  placeholder="ما هي الثغرة أو الأزمة التي يعاني منها العميل المستهدف حالياً وتجعله يبحث عن بديل؟..."><?= htmlspecialchars($project_data['problem'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                    </label>

                                    <label class="form-control w-full form-control-wrapper transition-all border border-base-300 p-4 rounded-xl bg-base-200/20">
                                        <div class="label pt-0"><span class="label-text font-bold text-xs text-success/90"><i class="fa-solid fa-circle-check ml-1"></i> الحل المبتكر والنشط المقدم</span></div>
                                        <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-32 focus:outline-none leading-relaxed" 
                                                  name="solution" 
                                                  placeholder="كيف يقوم منتجك أو خدمتك بتقديم معالجة ذكية وسريعة لهذه الثغرة وبشكل يتفوق على المنافسين؟..."><?= htmlspecialchars($project_data['solution'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                    </label>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:justify-between items-center gap-4 border-t border-base-300/40 pt-5">
href="dashboard.php" class="btn btn-ghost rounded-xl font-bold btn-sm sm:btn-md"
                                    <button class="btn btn-primary rounded-xl font-bold px-8 shadow-md shadow-primary/10 gap-2 w-full sm:w-auto" type="submit">
                                        <span>حفظ وتثبيت بيانات الفكرة</span>
                                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <?php if (!empty($project_data['title'])): ?>
                    <div class="card bg-gradient-to-br from-primary/5 via-secondary/5 to-transparent border border-primary/10 p-6 rounded-2xl shadow-sm" data-aos="fade-up">
                        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <h3 class="font-black text-sm sm:text-base text-base-content/90 flex items-center gap-2">
                                    <i class="fa-solid fa-circle-nodes text-primary"></i>
                                    <span>الخطوة المعرفية التالية جاهزة!</span>
                                </h3>
                                <p class="text-xs text-base-content/60 leading-relaxed">يمكنك الآن الانتقال فوراً لبناء خطة العمل التنفيذية وتجهيز ملفات الترشيح والمنح الداعمة لفكرتك.</p>
                            </div>
href="business-plan.php" class="btn btn-secondary rounded-xl font-bold px-6 shadow-sm gap-2 w-full md:w-auto btn-sm sm:btn-md"
                                <span>الانتقال لخطة العمل</span>
                                <i class="fa-solid fa-angles-left text-xs"></i>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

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
                        <li><a class="active bg-primary text-primary-content rounded-xl p-3 flex items-center gap-3 shadow-md shadow-primary/10" href="project-info.php"><i class="fa-solid fa-lightbulb text-base"></i> معلومات وفكرة المشروع</a></li>
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="business-plan.php"><i class="fa-solid fa-file-signature text-base opacity-75"></i> خطة العمل والملفات</a></li>
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="readiness.php"><i class="fa-solid fa-chart-pie text-base opacity-75"></i> تحليل الجاهزية والتقييم</a></li>
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="opportunities.php"><i class="fa-solid fa-gift text-base opacity-75"></i> قنوات الفرص والمنح</a></li>
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="mentors.php"><i class="fa-solid fa-comments-toggle text-base opacity-75"></i> غرف الخبراء والاستشارات</a></li>
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="verification.php"><i class="fa-solid fa-id-card-clip text-base opacity-75"></i> التحقق وتوثيق الهوية</a></li>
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

        // إخفاء التنبيه المنبثق تلقائياً بعد 4 ثوانٍ لراحة المستخدم
        document.addEventListener('DOMContentLoaded', () => {
            const flashAlert = document.getElementById('flash-alert');
            if(flashAlert) {
                setTimeout(() => {
                    flashAlert.style.opacity = '0';
                    setTimeout(() => flashAlert.remove(), 500);
                }, 4000);
            }
        });
    </script>
</body>
</html>

