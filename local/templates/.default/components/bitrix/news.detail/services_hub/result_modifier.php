<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * Шаблон разводящей страницы услуг для bitrix:news.detail.
 * Подготавливает данные до передачи в template.php.
 *
 * @var array $arParams
 * @var array $arResult
 */

/* Иконки для меток в hero-блоке: циклически повторяются. */
$arResult['HERO_BADGE_ICONS'] = [
    // круг с галочкой
    <<<'SVG'
<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle cx="10" cy="10" r="7.5" stroke="#0F766E" stroke-width="1.5"/>
<path d="M6.4 10.1L9 12.7L13.8 7.5" stroke="#0F766E" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG,
    // слои
    <<<'SVG'
<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M10 2.6L2.8 6.8L10 11L17.2 6.8L10 2.6Z" stroke="#0F766E" stroke-width="1.5" stroke-linejoin="round"/>
<path d="M2.8 10L10 14.2L17.2 10" stroke="#0F766E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M2.8 13.2L10 17.4L17.2 13.2" stroke="#0F766E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG,
    // искра
    <<<'SVG'
<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M10 1.8L11.8 8.2L18.2 10L11.8 11.8L10 18.2L8.2 11.8L1.8 10L8.2 8.2L10 1.8Z" stroke="#0F766E" stroke-width="1.5" stroke-linejoin="round"/>
</svg>
SVG,
];

/* Изображение для hero-блока: детальная или превью-картинка. */
$arResult['HERO_IMAGE'] = '';
foreach (['DETAIL_PICTURE', 'PREVIEW_PICTURE'] as $imageField) {
    if (!empty($arResult[$imageField]['SRC'])) {
        $arResult['HERO_IMAGE'] = (string)$arResult[$imageField]['SRC'];
        break;
    }
}

/* Текст до списка «Что входит»: собираем HTML-значения из свойства. */
$arResult['SCOPE_LEAD_BEFORE'] = '';
foreach ((array)($arResult['PROPERTIES']['SCOPE_NOTE_BEFORE']['~VALUE'] ?? []) as $scopeKey => $scopeValue) {
    if ($scopeKey === 'TYPE') {
        continue;
    }
    if (is_array($scopeValue)) {
        $scopeValue = (string)($scopeValue['TEXT'] ?? '');
    }
    $scopeValue = trim((string)$scopeValue);
    if ($scopeValue !== '') {
        $arResult['SCOPE_LEAD_BEFORE'] .= ($arResult['SCOPE_LEAD_BEFORE'] === '' ? '' : '<br>') . $scopeValue;
    }
}

/* Текст после списка «Что входит». */
$arResult['SCOPE_LEAD_AFTER'] = '';
foreach ((array)($arResult['PROPERTIES']['SCOPE_NOTE_AFTER']['~VALUE'] ?? []) as $scopeKey => $scopeValue) {
    if ($scopeKey === 'TYPE') {
        continue;
    }
    if (is_array($scopeValue)) {
        $scopeValue = (string)($scopeValue['TEXT'] ?? '');
    }
    $scopeValue = trim((string)$scopeValue);
    if ($scopeValue !== '') {
        $arResult['SCOPE_LEAD_AFTER'] .= ($arResult['SCOPE_LEAD_AFTER'] === '' ? '' : '<br>') . $scopeValue;
    }
}

/* Вводный текст перед таблицей цен. */
$arResult['PRICING_LEAD'] = '';
foreach ((array)($arResult['PROPERTIES']['PRICING_INTRO']['VALUE'] ?? []) as $pricingKey => $pricingValue) {
    if ($pricingKey === 'TYPE') {
        continue;
    }
    if (is_array($pricingValue)) {
        $pricingValue = (string)($pricingValue['TEXT'] ?? '');
    }
    $pricingValue = trim((string)$pricingValue);
    if ($pricingValue !== '') {
        $arResult['PRICING_LEAD'] .= ($arResult['PRICING_LEAD'] === '' ? '' : '<br>') . $pricingValue;
    }
}

/* Заголовок таблицы цен. */
$arResult['PRICING_HEAD'] = '';
foreach ((array)($arResult['PROPERTIES']['PRICING_TABLE_HEAD']['VALUE'] ?? []) as $pricingKey => $pricingValue) {
    if ($pricingKey === 'TYPE') {
        continue;
    }
    if (is_array($pricingValue)) {
        $pricingValue = (string)($pricingValue['TEXT'] ?? '');
    }
    $pricingValue = trim((string)$pricingValue);
    if ($pricingValue !== '') {
        $arResult['PRICING_HEAD'] .= ($arResult['PRICING_HEAD'] === '' ? '' : '<br>') . $pricingValue;
    }
}
