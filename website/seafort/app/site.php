<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/collections.php';
$siteConfig = require __DIR__ . '/config.php';
$siteSettings = sf_site_settings();
$siteConfig = array_replace($siteConfig, $siteSettings, ['careers_email' => sf_enquiry_public_form('career')['recipient'], 'phone' => '', 'careers_phone' => '', 'address' => '']);
$siteData = sf_site_pages();
$homeContent = sf_home_content();
require_once __DIR__ . '/seo.php';

function h(mixed $value): string { return sf_escape($value); }
/** Keep the mailbox separator literal and escape special characters in the local part. */
function sf_mailto_url(string $address, string $subject=''): string
{
    $separator=strrpos($address,'@');
    if ($separator===false) return '';
    $url='mailto:'.rawurlencode(substr($address,0,$separator)).substr($address,$separator);
    return $subject==='' ? $url : $url.'?subject='.rawurlencode($subject);
}
function site_lines(string $value): string { return nl2br(h($value), false); }
function mb_safe_query(string $value): string { return trim(substr($value,0,200)); }
function site_social_icon(string $platform): string {
    static $icons=null;
    if($icons===null)$icons=json_decode((string)file_get_contents(__DIR__.'/social-icons.json'),true,16,JSON_THROW_ON_ERROR);
    return $icons[$platform] ?? '';
}

function site_image(string $key): array {
    $images = [
        'hero' => ['illustrations/ed-floating-dock-rotterdam.webp', 'A dredger in a floating dock beneath shipyard cranes.'],
        'steel' => ['illustrations/svc-hull-welding.webp', 'A welder seen through an opening in a steel hull'],
        'coatings' => ['illustrations/ed-blue-hull-coating.webp', 'A worker paints a ship’s bow blue from a platform at the waterline.'],
        'installation' => ['illustrations/ed-machinery-lowering.webp', 'A worker guides a suspended diesel engine into a vessel’s engine room.'],
        'team' => ['illustrations/svc-onboard-motor-team.webp', 'Three technicians move a motor inside a ship'],
        'underwater' => ['illustrations/special-divers-inspecting-hull-equipment.webp', 'Two divers illuminate equipment beneath the hull of a research vessel'],
        'reference-steel' => ['illustrations/special-grinding-an-onboard-bulkhead.webp', 'A worker grinds a steel bulkhead as a second worker stands by with a fire extinguisher'],
        'reference-coatings' => ['illustrations/special-painting-the-lower-hull.webp', 'Red coating being applied to the lower hull of a ship in dry dock'],
        'reference-installation' => ['illustrations/special-propeller-fit-up.webp', 'Technicians on a raised platform positioning a ship’s propeller in dry dock'],
    ];
    return $images[$key] ?? $images['steel'];
}
function site_nav_group(string $id, string $label, array $links, string $route, bool $sectionActive = false): void {
    $active = $sectionActive || array_key_exists($route, $links);
    ?>
<div class="nav-group">
    <button type="button" class="nav-link dropdown-toggle<?=$active?' active':''?>" aria-expanded="false" aria-controls="nav-<?=h($id)?>">
        <span><?=h($label)?></span><svg viewBox="0 0 12 12" aria-hidden="true"><path d="m2 4 4 4 4-4"/></svg>
    </button>
    <ul class="dropdown" id="nav-<?=h($id)?>" hidden>
        <?php foreach ($links as $href => $text): ?>
        <li><a href="<?=h($href)?>" <?=$route===$href?'aria-current="page"':''?>><?=h($text)?></a></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php }
function site_header(string $title, string $route, string $description = '', array $seoContext = []): void {
    global $siteConfig;
    $home = $route === '/';
    $documentLibrary = in_array($route, ['/documents/', '/certificates/', '/image-credits/'], true);
    $seo = sf_seo_document($title,$route,$description,$siteConfig,$seoContext);
    $indexable = $seo['indexable'];
    $canonical = $seo['canonical'];
    $robots = $indexable ? 'index,follow,max-image-preview:large' : (($siteConfig['indexable']??false)===true ? 'noindex,follow' : 'noindex,nofollow');
    $schemaJson = $seo['graph'] === null ? '' : sf_seo_json($seo['graph']);
    $schemaPolicy = $schemaJson === '' ? '' : " 'sha256-".base64_encode(hash('sha256',$schemaJson,true))."'";
    $companyLinks = ['/about/'=>'About Seafort', '/values/'=>'Our Values', '/manpower-team/'=>'Manpower & Team', '/marmaris/'=>'Marmaris', '/contact/'=>'Contact'];
    $workLinks = ['/services/'=>'Our Services', '/projects/'=>'Projects', '/references/'=>$siteConfig['navigation']['references_label'] ?? 'References'];
    if (sf_reference_custom_page('ege-derin', !$siteConfig['indexable'])) {
        $workLinks['/ege-derin/'] = $siteConfig['navigation']['ege_derin_label'] ?? 'EGE DERİN';
    }
    $resourceLinks = ['/documents/'=>'Documents', '/certificates/'=>$siteConfig['navigation']['certificates_label'] ?? 'Certificates'];
    $services = in_array($route, ['/services/','/maintenance-repair/','/marine-services/','/marine-services-2/','/ship-supply/','/ship-construction/','/rigging-oilfield/','/shipyard-services/'], true);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'".$schemaPolicy."; style-src 'self'; img-src 'self'; font-src 'self'; media-src 'self'; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
    if (!$indexable) header('X-Robots-Tag: '.$robots);
    ?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=h($seo['title'])?></title><meta name="description" content="<?=h($seo['description'])?>">
<meta name="robots" content="<?=h($robots)?>">
<link rel="canonical" href="<?=h($canonical)?>">
<meta property="og:url" content="<?=h($canonical)?>">
<meta property="og:site_name" content="<?=h(sf_seo_settings()['site_name'])?>">
<meta property="og:type" content="<?=h($seo['type'])?>">
<meta property="og:title" content="<?=h($seo['title'])?>">
<meta property="og:description" content="<?=h($seo['description'])?>">
<meta name="twitter:card" content="<?=$seo['image']?'summary_large_image':'summary'?>">
<meta name="twitter:title" content="<?=h($seo['title'])?>"><meta name="twitter:description" content="<?=h($seo['description'])?>">
<?php if($seo['image']): ?><meta property="og:image" content="<?=h($seo['image']['url'])?>"><meta property="og:image:width" content="<?=h($seo['image']['width'])?>"><meta property="og:image:height" content="<?=h($seo['image']['height'])?>"><meta property="og:image:type" content="<?=h($seo['image']['type'])?>"><meta property="og:image:alt" content="<?=h($seo['image_alt'])?>"><meta name="twitter:image" content="<?=h($seo['image']['url'])?>"><meta name="twitter:image:alt" content="<?=h($seo['image_alt'])?>"><?php endif; ?>
<?php if($schemaJson!==''): ?><script type="application/ld+json"><?=$schemaJson?></script><?php endif; ?>
<meta name="theme-color" content="#103447">
<link rel="icon" href="/assets/icons/seafort-192.png" sizes="192x192" type="image/png">
<link rel="icon" href="/assets/icons/seafort-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/assets/icons/seafort-180.png" sizes="180x180">
<link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/fonts/fonts.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/site.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/pages.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/directory.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/updates.css'))?>">
<?php if($home): ?><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/slider.css'))?>"><?php endif; ?>
<?php if ($home): $firstSlides=sf_collection('slides',true);$preloadCover=sf_cover_url((string)($firstSlides[0]['cover'] ?? '/assets/illustrations/ed-floating-dock-rotterdam.webp')) ?: '/assets/illustrations/ed-floating-dock-rotterdam.webp'; ?><link rel="preload" href="<?=h($preloadCover)?>" as="image"><?php endif; ?>
<link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/refresh.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/fonts/brand-fonts.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/expansion.css'))?>">
<link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/refinements.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/chrome-20261117.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/interiors-20261117.css'))?>">
<?php if($home || in_array($route,['/references/','/ege-derin/','/certificates/'],true)): ?><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/references.css'))?>"><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/references-20261117.css'))?>"><?php endif; ?>
<?php if(str_starts_with($route,'/projects/')): ?><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/cases.css'))?>"><?php endif; ?>
<?php if($documentLibrary || $route==='/sustainability/'): ?><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/documents.css'))?>"><?php endif; ?>
<?php if($route==='/sustainability/'): ?><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/sustainability.css'))?>"><?php endif; ?>
<?php if(in_array($route,['/get-a-quote/','/careers/'],true)): ?><link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/forms.css'))?>"><?php endif; ?>
<link rel="stylesheet" href="<?=sf_escape(sf_asset_url('/assets/header-20261119.css'))?>">
</head><body id="top" class="<?=$home?'home-page':'interior-page'?><?=$documentLibrary?' document-library':''?><?=$route==='/sustainability/'?' sustainability-page':''?>">
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="site-header"><div class="header-inner wrap">
<a class="brand" href="/" aria-label="Seafort home"><img class="logo logo-light" src="/assets/logo-white.png" width="440" height="109" alt="Seafort Service"><img class="logo logo-dark" src="/assets/logo-dark.png" width="445" height="117" alt="" aria-hidden="true"></a>
<nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
<a class="nav-link <?=$home?'active':''?>" href="/" <?=$home?'aria-current="page"':''?>>Home</a>
<?php site_nav_group('company', 'Company', $companyLinks, $route); ?>
<?php site_nav_group('work', 'Our Work', $workLinks, $route, $services || str_starts_with($route, '/projects/')); ?>
<a class="nav-link <?=$route==='/sustainability/'?'active':''?>" href="/sustainability/" <?=$route==='/sustainability/'?'aria-current="page"':''?>>Sustainability</a>
<?php site_nav_group('resources', 'Resources', $resourceLinks, $route); ?>
</nav>
<div class="header-actions">
<a class="header-careers <?=$route==='/careers/'?'is-active':''?>" href="/careers/" <?=$route==='/careers/'?'aria-current="page"':''?>><?=h($siteConfig['navigation']['careers_label']??'Careers')?></a>
<a class="button button-small header-quote" href="/get-a-quote/" <?=$route==='/get-a-quote/'?'aria-current="page"':''?>>Get a Quote</a>
<button class="menu-toggle" id="menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="primary-nav"><span></span><span></span></button>
</div></div></header>
<details class="language-dock" data-no-translate>
<summary aria-label="Choose language"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c4 5 4 13 0 18M12 3c-4 5-4 13 0 18"/></svg><span id="language-current">EN</span></summary>
<div class="language-dock-panel"><label for="site-language">Language</label><select id="site-language" aria-label="Language"><option value="en" lang="en">English</option><option value="tr" lang="tr">Türkçe</option><option value="ar" lang="ar">العربية</option><option value="ru" lang="ru">Русский</option><option value="zh-CN" lang="zh-CN">简体中文</option></select></div>
</details>
<p id="language-status" class="sr-only" role="status" data-no-translate></p>
<?php if (!$documentLibrary) site_brochure($route); ?>
<?php }
function site_footer(): void { global $siteConfig; ?>
<footer class="footer"><div class="wrap"><div class="footer-top">
<div class="footer-brand"><a href="/" aria-label="Seafort home"><img src="/assets/logo-white.png" width="440" height="109" alt="Seafort Service" loading="lazy"></a><p><?=h($siteConfig['footer_tagline'])?></p><a class="footer-email" href="<?=h(sf_mailto_url($siteConfig['email']))?>"><?=h($siteConfig['email'])?></a>
<?php $socialLabels=['linkedin'=>'LinkedIn','instagram'=>'Instagram','youtube'=>'YouTube','facebook'=>'Facebook'];$socialLinks=[];foreach($socialLabels as $platform=>$label){try{$url=sf_social_link($platform,(string)($siteConfig['social'][$platform.'_url']??''));if($url!=='')$socialLinks[]=[$platform,$label,$url];}catch(InvalidArgumentException $e){}} if($socialLinks): ?><nav class="footer-social" aria-label="Social media"><?php foreach($socialLinks as [$platform,$label,$url]): ?><a href="<?=h($url)?>" target="_blank" rel="noopener noreferrer" data-no-translate aria-label="<?=h($label)?> (opens in a new tab)"><?=site_social_icon($platform)?><span class="sr-only"><?=h($label)?></span></a><?php endforeach; ?></nav><?php endif; ?></div>
<nav class="footer-links" aria-label="Services and projects"><h2>Our Work</h2><a href="/services/">Our Services</a><a href="/projects/">Projects</a><a href="/references/"><?=h($siteConfig['navigation']['references_label']??'References')?></a><a href="/manpower-team/">Manpower &amp; Team</a><a href="/get-a-quote/">Get a Quote</a></nav>
<nav class="footer-links" aria-label="Company"><h2>Company</h2><a href="/about/">About Seafort</a><a href="/values/">Our Values</a><a href="/sustainability/">Sustainability</a><a href="/marmaris/">Marmaris</a><a href="/careers/">Careers</a><a href="/blog/">Blog</a><a href="/documents/">Documents</a><a href="/certificates/"><?=h($siteConfig['navigation']['certificates_label']??'Certificates')?></a><?php if(sf_reference_custom_page('ege-derin',!$siteConfig['indexable'])): ?><a href="/ege-derin/"><?=h($siteConfig['navigation']['ege_derin_label']??'EGE DERİN')?></a><?php endif; ?><a href="/contact/">Contact</a></nav>
</div><div class="footer-bottom"><p>© <?=date('Y')?> <?=h($siteConfig['company'])?> All rights reserved.</p><div class="footer-utility"><a href="/image-credits/">Image credits</a><a href="/admin/">Content administration</a><a href="#top">Back to top</a></div></div></div></footer>
<?php $wa=$siteConfig['whatsapp']??[];$waNumber=preg_replace('/[\s()+-]/','',(string)($wa['number']??''));if(preg_match('/\A[1-9][0-9]{7,14}\z/D',$waNumber)): ?><a class="whatsapp-tab" href="https://wa.me/<?=h($waNumber)?>?text=<?=rawurlencode((string)($wa['message']??''))?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.5a8 8 0 0 1-8 8 8.7 8.7 0 0 1-3.6-.8L4 20l1.3-4.4A8 8 0 1 1 20 11.5Z"/><path d="M8.5 7.5c.2-.4 1-.4 1.2 0l.7 1.6c.1.3-.4.8-.7 1 .6 1.4 1.6 2.4 3 3 .2-.3.7-.8 1-.7l1.6.7c.4.2.4 1 0 1.2-1.6 1-3.8-.3-5.1-1.6S7.5 9.1 8.5 7.5Z"/></svg><span><?=h($wa['label']?:'WhatsApp support')?></span></a><?php endif; ?>
<script src="<?=sf_escape(sf_asset_url('/assets/site.js'))?>"></script><script src="<?=sf_escape(sf_asset_url('/assets/forms.js'))?>"></script><script src="<?=sf_escape(sf_asset_url('/assets/slider.js'))?>"></script><script src="<?=sf_escape(sf_asset_url('/assets/languages.js'))?>"></script></body></html>
<?php }
function site_cta(?string $label = null, ?string $href = null): void { global $homeContent; $copy = $homeContent['quote']; ?>
<section class="closing-cta"><div class="wrap"><div><p class="eyebrow eyebrow-light"><?=h($copy['eyebrow'])?></p><h2><?=site_lines($copy['title'])?></h2></div><a class="button" href="<?=h($href ?? $copy['link_href'])?>"><?=h($label ?? $copy['label'])?></a></div></section>
<?php }
function site_post_card(array $post, bool $showImage = true): void {
    $cover = $showImage ? sf_cover_url((string)($post['card_cover'] ?? '')) : '';
    $href = '/blog/'.$post['slug'].'/';
    ?>
<article class="post-card<?=$cover===''?' post-card-text':''?>">
    <?php if ($cover !== ''): ?><a class="post-image" href="<?=h($href)?>" tabindex="-1" aria-label="<?=h($post['title'])?>"><img src="<?=h($cover)?>" alt="<?=h($post['card_cover_alt'] ?? '')?>" loading="lazy" width="850" height="540"></a><?php endif; ?>
    <div class="post-meta"><span><?=h($post['category'])?></span><?php if (!empty($post['published_at'])): ?><time datetime="<?=h($post['published_at'])?>"><?=h(date('d M Y', strtotime($post['published_at'])))?></time><?php endif; ?></div>
    <h3><a href="<?=h($href)?>"><?=h($post['title'])?></a></h3>
    <?php if (!empty($post['excerpt'])): ?><p><?=h($post['excerpt'])?></p><?php endif; ?>
</article>
<?php }
function site_blog_strip(?string $currentSlug = null): void {
    global $homeContent;
    $copy = $homeContent['blog'];
    $posts = sf_posts(true);
    $isRelated = $currentSlug !== null;
    if ($isRelated) $posts = array_filter($posts, static fn($post) => $post['slug'] !== $currentSlug);
    $posts = array_slice($posts, 0, $isRelated ? 2 : 3);
    if (!$posts) return; ?>
<section class="section latest"><div class="wrap">
    <div class="section-intro"><div>
        <?php if (!$isRelated): ?><p class="eyebrow"><?=h($copy['eyebrow'])?></p><?php endif; ?>
        <h2><?=$isRelated?'More articles':site_lines($copy['title'])?></h2>
    </div><a class="text-link" href="/blog/"><?=h($copy['label'])?></a></div>
    <div class="post-grid<?=$isRelated?' post-grid-related':''?>"><?php foreach ($posts as $post) site_post_card($post, false); ?></div>
</div></section>
<?php }
