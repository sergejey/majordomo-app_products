<?php

$dictionary = array(
	'APP_PRODUCTS_UNITS' => 'Одиниці вимірювання',
	'APP_PRODUCTS_SHORT_NAME' => 'Коротка назва',
	'APP_PRODUCTS_DELETE_IMAGE' => 'Видалити зображення',
	'APP_PRODUCTS_UPLOAD' => 'Завантажити',
	'APP_PRODUCTS_CLOSE_WINDOW' => 'Закрити вікно',
	'APP_PRODUCTS_TITLE_CODE' => 'Назва/код',
	'APP_PRODUCTS_PRODUCT' => 'Продукт',
	'APP_PRODUCTS_SKU' => 'SKU/Штрихкод',
	'APP_PRODUCTS_CATEGORY' => 'Категорія',
	'APP_PRODUCTS_NA' => 'не задано',
	'APP_PRODUCTS_NEW' => 'новий',
	'APP_PRODUCTS_CONTINUE' => 'Продовжити',
	'APP_PRODUCTS_SAVE' => 'Зберегти',
	'APP_PRODUCTS_IN_STOCK' => 'Є',
	'APP_PRODUCTS_OUT_OF_STOCK' => 'Немає',
	'APP_PRODUCTS_IN_CART' => 'У списку',
	'APP_PRODUCTS_BUY' => 'Купити',
	'APP_PRODUCTS_BOUGHT' => 'Куплено',
	'APP_PRODUCTS_ADDED_TO_CART' => 'Додано до кошика: %s',
	'APP_PRODUCTS_IN_CART_HEADER' => 'У кошику:',
	'APP_PRODUCTS_ACTION_ADDED' => 'додано',
	'APP_PRODUCTS_ACTION_REMOVED' => 'видалено',
	'APP_PRODUCTS_ACTION_UPDATED' => 'змінено',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
