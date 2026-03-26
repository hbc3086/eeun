<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    define('G5_IS_COMMUNITY_PAGE', true);
    include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
    return;
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');


if($bo_table=="A") {
  $sub = "2";
  $catagory = "상담신청";
  $title = "수강신청";  
}else if($bo_table=="B") {
  $sub = "2";
  $catagory = "상담신청";
  $title = "수강문의";
}else if($bo_table=="C") {
  $sub = "2";
  $catagory = "상담신청";
  $title = "기관·기업 교육 문의";
}else if($bo_table=="D") {
  $sub = "2";
  $catagory = "커뮤니티";
  $title = "뉴스&미디어";
}else if($bo_table=="E") {
  $sub = "2";
  $catagory = "커뮤니티";
  $title = "수강후기";
}else if($bo_table=="W") {
  $sub = "2";
  $catagory = "수강문의";
  $title = "수강문의";  
}else {
  $sub = "5";
  $catagory = "MEMBER";
  $title = "MEMBER";
}

?>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user_scalable=no">
 <link rel="stylesheet" href="../../inc_html/css/style.css">
    <link rel="stylesheet" href="../../inc_html/css/common.css">
    <!-- <script type="text/javascript" src="./js/jquery-1.7.2.min.js"></script>
    <script type="text/javascript" src="./js/jquery.min.js"></script> -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="../../inc_html/js/kwicks.js"></script>
    <script src="../../inc_html/js/app.js"></script>
    <script src="../../inc_html/js/menu.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css"/>
    <link rel="shortcut icon" href="https://eeunspeechlab.com/favicon.ico" type="image/x-icon">
</head>


<body id="sub">
    <?php include_once("../../inc_html/inc_Top_proc.php"); ?>
    <?php include_once("../../inc_html/menu_proc.php"); ?>
    <div class="location" id="sub1">

        <div class="banner sub5">
            <div class="txt">
                <strong><?=$catagory?></strong>
                <!-- <p>
                    <span>기업교육</span>
                    Corporate Speech &<br>
                    Communication Training
                </p> -->
            </div>
        </div>
        <div class="nav">
            <div class="inner board">
                <div class="title">
                    <strong><?=$title?></strong>
                </div>
            </div>
            
        </div>
        <div class="container">
            <div class="inner">
