<?php

require_once __DIR__ . '/pma-lang.php';

/** Prvni odkaz v horni navigaci (nazev systemu, napr. "MariaDB") po potvrzeni
* odhlasi ze serveru - stejne jako tlacitko "Odhlasit".
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
*/
class AdminerBreadcrumbConfirm extends Adminer\Plugin {
	use AdminerPmaLang;

	function head($dark = null) {
		echo Adminer\script("document.addEventListener('DOMContentLoaded', function () {
	var link = document.querySelector('#breadcrumb > a');
	var logout = document.getElementById('logout');
	if (!link || !logout) return;
	link.title = '" . Adminer\js_escape($this->tr('Logout')) . "';
	link.addEventListener('click', function (event) {
		event.preventDefault();
		if (confirm('" . Adminer\js_escape($this->tr('Are you sure you want to log out?')) . "')) {
			logout.click();
		}
	});
});");
		return null; // null = pokracuji dalsi pluginy i vychozi head() Admineru
	}

	protected $translations = array(
		'cs' => array(
			'' => 'Odkaz na typ serveru v horní navigaci po potvrzení odhlásí',
			'Logout' => 'Odhlásit', // pouzije se, jen kdyz adminer.php nema slovnik (jednojazycna verze)
			'Are you sure you want to log out?' => 'Opravdu se chcete odhlásit?',
		),
	);
}
