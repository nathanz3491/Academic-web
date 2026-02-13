<?php
$page_title = 'Chat';
require_once __DIR__ . '/../includes/header.php';

// Check if user is logged in
if (!$user) {
    set_flash('error', 'Please log in to access chat.');
    redirect('/auth/login.php');
}

// Load chat messages
$chat_data = load_json('chat_messages.json');
$messages = $chat_data['messages'] ?? [];

// Filter public messages
$public_messages = array_filter($messages, function($m) {
    return $m['chat_type'] === 'public';
});

// Sort by date (newest last for display)
usort($public_messages, function($a, $b) {
    return $a['timestamp'] - $b['timestamp'];
});

// Limit to last 50
$public_messages = array_slice($public_messages, -50);

// Handle new message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content'] ?? '');
    
    if (!empty($content)) {
        $new_message = [
            'id' => count($messages) + 1,
            'sender_id' => $user['id'],
            'content' => $content,
            'chat_type' => 'public',
            'timestamp' => time()
        ];
        
        $chat_data['messages'][] = $new_message;
        save_json('chat_messages.json', $chat_data);
        
        redirect('/chat/');
    }
}
?>

<div style="max-width: 800px; margin: 0 auto;">
    <h1>💬 Public Chat</h1>
    
    <div class="card">
        <!-- Chat Messages -->
        <div id="chat-messages" style="height: 400px; overflow-y: auto; padding: 1.5rem; background: var(--bg-secondary);">
            <?php if (empty($public_messages)): ?>
                <div style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                    <p>No messages yet. Start the conversation! 👋</p>
                </div>
            <?php else: ?>
                <?php foreach ($public_messages as $message): ?>
                    <?php
                    $sender = get_user_by_id($message['sender_id']);
                    $is_me = $user['id'] === $message['sender_id'];
                    ?>
                    
                    <div style="margin-bottom: 1rem; display: flex; <?php echo $is_me ? 'justify-content: flex-end' : 'justify-content: flex-start'; ?>;">
                        <div style="max-width: 70%; background: <?php echo $is_me ? 'var(--primary-color)' : 'white'; ?>; color: <?php echo $is_me ? 'white' : 'var(--text-primary)'; ?>; padding: 0.75rem 1rem; border-radius: var(--radius-lg); <?php echo $is_me ? 'border-bottom-right-radius: 4px;' : 'border-bottom-left-radius: 4px;'; ?> box-shadow: var(--shadow-sm);">
                            
                            <?php if (!$is_me): ?>
                                <div style="font-size: 0.75rem; font-weight: 600; margin-bottom: 0.25rem; color: var(--primary-color);">
                                    <?php echo sanitize($sender['username'] ?? 'Unknown'); ?>
                                </div>
                            <?php endif; ?>
                            
                            
                            <div><?php echo nl2br(sanitize($message['content'])); ?></div>
                            
                            <div style="font-size: 0.75rem; opacity: 0.7; margin-top: 0.25rem; text-align: right;">
                                <?php echo format_date($message['timestamp'], 'H:i'); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Message Input -->
        <div class="card-footer" style="padding: 1rem;">
            <form method="POST" action="" style="display: flex; gap: 0.5rem;">
                <input type="text" 
                       name="content" 
                       class="form-input" 
                       placeholder="Type your message..."
                       required
                       maxlength="500"
                       autocomplete="off">
                
                <button type="submit" class="btn btn-primary">Send</button>
            </form>
        </div>
    </div>
</div>

<script>
// Auto-scroll to bottom
document.addEventListener('DOMContentLoaded', function() {
    const chatContainer = document.getElementById('chat-messages');
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
