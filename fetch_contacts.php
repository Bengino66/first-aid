<?php
include 'db.php';

$search = isset($_GET['query']) ? $_GET['query'] : "";
$searchTerm = "%" . $search . "%";

$sql = "SELECT * FROM contacts WHERE name LIKE ? OR category LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        
        $category = strtolower($row['category']);
        $name = strtolower($row['name']);
        
        // Default image in case something doesn't match
        $imagePath = "ambulance.jpeg"; 

        // Mapping your 4 specific images
        if (strpos($category, 'police') !== false || strpos($name, 'police') !== false) {
            $imagePath = "police.jpg";
        } elseif (strpos($category, 'fire') !== false || strpos($name, 'fire') !== false) {
            $imagePath = "fire.jpeg";
        } elseif (strpos($category, 'crisis') !== false || strpos($category, 'suicide') !== false) {
            $imagePath = "sucide.jpeg";
        } elseif (strpos($category, 'medical') !== false || strpos($category, 'ambulance') !== false) {
            $imagePath = "ambulance.jpeg";
        }

        echo "<div class='contact-card'>";
            // Display your local image
            $altText = "Illustration of " . htmlspecialchars($row['category']) . " service";
            echo "<img src='$imagePath' alt='$altText' class='card-img'>";
            echo "<div class='card-content'>";
                echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                echo "<span class='badge'>" . htmlspecialchars($row['category']) . "</span>";
                echo "<a href='tel:" . $row['phone_number'] . "' class='call-btn'>📞 Call " . $row['phone_number'] . "</a>";
            echo "</div>";
        echo "</div>";
    }
} else {
    echo "<p class='no-results'>No contacts found for '$search'.</p>";
}
?>