<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get user info
$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Notes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f4f8;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .container {
      max-width: 800px;
      margin-top: 50px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }
    .note-card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      margin-bottom: 15px;
      transition: 0.2s;
    }
    .note-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 12px rgba(0,0,0,0.15);
    }
    .note-title {
      font-weight: 600;
      color: #333;
      font-size: 1.1rem;
    }
    .note-date {
      font-size: 0.9rem;
      color: #777;
    }
    .btn-sm {
      margin-right: 5px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <h4>Your Notes</h4>
    <div>
      <a href="create_note.php" class="btn btn-primary btn-sm">+ Add Note</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>

  <?php
  $stmt = $conn->prepare("SELECT * FROM notes WHERE user_id=? ORDER BY created_at DESC");
  $stmt->bind_param("i", $user['id']);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
      while ($note = $result->fetch_assoc()) {
          echo "
          <div class='note-card'>
            <div class='note-title'>" . htmlspecialchars($note['title']) . "</div>
            <div class='note-date'>Created: " . $note['created_at'] . "</div>
            <div class='mt-2'>
              <a href='edit_note.php?id=" . $note['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
              <a href='delete_note.php?id=" . $note['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
            </div>
          </div>";
      }
  } else {
      echo "<div class='alert alert-secondary text-center'>No notes found! <a href='create_note.php' class='alert-link'>Add one now</a>.</div>";
  }

  $stmt->close();
  ?>
</div>

</body>
</html>
