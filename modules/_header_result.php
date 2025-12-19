      <!-- 헤더 -->
      <header class="header">
        <div class="header__contain">
          <!-- 타이틀 -->
          <h1 class="header__ttl">정답확인</h1>
          <!-- 프로그래스 -->
          <div class="score" lang="en">
            <span class="score__correct">7</span>
            /
            <span class="score__total"><?=$totalCnt?></span>
          </div>
          <div class="utility">
            <a href=""/?t=<?=$t?>&s=<?=$s?>&b=<?=$b?>&c=<?=$c?>&p=quiz" class="utility__item utility__item--restart">
              다시 풀기
            </a>
            <a href=""/?t=<?=$t?>&s=<?=$s?>&b=<?=$b?>" class="utility__item utility__item--home">
              처음으로
            </a>
          </div>
        </div>
      </header>