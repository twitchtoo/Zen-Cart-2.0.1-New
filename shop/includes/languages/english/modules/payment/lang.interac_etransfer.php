<?php // Base8_Obsidian for ZC-2.0.1

// Twitch Interac eTransfer Payment Module
$define = [ 
    'MODULE_PAYMENT_INTERAC_ETRANSFER_TEXT_TITLE', 'Email Money Transfer'];

// AutoDeposit Enabled|Disabled Switch - Email Output
if (defined('MODULE_PAYMENT_INTERAC_ETRANSFER_STATUS') && (defined('MODULE_PAYMENT_INTERAC_ETRANSFER_AUTO_MAN_SWITCH') && MODULE_PAYMENT_INTERAC_ETRANSFER_AUTO_MAN_SWITCH == 'True')) {
    $define['MODULE_PAYMENT_INTERAC_ETRANSFER_TEXT_EMAIL_FOOTER'] = 'Once you have <strong>confirmed your order</strong> - please make your e-transfer payable to: <br>'. (defined('MODULE_PAYMENT_INTERAC_ETRANSFER_PAYTO') ? '<h3>'. MODULE_PAYMENT_INTERAC_ETRANSFER_PAYTO . '</h3>' : 'Store email address') .'<h4>- <em>Autodeposit Enabled Account</em> -</h4>Your order will not ship until we receive payment.<br /><br />';
} else {
    $define['MODULE_PAYMENT_INTERAC_ETRANSFER_TEXT_EMAIL_FOOTER'] = 'Once you have <strong>confirmed your order</strong> - please make your e-transfer payable to:<br />' . (defined('MODULE_PAYMENT_INTERAC_ETRANSFER_PAYTO') ? '<h4>'. MODULE_PAYMENT_INTERAC_ETRANSFER_PAYTO . '</h4>' : 'Store email address')  . '<small>** If required it is up to the sender to communicate the security question and exact answer to complete the e-transfer successfully. <br />You may edit the <em>Order Comments</em> below to leave these details or send them in a separate email. **</small><br/><br/><strong>Your order will be shipped when we receive payment.</strong><br /><br />';
}


// Twitch add images
$define = [ 
'MODULE_PAYMENT_INTERAC_ETRANSFER_IMG', 'images/icons/interac_e-transfer.png',
'MODULE_PAYMENT_INTERAC_ETRANSFER_LOGO', '<br/><img src="' . DIR_WS_CATALOG . MODULE_PAYMENT_INTERAC_ETRANSFER_IMG . '" alt="Interac eTransfer" title="Interac eTransfer" /><br/><br/>',
// Twitch admin image management - accessing the image used on the live site - /images folder.
'MODULE_PAYMENT_INTERAC_ETRANSFER_ADMIN_LOGO', '<img src="' . DIR_WS_CATALOG . MODULE_PAYMENT_INTERAC_ETRANSFER_IMG . '" alt="Interac eTransfer" title="Interac eTransfer" /><br/><br/>',
];

// AutoDeposit Enabled|Disabled Switch - checkout_confirmation page output
    (defined('MODULE_PAYMENT_INTERAC_ETRANSFER_AUTO_MAN_SWITCH') && MODULE_PAYMENT_INTERAC_ETRANSFER_AUTO_MAN_SWITCH == 'True'
? 
     $define['MODULE_PAYMENT_INTERAC_ETRANSFER_CHECKOUT_TEXT_DESCRIPTION'] = 'Once you have <strong>confirmed your order</strong> - please make your e-transfer payable to: <br>'. (defined('MODULE_PAYMENT_INTERAC_ETRANSFER_PAYTO') ? '<h3>'. MODULE_PAYMENT_INTERAC_ETRANSFER_PAYTO . '</h3>' : 'Store email address') .'<h4>- <em>Autodeposit Enabled Account</em> -</h4>Your order will not ship until we receive payment.<br /><br />'
: 
     $define['MODULE_PAYMENT_INTERAC_ETRANSFER_CHECKOUT_TEXT_DESCRIPTION'] = 'Once you have <strong>confirmed your order</strong> - please make your e-transfer payable to:<br />' . (defined('MODULE_PAYMENT_INTERAC_ETRANSFER_PAYTO') ? '<h4>'. MODULE_PAYMENT_INTERAC_ETRANSFER_PAYTO . '</h4>' : 'Store email address')  . '<small>** If required it is up to the sender to communicate the security question and exact answer to complete the e-transfer successfully. <br />You may edit the <em>Order Comments</em> below to leave these details or send them in a separate email. **</small><br/><br/><strong>Your order will be shipped when we receive payment.</strong><br /><br />');

// Redoc - this line must come after it has been defined ^ (loopback)
  $define['MODULE_PAYMENT_INTERAC_ETRANSFER_TEXT_DESCRIPTION'] = '<strong>Customers will see: </strong><br/>'. MODULE_PAYMENT_INTERAC_ETRANSFER_CHECKOUT_TEXT_DESCRIPTION .' ';

return $define;
