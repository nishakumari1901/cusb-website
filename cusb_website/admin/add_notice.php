<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $date = $_POST['date'];
    $urgent = $_POST['urgent'];

    $sql = "INSERT INTO notices(title, description, date, is_urgent)
            VALUES('$title', '$description', '$date', '$urgent')";

    if($conn->query($sql)){
        $message = "✅ Notice Added Successfully!";
    } else {
        $message = "❌ Error adding notice!";
    }
}
?>

<?php include(__DIR__ . "/../includes/header.php"); ?>

<div class="admin-container">

    <!-- SIDEBAR -->
    <?php include("sidebar.php"); ?>

    <!-- MAIN CONTENT -->
    <main class="admin-content">

        <div class="admin-form-container">

            <h2>Add Notice</h2>

            <?php if($message != ""): ?>
                <p class="success-msg"><?php echo $message; ?></p>
            <?php endif; ?>

            <form method="POST" class="admin-form">

                <label>Title</label>
                <input type="text" name="title" required>

                <label>Description</label>
                <textarea name="description" rows="4"></textarea>

                <label>Date</label>
                <input type="date" name="date" required>

                <label>Urgent</label>
                <select name="urgent">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>

                <button type="submit" name="submit" class="btn btn-primary">
                    Add Notice
                </button>

            </form>

        </div>

    </main>

</div>

<?php include(__DIR__ . "/../includes/footer.php"); ?>