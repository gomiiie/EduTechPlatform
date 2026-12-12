<?php include "../../control/studentreg_control.php"?>

<!DOCTYPE html>
<html>
    <head>
        <title>Student Registration</title>
        <link rel="stylesheet" href="../../css/student_registration.css">
    </head>
    <body>
        <h1 class="center">EduTech Platform</h1>
        <h2 class="center">Sign up as a student</h2>
        <p class="center" id="headerpara">Access a wide variety of courses from experienced instructors</h2>
        <?php 
        if (!empty($errors)) {
            echo '<div class = "error-box"><ul>';
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            } 
            echo "</ul></div>";
        }
        ?>
        <form action="../../commonui/view/login_success_message.html" method = "post" onsubmit="return validateForm()">
            <fieldset>
                <legend>Account Information</legend>
                    <div class = "form-group">
                        <label>Full Name</label>
                        <input name = "name" id = "nameBox" type = "text">
                        <p id = "nameError" class = "error"></p>
                    </div>
                    <div class = "form-group">
                        <label>Email</label>
                        <input name = "email" id = "emailBox" type = "email">
                        <p id = "emailError" class = "error"></p>
                    </div>
                    <div class = "form-group">
                        <label>Password</label>
                        <input name = "password" id = "pwBox" type = "password">
                        <p id = "pwError" class = "error"></p>
                    </div>
                    <div class = "form-group">
                        <label>Confirm Password</label>
                        <input name = "cpassword" id = "cpwBox" type = "password">
                        <p id = "cpwError" class = "error"></p>
                    </div>
            </fieldset>
            <hr>
            <fieldset>
                <legend>Personal Details</legend>
                <div class = "form-group">
                    <label>Date of Birth</label>
                    <input name = "dob" id = "dobBox" type = "date">
                    <p id = "dobError" class = "error"></p>
                </div>
                <div class = "form-group">
                    <label>Phone Number (Optional)</label>
                    <input name = "phone" id = "telBox" type = "tel">
                    <p id = "telError" class = "error"></p>
                </div>
                <div class = "form-group">
                    <label>Gender</label>
                    <select class = "selectE">
                        <option value = "">Select</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Prefer not to say</option>
                    </select>
                    <p id = "gError" class = "gErrorr error"></p>
                </div>
                <div class = "form-group">
                    <label>Country:</label>
                    <select class = "selectE">
                        <option value = "">Select</option>
                        <option>Bangladesh</option>
                        <option>India</option>
                        <option>Pakistan</option>
                        <option>United States</option>
                        <option>United Kingdom</option>
                        <option>Other</option>
                    </select>
                    <p id = "gError" class = "gErrorr error"></p>
                </div>
            </fieldset>
            <hr>
            <fieldset>
                <legend>Learning Preferences</legend>
                <div class = "form-group">
                    <label>Education Level:</label>
                    <select class = "selectE">
                        <option value = "">Select</option>
                        <option>High School</option>
                        <option>Undergraduate</option>
                        <option>Postgraduate</option>
                        <option>Other</option>
                    </select>
                    <p id = "gError" class = "gErrorr error"></p>
                    <br>
                    <label>Interests:</label>
                    <div class = "checkbox-group">
                        <label class = "cbox"><input name = "intP" value = "Programming" class = "interest-cbox" type = "checkbox"> Programming</label>
                        <label class = "cbox"><input name = "intD" value = "Design" class = "interest-cbox" type = "checkbox"> Design</label>
                    </div>
                    <div class = "checkbox-group">
                        <label class = "cbox"><input name = "intB" value = "Business" class = "interest-cbox" type = "checkbox"> Business</label>
                        <label class = "cbox"><input name = "intS" value = "Science" class = "interest-cbox" type = "checkbox"> Science</label>
                    </div>
                    <p id = "cboxError" class = "error"></p>
                </div>
            </fieldset>

        <div class = "button-group">
            <input name = "submit" type="submit" value="Submit" id = "btn-login" class = "buttons">
            <input type="reset" value="Reset" id = "btn-reset" class = "buttons">
            <a href="../../commonui/view/homepage.html" id = "btn-back" class = "buttons"> Go Back </a>
        </div>
        </form>
        <script src = "../js/student.js"></script>
        
    </body>
</html>