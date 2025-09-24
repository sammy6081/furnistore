<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>
<?php include "includes/header.php"; ?>

<div class="container mt-4">
  <h1>Welcome, <?php echo $_SESSION['admin_name']; ?> 🎉</h1>
  <p>This is your admin dashboard.</p>

  <a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<?php include "includes/footer.php"; ?>
