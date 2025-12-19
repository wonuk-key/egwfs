<!DOCTYPE html>
<html lang="ko">

<?
	include INCLUDE_PATH ."/modules/_html_head.php";
?>

  <body>
    <div class="wrap" data-book-number="<?=$book?>">
<?
	include INCLUDE_PATH ."/modules/_header_index.php";
?>
      <div class="wrap__contain">
<?
	include INCLUDE_PATH ."/modules/_header_sub.php";
?>
        <h1 class="ttl">
          <img
            src="<?=DEFAULT_PATH?>/images/index/ttl--book<?=$book?>.png"
            alt="초등 첫 영문법, 이제 쓸 수 있어요! 문법이 쓰기다 Starter1"
          />
        </h1>
        <section class="chapter">
          <h2 class="chapter__ttl" lang="en">Chapter</h2>
          <div class="chapter-list">
<?
  for ($i=1;$i<=$chapterCnt;$i++) {
?>
            <a href="/?t=<?=$t?>&s=<?=$s?>&b=<?=$b?>&c=<?=$i?>&p=quiz" class="chapter-list__item" lang="en"><?=$i?></a>
<?
  }
?>
          </div>
        </section>
      </div>
    </div>
  </body>
</html>