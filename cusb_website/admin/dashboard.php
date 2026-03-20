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
    <?php include("sidebar.php"); ?>

    <!-- MAIN CONTENT -->
    <main class="admin-content">

        <h2>Admin Dashboard</h2>

        <div class="admin-cards">

            <a href="add_notice.php" class="admin-card">
                ➕ Add Notice
            </a>

            <a href="delete_notice.php" class="admin-card">
                🗑 Manage Notices
            </a>

            <a href="logout.php" class="admin-card logout">
                🚪 Logout
            </a>

        </div>

    </main>

</div>

<?php include(__DIR__ . "/../includes/footer.php"); ?>