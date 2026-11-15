<?php
if (PHP_SAPI !== 'cli' || posix_geteuid() !== 0) {
    throw new RuntimeException('Root CLI initialization only');
}
$secrets = json_decode(file_get_contents('/etc/jingfaka/credentials.json'), true);
$config = require '/etc/jingfaka/database.php';
if ($config['database'] !== 'jingfaka') {
    throw new RuntimeException('Unexpected database');
}
$pdo = new PDO('mysql:host=127.0.0.1;port=13307;dbname=jingfaka;charset=utf8', $config['username'], $config['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$count = count($pdo->query('SHOW TABLES')->fetchAll());
if ($count !== 0) {
    throw new RuntimeException('Refusing to initialize nonempty database with ' . $count . ' tables');
}
$pdo->exec("SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");
$pdo->exec(file_get_contents('/srv/jingfaka/current/public/install/data/db.sql'));
$count = count($pdo->query('SHOW TABLES')->fetchAll());
if ($count !== 89) {
    throw new RuntimeException('Unexpected table count: ' . $count);
}
$stmt = $pdo->prepare("INSERT INTO system_user (id,username,password,status,is_deleted,authorize,mail,phone,qq,google_secret_key) VALUES (10000,'admin',?,1,0,'','','','','')");
$stmt->execute([md5($secrets['admin_password'])]);
// Remove historical provider secrets from the new, isolated database.
$pdo->exec("UPDATE system_config SET value='' WHERE name REGEXP '(_pass|_password|_secret|_secret_key|_access_key|_keyid|_keysecret|_token)$' OR name IN ('smsbao_user','yixin_sms_user','email_user','email_user1','email_user2','253sms_key')");
$values = [
    'site_domain' => 'http://177.2.18.123:18080',
    'site_domain_res' => '/static',
    'site_shop_domain' => 'http://177.2.18.123:18080',
    'admin_login_path' => 'admin',
    'storage_type' => 'local',
    'login_auth' => '0',
    'wx_auto_login' => '0',
    'auto_cash' => '0',
    'cash_auto_status' => '0',
    'cash_weixinnotify_open' => '0',
    'cash_emailnotify_open' => '0',
    'site_register_smscode_status' => '0',
    'glock_status' => sha1(md5($secrets['cloud_key'] . 'itlanjing_glock_status')),
];
$stmt = $pdo->prepare('UPDATE system_config SET value=? WHERE name=?');
foreach ($values as $name => $value) {
    $stmt->execute([$value, $name]);
}
foreach (['channel','channel_account','cash_channel','cash_channel_account'] as $table) {
    $pdo->exec('UPDATE `' . $table . '` SET status=0');
}
echo "Initialized 89 tables; local storage configured; payment channels and automatic payouts disabled.\n";
