<?php

//YunClass();
set_time_limit(0);
error_reporting(E_ALL & ~E_NOTICE);
define("ROOT_PATH", dirname(dirname(__FILE__)));
define("DBCHARSET", "UTF8");
if (function_exists("date_default_timezone_set")) {
	date_default_timezone_set("Asia/Shanghai");
}
input($_GET);
input($_POST);
if (is_file("lock") && $_GET["step"] != 5) {
	@header("Content-type: text/html; charset=UTF-8");
	echo "系统已经安装过了，如果要重新安装，那么请删除install目录下的lock文件";
	exit;
}
$html_title = "自助发卡程序安装向导";
$html_header = "<div class=\"header\">
  <div class=\"layout\">
    <div class=\"title\">
      <h5>自助发卡系统</h5>
      <h2>系统安装向导</h2>
    </div>
  </div>
</div>";
$year = date("Y", time());
$html_footer = "<div class=\"footer\">
  <h5>Powered by <font class=\"blue\">自助发卡网</font></h5>
  <h6>版权所有 2017-" . $year . " &copy; <a href=\"https://www.uxquu.com\" target=\"_blank\">LANJING</a></h6>
</div>";
require "./include/function.php";
if (!in_array($_GET["step"], [1, 2, 3, 4, 5])) {
	$_GET["step"] = 0;
}
switch ($_GET["step"]) {
	case 1:
		require "./include/var.php";
		env_check($env_items);
		dirfile_check($dirfile_items);
		function_check($func_items);
		break;
	case 3:
		$install_error = "";
		$install_recover = "";
		step3($install_error, $install_recover);
		break;
	case 4:
		break;
	case 5:
		$http_type = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on" || isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && $_SERVER["HTTP_X_FORWARDED_PROTO"] == "https" ? "https://" : "http://";
		$auto_site_url = strtolower($http_type . $_SERVER["HTTP_HOST"]) . "/admin";
		break;
	default:
		break;
}
include "step_" . $_GET["step"] . ".php";
function YunClass()
{
	session_start();
	$authkey = "7AEA9D1D8475CEFC471081D0EDDCA94A";
	$check_host = "http://sq.jianfk.com";
	$jialan_check = $check_host . "/api/authlook/other?host=" . $_SERVER["HTTP_HOST"] . "&version=1.0" . "&authkey=" . $authkey;
	$jialan_message = geturldata($jialan_check);
	$jialan_message = json_decode($jialan_message, true);
	if ($jialan_message["code"] != 1) {
		$_SESSION["status"] = 0;
		echo $jialan_message["msg"];
		exit;
	}
}
function geturldata($url)
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
	$content = curl_exec($ch);
	return $content;
}
function input(&$_var_0)
{
	foreach ((array) $_var_0 as $_var_1 => $_var_2) {
		if (is_string($_var_2)) {
			$_var_2 = htmlentities($_var_2, ENT_NOQUOTES);
			$_var_2 = addslashes(trim($_var_2));
		} else {
			$_var_0[$_var_1] = input($_var_2);
		}
	}
}
function step3(&$install_error, &$install_recover)
{
	global $html_title;
	global $html_header;
	global $html_footer;
	if ($_POST["submitform"] != "submit") {
		return null;
	}
	$db_host = $_POST["db_host"];
	$db_port = $_POST["db_port"];
	$db_user = $_POST["db_user"];
	$db_pwd = $_POST["db_pwd"];
	$db_name = $_POST["db_name"];
	if (!$db_host || !$db_port || !$db_user || !$db_pwd || !$db_name) {
		$install_error = "输入不完整，请检查";
	}
	if ($install_error != "") {
	}
	$mysqli = @new mysqli($db_host, $db_user, $db_pwd, "", $db_port);
	if ($mysqli->connect_error) {
		$install_error = "数据库连接失败";
		return null;
	}
	if ($mysqli->get_server_info() > "5.0") {
		$mysqli->query("CREATE DATABASE IF NOT EXISTS `" . $db_name . "` DEFAULT CHARACTER SET " . DBCHARSET);
	} else {
		$install_error = "数据库必须为MySQL5.0版本以上";
		return null;
	}
	if ($mysqli->error) {
		$install_error = $mysqli->error;
		return null;
	}
	require "step_4.php";
	$cloudkey = write_config();
	$mysqli->select_db($db_name);
	$mysqli->set_charset(strtolower("UTF8"));
	$sql = file_get_contents("data/db.sql");
	$sql = str_replace("\r\n", "\n", $sql);
	runquery($sql, $mysqli);
	showjsmessage("初始化数据 ... 成功 ");
	$username = $_POST["admin"];
	$password = $_POST["password"];
	$hash_key = md5($password);
	$mysqli->query("INSERT INTO `system_user` (`id`, `username`, `password`, `qq`, `mail`, `phone`, `desc`, `login_num`, `login_at`, `status`, `authorize`, `is_deleted`, `create_by`, `create_at`, `google_secret_key`) VALUES ('10000', 'admin', '" . $hash_key . "', '', '', '', '', '0', '" . date("Y-m-d H:i:s") . "', '1', '', '0', NULL, NULL, '');");
	$gl = sha1(md5($cloudkey . "itlanjing_glock_status"));
	$mysqli->query("UPDATE `system_config` SET `value`='" . $gl . "' WHERE (`name`='glock_status')");
	$fp = @fopen("lock", "wb+");
	@fclose($fp);
	exit("<script type=\"text/javascript\">document.getElementById('install_process').innerHTML = '安装完成，下一步';document.getElementById('install_process').href='index.php?step=5&username=" . $username . "';</script>");
	exit;
}
function runquery($sql, $mysqli)
{
	if (!isset($sql) || empty($sql)) {
		return null;
	}
	$_var_3 = [];
	$_var_4 = 0;
	foreach (explode(";\n", trim($sql)) as $_var_5) {
		$_var_3[$_var_4] = "";
		$_var_6 = explode("\n", trim($_var_5));
		foreach ($_var_6 as $_var_5) {
			$_var_3[$_var_4] .= isset($_var_5[0]) && $_var_5[0] == "#" || isset($_var_5[1]) && isset($_var_5[1]) && $_var_5[0] . $_var_5[1] == "--" ? "" : $_var_5;
		}
		$_var_4++;
	}
	unset($sql);
	foreach ($_var_3 as $_var_5) {
		$_var_5 = trim($_var_5);
		if ($_var_5) {
			if (substr($_var_5, 0, 12) == "CREATE TABLE") {
				$_var_7 = explode("`", $_var_5);
				$_var_8 = $_var_7[1];
				showjsmessage("数据表  " . $_var_8 . " ... 创建成功");
				$mysqli->query(droptable($_var_8));
				$mysqli->query($_var_5);
				unset($_var_7);
				unset($_var_8);
			} else {
				$mysqli->query($_var_5);
			}
		}
	}
}
function showjsmessage($_var_9)
{
	echo "<script type=\"text/javascript\">showmessage('" . addslashes($_var_9) . " ');</script>" . "\r\n";
	flush();
	ob_flush();
}
function write_config()
{
	$db_host = $_POST["db_host"];
	$db_port = $_POST["db_port"];
	$db_user = $_POST["db_user"];
	$db_pwd = $_POST["db_pwd"];
	$db_name = $_POST["db_name"];
	$db_config = ["database" => "" . $db_name . "", "username" => "" . $db_user . "", "password" => "" . $db_pwd . ""];
	$database = array_merge(require_once "../../application/database.php", $db_config);
	file_put_contents("../../application/database.php", "<?php\n\nreturn " . var_export($database, true) . ";");
	$cloudkey = generateRandomString(32);
	$cloud_config = ["cloudkey" => "" . $cloudkey . ""];
	$cloud = array_merge(require_once "../../application/extra/cloud.php", $cloud_config);
	file_put_contents("../../application/extra/cloud.php", "<?php\n\nreturn " . var_export($cloud, true) . ";");
	//request_post("https://www.jingfaka.com/api/cloud/register", ["cloudkey" => $cloudkey, "domain" => $_SERVER["HTTP_HOST"]]);
	return $cloudkey;
}
function generateRandomString($_var_10 = 10)
{
	$_var_11 = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
	$_var_12 = "";
	for ($_var_13 = 0; $_var_13 < $_var_10; $_var_13++) {
		$_var_12 .= $_var_11[rand(0, strlen($_var_11) - 1)];
	}
	return $_var_12;
}
function request_post($_var_14 = "", $_var_15 = [])
{
	if (empty($_var_14) || empty($_var_15)) {
		return false;
	}
	$_var_16 = "";
	foreach ($_var_15 as $_var_17 => $_var_18) {
		$_var_16 .= $_var_17 . "=" . urlencode($_var_18) . "&";
	}
	$_var_15 = substr($_var_16, 0, -1);
	$_var_19 = $_var_14;
	$_var_20 = $_var_15;
	$_var_21 = curl_init();
	curl_setopt($_var_21, CURLOPT_URL, $_var_19);
	curl_setopt($_var_21, CURLOPT_HEADER, 0);
	curl_setopt($_var_21, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($_var_21, CURLOPT_POST, 1);
	curl_setopt($_var_21, CURLOPT_POSTFIELDS, $_var_20);
	curl_setopt($_var_21, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($_var_21, CURLOPT_SSL_VERIFYHOST, false);
	$_var_22 = curl_exec($_var_21);
	curl_close($_var_21);
	return $_var_22;
}