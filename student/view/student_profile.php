<?php include "../../control/student_profile_control.php"; ?>
<!DOCTYPE html>
<html>
    <head>
        <title>EduTech - Student Profile</title>
        <link rel="stylesheet" href="../../css/dashboard_student.css">
    </head>
    <body>

        <div id="header">
            <h1>EduTech</h1>
        </div>

        <nav>
            <a href="dashboard_student.php">Dashboard</a>
            <a href="dashboard_student.php#courses">My Courses</a>
            <a href="dashboard_student.php#wishlist">Wishlist</a>
            <a href="student_profile.php" class="active">Profile</a>
            <a href="../../control/logout_control.php">Logout</a>
        </nav>
        <div id="main">
            <h2>Student Profile</h2>

            <div class="card-row">
                <div class="card">
                    <h3>Full Name</h3>
                    <p><?php echo htmlspecialchars($name); ?></p>
                </div>
                <div class="card">
                    <h3>Email</h3>
                    <p><?php echo htmlspecialchars($email); ?></p>
                </div>
                <div class="card">
                    <h3>Date of Birth</h3>
                    <p><?php echo htmlspecialchars($dob ?: "Not provided"); ?></p>
                </div>
                <div class="card">
                    <h3>Phone Number</h3>
                    <p><?php echo htmlspecialchars($phone ?: "Not provided"); ?></p>
                </div>
            </div>

            <h2>Account Settings</h2>
            <div class="card-row">
                <div class="card">
                    <h3>Change Password</h3>
                    <form method="post" action="student_profile.php">
                        <p><input type="password" name="current_password" placeholder="Current password" required></p>
                        <p><input type="password" name="new_password" placeholder="New password" required></p>
                        <p><input type="password" name="confirm_password" placeholder="Confirm password" required></p>
                        <button type="submit" name="change_password">Change Password</button>
                    </form>
                </div>

                <div class="card">
                    <h3>Update Profile</h3>
                    <form method="post" action="student_profile.php">
                        <p><input type="text" name="full_name" value="<?php echo htmlspecialchars($name); ?>" required></p>
                        <p><input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required></p>
                        <p><input type="date" name="dob" value="<?php echo htmlspecialchars($dob); ?>"></p>
                        <p><input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>"></p>
                        <button type="submit" name="update_profile">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>

        <div id="footer">
            <p>&copy; 2026 EduTech. All rights reserved.</p>
        </div>

    </body>
</html>
