<?php include "../../control/student_profile_control.php"; ?>
<!DOCTYPE html>
<html>
    <head>
        <title>EduTech - Student Dashboard</title>
        <link rel = "stylesheet" href = "../../css/dashboard_student.css">
    </head>
    <body>

        <div id = "header">
            <h1>EduTech</h1>
        </div>

        <nav>
            <a href = "dashboard_student.php" class = "active">Dashboard</a>
            <a href = "#courses">My Courses</a>
            <a href = "#wishlist">Wishlist</a>
            <a href = "student_profile.php">Profile</a>
            <a href = "../../control/logout_control.php">Logout</a>
        </nav>

        <div id = "main">

            <h2>Welcome back, <?php echo htmlspecialchars($name); ?>!</h2>

            <div class = "card-row">
                <div class = "card">
                    <h3>Enrolled Courses</h3>
                    <p>3</p>
                </div>
                <div class = "card">
                    <h3>Completed Courses</h3>
                    <p>1</p>
                </div>
                <div class = "card">
                    <h3>Quizzes Taken</h3>
                    <p>5</p>
                </div>
                <div class = "card">
                    <h3>Wishlist</h3>
                    <p>2</p>
                </div>
            </div>

            <h2 id = "courses">My Courses</h2>
            <div class = "card-row">
                <div class = "card">
                    <h3>Web Development Basics</h3>
                    <p>Progress: 60%</p>
                </div>
                <div class = "card">
                    <h3>Introduction to Graphic Design</h3>
                    <p>Progress: 25%</p>
                </div>
                <div class = "card">
                    <h3>Business Fundamentals</h3>
                    <p>Progress: 100%</p>
                </div>
            </div>

            <h2 id = "wishlist">Wishlist</h2>
            <div class = "card-row">
                <div class = "card">
                    <h3>Intro to Data Science</h3>
                    <p>Beginner</p>
                </div>
                <div class = "card">
                    <h3>Digital Marketing 101</h3>
                    <p>Beginner</p>
                </div>
            </div>

        </div>

        <div id = "footer">
            <p>&copy; 2026 EduTech. All rights reserved.</p>
        </div>

    </body>
</html>