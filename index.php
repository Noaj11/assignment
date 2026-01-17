<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM tasks");
?>

<table border="1">
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Deadline</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['title']; ?></td>
    <td><?= $row['description']; ?></td>
    <td><?= $row['deadline']; ?></td>
    <td><?= $row['status'] == 0 ? 'Pending' : 'Completed'; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
