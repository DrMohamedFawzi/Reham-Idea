-- 1. إنشاء قاعدة بيانات المنصة وترميزها لتدعم اللغة العربية بشكل كامل
CREATE DATABASE IF NOT EXISTS `reham_platform` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `reham_platform`;

-- ==========================================
-- 2. جدول المستخدمين (رواد الأعمال)
-- ==========================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL, -- سيتم تخزينها مشفرة عبر password_hash()
    `phone` VARCHAR(20) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 3. جدول معلومات المشاريع والأفكار
-- ==========================================
CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `sector` VARCHAR(100) NOT NULL, -- قطاع المشروع (تقني، صحي، تجاري...)
    `summary` TEXT NOT NULL,         -- ملخص فكرة المشروع
    `problem` TEXT NULL,           -- المشكلة التي يعالجها
    `solution` TEXT NULL,          -- الحل المقترح
    `business_plan_path` VARCHAR(255) NULL, -- مسار ملف خطة العمل المرفوع (PDF)
    `financial_plan_path` VARCHAR(255) NULL, -- مسار ملف الخطة المالية المرفوع
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 4. جدول مؤشرات تحليل جاهزية المشروع
-- ==========================================
CREATE TABLE IF NOT EXISTS `project_readiness` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `project_id` INT NOT NULL UNIQUE, -- علاقة 1 إلى 1 مع المشروع
    `market_readiness` TINYINT DEFAULT 0, -- نسبة مئوية من 0 إلى 100
    `financial_readiness` TINYINT DEFAULT 0,
    `team_readiness` TINYINT DEFAULT 0,
    `technical_readiness` TINYINT DEFAULT 0,
    `overall_score` TINYINT DEFAULT 0, -- المتوسط العام المحسوب برمجياً
    `last_evaluation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 5. جدول المستشارين والخبراء
-- ==========================================
CREATE TABLE IF NOT EXISTS `mentors` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `field` VARCHAR(100) NOT NULL, -- تخصص المستشار (تسويقي، مالي، تقني)
    `bio` TEXT NOT NULL,
    `rating` DECIMAL(2,1) DEFAULT 5.0, -- تقييم من 1.0 إلى 5.0
    `avatar_icon` VARCHAR(100) DEFAULT 'fa-solid fa-user-tie', -- كلاس أيقونة الفونت أوسم
    `theme_class` VARCHAR(255) NULL, -- الكلاسات اللونية التفاعلية الخاصة بكل كارد
    `badge_class` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 6. جدول حجز جلسات الاستشارات
-- ==========================================
CREATE TABLE IF NOT EXISTS `mentor_bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `mentor_id` INT NOT NULL,
    `booking_date` DATE NOT NULL,
    `booking_time` TIME NOT NULL,
    `notes` TEXT NULL, -- محاور النقاش المكتوبة من رائد الأعمال
    `status` ENUM('قيد الانتظار', 'مقبول', 'مرفوض') DEFAULT 'قيد الانتظار',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`mentor_id`) REFERENCES `mentors`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 7. جدول مستندات التحقق من الهوية والأمان
-- ==========================================
CREATE TABLE IF NOT EXISTS `verification_documents` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `doc_key` ENUM('id_card', 'team_cv', 'ownership') NOT NULL, -- نوع المستند المرفوع
    `doc_name` VARCHAR(150) NOT NULL, -- الاسم المعروض (مثال: الهوية الشخصية)
    `file_path` VARCHAR(255) NOT NULL, -- مسار تخزين الملف الفعلي على السيرفر
    `status` ENUM('قيد المراجعة', 'مقبول', 'مرفوض') DEFAULT 'قيد المراجعة',
    `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `user_doc_unique` (`user_id`, `doc_key`), -- يمنع تكرار نفس نوع المستند لنفس المستخدم
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================
-- 8. جدول الفرص والمنح المتاحة بالنظام
-- ==========================================
CREATE TABLE IF NOT EXISTS `opportunities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `type` ENUM('منحة', 'حاضنة') NOT NULL,
    `sponsor` VARCHAR(150) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `deadline` DATE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;