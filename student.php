<?php
require 'header.php';
?>

<h2>Registered Students</h2>

<?php
$filename = 'students.txt';

if (file_exists($filename)) {
    $students = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!empty($students)) {
        echo "<table border='1' cellpadding='10' cellspacing='0' style='width: 100%; border-collapse: collapse;'>";
        echo "<tr style='background-color: #f2f2f2;'>";
        echo "<th>Name</th>";
        echo "<th>Email</th>";
        echo "<th>Skills (Array Display)</th>";
        echo "</tr>";

        foreach ($students as $student) {
            $data = explode(" | ", $student);

            if (count($data) === 3) {
                $name = $data[0];
                $email = $data[1];
                $skillsString = $data[2];
                $skillsArray = explode(", ", $skillsString);

                echo "<tr>";
                echo "<td>$name</td>";
                echo "<td>$email</td>";
                echo "<td>";
                
                foreach ($skillsArray as $skill) {
                    echo "<span style='border: 1px solid #999; padding: 2px 6px; margin-right: 4px; border-radius: 4px; font-size: 0.9em;'>$skill</span>";
                }
                
                echo "</td>";
                echo "</tr>";
            }
        }
        echo "</table>";
    } else {
        echo "<p>No students registered yet.</p>";
    }
} else {
    echo "<p>No data file found. Please add a student first.</p>";
}
?>

<br>
<a href="add_student.php">Add Another Student</a>

<?php include 'footer.php'; ?>