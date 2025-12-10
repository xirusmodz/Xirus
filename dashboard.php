<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit; }
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard</title>
<!-- add your CSS here (use the previous CSS snippets or your own) -->
</head>
<body>
  <div>
    <h1>SAURABHXMOD</h1>
    <p>User: <b><?php echo htmlspecialchars($user); ?></b> <a href="logout.php">LOGOUT</a></p>

    <h2>Generate Key</h2>
    <form method="POST" action="gen.php">
      <input name="prefix" placeholder="Custom Prefix (Optional) e.g. VIP">
      <input name="days" type="number" value="0" min="0" style="width:80px">
      <input name="hours" type="number" value="0" min="0" style="width:80px">
      <input name="minutes" type="number" value="0" min="0" style="width:80px">
      <input name="info" placeholder="Info (optional)">
      <button>GENERATE KEY</button>
    </form>

    <?php if(isset($_GET['generated'])): ?>
      <div>Generated key: <b><?php echo htmlspecialchars($_GET['k'] ?? ''); ?></b></div>
    <?php endif; ?>

    <h2>Key Manager</h2>
    <form method="post" action="delete_all.php" onsubmit="return confirm('Delete all keys?');">
      <?php if($_SESSION['is_admin']): ?><button type="submit">DELETE ALL</button><?php endif; ?>
    </form>

    <table border="1" style="width:100%;color:#0f0;background:#000">
      <tr><th>Key</th><th>Info</th><th>Expires</th><th>Actions</th></tr>
      <?php
      $res = $mysqli->query("SELECT * FROM keys_tbl ORDER BY id DESC");
      while($r = $res->fetch_assoc()):
      ?>
        <tr>
          <td><?php echo htmlspecialchars($r['license_key']); ?></td>
          <td><?php echo htmlspecialchars($r['info']); ?></td>
          <td><?php echo $r['expires_at'] ? $r['expires_at'] : 'Never'; ?></td>
          <td>
            <a href="delete_key.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Delete key?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>