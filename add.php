<?php 
include 'db.php';
include 'header.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
        $course = $_POST['course'];
            $year = $_POST['year_level'];

                $stmt = $conn->prepare("INSERT INTO students (fullname, course, year_level) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $fullname, $course, $year);
                        
                            if ($stmt->execute()) {
                                    $message = "Student record added successfully!";
                                        }
                                        }
                                        ?>

                                        <h1>Add Student Record</h1>
                                        <?php if($message): ?><p style="color: green; font-weight: bold;"><?= $message; ?></p><?php endif; ?>

                                        <form method="POST">
                                            <label>Full Name:</label>
                                                <input type="text" name="fullname" required>

                                                    <label>Course:</label>
                                                        <input type="text" name="course" required>

                                                            <label>Year Level:</label>
                                                                <select name="year_level" required>
                                                                        <option value="1st Year">1st Year</option>
                                                                                <option value="2nd Year">2nd Year</option>
                                                                                        <option value="3rd Year">3rd Year</option>
                                                                                                <option value="4th Year">4th Year</option>
                                                                                                    </select>

                                                                                                        <button type="submit" class="btn btn-green">Save Record</button>
                                                                                                        </form>
                                                                                                        </div></body></html>