<?php
require 'header.php';
require 'functions.php'; 

$message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nameInput = $_POST['name'];
    $emailInput = $_POST['email'];
    $skillsInput = $_POST['skills'];

    try {
        if (empty($nameInput) || empty($emailInput) || empty($skillsInput)) {
            throw new Exception("All fields are required.");
        }

        if (!validateEmail($emailInput)) {
            throw new Exception("Invalid email format.");
        }

        $cleanName = formatName($nameInput);
        $cleanSkillsRaw = cleanSkills($skillsInput);
        $skillsArray = explode(',', $cleanSkillsRaw);
        $skillsArray = array_map('trim', $skillsArray);

        saveStudent($cleanName, $emailInput, $skillsArray);
        
        $message = "<p style='color: green;'>Success! Student added.</p>";

    } catch (Exception $e) {
        $message = "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<h2>Add Student Information</h2>

<?php echo $message; ?>

<form method="POST" action="">
    <label>Full Name:</label><br>
    <input type="text" name="name" required placeholder="e.g. Your name "><br><br>

    <label>Email Address:</label><br>
    <input type="email" name="email" required placeholder="e.g. name@example.com"><br><br>

    <label>Skills (Separate with commas):</label><br>
    <input type="text" name="skills" required placeholder="PHP, HTML, Java"><br><br>

    <button type="submit">Save Student</button>
</form>

<?php include 'footer.php'; ?>