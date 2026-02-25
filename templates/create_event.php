<html>

<head></head>

<body>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->
<?php include 'header.php' ?>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->

    <!-- ส่วนแสดงผลหลักของหน้า -->
    <main>
        <h1>สร้างกิจกรรม</h1>
       <form action="create_event" method="POST">
                Eventname: <input type="text" name="event_name"><br>
                Description: <input type="text" name="description"><br>
                Location: <input type="text" name="location"><br>
                Start_Date: <input type="date" name="start_date"><br>
                End_Date: <input type="date" name="end_date"><br>
                Max_Participants: <input type="number" name="max_participants"><br>
                <button type="submit">Register</button>
        </form>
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