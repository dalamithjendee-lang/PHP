<?php
include("../config/db.php");

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<h2>User List</h2>

<a href="add.php">Add User</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Id</th>
        <th>Fullname</th>
        <th>Username</th>
        <th>Password</th>
        <th>Role</th>
        <th>Action</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['fullname'] ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['password'] ?></td>
    <td><?= $row['role'] ?></td>

    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">
            Edit
        </a>&nbsp;&nbsp; <a href="delete.php?id=<?= $row['id'] ?>">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>
