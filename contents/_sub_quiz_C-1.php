<?
  $buttons = array(
    array(
      'text'   => $answer,
      'answer' => 'true'
    ),
    array(
      'text'   => $wrong_answer,
      'answer' => 'false'
    )
  );

  shuffle($buttons);
?>
          <!-- 지시문 -->
          <p class="instruction">
            <span class="instruction__number"><?=$n?></span><?=$direction?>
          </p>

          <!-- 콘텐츠 -->
          <!-- [D] 세로 배열인 경우 quiz__content에 .quiz__content--col를 추가해 주세요. -->
          <div class="quiz__content quiz__content--col">
            <!-- 보기 -->
            <div class="example" lang="en">
              <span class="example__txt">
                <?=$question?>
              </span>
            </div>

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
<? foreach ($buttons as $btn): ?>
              <button
                  class="option"
                  data-answer="<?=$btn['answer']?>"
                  <? if (isEnglish($btn['text'])): ?>lang="en"<? endif; ?>
                  type="button"
              >
                <?=$btn['text']?>
              </button>
<? endforeach; ?>
            </div>
          </div>