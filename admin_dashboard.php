<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit(); }
include 'db.php';

$message = "";

// --- DELETE LOGIC ---
if (isset($_GET['delete_resource'])) {
    $id = intval($_GET['delete_resource']);
    $conn->query("DELETE FROM training_resources WHERE id = $id");
    $message = "Resource deleted successfully!";
}

if (isset($_GET['delete_contact'])) {
    $id = intval($_GET['delete_contact']);
    $conn->query("DELETE FROM contacts WHERE id = $id");
    $message = "Emergency contact deleted successfully!";
}

// --- ADD CONTACT LOGIC ---
if (isset($_POST['add_contact'])) {
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("INSERT INTO contacts (name, category, phone_number) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $cat, $phone);
    if($stmt->execute()) { $message = "Contact added successfully!"; }
}

// --- ADD RESOURCE LOGIC (With File Upload) ---
if (isset($_POST['add_resource'])) {
    $topic = $_POST['topic'];
    $desc = $_POST['description'];
    $video = $_POST['video_url'];
    
    $target_dir = "uploads/";
    $file_name = basename($_FILES["file_to_upload"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($_FILES["file_to_upload"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO training_resources (topic, resource_type, description, file_link, video_url) VALUES (?, 'Document', ?, ?, ?)");
        $stmt->bind_param("ssss", $topic, $desc, $file_name, $video);
        if($stmt->execute()) { $message = "Resource uploaded successfully!"; }
    } else {
        $message = "File upload failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Emergency Hub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px; }
        .admin-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .admin-form input, .admin-form select, .admin-form textarea {
            width: 100%; padding: 10px; margin: 8px 0 15px; border: 1px solid #ddd; border-radius: 5px;
        }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        .data-table th, .data-table td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        .del-btn { color: #d32f2f; text-decoration: none; font-weight: bold; }
        .msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main id="main-content" class="container" style="padding: 40px 0;">
        <h1>Admin Control Panel</h1>
        <?php if($message) echo "<div class='msg'>$message</div>"; ?>

        <div class="admin-grid">
            
            <div class="admin-card">
                <h3>Add Emergency Contact</h3>
                <form method="POST" class="admin-form">
                    <label for="agency_name">Agency Name</label>
                    <input type="text" id="agency_name" name="name" placeholder="e.g. Red Cross" required>
                    
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <option value="Police">Police</option>
                        <option value="Medical">Medical / Ambulance</option>
                        <option value="Fire">Fire Department</option>
                        <option value="Crisis">Crisis / Suicide Line</option>
                    </select>
                    
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="e.g. 999 or 0712..." required>
                    
                    <button type="submit" name="add_contact" class="call-btn" style="width:100%; border:none;">Add Contact</button>
                </form>

                <h4 style="margin-top:40px;">Manage Contacts</h4>
                <table class="data-table">
                    <tr><th>Name</th><th>Action</th></tr>
                    <?php
                    $res = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
                    while($row = $res->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['name']}</td>
                                <td><a href='admin_dashboard.php?delete_contact={$row['id']}' class='del-btn' onclick='return confirm(\"Delete?\")'>Delete</a></td>
                              </tr>";
                    }
                    ?>
                </table>
            </div>

            <div class="admin-card">
                <h3>Upload Training Resource</h3>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <label for="resource_title">Resource Title</label>
                    <input type="text" id="resource_title" name="topic" placeholder="e.g. First Aid Manual" required>
                    
                    <label for="description">Short Description</label>
                    <textarea id="description" name="description" rows="2"></textarea>
                    
                    <label for="file_to_upload">Choose File (PDF/Image)</label>
                    <input type="file" id="file_to_upload" name="file_to_upload" required>
                    
                    <label for="video_url">Video URL (Optional YouTube Embed)</label>
                    <input type="text" id="video_url" name="video_url" placeholder="https://www.youtube.com/embed/...">
                    
                    <button type="submit" name="add_resource" class="call-btn" style="width:100%; border:none; background:#222;">Upload Resource</button>
                </form>

                <h4 style="margin-top:40px;">Manage Resources</h4>
                <table class="data-table">
                    <tr><th>Topic</th><th>Action</th></tr>
                    <?php
                    $res = $conn->query("SELECT * FROM training_resources ORDER BY id DESC");
                    while($row = $res->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['topic']}</td>
                                <td><a href='admin_dashboard.php?delete_resource={$row['id']}' class='del-btn' onclick='return confirm(\"Delete?\")'>Delete</a></td>
                              </tr>";
                    }
                    ?>
                </table>
            </div>

        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>