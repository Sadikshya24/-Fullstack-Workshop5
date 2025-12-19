<?php
include 'header.php';


if (!file_exists('students.txt')) {
echo "<p>No students found.</p>";
} else {
$lines = file('students.txt');
echo "<h3>Student List</h3>";


foreach ($lines as $line) {
list($name, $email, $skills) = explode('|', trim($line));
$skillsArray = explode(',', $skills);


echo "<p><strong>Name:</strong> $name<br>";
echo "<strong>Email:</strong> $email<br>";
echo "<strong>Skills:</strong> " . implode(', ', $skillsArray) . "</p><hr>";
}
}


include 'footer.php';
?>