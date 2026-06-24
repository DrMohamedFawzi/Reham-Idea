<?php
// project_info_action.php - معالج حفظ بيانات الفكرة في قاعدة البيانات
session_start();
require_once 'db.php'; // استدعاء ملف الاتصال بقاعدة البيانات

// حماية الملف: تأكد من أن المستخدم مسجل دخوله
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash'] = "يرجى تسجيل الدخول أولاً لحفظ بيانات مشروعك.";
    $_SESSION['flash_type'] = "error";
    header("Location: auth.php?tab=login");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id  = $_SESSION['user_id'];
    $title    = trim($_POST['title'] ?? '');
    $sector   = trim($_POST['sector'] ?? '');
    $summary  = trim($_POST['summary'] ?? '');
    $problem  = trim($_POST['problem'] ?? '');
    $solution = trim($_POST['solution'] ?? '');

    // التحقق من الحقول الأساسية
    if (empty($title) || empty($sector) || empty($summary)) {
        $_SESSION['flash'] = "يرجى كتابة اسم المشروع، قطاع العمل، وملخص الفكرة على الأقل.";
        $_SESSION['flash_type'] = "warning";
        header("Location: project-info.php");
        exit();
    }

    try {
        // فحص ما إذا كان المستخدم يملك مشروعاً مسجلاً مسبقاً لتحديثه، أو إنشاء مشروع جديد
        $stmt = $pdo->prepare("SELECT `id` FROM `projects` WHERE `user_id` = :user_id");
        $stmt->execute([':user_id' => $user_id]);
        $project = $stmt->fetch();

        if ($project) {
            // تحديث المشروع القائم
            $sql = "UPDATE `projects` 
                    SET `title` = :title, `sector` = :sector, `summary` = :summary, `problem` = :problem, `solution` = :solution 
                    WHERE `user_id` = :user_id";
        } else {
            // إدخال مشروع جديد لأول مرة
            $sql = "INSERT INTO `projects` (`user_id`, `title`, `sector`, `summary`, `problem`, `solution`) 
                    VALUES (:user_id, :title, :sector, :summary, :problem, :solution)";
        }

        $action_stmt = $pdo->prepare($sql);
        $action_stmt->execute([
            ':user_id'  => $user_id,
            ':title'    => $title,
            ':sector'   => $sector,
            ':summary'  => $summary,
            ':problem'  => $problem,
            ':solution' => $solution
        ]);

        $_SESSION['flash'] = "تم حفظ وتثبيت بيانات فكرة مشروعك بنجاح في قاعدة البيانات الحية!";
        $_SESSION['flash_type'] = "success";

    } catch (\PDOException $e) {
        $_SESSION['flash'] = "حدث خطأ أثناء الاتصال بقاعدة البيانات وحفظ الفكرة: " . $e->getMessage();
        $_SESSION['flash_type'] = "error";
    }

    header("Location: project-info.php");
    exit();
} else {
    header("Location: project-info.php");
    exit();
}
