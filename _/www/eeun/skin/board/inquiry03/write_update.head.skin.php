<?
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

$wr_homepage = "$wr_h_1|$wr_h_2|$wr_h_3|$wr_h_4";
$sql  = " update $write_table set wr_homepage = '$wr_homepage' where wr_id = '$wr_id' ";
sql_query($sql);

$wr_1 = "$wr_1_1|$wr_1_2|$wr_1_3|$wr_1_4|$wr_1_5";
$sql1  = " update $write_table set wr_1 = '$wr_1' where wr_id = '$wr_id' ";
sql_query($sql1);

$sql5 = " update $write_table set wr_5 = '$wr_5' where wr_id = '$wr_id' ";
sql_query($sql5);

$sql7 = " update $write_table set wr_7 = '$wr_7' where wr_id = '$wr_id' ";
sql_query($sql7);


$wr_6 = "$wr_6_1|$wr_6_2";
$sql6 = " update $write_table set wr_6 = '$wr_6' where wr_id = '$wr_id' ";
sql_query($sql6);

// check1 처리
$wr_4 = implode(', ', $_POST['check1']);


// wr_4, wr_7 업데이트
$sql4 = " update $write_table set wr_4 = '$wr_4' where wr_id = '$wr_id' ";
sql_query($sql4);


?>
