<?php
include 'functions.php';

$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fileName = uploadPortfolioFile($_FILES['portfolio'] ?? null);
        $success = "File uploaded successfully: " . htmlspecialchars($fileName);
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

include 'header.php';
?>

<div class="container">
    <h3>Upload Portfolio</h3>

    <?php if ($error) echo "<div class='msg error'>$error</div>"; ?>
    <?php if ($success) echo "<div class='msg success'>$success</div>"; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Select file (PDF/JPG/PNG, max 2MB)</label>
        <input type="file" name="portfolio" required>
        <button type="submit">Upload</button>
    </form>
</div>

<?php include 'footer.php'; ?>
