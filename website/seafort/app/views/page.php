<?php
if (($page['slug'] ?? '') === 'sustainability') { require __DIR__.'/sustainability.php'; return; }
if (($page['slug'] ?? '') === 'about') { require __DIR__.'/about.php'; return; }
$slug=$page['slug'];
$image=$page['cover'];$alt=$page['cover_alt'];
$contact=in_array($slug,['careers','get-a-quote'],true);
if ($contact) {
    $enquiryKind = $slug === 'careers' ? 'career' : 'quote';
    $enquiryForm = sf_enquiry_public_form($enquiryKind);
    $enquiryResult = sf_enquiry_handle($enquiryKind);
    $enquiryActions = [];
    if ($enquiryForm['enabled']) {
        if (!$enquiryForm['email_only'] && empty($enquiryResult['success'])) {
            $enquiryActions[] = ['href' => '#enquiry-panel', 'label' => $enquiryKind === 'career' ? 'Application form' : 'Project enquiry form'];
        }
        if ($enquiryForm['direct_email'] !== '') {
            $emailAction = ['href' => sf_mailto_url($enquiryForm['direct_email']), 'label' => $enquiryForm['email_label']];
            if ($enquiryForm['preview']) array_unshift($enquiryActions, $emailAction);
            else $enquiryActions[] = $emailAction;
        }
    }
    $enquiryCsrf = $enquiryNonce = '';
    if ($enquiryForm['enabled'] && !$enquiryForm['email_only']) {
        $enquiryCsrf = sf_enquiry_csrf();
        $enquiryNonce = sf_enquiry_nonce();
    }
    header('Cache-Control: no-store, private');
}
site_header($page['title'],$route,$page['intro']);
?>
<main id="main"><section class="page-hero"><div class="wrap"><nav class="breadcrumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span><?=h($page['title'])?></span></nav><div class="page-hero-grid"><div class="page-hero-copy"><p class="eyebrow eyebrow-light"><?=h($page['eyebrow'])?></p><h1><?=h($page['title'])?></h1><p><?=h($page['intro'])?></p>
<?php if ($contact): ?>
    <?php if ($enquiryActions): ?><div class="enquiry-hero-actions"><?php foreach ($enquiryActions as $i => $action): ?>
        <a class="<?=$i===0?'button':'text-link light'?>" href="<?=h($action['href'])?>"><?=h($action['label'])?></a>
    <?php endforeach; ?></div><?php endif; ?>
<?php elseif ($slug === 'manpower-team'): ?>
    <?php if ($page['roles_link_label'] !== ''): ?><a class="text-link light" href="#page-details"><?=h($page['roles_link_label'])?></a><?php endif; ?>
<?php else: ?>
    <a class="text-link light" href="#page-details"><?=in_array($slug,['about','values'],true)?'Explore Our Approach':'Explore the Scope'?></a>
<?php endif; ?>
</div><figure class="page-hero-photo"><img src="<?=h($image)?>" alt="<?=h($alt)?>" width="870" height="816" fetchpriority="high"><?php if($slug==='marmaris'): ?><figcaption class="location-credit">Turunç, Marmaris district · <a href="https://commons.wikimedia.org/wiki/File:Turunc_panorama.jpg" rel="noreferrer">Photo: Przemysław Jahr / Wikimedia Commons</a> · Public domain.</figcaption><?php endif; ?></figure></div></div></section>

<?php if($slug==='services'): ?>
<section class="section" id="page-details"><div class="wrap"><div class="section-intro"><div><p class="eyebrow"><?=h($page['detail_eyebrow'])?></p><h2><?=site_lines($page['detail_title'])?></h2></div><p class="section-description"><?=h($page['detail_intro'])?></p></div><div class="service-directory">
<?php
$serviceSlugs = ['maintenance-repair','marine-services-2','ship-supply','marine-services','ship-construction','rigging-oilfield','shipyard-services'];
$pagesBySlug = array_column($siteData['pages'], null, 'slug');
foreach ($serviceSlugs as $i => $ss):
    if (!isset($pagesBySlug[$ss])) continue;
    $sp = $pagesBySlug[$ss];
    $cardImage = sf_cover_url($sp['card_image'] ?? '');
    $cardAlt = $cardImage === '' ? $sp['cover_alt'] : ($sp['card_image_alt'] ?? '');
    if ($cardImage === '') $cardImage = $sp['cover'];
?>
<article class="directory-card"><a class="directory-image" href="/<?=h($ss)?>/"><img src="<?=h($cardImage)?>" alt="<?=h($cardAlt ?: $sp['title'])?>" width="656" height="492" loading="lazy"></a><div class="directory-copy"><span class="service-number">0<?=$i+1?></span><h3><a href="/<?=h($ss)?>/"><?=h($sp['title'])?></a></h3><p><?=h($sp['intro'])?></p><a class="text-link" href="/<?=h($ss)?>/">Explore Service</a></div></article>
<?php endforeach; ?></div></div></section>

<?php elseif($slug==='references'): ?>
<section class="section work-focus" id="page-details"><div class="wrap"><div class="section-intro"><div><p class="eyebrow"><?=h($page['detail_eyebrow'])?></p><h2><?=site_lines($page['detail_title'])?></h2></div><p class="section-description"><?=h($page['detail_intro'])?></p></div>
<?php foreach($page['sections'] as $i=>$section):[$im,$ia]=site_image(['reference-steel','reference-coatings','reference-installation','installation','hero'][$i]??'steel'); ?><article class="focus-row"><figure><img src="/assets/<?=h($im)?>" alt="<?=h($ia)?>" width="960" height="720" loading="lazy"></figure><div><p class="eyebrow">0<?=$i+1?> / FIELD CAPABILITY</p><h2><?=h($section['title'])?></h2><p><?=h($section['body'])?></p><?php if(!empty($section['list'])): ?><ul class="scope-list"><?php foreach($section['list'] as $li): ?><li><?=h($li)?></li><?php endforeach; ?></ul><?php endif; ?></div></article><?php endforeach; ?></div></section>

<?php sf_reference_logos_render(); sf_reference_quotes_render(); ?>
<?php elseif($slug==='manpower-team'): ?>
<section class="section manpower-section" id="page-details"><div class="wrap">
<?php
$metricsApproved = ($page['stats_review']['status'] ?? 'pending') === 'approved';
$archived = $page['archived_workforce'];
$metrics = $metricsApproved ? $page['stats'] : ($archived['caption'] === '' ? [] : [$archived]);
$metrics = array_filter($metrics, static fn(array $metric): bool => $metric['value'] !== '' && $metric['label'] !== '');
?>
<?php if ($metrics): ?>
<div class="manpower-figures">
    <dl class="manpower-stats"><?php foreach ($metrics as $metric): ?>
        <div><dt><?=h($metric['label'])?></dt><dd><?=h($metric['value'])?></dd></div>
    <?php endforeach; ?></dl>
    <?php if (!$metricsApproved): ?><p class="manpower-source"><?=h($archived['caption'])?></p><?php endif; ?>
</div>
<?php endif; ?>
<div class="section-intro manpower-intro"><div><p class="eyebrow"><?=h($page['detail_eyebrow'])?></p><h2><?=site_lines($page['detail_title'])?></h2></div><p class="section-description"><?=h($page['detail_intro'])?></p></div>
<div class="manpower-grid"><?php foreach($page['sections'] as $i=>$section): ?><article class="manpower-card <?=$i===3?'manpower-planning':''?>"><span class="eyebrow">0<?=$i+1?></span><h3><?=h($section['title'])?></h3><p><?=h($section['body'])?></p><?php if(!empty($section['list'])): ?><ul class="scope-list"><?php foreach($section['list'] as $item): ?><li><?=h($item)?></li><?php endforeach; ?></ul><?php endif; ?><?php if($i===3): ?><a class="text-link" href="/get-a-quote/">Discuss Requirements</a><?php endif; ?></article><?php endforeach; ?></div>
</div></section>

<?php elseif($contact):require __DIR__.'/contact.php'; ?>

<?php else: ?>
<section class="section page-details interior-details" id="page-details"><div class="wrap"><header class="interior-details-heading"><div><p class="eyebrow"><?=h($page['detail_eyebrow'])?></p><h2><?=site_lines($page['detail_title'])?></h2><?php if(trim((string)($page['detail_intro']??''))!==''): ?><p><?=h($page['detail_intro'])?></p><?php endif; ?></div><a class="text-link" href="/get-a-quote/">Discuss Requirements<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 10h13m-5-5 5 5-5 5"/></svg></a></header><div class="interior-scope-grid"><?php foreach($page['sections'] as $i=>$section): ?><article class="interior-scope-item"><span class="interior-scope-number" aria-hidden="true"><?=sprintf('%02d',$i+1)?></span><div><h3><?=h($section['title'])?></h3><p><?=h($section['body'])?></p><?php if(!empty($section['list'])): ?><ul class="scope-list"><?php foreach($section['list'] as $li): ?><li><?=h($li)?></li><?php endforeach; ?></ul><?php endif; ?></div></article><?php endforeach; ?></div></div></section>
<?php endif; ?>
<?php if(!$contact) site_cta($page['cta']['label'],$page['cta']['href']); ?></main><?php site_footer(); ?>
