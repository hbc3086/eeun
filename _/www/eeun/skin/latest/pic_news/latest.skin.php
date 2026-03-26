<?php
if (!defined('_GNUBOARD_')) exit;
?>

<?php for ($i=0; $i<count($list); $i++) { ?>
  <div class="swiper-slide">
    <a href="<?php echo $list[$i]['href']; ?>" class="news-card">

      <?php
      // 썸네일 우선: 게시글에 첨부된 이미지가 있으면 사용
      // get_list_thumbnail()은 G5 기본 함수이며, 환경에 따라 lib 포함이 필요할 수 있음
      $thumb = null;
      if (function_exists('get_list_thumbnail')) {
          $thumb = get_list_thumbnail($bo_table, $list[$i]['wr_id'], 800, 500, false, true);
      }

      $bg = '';
      if ($thumb && !empty($thumb['src'])) {
          $bg = $thumb['src'];
      } else {
          // 첨부 이미지가 없을 때의 기본 이미지(원하시는 경로로 교체)
          $bg = G5_URL.'/images/news_default.jpg';
      }
      ?>

      <div class="news-card-img" style="background-image:url('<?php echo $bg; ?>')"></div>

      <div class="news-card-content">
        <h3 class="news-card-title"><?php echo $list[$i]['subject']; ?></h3>

        <?php if (!empty($list[$i]['wr_content'])) { ?>
          <p class="news-card-desc">
            <?php
              // 내용 요약(HTML 태그 제거 후 일부만)
              $content = strip_tags($list[$i]['wr_content']);
              $content = preg_replace('/\s+/', ' ', $content);
              echo mb_substr($content, 0, 90, 'utf-8') . '…';
            ?>
          </p>
        <?php } else { ?>
          <p class="news-card-desc"><?php echo $list[$i]['subject']; ?></p>
        <?php } ?>

        <div class="news-card-date">
          <?php echo date('Y.m.d', strtotime($list[$i]['datetime'])); ?>
        </div>
      </div>

    </a>
  </div>
<?php } ?>
