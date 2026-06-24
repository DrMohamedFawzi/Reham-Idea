<?php
// auth.php — صفحة الدخول والتسجيل المطوّرة لمنصة ريهام
session_start();

// إعادة توجيه المستخدم المسجّل مسبقاً
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$activeTab = 'login';
if (isset($_GET['tab']) && in_array($_GET['tab'], ['login', 'register'], true)) {
    $activeTab = $_GET['tab'];
}

$flash     = null;
$flashType = 'success';
if (isset($_SESSION['flash'])) {
    $flash     = $_SESSION['flash'];
    $flashType = $_SESSION['flash_type'] ?? 'success';
    unset($_SESSION['flash'], $_SESSION['flash_type']);
}
?>
<!doctype html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>منصة ريهام — تسجيل الدخول</title>
<meta name="description" content="سجّل دخولك أو أنشئ حساباً جديداً في منصة ريهام لريادة الأعمال">

<!-- Dark mode pre-apply -->
<script>(function(){const t=localStorage.getItem('reham-theme')||'light';document.documentElement.setAttribute('data-theme',t);})();</script>

<link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* { font-family: 'Tajawal', sans-serif; }

/* ===== Split layout ===== */
.auth-layout { display: grid; grid-template-columns: 1fr 1fr; min-height: 100dvh; }
@media (max-width: 1023px) { .auth-layout { grid-template-columns: 1fr; } .hero-panel { display: none; } }

/* ===== Hero left panel ===== */
.hero-panel {
    background: linear-gradient(150deg, #4f46e5 0%, #7c3aed 45%, #0ea5e9 100%);
    position: relative; overflow: hidden;
}
.hero-panel::before {
    content: '';
    position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S0 25.523 0 20s4.477-10 10-10zm10 0c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S10 25.523 10 20 14.477 10 20 10z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

/* Floating orbs */
.orb {
    position: absolute; border-radius: 50%;
    background: rgba(255,255,255,0.08);
    animation: orbFloat ease-in-out infinite;
}
@keyframes orbFloat {
    0%,100% { transform: translateY(0) scale(1); }
    50%      { transform: translateY(-20px) scale(1.05); }
}

/* Feature cards in hero */
.feat-card {
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 16px;
    padding: 14px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
    animation: slideInLeft 0.5s cubic-bezier(0.16,1,0.3,1) both;
}
@keyframes slideInLeft {
    from { opacity:0; transform: translateX(30px); }
    to   { opacity:1; transform: translateX(0); }
}

/* ===== Right (form) panel ===== */
.form-panel {
    background: oklch(var(--b1));
    display: flex; flex-direction: column;
    justify-content: center; overflow-y: auto;
}

/* Tab indicator slider */
.tab-slider {
    position: absolute; top: 4px; bottom: 4px;
    width: calc(50% - 4px);
    background: oklch(var(--p));
    border-radius: 10px;
    transition: transform .3s cubic-bezier(.16,1,.3,1);
    box-shadow: 0 4px 15px oklch(var(--p)/.35);
}
.tab-slider.on-register { transform: translateX(-100%); }
html[dir="rtl"] .tab-slider.on-register { transform: translateX(100%); }

/* Custom input styling */
.auth-input {
    background: oklch(var(--b2));
    border: 2px solid oklch(var(--b3));
    border-radius: 12px;
    padding: 12px 16px;
    width: 100%;
    font-size: 14px;
    transition: all 0.2s ease;
    outline: none;
}
.auth-input:focus {
    border-color: oklch(var(--p));
    background: oklch(var(--b1));
    box-shadow: 0 0 0 4px oklch(var(--p)/.12);
}
.auth-input::placeholder { color: oklch(var(--bc)/.35); }

/* Password toggle */
.pw-toggle { position: relative; }
.pw-toggle .eye-btn {
    position: absolute; left: 12px; top: 50%;
    transform: translateY(-50%);
    cursor: pointer; color: oklch(var(--bc)/.4);
    transition: color .2s;
}
html[dir="rtl"] .pw-toggle .eye-btn { left: auto; right: 12px; }
.pw-toggle .eye-btn:hover { color: oklch(var(--p)); }

/* Submit button */
.auth-btn {
    background: linear-gradient(135deg, oklch(var(--p)), oklch(var(--s)));
    color: oklch(var(--pc));
    border: none;
    border-radius: 12px;
    padding: 13px 28px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.25s ease;
    width: 100%;
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.auth-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px oklch(var(--p)/.35);
}
.auth-btn:active { transform: translateY(0); }
.auth-btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }

/* Form slide animation */
.form-panel-inner {
    animation: formSlideIn 0.45s cubic-bezier(0.16,1,0.3,1) both;
}
@keyframes formSlideIn {
    from { opacity:0; transform: translateY(16px); }
    to   { opacity:1; transform: translateY(0); }
}

/* Social divider */
.divider-text {
    display: flex; align-items: center; gap: 12px;
    color: oklch(var(--bc)/.4); font-size: 12px; font-weight: 500;
}
.divider-text::before, .divider-text::after {
    content: ''; flex: 1; height: 1px;
    background: oklch(var(--b3));
}

/* Input label */
.inp-label {
    font-size: 13px; font-weight: 600;
    color: oklch(var(--bc)/.7);
    margin-bottom: 6px;
    display: flex; align-items: center; gap-6px;
}

/* Flash notification */
.flash-bar {
    border-radius: 14px;
    padding: 12px 16px;
    display: flex; align-items: center; gap: 10px;
    font-size: 13px; font-weight: 500;
    animation: flashIn 0.4s ease both;
}
@keyframes flashIn {
    from { opacity:0; transform: translateY(-8px); }
    to   { opacity:1; transform: translateY(0); }
}

/* Type selector cards */
.type-card {
    border: 2px solid oklch(var(--b3));
    border-radius: 12px;
    padding: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: center;
}
.type-card:hover { border-color: oklch(var(--p)/.5); background: oklch(var(--p)/.04); }
.type-card.selected { border-color: oklch(var(--p)); background: oklch(var(--p)/.08); }
.type-card input { display: none; }
</style>
</head>
<body>
    <!-- غطاء الانتقالات الزجاجي الممتاز -->
    <div id="page-transition" class="fixed inset-0 bg-base-100 z-[9999] transition-all duration-500 ease-out flex items-center justify-center pointer-events-none opacity-100">
        <div class="flex flex-col items-center gap-3">
            <div class="loading loading-spinner loading-lg text-primary"></div>
            <span class="text-sm font-bold text-base-content/60 tracking-wider">جاري التحميل...</span>
        </div>
    </div>
<div class="auth-layout">

    <!-- ========================= LEFT: Hero Panel ========================= -->
    <div class="hero-panel relative flex flex-col justify-between p-12">
        <!-- Orbs -->
        <div class="orb w-72 h-72 -top-20 -right-20" style="animation-duration:7s;animation-delay:0s;"></div>
        <div class="orb w-48 h-48 bottom-20 -left-10" style="animation-duration:9s;animation-delay:2s;"></div>
        <div class="orb w-32 h-32 top-1/2 right-10"  style="animation-duration:6s;animation-delay:4s;"></div>

        <!-- Logo -->
        <div class="relative z-10">
            <a href="index.php" class="inline-flex items-center gap-3 group">
                <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center border border-white/20 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-rocket text-white text-xl"></i>
                </div>
                <span class="text-3xl font-black text-white tracking-wide">ريهام</span>
            </a>
        </div>

        <!-- Center content -->
        <div class="relative z-10 space-y-6">
            <div>
                <p class="text-white/60 text-sm font-semibold tracking-widest uppercase mb-3">منصة ريادة الأعمال العربية</p>
                <h2 class="text-4xl font-black text-white leading-tight">
                    حوّل فكرتك<br>
                    <span class="text-white/70">إلى مشروع ناجح</span>
                </h2>
                <p class="text-white/60 mt-4 text-sm leading-relaxed max-w-sm">
                    كل ما تحتاجه لبناء مشروعك الريادي من الصفر — تقييم ذكي، خطة عمل، مستشارون، ومنح تمويل.
                </p>
            </div>

            <div class="space-y-3">
                <div class="feat-card" style="animation-delay:.1s">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-robot text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-white font-bold text-sm">مساعد AI مدعوم بـ Gemini</p>
                        <p class="text-white/55 text-xs">يحلل فكرتك ويولّد خطة عمل كاملة</p>
                    </div>
                </div>
                <div class="feat-card" style="animation-delay:.2s">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-chart-pie text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-white font-bold text-sm">تقييم جاهزية المشروع</p>
                        <p class="text-white/55 text-xs">تحليل شامل بالنقاط والتوصيات</p>
                    </div>
                </div>
                <div class="feat-card" style="animation-delay:.3s">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-money-bill-wave text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-white font-bold text-sm">منح وحاضنات مطابقة</p>
                        <p class="text-white/55 text-xs">فرص تمويل مخصصة لمشروعك تلقائياً</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom stats -->
        <div class="relative z-10 flex gap-8">
            <div>
                <p class="text-2xl font-black text-white">+500</p>
                <p class="text-white/50 text-xs">رائد أعمال</p>
            </div>
            <div>
                <p class="text-2xl font-black text-white">+120</p>
                <p class="text-white/50 text-xs">مشروع مكتمل</p>
            </div>
            <div>
                <p class="text-2xl font-black text-white">98%</p>
                <p class="text-white/50 text-xs">رضا المستخدمين</p>
            </div>
        </div>
    </div>

    <!-- ========================= RIGHT: Form Panel ========================= -->
    <div class="form-panel">
        <div class="max-w-md w-full mx-auto px-6 py-10 form-panel-inner">

            <!-- Mobile logo -->
            <div class="flex items-center gap-2 mb-8 lg:hidden">
                <div class="p-2 bg-primary text-primary-content rounded-xl">
                    <i class="fa-solid fa-rocket text-sm"></i>
                </div>
                <span class="text-xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">ريهام</span>
            </div>

            <!-- Heading -->
            <div class="mb-8">
                <h1 class="text-2xl font-black text-base-content">
                    <?= $activeTab === 'login' ? 'مرحباً بعودتك 👋' : 'ابدأ رحلتك معنا 🚀' ?>
                </h1>
                <p class="text-base-content/50 text-sm mt-1">
                    <?= $activeTab === 'login'
                        ? 'سجّل دخولك للوصول إلى لوحة إدارة مشروعك'
                        : 'أنشئ حساباً مجانياً وابدأ في دقيقتين' ?>
                </p>
            </div>

            <!-- Flash alert -->
            <?php if ($flash): ?>
            <div id="flashBar" class="flash-bar <?= $flashType === 'success' ? 'bg-success/10 border border-success/30 text-success' : ($flashType === 'warning' ? 'bg-warning/10 border border-warning/30 text-warning' : 'bg-error/10 border border-error/30 text-error') ?> mb-6">
                <i class="fa-solid <?= $flashType === 'success' ? 'fa-circle-check' : ($flashType === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-xmark') ?>"></i>
                <span class="flex-1"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></span>
                <button onclick="this.parentElement.remove()" class="opacity-50 hover:opacity-100 transition-opacity text-base leading-none">✕</button>
            </div>
            <?php endif; ?>

            <!-- Tab switcher -->
            <div class="relative bg-base-200 p-1 rounded-xl mb-8 grid grid-cols-2">
                <div id="tabSlider" class="tab-slider <?= $activeTab === 'register' ? 'on-register' : '' ?>"></div>
                <button id="btnLogin" onclick="switchTab('login')"
                    class="relative z-10 py-2.5 text-sm font-bold transition-colors duration-300 rounded-lg"
                    id="tab-login-btn">
                    <i class="fa-solid fa-right-to-bracket text-xs ml-1.5"></i>
                    تسجيل الدخول
                </button>
                <button id="btnRegister" onclick="switchTab('register')"
                    class="relative z-10 py-2.5 text-sm font-bold transition-colors duration-300 rounded-lg"
                    id="tab-register-btn">
                    <i class="fa-solid fa-user-plus text-xs ml-1.5"></i>
                    حساب جديد
                </button>
            </div>

            <!-- ============= LOGIN FORM ============= -->
            <div id="form-login" class="<?= $activeTab === 'login' ? 'block' : 'hidden' ?>">
                <form method="post" action="auth_action.php" id="loginForm" class="space-y-5">
                    <input type="hidden" name="action" value="login">

                    <!-- Email -->
                    <div>
                        <label class="inp-label">
                            <i class="fa-regular fa-envelope opacity-60 ml-1"></i>
                            البريد الإلكتروني
                        </label>
                        <input type="email" name="email" required autocomplete="email"
                            placeholder="example@email.com"
                            class="auth-input">
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="inp-label" style="margin-bottom:0">
                                <i class="fa-solid fa-lock opacity-60 ml-1"></i>
                                كلمة المرور
                            </label>
                            <a href="#" class="text-xs text-primary hover:underline">نسيت كلمة المرور؟</a>
                        </div>
                        <div class="pw-toggle">
                            <input type="password" name="password" id="loginPw" required autocomplete="current-password"
                                placeholder="••••••••"
                                class="auth-input" style="padding-left:44px">
                            <span class="eye-btn" onclick="togglePw('loginPw',this)">
                                <i class="fa-regular fa-eye text-sm"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="remember" class="checkbox checkbox-primary checkbox-sm rounded">
                        <label for="remember" class="text-xs text-base-content/60 cursor-pointer">تذكّرني لمدة 30 يوماً</label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="auth-btn" id="loginSubmit">
                        <i class="fa-solid fa-right-to-bracket text-sm"></i>
                        دخول للمنصة
                    </button>
                </form>

                <p class="text-center text-xs text-base-content/40 mt-6">
                    ليس لديك حساب؟
                    <button onclick="switchTab('register')" class="text-primary font-bold hover:underline">أنشئ واحداً الآن</button>
                </p>
            </div>

            <!-- ============= REGISTER FORM ============= -->
            <div id="form-register" class="<?= $activeTab === 'register' ? 'block' : 'hidden' ?>">
                <form method="post" action="auth_action.php" id="registerForm" class="space-y-4">
                    <input type="hidden" name="action" value="register">

                    <!-- Full name -->
                    <div>
                        <label class="inp-label">
                            <i class="fa-regular fa-user opacity-60 ml-1"></i>
                            الاسم الكامل
                        </label>
                        <input type="text" name="full_name" required autocomplete="name"
                            placeholder="محمد أحمد..."
                            class="auth-input">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="inp-label">
                            <i class="fa-regular fa-envelope opacity-60 ml-1"></i>
                            البريد الإلكتروني
                        </label>
                        <input type="email" name="email" required autocomplete="email"
                            placeholder="example@email.com"
                            class="auth-input">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="inp-label">
                            <i class="fa-solid fa-lock opacity-60 ml-1"></i>
                            كلمة المرور
                            <span class="text-base-content/35 font-normal mr-auto text-xs">8 أحرف على الأقل</span>
                        </label>
                        <div class="pw-toggle">
                            <input type="password" name="password" id="regPw" required autocomplete="new-password"
                                placeholder="••••••••"
                                class="auth-input" style="padding-left:44px"
                                oninput="checkStrength(this.value)">
                            <span class="eye-btn" onclick="togglePw('regPw',this)">
                                <i class="fa-regular fa-eye text-sm"></i>
                            </span>
                        </div>
                        <!-- Password strength indicator -->
                        <div class="flex gap-1 mt-2" id="strengthBars">
                            <div class="h-1 flex-1 rounded-full bg-base-300" id="sb1"></div>
                            <div class="h-1 flex-1 rounded-full bg-base-300" id="sb2"></div>
                            <div class="h-1 flex-1 rounded-full bg-base-300" id="sb3"></div>
                            <div class="h-1 flex-1 rounded-full bg-base-300" id="sb4"></div>
                        </div>
                        <p class="text-xs text-base-content/40 mt-1" id="strengthLabel"></p>
                    </div>

                    <!-- Account type -->
                    <div>
                        <label class="inp-label mb-2">
                            <i class="fa-solid fa-user-tag opacity-60 ml-1"></i>
                            نوع حسابك
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="type-card selected" id="card-entrepreneur" onclick="selectType('entrepreneur', this)">
                                <input type="radio" name="account_type" value="entrepreneur" checked>
                                <div class="text-2xl mb-1">💡</div>
                                <p class="font-bold text-sm">رائد أعمال</p>
                                <p class="text-xs text-base-content/50 mt-0.5">لديّ فكرة أو مشروع</p>
                            </label>
                            <label class="type-card" id="card-advisor" onclick="selectType('advisor', this)">
                                <input type="radio" name="account_type" value="advisor">
                                <div class="text-2xl mb-1">🤝</div>
                                <p class="font-bold text-sm">مستشار</p>
                                <p class="text-xs text-base-content/50 mt-0.5">أريد الإرشاد والتوجيه</p>
                            </label>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start gap-2">
                        <input type="checkbox" id="terms" required class="checkbox checkbox-primary checkbox-sm rounded mt-0.5">
                        <label for="terms" class="text-xs text-base-content/55 cursor-pointer leading-relaxed">
                            أوافق على <a href="#" class="text-primary hover:underline">شروط الاستخدام</a>
                            و<a href="#" class="text-primary hover:underline">سياسة الخصوصية</a>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="auth-btn">
                        <i class="fa-solid fa-user-check text-sm"></i>
                        إنشاء الحساب مجاناً
                    </button>
                </form>

                <p class="text-center text-xs text-base-content/40 mt-5">
                    لديك حساب بالفعل؟
                    <button onclick="switchTab('login')" class="text-primary font-bold hover:underline">سجّل دخولك</button>
                </p>
            </div>

            <!-- Dark mode toggle at bottom -->
            <div class="mt-8 pt-6 border-t border-base-300/50 flex items-center justify-between">
                <span class="text-xs text-base-content/30">© <?= date('Y') ?> ريهام</span>
                <button onclick="toggleDark()" class="flex items-center gap-1.5 text-xs text-base-content/40 hover:text-base-content/70 transition-colors">
                    <i class="fa-solid fa-moon text-xs" id="authDarkIcon"></i>
                    <span id="authDarkLabel">الوضع الليلي</span>
                </button>
            </div>

        </div>
    </div>
</div>

<script>
// ================================================================
//  Auth Page JS
// ================================================================

// ---- Tab switcher with animated slider ----
const slider      = document.getElementById('tabSlider');
const btnLogin    = document.getElementById('btnLogin');
const btnRegister = document.getElementById('btnRegister');
const formLogin   = document.getElementById('form-login');
const formReg     = document.getElementById('form-register');

function switchTab(tab) {
    const isLogin = tab === 'login';
    slider.classList.toggle('on-register', !isLogin);

    // button text colors
    btnLogin.style.color    = isLogin    ? 'oklch(var(--pc))' : '';
    btnRegister.style.color = !isLogin   ? 'oklch(var(--pc))' : '';

    formLogin.classList.toggle('hidden', !isLogin);
    formReg.classList.toggle('hidden', isLogin);

    // animate in
    const activeForm = isLogin ? formLogin : formReg;
    activeForm.style.animation = 'none';
    requestAnimationFrame(() => {
        activeForm.style.animation = '';
        activeForm.style.animationName = 'formSlideIn';
        activeForm.style.animationDuration = '0.35s';
    });

    // heading text
    document.querySelector('h1').textContent = isLogin ? 'مرحباً بعودتك 👋' : 'ابدأ رحلتك معنا 🚀';
    document.querySelector('h1 + p').textContent = isLogin
        ? 'سجّل دخولك للوصول إلى لوحة إدارة مشروعك'
        : 'أنشئ حساباً مجانياً وابدأ في دقيقتين';

    history.replaceState(null, '', '?tab=' + tab);
}

// ---- Password visibility toggle ----
function togglePw(id, btn) {
    const inp = document.getElementById(id);
    const isText = inp.type === 'text';
    inp.type = isText ? 'password' : 'text';
    btn.querySelector('i').className = isText ? 'fa-regular fa-eye text-sm' : 'fa-regular fa-eye-slash text-sm';
}

// ---- Password strength ----
function checkStrength(pw) {
    let score = 0;
    if (pw.length >= 8)              score++;
    if (/[A-Z]/.test(pw))           score++;
    if (/[0-9]/.test(pw))           score++;
    if (/[^A-Za-z0-9]/.test(pw))    score++;

    const colors = ['bg-error','bg-warning','bg-info','bg-success'];
    const labels = ['ضعيفة جداً','مقبولة','جيدة','قوية 💪'];

    for (let i = 1; i <= 4; i++) {
        const bar = document.getElementById('sb'+i);
        bar.className = `h-1 flex-1 rounded-full ${i <= score ? colors[score-1] : 'bg-base-300'}`;
    }
    document.getElementById('strengthLabel').textContent = pw.length > 0 ? labels[score-1] || '' : '';
}

// ---- Account type cards ----
function selectType(type, el) {
    document.querySelectorAll('.type-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type=radio]').checked = true;
}

// ---- Submit button loading state ----
document.getElementById('loginForm')?.addEventListener('submit', function() {
    const btn = this.querySelector('button[type=submit]');
    btn.disabled = true;
    btn.innerHTML = '<span class="loading loading-spinner loading-sm"></span> جاري الدخول...';
});
document.getElementById('registerForm')?.addEventListener('submit', function() {
    const btn = this.querySelector('button[type=submit]');
    btn.disabled = true;
    btn.innerHTML = '<span class="loading loading-spinner loading-sm"></span> جاري الإنشاء...';
});

// ---- Dark mode ----
function toggleDark() {
    const html = document.documentElement;
    const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('reham-theme', next);
    const icon = document.getElementById('authDarkIcon');
    const lbl  = document.getElementById('authDarkLabel');
    icon.className = next === 'dark' ? 'fa-solid fa-sun text-xs' : 'fa-solid fa-moon text-xs';
    if (lbl) lbl.textContent = next === 'dark' ? 'الوضع النهاري' : 'الوضع الليلي';
}
(function(){
    const t = localStorage.getItem('reham-theme');
    const icon = document.getElementById('authDarkIcon');
    const lbl  = document.getElementById('authDarkLabel');
    if (t === 'dark') {
        if (icon) icon.className = 'fa-solid fa-sun text-xs';
        if (lbl)  lbl.textContent = 'الوضع النهاري';
    }
})();

// ---- Auto-hide flash after 5s ----
setTimeout(() => {
    const f = document.getElementById('flashBar');
    if (f) { f.style.opacity='0'; f.style.transform='translateY(-8px)'; f.style.transition='all .4s'; setTimeout(()=>f.remove(),400); }
}, 5000);

// ---- Init active tab colors ----
(function(){
    const isLogin = '<?= $activeTab ?>' === 'login';
    if (isLogin) btnLogin.style.color = 'oklch(var(--pc))';
    else         btnRegister.style.color = 'oklch(var(--pc))';
})();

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
