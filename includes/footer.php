<?php
$footerBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if ($footerBase === '.') {
    $footerBase = '';
}
$footerHref = static fn($path) => htmlspecialchars($footerBase . '/' . ltrim($path, '/'), ENT_QUOTES, 'UTF-8');
?>
<footer class="site-footer">
    <a class="brand footer-brand" href="<?= $footerHref('index.php') ?>"><span class="brand-mark">e/</span><span class="brand-name">ENSAMBLA<span>STORE</span></span></a>
    <p>Tecnología a tu medida.</p>
    <nav class="footer-nav" aria-label="Enlaces del sitio">
        <a href="<?= $footerHref('seccion.php?vista=soporte#soporte') ?>">Contacto</a>
        <a href="<?= $footerHref('seccion.php?vista=privacidad') ?>">Privacidad</a>
    </nav>
</footer>