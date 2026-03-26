<?
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

$https_url = ".";
if($is_admin)
{
    goto_url("{$https_url}/write.php?bo_table=$bo_table&w=u&wr_id=$wr_id&page=$page" . $qstr);
}else
{
    alert("수강 신청이 완료되었습니다.\\n\\n담당 코치가 24시간 이내에 연락드려\\n수강 일정과 개강 안내를 도와드릴 예정입니다.\\n\\n문의: 02-720-5805 / contact@eeunspeechlab.com\\n“이은스피치랩과 함께, 자신감 있는 말의 여정을 시작하세요.”","{$https_url}/write.php?bo_table=$bo_table" . $qstr);
}

?>