<?php
include 'functions.php';

$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name'] ?? "");
        $email = trim($_POST['email'] ?? "");
        $skills = cleanSkills($_POST['skills'] ?? "");

        if ($name === "" || !validateEmail($email) || count($skills) === 0) {
            throw new Exception("Please enter valid name, email, and at least one skill.");
        }

        saveStudent($name, $email, $skills);
        $success = "Student saved successfully.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

include 'header.php';
?>

<div class="container">
    <h3>Add Student</h3>

    <?php if ($error) echo "<div class='msg error'>$error</div>"; ?>
    <?php if ($success) echo "<div class='msg success'>$success</div>"; ?>

    <form method="post">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Skills (comma-separated)</label>
        <input type="text" name="skills" placeholder="PHP, HTML, CSS" required>

        <button type="submit">Save</button>
    </form>
</div>

<?php include 'footer.php'; ?>
