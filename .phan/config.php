<?php
/* Copyright (C) 2026 MDW <mdeweerd@users.noreply.github.com>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * Phan config for the module of this repository - Phan 6.x (latest). Run
 * from the repository root with the Dolibarr core checkout in dolibarr/
 * (see .github/workflows/analyse.yml). Adapted from the Dolibarr core
 * dev/tools/phan/config.php: only the module directories at the ROOT of
 * this repository are analysed, the core is parsed for context. The
 * legacy findings live in the committed .phan/baseline.txt generated on
 * the first workflow run: only NEW findings fail the job.
 *
 * Phan version requirement: the two Dolibarr plugins loaded through
 * the 'plugins' key use the Phan PluginV3 API (Phan >= 5) and the
 * SqlInjectionPlugin reads its debug flag through
 * Config::toArray(), available from Phan 5.9: this config requires
 * Phan >= 5.9, preferably 6.x. The analyse.yml workflow already
 * downloads phan.phar latest (6.x) on PHP 8.3 with the ast
 * extension, so the requirement is documentation, not a workflow
 * change. The plugins are copies of the Dolibarr core dev/tools/phan/plugins/
 * files (the local SqlInjectionPlugin adds the fetchAll array
 * propagation rule over the core version) and load through the
 * 'plugins' key: .phan/plugins/ never joins directory_list.
 */

if (!defined('DOL_DOCUMENT_ROOT')) {
	define('DOL_DOCUMENT_ROOT', __DIR__ . '/../dolibarr/htdocs');
}

// Regex constructions copied verbatim from the Dolibarr core
// dev/tools/phan/config.php so the plugin rules below accept the
// same value sets as the core analysis of the same functions. The
// module name regex gains 'shippingtracker' beside the core names.
$sanitizeRegex
	= '/^(array:)?(?:'.implode(
		'|',
		array(
			// Documented:
			'none',
			'password',
			'array',
			'int',
			'intcomma',
			'alpha',
			'alphawithlgt',
			'alphanohtml',
			'alphanohtmlquote',
			'MS',
			'aZ',
			'aZ09',
			'aZ09arobase',
			'aZ09comma',
			'email',
			'san_alpha',
			'restricthtml',
			'nohtml',
			'custom',
			// Not documented:
			'restricthtmlallowclass',
			'restricthtmlallowunvalid',
			'restricthtmlnolink',
			'restricthtmlallowlinkscript',
			'url',
		)
	).')*$/';

/**
 * Map deprecated module names to new module names
 */
$DEPRECATED_MODULE_MAPPING = array(
	'actioncomm' => 'agenda',
	'adherent' => 'member',
	'adherent_type' => 'member_type',
	'banque' => 'bank',
	'categorie' => 'category',
	'commande' => 'order',
	'contrat' => 'contract',
	'entrepot' => 'stock',
	'expedition' => 'shipping',
	'facture' => 'invoice',
	'ficheinter' => 'intervention',
	'product_fournisseur_price' => 'productsupplierprice',
	'product_price' => 'productprice',
	'projet'  => 'project',
	'propale' => 'propal',
	'socpeople' => 'contact',
);

/**
 * Map module names to the 'class' name (the class is: mod<CLASSNAME>)
 * Value is null when the module is not internal to the default
 * Dolibarr setup.
 */
$VALID_MODULE_MAPPING = array(
	'accounting' => 'Accounting',
	'agenda' => 'Agenda',
	'ai' => 'Ai',
	'anothermodule' => null,
	'api' => 'Api',
	'asset' => 'Asset',
	'bank' => 'Banque',
	'barcode' => 'Barcode',
	'blockedlog' => 'BlockedLog',
	'blockedlogcert' => 'BlockedLogCert',
	'bom' => 'Bom',
	'bookcal' => 'BookCal',
	'bookmark' => 'Bookmark',
	'captureserver' => null, // Not provided by default, no module tests
	'cashdesk' => null,  // TODO: fill in proper class
	'category' => 'Categorie',
	'clicktodial' => 'ClickToDial',
	'collab' => 'Collab',
	'comptabilite' => 'Comptabilite',
	'contact' => null,  // TODO: fill in proper class
	'contract' => 'Contrat',
	'cron' => 'Cron',
	'datapolicy' => 'DataPolicy',
	'dav' => 'Dav',
	'debugbar' => 'DebugBar',
	'shipping' => 'Expedition',
	'deplacement' => 'Deplacement',
	"documentgeneration" => 'DocumentGeneration',
	'don' => 'Don',
	'dynamicprices' => 'DynamicPrices',
	'ecm' => 'ECM',
	'ecotax' => null,
	'einvoice' => null,
	'emailcollector' => 'EmailCollector',
	'eventorganization' => 'EventOrganization',
	'expensereport' => 'ExpenseReport',
	'export' => 'Export',
	'externalrss' => 'ExternalRss',
	'externalsite' => 'ExternalSite',
	'fckeditor' => 'Fckeditor',
	'fournisseur' => 'Fournisseur',
	'ftp' => 'FTP',
	'geoipmaxmind' => 'GeoIPMaxmind',
	'google' => null,  // External ?
	'gravatar' => 'Gravatar',
	'holiday' => 'Holiday',
	'hrm' => 'HRM',
	'import' => 'Import',
	'incoterm' => 'Incoterm',
	'intervention' => 'Ficheinter',
	'intracommreport' => 'Intracommreport',
	'invoice' => 'Facture',
	'knowledgemanagement' => 'KnowledgeManagement',
	'ksef' => null,
	'label' => 'Label',
	'ldap' => 'Ldap',
	'loan' => 'Loan',
	'mailing' => 'Mailing',
	'mailman' => null,  // Same module as mailmanspip -> MailmanSpip ??
	'mailmanspip' => 'MailmanSpip',
	'margin' => 'Margin',
	'member' => 'Adherent',
	'memcached' => null, // TODO: External module?
	'modulebuilder' => 'ModuleBuilder',
	'mrp' => 'Mrp',
	'multicompany' => null, // Not provided by default, no module tests
	'multicurrency' => 'MultiCurrency',
	'mymodule' => null, // modMyModule - Name used in module builder (avoid false positives)
	'notification' => 'Notification',
	'numberwords' => null, // Not provided by default, no module tests
	'oauth' => 'OAuth',
	'openstreetmap' => null,  // External module?
	'opensurvey' => 'OpenSurvey',
	'order' => 'Commande',
	'partnership' => 'Partnership',
	'paybox' => 'Paybox',
	'paymentbybanktransfer' => 'PaymentByBankTransfer',
	'paypal' => 'Paypal',
	'paypalplus' => null,
	'pdpconnectfr' => null,
	'prelevement' => 'Prelevement',
	'printing' => 'Printing',
	'product' => 'Product',
	'productbatch' => 'ProductBatch',
	'productprice' => null,
	'productsupplierprice' => null,
	'project' => 'Projet',
	'propal' => 'Propale',
	'quickmemo' => null,
	'receiptprinter' => 'ReceiptPrinter',
	'reception' => 'Reception',
	'recruitment' => 'Recruitment',
	'resource' => 'Resource',
	'salaries' => 'Salaries',
	'service' => 'Service',
	'socialnetworks' => 'SocialNetworks',
	'societe' => 'Societe',
	'stock' => 'Stock',
	'stocktransfer' => 'StockTransfer',
	'stripe' => 'Stripe',
	'subtotals' => 'Subtotals',
	'supplier_invoice' => null,  // Special case, uses invoice
	'supplier_order' => null,  // Special case, uses invoice
	'supplier_proposal' => 'SupplierProposal',
	'syslog' => 'Syslog',
	'takepos' => 'TakePos',
	'tax' => 'Tax',
	'theme_datacolor' => 'array{0:array{0:int,1:int,2:int},1:array{0:int,1:int,2:int},2:array{0:int,1:int,2:int},3:array{0:int,1:int,2:int}}',
	'ticket' => 'Ticket',
	'user' => 'User',
	'variants' => 'Variants',
	'webhook' => 'Webhook',
	'webportal' => 'WebPortal',
	'webservices' => 'WebServices',
	'webservicesclient' => 'WebServicesClient',
	'website' => 'Website',
	'workflow' => 'Workflow',
	'workstation' => 'Workstation',
	'zapier' => 'Zapier',
);

// From ExtraFields class
$EXTRAFIELDS_TYPE2LABEL = array(
		'varchar' => 'String1Line',
		'text' => 'TextLongNLines',
		'html' => 'HtmlText',
		'int' => 'Int',
		'double' => 'Float',
		'date' => 'Date',
		'datetime' => 'DateAndTime',
		//'datetimegmt'=>'DateAndTimeUTC',
		'boolean' => 'Boolean', // Remove as test
		'price' => 'ExtrafieldPrice',
		'pricecy' => 'ExtrafieldPriceWithCurrency',
		'phone' => 'ExtrafieldPhone',
		'mail' => 'ExtrafieldMail',
		'url' => 'ExtrafieldUrl',
		'ip' => 'ExtrafieldIP',
		'icon' => 'Icon',
		'password' => 'ExtrafieldPassword',
		'select' => 'ExtrafieldSelect',
		'sellist' => 'ExtrafieldSelectList',
		'radio' => 'ExtrafieldRadio',
		'checkbox' => 'ExtrafieldCheckBox',
		'chkbxlst' => 'ExtrafieldCheckBoxFromList',
		'link' => 'ExtrafieldLink',
		'separate' => 'ExtrafieldSeparator',
	);


$moduleNameRegex = '/^(?:'.implode('|', array_merge(array_keys($DEPRECATED_MODULE_MAPPING), array_keys($VALID_MODULE_MAPPING), array('\$modulename', '\$dirofmodule'), array('shippingtracker'))).')$/';
$deprecatedModuleNameRegex = '/^(?!(?:'.implode('|', array_keys($DEPRECATED_MODULE_MAPPING)).')$).*/';

$extraFieldTypeRegex = '/^(?:'.implode('|', array_keys($EXTRAFIELDS_TYPE2LABEL)).')$/';

return [
	'target_php_version' => '8.2',
	'backward_compatibility_checks' => false,
	'simplify_ast' => true,

	'globals_type_map' => [
		'action' => 'string',
		'bc' => 'array',
		'conf' => '\\Conf',
		'db' => '\\DoliDB',
		'extrafields' => '\\ExtraFields',
		'form' => '\\Form',
		'hookmanager' => '\\HookManager',
		'langs' => '\\Translate',
		'leftmenu' => 'string',
		'mainmenu' => 'string',
		'menumanager' => '\\MenuManager',
		'mysoc' => '\\Societe',
		'user' => '\\User',
		'dolibarr_main_document_root' => 'string',
		'dolibarr_main_db_type' => '?string',
	],

	// Symbols provided at runtime by the Dolibarr entry scripts: page
	// functions and the CSRF token helper. Same purpose as
	// .ci/dolibarr-runtime.php, which PHPStan loads through its own
	// bootstrap. The module lives at the root of the repository: its
	// entry pages are files, not a directory.
	// Paths relative to the repository root Phan runs from: Phan
	// identifies analysed files by exactly these paths, and the
	// generated baseline (load AND save) keys them the same way.
	'file_list' => [
		'.ci/dolibarr-runtime.php',
	],

	'directory_list' => [
		// Parsed for context, excluded from analysis below.
		'dolibarr/htdocs/core',
		'dolibarr/htdocs/fourn/class',
		'dolibarr/htdocs/expedition/class',
		'dolibarr/htdocs/user/class',
		// Analysed.
		'admin',
		'class',
		'core',
		'lib',
	],

	'exclude_analysis_directory_list' => [
		'dolibarr',
		'.ci',
	],

	// Single process: deterministic and within the memory budget of the
	// job (see the workflow). The parsed core is large but the analysed
	// module is small.
	'processes' => 1,

	// The two Dolibarr phan plugins, copies of the core
	// dev/tools/phan/plugins/ files (the local SqlInjectionPlugin adds
	// the fetchAll array propagation rule): they are loaded through
	// this key, they are not analysed module code, so
	// .phan/plugins/ stays out of directory_list on purpose (see
	// the header comment for the Phan >= 5.9 requirement).
	'plugins' => [
		__DIR__.'/plugins/ParamMatchRegexPlugin.php',
		__DIR__.'/plugins/SqlInjectionPlugin.php',
	],

	// Configuration of the plugins above, rules copied verbatim
	// from the Dolibarr core dev/tools/phan/config.php (the module
	// name regex carries 'shippingtracker' through the variable block).
	// The keys sit at the TOP LEVEL of the config array the way the
	// core carries them: the plugins read their rules through
	// Config::getValue('ParamMatchRegexPlugin') and
	// Config::toArray()['SqlInjectionPlugin'], and Phan does NOT
	// merge its 'plugin_config' key into the configuration the
	// plugins read - a nested key leaves the param rules at null
	// and the foreach of the plugin crashes the run.
	'ParamMatchRegexPlugin' => [
		'/^GETPOST$/' => [1, $sanitizeRegex, 'GetPostUnknownSanitizeType'],
		'/^isModEnabled$/' => [0, $moduleNameRegex, 'UnknownModuleName'],
		// Note: trick to have different key for same regex:
		'/^isModEnable[d]$/' => [0, $deprecatedModuleNameRegex, "DeprecatedModuleName"],
		'/^sanitizeVal$/' => [1, $sanitizeRegex,"UnknownSanitizeType"],
		'/^checkVal$/' => [1, $sanitizeRegex,"UnknownCheckValSanitizeType"],
		'/^\\\\ExtraFields::addExtraField$/' => [2, $extraFieldTypeRegex,"UnknownExtrafieldTypeBack"],
		'/^dol_now$/' => [0, '{^(?:auto|gmt|tz(?:server|ref|user(?:rel)?))$}',"InvalidDolNowArgument"],
		'/^dol_mktime$/' => [6, '{^(?:|0|1|auto|gmt|tz(?:server|ref|user(?:rel)?|,[+a-zA-Z-/]+))$}',"InvalidDolMktimeArgument"],  // '', 0, 1 match bool and int values
		'/^dol_print_date$/' => [2, '{^(?:|0|1|auto|gmt|tz(?:server|user(?:rel)?))$}',"InvalidDolMktimeArgument"],  // '', 0, 1 match bool and int values
		'/^GETPOSTFLOAT$/' => [1, '{^(?:|M[UTS]|C[UTR]|\d+)$}',"InvalidGetPostFloatRounding"],
		'/^price2num$/' => [1, '{^(?:|M[UTS]|C[UTR]|\d+)$}',"InvalidPrice2NumRounding"],
	],

	'SqlInjectionPlugin' => ['debug' => false],
];
