<?php
// onboarding.php — معالج التهيئة الخطوات للمستخدمين الجدد
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}
if (!empty($_SESSION['onboarding_complete'])) {
    header('Location: dashboard.php');
    exit;
}

$user_name = htmlspecialchars($_SESSION['user_name'] ?? 'رائد الأعمال', ENT_QUOTES);
?>
<!doctype html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>إعداد مشروعك — ريهام</title>
<meta name="description" content="أعدّ مشروعك الريادي في دقيقتين مع منصة ريهام">

<link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>

<style>
body { font-family: 'Tajawal', sans-serif; }

.onboarding-bg {
    background: 
        radial-gradient(ellipse at 15% 40%, rgba(99,102,241,0.10) 0%, transparent 55%),
        radial-gradient(ellipse at 85% 20%, rgba(16,185,129,0.09) 0%, transparent 55%),
        radial-gradient(ellipse at 50% 90%, rgba(245,158,11,0.07) 0%, transparent 55%),
        #f8fafc;
}

/* Animated gradient left panel */
.icon-panel {
    background: linear-gradient(140deg, #6366f1 0%, #8b5cf6 40%, #06b6d4 100%);
    background-size: 200% 200%;
    animation: gradientShift 5s ease infinite;
    position: relative;
    overflow: hidden;
}
.icon-panel::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
@keyframes gradientShift {
    0%,100% { background-position: 0% 50%; }
    50%      { background-position: 100% 50%; }
}

/* Floating particles */
.particle {
    position: absolute;
    border-radius: 50%;
    animation: floatUp linear infinite;
    opacity: 0;
}
@keyframes floatUp {
    0%   { transform: translateY(0) scale(1);    opacity: 0; }
    10%  { opacity: 0.5; }
    90%  { opacity: 0.2; }
    100% { transform: translateY(-300px) scale(0.5); opacity: 0; }
}

/* Step card animations */
.step-card { transition: opacity 0.45s cubic-bezier(0.16,1,0.3,1), transform 0.45s cubic-bezier(0.16,1,0.3,1); }
.step-card.hidden-step { opacity: 0; transform: translateX(-30px); pointer-events: none; position: absolute; inset: 0; }
.step-card.active-step  { opacity: 1; transform: translateX(0); }

/* Progress dots */
.prog-dot { transition: all 0.35s cubic-bezier(0.16,1,0.3,1); }

/* Sector cards */
.sec-card {
    transition: all 0.2s ease;
    cursor: pointer;
    border: 2px solid transparent;
}
.sec-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px -6px rgba(0,0,0,.1); }
.sec-card.selected {
    border-color: oklch(var(--p));
    background: oklch(var(--p)/.08);
    transform: translateY(-3px);
}

/* Q&A buttons */
.qa-btn {
    transition: all 0.2s ease;
    border: 2px solid transparent;
    cursor: pointer;
}
.qa-btn:hover       { transform: scale(1.05); }
.qa-btn.sel-yes     { background: rgba(16,185,129,.12); border-color: #10b981; color: #059669; font-weight: 700; }
.qa-btn.sel-no      { background: rgba(239,68,68,.10);  border-color: #ef4444; color: #dc2626; font-weight: 700; }

/* Icon float animation */
.icon-float { animation: iconFloat 3s ease-in-out infinite; }
@keyframes iconFloat {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(-10px); }
}

/* Success bounce */
@keyframes bounceIn {
    0%   { transform: scale(0) rotate(-10deg); }
    60%  { transform: scale(1.2) rotate(5deg); }
    100% { transform: scale(1) rotate(0); }
}
.bounce-in { animation: bounceIn 0.6s cubic-bezier(0.16,1,0.3,1) forwards; }
</style>
</head>
<body class="min-h-screen onboarding-bg flex flex-col items-center justify-center p-4 relative overflow-hidden">
    <!-- غطاء الانتقالات الزجاجي الممتاز -->
    <div id="page-transition" class="fixed inset-0 bg-base-100 z-[9999] transition-all duration-500 ease-out flex items-center justify-center pointer-events-none opacity-100">
        <div class="flex flex-col items-center gap-3">
            <div class="loading loading-spinner loading-lg text-primary"></div>
            <span class="text-sm font-bold text-base-content/60 tracking-wider">جاري التحميل...</span>
        </div>
    </div>

<!-- Background floating particles (pure CSS) -->
<div class="particle w-3 h-3 bg-indigo-400" style="top:85%;left:8%;animation-duration:12s;animation-delay:0s;"></div>
<div class="particle w-4 h-4 bg-purple-300" style="top:75%;left:22%;animation-duration:15s;animation-delay:3s;"></div>
<div class="particle w-2 h-2 bg-emerald-400" style="top:90%;left:60%;animation-duration:10s;animation-delay:6s;"></div>
<div class="particle w-5 h-5 bg-amber-300"  style="top:80%;left:80%;animation-duration:13s;animation-delay:2s;"></div>
<div class="particle w-3 h-3 bg-cyan-400"   style="top:88%;left:45%;animation-duration:11s;animation-delay:4s;"></div>

<!-- Logo -->
<div class="mb-6 z-10">
    <a href="index.php" class="inline-flex items-center gap-2 group">
        <div class="p-2 bg-primary text-primary-content rounded-xl shadow-md group-hover:rotate-12 transition-transform duration-300">
            <i class="fa-solid fa-rocket text-sm"></i>
        </div>
        <span class="text-2xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">ريهام</span>
    </a>
</div>

<!-- Main wizard card -->
<div class="w-full max-w-4xl z-10">
    <div class="card bg-base-100 shadow-2xl border border-base-300/40 overflow-hidden">
        <div class="flex flex-col lg:flex-row min-h-[520px]">

            <!-- === Left Visual Panel === -->
            <div class="icon-panel lg:w-2/5 flex flex-col items-center justify-center p-10 gap-6 min-h-52 lg:min-h-0">
                <div id="panelIcon" class="text-white icon-float">
                    <div class="w-24 h-24 rounded-2xl bg-white/15 flex items-center justify-center backdrop-blur-sm border border-white/20 shadow-xl">
                        <i class="fa-solid fa-rocket text-5xl text-white drop-shadow-lg"></i>
                    </div>
                </div>
                <blockquote id="panelQuote" class="text-white/80 text-center text-sm font-medium max-w-48 leading-relaxed"></blockquote>
                <!-- decorative rings -->
                <div class="absolute bottom-6 left-6 w-16 h-16 border-2 border-white/15 rounded-full pointer-events-none"></div>
                <div class="absolute top-6 right-6 w-8 h-8 border-2 border-white/15 rounded-xl rotate-45 pointer-events-none"></div>
            </div>

            <!-- === Right Content Panel === -->
            <div class="lg:w-3/5 p-8 flex flex-col">

                <!-- Progress dots -->
                <div class="flex items-center gap-2 mb-8 justify-center" id="dotsRow">
                    <div id="d1" class="prog-dot h-2 w-6 rounded-full bg-primary"></div>
                    <div id="d2" class="prog-dot h-2 w-2 rounded-full bg-base-300"></div>
                    <div id="d3" class="prog-dot h-2 w-2 rounded-full bg-base-300"></div>
                    <div id="d4" class="prog-dot h-2 w-2 rounded-full bg-base-300"></div>
                    <div id="d5" class="prog-dot h-2 w-2 rounded-full bg-base-300"></div>
                </div>

                <!-- Steps wrapper -->
                <div class="flex-1 relative" id="stepsWrapper">

                    <!-- ── Step 1: اسم المشروع ── -->
                    <div id="step1" class="step-card active-step">
                        <p class="text-xs font-bold text-primary uppercase tracking-widest mb-1">الخطوة 1 من 5</p>
                        <h2 class="text-2xl font-black mb-1">مرحباً، <?= $user_name ?> 👋</h2>
                        <p class="text-base-content/60 text-sm mb-6">رحلتك الريادية تبدأ من هنا. دعنا نُعدّ مشروعك في دقيقتين فقط.</p>

                        <div class="form-control">
                            <label class="label pb-1">
                                <span class="label-text font-bold text-base">💡 ما اسم مشروعك أو فكرتك؟</span>
                            </label>
                            <input id="inp1" type="text" maxlength="150"
                                placeholder="مثال: تطبيق ذكي لتوصيل الأدوية للمنازل..."
                                class="input input-bordered input-lg text-base focus:input-primary transition-all rounded-xl"
                                oninput="data.project_name=this.value">
                            <label class="label pt-1">
                                <span class="label-text-alt text-base-content/40">يمكنك تغيير الاسم لاحقاً في أي وقت</span>
                            </label>
                        </div>
                    </div>

                    <!-- ── Step 2: المشكلة ── -->
                    <div id="step2" class="step-card hidden-step">
                        <p class="text-xs font-bold text-secondary uppercase tracking-widest mb-1">الخطوة 2 من 5</p>
                        <h2 class="text-2xl font-black mb-1">ما المشكلة التي تحلّها؟ 🎯</h2>
                        <p class="text-base-content/60 text-sm mb-4">وصف المشكلة بوضوح هو أساس أي مشروع ناجح.</p>

                        <div class="flex flex-wrap gap-2 mb-3">
                            <button onclick="fillProblem('صعوبة وصول المرضى في المناطق النائية إلى الأدوية والرعاية الصحية')" class="badge badge-outline badge-sm cursor-pointer hover:badge-primary transition-all py-1.5 px-3 h-auto text-xs">صعوبة الوصول للرعاية 🏥</button>
                            <button onclick="fillProblem('ارتفاع تكاليف التعليم الخاص مع ندرة البدائل الجيدة')" class="badge badge-outline badge-sm cursor-pointer hover:badge-primary transition-all py-1.5 px-3 h-auto text-xs">غلاء التعليم الخاص 📚</button>
                            <button onclick="fillProblem('غياب منصة موثوقة لتوصيل الحرفيين بالعملاء في المدن')" class="badge badge-outline badge-sm cursor-pointer hover:badge-primary transition-all py-1.5 px-3 h-auto text-xs">ربط الحرفيين بالعملاء 🔧</button>
                        </div>

                        <div class="form-control">
                            <textarea id="inp2" rows="4" maxlength="400"
                                placeholder="مثال: يعاني المرضى في القرى من صعوبة الحصول على الأدوية بسبب بُعد الصيدليات وعدم توفر خدمة توصيل..."
                                class="textarea textarea-bordered text-sm focus:textarea-primary transition-all resize-none rounded-xl"
                                oninput="data.problem=this.value; document.getElementById('pCount').textContent=this.value.length+' / 400 حرف'"></textarea>
                            <label class="label pt-1">
                                <span class="label-text-alt text-base-content/40" id="pCount">0 / 400 حرف</span>
                            </label>
                        </div>
                    </div>

                    <!-- ── Step 3: القطاع ── -->
                    <div id="step3" class="step-card hidden-step">
                        <p class="text-xs font-bold text-accent uppercase tracking-widest mb-1">الخطوة 3 من 5</p>
                        <h2 class="text-2xl font-black mb-1">قطاع مشروعك؟ 🏭</h2>
                        <p class="text-base-content/60 text-sm mb-5">اختر القطاع الأنسب لفكرتك.</p>

                        <div class="grid grid-cols-3 gap-2.5">
                            <?php
                            $sectors = [
                                ['label'=>'تقنية المعلومات','icon'=>'fa-laptop-code',    'col'=>'text-indigo-500', 'bg'=>'hover:bg-indigo-50'],
                                ['label'=>'الصحة والرعاية', 'icon'=>'fa-heart-pulse',    'col'=>'text-rose-500',   'bg'=>'hover:bg-rose-50'],
                                ['label'=>'التعليم والتدريب','icon'=>'fa-graduation-cap', 'col'=>'text-sky-500',    'bg'=>'hover:bg-sky-50'],
                                ['label'=>'التجارة الإلكترونية','icon'=>'fa-store',       'col'=>'text-amber-500',  'bg'=>'hover:bg-amber-50'],
                                ['label'=>'الأغذية والضيافة','icon'=>'fa-utensils',       'col'=>'text-emerald-500','bg'=>'hover:bg-emerald-50'],
                                ['label'=>'الخدمات المهنية','icon'=>'fa-handshake',        'col'=>'text-violet-500', 'bg'=>'hover:bg-violet-50'],
                                ['label'=>'الطاقة والبيئة', 'icon'=>'fa-leaf',            'col'=>'text-green-600',  'bg'=>'hover:bg-green-50'],
                                ['label'=>'الترفيه والإبداع','icon'=>'fa-palette',         'col'=>'text-pink-500',   'bg'=>'hover:bg-pink-50'],
                                ['label'=>'قطاع آخر',       'icon'=>'fa-ellipsis',         'col'=>'text-gray-500',   'bg'=>'hover:bg-gray-50'],
                            ];
                            foreach ($sectors as $s): ?>
                            <div onclick="selectSec(this,'<?= $s['label'] ?>')"
                                class="sec-card bg-base-100 border-base-300 <?= $s['bg'] ?> rounded-xl p-3 flex flex-col items-center gap-1.5 text-center"
                                data-sec="<?= $s['label'] ?>">
                                <i class="fa-solid <?= $s['icon'] ?> <?= $s['col'] ?> text-xl"></i>
                                <span class="text-xs font-semibold leading-tight"><?= $s['label'] ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- ── Step 4: التقييم السريع ── -->
                    <div id="step4" class="step-card hidden-step">
                        <p class="text-xs font-bold text-info uppercase tracking-widest mb-1">الخطوة 4 من 5</p>
                        <h2 class="text-2xl font-black mb-1">تقييم سريع ⚡</h2>
                        <p class="text-base-content/60 text-sm mb-5">4 أسئلة فقط لتخصيص رحلتك الريادية.</p>

                        <div class="space-y-3">
                            <?php
                            $qs = [
                                ['id'=>'q_team',    'icon'=>'fa-users',                  'txt'=>'هل لديك فريق عمل أو شركاء جاهزون؟'],
                                ['id'=>'q_funding', 'icon'=>'fa-wallet',                  'txt'=>'هل لديك تمويل أولي أو مدخرات للبدء؟'],
                                ['id'=>'q_market',  'icon'=>'fa-magnifying-glass-chart',  'txt'=>'هل أجريت دراسة سوقية مبدئية؟'],
                                ['id'=>'q_model',   'icon'=>'fa-chart-line',              'txt'=>'هل لديك فكرة عن نموذج الإيرادات؟'],
                            ];
                            foreach ($qs as $q): ?>
                            <div class="flex items-center gap-3 bg-base-200/60 rounded-xl p-3">
                                <div class="p-2 bg-primary/10 text-primary rounded-lg shrink-0">
                                    <i class="fa-solid <?= $q['icon'] ?> text-sm"></i>
                                </div>
                                <span class="flex-1 text-sm font-medium leading-snug"><?= $q['txt'] ?></span>
                                <div class="flex gap-1.5 shrink-0">
                                    <button onclick="answerQ('<?= $q['id'] ?>','yes',this)"
                                        class="qa-btn bg-base-100 border-base-300 rounded-lg px-3 py-1 text-xs font-semibold"
                                        data-qid="<?= $q['id'] ?>" data-val="yes">نعم</button>
                                    <button onclick="answerQ('<?= $q['id'] ?>','no',this)"
                                        class="qa-btn bg-base-100 border-base-300 rounded-lg px-3 py-1 text-xs font-semibold"
                                        data-qid="<?= $q['id'] ?>" data-val="no">لا</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- ── Step 5: Completion ── -->
                    <div id="step5" class="step-card hidden-step flex flex-col items-center justify-center text-center py-4">
                        <div id="successEmoji" class="text-6xl mb-4 opacity-0" style="transform:scale(0)">🎉</div>
                        <h2 class="text-2xl font-black mb-2">مبروك! مشروعك جاهز 🚀</h2>
                        <p class="text-base-content/60 text-sm mb-6 max-w-xs">لوحتك الشخصية جاهزة مع خطة مخصصة لك. إليك أولى خطواتك:</p>

                        <div class="space-y-2.5 w-full max-w-xs text-right">
                            <div class="flex items-center gap-3 p-3 bg-primary/5 border border-primary/20 rounded-xl">
                                <div class="badge badge-primary badge-sm shrink-0">1</div>
                                <span class="text-xs font-semibold">أكمل تحليل جاهزية مشروعك</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-secondary/5 border border-secondary/20 rounded-xl">
                                <div class="badge badge-secondary badge-sm shrink-0">2</div>
                                <span class="text-xs font-semibold">ابنِ خطة عملك مع مساعد الذكاء الاصطناعي</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-accent/5 border border-accent/20 rounded-xl">
                                <div class="badge badge-accent badge-sm shrink-0">3</div>
                                <span class="text-xs font-semibold">اكتشف المنح والحاضنات المناسبة لك</span>
                            </div>
                        </div>
                    </div>

                </div><!-- /stepsWrapper -->

                <!-- Navigation -->
                <div class="flex items-center justify-between mt-6 pt-4 border-t border-base-200">
                    <button id="btnBack" onclick="prevStep()"
                        class="btn btn-ghost btn-sm gap-1.5 invisible rounded-xl"
                        aria-label="السابق">
                        <i class="fa-solid fa-arrow-right text-xs"></i> السابق
                    </button>

                    <span id="stepLabel" class="text-xs text-base-content/40 font-medium">الخطوة 1 من 5</span>

                    <button id="btnNext" onclick="nextStep()"
                        class="btn btn-primary btn-sm gap-1.5 rounded-xl px-5"
                        aria-label="التالي">
                        التالي <i class="fa-solid fa-arrow-left text-xs"></i>
                    </button>
                </div>

            </div><!-- /right panel -->
        </div><!-- /flex -->
    </div><!-- /card -->

    <div class="text-center mt-3">
        <a href="dashboard.php" class="text-xs text-base-content/35 hover:text-base-content/55 transition-colors">
            تخطّي الإعداد الآن ←
        </a>
    </div>
</div>

<script>
// =====================================================================
//  Onboarding Wizard JS
// =====================================================================
let cur = 1;
const total = 5;

const data = {
    project_name: '',
    problem:      '',
    sector:       '',
    q_team:       null,
    q_funding:    null,
    q_market:     null,
    q_model:      null
};

const panels = {
    1: { icon: 'fa-rocket',             quote: 'رحلة الألف ميل تبدأ بخطوة واحدة.' },
    2: { icon: 'fa-magnifying-glass',   quote: 'فهم المشكلة بعمق هو نصف الحل.' },
    3: { icon: 'fa-sitemap',            quote: 'اختر مسارك بثقة وبصيرة.' },
    4: { icon: 'fa-chart-bar',          quote: 'المعرفة الذاتية قوة حقيقية.' },
    5: { icon: 'fa-trophy',             quote: 'أنت على الطريق الصحيح الآن!' }
};

function updateUI() {
    // dots
    for (let i = 1; i <= total; i++) {
        const d = document.getElementById('d'+i);
        if (i === cur)       { d.className = 'prog-dot h-2 w-6 rounded-full bg-primary'; }
        else if (i < cur)    { d.className = 'prog-dot h-2 w-2 rounded-full bg-primary/40'; }
        else                  { d.className = 'prog-dot h-2 w-2 rounded-full bg-base-300'; }
    }
    document.getElementById('stepLabel').textContent = `الخطوة ${cur} من ${total}`;

    // back button visibility
    const back = document.getElementById('btnBack');
    back.style.visibility = cur > 1 ? 'visible' : 'hidden';

    // next button
    const next = document.getElementById('btnNext');
    if (cur === total) {
        next.innerHTML = 'انطلق إلى لوحتك <i class="fa-solid fa-rocket text-xs"></i>';
        next.className = 'btn btn-success btn-sm gap-1.5 rounded-xl px-5';
    } else {
        next.innerHTML = 'التالي <i class="fa-solid fa-arrow-left text-xs"></i>';
        next.className = 'btn btn-primary btn-sm gap-1.5 rounded-xl px-5';
    }

    // icon panel
    const p = panels[cur];
    document.getElementById('panelIcon').innerHTML =
        `<div class="w-24 h-24 rounded-2xl bg-white/15 flex items-center justify-center backdrop-blur-sm border border-white/20 shadow-xl icon-float">
           <i class="fa-solid ${p.icon} text-5xl text-white drop-shadow-lg"></i>
         </div>`;
    document.getElementById('panelQuote').textContent = p.quote;
}

function showStep(n) {
    for (let i = 1; i <= total; i++) {
        const el = document.getElementById('step'+i);
        if (i === n) {
            el.classList.remove('hidden-step');
            el.classList.add('active-step');
        } else {
            el.classList.remove('active-step');
            el.classList.add('hidden-step');
        }
    }
    if (n === 5) triggerStep5();
}

function nextStep() {
    if (!validate()) return;
    if (cur === total) { submit(); return; }
    cur++;
    showStep(cur);
    updateUI();
}

function prevStep() {
    if (cur > 1) { cur--; showStep(cur); updateUI(); }
}

function validate() {
    if (cur === 1) {
        const v = document.getElementById('inp1').value.trim();
        if (!v) { shake('inp1'); toast('الرجاء إدخال اسم المشروع'); return false; }
        data.project_name = v;
    }
    if (cur === 2) {
        const v = document.getElementById('inp2').value.trim();
        if (v.length < 15) { shake('inp2'); toast('الرجاء كتابة وصف المشكلة بمزيد من التفاصيل'); return false; }
        data.problem = v;
    }
    if (cur === 3 && !data.sector) { toast('الرجاء اختيار قطاع المشروع'); return false; }
    return true;
}

function shake(id) {
    const el = document.getElementById(id);
    el.classList.add('animate-bounce');
    setTimeout(() => el.classList.remove('animate-bounce'), 600);
}

function toast(msg) {
    const t = document.createElement('div');
    t.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-50 alert alert-error shadow-lg text-sm font-medium max-w-xs rounded-xl';
    t.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i><span>${msg}</span>`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3000);
}

function selectSec(el, sector) {
    document.querySelectorAll('.sec-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    data.sector = sector;
}

function answerQ(qid, val, btn) {
    document.querySelectorAll(`[data-qid="${qid}"]`).forEach(b => b.classList.remove('sel-yes','sel-no'));
    btn.classList.add(val === 'yes' ? 'sel-yes' : 'sel-no');
    data[qid] = val;
}

function fillProblem(txt) {
    const el = document.getElementById('inp2');
    el.value = txt;
    data.problem = txt;
    document.getElementById('pCount').textContent = txt.length + ' / 400 حرف';
}

function triggerStep5() {
    setTimeout(() => {
        const emoji = document.getElementById('successEmoji');
        emoji.style.opacity = '1';
        emoji.style.transform = 'scale(1)';
        emoji.classList.add('bounce-in');
        launchConfetti();
    }, 100);
}

function launchConfetti() {
    if (typeof confetti === 'undefined') return;
    confetti({ particleCount: 120, spread: 70, origin: { y: 0.65 } });
    setTimeout(() => confetti({ particleCount: 60, angle: 60,  spread: 55, origin: { x: 0 } }), 400);
    setTimeout(() => confetti({ particleCount: 60, angle: 120, spread: 55, origin: { x: 1 } }), 700);
}

function submit() {
    const btn = document.getElementById('btnNext');
    btn.disabled = true;
    btn.innerHTML = '<span class="loading loading-spinner loading-xs"></span> جاري الحفظ...';

    fetch('onboarding_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(() => { window.location.href = 'dashboard.php?welcome=1'; })
    .catch(()  => { window.location.href = 'dashboard.php?welcome=1'; });
}

// Initialize
updateUI();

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
