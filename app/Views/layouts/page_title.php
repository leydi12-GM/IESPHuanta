<div id="ct-pagetitle" class="ct-pagetitle" style="background-image: url('<?= asset('assets/images/page-title-bg.png') ?>');">
    <div class="ct-pagetitle-overlay"></div>
    <div class="container">
        <div class="ct-pagetitle-inner">
            <h1 class="ct-page-title"><?= e($pageTitle) ?></h1>
            <?php if (!empty($breadcrumbs)): ?>
                <ul class="ct-breadcrumb">
                    <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                        <li>
                            <?php if (!empty($crumb['url'])): ?>
                                <a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a>
                            <?php else: ?>
                                <span><?= e($crumb['label']) ?></span>
                            <?php endif; ?>
                        </li>
                        <?php if ($idx < count($breadcrumbs) - 1): ?>
                            <li class="sep"><i class="fas fa-angle-double-right"></i></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
