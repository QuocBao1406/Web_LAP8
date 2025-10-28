<?php
require('util/main.php');

require('model/database.php');
require('model/product_db.php');

/*********************************************
 * Select some products
 **********************************************/

// Sample data
$cat_id = 1;

// Get the products
$products = get_products_by_category($cat_id);

// Sample data
$product_name = 'Fender Telecaster';

 // Delete a product
$product = get_product_by_name($product_name);

// Delete the product and display an appropriate messge
if($product) {
    $product_id_delete = $product['productID'];

    $row_count = delete_product($product_id_delete);

    if($row_count > 0) {
        $delete_message = "Row was deleted.";
    } else {
        $delete_message = "No rows were deleted.";
    }
}

/***************************************
 * Insert a product
 ****************************************/

// Sample data
$category_id = 1;
$code = 'tele';
$name = 'Fender Telecaster';
$description = 'NA';
$price = '949.99';

// Insert the data

// Display an appropriate message
if(product_exists($category_id)) {
    $insert_message = "row was exists.";
} else {
    $insert_message = "row was inserted.";
    add_product($category_id, $code, $name, $description, $price, 0);
}

include 'home.php';
?>