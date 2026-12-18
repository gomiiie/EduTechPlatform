<?php include "../../control/adminreg_control.php"; ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Admin Registration</title>
        <link rel="stylesheet" href="../../css/css_admin_registration.css">
    </head>

    <body>
        <h2>Admin Registration</h2>
        <p style="text-align: center;">Please fill in the form below. Fields marked with * are required.</p>

        <?php
        if (!empty($errors)) {
            echo '<div class="error-box"><ul>';
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            }
            echo "</ul></div>";
        }
        ?>

        <form id="adminRegForm" action="" method="post" novalidate>
            <fieldset>
                <legend>Account Information</legend>

                <table>
                    <tr>
                        <td><label for="fullName">Full Name *:</label></td>
                        <td>
                            <input type="text" name="fullName" id="fullName" placeholder="e.g. Md. Sifat">
                            <br><span id="fullNameErr" style="color: red;"></span>
                        </td>
                        <td><label for="regEmail">Email *:</label></td>
                        <td>
                            <input type="text" name="email" id="regEmail" placeholder="you@example.com">
                            <br><span id="regEmailErr" style="color: red;"></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="regPassword">Password *:</label></td>
                        <td>
                            <input type="password" name="password" id="regPassword" placeholder="Min 6 chars, 1 number, 1 uppercase, 1 special">
                            <br><span id="regPasswordErr" style="color: red;"></span>
                        </td>
                        <td><label for="confirmPassword">Confirm Password *:</label></td>
                        <td>
                            <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Re-enter your password">
                            <br><span id="confirmPasswordErr" style="color: red;"></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Staff Details</legend>

                <table>
                    <tr>
                        <td><label for="adminId">Admin ID *:</label></td>
                        <td>
                            <input type="text" name="adminId" id="adminId" placeholder="e.g. ADM-1234">
                            <br><span id="adminIdErr" style="color: red;"></span>
                        </td>
                        <td><label for="department">Department *:</label></td>
                        <td>
                            <select name="department" id="department">
                                <option value="">Select</option>
                                <option value="Operations">Operations</option>
                                <option value="Content">Content</option>
                                <option value="Finance">Finance</option>
                            </select>
                            <br><span id="departmentErr" style="color: red;"></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Verification</legend>

                <table>
                    <tr>
                        <td><label for="accessCode">Admin Access Code *:</label></td>
                        <td>
                            <input type="password" name="accessCode" id="accessCode" placeholder="8 letters/digits" maxlength="8">
                            <br><span id="accessCodeErr" style="color: red;"></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <br>

            <input type="submit" name="submit" value="Register">
            <input type="reset" value="Reset">

            <br><br>
            <span id="regSuccessMsg" style="color: green;"></span>
        </form>

        <script src="../js/admin.js" defer></script>
    </body>
</html>
