<?php include "../../control/instructorreg_control.php"?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> EduTech - Instructor Registration </title>
<link rel="stylesheet" href="../../css/instructor_registration.css">
</head>
<body>

<header id="page-header">
 <h1 class="logo" align="center"> EduTech </h1>
</header>

<div class="form-container" id="registration-box">

<h2 align="center"> Instructor Registration Form </h2>
<p align="center">Please fill in the form below to create your instructor account. Fields marked with * are required. </p>

<?php
if (!empty($errors)) {
    echo '<div style="color: red; font-size: 0.9rem;"><ul>';
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul></div>";
}
?>

<form id="registration_form" action="" method="post" enctype="multipart/form-data" novalidate>

<fieldset>
<legend> Account Details </legend>

<table align="center">

 <tr>
  <td>  <label for="email"> Email *: </label>  </td>
  <td>  <input class="field" type="text" id="email" name="email" size="30" placeholder="you@example.com"> 
    <div id="email_error"></div> 
  </td>
  <td> <label for="username"> Username *: </label> </td>
  <td> <input class="field" type="text" id="username" name="username" size="30"> <div id="username_error"></div> </td>
 </tr>

 <tr>
  <td> <label for="password"> Password *:</label>  </td>
  <td> <input class="field" type="password" id="password" name="password" size="30"> <div id="password_error"></div> </td>
  <td> <label for="confirm_password">Confirm Password *:</label> </td>
  <td> <input class="field" type="password" id="confirm_password" name="confirm_password" size="30"> <div id="confirm_password_error"></div> </td>
 </tr>
</table>
</fieldset>

<fieldset>
<legend>Personal Details</legend>
<table align="center">

<tr>
 <td> <label for="name"> Full Name *: </label> </td>
 <td> <input class="field" type="text" id="name" name="name" size="30"> <div id="name_error"></div> </td>
 <td> Gender: </td>
<td>
<input type="radio" id="male" name="gender" value="Male">
<label for="male"> Male </label>
<input type="radio" id="female" name="gender" value="Female">
<label for="female"> Female </label>
</td>
</tr>

<tr>
 <td> <label for="dob">Date of Birth:</label> </td>
 <td> <input class="field" type="date" id="dob" name="dob"> <div id="dob_error"></div> </td>
 <td><label for="phone"> Phone:</label> </td>
 <td><input class="field" type="text" id="phone" name="phone" size="30" placeholder="+880 1XXXXXXXXX"> <div id="phone_error"></div> </td>
</tr>


<tr>
 <td> <label for="present_address"> Present Address: </label> </td>
 <td> <textarea class="field" id="present_address" name="present_address" rows="4" cols="30"></textarea> <div id="present_address_error"></div>  </td>
<td> <label for="permanent_address">Permanent Address:</label> </td>
<td> <textarea class="field" id="permanent_address" name="permanent_address" rows="4" cols="30"></textarea> <div id="permanent_address_error"></div> </td>
</tr>
</table>
</fieldset>

<fieldset>
<legend>Documents </legend>
<table align="center">
<tr>
<td> <label for="cv"> Upload CV *: </label> </td>
<td> <input type="file" id="cv" name="cv"> <div id="cv_error"></div> </td>
<td> <label for="certificate"> Certificate *: </label> </td>
<td> <input type="file" id="certificate" name="certificate"> <div id="certificate_error"></div> </td>
</tr>
<tr>
<td> <label for="portfolio"> Portfolio / LinkedIn Link: </label> </td>
<td colspan="3"> <input class="field" type="text" id="portfolio" name="portfolio" size="40" placeholder="https://"> <span class="hint">(optional)</span>
  <div id="portfolio_error"></div>
</td>
</tr>
</table>
</fieldset>

<fieldset>
<legend> Confirmation </legend>
<input type="checkbox" id="terms" name="terms" value="Agreed">
<label for="terms"> I agree to the Terms and Conditions. * </label>
<div id="terms_error"></div>
</fieldset>

<div id="form_message" align="center"></div>

<center>
<div class="button-row">
 <input class="btn" type="submit" name="submit" value="Register as Instructor">
 <input class="btn btn-secondary" type="reset" id="clear_btn" value="Clear Form">
 <a class="btn btn-secondary" href="../../commonui/view/homepage.php"> Go Back </a>
</div>
</center>

</form>

</div>

<footer id="page-footer">
 <p> &copy; EduTech Platform. All rights reserved. </p>
</footer>

<script src="../js/instructor_registration.js"></script>  

</body>
</html>
