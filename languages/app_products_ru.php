<?php

$dictionary = array(
	'APP_PRODUCTS_UNITS' => 'Единицы измерения',
	'APP_PRODUCTS_SHORT_NAME' => 'Краткое название',
	'APP_PRODUCTS_DELETE_IMAGE' => 'Удалить изображение',
	'APP_PRODUCTS_UPLOAD' => 'Загрузить',
	'APP_PRODUCTS_CLOSE_WINDOW' => 'Закрыть окно',
	'APP_PRODUCTS_TITLE_CODE' => 'Название/код',
	'APP_PRODUCTS_PRODUCT' => 'Продукт',
	'APP_PRODUCTS_SKU' => 'SKU/Штрихкод',
	'APP_PRODUCTS_CATEGORY' => 'Категория',
	'APP_PRODUCTS_NA' => 'не задано',
	'APP_PRODUCTS_NEW' => 'новый',
	'APP_PRODUCTS_CONTINUE' => 'Продолжить',
	'APP_PRODUCTS_SAVE' => 'Сохранить',
	'APP_PRODUCTS_IN_STOCK' => 'Есть',
	'APP_PRODUCTS_OUT_OF_STOCK' => 'Нет',
	'APP_PRODUCTS_IN_CART' => 'В списке',
	'APP_PRODUCTS_BUY' => 'Купить',
	'APP_PRODUCTS_BOUGHT' => 'Куплено',
	'APP_PRODUCTS_ADDED_TO_CART' => 'Добавлено в корзину: %s',
	'APP_PRODUCTS_IN_CART_HEADER' => 'В корзине:',
	'APP_PRODUCTS_ACTION_ADDED' => 'добавлено',
	'APP_PRODUCTS_ACTION_REMOVED' => 'удалено',
	'APP_PRODUCTS_ACTION_UPDATED' => 'изменено',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
