<?php
$page_title = 'Home';
require_once __DIR__ . '/includes/header.php';

// Load data
$wiki_articles = load_json('wiki_articles.json')['articles'] ?? [];
$problems = load_json('problems.json')['problems'] ?? [];
$config = get_config();

// Get recent items
$recent_articles = array_slice($wiki_articles, 0, 6);
$recent_problems = array_slice($problems, 0, 6);
?>

<!-- Hero Section -->
<section class="hero">
    <h1>Welcome to <?php echo sanitize($config['site_name'] ?? 'AcademicHub'); ?></h1>
    <p><?php echo sanitize($config['site_description'] ?? 'A student-focused platform for knowledge sharing and collaborative learning'); ?></p>
    <div class="hero-buttons">
        <a href="/wiki/" class="btn btn-primary btn-lg">Explore Wiki</a>
        <a href="/problems/" class="btn btn-secondary btn-lg">Solve Problems</a>
    </div>
</section>

<!-- Features Grid -->
<section class="mb-4">
    <h2 class="text-center mb-3">Platform Features</h2>
    <div class="grid grid-4">
        <div class="card">
            <div class="card-body text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📚</div>
                <h3 class="card-title">Knowledge Wiki</h3>
                <p class="card-text">Access and contribute to a growing collection of academic articles and study materials.</p>
                <a href="/wiki/" class="btn btn-primary btn-sm">Browse Wiki</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🧩</div>
                <h3 class="card-title">Problem Solving</h3>
                <p class="card-text">Test your knowledge with curated problems across various subjects and difficulty levels.</p>
                <a href="/problems/" class="btn btn-primary btn-sm">View Problems</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;">💬</div>
                <h3 class="card-title">Community Chat</h3>
                <p class="card-text">Connect with fellow students, discuss topics, and collaborate on projects.</p>
                <a href="/chat/" class="btn btn-primary btn-sm">Join Chat</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎮</div>
                <h3 class="card-title">Educational Games</h3>
                <p class="card-text">Learn through interactive games and challenges designed to reinforce concepts.</p>
                <a href="/games/" class="btn btn-primary btn-sm">Play Games</a>
            </div>
        </div>
    </div>
</section>

<!-- Recent Content -->
<div class="grid grid-2">
    <!-- Recent Wiki Articles -->
    <section>
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">📚 Recent Wiki Articles</h3>
                <a href="/wiki/" class="btn btn-sm btn-secondary">View All</a>
            </div>
            <div class="card-body" style="padding: 0;">
                <?php if (empty($recent_articles)): ?>
                    <div style="padding: 2rem; text-align: center; color: var(--text-secondary);">
                        <p>No articles yet. Be the first to contribute!</p>
                        <?php if ($user): ?>
                            <a href="/wiki/edit.php" class="btn btn-primary btn-sm">Create Article</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column;">
                        <?php foreach ($recent_articles as $article): ?>
                            <a href="/wiki/view.php?id=<?php echo $article['id']; ?>" 
                               style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border-light); 
                                      display: flex; justify-content: space-between; align-items: center;
                                      transition: background var(--transition-fast);">
                                <div>
                                    <div style="font-weight: 600; color: var(--text-primary);">
                                        <?php echo sanitize($article['title']); ?>
                                    </div>
                                    <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                        <?php echo format_date($article['created_at']); ?>
                                        <?php if ($article['is_pinned']): ?>
                                            <span class="badge badge-primary" style="margin-left: 0.5rem;">Pinned</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <span style="color: var(--primary-color);">→</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <!-- Recent Problems -->
    <section>
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">🧩 Recent Problems</h3>
                <a href="/problems/" class="btn btn-sm btn-secondary">View All</a>
            </div>
            <div class="card-body" style="padding: 0;">
                <?php if (empty($recent_problems)): ?>
                    <div style="padding: 2rem; text-align: center; color: var(--text-secondary);">
                        <p>No problems yet. Create one to challenge others!</p>
                        <?php if ($user): ?>
                            <a href="/problems/create.php" class="btn btn-primary btn-sm">Create Problem</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column;">
                        <?php foreach ($recent_problems as $problem): ?>
                            <a href="/problems/view.php?id=<?php echo $problem['id']; ?>" 
                               style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border-light); 
                                      display: flex; justify-content: space-between; align-items: center;
                                      transition: background var(--transition-fast);">
                                <div>
                                    <div style="font-weight: 600; color: var(--text-primary);">
                                        <?php echo sanitize($problem['title']); ?>
                                    </div>
                                    <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                        <span class="badge badge-<?php 
                                            echo $problem['difficulty'] === 'very_easy' ? 'success' : 
                                                 ($problem['difficulty'] === 'easy' ? 'success' : 
                                                  ($problem['difficulty'] === 'medium' ? 'warning' : 
                                                   ($problem['difficulty'] === 'hard' ? 'error' : 'error'))); 
                                        ?>" style="margin-right: 0.5rem;">
                                            <?php echo ucwords(str_replace('_', ' ', $problem['difficulty'])); ?>
                                        </span>
                                        💰 <?php echo $problem['reward_coins']; ?> coins
                                    </div>
                                </div>
                                <span style="color: var(--primary-color);">→</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<!-- Stats Section -->
<section class="mt-4">
    <div class="card" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white;">
        <div class="card-body">
            <div class="grid grid-4 text-center">
                <div>
                    <div style="font-size: 2.5rem; font-weight: 800;"><?php echo count($wiki_articles); ?></div>
                    <div style="opacity: 0.9;">Wiki Articles</div>
                </div>
                <div>
                    <div style="font-size: 2.5rem; font-weight: 800;"><?php echo count($problems); ?></div>
                    <div style="opacity: 0.9;">Problems</div>
                </div>
                <div>
                    <div style="font-size: 2.5rem; font-weight: 800;"><?php echo count(load_json('users.json')['users'] ?? []); ?></div>
                    <div style="opacity: 0.9;">Users</div>
                </div>
                <div>
                    <div style="font-size: 2.5rem; font-weight: 800;">∞</div>
                    <div style="opacity: 0.9;">Possibilities</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
