<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM email ORDER BY sent_at DESC";
$result = $conn->query($sql);
$total_messages = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Messages</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { 
        font-family: system-ui, sans-serif; 
        background: #f8fafc; 
        color: #1e293b;
        display: flex;
        min-height: 100vh;
    }
    .sidebar {
        width: 240px;
        background: #1e293b;
        color: white;
        padding: 2rem 1rem;
    }
    .sidebar a {
        color: #cbd5e1;
        text-decoration: none;
        display: block;
        padding: 0.75rem;
        border-radius: 0.375rem;
    }
    .sidebar a:hover { background: #334155; }
    .main { 
        flex: 1; 
        padding: 2rem;
    }
    .card {
        background: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 1.5rem;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 0.75rem;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }
    .btn {
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 0.375rem;
        cursor: pointer;
    }
    .btn-primary { background: #3b82f6; color: white; }
    .btn-danger { background: #ef4444; color: white; }
    @media (max-width: 768px) {
        body { flex-direction: column; }
        .sidebar { width: 100%; }
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Admin</h2>
    <nav>
      <a href="dashboard.php">Messages</a>
      <a href="../index.php">Website</a>
      <a href="../admin/logout.php">Logout</a>
    </nav>
  </div>

  <div class="main">
    <h1>Messages (<?= $total_messages ?>)</h1>
    
    <div class="card">
      <table>
        <thead>
          <tr>
            <th>From</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['recipient_email']) ?></td>
              <td><?= htmlspecialchars($row['subject']) ?></td>
              <td><?= htmlspecialchars($row['created_at']) ?></td>
              <td>
                <button class="btn btn-primary" 
                  onclick="openMessage('<?= htmlspecialchars($row['recipient_email']) ?>','<?= htmlspecialchars($row['subject']) ?>','<?= htmlspecialchars($row['messages']) ?>')">
                  View
                </button>
                <a class="btn btn-danger" 
                  href="../delete_message.php?id=<?= $row['id'] ?>"
                  onclick="return confirm('Delete message?')">
                  Delete
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function openMessage(email, subject, message) {
      alert(`From: ${email}\nSubject: ${subject}\n\n${message}`);
    }
  </script>
</body>
</html>