<?php
// ============================================================
//  onboarding_action.php — معالج بيانات خطوات التهيئة
// ============================================================
session_start();
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'غير مصرح به']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$data    = json_decode(file_get_contents('php://input'), true);

$project_name = trim($data['project_name'] ?? '');
$problem      = trim($data['problem']      ?? '');
$sector       = trim($data['sector']       ?? 'غير محدد');

// حساب نقاط الجاهزية من إجابات التقييم السريع
$q_team   = ($data['q_team']   ?? 'no') === 'yes';
$q_fund   = ($data['q_funding'] ?? 'no') === 'yes';
$q_market = ($data['q_market'] ?? 'no') === 'yes';
$q_model  = ($data['q_model']  ?? 'no') === 'yes';

$team_score     = $q_team   ? 70 : 20;
$financial_score = $q_fund  ? 60 : 15;
$market_score   = $q_market ? 65 : 25;
$technical_score = $q_model ? 60 : 20;
$overall_score  = (int)round(($team_score + $financial_score + $market_score + $technical_score) / 4);

if (empty($project_name)) {
    http_response_code(400);
    echo json_encode(['error' => 'اسم المشروع مطلوب']);
    exit;
}

try {
    // إنشاء المشروع في قاعدة البيانات
    $stmt = $pdo->prepare("
        INSERT INTO `projects` (user_id, title, sector, summary, problem)
        VALUES (:user_id, :title, :sector, :summary, :problem)
        ON DUPLICATE KEY UPDATE title = :title2, sector = :sector2, problem = :problem2
    ");
    $stmt->execute([
        ':user_id' => $user_id,
        ':title'   => $project_name,
        ':sector'  => $sector,
        ':summary' => $problem,
        ':problem' => $problem,
        ':title2'  => $project_name,
        ':sector2' => $sector,
        ':problem2'=> $problem,
    ]);
    $project_id = $pdo->lastInsertId() ?: null;

    // حفظ تقييم الجاهزية إن تم إنشاء مشروع
    if ($project_id) {
        $stmt2 = $pdo->prepare("
            INSERT INTO `project_readiness`
                (project_id, market_readiness, financial_readiness, team_readiness, technical_readiness, overall_score)
            VALUES
                (:pid, :market, :fin, :team, :tech, :overall)
            ON DUPLICATE KEY UPDATE
                market_readiness = :market2, financial_readiness = :fin2,
                team_readiness = :team2, technical_readiness = :tech2, overall_score = :overall2
        ");
        $stmt2->execute([
            ':pid'      => $project_id,
            ':market'   => $market_score,    ':market2'  => $market_score,
            ':fin'      => $financial_score, ':fin2'     => $financial_score,
            ':team'     => $team_score,      ':team2'    => $team_score,
            ':tech'     => $technical_score, ':tech2'    => $technical_score,
            ':overall'  => $overall_score,   ':overall2' => $overall_score,
        ]);
    }

    // تحديث الجلسة
    $_SESSION['onboarding_complete'] = true;
    $_SESSION['project_name']        = $project_name;
    $_SESSION['project_sector']      = $sector;
    $_SESSION['project_problem']     = $problem;

    echo json_encode([
        'success'    => true,
        'project_id' => $project_id,
        'redirect'   => 'dashboard.php?welcome=1',   // ← صفحة الترحيب في الداشبورد
    ]);

} catch (\PDOException $e) {
    // إذا فشلت قاعدة البيانات، نكمل بدونها
    $_SESSION['onboarding_complete'] = true;
    $_SESSION['project_name']        = $project_name;
    $_SESSION['project_sector']      = $sector;
    echo json_encode(['success' => true, 'db_note' => 'تم الحفظ في الجلسة فقط']);
}
