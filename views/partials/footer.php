    <footer class="page-footer-main">© 2026 Local Home Tuition Matchmaking Platform. All rights reserved.</footer>
</main>
<script src="assets/js/common.js"></script>
<?php foreach ($scripts ?? [] as $script): ?>
    <script src="assets/js/<?= htmlspecialchars($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
