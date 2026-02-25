<?php
function getEvent(): mysqli_result|bool
{
    $conn = getConnection();
    $sql = 'select * from EVENTS';
    $result = $conn->query($sql);
    $conn->close();
    return $result;
}

function getEventByKeyword(string $keyword): mysqli_result|bool
{
    $conn = getConnection();
    $sql = 'select * from EVENTS where event_name like ?';
    $stmt = $conn->prepare($sql);
    $keyword = "%" . $keyword . "%";
    $stmt->bind_param('s',$keyword);
    $res = $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}
// ประมวลผลก่อนแสดงผลหน้า
$result = [];
$keyword = $_POST['keyword'] ?? '';
if ($keyword == '') {    
    // ดึงข้อมูลนักเรียนทั้งหมด
    $result = getEvent();
}else {
    // // ค้นหาข้อมูลนักเรียนตามคำค้นหา
    $result = getEventByKeyword($keyword);

}
renderView('home', ['title' => 'Event','result' => $result]);