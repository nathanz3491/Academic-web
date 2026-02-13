<?php
$page_title = 'View Article';
require_once __DIR__ . '/../includes/header.php';

// Get article ID
$article_id = intval($_GET['id'] ?? 0);

if (!$article_id) {
    set_flash('error', 'Invalid article ID.');
    redirect('/wiki/');
}

// Load article
$wiki_data = load_json('wiki_articles.json');
$article = null;

foreach ($wiki_data['articles'] ?? [] as $a) {
    if ($a['id'] === $article_id) {
        $article = $a;
        break;
    }
}

if (!$article) {
    set_flash('error', 'Article not found.');
    redirect('/wiki/');
}

// Update view count
foreach ($wiki_data['articles'] as &$a) {
    if ($a['id'] === $article_id) {
        $a['view_count'] = ($a['view_count'] ?? 0) + 1;
        break;
    }
}
save_json('wiki_articles.json', $wiki_data);

// Get author
$author = get_user_by_id($article['author_id']);

// Set page title
$page_title = sanitize($article['title']);
?>

<div class="mb-2">
    <a href="/wiki/" style="color: var(--text-secondary);">← Back to Wiki</a>
</div>

<article class="card">
    <div class="card-header" style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
            <h1 style="font-size: 2rem; font-weight: 700; margin: 0;">
                <?php echo sanitize($article['title']); ?>
                
                <?php if ($article['is_pinned']): ?>
                    <span class="badge badge-primary" style="margin-left: 0.5rem;">📌 Pinned</span>
                <?php endif; ?>
            </h1>
            
            <?php if ($user && ($user['id'] === $article['author_id'] || has_role('moderator'))): ?>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="edit.php?id=<?php echo $article['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                    
                    <?php if (has_role('moderator')): ?>
                        <a href="delete.php?id=<?php echo $article['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           data-confirm="Are you sure you want to delete this article?">Delete</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; color: var(--text-secondary); font-size: 0.875rem;">
            <span>
                By <strong><?php echo sanitize($author['username'] ?? 'Unknown'); ?></strong>
            </span㸎
            
            <span>•</span>
            
            <span>Created: <?php echo format_date($article['created_at']); ?></span>
            
            <?php if ($article['updated_at'] && $article['updated_at'] !== $article['created_at']): ?>
                <span>•</span>
                <span>Updated: <?php echo format_date($article['updated_at']); ?></span>
            <?php endif; ?>
            
            <span>•</span>
            
            <span>👁 <?php echo $article['view_count'] ?? 0; ?> views</span>
        </div>
        
        <?php if (!empty($article['tags'])): ?>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 1rem;">
                <?php foreach ($article['tags'] as $tag): ?>
                    <span class="badge badge-primary"><?php echo sanitize($tag); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="card-body" style="padding: 2rem; font-size: 1.125rem; line-height: 1.8;">
        <?php echo nl2br(sanitize($article['content'])); ?>
    </div>
</article>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
