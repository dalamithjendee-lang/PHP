<?php
include("../config/db.php");

if(isset($_POST['save'])){

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "INSERT INTO users(fullname, username, password, role)
    VALUES('$fullname','$username','$password','$role')";

    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<form method="POST">

    <h2>Add User</h2>

    <input type="text" name="fullname" placeholder="Full name">

    <input type="text" name="username" placeholder="User name">

    <input type="password" name="password" placeholder="Password">

    <input type="text" name="role" placeholder="Role">

    <button type="submit" name="save">
        Save
    </button>

</form>
