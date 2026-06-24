<?php
// ============================================================
//  api/ai.php — بروكسي ذكي لـ Gemini API
//  يستقبل POST بـ JSON ويعيد رد الذكاء الاصطناعي
// ============================================================
session_start();
require_once dirname(__DIR__) . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input   = json_decode(file_get_contents('php://input'), true);
$message = trim($input['message'] ?? '');
$history = $input['history']  ?? [];
$context = $input['context']  ?? [];

if (empty($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'الرسالة مطلوبة']);
    exit;
}

// ---- بناء System Prompt مخصص لمنصة ريهام ----
$systemPrompt  = "أنت مساعد ريهام الذكي — خبير في الريادة وبناء الأعمال في العالم العربي. ";
$systemPrompt .= "مهمتك مساعدة رائد الأعمال في تطوير فكرته وتحويلها إلى مشروع ناجح. ";
$systemPrompt .= "أسلوبك: احترافي، مشجع، موجز، وعملي. استخدم الإيموجي باعتدال. أجب دائماً بالعربية. ";
$systemPrompt .= "إذا طُلب منك توليد خطة عمل أو تحليل SWOT فأعطِ إجابة منظمة ومفصلة. ";

if (!empty($context)) {
    $systemPrompt .= "\n\n📋 معلومات مشروع المستخدم الحالية:\n";
    if (!empty($context['project_name'])) $systemPrompt .= "• اسم المشروع: {$context['project_name']}\n";
    if (!empty($context['sector']))       $systemPrompt .= "• القطاع: {$context['sector']}\n";
    if (!empty($context['problem']))      $systemPrompt .= "• المشكلة التي يحلها: {$context['problem']}\n";
    if (!empty($context['summary']))      $systemPrompt .= "• ملخص المشروع: {$context['summary']}\n";
}

// ---- بناء محادثة Gemini بالتنسيق المطلوب ----
$contents = [];

// رسالة init للسياق
$contents[] = [
    'role'  => 'user',
    'parts' => [['text' => $systemPrompt . "\n\nالرجاء تقديم نفسك بإيجاز."]]
];
$contents[] = [
    'role'  => 'model',
    'parts' => [['text' => "مرحباً! 👋 أنا مساعد ريهام الذكي، هنا لمساعدتك في بناء مشروعك خطوة بخطوة. كيف يمكنني مساعدتك اليوم؟ 🚀"]]
];

// إضافة تاريخ المحادثة
foreach ($history as $h) {
    if (!empty($h['role']) && !empty($h['parts'])) {
        $contents[] = $h;
    }
}

// إضافة الرسالة الحالية
$contents[] = [
    'role'  => 'user',
    'parts' => [['text' => $message]]
];

$payload = [
    'contents'         => $contents,
    'generationConfig' => [
        'temperature'     => 0.75,
        'maxOutputTokens' => 1024,
        'topP'            => 0.9,
    ]
];

// ---- قائمة النماذج البديلة (تجريب تلقائي عند نفاد الحصة) ----
$fallbackModels = [
    GEMINI_MODEL,              // الأساسي: gemini-2.5-flash
    'gemini-2.0-flash',        // البديل الأول
    'gemini-2.5-pro',          // البديل الثاني
    'gemini-3.5-flash',        // البديل الثالث
];

// جميع النماذج الجديدة تعتمد v1beta
$apiVersions = [
    'gemini-2.5-flash' => 'v1beta',
    'gemini-2.0-flash' => 'v1beta',
    'gemini-2.5-pro'   => 'v1beta',
    'gemini-3.5-flash' => 'v1beta',
];

$response  = null;
$httpCode  = 0;
$curlErr   = '';
$usedModel = GEMINI_MODEL;

foreach ($fallbackModels as $modelName) {
    $apiVer   = $apiVersions[$modelName] ?? 'v1beta';
    $endpoint = 'https://generativelanguage.googleapis.com/' . $apiVer . '/models/'
              . $modelName . ':generateContent';
    $url = $endpoint . '?key=' . GEMINI_API_KEY;

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    // إذا نجح الطلب → توقف
    if ($httpCode === 200 && !$curlErr) {
        $usedModel = $modelName;
        break;
    }

    // إذا كان الخطأ بسبب نفاد الحصة (429) أو النموذج غير موجود (404) → جرّب التالي
    $errData = json_decode($response, true);
    $errCode = $errData['error']['code'] ?? 0;
    if (!in_array($errCode, [429, 404]) && !in_array($httpCode, [429, 404])) break;
}

if ($curlErr) {
    http_response_code(500);
    echo json_encode(['error' => 'خطأ في الاتصال: ' . $curlErr]);
    exit;
}

if ($httpCode !== 200) {
    $errData = json_decode($response, true);
    $rawMsg  = $errData['error']['message'] ?? '';

    // رسالة ودية للمستخدم بدلاً من الخطأ التقني
    if ($httpCode === 429 || str_contains($rawMsg, 'quota')) {
        $errMsg = '⏳ تجاوزت الحصة المجانية لـ Gemini AI مؤقتاً. انتظر دقيقة واحدة ثم أعد المحاولة، أو قم بتفعيل الفاتورة من Google AI Studio.';
    } elseif ($httpCode === 400) {
        $errMsg = '❌ طلب غير صالح — تحقق من مفتاح API في config.php.';
    } elseif ($httpCode === 403) {
        $errMsg = '🔑 مفتاح API غير صالح أو لا يملك صلاحية استخدام هذا النموذج.';
    } else {
        $errMsg = '⚠️ خطأ من خدمة الذكاء الاصطناعي (كود ' . $httpCode . '): ' . ($rawMsg ?: 'خطأ غير معروف');
    }

    http_response_code(200); // نعيد 200 ليعرض الخطأ داخل الـ chat بدلاً من crash
    echo json_encode(['error' => $errMsg, 'code' => $httpCode]);
    exit;
}

$data = json_decode($response, true);
$text = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'عذراً، لم أتمكن من توليد رد. حاول مرة أخرى.';

echo json_encode(['response' => $text, 'success' => true, 'model' => $usedModel]);
