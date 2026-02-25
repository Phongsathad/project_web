<?php
// 1. ฟังก์ชันสำหรับบันทึกข้อมูลลงฐานข้อมูล
function insertEvent($events): bool
{
    $conn = getConnection();
    if ($conn === null) return false;

    // ดึง user_id จาก Session (ที่เราเก็บค่าไว้ตอน Login)
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) return false;

    $sql = 'INSERT INTO EVENTS (user_id, event_name, description, location, start_date, end_date, max_participants) 
            VALUES (?, ?, ?, ?, ?, ?, ?)';
    
    $stmt = $conn->prepare($sql);

    // ผูกค่าตามลำดับใน SQL: i (int), s (string), i (int)
    // ลำดับ: user_id(i), name(s), desc(s), loc(s), start(s), end(s), max(i), created_by(i)
    $stmt->bind_param('isssssi',
        $user_id,
        $events['event_name'],
        $events['description'],
        $events['location'],
        $events['start_date'],
        $events['end_date'],
        $events['max_participants'],
    );

    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// 2. ส่วนประมวลผลเมื่อมีการ POST ข้อมูลมา
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ตรวจสอบเบื้องต้นว่า Login อยู่หรือไม่
    if (!isset($_SESSION['user_id'])) {
        header('Location: /login');
        exit;
    }

    $events = [
        'event_name'       => $_POST['event_name'] ?? '',
        'description'      => $_POST['description'] ?? '',
        'location'         => $_POST['location'] ?? '',
        'start_date'       => $_POST['start_date'] ?? '',
        'end_date'         => $_POST['end_date'] ?? '',
        'max_participants' => (int)($_POST['max_participants'] ?? 0),
    ];

    if (insertEvent($events)) {
        // บันทึกสำเร็จ ส่งไปหน้า home
        header('Location: /home');
        exit;
    } else {
        $conn = getConnection();
        $error = "ไม่สามารถบันทึกข้อมูลได้: " . $conn->error;
    }

}else{
   renderView('create_event');
}