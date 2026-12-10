/* Implemented by Beghdad Wassim */
<?php
session_start();
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "attendance"
);
$username = $_POST['username'];
$password = $_POST['password'];
$sql =
"SELECT *
 FROM user_account
 WHERE username='$username'";
$result = mysqli_query($conn,$sql);
if(mysqli_num_rows($result)==1)
{
    $user = mysqli_fetch_assoc($result);
    if(password_verify($password,$user['password']))
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] =
        $user['user_id'];
        $_SESSION['username'] =
        $user['username'];
        $_SESSION['role'] =
        $user['role'];
        if($user['role']=='student')
        {
            header("Location: student.php");
        }
        elseif($user['role']=='prof')
        {
            header("Location: professor.php");
        }
        else
        {
            header("Location: admin.php");
        }
        exit();
    }
}
echo "Invalid username or password";
?>
