<?php
session_start();
require_once 'db.php'; // استدعاء ملف الاتصال

// التحقق من أن الطلب تم إرساله عبر بروتوكول POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // معرف المستخدم الافتراضي (لحين تفعيل نظام تسجيل الدخول الكامل، نعتبره 1 تجريبياً)
    $user_id = $_SESSION['user_id'] ?? 1; 
    
    // إعداد مصفوفة للمستندات المتوقعة من الفورم
    $expected_docs = [
        'id_card'   => 'الهوية الشخصية / جواز السفر',
        'team_cv'   => 'السيرة الذاتية لخبراء وفريق العمل',
        'ownership' => 'مستند إثبات ملكية الفكرة / براءة الفكرة'
    ];
    
    // مجلد رفع الملفات (تأكد من إنشائه في مجلد مشروعك ومنحه صلاحيات الكتابة)
    $upload_dir = 'uploads/verification/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $uploaded_count = 0;
    
    foreach ($expected_docs as $key => $doc_name) {
        // التحقق من وجود ملف مرفوع وبدون أخطاء
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
            
            $file_tmp_path = $_FILES[$key]['tmp_name'];
            $file_name     = $_FILES[$key]['name'];
            $file_ext      = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // 1. فحص الامتدادات المسموحة للأمان
            $allowed_extensions = ['pdf', 'png', 'jpg', 'jpeg'];
            if (!in_array($file_ext, $allowed_extensions)) {
                $_SESSION['flash'] = "امتداد الملف المرفوع لـ ($doc_name) غير مسموح به. يرجى رفع ملفات PDF أو صور فقط.";
                header("Location: verification.php");
                exit();
            }
            
            // 2. توليد اسم عشوائي فريد للملف لتجنب ثغرات التسمية وتداخل الملفات
            $new_file_name = $key . '_' . $user_id . '_' . bin2hex(random_bytes(8)) . '.' . $file_ext;
            $dest_path     = $upload_dir . $new_file_name;
            
            // 3. نقل الملف إلى المجلد المخصص وحفظ البيانات في قاعدة البيانات
            if (move_uploaded_path($file_tmp_path, $dest_path)) {
                
                // استخدام ON DUPLICATE KEY UPDATE لتحديث الملف إذا كان مرفوعاً سابقاً بدلاً من تكراره
                $sql = "INSERT INTO `verification_documents` (`user_id`, `doc_key`, `doc_name`, `file_path`, `status`) 
                        VALUES (:user_id, :doc_key, :doc_name, :file_path, 'قيد المراجعة')
                        ON DUPLICATE KEY UPDATE `file_path` = :file_path_update, `status` = 'قيد المراجعة'";
                        
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':user_id'           => $user_id,
                    ':doc_key'           => $key,
                    ':doc_name'          => $doc_name,
                    ':file_path'         => $dest_path,
                    ':file_path_update'  => $dest_path
                ]);
                
                $uploaded_count++;
            }
        }
    }
    
    if ($uploaded_count > 0) {
        $_SESSION['flash'] = "تم رفع عدد ($uploaded_count) مستند بنجاح، وهي الآن تحت المراجعة التدقيقية.";
    } else {
        $_SESSION['flash'] = "لم يتم اختيار أي ملفات جديدة للرفع، أو حدث خطأ أثناء المعالجة.";
    }
    
    // إعادة التوجيه إلى صفحة التوثيق لإظهار الرسائل والحالة الجديدة
    header("Location: verification.php");
    exit();
} else {
    // حماية الملف من الدخول المباشر
    header("Location: verification.php");
    exit();
}

// دالة بديلة لـ move_uploaded_file للتأكد من المرونة التشغيلية
function move_uploaded_path($tmp, $dest) {
    return move_uploaded_file($tmp, $dest);
}
