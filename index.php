<?php
include 'db_connect.php';
$msg = "";

// Add new event
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_event'])) {
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $event_date = $_POST['event_date'];
    $status = $_POST['status'];

    // File upload
    $poster = "";
    if (!empty($_FILES['poster']['name'])) {
        $poster = 'uploads/' . basename($_FILES['poster']['name']);
        move_uploaded_file($_FILES['poster']['tmp_name'], $poster);
    }

    $sql = "INSERT INTO events (title, description, event_date, status, poster) 
            VALUES ('$title','$description','$event_date','$status','$poster')";

    if (mysqli_query($conn, $sql)) {
        $msg = "✅ Event added successfully!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}

// Fetch events
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Events CRUD</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>📅 Event Management</h2>

<?php if ($msg) echo "<p class='msg'>$msg</p>"; ?>

<!-- Add Event Form -->
<form method="POST" action="" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Event Title" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <input type="date" name="event_date" required>
    <select name="status">
        <option value="open">Open</option>
        <option value="closed">Closed</option>
    </select>
    <input type="file" name="poster" accept="image/*">
    <button type="submit" name="add_event">Add Event</button>
</form>

<!-- Events Table -->
<table>
<tr><th>ID</th><th>Title</th><th>Date</th><th>Status</th><th>Poster</th><th>Actions</th></tr>
<?php while($row = mysqli_fetch_assoc($events)): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['title']); ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo ucfirst($row['status']); ?></td>
<td>
    <?php if($row['poster']): ?>
    <img src="<?php echo $row['poster']; ?>" alt="Poster" width="60">
    <?php endif; ?>
</td>
<td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this event?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
