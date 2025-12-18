<?php include 'header.php'; ?>

<div class="container">
    <h3>Students List</h3>

    <?php
    if (!file_exists("students.txt")) {
        echo "<div class='msg info'>No students found yet.</div>";
    } else {
        $lines = file("students.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $parts = explode("|", $line);
            $name = $parts[0] ?? "";
            $email = $parts[1] ?? "";
            $skills = $parts[2] ?? "";
            $skillsArray = $skills ? explode(",", $skills) : [];

            echo "<div class='card'>";
            echo "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
            echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
            echo "<p><strong>Skills:</strong> <span class='chips'>";

            foreach ($skillsArray as $s) {
                $s = trim($s);
                if ($s !== "") echo "<span class='chip'>" . htmlspecialchars($s) . "</span>";
            }

            echo "</span></p>";
            echo "</div>";
        }
    }
    ?>
</div>

<?php include 'footer.php'; ?>
