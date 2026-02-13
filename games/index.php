<?php
$page_title = 'Games';
require_once __DIR__ . '/../includes/header.php';
?>

<div style="text-align: center; padding: 4rem 2rem;">
    <div style="font-size: 6rem; margin-bottom: 1.5rem;">🎮</div>
    
    <h1>Games</h1>
    
    <p style="font-size: 1.25rem; color: var(--text-secondary); max-width: 600px; margin: 0 auto 2rem;">
        Educational games are coming soon! Stay tuned for interactive learning experiences.
    </p>
    
    <div class="grid grid-3" style="max-width: 900px; margin: 3rem auto;">
        <div class="card" style="opacity: 0.6;">
            <div class="card-body text-center" style="padding: 2rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🧩</div>
                <h3>Quiz Challenge</h3>
                <p style="color: var(--text-secondary);">Test your knowledge with timed quizzes</p>
                <span class="badge badge-warning">Coming Soon</span>
            </div>
        </div>
        
        <div class="card" style="opacity: 0.6;">
            <div class="card-body text-center" style="padding: 2rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏆</div>
                <h3>Leaderboards</h3>
                <p style="color: var(--text-secondary);">Compete with other students</p>
                <span class="badge badge-warning">Coming Soon</span>
            </div>
        </div>
        
        <div class="card" style="opacity: 0.6;">
            <div class="card-body text-center" style="padding: 2rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🎯</div>
                <h3>Daily Challenges</h3>
                <p style="color: var(--text-secondary);">New challenges every day</p>
                <span class="badge badge-warning">Coming Soon</span>
            </div>
        </div>
    </div>
    
    <a href="/" class="btn btn-primary">Back to Home</a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
