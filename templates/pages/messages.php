<?php
declare(strict_types=1);
use SellitZA\Support\Html;
/** @var array<int, array<string, mixed>> $threads */
?>
<h1 class="page-heading">Messages</h1>

<?php if ($threads === []): ?>
    <p class="empty-state">You have no messages.</p>
<?php else: ?>
<ul class="thread-list">
    <?php foreach ($threads as $thread): ?>
        <li class="thread-card">
            <p class="thread-meta">
                <strong><?= Html::e($thread['SenderName'] ?? 'Buyer') ?></strong>
                about <em><?= Html::e($thread['ProductTitle'] ?? 'a listing') ?></em>
            </p>
            <p class="thread-body"><?= Html::e($thread['message_text']) ?></p>
            <p class="thread-date"><?= Html::e((string) $thread['sent_at']) ?></p>
        </li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
