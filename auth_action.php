<?php
// auth_action.php - المعالج الخلفي الحقيقي لإدارة الحسابات والجلسات في منصة ريهام
session_start();
require_once 'db.php'; // استدعاء ملف الاتصال الآمن بـ MySQL

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = trim($_POST['action']);

    // =========================================================================
    // 1. مسار إنشاء حساب جديد (Registration System)
    // =========================================================================
    if ($action === 'register') {
        $full_name    = trim($_POST['full_name'] ?? '');
        $email        = trim($_POST['email'] ?? '');
        $password     = $_POST['password'] ?? '';
        $account_type = $_POST['account_type'] ?? 'entrepreneur';

        // التحقق من تعبئة الحقول الأساسية
        if (empty($full_name) || empty($email) || empty($password)) {
            $_SESSION['flash'] = "يرجى ملء جميع الحقول المطلوبة لإنشاء الحساب.";
            $_SESSION['flash_type'] = "error";
            header("Location: auth.php?tab=register");
            exit();
        }

        try {
            // التحقق من عدم تكرار البريد الإلكتروني مسبقاً
            $stmt = $pdo->prepare("SELECT `id` FROM `users` WHERE `email` = :email");
            $stmt->execute([':email' => $email]);
            
            if ($stmt->fetch()) {
                $_SESSION['flash'] = "هذا البريد الإلكتروني مسجل بالفعل في المنصة، يرجى تسجيل الدخول.";
                $_SESSION['flash_type'] = "warning";
                header("Location: auth.php?tab=login");
                exit();
            }

            // تشفير كلمة المرور بأعلى معايير الأمان لحماية الحسابات
            $hashed_password = password_hash($password, PASSWORD_ARGON2ID);

            // إدخال الحساب الجديد في قاعدة البيانات
            $sql = "INSERT INTO `users` (`name`, `email`, `password`) VALUES (:name, :email, :password)";
            $insert_stmt = $pdo->prepare($sql);
            $insert_stmt->execute([
                ':name'     => $full_name,
                ':email'    => $email,
                ':password' => $hashed_password
            ]);

            // الحصول على الـ ID للحساب الجديد وتثبيت الجلسة فوراً لراحة رائد الأعمال
            $new_user_id = $pdo->lastInsertId();
            $_SESSION['user_id']   = $new_user_id;
            $_SESSION['user_name'] = $full_name;
            // المستخدم الجديد لم يكمل الـ onboarding بعد
            $_SESSION['onboarding_complete'] = false;

            $_SESSION['flash'] = "أهلاً بك يا $full_name! تم إنشاء حسابك بنجاح. لنبدأ بإعداد مشروعك!";
            $_SESSION['flash_type'] = "success";

            // توجيه المستخدم الجديد مباشرة للـ onboarding
            header("Location: onboarding.php");
            exit();

        } catch (\PDOException $e) {
            $_SESSION['flash'] = "حدث خطأ غير متوقع أثناء معالجة البيانات، يرجى المحاولة لاحقاً.";
            $_SESSION['flash_type'] = "error";
            header("Location: auth.php?tab=register");
            exit();
        }
    }

    // =========================================================================
    // 2. مسار تسجيل الدخول للحسابات القائمة (Login System)
    // =========================================================================
    if ($action === 'login') {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['flash'] = "يرجى إدخال البريد الإلكتروني وكلمة المرور.";
            $_SESSION['flash_type'] = "error";
            header("Location: auth.php?tab=login");
            exit();
        }

        try {
            // البحث عن المستخدم عبر بريده الإلكتروني
            $stmt = $pdo->prepare("SELECT * FROM `users` WHERE `email` = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            // فحص وجود الحساب ومطابقة كلمة المرور المشفرة
            if ($user && password_verify($password, $user['password'])) {
                
            // تثبيت بيانات الجلسة الحية
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // فحص هل أكمل onboarding مسبقاً (من جلسة سابقة أو DB)
                $checkOnboarding = false;
                try {
                    $stmtP = $pdo->prepare("SELECT id FROM projects WHERE user_id = :uid LIMIT 1");
                    $stmtP->execute([':uid' => $user['id']]);
                    $checkOnboarding = (bool)$stmtP->fetch();
                } catch (\Exception $ex) { $checkOnboarding = false; }

                $_SESSION['onboarding_complete'] = $checkOnboarding;

                $_SESSION['flash'] = "مرحباً بعودتك، تم تسجيل دخولك بنجاح.";
                $_SESSION['flash_type'] = "success";

                // إذا لم يكمل onboarding بعد → ارسله إليه
                if (!$checkOnboarding) {
                    header("Location: onboarding.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();
            } else {
                // رسالة عامة للأمان لمنع المخترقين من تخمين البيانات
                $_SESSION['flash'] = "البيانات المدخلة غير متطابقة مع سجلاتنا، يرجى التحقق وإعادة المحاولة.";
                $_SESSION['flash_type'] = "error";
                header("Location: auth.php?tab=login");
                exit();
            }

        } catch (\PDOException $e) {
          // السطر الجديد للاختبار ومعرفة العطل:
$_SESSION['flash'] = "خطأ الداتابيز الحقيقي: " . $e->getMessage();;
            $_SESSION['flash_type'] = "error";
            header("Location: auth.php?tab=login");
            exit();
        }
    }
} else {
    // إعادة توجيه حمائية حازمة في حال محاولة الوصول المباشر للملف
    header("Location: auth.php");
    exit();
}
