<html>

<head></head>

<body>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->
    <header>
        <h1>Event System</h1>
    </header>
    <nav>
        <a href="/">Home</a>
        <a href="/login">login</a>
        <a href="/reg_user">reg</a>
    </nav>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->

    <!-- ส่วนแสดงผลหลักของหน้า -->
    <main>
        <h1>Reg สมัครเป็นผู้ใช้</h1>
        <form action="reg_user" method="POST">
                Username: <input type="text" name="username"><br>
                Email: <input type="email" name="email"><br>
                Password: <input type="password" name="password"><br>
                Gender: <select name="gender" id="gender">
                    <option value="male">ชาย</option>
                    <option value="female">หญิง</option>
                </select><br>
                Birthdate: <input type="date" name="birthdate"><br>
                Province: <input type="text" name="province"><br>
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