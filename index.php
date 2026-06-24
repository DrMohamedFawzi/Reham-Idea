<?php
// index.php - واجهة هبوط متطورة واحترافية بالكامل لمنصة ريهام
session_start();
require_once 'db.php';

// توجيه تلقائي ذكي إذا كان المستخدم مسجلاً دخوله بالفعل
if (isset($_SESSION['user_id'])) {
    $checkOnboarding = isset($_SESSION['onboarding_complete']) ? $_SESSION['onboarding_complete'] : false;
    if (!$checkOnboarding && isset($pdo)) {
        try {
            $stmtP = $pdo->prepare("SELECT id FROM projects WHERE user_id = :uid LIMIT 1");
            $stmtP->execute([':uid' => $_SESSION['user_id']]);
            $checkOnboarding = (bool)$stmtP->fetch();
            $_SESSION['onboarding_complete'] = $checkOnboarding;
        } catch (\Exception $ex) { $checkOnboarding = false; }
    }
    
    if (!$checkOnboarding) {
        header('Location: onboarding.php');
        exit;
    } else {
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="ar" data-theme="light" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>منصة ريهام - من فكرة إلى مشروع ناجح</title>
    
    <!-- Tailwind + DaisyUI (Latest v4) -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- خطوط وأيقونات ومكتبة الحركات عند التمرير -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            scroll-behavior: smooth;
        }
        /* خلفية الـ Hero المتحركة المتدرجة */
        .hero-mesh-bg {
            background: radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.15), transparent 50%),
                        radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.12), transparent 50%),
                        radial-gradient(circle at 50% 10%, rgba(245, 158, 11, 0.08), transparent 40%);
            background-size: 200% 200%;
            animation: meshMove 12s ease infinite;
        }
        @keyframes meshMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        /* كروت زجاجية متطورة */
        .glass-card {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
    </style>
</head>
<body class="min-h-screen bg-base-200/50 text-base-content antialiased overflow-x-hidden">

    <!-- غطاء الانتقالات الزجاجي الممتاز -->
    <div id="page-transition" class="fixed inset-0 bg-base-100 z-[9999] transition-all duration-500 ease-out flex items-center justify-center pointer-events-none opacity-100">
        <div class="flex flex-col items-center gap-3">
            <div class="loading loading-spinner loading-lg text-primary"></div>
            <span class="text-sm font-bold text-base-content/60 tracking-wider">جاري التحميل...</span>
        </div>
    </div>

    <!-- الهيدر الزجاجي المثبت -->
    <header class="navbar bg-base-100/60 backdrop-blur-md sticky top-0 z-50 border-b border-base-300/40 px-4 sm:px-8 transition-all">
        <div class="navbar-start">
            <a class="group flex items-center gap-2 text-2xl font-black tracking-wider text-primary" href="index.php">
                <div class="p-2 bg-primary text-primary-content rounded-xl shadow-md group-hover:rotate-12 transition-transform duration-300">
                    <i class="fa-solid fa-rocket text-sm"></i>
                </div>
                <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">ريهام</span>
            </a>
        </div>
        <div class="navbar-end">
            <a class="btn btn-primary rounded-xl px-6 shadow-md shadow-primary/20 hover:shadow-primary/30 transition-all duration-300 gap-2" href="auth.php">
                <span>ابدأ الآن</span>
                <i class="fa-solid fa-arrow-left text-xs"></i>
            </a>
        </div>
    </header>

    <main>
        <!-- قسم الـ Hero الترحيبي والتفاعلي -->
        <section class="hero min-h-[85vh] hero-mesh-bg relative px-4 sm:px-6 lg:px-8">
            <div class="hero-content flex-col lg:flex-row gap-12 max-w-7xl mx-auto w-full py-12">
                
                <!-- نصوص الـ Hero -->
                <div class="flex-1 text-center lg:text-right" data-aos="fade-right" data-aos-duration="1000">
                    <div class="badge badge-primary badge-outline gap-2 px-4 py-3 font-semibold text-xs rounded-full mb-5 shadow-sm">
                        <i class="fa-solid fa-wand-magic-sparkle animate-pulse"></i> من فكرة إلى مشروع
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black leading-[1.15] text-base-content">
                        منصتك الذكية لتحويل <br class="hidden lg:inline"/>
                        <span class="bg-gradient-to-r from-primary via-purple-600 to-secondary bg-clip-text text-transparent">الأفكار إلى مشاريع</span> ناجحة
                    </h1>
                    <p class="py-6 text-base-content/70 text-base sm:text-lg max-w-xl leading-relaxed mx-auto lg:mx-0">
                        تقييم جاهزية فكرتك، بناء خطة عمل واضحة، اقتناص فرص التمويل والحاضنات، مع دعم خبراء وإرشاد عملي مخصص—كل ذلك داخل فضاء رقمي واحد.
                    </p>
                    <div class="flex gap-4 justify-center lg:justify-start flex-wrap mt-2">
                        <a class="btn btn-primary btn-lg rounded-xl shadow-lg shadow-primary/20 hover:shadow-primary/35 px-8 transition-all duration-300 gap-2 text-sm sm:text-base" href="auth.php">
                            <span>ابدأ رحلتك الآن</span>
                            <i class="fa-solid fa-bolt"></i>
                        </a>
                        <a class="btn btn-outline btn-lg rounded-xl border-base-300 hover:bg-base-300/40 px-6 text-sm sm:text-base transition-all duration-300" href="#features">
                            <span>استكشف المميزات</span>
                        </a>
                    </div>
                    
                    <!-- إحصائيات سريعة ومتحركة بالأسفل -->
                    <div class="mt-10 flex flex-wrap justify-center lg:justify-start gap-4">
                        <div class="flex items-center gap-3 bg-base-100/70 backdrop-blur border border-base-300/60 p-3 rounded-xl shadow-sm transition-transform hover:scale-105">
                            <div class="p-3 bg-primary/10 text-primary rounded-lg"><i class="fa-solid fa-list-check"></i></div>
                            <div class="text-right">
                                <div class="text-xs opacity-60">نهج ريادي</div>
                                <div class="font-bold text-sm">خطوات مبرمجة وجاهزة</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-base-100/70 backdrop-blur border border-base-300/60 p-3 rounded-xl shadow-sm transition-transform hover:scale-105">
                            <div class="p-3 bg-secondary/10 text-secondary rounded-lg"><i class="fa-solid fa-user-tie"></i></div>
                            <div class="text-right">
                                <div class="text-xs opacity-60">دعم مستمر</div>
                                <div class="font-bold text-sm">خبراء وإرشاد تفاعلي</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- كرت اللمحة السريعة اليميني (Glassmorphism) -->
                <div class="flex-1 w-full max-w-xl" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                    <div class="card bg-base-100/50 backdrop-blur-xl border border-base-300/70 shadow-2xl rounded-2xl overflow-hidden transition-all duration-500 hover:shadow-secondary/5">
                        <div class="card-body p-6 sm:p-8">
                            <h2 class="card-title text-xl font-extrabold flex items-center gap-2 mb-4">
                                <i class="fa-solid fa-compass text-secondary animate-spin" style="animation-duration: 10s;"></i>
                                <span>لمحة سريعة عن المسار المعرفي</span>
                            </h2>
                            <ul class="space-y-4">
                                <li class="group flex items-start gap-4 p-3 rounded-xl hover:bg-base-100/80 transition-all duration-300">
                                    <span class="badge badge-success text-success-content font-bold w-8 h-8 rounded-lg flex items-center justify-center shadow-sm">1</span>
                                    <div>
                                        <div class="font-bold text-base-content group-hover:text-primary transition-colors">قيّم جاهزية فكرتك</div>
                                        <div class="text-sm opacity-75 mt-0.5">حلل جوانب الفكرة بالأرقام والرسومات لمعرفة نقاط القوة والضعف.</div>
                                    </div>
                                </li>
                                <li class="group flex items-start gap-4 p-3 rounded-xl hover:bg-base-100/80 transition-all duration-300">
                                    <span class="badge badge-info text-info-content font-bold w-8 h-8 rounded-lg flex items-center justify-center shadow-sm">2</span>
                                    <div>
                                        <div class="font-bold text-base-content group-hover:text-primary transition-colors">خطة عمل عملية</div>
                                        <div class="text-sm opacity-75 mt-0.5">معالج ذكي خطوة بخطوة يبني لك ملف مشروع متكامل قابل للتنفيذ والتمويل.</div>
                                    </div>
                                </li>
                                <li class="group flex items-start gap-4 p-3 rounded-xl hover:bg-base-100/80 transition-all duration-300">
                                    <span class="badge badge-warning text-warning-content font-bold w-8 h-8 rounded-lg flex items-center justify-center shadow-sm">3</span>
                                    <div>
                                        <div class="font-bold text-base-content group-hover:text-primary transition-colors">فرص تمويل وحاضنات</div>
                                        <div class="text-sm opacity-75 mt-0.5">شريط فلاتر ذكي يربط مشروعك الموثق مباشرة مع المانحين والحاضنات المتوفرة.</div>
                                    </div>
                                </li>
                            </ul>
                            <div class="card-actions justify-end mt-6 pt-4 border-t border-base-300/40">
                                <a class="btn btn-secondary btn-block rounded-xl gap-2 font-bold shadow-md shadow-secondary/10" href="auth.php">
                                    <span>سجل حسابك مجاناً</span>
                                    <i class="fa-solid fa-user-plus text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- قسم مميزات المنصة الشامل مع حركات التمرير -->
        <section id="features" class="py-20 bg-base-100 relative">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up" data-aos-duration="800">
                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight">ترسانة مميزات متكاملة</h2>
                    <p class="mt-3 text-base-content/60 text-base sm:text-lg">كل الأدوات والبنيات التحتية المعرفية التي تحتاجها للانتقال بسلاسة من مساحة الفكرة إلى الواقع.</p>
                </div>
                
                <!-- شبكة الكروت التفاعلية (Micro-interactions) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    
                    <!-- كرت 1 -->
                    <div class="card bg-base-200/40 border border-base-300/50 hover:bg-base-100 hover:border-primary/40 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-xl hover:shadow-primary/5 group" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-3 bg-primary/10 text-primary rounded-xl group-hover:bg-primary group-hover:text-primary-content transition-all duration-300"><i class="fa-solid fa-route text-xl"></i></div>
                                <div class="badge badge-primary badge-sm opacity-60 rounded-md">مسار منظم</div>
                            </div>
                            <h3 class="font-extrabold text-xl group-hover:text-primary transition-colors">خطوات واضحة</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">خريطة طريق منهجية تختصر عليك التشتت وتكثف جهودك في الاتجاه الصحيح لإنجاز الأهداف المعرفية.</p>
                        </div>
                    </div>

                    <!-- كرت 2 -->
                    <div class="card bg-base-200/40 border border-base-300/50 hover:bg-base-100 hover:border-secondary/40 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-xl hover:shadow-secondary/5 group" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-3 bg-secondary/10 text-secondary rounded-xl group-hover:bg-secondary group-hover:text-secondary-content transition-all duration-300"><i class="fa-solid fa-chart-pie text-xl"></i></div>
                                <div class="badge badge-secondary badge-sm opacity-60 rounded-md">إحصاء دقيق</div>
                            </div>
                            <h3 class="font-extrabold text-xl group-hover:text-secondary transition-colors">تقييم الجاهزية</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">قيّم فكرتك رقمياً عبر مؤشرات تقدم دائرية وأفقية لتحديد الثغرات قبل الاستعراض أمام الممولين.</p>
                        </div>
                    </div>

                    <!-- كرت 3 -->
                    <div class="card bg-base-200/40 border border-base-300/50 hover:bg-base-100 hover:border-accent/40 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-xl hover:shadow-accent/5 group" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-3 bg-accent/10 text-accent rounded-xl group-hover:bg-accent group-hover:text-accent-content transition-all duration-300"><i class="fa-solid fa-file-invoice text-xl"></i></div>
                                <div class="badge badge-accent badge-sm opacity-60 rounded-md">قوالب ذكية</div>
                            </div>
                            <h3 class="font-extrabold text-xl group-hover:text-accent transition-colors">خطة عمل جاهزة</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">وفر الجهد والوقت مع قالب بناء نموذج ومخطط عمل تفاعلي مدمج يحفظ تلقائياً كمسودة في قاعدة بياناتك.</p>
                        </div>
                    </div>

                    <!-- كرت 4 -->
                    <div class="card bg-base-200/40 border border-base-300/50 hover:bg-base-100 hover:border-warning/40 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-xl hover:shadow-warning/5 group" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-3 bg-warning/10 text-warning-content rounded-xl group-hover:bg-warning group-hover:text-warning-content transition-all duration-300"><i class="fa-solid fa-hand-holding-dollar text-xl"></i></div>
                                <div class="badge badge-warning badge-sm opacity-60 rounded-md">تمويل حاضن</div>
                            </div>
                            <h3 class="font-extrabold text-xl group-hover:text-warning-content transition-colors">فرص تمويل</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">تواصل مباشر وقنوات مفتوحة مع حاضنات أعمال ومنح مخصصة مبنية لدعم بيئة ريادة الأعمال المحلية والمشاريع الناشئة.</p>
                        </div>
                    </div>

                    <!-- كرت 5 -->
                    <div class="card bg-base-200/40 border border-base-300/50 hover:bg-base-100 hover:border-info/40 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-xl hover:shadow-info/5 group" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-3 bg-info/10 text-info-content rounded-xl group-hover:bg-info group-hover:text-info-content transition-all duration-300"><i class="fa-solid fa-chalkboard-user text-xl"></i></div>
                                <div class="badge badge-info badge-sm opacity-60 rounded-md">توجيه حي</div>
                            </div>
                            <h3 class="font-extrabold text-xl group-hover:text-info-content transition-colors">خبراء وإرشاد</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">احجز جلسات استشارية بنظام النوافذ المنبثقة التفاعلية مع مستشارين متخصصين لترسيخ دعائم وتوسيع أثر فكرتك.</p>
                        </div>
                    </div>

                    <!-- كرت 6 -->
                    <div class="card bg-base-200/40 border border-base-300/50 hover:bg-base-100 hover:border-success/40 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-xl hover:shadow-success/5 group" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-3 bg-success/10 text-success-content rounded-xl group-hover:bg-success group-hover:text-success-content transition-all duration-300"><i class="fa-solid fa-gauge-high text-xl"></i></div>
                                <div class="badge badge-success badge-sm opacity-60 rounded-md">لوحة تحكم</div>
                            </div>
                            <h3 class="font-extrabold text-xl group-hover:text-success-content transition-colors">متابعة ذكية</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">لوحة متابعة ديناميكية شاملة متصلة بـ MySQL تمنحك تحكماً كاملاً وإحصائياً في إدارة ملفات ومهام مشروعك أولاً بأول.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- قسم استعراض أحدث الفرص التفاعلي والمستقبلي -->
        <section class="py-20 bg-base-200/40 border-t border-base-300/30 relative">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up" data-aos-duration="800">
                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight">أحدث الفرص المتوفرة بالمنصة</h2>
                    <p class="mt-3 text-base-content/60 text-base sm:text-lg">تحديثات حية ومستمرة لبناء شراكات مستدامة وتسريع تشغيل المشاريع.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                    
                    <!-- فرصة 1 -->
                    <div class="card glass-card border border-base-300/60 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl overflow-hidden group" data-aos="zoom-in-up" data-aos-duration="800" data-aos-delay="100">
                        <div class="p-1.5 bg-primary w-full"></div>
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex justify-between items-center mb-2">
                                <span class="badge badge-primary font-bold px-3 py-2.5 rounded-lg text-xs gap-1"><i class="fa-solid fa-hand-holding-dollar text-[10px]"></i> منحة مالية</span>
                                <span class="text-xs opacity-50 flex items-center gap-1"><i class="fa-regular fa-clock"></i> اليوم</span>
                            </div>
                            <h3 class="font-black text-lg mt-2 group-hover:text-primary transition-colors">برنامج دعم روّاد الأعمال الناشئين</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">تغطية النفقات الأساسية لتمويل المشاريع وتطوير الهوية البصرية ومراجعة الجوانب القانونية والفنية للشركات.</p>
                            <div class="card-actions justify-end mt-6 pt-4 border-t border-base-300/30">
                                <a class="btn btn-sm btn-outline border-base-300 group-hover:btn-primary rounded-lg px-4 transition-all duration-300 gap-2" href="auth.php">
                                    <span>اطّلع وابدأ المسار</span>
                                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- فرصة 2 -->
                    <div class="card glass-card border border-base-300/60 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl overflow-hidden group" data-aos="zoom-in-up" data-aos-duration="800" data-aos-delay="200">
                        <div class="p-1.5 bg-secondary w-full"></div>
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex justify-between items-center mb-2">
                                <span class="badge badge-secondary font-bold px-3 py-2.5 rounded-lg text-xs gap-1"><i class="fa-solid fa-cubes text-[10px]"></i> حاضنة أعمال</span>
                                <span class="text-xs opacity-50 flex items-center gap-1"><i class="fa-regular fa-clock"></i> أمس</span>
                            </div>
                            <h3 class="font-black text-lg mt-2 group-hover:text-secondary transition-colors">حاضنة النمو والابتكار التقني</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">بيئة تقنية متكاملة مخصصة لبناء وتطوير نماذج العمل، واختبار المنتجات مع مجموعة محدودة من المستخدمين.</p>
                            <div class="card-actions justify-end mt-6 pt-4 border-t border-base-300/30">
                                <a class="btn btn-sm btn-outline border-base-300 group-hover:btn-secondary rounded-lg px-4 transition-all duration-300 gap-2" href="auth.php">
                                    <span>اطّلع وابدأ المسار</span>
                                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- فرصة 3 -->
                    <div class="card glass-card border border-base-300/60 rounded-2xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl overflow-hidden group" data-aos="zoom-in-up" data-aos-duration="800" data-aos-delay="300">
                        <div class="p-1.5 bg-accent w-full"></div>
                        <div class="card-body p-6 sm:p-8">
                            <div class="flex justify-between items-center mb-2">
                                <span class="badge badge-accent font-bold px-3 py-2.5 rounded-lg text-xs gap-1"><i class="fa-solid fa-seedling text-[10px]"></i> دعم تأسيسي</span>
                                <span class="text-xs opacity-50 flex items-center gap-1"><i class="fa-regular fa-clock"></i> قبل يومين</span>
                            </div>
                            <h3 class="font-black text-lg mt-2 group-hover:text-accent transition-colors">منحة تطوير وإطلاق الـ MVP</h3>
                            <p class="text-sm text-base-content/70 leading-relaxed mt-2">تمويل مباشر مخصص ومصمم لبناء وتجربة نموذج أولي سريع واختبار المنصات لتأمين الدخول السلس لسوق العمل.</p>
                            <div class="card-actions justify-end mt-6 pt-4 border-t border-base-300/30">
                                <a class="btn btn-sm btn-outline border-base-300 group-hover:btn-accent rounded-lg px-4 transition-all duration-300 gap-2" href="auth.php">
                                    <span>اطّلع وابدأ المسار</span>
                                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <!-- الفوتر الحديث والمطور بالكامل -->
    <footer class="footer footer-center p-12 bg-base-100 border-t border-base-300/50 relative overflow-hidden">
        <div class="max-w-4xl mx-auto w-full space-y-6">
            <div class="flex items-center justify-center gap-2 text-3xl font-black text-primary">
                <div class="p-2 bg-primary text-primary-content rounded-xl shadow-md"><i class="fa-solid fa-rocket text-base"></i></div>
                <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">ريهام</span>
            </div>
            <p class="text-base-content/60 text-sm sm:text-base max-w-md mx-auto leading-relaxed">
                مسار رقمي ريادي متكامل يرافق الشباب والمبتكرين في رحلتهم الاحترافية للانتقال بالخطط والأفكار إلى مشاريع قائمة على أرض الواقع.
            </p>
            <div class="flex justify-center gap-4 pt-2">
                <a class="btn btn-sm btn-circle btn-ghost border border-base-300 hover:text-primary hover:border-primary/40 text-base" href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                <a class="btn btn-sm btn-circle btn-ghost border border-base-300 hover:text-primary hover:border-primary/40 text-base" href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a class="btn btn-sm btn-circle btn-ghost border border-base-300 hover:text-primary hover:border-primary/40 text-base" href="#" aria-label="Email"><i class="fa-regular fa-envelope"></i></a>
            </div>
            <div class="text-xs opacity-45 pt-4 border-t border-base-300/40 w-full">
                © <?= date('Y') ?> منصة ريهام لتمكين المشاريع الريادية. كل الحقوق محفوظة.
            </div>
        </div>
    </footer>

    <!-- تفعيل مكتبة الحركات عند التمرير بنجاح -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // تهيئة واجهة مكتبة AOS الرائعة لحركات العناصر التفاعلية
        AOS.init({
            once: true, // تشغيل الحركة لمرة واحدة فقط أثناء التمرير لأسفل لمنع التشتيت
            mirror: false
        });

        // تشغيل تأثير الانتقال السلس للصفحة
        window.addEventListener('DOMContentLoaded', () => {
            const transitionEl = document.getElementById('page-transition');
            if (transitionEl) {
                setTimeout(() => {
                    transitionEl.style.opacity = '0';
                    transitionEl.style.pointerEvents = 'none';
                    setTimeout(() => {
                        transitionEl.querySelector('.loading')?.classList.add('hidden');
                    }, 500);
                }, 150);
            }
        });

        // ربط جميع الروابط المحلية لتمر بتأثير الانتقال السلس
        document.querySelectorAll('a').forEach(link => {
            const href = link.getAttribute('href');
            if (href && !href.startsWith('#') && !href.startsWith('javascript:') && link.hostname === window.location.hostname) {
                link.addEventListener('click', e => {
                    e.preventDefault();
                    const transitionEl = document.getElementById('page-transition');
                    if (transitionEl) {
                        transitionEl.querySelector('.loading')?.classList.remove('hidden');
                        transitionEl.style.pointerEvents = 'auto';
                        transitionEl.style.opacity = '1';
                        setTimeout(() => {
                            window.location.href = href;
                        }, 400);
                    } else {
                        window.location.href = href;
                    }
                });
            }
        });
    </script>
</body>
</html>

