<?php include "../../control/instructor_profile_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> EduTech - Edit Profile </title>
<link rel="stylesheet" href="../../css/instructor_dashboard.css">
</head>
<body>

<header id="top-bar">
 <h1 class="logo"> EduTech </h1>
 <a class="nav-link" href="instructor_dashboard.php"> Back to Dashboard </a>
</header>

<div class="layout">
<main class="content">
<div class="card">
 <h2> Edit Profile </h2>

 <?php
 if (!empty($errors)) {
     echo '<div style="color: red; font-size: 0.9rem;"><ul>';
     foreach ($errors as $error) {
         echo "<li>" . htmlspecialchars($error) . "</li>";
     }
     echo "</ul></div>";
 }
 if (!empty($profileMessage)) {
     echo "<p style='color: green;'>" . htmlspecialchars($profileMessage) . "</p>";
 }
 ?>

 <form action="" method="post">
  <table align="center">
   <tr>
    <td> Email: </td>
    <td> <?php echo htmlspecialchars($email); ?> </td>
   </tr>
   <tr>
    <td> <label for="full_name"> Full Name *: </label> </td>
    <td> <input class="field" type="text" id="full_name" name="full_name" size="35" value="<?php echo htmlspecialchars($full_name); ?>"> </td>
   </tr>
   <tr>
    <td> Gender: </td>
    <td>
     <input type="radio" id="male" name="gender" value="male" <?php if ($gender == "male") { echo "checked"; } ?>> <label for="male"> Male </label>
     <input type="radio" id="female" name="gender" value="female" <?php if ($gender == "female") { echo "checked"; } ?>> <label for="female"> Female </label>
    </td>
   </tr>
   <tr>
    <td> <label for="dob"> Date of Birth: </label> </td>
    <td> <input class="field" type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob ?? ""); ?>"> </td>
   </tr>
   <tr>
    <td> <label for="phone"> Phone: </label> </td>
    <td> <input class="field" type="text" id="phone" name="phone" size="30" placeholder="+880 1XXXXXXXXX" value="<?php echo htmlspecialchars($phone ?? ""); ?>"> </td>
   </tr>
   <tr>
    <td> <label for="address"> Present Address: </label> </td>
    <td> <textarea class="field" id="address" name="address" rows="3" cols="35"><?php echo htmlspecialchars($address ?? ""); ?></textarea> </td>
   </tr>
   <tr>
    <td> <label for="permanent_address"> Permanent Address: </label> </td>
    <td> <textarea class="field" id="permanent_address" name="permanent_address" rows="3" cols="35"><?php echo htmlspecialchars($permanent_address ?? ""); ?></textarea> </td>
   </tr>
   <tr>
    <td> <label for="portfolio_link"> Portfolio / LinkedIn: </label> </td>
    <td> <input class="field" type="text" id="portfolio_link" name="portfolio_link" size="35" placeholder="https://" value="<?php echo htmlspecialchars($portfolio_link ?? ""); ?>"> </td>
   </tr>
  </table>

  <center>
  <div class="button-row">
   <input class="btn" type="submit" name="update_profile" value="Update Profile">
   <a class="btn btn-secondary" href="instructor_dashboard.php"> Back </a>
  </div>
  </center>
 </form>
</div>
<div class="card">
 <h3> Change Password </h3>
 <form action="" method="post">
  <p><input class="field" type="password" name="current_password" placeholder="Current password" required></p>
  <p><input class="field" type="password" name="new_password" placeholder="New password" required></p>
  <p><input class="field" type="password" name="confirm_password" placeholder="Confirm password" required></p>
  <button class="btn" type="submit" name="change_password">Change Password</button>
 </form>
</div>
<div class="card">
 <h3> Change Email </h3>
 <form action="" method="post">
  <p><input class="field" type="email" name="new_email" placeholder="New email" required></p>
  <button class="btn" type="submit" name="update_email">Update Email</button>
 </form>
</div>
<div class="card">
 <h3> Delete Account </h3>
 <form action="" method="post" onsubmit="return confirm('Delete your account permanently?');">
  <p><input class="field" type="password" name="delete_password" placeholder="Your password" required></p>
  <button class="btn btn-danger" type="submit" name="delete_account">Delete Account</button>
 </form>
</div>
</main>
</div>

<footer id="page-footer">
 <p> &copy; EduTech Platform. All rights reserved. </p>
</footer>

</body>
</html>
