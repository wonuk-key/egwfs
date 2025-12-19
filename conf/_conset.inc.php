<?
  $page = $_GET['p'];

	if ($page == '') $page = 'index';

  /*
  if (in_array($page, array('step1Check','step2Check'))) {
	  if ($_GET['idx'] && $_GET['cnum']) {
      $idx = $_GET['idx'];
      $cnum = $_GET['cnum'];
    } else exit();
  }
  */

	if ($_GET['t']) $t = $_GET['t'];  
	if ($_GET['s']) $s = $_GET['s'];
	if ($_GET['b']) $b = $_GET['b'];

  if (!$b) exit();

	if ($_GET['c']) $c = $_GET['c']; else $c = 1;

	if ($page != 'result') {
  	if ($_GET['n']) $n = $_GET['n']; else $n = 1;
  }

  $book = substr($b,7,1);

  $chapterCnt = ($book == '1')? '7' : '6';

  function text_conv($str) {
    //$str = trim(iconv("EUC-KR", "UTF-8", $str));
    return $str;
  }

  //$htmlTitle = "초등 문법이 쓰기다 스타터";
  //$utitle = $arr_utitle[$u];


  function isEnglish($str) {
    return preg_match('/[A-Za-z]/', $str) && !preg_match('/[가-힣]/u', $str);
  }

  /*
  function testPrint($arr) {
    echo "<pre><xmp>";
    print_r($arr);
    echo "</xmp></pre>";
  }
  */

  //https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010010102
  //https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010010202
  //https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010010102&c=1&q=1

  //https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101
  //https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&p=quiz&c=1&idx=1&cnum=1
  //https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&p=quiz&c=1&idx=2&cnum=2
  //https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&p=quiz&c=1&idx=3&cnum=3
  //https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&p=result&c=1

  // https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&c=1&p=quiz&n=1

	//if ($_GET['u']) $u = $_GET['u']; else $u = 1;
	//if ($_GET['i']) $i = $_GET['i']; else $i = 1;
	//if ($_GET['i']) $i = $_GET['i'];

  //$tit_e = ($i+(($u-1)*3))*10;
  //$tit_s = ($tit_e)-9;

  //$sub_e;
	//$tit_e;
  //$tit_s;

  /*
  https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&c=1&p=quiz&n=1
  https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&c=1&p=result

  b = 2010020101
  c = 1
  p = quiz1 quiz2 quiz3 result
  */
?>