<?
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

$https_url = ".";
if($is_admin)
{
    goto_url("{$https_url}/write.php?bo_table=$bo_table&w=u&wr_id=$wr_id&page=$page" . $qstr);
}else
{
    alert("접수가 완료되었습니다.","{$https_url}/write.php?bo_table=$bo_table" . $qstr);
}

?>