<?php
// admin/includes/footer.php
$jsVersion = @filemtime(__DIR__ . '/../assets/admin.js') ?: time();
?>
        </main>

        <footer class="admin-footer">
            <span>© <?= date('Y') ?> لوحة تحكم <b><?= e($brandTitle ?? 'المهندس للأثاث والديكور') ?></b> — جميع التعديلات تنعكس فوراً على الموقع</span>
        </footer>
    </div>

    <script src="assets/admin.js?v=<?= $jsVersion ?>"></script>
    <?php if (!empty($extraScripts)): ?>
        <?= $extraScripts ?>
    <?php endif; ?>
</body>
</html>