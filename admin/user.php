<?php include 'check.php' ?>
<?php

$user = $query->getById('users', $_SESSION['user_id'] ?? 0);
if (!$user) {
  header('Location: ./logout/');
  exit;
}

$error = null;
$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim((string) ($_POST['name'] ?? ''));
  $username = strtolower(trim((string) ($_POST['username'] ?? '')));
  $password = (string) ($_POST['password'] ?? '');

  if ($name === '' || !preg_match('/^[a-z0-9_]{3,30}$/', $username)) {
    $error = 'Username must be 3-30 characters: letters, numbers and underscores.';
  } elseif (strlen($password) < 8) {
    $error = 'The password must be at least 8 characters long.';
  } elseif ($query->select('users', 'id', 'WHERE username = ? AND id <> ?', [$username, $user['id']])) {
    $error = 'This username is already taken.';
  } else {
    $query->update('users', [
      'name' => $name,
      'username' => $username,
      'password' => $query->hashPassword($password),
    ], 'WHERE id = ?', [$user['id']]);
    $_SESSION['username'] = $username;
    $_SESSION['name'] = $name;
    $user = $query->getById('users', $user['id']);
    $saved = true;
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Update User</title>
  <!-- CSS includes -->
  <?php include 'includes/css.php'; ?>
  <link href="../favicon.ico" rel="icon">
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <?php include 'includes/header.php' ?>
    <div class="content-wrapper">

      <section class="content">
        <div class="container-fluid">

          <div class="row">
            <div class="col-md-6 mx-auto">
              <!-- User update form -->
              <div class="card" style="margin-top: 50px">
                <div class="card-header">
                  <h3 class="card-title">Update User</h3>
                </div>

                <?php if ($error): ?>
                  <div class="alert alert-danger m-3"><?= e($error) ?></div>
                <?php endif; ?>
                <!-- Form starts here -->
                <form action="" method="POST">
                  <div class="card-body">
                    <div class="form-group">
                      <label for="name">Full Name</label>
                      <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name"
                        value="<?= e($user['name']) ?>" required>
                    </div>

                    <div class="form-group">
                      <label for="username">Username</label>
                      <input type="text" class="form-control" id="username" name="username" placeholder="Enter username"
                        value="<?= e($user['username']) ?>" required>
                    </div>

                    <div class="form-group">
                      <label for="password">Password</label>
                      <input type="password" class="form-control" id="password" name="password"
                        placeholder="Enter a new password (min. 8 characters)" minlength="8" required>
                    </div>
                  </div>

                  <!-- Submit button -->
                  <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

        </div>
      </section>
    </div>

    <!-- Main Footer -->
    <?php include 'includes/footer.php'; ?>
  </div>

  <!-- SCRIPTS -->
  <?php include 'includes/js.php' ?>
  <?php if ($saved): ?>
    <script>
      Swal.fire({ icon: 'success', title: 'Successfully updated!', text: 'User information has been updated!', confirmButtonText: 'OK' })
        .then(() => { window.location.href = './'; });
    </script>
  <?php endif; ?>
</body>

</html>