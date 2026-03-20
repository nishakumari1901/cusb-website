<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* DELETE LOGIC */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $sql = "DELETE FROM notices WHERE id=$id";
    $conn->query($sql);

    header("Location: delete_notice.php");
    exit();
}

/* FETCH NOTICES */
$result = $conn->query("SELECT * FROM notices ORDER BY date DESC");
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
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- CONTENT -->
    <main class="admin-content">

        <h2>Manage Notices</h2>

        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Date</th>
                <th>Urgent</th>
                <th>Action</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo $row['date']; ?></td>
                <td>
                    <?php echo $row['is_urgent'] ? "Yes" : "No"; ?>
                </td>
                <td>
                    <a href="delete_notice.php?delete=<?php echo $row['id']; ?>"
                       class="btn-delete"
                       onclick="return confirm('Delete this notice?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>

    </main>

</div>

<?php include(__DIR__ . "/../includes/footer.php"); ?>