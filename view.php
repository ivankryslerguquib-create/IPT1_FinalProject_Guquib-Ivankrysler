<?php 
include 'db.php';
include 'header.php';

$result = $conn->query("SELECT * FROM students");
?>

<h1>All Student Records</h1>
<table>
    <thead>
            <tr>
                        <th>ID</th>
                                    <th>Full Name</th>
                                                <th>Course</th>
                                                            <th>Year Level</th>
                                                                    </tr>
                                                                        </thead>
                                                                            <tbody>
                                                                                    <?php while($row = $result->fetch_assoc()): ?>
                                                                                            <tr>
                                                                                                        <td><?= $row['id']; ?></td>
                                                                                                                    <td><?= htmlspecialchars($row['fullname']); ?></td>
                                                                                                                                <td><?= htmlspecialchars($row['course']); ?></td>
                                                                                                                                            <td><?= htmlspecialchars($row['year_level']); ?></td>
                                                                                                                                                    </tr>
                                                                                                                                                            <?php endwhile; ?>
                                                                                                                                                                </tbody>
                                                                                                                                                                </table>
                                                                                                                                                                </div></body></html>