<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
    <?php if ($current_page !== 'login.php' && $current_page !== 'register.php' && $current_page !== 'dashboard.php'): ?>
        <footer>
            <div>© 2026 CyberCore. Платформа для киберспортивных тренировок.</div>
            <div style="display: flex; gap: 20px;">
                <a href="#" style="color: var(--text-secondary); text-decoration: none;">Политика конфиденциальности</a>
                <a href="#" style="color: var(--text-secondary); text-decoration: none;">Условия использования</a>
            </div>
        </footer>
    </div> <?php endif; ?>

</body>
</html>