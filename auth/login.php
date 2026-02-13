<?php
$page_title = 'Login';
require_once __DIR__ . '/../includes/header.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $user = get_user_by_username($username);
        
        if ($user && verify_password($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // Update last login
            $users = load_json('users.json');
            foreach ($users['users'] as &$u) {
                if ($u['id'] === $user['id']) {
                    $u['last_login'] = time();
                    break;
                }
            }
            save_json('users.json', $users);
            
            // Add daily login coins
            add_coins($user['id'], get_coin_reward('daily_login'), 'Daily login bonus');
            
            set_flash('success', 'Welcome back, ' . sanitize($user['username']) . '!');
            redirect('/');
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>

<div style="max-width: 450px; margin: 3rem auto;">
    <div class="card">
        <div class="card-body" style="padding: 2.5rem;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🔐</div>
                <h1 style="font-size: 1.875rem; font-weight: 700; margin-bottom: 0.5rem;">Welcome Back</h1>
                <p style="color: var(--text-secondary);">Sign in to your account to continue</p>
            </div>
            
            <?php if ($error): ?>
                <div class="flash flash-error" style="margin-bottom: 1.5rem;">
                    <?php echo sanitize($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" data-validate>
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           class="form-input" 
                           placeholder="Enter your username"
                           required
                           autofocus>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-input" 
                           placeholder="Enter your password"
                           required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.875rem;">
                    Sign In
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-light);">
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    Don't have an account?
                </p>
                <a href="register.php" class="btn btn-secondary" style="width: 100%;">
                    Create Account
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
