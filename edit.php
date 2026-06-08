<?php
 include("../config/db.php");
//-------GET USER BY ID--------
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $sql = "SELECT * FROM users WHERE id='$id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
    }

//-------UPDATE USER--------
    if(isset($_POST['update'])){
        $id = $_POST['id'];
        $fullname = $_POST['fullname'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        $sql = "UPDATE users SET fullname='$fullname', username='$username', password='$password', role='$role' WHERE id='$id'";
        mysqli_query($conn, $sql);
        header("Location: index.php");
    }
?>

<form method="POST">

    <h2>Edit User</h2>

    <input type="text" name="fullname" value="<?= $row['fullname'] ?>">

    <input type="text" name="username" value="<?= $row['username'] ?>">

    <input type="password" name="password" value="<?= $row['password'] ?>">

    <input type="text" name="role" value="<?= $row['role'] ?>">

    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <button type="submit" name="update">
        Update
    </button>

</form>
