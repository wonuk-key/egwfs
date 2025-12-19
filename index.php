<?
  error_reporting (E_ALL ^ (E_NOTICE | E_WARNING));
  ini_set("display_errors", 1);

  session_cache_limiter('no-cache, must-revalidate'); 
  session_set_cookie_params (0, "/",".englishbus.co.kr");
  ini_set("session.cookie_domain",".englishbus.co.kr");

	session_start();
	ob_start();
	ob_get_contents();
	ob_get_flush();

  header("Content-Type: text/html; charset=UTF-8");

  define("DEFAULT_PATH", "/egfws_quiz");
  define("INCLUDE_PATH", $_SERVER['DOCUMENT_ROOT'] .DEFAULT_PATH);
  //echo DEFAULT_PATH;
  //echo INCLUDE_PATH;

	include INCLUDE_PATH ."/conf/_dbcon.php";
	include INCLUDE_PATH ."/conf/_conset.inc.php";
	include INCLUDE_PATH ."/contents/_".$page.".php";

	ob_end_flush();
?>