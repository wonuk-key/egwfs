class QuizCompletion {
  constructor() {
    this.wrap = document.querySelector(".wrap");

    // 설정
    this.audioPath = {
      completion: "/egfws_quiz/audio/end.mp3",
    };

    this.lottieConfig = {
      path: "/egfws_quiz/lottie/correct.json",
      container: null,
      renderer: "svg",
      loop: false,
      autoplay: true,
    };

    this.redirectDelay = 1000; // 정답 후 페이지 이동 딜레이 (ms)
  }

  // 마지막 페이지인지 확인
  isLastPage() {
    return this.wrap.dataset.isLast === "true";
  }

  // 다음 페이지로 이동
  goToNextPage() {
    const nextPage = this.wrap.dataset.nextPage;
    if (nextPage) {
      window.location.href = nextPage;
    }
  }

  // 게임 완료 처리
  handleCompletion() {
    const action = this.isLastPage()
      ? () => this.showCompletionScreen()
      : () => this.goToNextPage();

    setTimeout(action, this.redirectDelay);
  }

  // 완료 화면 표시
  showCompletionScreen() {
    // .instruction과 .quiz__content 삭제
    const instruction = document.querySelector(".instruction");
    const quizContent = document.querySelector(".quiz__content");

    if (instruction) instruction.remove();
    if (quizContent) quizContent.remove();

    // 마지막 페이지 완료 화면
    const bookNumber = this.wrap.dataset.bookNumber;
    const completionHTML = `
      <div class="completion">
        <figure class="completion__model">
          <img src="/egfws_quiz/images/common/char/char--book${bookNumber}-model.png" alt="표지 모델">
        </figure>
        <p class="completion__message">
          <strong lang="en">You did it!</strong>
          문제를 모두 풀었습니다.
        </p>
        <a href="${this.wrap.dataset.nextPage || ""}" class="completion__btn">
          정답 확인하기
        </a>
      </div>
    `;

    const lottieHTML = `<div class="quiz-lottie"></div>`;

    // quiz__contain에 완료 화면 삽입
    const quizContain = document.querySelector(".quiz__contain");
    if (quizContain) {
      quizContain.insertAdjacentHTML("beforeend", completionHTML);
    }

    // main.quiz에 Lottie 삽입
    const quizMain = document.querySelector("main.quiz");
    if (quizMain) {
      quizMain.insertAdjacentHTML("beforeend", lottieHTML);

      // Lottie 애니메이션 재생
      this.playCompletionLottie();
    }
  }

  // Lottie 애니메이션 재생
  playCompletionLottie() {
    if (typeof lottie === "undefined") return;

    const lottieContainer = document.querySelector("main.quiz > .quiz-lottie");
    if (!lottieContainer) return;

    // 완료 화면 오디오 재생
    const audio = new Audio(this.audioPath.completion);
    audio.play();

    lottie.loadAnimation({
      container: lottieContainer,
      path: this.lottieConfig.path,
      renderer: this.lottieConfig.renderer,
      loop: this.lottieConfig.loop,
      autoplay: this.lottieConfig.autoplay,
    });
  }
}

// iOS Safari에서 :active 상태 활성화
document.addEventListener("touchstart", function () {}, true);
