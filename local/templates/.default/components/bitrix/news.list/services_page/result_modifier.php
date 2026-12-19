<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * Кастомный шаблон для компонента bitrix:news.list.
 *
 * Задача: подготовить данные для вывода страницы услуг,
 * чтобы в template.php остался только чистый HTML.
 *
 * @var array $arParams
 * @var array $arResult
 */

if (!empty($arResult["ITEMS"]) && is_array($arResult["ITEMS"])) {
    foreach ($arResult["ITEMS"] as $key => $arItem) {
        $properties = $arItem["PROPERTIES"] ?? [];

        // 1. Файловое свойство ICON: получаем путь к загруженной иконке.
        $iconValue = $properties["ICON"]["VALUE"] ?? "";
        $iconId = is_scalar($iconValue) ? (int)$iconValue : 0;
        $iconPath = $iconId > 0 ? (string)CFile::GetPath($iconId) : "";
        $arResult["ITEMS"][$key]["ICON_SRC"] = $iconPath !== "" ? htmlspecialcharsbx($iconPath) : "";

        // 2. Множественное свойство SERVICE_TAGS: список тегов из админки.
        $tags = $properties["SERVICE_TAGS"]["VALUE"] ?? [];
        $tags = is_array($tags) ? $tags : [$tags];
        $tagsList = [];

        foreach ($tags as $tag) {
            if (!is_scalar($tag)) {
                continue;
            }

            $tag = trim((string)$tag);

            if ($tag !== "") {
                $tagsList[] = $tag;
            }
        }

        $arResult["ITEMS"][$key]["TAGS_LIST"] = $tagsList;

        // 3. Свойство «Строка + Описание»: VALUE — цена, DESCRIPTION — подпись.
        $priceValue = $properties["PRICE"]["VALUE"] ?? "";
        $priceDesc = $properties["PRICE"]["DESCRIPTION"] ?? "";

        $priceFormatted = "";
        if (is_scalar($priceValue) && trim((string)$priceValue) !== "") {
            $priceFormatted = number_format((int)$priceValue, 0, "", " ") . " ₽";
        }

        $arResult["ITEMS"][$key]["PRICE_FORMATTED"] = $priceFormatted;
        $arResult["ITEMS"][$key]["PRICE_DESC"] = htmlspecialcharsbx(is_scalar($priceDesc) ? (string)$priceDesc : "");

        // 4. Экранируем данные для безопасного вывода в HTML.
        $arResult["ITEMS"][$key]["DISPLAY_NAME"] = htmlspecialcharsbx((string)($arItem["NAME"] ?? ""));
        $arResult["ITEMS"][$key]["PREVIEW_TEXT_SAFE"] = htmlspecialcharsbx((string)($arItem["PREVIEW_TEXT"] ?? ""));
    }
}

// 5. Заголовок страницы: берём SEO-заголовок первого элемента или запасной вариант.
$sectionTitle = $arResult["ITEMS"][0]["IPROPERTY_VALUES"]["SECTION_PAGE_TITLE"] ?? "";
$sectionTitle = is_scalar($sectionTitle) ? trim((string)$sectionTitle) : "";
$arResult["PAGE_TITLE"] = htmlspecialcharsbx($sectionTitle !== "" ? $sectionTitle : "Наши услуги");
