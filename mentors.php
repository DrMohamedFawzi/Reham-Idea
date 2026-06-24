<?php 
session_start(); 

$flash = null; 
if (isset($_SESSION['flash'])) { 
    $flash = $_SESSION['flash']; 
    unset($_SESSION['flash']); 
} 

// مصفوفة المستشارين المحسنة بالبيانات والأيقونات والأنماط اللونية الفريدة
$mentors = [ 
    [
        'id' => 1, 
        'name' => 'د. سارة علي', 
        'field' => 'تسويقي واستراتيجي', 
        'rating' => 4.7, 
        'bio' => 'خبير استراتيجي في بناء العلامات التجارية وإطلاق المشاريع الريادية في الأسواق النامية.',
        'theme' => 'border-emerald-500/20 hover:border-emerald-500/50 hover:shadow-emerald-500/5', 
        'badge' => 'badge-success bg-emerald-500/10 text-emerald-600 border-none',
        'icon' => 'fa-solid fa-bullhorn text-emerald-500'
    ], 
    [
        'id' => 2, 
        'name' => 'أستاذ أحمد خالد', 
        'field' => 'تحليل مالي واستثماري', 
        'rating' => 4.4, 
        'bio' => 'مستشار مالي متخصص في هيكلة الجولات التمويلية، حساب نقطة التعادل وصياغة النماذج الربحية.',
        'theme' => 'border-amber-500/20 hover:border-amber-500/50 hover:shadow-amber-500/5', 
        'badge' => 'badge-warning bg-amber-500/10 text-amber-600 border-none',
        'icon' => 'fa-solid fa-wallet text-amber-500'
    ], 
    [
        'id' => 3, 
        'name' => 'مهندس ليث يوسف', 
        'field' => 'تقني وأنظمة متكاملة', 
        'rating' => 4.8, 
        'bio' => 'مهندس أنظمة خبير في معمارية البرمجيات، بناء الـ MVP، ودمج الأنظمة السيبرانية والفيزيائية.',
        'theme' => 'border-indigo-500/20 hover:border-indigo-500/50 hover:shadow-indigo-500/5', 
        'badge' => 'badge-indigo bg-indigo-500/10 text-indigo-600 border-none',
        'icon' => 'fa-solid fa-laptop-code text-indigo-500'
    ], 
]; 
?> 
<!doctype html> 
<html lang="ar" dir="rtl" data-theme="light"> 
<head> 
    <meta charset="utf-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" /> 
    <title>غرف المستشارين والخبراء - ريهام</title> 
    
    <!-- Tailwind + DaisyUI --> 
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" /> 
    <script src="https://cdn.tailwindcss.com"></script> 
    
    <!-- خط Tajawal، الأيقونات، ومكتبة الحركات AOS -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            scroll-behavior: smooth;
        }
        /* كارد تفاعلي عالي الإتقان */
        .premium-mentor-card {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .premium-mentor-card:hover {
            transform: translateY(-8px);
        }
        /* تصميم تأثير الضباب للنافذة المنبثقة */
        .modal::backdrop {
            background-color: rgba(15, 23, 42, 0.3);
            backdrop-filter: blur(8px);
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
                            <i class="fa-solid fa-comments-toggle text-sm"></i>
                        </div>
                        <span class="font-black text-xl bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">جلسات الدعم والاستشارات</span> 
                    </div>
                </div> 
                <div class="navbar-end gap-2"> 
                    <a class="btn btn-ghost btn-sm rounded-xl gap-2 font-bold" href="dashboard.php">
                        <i class="fa-solid fa-gauge-high text-xs opacity-70"></i>
                        <span>لوحة التحكم</span>
                    </a> 
                </div> 
            </div> 
            
            <!-- المحتوى المعرفي والاستشاري الرئيسي -->
            <main class="p-4 md:p-8 space-y-6 max-w-[1400px] w-full mx-auto"> 
                
                <?php if ($flash): ?> 
                    <div class="alert alert-success shadow-lg border border-success/20 rounded-2xl p-4" data-aos="fade-down">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span class="font-semibold"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></span>
                    </div> 
                <?php endif; ?> 
                
                <!-- لوحة الترحيب والعرض العلوي -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 flex-wrap bg-base-100 border border-base-300/40 p-5 rounded-2xl shadow-sm" data-aos="fade-up" data-aos-duration="500"> 
                    <div>
                        <h2 class="text-xl font-black flex items-center gap-2 text-base-content/90">
                            <i class="fa-solid fa-user-tie text-primary"></i>
                            <span>احجز جلستك التوجيهية مع مستشار معتمد</span>
                        </h2> 
                        <p class="text-xs opacity-60 mt-1">تواصل مباشرة مع نخبة من الخبراء لسد الفجوات التشغيلية والمالية في خطة عملك.</p>
                    </div>
                    <div class="badge badge-neutral font-black px-4 py-3 rounded-xl text-xs gap-1.5">
                        <i class="fa-solid fa-circle text-[8px] text-success animate-pulse"></i>
                        <span>مستشارين متاحين الآن: <?= count($mentors) ?></span>
                    </div> 
                </div> 
                
                <!-- شبكة استعراض بطاقات المستشارين الاستثنائية -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"> 
                    <?php foreach ($mentors as $index => $m): ?> 
                        <div class="card bg-base-100 border shadow-sm rounded-2xl premium-mentor-card flex flex-col justify-between p-6 <?= $m['theme']; ?>" 
                             data-aos="fade-up" 
                             data-aos-duration="600" 
                             data-aos-delay="<?= $index * 150; ?>"> 
                            
                            <div>
                                <!-- رأس البطاقة: الأفاتار، الاسم، والتخصص -->
                                <div class="flex items-start gap-4"> 
                                    <div class="avatar relative"> 
                                        <div class="w-16 h-16 rounded-2xl bg-base-200 border border-base-300/60 flex items-center justify-center text-2xl shadow-inner">
                                            <i class="<?= $m['icon']; ?>"></i>
                                        </div> 
                                        <!-- نقطة خضراء تشير للنشاط -->
                                        <span class="absolute bottom-0 left-0 block h-3 w-3 rounded-full ring-2 ring-white bg-success"></span>
                                    </div> 
                                    <div class="flex-1 min-w-0"> 
                                        <h3 class="text-base font-black text-base-content/90 truncate m-0"><?= htmlspecialchars($m['name'], ENT_QUOTES, 'UTF-8') ?></h3> 
                                        <span class="badge <?= $m['badge']; ?> text-[11px] font-black mt-1.5 px-2 py-1 rounded-md">
                                            <?= htmlspecialchars($m['field'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div> 
                                </div> 
                                
                                <!-- السيرة المهنية المختصرة للمستشار -->
                                <p class="text-xs text-base-content/60 leading-relaxed mt-4 min-h-[40px] line-clamp-2">
                                    <?= htmlspecialchars($m['bio'], ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <!-- قسم التقييم النجمي الجمالي -->
                                <div class="mt-4 flex items-center justify-between bg-base-200/40 p-2 rounded-xl border border-base-300/30"> 
                                    <div class="rating rating-xs gap-0.5"> 
                                        <?php 
                                        $full = (int)floor($m['rating']); 
                                        $half = ($m['rating'] - $full) >= 0.5; 
                                        for($i=1;$i<=5;$i++){ 
                                            if($i <= $full) {
                                                echo '<input type="radio" aria-label="star" class="mask mask-star-2 bg-amber-400 cursor-default" checked disabled />'; 
                                            } else if($i === $full+1 && $half) {
                                                echo '<input type="radio" aria-label="star" class="mask mask-star-2 bg-amber-400 cursor-default" checked disabled />'; 
                                            } else {
                                                echo '<input type="radio" aria-label="star" class="mask mask-star-2 bg-base-300 cursor-default" disabled />'; 
                                            }
                                        } 
                                        ?> 
                                    </div> 
                                    <div class="text-[11px] font-bold text-base-content/80">
                                        <span>التقييم المستحق:</span>
                                        <span class="font-mono text-xs text-amber-500 font-black"><?= htmlspecialchars($m['rating'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div> 
                                </div> 
                            </div>
                            
                            <!-- زر الإجراء وتفعيل النافذة المنبثقة الفاخرة -->
                            <div class="mt-6"> 
                                <button class="btn btn-primary btn-sm rounded-xl font-bold btn-block gap-2 shadow-sm shadow-primary/5" 
                                        type="button" 
                                        onclick="document.getElementById('dialog-<?= (int)$m['id'] ?>').showModal()"> 
                                    <span>تنسيق موعد الاستشارة</span>
                                    <i class="fa-regular fa-calendar-check text-xs"></i>
                                </button> 
                            </div> 

                            <!-- واجهة النافذة المنبثقة المتقدمة (Modal Box) --> 
                            <dialog id="dialog-<?= (int)$m['id'] ?>" class="modal modal-bottom sm:modal-middle"> 
                                <div class="modal-box bg-base-100 border border-base-300/60 rounded-2xl p-6 shadow-2xl relative" dir="rtl"> 
                                    <form method="post" action="mentor_booking_action.php"> 
                                        <input type="hidden" name="mentor_id" value="<?= (int)$m['id'] ?>" /> 
                                        
                                        <!-- عنوان المودال ورأسه -->
                                        <div class="flex items-center gap-3 border-b border-base-300/50 pb-3 mb-4">
                                            <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-lg">
                                                <i class="fa-regular fa-clock"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-black text-base text-base-content">طلب حجز موعد استشاري</h3> 
                                                <p class="text-[11px] opacity-60 mt-0.5">أنت بصدد جدولة جلسة مع: <span class="font-bold text-primary"><?= htmlspecialchars($m['name'], ENT_QUOTES, 'UTF-8') ?></span></p>
                                            </div>
                                        </div>

                                        <!-- حقول البيانات المدخلة المنظمة -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4"> 
                                            <label class="form-control w-full"> 
                                                <div class="label"><span class="label-text font-bold text-xs opacity-70">اختر تاريخ اليوم المفضل</span></div> 
                                                <input class="input input-bordered rounded-xl focus:border-primary focus:outline-none text-sm w-full" type="date" name="date" required /> 
                                            </label> 
                                            <label class="form-control w-full"> 
                                                <div class="label"><span class="label-text font-bold text-xs opacity-70">حدد وقت الجلسة</span></div> 
                                                <input class="input input-bordered rounded-xl focus:border-primary focus:outline-none text-sm w-full" type="time" name="time" required /> 
                                            </label> 
                                            <label class="form-control sm:col-span-2 w-full"> 
                                                <div class="label"><span class="label-text font-bold text-xs opacity-70">محاور المناقشة المقترحة (اختياري)</span></div> 
                                                <textarea class="textarea textarea-bordered rounded-xl focus:border-primary focus:outline-none text-xs leading-relaxed" 
                                                          name="note" 
                                                          rows="3" 
                                                          placeholder="لتحقيق أقصى استفادة، لخص هنا أهم الأسئلة أو التحديات التي تواجه فكرة مشروعك حالياً..."></textarea> 
                                            </label> 
                                        </div> 

                                        <!-- أزرار الإرسال والإلغاء للمودال -->
                                        <div class="modal-action gap-2 pt-3 border-t border-base-300/40 mt-6"> 
                                            <button type="button" class="btn btn-ghost rounded-xl font-bold btn-sm sm:btn-md" onclick="document.getElementById('dialog-<?= (int)$m['id'] ?>').close()">تراجع وإلغاء</button> 
                                            <button class="btn btn-primary rounded-xl font-bold btn-sm sm:btn-md px-6" type="submit">إرسال طلب الحجز المبدئي</button> 
                                        </div> 
                                    </form> 
                                </div> 
                                <!-- إغلاق المودال عند النقر في الخارج خلف الستار الضبابي -->
                                <form method="dialog" class="modal-backdrop"> 
                                    <button type="submit">إغلاق</button> 
                                </form> 
                            </dialog> 
                        </div> 
                    <?php endforeach; ?> 
                </div> 
                
                <!-- أزرار الخطوات السفلية الموحدة لتوجيه تدفق رائد الأعمال -->
                <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between pt-4"> 
                    <a href="opportunities.php" class="btn btn-outline border-base-300 rounded-xl px-6 font-bold transition-all gap-2">
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                        <span>الخطوة السابقة: بوابة الفرص</span>
                    </a> 
                    <a href="verification.php" class="btn btn-secondary rounded-xl px-8 font-bold shadow-md shadow-secondary/10 transition-all gap-2">
                        <span>الخطوة التالية: توثيق الهوية</span>
                        <i class="fa-solid fa-angles-left text-xs"></i>
                    </a> 
                </div> 
            </main> 
        </div> 
        
        <!-- القائمة الجانبية (Sidebar) الاحترافية والموحدة عبر كامل أركان النظام --> 
        <div class="drawer-side z-50"> 
            <label for="sidebar-drawer" class="drawer-overlay"></label> 
            <aside class="menu p-4 w-76 min-h-full bg-base-100 border-l border-base-300/60 flex flex-col justify-between shadow-xl lg:shadow-none"> 
                <div>
                    <!-- شعار المنصة وتفاصيل الهوية داخل السايدبار -->
                    <div class="flex items-center gap-2 px-2 py-4 mb-6 border-b border-b-base-300/40"> 
                        <div class="p-2 bg-primary text-primary-content rounded-xl shadow-md"><i class="fa-solid fa-rocket text-sm"></i></div>
                        <div class="text-right">
                            <div class="text-xl font-black tracking-wide bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">منصة ريهام</div> 
                            <div class="text-[10px] opacity-50 tracking-wider font-semibold">REHAM MANAGEMENT PLATFORM</div>
                        </div>
                    </div> 
                    
                    <!-- قنوات وروابط التوجيه المحدثة والمنظمة كاملاً -->
                    <ul class="space-y-1.5 font-medium text-base-content/80"> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="dashboard.php"><i class="fa-solid fa-gauge text-base opacity-75"></i> الرئيسية</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="project-info.php"><i class="fa-solid fa-lightbulb text-base opacity-75"></i> معلومات وفكرة المشروع</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="business-plan.php"><i class="fa-solid fa-file-signature text-base opacity-75"></i> خطة العمل والملفات</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="readiness.php"><i class="fa-solid fa-chart-pie text-base opacity-75"></i> تحليل الجاهزية والتقييم</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="opportunities.php"><i class="fa-solid fa-gift text-base opacity-75"></i> قنوات الفرص والمنح</a></li> 
                        <li><a class="active bg-primary text-primary-content rounded-xl p-3 flex items-center gap-3 shadow-md shadow-primary/10" href="mentors.php"><i class="fa-solid fa-comments-toggle text-base"></i> غرف الخبراء والاستشارات</a></li> 
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="verification.php"><i class="fa-solid fa-id-card-clip text-base opacity-75"></i> التحقق وتوثيق الهوية</a></li> 
                    </ul> 
                </div> 
                
                <!-- تذييل القائمة الجانبية للخروج أو إدارة تبديل الحسابات -->
                <div class="pt-4 border-t border-base-300/40"> 
                    <a class="btn btn-outline btn-error btn-sm btn-block rounded-xl gap-2 transition-all" href="auth.php">
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                        <span>تبديل الحساب أو خروج</span>
                    </a> 
                </div> 
            </aside> 
        </div> 
    </div> 

    <!-- تفعيل ميكانيكية مكتبة التحريك والظهور AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            mirror: false
        });
    </script>
</body> 
</html>
