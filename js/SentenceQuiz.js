class SentenceQuiz {
  constructor(data) {
    this.sentence = data.sentence;
    this.translation = data.translation;
    this.audio = data.audio;
    this.fixedWords = data.fixedWords || [];
    this.currentIndex = 0;
    this.isPlaying = false;

    this.feedbackMark = document.querySelector(".feedback-mark");

    // 효과음 설정
    this.correctSound = new Audio("/egfws_quiz/audio/correct.wav");
    this.wrongSound = new Audio("/egfws_quiz/audio/wrong.wav");

    // 예제 오디오 설정 (있는 경우에만)
    this.exampleAudioButton = document.querySelector(".example__audio");
    if (this.exampleAudioButton && this.audio) {
      this.exampleAudio = new Audio(this.audio);
    }

    // 이미지 경로 설정
    this.imagePath = {
      correct: "/egfws_quiz/images/doc/quiz/feedback__o.svg",
    };

    this.init();
  }

  init() {
    this.updateTranslation();
    this.parseSentence();
    this.renderSentence();
    this.renderOptions();
    this.adjustFontSize();
    this.attachEvents();
    this.attachAudioEvent();
  }

  // 번역 업데이트
  updateTranslation() {
    const translationEl = document.querySelector(".translation");
    if (translationEl) {
      translationEl.innerHTML = this.translation;
    }
  }

  // 문장을 스페이스와 구두점 기준으로 분해
  parseSentence() {
    const parts = this.sentence.split("/");

    this.words = [];
    this.punctuation = "";

    parts.forEach((part, index) => {
      // 마지막 part인 경우 문장 끝 구두점 확인
      if (index === parts.length - 1) {
        const endPunctuationRegex = /(.+?)([.!?])$/;
        const match = part.match(endPunctuationRegex);

        if (match) {
          this.words.push(match[1]);
          this.punctuation = match[2];
        } else {
          this.words.push(part);
        }
      } else {
        // 중간 part는 그대로 추가 (쉼표 포함)
        this.words.push(part);
      }
    });
  }

  // .sentence 영역에 빈칸 생성
  renderSentence() {
    const sentenceEl = document.querySelector(".sentence");
    sentenceEl.innerHTML = "";

    this.words.forEach((word) => {
      const blank = document.createElement("span");
      blank.className = "sentence__blank";

      // fixedWords에 포함된 단어는 고정 표시
      if (this.fixedWords.includes(word)) {
        blank.classList.add("sentence__blank--filled");
        blank.textContent = word;
      } else {
        blank.textContent = word; // 크기 세팅을 위해 문자 넣기
      }

      sentenceEl.appendChild(blank);
    });

    // 구두점 추가
    if (this.punctuation) {
      const punctuationEl = document.createElement("span");
      punctuationEl.className = "sentence__punctuation";
      punctuationEl.textContent = this.punctuation;
      sentenceEl.appendChild(punctuationEl);
    }
  }

  // .options 영역에 버튼 생성 (랜덤 순서)
  renderOptions() {
    const optionsEl = document.querySelector(".options");
    optionsEl.innerHTML = "";

    // fixedWords를 제외한 단어들만 필터링 후 랜덤 섞기
    const availableWords = this.words.filter(
      (word) => !this.fixedWords.includes(word)
    );

    let shuffledWords = [...availableWords].sort(() => Math.random() - 0.5);

    // 섞은 결과가 원본과 같으면 다시 섞기
    while (
      shuffledWords.every((word, index) => word === availableWords[index])
    ) {
      shuffledWords = [...availableWords].sort(() => Math.random() - 0.5);
    }

    shuffledWords.forEach((word) => {
      const button = document.createElement("button");
      button.className = "option";
      button.setAttribute("lang", "en");
      button.setAttribute("type", "button");
      button.dataset.word = word;
      button.textContent = word; // span 없이 직접 텍스트

      optionsEl.appendChild(button);
    });
  }

  // 이벤트 연결
  attachEvents() {
    const options = document.querySelectorAll(".option");
    options.forEach((option) => {
      option.addEventListener("click", (e) => this.handleOptionClick(e));
    });
  }

  // 오디오 이벤트 연결
  attachAudioEvent() {
    if (this.exampleAudioButton && this.exampleAudio) {
      this.exampleAudioButton.addEventListener("click", () => {
        this.playExampleAudio();
      });
    }
  }

  // 문장 길이에 따라 폰트 크기 조정
  adjustFontSize() {
    const sentence = this.sentence;
    // 슬래시(/)와 띄어쓰기를 포함한 전체 길이 계산
    const totalLength = sentence.length;

    if (totalLength >= 16) {
      // .option 폰트 크기 조정
      const options = document.querySelectorAll(".option");
      options.forEach((option) => {
        option.style.fontSize = "min(5.52cqh, 3.8rem)";
      });

      // .sentence 폰트 크기 조정
      const sentenceElement = document.querySelector(".sentence");
      sentenceElement.style.fontSize = "min(5.81cqh, 4rem)";

      // .sentence 폰트 크기 조정
      const optionsElement = document.querySelector(".options");
      optionsElement.style.gap = "min(2.91cqh, 2rem)";
    }
  }

  // 예제 오디오 재생
  playExampleAudio() {
    if (!this.exampleAudio) return;

    // 재생 중이면 처음부터 다시 재생
    this.exampleAudio.currentTime = 0;
    this.exampleAudio.play();
  }

  // 옵션 클릭 처리
  handleOptionClick(e) {
    if (this.isPlaying) return; // 효과음 재생 중에는 클릭 방지

    const clickedButton = e.currentTarget;
    if (clickedButton.disabled) return;

    const clickedWord = clickedButton.dataset.word;

    // currentIndex가 가리키는 단어가 fixedWords에 있으면 다음 단어로 이동
    while (
      this.currentIndex < this.words.length &&
      this.fixedWords.includes(this.words[this.currentIndex])
    ) {
      this.currentIndex++;
    }

    const correctWord = this.words[this.currentIndex];

    if (clickedWord === correctWord) {
      this.handleCorrect(clickedButton);
    } else {
      this.handleWrong(clickedButton);
    }
  }

  // 정답 처리
  handleCorrect(button) {
    this.isPlaying = true;

    // 클릭한 옵션에 active 클래스 추가
    button.classList.add("option--active");

    // 나머지 옵션들에 disable 클래스 추가
    const allOptions = document.querySelectorAll(".option");
    allOptions.forEach((option) => {
      if (option !== button) {
        option.classList.add("option--disable");
      }
    });

    // 정답 효과음 재생
    this.correctSound.currentTime = 0;
    this.correctSound.play();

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
    const targetBlank =
      document.querySelectorAll(".sentence__blank")[this.currentIndex];
    const targetRect = targetBlank.getBoundingClientRect();

    // 이동할 거리 계산
    const deltaX = targetRect.left - buttonRect.left;
    const deltaY = targetRect.top - buttonRect.top;

    // 목표 스타일
    const targetStyles = window.getComputedStyle(targetBlank);

    // transform으로 이동
    requestAnimationFrame(() => {
      clone.style.transition = "all 0.5s ease";
      clone.style.transform = `translate(${deltaX}px, ${deltaY}px)`;
      clone.style.width = targetStyles.width;
      clone.style.height = targetStyles.height;
      clone.style.fontSize = targetStyles.fontSize;
      clone.style.padding = targetStyles.padding;
    });

    this.currentIndex++;

    // 매칭된 버튼을 투명하게 설정
    button.classList.add("option--theme--transparent");

    // 애니메이션 완료 후 처리
    setTimeout(() => {
      // 클론 삭제
      clone.remove();

      // 목표 blank에 색상 적용
      targetBlank.classList.add("sentence__blank--filled");

      // 추가된 클래스들 모두 제거
      button.classList.remove("option--active");
      allOptions.forEach((option) => {
        option.classList.remove("option--disable");
      });

      this.isPlaying = false;

      // fixedWords를 제외한 모든 버튼이 매칭되었는지 확인
      const totalAnswerable = this.words.filter(
        (word) => !this.fixedWords.includes(word)
      ).length;
      const answeredCount = document.querySelectorAll(
        ".option--theme--transparent"
      ).length;

      if (answeredCount === totalAnswerable) {
        setTimeout(() => {
          this.showCompletionFeedback();
        }, 500);
      }
    }, 500);
  }

  // 완료 피드백 표시 후 마무리
  // 완료 피드백 표시 후 마무리
  showCompletionFeedback() {
    // 예제 오디오가 재생 중이면 정지
    if (this.exampleAudio && !this.exampleAudio.paused) {
      this.exampleAudio.pause();
      this.exampleAudio.currentTime = 0;
    }

    // 모든 blank에 flex: none 설정
    const blanks = document.querySelectorAll(".sentence__blank");
    blanks.forEach((blank) => {
      blank.style.flex = "none";
    });

    const img = this.createFeedbackImage();

    // 정답 효과음이 끝난 후 처리
    this.correctSound.addEventListener(
      "ended",
      () => {
        this.removeFeedbackImage(img);

        // 예제 오디오가 있으면 재생 후 완료, 없으면 바로 완료
        if (this.exampleAudio) {
          this.exampleAudio.currentTime = 0;
          this.exampleAudio.play();

          this.exampleAudio.addEventListener(
            "ended",
            () => {
              const completion = new QuizCompletion();
              completion.handleCompletion();
            },
            { once: true }
          );
        } else {
          const completion = new QuizCompletion();
          completion.handleCompletion();
        }
      },
      { once: true }
    );
  }

  // 피드백 이미지 생성
  createFeedbackImage() {
    const img = document.createElement("img");
    img.src = this.imagePath.correct;
    img.alt = "정답";
    this.feedbackMark.appendChild(img);
    return img;
  }

  // 피드백 이미지 제거
  removeFeedbackImage(img) {
    if (img && img.parentNode) {
      img.remove();
    }
  }

  // 오답 처리
  handleWrong(button) {
    this.isPlaying = true;

    // 클릭한 옵션에 active 클래스 추가
    button.classList.add("option--active");

    // 나머지 옵션들에 disable 클래스 추가
    const allOptions = document.querySelectorAll(".option");
    allOptions.forEach((option) => {
      if (option !== button) {
        option.classList.add("option--disable");
      }
    });

    // 오답 표시
    button.classList.add("option--wrong");

    // 오답 효과음 재생
    this.wrongSound.play();

    // 효과음 종료 후 처리
    this.wrongSound.addEventListener(
      "ended",
      () => {
        // 추가된 클래스들 모두 제거
        button.classList.remove("option--wrong");
        button.classList.remove("option--active");
        allOptions.forEach((option) => {
          option.classList.remove("option--disable");
        });
        this.isPlaying = false;
      },
      { once: true }
    );
  }
}
