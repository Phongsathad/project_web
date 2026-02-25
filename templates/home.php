<html>

<head></head>

<body>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->
<?php include 'header.php' ?>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->

    <!-- ส่วนแสดงผลหลักของหน้า -->
    <main>
        <h1>ค้นหากิจกรรม</h1>
        <form action="home" method="post">
            <input type="text" name="keyword" />
            <button type="submit">Search</button>
        </form>
       <?php
        if ($data['result'] != []) {
	        while ($row = $data['result']->fetch_object()) {
	        ?>
	            ชื่อ :<?= $row->event_name   ?>
                รายละเอียด :<?= $row->description ?>
                สถานที่ :<?= $row->location         ?>
                วันเริ่ม :<?= $row-> start_date   ?>
                วันสื้นสุด :<?= $row-> end_date ?>
                จำนวนคน :<?= $row-> max_participants  ?><br>
	     <?php
	        }
        }
        ?>
    </main>
    </main>
    <!-- ส่วนแสดงผลหลักของหน้า -->

    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->
    <footer>
        <p>
            &copy; <?= date('Y') ?>. All rights reserved by Aj.M.
        </p>
    </footer>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->
</body>

</html>