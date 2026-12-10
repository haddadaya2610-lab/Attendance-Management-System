/* Implemented by Maleg Abdelaziz Said */
<?php
session_start();
if(
    !isset($_SESSION['user_id'])
)
{
    header("Location: login.php");
    exit();
}
if(
    $_SESSION['role'] != 'prof'
)
{
    header("Location: student.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>
</head>
<body>
<h1>Professor Session Page</h1>
<p>Welcome Professor <?php
echo $_SESSION['username'];
?></p>
</body>
</html>
