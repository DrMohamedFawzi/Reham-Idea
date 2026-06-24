<?php
session_start();
require_once 'db.php'; // الاتصال الحقيقي بقاعدة البيانات PDO

// تأمين حماية الصفحة الحازم لمنع الزوار غير المسجلين
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash'] = "يرجى تسجيل الدخول أولاً للوصول إلى أدوات هندسة خطة العمل والتخطيط المالي.";
    $_SESSION['flash_type'] = "warning";
    header("Location: auth.php?tab=login");
    exit();
}

$user_id = $_SESSION['user_id'];

// نظام معالجة رسائل الفلاش الذكية الملونة عبر المنصة
$flash = null;
$flashType = 'success';
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    $flashType = $_SESSION['flash_type'] ?? 'success';
    unset($_SESSION['flash'], $_SESSION['flash_type']);
}

// تهيئة مصفوفة البيانات وجلب السجلات الحقيقية المخزنة للمستخدم من الـ MySQL
$plan_data = [
    'target_audience'    => '',
    'marketing_channels' => '',
    'revenue_streams'    => '',
    'setup_costs'        => '',
    'operational_costs'  => '',
    'competitors'        => '',
    'value_proposition'  => '',
    'milestones'         => ''
];

try {
    $stmt = $pdo->prepare("SELECT * FROM `business_plans` WHERE `user_id` = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $res = $stmt->fetch();
    if ($res) {
        $plan_data = array_merge($plan_data, $res);
    }
} catch (\PDOException $e) {
    // معالجة صامتة في حالة عدم إتمام الهجرة الكاملة للجداول
}

// حساب مؤشر التقدم الرياضي الدقيق لتغذية خوارزمية الجاهزية
$total_tracked = 8;
$filled_count = 0;
foreach (['target_audience', 'marketing_channels', 'revenue_streams', 'setup_costs', 'operational_costs', 'competitors', 'value_proposition', 'milestones'] as $field) {
    if (!empty(trim($plan_data[$field] ?? ''))) {
        $filled_count++;
    }
}
$completion_percentage = round(($filled_count / $total_tracked) * 100);
?>
<!doctype html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>بناء خطة العمل والتحليل الاستراتيجي - منصة ريهام</title>
    
    <!-- Tailwind CSS + DaisyUI v4 -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- الخطوط، مكتبة الأيقونات، وحركات AOS الفخمة -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            scroll-behavior: smooth;
        }
        .form-control-wrapper:focus-within {
            border-color: rgb(var(--p));
            background-color: rgba(var(--p), 0.02);
            box-shadow: 0 4px 20px -2px rgba(var(--p), 0.1);
        }
    </style>
</head>
<body class="min-h-screen bg-base-200/60 antialiased overflow-x-hidden">

    <div class="drawer lg:drawer-open">
        <input id="sidebar-drawer" type="checkbox" class="drawer-toggle" />
        
        <div class="drawer-content flex flex-col min-w-0">
            
            <!-- شريط الملاحة والتحكم العلوي الفخم -->
            <div class="navbar bg-base-100 border-b border-base-300/60 px-4 md:px-8 sticky top-0 z-40 backdrop-blur-md bg-white/80">
                <div class="navbar-start">
                    <label for="sidebar-drawer" class="btn btn-ghost btn-circle lg:hidden text-primary">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </label>
                    <div class="flex items-center gap-2 mr-2">
                        <div class="p-1.5 bg-secondary/10 text-secondary rounded-lg hidden sm:block">
                            <i class="fa-solid fa-diagram-project text-sm"></i>
                        </div>
                        <span class="font-black text-xl bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">المحرك الاستراتيجي لخطة العمل</span>
                    </div>
                </div>
                <div class="navbar-end gap-3">
                    <div class="radial-progress text-primary font-black text-xs hidden sm:flex items-center justify-center" style="--value:<?= $completion_percentage ?>; --size:2.5rem; --thickness: 4px;" role="progressbar">
                        <?= $completion_percentage ?>%
                    </div>
                    <a class="btn btn-ghost btn-sm rounded-xl gap-2 font-bold" href="dashboard.php">
                        <i class="fa-solid fa-square-poll-horizontal text-xs opacity-75"></i>
                        <span>الرئيسية</span>
                    </a>
                </div>
            </div>
            
            <!-- ساحة العمل الهندسية وتعبئة الأركان -->
            <main class="p-4 md:p-8 space-y-6 max-w-[1500px] w-full mx-auto">
                
                <?php if ($flash): ?>
                    <div id="flash-alert" class="alert alert-<?= $flashType === 'error' ? 'error' : 'success' ?> shadow-xl border border-base-300/20 rounded-2xl p-4 flex items-center justify-between transition-all duration-500" data-aos="fade-down">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid <?= $flashType === 'error' ? 'fa-circle-xmark text-error' : 'fa-circle-check text-success' ?> text-xl"></i>
                            <span class="font-bold text-sm"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <button onclick="document.getElementById('flash-alert').remove()" class="btn btn-sm btn-ghost btn-circle">✕</button>
                    </div>
                <?php endif; ?>
                
                <!-- لوحة تحليلات وإرشاد محرك الذكاء الاصطناعي -->
                <div class="card bg-base-100 border border-base-300/40 p-6 rounded-2xl shadow-sm" data-aos="fade-up" data-aos-duration="400">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-secondary text-primary-content flex items-center justify-center text-2xl shadow-md shadow-primary/20">
                                <i class="fa-solid fa-chart-pie-simple"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-black text-base-content/90">هندسة الأركان التخطيطية والمالية للمشروع</h2>
                                <p class="text-xs text-base-content/60 mt-1 leading-relaxed">بناء نموذج العمل التجاري المتكامل. تعبئة هذه المحاور بدقة يمنح خوارزميات التقييم القدرة على توليد التحليلات المالية وفحص جاهزية الفكرة للاستثمار الفعلي.</p>
                            </div>
                        </div>
                        <div class="bg-base-200/70 p-4 rounded-xl border border-base-300/40 text-center min-w-[160px]">
                            <div class="text-[10px] font-bold text-base-content/50 uppercase tracking-wider">مؤشر اكتمال الدراسة</div>
                            <div class="text-3xl font-black text-primary mt-0.5"><?= $completion_percentage ?>%</div>
                            <progress class="progress progress-primary w-full h-1.5 mt-2" value="<?= $completion_percentage ?>" max="100"></progress>
                        </div>
                    </div>
                </div>

                <!-- نموذج إرسال البيانات الضخم الحركي المعزز -->
                <form method="post" action="business_plan_action.php" class="space-y-6">
                    
                    <!-- 🛡️ الركن الأول: المحاور التخطيطية والتسويقية الاستراتيجية -->
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="50">
                        <div class="p-5 border-b border-base-200 bg-primary/[0.03] flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-primary text-primary-content flex items-center justify-center shadow-md shadow-primary/10">
                                    <i class="fa-solid fa-chess-queen text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="font-black text-base text-base-content/90">المحور الأول: الدراسة الاستراتيجية والتموضع في السوق</h3>
                                    <p class="text-[11px] text-base-content/50 mt-0.5">صياغة القيمة المضافة، الجماهير المستهدفة، وميكانيكية قنوات التسويق والانتشار</p>
                                </div>
                            </div>
                            <span class="badge badge-primary badge-outline font-bold text-xs p-3">مكونات الخطة الاستراتيجية</span>
                        </div>
                        
                        <div class="card-body p-5 md:p-8 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- حقل ميزة القيمة الفريدة -->
                                <label class="form-control w-full form-control-wrapper transition-all border border-base-300/70 p-4 rounded-xl bg-base-200/10">
                                    <div class="label pt-0"><span class="label-text font-black text-xs text-base-content/80"><i class="fa-solid fa-gem text-primary ml-1.5"></i> القيمة المقترحة والفريدة (Value Proposition)</span></div>
                                    <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-28 focus:outline-none leading-relaxed mt-2" 
                                              name="value_proposition" required
                                              placeholder="ما الذي يجعل مشروعك فريداً؟ ما هي القيمة الجوهرية التي سيحصل عليها العميل وتجعله يفضل منصتك دوناً عن كافة المنافسين التقليديين في السوق؟..."><?= htmlspecialchars($plan_data['value_proposition'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </label>

                                <!-- حقل الشريحة المستهدفة بدقة -->
                                <label class="form-control w-full form-control-wrapper transition-all border border-base-300/70 p-4 rounded-xl bg-base-200/10">
                                    <div class="label pt-0"><span class="label-text font-black text-xs text-base-content/80"><i class="fa-solid fa-users-viewfinder text-primary ml-1.5"></i> توصيف الشريحة والجمهور المستهدف (Target Audience)</span></div>
                                    <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-28 focus:outline-none leading-relaxed mt-2" 
                                              name="target_audience" required
                                              placeholder="حدد عميلك المستهدف بدقة فنية عالية (مثال: رواد الأعمال، أصحاب الأفكار الناشئة، الفئة العمرية، النطاق الجغرافي، القدرة أو الملاءة المالية المهتمة بالخدمة)..."><?= htmlspecialchars($plan_data['target_audience'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </label>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- حقل قنوات التسويق -->
                                <label class="form-control w-full form-control-wrapper transition-all border border-base-300/70 p-4 rounded-xl bg-base-200/10">
                                    <div class="label pt-0"><span class="label-text font-black text-xs text-base-content/80"><i class="fa-solid fa-bullhorn text-primary ml-1.5"></i> استراتيجية وقنوات الوصول للعملاء (Marketing Channels)</span></div>
                                    <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-28 focus:outline-none leading-relaxed mt-2" 
                                              name="marketing_channels" required
                                              placeholder="كيف ستصل لشريحتك المستهدفة لبناء وعي بالعلامة التجارية؟ (مثال: حملات محركات البحث SEO، التسويق عبر المؤثرين، الشراكات الاستراتيجية المؤسسية)..."><?= htmlspecialchars($plan_data['marketing_channels'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </label>

                                <!-- حقل التحليل التنافسي المتقدم -->
                                <label class="form-control w-full form-control-wrapper transition-all border border-base-300/70 p-4 rounded-xl bg-base-200/10">
                                    <div class="label pt-0"><span class="label-text font-black text-xs text-base-content/80"><i class="fa-solid fa-shield-halved text-primary ml-1.5"></i> البيئة والتحليل التنافسي الذكي (Competitors Analysis)</span></div>
                                    <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-28 focus:outline-none leading-relaxed mt-2" 
                                              name="competitors" required
                                              placeholder="اذكر أهم المنافسين في السوق المحلي أو الإقليمي، وما هي الفجوات الحالية لديهم والتي تستغلها منصتك لتقديم تجربة مستخدم وتكلفة أفضل؟..."><?= htmlspecialchars($plan_data['competitors'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- 💰 الركن الثاني: الأركان الهيكلية، التدفقات المالية والمراحل التشغيلية -->
                    <div class="card bg-base-100 border border-base-300/50 shadow-sm rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="p-5 border-b border-base-200 bg-secondary/[0.03] flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-secondary text-secondary-content flex items-center justify-center shadow-md shadow-secondary/10">
                                    <i class="fa-solid fa-sack-dollar text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="font-black text-base text-base-content/90">المحور الثاني: النمذجة المالية ومراحل التنفيذ الفنية</h3>
                                    <p class="text-[11px] text-base-content/50 mt-0.5">تأطير مصادر التدفقات النقدية، تقدير التكاليف الثابتة والمتغيرة، والمحطات الجدولية</p>
                                </div>
                            </div>
                            <span class="badge badge-secondary badge-outline font-bold text-xs p-3">الاستدامة والجدوى المالية</span>
                        </div>
                        
                        <div class="card-body p-5 md:p-8 space-y-6">
                            <!-- حقل مصادر الإيرادات الكامل -->
                            <label class="form-control w-full form-control-wrapper transition-all border border-base-300/70 p-4 rounded-xl bg-base-200/10">
                                <div class="label pt-0"><span class="label-text font-black text-xs text-base-content/80"><i class="fa-solid fa-money-bill-transfer text-secondary ml-1.5"></i> هيكل ومصادر التدفقات المالية والإيرادات (Revenue Streams)</span></div>
                                <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-24 focus:outline-none leading-relaxed mt-2" 
                                          name="revenue_streams" required
                                          placeholder="كيف سيحقق المشروع العوائد المادية ويغطي نفقاته؟ (مثال: اشتراكات مستخدمين دورية SaaS، عمولات على بوابات الدفع، رسوم خدمات إضافية متقدمة)..."><?= htmlspecialchars($plan_data['revenue_streams'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </label>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- حقل النفقات التأسيسية -->
                                <label class="form-control w-full form-control-wrapper transition-all border border-base-300/70 p-4 rounded-xl bg-base-200/10">
                                    <div class="label pt-0"><span class="label-text font-black text-xs text-base-content/80"><i class="fa-solid fa-coins text-secondary ml-1.5"></i> تقدير النفقات التأسيسية لمرة واحدة (Setup Costs)</span></div>
                                    <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-28 focus:outline-none leading-relaxed mt-2" 
                                              name="setup_costs" required
                                              placeholder="تكاليف البناء الأساسية المطلوبة لإطلاق النسخة الأولى (مثال: بناء البرمجيات السحابية، الاستشارات القانونية والتراخيص، شراء الأصول والمعدات الفنية)..."><?= htmlspecialchars($plan_data['setup_costs'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </label>

                                <!-- حقل النفقات التشغيلية -->
                                <label class="form-control w-full form-control-wrapper transition-all border border-base-300/70 p-4 rounded-xl bg-base-200/10">
                                    <div class="label pt-0"><span class="label-text font-black text-xs text-base-content/80"><i class="fa-solid fa-receipt text-secondary ml-1.5"></i> تقدير النفقات التشغيلية الدورية (Operational Costs)</span></div>
                                    <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-28 focus:outline-none leading-relaxed mt-2" 
                                              name="operational_costs" required
                                              placeholder="المصاريف الشهرية المتكررة لضمان ديمومة ونشاط العمل (مثال: رواتب الفريق الفني، استضافة السيرفرات، ميزانية التسويق والإعلانات الشهرية المستمرة)..."><?= htmlspecialchars($plan_data['operational_costs'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </label>
                            </div>

                            <!-- حقل المراحل الزمنية والمحطات الكبرى -->
                            <label class="form-control w-full form-control-wrapper transition-all border border-base-300/70 p-4 rounded-xl bg-base-200/10">
                                <div class="label pt-0"><span class="label-text font-black text-xs text-base-content/80"><i class="fa-solid fa-timeline text-secondary ml-1.5"></i> المحطات الجدولية والمراحل الزمنية للتنفيذ (Project Milestones)</span></div>
                                <textarea class="textarea textarea-bordered w-full rounded-lg text-sm h-24 focus:outline-none leading-relaxed mt-2" 
                                          name="milestones" required
                                          placeholder="جدول زمني تقريبي لإطلاق وتطوير المشروع (مثال: الشهر 1-2 هندسة البرمجيات وبناء قاعدة البيانات، الشهر 3 إطلاق النسخة التجريبية MVP، الشهر 6 الوصول لأول 100 عميل حقيقي)..."><?= htmlspecialchars($plan_data['milestones'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </label>
                        </div>
                    </div>

                    <!-- شريط التوجيه والإجراءات البرمجية الحية السفلي الهائل -->
                    <div class="flex flex-col sm:flex-row sm:justify-between items-center gap-4 border-t border-base-300/60 pt-6">
                        <a href="project-info.php" class="btn btn-ghost rounded-xl font-black btn-sm sm:btn-md gap-2">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                            <span>العودة لمراجعة بيانات الفكرة</span>
                        </a>
                        <button class="btn btn-primary rounded-xl font-black px-12 shadow-lg shadow-primary/20 gap-2 w-full sm:w-auto btn-sm sm:btn-md" type="submit">
                            <span>حفظ ومعالجة أركان خطة العمل</span>
                            <i class="fa-solid fa-arrows-rotate text-xs animate-spin-slow"></i>
                        </button>
                    </div>
                </form>

            </main>
        </div>
        
        <!-- القائمة الجانبية (Sidebar) الاحترافية الموحدة والمعززة بصرياً -->
        <div class="drawer-side z-50">
            <label for="sidebar-drawer" class="drawer-overlay"></label>
            <aside class="menu p-4 w-76 min-h-full bg-base-100 border-l border-base-300/60 flex flex-col justify-between shadow-xl lg:shadow-none">
                <div>
                    <!-- شعار المنصة الفخم الهوية -->
                    <div class="flex items-center gap-2 px-2 py-4 mb-6 border-b border-b-base-300/40">
                        <div class="p-2 bg-primary text-primary-content rounded-xl shadow-md"><i class="fa-solid fa-rocket text-sm"></i></div>
                        <div class="text-right">
                            <div class="text-xl font-black tracking-wide bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">منصة ريهام</div>
                            <div class="text-[10px] opacity-50 tracking-wider font-semibold">REHAM MANAGEMENT PLATFORM</div>
                        </div>
                    </div>
                    
                    <!-- روابط التوجيه والقائمة التفاعلية للمنصة -->
                    <ul class="space-y-1.5 font-medium text-base-content/80">
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="dashboard.php"><i class="fa-solid fa-gauge text-base opacity-75"></i> الرئيسية</a></li>
                        <li><a class="hover:bg-base-200 rounded-xl p-3 flex items-center gap-3 transition-colors" href="project-info.php"><i class="fa-solid fa-lightbulb text-base opacity-75"></i> معلومات وفكرة المشروع</a></li>
                        <li><a class="active bg-primary text-primary-content rounded-xl p-3 flex items-center gap-3 shadow-md shadow-primary/10" href="business-plan.php"><i class="fa-solid fa-file-signature text-base"></i> خطة العمل والملفات</a></li>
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

    <!-- جافا سكريبت لتفعيل مكتبات الحركة والتفاعل الحركي الذكي للإنذارات -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            mirror: false
        });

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

