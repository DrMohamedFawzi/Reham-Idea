<?php 
session_start(); 

$flash = null; 
if (isset($_SESSION['flash'])) { 
    $flash = $_SESSION['flash']; 
    unset($_SESSION['flash']); 
} 

// مصفوفة المحاور المحسنة بالأيقونات الفريدة والألوان التفاعلية لتعزيز الجمالية البصرية
$scores = [ 
    'فكرة وقيمة المشروع' => ['value' => 80, 'class' => 'progress-success', 'icon' => 'fa-lightbulb text-success bg-success/10'], 
    'دراسة السوق وتحليل المنافسين' => ['value' => 60, 'class' => 'progress-warning', 'icon' => 'fa-chart-pie text-warning bg-warning/10'], 
    'نموذج العمل التجاري' => ['value' => 70, 'class' => 'progress-info', 'icon' => 'fa-sitemap text-info bg-info/10'], 
    'هيكلة وتكامل الفريق' => ['value' => 50, 'class' => 'progress-error', 'icon' => 'fa-users text-error bg-error/10'], 
    'التمويل والملاءة المالية' => ['value' => 40, 'class' => 'progress-error', 'icon' => 'fa-wallet text-error bg-error/10'], 
]; 

$overall = 0; 
foreach ($scores as $v) {
    $overall += (int)$v['value']; 
}
$overall = (int)round($overall / max(1, count($scores))); 

$recommendation = null; 
if (($scores['التمويل والملاءة المالية']['value'] ?? 100) < 50) { 
    $recommendation = 'يظهر تحليلنا وجود فجوة في التمويل المالي اللازم؛ ينصح بشدة بالتوجه فوراً إلى منصة الفرص والتقديم على منح دعم المشاريع الناشئة الشريكة لتأمين رأس المال التأسيسي.'; 
} 
?> 
<!doctype html> 
<html lang="ar" dir="rtl" data-theme="light"> 
<head> 
    <meta charset="utf-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" /> 
    <title>تحليل جاهزية المشروع - ريهام</title> 
    
    <!-- Tailwind + DaisyUI --> 
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" /> 
    <script src="https://cdn.tailwindcss.com"></script> 
    
    <!-- خط Tajawal العريق، الأيقونات، ومكتبة الحركات AOS -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            scroll-behavior: smooth;
        }
        /* كارد زجاجي مخصص للتقرير المعرفي */
        .analytics-gradient-card {
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent), linear-gradient(to bottom, #ffffff, #f9fafb);
        }
        /* حركة نبض ناعمة وعميقة خلف المؤشر الإجمالي الدائري */
        .radial-pulse {
            position: relative;
        }
        .radial-pulse::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--p);
            opacity: 0.04;
            animation: pulseBg 3s infinite ease-in-out;
        }
        @keyframes pulseBg {
            0%, 100% { transform: scale(1); opacity: 0.03; }
            50% { transform: scale(1.1); opacity: 0.08; }
        }
    </style>
</head> 
<body class="min-h-screen bg-base-200/60 antialiased overflow-x-hidden"> 

    <div class="drawer lg:drawer-open"> 
        <input id="sidebar-drawer" type="checkbox" class="drawer-toggle" /> 
        
        <div class="drawer-content flex flex-col min-w-0"> 
            
            <!-- شريط التنقّل العلوي (Topbar) --> 
            <div class="navbar bg-base-100 border-b border-base-300/60 px-4 md:px-8 sticky top-0 z-40 backdrop-blur-md bg-white/80"> 
                <div class="navbar-start"> 
                    <label for="sidebar-drawer" class="btn btn-ghost btn-circle lg:hidden text-primary">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </label> 
                    <div class="flex items-center gap-2 mr-2">
                        <div class="p-1.5 bg-primary/10 text-primary rounded-lg hidden sm:block">
                            <i class="fa-solid fa-square-poll-vertical text-sm"></i>
                        </div>
                        <span class="font-black text-xl bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">تحليل وتقييم الجاهزية</span> 
                    </div>
                </div> 
                <div class="navbar-end gap-2"> 
                    <a class="btn btn-ghost btn-sm rounded-xl gap-2 font-bold" href="dashboard.php">
                        <i class="fa-solid fa-gauge-high text-xs opacity-70"></i>
                        <span>لوحة التحكم</span>
                    </a> 
                </div> 
            </div> 
            
            <!-- المحتوى المعرفي والتحليلي الرئيسي -->
            <main class="p-4 md:p-8 space-y-6 max-w-[1500px] w-full mx-auto"> 
                
                <?php if ($flash): ?> 
                    <div class="alert alert-success shadow-lg border border-success/20 rounded-2xl p-4" data-aos="fade-down">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span class="font-semibold"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></span>
                    </div> 
                <?php endif; ?> 
                
                <!-- شبكة لوحات التقارير التحليلية -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch"> 
                    
                    <!-- بطاقة النسبة الإجمالية الكبرى -->
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl analytics-gradient-card" data-aos="fade-up" data-aos-duration="600"> 
                        <div class="card-body flex flex-col justify-between p-6 sm:p-8 text-center"> 
                            <div>
                                <h3 class="text-base font-black text-base-content/80 flex items-center justify-center gap-2 mb-2">
                                    <i class="fa-solid fa-chart-line text-primary"></i>
                                    <span>التقييم الرقمي الموحد</span>
                                </h3>
                                <p class="text-xs opacity-50 max-w-xs mx-auto">مقياس تراكمي يتم احتسابه تلقائياً بناءً على إجابات المدخلات في محاور الفكرة</p>
                            </div>
                            
                            <div class="my-8 flex justify-center">
                                <div class="radial-progress text-primary font-black text-3xl drop-shadow-sm radial-pulse transition-transform hover:scale-105 duration-300" 
                                     style="--value: <?php echo $overall; ?>; --size: 11rem; --thickness: .75rem;" 
                                     role="progressbar"> 
                                    <?php echo $overall; ?>%
                                </div> 
                            </div>
                            
                            <div class="bg-base-200/50 border border-base-300/40 rounded-xl p-4">
                                <div class="text-xs opacity-60 font-medium">حالة المشروع التقديرية</div>
                                <div class="mt-1 font-black text-lg text-primary"><?php echo $overall; ?>% مستوى الجاهزية</div>
                            </div>
                        </div> 
                    </div> 
                    
                    <!-- بطاقة تفكيك المحاور الخمسة والتحليل التفصيلي -->
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl lg:col-span-2" data-aos="fade-up" data-aos-duration="600" data-aos-delay="150"> 
                        <div class="card-body p-6 sm:p-8 flex flex-col justify-between"> 
                            <div>
                                <h3 class="card-title text-base font-black flex items-center gap-2 mb-2">
                                    <i class="fa-solid fa-chart-bar text-secondary"></i>
                                    <span>تفكيك وفحص محاور الفكرة والمشروع</span>
                                </h3> 
                                <p class="text-xs opacity-60">توزيع النسب المئوية لكل زاوية تشغيلية لتسهيل معرفة الخلل الهيكلي للفكرة.</p>
                                <div class="divider my-2 opacity-60"></div> 
                                
                                <div class="space-y-4 mt-4"> 
                                    <?php foreach ($scores as $label => $meta): ?> 
                                        <div class="p-3 bg-base-200/20 border border-base-300/40 rounded-xl hover:bg-base-100 hover:border-base-300 transition-all duration-300 group"> 
                                            <div class="flex items-center justify-between flex-wrap gap-2"> 
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center p-2 text-sm <?php echo $meta['icon']; ?> shadow-sm"></div>
                                                    <span class="text-sm font-bold text-base-content/90 group-hover:text-primary transition-colors"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span> 
                                                </div>
                                                <span class="text-xs font-black px-2.5 py-1 bg-base-200 rounded-md border border-base-300/50"><?php echo (int)$meta['value']; ?>%</span> 
                                            </div> 
                                            <progress class="progress <?php echo htmlspecialchars($meta['class'], ENT_QUOTES, 'UTF-8'); ?> mt-3 h-2 rounded-full" value="<?php echo (int)$meta['value']; ?>" max="100"></progress> 
                                        </div> 
                                    <?php endforeach; ?> 
                                </div> 
                            </div>
                            
                            <!-- ظهور صندوق التوصية الذكي والتحسين في حال انخفاض التمويل -->
                            <?php if ($recommendation): ?> 
                                <div class="mt-6 p-4 rounded-xl border border-warning/30 bg-warning/5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 animate-bounce-short" data-aos="zoom-in"> 
                                    <div class="flex items-start gap-3.5">
                                        <div class="p-2.5 bg-warning/20 text-warning rounded-xl mt-0.5">
                                            <i class="fa-solid fa-triangle-exclamation text-base"></i>
                                        </div>
                                        <div>
                                            <div class="font-black text-sm text-base-content">خطة التحسين المقترحة:</div> 
                                            <p class="text-xs text-base-content/80 leading-relaxed mt-1"><?php echo htmlspecialchars($recommendation, ENT_QUOTES, 'UTF-8'); ?></p>
                                        </div>
                                    </div>
                                    <a href="opportunities.php" class="btn btn-warning btn-sm rounded-lg font-bold shadow-sm self-end sm:self-center">استعراض المنح والفرص</a>
                                </div> 
                            <?php endif; ?> 
                        </div> 
                    </div> 
                </div> 
                
                <!-- أزرار وخطوات التنقل السفلي السلس للتدفق التفاعلي -->
                <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between pt-4"> 
                    <a href="business-plan.php" class="btn btn-outline border-base-300 rounded-xl px-6 font-bold transition-all gap-2">
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                        <span>الخطوة السابقة: خطة العمل</span>
                    </a> 
                    <a href="opportunities.php" class="btn btn-secondary rounded-xl px-8 font-bold shadow-md shadow-secondary/10 transition-all gap-2">
                        <span>الخطوة التالية: استعراض الفرص</span>
                        <i class="fa-solid fa-angles-left text-xs"></i>
                    </a> 
                </div> 
            </main> 
        </div> 
        
        <!-- القائمة الجانبية (Sidebar) الاحترافية الموحدة لجميع الصفحات --> 
        <div class="drawer-side z-50"> 
            <label for="sidebar-drawer" class="drawer-overlay"></label> 
            <aside class="menu p-4 w-76 min-h-full bg-base-100 border-l border-base-300/60 flex flex-col justify-between shadow-xl lg:shadow-none"> 
                <div>
                    <!-- شعار المنصة داخل السايدبار -->
                    <div class="flex items-center gap-2 px-2 py-4 mb-6 border-b border-b-base-300/40"> 
                        <div class="p-2 bg-primary text-primary-content rounded-xl shadow-md"><i class="fa-solid fa-rocket text-sm"></i></div>
                        <div class="text-right">
                            <div class="text-xl font-black tracking-wide bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">منصة ريهام</div> 
                            <div class="text-[10px] opacity-50 tracking-wider font-semibold">REHAM MANAGEMENT PLATFORM</div>
                        </div>
                    </div> 
                    
                    <!-- روابط التوجيه والقائمة -->
                    <ul class="space-y-1.5 font-medium text-base-content/80"> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="dashboard.php"><i class="fa-solid fa-gauge text-base opacity-75"></i> الرئيسية</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="project-info.php"><i class="fa-solid fa-lightbulb text-base opacity-75"></i> معلومات وفكرة المشروع</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="business-plan.php"><i class="fa-solid fa-file-signature text-base opacity-75"></i> خطة العمل والملفات</a></li> 
                        <li><a class="active bg-primary text-primary-content rounded-xl p-3 flex items-center gap-3 shadow-md shadow-primary/10" href="readiness.php"><i class="fa-solid fa-chart-pie text-base"></i> تحليل الجاهزية والتقييم</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="opportunities.php"><i class="fa-solid fa-gift text-base opacity-75"></i> قنوات الفرص والمنح</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="mentors.php"><i class="fa-solid fa-comments-toggle text-base opacity-75"></i> غرف الخبراء والاستشارات</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="verification.php"><i class="fa-solid fa-id-card-clip text-base opacity-75"></i> التحقق وتوثيق الهوية</a></li> 
                    </ul> 
                </div> 
                
                <!-- تذييل القائمة الجانبية -->
                <div class="pt-4 border-t border-base-300/40"> 
                    <a class="btn btn-outline btn-error btn-sm btn-block rounded-xl gap-2 transition-all" href="auth.php">
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                        <span>تبديل الحساب أو خروج</span>
                    </a> 
                </div> 
            </aside> 
        </div> 
    </div> 

    <!-- تفعيل مكتبة التمرير والظهور التلقائي AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            mirror: false
        });
    </script>
</body> 
</html>

