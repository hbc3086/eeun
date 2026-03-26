<?
include_once("_common.php");

@extract($_GET);
@extract($_POST);
@extract($_SERVER);

if ($sub == "1")		$imgSub = "sub1";
if ($sub == "2")		$imgSub = "sub2";
if ($sub == "3")		$imgSub = "sub3";
if ($sub == "4")		$imgSub = "sub4";
if ($sub == "5")		$imgSub = "sub5";
if ($sub == "6")		$imgSub = "sub6";
if ($sub == "7")		$imgSub = "sub7";
if ($sub == "8")		$imgSub = "sub8";
if ($sub == "9")		$imgSub = "sub9";
if ($sub == "10")		$imgSub = "sub10";

?>
<!DOCTYPE html>
<html lang="KO-KR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/common.css">
    <!-- <script type="text/javascript" src="./js/jquery-1.7.2.min.js"></script>
    <script type="text/javascript" src="./js/jquery.min.js"></script> -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="./js/kwicks.js"></script>
    <script src="./js/app.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css"/>
    <link rel="shortcut icon" href="https://eeunspeechlab.com/favicon.ico" type="image/x-icon">
    <link rel="icon" href="https://eeunspeechlab.com/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="https://eeunspeechlab.com/favicon.ico">
    <!-- <meta name="naver-site-verification" content="b5332890be597dfd106baf2708db7b97a6b5f0f2" /> -->
    <meta name="naver-site-verification" content="e629453a54b3221226d2c8df07f9e752ff0ce128" />


    <title>이은스피치랩</title>
    <meta name="title" content="이은스피치랩" />
    <meta name="description" content="이은스피치랩은 기업의 CEO 및 임원과 일반 직장인을 대상으로 스피치, 조직 커뮤니케이션 역량 강화를 위한 프리미엄 교육기관으로 개인·기업·기관 맞춤형 스피치 코칭과 강의를 제공합니다." />
    <meta name="robots" content="index,follow">

    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://eeunspeechlab.com/" />
    <meta property="og:title" content="이은스피치랩" />
    <meta property="og:description" content="이은스피치랩은 기업의 CEO 및 임원과 일반 직장인을 대상으로 스피치, 조직 커뮤니케이션 역량 강화를 위한 프리미엄 교육기관으로 개인·기업·기관 맞춤형 스피치 코칭과 강의를 제공합니다." />
    <meta property="og:image" content="../images/thumbnail_logo.png" />