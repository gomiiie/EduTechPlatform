<?php
session_start();

if (isset($_SESSION["email"]) && isset($_SESSION["role"])) {
    $role = $_SESSION["role"];

    if ($role === "student") {
        header("Location: ../../student/view/student_dashboard.php");
        exit;
    } elseif ($role === "instructor") {
        header("Location: ../../instructor/view/instructor_dashboard.php");
        exit;
    } elseif ($role === "admin") {
        header("Location: ../../admin/view/admin_dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>EduTech</title>
        <link rel="stylesheet" href="../../css/homepage.css">
    </head>
    <body>

        <div id = "header">
            <h1>EduTech</h1>
        </div>

        <nav>
            <a href = "#" class = "active">Home</a>
            <a href = "#courses">Courses</a>
            <a href = "#categories">Categories</a>
            <a href = "#join">Join Us</a>
            <a href = "#why">Why EduTech</a>
            <a href = "login.php">Login</a>
        </nav>

        <div id = "main">
            <h2>Learn Anything, Anytime</h2>
            <p class = "intro">Thousands of lessons, quizzes, and courses from expert instructors, all in one place.</p>
            
            <div class = "button-group">
                <a href = "../../student/view/registration_student.php" class = "buttons">Get Started</a>
                <a href = "login.php" class = "buttons">Login</a>
            </div>
            <br id = "courses">

            <h2>Featured Courses</h2>
            <div class = "card-row">
                <div class = "card">
                    <img src = "../../images/course.jpeg" width="230px">
                    <h3>Web Development Basics</h3>
                    <p>Alan Turing</p>
                    <p>4.89 stars (5,678)</p>
                    <p>Beginner ($19)</p>
                </div>
            
                <div class = "card">
                    <img src = "../../images/course.jpeg" width="230px">
                    <h3>C# Basics</h3>
                    <p>Alan Turing</p>
                    <p>4.7 stars (1,234)</p>
                    <p>Beginner ($19)</p>
                </div>
                <div class = "card">
                    <img src = "../../images/course.jpeg" width="230px">
                    <h3>Java Basics</h3>
                    <p>Alan Turing</p>
                    <p>5.0 stars (234)</p>
                    <p>Beginner ($19)</p>
                </div>
            </div>

            <center><button id = "courseBtn" class = "buttons">View All Courses</button></center>
            <br>

            <h2 id = "join">Join as</h2>

            <div class = "card-row">

                <div class = "reg-card">
                    <h3>Student</h3>
                    <p>Browse courses, enroll, learn, take quizzes, and track your progress.</p>
                    <a href = "../../student/view/registration_student.php">Sign up as Student -></a>
                </div>
                <div class = "reg-card">
                    <h3>Instructor</h3>
                    <p>Create courses, add lessons, and share your knowledge and experience.</p>
                    <a href = "../../instructor/view/instructor_registration.php">Sign up as Instructor -></a>
                </div>
                <div class = "reg-card">
                    <h3>Admin</h3>
                    <p>Manage users, approve courses, and oversee the platform.</p>
                    <a href = "../../admin/view/admin_registration.php">Admin Registration -></a>
                </div>
                <div class = "reg-card">
                    <h3>Customer Support</h3>
                    <p>Help users by handling tickets, providing support and managing FAQs.</p>
                    <a href = "../../customer_support/view/customer_support_agent_registration.php">Support Registration -></a>
                </div>

            </div>
            <br>
            <br>
            <h2 id = "categories">Popular Categories</h2>
            <div class = "card-row">
                <p class = "categ-card">Programming</p>
                <p class = "categ-card">Design</p>
                <p class = "categ-card">Business</p>
                <p class = "categ-card">Science</p>
            </div>
        </div>

        <br>

        <div id = "footer">
            <p>© 2026 EduTech. All rights reserved.</p>
        </div>


    </body>
</html>

