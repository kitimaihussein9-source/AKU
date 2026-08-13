            <div class="auth-card-footer">
                <?php if (($authPage ?? '') === 'login'): ?>
                    <p>Don't have an account? <a href="<?= BASE_URL ?>/register.php" class="auth-link">Create one now</a></p>
                <?php elseif (($authPage ?? '') === 'register'): ?>
                    <p>Already registered? <a href="<?= BASE_URL ?>/index.php" class="auth-link">Sign in instead</a></p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/auth.js"></script>
</body>
</html>
