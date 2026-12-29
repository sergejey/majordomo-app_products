<?php

$dictionary = array(
	'APP_PRODUCTS_UNITS' => 'Units of measure',
	'APP_PRODUCTS_SHORT_NAME' => 'Short name',
	'APP_PRODUCTS_DELETE_IMAGE' => 'Delete image',
	'APP_PRODUCTS_UPLOAD' => 'Upload',
	'APP_PRODUCTS_CLOSE_WINDOW' => 'Close window',
	'APP_PRODUCTS_TITLE_CODE' => 'Title/Code',
	'APP_PRODUCTS_PRODUCT' => 'Product',
	'APP_PRODUCTS_SKU' => 'SKU/Bar-code',
	'APP_PRODUCTS_CATEGORY' => 'Category',
	'APP_PRODUCTS_NA' => 'n/a',
	'APP_PRODUCTS_NEW' => 'new',
	'APP_PRODUCTS_CONTINUE' => 'Continue',
	'APP_PRODUCTS_SAVE' => 'Save',
	'APP_PRODUCTS_IN_STOCK' => 'In stock',
	'APP_PRODUCTS_OUT_OF_STOCK' => 'Out of stock',
	'APP_PRODUCTS_IN_CART' => 'In cart',
	'APP_PRODUCTS_BUY' => 'Buy',
	'APP_PRODUCTS_BOUGHT' => 'Bought',
	'APP_PRODUCTS_ADDED_TO_CART' => 'Added to cart: %s',
	'APP_PRODUCTS_IN_CART_HEADER' => 'In cart:',
	'APP_PRODUCTS_ACTION_ADDED' => 'added',
	'APP_PRODUCTS_ACTION_REMOVED' => 'removed',
	'APP_PRODUCTS_ACTION_UPDATED' => 'updated',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
