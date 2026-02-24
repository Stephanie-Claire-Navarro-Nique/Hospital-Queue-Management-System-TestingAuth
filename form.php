<?php
session_start();
date_default_timezone_set('Asia/Manila');

if (isset($_SESSION['name']) && isset($_SESSION['email']) && isset($_SESSION['password'])) {
    header("Location: dashboard.php");
    exit();
}

$errors   = [];
$name     = '';
$email    = '';
$password = '';

$theme = $_GET['theme'] ?? ($_COOKIE['ui_theme'] ?? 'light');
if (in_array($theme, ['light', 'dark'])) {
    setcookie('ui_theme', $theme, time() + 60 * 60 * 24 * 30, '/');
}

$remembered_name = $_COOKIE['remember_name'] ?? '';
if (empty($name) && !empty($remembered_name)) {
    $name = $remembered_name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (!preg_match('/^[A-Za-z., ]{5,}$/', $name)) {
        $errors[] = "Name must be letters, dots, or commas only · minimum 5 characters.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) !== 8) {
        $errors[] = "Password must be exactly 8 characters.";
    }

    if (empty($errors)) {
        $_SESSION['name']       = $name;
        $_SESSION['email']      = $email;
        $_SESSION['password']   = $password;
        $_SESSION['login_time'] = date('Y-m-d H:i:s');

        setcookie('user_name', $name, time() + 60 * 60 * 24 * 7, '/');

        if ($remember) {
            setcookie('remember_name', $name, time() + 60 * 60 * 24 * 30, '/');
        } else {
            setcookie('remember_name', '', time() - 3600, '/');
        }

        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Sign In – CareQueue</title>
  <link rel="stylesheet" href="auth-style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body class="auth-page <?= ($theme === 'dark' ? 'dark' : '') ?>">

  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="blob blob-3"></div>

  <header class="site-header auth-header">
    <div class="brand">Care<em>Queue</em></div>
    <div class="header-right">
      <a href="form.php?theme=<?= ($theme === 'dark' ? 'light' : 'dark') ?>" class="theme-toggle">
        <i class="fa-solid <?= ($theme === 'dark' ? 'fa-sun' : 'fa-moon') ?>"></i>
        <?= ($theme === 'dark' ? 'Light' : 'Dark') ?>
      </a>
    </div>
  </header>

  <div class="auth-wrap">
    <div class="gradient-bar"></div>
    <div class="auth-card">

      <div class="icon-wrap">
        <i class="fa-solid fa-user-nurse"></i>
      </div>

      <h1 class="auth-title">Staff Access</h1>
      <p class="auth-sub">Hospital Management Queue System Portal</p>

      <?php if (!empty($errors)): ?>
      <div class="alert-err">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <form method="POST" action="form.php">
        <div class="field">
          <label><i class="fa-solid fa-user fa-xs"></i> Full Name</label>
          <input type="text" name="name" placeholder="e.g. Maria Santos" value="<?= htmlspecialchars($name ?: $remembered_name) ?>"/>
          <p class="hint">Letters, dots, commas only · min 5 characters</p>
        </div>
        <div class="field">
          <label><i class="fa-solid fa-envelope fa-xs"></i> Email Address</label>
          <input type="email" name="email" placeholder="you@hospital.com" value="<?= htmlspecialchars($email) ?>"/>
          <p class="hint">Cannot be empty · must be a valid email</p>
        </div>
        <div class="field">
          <label><i class="fa-solid fa-lock fa-xs"></i> Password</label>
          <input type="password" name="password" placeholder="Enter your password" maxlength="8"/>
          <p class="hint">Must be exactly 8 characters</p>
        </div>
        <div class="check-row">
          <input type="checkbox" name="remember" id="rem"
                 <?= !empty($remembered_name) ? 'checked' : '' ?>/>
          <label for="rem">Remember my name on this device</label>
        </div>
        <button type="submit" class="btn-main">
          <i class="fa-solid fa-arrow-right-to-bracket"></i> Continue to Dashboard
        </button>
      </form>

      <div class="info-box">
        <p><i class="fa-solid fa-circle-info fa-xs"></i>Please fulfill all the forms. Just follow what is needed.</p>
      </div>

    </div>
  </div>

</body>
</html>