<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <h2>Admin Panel</h2>

    <ul>
        <li>
            <a href="dashboard.php"
               class="<?php echo ($current == 'dashboard.php') ? 'active' : ''; ?>">
               🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="add_notice.php"
               class="<?php echo ($current == 'add_notice.php') ? 'active' : ''; ?>">
               ➕ Add Notice
            </a>
        </li>

        <li>
            <a href="delete_notice.php"
               class="<?php echo ($current == 'delete_notice.php') ? 'active' : ''; ?>">
               🗑 Manage Notices
            </a>
        </li>

        <li>
            <a href="#"
               class="<?php echo ($current == 'admissions.php') ? 'active' : ''; ?>">
               🎓 Admissions
            </a>
        </li>

        <li>
            <a href="logout.php">
               🚪 Logout
            </a>
        </li>
    </ul>
</aside>