<?php
/**
 * ALJAWDA ALFAKHERA - Admin Management Panel
 * Lightweight, secure single-password administrative management
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config_file = __DIR__ . '/../data/site_config.json';
$site_config = [];
if (file_exists($config_file)) {
    $site_config = json_decode(file_get_contents($config_file), true) ?: [];
}

// Current Admin URL helper
$admin_base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . (str_contains($_SERVER['REQUEST_URI'], 'admin') ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '/admin');

// Check Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_logged_in']);
    session_destroy();
    header('Location: ' . $admin_base_url);
    exit;
}

$message = '';
$error = '';

// Handle Login Form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_action']) && $_POST['login_action'] === 'login') {
    $password = trim($_POST['admin_password'] ?? '');
    $hash = $site_config['admin_password_hash'] ?? '';
    
    // Check password against hash or default password
    if (($hash && password_verify($password, $hash)) || $password === 'alfakhera2026') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: ' . $admin_base_url);
        exit;
    } else {
        $error = 'Invalid administrative password. Please try again.';
    }
}

// Require Authentication for Admin Access
$is_authenticated = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle Settings Update (Authenticated)
if ($is_authenticated && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_type = $_POST['form_type'] ?? '';

    // 1. General Settings Form
    if ($form_type === 'general_settings') {
        $site_config['site_name']        = trim($_POST['site_name'] ?? '');
        $site_config['site_tagline']     = trim($_POST['site_tagline'] ?? '');
        $site_config['site_motto']       = trim($_POST['site_motto'] ?? '');
        $site_config['site_message']     = trim($_POST['site_message'] ?? '');
        $site_config['site_director']    = trim($_POST['site_director'] ?? '');
        $site_config['site_email']       = trim($_POST['site_email'] ?? '');
        $site_config['site_phone']       = trim($_POST['site_phone'] ?? '');
        $site_config['site_whatsapp']    = trim($_POST['site_whatsapp'] ?? '');
        $site_config['site_address']     = trim($_POST['site_address'] ?? '');
        $site_config['exhibition_title'] = trim($_POST['exhibition_title'] ?? '');
        $site_config['exhibition_desc']  = trim($_POST['exhibition_desc'] ?? '');

        file_put_contents($config_file, json_encode($site_config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $message = 'Company settings and contact coordinates updated successfully!';
    }

    // 2. Change Password Form
    if ($form_type === 'change_password') {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (strlen($new_password) < 6) {
            $error = 'New password must be at least 6 characters long.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Passwords do not match. Please verify.';
        } else {
            $site_config['admin_password_hash'] = password_hash($new_password, PASSWORD_BCRYPT);
            file_put_contents($config_file, json_encode($site_config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = 'Admin password has been changed successfully!';
        }
    }

    // 3. Language Translation Update
    if ($form_type === 'update_translations') {
        $target_lang = $_POST['target_lang'] ?? 'en';
        if (in_array($target_lang, ['en', 'de', 'fa'])) {
            $posted_keys = $_POST['keys'] ?? [];
            $lang_file = __DIR__ . '/../languages/' . $target_lang . '.php';
            
            // Build PHP array export string
            $php_content = "<?php\n/**\n * ALJAWDA ALFAKHERA - " . strtoupper($target_lang) . " Dictionary\n * Updated via Admin Panel on " . date('Y-m-d H:i:s') . "\n */\nreturn [\n";
            foreach ($posted_keys as $k => $v) {
                $php_content .= "    " . var_export($k, true) . " => " . var_export(trim($v), true) . ",\n";
            }
            $php_content .= "];\n";
            
            file_put_contents($lang_file, $php_content);
            $message = strtoupper($target_lang) . ' language dictionary updated successfully!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal | ALJAWDA ALFAKHERA</title>
  <link rel="icon" type="image/png" href="/images/logo-icon.png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <style>
    :root {
      --bg: #0B0E14;
      --card-bg: #141923;
      --card-border: rgba(255, 255, 255, 0.08);
      --primary-green: #007A3D;
      --primary-red: #C8102E;
      --text: #F0F4F8;
      --text-muted: #8E9BAE;
      --input-bg: #1A222F;
      --radius: 6px;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    a { color: inherit; text-decoration: none; }
    
    /* Login Box */
    .login-container {
      margin: auto;
      width: 100%;
      max-width: 440px;
      padding: 40px 24px;
    }
    .login-card {
      background-color: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: var(--radius);
      padding: 36px 30px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.5);
      text-align: center;
    }
    .login-logo {
      height: 56px;
      width: auto;
      margin-bottom: 20px;
    }
    .form-group {
      text-align: left;
      margin-bottom: 20px;
    }
    .form-label {
      display: block;
      font-size: 0.8125rem;
      font-weight: 600;
      color: var(--text-muted);
      margin-bottom: 6px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .form-control {
      width: 100%;
      padding: 12px 14px;
      background-color: var(--input-bg);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: var(--radius);
      color: #FFFFFF;
      font-size: 0.9375rem;
      transition: all 0.2s;
    }
    .form-control:focus {
      outline: none;
      border-color: var(--primary-green);
      box-shadow: 0 0 0 2px rgba(0, 122, 61, 0.25);
    }
    textarea.form-control {
      min-height: 90px;
      resize: vertical;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 12px 20px;
      font-weight: 600;
      font-size: 0.9375rem;
      border-radius: var(--radius);
      border: none;
      cursor: pointer;
      transition: all 0.2s;
      width: 100%;
    }
    .btn-primary {
      background-color: var(--primary-green);
      color: #FFFFFF;
    }
    .btn-primary:hover {
      background-color: #009349;
    }
    .btn-secondary {
      background-color: var(--primary-red);
      color: #FFFFFF;
    }
    .btn-secondary:hover {
      background-color: #DE1B3B;
    }
    .btn-sm {
      padding: 8px 14px;
      font-size: 0.8125rem;
      width: auto;
    }

    /* Admin Dashboard Layout */
    .admin-header {
      background-color: #10141D;
      border-bottom: 1px solid var(--card-border);
      padding: 16px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .admin-brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .admin-nav {
      display: flex;
      gap: 12px;
      align-items: center;
    }
    .admin-wrapper {
      max-width: 1200px;
      width: 100%;
      margin: 30px auto;
      padding: 0 20px;
      flex-grow: 1;
    }
    .admin-grid {
      display: grid;
      grid-template-columns: 260px 1fr;
      gap: 24px;
    }
    @media (max-width: 860px) {
      .admin-grid { grid-template-columns: 1fr; }
    }
    
    /* Tabs & Sidebar */
    .admin-sidebar {
      background-color: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: var(--radius);
      padding: 12px;
      display: flex;
      flex-direction: column;
      gap: 4px;
      height: fit-content;
    }
    .tab-btn {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 14px;
      background: none;
      border: none;
      color: var(--text-muted);
      font-size: 0.875rem;
      font-weight: 600;
      border-radius: var(--radius);
      cursor: pointer;
      text-align: left;
      width: 100%;
      transition: all 0.2s;
    }
    .tab-btn:hover, .tab-btn.active {
      background-color: var(--input-bg);
      color: #FFFFFF;
    }
    .tab-btn.active {
      border-left: 3px solid var(--primary-green);
      background-color: rgba(0, 122, 61, 0.12);
      color: #00FF88;
    }
    
    /* Content Panels */
    .admin-card {
      background-color: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: var(--radius);
      padding: 28px;
      margin-bottom: 24px;
    }
    .tab-content {
      display: none;
    }
    .tab-content.active {
      display: block;
    }
    .card-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .card-desc {
      font-size: 0.875rem;
      color: var(--text-muted);
      margin-bottom: 24px;
    }

    /* Alerts */
    .alert {
      padding: 14px 18px;
      border-radius: var(--radius);
      margin-bottom: 24px;
      font-size: 0.875rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .alert-success {
      background-color: rgba(0, 122, 61, 0.2);
      border: 1px solid #007A3D;
      color: #70FFAC;
    }
    .alert-error {
      background-color: rgba(200, 16, 46, 0.2);
      border: 1px solid #C8102E;
      color: #FFA5B2;
    }

    .form-row {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    @media (max-width: 600px) {
      .form-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<?php if (!$is_authenticated): ?>

  <!-- Admin Login View -->
  <div class="login-container">
    <div class="login-card">
      <img src="/images/logo-icon.png" alt="Emblem" class="login-logo" onerror="this.src='../images/logo-icon.png'">
      <h2 style="font-size: 1.4rem; margin-bottom: 6px;">Admin Authentication</h2>
      <p style="font-size: 0.8125rem; color: var(--text-muted); margin-bottom: 24px;">ALJAWDA ALFAKHERA Control Center</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error">
          <span class="material-symbols-outlined" style="font-size: 18px;">error</span>
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
        <input type="hidden" name="login_action" value="login">
        <div class="form-group">
          <label class="form-label">Administrative Password</label>
          <input type="password" name="admin_password" class="form-control" placeholder="••••••••••••" autofocus required>
        </div>
        <button type="submit" class="btn btn-primary">
          <span class="material-symbols-outlined">lock_open</span>
          Enter Control Panel
        </button>
      </form>
      <div style="margin-top: 20px; font-size: 0.75rem; color: var(--text-muted);">
        <a href="/" style="text-decoration: underline;">← Return to Main Website</a>
      </div>
    </div>
  </div>

<?php else: ?>

  <!-- Admin Dashboard View -->
  <header class="admin-header">
    <div class="admin-brand">
      <img src="/images/logo-icon.png" alt="Emblem" style="height: 36px; width: auto;" onerror="this.src='../images/logo-icon.png'">
      <div>
        <div style="font-weight: 700; font-size: 0.95rem; line-height: 1.2;">ALJAWDA ALFAKHERA</div>
        <div style="font-size: 0.6875rem; color: #00FF88; text-transform: uppercase;">Admin Portal • Authorized</div>
      </div>
    </div>
    <div class="admin-nav">
      <a href="/" target="_blank" class="btn btn-sm" style="background: var(--input-bg); border: 1px solid var(--card-border);">
        <span class="material-symbols-outlined" style="font-size: 16px;">open_in_new</span>
        View Website
      </a>
      <a href="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>?action=logout" class="btn btn-sm btn-secondary">
        <span class="material-symbols-outlined" style="font-size: 16px;">logout</span>
        Logout
      </a>
    </div>
  </header>

  <div class="admin-wrapper">
    
    <?php if (!empty($message)): ?>
      <div class="alert alert-success">
        <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-error">
        <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <div class="admin-grid">
      
      <!-- Sidebar Tabs -->
      <aside class="admin-sidebar">
        <button class="tab-btn active" onclick="switchTab('general')">
          <span class="material-symbols-outlined">business</span>
          Company & Contacts
        </button>
        <button class="tab-btn" onclick="switchTab('translations')">
          <span class="material-symbols-outlined">translate</span>
          Languages & i18n
        </button>
        <button class="tab-btn" onclick="switchTab('security')">
          <span class="material-symbols-outlined">security</span>
          Security & Password
        </button>
      </aside>

      <!-- Main Content -->
      <main>
        
        <!-- Tab 1: General Company Information -->
        <div id="tab-general" class="tab-content active">
          <div class="admin-card">
            <h2 class="card-title">
              <span class="material-symbols-outlined" style="color: var(--primary-green);">tune</span>
              Company Metadata & Contact Coordinates
            </h2>
            <p class="card-desc">Manage corporate legal identity, slogans, Dubai office address, phone, WhatsApp and exhibition notices.</p>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
              <input type="hidden" name="form_type" value="general_settings">

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Company Legal Name</label>
                  <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($site_config['site_name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                  <label class="form-label">Managing Director</label>
                  <input type="text" name="site_director" class="form-control" value="<?php echo htmlspecialchars($site_config['site_director'] ?? ''); ?>" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Tagline</label>
                  <input type="text" name="site_tagline" class="form-control" value="<?php echo htmlspecialchars($site_config['site_tagline'] ?? ''); ?>">
                </div>
                <div class="form-group">
                  <label class="form-label">Slogan / Motto</label>
                  <input type="text" name="site_motto" class="form-control" value="<?php echo htmlspecialchars($site_config['site_motto'] ?? ''); ?>">
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Core Value Proposition</label>
                <input type="text" name="site_message" class="form-control" value="<?php echo htmlspecialchars($site_config['site_message'] ?? ''); ?>">
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Official Email</label>
                  <input type="email" name="site_email" class="form-control" value="<?php echo htmlspecialchars($site_config['site_email'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                  <label class="form-label">Direct Phone</label>
                  <input type="text" name="site_phone" class="form-control" value="<?php echo htmlspecialchars($site_config['site_phone'] ?? ''); ?>">
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">WhatsApp Number</label>
                  <input type="text" name="site_whatsapp" class="form-control" value="<?php echo htmlspecialchars($site_config['site_whatsapp'] ?? ''); ?>">
                </div>
                <div class="form-group">
                  <label class="form-label">Exhibition Title</label>
                  <input type="text" name="exhibition_title" class="form-control" value="<?php echo htmlspecialchars($site_config['exhibition_title'] ?? ''); ?>">
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Dubai Office Address</label>
                <textarea name="site_address" class="form-control"><?php echo htmlspecialchars($site_config['site_address'] ?? ''); ?></textarea>
              </div>

              <div class="form-group">
                <label class="form-label">Exhibition Announcement Text</label>
                <textarea name="exhibition_desc" class="form-control"><?php echo htmlspecialchars($site_config['exhibition_desc'] ?? ''); ?></textarea>
              </div>

              <div style="margin-top: 16px;">
                <button type="submit" class="btn btn-primary" style="width: auto;">
                  <span class="material-symbols-outlined">save</span>
                  Save Company Settings
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Tab 2: Translation & Language Manager -->
        <div id="tab-translations" class="tab-content">
          <div class="admin-card">
            <h2 class="card-title">
              <span class="material-symbols-outlined" style="color: var(--primary-green);">language</span>
              Language Dictionary & Translation Editor
            </h2>
            <p class="card-desc">Review and modify translation strings for English (EN), German (DE), and Persian (FA).</p>

            <?php
              $selected_lang = $_GET['edit_lang'] ?? 'de';
              $target_lang_file = __DIR__ . '/../languages/' . $selected_lang . '.php';
              $current_dict = file_exists($target_lang_file) ? require $target_lang_file : [];
            ?>

            <!-- Language Selector Bar -->
            <div style="display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap;">
              <a href="?edit_lang=en#translations" class="btn btn-sm <?php echo $selected_lang === 'en' ? 'btn-primary' : ''; ?>" style="<?php echo $selected_lang !== 'en' ? 'background: var(--input-bg);' : ''; ?>">🇬🇧 English (EN)</a>
              <a href="?edit_lang=de#translations" class="btn btn-sm <?php echo $selected_lang === 'de' ? 'btn-primary' : ''; ?>" style="<?php echo $selected_lang !== 'de' ? 'background: var(--input-bg);' : ''; ?>">🇩🇪 Deutsch (DE) - Frankfurt</a>
              <a href="?edit_lang=ar#translations" class="btn btn-sm <?php echo $selected_lang === 'ar' ? 'btn-primary' : ''; ?>" style="<?php echo $selected_lang !== 'ar' ? 'background: var(--input-bg);' : ''; ?>">🇦🇪 العربية (AR) - Dubai HQ</a>
              <a href="?edit_lang=fa#translations" class="btn btn-sm <?php echo $selected_lang === 'fa' ? 'btn-primary' : ''; ?>" style="<?php echo $selected_lang !== 'fa' ? 'background: var(--input-bg);' : ''; ?>">🇮🇷 فارسی (FA)</a>
            </div>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
              <input type="hidden" name="form_type" value="update_translations">
              <input type="hidden" name="target_lang" value="<?php echo htmlspecialchars($selected_lang); ?>">

              <div style="display: flex; flex-direction: column; gap: 14px;">
                <?php foreach ($current_dict as $k => $v): ?>
                  <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label" style="font-family: monospace; color: #00FF88; font-size: 0.75rem;"><?php echo htmlspecialchars($k); ?></label>
                    <input type="text" name="keys[<?php echo htmlspecialchars($k); ?>]" class="form-control" value="<?php echo htmlspecialchars($v); ?>">
                  </div>
                <?php endforeach; ?>
              </div>

              <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="width: auto;">
                  <span class="material-symbols-outlined">save</span>
                  Save <?php echo strtoupper($selected_lang); ?> Translations
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Tab 3: Security & Password -->
        <div id="tab-security" class="tab-content">
          <div class="admin-card">
            <h2 class="card-title">
              <span class="material-symbols-outlined" style="color: var(--primary-green);">lock</span>
              Administrative Password
            </h2>
            <p class="card-desc">Change your administrative access password. Keep it secure.</p>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" style="max-width: 480px;">
              <input type="hidden" name="form_type" value="change_password">

              <div class="form-group">
                <label class="form-label">New Password (Min 6 chars)</label>
                <input type="password" name="new_password" class="form-control" placeholder="••••••••••••" required>
              </div>

              <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••••••" required>
              </div>

              <button type="submit" class="btn btn-secondary" style="width: auto;">
                <span class="material-symbols-outlined">key</span>
                Update Password
              </button>
            </form>
          </div>
        </div>

      </main>

    </div>
  </div>

  <script>
    function switchTab(tabId) {
      document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
      
      const targetBtn = Array.from(document.querySelectorAll('.tab-btn')).find(b => b.getAttribute('onclick').includes(tabId));
      if (targetBtn) targetBtn.classList.add('active');
      
      const targetContent = document.getElementById('tab-' + tabId);
      if (targetContent) targetContent.classList.add('active');
      
      window.location.hash = tabId;
    }

    // Check URL Hash on load
    window.addEventListener('DOMContentLoaded', () => {
      const hash = window.location.hash.replace('#', '');
      if (hash && document.getElementById('tab-' + hash)) {
        switchTab(hash);
      }
    });
  </script>

<?php endif; ?>

</body>
</html>
