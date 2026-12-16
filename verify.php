<?php
/**
 * CRM Installation Verifier
 * Delete this file after successful installation!
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$checks = []; $errors = [];
$checks['PHP >= 7.4'] = version_compare(PHP_VERSION,'7.4.0','>=');
if(!$checks['PHP >= 7.4']) $errors[] = 'PHP 7.4+ required. Current: '.PHP_VERSION;
foreach(['pdo','pdo_mysql','mbstring','json'] as $ext){
    $checks["Extension: $ext"] = extension_loaded($ext);
    if(!$checks["Extension: $ext"]) $errors[] = "Missing PHP extension: $ext";
}
$checks['Config file exists'] = file_exists(__DIR__.'/config/config.php');
$checks['Database file exists'] = file_exists(__DIR__.'/config/database.php');

try {
    require_once __DIR__.'/config/database.php';
    $db=Database::getInstance()->getConnection();
    $checks['Database connection'] = true;
    $stmt=$db->query("SHOW TABLES LIKE 'users'");
    $checks['Database tables imported'] = $stmt->rowCount() > 0;
    if(!$checks['Database tables imported']) $errors[]='Tables not found – import database.sql first';
} catch(Exception $e){
    $checks['Database connection'] = false;
    $errors[] = 'DB Error: '.$e->getMessage();
}
$allOk = empty($errors);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>CRM Installation Check</title>
<style>body{font-family:system-ui,sans-serif;max-width:680px;margin:40px auto;padding:20px;background:#f8fafc;} .box{background:#fff;border-radius:12px;padding:32px;box-shadow:0 4px 12px rgba(0,0,0,.1);} h1{color:#2563eb;margin-bottom:6px;} .ok{background:#d1fae5;border-left:4px solid #10b981;color:#065f46;padding:14px;border-radius:8px;margin:16px 0;} .fail{background:#fee2e2;border-left:4px solid #ef4444;color:#991b1b;padding:14px;border-radius:8px;margin:16px 0;} .row{display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid #e2e8f0;font-size:14px;} .pass{color:#10b981;font-weight:700;} .nope{color:#ef4444;font-weight:700;} .btn{display:inline-block;padding:11px 24px;background:#2563eb;color:#fff;border-radius:8px;text-decoration:none;font-weight:500;margin-top:16px;} .warn{background:#fef3c7;border-left:4px solid #f59e0b;color:#92400e;padding:12px;border-radius:8px;margin-top:16px;font-size:13px;}</style>
</head><body><div class="box">
<h1>🔍 CRM Installation Check</h1>
<?php if($allOk): ?>
<div class="ok"><strong>✅ All checks passed!</strong> Your CRM is ready to use.</div>
<a href="login.php" class="btn">Go to Login →</a>
<?php else: ?>
<div class="fail"><strong>❌ Issues found:</strong><ul style="margin:8px 0 0 18px"><?php foreach($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<h3 style="margin:24px 0 12px">Check Results</h3>
<?php foreach($checks as $name=>$pass): ?>
<div class="row"><span><?php echo htmlspecialchars($name); ?></span><span class="<?php echo $pass?'pass':'nope'; ?>"><?php echo $pass?'✓ PASS':'✗ FAIL'; ?></span></div>
<?php endforeach; ?>
<div style="margin-top:16px;font-size:13px;color:#64748b"><strong>PHP:</strong> <?php echo PHP_VERSION; ?> &nbsp;|&nbsp; <strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']??'Unknown'; ?></div>
<div class="warn">⚠️ <strong>Security:</strong> Delete this <code>verify.php</code> file after installation!</div>
</div></body></html>
