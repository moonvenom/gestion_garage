<?php
$items = $breadcrumbs ?? [];
?>
<?php if ($items !== []): ?>
    <nav class="ariane" aria-label="Fil d'Ariane">
        <ol>
            <?php foreach ($items as $index => $crumb): ?>
                <?php $isLast = $index === array_key_last($items); ?>
                <li>
                    <?php if (!$isLast && !empty($crumb['url'])): ?>
                        <a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a>
                    <?php else: ?>
                        <span aria-current="page"><?= e($crumb['label']) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>
