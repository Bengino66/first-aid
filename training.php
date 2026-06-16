<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expert Training Resources</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container" id="main-content" tabindex="-1" style="padding: 40px 0;">
        <div class="grid">
            <?php
            $sql = "SELECT * FROM training_resources";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='card training-card'>";
                    echo "<div class='card-content'>";
                    echo "<span class='badge'>" . $row['resource_type'] . "</span>";
                    echo "<h3>" . htmlspecialchars($row['topic']) . "</h3>";
                    echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                    // The 'download' attribute forces the browser to download the file instead of just opening it
                    echo "<a href='uploads/" . $row['file_link'] . "' download class='call-btn' style='background: #222;'>📥 Download Resource</a>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p>No training resources available yet.</p>";
            }
            ?>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>