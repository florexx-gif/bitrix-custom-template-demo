<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
$themeClass = isset($arParams['TEMPLATE_THEME']) ? ' bx-'.$arParams['TEMPLATE_THEME'] : '';
CUtil::InitJSCore(['fx', 'ui.fonts.opensans']);
$heroButtonLabel = trim((string)($arParams['HERO_BUTTON_TEXT'] ?? 'Оставить заявку'));
$pricingButtonLabel = trim((string)($arParams['PRICING_BUTTON_TEXT'] ?? 'Оставить заявку'));
/* Иконки для меток готовятся в result_modifier.php */
?>
<?php if ($arResult['PROPERTIES']['SHOW_LANDING']['VALUE']=='1'){?>
<div class="container">
	<section class="hub-hero">
		<div class="hub-hero__panel">
			<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb","breadcrumbs",Array(
					"START_FROM" => "0", 
					"PATH" => "", 
					"SITE_ID" => "s1" 
				)
			);?>
			<div class="hub-hero__body">
				<?php if ($arResult['DISPLAY_PROPERTIES']['BADGES']['VALUE'] !== ''){ 
				$heroBadgeIcons = (array)($arResult['HERO_BADGE_ICONS'] ?? []); ?>
						<ul class="hub-hero__badges">
						<?php foreach ($arResult['DISPLAY_PROPERTIES']['BADGES']['VALUE'] as $badgeIndex => $badgeText){ ?>
							<li class="hub-hero__badge">
									<span class="hub-hero__badge-icon" aria-hidden="true"><?= $heroBadgeIcons[$badgeIndex % count($heroBadgeIcons)] ?></span>
									<span class="hub-hero__badge-text"><?= htmlspecialcharsbx($badgeText) ?></span>
							</li>
						<?php } ?>
						</ul>
				<?php } ?>
				<h1 class="hub-hero__title"><?= $arResult['NAME'] ?></h1>
				<?php $leadHtml = $arResult['PROPERTIES']['LEAD_HTML']['~VALUE'] ?? '';
				$leadHtml = is_array($leadHtml) ? (string)($leadHtml['TEXT'] ?? '') : (string)$leadHtml;?>
				<?php if (trim($leadHtml) !== ''){ ?>
					<div class="hub-hero__description"><?= $leadHtml; ?></div>
				<?php } ?>

				<?php if ($heroButtonLabel !== ''){ ?>
					<a class="hub-hero__button hub-button" href="#"><?= htmlspecialcharsbx($heroButtonLabel) ?></a>
				<?php } ?>
			</div>
		</div>
		<?php if ($arResult['HERO_IMAGE'] !== ''){ ?>
			<div class="hub-hero__media">
				<img class="hub-hero__image" src="<?= $arResult['HERO_IMAGE'] ?>" alt="<?= htmlspecialcharsbx($arResult['NAME']) ?>">
			</div>
		<?php } ?>
	</section>
</div>
<?php if(!empty($arResult['PROPERTIES']['SCOPE_ITEMS']['VALUE'])){?>
<section class="hub-scope" id="scope">
	<div class="container">
		<?php if(($arResult['PROPERTIES']['SCOPE_TITLE']['~VALUE'] ?? '') !== ''){?>
			<h2 class="hub-section-title"><?=$arResult['PROPERTIES']['SCOPE_TITLE']['~VALUE']?></h2>
		<?php }?>

		<?php if(!empty($arResult['SCOPE_LEAD_BEFORE'])){?>
			<div class="hub-scope__lead"><?=$arResult['SCOPE_LEAD_BEFORE']?></div>
		<?php }?>

		<?php if(!empty($arResult['PROPERTIES']['SCOPE_ITEMS']['VALUE'])){?>
			<div class="hub-scope__grid">
				<?php foreach($arResult['PROPERTIES']['SCOPE_ITEMS']['VALUE'] as $rowIndex=>$rawValue){?>
					<?php foreach($arResult['PROPERTIES']['SCOPE_ITEMS']['DESCRIPTION'] as $descIndex=>$rawDescription){?>
						<?php if ($rowIndex == $descIndex){
							$scopeText = is_array($rawValue) ? (string)($rawValue['TEXT'] ?? '') : (string)$rawValue;
							$scopeText = trim($scopeText);?>
							<div class="hub-scope__item">
								<?php if(trim((string)$rawDescription) !== ''){?>
									<span class="hub-scope__number"><?=htmlspecialcharsbx($rawDescription)?></span>
								<?php }?>
								<p class="hub-scope__text"><?=$scopeText?></p>
							</div>
						<?php }?>
					<?php }?>
				<?php }?>
			</div>
		<?php }?>

		<?php if(!empty($arResult['SCOPE_LEAD_AFTER'])){?>
			<div class="hub-scope__lead hub-scope__lead--after"><?=$arResult['SCOPE_LEAD_AFTER']?></div>
		<?php }?>
	</div>
</section> 
<?php }?>
<section class="hub-pricing" id="pricing">
	<div class="container">
	<?php if(($arResult['PROPERTIES']['PRICING_TITLE']['~VALUE'] ?? '') !== '' || !empty($arResult['PRICING_LEAD']) || !empty($arResult['PROPERTIES']['PRICING_TABLE_ROWS']['VALUE'])){?>
		<?php if(($arResult['PROPERTIES']['PRICING_TITLE']['~VALUE'] ?? '') !== ''){?>
			<h2 class="hub-section-title"><?=$arResult['PROPERTIES']['PRICING_TITLE']['~VALUE']?></h2>
		<?php }?>

		<?php if(!empty($arResult['PRICING_LEAD'])){?>
			<div class="hub-pricing__lead"><?=$arResult['PRICING_LEAD']?></div>
		<?php }?>

		<?php if(!empty($arResult['PROPERTIES']['PRICING_TABLE_ROWS']['VALUE'])){?>
			<div class="hub-pricing__table">
				<?php if(!empty($arResult['PRICING_HEAD'])){?>
					<div class="hub-pricing__row hub-pricing__row--head">
						<div class="hub-pricing__name"><?=$arResult['PRICING_HEAD']?></div>
					</div>
				<?php }?>
				<?php foreach($arResult['PROPERTIES']['PRICING_TABLE_ROWS']['~VALUE'] as $rowIndex=>$rawValue){?>
					<?php foreach($arResult['PROPERTIES']['PRICING_TABLE_ROWS']['~DESCRIPTION'] as $descIndex=>$rawDescription){?>
						<?php if ($rowIndex == $descIndex){?>
							<?php $pricingName = is_array($rawValue) ? (string)($rawValue['TEXT'] ?? '') : (string)$rawValue;
							$pricingName = trim($pricingName);?>
							<div class="hub-pricing__row">
								<div class="hub-pricing__name"><?=$pricingName?></div>
								<?php if(trim((string)$rawDescription) !== ''){?>
									<div class="hub-pricing__price"><?=$rawDescription?></div>
								<?php }?>
								<?php if($pricingButtonLabel !== ''){?>
									<a class="hub-pricing__button hub-button" href="#"><?= htmlspecialcharsbx($pricingButtonLabel) ?></a>
								<?php }?>
							</div>
						<?php }?>
					<?php }?>
				<?php }?>
			</div>
		<?php }?>
	<?php }?>

	<?php if(!empty($arResult['PROPERTIES']['OPTIONS_ROWS']['~VALUE'])){?>
		<div class="hub-options">
			<?php if(trim((string)($arResult['PROPERTIES']['OPTIONS_HEADING']['~VALUE'] ?? '')) !== ''){?>
				<div class="hub-options__heading"><?=$arResult['PROPERTIES']['OPTIONS_HEADING']['~VALUE']?></div>
			<?php }?>
			<div class="hub-options__list">
				<?php foreach($arResult['PROPERTIES']['OPTIONS_ROWS']['~VALUE'] as $rowIndex=>$rawValue){?>
					<?php foreach(($arResult['PROPERTIES']['OPTIONS_ROWS']['~DESCRIPTION'] ?? []) as $descIndex=>$rawDescription){?>
						<?php if($rowIndex == $descIndex){?>
							<?php $optionName = is_array($rawValue) ? (string)($rawValue['TEXT'] ?? '') : (string)$rawValue;
							$optionName = trim($optionName);?>
							<?php if($optionName !== ''){?>
								<div class="hub-options__row<?php if($rowIndex >= (int)(($arResult['PROPERTIES']['OPTIONS_VISIBLE']['VALUE'] ?? '') ?: 2)){?> hub-options__row--hidden<?php }?>">
									<div class="hub-options__info">
										<div class="hub-options__name"><?=$optionName?></div>
										<?php $optionTagValue = $arResult['PROPERTIES']['OPTIONS_TAGS']['~VALUE'][$rowIndex] ?? '';
										$optionTagValue = is_array($optionTagValue) ? (string)($optionTagValue['TEXT'] ?? '') : (string)$optionTagValue;?>
										<?php if($optionTagValue !== ''){?>
											<div class="hub-options__badges">
												<?php foreach(array_filter(array_map('trim', explode(';', $optionTagValue))) as $optionTag){?>
													<div class="hub-options__badge"><?=$optionTag?></div>
												<?php }?>
											</div>
										<?php }?>
									</div>
									<div class="hub-options__aside">
										<?php if(trim((string)$rawDescription) !== ''){?>
											<div class="hub-options__price"><?=$rawDescription?></div>
										<?php }?>
										<a class="hub-options__button hub-button" href="#"><?= htmlspecialcharsbx($pricingButtonLabel) ?></a>
									</div>
								</div>
							<?php }?>
						<?php }?>
					<?php }?>
				<?php }?>
			</div>
			<?php if(count($arResult['PROPERTIES']['OPTIONS_ROWS']['~VALUE']) > (int)(($arResult['PROPERTIES']['OPTIONS_VISIBLE']['VALUE'] ?? '') ?: 2)){?>
				<a class="hub-options__more" href="#">Показать ещё</a>
			<?php }?>
		</div>
	<?php }?>
	<?php if(!empty($arResult['PROPERTIES']['INFO_TABLES']['~VALUE'])){?>
		<div class="hub-info">
			<?php foreach($arResult['PROPERTIES']['INFO_TABLES']['~VALUE'] as $tableIndex=>$rawValue){?>
				<?php $infoTableHtml = is_array($rawValue) ? (string)($rawValue['TEXT'] ?? '') : (string)$rawValue;
				$infoTableHeaderValue = $arResult['PROPERTIES']['INFO_TABLE_TITLES']['~VALUE'][$tableIndex] ?? '';
				$infoTableHeaderValue = is_array($infoTableHeaderValue) ? (string)($infoTableHeaderValue['TEXT'] ?? '') : (string)$infoTableHeaderValue;
				$infoTableHeader = trim($infoTableHeaderValue);?>
				<?php if(trim($infoTableHtml) !== ''){?>
					<div class="hub-info__item">
						<div class="hub-info__scroll">
							<?php if($infoTableHeader !== ''){?>
								<div class="hub-info__title"><?=$infoTableHeader?></div>
							<?php }?>
							<?=$infoTableHtml?>
						</div>
						<a class="hub-info__more hub-info__more--hidden" href="#">Показать ещё</a>
					</div>
				<?php }?>
			<?php }?>
		</div>
	<?php }?>
	<?php if(!empty($arResult['PROPERTIES']['PACKAGES_ROWS']['~VALUE'])){?>
		<div class="hub-packages">
			<?php if(trim((string)($arResult['PROPERTIES']['PACKAGES_TITLE']['~VALUE'] ?? '')) !== ''){?>
				<h2 class="hub-section-title"><?=$arResult['PROPERTIES']['PACKAGES_TITLE']['~VALUE']?></h2>
			<?php }?>
			<div class="hub-packages__list">
				<?php foreach($arResult['PROPERTIES']['PACKAGES_ROWS']['~VALUE'] as $rowIndex=>$rawValue){?>
					<?php foreach(($arResult['PROPERTIES']['PACKAGES_ROWS']['~DESCRIPTION'] ?? []) as $descIndex=>$rawDescription){?>
						<?php if($rowIndex == $descIndex){?>
							<?php $packageName = is_array($rawValue) ? (string)($rawValue['TEXT'] ?? '') : (string)$rawValue;
							$packageName = trim($packageName);?>
							<?php if($packageName !== ''){?>
								<div class="hub-packages__row">
									<div class="hub-packages__name"><?=$packageName?></div>
									<?php if(trim((string)$rawDescription) !== ''){?>
										<div class="hub-packages__price"><?=$rawDescription?></div>
									<?php }?>
									<a class="hub-packages__button hub-button" href="#">Выбрать пакет</a>
								</div>
							<?php }?>
						<?php }?>
					<?php }?>
				<?php }?>
			</div>
		</div>
	<?php }?>
	</div>
</section>
<?php if(!empty($arResult['PROPERTIES']['TERMS_COLUMNS']['~VALUE'])){?>
<section class="hub-terms-section">
	<div class="container">
		<div class="hub-terms">
			<?php if(trim((string)($arResult['PROPERTIES']['TERMS_TITLE']['~VALUE'] ?? '')) !== ''){?>
				<h2 class="hub-section-title"><?=$arResult['PROPERTIES']['TERMS_TITLE']['~VALUE']?></h2>
			<?php }?>
			<div class="hub-terms__grid">
				<?php foreach($arResult['PROPERTIES']['TERMS_COLUMNS']['~VALUE'] as $rowIndex=>$rawValue){?>
					<?php foreach(($arResult['PROPERTIES']['TERMS_COLUMNS']['~DESCRIPTION'] ?? []) as $descIndex=>$rawDescription){?>
						<?php if($rowIndex == $descIndex){?>
							<?php $termName = is_array($rawValue) ? (string)($rawValue['TEXT'] ?? '') : (string)$rawValue;
							$termName = trim($termName);
							$termLines = array_values(array_filter(array_map('trim', explode(';', (string)$rawDescription)), 'strlen'));?>
							<?php if($termName !== ''){?>
								<div class="hub-terms__col">
									<div class="hub-terms__name"><?=$termName?></div>
									<?php if($termLines){?>
										<div class="hub-terms__rows">
											<?php foreach($termLines as $termLine){?>
												<?php $termPair = explode('–', $termLine, 2);
												$termLabel = trim($termPair[0]);
												$termAmount = trim($termPair[1] ?? '');?>
												<div class="hub-terms__row">
													<div class="hub-terms__label"><?=$termLabel?></div>
													<?php if($termAmount !== ''){?>
														<div class="hub-terms__dots"></div>
														<div class="hub-terms__value"><?=$termAmount?></div>
													<?php }?>
												</div>
											<?php }?>
										</div>
									<?php }?>
								</div>
							<?php }?>
						<?php }?>
					<?php }?>
				<?php }?>
			</div>
		</div>
	</div>
</section>		
<?php }?>
<?php if(trim((string)$arResult['DETAIL_TEXT']) !== ''){?>
<section class="hub-overview-section">
	<div class="container">
		<div class="hub-overview">
			<?=$arResult['DETAIL_TEXT']?>
		</div>
	</div>
</section>	
<?php }?>
<?php if(trim((string)($arResult['PROPERTIES']['CALLOUT_TITLE']['~VALUE'] ?? '')) !== ''){?>
<section class="hub-callout-section">
	<div class="container">
	<?php if(trim((string)($arResult['PROPERTIES']['CALLOUT_TITLE']['~VALUE'] ?? '')) !== ''){?>
		<div class="hub-callout">
			<div class="hub-callout__title"><?=$arResult['PROPERTIES']['CALLOUT_TITLE']['~VALUE']?></div>
			<?php $calloutLeft = $arResult['PROPERTIES']['CALLOUT_LEFT']['~VALUE'] ?? '';
			$calloutLeft = is_array($calloutLeft) ? (string)($calloutLeft['TEXT'] ?? '') : (string)$calloutLeft;
			if (is_array($arResult['PROPERTIES']['CALLOUT_LEFT']['~VALUE']) && ($arResult['PROPERTIES']['CALLOUT_LEFT']['~VALUE']['TYPE'] ?? '') === 'TEXT') {
				$calloutLeft = nl2br(htmlspecialcharsbx($calloutLeft));
			}
			$calloutLeft = trim($calloutLeft);

			$calloutRight = $arResult['PROPERTIES']['CALLOUT_RIGHT']['~VALUE'] ?? '';
			$calloutRight = is_array($calloutRight) ? (string)($calloutRight['TEXT'] ?? '') : (string)$calloutRight;
			if (is_array($arResult['PROPERTIES']['CALLOUT_RIGHT']['~VALUE']) && ($arResult['PROPERTIES']['CALLOUT_RIGHT']['~VALUE']['TYPE'] ?? '') === 'TEXT') {
				$calloutRight = nl2br(htmlspecialcharsbx($calloutRight));
			}
			$calloutRight = trim($calloutRight);?>
			<?php if($calloutLeft !== '' || $calloutRight !== ''){?>
				<div class="hub-callout__card<?php if($calloutRight === ''){?> hub-callout__card--single<?php }?>">
					<?php if($calloutLeft !== ''){?>
						<div class="hub-callout__col"><?=$calloutLeft?></div>
					<?php }?>
					<?php if($calloutRight !== ''){?>
						<div class="hub-callout__col"><?=$calloutRight?></div>
					<?php }?>
				</div>
			<?php }?>
			<?php if(trim((string)($arResult['PROPERTIES']['CALLOUT_TEXT']['~VALUE'] ?? '')) !== ''){?>
				<div class="hub-callout__text"><?=$arResult['PROPERTIES']['CALLOUT_TEXT']['~VALUE']?></div>
			<?php }?>
		</div>
	<?php }?>
	</div>	
</section>
<?php }?>
<section class="hub-benefits" id="benefits">
	<div class="container">
		<?php if(trim((string)($arResult['PROPERTIES']['BENEFITS_TITLE']['~VALUE'] ?? '')) !== ''){?>
			<div class="hub-benefits__top">
				<h2 class="hub-section-title"><?=$arResult['PROPERTIES']['BENEFITS_TITLE']['~VALUE']?></h2>
			</div>
		<?php }?>
		<div class="hub-benefits__grid">
			<?php foreach($arResult['PROPERTIES']['BENEFITS_ITEMS']['~VALUE'] as $rowIndex=>$rawValue){?>
				<?php foreach(($arResult['PROPERTIES']['BENEFITS_ITEMS']['~DESCRIPTION'] ?? []) as $descIndex=>$rawDescription){?>
					<?php if($rowIndex == $descIndex){?>
						<?php $benefitTitle = trim((string)$rawDescription);
						$benefitText = is_array($rawValue) ? (string)($rawValue['TEXT'] ?? '') : (string)$rawValue;
						$benefitText = trim($benefitText);
						$benefitIconId = $arResult['PROPERTIES']['BENEFITS_ICONS']['~VALUE'][$rowIndex] ?? '';
						$benefitIconSrc = $benefitIconId ? CFile::GetPath($benefitIconId) : '';?>
						<?php if($benefitTitle !== '' || $benefitText !== ''){?>
							<div class="hub-benefits__item">
								<?php if($benefitIconSrc !== ''){?>
									<div class="hub-benefits__icon">
										<img src="<?=htmlspecialcharsbx($benefitIconSrc)?>" alt="">
									</div>
								<?php }?>
								<div class="hub-benefits__text">
									<?php if($benefitTitle !== ''){?>
										<h3 class="hub-benefits__title"><?=$benefitTitle?></h3>
									<?php }?>
									<?php if($benefitText !== ''){?>
										<p class="hub-benefits__desc"><?=$benefitText?></p>
									<?php }?>
								</div>
							</div>
						<?php }?>
					<?php }?>
				<?php }?>
			<?php }?>
		</div>
	</div>
</section>
<?php }?>
