<?php
if (!defined('ACCESS_ALLOWED')) die('Accesso diretto non consentito');

$mainJsPath = __DIR__ . '/../assets/js/main.js';
$mainJsVersion = file_exists($mainJsPath) ? filemtime($mainJsPath) : time();
?>

</main>

<!-- ── FOOTER ── -->
<footer class="site-footer">
    <div class="footer-container">
        <!-- Colonna 1: Logo -->
        <div class="footer-col footer-col--brand">
           <small class="text-light">
             &copy; <?= date('Y') ?> - Gestionale Hotel • All rights reserved
           </small>
        </div>
    </div>
</footer>

<script type="module" src="<?= SITE_URL ?>assets/js/main.js?v=<?= $mainJsVersion ?>"></script>

</body>

</html>
