<?php
$page_title = 'View Problem';
require_once __DIR__ . '/../includes/header.php';

// Get problem ID
$problem_id = intval($_GET['id'] ?? 0);

if (!$problem_id) {
    set_flash('error', 'Invalid problem ID.');
    redirect('/problems/');
}

// Load problem
$problems_data = load_json('problems.json');
$problem = null;

foreach ($problems_data['problems'] ?? [] as $p) {
    if ($p['id'] === $problem_id) {
        $problem = $p;
        break;
    }
}

if (!$problem) {
    set_flash('error', 'Problem not found.');
    redirect('/problems/');
}

// Get author
$author = get_user_by_id($problem['author_id']);

// Difficulty info
$difficulties = [
    'very_easy' => ['label' => 'Very Easy', 'color' => 'success'],
    'easy' => ['label' => 'Easy', 'color' => 'success'],
    'medium' => ['label' => 'Medium', 'color' => 'warning'],
    'normal' => ['label' => 'Normal', 'color' => 'primary'],
    'hard' => ['label' => 'Hard', 'color' => 'error'],
    'very_hard' => ['label' => 'Very Hard', 'color' => 'error'],
    'insane' => ['label' => 'Insane', 'color' => 'error']
];
$diff_info = $difficulties[$problem['difficulty']] ?? ['label' => 'Unknown', 'color' => 'primary'];

// Handle answer submission
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $answer = trim($_POST['answer'] ?? '');
    
    if (!empty($answer)) {
        // Check if already solved
        $solved_problems = $_SESSION['solved_problems'] ?? [];
        
        if (in_array($problem_id, $solved_problems)) {
            $result = ['correct' => false, 'message' => 'You have already solved this problem!'];
        } elseif (strcasecmp($answer, $problem['answer']) === 0) {
            // Correct answer
            $result = ['correct' => true, 'message' => 'Correct! You earned ' . $problem['reward_coins'] . ' coins!'];
            
            // Add coins
            add_coins($user['id'], $problem['reward_coins'], 'Solved problem: ' . $problem['title']);
            
            // Mark as solved
            $_SESSION['solved_problems'][] = $problem_id;
            
            // Update solved count
            foreach ($problems_data['problems'] as &$p) {
                if ($p['id'] === $problem_id) {
                    $p['solved_count'] = ($p['solved_count'] ?? 0) + 1;
                    break;
                }
            }
            save_json('problems.json', $problems_data);
        } else {
            $result = ['correct' => false, 'message' => 'Incorrect answer. Try again!'];
        }
    }
}

$page_title = sanitize($problem['title']);
?>

<div class="mb-2">
    <a href="/problems/" style="color: var(--text-secondary);">← Back to Problems</a>
</div>

<div class="card">
    <div class="card-header" style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <h1 style="font-size: 1.75rem; font-weight: 700; margin: 0;"><?php echo sanitize($problem['title']); ?></h1>
            
            <?php if ($user && ($user['id'] === $problem['author_id'] || has_role('moderator'))): ?>
                <a href="delete.php?id=<?php echo $problem['id']; ?>" 
                   class="btn btn-sm btn-danger"
                   data-confirm="Are you sure you want to delete this problem?">Delete</a>
            <?php endif; ?>
        </div>
        
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
            <span class="badge badge-<?php echo $diff_info['color']; ?>"><?php echo $diff_info['label']; ?></span>
            
            <?php if ($problem['cheatable']): ?>
                <span class="badge badge-warning">Cheatable</span>
            <?php else: ?>
                <span class="badge badge-success">No Cheating</span>
            <?php endif; ?>
            
            <?php foreach ($problem['tags'] ?? [] as $tag): ?>
                <span class="badge badge-primary"><?php echo sanitize($tag); ?></span>
            <?php endforeach; ?>
        </div>
        
        <div style="margin-top: 1rem; color: var(--text-secondary); font-size: 0.875rem;">
            By <strong><?php echo sanitize($author['username'] ?? 'Unknown'); ?></strong> • 
            <?php echo format_date($problem['created_at']); ?> • 
            <?php echo $problem['solved_count'] ?? 0; ?> solved • 
            💰 <?php echo $problem['reward_coins']; ?> coins reward
        </div>
    </div>
    
    <div class="card-body" style="padding: 2rem;">
        <h3>Problem:</h3>
        <div style="background: var(--bg-secondary); padding: 1.5rem; border-radius: var(--radius-lg); margin: 1rem 0; font-size: 1.125rem; line-height: 1.8;">
            <?php echo nl2br(sanitize($problem['content'])); ?>
        </div>
        
        <?php if ($result): ?>
            <div class="flash flash-<?php echo $result['correct'] ? 'success' : 'error'; ?> mb-2">
                <?php echo sanitize($result['message']); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($user): ?>
            <?php if (in_array($problem_id, $_SESSION['solved_problems'] ?? [])): ?>
                <div class="flash flash-success">
                    ✅ You have already solved this problem and earned <?php echo $problem['reward_coins']; ?> coins!
                </div>
            <?php else: ?>
                <h3>Your Answer:</h3>
                
                <form method="POST" action="" data-validate>
                    <div class="form-group">
                        <input type="text" 
                               name="answer" 
                               class="form-input" 
                               placeholder="Enter your answer..."
                               required
                               autofocus>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit Answer</button>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <div class="flash flash-info">
                <a href="/auth/login.php">Log in</a> to submit your answer and earn coins!
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
