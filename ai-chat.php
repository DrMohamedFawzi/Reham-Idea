<?php
// ai-chat.php — مساعد ريهام الذكي المدعوم بـ Gemini AI
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash'] = 'يرجى تسجيل الدخول للوصول إلى المساعد الذكي.';
    header('Location: auth.php');
    exit;
}

$user_id   = (int)$_SESSION['user_id'];
$user_name = htmlspecialchars($_SESSION['user_name'] ?? 'رائد الأعمال', ENT_QUOTES);

// جلب بيانات أول مشروع للمستخدم لإعطاء سياق للـ AI
$project = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM `projects` WHERE `user_id` = :uid ORDER BY id DESC LIMIT 1");
    $stmt->execute([':uid' => $user_id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
} catch (\PDOException $e) { /* graceful */ }

// Fallback من Session إن لم توجد بيانات DB
if (empty($project['title'])) {
    $project['title']   = $_SESSION['project_name']   ?? '';
    $project['sector']  = $_SESSION['project_sector'] ?? '';
    $project['summary'] = $_SESSION['project_problem'] ?? '';
}
?>
<!doctype html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>مساعد ريهام الذكي — <?= htmlspecialchars($project['title'] ?: 'مشروعك', ENT_QUOTES) ?></title>
<meta name="description" content="مساعد ذكاء اصطناعي متخصص في ريادة الأعمال العربية">

<link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ========== Global ========== */
body { font-family: 'Tajawal', sans-serif; }

/* ========== Dark mode auto-apply ========== */
html[data-theme="dark"] .sidebar-bg   { background: #1a1d27; border-color: rgba(255,255,255,.06); }
html[data-theme="dark"] .chat-area    { background: #13151f; }
html[data-theme="dark"] .msg-ai       { background: #1e2133; border-color: rgba(255,255,255,.07); }
html[data-theme="dark"] .input-area   { background: #1a1d27; border-color: rgba(255,255,255,.08); }
html[data-theme="dark"] .proj-card    { background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.08); }

/* ========== Layout ========== */
.chat-layout  { display: grid; grid-template-columns: 280px 1fr; height: 100dvh; overflow: hidden; }
@media (max-width: 1023px) { .chat-layout { grid-template-columns: 1fr; } .sidebar { display: none; } }

/* ========== Sidebar ========== */
.sidebar {
    border-left: 1px solid oklch(var(--b3));
    display: flex; flex-direction: column; overflow-y: auto;
    transition: background .3s;
}
.sidebar-bg { background: oklch(var(--b1)); }

/* ========== AI Avatar gradient ========== */
.ai-avatar {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    border-radius: 50%;
    width: 36px; height: 36px;
    display: flex; align-items: center; justify-content: center;
    font-size: .9rem;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(99,102,241,.4);
}

/* ========== Chat messages ========== */
.chat-area { overflow-y: auto; scroll-behavior: smooth; }

.msg-user {
    background: oklch(var(--p));
    color: oklch(var(--pc));
    border-radius: 18px 18px 4px 18px;
    max-width: 75%;
    animation: msgIn .35s cubic-bezier(.16,1,.3,1);
}
.msg-ai {
    background: oklch(var(--b1));
    border: 1px solid oklch(var(--b3));
    border-radius: 18px 18px 18px 4px;
    max-width: 80%;
    animation: msgIn .35s cubic-bezier(.16,1,.3,1);
    line-height: 1.7;
}
@keyframes msgIn {
    from { opacity:0; transform: translateY(8px); }
    to   { opacity:1; transform: translateY(0); }
}

/* ========== Typing dots ========== */
.typing-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: oklch(var(--p));
    animation: typeBounce 1.2s ease-in-out infinite;
}
.typing-dot:nth-child(2) { animation-delay: .2s; }
.typing-dot:nth-child(3) { animation-delay: .4s; }
@keyframes typeBounce {
    0%,60%,100% { transform: translateY(0); }
    30%          { transform: translateY(-7px); }
}

/* ========== Quick prompt chips ========== */
.prompt-chip {
    transition: all .2s ease; cursor: pointer; white-space: nowrap;
}
.prompt-chip:hover { transform: translateY(-2px); box-shadow: 0 4px 12px -2px rgba(0,0,0,.1); }

/* ========== Input area ========== */
.input-area {
    background: oklch(var(--b1));
    border-top: 1px solid oklch(var(--b3));
}
#chatInput {
    resize: none;
    overflow-y: auto;
    max-height: 130px;
    border-radius: 14px;
    transition: all .2s ease;
}
#chatInput:focus { outline: none; box-shadow: 0 0 0 2px oklch(var(--p)/.25); }

/* ========== Markdown-ish styling for AI responses ========== */
.msg-ai strong { font-weight: 700; color: oklch(var(--p)); }
.msg-ai em     { font-style: italic; opacity: .85; }
.msg-ai ul     { list-style: disc inside; margin: .5rem 0; }
.msg-ai ol     { list-style: decimal inside; margin: .5rem 0; }
.msg-ai li     { margin: .25rem 0; }
.msg-ai code   { background: oklch(var(--b2)); border-radius: 4px; padding: 1px 4px; font-size: .85em; }
.msg-ai h3,
.msg-ai h4     { font-weight: 700; margin: .6rem 0 .3rem; }
.msg-ai p      { margin-bottom: .5rem; }
.msg-ai p:last-child { margin-bottom: 0; }

/* ========== Scrollbar ========== */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-thumb { background: oklch(var(--b3)); border-radius: 99px; }

/* ========== Empty state ========== */
.empty-icon-ring {
    width: 80px; height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(99,102,241,.12), rgba(139,92,246,.08));
    border: 2px solid oklch(var(--p)/.2);
    display: flex; align-items: center; justify-content: center;
    animation: pulse 3s ease-in-out infinite;
}
@keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 oklch(var(--p)/.15); }
    50%      { box-shadow: 0 0 0 12px oklch(var(--p)/.0); }
}
</style>
</head>
<body class="overflow-hidden">

<!-- Dark mode init -->
<script>
(function(){
    const t = localStorage.getItem('reham-theme') || 'light';
    document.documentElement.setAttribute('data-theme', t);
})();
</script>

<div class="chat-layout">

    <!-- ===================== SIDEBAR ===================== -->
    <aside class="sidebar sidebar-bg">
        <!-- Logo + back -->
        <div class="p-4 border-b border-base-300/60 flex items-center justify-between">
            <a href="dashboard.php" class="flex items-center gap-2 group">
                <div class="p-1.5 bg-primary text-primary-content rounded-lg group-hover:rotate-12 transition-transform duration-300">
                    <i class="fa-solid fa-rocket text-xs"></i>
                </div>
                <span class="font-black text-base bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">ريهام</span>
            </a>
            <a href="dashboard.php" class="btn btn-ghost btn-xs btn-circle tooltip tooltip-bottom" data-tip="الرئيسية">
                <i class="fa-solid fa-house text-xs"></i>
            </a>
        </div>

        <!-- Project context card -->
        <?php if (!empty($project['title'])): ?>
        <div class="p-4 border-b border-base-300/60">
            <p class="text-xs font-bold text-base-content/50 uppercase tracking-wider mb-2">📁 مشروعك الحالي</p>
            <div class="proj-card bg-primary/5 border border-primary/15 rounded-xl p-3">
                <p class="font-bold text-sm text-base-content mb-1 truncate"><?= htmlspecialchars($project['title'], ENT_QUOTES) ?></p>
                <?php if (!empty($project['sector'])): ?>
                <span class="badge badge-primary badge-sm"><?= htmlspecialchars($project['sector'], ENT_QUOTES) ?></span>
                <?php endif; ?>
                <?php if (!empty($project['summary'])): ?>
                <p class="text-xs text-base-content/50 mt-2 line-clamp-2"><?= htmlspecialchars(mb_substr($project['summary'],0,100), ENT_QUOTES) ?>...</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick actions -->
        <div class="p-4 flex-1">
            <p class="text-xs font-bold text-base-content/50 uppercase tracking-wider mb-3">⚡ أسئلة سريعة</p>
            <div class="space-y-2">
                <?php
                $quickPrompts = [
                    ['icon'=>'fa-magnifying-glass-chart', 'label'=>'حلّل فكرتي بعمق',         'prompt'=>'حلل فكرة مشروعي وأعطني نقاط القوة والضعف والفرص والتهديدات (SWOT).'],
                    ['icon'=>'fa-file-lines',             'label'=>'ولّد خطة عمل',             'prompt'=>'ولّد لي خطة عمل مبدئية شاملة ومنظمة لمشروعي مع الأقسام الرئيسية.'],
                    ['icon'=>'fa-users',                  'label'=>'من هو جمهوري؟',            'prompt'=>'ساعدني في تحديد الجمهور المستهدف الدقيق لمشروعي وكيف أصل إليه.'],
                    ['icon'=>'fa-money-bill-trend-up',    'label'=>'نماذج الإيرادات',          'prompt'=>'اقترح لي نماذج إيرادات مناسبة لمشروعي مع مميزات وعيوب كل نموذج.'],
                    ['icon'=>'fa-bullseye',               'label'=>'استراتيجية التسويق',       'prompt'=>'اقترح استراتيجية تسويقية فعّالة ومنخفضة التكلفة لإطلاق مشروعي.'],
                    ['icon'=>'fa-chart-line',             'label'=>'توقعات مالية سنوية',       'prompt'=>'ساعدني في بناء توقعات مالية مبسطة للسنة الأولى من مشروعي.'],
                ];
                foreach ($quickPrompts as $qp): ?>
                <button onclick="sendQuickPrompt(<?= json_encode($qp['prompt']) ?>)"
                    class="w-full flex items-center gap-2.5 p-2.5 rounded-xl bg-base-200/60 hover:bg-base-200 border border-transparent hover:border-base-300 transition-all text-right group">
                    <div class="p-1.5 bg-primary/10 text-primary rounded-lg shrink-0 group-hover:bg-primary group-hover:text-primary-content transition-colors">
                        <i class="fa-solid <?= $qp['icon'] ?> text-xs"></i>
                    </div>
                    <span class="text-xs font-semibold"><?= $qp['label'] ?></span>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Dark mode toggle + nav links -->
        <div class="p-4 border-t border-base-300/60 space-y-2">
            <button onclick="toggleDark()" class="w-full btn btn-ghost btn-sm rounded-xl gap-2 justify-start">
                <i class="fa-solid fa-moon text-xs"></i>
                <span class="text-xs" id="darkLabel">الوضع الليلي</span>
            </button>
            <a href="opportunities.php" class="w-full btn btn-ghost btn-sm rounded-xl gap-2 justify-start">
                <i class="fa-solid fa-money-bill-wave text-xs text-success"></i>
                <span class="text-xs">الفرص والمنح</span>
            </a>
            <a href="mentors.php" class="w-full btn btn-ghost btn-sm rounded-xl gap-2 justify-start">
                <i class="fa-solid fa-user-tie text-xs text-info"></i>
                <span class="text-xs">المستشارون</span>
            </a>
        </div>
    </aside>

    <!-- ===================== MAIN CHAT ===================== -->
    <main class="flex flex-col overflow-hidden">

        <!-- Top Bar -->
        <div class="navbar bg-base-100/80 backdrop-blur-md border-b border-base-300/60 px-4 py-2 shrink-0">
            <div class="navbar-start gap-2">
                <!-- Mobile back -->
                <a href="dashboard.php" class="btn btn-ghost btn-circle btn-sm lg:hidden">
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
                <div class="ai-avatar shrink-0">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div>
                    <p class="font-bold text-sm leading-tight">مساعد ريهام الذكي</p>
                    <p class="text-xs text-success flex items-center gap-1">
                        <span class="w-1.5 h-1.5 bg-success rounded-full inline-block animate-pulse"></span>
                        متاح الآن · Gemini AI
                    </p>
                </div>
            </div>
            <div class="navbar-end gap-2">
                <button onclick="clearChat()" class="btn btn-ghost btn-sm rounded-xl gap-1.5 text-xs tooltip tooltip-bottom" data-tip="مسح المحادثة">
                    <i class="fa-solid fa-trash-can text-xs opacity-60"></i>
                    <span class="hidden sm:inline">مسح</span>
                </button>
                <button onclick="toggleDark()" class="btn btn-ghost btn-circle btn-sm tooltip tooltip-bottom" data-tip="الوضع الليلي">
                    <i class="fa-solid fa-moon text-xs" id="moonIcon"></i>
                </button>
            </div>
        </div>

        <!-- Messages area -->
        <div class="chat-area chat-area flex-1 p-4 sm:p-6 space-y-4" id="chatArea">

            <!-- Welcome / Empty state -->
            <div id="emptyState" class="flex flex-col items-center justify-center h-full gap-6 text-center py-10">
                <div class="empty-icon-ring">
                    <i class="fa-solid fa-robot text-3xl text-primary"></i>
                </div>
                <div>
                    <h2 class="text-xl font-black mb-1">مساعد ريهام الذكي</h2>
                    <p class="text-base-content/60 text-sm max-w-xs">
                        مدعوم بـ Gemini AI، خبير في ريادة الأعمال العربية.
                        اسألني أي شيء عن مشروعك!
                    </p>
                </div>

                <!-- Starter prompts -->
                <div class="flex flex-wrap gap-2 justify-center max-w-lg">
                    <?php
                    $starters = [
                        '💡 حلّل فكرة مشروعي', '📊 ما نقاط القوة والضعف؟',
                        '💰 كيف أحقق إيرادات؟', '🎯 من هو جمهوري المستهدف؟',
                        '🚀 كيف أبدأ بأقل ميزانية؟', '📝 اكتب لي ملخصاً تنفيذياً',
                    ];
                    foreach ($starters as $s): ?>
                    <button onclick="sendQuickPrompt(<?= json_encode($s) ?>)"
                        class="prompt-chip badge badge-outline py-2.5 px-4 h-auto text-sm hover:badge-primary hover:border-primary cursor-pointer">
                        <?= htmlspecialchars($s, ENT_QUOTES) ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Input area -->
        <div class="input-area px-4 py-3 shrink-0">
            <!-- Prompt chips on mobile -->
            <div class="flex gap-2 overflow-x-auto pb-2 mb-2 lg:hidden">
                <button onclick="sendQuickPrompt('حلل فكرة مشروعي')"    class="prompt-chip badge badge-outline badge-sm whitespace-nowrap cursor-pointer">تحليل SWOT</button>
                <button onclick="sendQuickPrompt('ولّد خطة عمل لمشروعي')" class="prompt-chip badge badge-outline badge-sm whitespace-nowrap cursor-pointer">خطة عمل</button>
                <button onclick="sendQuickPrompt('اقترح استراتيجية تسويق')" class="prompt-chip badge badge-outline badge-sm whitespace-nowrap cursor-pointer">تسويق</button>
            </div>

            <div class="flex items-end gap-3 bg-base-200/60 border border-base-300 rounded-2xl p-2 pl-3 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-all">
                <textarea id="chatInput" rows="1"
                    placeholder="اكتب سؤالك هنا... مثال: كيف أبدأ مشروعي بأقل ميزانية؟"
                    class="flex-1 bg-transparent text-sm resize-none border-none outline-none p-1 max-h-32 leading-relaxed"
                    onkeydown="handleKey(event)"
                    oninput="autoResize(this)"></textarea>

                <button id="sendBtn" onclick="sendMessage()"
                    class="btn btn-primary btn-circle btn-sm shrink-0 shadow-md shadow-primary/25 hover:shadow-primary/40 transition-shadow"
                    aria-label="إرسال">
                    <i class="fa-solid fa-paper-plane text-sm" id="sendIcon"></i>
                </button>
            </div>

            <p class="text-center text-xs text-base-content/30 mt-2">
                مساعد ذكاء اصطناعي · قد تكون الردود غير دقيقة أحياناً
            </p>
        </div>
    </main>
</div>

<script>
// =====================================================================
//  AI Chat JS
// =====================================================================
const chatArea   = document.getElementById('chatArea');
const chatInput  = document.getElementById('chatInput');
const emptyState = document.getElementById('emptyState');
const sendBtn    = document.getElementById('sendBtn');

// Context from PHP
const aiContext = {
    project_name: <?= json_encode($project['title']   ?? '') ?>,
    sector:       <?= json_encode($project['sector']  ?? '') ?>,
    problem:      <?= json_encode($project['summary'] ?? '') ?>
};

let history = [];
let isLoading = false;

// ---- Send message on Enter (Shift+Enter for newline) ----
function handleKey(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
}

// ---- Auto-resize textarea ----
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 130) + 'px';
}

// ---- Send quick prompt ----
function sendQuickPrompt(text) {
    chatInput.value = text;
    autoResize(chatInput);
    sendMessage();
}

// ---- Main send function ----
async function sendMessage() {
    const msg = chatInput.value.trim();
    if (!msg || isLoading) return;

    // Hide empty state on first message
    if (emptyState) emptyState.style.display = 'none';

    // Show user message
    appendMessage('user', msg);

    // Clear input
    chatInput.value = '';
    chatInput.style.height = 'auto';

    // Add to history
    history.push({ role: 'user', parts: [{ text: msg }] });

    // Show typing indicator
    const typingEl = showTyping();
    setLoading(true);

    try {
        const res = await fetch('api/ai.php', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ message: msg, history: history.slice(0, -1), context: aiContext })
        });

        const data = await res.json();
        typingEl.remove();

        if (data.error) {
            appendMessage('ai', '⚠️ **خطأ:** ' + data.error + '\n\nتحقق من مفتاح Gemini API في ملف `config.php`.');
        } else {
            const aiText = data.response || 'لم أتمكن من توليد رد.';
            appendMessage('ai', aiText);
            history.push({ role: 'model', parts: [{ text: aiText }] });
        }
    } catch (err) {
        typingEl.remove();
        appendMessage('ai', '⚠️ تعذّر الاتصال بالخادم. تأكد من تشغيل XAMPP وصحة مفتاح API.');
    }

    setLoading(false);
    scrollDown();
}

// ---- Append message bubble ----
function appendMessage(role, text) {
    const wrapper = document.createElement('div');
    wrapper.className = `flex items-end gap-2 ${role === 'user' ? 'justify-start' : 'justify-end'}`;

    if (role === 'ai') {
        wrapper.innerHTML = `
            <div class="ai-avatar shrink-0 self-end"  >
                <i class="fa-solid fa-robot text-sm"></i>
            </div>
            <div class="msg-ai p-4 text-sm shadow-sm">${renderMarkdown(text)}</div>
        `;
    } else {
        wrapper.innerHTML = `
            <div class="msg-user p-3 px-4 text-sm shadow-sm">${escHtml(text)}</div>
        `;
    }

    chatArea.appendChild(wrapper);
    scrollDown();
}

// ---- Typing indicator ----
function showTyping() {
    const wrapper = document.createElement('div');
    wrapper.className = 'flex items-end gap-2 justify-end';
    wrapper.id = 'typingIndicator';
    wrapper.innerHTML = `
        <div class="ai-avatar shrink-0 self-end"><i class="fa-solid fa-robot text-sm"></i></div>
        <div class="msg-ai p-4 flex items-center gap-1.5">
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        </div>
    `;
    chatArea.appendChild(wrapper);
    scrollDown();
    return wrapper;
}

// ---- Loading state ----
function setLoading(state) {
    isLoading = state;
    sendBtn.disabled = state;
    const icon = document.getElementById('sendIcon');
    icon.className = state ? 'fa-solid fa-circle-notch fa-spin text-sm' : 'fa-solid fa-paper-plane text-sm';
}

// ---- Scroll to bottom ----
function scrollDown() {
    setTimeout(() => chatArea.scrollTop = chatArea.scrollHeight, 50);
}

// ---- Clear chat ----
function clearChat() {
    history = [];
    const msgs = chatArea.querySelectorAll('div:not(#emptyState)');
    msgs.forEach(m => m.remove());
    if (emptyState) emptyState.style.display = 'flex';
}

// ---- Simple Markdown renderer ----
function renderMarkdown(text) {
    return text
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
        .replace(/\*\*(.+?)\*\*/g,     '<strong>$1</strong>')
        .replace(/\*(.+?)\*/g,          '<em>$1</em>')
        .replace(/`(.+?)`/g,            '<code>$1</code>')
        .replace(/^### (.+)$/gm,        '<h4 class="font-bold mt-3">$1</h4>')
        .replace(/^## (.+)$/gm,         '<h3 class="font-bold text-base mt-3">$1</h3>')
        .replace(/^\* (.+)$/gm,         '<li>$1</li>')
        .replace(/^(\d+)\. (.+)$/gm,   '<li>$2</li>')
        .replace(/(<li>.*<\/li>(\n|$))+/g, m => `<ul class="list-disc mr-4">${m}</ul>`)
        .replace(/\n\n/g, '</p><p class="mt-2">')
        .replace(/\n/g, '<br>')
        .replace(/^(.)/,                '<p>$1').replace(/(.)$/, '$1</p>');
}

function escHtml(text) {
    return text.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>');
}

// ---- Dark mode toggle ----
function toggleDark() {
    const html  = document.documentElement;
    const curr  = html.getAttribute('data-theme');
    const next  = curr === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('reham-theme', next);
    document.getElementById('moonIcon').className = next === 'dark'
        ? 'fa-solid fa-sun text-xs' : 'fa-solid fa-moon text-xs';
    const lbl = document.getElementById('darkLabel');
    if (lbl) lbl.textContent = next === 'dark' ? 'الوضع النهاري' : 'الوضع الليلي';
}

// Apply dark icon on load
(function(){
    const t = localStorage.getItem('reham-theme');
    const icon = document.getElementById('moonIcon');
    if (t === 'dark' && icon) icon.className = 'fa-solid fa-sun text-xs';
    const lbl = document.getElementById('darkLabel');
    if (lbl && t === 'dark') lbl.textContent = 'الوضع النهاري';
})();
</script>
</body>
</html>
