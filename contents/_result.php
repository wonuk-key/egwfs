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
      data-book-number="1"
      data-next-page=""
      data-is-last=""
    >

<?
  //echo $type;
	include INCLUDE_PATH ."/modules/_header_result.php";
?>

      <!-- 퀴즈 -->
      <main class="result">
        <div class="result__contain">

<?
	include INCLUDE_PATH ."/modules/_header_sub.php";
?>

          <div class="result__content">
            <ul class="result-list">
              <li class="result-list__item" data-answer="true" data-type="img">
                <div class="feedback-mark">
                  <!-- <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg> -->
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <figure class="example">
                      <img src="<?=DEFAULT_PATH?>/images/doc/quiz/1-1-1.jpg" alt="보기" />
                    </figure>
                    <p class="content__correct" lang="en">a book</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="false" data-type="img">
                <div class="feedback-mark">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg>
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <figure class="example">
                      <img src="<?=DEFAULT_PATH?>/images/doc/quiz/1-1-2.jpg" alt="보기" />
                    </figure>
                    <p class="content__correct" lang="en">tomatoes</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="true" data-type="img">
                <div class="feedback-mark">
                  <!-- <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg> -->
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <figure class="example">
                      <img src="<?=DEFAULT_PATH?>/images/doc/quiz/1-1-3.jpg" alt="보기" />
                    </figure>
                    <p class="content__correct" lang="en">oranges</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="false" data-type="img">
                <div class="feedback-mark">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg>
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <figure class="example">
                      <img src="<?=DEFAULT_PATH?>/images/doc/quiz/1-1-4.jpg" alt="보기" />
                    </figure>
                    <p class="content__correct" lang="en">foxes</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="true" data-type="txt">
                <div class="feedback-mark">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg>
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <div class="example" lang="en">
                      <span class="example__txt">an egg</span>
                    </div>
                    <p class="content__correct">달걀 한 개</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="false" data-type="txt">
                <div class="feedback-mark">
                  <!-- <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg> -->
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <div class="example" lang="en">
                      <span class="example__txt">buses</span>
                    </div>
                    <p class="content__correct">버스들</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="true" data-type="txt">
                <div class="feedback-mark">
                  <!-- <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg> -->
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <div class="example">
                      <span class="example__txt">복숭아 한 개</span>
                    </div>
                    <p class="content__correct" lang="en">a peach</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="false" data-type="txt">
                <div class="feedback-mark">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg>
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <div class="example">
                      <span class="example__txt">시계들</span>
                    </div>
                    <p class="content__correct" lang="en">watches</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="false" data-type="txt">
                <div class="feedback-mark">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg>
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <div class="example" lang="en">
                      <span class="example__txt"
                        >I likes <strong class="underline">dogs</strong>.</span
                      >
                    </div>
                    <p class="content__correct">강아지들</p>
                  </div>
                </div>
              </li>
              <li class="result-list__item" data-answer="true" data-type="txt">
                <div class="feedback-mark">
                  <!-- <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg> -->
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <div class="example" lang="en">
                      <span class="example__txt"
                        >I have <strong class="underline">dishes</strong>.</span
                      >
                    </div>
                    <p class="content__correct">접시들</p>
                  </div>
                </div>
              </li>
              <li
                class="result-list__item"
                data-answer="false"
                data-type="translation"
              >
                <div class="feedback-mark">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg>
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <p class="translation">나는 토끼 한 마리를 가지고 있다.</p>
                    <p class="content__correct" lang="en">I have a rabbit.</p>
                  </div>
                </div>
              </li>
              <li
                class="result-list__item"
                data-answer="true"
                data-type="translation"
              >
                <div class="feedback-mark">
                  <!-- <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg> -->
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <p class="translation">나는 고양이들을 가지고 있다.</p>
                    <p class="content__correct" lang="en">I have cats.</p>
                  </div>
                </div>
              </li>
              <li
                class="result-list__item"
                data-answer="true"
                data-type="translation"
              >
                <div class="feedback-mark">
                  <!-- <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg> -->
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <p class="translation">나는 감자 한 개를 가지고 있다.</p>
                    <p class="content__correct" lang="en">I have a potato.</p>
                  </div>
                </div>
              </li>
              <li
                class="result-list__item"
                data-answer="false"
                data-type="translation"
              >
                <div class="feedback-mark">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <path
                      d="M20.1801 2.45875C20.7721 2.92225 20.9046 3.81359 20.4741 4.4509L9.87636 20.1385C9.64867 20.4772 9.2968 20.6867 8.90766 20.7223C8.51853 20.758 8.14181 20.602 7.86859 20.3078L2.56974 14.6033C2.05227 14.0462 2.05227 13.1415 2.56974 12.5844C3.08721 12.0273 3.92757 12.0273 4.44504 12.5844L8.64686 17.1079L18.3338 2.77072C18.7644 2.13341 19.5923 1.9908 20.1843 2.4543L20.1801 2.45875Z"
                    />
                  </svg>
                </div>
                <div class="result-list__content">
                  <span class="result-list__num"></span>
                  <div class="content">
                    <p class="translation">나는 사과들을 좋아한다.</p>
                    <p class="content__correct" lang="en">I like apples.</p>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </main>
    </div>

<?
	include INCLUDE_PATH ."/contents/_sub_script_result.php";
?>
  </body>
</html>