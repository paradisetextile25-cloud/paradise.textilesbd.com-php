<?php
/**
 * =====================================================================
 * Paradise Textiles — cPanel Production Setup Script
 * =====================================================================
 *
 * PURPOSE:
 *   Runs all required Laravel setup commands on shared hosting
 *   where SSH/Terminal access is not available.
 *
 * USAGE:
 *   1. Upload project files to server (see deployment guide)
 *   2. Rename .env.production → .env and fill in real credentials
 *   3. Visit: https://paradise.textilesbd.com/setup.php?token=paradise_deploy_2026_secure_key
 *   4. Wait for all steps to complete (green checkmarks)
 *   5. !! DELETE THIS FILE IMMEDIATELY AFTER SUCCESS !!
 *      → cPanel File Manager → public/ → delete setup.php
 *
 * SECURITY:
 *   - Token-protected (change SETUP_TOKEN below before uploading)
 *   - This file must NOT remain on server after setup
 *   - Never commit real .env credentials to GitHub
 * =====================================================================
 */

// =====================================================================
// ⚠️  CHANGE THIS TOKEN before uploading to your server!
// =====================================================================
define('SETUP_TOKEN', 'paradise_deploy_2026_secure_key');
// =====================================================================

// ── Security gate ────────────────────────────────────────────────────
if (!isset($_GET['token']) || !hash_equals(SETUP_TOKEN, $_GET['token'])) {
    http_response_code(403);
    die('<!DOCTYPE html><html><body style="font-family:sans-serif;padding:50px;background:#1a1a2e;color:#e94560;">
        <h1>403 — Access Denied</h1>
        <p>Provide <code style="background:#16213e;padding:3px 8px;border-radius:4px;">?token=YOUR_TOKEN</code> in the URL.</p>
        </body></html>');
}

// ── Configuration ────────────────────────────────────────────────────
$basePath  = dirname(__DIR__);     // Project root (one level above public/)
$phpBin    = PHP_BINARY ?: 'php';  // PHP binary path
$artisan   = $basePath . '/artisan';
$envFile   = $basePath . '/.env';
$envProd   = $basePath . '/.env.production';

set_time_limit(300); // 5 minutes max execution

// ── Helpers ──────────────────────────────────────────────────────────
function badge(bool $ok, string $pass = 'PASS', string $fail = 'FAIL'): string {
    $color = $ok ? '#00c851' : '#ff4444';
    $text  = $ok ? $pass : $fail;
    return "<span style='background:{$color};color:#fff;padding:2px 8px;border-radius:4px;font-size:12px;font-weight:bold;'>{$text}</span>";
}

function sectionHead(string $title, string $icon = '▶'): void {
    echo "<div style='margin-top:24px;'>";
    echo "<h3 style='color:#f39c12;border-bottom:1px solid #333;padding-bottom:6px;margin-bottom:10px;'>{$icon} {$title}</h3>";
}

function sectionEnd(): void { echo "</div>"; }

function row(string $label, bool $ok, string $detail = ''): void {
    $icon = $ok ? '✅' : '❌';
    echo "<div style='padding:4px 0;'>{$icon} <strong>{$label}</strong>";
    if ($detail) echo " <span style='color:#aaa;font-size:12px;'>— {$detail}</span>";
    echo "</div>";
}

function runArtisan(string $label, string $cmd, bool $required = true): bool {
    global $phpBin, $artisan;
    echo "<div style='margin:8px 0;padding:10px;background:#1a1a1a;border-radius:6px;border-left:3px solid #333;'>";
    echo "<strong style='color:#e0e0e0;'>▷ {$label}</strong><br>";

    $fullCmd = escapeshellarg($phpBin) . ' ' . escapeshellarg($artisan) . ' ' . $cmd . ' 2>&1';
    $output  = shell_exec($fullCmd);
    $output  = trim($output ?? '(no output)');
    $success = stripos($output, 'error') === false && stripos($output, 'exception') === false
               && stripos($output, 'fatal') === false;

    echo "<pre style='margin:8px 0 0;padding:8px;background:#0d0d0d;border-radius:4px;font-size:12px;color:" . ($success ? '#7ec8e3' : '#ff6b6b') . ";white-space:pre-wrap;word-break:break-all;'>";
    echo htmlspecialchars($output);
    echo "</pre>";
    echo "<div style='margin-top:6px;'>" . badge($success) . "</div>";
    echo "</div>";
    ob_flush(); flush();
    return $success;
}

function checkExtension(string $ext): void {
    $loaded = extension_loaded($ext);
    row($ext, $loaded, $loaded ? 'loaded' : 'MISSING — enable in PHP Selector');
}

function ensureDir(string $path, int $mode = 0775): bool {
    if (!is_dir($path)) {
        return @mkdir($path, $mode, true);
    }
    return true;
}

// ── HTML Output ──────────────────────────────────────────────────────
header('Content-Type: text/html; charset=UTF-8');
echo '<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Paradise Textiles — Server Setup</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: "Segoe UI", system-ui, sans-serif; background: #0f0f0f; color: #e0e0e0; padding: 24px; line-height: 1.6; }
  .container { max-width: 900px; margin: 0 auto; }
  .header { background: linear-gradient(135deg, #1a1a2e, #16213e); border: 1px solid #f39c12; border-radius: 12px; padding: 24px; margin-bottom: 24px; }
  .header h1 { color: #f39c12; font-size: 28px; margin-bottom: 4px; }
  .header p { color: #aaa; font-size: 14px; }
  .section { background: #161616; border: 1px solid #2a2a2a; border-radius: 8px; padding: 20px; margin-bottom: 16px; }
  pre { background: #0a0a0a; border-radius: 6px; padding: 12px; font-size: 12px; white-space: pre-wrap; word-break: break-all; overflow: auto; }
  code { background: #1e1e1e; padding: 2px 6px; border-radius: 4px; font-size: 13px; color: #f39c12; }
  .alert-danger  { background: #2d0a0a; border: 1px solid #ff4444; border-radius: 8px; padding: 16px; margin: 16px 0; color: #ff6b6b; }
  .alert-success { background: #0a2d0a; border: 1px solid #00c851; border-radius: 8px; padding: 16px; margin: 16px 0; color: #00c851; }
  .alert-warning { background: #2d200a; border: 1px solid #f39c12; border-radius: 8px; padding: 16px; margin: 16px 0; color: #f5c842; }
  h3 { color: #f39c12; margin-bottom: 12px; }
  a { color: #3498db; }
  ul { padding-left: 20px; }
  li { margin: 4px 0; }
  hr { border: none; border-top: 1px solid #2a2a2a; margin: 24px 0; }
</style>
</head><body><div class="container">';

echo '<div class="header">
  <h1>🌟 Paradise Textiles — Server Setup</h1>
  <p>Production setup script for cPanel / Namecheap shared hosting</p>
  <p style="margin-top:8px;color:#f5c842;">⏱ Started: ' . date('Y-m-d H:i:s T') . '</p>
</div>';

ob_flush(); flush();

// ====================================================================
// SECTION 1 — PHP ENVIRONMENT CHECK
// ====================================================================
echo '<div class="section">';
sectionHead('PHP Environment', '🔍');

$phpVersion = PHP_VERSION;
$phpOk = version_compare($phpVersion, '8.2.0', '>=');
row("PHP Version: {$phpVersion}", $phpOk, $phpOk ? 'OK — 8.2+ required' : 'ERROR — Upgrade to PHP 8.2+ in cPanel PHP Selector');
row("PHP Binary: {$phpBin}", true);
row("Server: " . php_uname('s') . ' ' . php_uname('r'), true);

sectionEnd();

if (!$phpOk) {
    echo '<div class="alert-danger">
    <strong>🛑 PHP version too old!</strong><br>
    Go to cPanel → Software → PHP Selector (or MultiPHP Manager) → Select PHP 8.2 or 8.3
    </div>';
}

// ====================================================================
// SECTION 2 — REQUIRED EXTENSIONS
// ====================================================================
echo '<div class="section">';
sectionHead('PHP Extensions', '🔌');

$required = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'tokenizer',
             'xml', 'ctype', 'fileinfo', 'json', 'bcmath', 'gd'];
$optional = ['intl', 'exif', 'zip'];

echo '<strong style="color:#aaa;font-size:13px;">Required:</strong><div style="margin:8px 0 12px;">';
$extErrors = 0;
foreach ($required as $ext) {
    $ok = extension_loaded($ext);
    if (!$ok) $extErrors++;
    row($ext, $ok, $ok ? '' : 'Enable in cPanel → PHP Selector → Extensions');
}
echo '</div>';
echo '<strong style="color:#aaa;font-size:13px;">Optional:</strong><div style="margin:8px 0;">';
foreach ($optional as $ext) {
    row($ext, extension_loaded($ext), extension_loaded($ext) ? '' : 'recommended but not required');
}
echo '</div>';
sectionEnd();

if ($extErrors > 0) {
    echo "<div class='alert-danger'>
    <strong>🛑 {$extErrors} required extension(s) missing!</strong><br>
    Go to cPanel → Software → PHP Selector → Extensions → enable missing ones → Apply
    </div>";
}

// ====================================================================
// SECTION 3 — ENVIRONMENT FILE (.env)
// ====================================================================
echo '<div class="section">';
sectionHead('.env Configuration', '⚙️');

$envExists = file_exists($envFile);

if (!$envExists && file_exists($envProd)) {
    // Auto-copy .env.production → .env
    $copied = @copy($envProd, $envFile);
    row('.env.production → .env (auto-copied)', $copied,
        $copied ? 'Fill in your real DB/Stripe credentials via File Manager' : 'Copy failed — do it manually via File Manager');
    $envExists = $copied;
} else {
    row('.env file', $envExists,
        $envExists ? 'exists' : 'MISSING — upload .env via File Manager (rename .env.production)');
}

if ($envExists) {
    // Check APP_KEY
    $envContent = file_get_contents($envFile);
    $keySet = preg_match('/^APP_KEY=base64:.+/m', $envContent) === 1;
    row('APP_KEY', $keySet, $keySet ? 'is set' : 'empty — will be generated below');

    // Check APP_DEBUG
    $debugOff = preg_match('/^APP_DEBUG=false/m', $envContent) === 1;
    row('APP_DEBUG=false', $debugOff, $debugOff ? 'correct for production' : 'WARNING: set to false in your .env!');

    // Check DB credentials are not placeholder
    $dbSet = !preg_match('/REPLACE_ME|cpanelusername/', $envContent);
    row('DB credentials filled in', $dbSet, $dbSet ? 'looks good' : 'REPLACE_ME placeholders still present — edit .env!');
}

sectionEnd();

if (!$envExists) {
    echo '<div class="alert-danger">
    <strong>🛑 .env file is missing!</strong><br>
    <ol style="margin-top:8px;padding-left:20px;">
    <li>Open cPanel File Manager → navigate to your project root</li>
    <li>Find <code>.env.production</code> → copy it → rename to <code>.env</code></li>
    <li>Edit <code>.env</code> → fill in DB_DATABASE, DB_USERNAME, DB_PASSWORD</li>
    <li>Reload this page to continue setup</li>
    </ol>
    </div>';
    echo '</div></body></html>';
    exit;
}

// ====================================================================
// SECTION 4 — DIRECTORY PERMISSIONS
// ====================================================================
echo '<div class="section">';
sectionHead('Directory Permissions', '📁');

$dirs = [
    'storage'                          => 0775,
    'storage/logs'                     => 0775,
    'storage/framework'                => 0775,
    'storage/framework/cache'          => 0775,
    'storage/framework/cache/data'     => 0775,
    'storage/framework/sessions'       => 0775,
    'storage/framework/views'          => 0775,
    'storage/app'                      => 0775,
    'storage/app/public'               => 0775,
    'storage/app/private'              => 0775,
    'bootstrap/cache'                  => 0775,
];

$permErrors = 0;
foreach ($dirs as $dir => $mode) {
    $path = $basePath . '/' . $dir;
    ensureDir($path, $mode);
    if (!is_writable($path)) {
        @chmod($path, $mode);
    }
    $writable = is_writable($path);
    if (!$writable) $permErrors++;
    row($dir, $writable, $writable ? 'writable ✓' : 'NOT writable — chmod 775 via File Manager');
}
sectionEnd();

if ($permErrors > 0) {
    echo "<div class='alert-warning'>
    <strong>⚠️ Permission issues detected.</strong><br>
    Go to cPanel File Manager → select the storage/ folder → Change Permissions → set to 755 recursively.
    Then run: <code>chmod -R 775 storage bootstrap/cache</code> in cPanel Terminal if available.
    </div>";
}

// ====================================================================
// SECTION 5 — DATABASE CONNECTION TEST
// ====================================================================
echo '<div class="section">';
sectionHead('Database Connection Test', '🗄️');

$envVars = [];
foreach (file($envFile) as $line) {
    $line = trim($line);
    if (str_starts_with($line, '#') || !str_contains($line, '=')) continue;
    [$k, $v] = explode('=', $line, 2);
    $envVars[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
}

$dbHost = $envVars['DB_HOST'] ?? 'localhost';
$dbName = $envVars['DB_DATABASE'] ?? '';
$dbUser = $envVars['DB_USERNAME'] ?? '';
$dbPass = $envVars['DB_PASSWORD'] ?? '';

$dbReady = false;
if ($dbName && $dbUser && !str_contains($dbName, 'REPLACE') && !str_contains($dbUser, 'cpanelusername')) {
    try {
        $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]);
        $dbReady = true;
        row("Connected to: {$dbName}@{$dbHost}", true, 'MySQL connection successful');
        $tableCount = $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '{$dbName}'")->fetchColumn();
        row("Existing tables: {$tableCount}", true);
    } catch (PDOException $e) {
        row("Database connection", false, htmlspecialchars($e->getMessage()));
    }
} else {
    row('Database credentials', false, 'Still contains REPLACE_ME placeholders — edit .env first!');
}
sectionEnd();

if (!$dbReady) {
    echo '<div class="alert-danger">
    <strong>🛑 Cannot connect to database!</strong><br>
    <ol style="margin-top:8px;padding-left:20px;">
    <li>cPanel → MySQL Databases → Create database (e.g. <code>user_paradise</code>)</li>
    <li>Create a database user with a strong password</li>
    <li>Add user to database → All Privileges</li>
    <li>Update <code>.env</code>: DB_DATABASE, DB_USERNAME, DB_PASSWORD</li>
    <li>Reload this page</li>
    </ol>
    </div>';
    echo '</div></body></html>';
    exit;
}

// ====================================================================
// SECTION 6 — ARTISAN COMMANDS
// ====================================================================
echo '<div class="section">';
sectionHead('Running Artisan Setup Commands', '⚡');

$results = [];

$results['key']     = runArtisan('Generate Application Key', 'key:generate --force');
$results['migrate'] = runArtisan('Run Database Migrations', 'migrate --force');
$results['seed']    = runArtisan('Seed Database (sample data)', 'db:seed --force');
$results['link']    = runArtisan('Create Storage Symlink', 'storage:link --force');
$results['config']  = runArtisan('Cache Configuration', 'config:cache');
$results['route']   = runArtisan('Cache Routes', 'route:cache');
$results['view']    = runArtisan('Cache Views', 'view:cache');

sectionEnd();

// ====================================================================
// SECTION 7 — FINAL SUMMARY
// ====================================================================
$totalFailed = count(array_filter($results, fn($v) => !$v));
$allPassed   = $totalFailed === 0 && $extErrors === 0 && $permErrors === 0 && $dbReady;

echo '<div class="section">';
sectionHead('Setup Summary', '📊');

$labels = [
    'key'     => 'Application Key Generated',
    'migrate' => 'Migrations Completed',
    'seed'    => 'Database Seeded',
    'link'    => 'Storage Symlink Created',
    'config'  => 'Config Cached',
    'route'   => 'Routes Cached',
    'view'    => 'Views Cached',
];
foreach ($results as $k => $ok) {
    row($labels[$k], $ok);
}
sectionEnd();

// Final verdict
if ($allPassed) {
    echo '<div class="alert-success">
    <h3 style="color:#00c851;">✅ SETUP COMPLETE — All steps passed!</h3>
    <p>Your Paradise Textiles site is ready. Test your site using the links below.</p>
    </div>';
} else {
    echo "<div class='alert-warning'>
    <strong>⚠️ Setup completed with {$totalFailed} issue(s).</strong><br>
    Review the red steps above. Check <code>storage/logs/laravel.log</code> for detailed errors.
    </div>";
}

// ====================================================================
// SECTION 8 — VERIFICATION LINKS
// ====================================================================
$appUrl = rtrim($envVars['APP_URL'] ?? '', '/');
echo '<div class="section">';
sectionHead('Test Your Website', '🌐');
echo '<ul style="list-style:none;padding:0;">';
$links = [
    '/'          => 'Home Page',
    '/products'  => 'Product Catalog',
    '/login'     => 'Login Page',
    '/register'  => 'Register Page',
    '/admin'     => 'Admin Panel',
];
foreach ($links as $path => $label) {
    echo "<li style='padding:4px 0;'>→ <a href='{$appUrl}{$path}' target='_blank'>{$label}</a> <code>{$appUrl}{$path}</code></li>";
}
echo '</ul>';
echo '<div style="margin-top:12px;padding:10px;background:#1a1a1a;border-radius:6px;">
<strong>Admin Credentials:</strong><br>
Email: <code>admin@paradise.textilesbd.com</code><br>
Password: <code>admin1234</code><br>
<em style="color:#f39c12;font-size:12px;">⚠️ Change the admin password immediately after first login!</em>
</div>';
sectionEnd();

// ====================================================================
// SECTION 9 — DELETE THIS FILE
// ====================================================================
echo '<div class="alert-danger" style="border-width:2px;">
<h3>🗑️ !! DELETE THIS FILE IMMEDIATELY !!</h3>
<p>This setup script is a security risk if left on the server.</p>
<p style="margin-top:8px;"><strong>Method 1 — cPanel File Manager:</strong><br>
  Navigate to <code>public_html/public/setup.php</code> (or your subdomain root) → right-click → Delete</p>
<p style="margin-top:8px;"><strong>Method 2 — cPanel Terminal (if available):</strong><br>
  <code>rm /home/yourusername/paradise_textiles/public/setup.php</code></p>
<p style="margin-top:8px;"><strong>Method 3 — FTP:</strong><br>
  Connect with FileZilla → navigate to <code>/public/</code> → delete <code>setup.php</code></p>
</div>';

echo '<p style="text-align:center;color:#555;font-size:12px;margin-top:24px;">
  Paradise Textiles Setup Script — ' . date('Y') . '
</p>';
echo '</div></body></html>';
