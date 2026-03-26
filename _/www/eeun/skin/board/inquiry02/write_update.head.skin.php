<?
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

$wr_homepage = "$wr_h_1|$wr_h_2|$wr_h_3|$wr_h_4";
$sql  = " update $write_table set wr_homepage = '$wr_homepage' where wr_id = '$wr_id' ";
sql_query($sql);

$wr_1 = "$wr_1_1|$wr_1_2|$wr_1_3|$wr_1_4|$wr_1_5";
$sql1  = " update $write_table set wr_1 = '$wr_1' where wr_id = '$wr_id' ";
sql_query($sql1);

$wr_2 = "$wr_2_1|$wr_2_2|$wr_2_3|$wr_2_4|$wr_2_5";
$sql2  = " update $write_table set wr_2 = '$wr_2' where wr_id = '$wr_id' ";
sql_query($sql2);


$wr_6 = "$wr_6_1|$wr_6_2";
$sql6 = " update $write_table set wr_6 = '$wr_6' where wr_id = '$wr_id' ";
sql_query($sql6);

// check1 처리

// check2 처리 - 기타 입력값 병합
$check2_array = $_POST['check2'];
if (in_array('기타', $check2_array) && !empty($_POST['wr_7_etc_text'])) {
    // '기타'를 '기타: 입력값' 형태로 변경
    $key = array_search('기타', $check2_array);
    $check2_array[$key] = '기타: ' . $_POST['wr_7_etc_text'];
}
$wr_7 = implode(', ', $check2_array);

// wr_4, wr_7 업데이트

$sql7 = " update $write_table set wr_7 = '$wr_7' where wr_id = '$wr_id' ";
sql_query($sql7);

?>
