</main>

<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <h4>SellitZA</h4>
            <p>A South African marketplace for buying and selling quality second-hand goods.</p>
        </div>
        <div>
            <h4>Shop</h4>
            <ul>
                <?php foreach (\SellitZA\Support\Categories::all() as $footerCategory): ?>
                    <li>
                        <a href="category.php?c=<?= \SellitZA\Support\Html::e($footerCategory['slug']) ?>">
                            <?= \SellitZA\Support\Html::e($footerCategory['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h4>Help</h4>
            <ul>
                <li><a href="faq.php">FAQ</a></li>
                <li><a href="messages.php">Messages</a></li>
                <li><a href="my-orders.php">My Orders</a></li>
            </ul>
        </div>
    </div>
    <p class="footer-note">&copy; <?= date('Y') ?> SellitZA. Built as a student project.</p>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
