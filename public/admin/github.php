<?php
// The app secret lives one directory above public_html, outside FTP deployment.
ini_set('display_errors', '0');
const SITE = 'https://vishnushettigar.com';
const CALLBACK = SITE . '/admin/github.php';
const OWNER = 49974615;
const REPO = 'vishnushettigar/vishnu-portfolio';
$store = dirname(__DIR__, 2) . '/.portfolio-github.json';
$nonce = bin2hex(random_bytes(16));
header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'; base-uri 'none'; script-src 'nonce-$nonce'; form-action https://github.com");
header('Content-Type: text/html; charset=utf-8');

function stop($message, $status = 400) {
    http_response_code($status);
    exit(htmlspecialchars($message) . ' <a href="/admin/">Return to the editor</a>');
}

function redirectTo($url) {
    header('Location: ' . $url, true, 303);
    exit;
}

function github($url, $fields = null, $token = null) {
    $headers = ['Accept: application/json', 'User-Agent: Vishnu-Portfolio-Editor'];
    if ($token) $headers[] = 'Authorization: Bearer ' . $token;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_HTTPHEADER => $headers, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15, CURLOPT_CONNECTTIMEOUT => 5,
    ]);
    if ($fields !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($fields));
    $result = json_decode(curl_exec($ch) ?: '', true);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($status < 200 || $status >= 300 || !is_array($result) || isset($result['error'])) {
        stop('GitHub could not complete the request. Check the app installation and try again.', 502);
    }
    return $result;
}

if (($_SERVER['HTTP_HOST'] ?? '') !== 'vishnushettigar.com') stop('Use the main website.');
if (!function_exists('curl_init')) stop('PHP cURL is unavailable.', 503);
session_name('__Host-portfolio');
session_start(['cookie_secure' => true, 'cookie_httponly' => true, 'cookie_path' => '/',
    'cookie_samesite' => 'Lax', 'use_strict_mode' => true, 'use_only_cookies' => true]);

if (isset($_GET['code']) || isset($_GET['error']) || isset($_GET['state'])) {
    $flow = $_SESSION['flow'] ?? [];
    unset($_SESSION['flow']);
    if (empty($flow) || $flow['until'] < time() || !is_string($_GET['state'] ?? null)
        || !hash_equals($flow['state'], $_GET['state'])) stop('Invalid or expired sign-in.');
    $code = $_GET['code'] ?? '';
    if (!is_string($code) || !preg_match('/^[A-Za-z0-9_-]{1,256}$/D', $code)) stop('Sign-in cancelled.');

    if ($flow['setup']) {
        if (file_exists($store)) stop('Already configured.');
        $app = github("https://api.github.com/app-manifests/$code/conversions", []);
        if (($app['owner']['id'] ?? null) !== OWNER || empty($app['client_id']) ||
            empty($app['client_secret']) || !preg_match('/^[a-z0-9-]+$/D', $app['slug'] ?? '')) {
            stop('Only the portfolio owner can register the app.', 403);
        }
        umask(0077);
        $file = fopen($store, 'x');
        $config = json_encode(array_intersect_key($app, array_flip(['client_id', 'client_secret', 'slug'])));
        if (!$file || fwrite($file, $config) !== strlen($config)) stop('Unable to save app configuration.', 500);
        fclose($file);
        redirectTo('https://github.com/apps/' . $app['slug'] . '/installations/new');
    }

    $config = json_decode(file_get_contents($store), true);
    $result = github('https://github.com/login/oauth/access_token', [
        'client_id' => $config['client_id'], 'client_secret' => $config['client_secret'],
        'code' => $code, 'redirect_uri' => CALLBACK, 'code_verifier' => $flow['verifier'],
    ]);
    $token = $result['access_token'] ?? '';
    if (!$token || (github('https://api.github.com/user', null, $token)['id'] ?? null) !== OWNER)
        stop('Only the portfolio owner can sign in.', 403);
    $repos = github('https://api.github.com/user/installations', null, $token);
    $installed = false;
    foreach ($repos['installations'] ?? [] as $install) {
        if ($install['app_slug'] !== $config['slug']) continue;
        $access = github('https://api.github.com/user/installations/' . (int)$install['id'] . '/repositories', null, $token);
        $installed = ($access['total_count'] ?? 0) === 1 && $access['repositories'][0]['full_name'] === REPO;
        if ($installed) break;
    }
    if (!$installed) stop('Install the GitHub App on vishnu-portfolio only.', 403);
    session_write_close();
    ?>
    <p>Finishing GitHub sign-in. If this window stays open, return to the editor and try again.</p>
    <script nonce="<?= $nonce ?>">
    history.replaceState(null, '', '/admin/github.php');
    const editor = window.opener;
    if (editor) {
      window.addEventListener('message', event => {
        if (event.source !== editor || event.origin !== location.origin || event.data !== 'authorizing:github') return;
        editor.postMessage('authorization:github:success:' + JSON.stringify({
          token: <?= json_encode($token, JSON_HEX_TAG) ?>
        }), location.origin);
      });
      editor.postMessage('authorizing:github', location.origin);
    }
    </script>
    <?php
    exit;
}

$setup = !file_exists($store);
if ($setup && !isset($_GET['setup'])) stop('GitHub login has not been configured.', 503);
if (!$setup && isset($_GET['setup'])) redirectTo('/admin/');
if ($setup && !is_writable(dirname($store))) stop('Private configuration directory unavailable.', 503);
$state = bin2hex(random_bytes(32));
$verifier = bin2hex(random_bytes(32));
$_SESSION['flow'] = compact('state', 'verifier', 'setup') + ['until' => time() + 600];
if ($setup) {
    $manifest = [
        'name' => 'Vishnu Shettigar Blog Editor', 'url' => SITE,
        'redirect_url' => CALLBACK, 'callback_urls' => [CALLBACK], 'setup_url' => SITE . '/admin/',
        'public' => false, 'hook_attributes' => ['url' => SITE . '/admin/', 'active' => false],
        'default_permissions' => ['contents' => 'write', 'pull_requests' => 'write'],
    ];
    ?>
    <h1>Connect the portfolio editor to GitHub</h1>
    <p>Use the vishnushettigar account. Install the private app only on vishnu-portfolio.</p>
    <form method="post" action="https://github.com/settings/apps/new?state=<?= $state ?>">
      <input type="hidden" name="manifest" value="<?= htmlspecialchars(json_encode($manifest), ENT_QUOTES) ?>">
      <button>Register private app on GitHub</button>
    </form>
    <?php
    exit;
}
$config = json_decode(file_get_contents($store), true);
redirectTo('https://github.com/login/oauth/authorize?' . http_build_query([
    'client_id' => $config['client_id'], 'redirect_uri' => CALLBACK, 'state' => $state,
    'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='),
    'code_challenge_method' => 'S256',
]));
