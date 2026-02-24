<?php
session_start();

if (!isset($_SESSION['name']) || !isset($_SESSION['email']) || !isset($_SESSION['password'])) {
    header("Location: form.php");
    exit();
}

$name        = $_SESSION['name'];
$email       = $_SESSION['email'];
$password    = $_SESSION['password'];
$login_time  = $_SESSION['login_time'] ?? '—';
$cookieName  = $_COOKIE['user_name']     ?? null;
$remCookie   = $_COOKIE['remember_email'] ?? null;

$theme = $_GET['theme'] ?? ($_COOKIE['ui_theme'] ?? 'light');
if (in_array($theme, ['light', 'dark'])) {
    setcookie('ui_theme', $theme, time() + 60 * 60 * 24 * 30, '/');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Dashboard – CareQueue</title>
  <link rel="stylesheet" href="auth-style.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body class="app-page <?= ($theme === 'dark' ? 'dark' : '') ?>">

  <header class="site-header">
    <div class="brand">Care<em>Queue</em></div>
    <span class="nav-user">Hello, <strong><?= htmlspecialchars($name) ?></strong></span>
    <a href="dashboard.php?theme=<?= ($theme === 'dark' ? 'light' : 'dark') ?>" class="theme-toggle">
      <i class="fa-solid <?= ($theme === 'dark' ? 'fa-sun' : 'fa-moon') ?>"></i>
      <?= ($theme === 'dark' ? 'Light' : 'Dark') ?>
    </a>
    <a href="logout.php" class="nav-btn danger">
      <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
  </header>

  <main class="main narrow">

    <div class="greeting">
      <h2><i class="fa-solid fa-gauge-high"></i> Welcome Back!</h2>
      <p>You are authenticated and viewing a protected page.</p>
    </div>

    <div class="auth-demo-grid">

      <!-- SESSION DATA -->
      <div class="panel">
        <div class="panel-head">
          <h3><i class="fa-solid fa-id-card"></i> Session Data</h3>
          <span class="badge b-done"><i class="fa-solid fa-circle-check fa-xs"></i> Active</span>
        </div>
        <div class="panel-body p24">
          <p class="data-label">Stored in <code>$_SESSION</code></p>
          <div class="data-rows">
            <div class="data-row">
              <span class="data-key"><i class="fa-solid fa-user fa-xs"></i> Name</span>
              <span class="data-val"><?= htmlspecialchars($name) ?></span>
            </div>
            <div class="data-row">
              <span class="data-key"><i class="fa-solid fa-envelope fa-xs"></i> Email</span>
              <span class="data-val"><?= htmlspecialchars($email) ?></span>
            </div>
            <div class="data-row">
              <span class="data-key"><i class="fa-solid fa-lock fa-xs"></i> Password</span>
              <span class="data-val"><?= str_repeat('●', strlen($password)) ?></span>
            </div>
            <div class="data-row">
              <span class="data-key"><i class="fa-solid fa-clock fa-xs"></i> Login Time</span>
              <span class="data-val" style="font-size:.8rem;"><?= htmlspecialchars($login_time) ?></span>
            </div>
            <div class="data-row">
              <span class="data-key"><i class="fa-solid fa-key fa-xs"></i> Session ID</span>
              <span class="data-val mono"><?= session_id() ?></span>
            </div>
          </div>
        </div>
      </div>

      <!-- COOKIE DATA -->
      <div class="panel">
        <div class="panel-head">
          <h3><i class="fa-solid fa-cookie-bite"></i> Cookie Data</h3>
          <?php if ($cookieName): ?>
            <span class="badge b-done"><i class="fa-solid fa-circle-check fa-xs"></i> Found</span>
          <?php else: ?>
            <span class="badge b-wait"><i class="fa-solid fa-circle-xmark fa-xs"></i> None</span>
          <?php endif; ?>
        </div>
        <div class="panel-body p24">
          <p class="data-label">Stored in <code>$_COOKIE</code></p>
          <?php if ($cookieName || $remCookie): ?>
          <div class="data-rows">
            <?php if ($cookieName): ?>
            <div class="data-row">
              <span class="data-key"><i class="fa-solid fa-tag fa-xs"></i> user_name</span>
              <span class="data-val"><?= htmlspecialchars($cookieName) ?></span>
            </div>
            <div class="data-row">
              <span class="data-key"><i class="fa-solid fa-clock fa-xs"></i> Expires</span>
              <span class="data-val">7 days from login</span>
            </div>
            <?php endif; ?>
            <div class="data-row">
              <span class="data-key"><i class="fa-solid fa-thumbtack fa-xs"></i> remember_email</span>
              <span class="data-val">
                <?php if ($remCookie): ?>
                  <span style="color:var(--mint-d);"><?= htmlspecialchars($remCookie) ?></span>
                <?php else: ?>
                  <span style="color:var(--muted);font-weight:400;">Not set</span>
                <?php endif; ?>
              </span>
            </div>
          </div>
          <?php else: ?>
          <p class="no-data" style="padding:20px 0;">
            <i class="fa-solid fa-circle-xmark" style="font-size:1.5rem;display:block;margin-bottom:8px;opacity:.4;"></i>
            No cookies found. They may have been cleared.
          </p>
          <?php endif; ?>
        </div>
      </div>

      <!-- AUTH SCENARIO TABLE -->
      <div class="panel span-full">
        <div class="panel-head">
          <h3><i class="fa-solid fa-shield-halved"></i> Authentication Status</h3>
        </div>
        <div class="panel-body p24">
          <p class="data-label">Current auth scenarios</p>
          <table class="auth-table">
            <thead>
              <tr>
                <th><i class="fa-solid fa-list-check fa-xs"></i> Scenario</th>
                <th><i class="fa-solid fa-circle-dot fa-xs"></i> Result</th>
                <th><i class="fa-solid fa-circle-dot fa-xs"></i> Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Form submitted with valid data</td>
                <td>Access dashboard</td>
                <td><span class="badge b-done"><i class="fa-solid fa-check fa-xs"></i> You are here</span></td>
              </tr>
              <tr>
                <td>Direct access to dashboard.php (no session)</td>
                <td>Redirect to form</td>
                <td><span class="badge b-wait"><i class="fa-solid fa-arrow-right fa-xs"></i> Enforced</span></td>
              </tr>
              <tr>
                <td>Page refresh with session active</td>
                <td>Still logged in</td>
                <td><span class="badge b-done"><i class="fa-solid fa-check fa-xs"></i> Active</span></td>
              </tr>
              <tr>
                <td>Remember Me checked on login</td>
                <td>Email pre-filled next visit</td>
                <td>
                  <?php if ($remCookie): ?>
                    <span class="badge b-done"><i class="fa-solid fa-cookie-bite fa-xs"></i> Cookie set</span>
                  <?php else: ?>
                    <span class="badge b-wait"><i class="fa-solid fa-cookie-bite fa-xs"></i> Not set</span>
                  <?php endif; ?>
                </td>
              </tr>
              <tr>
                <td>Session destroyed (logout)</td>
                <td>Access denied, redirect</td>
                <td><span class="badge b-wait"><i class="fa-solid fa-arrow-right fa-xs"></i> Click logout</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <div class="logout-section">
      <a href="logout.php" class="btn-logout">
        <i class="fa-solid fa-right-from-bracket"></i> Destroy Session &amp; Logout
      </a>
    </div>

  </main>

</body>
</html>
