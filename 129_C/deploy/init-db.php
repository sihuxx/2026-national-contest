<?php
// 컨테이너 시작 시 실행: users 테이블이 없으면 database.sql 을 import
require __DIR__ . "/../db.php";

for ($i = 1; ; $i++) {
    try { $pdo = db::connect(); break; }
    catch (Throwable $e) {
        if ($i >= 5) { fwrite(STDERR, "[init-db] DB 연결 실패: " . $e->getMessage() . "\n"); exit(1); }
        sleep(3);
    }
}

// ADMIN_PW 환경변수가 있으면 매 시작 시 admin 비밀번호를 그 값으로 설정
function setAdminPw($pdo) {
    $pw = getenv("ADMIN_PW");
    if (!$pw) return;
    $pdo->prepare("UPDATE users SET pw = ? WHERE id = 'admin'")->execute([$pw]); // 원본 코드는 평문 비교
    echo "[init-db] admin 비밀번호를 ADMIN_PW 로 설정\n";
}

if ($pdo->query("SHOW TABLES LIKE 'users'")->fetch()) {
    echo "[init-db] 테이블이 이미 있음 - import 생략\n";
    setAdminPw($pdo);
    exit(0);
}

echo "[init-db] database.sql import 시작\n";
$sql = file_get_contents(__DIR__ . "/database.sql");
$sql = preg_replace('#^(LOCK|UNLOCK) TABLES.*$#m', '', $sql); // 일부 클라우드 DB는 LOCK TABLES 권한이 없음
foreach (preg_split('/;\s*\n/', $sql) as $stmt) {
    if (trim($stmt) !== "") $pdo->exec($stmt);
}
$n = $pdo->query("SELECT COUNT(*) FROM petsitters")->fetchColumn();
echo "[init-db] import 완료 (petsitters {$n}건)\n";
setAdminPw($pdo);
