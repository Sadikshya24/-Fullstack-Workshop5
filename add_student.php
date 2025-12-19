<?php
include 'header.php';
include 'functions.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Trim inputs
        $name = trim(formatName($_POST['name'] ?? ""));
        $email = trim($_POST['email'] ?? "");
        $skillsInput = trim($_POST['skills'] ?? "");

        // Check empty fields
        if ($name === "" || $email === "" || $skillsInput === "") {
            throw new Exception("All fields are required.");
        }

        // Validate email
        if (!validateEmail($email)) {
            throw new Exception("Invalid email format.");
        }

        // Clean skills
        $skills = cleanSkills($skillsInput);
        if (empty($skills)) {
            throw new Exception("Please enter at least one valid skill.");
        }

        // Prepare data safely
        $name = htmlspecialchars($name);
        $email = htmlspecialchars($email);
        $skillsString = implode(',', $skills);

        $data = $name . "|" . $email . "|" . $skillsString . PHP_EOL;

        // Write to file safely
        if (!file_put_contents('students.txt', $data, FILE_APPEND | LOCK_EX)) {
            throw new Exception("Failed to save student data.");
        }

        $success = "Student added successfully!";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h3>Add Student</h3>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo $success; ?></p>
<?php endif; ?>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Skills (comma-separated): <input type="text" name="skills" required><br><br>
    <button type="submit">Save Student</button>
</form>

<?php include 'footer.php'; ?>
