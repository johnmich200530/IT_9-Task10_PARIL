<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple PDO CRUD</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

  <h1>Simple PDO CRUD</h1>

  <?php
  $editUser = null;
  if (isset($_GET['edit'])) {
    $users_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
    $stmt->execute([$users_id]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
  }
  ?>

  <!-- FORM CARD -->
  <div class="card">
    <h2><?= $editUser ? 'Update User' : 'Add User' ?></h2>

    <form method="POST">
      <?php if (!empty($editUser)): ?>
        <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
      <?php endif; ?>

      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" 
          value="<?= $editUser['name'] ?? '' ?>" required>

        <label>Email</label>
        <input type="email" name="email" 
          value="<?= $editUser['email'] ?? '' ?>" required>

        <label>Product</label>
        <input type="text" name="product" required>

        <label>Amount</label>
        <input type="number" step="0.01" name="amount" required>
      </div>

      <div class="btn-group">
        <?php if (!empty($editUser)): ?>
          <button type="submit" name="update" class="btn primary">Update</button>
          <a href="landing.php" class="btn cancel">Cancel</a>
        <?php else: ?>
          <button type="submit" name="add" class="btn primary">Add User</button>
        <?php endif; ?>
      </div>
    </form>
  </div>


  <!-- TABLE CARD -->
  <div class="card">
    <h2>User List</h2>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Product</th>
          <th>Amount</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
          <td><?= $user['users_id'] ?></td>
          <td><?= $user['name'] ?></td>
          <td><?= $user['email'] ?></td>
          <td><?= $user['product'] ?></td>
          <td>$<?= number_format($user['amount'],2) ?></td>
          <td>
            <a href="?edit=<?= $user['users_id'] ?>" class="action edit">Edit</a>
            <a href="?delete=<?= $user['users_id'] ?>" class="action delete">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

</div>

</body>
</html>