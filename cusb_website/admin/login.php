<?php
session_start();
include '../config.php';

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<?php include(__DIR__ . "/../includes/header.php"); ?>

<div class="login-container">

    <form method="POST" class="login-form">
        <h2>Admin Login</h2>

        <?php if($error != ""): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username" required>            
         <!-- username : admin -->

        <input type="password" name="password" placeholder="Password" required>        
        <!-- password : admin123 -->

        <button type="submit" name="login" class="btn btn-primary">Login</button>
    </form>

</div>

<?php include(__DIR__ . "/../includes/footer.php"); ?>