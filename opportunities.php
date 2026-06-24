<?php 
session_start(); 

$flash = null; 
if (isset($_SESSION['flash'])) { 
    $flash = $_SESSION['flash']; 
    unset($_SESSION['flash']); 
} 

// مصفوفة الفرص الافتراضية مدعومة ببيانات تفصيلية إضافية لإثراء المظهر البصري
$opps = [ 
    ['id' => 1, 'type' => 'منحة', 'sponsor' => 'مؤسسة ABC التنموية', 'title' => 'منحة تطوير النموذج الأولي MVP', 'deadline' => '2026-07-15', 'desc' => 'دعم مالي غير مسترد مخصص للمشاريع التقنية الناشئة لبناء أول نموذج عملي وإطلاقه في السوق.'], 
    ['id' => 2, 'type' => 'حاضنة', 'sponsor' => 'حاضنة InnovX العالمية', 'title' => 'برنامج حاضنة النمو والابتكار المتسارع', 'deadline' => '2026-08-01', 'desc' => 'إرشاد مكثف ومساحات عمل مشتركة مع شبكة علاقات واسعة لتسريع وتيرة نمو مشروعك الريادي.'], 
    ['id' => 3, 'type' => 'منحة', 'sponsor' => 'برنامج StartUpGate', 'title' => 'برنامج التمويل التأسيسي لدعم روّاد الأعمال', 'deadline' => '2026-08-20', 'desc' => 'منحة مالية مصحوبة بجلسات استشارية متقدمة لتغطية تكاليف التشغيل والتسويق الأولي.'], 
]; 

$filterType = $_GET['type'] ?? ''; 
$filterLocation = $_GET['location'] ?? ''; 
$filterSponsor = $_GET['sponsor'] ?? ''; 

// فلترة تجريبية بسيطة بناءً على نوع الفرصة
if ($filterType) { 
    $opps = array_values(array_filter($opps, fn($o) => $o['type'] === $filterType)); 
} 

function renderDeadline($d){ 
    return htmlspecialchars($d, ENT_QUOTES, 'UTF-8'); 
} 
?> 
<!doctype html> 
<html lang="ar" dir="rtl" data-theme="light"> 
<head> 
    <meta charset="utf-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" /> 
    <title>الفرص والمنح الاستثمارية - ريهام</title> 
    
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
        /* كارد الفلاتر المتقدم */
        .filter-gradient-card {
            background: linear-gradient(to bottom, #ffffff, #f9fafb);
        }
        /* حركات مخصصة وانتقالات ناعمة للبطاقات */
        .opportunity-card {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .opportunity-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }
        .form-control-focus:focus-within label span {
            color: var(--p);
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
                            <i class="fa-solid fa-gift text-sm"></i>
                        </div>
                        <span class="font-black text-xl bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">بوابة الفرص والمنح</span> 
                    </div>
                </div> 
                <div class="navbar-end gap-2"> 
                    <a class="btn btn-ghost btn-sm rounded-xl gap-2 font-bold" href="dashboard.php">
                        <i class="fa-solid fa-gauge-high text-xs opacity-70"></i>
                        <span>لوحة التحكم</span>
                    </a> 
                </div> 
            </div> 
            
            <!-- المحتوى المعرفي والتنفيذي الرئيسي -->
            <main class="p-4 md:p-8 space-y-6 max-w-[1400px] w-full mx-auto"> 
                
                <?php if ($flash): ?> 
                    <div class="alert alert-success shadow-lg border border-success/20 rounded-2xl p-4" data-aos="fade-down">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span class="font-semibold"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></span>
                    </div> 
                <?php endif; ?> 
                
                <!-- قسم محرك البحث والفلاتر المتقدم --> 
                <section class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl filter-gradient-card" data-aos="fade-up" data-aos-duration="600"> 
                    <div class="card-body p-5 sm:p-7"> 
                        <h3 class="text-base font-black flex items-center gap-2 text-base-content/90 mb-2">
                            <i class="fa-solid fa-sliders text-primary"></i>
                            <span>أدوات الفرز والتصفية الذكية</span>
                        </h3> 
                        <form method="get" class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2"> 
                            
                            <label class="form-control w-full form-control-focus"> 
                                <div class="label"><span class="label-text font-bold text-xs opacity-70 transition-colors">نوع قنوات الدعم</span></div> 
                                <select class="select select-bordered rounded-xl focus:border-primary focus:outline-none" name="type"> 
                                    <option value="">كل الأنواع</option> 
                                    <option value="حاضنة" <?php echo ($filterType==='حاضنة')?'selected':''; ?>>حاضنات ومسرعات أعمال</option> 
                                    <option value="منحة" <?php echo ($filterType==='منحة')?'selected':''; ?>>منح مالية وتمويلية</option> 
                                </select> 
                            </label> 
                            
                            <label class="form-control w-full form-control-focus"> 
                                <div class="label"><span class="label-text font-bold text-xs opacity-70 transition-colors">النطاق الجغرافي</span></div> 
                                <input class="input input-bordered rounded-xl focus:border-primary focus:outline-none" name="location" value="<?php echo htmlspecialchars($filterLocation,ENT_QUOTES,'UTF-8'); ?>" placeholder="مثال: غزة، الرياض، عمان..." /> 
                            </label> 
                            
                            <label class="form-control w-full form-control-focus"> 
                                <div class="label"><span class="label-text font-bold text-xs opacity-70 transition-colors">الجهة المانحة أو الشريكة</span></div> 
                                <input class="input input-bordered rounded-xl focus:border-primary focus:outline-none" name="sponsor" value="<?php echo htmlspecialchars($filterSponsor,ENT_QUOTES,'UTF-8'); ?>" placeholder="مثال: InnovX" /> 
                            </label> 
                            
                            <div class="md:col-span-3 flex flex-wrap gap-3 items-center justify-end pt-2 border-t border-base-300/40 mt-2"> 
                                <a class="btn btn-outline border-base-300 rounded-xl px-5 font-bold btn-sm sm:btn-md" href="opportunities.php">إعادة تعيين الفلاتر</a> 
                                <button class="btn btn-primary rounded-xl px-6 font-bold btn-sm sm:btn-md shadow-sm shadow-primary/10" type="submit">
                                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                    <span>تطبيق الفحص والفرز</span>
                                </button> 
                            </div> 
                        </form> 
                    </div> 
                </section> 
                
                <!-- شبكة استعراض بطاقات الفرص المتاحة --> 
                <section class="space-y-4"> 
                    <div class="flex items-center justify-between gap-4 flex-wrap"> 
                        <h2 class="text-lg font-black flex items-center gap-2 text-base-content/90">
                            <i class="fa-solid fa-list-check text-secondary"></i>
                            <span>الفرص والمنح المتوافقة المتاحة حالياً</span>
                        </h2> 
                        <div class="badge badge-neutral font-bold p-3 rounded-lg text-xs">إجمالي الفرص المستوفاة: <?php echo count($opps); ?></div> 
                    </div> 
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"> 
                        <?php foreach ($opps as $index => $o): ?> 
                            <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl opportunity-card flex flex-col justify-between overflow-hidden" 
                                 data-aos="fade-up" 
                                 data-aos-duration="500" 
                                 data-aos-delay="<?php echo $index * 100; ?>"> 
                                
                                <div class="card-body p-6 flex flex-col justify-between gap-4"> 
                                    <div>
                                        <!-- الأوسمة العلوية الملونة ديناميكياً حسب الفئة -->
                                        <div class="flex items-center justify-between gap-3"> 
                                            <span class="badge <?php echo $o['type'] === 'منحة' ? 'badge-primary' : 'badge-secondary'; ?> font-black text-xs px-2.5 py-1.5 rounded-lg">
                                                <i class="<?php echo $o['type'] === 'منحة' ? 'fa-solid fa-hand-holding-dollar' : 'fa-solid fa-seedling'; ?> mr-1 text-[10px]"></i>
                                                <?php echo htmlspecialchars($o['type'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span> 
                                            <span class="text-[11px] font-bold opacity-60 bg-base-200/70 border border-base-300/40 px-2 py-1 rounded-md max-w-[150px] truncate">
                                                <i class="fa-solid fa-building-columns text-[10px] opacity-70"></i> <?php echo htmlspecialchars($o['sponsor'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span> 
                                        </div> 
                                        
                                        <h3 class="text-base font-black text-base-content/90 leading-snug mt-4 group-hover:text-primary transition-colors">
                                            <?php echo htmlspecialchars($o['title'], ENT_QUOTES, 'UTF-8'); ?>
                                        </h3> 
                                        
                                        <p class="text-xs text-base-content/60 leading-relaxed mt-2 line-clamp-3">
                                            <?php echo htmlspecialchars($o['desc'], ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                    </div>
                                    
                                    <div class="pt-4 border-t border-base-300/40 mt-2 flex flex-col gap-3">
                                        <div class="flex items-center gap-1.5 text-xs text-error font-semibold">
                                            <i class="fa-regular fa-clock text-sm"></i>
                                            <span>الموعد النهائي للتقديم:</span>
                                            <span class="font-mono bg-error/5 border border-error/10 px-1.5 py-0.5 rounded text-[11px]"><?php echo renderDeadline($o['deadline']); ?></span>
                                        </div>
                                        
                                        <div class="card-actions mt-1"> 
                                            <button class="btn btn-sm btn-primary rounded-xl font-bold btn-block gap-1.5 shadow-sm shadow-primary/5 transition-all" 
                                                    type="button" 
                                                    onclick="alert('سيقوم النظام البرمي بفحص مؤشر (جاهزية المشروع) المحسوب تلقائياً وتطابقه مع شروط المانح قبل فتح استمارة رفع الطلب النهائي.')">
                                                <span>تقديم طلب الترشيح</span>
                                                <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                            </button> 
                                        </div> 
                                    </div>
                                </div> 
                            </div> 
                        <?php endforeach; ?> 
                    </div> 
                </section> 
                
                <!-- أزرار الخطوات السفلية للتنقل السلس والتدفق الاستراتيجي للمستخدم -->
                <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between pt-4"> 
                    <a href="readiness.php" class="btn btn-outline border-base-300 rounded-xl px-6 font-bold transition-all gap-2">
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                        <span>الخطوة السابقة: مؤشر الجاهزية</span>
                    </a> 
                    <a href="mentors.php" class="btn btn-secondary rounded-xl px-8 font-bold shadow-md shadow-secondary/10 transition-all gap-2">
                        <span>الخطوة التالية: غرف المستشارين</span>
                        <i class="fa-solid fa-angles-left text-xs"></i>
                    </a> 
                </div> 
            </main> 
        </div> 
        
        <!-- القائمة الجانبية (Sidebar) الاحترافية الموحدة بالكامل عبر النظام --> 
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
                    
                    <!-- روابط التوجيه والقائمة التفاعلية -->
                    <ul class="space-y-1.5 font-medium text-base-content/80"> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="dashboard.php"><i class="fa-solid fa-gauge text-base opacity-75"></i> الرئيسية</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="project-info.php"><i class="fa-solid fa-lightbulb text-base opacity-75"></i> معلومات وفكرة المشروع</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="business-plan.php"><i class="fa-solid fa-file-signature text-base opacity-75"></i> خطة العمل والملفات</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="readiness.php"><i class="fa-solid fa-chart-pie text-base opacity-75"></i> تحليل الجاهزية والتقييم</a></li> 
                        <li><a class="active bg-primary text-primary-content rounded-xl p-3 flex items-center gap-3 shadow-md shadow-primary/10" href="opportunities.php"><i class="fa-solid fa-gift text-base"></i> قنوات الفرص والمنح</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="mentors.php"><i class="fa-solid fa-comments-toggle text-base opacity-75"></i> غرف الخبراء والاستشارات</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="verification.php"><i class="fa-solid fa-id-card-clip text-base opacity-75"></i> التحقق وتوثيق الهوية</a></li> 
                    </ul> 
                </div> 
                
                <!-- تذييل القائمة الجانبية لإدارة وتبديل الحسابات -->
                <div class="pt-4 border-t border-base-300/40"> 
                    <a class="btn btn-outline btn-error btn-sm btn-block rounded-xl gap-2 transition-all" href="auth.php">
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                        <span>تبديل الحساب أو خروج</span>
                    </a> 
                </div> 
            </aside> 
        </div> 
    </div> 

    <!-- جافا سكريبت لتفعيل مكتبات الحركات والتفاعل السلس عند التمرير -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            mirror: false
        });
    </script>
</body> 
</html>

