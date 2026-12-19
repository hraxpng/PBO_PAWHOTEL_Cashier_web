<footer class="footer">
    <div class="container">
        <span>&copy; <?= date('Y') ?> PawHotel & Salon</span>
        <span>Penitipan &amp; grooming hewan kesayangan, dirawat sepenuh hati</span>
    </div>
</footer>

<script src="<?= asset('assets/js/app.js') ?>"></script>
<?php foreach (($pageScripts ?? []) as $script): ?>
<script src="<?= asset('assets/js/' . $script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
