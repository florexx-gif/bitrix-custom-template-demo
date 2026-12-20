<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * FAQ-аккордеон в футере для bitrix:news.list.
 * Собирает блоки «вопрос — ответ» из свойств элемента инфоблока.
 *
 * @var array $arParams
 * @var array $arResult
 */

$arResult['FAQ_BLOCKS'] = [];

if (!empty($arResult['ITEMS']) && is_array($arResult['ITEMS']))
{
    foreach ($arResult['ITEMS'] as $arItem)
    {
        if (!is_array($arItem))
        {
            continue;
        }

        /* Заголовок блока: свойство NAME (строка), fallback — имя элемента. */
        $titleRaw = '';
        if (isset($arItem['PROPERTIES']['NAME']['~VALUE']))
        {
            $nameValue = $arItem['PROPERTIES']['NAME']['~VALUE'];
            if (is_array($nameValue))
            {
                $titleRaw = isset($nameValue['TEXT']) ? (string)$nameValue['TEXT'] : '';
            }
            else
            {
                $titleRaw = (string)$nameValue;
            }
        }
        $titleRaw = trim($titleRaw);
        if ($titleRaw === '')
        {
            $titleRaw = trim((string)($arItem['NAME'] ?? ''));
        }

        /* Свойство ANSWER (множественное): ~VALUE[$i] — ответ, DESCRIPTION[$i] — вопрос. */
        $answers = [];
        if (isset($arItem['PROPERTIES']['ANSWER']['~VALUE']) && is_array($arItem['PROPERTIES']['ANSWER']['~VALUE']))
        {
            $answers = $arItem['PROPERTIES']['ANSWER']['~VALUE'];
        }
        $questions = [];
        if (isset($arItem['PROPERTIES']['ANSWER']['DESCRIPTION']) && is_array($arItem['PROPERTIES']['ANSWER']['DESCRIPTION']))
        {
            $questions = $arItem['PROPERTIES']['ANSWER']['DESCRIPTION'];
        }

        $faqItems = [];
        foreach ($answers as $i => $answerValue)
        {
            /* Ответ: массив ['TEXT' => ..., 'TYPE' => ...] либо обычная строка. */
            if (is_array($answerValue))
            {
                $answerHtml = isset($answerValue['TEXT']) ? (string)$answerValue['TEXT'] : '';
            }
            else
            {
                $answerHtml = (string)$answerValue;
            }
            $answerHtml = trim($answerHtml);

            /* Пустые ответы пропускаем. */
            if ($answerHtml === '')
            {
                continue;
            }

            $faqItems[] = [
                'QUESTION_SAFE' => htmlspecialcharsbx((string)($questions[$i] ?? '')),
                'ANSWER_HTML' => $answerHtml,
                'ANSWER_ID' => 'faq-' . (int)($arItem['ID'] ?? 0) . '-' . (int)$i,
            ];
        }

        /* Блок без живых ответов не выводим. */
        if (empty($faqItems))
        {
            continue;
        }

        $arResult['FAQ_BLOCKS'][] = [
            'TITLE_SAFE' => htmlspecialcharsbx($titleRaw),
            'FAQ_ITEMS' => $faqItems,
        ];
    }
}
