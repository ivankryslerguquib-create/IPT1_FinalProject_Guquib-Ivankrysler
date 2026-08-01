<?php 
include 'db.php';
include 'header.php';

// Delete Handler
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
        $conn->query("DELETE FROM students WHERE id=$id");
            header("Location: manage.php");
            }

            // Update Handler
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
                $id = $_POST['id'];
                    $fullname = $_POST['fullname'];
                        $course = $_POST['course'];
                            $year = $_POST['year_level'];

                                $stmt = $conn->prepare("UPDATE students SET fullname=?, course=?, year_level=? WHERE id=?");
                                    $stmt->bind_param("sssi", $fullname, $course, $year, $id);
                                        $stmt->execute();
                                        }

                                        $result = $conn->query("SELECT * FROM students");
                                        $editRow = null;

                                        if (isset($_GET['edit'])) {
                                            $id = $_GET['edit'];
                                                $editRow = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
                                                }
                                                ?>

                                                <h1>Manage Records (Update / Delete)</h1>

                                                <?php if ($editRow): ?>
                                                    <h3>Edit Student #<?= $editRow['id']; ?></h3>
                                                        <form method="POST">
                                                                <input type="hidden" name="id" value="<?= $editRow['id']; ?>">
                                                                        <input type="text" name="fullname" value="<?= htmlspecialchars($editRow['fullname']); ?>" required>
                                                                                <input type="text" name="course" value="<?= htmlspecialchars($editRow['course']); ?>" required>
                                                                                        <select name="year_level">
                                                                                                    <option value="1st Year" <?= $editRow['year_level']=='1st Year'?'selected':''; ?>>1st Year</option>
                                                                                                                <option value="2nd Year" <?= $editRow['year_level']=='2nd Year'?'selected':''; ?>>2nd Year</option>
                                                                                                                            <option value="3rd Year" <?= $editRow['year_level']=='3rd Year'?'selected':''; ?>>3rd Year</option>
                                                                                                                                        <option value="4th Year" <?= $editRow['year_level']=='4th Year'?'selected':''; ?>>4th Year</option>
                                                                                                                                                </select>
                                                                                                                                                        <button type="submit" name="update" class="btn btn-blue">Update</button>
                                                                                                                                                                <a href="manage.php" class="btn btn-red">Cancel</a>
                                                                                                                                                                    </form>
                                                                                                                                                                        <hr style="margin: 2rem 0;">
                                                                                                                                                                        <?php endif; ?>

                                                                                                                                                                        <table>
                                                                                                                                                                            <thead>
                                                                                                                                                                                    <tr>
                                                                                                                                                                                                <th>ID</th>
                                                                                                                                                                                                            <th>Full Name</th>
                                                                                                                                                                                                                        <th>Course</th>
                                                                                                                                                                                                                                    <th>Year Level</th>
                                                                                                                                                                                                                                                <th>Actions</th>
                                                                                                                                                                                                                                                        </tr>
                                                                                                                                                                                                                                                            </thead>
                                                                                                                                                                                                                                                                <tbody>
                                                                                                                                                                                                                                                                        <?php while($row = $result->fetch_assoc()): ?>
                                                                                                                                                                                                                                                                                <tr>
                                                                                                                                                                                                                                                                                            <td><?= $row['id']; ?></td>
                                                                                                                                                                                                                                                                                                        <td><?= htmlspecialchars($row['fullname']); ?></td>
                                                                                                                                                                                                                                                                                                                    <td><?= htmlspecialchars($row['course']); ?></td>
                                                                                                                                                                                                                                                                                                                                <td><?= htmlspecialchars($row['year_level']); ?></td>
                                                                                                                                                                                                                                                                                                                                            <td>
                                                                                                                                                                                                                                                                                                                                                            <a href="manage.php?edit=<?= $row['id']; ?>" class="btn btn-blue">Edit</a>
                                                                                                                                                                                                                                                                                                                                                                            <a href="manage.php?delete=<?= $row['id']; ?>" class="btn btn-red" onclick="return confirm('Delete record?')">Delete</a>
                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                </tr>
                                                                                                                                                                                                                                                                                                                                                                                                        <?php endwhile; ?>
                                                                                                                                                                                                                                                                                                                                                                                                            </tbody>
                                                                                                                                                                                                                                                                                                                                                                                                            </table>
                                                                                                                                                                                                                                                                                                                                                                                                            </div></body></html>