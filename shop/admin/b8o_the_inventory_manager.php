<?php
/* 
 * Developed by proseLA - https://rossroberts.com
 * May 11.2022 Project: Twitch Inventory Manager
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 * Base8_Obsidian for ZC-2.0.1
*/

// We shall load the heading to show the menu item does work.
require('includes/application_top.php');
require(DIR_WS_CLASSES . 'currencies.php');
$currencies = new currencies();

$addColspan = 0;
/* bof Raven Image Switch */
    if (!isset($_GET['page'])) $_GET['page'] = '';
    if (isset($_GET['set_on_or_off'])) {
        $_SESSION['raven_on_off_switch'] = $_GET['set_on_or_off'];
    }
    if (!isset($_SESSION['raven_on_off_switch'])) {
        $_SESSION['raven_on_off_switch'] = 0;
    }
/* eof Raven Image Switch */

/* bof Print Compress Switch */
    if (!isset($_GET['page'])) $_GET['page'] = '';
    if (isset($_GET['set_pcompress'])) {
        $_SESSION['print_compress_switch'] = $_GET['set_pcompress']; }
    if (!isset($_SESSION['print_compress_switch'])) { $_SESSION['print_compress_switch'] = 0; }
/* eof Print Compress Switch */
?>

<?php
	$cid = 0;
	$cid_params = '';
	if (isset($_GET['cid'])) {
		$cid = $_GET['cid'];
		$cid_params .= '&cid=' . $cid;
	}

	$action = isset($_GET['action']) ? $_GET['action'] : '';
	$sort =  isset($_GET['sort']) ? $_GET['sort'] : '0';
	$active = isset($_GET['active']) ? $_GET['active'] : '1'; // Raven set default load to all products

	if ($action == 'tg_stat' && isset($_GET['pid']) && is_numeric($_GET['pid'])) {
		$rs_stat = $db->Execute("select products_status from " . TABLE_PRODUCTS . " where products_id=" . intval($_GET['pid']) . " LIMIT 1");
		$db->Execute("update " . TABLE_PRODUCTS . " set products_status = '" . ($rs_stat->fields['products_status'] == '1' ? '0' : '1') . "' where products_id=" . intval($_GET['pid']) . " LIMIT 1");
		zen_redirect(zen_href_link(FILENAME_INVENTORY_MANAGER_REPORT, 'sort=' . $sort . '&active=' . $active . $cid_params,
			'SSL'));
	}

	$update_qty = 0;

	if (isset($_POST['update_']) && is_array($_POST['new_qty']) && is_array($_POST['old_qty'])) {
		$old_qty = $_POST['old_qty'];
		foreach ($_POST['new_qty'] as $item => $qty) {
			if (array_key_exists($item, $old_qty) && $old_qty[$item] !== $qty) {
				if (is_numeric($qty) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set products_quantity = '" . intval($qty) . "' where products_id = '" . intval($item) . "' and products_quantity = '" . intval($old_qty[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$update_qty++;
					}
				}
			} else {
				// echo "old: $old_qty[$item] , new: $qty <br />";
			}
		}
	}

	$updated_count_price = 0;

	if (isset($_POST['update_']) && is_array($_POST['new_price']) && is_array($_POST['old_price'])) {
		$old_price = $_POST['old_price'];
		foreach ($_POST['new_price'] as $item => $price) {
			if (array_key_exists($item, $old_price) && $old_price[$item] !== $price) {
				if (is_numeric($price) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set products_price = '" . convertToFloat($price) . "' where products_id = '" . intval($item) . "' and products_price = '" . (float)($old_price[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_price++;
					}
				}
			} else {
				//echo "old: $old_price[$item] , new: $old_price <br />";
			}
		}
	}


if (WS_PRO_MASTER_SWI == 'ON') {
// Twitch Base Cost for Inventory Manager - 3rdP
    if (SHOW_BASE_COST_INVENTORY_MANAGER == 'Show') {
	$updated_count_base_cost = 0;

	if (isset($_POST['update_']) && is_array($_POST['new_base_cost']) && is_array($_POST['old_base_cost'])) {
		$old_base_cost = $_POST['old_base_cost'];
		foreach ($_POST['new_base_cost'] as $item => $base_cost) {
			if (array_key_exists($item, $old_base_cost) && $old_base_cost[$item] !== $base_cost) {
				if (is_numeric($base_cost) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_base_cost = '" . convertToFloat($base_cost) . "' where products_id = '" . intval($item) . "' and product_base_cost = '" . (float)($old_base_cost[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_base_cost++;
					}
				}
			} else {
				//echo "old: $old_base_cost[$item] , new: $base_cost <br />";
	}}}
    }
// Twitch Base Cost for Inventory Manager 3rdP


// Twitch Product Tier Prices for Inventory Manager
    if (SHOW_P_TIER1_INVENTORY_MANAGER == 'Tier1') {
	$updated_count_p_tier1 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier1']) && is_array($_POST['old_p_tier1'])) {
		$old_p_tier1 = $_POST['old_p_tier1'];
		foreach ($_POST['new_p_tier1'] as $item => $p_tier1) {
			if (array_key_exists($item, $old_p_tier1) && $old_p_tier1[$item] !== $p_tier1) {
				if (is_numeric($p_tier1) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier1 = '" . convertToFloat($p_tier1) . "' where products_id = '" . intval($item) . "' and product_p_tier1 = '" . (float)($old_p_tier1[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier1++;
					}
				}
			} else {
				//echo "old: $old_p_tier1[$item] , new: $p_tier1 <br />";
	}}}
    }

    if (SHOW_P_TIER2_INVENTORY_MANAGER == 'Tier2') {
	$updated_count_p_tier2 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier2']) && is_array($_POST['old_p_tier2'])) {
		$old_p_tier2 = $_POST['old_p_tier2'];
		foreach ($_POST['new_p_tier2'] as $item => $p_tier2) {
			if (array_key_exists($item, $old_p_tier2) && $old_p_tier2[$item] !== $p_tier2) {
				if (is_numeric($p_tier2) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier2 = '" . convertToFloat($p_tier2) . "' where products_id = '" . intval($item) . "' and product_p_tier2 = '" . (float)($old_p_tier2[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier2++;
					}
				}
			} else {
				//echo "old: $old_p_tier2[$item] , new: $p_tier2 <br />";
	}}}
    }
    
    if (SHOW_P_TIER3_INVENTORY_MANAGER == 'Tier3') {
	$updated_count_p_tier3 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier3']) && is_array($_POST['old_p_tier3'])) {
		$old_p_tier3 = $_POST['old_p_tier3'];
		foreach ($_POST['new_p_tier3'] as $item => $p_tier3) {
			if (array_key_exists($item, $old_p_tier3) && $old_p_tier3[$item] !== $p_tier3) {
				if (is_numeric($p_tier3) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier3 = '" . convertToFloat($p_tier3) . "' where products_id = '" . intval($item) . "' and product_p_tier3 = '" . (float)($old_p_tier3[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier3++;
					}
				}
			} else {
				//echo "old: $old_p_tier3[$item] , new: $p_tier3 <br />";
	}}}
    }
            
    if (SHOW_P_TIER4_INVENTORY_MANAGER == 'Tier4') {
	$updated_count_p_tier4 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier4']) && is_array($_POST['old_p_tier4'])) {
		$old_p_tier4 = $_POST['old_p_tier4'];
		foreach ($_POST['new_p_tier4'] as $item => $p_tier4) {
			if (array_key_exists($item, $old_p_tier4) && $old_p_tier4[$item] !== $p_tier4) {
				if (is_numeric($p_tier4) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier4 = '" . convertToFloat($p_tier4) . "' where products_id = '" . intval($item) . "' and product_p_tier4 = '" . (float)($old_p_tier4[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier4++;
					}
				}
			} else {
				//echo "old: $old_p_tier4[$item] , new: $p_tier4 <br />";
	}}}
    }

    if (SHOW_P_TIER5_INVENTORY_MANAGER == 'Tier5') {
	$updated_count_p_tier5 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier5']) && is_array($_POST['old_p_tier5'])) {
		$old_p_tier5 = $_POST['old_p_tier5'];
		foreach ($_POST['new_p_tier5'] as $item => $p_tier5) {
			if (array_key_exists($item, $old_p_tier5) && $old_p_tier5[$item] !== $p_tier5) {
				if (is_numeric($p_tier5) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier5 = '" . convertToFloat($p_tier5) . "' where products_id = '" . intval($item) . "' and product_p_tier5 = '" . (float)($old_p_tier5[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier5++;
					}
				}
			} else {
				//echo "old: $old_p_tier5[$item] , new: $p_tier5 <br />";
	}}}
    }

    if (SHOW_P_TIER6_INVENTORY_MANAGER == 'Tier6') {
	$updated_count_p_tier6 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier6']) && is_array($_POST['old_p_tier6'])) {
		$old_p_tier6 = $_POST['old_p_tier6'];
		foreach ($_POST['new_p_tier6'] as $item => $p_tier6) {
			if (array_key_exists($item, $old_p_tier6) && $old_p_tier6[$item] !== $p_tier6) {
				if (is_numeric($p_tier6) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier6 = '" . convertToFloat($p_tier6) . "' where products_id = '" . intval($item) . "' and product_p_tier6 = '" . (float)($old_p_tier6[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier6++;
					}
				}
			} else {
				//echo "old: $old_p_tier6[$item] , new: $p_tier6 <br />";
	}}}
    }

    if (SHOW_P_TIER7_INVENTORY_MANAGER == 'Tier7') {
	$updated_count_p_tier7 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier7']) && is_array($_POST['old_p_tier7'])) {
		$old_p_tier7 = $_POST['old_p_tier7'];
		foreach ($_POST['new_p_tier7'] as $item => $p_tier7) {
			if (array_key_exists($item, $old_p_tier7) && $old_p_tier7[$item] !== $p_tier7) {
				if (is_numeric($p_tier7) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier7 = '" . convertToFloat($p_tier7) . "' where products_id = '" . intval($item) . "' and product_p_tier7 = '" . (float)($old_p_tier7[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier7++;
					}
				}
			} else {
				//echo "old: $old_p_tier7[$item] , new: $p_tier7 <br />";
	}}}
    }

    if (SHOW_P_TIER8_INVENTORY_MANAGER == 'Tier8') {
	$updated_count_p_tier8 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier8']) && is_array($_POST['old_p_tier8'])) {
		$old_p_tier8 = $_POST['old_p_tier8'];
		foreach ($_POST['new_p_tier8'] as $item => $p_tier8) {
			if (array_key_exists($item, $old_p_tier8) && $old_p_tier8[$item] !== $p_tier8) {
				if (is_numeric($p_tier8) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier8 = '" . convertToFloat($p_tier8) . "' where products_id = '" . intval($item) . "' and product_p_tier8 = '" . (float)($old_p_tier8[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier8++;
					}
				}
			} else {
				//echo "old: $old_p_tier8[$item] , new: $p_tier8 <br />";
	}}}
    }

    if (SHOW_P_TIER9_INVENTORY_MANAGER == 'Tier9') {
	$updated_count_p_tier9 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier9']) && is_array($_POST['old_p_tier9'])) {
		$old_p_tier9 = $_POST['old_p_tier9'];
		foreach ($_POST['new_p_tier9'] as $item => $p_tier9) {
			if (array_key_exists($item, $old_p_tier9) && $old_p_tier9[$item] !== $p_tier9) {
				if (is_numeric($p_tier9) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier9 = '" . convertToFloat($p_tier9) . "' where products_id = '" . intval($item) . "' and product_p_tier9 = '" . (float)($old_p_tier9[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier9++;
					}
				}
			} else {
				//echo "old: $old_p_tier9[$item] , new: $p_tier9 <br />";
	}}}
    }

    if (SHOW_P_TIER10_INVENTORY_MANAGER == 'Tier10') {
	$updated_count_p_tier10 = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_p_tier10']) && is_array($_POST['old_p_tier10'])) {
		$old_p_tier10 = $_POST['old_p_tier10'];
		foreach ($_POST['new_p_tier10'] as $item => $p_tier10) {
			if (array_key_exists($item, $old_p_tier10) && $old_p_tier10[$item] !== $p_tier10) {
				if (is_numeric($p_tier10) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_p_tier10 = '" . convertToFloat($p_tier10) . "' where products_id = '" . intval($item) . "' and product_p_tier10 = '" . (float)($old_p_tier10[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_p_tier10++;
					}
				}
			} else {
				//echo "old: $old_p_tier10[$item] , new: $p_tier10 <br />";
	}}}
    }
            
// Twitch Product Tier Prices for Inventory Manager

// Twitch mList Price
    if (SHOW_MLIST_PRICE_INVENTORY_MANAGER == 'Show') {
	$updated_count_mlist = 0;
	if (isset($_POST['update_']) && is_array($_POST['new_mlist']) && is_array($_POST['old_mlist'])) {
		$old_mlist = $_POST['old_mlist'];
		foreach ($_POST['new_mlist'] as $item => $mlist) {
			if (array_key_exists($item, $old_mlist) && $old_mlist[$item] !== $mlist) {
				if (is_numeric($mlist) and is_numeric($item)) {
					$db->Execute("update " . TABLE_PRODUCTS . " set product_mlist = '" . convertToFloat($mlist) . "' where products_id = '" . intval($item) . "' and product_mlist = '" . (float)($old_mlist[$item]) . "' limit 1");
					if ($db->affectedRows() == 1) {
						$updated_count_mlist++;
					}
				}
			} else {
				//echo "old: $old_mlist[$item] , new: $mlist <br />";
	}}}
    }
// Twitch mList Price

} // eof WS_PRO_MASTER_SWI

	$order_by = " ";
	switch ($sort) {
		case (0):
			$order_by = " ORDER BY p.products_sort_order, pd.products_name";
			break;
		case (1):
			$order_by = " ORDER BY pd.products_name";
			break;
		case (2);
			$order_by = " ORDER BY p.products_model";
			break;
		case (3);
			$order_by = " ORDER BY p.products_quantity, pd.products_name";
			break;
		case (4);
			$order_by = " ORDER BY p.products_quantity DESC, pd.products_name";
			break;
		case (5);
			$order_by = " ORDER BY p.products_price_sorter, pd.products_name";
			break;
		case (6);
			$order_by = " ORDER BY p.products_price_sorter DESC, pd.products_name";
			break;
		case (7);
			$order_by = " ORDER BY p.product_base_cost ASC";
			break;
		case (8);
			$order_by = " ORDER BY p.product_base_cost DESC";
			break;
		case (9);
			$order_by = " ORDER BY p.product_ws_rt_switch ASC";
			break;
		case (10);
			$order_by = " ORDER BY p.product_ws_rt_switch DESC";
			break;
	}

	$a_field = '';
	switch ($active) {
		case '1':
			$a_field = '';
			break;

		case '0':
		default:
			$a_field = ' and p.products_status > 0';
			break;
	}

	$categories = $db->Execute("SELECT c.categories_id, cd.categories_name, c.sort_order "
		. " from " . TABLE_CATEGORIES . " c, " . TABLE_CATEGORIES_DESCRIPTION . " cd "
		. " where c.categories_id = cd.categories_id and c.parent_id = " . $cid . " and cd.language_id = '" . (int)$_SESSION['languages_id'] . "'"
		. " order by sort_order ");

	if ($categories->count() == 0) {
		$categories = $db->Execute("SELECT c.categories_id, cd.categories_name, c.sort_order "
			. " from " . TABLE_CATEGORIES . " c, " . TABLE_CATEGORIES_DESCRIPTION . " cd "
			. " where c.categories_id = cd.categories_id and c.parent_id = 0 and cd.language_id = '" . (int)$_SESSION['languages_id'] . "'"
			. " order by sort_order ");
	}

	if ($cid <> 0) {
		$prod_sql = "SELECT p.products_id, p.products_type, p.products_date_available, p.products_status, p.products_quantity, 
                            p.product_base_cost, p.products_price,
                            p.product_p_tier1, p.product_p_tier2, p.product_p_tier3, p.product_p_tier4, p.product_p_tier5,
                            p.product_p_tier6, p.product_p_tier7, p.product_p_tier8, p.product_p_tier9, p.product_p_tier10,
                            p.product_mlist, p.products_priced_by_attribute, p.products_image,
                            p.products_model, pd.products_name,  pc.categories_id, p.product_is_call, p.master_categories_id as catId, p.product_ws_rt_switch, p.products_last_modified, p.inv_prev_qty "
			. " FROM " . TABLE_PRODUCTS . " p, " . TABLE_PRODUCTS_DESCRIPTION . " pd, " . TABLE_PRODUCTS_TO_CATEGORIES . " pc "
			. " LEFT JOIN " . TABLE_CATEGORIES . " ct ON ct.categories_id = pc.categories_id"
			. " WHERE p.products_id = pd.products_id AND p.products_id = pc.products_id AND pd.language_id = '" . (int)$_SESSION['languages_id'] . "'"
			. " AND (pc.categories_id = " . intval($cid) . " or ct.parent_id = " . intval($cid) . ")" . $a_field;
	} else {
		$prod_sql = "SELECT p.products_id, p.products_type, p.products_date_available, p.products_status, p.products_quantity, 
                            p.product_base_cost, p.products_price,
                            p.product_p_tier1, p.product_p_tier2, p.product_p_tier3, p.product_p_tier4, p.product_p_tier5,
                            p.product_p_tier6, p.product_p_tier7, p.product_p_tier8, p.product_p_tier9, p.product_p_tier10,
                            p.product_mlist, p.products_priced_by_attribute, p.products_image,
                            p.products_model, pd.products_name, p.product_is_call, p.master_categories_id as catId, p.product_ws_rt_switch, p.products_last_modified, p.inv_prev_qty "
			. " FROM " . TABLE_PRODUCTS . " p, " . TABLE_PRODUCTS_DESCRIPTION . " pd  "
			. " WHERE p.products_id = pd.products_id AND pd.language_id = '" . (int)$_SESSION['languages_id'] . "'" . $a_field;
	}

	$prod_sql .= $order_by;

	$query_num_rows = 0;
	$page = intval((isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1));
	$products_page = new splitPageResults($page, MAX_DISPLAY_RESULTS_CATEGORIES, $prod_sql, $query_num_rows);
	$prod_list = $db->Execute($prod_sql);

	$query_string = '';
	foreach ($_GET as $k => $v) {
		if ($k != 'page') {
			$query_string .= $k . '=' . $v . '&';
		}
	}

	$pager = $products_page->display_count($query_num_rows, MAX_DISPLAY_RESULTS_CATEGORIES, $page,
		TEXT_DISPLAY_NUMBER_OF_PRODUCTS);
	$pager .= '&nbsp;-&nbsp;';
	$pager .= $products_page->display_links($query_num_rows, MAX_DISPLAY_RESULTS_CATEGORIES, MAX_DISPLAY_PAGE_LINKS, $page,
		$query_string);

	$categories_products_sort_order_array = array(
		array('id' => '0', 'text' => TEXT_SORT_PRODUCTS_SORT_ORDER_PRODUCTS_NAME),
		array('id' => '1', 'text' => TEXT_SORT_PRODUCTS_NAME),
		array('id' => '2', 'text' => TEXT_SORT_PRODUCTS_MODEL),
		array('id' => '3', 'text' => TEXT_SORT_PRODUCTS_QUANTITY),
		array('id' => '4', 'text' => TEXT_SORT_PRODUCTS_QUANTITY_DESC),
		array('id' => '5', 'text' => TEXT_SORT_PRODUCTS_PRICE),
		array('id' => '6', 'text' => TEXT_SORT_PRODUCTS_PRICE_DESC),
		array('id' => '7', 'text' => TEXT_SORT_PRODUCT_BASE_COST),
		array('id' => '8', 'text' => TEXT_SORT_PRODUCT_BASE_COST_DESC),
		array('id' => '9', 'text' => TEXT_SORT_PRODUCT_WS_RT_SWITCH),
		array('id' => '10', 'text' => TEXT_SORT_PRODUCT_WS_RT_SWITCH_DESC)
	);
?>

<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
    <head>
    <?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
    <style>
        .fw-bold { font-weight: bold; }
        .mt-3 { margin-top: 1rem; }
        .ml-3 { margin-left: 1rem; }
        @media print {
            body > div:first-child, .headerBar, #footer { display: none; }
        }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo CHARSET; ?>">
<title><?php echo TITLE; ?></title>
<link rel="stylesheet" type="text/css" href="includes/stylesheet.css">

<script type="text/javascript" src="includes/menu.js"></script>
<script type="text/javascript" src="includes/general.js"></script>
<script type="text/javascript">
  function init()
  {
    cssjsmenu('navbar');
    if (document.getElementById)
    {
      var kill = document.getElementById('hoverJS');
      kill.disabled = true;
    }
  }
</script>
    </head>
    <body onload="init()">
<a name="thetop"></a>
        <!-- header //-->
        <?php require(DIR_WS_INCLUDES . 'header.php'); ?>
        <!-- header_eof //-->
        <div class="twi_alert noprint"> <a href="#thebottom">scroll to bottom</a> </div>
        <!-- body //-->

<!-- paste after this line -->

    <div class="container-fluid" id="pageWrapper">

<!-- set title -->
<?php echo '<span class="BlackRaven heading">'.INVENTORY_PAGE.'</span><br/>'; ?>

<br><br>
<span class="BlackRaven">Manage inventory values on-screen and update all changes with one click.  Click Settings to Show/Hide various columns in this report.<br>
<br>Note: Backup your database prior to using this tool.

<?php if (BASE8_MASTER_SWI == 'ON' && WS_PRO_MASTER_SWI == 'ON') {
// Show important switch positions - see: Base8 - Other Modules, wsPRO - Admin Edit Products
echo '&nbsp;&nbsp;
<em> Show Previous Quantity - </em>'.(SHOW_PREV_INV_QTY_INVMANAGER == 'Show' ? zen_image(DIR_WS_ICONS . 'tick.gif', 'Show') : zen_image(DIR_WS_ICONS . 'cross.gif', 'Hide')).'
&nbsp;&nbsp;
<em> Show Quantity Last Updated - </em>'.(SHOW_PREV_INV_QTY_DATETIME == 'Show' ? zen_image(DIR_WS_ICONS . 'tick.gif', 'Show') : zen_image(DIR_WS_ICONS . 'cross.gif', 'Hide'));
echo '&nbsp;&nbsp; Prev Qty Overwrite Delay - <b style="color:black;">'.(INV_MAX_HOLD_TIME == 'now' ? 'Instant - No Delay' : INV_MAX_HOLD_TIME).'</b>'; // adjust for 'now' selection
} ?>
<br>

</span>
<br><br>

<?php /* bof Raven Image Switch */ ?>
<div class="row noprint">
<?php
if (BASE8_MASTER_SWI == 'ON' && SHOW_P_IMAGE_INVENTORY_MANAGER == 'Show') {
  if ($_SESSION['raven_on_off_switch'] == 0) { 
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_INVENTORY_MANAGER_REPORT, 'set_on_or_off=1'.'&sort='.$sort.'&active=' . $active . $cid_params, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_TO_HIDE_IMG);
    echo '&nbsp; <strong>hide</strong> images &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_INVENTORY_MANAGER_REPORT, 'set_on_or_off=0'.'&sort='.$sort.'&active=' . $active . $cid_params, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_TO_SHOW_IMG);
    echo '&nbsp; <strong>Show</strong> Images &nbsp;';
    echo '</a>';
  } }
?>

<?php /* eof Raven Image Switch */ ?>

<?php /* bof Print Compress Switch */
  if ($_SESSION['print_compress_switch'] == 0) { 
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_INVENTORY_MANAGER_REPORT, 'set_pcompress=1'.'&sort='.$sort.'&active=' . $active . $cid_params, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'preview.gif', CLICK_FOR_SCREENVIEW);
    echo '&nbsp; <strong>Screen</strong> View &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_INVENTORY_MANAGER_REPORT, 'set_pcompress=0'.'&sort='.$sort.'&active=' . $active . $cid_params, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'file_download.gif', CLICK_FOR_PRINTVIEW);
    echo '&nbsp; <strong>Print</strong> View &nbsp;';
    echo '</a>';
  }
?>

<?php /* eof Print Compress Switch */ ?>
<?php echo '<a href="' . zen_href_link(FILENAME_BASE8_OTHER_MODULES, 'gID=' . '58').'" class="btn btn-primary noprint" role="button">'.'Settings'.'</a>&nbsp;'; ?>
&nbsp;&nbsp;|&nbsp;&nbsp;
<?php echo '<a href="' . zen_href_link(FILENAME_INVENTORY_MANAGER_REPORT).'" class="btn btn-primary noprint" role="button">'.'Reset Report'.'</a>&nbsp;'; ?>
<a class="btn btn-info ml-3 noprint" href="javascript:window.print();" role="button" title="<?php echo PRINTBUTTON_TEXT; ?>"><?php echo TEXT_BUTTON_REPORT_PRINT; ?></a>
<br><br>
</div>

        <div class="col-md-11 BlackRaven">
			<?php if (isset($update_qty) && $update_qty > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="center"><?= $update_qty . PRODUCTS_UPDATED; ?></h4>
                </div>
			<?php } ?>

			<?php if (isset($updated_count_price) && $updated_count_price > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="center"><?= $updated_count_price . PRODUCTS_PRICE_UPDATED; ?></h4>
                </div>
			<?php } ?>
<?php if (WS_PRO_MASTER_SWI == 'ON' && WS_PRO_BASE_COST == 'Show' && SHOW_BASE_COST_INVENTORY_MANAGER == 'Show') { ?>
			<?php if (isset($updated_count_base_cost) && $updated_count_base_cost > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="center"><?= $updated_count_base_cost . PRODUCT_BASE_COST_UPDATED; ?></h4>
                </div>
			<?php } ?>
<?php } ?>
<?php if (WS_PRO_MASTER_SWI == 'ON') { ?>
            <?php if (SHOW_P_TIER1_INVENTORY_MANAGER == 'Tier1') {
			    if (isset($updated_count_p_tier1) && $updated_count_p_tier1 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier1 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER2_INVENTORY_MANAGER == 'Tier2') {
			    if (isset($updated_count_p_tier2) && $updated_count_p_tier2 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier2 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER3_INVENTORY_MANAGER == 'Tier3') {
			    if (isset($updated_count_p_tier3) && $updated_count_p_tier3 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier3 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER5_INVENTORY_MANAGER == 'Tier4') {
			    if (isset($updated_count_p_tier4) && $updated_count_p_tier4 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier4 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER5_INVENTORY_MANAGER == 'Tier5') {
			    if (isset($updated_count_p_tier5) && $updated_count_p_tier5 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier5 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER6_INVENTORY_MANAGER == 'Tier6') {
			    if (isset($updated_count_p_tier6) && $updated_count_p_tier6 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier6 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER7_INVENTORY_MANAGER == 'Tier7') {
			    if (isset($updated_count_p_tier7) && $updated_count_p_tier7 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier7 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER8_INVENTORY_MANAGER == 'Tier8') {
			    if (isset($updated_count_p_tier8) && $updated_count_p_tier8 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier8 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER9_INVENTORY_MANAGER == 'Tier9') {
			    if (isset($updated_count_p_tier9) && $updated_count_p_tier9 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier9 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
            <?php if (SHOW_P_TIER10_INVENTORY_MANAGER == 'Tier10') {
			    if (isset($updated_count_p_tier10) && $updated_count_p_tier10 > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="center"><?= $updated_count_p_tier10 . PRODUCT_P_TIER_UPDATED; ?></h4></div><?php } } ?>
<?php } ?>
<?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_MLIST_PRICE == 'Show' && SHOW_MLIST_PRICE_INVENTORY_MANAGER == 'Show') { ?>
			<?php if (isset($updated_count_mlist) && $updated_count_mlist > 0) { ?>
                <div class="alert alert-success fade in alert-dismissible show">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="center"><?= $updated_count_mlist . PRODUCT_MLIST_UPDATED; ?></h4>
                </div>
			<?php } ?>
<?php } ?>

            <div id="inventoryFORM">

				<?= zen_draw_form('selection', FILENAME_INVENTORY_MANAGER_REPORT, 'cid=' . $cid .'&cmd=' . FILENAME_INVENTORY_MANAGER_REPORT, 'get', 'class="form-horizontal"'); ?>

				<?= zen_draw_label(CATEGORY_SELECTOR, 'cid', 'class="col-sm-6 col-md-4 control-label"'); ?>
                <div class="col-sm-6 col-md-8">
					<?php
						echo zen_draw_pull_down_menu('cid', zen_get_category_tree(), $cid, 'onChange="this.form.submit()" class="form-control"');
					?>
                </div>
				<?= zen_draw_label(TEXT_CATEGORIES_PRODUCTS_SORT_ORDER_INFO, 'sort',
					'class="col-sm-6 col-md-4 control-label"'); ?>
                <div class="col-sm-6 col-md-8">
					<?= zen_draw_pull_down_menu('sort', $categories_products_sort_order_array, $sort,
						'onchange="this.form.submit();" class="form-control" id="sort"'); ?>
                </div>
				<?= zen_draw_label(ACTIVE_STATUS, 'active', 'class="col-sm-6 col-md-4 control-label"'); ?>
                <div class="col-sm-6 col-md-8">
                    <select id="active" name="active" onChange="this.form.submit()" class="form-control">
                        <option value="0" <?= ($active == '0' ? 'SELECTED' : ''); ?>>Only Active
                        <option value="1" <?= ($active == '1' ? 'SELECTED' : ''); ?>>All Products
                    </select>&nbsp;
                </div>
                </form>
            </div>
<br class="clearBoth"><br/>
            <div id="IMdataBlock">
                <div class="row">
                    <div class="configurationColumnLeft">
                        <form action="" method="post">
<table id="dataoutput" border="0" width="100%" cellspacing="0" cellpadding="0" class="table table-striped table_twitched">
<tbody>
<tr><td valign="top">
<?php (($_SESSION['print_compress_switch'] == 0) ? $pcompress = 'table' : $pcompress = ''); ?>
      <table border="1" width="100%" cellspacing="0" cellpadding="2" class="<?php echo $pcompress; ?> mt-3 table-bordered"> <!-- // Raven setup keys - finish class="table mt-3" -->
      <tbody>
        <thead>
          <tr class="dataTableHeadingRow fw-bold">
<?php // if (BASE8_MASTER_SWI == 'ON' && WS_PRO_MASTER_SWI == 'ON') { 

// echo 'here - '.$addColspan;
if (BASE8_MASTER_SWI == 'ON' || WS_PRO_MASTER_SWI == 'ON') {
$addColspan = 12; // all default columns turned on + Base8 + WS Pro
} else { $addColspan = 7; // all default columns turned on // stock }
}
// add extra data columns
if (SHOW_P_IMAGE_INVENTORY_MANAGER == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { $addColspan++;}
if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { $addColspan++; }
if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { $addColspan++; }
if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { $addColspan++; }

?>
<tr class="dataTableHeadingRow LightBack" style="border:none;">

<?php // echo 'here after - '.$addColspan; 
$add_heading_colspan = $addColspan; // header columns always on, data in the columns 
// } 

?>
        <td colspan="<?php echo $add_heading_colspan; ?>" class="LightBack text-left">
			<?php
				$parent_name = zen_get_category_name($cid, (int)$_SESSION['languages_id']);
				if ($cid > 0) {
					?>
                 Selected Category - <span class="inventoryHeading"><b><?= $parent_name; ?></b></span>
            <?php } else { ?>
                 Selected - <span class="inventoryHeading"><b><?php echo ($active == 0 ? 'Only Active Products' : 'All Products'); ?></b></span>
            <?php } ?>
        
        <span class="LightBack Fright"><?= $pager; ?></span>
        </td>
</tr>
                                <tr class="dataTableHeadingRow">
                                    <th class="dataTableHeadingContent text-center"><?= TABLE_HEADING_ID; ?></th>
                                    <th class="dataTableHeadingContent text-center"><?= TABLE_HEADING_MODEL; ?></th>
                            <?php if (BASE8_MASTER_SWI == 'ON' && SHOW_P_IMAGE_INVENTORY_MANAGER == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { $addColspan++; ?>
                                    <th class="dataTableHeadingContent text-center"><?= TABLE_HEADING_IMAGE; ?></th>
                            <?php } ?>                                    
                                    <th class="dataTableHeadingContent"><?= TABLE_HEADING_NAME; ?></th>
                            <?php if (WS_PRO_MASTER_SWI == 'ON') { $addColspan++; ?>
                                    <th class="dataTableHeadingContent text-center"><?= TABLE_HEADING_WS_RT_GROUP; ?></th>
                            <?php } ?>
                                    <th class="dataTableHeadingContent text-center"><?= TABLE_HEADING_STATUS; ?></th>
                            <?php if (WS_PRO_MASTER_SWI == 'ON') { ?> 
                                    <th class="dataTableHeadingContent text-center"><?= TABLE_HEADING_PRODUCTS_PB_ATTRIBUTE; ?></th>
                            <?php } ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_QTY; ?></th>
                            <?php if (WS_PRO_MASTER_SWI == 'ON' && WS_PRO_BASE_COST == 'Show' && SHOW_BASE_COST_INVENTORY_MANAGER == 'Show') { $addColspan++; ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_PRODUCTS_BASE_COST; ?></th>
                            <?php } ?>

                            <?php if (WS_PRO_MASTER_SWI == 'ON') { ?>
                                <?php if (SHOW_P_TIER1_INVENTORY_MANAGER == 'Tier1') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER1; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER2_INVENTORY_MANAGER == 'Tier2') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER2; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER3_INVENTORY_MANAGER == 'Tier3') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER3; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER4_INVENTORY_MANAGER == 'Tier4') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER4; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER5_INVENTORY_MANAGER == 'Tier5') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER5; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER6_INVENTORY_MANAGER == 'Tier6') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER6; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER7_INVENTORY_MANAGER == 'Tier7') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER7; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER8_INVENTORY_MANAGER == 'Tier8') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER8; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER9_INVENTORY_MANAGER == 'Tier9') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER9; ?></th> <?php } ?>
                                <?php if (SHOW_P_TIER10_INVENTORY_MANAGER == 'Tier10') { ?>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_P_TIER10; ?></th> <?php } ?>
                            <?php } ?>

                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_PRODUCTS_PRICE; ?></th>
                                    <th class="dataTableHeadingContent text-right"><?= TABLE_HEADING_DISPLAY_PRICE; ?></th>

                            <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_MLIST_PRICE == 'Show' && SHOW_MLIST_PRICE_INVENTORY_MANAGER == 'Show') { $addColspan++; ?>
                                    <th class="dataTableHeadingContent text-center"><?= TABLE_HEADING_MLIST_PRICE; ?></th>
                            <?php } ?>
                                </tr>
                                </thead>

								<?php while ($prod_list && !$prod_list->EOF) {

									$type_handler = $zc_products->get_admin_handler($prod_list->fields['products_type']);
									if (isset($bad_sku) && array_key_exists($prod_list->fields['products_id'],
											$bad_sku)) {
										$color = ' bgcolor="red" ';
									} else {
										$color = '';
									} ?>

                                    <tr class="dataTableRow" onmouseover="rowOverEffect(this)"
                                        onmouseout="rowOutEffect(this)">
                                        <td <?= $color; ?> class="dataTableContent text-center"
                                                           onclick="document.location.href='<?= zen_href_link($type_handler,
											                   'page=1' . '&product_type=' . $prod_list->fields['products_type'] . '&pID=' . $prod_list->fields['products_id'] . '&action=new_product'); ?> '"><?= $prod_list->fields['products_id']; ?></td>
                                        <td class="dataTableContent text-center">
											<?= $prod_list->fields['products_model']; ?>
                                        </td>
                                    <?php if (BASE8_MASTER_SWI == 'ON' && SHOW_P_IMAGE_INVENTORY_MANAGER == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { $addColspan++; ?>
                                        <td class="dataTableContent text-center">
                                            <?= zen_image(DIR_WS_CATALOG_IMAGES. $prod_list->fields['products_image'], ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>&nbsp;</td>
                                        </td>
                                    <?php } ?>
                                        <td class="dataTableContent"
                                            onclick="document.location.href='<?= zen_href_link(FILENAME_PRODUCT,
											    'product_type=' . $prod_list->fields['products_type'] . '&pID=' . $prod_list->fields['products_id'] . '&cPath=' . $prod_list->fields['catId'] . '&action=new_product'); ?> '">
											<?php
												echo zen_get_products_name($prod_list->fields['products_id']);
											?>
                                        </td>
                                    <?php if (WS_PRO_MASTER_SWI == 'ON') { // product level ?>
                                        <td class="dataTableContent text-center">
                                        <?php echo zen_display_grey_owl_short($prod_list->fields['product_ws_rt_switch'] ?? 'Not Found'); ?>
                                        </td>
                                    <?php } ?>
                                        <td class="text-center">
                                            <a href="<?= zen_href_link(FILENAME_INVENTORY_MANAGER_REPORT,
												'action=tg_stat' . '&pid=' . $prod_list->fields['products_id'] . $cid_params . '&sort=' . $sort . '&active=' . $active,
												'SSL'); ?>">
												<?= ($prod_list->fields['products_status']
													? zen_image(DIR_WS_IMAGES . 'icon_green_on.gif',
														IMAGE_ICON_STATUS_ON)
													: zen_image(DIR_WS_IMAGES . 'icon_red_on.gif',
														IMAGE_ICON_STATUS_OFF)) ?>
                                            </a>
                                        </td>

                        <?php if (WS_PRO_MASTER_SWI == 'ON') { // product level ?>
                        <td class="text-center">
                                <?php if ($prod_list->fields['products_priced_by_attribute'] == '1') { ?>
                                        <i class="fa fa-square fa-lg txt-status-on" title="<?php echo IMAGE_ICON_STATUS_ON; ?>"></i>
                                        <?php
                                      } else { ?>
                                        <i class="fa fa-square fa-lg txt-status-off" title="<?php echo IMAGE_ICON_STATUS_OFF; ?>"></i>
                                        <?php
                                      } ?>
                        </td>
                        <?php } ?>
                                        <td class="dataTableContent text-right">
                                            <input type="text"
                                                   name="new_qty[<?= $prod_list->fields['products_id']; ?>]"
                                                   value="<?= $prod_list->fields['products_quantity']; ?>" size="5"/>
                                            <input type="hidden"
                                                   name="old_qty[<?= $prod_list->fields['products_id']; ?>]"
                                                   value="<?= $prod_list->fields['products_quantity']; ?>"/>



<?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_PREV_INV_QTY_INVMANAGER == 'Show') {
// Twitch Inventory Delay Previous Qty Record Overwrite

        INV_MAX_HOLD_TIME != 'now' ? $recording_period = ' +'.INV_MAX_HOLD_TIME : $recording_period = INV_MAX_HOLD_TIME; // adjust for 'now' selection
        $lastupdated = $prod_list->fields['products_last_modified'];
        $day_switch = date('Y-m-d H:i:s', strtotime(".$recording_period."));
        $addaday = date('Y-m-d H:i:s', strtotime($lastupdated . $recording_period));
        $current = date('Y-m-d H:i:s');
        // echo 'rec - ' .$recording_period.'<br/><br/>';
        // echo 'day_switch - '.$day_switch.'<br/><br/>';
        // echo 'addaday - '.$addaday.'<br/><br/>';
        // echo 'current - '.$current.'<br/><br/>';


        echo '<br/>'.TEXT_INV_PREV_QTY.'<strong>'.$prod_list->fields['inv_prev_qty'].'</strong>'; // display previous quantity
    if (SHOW_PREV_INV_QTY_DATETIME == 'Show') {
        echo '<br/><br/>';
        echo  '<small><em><b>last updated: </b><br></em></small>'.$lastupdated;
    }

    if ($prod_list->fields['products_quantity'] == $prod_list->fields['inv_prev_qty']) {
    // no change
    } else {

        if ($current >= $addaday && (isset($update_qty) && $update_qty > 0)) { // check if current day is past stored date + now/6/12/24 switch and if qty has been changed
            // Raven - actively push data back to db
            // $prod_list->fields['inv_prev_qty'] = $prod_list->fields['products_quantity']; // static push collect_info function with update.php
            $db->Execute("update " . TABLE_PRODUCTS . " SET inv_prev_qty = '" . $prod_list->fields['products_quantity'] . "' WHERE products_id = '" . $prod_list->fields['products_id'] . "'  limit 1");
            $db->Execute("update " . TABLE_PRODUCTS . " SET products_last_modified = now() WHERE products_id = '" . $prod_list->fields['products_id'] . "'  limit 1");
            // notify of changes pending
            echo '<br><br><b><em class="TAP_alert">'.'prev qty will update on page reload'.'</em></b>';


        } else { // else - make no prev_inv_ qty changes, qty will update as normal
                if (SHOW_PREV_INV_QTY_DATETIME == 'Show') {
                echo '<br><small><em><b>next prev qty update after: </b></em></small><br>'.$addaday.' ('.$recording_period.' )';
                }
        }
    }
    
    echo zen_draw_hidden_field('inv_prev_qty', $prod_list->fields['inv_prev_qty']); // update/pass value
} else { echo zen_draw_hidden_field('inv_prev_qty', $prod_list->fields['inv_prev_qty']); } // prevent empty data field 
?>

                                        </td>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && WS_PRO_BASE_COST == 'Show' && SHOW_BASE_COST_INVENTORY_MANAGER == 'Show') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_base_cost[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_base_cost']; ?>" size="7"/>
                                <input type="hidden" name="old_base_cost[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_base_cost']; ?>"/> </td>
                        <?php } ?>
                            
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER1_INVENTORY_MANAGER == 'Tier1') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier1[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier1']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier1[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier1']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER2_INVENTORY_MANAGER == 'Tier2') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier2[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier2']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier2[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier2']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER3_INVENTORY_MANAGER == 'Tier3') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier3[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier3']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier3[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier3']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER4_INVENTORY_MANAGER == 'Tier4') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier4[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier4']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier4[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier4']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER5_INVENTORY_MANAGER == 'Tier5') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier5[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier5']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier5[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier5']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER6_INVENTORY_MANAGER == 'Tier6') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier6[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier6']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier6[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier6']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER7_INVENTORY_MANAGER == 'Tier7') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier7[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier7']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier7[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier7']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER8_INVENTORY_MANAGER == 'Tier8') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier8[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier8']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier8[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier8']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER9_INVENTORY_MANAGER == 'Tier9') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier9[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier9']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier9[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier9']; ?>"/></td><?php } ?>
                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_P_TIER10_INVENTORY_MANAGER == 'Tier10') { $addColspan++; ?>
                                <td class="dataTableContent text-right">
                                <input type="text" name="new_p_tier10[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier10']; ?>" size="7"/>
                                <input type="hidden" name="old_p_tier10[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_p_tier10']; ?>"/></td><?php } ?>
                                
                                        <td class="dataTableContent text-right">
                                            <input type="text"
                                                   name="new_price[<?= $prod_list->fields['products_id']; ?>]"
                                                   value="<?= $prod_list->fields['products_price']; ?>" size="7"/>
                                            <input type="hidden"
                                                   name="old_price[<?= $prod_list->fields['products_id']; ?>]"
                                                   value="<?= $prod_list->fields['products_price']; ?>"/>
                                        </td>
                                        <td class="dataTableContent text-right">
                                            &nbsp;<?= zen_get_products_display_price((int)$prod_list->fields['products_id']); ?></td>

                        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_MLIST_PRICE == 'Show' && SHOW_MLIST_PRICE_INVENTORY_MANAGER == 'Show') { $addColspan++; ?>
                                <td class="dataTableContent text-center">
                                <input type="text" name="new_mlist[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_mlist']; ?>" size="7"/>
                                <input type="hidden" name="old_mlist[<?= $prod_list->fields['products_id']; ?>]" value="<?= $prod_list->fields['product_mlist']; ?>"/> </td>
                        <?php } ?>

                                    </tr>

									<?php $prod_list->MoveNext();
								}
								?>
                                <tr>
                                    <td colspan="<?php echo $addColspan = ($addColspan + 3); ?>" class="text-right"><?= $pager; ?></td>
                                </tr>
                            </table>
                            <div>
      <span class="floatButton text-center">
    	<input type="reset" value="reset" class="btn btn-danger noprint"/><br/><br/>
    	<input type="submit" name="update_" value="<?= BUTTON_UPDATE; ?>" class="btn btn-primary noprint"/>
      </span>
                            </div>
</table>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>


<!-- paste before this line -->
        <!-- body_text_eof //-->

            
<div class="twi_alert"> <a href="#thetop">back to top</a> </div>
<a name="thebottom"></a>
        <!-- top_eof //-->

        <!-- footer //-->
        <?php // echo '<div class="noprint"> Raven - disabled footer for click control - the space below is intentional for finshed reports'.'<br><br/><br><br/><br><br/><br><br/><br><br/> </div>';?>
        <?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
        <!-- footer_eof //-->
    </body>
</html>
<?php
require(DIR_WS_INCLUDES . 'application_bottom.php');

// EOF