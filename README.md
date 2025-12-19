# 초등 문법이 쓰기다 스타터 - 영어 퀴즈 웹 애플리케이션

잉글리시버스에서 제공하는 초등학생용 영어 문법 학습 퀴즈 시스템입니다.

## 프로젝트 구조

```
github/
├── index.php              # 메인 진입점
├── conf/
│   └── _conset.inc.php    # 설정 및 변수 초기화
├── contents/              # 페이지별 콘텐츠
│   ├── _index.php         # 챕터 선택 화면
│   ├── _quiz.php          # 퀴즈 메인 페이지
│   ├── _result.php        # 결과 화면
│   ├── _sub_quiz_A-*.php  # 퀴즈 유형 A 템플릿
│   ├── _sub_quiz_B-*.php  # 퀴즈 유형 B 템플릿
│   ├── _sub_quiz_C-*.php  # 퀴즈 유형 C 템플릿
│   ├── _sub_quiz_D-*.php  # 퀴즈 유형 D 템플릿
│   └── _sub_script_*.php  # 스크립트 로더
├── js/
│   ├── QuizOX.js          # O/X 선택형 퀴즈 로직
│   ├── SentenceQuiz.js    # 문장 배열 퀴즈 로직
│   └── QuizCompletion.js  # 퀴즈 완료 처리
├── css/
│   ├── base.css           # 기본 스타일, 폰트, 레이아웃
│   ├── index.css          # 인덱스 페이지 스타일
│   └── doc/               # 문서별 스타일
├── audio/
│   ├── correct.wav        # 정답 효과음
│   ├── wrong.wav          # 오답 효과음
│   └── sentence/          # 문장 읽기 오디오 (mp3)
├── font/                  # 웹폰트
├── images/                # 이미지 리소스
└── modules/               # 공통 헤더/레이아웃 모듈
```

## 주요 기능

### 퀴즈 유형

| 유형 | 설명 |
|------|------|
| A | 이미지 보고 정답 선택 (OX형) |
| B | 텍스트 기반 선택형 |
| C | 번역 선택형 |
| D | 문장 배열하기 (단어들을 올바른 순서로 배치) |

### JavaScript 클래스

- **QuizOX**: 선택형 퀴즈 처리, 정답 시 애니메이션 효과
- **SentenceQuiz**: 문장 단어 배열 퀴즈, 드래그 & 배치 애니메이션
- **QuizCompletion**: 퀴즈 완료 후 다음 단계 이동 처리

### 콘텐츠 구성

- Book 1: 7개 챕터
- Book 2: 6개 챕터

## URL 파라미터

| 파라미터 | 설명 | 예시 |
|----------|------|------|
| `t` | 타입 | 20 |
| `s` | 시리즈 | 2010 |
| `b` | 책 ID | 2010020101 |
| `c` | 챕터 번호 | 1 |
| `n` | 문제 번호 | 1 |
| `p` | 페이지 | quiz, result |

### URL 예시

```
# 챕터 선택 화면
https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101

# 퀴즈 화면
https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&c=1&p=quiz&n=1

# 결과 화면
https://quiz.englishbus.co.kr/?t=20&s=2010&b=2010020101&c=1&p=result
```

## UI 특징

- **테마 색상**: 책 번호에 따른 테마 색상 자동 변경
  - Book 1: 핑크 계열 (#e4007f)
  - Book 2: 민트 계열 (#00948d)
- **반응형**: 가로 모드 전용 (세로 모드 시 회전 안내 표시)
- **피드백**: 정답/오답 효과음 및 시각적 애니메이션
- **애니메이션**: Lottie 애니메이션 지원

## 기술 스택

| 구분 | 기술 |
|------|------|
| Backend | PHP |
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Database | MySQL |
| 애니메이션 | Lottie |

### 사용 폰트

- **영어**: Wanted Sans
- **한글**: NanumSquareRound, Pretendard

## 데이터베이스

퀴즈 데이터는 `book_quiz_egfws_data` 테이블에서 조회합니다.

### 주요 컬럼

- `b_id`: 책 ID
- `chapter`: 챕터 번호
- `quiz_idx`: 퀴즈 인덱스
- `type`: 퀴즈 유형 (A-1, A-2, B-1, D-1 등)
- `direction`: 지시문
- `question`: 문제
- `question_sub`: 보조 문제 (문장 등)
- `answer`: 정답
- `wrong_answer`: 오답

## 라이선스

이 프로젝트는 잉글리시버스의 자산입니다.
