<?php
$page_title = 'Wiki';
require_once __DIR__ . '/../includes/header.php';

// Load wiki articles
$wiki_data = load_json('wiki_articles.json');
$articles = $wiki_data['articles'] ?? [];

// Get search query
$search = trim($_GET['search'] ?? '');

// Filter articles if search is provided
if ($search) {
    $articles = array_filter($articles, function($article) use ($search) {
        return stripos($article['title'], $search) !== false ||
               stripos($article['content'], $search) !== false ||
               in_array(strtolower($search), array_map('strtolower', $article['tags'] ?? []));
    });
}

// Separate pinned and regular articles
$pinned = array_filter($articles, function($a) { return $a['is_pinned'] ?? false; });
$regular = array_filter($articles, function($a) { return !($a['is_pinned'] ?? false); });

// Sort by date
usort($regular, function($a, $b) {
    return ($b['updated_at'] ?? $b['created_at']) - ($a['updated_at'] ?? $a['created_at']);
});

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$total = count($regular);
$total_pages = max(1, ceil($total / $per_page));
$page = min($page, $total_pages);

$offset = ($page - 1) * $per_page;
$display_articles = array_slice($regular, $offset, $per_page);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1>📚 Wiki Articles</h1>
        <p style="color: var(--text-secondary);">Browse and contribute to our knowledge base</p>
    </div>
    
    <?php if ($user): ?>
        <a href="edit.php" class="btn btn-primary">+ New Article</a>
    <?php endif; ?>
</div>

<!-- Search -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="" style="display: flex; gap: 1rem;">
            <input type="text" 
                   name="search" 
                   class="form-input" 
                   placeholder="Search articles..."
                   value="<?php echo sanitize($search); ?>"
                   style="flex: 1;">
            <button type="submit" class="btn btn-primary">Search</button>
            
            <?php if ($search): ?>
                <a href="list.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Pinned Articles -->
<?php if (!empty($pinned) && !$search): ?>
    <h2 style="margin-bottom: 1rem;">📌 Pinned Articles</h2>
    
    <div class="grid grid-2 mb-3">
        <?php foreach ($pinned as $article): ?>
            <div class="card">
                <div class="card-body">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                        <h3 class="card-title" style="margin: 0;">
                            <a href="view.php?id=<?php echo $article['id']; ?>">
                                <?php echo sanitize($article['title']); ?>
                            </a>
                        </h3>
                        
                        <span class="badge badge-primary">Pinned</span>
                    </div>
                    
                    <p class="card-text">
                        <?php echo truncate(strip_tags($article['content']), 150); ?>
                    </p>
                    
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 1rem;">
                        <?php foreach ($article['tags'] ?? [] as $tag): ?>
                            <span class="badge badge-primary"><?php echo sanitize($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.875rem; color: var(--text-secondary);">
                        By <?php echo sanitize(get_user_by_id($article['author_id'])['username'] ?? 'Unknown'); ?>
                    </span>
                    
                    <span style="font-size: 0.875rem; color: var(--text-secondary);">
                        <?php echo format_date($article['updated_at'] ?? $article['created_at']); ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Regular Articles -->
<?php if (!empty($display_articles)): ?>
    <h2 style="margin-bottom: 1rem;">
        <?php echo $search ? 'Search Results' : 'All Articles'; ?>
        <span style="font-size: 1rem; font-weight: normal; color: var(--text-secondary);">
            (<?php echo $total; ?> total)
        </span>
    </h2>
    
    <div class="card">
        <div style="display: flex; flex-direction: column;">
            <?php foreach ($display_articles as $article): ?>
                <a href="view.php?id=<?php echo $article['id']; ?>" 
                   style="padding: 1.5rem; border-bottom: 1px solid var(--border-light); 
                          display: flex; justify-content: space-between; align-items: center;
                          transition: background var(--transition-fast);"
                   onmouseover="this.style.background='var(--bg-secondary)'"
                   onmouseout="this.style.background=''">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-primary);">
                            <?php echo sanitize($article['title']); ?>
                        </h3>
                        
                        <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">
                            <?php echo truncate(strip_tags($article['content']), 120); ?>
                        </p>
                        
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <?php foreach (array_slice($article['tags'] ?? [], 0, 3) as $tag): ?>
                                <span class="badge badge-primary"><?php echo sanitize($tag); ?></span>
                            <?php endforeach; ?>
                            
                            <?php if (count($article['tags'] ?? []) > 3): ?>
                                <span class="badge" style="background: var(--bg-secondary); color: var(--text-secondary);">
                                    +<?php echo count($article['tags']) - 3; ?> more
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div style="text-align: right; margin-left: 1rem;">
                        <div style="font-size: 0.875rem; color: var(--text-secondary);">
                            <?php echo format_date($article['updated_at'] ?? $article['created_at']); ?>
                        </div>
                        
                        <div style="font-size: 0.875rem; color: var(--text-light); margin-top: 0.25rem;">
                            👁 <?php echo $article['view_count'] ?? 0; ?> views
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="card-footer" style="display: flex; justify-content: center; gap: 0.5rem;">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="btn btn-sm btn-secondary">← Previous</a>
                <?php endif; ?>
                
                <span style="padding: 0.5rem 1rem; color: var(--text-secondary);">
                    Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                </span>
                
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                       class="btn btn-sm btn-secondary">Next →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

<?php else: ?>
    <div class="card">
        <div class="card-body text-center" style="padding: 4rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📭</div>
            
            <h3>No articles found</h3>
            
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                <?php echo $search ? 'Try a different search term.' : 'Be the first to contribute!'; ?>
            </p>
            
            <?php if ($user && !$search): ?>
                <a href="edit.php" class="btn btn-primary">Create First Article</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
