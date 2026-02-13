<?php
$page_title = 'Profile';
require_once __DIR__ . '/../includes/header.php';

// Check if user is logged in
if (!$user) {
    set_flash('error', 'Please log in to view your profile.');
    redirect('/auth/login.php');
}

// Get user's transactions
$economy = load_json('economy.json');
$transactions = array_filter($economy['transactions'] ?? [], function($t) use ($user) {
    return $t['user_id'] === $user['id'];
});

// Sort by date (newest first)
usort($transactions, function($a, $b) {
    return $b['timestamp'] - $a['timestamp'];
});

// Limit to last 10
$transactions = array_slice($transactions, 0, 10);
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="card mb-3">
        <div class="card-body" style="padding: 2.5rem; text-align: center;">
            <div style="font-size: 5rem; margin-bottom: 1rem;">👤</div>
            
            <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">
                <?php echo sanitize($user['username']); ?>
            </h1>
            
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">
                <?php echo sanitize($user['email']); ?>
            </p>
            
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: linear-gradient(135deg, var(--success-color), #059669); color: white; padding: 0.75rem 1.5rem; border-radius: var(--radius-lg); font-size: 1.25rem; font-weight: 600;">
                💰 <?php echo get_coin_balance($user['id']); ?> coins
            </div>
            
            <div style="margin-top: 1.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                Member since <?php echo format_date($user['created_at'], 'F Y'); ?>
                <?php if ($user['last_login']): ?>
                    • Last login <?php echo format_date($user['last_login']); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Recent Transactions -->
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0;">📊 Recent Transactions</h3>
        </div>
        
        <div class="card-body" style="padding: 0;">
            <?php if (!empty($transactions)): ?>
                <div style="display: flex; flex-direction: column;">
                    <?php foreach ($transactions as $transaction): ?>
                        <div style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border-light); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div><?php echo sanitize($transaction['reason']); ?></div>
                                <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                    <?php echo format_date($transaction['timestamp']); ?>
                                </div>
                            </div>
                            
                            <div style="font-weight: 600; color: <?php echo $transaction['amount'] >= 0 ? 'var(--success-color)' : 'var(--error-color)'; ?>;">
                                <?php echo $transaction['amount'] >= 0 ? '+' : ''; ?><?php echo $transaction['amount']; ?> coins
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="padding: 2rem; text-align: center; color: var(--text-secondary);">
                    <p>No transactions yet. Start solving problems to earn coins! 🎯</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
