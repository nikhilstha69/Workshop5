<?php
include 'includes/header.php';
?>

<h2>Student List</h2>

<?php
if (!file_exists('students.txt')) {
    echo "<p>No students found.</p>";
} else {
    $students = file('students.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($students as $student) {
        list($name, $email, $skills) = explode('|', $student);

        $skillsArray = explode(',', $skills);

        echo "<h3>$name</h3>";
        echo "<p>Email: $email</p>";
        echo "<p>Skills:</p>";
        echo "<ul>";

        foreach ($skillsArray as $skill) {
            echo "<li>" . htmlspecialchars($skill) . "</li>";
        }

        echo "</ul><hr>";
    }
}
?>

<?php
include 'includes/footer.php';
?>
