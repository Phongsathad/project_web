<html>

<head></head>

<body>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->
    <header>
        <h1>Event System</h1>
    </header>
    <nav>
        <a href="reg_user">register</a>
    </nav>
    <!-- Header และ Footer อาจแยกออกเป็นไฟล์แยกต่างหากได้ -->

    <!-- ส่วนแสดงผลหลักของหน้า -->
    <main>
        <h1>Login</h1>
        <section>
            <form action="login" method="post">
                <!-- <label for="User Name">Name</label><br> 
                <input type="user_name" name="user_name" id="user_name" /><br>-->
                
                <label for="name">Email</label><br>
                <input type="email" name="email" id="email" /><br>

                <label for="Password">Password</label><br>
                <input type="password" name="password" id="password" /><br>
                
                <button type="submit">Login</button>
            </form>
        </section>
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