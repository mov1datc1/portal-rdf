<?php if (Auth::check()): ?>
        </main>
    </div>
</div>
<?php endif; ?>

<?php require base_path('app/views/partials/chatbot.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
