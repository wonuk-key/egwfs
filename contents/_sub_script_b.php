<?
  $sentence = $question_sub;
  $sentence = preg_replace('/[.?!]$/', '', $sentence);
  $sentence = preg_replace('/[\/\s]+/', '_', $sentence);
  $audioUrl = DEFAULT_PATH ."/audio/sentence/{$book}-{$c}-{$n}-audio_{$sentence}_.mp3";
?>
    <script src="<?=DEFAULT_PATH?>/js/SentenceQuiz.js"></script>
    <script src="<?=DEFAULT_PATH?>/js/QuizCompletion.js"></script>
    <script>
      document.addEventListener("DOMContentLoaded", () => {
        // [D] 데이터를 업데이트해 주세요.
        const quizData = {
          sentence: "<?=$question_sub?>",
          translation: "<?=$question?>",
          audio: "<?=$audioUrl?>",
          // fixedWords: ['in the water'] // 고정할 단어가 있는 경우
        };
 
        new SentenceQuiz(quizData);
      });
    </script>