    <footer class="mt-8 border-t border-white/10 pt-5 text-center text-[11px] text-zinc-500">
        <?php if (APP_SHOW_CREDIT): ?>
            <a href="<?= e(APP_CREDIT_URL) ?>" target="_blank" rel="noreferrer" class="hover:text-red-300"><?= e(APP_CREDIT_TEXT) ?></a>
        <?php endif; ?>
    </footer>
    </main>
</div>
<script src="<?= url_path('assets/js/app.js') ?>"></script>
<script src="<?= url_path('assets/js/pwa.js') ?>"></script>
</body>
</html>
