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
          <div class="quiz__content">
            <!-- 보기 -->
            <!-- [D] example의 콘텐츠가 텍스트인 경우 div태그를 사용해 주세요. -->
            <div class="example"<? if (isEnglish($question)): ?> lang="en"<? endif; ?>>
              <span class="example__txt"><?=$question?></span>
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