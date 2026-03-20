<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<?php include(__DIR__ . "/../includes/header.php"); ?>

<div class="admin-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>Admin Panel</h2>

        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="add_notice.php">Add Notice</a></li>
            <li><a href="delete_notice.php">Manage Notices</a></li>
            <li><a href="#">Admissions</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-content">
        <h2>Welcome Admin</h2>
        <p>Manage your website content here.</p>
    </main>

</div>

<?php include(__DIR__ . "/../includes/footer.php"); ?>