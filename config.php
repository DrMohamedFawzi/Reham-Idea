<?php
// ============================================================
//  config.php — الإعدادات المركزية لمنصة ريهام v2.0
// ============================================================
// ⚠️  ضع مفتاح Gemini API الخاص بك في السطر أدناه
// احصل عليه من: https://aistudio.google.com/app/apikey
define('GEMINI_API_KEY', 'AIzaSyA47kgqKq_VSJy5hTomdg0qxMAmpwp4iDw');

// النماذج المتاحة (رتّب حسب الأولوية — يُستخدم الأول تلقائياً):
//   gemini-2.5-flash       → مجاني | سريع وممتاز (موصى به لـ 2.5)
//   gemini-2.0-flash       → مجاني | سريع جداً
//   gemini-2.5-pro         → مجاني | أعمق وأدق
define('GEMINI_MODEL',    'gemini-2.5-flash');
// نستخدم v1beta لأنها النسخة المعتمدة لتشغيل نماذج gemini-2.5 و gemini-2.0
define('GEMINI_ENDPOINT', 'https://generativelanguage.googleapis.com/v1beta/models/'
                         . GEMINI_MODEL . ':generateContent');

define('PLATFORM_NAME',    'ريهام');
define('PLATFORM_VERSION', '2.0');
