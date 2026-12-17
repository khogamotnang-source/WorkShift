
        </div>

        <footer class="footer">
            © <?= date('Y') ?> WorkShift.
            Human Resource Management System.
        </footer>

    </main>

<?php $jsVersion = file_exists(ROOT_PATH . '/public/assets/js/app.js') ? filemtime(ROOT_PATH . '/public/assets/js/app.js') : '1'; ?>
<script src="<?= BASE_URL ?>/assets/js/app.js?v=<?= $jsVersion ?>"></script>
</body>
</html>
