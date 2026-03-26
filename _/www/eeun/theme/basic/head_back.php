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
?>
 <link rel="stylesheet" href="../../inc_html/css/style.css">
    <link rel="stylesheet" href="../../inc_html/css/common.css">
    <!-- <script type="text/javascript" src="./js/jquery-1.7.2.min.js"></script>
    <script type="text/javascript" src="./js/jquery.min.js"></script> -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="../../inc_html/js/kwicks.js"></script>
    <script src="../../inc_html/js/app.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css"/>
</head>
<body id="sub">
    <?php include_once("../../inc_html/inc_Top_proc.php"); ?>
    <div class="location" id="sub1">
    <?php if($bo_table=="A") { ?>
        <div class="banner">
            <div class="txt">
                <strong>수강신청</strong>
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
                    <strong>수강신청</strong>
                </div>
            </div>
            
        </div>
        <div class="container">
            <div class="inner">

    <?} else if($bo_table=="B") {?>
        <div class="banner">
            <div class="txt">
                <strong>커뮤니티</strong>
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
                    <strong>뉴스&미디어</strong>
                </div>
            </div>
            
        </div>
        <div class="container">
            <div class="inner">
                
    <?} else if($bo_table=="C") {?>
        <div class="banner">
            <div class="txt">
                <strong>커뮤니티</strong>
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
                    <strong>수강후기</strong>
                </div>
            </div>
            
        </div>
        <div class="container">
            <div class="inner">

    <?} else if($bo_table=="W") {?>
        <div class="banner">
            <div class="txt">
                <strong>수강문의</strong>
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
                    <strong>수강문의</strong>
                </div>
            </div>
            
        </div>
        <div class="container">
            <div class="inner">

    <?} 

