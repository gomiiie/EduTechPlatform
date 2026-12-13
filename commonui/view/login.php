<?php include "../../control/login_control.php"?>
<!DOCTYPE html>

<html>
    <head>
        <title>EduTech - Login</title>
        <link rel="stylesheet" href="../../css/login.css">
        <script src = "../js/login.js" defer></script>
    </head>
    <body>
        <div id = "header">
            <h1>EduTech</h1>
        </div>
        
        <div id = "main">
            <br>
            <h2 class = "center low-top-margin">Login</h2>
            <p class = "center low-top-margin">Back to learn some more? Please enter your login details to access your account. </p>
            <?php
            if (!empty($errors)) {
                echo '<div class="error-box"><ul>';
                foreach ($errors as $error) {
                    echo "<li>" . htmlspecialchars($error) . "</li>";
                }
                echo "</ul></div>";
            }
            ?>
            <form name = "login" action = "" method = "post" onsubmit="return validateForm()">
                <fieldset>
                    <div class = "form-group">
                        <label>User Type:</label>
                        <select name = "userType" id = "userTypeSelect" class = "fillup center">
                            <option value=""> -- Select User Type -- </option>
                            <option value="Student">Student</option>
                            <option value="Instructor">Instructor</option>
                            <option value="Admin">Admin</option>
                            <option value="Customer Support">Customer Support</option>
                        </select>
                        <p id = "typeError" class = "error"></p>
                    </div>

                    <div class = "form-group">
                        <label for="email">Email:</label>
                        <input name = "email" id = "emailBox" type="text" class = "fillup" size="30" placeholder="Enter your email">
                        <p id = "emailError" class = "error"></p>
                    </div>

                    <div class = "form-group">
                        <label for="password">Password:</label>
                        <input id = "pwBox" type="password" class = "fillup" id="password" name="password" size="30">
                        <p id = "pwError" class = "error"></p>
                    </div>
                </fieldset>

                <div class = "button-group">
                    <input name = "submit" type="submit" class = "buttons" value="Login">
                    <input type="reset" class = "buttons" value="Clear Form">
                    <a class = "buttons" href="homepage.php">Go Back</a>
                </div>
            </form>
        </div>

        <p id = "footer">© 2026 EduTech. All rights reserved.</p>
    </body>
</html>