    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3><?php echo sanitize($config['site_name'] ?? 'AcademicHub'); ?></h3>
                <p><?php echo sanitize($config['site_description'] ?? 'A student-focused platform for knowledge sharing and collaborative learning'); ?></p>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="/wiki/">Wiki</a></li>
                    <li><a href="/problems/">Problems</a></li>
                    <li><a href="/games/">Games</a></li>
                    <li><a href="/projects/">Projects</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Community</h4>
                <ul>
                    <li><a href="/chat/">Chat</a></li>
                    <li><a href="/economy/leaderboard.php">Leaderboard</a></li>
                    <?php if ($user): ?>
                        <li><a href="/auth/report.php">Report Issue</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Account</h4>
                <ul>
                    <?php if ($user): ?>
                        <li><a href="/auth/profile.php">Profile</a></li>
                        <li><a href="/auth/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="/auth/login.php">Login</a></li>
                        <li><a href="/auth/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo sanitize($config['site_name'] ?? 'AcademicHub'); ?>. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="/assets/js/main.js"></script>
    <?php if (isset($extra_js)): ?>
        <?php foreach ($extra_js as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
