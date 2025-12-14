<?php
require 'header.php';
require 'functions.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (!isset($_FILES['portfolio_file']) || $_FILES['portfolio_file']['error'] != 0) {
            throw new Exception("Please select a valid file to upload.");
        }
        $result = uploadPortfolioFile($_FILES['portfolio_file']);
        $message = "<p style='color: green;'>$result</p>";

    } catch (Exception $e) {
        $message = "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<h2>Upload Portfolio Document</h2>

<?php echo $message; ?>
<form method="POST" action="" enctype="multipart/form-data">
    <p>Please upload your portfolio. (Max 2MB, PDF/JPG/PNG only)</p>
    
    <label>Select File:</label><br>
    <input type="file" name="portfolio_file"><br><br>
    
    <button type="submit">Upload File</button>
</form>

<?php include 'footer.php'; ?>