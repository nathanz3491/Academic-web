<?php
$page_title = 'Problems';
require_once __DIR__ . '/../includes/header.php';

// Load problems
$problems_data = load_json('problems.json');
$problems = $problems_data['problems'] ?? [];

// Get filter parameters
$difficulty = $_GET['difficulty'] ?? '';
$search = trim($_GET['search'] ?? '');

// Filter problems
if ($difficulty) {
    $problems = array_filter($problems, function($p) use ($difficulty) {
        return $p['difficulty'] === $difficulty;
    });
}

if ($search) {
    $problems = array_filter($problems, function($p) use ($search) {
        return stripos($p['title'], $search) !== false ||
               in_array(strtolower($search), array_map('strtolower', $p['tags'] ?? []));
    });
}

// Sort by newest
usort($problems, function($a, $b) {
    return $b['created_at'] - $a['created_at'];
});

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$total = count($problems);
$total_pages = max(1, ceil($total / $per_page));
$page = min($page, $total_pages);

$offset = ($page - 1) * $per_page;
$display_problems = array_slice($problems, $offset, $per_page);

// Difficulty levels
$difficulties = [
    'very_easy' => ['label' => 'Very Easy', 'color' => 'success'],
    'easy' => ['label' => 'Easy', 'color' => 'success'],
    'medium' => ['label' => 'Medium', 'color' => 'warning'],
    'normal' => ['label' => 'Normal', 'color' => 'primary'],
    'hard' => ['label' => 'Hard', 'color' => 'error'],
    'very_hard' => ['label' => 'Very Hard', 'color' => 'error'],
    'insane' => ['label' => 'Insane', 'color' => 'error']
];
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1>🧩 Problems</h1>
        <p style="color: var(--text-secondary);">Test your knowledge and earn coins</p>
    </div>
    
    <?php if ($user): ?>
        <a href="create.php" class="btn btn-primary">+ New Problem</a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="" style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <select name="difficulty" class="form-select" style="width: auto;">
                <option value="">All Difficulties</option>
                <?php foreach ($difficulties as $key => $info): ?>
                    <option value="<?php echo $key; ?>" <?php echo $difficulty === $key ? 'selected' : ''; ?>>
                        <?php echo $info['label']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <input type="text" 
                   name="search" 
                   class="form-input" 
                   placeholder="Search problems..."
                   value="<?php echo sanitize($search); ?>"
                   style="flex: 1; min-width: 200px;">
            
            <button type="submit" class="btn btn-primary">Filter</button>
            
            <?php if ($difficulty || $search): ?>
                <a href="list.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Problems List -->
<?php if (!empty($display_problems)): ?>
    
    <div class="card">
        <div style="display: flex; flex-direction: column;">
            <?php foreach ($display_problems as $problem): ?
                <?php
                $author = get_user_by_id($problem['author_id']);
                $diff_info = $difficulties[$problem['difficulty']] ?? ['label' => 'Unknown', 'color' => 'primary'];
                ?>
                
                <a href="view.php?id=<?php echo $problem['id']; ?>" 
                   style="padding: 1.5rem; border-bottom: 1px solid var(--border-light); 
                          display: flex; justify-content: space-between; align-items: center;
                          transition: background var(--transition-fast);"
                   onmouseover="this.style.background='var(--bg-secondary)'"
                   onmouseout="this.style.background=''">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                            <?php echo sanitize($problem['title']); ?>
                            
                            <?php if ($problem['cheatable']): ?>
                                <span class="badge badge-warning" style="margin-left: 0.5rem;">Cheatable</span>
                            <?php else: ?>
                                <span class="badge badge-success" style="margin-left: 0.5rem;">No Cheating</span>
                            <?php endif; ?>
                        </h3>
                        
                        <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                            By <?php echo sanitize($author['username'] ?? 'Unknown'); ?>
                        </p>
                        
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <span class="badge badge-<?php echo $diff_info['color']; ?>">
                                <?php echo $diff_info['label']; ?>
                            </span>
                            
                            <?php foreach (array_slice($problem['tags'] ?? [], 0, 3) as $tag): ?>
                                <span class="badge badge-primary"><?php echo sanitize($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div style="text-align: right; margin-left: 1rem;">
                        <div style="font-size: 1.25rem; font-weight: 700; color: var(--success-color);">
                            💰 <?php echo $problem['reward_coins']; ?>
                        </div>
                        
                        <div style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                            <?php echo $problem['solved_count'] ?? 0; ?> solved
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="card-footer" style="display: flex; justify-content: center; gap: 0.5rem;">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?><?php echo $difficulty ? '&difficulty=' . urlencode($difficulty) : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="btn btn-sm btn-secondary">← Previous</a>
                <?php endif; ?>
                
                <span style="padding: 0.5rem 1rem; color: var(--text-secondary);">
                    Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                </span>
                
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?><?php echo $difficulty ? '&difficulty=' . urlencode($difficulty) : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="btn btn-sm btn-secondary">Next →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

<?php else: ?>
    
    <div class="card">
        <div class="card-body text-center" style="padding: 4rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🧩</div>
            
            <h3>No problems found</h3>
            
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                <?php echo ($difficulty || $search) ? 'Try adjusting your filters.' : 'Be the first to create a problem!'; ?>
            </p>
            
            <?php if ($user && !$difficulty && !$search): ?>
                <a href="create.php" class="btn btn-primary">Create First Problem</a>
            <?php endif; ?>
        </div>
    </div>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
