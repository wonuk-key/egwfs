<?
  $total_query = " select max(quiz_idx) as total_cnt from book_quiz_egfws_data where b_id = '". $b ."' and chapter = '". $c ."' ";
  $totalCnt = (int)$db->query($total_query)->fetch_assoc()['total_cnt'];

  $query = " select type, direction, question, question_sub, answer, wrong_answer
             from book_quiz_egfws_data where 1 and b_id = '". $b ."' and chapter = '". $c ."' and quiz_idx = '". $n ."'
             order by quiz_idx asc ";
  $info = $db->query($query)->fetch_assoc();

  $type = $info['type'];
  $direction = $info['direction'];
  $question = $info['question'];
  $question_sub = $info['question_sub'];
  $answer = $info['answer'];
  $wrong_answer = $info['wrong_answer'];

  $base = "/?t={$t}&s={$s}&b={$b}&c={$c}";

  $dataIsLast = ($n == $totalCnt) ? 'true' : 'false';
  $next_step = ($n < $totalCnt) ? "{$base}&p=quiz&n=" . ($n + 1) : "{$base}&p=result";

  $scriptType = (substr($type,0,1)!='D')? 'a' : 'b';
?>
<!DOCTYPE html>
<html lang="ko">

<?
	include INCLUDE_PATH ."/modules/_html_head.php";
?>

  <body>
    <!-- [D] 필독 
    한글과 영어 폰트가 서로 다릅니다. 텍스트로 영어가 들어가는 경우 반드시 태그에 lang='en'을 넣어주세요. 
  -->
    <!-- 
    [D]
    data-book-number: 책 번호
    data-next-page: 다음 페이지 URL
    data-is-last: 마지막 페이지 여부 (true/false)
  -->
    <div
      class="wrap"
      data-book-number="<?=$book?>"
      data-next-page="<?=$next_step?>"
      data-is-last="<?=$dataIsLast?>"
    >

<?
  //echo $type;
	include INCLUDE_PATH ."/modules/_header_quiz.php";
?>

      <!-- 퀴즈 -->
      <main class="quiz">
        <div class="quiz__contain">

<?
	include INCLUDE_PATH ."/modules/_header_sub.php";
	include INCLUDE_PATH ."/contents/_sub_quiz_". $type .".php";
?>

        </div>
      </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
<?
	include INCLUDE_PATH ."/contents/_sub_script_". $scriptType .".php";
?>

  </body>
</html>