<?php
include 'db_connect.php';
$msg = "";

if (!isset($_GET['id'])) exit("ID not specified");
$id = intval($_GET['id']);
$event = mysqli_query($conn, "SELECT * FROM events WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $event_date = $_POST['event_date'];
    $status = $_POST['status'];

    // Poster update
    $poster = $event['poster'];
    if (!empty($_FILES['poster']['name'])) {
        $poster = 'uploads/' . basename($_FILES['poster']['name']);
        move_uploaded_file($_FILES['poster']['tmp_name'], $poster);
    }

    $sql = "UPDATE events SET title='$title', description='$description', 
            event_date='$event_date', status='$status', poster='$poster' WHERE id=$id";

    if (mysqli_query($conn, $sql)) $msg = "✅ Event updated!";
    else $msg = "❌ Error: " . mysqli_error($conn);

    $event = mysqli_query($conn, "SELECT * FROM events WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Event</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Edit Event: <?php echo htmlspecialchars($event['title']); ?></h2>
<?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>
<form method="POST" action="" enctype="multipart/form-data">
    <input type="text" name="title" value="<?php echo $event['title']; ?>" required>
    <textarea name="description" required><?php echo $event['description']; ?></textarea>
    <input type="date" name="event_date" value="<?php echo $event['event_date']; ?>" required>
    <select name="status">
        <option value="open" <?php if($event['status']=='open') echo 'selected';?>>Open</option>
        <option value="closed" <?php if($event['status']=='closed') echo 'selected';?>>Closed</option>
    </select>
    <input type="file" name="poster" accept="image/*">
    <button type="submit">Update Event</button>
</form>
<a href="index.php">Back to Events</a>
</div>
</body>
</html>
