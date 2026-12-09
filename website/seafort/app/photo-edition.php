<?php
declare(strict_types=1);

/** Replace a previously seeded image and its description together, preserving editor changes. */
function sf_photo_edition(string $recordKey, array $record): array
{
    static $editions = null;
    if ($editions === null) {
        $file = __DIR__ . '/photo-edition-20261209.json';
        $editions = is_file($file) ? json_decode((string)file_get_contents($file), true, 32, JSON_THROW_ON_ERROR) : [];
    }
    foreach ($editions[$recordKey] ?? [] as $slot => $edition) {
        $segments = explode('.', $slot);
        $field = array_pop($segments);
        $parent = &$record;
        foreach ($segments as $segment) {
            if (!isset($parent[$segment]) || !is_array($parent[$segment])) continue 2;
            $parent = &$parent[$segment];
        }
        $alt = $field . '_alt';
        $saved = [$parent[$field] ?? null, $parent[$alt] ?? null];
        if ($saved !== $edition['before'] && !in_array($saved, $edition['also_before'] ?? [], true)) continue;
        [$image, $description] = $edition['after'];
        if (sf_cover_url($image) === '') continue;
        $parent[$field] = $image;
        $parent[$alt] = $description;
        if (isset($edition['caption'])) {
            [$key, $before, $after] = $edition['caption'];
            if (($parent[$key] ?? null) === $before) $parent[$key] = $after;
        }
        unset($parent);
    }
    return $record;
}
