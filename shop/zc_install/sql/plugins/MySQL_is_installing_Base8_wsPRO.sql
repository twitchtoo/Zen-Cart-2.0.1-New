##### bof Twitch wsPRO install - SQL Updates
### Twitch Wholesale PRO (wsPRO)
### Copyright (C) 2022 Twitchtoo Media

## All SQL Updates - Twitch Wholesale PRO (wsPRO)
ALTER TABLE customers ADD tnt_ws VARCHAR(4) NOT NULL DEFAULT '1' AFTER customers_id;
## not installed yet ALTER TABLE orders ADD tnt_ws VARCHAR(4) NOT NULL DEFAULT '1' AFTER customers_id;
##### Raven this line has been added to mysql_zencart.sql to prevent errors during install

## DELETE CODE
# ALTER TABLE customers DROP tnt_ws;
# ALTER TABLE orders DROP tnt_ws;
## DELETE CODE


### Twitch DASHBOARD
## SQL Update - Install New Menu Option
# Insert default data into admin_menus table
INSERT INTO admin_menus (menu_key, language_key, sort_order)
VALUES ('codeshop', 'BOX_HEADING_TWITCH_MODULE_MENU', 12);
# Note: This will auto install once all of the files are uploaded
#

## DELETE CODE
# DELETE FROM admin_menus WHERE menu_key in ('codeshop');
## DELETE CODE


### Admin Pages are auto installed using YOUR_ADMIN/includes/functions/extra_functions/init_c_twitch_base7.php


### Twitch wsPRO Manager - Admin Configuration Menu
## SQL Update - Install New Configuration Group
# ID, title, desc, sort, visible
INSERT INTO configuration_group VALUES (41, 'wsPRO Manager', 'wsPRO Manager', 41, '1');
INSERT INTO configuration_group VALUES (42, 'wsPRO Admin Edit Products', 'wsPRO Admin Edit Products', 42, '1');
INSERT INTO configuration_group VALUES (43, 'wsPRO Price Settings', 'wsPRO Price Settings', 43, '1');
INSERT INTO configuration_group VALUES (44, 'wsPRO Bridge Matrix', 'wsPRO Bridge Matrix', 44, '1');
#


## DELETE CODE
# DELETE FROM configuration_group WHERE configuration_group_title in ('wsPRO Manager');
# DELETE FROM configuration_group WHERE configuration_group_title in ('wsPRO Admin Edit Products');
# DELETE FROM configuration_group WHERE configuration_group_title in ('wsPRO Price Settings');
# DELETE FROM configuration_group WHERE configuration_group_title in ('wsPRO Bridge Matrix');
## DELETE CODE


# Add configuration settings to wsPRO
# Master Switch
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Twitch Wholesale PRO Master Switch', 'WS_PRO_MASTER_SWI', 'ON', 'ON - All Twitch wsPRO features enabled<br/><br/> OFF - Disable all features (return to stock code) SQL Data is not changed<br/><b>WARNING: All TNT Groups, Categories and Products will become unrestricted and available to the public.</b><br/><br/> Default => ON', '41', '1', 'zen_cfg_select_option(array(\'ON\', \'OFF\'), ', now());
#

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('WS PRO <b>Admin Tools</b>', 'WS_PRO_ADMIN_TOOLS', 'Hide', 'Show or Hide - Developer Tools on Admin Site <br/> Note: This switch runs independently of the wsPRO Master Switch <br/> Default => Hide', '41', '2', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('WS PRO <b>Admin Tools</b> Live Site', 'WS_PRO_ADMIN_TOOLS_LIVE', 'Hide', 'Show or Hide - Developer Tools on Live Site <b>ONLY</b> visible to current <em>Admin Tools View IP-Address</em> <br/> Note: This switch runs independently of the wsPRO Master Switch <br/> Default => Hide', '41', '3', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

#
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, last_modified, date_added, use_function, set_function) VALUES ('Admin Tools View IP-Address', 'ADMIN_IP_FOR_TOOLS', 'your IP (ADMIN)', 'This IP Address is able to view admin tools on the live site', '41', '4', '2003-03-21 13:43:22', '2003-03-21 21:20:07', NULL, NULL);
#


INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('WS PRO Use Default TNT Wholesale/Retail Group and Category Group Core Logic', 'WS_PRO_USE_DEFAULT_CORE_LOGIC', 'ON', 'Use default wsPRO Core Logic with TNT Groups and Category Groups <br/> Note: If you are not me do not change this setting.<br/> Default => ON', '41', '5', 'zen_cfg_select_option(array(\'ON\', \'OFF\'), ', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('<b>General wsPRO</b> Results Per Page Setting', 'WS_PRO_GENERAL_MAX_DISPLAY_SEARCH_RESULTS', '50', 'Number of products to list on an Admin wsPRO search result pages <br/> Default => 50', '41', '900', now());


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_MASTER_SWI');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_ADMIN_TOOLS');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_ADMIN_TOOLS_LIVE');
# DELETE FROM configuration WHERE configuration_key in ('ADMIN_IP_FOR_TOOLS');

# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_USE_DEFAULT_CORE_LOGIC');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_GENERAL_MAX_DISPLAY_SEARCH_RESULTS');

## DELETE CODE



## Twitch Base Cost
#
## SQL Update - Add the base_cost field to the products table and use attribute_base_cost in lieu of options_values_price
ALTER TABLE products ADD product_base_cost DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER products_image;
ALTER TABLE products_attributes ADD attribute_base_cost DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER options_values_id;
ALTER TABLE orders_products ADD product_base_cost DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER products_name;
ALTER TABLE orders_products_attributes ADD attribute_base_cost DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER products_options_values;
#

## DELETE CODE
# ALTER TABLE products DROP product_base_cost;
# ALTER TABLE products_attributes DROP attribute_base_cost;
# ALTER TABLE orders_products DROP product_base_cost;
# ALTER TABLE orders_products_attributes DROP attribute_base_cost;
## DELETE CODE


## Twitch Base Cost - Master Switch
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Twitch - Show <b>Base Cost</b>', 'WS_PRO_BASE_COST', 'Show', 'Show product_base_cost in Admin <br/> Default => Show', '41', '400', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show <b>Attribute</b> Base Cost', 'WS_PRO_BASE_COST_ATTRIB', 'Show', 'Show attribute_base_cost input field <br/> Default => Show', '41', '401', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#

##
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show Base Price on Admin Category Product Listing', 'SHOW_BASE_COST_ADMIN_CATPRODLIST', 'Show', 'Show Base Cost (product_base_cost) <br/> Default => Show', '41', '410', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#

## Twitch Previous Inventory
## Twitch Inventory Delay Previous Qty Record Overwrite
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('<b>Previous Inventory</b> - Delay Previous Qty Record Overwrite', 'INV_MAX_HOLD_TIME', 'now', 'Write previous inventory value now() or delay for 6/12/24 hours before overwriting it with new value. Quantity changes are allowed but not recorded to inv_prev_qty during the delay time selected.<br/><br/> Default => now', '42', '13', 'zen_cfg_select_option(array(\'now\',\'6 hours\',\'12 hours\',\'24 hours\'), ', now());

## Twitch Previous Inventory - Admin Edit Product
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show <b>Previous Quantity</b>', 'TWI_PREV_INV_ADMIN_EDITPRODUCT', 'Show', 'Show previous quantity. To set delay navigate to wsPRO - Admin Edit Products - Delay Previous Qty Record Overwrite <br/> Default => Show', '42', '15', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#

### Twitch Previous Inventory
 ALTER TABLE products ADD inv_prev_qty FLOAT NOT NULL DEFAULT '0' AFTER products_quantity;

## DELETE CODE
# ALTER TABLE products DROP inv_prev_qty;
## DELETE CODE

## Use this code to update all product quantities during install.
UPDATE products SET inv_prev_qty = products_quantity;
#

## Twitch Base Cost - Admin Edit Product
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show <b>Base Cost</b>', 'SHOW_BASE_COST_ADMIN_EDITPRODUCT', 'Show', 'Show product_base_cost input field <br/> Default => Show', '42', '20', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#



## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('TWI_PREV_INV_ADMIN_EDITPRODUCT');
# DELETE FROM configuration WHERE configuration_key in ('INV_MAX_HOLD_TIME');

# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_BASE_COST');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_BASE_COST_ATTRIB');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_BASE_COST_ADMIN_CATPRODLIST');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_BASE_COST_ADMIN_EDITPRODUCT');
## DELETE CODE





## Twitch Pricing Tiers - Master Control
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('WS PRO <b>Product or Customer Tier Prices</b> - Master Control - Live Site', 'WS_PRO_TIERED_MASTER', 'Stock', '
How would you like to use Product Level Tier Prices product_p_tier and product_a_tier on the live site? <br/>
<br/>
<b>Stock</b><br/>All Customers use Zen Cart Product Price (Net) - all pricing groups use p.products_price by default [hard coded] <br/>
<br/><br/>
<b>Split_3_Scions</b> - only three price sets, many customer groups <br/>
All members of Bridge Scion Group:<br/>
<em>the_retail_group</em> (Meant for ID: 1-29) <br/>&nbsp;&nbsp; Use product_p_tier1 price - Only <br/>
<em>the_wholesale_group</em> (Meant for ID: 30-49) <br/>&nbsp;&nbsp; Use product_p_tier6 price - Only <br/>
<br/>
<em>All other members</em> including Guest Customer <br/>&nbsp;&nbsp; Use Product Price (Net) - Only <br/>
<br/>
<em>BOTH</em> uses guest_retail as pricing group default (None) or Bridge Manager category group assignments (ON/OFF as secondary master switches)<br/>
<br/>
Redoc Note: This overrides WS_PRO_TIER_PRICING_BASE to force hard coded tier_pricing_level for Bridge Scion Groups.  See hard code to add Custom Bridge Scion Groups.<br/>
<br/><br/>
<b>Tiered</b> - matched price sets with customer TNT groups <br/>
Guest Customer uses Product Price (Net) - Only <br/>
All CatGroups are paired inline with Tiers in WS/RT Group Manager <br/>
<br/>
Redoc Notes:<br/>
1. Price displayed follows switch position of - WS_PRO_TIER_PRICING_BASE<br/>
2. You MUST use Bridge Manger to select BOTH default price</b> (or None = guest_retail price)<br/>
<br/>
Code Trace - WS_PRO_TIERED_MASTER
<br/>
<br/> Default => Stock', '41', '34', 'zen_cfg_select_option(array(\'Stock\', \'Split_3_Scions\', \'Tiered\'), ', now());
#

## Twitch Pricing Tiers - price based on product_ws_rt_switch or tnt_ws account
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Tier Pricing Base - <b>Product</b> or <b>Customer TNT Group</b>?', 'WS_PRO_TIER_PRICING_BASE', 'Product', 'Prices based on: <br/> <b>Product - product_ws_rt_switch</b> <br/> or <br/> <b>Customer TNT_Group - tnt_ws</b> <br/><br/> Redoc Note: This is a BM Manager TNT_Group override and is NOT followed by WS_PRO_TIERED_MASTER when in the Split_3_Scions position<br/><br/>Code Trace - WS_PRO_TIER_PRICING_BASE<br/><br/>Default => Product', '41', '35', 'zen_cfg_select_option(array(\'Product\', \'TNT_Group\'), ', now());
#

## Twitch Pricing Tiers show on Category Product Listing
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show Product Tier Prices on Category Product Listing', 'WS_PRO_SHOW_ADMIN_CPL_TIER_PRICING', 'Show', 'Show - Product level tier prices <br/> Hide - Tier prices from Category Product Listing display (stock display) <br/> Default => Show', '41', '36', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show <b>Attribute</b> Tier Prices in Attribute Controller', 'WS_PRO_SHOW_ADMIN_ATTCONTROL_TIER_PRICING', 'Show', 'Show - Attribute tier prices in all display locations <br/> Hide - Tier prices from Attribute Controller display (stock display) <br/> Default => Show', '41', '37', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show <b>BOTH Categories</b> on Live Site', 'WS_PRO_SHOW_LIVE_BOTH_CAT', 'Hide', '
This switch will allow top level access to BOTH category display on the live site - it does not affect product display - BOTH categories/products remain available publicly. <br/><br/> Price for guests is forced to follow Trunk Bridge Matrix rules, followed by BOTH Bridge Matrix TNT Group rule <br/><br/> ON/OFF use of BOTH (both_ws_rt) is controlled by BM ID 4 - Category Group BOTH (ON) or None (OFF) as secondary master switch. <br/><br/> Default => Hide', '41', '38', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_TIERED_MASTER');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_TIER_PRICING_BASE');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_SHOW_ADMIN_CPL_TIER_PRICING');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_SHOW_ADMIN_ATTCONTROL_TIER_PRICING');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_SHOW_LIVE_BOTH_CAT');
## DELETE CODE



## Twitch Pricing Tiers - Admin switches
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 1 (RT 1)', 'WS_PRO_P_TIER1', 'Tier1', 'Show product_p_tier1 input field <br/> Default => Tier1', '42', '22', 'zen_cfg_select_option(array(\'Tier1\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 2', 'WS_PRO_P_TIER2', 'Hide', 'Show product_p_tier2 input field <br/> Default => Hide', '42', '23', 'zen_cfg_select_option(array(\'Tier2\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 3', 'WS_PRO_P_TIER3', 'Hide', 'Show product_p_tier3 input field <br/> Default => Hide', '42', '24', 'zen_cfg_select_option(array(\'Tier3\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 4', 'WS_PRO_P_TIER4', 'Hide', 'Show product_p_tier4 input field <br/> Default => Hide', '42', '25', 'zen_cfg_select_option(array(\'Tier4\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 5', 'WS_PRO_P_TIER5', 'Hide', 'Show product_p_tier5 input field <br/> Default => Hide', '42', '26', 'zen_cfg_select_option(array(\'Tier5\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 6 (WS 1)', 'WS_PRO_P_TIER6', 'Tier6', 'Show product_p_tier6 input field <br/> Default => Tier6', '42', '27', 'zen_cfg_select_option(array(\'Tier6\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 7', 'WS_PRO_P_TIER7', 'Hide', 'Show product_p_tier7 input field <br/> Default => Hide', '42', '28', 'zen_cfg_select_option(array(\'Tier7\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 8', 'WS_PRO_P_TIER8', 'Hide', 'Show product_p_tier8 input field <br/> Default => Hide', '42', '29', 'zen_cfg_select_option(array(\'Tier8\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 9', 'WS_PRO_P_TIER9', 'Hide', 'Show product_p_tier9 input field <br/> Default => Hide', '42', '30', 'zen_cfg_select_option(array(\'Tier9\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show Pricing Tier - 10', 'WS_PRO_P_TIER10', 'Hide', 'Show product_p_tier10 input field <br/> Default => Hide', '42', '31', 'zen_cfg_select_option(array(\'Tier10\', \'Hide\'), ', now());
#


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER1');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER2');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER3');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER4');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER5');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER6');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER7');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER8');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER9');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_P_TIER10');
## DELETE CODE
#





## Twitch Attribute Pricing Tiers
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit <b>Attribute</b> - Show Pricing Tier - 1 (RT 1)', 'WS_PRO_A_TIER1', 'aTier1', 'Show product_a_tier1 input field <br/> Default => aTier1', '42', '40', 'zen_cfg_select_option(array(\'aTier1\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 2', 'WS_PRO_A_TIER2', 'Hide', 'Show product_a_tier2 input field <br/> Default => Hide', '42', '41', 'zen_cfg_select_option(array(\'aTier2\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 3', 'WS_PRO_A_TIER3', 'Hide', 'Show product_a_tier3 input field <br/> Default => Hide', '42', '42', 'zen_cfg_select_option(array(\'aTier3\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 4', 'WS_PRO_A_TIER4', 'Hide', 'Show product_a_tier4 input field <br/> Default => Hide', '42', '43', 'zen_cfg_select_option(array(\'aTier4\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 5', 'WS_PRO_A_TIER5', 'Hide', 'Show product_a_tier5 input field <br/> Default => Hide', '42', '44', 'zen_cfg_select_option(array(\'aTier5\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 6 (WS 1)', 'WS_PRO_A_TIER6', 'aTier6', 'Show product_a_tier6 input field <br/> Default => aTier6', '42', '45', 'zen_cfg_select_option(array(\'aTier6\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 7', 'WS_PRO_A_TIER7', 'Hide', 'Show product_a_tier7 input field <br/> Default => Hide', '42', '46', 'zen_cfg_select_option(array(\'aTier7\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 8', 'WS_PRO_A_TIER8', 'Hide', 'Show product_a_tier8 input field <br/> Default => Hide', '42', '47', 'zen_cfg_select_option(array(\'aTier8\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 9', 'WS_PRO_A_TIER9', 'Hide', 'Show product_a_tier9 input field <br/> Default => Hide', '42', '48', 'zen_cfg_select_option(array(\'aTier9\', \'Hide\'), ', now());
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Attribute - Show Pricing Tier - 10', 'WS_PRO_A_TIER10', 'Hide', 'Show product_a_tier10 input field <br/> Default => Hide', '42', '49', 'zen_cfg_select_option(array(\'aTier10\', \'Hide\'), ', now());
#

## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER1');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER2');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER3');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER4');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER5');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER6');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER7');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER8');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER9');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_A_TIER10');
## DELETE CODE

## Twitch Pricing Tiers
# tracer: product_tier

## Twitch Attribute Pricing Tiers
# tracer: product_a_tier

## Product Tiers
 ALTER TABLE products ADD product_p_tier1 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER products_price;
 ALTER TABLE products ADD product_p_tier2 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier1;
 ALTER TABLE products ADD product_p_tier3 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier2;
 ALTER TABLE products ADD product_p_tier4 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier3;
 ALTER TABLE products ADD product_p_tier5 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier4;
 ALTER TABLE products ADD product_p_tier6 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier5;
 ALTER TABLE products ADD product_p_tier7 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier6;
 ALTER TABLE products ADD product_p_tier8 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier7;
 ALTER TABLE products ADD product_p_tier9 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier8;
 ALTER TABLE products ADD product_p_tier10 DECIMAL(15,4) NOT NULL DEFAULT '0.0000'AFTER product_p_tier9;

## Attribute Tiers
 ALTER TABLE products_attributes ADD product_a_tier1 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER options_values_price;
 ALTER TABLE products_attributes ADD product_a_tier2 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier1;
 ALTER TABLE products_attributes ADD product_a_tier3 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier2;
 ALTER TABLE products_attributes ADD product_a_tier4 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier3;
 ALTER TABLE products_attributes ADD product_a_tier5 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier4;
 ALTER TABLE products_attributes ADD product_a_tier6 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier5;
 ALTER TABLE products_attributes ADD product_a_tier7 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier6;
 ALTER TABLE products_attributes ADD product_a_tier8 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier7;
 ALTER TABLE products_attributes ADD product_a_tier9 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier8;
 ALTER TABLE products_attributes ADD product_a_tier10 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier9;


## Orders Products (Redoc - order record should be recording only time of sale static data - Advanced Developer Use ONLY)
# ALTER TABLE orders_products ADD product_p_tier1 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER products_price;
# ALTER TABLE orders_products ADD product_p_tier2 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier1;
# ALTER TABLE orders_products ADD product_p_tier3 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier2;
# ALTER TABLE orders_products ADD product_p_tier4 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier3;
# ALTER TABLE orders_products ADD product_p_tier5 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier4;
# ALTER TABLE orders_products ADD product_p_tier6 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier5;
# ALTER TABLE orders_products ADD product_p_tier7 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier6;
# ALTER TABLE orders_products ADD product_p_tier8 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier7;
# ALTER TABLE orders_products ADD product_p_tier9 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier8;
# ALTER TABLE orders_products ADD product_p_tier10 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_p_tier9;

## Orders Products Attributes (Redoc - order record should be recording only time of sale static data - Advanced Developer Use ONLY)
# ALTER TABLE orders_products_attributes ADD product_a_tier1 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER options_values_price;
# ALTER TABLE orders_products_attributes ADD product_a_tier2 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier1;
# ALTER TABLE orders_products_attributes ADD product_a_tier3 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier2;
# ALTER TABLE orders_products_attributes ADD product_a_tier4 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier3;
# ALTER TABLE orders_products_attributes ADD product_a_tier5 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier4;
# ALTER TABLE orders_products_attributes ADD product_a_tier6 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier5;
# ALTER TABLE orders_products_attributes ADD product_a_tier7 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier6;
# ALTER TABLE orders_products_attributes ADD product_a_tier8 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier7;
# ALTER TABLE orders_products_attributes ADD product_a_tier9 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier8;
# ALTER TABLE orders_products_attributes ADD product_a_tier10 DECIMAL(15,4) NOT NULL DEFAULT '0.0000' AFTER product_a_tier9;



## DELETE CODE
# ALTER TABLE products DROP product_p_tier1;
# ALTER TABLE products DROP product_p_tier2;
# ALTER TABLE products DROP product_p_tier3;
# ALTER TABLE products DROP product_p_tier4;
# ALTER TABLE products DROP product_p_tier5;
# ALTER TABLE products DROP product_p_tier6;
# ALTER TABLE products DROP product_p_tier7;
# ALTER TABLE products DROP product_p_tier8;
# ALTER TABLE products DROP product_p_tier9;
# ALTER TABLE products DROP product_p_tier10;
# ALTER TABLE products_attributes DROP product_a_tier1;
# ALTER TABLE products_attributes DROP product_a_tier2;
# ALTER TABLE products_attributes DROP product_a_tier3;
# ALTER TABLE products_attributes DROP product_a_tier4;
# ALTER TABLE products_attributes DROP product_a_tier5;
# ALTER TABLE products_attributes DROP product_a_tier6;
# ALTER TABLE products_attributes DROP product_a_tier7;
# ALTER TABLE products_attributes DROP product_a_tier8;
# ALTER TABLE products_attributes DROP product_a_tier9;
# ALTER TABLE products_attributes DROP product_a_tier10;

# ALTER TABLE orders_products DROP product_p_tier1;
# ALTER TABLE orders_products DROP product_p_tier2;
# ALTER TABLE orders_products DROP product_p_tier3;
# ALTER TABLE orders_products DROP product_p_tier4;
# ALTER TABLE orders_products DROP product_p_tier5;
# ALTER TABLE orders_products DROP product_p_tier6;
# ALTER TABLE orders_products DROP product_p_tier7;
# ALTER TABLE orders_products DROP product_p_tier8;
# ALTER TABLE orders_products DROP product_p_tier9;
# ALTER TABLE orders_products DROP product_p_tier10;
# ALTER TABLE orders_products_attributes DROP product_a_tier1;
# ALTER TABLE orders_products_attributes DROP product_a_tier2;
# ALTER TABLE orders_products_attributes DROP product_a_tier3;
# ALTER TABLE orders_products_attributes DROP product_a_tier4;
# ALTER TABLE orders_products_attributes DROP product_a_tier5;
# ALTER TABLE orders_products_attributes DROP product_a_tier6;
# ALTER TABLE orders_products_attributes DROP product_a_tier7;
# ALTER TABLE orders_products_attributes DROP product_a_tier8;
# ALTER TABLE orders_products_attributes DROP product_a_tier9;
# ALTER TABLE orders_products_attributes DROP product_a_tier10;
## DELETE CODE



## Twitch mList Price - Master Switch
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show <b>List Price</b>', 'SHOW_MLIST_PRICE', 'Show', 'Show List Price (product_mlist) in Admin/Live site <br/> Default => Show', '41', '500', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#

## Admin switches...
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show List Price on Admin Invoice', 'SHOW_MLIST_PRICE_ADMIN_INVOICE', 'Show', 'Show List Price (product_mlist) <br/> Default => Show', '41', '501', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show List Price on Admin Orders', 'SHOW_MLIST_PRICE_ADMIN_ORDERS', 'Show', 'Show List Price (product_mlist) <br/> Default => Show', '41', '502', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show List Price on Admin Category Product Listing', 'SHOW_MLIST_PRICE_ADMIN_CATPRODLIST', 'Show', 'Show List Price (product_mlist) <br/> Default => Show', '41', '503', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());



## Live Site switches...
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show List Price on Product Info', 'SHOW_MLIST_PRICE_PRODUCTINFO', 'Show', 'Show List Price field (product_mlist) <br/> Default => Show', '41', '509', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show List Price on Shopping Cart', 'SHOW_MLIST_PRICE_SHOPPING_CART', 'Show', 'Show List Price field (product_mlist) <br/> Default => Show', '41', '510', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show List Price on Checkout Payment ', 'SHOW_MLIST_PRICE_CHKOUT_PAYMENT', 'Show', 'Show List Price field (product_mlist) <br/> Default => Show', '41', '511', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show List Price on Checkout Confirmation ', 'SHOW_MLIST_PRICE_CHKOUT_CONFIRM', 'Show', 'Show List Price field (product_mlist) <br/> Default => Show', '41', '512', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Twitch - Show List Price on Account Order History ', 'SHOW_MLIST_PRICE_ACCORDERHIST', 'Show', 'Show List Price field (product_mlist) <br/> Default => Show', '41', '513', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#

## SQL Update - Control product listing display
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, last_modified, date_added, use_function, set_function) VALUES ('Twitch Show List Price on Product Listing by Sort Order - 0 = OFF', 'PRODUCT_LIST_MLIST', '3', 'Set the list price sort order (Default = 3, 0 = OFF)', '41', '514', NULL, now(), NULL, NULL);

## SQL Update - Add the list_price field to the products table
ALTER TABLE products ADD product_mlist DECIMAL(15,2) NOT NULL DEFAULT '0.00' AFTER product_p_tier10;

## SQL Update - Add the list_price field to the orders_products table:
ALTER TABLE orders_products ADD product_mlist DECIMAL(15,2) NOT NULL DEFAULT '0.00' AFTER products_price;


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE');

# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_ADMIN_INVOICE');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_ADMIN_ORDERS');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_ADMIN_CATPRODLIST');

# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_PRODUCTINFO');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_SHOPPING_CART');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_CHKOUT_PAYMENT');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_CHKOUT_CONFIRM');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_ACCORDERHIST');



# ALTER TABLE products DROP product_mlist;
# ALTER TABLE orders_products DROP product_mlist;
# DELETE FROM configuration WHERE configuration_key in ('PRODUCT_LIST_MLIST');
## DELETE CODE



## Twitch mList Price - Admin Edit Product
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show <b>mList Price</b>', 'SHOW_MLIST_PRICE_ADMIN_EDITPRODUCT', 'Show', 'Show product_mlist input field <br/> Default => Show', '42', '50', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#

## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MLIST_PRICE_ADMIN_EDITPRODUCT');
## DELETE CODE





## SQL Update - Add the switches for the category display in product listing...
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Twitch Advanced Search Plus - Display Category Image', 'CATEGORY_LIST_IMAGE', '1', 'Enter sort number of display for Category Image <br/> 0 => OFF <br/> (default = 1)', '41', '391', now());

INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Twitch Advanced Search Plus - Display Category Name', 'CATEGORY_LIST_NAME', '2', 'Enter sort number of display for Category Name <br/> 0 => OFF <br/> (default = 2)', '41', '392', now());


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('CATEGORY_LIST_IMAGE');
# DELETE FROM configuration WHERE configuration_key in ('CATEGORY_LIST_NAME');
## DELETE CODE





## Hidden Searchable Model Toggle Switch
## Here we add control for Admin/Live site use of the hidden searchable model.
## Hide = OFF 
## Admin = Admin Only
## Both = Admin and Live Site (default)
#
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Use <b>Hidden <em>Searchable</em> Model</b> (SPOON)', 'WS_PRO_USE_MODEL_SPOON', 'Both', 'How would you like to use Hidden Searchable Model products_model_spoon? <br/> <br/> Hide - Disable (Admin and Live Site) <br/> Admin - Use in Admin-Only <br/> Both - All admin features ON, available for search on Live Site (remains hidden from customer display) <br/> Default => Both', '41', '61', 'zen_cfg_select_option(array(\'Hide\', \'Admin\', \'Both\'), ', now());
#

## SPOON CPL - Category Product Listing
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show Product Hidden Searchable Model on Category Product Listing', 'WS_PRO_CPL_MODEL_SPOON', 'Show', 'Show - Hidden Searchable Model in Category Product Listing <br/> Hide - (stock display) <br/> Default => Show', '41', '62', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

## SPOON - Inline or Column CPL Display
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show Product Hidden Searchable Model on CPL - Inline or Column', 'SPOON_INLINE', 'Column', 'Show - Hidden Searchable Model on Category Product Listing inline with products_model or in separate Columns <br/> Default => Column', '41', '63', 'zen_cfg_select_option(array(\'Inline\', \'Column\'), ', now());

## SPOON Edit Product
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show <b>Hidden <em>Searchable</em> Model</b> (SPOON)', 'SHOW_MODEL_SPOON_ADMIN_EDITPRODUCT', 'Show', 'Show products_model_spoon input field <br/> Default => Show', '42', '60', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_USE_MODEL_SPOON');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_MODEL_SPOON_ADMIN_EDITPRODUCT');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_CPL_MODEL_SPOON');
# DELETE FROM configuration WHERE configuration_key in ('SPOON_INLINE');
## DELETE CODE



### Twitch products_model update
## SQL Update - to allow longer than default - varchar(32) character names
ALTER TABLE products ADD products_model VARCHAR(128);
## Raven the above may need to be added to the upgrades folder to operate correctly during new install
ALTER TABLE products ADD INDEX idx_products_model_zen (products_model);

## Twitch Hidden Searchable Model
 ALTER TABLE products ADD products_model_spoon VARCHAR(128) DEFAULT NULL AFTER products_model;
 ALTER TABLE orders_products ADD products_model_spoon VARCHAR(128) DEFAULT NULL AFTER products_model;


## DELETE CODE
# ALTER TABLE products DROP products_model_spoon;
# ALTER TABLE orders_products DROP products_model_spoon;
## DELETE CODE



## SQL Update - Twitch Admin Product Thumbnails
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show Twitch Admin Product Thumbnails (<b>TAP Thumb</b>)', 'SHOW_TAP_THUMB', 'Show', 'Hide = Stock Admin Display <br/> Default => Show', '41', '79', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#

## SQL Update - Admin Product Thumbnails WIDTH
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Admin Product Thumbnails WIDTH', 'ADMIN_TAP_THUMB_WIDTH', '100', 'Default => 100', 41, 80, now());

## SQL Update - Admin Product Thumbnails HEIGHT
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added) VALUES ('Admin Product Thumbnails HEIGHT', 'ADMIN_TAP_THUMB_HEIGHT', '100', 'Default => 100', 41, 81, now());


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('SHOW_TAP_THUMB');
# DELETE FROM configuration WHERE configuration_key in ('ADMIN_TAP_THUMB_WIDTH');
# DELETE FROM configuration WHERE configuration_key in ('ADMIN_TAP_THUMB_HEIGHT');
## DELETE CODE





## This setting may no longer be needed for TNT manager link
## Turn off TNT Groups in admin menu - for changing ini_b_twitch_ws_pro.php setting after install in a different display position
## UPDATE admin_pages SET language_key = 'BOX_CODESHOP_TNT_GROUP_MANAGER', main_page = 'FILENAME_TNT_GROUP_MANAGER', display_on_menu = 'N', sort_order = 3 WHERE page_key = 'twitchMenuTNTGroupManager';

## DELETE CODE
## Hide the page (stock)
## UPDATE admin_pages SET language_key = 'BOX_CODESHOP_TNT_GROUP_MANAGER', main_page = 'FILENAME_TNT_GROUP_MANAGER', display_on_menu = 'Y', sort_order = 3 WHERE page_key = 'twitchMenuTNTGroupManager';
## DELETE CODE





## Turn on Multiple Links Manager link in Admin Catalog menu
### /* not needed in Zen Cart 1.57c install - UPDATE admin_pages SET language_key = 'BOX_CATALOG_PRODUCTS_TO_CATEGORIES', main_page = 'FILENAME_PRODUCTS_TO_CATEGORIES', display_on_menu = 'Y', sort_order = 17 WHERE page_key = 'productsToCategories'; */

## DELETE CODE
## Hide the page (stock)
### /*  not needed in Zen Cart 1.57c install - UPDATE admin_pages SET language_key = 'BOX_CATALOG_PRODUCTS_TO_CATEGORIES', main_page = 'FILENAME_PRODUCTS_TO_CATEGORIES', display_on_menu = 'N', sort_order = 17 WHERE page_key = 'productsToCategories'; */
## DELETE CODE





## SQL Update - Twitch TNT Account Request
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show <b>TNT Account Request</b> - Create Account (Live Site)', 'SHOW_TNT_ACC_REQUEST', 'Show', 'Show or Hide - TNT Account Request on Create Account page <br/> Default => Show', '41', '20', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());
#

## SQL Update - Show on Admin Customers display
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show TNT Account Request - Admin Customers', 'SHOW_ADMIN_CUSTOMER_TNT_ACC_REQUEST', 'Show', 'Show or Hide - TNT Account Request on various Admin Customers display locations <br/> Default => Show', '41', '21', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());


### SQL Update - Twitch TNT Account Request
ALTER TABLE customers ADD tnt_ws_acc_request VARCHAR(4) NOT NULL DEFAULT '0';

### Show email on admin customers
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show Admin Customers Email (below company)', 'TWI_SHOW_CUST_EMAIL_COMPANY', 'Show', 'Default => Show', '41', '23', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('TWI_SHOW_CUST_EMAIL_COMPANY');
## DELETE CODE


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('SHOW_TNT_ACC_REQUEST');
# DELETE FROM configuration WHERE configuration_key in ('SHOW_ADMIN_CUSTOMER_TNT_ACC_REQUEST');

# ALTER TABLE customers DROP tnt_ws_acc_request;
## DELETE CODE





### TNT Group ID uses AUTO INCREMENT past the initial installation to ensure no duplicates are made and to maintain control of the first 49 available entries. 
### Also during installation and account creation the customer tnt_ws field is defaulted to 1.  If there are zeros (0) errors will now be traceable.

### Add Bridge Matrix Logic
### use the table name of another module to cross functions/features - tnt_ws 'report as' group_pricing for example
### bridge_scion_id - number to identify module numerically, no indexed id's - would have a fixed numerical locator/tracer with this field
### bridge_scion_name - list of crossed/paired modules allows global access to groups with static lookups regardless of idexing method (fixed/auto counting)



### Add TNT Group Table
CREATE TABLE IF NOT EXISTS tnt_ws_rt_groups
(
  bridge_scion_id int(4) NOT NULL default '0',
  bridge_scion_name varchar(32) NOT NULL default '',
  tnt_group_id int(4) NOT NULL auto_increment,
  tnt_group_name varchar(32) NOT NULL default '',
  tnt_group_detail varchar(255) NOT NULL default '',
  tier_pricing_level varchar(32) NOT NULL default '',
  tier_pricing_level_att varchar(32) NOT NULL default '',
  tnt_group_percentage decimal(5,2) NOT NULL default '0.00',
  tnt_group_fixed decimal(5,2) NOT NULL default '0.00',
  tnt_group_min_order decimal(5,2) NOT NULL default '0.00',
  last_modified datetime default NULL,
  date_added datetime NOT NULL default '0001-01-01 00:00:00',
  PRIMARY KEY  (tnt_group_id)
) ENGINE=MyISAM;


## DELETE CODE
# DROP TABLE IF EXISTS tnt_ws_rt_groups;
## DELETE CODE

-- FIX: Clear table data to allow re-installation without duplicate entry errors
TRUNCATE TABLE tnt_ws_rt_groups;

### Install Default Core Logic - WS_PRO_USE_DEFAULT_CORE_LOGIC switch guest_retail = 1
INSERT INTO tnt_ws_rt_groups VALUES (101, 'the_guest_retail', 1, 'guest_retail', 'default guest customer', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (102, 'the_master', 5, 'master', 'reserved master admin', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );

## Retail Groups
INSERT INTO tnt_ws_rt_groups VALUES (103, 'the_retail_group', 10, 'rt_g1', 'retail group 1', 'p.product_p_tier1', 'pa.product_a_tier1', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (104, 'the_retail_group', 11, 'rt_g2', 'retail group 2', 'p.product_p_tier2', 'pa.product_a_tier2', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (105, 'the_retail_group', 12, 'rt_g3', 'retail group 3', 'p.product_p_tier3', 'pa.product_a_tier3', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (106, 'the_retail_group', 13, 'rt_g4', 'retail group 4', 'p.product_p_tier4', 'pa.product_a_tier4', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (107, 'the_retail_group', 14, 'rt_g5', 'retail group 5', 'p.product_p_tier5', 'pa.product_a_tier5', 0, 0, 0, now(), now() );

## Wholesale Groups
INSERT INTO tnt_ws_rt_groups VALUES (203, 'the_wholesale_group', 30, 'ws_g1', 'wholesale group 1', 'p.product_p_tier6', 'pa.product_a_tier6', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (204, 'the_wholesale_group', 31, 'ws_g2', 'wholesale group 2', 'p.product_p_tier7', 'pa.product_a_tier7', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (205, 'the_wholesale_group', 32, 'ws_g3', 'wholesale group 3', 'p.product_p_tier8', 'pa.product_a_tier8', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (206, 'the_wholesale_group', 33, 'ws_g4', 'wholesale group 4', 'p.product_p_tier9', 'pa.product_a_tier9', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (207, 'the_wholesale_group', 34, 'ws_g5', 'wholesale group 5', 'p.product_p_tier10', 'pa.product_a_tier10', 0, 0, 0, now(), now() );

## Example Group
INSERT INTO tnt_ws_rt_groups VALUES (223, 'CatGroup_10', 50, 'custom_g', 'custom group 1', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (224, 'the_vip_group', 51, 'vip_group', 'VIP Members Only', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );

INSERT INTO tnt_ws_rt_groups VALUES (230, 'licensed', 52, 'licensed_can', 'Licensed Canada', 'p.product_p_tier6', 'pa.product_a_tier6', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (232, 'licensed', 53, 'licensed_usa', 'Licensed USA', 'p.product_p_tier7', 'pa.product_a_tier7', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (234, 'non_licensed', 54, 'non_licensed_can', 'Non Licensed Canada', 'p.product_p_tier1', 'pa.product_a_tier1', 0, 0, 0, now(), now() );
INSERT INTO tnt_ws_rt_groups VALUES (236, 'non_licensed', 55, 'non_licensed_usa', 'Non Licensed USA', 'p.product_p_tier2', 'pa.product_a_tier2', 0, 0, 0, now(), now() );


### Extra Groups (optional)
# INSERT INTO tnt_ws_rt_groups VALUES (108, 'the_retail_group', 15, 'rt_g6', 'retail group 6', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
# INSERT INTO tnt_ws_rt_groups VALUES (109, 'the_retail_group', 16, 'rt_g7', 'retail group 7', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
# INSERT INTO tnt_ws_rt_groups VALUES (110, 'the_retail_group', 17, 'rt_g8', 'retail group 8', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
# INSERT INTO tnt_ws_rt_groups VALUES (111, 'the_retail_group', 18, 'rt_g9', 'retail group 9', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
# INSERT INTO tnt_ws_rt_groups VALUES (112, 'the_retail_group', 19, 'rt_g10', 'retail group 10', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );

# INSERT INTO tnt_ws_rt_groups VALUES (208, 'the_wholesale_group', 35, 'ws_g6', 'wholesale group 6', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
# INSERT INTO tnt_ws_rt_groups VALUES (209, 'the_wholesale_group', 36, 'ws_g7', 'wholesale group 7', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
# INSERT INTO tnt_ws_rt_groups VALUES (210, 'the_wholesale_group', 37, 'ws_g8', 'wholesale group 8', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
# INSERT INTO tnt_ws_rt_groups VALUES (211, 'the_wholesale_group', 38, 'ws_g9', 'wholesale group 9', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );
# INSERT INTO tnt_ws_rt_groups VALUES (212, 'the_wholesale_group', 39, 'ws_g10', 'wholesale group 10', 'p.products_price', 'pa.options_values_price', 0, 0, 0, now(), now() );





### Add Bridge Group Manager Table 
CREATE TABLE IF NOT EXISTS bridge_matrix_manager 
(
  bm_group_id int(4) NOT NULL auto_increment,
  bm_trunk_group_name varchar(32) NOT NULL default '',
  bridge_scion_id int(4) NOT NULL default '0',
  bridge_scion_name varchar(32) NOT NULL default '',
  link_tnt_g varchar(32) NOT NULL default '',
  link_category_g varchar(32) NOT NULL default '',
  link_geo_g varchar(32) NOT NULL default '',
  link_reward_g varchar(32) NOT NULL default '',
  link_custom_g varchar(32) NOT NULL default '',
  link_zen_group_pricing varchar(32) NOT NULL default '',
  last_modified datetime default NULL,
  date_added datetime NOT NULL default '0001-01-01 00:00:00',
  PRIMARY KEY  (bm_group_id)
) ENGINE=MyISAM;


## DELETE CODE
# DROP TABLE IF EXISTS bridge_matrix_manager;
## DELETE CODE


## Scion naming method example
## if one follows bottom up product = category groups so
## scion numbers should have always started at the product level in this case the category level

## so 10 = the guest retail group
## and 101 would equal it's match for visual and ease of linking (just add a 1 and that one identifies it as a default/stock feature that should not be deleted)


## Bridge Matrix Rule - default rules

### Redoc Note: BOTH- Defualt None is to maintain product/category restrictions to prevent LINKED product crossover errors related to display/pricing.  It can be enabled or disabled but remains a unique category group control rule for all tnt scion groups.

### Register Groups for use in the Bridge Matrix
## All Default BM Groups - Category Groups (catgroup)
INSERT INTO bridge_matrix_manager VALUES (1,'the_guest_retail', '10', 'the_guest_retail', 'guest_retail', 'GUEST_RT', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );
INSERT INTO bridge_matrix_manager VALUES (2,'the_retail_group', '11', 'the_retail_group', 'rt_g1', 'RT', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );
INSERT INTO bridge_matrix_manager VALUES (3,'the_wholesale_group', '12', 'the_wholesale_group', 'ws_g1', 'WS', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );
INSERT INTO bridge_matrix_manager VALUES (4,'both_ws_rt', '13', 'both_ws_rt', 'guest_retail', 'None', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );
INSERT INTO bridge_matrix_manager VALUES (5,'the_master', '14', 'the_master', 'master', 'ADMIN', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );
INSERT INTO bridge_matrix_manager VALUES (6,'CatGroup_10', '50', 'CatGroup_10', 'custom_g', 'CATGROUP', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );
INSERT INTO bridge_matrix_manager VALUES (7,'the_vip_group', '51', 'the_vip_group', 'vip_group', 'VIPGroup', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );

### Redoc Note: both_ws_rt set to None by default - BOTH is the preferred ON setting.  Other categories may work but have not been tested.


### Register Page Rules for integration in Bridge Matrix
INSERT INTO bridge_matrix_manager VALUES (8,'ws_page_1', '12', 'the_wholesale_group', 'None', 'None', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );
INSERT INTO bridge_matrix_manager VALUES (9,'Split_Main_Page', '1', 'the_wholesale_group', 'None', 'None', 'Not Installed', 'Not Installed', 'Not Installed', 'None', now(), now() );

## All Default BM Groups - Category Groups (catgroup)
### Register Groups for use in the Bridge Matrix
## Alternate BM Groups

### Add Category Groups Table 
CREATE TABLE IF NOT EXISTS category_groups 
(
  bridge_scion_id int(4) NOT NULL default '0',
  bridge_scion_name varchar(32) NOT NULL default '',
  cat_group_id int(4) NOT NULL auto_increment,
  cat_group_name varchar(32) NOT NULL default '',
  cat_group_detail varchar(255) NOT NULL default '',
  last_modified datetime default NULL,
  date_added datetime NOT NULL default '0001-01-01 00:00:00',
  PRIMARY KEY  (cat_group_id)
) ENGINE=MyISAM;


## DELETE CODE
# DROP TABLE IF EXISTS category_groups;
## DELETE CODE

### Install Default Core Bridge Groups
INSERT INTO category_groups VALUES (10,'the_guest_retail', 1, 'GUEST_RT', 'Guest/Retail Group', now(), now() );
INSERT INTO category_groups VALUES (11,'the_retail_group', 2, 'RT', 'Retail Group', now(), now() );
INSERT INTO category_groups VALUES (12,'the_wholesale_group', 3, 'WS', 'Wholesale Group', now(), now() );
INSERT INTO category_groups VALUES (13,'both_ws_rt', 4, 'BOTH', 'Both RT and WS', now(), now() );
INSERT INTO category_groups VALUES (14,'the_master', 5, 'ADMIN', 'Admin Only', now(), now() );
INSERT INTO category_groups VALUES (50,'CatGroup_10', 10, 'CATGROUP', 'Custom Category Group', now(), now() );
INSERT INTO category_groups VALUES (51,'the_vip_group', 12, 'VIPGroup', 'VIP Members Only', now(), now() );





### Twitch WS RT Product Control Switch - Grey Owl
## GUEST RT[1] | RT[2] | WS[3] | Both[4] | Admin[5] | Custom[10+]
## Retail, Wholesale, Both, Admin, Custom
## force default 1 (zero is not being used)

ALTER TABLE products ADD product_ws_rt_switch VARCHAR(4) NOT NULL DEFAULT '1';

## Twitch WS RT Product Control Switch
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Product - Show <b>WS RT Product Control</b>', 'WS_PRO_WS_RT_PCONTROL', 'Show', 'Show product_ws_rt_switch input field <br/> Default => Show', '42', '150', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

ALTER TABLE categories ADD category_ws_rt_switch VARCHAR(4) NOT NULL DEFAULT '1';

## Twitch WS RT Category Control Switch
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Admin Edit Category - Show <b>WS RT Category Control</b>', 'WS_PRO_WS_RT_CATCONTROL', 'Show', 'Show category_ws_rt_switch input field <br/> Default => Show', '42', '152', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());



## DELETE CODE
# ALTER TABLE products DROP product_ws_rt_switch;
# ALTER TABLE categories DROP category_ws_rt_switch;
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_WS_RT_PCONTROL');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_WS_RT_CATCONTROL');
## DELETE CODE





## WS/RT Cart Split
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Share or <b>Split</b> define_main_page for Wholesale after Login', 'WS_PRO_SPLIT_STATUS', 'Split_Main_Page', '<b>Share_Main_Page</b> - (Also stock function) Wholesale with Guest/Retail define_main_page <br/> <b>Split_Main_Page</b> - Wholesale Guest/Retail use separate <strong>define_main_page_ws</strong> <br/><br/> Redoc Note: This switch uses Bridge Matrix Manager ID #9 to assign the Bridge Scion Group allowed to see the split page. <br/><br/>Code Trace - WS_PRO_SPLIT_STATUS <br/><br/> Default => Split_Main_Page', '41', '25', 'zen_cfg_select_option(array(\'Share_Main_Page\', \'Split_Main_Page\'), ', now());
#

## Use Device Specific Text on define_main_pages
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Use <em>Device Specific Content</em> on define_main_pages', 'USE_DEVICE_SPECIFIC_INDEX', 'Hide', 'Use Device Specific Text on define_main_page and define_main_page_ws <br/> Default => Hide', '41', '26', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());


INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) 
VALUES ('Customer Category Display Control - Common | MultiSite', 'WS_PRO_CUSTOMER_CAT_DISPLAY', 'Common', '
<b>Common</b> Show guest_retail for all customers. BOTH used as extra group available to guest, retail and wholesale groups (after logged in) 
<br/> - follow Bridge Manager category group assignments (ON/OFF as secondary master switches)
<br/>Note: Bridge Matrix TNT Group is used for tier price assignment only

<br/><br/>
<b>MultiSite</b> Show only logged in group - dynamic (no option to see GUEST_RT/BOTH)
<br/> - display control once logged in follow Bridge Manager category group assignments (ON/OFF as secondary master switches)
<br/><br/>
<b>Warning</b>: <em>When changing this switch you must clear manually - all shopping cart contents, all previous orders and any other product link records.  Failure to do so may orphan products from restriction groups with untraceable behaviour/errors.</em>
<br/><br/>
Code Trace - WS_PRO_CUSTOMER_CAT_DISPLAY
<br/>
<br/> Default => Common', '41', '27', 'zen_cfg_select_option(array(\'Common\',\'MultiSite\'), ', now());
#



## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_SPLIT_STATUS');
# DELETE FROM configuration WHERE configuration_key in ('USE_DEVICE_SPECIFIC_INDEX');
# DELETE FROM configuration WHERE configuration_key in ('WS_PRO_CUSTOMER_CAT_DISPLAY');
## DELETE CODE



INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, last_modified, date_added, use_function, set_function) values ('Define WS Page 1', 'DEFINE_WS_PAGE_1_STATUS', '1', 'Enable the Defined WS Page 1 Link/Text?<br/>0= Link ON, Define Text OFF<br/>1= Link ON, Define Text ON<br/>2= Link OFF, Define Text ON<br/>3= Link OFF, Define Text OFF', '25', '100', now(), now(), NULL, 'zen_cfg_select_option(array(\'0\', \'1\', \'2\', \'3\'),');


## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('DEFINE_WS_PAGE_1_STATUS');
## DELETE CODE



INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, set_function, date_added) VALUES ('Show Legend Box in <b>Attribute Controller</b>', 'ATT_LEGEND_SHOW', 'Show', 'Default => Show', '41', '902', 'zen_cfg_select_option(array(\'Show\', \'Hide\'), ', now());

## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('ATT_LEGEND_SHOW');
## DELETE CODE





### Raven add parse time code to tpl_footer and run this script to use it 'admin only'
INSERT INTO configuration (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, last_modified, date_added, use_function, set_function) VALUES ('<b>Twitch Admin Use</b> - Display Parse Time', 'DISPLAY_PAGE_PARSE_TIME', 'Hide', 'Do you want to display the page parse time at the bottom of the page? (Useful for debugging speed issues) WARNING: Can cause live/admin pages to time out - USE ONLY FOR TESTING. <br/><br/> Default => Hide', 41, 8, NOW(), NOW(), NULL, 'zen_cfg_select_option(array(\'Show\', \'Hide\'),');

## DELETE CODE
# DELETE FROM configuration WHERE configuration_key in ('DISPLAY_PAGE_PARSE_TIME');
## DELETE CODE


##### eof Twitch wsPRO install - SQL Updates