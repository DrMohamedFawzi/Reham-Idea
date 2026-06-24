<?php
// test-gemini.php — صفحة تشخيص سريعة لـ Gemini API
require_once 'config.php';

$apiKey = GEMINI_API_KEY;

// ---- 1. جلب قائمة النماذج المتاحة ----
$listUrl = "https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}";
$ch = curl_init($listUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_SSL_VERIFYPEER => false,
]);
$listResponse = curl_exec($ch);
$listCode     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$models    = [];
$listError = null;
if ($listCode === 200) {
    $data   = json_decode($listResponse, true);
    $models = array_filter($data['models'] ?? [], fn($m) =>
        str_contains($m['supportedGenerationMethods'][0] ?? '', 'generateContent')
    );
} else {
    $listError = json_decode($listResponse, true)['error']['message'] ?? 'خطأ غير معروف';
}

// ---- 2. اختبار أول نموذج متاح ----
$testResult = null;
$testModel  = null;
if (!empty($models)) {
    $first     = array_values($models)[0];
    $testModel = $first['name']; // مثال: models/gemini-pro
    $testUrl   = "https://generativelanguage.googleapis.com/v1beta/{$testModel}:generateContent?key={$apiKey}";
    $testBody  = json_encode([
        'contents' => [['role' => 'user', 'parts' => [['text' => 'قل مرحبا بكلمة واحدة']]]]
    ]);
    $ch2 = curl_init($testUrl);
    curl_setopt_array($ch2, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $testBody,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $testResponse = curl_exec($ch2);
    $testCode     = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
    curl_close($ch2);
    $testData   = json_decode($testResponse, true);
    $testResult = [
        'code'    => $testCode,
        'text'    => $testData['candidates'][0]['content']['parts'][0]['text'] ?? null,
        'error'   => $testData['error']['message'] ?? null,
    ];
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>تشخيص Gemini API — ريهام</title>
<link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
<style>body{font-family:'Tajawal',sans-serif;}</style>
</head>
<body class="min-h-screen bg-base-200 p-6">
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center gap-3">
        <div class="p-2 bg-primary text-primary-content rounded-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg>
        </div>
        <h1 class="text-2xl font-black">تشخيص Gemini API</h1>
    </div>

    <!-- المفتاح الحالي -->
    <div class="card bg-base-100 shadow rounded-2xl p-5">
        <h2 class="font-bold mb-3 flex items-center gap-2">
            🔑 المفتاح الحالي
        </h2>
        <code class="bg-base-200 px-3 py-1.5 rounded-lg text-sm block break-all">
            <?= htmlspecialchars(GEMINI_API_KEY) ?>
        </code>
    </div>

    <!-- نتيجة ListModels -->
    <div class="card bg-base-100 shadow rounded-2xl p-5">
        <h2 class="font-bold mb-3 flex items-center gap-2">
            📋 النماذج المتاحة لهذا المفتاح
            <span class="badge badge-sm <?= $listCode === 200 ? 'badge-success' : 'badge-error' ?>">
                HTTP <?= $listCode ?>
            </span>
        </h2>

        <?php if ($listError): ?>
            <div class="alert alert-error rounded-xl text-sm">
                <span>❌ <?= htmlspecialchars($listError) ?></span>
            </div>
            <div class="mt-4 alert alert-warning rounded-xl text-sm">
                <div>
                    <p class="font-bold">⚠️ السبب الأكثر شيوعاً:</p>
                    <p>الـ "Generative Language API" غير مفعّل في مشروع Google Cloud الخاص بهذا المفتاح.</p>
                    <a href="https://console.cloud.google.com/apis/library/generativelanguage.googleapis.com" target="_blank" class="btn btn-sm btn-warning mt-2">تفعيل API من هنا</a>
                </div>
            </div>
        <?php elseif (empty($models)): ?>
            <div class="alert alert-warning rounded-xl text-sm">لا توجد نماذج تدعم generateContent</div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="table table-zebra text-sm">
                    <thead><tr><th>اسم النموذج</th><th>الإصدار</th><th>الطرق المدعومة</th></tr></thead>
                    <tbody>
                    <?php foreach ($models as $m): ?>
                        <tr>
                            <td class="font-mono font-bold text-primary"><?= htmlspecialchars($m['name']) ?></td>
                            <td><?= htmlspecialchars($m['version'] ?? '-') ?></td>
                            <td>
                                <?php foreach (($m['supportedGenerationMethods'] ?? []) as $method): ?>
                                    <span class="badge badge-sm badge-outline"><?= $method ?></span>
                                <?php endforeach; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- نتيجة الاختبار -->
    <?php if ($testResult): ?>
    <div class="card bg-base-100 shadow rounded-2xl p-5">
        <h2 class="font-bold mb-3 flex items-center gap-2">
            🧪 اختبار النموذج: <code class="text-primary text-sm"><?= htmlspecialchars($testModel) ?></code>
            <span class="badge badge-sm <?= $testResult['code'] === 200 ? 'badge-success' : 'badge-error' ?>">
                HTTP <?= $testResult['code'] ?>
            </span>
        </h2>
        <?php if ($testResult['text']): ?>
            <div class="alert alert-success rounded-xl">
                <span>✅ الرد: <strong><?= htmlspecialchars($testResult['text']) ?></strong></span>
            </div>
            <div class="mt-3 alert alert-info rounded-xl text-sm">
                📌 استخدم هذا الاسم في config.php:
                <code class="font-bold mr-2"><?= htmlspecialchars(str_replace('models/', '', $testModel)) ?></code>
            </div>
        <?php else: ?>
            <div class="alert alert-error rounded-xl text-sm">
                ❌ <?= htmlspecialchars($testResult['error'] ?? 'خطأ غير معروف') ?>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="flex gap-3">
        <a href="ai-chat.php" class="btn btn-primary rounded-xl">← الذهاب للمساعد الذكي</a>
        <a href="javascript:location.reload()" class="btn btn-ghost rounded-xl">🔄 إعادة الفحص</a>
    </div>

</div>
</body>
</html>
