<?php
$page_title = 'Register';
require_once __DIR__ . '/../includes/header.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('/');
}

$config = get_config();
if (!($config['registration_enabled'] ?? true)) {
    set_flash('error', 'Registration is currently disabled.');
    redirect('/auth/login.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($username) < 3 || strlen($username) > 20) {
        $error = 'Username must be between 3 and 20 characters.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username can only contain letters, numbers, and underscores.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username exists
        if (get_user_by_username($username)) {
            $error = 'Username already taken.';
        } else {
            // Load users
            $users = load_json('users.json');
            if (!$users) {
                $users = ['users' => [], 'next_id' => 1];
            }
            
            // Create new user
            $new_user = [
                'id' => $users['next_id']++,
                'username' => $username,
                'email' => $email,
                'password' => hash_password($password),
                'role' => $config['default_user_role'] ?? 'normal',
                'created_at' => time(),
                'last_login' => time()
            ];
            
            $users['users'][] = $new_user;
            
            if (save_json('users.json', $users)) {
                // Set session
                $_SESSION['user_id'] = $new_user['id'];
                $_SESSION['username'] = $new_user['username'];
                
                set_flash('success', 'Welcome to AcademicHub, ' . sanitize($username) . '!');
                redirect('/');
            } else {
                $error = 'An error occurred. Please try again.';
            }
        }
    }
}
?>

<div style="max-width: 450px; margin: 3rem auto;">
    <div class="card">
        <div class="card-body" style="padding: 2.5rem;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📝</div>
                <h1 style="font-size: 1.875rem; font-weight: 700; margin-bottom: 0.5rem;">Create Account</h1>
                <p style="color: var(--text-secondary);">Join our community of learners</p>
            </div>
            
            <?php if ($error): ?>
                <div class="flash flash-error" style="margin-bottom: 1.5rem;">
                    <?php echo sanitize($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" data-validate data-password-match>
                <div class="form-group">
                    <label class="form-label" for="username">Username *</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           class="form-input" 
                           placeholder="Choose a username (3-20 characters)"
                           required
                           minlength="3"
                           maxlength="20"
                           pattern="[a-zA-Z0-9_]+"
                           value="<?php echo isset($_POST['username']) ? sanitize($_POST['username']) : ''; ?>"
                           autofocus>
                    <div class="form-hint">Letters, numbers, and underscores only</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email *</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-input" 
                           placeholder="your@email.com"
                           required
                           value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-input" 
                           placeholder="Create a password (min 8 characters)"
                           required
                           minlength="8">
                    <div class="form-hint">Must be at least 8 characters</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password *</label>
                    <input type="password" 
                           id="confirm_password" 
                           name="confirm_password" 
                           class="form-input" 
                           placeholder="Confirm your password"
                           required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.875rem;">
                    Create Account
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-light);">
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    Already have an account?
                </p>
                <a href="login.php" class="btn btn-secondary" style="width: 100%;">
                    Sign In
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
