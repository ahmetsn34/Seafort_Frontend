<?php
declare(strict_types=1);

$groups = json_decode((string) file_get_contents(dirname(__DIR__) . '/image-credits.json'), true, 64, JSON_THROW_ON_ERROR);
$title = 'Image credits';
$intro = 'Sources and licences for the editorial images used on this website.';
site_header($title, $route, $intro);
?>
<main id="main">
    <?php sf_document_page_heading($route, $title, $title, $intro); ?>
    <div class="section wrap image-credits">
        <p>Photographs are resized, cropped where needed and converted to WebP for display. Adapted images retain the licences listed below.</p>
        <?php foreach ($groups as $group): ?>
            <section class="image-credit-group" id="<?=h($group['id'])?>">
                <h2><?=h($group['label'])?></h2>
                <ul data-no-translate>
                    <?php foreach ($group['images'] as $image): ?>
                        <li>
                            <strong><?php if ($image['source'] !== ''): ?><a href="<?=h($image['source'])?>" rel="external noreferrer"><?=h($image['title'])?></a><?php else: ?><?=h($image['title'])?><?php endif; ?></strong>
                            <span><?=h($image['credit'])?> · <?php if ($image['license_url'] !== ''): ?><a href="<?=h($image['license_url'])?>" rel="external noreferrer"><?=h($image['license'])?></a><?php else: ?><?=h($image['license'])?><?php endif; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>
    </div>
</main>
<?php site_footer(); ?>
