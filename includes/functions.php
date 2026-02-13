<?php
/**
 * Core Functions for AcademicHub
 * Database operations, authentication, and utilities
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session configuration - must be set before session_start()
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
}

// Constants
define('DATA_DIR', __DIR__ . '/../data/');
define('CONFIG_FILE', DATA_DIR . 'config.json');

/**
 * Load JSON data from file
 */
function load_json($filename) {
    $filepath = DATA_DIR . $filename;
    if (!file_exists($filepath)) {
        return null;
    }
    $content = file_get_contents($filepath);
    return json_decode($content, true);
}

/**
 * Save JSON data to file
 */
function save_json($filename, $data) {
    $filepath = DATA_DIR . $filename;
    $dir = dirname($filepath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $json = json_encode($data, JSON_PRETTY_PRINT);
    return file_put_contents($filepath, $json) !== false;
}

/**
 * Generate unique ID
 */
function generate_id() {
    return bin2hex(random_bytes(16));
}

/**
 * Hash password securely
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Sanitize input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user data
 */
function get_current_user_data() {
    if (!is_logged_in()) {
        return null;
    }
    $users = load_json('users.json');
    if (!$users || empty($users['users'])) {
        return null;
    }
    foreach ($users['users'] as $user) {
        if ($user['id'] === $_SESSION['user_id']) {
            return $user;
        }
    }
    return null;
}

/**
 * Check if user has specific role
 */
function has_role($role) {
    $user = get_current_user_data();
    if (!$user) {
        return false;
    }
    $roles = ['normal' => 1, 'trusted' => 2, 'vip' => 3, 'vip_plus' => 4, 'moderator' => 5, 'administrator' => 6];
    $user_role_level = $roles[$user['role']] ?? 0;
    $required_role_level = $roles[$role] ?? 0;
    return $user_role_level >= $required_role_level;
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Set flash message
 */
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get flash message
 */
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Get site configuration
 */
function get_config() {
    return load_json('config.json') ?? [];
}

/**
 * Format date
 */
function format_date($timestamp, $format = 'Y-m-d H:i') {
    return date($format, $timestamp);
}

/**
 * Truncate text
 */
function truncate($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Get user by username
 */
function get_user_by_username($username) {
    $users = load_json('users.json');
    if (!$users || empty($users['users'])) {
        return null;
    }
    foreach ($users['users'] as $user) {
        if (strcasecmp($user['username'], $username) === 0) {
            return $user;
        }
    }
    return null;
}

/**
 * Get user by ID
 */
function get_user_by_id($id) {
    $users = load_json('users.json');
    if (!$users || empty($users['users'])) {
        return null;
    }
    foreach ($users['users'] as $user) {
        if ($user['id'] === $id) {
            return $user;
        }
    }
    return null;
}

/**
 * Add coins to user
 */
function add_coins($user_id, $amount, $reason = '') {
    $economy = load_json('economy.json');
    if (!$economy) {
        $economy = ['balances' => [], 'transactions' => [], 'next_transaction_id' => 1];
    }
    
    // Update balance
    if (!isset($economy['balances'][$user_id])) {
        $economy['balances'][$user_id] = 0;
    }
    $economy['balances'][$user_id] += $amount;
    
    // Record transaction
    $economy['transactions'][] = [
        'id' => $economy['next_transaction_id']++,
        'user_id' => $user_id,
        'amount' => $amount,
        'reason' => $reason,
        'timestamp' => time()
    ];
    
    return save_json('economy.json', $economy);
}

/**
 * Get user coin balance
 */
function get_coin_balance($user_id) {
    $economy = load_json('economy.json');
    return $economy['balances'][$user_id] ?? 0;
}

/**
 * Get coin reward amount
 */
function get_coin_reward($action, $difficulty = null) {
    $config = get_config();
    $rewards = $config['coin_rewards'] ?? [];
    
    if ($action === 'problem_solved' && $difficulty) {
        return $rewards['problem_solved'][$difficulty] ?? 0;
    }
    
    return $rewards[$action]['base'] ?? 0;
}
