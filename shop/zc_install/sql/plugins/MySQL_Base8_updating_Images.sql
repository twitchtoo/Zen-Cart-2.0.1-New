##### bof Base8_Obsidian install - SQL Updates
### Base8_Obsidian for ZC-2.0.1
### Copyright (C) 2026 Twitchtoo Media
## SQL Update - Replace image defaults for Zen Cart v2.0.1



## DELETE CODE
 DELETE FROM configuration WHERE configuration_key in ('SMALL_IMAGE_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('SMALL_IMAGE_HEIGHT');
 DELETE FROM configuration WHERE configuration_key in ('HEADING_IMAGE_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('HEADING_IMAGE_HEIGHT');
## DELETE CODE


INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Small Image Width', 'SMALL_IMAGE_WIDTH', '250', 'The pixel width of small images Default => 250', '4', '1', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Small Image Height', 'SMALL_IMAGE_HEIGHT', '250', 'The pixel height of small images Default => 250', '4', '2', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Heading Image Width - Admin', 'HEADING_IMAGE_WIDTH', '125', 'The pixel width of heading images in the Admin<br />NOTE: Presently, this adjusts the spacing on the pages in the Admin Pages or could be used to add images to the heading in the Admin Default => 125', '4', '3', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Heading Image Height - Admin', 'HEADING_IMAGE_HEIGHT', '125', 'The pixel height of heading images in the Admin<br />NOTE: Presently, this adjusts the spacing on the pages in the Admin Pages or could be used to add images to the heading in the Admin Default => 125', '4', '4', now());
##



## DELETE CODE
 DELETE FROM configuration WHERE configuration_key in ('SUBCATEGORY_IMAGE_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('SUBCATEGORY_IMAGE_HEIGHT');
 DELETE FROM configuration WHERE configuration_key in ('CONFIG_CALCULATE_IMAGE_SIZE');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_REQUIRED');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_SHOPPING_CART_STATUS');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_SHOPPING_CART_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_SHOPPING_CART_HEIGHT');
## DELETE CODE

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Subcategory Image Width', 'SUBCATEGORY_IMAGE_WIDTH', '250', 'The pixel width of subcategory images Default => 250', '4', '5', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Subcategory Image Height', 'SUBCATEGORY_IMAGE_HEIGHT', '250', 'The pixel height of subcategory images Default => 250', '4', '6', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Calculate Image Size', 'CONFIG_CALCULATE_IMAGE_SIZE', 'true', 'Calculate the size of images?', '4', '7', 'zen_cfg_select_option(array(\'true\', \'false\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Image Required', 'IMAGE_REQUIRED', 'true', 'Enable to display broken images. Good for development.', '4', '8', 'zen_cfg_select_option(array(\'true\', \'false\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Image - Shopping Cart Status', 'IMAGE_SHOPPING_CART_STATUS', '1', 'Show product image in the shopping cart?<br />0= off 1= on', 4, 9, 'zen_cfg_select_option(array(\'0\', \'1\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Shopping Cart Width', 'IMAGE_SHOPPING_CART_WIDTH', '100', 'Default => 100', 4, 10, now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Shopping Cart Height', 'IMAGE_SHOPPING_CART_HEIGHT', '100', 'Default => 100', 4, 11, now());
##



## DELETE CODE
 DELETE FROM configuration WHERE configuration_key in ('CATEGORY_ICON_IMAGE_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('CATEGORY_ICON_IMAGE_HEIGHT');
 DELETE FROM configuration WHERE configuration_key in ('SUBCATEGORY_IMAGE_TOP_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('SUBCATEGORY_IMAGE_TOP_HEIGHT');
## DELETE CODE

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Category Icon Image Width - Product Info Pages', 'CATEGORY_ICON_IMAGE_WIDTH', '200', 'The pixel width of Category Icon heading images for Product Info Pages Default => 200', '4', '13', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Category Icon Image Height - Product Info Pages', 'CATEGORY_ICON_IMAGE_HEIGHT', '200', 'The pixel height of Category Icon heading images for Product Info Pages Default => 200', '4', '14', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Top Subcategory Image Width', 'SUBCATEGORY_IMAGE_TOP_WIDTH', '250', 'The pixel width of Top subcategory images<br />Top subcategory is when the Category contains subcategories Default => 250', '4', '15', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Top Subcategory Image Height', 'SUBCATEGORY_IMAGE_TOP_HEIGHT', '250', 'The pixel height of Top subcategory images<br />Top subcategory is when the Category contains subcategories 250', '4', '16', now());
##



## DELETE CODE
 DELETE FROM configuration WHERE configuration_key in ('MEDIUM_IMAGE_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('MEDIUM_IMAGE_HEIGHT');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_SUFFIX_MEDIUM');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_SUFFIX_LARGE');
 DELETE FROM configuration WHERE configuration_key in ('IMAGES_AUTO_ADDED');
## DELETE CODE

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Product Info - Image Width', 'MEDIUM_IMAGE_WIDTH', '350', 'The pixel width of Product Info images Default => 350', '4', '20', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Product Info - Image Height', 'MEDIUM_IMAGE_HEIGHT', '350', 'The pixel height of Product Info images Default => 350', '4', '21', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Product Info - Image Medium Suffix', 'IMAGE_SUFFIX_MEDIUM', '_MED', 'Product Info Medium Image Suffix<br />Default = _MED', '4', '22', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Product Info - Image Large Suffix', 'IMAGE_SUFFIX_LARGE', '_LRG', 'Product Info Large Image Suffix<br />Default = _LRG', '4', '23', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Product Info - Number of Additional Images per Row', 'IMAGES_AUTO_ADDED', '3', 'Product Info - Enter the number of additional images to display per row<br />Default = 3', '4', '30', now());
##



## DELETE CODE
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_PRODUCT_LISTING_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_PRODUCT_LISTING_HEIGHT');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_PRODUCT_NEW_LISTING_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_PRODUCT_NEW_LISTING_HEIGHT');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_PRODUCT_NEW_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_PRODUCT_NEW_HEIGHT');
## DELETE CODE

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Product Listing Width', 'IMAGE_PRODUCT_LISTING_WIDTH', '250', 'Default => 250', 4, 40, now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Product Listing Height', 'IMAGE_PRODUCT_LISTING_HEIGHT', '250', 'Default => 250', 4, 41, now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Product New Listing Width', 'IMAGE_PRODUCT_NEW_LISTING_WIDTH', '200', 'Default => 200', 4, 42, now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Product New Listing Height', 'IMAGE_PRODUCT_NEW_LISTING_HEIGHT', '200', 'Default => 200', 4, 43, now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - New Products Width', 'IMAGE_PRODUCT_NEW_WIDTH', '200', 'Default => 200', 4, 44, now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - New Products Height', 'IMAGE_PRODUCT_NEW_HEIGHT', '200', 'Default = 200', 4, 45, now());
##



## DELETE CODE
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_FEATURED_PRODUCTS_LISTING_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_FEATURED_PRODUCTS_LISTING_HEIGHT');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_PRODUCT_ALL_LISTING_WIDTH');
 DELETE FROM configuration WHERE configuration_key in ('IMAGE_PRODUCT_ALL_LISTING_HEIGHT');
## DELETE CODE

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Featured Products Width', 'IMAGE_FEATURED_PRODUCTS_LISTING_WIDTH', '200', 'Default => 200', 4, 46, now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Featured Products Height', 'IMAGE_FEATURED_PRODUCTS_LISTING_HEIGHT', '200', 'Default => 200', 4, 47, now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Product All Listing Width', 'IMAGE_PRODUCT_ALL_LISTING_WIDTH', '200', 'Default => 200', 4, 48, now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Image - Product All Listing Height', 'IMAGE_PRODUCT_ALL_LISTING_HEIGHT', '200', 'Default => 200', 4, 49, now());
##



## DELETE CODE
 DELETE FROM configuration WHERE configuration_key in ('PRODUCTS_IMAGE_NO_IMAGE_STATUS');
 DELETE FROM configuration WHERE configuration_key in ('PRODUCTS_IMAGE_NO_IMAGE');
 DELETE FROM configuration WHERE configuration_key in ('PROPORTIONAL_IMAGES_STATUS');
## DELETE CODE

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Product Image - No Image Status', 'PRODUCTS_IMAGE_NO_IMAGE_STATUS', '1', 'Use automatic No Image when none is added to product<br />0= off<br />1= On', '4', '60', 'zen_cfg_select_option(array(\'0\', \'1\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Product Image - No Image picture', 'PRODUCTS_IMAGE_NO_IMAGE', 'no_picture.gif', 'Use automatic No Image when none is added to product<br />Default = no_picture.gif', '4', '61', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Image - Use Proportional Images on Products and Categories', 'PROPORTIONAL_IMAGES_STATUS', '1', 'Use Proportional Images on Products and Categories?<br /><br />NOTE: Do not use 0 height or width settings for Proportion Images<br />0= off 1= on', 4, 75, 'zen_cfg_select_option(array(\'0\', \'1\'), ', now());



##### eof Base8_Obsidian install - SQL Updates
