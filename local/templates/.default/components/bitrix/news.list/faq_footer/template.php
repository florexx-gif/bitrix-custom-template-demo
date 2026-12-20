<?php

/**
 * Шаблон faq_footer для bitrix:news.list
 * Задача: сквозной блок FAQ в футере с привязкой по URL
 * Структура свойства ANSWER: VALUE (HTML) = ответ, DESCRIPTION (строка) = вопрос
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/** @var array $arResult */

if (empty($arResult['FAQ_BLOCKS']))
{
    return;
}
?>
<section class="faq">
    <div class="faq__container">
        <?php foreach ($arResult['FAQ_BLOCKS'] as $block): ?>
            <h2 class="faq__title"><?= $block['TITLE_SAFE'] ?></h2>
            <div class="faq__list">
                <?php foreach ($block['FAQ_ITEMS'] as $item): ?>
                    <div class="faq__item">
                        <button class="faq__question" type="button" aria-expanded="false" aria-controls="<?= $item['ANSWER_ID'] ?>">
                            <span class="faq__question-text"><?= $item['QUESTION_SAFE'] ?></span>
                            <span class="faq__toggle" aria-hidden="true"></span>
                        </button>
                        <div class="faq__answer" id="<?= $item['ANSWER_ID'] ?>" hidden>
                            <div class="faq__answer-inner"><?= $item['ANSWER_HTML'] ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
