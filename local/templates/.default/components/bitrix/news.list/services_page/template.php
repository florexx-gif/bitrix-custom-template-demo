<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

if (empty($arResult["ITEMS"])) {
    return;
}
?>

<div class="services-page">
    <h1 class="services-page__title"><?= $arResult["PAGE_TITLE"] ?></h1>

    <div class="services-page__grid">
        <?php foreach ($arResult["ITEMS"] as $arItem): ?>
            <div class="service-card">
                <?php if (!empty($arItem["ICON_SRC"])): ?>
                    <img class="service-card__icon" src="<?= $arItem["ICON_SRC"] ?>" alt="<?= $arItem["DISPLAY_NAME"] ?>" width="56" height="56" loading="lazy">
                <?php endif; ?>

                <h3 class="service-card__title"><?= $arItem["DISPLAY_NAME"] ?></h3>

                <?php if (!empty($arItem["TAGS_LIST"])): ?>
                    <ul class="service-card__tags">
                        <?php foreach ($arItem["TAGS_LIST"] as $tag): ?>
                            <li class="service-card__tag"><?= htmlspecialcharsbx($tag) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="service-card__text"><?= $arItem["PREVIEW_TEXT_SAFE"] ?></div>

                <?php if (!empty($arItem["PRICE_FORMATTED"])): ?>
                    <div class="service-card__price">
                        <span class="service-card__price-value"><?= $arItem["PRICE_FORMATTED"] ?></span>
                        <?php if (!empty($arItem["PRICE_DESC"])): ?>
                            <span class="service-card__price-desc"><?= $arItem["PRICE_DESC"] ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
