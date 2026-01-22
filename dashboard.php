<?php
include 'db.php';
include 'session.php';

requireLogin(); // Protect this page

$user_id = $_SESSION['user_id'];
// Fetch user details if needed, for now just showing ID or email from session if we stored it (we only stored ID)
// Let's fetch the email to make it nicer.
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$email = $user ? $user['email'] : 'User';

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Welcome to the Dashboard</h2>
        <p>Hello, <strong>
                <?php echo htmlspecialchars($email); ?>
            </strong>!</p>
        <p>You have successfully logged in.</p>

        <form method="POST" action="">
            <button type="submit" name="logout" style="background-color: #dc3545;">Logout</button>
        </form>
    </div>
</body>

</html>