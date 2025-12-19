class QuizOX {
  constructor() {
    this.wrap = document.querySelector(".wrap");
    this.options = document.querySelectorAll(".option");
    this.feedbackMark = document.querySelector(".feedback-mark");
    this.sentenceBlank = document.querySelector(".sentence__blank");

    // 타입 자동 감지
    this.hasBlank = this.sentenceBlank !== null;
    this.isPlaying = false;

    // 설정
    this.audioPath = "/egfws_quiz/audio/correct.wav";
    this.init();
  }

  init() {
    this.bindEvents();
  }

  bindEvents() {
    this.options.forEach((option) => {
      option.addEventListener("click", (e) => this.handleOptionClick(e));
    });
  }

  handleOptionClick(e) {
    if (this.isPlaying) return; // 효과음 재생 중에는 클릭 방지

    const button = e.currentTarget;
    const isCorrect = button.dataset.answer === "true";

    // 클릭한 버튼은 active, 나머지는 disable
    this.setOptionStates(button);

    if (isCorrect) {
      this.handleCorrectAnswer(button);
    } else {
      this.handleWrongAnswer(button);
    }
  }

  setOptionStates(activeButton) {
    this.options.forEach((option) => {
      option.disabled = true;

      if (option === activeButton) {
        option.classList.add("option--active");
      } else {
        option.classList.add("option--disable");
      }
    });
  }

  handleCorrectAnswer(button) {
    this.isPlaying = true;

    if (this.hasBlank) {
      // animation 타입: SentenceQuiz처럼 이동 애니메이션
      this.handleCorrectWithAnimation(button);
    } else {
      // 일반 타입: 기존 방식
      this.playAudioAndComplete(button, "option--correct");
    }
  }

  handleWrongAnswer(button) {
    this.playAudioAndComplete(button, "option--wrong");
  }

  playAudioAndComplete(button, className) {
    this.isPlaying = true;

    const audio = new Audio(this.audioPath);
    button.classList.add(className);
    audio.play();

    audio.addEventListener("ended", () => {
      const completion = new QuizCompletion();
      completion.handleCompletion();
    });
  }

  handleCorrectWithAnimation(button) {
    const audio = new Audio(this.audioPath);

    // 정답 효과음 재생
    audio.currentTime = 0;
    audio.play();

    button.disabled = true;

    // 클론 생성
    const clone = button.cloneNode(true);
    clone.style.position = "fixed";
    clone.style.margin = "0";
    clone.style.pointerEvents = "none";

    // 버튼의 현재 위치로 클론 배치
    const buttonRect = button.getBoundingClientRect();
    clone.style.left = buttonRect.left + "px";
    clone.style.top = buttonRect.top + "px";
    clone.style.width = buttonRect.width + "px";
    clone.style.height = buttonRect.height + "px";

    document.body.appendChild(clone);

    // 목표 위치 계산
    const targetRect = this.sentenceBlank.getBoundingClientRect();

    // 이동할 거리 계산
    const deltaX = targetRect.left - buttonRect.left;
    const deltaY = targetRect.top - buttonRect.top;

    // 목표 스타일
    const targetStyles = window.getComputedStyle(this.sentenceBlank);

    // transform으로 이동
    requestAnimationFrame(() => {
      clone.style.transition = "all 0.5s ease";
      clone.style.transform = `translate(${deltaX}px, ${deltaY}px)`;
      clone.style.width = targetStyles.width;
      clone.style.height = targetStyles.height;
      clone.style.fontSize = targetStyles.fontSize;
      clone.style.padding = targetStyles.padding;
    });

    // 매칭된 버튼을 투명하게 설정
    button.classList.add("option--theme--transparent");

    // 애니메이션 완료 후 처리
    setTimeout(() => {
      // 클론 삭제
      clone.remove();

      // 목표 blank에 색상 적용
      this.sentenceBlank.classList.add("sentence__blank--filled");

      this.isPlaying = false;

      audio.addEventListener(
        "ended",
        () => {
          // QuizCompletion으로 완료 처리
          const completion = new QuizCompletion();
          completion.handleCompletion();
        },
        { once: true }
      );
    }, 500);
  }

  enableAllOptions() {
    this.options.forEach((option) => {
      option.disabled = false;
      option.classList.remove(
        "option--disable",
        "option--active",
        "option--wrong",
        "option--correct"
      );
    });
  }
}

// 초기화
document.addEventListener("DOMContentLoaded", () => {
  new QuizOX();
});
