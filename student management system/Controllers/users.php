<?php
require_once __DIR__ . "/../Models/db.php";

$result = $connect->query("SELECT * FROM l4_sod_b");
?>

<h3>👥 Users List</h3>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Sector</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['username'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['sector'] ?></td>
        <td>
            <a href="dashboard.php?page=edit&id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
            <a href="../controllers/delete.php?id=<?= $row['id'] ?>" class="btn btn-delete">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>