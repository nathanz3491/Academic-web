<?php
session_start();
require_once __DIR__ . '/functions.php';

$user = get_current_user_data();
$flash = get_flash();
$config = get_config();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? sanitize($page_title) . ' - ' : ''; ?><?php echo sanitize($config['site_name'] ?? 'AcademicHub'); ?></title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <?php if (isset($extra_css)): ?>
        <?php foreach ($extra_css as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="nav-logo">
                <span class="logo-icon">📚</span>
                <span class="logo-text"><?php echo sanitize($config['site_name'] ?? 'AcademicHub'); ?></span>
            </a>
            
            <button class="nav-toggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <ul class="nav-menu">
                <li><a href="/" class="nav-link">Home</a></li>
                <li><a href="/wiki/" class="nav-link">Wiki</a></li>
                <li><a href="/problems/" class="nav-link">Problems</a></li>
                <li><a href="/games/" class="nav-link">Games</a></li>
                <li><a href="/projects/" class="nav-link">Projects</a></li>
                <li><a href="/chat/" class="nav-link">Chat</a></li>
                <?php if ($user): ?>
                    <li class="nav-dropdown">
                        <a href="#" class="nav-link">
                            <?php echo sanitize($user['username']); ?>
                            <span class="coin-badge">💰 <?php echo get_coin_balance($user['id']); ?></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="/auth/profile.php">Profile</a></li>
                            <?php if (has_role('administrator')): ?>
                                <li><a href="/economy/">Economy</a></li>
                            <?php endif; ?>
                            <li><a href="/auth/logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="/auth/login.php" class="nav-link nav-btn">Login</a></li>
                    <li><a href="/auth/register.php" class="nav-link nav-btn nav-btn-primary">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    <?php if ($flash): ?>
        <div class="flash flash-<?php echo $flash['type']; ?>" id="flash-message">
            <?php echo sanitize($flash['message']); ?>
            <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main class="main-content">
