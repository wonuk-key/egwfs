<?
  $imagesUrl = DEFAULT_PATH . "/images/doc/quiz/{$book}-{$c}-{$n}.jpg";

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
            <figure class="example">
              <div class="example__visual">
                <img src="<?=$imagesUrl?>" alt="보기" />
              </div>
              <figcaption>
                <!-- [D] 밑줄인 경우 <strong class="underline"><strong> 사용해 주세요. -->
                <span><?=$question?></span>
              </figcaption>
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