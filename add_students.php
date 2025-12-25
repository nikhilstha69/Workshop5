<?php
include 'includes/header.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $name = ucwords(trim($_POST['name']));
        $email = trim($_POST['email']);
        $skillsInput = trim($_POST['skills']);

        if (empty($name) || empty($email) || empty($skillsInput)) {
            throw new Exception("All fields are required.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email address.");
        }

        $skillsArray = array_map('trim', explode(',', $skillsInput));

        $line = $name . "|" . $email . "|" . implode(",", $skillsArray) . PHP_EOL;

        if (!file_put_contents('students.txt', $line, FILE_APPEND)) {
            throw new Exception("Failed to save student data.");
        }

        echo "<p style='color:green;'>Student added successfully!</p>";

    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Email:</label><br>
    <input type="text" name="email"><br><br>

    <label>Level:</label><br>
    <input type="text" name="skills"><br><br>

    <button type="submit">Save Student</button>
</form>

<?php include 'includes/footer.php'; ?>
