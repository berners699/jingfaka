<?php
// Run only against this Compose project's isolated, initially empty database.
if (PHP_SAPI !== 'cli' || getenv('MYSQL_DATABASE') !== 'jingfaka_dev') {
    throw new RuntimeException('Local CLI initialization only');
}
$pdo = new PDO('mysql:host=db;port=3306;dbname=' . getenv('MYSQL_DATABASE') . ';charset=utf8', getenv('MYSQL_USER'), getenv('MYSQL_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$count = count($pdo->query('SHOW TABLES')->fetchAll());
if ($count > 0) {
    echo "Database already has {$count} tables; preserved without reinitialization.\n";
    exit(0);
}
$pdo->exec("SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");
$pdo->exec(file_get_contents('/opt/bootstrap/db.sql'));
$count = count($pdo->query('SHOW TABLES')->fetchAll());
if ($count !== 89) {
    throw new RuntimeException('Unexpected initialized table count: ' . $count);
}
$insert = $pdo->prepare("INSERT INTO system_user (id,username,password,status,is_deleted,authorize,mail,phone,qq,google_secret_key) VALUES (10000,'admin',?,1,0,'','','','','')");
$insert->execute([md5(getenv('DEV_ADMIN_PASSWORD'))]);
$config = [
    'site_domain' => 'http://127.0.0.1:8080',
    'site_domain_res' => '/static',
    'site_domain_short' => 'http://127.0.0.1:8080',
    'site_shop_domain' => 'http://127.0.0.1:8080',
    'admin_login_path' => 'admin',
    'login_auth' => '0',
    'wx_auto_login' => '0',
    'auto_cash' => '0',
    'cash_auto_status' => '0',
    'cash_weixinnotify_open' => '0',
    'cash_emailnotify_open' => '0',
    'site_register_smscode_status' => '0',
    'glock_status' => sha1(md5(getenv('DEV_CLOUD_KEY') . 'itlanjing_glock_status')),
];
$update = $pdo->prepare('UPDATE system_config SET value=? WHERE name=?');
foreach ($config as $name => $value) {
    $update->execute([$value, $name]);
}
// Do not reuse historical provider credentials from the distribution SQL.
$pdo->exec("UPDATE system_config SET value='' WHERE name IN ('email_user','email_pass','email_user1','email_pass1','email_user2','email_pass2','smsbao_user','smsbao_pass','yixin_sms_user','yixin_sms_pass','253sms_key','253sms_secret')");
$pdo->exec('UPDATE channel SET status=0');
$pdo->exec('UPDATE channel_account SET status=0');
$pdo->exec('UPDATE cash_channel SET status=0');
$pdo->exec('UPDATE cash_channel_account SET status=0');
echo "Initialized {$count} tables and local admin; payment channels and automatic payouts are disabled.\n";
