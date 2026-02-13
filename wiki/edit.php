<?php
$page_title = 'Edit Article';
require_once __DIR__ . '/../includes/header.php';

// Check if user is logged in
if (!$user) {
    set_flash('error', 'Please log in to create or edit articles.');
    redirect('/auth/login.php');
}

// Get article ID (if editing)
$article_id = intval($_GET['id'] ?? 0);
$is_editing = $article_id > 0;

// Load existing article if editing
$article = null;
if ($is_editing) {
    $wiki_data = load_json('wiki_articles.json');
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
    
    // Check permission
    if ($user['id'] !== $article['author_id'] && !has_role('moderator')) {
        set_flash('error', 'You do not have permission to edit this article.');
        redirect('/wiki/view.php?id=' . $article_id);
    }
    
    $page_title = 'Edit: ' . $article['title'];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $tags = trim($_POST['tags'] ?? '');
    $is_pinned = isset($_POST['is_pinned']) && has_role('moderator');
    
    // Validation
    if (empty($title)) {
        $error = 'Please enter a title.';
    } elseif (strlen($title) > 200) {
        $error = 'Title must be less than 200 characters.';
    } elseif (empty($content)) {
        $error = 'Please enter article content.';
    } else {
        // Parse tags
        $tag_array = array_filter(array_map('trim', explode(',', $tags)));
        $tag_array = array_slice($tag_array, 0, 10); // Max 10 tags
        
        // Load wiki data
        $wiki_data = load_json('wiki_articles.json');
        if (!$wiki_data) {
            $wiki_data = ['articles' => [], 'next_id' => 1];
        }
        
        if ($is_editing) {
            // Update existing article
            foreach ($wiki_data['articles'] as &$a) {
                if ($a['id'] === $article_id) {
                    $a['title'] = $title;
                    $a['content'] = $content;
                    $a['tags'] = $tag_array;
                    $a['is_pinned'] = $is_pinned;
                    $a['updated_at'] = time();
                    break;
                }
            }
            
            $success_message = 'Article updated successfully!';
        } else {
            // Create new article
            $new_article = [
                'id' => $wiki_data['next_id']++,
                'title' => $title,
                'content' => $content,
                'author_id' => $user['id'],
                'tags' => $tag_array,
                'is_pinned' => $is_pinned,
                'created_at' => time(),
                'updated_at' => time(),
                'view_count' => 0
            ];
            
            $wiki_data['articles'][] = $new_article;
            $article_id = $new_article['id'];
            
            // Add coins for creating article
            add_coins($user['id'], get_coin_reward('wiki_article', 'base'), 'Created wiki article: ' . $title);
            
            $success_message = 'Article created successfully!';
        }
        
        if (save_json('wiki_articles.json', $wiki_data)) {
            set_flash('success', $success_message);
            redirect('/wiki/view.php?id=' . $article_id);
        } else {
            $error = 'An error occurred. Please try again.';
        }
    }
}
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div class="mb-2">
        <a href="/wiki/" style="color: var(--text-secondary);">← Back to Wiki</a>
    </div>
    
    <h1><?php echo $is_editing ? 'Edit Article' : 'New Article'; ?></h1>
    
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
                           placeholder="Enter article title"
                           required
                           maxlength="200"
                           value="<?php echo isset($_POST['title']) ? sanitize($_POST['title']) : ($article['title'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="content">Content *</label>
                    <textarea id="content" 
                              name="content" 
                              class="form-textarea" 
                              placeholder="Write your article content here..."
                              required
                              data-max-length="10000"
                              style="min-height: 300px;"><?php echo isset($_POST['content']) ? sanitize($_POST['content']) : ($article['content'] ?? ''); ?></textarea>
                    <div class="form-hint">You can use plain text. HTML tags will be escaped for security.</div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="tags">Tags</label>
                    <input type="text" 
                           id="tags" 
                           name="tags" 
                           class="form-input" 
                           placeholder="Enter tags separated by commas (e.g., math, algebra, tutorial)"
                           value="<?php echo isset($_POST['tags']) ? sanitize($_POST['tags']) : (isset($article['tags']) ? implode(', ', $article['tags']) : ''); ?>">
                    <div class="form-hint">Maximum 10 tags. Separate with commas.</div>
                </div>
                
                <?php if (has_role('moderator')): ?>
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" 
                                   name="is_pinned" 
                                   value="1"
                                   <?php echo (isset($_POST['is_pinned']) || ($article['is_pinned'] ?? false)) ? 'checked' : ''; ?>>
                            <span>Pin this article to the top</span>
                        </label>
                    </div>
                <?php endif; ?>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $is_editing ? 'Update Article' : 'Create Article'; ?>
                    </button>
                    
                    <a href="<?php echo $is_editing ? '/wiki/view.php?id=' . $article_id : '/wiki/'; ?>" 
                       class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
