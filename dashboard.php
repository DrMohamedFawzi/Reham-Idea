<?php 
session_start(); 
require_once 'db.php';

// التحقق من تسجيل الدخول لحماية لوحة التحكم
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash'] = "الرجاء تسجيل الدخول أولاً للوصول إلى لوحة التحكم.";
    $_SESSION['flash_type'] = "warning";
    header('Location: auth.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// التحقق الفعلي هل قام بإنشاء مشروع (للتأكد أنه ليس فارغاً أول مرة)
$hasProject = false;
try {
    $stmt = $pdo->prepare("SELECT id FROM projects WHERE user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $user_id]);
    $hasProject = (bool)$stmt->fetch();
} catch (\Exception $e) {
    $hasProject = false;
}

if (!$hasProject) {
    // إذا لم يكن لديه أي مشروع قائم بعد، نوجهه فوراً لصفحة الترحيب والتهيئة
    header('Location: onboarding.php');
    exit;
}

// نظام الفلاش وتجهيز مصفوفات البيانات
$flash = null; 
if (isset($_SESSION['flash'])) { 
    $flash = $_SESSION['flash']; 
    unset($_SESSION['flash']); 
} 

$steps = [ 
    ['label' => 'فكرة المشروع', 'key' => 'idea', 'done' => true, 'icon' => 'fa-lightbulb'], 
    ['label' => 'نموذج العمل', 'key' => 'biz_model', 'done' => true, 'icon' => 'fa-cubes'], 
    ['label' => 'دراسة السوق', 'key' => 'market', 'done' => false, 'icon' => 'fa-magnifying-glass-chart'], 
    ['label' => 'خطة العمل', 'key' => 'plan', 'done' => false, 'icon' => 'fa-file-lines'], 
    ['label' => 'ملف المشروع', 'key' => 'file', 'done' => false, 'icon' => 'fa-folder-open'], 
    ['label' => 'جاهز للتقديم', 'key' => 'ready', 'done' => false, 'icon' => 'fa-circle-check'], 
]; 

$overallProgress = 68; 

$upcomingTasks = [ 
    ['title' => 'إكمال دراسة السوق', 'desc' => 'حلل المنافسين بدقة وحدد الثغرات المتاحة وفرصك التسويقية.', 'tag' => 'مهمة حيوية', 'color' => 'secondary'], 
    ['title' => 'بناء الخطة المالية', 'desc' => 'تقدير تكاليف التشغيل والتأسيس والاحتياجات المالية القادمة.', 'tag' => 'تخطيط مالي', 'color' => 'accent'], 
    ['title' => 'تجهيز ملف التقديم', 'desc' => 'تجميع كافة المستندات والملخص التنفيذي بصيغة عرض جاهزة.', 'tag' => 'ملف المشروع', 'color' => 'info'], 
]; 

$recommendedOpps = [ 
    ['title' => 'منحة تطوير MVP الأولي', 'type' => 'منحة مالية', 'deadline' => '2026-07-15', 'badge' => 'الأكثر ملاءمة'], 
    ['title' => 'حاضنة النمو للابتكار الرقمي', 'type' => 'حاضنة أعمال', 'deadline' => '2026-08-01', 'badge' => 'تسريع نمو'], 
    ['title' => 'برنامج دعم روّاد الأعمال والشباب', 'type' => 'منحة وإرشاد', 'deadline' => '2026-08-20', 'badge' => 'دعم لوجستي'], 
]; 
?> 
<!doctype html> 
<html lang="ar" dir="rtl" data-theme="light">
<!-- Dark mode apply before render -->
<script>(function(){const t=localStorage.getItem('reham-theme')||'light';document.documentElement.setAttribute('data-theme',t);})();</script>
<head> 
    <meta charset="utf-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" /> 
    <title>لوحة التحكم المتطورة - ريهام</title> 
    
    <!-- Tailwind + DaisyUI --> 
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" /> 
    <script src="https://cdn.tailwindcss.com"></script> 
    
    <!-- خط Tajawal والأيقونات ومكتبة الحركات AOS -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            scroll-behavior: smooth;
        }
        /* كارد زجاجي مخصص بخلفية متدرجة */
        .glass-gradient-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.8), rgba(243, 244, 246, 0.7));
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        /* تعديل خاص لسلاسة التمرير والأنيميشن في خط زمني عريض */
        .steps .step:after {
            transition: all 0.4s ease-in-out;
        }
        /* Streak fire animation */
        .streak-fire { animation: fireShake 1.5s ease-in-out infinite; }
        @keyframes fireShake {
            0%,100% { transform: rotate(-5deg) scale(1); }
            50%      { transform: rotate(5deg)  scale(1.15); }
        }
        /* Welcome banner gradient */
        .welcome-banner {
            background: linear-gradient(135deg, oklch(var(--p)) 0%, oklch(var(--s)) 100%);
        }
        /* AI chat button pulse */
        .ai-btn-pulse { animation: aiPulse 2s ease-in-out infinite; }
        @keyframes aiPulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(99,102,241,.4); }
            50%      { box-shadow: 0 0 0 8px rgba(99,102,241,.0); }
        }
        /* Animated counter */
        .counter-num { transition: all 0.8s ease-out; }
    </style>
</head> 
<body class="min-h-screen bg-base-200/60 antialiased overflow-x-hidden"> 

    <div class="drawer lg:drawer-open"> 
        <input id="sidebar-drawer" type="checkbox" class="drawer-toggle" /> 
        
        <div class="drawer-content flex flex-col min-w-0"> 
            
            <!-- شريط التنقّل العلوي التفاعلي (Topbar) --> 
            <div class="navbar bg-base-100 border-b border-base-300/60 px-4 md:px-8 sticky top-0 z-40 backdrop-blur-md bg-white/80"> 
                <div class="navbar-start"> 
                    <label for="sidebar-drawer" class="btn btn-ghost btn-circle lg:hidden text-primary">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </label> 
                    <div class="flex items-center gap-2 mr-2">
                        <div class="p-1.5 bg-primary/10 text-primary rounded-lg hidden sm:block">
                            <i class="fa-solid fa-chart-line text-sm"></i>
                        </div>
                        <span class="font-black text-xl bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">لوحة إدارة المشروع</span> 
                    </div>
                </div> 
                <div class="navbar-end gap-2">
                    <!-- AI Chat shortcut -->
                    <a href="ai-chat.php" class="btn btn-primary btn-sm rounded-xl gap-1.5 shadow-md ai-btn-pulse hidden sm:flex">
                        <i class="fa-solid fa-robot text-xs"></i>
                        <span class="text-xs font-bold">مساعد AI</span>
                    </a>
                    <!-- Dark mode toggle -->
                    <button id="darkToggleBtn" onclick="toggleDark()" class="btn btn-ghost btn-circle btn-sm tooltip tooltip-bottom" data-tip="الوضع الليلي/النهاري">
                        <i class="fa-solid fa-moon text-sm" id="darkIcon"></i>
                    </button>
                    <a href="index.php" class="btn btn-ghost btn-sm rounded-xl gap-1.5 hidden md:flex">
                        <i class="fa-solid fa-house text-xs opacity-70"></i>
                        <span>الرئيسية</span>
                    </a>
                    <div class="avatar placeholder cursor-pointer group">
                        <div class="bg-primary/10 text-primary rounded-xl w-9 shadow-sm group-hover:scale-105 transition-transform">
                            <i class="fa-solid fa-user text-sm"></i>
                        </div>
                    </div>
                </div>
            </div> 
            
            <!-- المحتوى الأساسي للوحة التحكم -->
            <main class="p-4 md:p-8 space-y-8 max-w-[1600px] w-full mx-auto">

                <?php if ($flash): ?>
                    <div class="alert alert-success shadow-lg border border-success/20 rounded-2xl p-4" data-aos="fade-down">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span class="font-semibold"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['welcome'])): ?>
                <!-- ====== Welcome Banner (only for new users) ====== -->
                <div class="welcome-banner rounded-2xl p-6 text-primary-content flex flex-col sm:flex-row items-center justify-between gap-4 shadow-xl" data-aos="fade-down">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">🎉</div>
                        <div>
                            <p class="font-black text-xl">مرحباً بك في ريهام!</p>
                            <p class="opacity-80 text-sm">مشروعك جاهز. ابدأ أول خطواتك الآن.</p>
                        </div>
                    </div>
                    <div class="flex gap-3 flex-wrap">
                        <a href="ai-chat.php" class="btn btn-sm bg-white/20 hover:bg-white/30 text-primary-content border-white/30 rounded-xl gap-1.5 backdrop-blur-sm">
                            <i class="fa-solid fa-robot text-xs"></i> جرّب المساعد الذكي
                        </a>
                        <a href="readiness.php" class="btn btn-sm bg-white/20 hover:bg-white/30 text-primary-content border-white/30 rounded-xl gap-1.5 backdrop-blur-sm">
                            <i class="fa-solid fa-chart-pie text-xs"></i> تقييم الجاهزية
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <!-- ====== Stats cards row ====== -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" data-aos="fade-up" data-aos-duration="500">
                    <!-- Progress % -->
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl p-4 hover:shadow-md transition-shadow">
                        <p class="text-xs text-base-content/50 font-semibold mb-1">تقدم المشروع</p>
                        <p class="text-3xl font-black text-primary counter-num" data-target="<?= $overallProgress ?>" id="cntProgress">0</p>
                        <p class="text-xs text-base-content/40 mt-1">% مكتمل</p>
                        <div class="w-full bg-base-200 rounded-full h-1.5 mt-2">
                            <div class="bg-primary h-1.5 rounded-full transition-all duration-1000" style="width:<?= $overallProgress ?>%"></div>
                        </div>
                    </div>
                    <!-- Streak -->
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl p-4 hover:shadow-md transition-shadow">
                        <p class="text-xs text-base-content/50 font-semibold mb-1">يوم متواصل</p>
                        <div class="flex items-center gap-2">
                            <p class="text-3xl font-black text-orange-500 counter-num" data-target="7" id="cntStreak">0</p>
                            <span class="text-2xl streak-fire">🔥</span>
                        </div>
                        <p class="text-xs text-base-content/40 mt-1">استمر في النشاط اليومي</p>
                    </div>
                    <!-- Tasks Done -->
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl p-4 hover:shadow-md transition-shadow">
                        <p class="text-xs text-base-content/50 font-semibold mb-1">مهام مكتملة</p>
                        <p class="text-3xl font-black text-success counter-num" data-target="2" id="cntDone">0</p>
                        <p class="text-xs text-base-content/40 mt-1">من أصل 6 مهام</p>
                    </div>
                    <!-- AI sessions -->
                    <div class="card bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-md rounded-2xl p-4 hover:shadow-xl transition-shadow cursor-pointer" onclick="location.href='ai-chat.php'">
                        <p class="text-xs opacity-80 font-semibold mb-1">مساعد AI</p>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-robot text-2xl opacity-90"></i>
                        </div>
                        <p class="text-xs opacity-70 mt-2">اسأل Gemini عن مشروعك</p>
                        <div class="flex items-center gap-1 mt-2">
                            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                            <span class="text-xs opacity-80">متاح الآن</span>
                        </div>
                    </div>
                </div>
                
                <!-- قسم مسار تقدم المشروع (Timeline) --> 
                <section class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl p-6 overflow-hidden" data-aos="fade-up" data-aos-duration="600"> 
                    <h2 class="text-lg font-black flex items-center gap-2 mb-6">
                        <i class="fa-solid fa-list-check text-primary"></i>
                        <span>مراحل تطوير الفكرة الحالية</span>
                    </h2> 
                    
                    <div class="w-full overflow-x-auto pb-2 scrollbar-thin">
                        <ul class="steps steps-horizontal w-full min-w-[700px] px-4"> 
                            <?php foreach ($steps as $i => $s): ?> 
                                <li class="step <?php echo $s['done'] ? 'step-success font-bold text-success' : 'opacity-60 text-base-content/70'; ?>"> 
                                    <div class="flex flex-col items-center gap-1 mt-1">
                                        <i class="fa-solid <?php echo $s['icon']; ?> text-xs opacity-80"></i>
                                        <span class="text-xs sm:text-sm tracking-wide"><?php echo htmlspecialchars($s['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                </li> 
                            <?php endforeach; ?> 
                        </ul> 
                    </div>
                </section> 
                
                <!-- قسم الجاهزية والمهام القادمة --> 
                <section class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch"> 
                    
                    <!-- كرت دائرة الجاهزية مع Chart.js -->
                    <div class="card lg:col-span-1 glass-gradient-card border border-base-300/60 shadow-md rounded-2xl transition-all duration-300 hover:shadow-lg" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                        <div class="card-body flex flex-col justify-between p-6">
                            <div>
                                <h3 class="card-title text-base font-black flex items-center gap-2 mb-4">
                                    <i class="fa-solid fa-gauge-high text-primary"></i>
                                    <span>مؤشر الجاهزية الكلي</span>
                                </h3>
                                <div class="flex flex-col items-center gap-3 mt-2">
                                    <div class="relative w-40 h-40">
                                        <canvas id="readinessChart"></canvas>
                                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                                            <span class="text-3xl font-black text-primary"><?= $overallProgress ?>%</span>
                                            <span class="text-xs text-base-content/50">جاهزية</span>
                                        </div>
                                    </div>
                                    <div class="text-xs bg-base-100 px-3 py-1 rounded-full border border-base-300 inline-block font-medium opacity-80">تحليل بناءً على مدخلاتك</div>
                                </div>
                            </div>
                            <div class="mt-4 border-t border-base-300/40 pt-4 space-y-2">
                                <a class="btn btn-primary btn-sm btn-block rounded-xl gap-1" href="readiness.php">
                                    <span>تقرير الجاهزية الكامل</span>
                                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                </a>
                                <a class="btn btn-ghost btn-sm btn-block rounded-xl gap-1" href="ai-chat.php">
                                    <i class="fa-solid fa-robot text-xs"></i>
                                    <span>اسأل AI عن مشروعك</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- كرت قائمة المهام الذكية والقادمة -->
                    <div class="card lg:col-span-2 bg-base-100 border border-base-300/50 shadow-sm rounded-2xl" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200"> 
                        <div class="card-body p-6"> 
                            <div class="flex items-center justify-between flex-wrap gap-2 mb-2">
                                <h3 class="card-title text-base font-black flex items-center gap-2">
                                    <i class="fa-solid fa-bars-progress text-secondary"></i>
                                    <span>المهام التالية المطلوبة</span>
                                </h3> 
                                <span class="text-xs opacity-60">تحديث فوري بناءً على المدخلات</span>
                            </div>
                            <div class="divider my-1 opacity-60"></div> 
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2"> 
                                <?php foreach ($upcomingTasks as $t): ?> 
                                    <div class="p-4 rounded-xl border border-base-300/70 bg-base-200/30 transition-all duration-300 hover:bg-base-100 hover:border-<?php echo $t['color']; ?>/40 flex flex-col justify-between hover:shadow-md group"> 
                                        <div>
                                            <div class="flex items-start justify-between gap-3"> 
                                                <div class="font-bold text-base-content group-hover:text-primary transition-colors"><?php echo htmlspecialchars($t['title'], ENT_QUOTES, 'UTF-8'); ?></div> 
                                                <span class="badge badge-<?php echo $t['color']; ?> badge-outline badge-sm rounded-md font-medium text-[11px] px-2 py-2"><?php echo htmlspecialchars($t['tag'], ENT_QUOTES, 'UTF-8'); ?></span> 
                                            </div> 
                                            <div class="text-xs sm:text-sm text-base-content/70 mt-2 leading-relaxed"><?php echo htmlspecialchars($t['desc'], ENT_QUOTES, 'UTF-8'); ?></div> 
                                        </div>
                                        <div class="mt-4 pt-2"> 
                                            <a class="btn btn-xs sm:btn-sm btn-outline rounded-lg group-hover:btn-primary transition-all duration-300" href="#">ابدأ المهمة الآن</a> 
                                        </div> 
                                    </div> 
                                <?php endforeach; ?> 
                            </div> 
                            
                            <div class="mt-6 pt-4 border-t border-base-300/40 flex justify-end"> 
                                <a class="btn btn-secondary rounded-xl font-bold px-6 shadow-sm shadow-secondary/10" href="project-info.php">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    <span>إكمال وتعديل بيانات الفكرة</span>
                                </a> 
                            </div> 
                        </div> 
                    </div> 
                </section> 
                
                <!-- قسم الفرص والمنح المقترحة والمطابقة --> 
                <section class="mt-4" data-aos="fade-up" data-aos-duration="600"> 
                    <div class="flex items-center justify-between gap-4 mb-4 flex-wrap"> 
                        <h2 class="text-lg font-black flex items-center gap-2">
                            <i class="fa-solid fa-award text-accent"></i>
                            <span>فرص تمويل وحواضن ذكية مقترحة لك</span>
                        </h2> 
                        <a class="link link-primary link-hover text-sm font-bold flex items-center gap-1" href="opportunities.php">
                            <span>استعراض شريط الفرص الكامل</span>
                            <i class="fa-solid fa-angles-left text-xs"></i>
                        </a> 
                    </div> 
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6"> 
                        <?php foreach ($recommendedOpps as $o): ?> 
                            <div class="card bg-base-100 border border-base-300/50 hover:border-accent/40 rounded-2xl transition-all duration-300 hover:shadow-xl hover:-translate-y-1 group"> 
                                <div class="card-body p-5 flex flex-col justify-between"> 
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3"> 
                                            <span class="badge badge-accent text-accent-content font-bold rounded-md text-[10px] px-2 py-2"><?php echo htmlspecialchars($o['badge'], ENT_QUOTES, 'UTF-8'); ?></span> 
                                            <span class="badge badge-outline badge-sm rounded-md opacity-70 font-medium text-[11px]"><?php echo htmlspecialchars($o['type'], ENT_QUOTES, 'UTF-8'); ?></span> 
                                        </div> 
                                        <h3 class="card-title text-base font-black text-base-content group-hover:text-accent transition-colors mt-1"><?php echo htmlspecialchars($o['title'], ENT_QUOTES, 'UTF-8'); ?></h3> 
                                        <div class="text-xs opacity-60 mt-3 flex items-center gap-1.5">
                                            <i class="fa-regular fa-calendar-check text-xs"></i>
                                            <span>آخر موعد للتقديم: <strong><?php echo htmlspecialchars($o['deadline'], ENT_QUOTES, 'UTF-8'); ?></strong></span>
                                        </div> 
                                    </div>
                                    <div class="card-actions mt-5 pt-3 border-t border-base-300/40"> 
                                        <a class="btn btn-sm btn-accent text-accent-content btn-block rounded-xl gap-1 font-bold shadow-sm" href="opportunities.php">
                                            <span>تقديم طلب ترشيح</span>
                                            <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                        </a> 
                                    </div> 
                                </div> 
                            </div> 
                        <?php endforeach; ?> 
                    </div> 
                </section> 
            </main> 
        </div> 
        
        <!-- القائمة الجانبية الذكية والمحسنة (Sidebar) --> 
        <div class="drawer-side z-50"> 
            <label for="sidebar-drawer" class="drawer-overlay"></label> 
            <aside class="menu p-4 w-76 min-h-full bg-base-100 border-l border-base-300/60 flex flex-col justify-between shadow-xl lg:shadow-none"> 
                <div>
                    <!-- شعار المنصة داخل السايدبار -->
                    <div class="flex items-center gap-2 px-2 py-4 mb-6 border-b border-base-300/40"> 
                        <div class="p-2 bg-primary text-primary-content rounded-xl shadow-md"><i class="fa-solid fa-rocket text-sm"></i></div>
                        <div class="text-right">
                            <div class="text-xl font-black tracking-wide bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">منصة ريهام</div> 
                            <div class="text-[10px] opacity-50 tracking-wider font-semibold">REHAM MANAGEMENT PLATFORM</div>
                        </div>
                    </div> 
                    
                    <!-- روابط التوجيه والقائمة -->
                    <ul class="space-y-1.5 font-medium text-base-content/80"> 
                        <li><a class="active bg-primary text-primary-content rounded-xl p-3 flex items-center gap-3 shadow-md shadow-primary/10" href="dashboard.php"><i class="fa-solid fa-gauge text-base"></i> الرئيسية</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="project-info.php"><i class="fa-solid fa-lightbulb text-base opacity-75"></i> معلومات وفكرة المشروع</a></li>
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="business-plan.php"><i class="fa-solid fa-file-signature text-base opacity-75"></i> خطة العمل والملفات</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="readiness.php"><i class="fa-solid fa-chart-pie text-base opacity-75"></i> تحليل الجاهزية والتقييم</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="opportunities.php"><i class="fa-solid fa-gift text-base opacity-75"></i> قنوات الفرص والمنح</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="mentors.php"><i class="fa-solid fa-comments-toggle text-base opacity-75"></i> غرف الخبراء والاستشارات</a></li>
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="verification.php"><i class="fa-solid fa-id-card-clip text-base opacity-75"></i> التحقق وتوثيق الهوية</a></li>
                        <!-- AI Chat link -->
                        <li>
                            <a class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl p-3 flex items-center gap-3 shadow-md hover:shadow-lg hover:scale-[1.02] transition-all" href="ai-chat.php">
                                <i class="fa-solid fa-robot text-base"></i>
                                <div>
                                    <div class="text-sm font-bold leading-none">مساعد ريهام AI</div>
                                    <div class="text-[10px] opacity-75 mt-0.5">مدعوم بـ Gemini</div>
                                </div>
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-auto animate-pulse"></span>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- تذييل القائمة الجانبية -->
                <div class="pt-4 border-t border-base-300/40 space-y-2">
                    <!-- Dark mode toggle in sidebar -->
                    <button onclick="toggleDark()" class="btn btn-ghost btn-sm btn-block rounded-xl gap-2 justify-start">
                        <i class="fa-solid fa-moon text-xs" id="sidebarDarkIcon"></i>
                        <span id="sidebarDarkLabel" class="text-xs">الوضع الليلي</span>
                    </button>
                    <a class="btn btn-outline btn-error btn-sm btn-block rounded-xl gap-2 transition-all" href="logout.php">
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                        <span>تسجيل الخروج</span>
                    </a>
                </div>
            </aside> 
        </div> 
    </div> 

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // =====================================================================
        //  Dashboard JS — Dark Mode + Chart.js + Counter Animation
        // =====================================================================
        AOS.init({ once: true, mirror: false });

        // ---- Dark mode toggle ----
        function toggleDark() {
            const html = document.documentElement;
            const curr = html.getAttribute('data-theme');
            const next = curr === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('reham-theme', next);
            // update icons
            const icons = [document.getElementById('darkIcon'), document.getElementById('sidebarDarkIcon')];
            icons.forEach(ic => { if(ic) ic.className = next === 'dark' ? 'fa-solid fa-sun text-sm' : 'fa-solid fa-moon text-sm'; });
            const lbl = document.getElementById('sidebarDarkLabel');
            if (lbl) lbl.textContent = next === 'dark' ? 'الوضع النهاري' : 'الوضع الليلي';
        }
        // Apply saved icon state on load
        (function(){
            const t = localStorage.getItem('reham-theme');
            if (t === 'dark') {
                const icons = [document.getElementById('darkIcon'), document.getElementById('sidebarDarkIcon')];
                icons.forEach(ic => { if(ic) ic.className = 'fa-solid fa-sun text-sm'; });
                const lbl = document.getElementById('sidebarDarkLabel');
                if (lbl) lbl.textContent = 'الوضع النهاري';
            }
        })();

        // ---- Animated counter ----
        function animateCounter(el, target, duration) {
            let start = 0;
            const step = target / (duration / 16);
            const timer = setInterval(() => {
                start = Math.min(start + step, target);
                el.textContent = Math.floor(start);
                if (start >= target) clearInterval(timer);
            }, 16);
        }
        window.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.counter-num[data-target]').forEach(el => {
                animateCounter(el, parseInt(el.dataset.target), 1200);
            });
        });

        // ---- Chart.js Donut for Readiness ----
        window.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('readinessChart');
            if (!ctx || typeof Chart === 'undefined') return;
            const progress = <?= $overallProgress ?>;
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [progress, 100 - progress],
                        backgroundColor: [
                            'oklch(0.6 0.2 264)', // primary-ish
                            'rgba(0,0,0,0.06)'
                        ],
                        borderWidth: 0,
                        borderRadius: 8,
                    }]
                },
                options: {
                    cutout: '78%',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { legend: { display: false }, tooltip: { enabled: false } },
                    animation: { animateRotate: true, duration: 1200 }
                }
            });
        });
    </script>
</body> 
</html>

