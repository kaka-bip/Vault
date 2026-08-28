<?php
session_start();

$provider = $_GET['provider'] ?? '';
$configs = [
    'google' => [
        'client_id' => getenv('GOOGLE_CLIENT_ID'),
        'redirect_uri' => getenv('GOOGLE_REDIRECT_URI') ?: 'http://127.0.0.1:8091/src/public/oauth.php?provider=google',
        'authorize' => 'https://accounts.google.com/o/oauth2/v2/auth',
        'scope' => 'openid email profile',
    ],
    'apple' => [
        'client_id' => getenv('APPLE_CLIENT_ID'),
        'redirect_uri' => getenv('APPLE_REDIRECT_URI') ?: 'http://127.0.0.1:8091/src/public/oauth.php?provider=apple',
        'authorize' => 'https://appleid.apple.com/auth/authorize',
        'scope' => 'name email',
    ],
];

if (!isset($configs[$provider])) {
    header('Location: ../views/login.php?erro=oauth');
    exit;
}

$config = $configs[$provider];
if (!$config['client_id']) {
    header('Location: ../views/login.php?erro=oauth&provider=' . urlencode($provider));
    exit;
}

$_SESSION['oauth_state'] = bin2hex(random_bytes(16));
$params = [
    'client_id' => $config['client_id'],
    'redirect_uri' => $config['redirect_uri'],
    'response_type' => 'code',
    'scope' => $config['scope'],
    'state' => $_SESSION['oauth_state'],
];
if ($provider === 'google') {
    $params['access_type'] = 'online';
    $params['prompt'] = 'select_account';
} else {
    $params['response_mode'] = 'form_post';
}

header('Location: ' . $config['authorize'] . '?' . http_build_query($params));
exit;