<?php

/** Prida odkazy z leveho panelu (SQL prikaz, Import, Export, Vytvorit tabulku)
* na zacatek horni listy zalozek stranky - jako v phpMyAdmin.
* Na strankach, kde horni lista neni, ji vytvori.
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
*/
class AdminerTopLinks extends Adminer\Plugin {
	function head($dark = null) {
		echo Adminer\script("document.addEventListener('DOMContentLoaded', function () {
	var source = document.querySelector('#menu p.links');
	var content = document.getElementById('content');
	if (!source || !content) return;
	var links = source.querySelectorAll('a');
	if (!links.length) return;
	var bar = content.querySelector(':scope > p.links');
	if (!bar) {
		bar = document.createElement('p');
		bar.className = 'links';
		var h2 = content.querySelector(':scope > h2');
		if (h2) {
			h2.after(bar);
		} else {
			content.prepend(bar);
		}
	}
	var first = bar.firstChild;
	links.forEach(function (link) {
		var copy = link.cloneNode(true);
		copy.removeAttribute('id');
		copy.classList.add('toplink');
		bar.insertBefore(copy, first);
	});
	var copies = bar.querySelectorAll('a.toplink');
	if (bar.querySelector('a:not(.toplink)')) {
		copies[copies.length - 1].classList.add('toplink-last');
	}
});");
		return null; // null = pokracuji dalsi pluginy i vychozi head() Admineru
	}

	protected $translations = array(
		'cs' => array('' => 'Odkazy SQL příkaz, Import, Export a Vytvořit tabulku i v horní liště stránky'),
	);
}
