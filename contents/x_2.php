<?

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
      data-next-page="?t=<?=$t?>&s=<?=$s?>&b=<?=$b?>&c=<?=$c?>&p=<?=$p+1?>"
      data-is-last="false"
    >

<?
	include INCLUDE_PATH ."/modules/_header_quiz.php";
?>

      <!-- 퀴즈 -->
      <main class="quiz">
        <div class="quiz__contain">

<?
	include INCLUDE_PATH ."/modules/_header_sub.php";
?>

          <!-- 지시문 -->
          <p class="instruction">
            <span class="instruction__number">1</span>개수에 맞는
            <strong>단어</strong>를 고르세요.
          </p>
          <!-- 콘텐츠 -->
          <div class="quiz__content">

            <!-- 보기 -->
            <figure class="example">
              <div class="example__visual">
                <img src="<?=DEFAULT_PATH?>/images/doc/quiz/1.png" alt="보기" />
              </div>
              <!-- <figcaption>
              <span>복숭아 <strong class="underline">한</strong> 개</span>
            </figcaption> -->
            </figure>

            <!-- 옵션 -->
            <div class="options">
              <!-- 
              .option에 추가
              활성화 .option--active
              비활성화 .option--disable
              정답 .option--correct
              오답 .option--wrong
            -->
              <!-- [D] 정답 유무 data-answer 업데이트해 주세요. -->
              <button class="option" data-answer="true" lang="en" type="button">
                a book
              </button>
              <button
                class="option"
                data-answer="false"
                lang="en"
                type="button"
              >
                books
              </button>

            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <script src="<?=DEFAULT_PATH?>/js/QuizOX.js"></script>
    <script src="<?=DEFAULT_PATH?>/js/QuizCompletion.js"></script>
  </body>
</html>