<?php
include "../../control/admindashboard_control.php";

$users          = $users ?? [];
$pendingCourses = $pendingCourses ?? [];
$courses        = $courses ?? [];
$categories     = $categories ?? [];
$stats          = $stats ?? ['users' => 0, 'courses' => 0, 'enrollments' => 0];
$adminName      = $adminName ?? 'Admin';

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Dashboard</title>
        <link rel="stylesheet" href="../../css/css_admin_dashboard.css">
    </head>

    <body>
        <header id="top-bar">
            <h1 class="logo">Admin Panel</h1>
            <nav class="main-nav">
                <a class="nav-link active" href="#stats">Overview</a>
                <a class="nav-link" href="#users">Users</a>
                <a class="nav-link" href="#pending">Submitted Courses</a>
                <a class="nav-link" href="#courses">All Courses</a>
                <a class="nav-link" href="#categories">Categories</a>
            </nav>
        </header>

        <div class="layout">
            <aside class="sidebar">
                <div class="card profile">
                    <div class="avatar">
                        <?= e(strtoupper(substr($adminName, 0, 1))) ?>
                        <?php if (!empty($pendingCourses)): ?>
                            <span class="badge"><?= count($pendingCourses) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="profile-name"><?= e($adminName) ?></div>
                    <div class="profile-title">Administrator</div>
                </div>

                <div class="card" id="quick-actions">
                    <h3>Quick Actions</h3>
                    <a class="btn" href="#pending">Review Courses</a>
                    <a class="btn" href="#users">Manage Users</a>
                    <a class="btn" href="#categories">Add Category</a>
                </div>
            </aside>

            <main class="content">
        <?php if (!empty($message)) { echo "<div class=\"card\"><p>" . e($message) . "</p></div>"; } ?>

        <?php
        if (!empty($errors)) {
            echo "<div class=\"card\"><ul>";
            foreach ($errors as $error) {
                echo "<li>" . e($error) . "</li>";
            }
            echo "</ul></div>";
        }
        ?>

                <span class="anchor" id="stats"></span>
                <div class="stats">
                    <div class="stat-card">
                        <div class="stat-number"><?= e($stats['users']) ?></div>
                        <div class="stat-label">Total Users</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?= e($stats['courses']) ?></div>
                        <div class="stat-label">Total Courses</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?= e($stats['enrollments']) ?></div>
                        <div class="stat-label">Enrollments</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?= count($pendingCourses) ?></div>
                        <div class="stat-label">Pending Courses</div>
                    </div>
                </div>

        <span class="anchor" id="users"></span>
        <div class="card">
            <h3>All Users</h3>
            <div class="table-wrap">
            <table class="data-table">
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th>
                </tr>
                <?php if (empty($users)): ?>
                    <tr><td colspan="6">No users found.</td></tr>
                <?php endif; ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= e($user['id']) ?></td>
                        <td><?= e($user['name']) ?></td>
                        <td><?= e($user['email']) ?></td>
                        <td><?= e($user['role']) ?></td>
                        <td><?= e($user['status']) ?></td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="userId" value="<?= e($user['id']) ?>">
                                <?php if ($user['status'] === 'suspended'): ?>
                                    <button class="btn btn-small" type="submit" name="action" value="unsuspendUser">Unsuspend</button>
                                <?php else: ?>
                                    <button class="btn btn-small btn-secondary" type="submit" name="action" value="suspendUser">Suspend</button>
                                <?php endif; ?>
                                <button class="btn btn-small btn-danger" type="submit" name="action" value="deleteUser" onclick="return confirm('Delete this user?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            </div>
        </div>

        <span class="anchor" id="pending"></span>
        <div class="card">
            <h3>Submitted Courses (Waiting for Approval)</h3>
            <div class="table-wrap">
            <table class="data-table">
                <tr>
                    <th>ID</th><th>Title</th><th>Instructor</th><th>Category</th><th>Action</th>
                </tr>
                <?php if (empty($pendingCourses)): ?>
                    <tr><td colspan="5">No submitted courses.</td></tr>
                <?php endif; ?>
                <?php foreach ($pendingCourses as $course): ?>
                    <tr>
                        <td><?= e($course['id']) ?></td>
                        <td><?= e($course['title']) ?></td>
                        <td><?= e($course['instructor']) ?></td>
                        <td><?= e($course['category']) ?></td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="courseId" value="<?= e($course['id']) ?>">
                                <button class="btn btn-small" type="submit" name="action" value="approveCourse">Approve</button>
                                <button class="btn btn-small btn-danger" type="submit" name="action" value="rejectCourse" onclick="return confirm('Reject this course?')">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            </div>
        </div>

        <span class="anchor" id="courses"></span>
        <div class="card">
            <h3>All Courses</h3>
            <div class="table-wrap">
            <table class="data-table">
                <tr>
                    <th>ID</th><th>Title</th><th>Instructor</th><th>Category</th><th>Status</th><th>Action</th>
                </tr>
                <?php if (empty($courses)): ?>
                    <tr><td colspan="6">No courses found.</td></tr>
                <?php endif; ?>
                <?php foreach ($courses as $course): ?>
                    <tr>
                        <td><?= e($course['id']) ?></td>
                        <td><?= e($course['title']) ?></td>
                        <td><?= e($course['instructor']) ?></td>
                        <td><?= e($course['category']) ?></td>
                        <td><?= e($course['status']) ?></td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="courseId" value="<?= e($course['id']) ?>">
                                <button class="btn btn-small btn-danger" type="submit" name="action" value="deleteCourse" onclick="return confirm('Delete this course?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            </div>
        </div>

        <span class="anchor" id="categories"></span>
        <div class="card">
            <h3>Categories</h3>

            <form action="" method="post">
                <label for="categoryName">New Category:</label>
                <input class="field" type="text" name="categoryName" id="categoryName" required>
                <button class="btn btn-small" type="submit" name="action" value="createCategory">Create</button>
            </form>
            <br>

            <div class="table-wrap">
            <table class="data-table">
                <tr>
                    <th>ID</th><th>Edit Name</th><th>Delete</th>
                </tr>
                <?php if (empty($categories)): ?>
                    <tr><td colspan="3">No categories found.</td></tr>
                <?php endif; ?>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= e($category['id']) ?></td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="categoryId" value="<?= e($category['id']) ?>">
                                <input class="field" type="text" name="categoryName" value="<?= e($category['name']) ?>" required>
                                <button class="btn btn-small" type="submit" name="action" value="editCategory">Save</button>
                            </form>
                        </td>
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="categoryId" value="<?= e($category['id']) ?>">
                                <button class="btn btn-small btn-danger" type="submit" name="action" value="deleteCategory" onclick="return confirm('Delete this category?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            </div>
        </div>
            </main>
        </div>

        <a class="btn back-to-top" href="#stats">Top</a>

        <footer id="page-footer">
            <p>Admin Dashboard</p>
        </footer>
    </body>
</html>