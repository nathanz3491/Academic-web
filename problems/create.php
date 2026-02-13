<?php
$page_title = 'Create Problem';
require_once __DIR__ . '/../includes/header.php';

// Check if user is logged in
if (!$user) {
    set_flash('error', 'Please log in to create problems.');
    redirect('/auth/login.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    $difficulty = $_POST['difficulty'] ?? 'medium';
    $cheatable = isset($_POST['cheatable']);
    $tags = trim($_POST['tags'] ?? '');
    
    // Validation
    if (empty($title)) {
        $error = 'Please enter a title.';
    } elseif (strlen($title) > 200) {
        $error = 'Title must be less than 200 characters.';
    } elseif (empty($content)) {
        $error = 'Please enter problem content.';
    } elseif (empty($answer)) {
        $error = 'Please enter the answer.';
    } else {
        // Parse tags
        $tag_array = array_filter(array_map('trim', explode(',', $tags)));
        $tag_array = array_slice($tag_array, 0, 5); // Max 5 tags
        
        // Calculate reward coins based on difficulty
        $config = get_config();
        $reward = $config['coin_rewards']['problem_solved'][$difficulty] ?? 20;
        
        // Load problems data
        $problems_data = load_json('problems.json');
        if (!$problems_data) {
            $problems_data = ['problems' => [], 'next_id' => 1];
        }
        
        // Create new problem
        $new_problem = [
            'id' => $problems_data['next_id']++,
            'title' => $title,
            'content' => $content,
            'answer' => $answer,
            'author_id' => $user['id'],
            'difficulty' => $difficulty,
            'cheatable' => $cheatable,
            'tags' => $tag_array,
            'reward_coins' => $reward,
            'created_at' => time(),
            'solved_count' => 0
        ];
        
        $problems_data['problems'][] = $new_problem;
        
        if (save_json('problems.json', $problems_data)) {
            set_flash('success', 'Problem created successfully!');
            redirect('/problems/view.php?id=' . $new_problem['id']);
        } else {
            $error = 'An error occurred. Please try again.';
        }
    }
}

$difficulties = [
    'very_easy' => 'Very Easy',
    'easy' => 'Easy',
    'medium' => 'Medium',
    'normal' => 'Normal',
    'hard' => 'Hard',
    'very_hard' => 'Very Hard',
    'insane' => 'Insane'
];
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="mb-2">
        <a href="/problems/" style="color: var(--text-secondary);">← Back to Problems</a>
    </div>
    
    <h1>Create New Problem</h1>
    
    <?php if ($error): ?>
        <div class="flash flash-error mb-2">
            <?php echo sanitize($error); ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body" style="padding: 2rem;">
            <form method="POST" action="" data-validate>
                <div class="form-group">
                    <label class="form-label" for="title">Title *</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           class="form-input" 
                           placeholder="Enter problem title"
                           required
                           maxlength="200"
                           value="<?php echo isset($_POST['title']) ? sanitize($_POST['title']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="content">Problem Content *</label>
                    <textarea id="content" 
                              name="content" 
                              class="form-textarea" 
                              placeholder="Describe your problem here..."
                              required
                              data-max-length="5000"
                              style="min-height: 200px;"><?php echo isset($_POST['content']) ? sanitize($_POST['content']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="answer">Answer *</label>
                    <input type="text" 
                           id="answer" 
                           name="answer" 
                           class="form-input" 
                           placeholder="Enter the correct answer"
                           required
                           value="<?php echo isset($_POST['answer']) ? sanitize($_POST['answer']) : ''; ?>">
                    <div class="form-hint">This will be checked case-insensitively.</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="difficulty">Difficulty *</label>
                    <select id="difficulty" name="difficulty" class="form-select" required>
                        <?php foreach ($difficulties as $key => $label): ?>
                            <option value="<?php echo $key; ?>" <?php echo (isset($_POST['difficulty']) && $_POST['difficulty'] === $key) ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="tags">Tags</label>
                    <input type="text" 
                           id="tags" 
                           name="tags" 
                           class="form-input" 
                           placeholder="Enter tags separated by commas (e.g., math, algebra)"
                           value="<?php echo isset($_POST['tags']) ? sanitize($_POST['tags']) : ''; ?>">
                    <div class="form-hint">Maximum 5 tags. Separate with commas.</div>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" 
                               name="cheatable" 
                               value="1"
                               <?php echo isset($_POST['cheatable']) ? 'checked' : ''; ?>>
                        <span>Allow users to view the answer (cheatable)</span>
                    </label>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Create Problem</button>
                    <a href="/problems/" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
