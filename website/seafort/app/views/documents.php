<?php
$documentSettings=sf_documents_settings();
$category=is_string($_GET['category']??null)&&array_key_exists($_GET['category'],sf_document_categories())?$_GET['category']:'';
$language=is_string($_GET['language']??null)&&array_key_exists($_GET['language'],sf_document_languages())?$_GET['language']:'';
$documents=sf_documents_list();
$generalBrochure=sf_brochure_entry('general');
$showBrochure=$generalBrochure && ($category==='' || $category==='brochure') && $language==='';
$matches=array_filter($documents, static fn(array $item): bool =>
    ($category === '' || $item['category'] === $category) && ($language === '' || $item['language'] === $language)
);
site_header($documentSettings['title'],'/documents/',$documentSettings['intro']);
?>
<main id="main">
<?php sf_document_page_heading('/documents/', 'Documents', $documentSettings['title'], $documentSettings['intro']); ?>
<section class="section documents-section"><div class="wrap">
<?php if ($showBrochure): ?>
    <div class="company-brochure">
        <h2>Brochures</h2>
        <a class="button" href="/brochure/?page=general"><span><?=h($generalBrochure['label'])?></span><small>PDF</small></a>
    </div>
<?php endif; ?>
<?php if ($documents): ?>
    <form class="documents-filters" method="get" action="/documents/">
        <div><label for="document-category">Document type</label><select id="document-category" name="category"><option value="">All documents</option><?php foreach(sf_document_categories() as $key=>$label):?><option value="<?=h($key)?>" <?=$category===$key?'selected':''?>><?=h($label)?></option><?php endforeach;?></select></div>
        <div><label for="document-language">Language</label><select id="document-language" name="language"><option value="">All languages</option><?php foreach(sf_document_languages() as $key=>$label):?><option value="<?=h($key)?>" <?=$language===$key?'selected':''?>><?=h($label)?></option><?php endforeach;?></select></div>
        <button class="button" type="submit">Apply filters</button>
    </form>
<?php endif; ?>
<?php if ($matches): sf_documents_render($category, $matches); ?>
<?php elseif (!$showBrochure && ($category!=='' || $language!=='')): ?>
        <div class="documents-empty"><h2>No documents match these filters.</h2><a class="text-link" href="/documents/">Clear filters</a></div>
<?php elseif (!$showBrochure): ?>
    <div class="documents-empty">
        <h2><?=h($documentSettings['empty_title'])?></h2><p><?=h($documentSettings['empty_text'])?></p>
        <a class="button" href="<?=h(sf_mailto_url($siteConfig['email'],'Brochure and document request'))?>">Request a brochure</a>
    </div>
<?php endif; ?>
</div></section></main>
<?php site_footer(); ?>
