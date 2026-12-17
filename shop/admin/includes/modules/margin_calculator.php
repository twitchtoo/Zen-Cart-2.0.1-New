<?php 
declare(strict_types=1);

/* Twitch WS Margin Calculator starts */ 

// set the variables for calculating price plus display
$twi_base_cost  = (float) ($pInfo?->product_base_cost ?? 0);
// Raven for stock ws price $twi_price_ws   = (float) ($pInfo?->products_price_w ?? 0);
$twi_price_ws   = (float) ($pInfo?->product_p_tier6 ?? 0);
$twi_price      = (float) ($pInfo?->products_price ?? 0);
$twi_list_price = (float) ($pInfo?->product_mlist ?? 0);
$twi_quantity   = (int)   ($pInfo?->products_quantity ?? 0);

// Initialize calculated variables with safe defaults
$twi_list_minus_base         = 0.0;
$twi_price_ws_less_base      = 0.0;
$twi_price_ws_plus_20        = 0.0;
$twi_price_ws_plus_30        = 0.0;
$twi_price_ws_plus3          = 0.0;
$twi_price_ws_plus4          = 0.0;
$twi_price_ws_profit_20      = 0.0;
$twi_price_ws_profit_30      = 0.0;
$twi_price_ws_profit3        = 0.0;
$twi_price_ws_profit3per     = 0.0;
$twi_price_ws_profit4        = 0.0;
$twi_price_ws_profit4per     = 0.0;
$twi_price_less_base         = 0.0;
$twi_price_plus_40           = 0.0;
$twi_price_plus_50           = 0.0;
$twi_price_plus3             = 0.0;
$twi_price_plus4             = 0.0;
$twi_price_profit_40         = 0.0;
$twi_price_profit_50         = 0.0;
$twi_price_profit3           = 0.0;
$twi_price_profit3per        = 0.0;
$twi_price_profit4           = 0.0;
$twi_price_profit4per        = 0.0;
$twi_value_in_inventory      = 0.0;
$twi_price_ws_profit_percent = 0.0;
$twi_price_profit_percent    = 0.0;

if ($twi_base_cost !== 0.0 && $twi_list_price !== 0.0) {
    $twi_list_minus_base         = ($twi_list_price - $twi_base_cost);
    $twi_price_ws_less_base      = ($twi_price_ws - $twi_base_cost);
    $twi_price_ws_plus_20        = ($twi_base_cost * 1.20);
    $twi_price_ws_plus_30        = ($twi_base_cost * 1.30);
    $twi_price_ws_plus3          = ((($twi_list_price - $twi_base_cost) * 0.25) + $twi_base_cost);
    $twi_price_ws_plus4          = (($twi_list_price - $twi_base_cost) / 2) + $twi_base_cost;

    $twi_price_ws_profit_20      = ($twi_base_cost * 0.20);
    $twi_price_ws_profit_30      = ($twi_base_cost * 0.30);
    $twi_price_ws_profit3        = ($twi_price_ws_plus3 - $twi_base_cost);
    $twi_price_ws_profit3per     = ($twi_base_cost > 0) ? ($twi_price_ws_profit3 / $twi_base_cost) * 100 : 0;
    $twi_price_ws_profit4        = ($twi_price_ws_plus4 - $twi_base_cost);
    $twi_price_ws_profit4per     = ($twi_base_cost > 0) ? ($twi_price_ws_profit4 / $twi_base_cost) * 100 : 0;

    $twi_price_less_base         = ($twi_price - $twi_base_cost);
    $twi_price_plus_40           = ($twi_base_cost * 1.40);
    $twi_price_plus_50           = ($twi_base_cost * 1.50);
    $twi_price_plus3             = (($twi_list_price - $twi_base_cost) / 2) + $twi_base_cost;
    $twi_price_plus4             = ($twi_base_cost * 2);

    $twi_price_profit_40         = ($twi_base_cost * 0.40);
    $twi_price_profit_50         = ($twi_base_cost * 0.50);
    $twi_price_profit3           = ($twi_price_plus3 - $twi_base_cost);
    $twi_price_profit3per        = ($twi_base_cost > 0) ? ($twi_price_profit3 / $twi_base_cost) * 100 : 0;
    $twi_price_profit4           = ($twi_price_plus4 - $twi_base_cost);
    $twi_price_profit4per        = ($twi_base_cost > 0) ? ($twi_price_profit4 / $twi_base_cost) * 100 : 0;

    $twi_value_in_inventory      = ($twi_quantity * $twi_base_cost);

    $twi_price_ws_profit_percent = ($twi_price_ws > 0) ? ((($twi_price_ws_less_base / $twi_price_ws)) * 100) : 0;
    $twi_price_profit_percent    = ($twi_price > 0) ? ((($twi_price_less_base / $twi_price)) * 100) : 0;
}
?>
<!-- bof Twitch Wholesale Margins Calculator output table -->
<table id="twiMarginCal_table" width="100%" border="0" cellpadding="0" cellspacing="0">

<tr>
<td bgcolor="#D7D6CC" colspan="6" align="center"><strong>Twitch Margin Calculator - Base 8 Obsidian</strong><br>(Must Have Base Cost &amp; List Price to View)</td>
</tr>
<tr bgcolor="#ccc">
    <td align="center" bgcolor="#ccc"><strong>Base Cost</strong></td>
    <td align="center" bgcolor="#ccc" id="calc_base_cost_disp"><?= '$' . number_format($twi_base_cost, 2); ?></td>
    <td align="center" bgcolor="#ccc">&nbsp;</td>
    <td align="center" bgcolor="#ccc">&nbsp;</td>
    <td align="center" bgcolor="#ccc"><strong>Markup Available</strong></td>
    <td align="center" bgcolor="#ccc" class="marCal_border" id="calc_list_minus_base_disp"><?= '$' . number_format($twi_list_minus_base, 2); ?></td>
</tr>

<tr>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
</tr>

<tr bgcolor="#CCCC99">
    <td align="center"><strong>Wholesale</strong></td>
    <td align="center" id="calc_ws_price_disp"><?php if ($twi_price_ws <= 0.0) { echo '<em>enter ws value</em>'; } else { print '$' . number_format($twi_price_ws, 2); } ?></td>
    <td align="center">B +20%</td>
    <td align="center">B +30%</td>
    <td align="center">Custom 1</td>
    <td align="center">Custom 2</td>
</tr>

<tr bgcolor="#D9D9B3">
<td align="center" bgcolor="#ccc">&nbsp;</td>
<td align="center"><strong>New WS Price</strong></td>
<td align="center"><strong id="calc_ws_p20"><?= number_format($twi_price_ws_plus_20, 2); ?></strong></td>
<td align="center"><strong id="calc_ws_p30"><?= number_format($twi_price_ws_plus_30, 2); ?></strong></td>
<td align="center" class="marCal_border"><strong id="calc_ws_p3"><?= number_format($twi_price_ws_plus3, 2); ?></strong></td>
<td align="center"><strong id="calc_ws_p4"><?= number_format($twi_price_ws_plus4, 2); ?></strong></td>
</tr>

<tr class="textLTbrn">
<td align="center">Profit</td>
<td align="center" id="calc_ws_less_base_disp"><?php if ($twi_price_ws <= 0.0) { echo '&nbsp;'; } else { print '$' . number_format($twi_price_ws_less_base, 2); } ?></td>
<td align="center" id="calc_ws_prof20"><?= '$' . number_format($twi_price_ws_profit_20, 2); ?></td>
<td align="center" id="calc_ws_prof30"><?= '$' . number_format($twi_price_ws_profit_30, 2); ?></td>
<td align="center" id="calc_ws_prof3"><?= '$' . number_format($twi_price_ws_profit3, 2); ?> &nbsp; <span id="calc_ws_prof3per"><?= number_format($twi_price_ws_profit3per, 0) . '%'; ?></span></td>
<td align="center" id="calc_ws_prof4"><?= '$' . number_format($twi_price_ws_profit4, 2); ?>&nbsp; <span id="calc_ws_prof4per"><?= number_format($twi_price_ws_profit4per, 0) . '%'; ?></span></td>
</tr>

<tr>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
</tr>

<tr bgcolor="#ff9900">
<td align="center"><strong>Retail</strong></td>
    <td align="center" id="calc_rt_price_disp"><?php if ($twi_price <= 0.0) { echo '<em>enter rt value</em>'; } else { print '$' . number_format($twi_price, 2); } ?></td>
<td align="center">B +40%</td>
<td align="center">B +50%</td>
<td align="center">Custom 1</td>
<td align="center">Custom 2</td>
</tr>

<tr bgcolor="#D9D9B3">
<td align="center" bgcolor="#ccc">&nbsp;</td>
<td align="center"><strong>New RT Price</strong></td>
<td align="center"><strong id="calc_rt_p40"><?= number_format($twi_price_plus_40, 2); ?></strong></td>
<td align="center"><strong id="calc_rt_p50"><?= number_format($twi_price_plus_50, 2); ?></strong></td>
<td align="center" class="marCal_border"><strong id="calc_rt_p3"><?= number_format($twi_price_plus3, 2); ?></strong></td>
<td align="center"><strong id="calc_rt_p4"><?= number_format($twi_price_plus4, 2); ?></strong></td>
</tr>

<tr class="textLTbrn">
<td align="center">Profit</td>
<td align="center" id="calc_rt_less_base_disp"><?php if ($twi_price <= 0.0) { echo '&nbsp;'; } else { print '$' . number_format($twi_price_less_base, 2); } ?></td>
<td align="center" id="calc_rt_prof40"><?= '$' . number_format($twi_price_profit_40, 2); ?></td>
<td align="center" id="calc_rt_prof50"><?= '$' . number_format($twi_price_profit_50, 2); ?></td>
<td align="center" id="calc_rt_prof3"><?= '$' . number_format($twi_price_profit3, 2); ?> &nbsp; <span id="calc_rt_prof3per"><?= number_format($twi_price_profit3per, 0) . '%'; ?></span></td>
<td align="center" id="calc_rt_prof4"><?= '$' . number_format($twi_price_profit4, 2); ?>&nbsp; <span id="calc_rt_prof4per"><?= number_format($twi_price_profit4per, 0) . '%'; ?></span></td>
</tr>

<tr>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
</tr>

<tr bgcolor="#A69B89">
<td align="center"><strong>Value in Inventory</strong></td>
<td align="center" id="calc_inventory_disp"><?= '$' . number_format($twi_value_in_inventory, 2); ?></td>
<td align="center"><strong>WS Margin</strong></td>
<td align="center" id="calc_ws_margin_disp"><?php if ($twi_price_ws <= 0.0) { echo '&nbsp;'; } else { print '$' . number_format($twi_price_ws_less_base, 2) . '&nbsp;<strong>' . number_format($twi_price_ws_profit_percent, 0) . '%</strong>'; } ?></td>
<td align="center"><strong>RT Margin</strong></td>
<td align="center" id="calc_rt_margin_disp"><?php if ($twi_price <= 0.0) { echo '&nbsp;'; } else { print '$' . number_format($twi_price_less_base, 2) . '&nbsp;<strong>' . number_format($twi_price_profit_percent, 0) . '%</strong>'; } ?></td>
</tr>

</table>            
<!-- eof Twitch Wholesale Margins Calculator output table -->

<script>
function updateMarginCalculatorValues(baseCost, wsPrice, rtPrice, listPrice, qty) {
    let listMinusBase = listPrice - baseCost;
    let wsLessBase = wsPrice - baseCost;
    let rtLessBase = rtPrice - baseCost;
    let inventoryVal = qty * baseCost;

    let wsP20 = baseCost * 1.20;
    let wsP30 = baseCost * 1.30;
    let wsP3 = ((listPrice - baseCost) * 0.25) + baseCost;
    let wsP4 = ((listPrice - baseCost) / 2) + baseCost;

    let wsProf20 = baseCost * 0.20;
    let wsProf30 = baseCost * 0.30;
    let wsProf3 = wsP3 - baseCost;
    let wsProf3Per = baseCost > 0 ? (wsProf3 / baseCost) * 100 : 0;
    let wsProf4 = wsP4 - baseCost;
    let wsProf4Per = baseCost > 0 ? (wsProf4 / baseCost) * 100 : 0;

    let rtP40 = baseCost * 1.40;
    let rtP50 = baseCost * 1.50;
    let rtP3 = ((listPrice - baseCost) / 2) + baseCost;
    let rtP4 = baseCost * 2;

    let rtProf40 = baseCost * 0.40;
    let rtProf50 = baseCost * 0.50;
    let rtProf3 = rtP3 - baseCost;
    let rtProf3Per = baseCost > 0 ? (rtProf3 / baseCost) * 100 : 0;
    let rtProf4 = rtP4 - baseCost;
    let rtProf4Per = baseCost > 0 ? (rtProf4 / baseCost) * 100 : 0;

    let wsProfitPer = wsPrice > 0 ? (wsLessBase / wsPrice) * 100 : 0;
    let rtProfitPer = rtPrice > 0 ? (rtLessBase / rtPrice) * 100 : 0;

    // Safely update DOM elements if they exist
    const setText = (id, val) => { let el = document.getElementById(id); if (el) el.textContent = val; };

    setText('calc_base_cost_disp', '$' + baseCost.toFixed(2));
    setText('calc_list_minus_base_disp', '$' + listMinusBase.toFixed(2));
    setText('calc_ws_price_disp', wsPrice <= 0 ? 'enter ws value' : '$' + wsPrice.toFixed(2));
    setText('calc_ws_p20', wsP20.toFixed(2));
    setText('calc_ws_p30', wsP30.toFixed(2));
    setText('calc_ws_p3', wsP3.toFixed(2));
    setText('calc_ws_p4', wsP4.toFixed(2));
    setText('calc_ws_less_base_disp', wsPrice <= 0 ? '' : '$' + wsLessBase.toFixed(2));
    setText('calc_ws_prof20', '$' + wsProf20.toFixed(2));
    setText('calc_ws_prof30', '$' + wsProf30.toFixed(2));
    setText('calc_ws_prof3', '$' + wsProf3.toFixed(2) + '   ' + Math.round(wsProf3Per) + '%');
    setText('calc_ws_prof4', '$' + wsProf4.toFixed(2) + '   ' + Math.round(wsProf4Per) + '%');

    setText('calc_rt_price_disp', rtPrice <= 0 ? 'enter rt value' : '$' + rtPrice.toFixed(2));
    setText('calc_rt_p40', rtP40.toFixed(2));
    setText('calc_rt_p50', rtP50.toFixed(2));
    setText('calc_rt_p3', rtP3.toFixed(2));
    setText('calc_rt_p4', rtP4.toFixed(2));
    setText('calc_rt_less_base_disp', rtPrice <= 0 ? '' : '$' + rtLessBase.toFixed(2));
    setText('calc_rt_prof40', '$' + rtProf40.toFixed(2));
    setText('calc_rt_prof50', '$' + rtProf50.toFixed(2));
    setText('calc_rt_prof3', '$' + rtProf3.toFixed(2) + '   ' + Math.round(rtProf3Per) + '%');
    setText('calc_rt_prof4', '$' + rtProf4.toFixed(2) + '   ' + Math.round(rtProf4Per) + '%');

    setText('calc_inventory_disp', '$' + inventoryVal.toFixed(2));
    
    let wsMarginEl = document.getElementById('calc_ws_margin_disp');
    if (wsMarginEl) {
        wsMarginEl.innerHTML = wsPrice <= 0 ? '&nbsp;' : '$' + wsLessBase.toFixed(2) + '&nbsp;<strong>' + Math.round(wsProfitPer) + '%</strong>';
    }

    let rtMarginEl = document.getElementById('calc_rt_margin_disp');
    if (rtMarginEl) {
        rtMarginEl.innerHTML = rtPrice <= 0 ? '&nbsp;' : '$' + rtLessBase.toFixed(2) + '&nbsp;<strong>' + Math.round(rtProfitPer) + '%</strong>';
    }
}
</script>