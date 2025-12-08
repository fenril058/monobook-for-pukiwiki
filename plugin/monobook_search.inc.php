<?php
/**
 * @author     lunt
 * @license    http://www.gnu.org/licenses/gpl.html GPL 2 or later
 * @version    $Id: monobook_search.inc.php 1 2009-01-28 14:14:26Z lunt $
 */

function plugin_monobook_search_convert()
{
	if (! exist_plugin_convert('search')) return;
	$str = explode("\n", plugin_search_convert());
	$str = preg_grep('/value="OR"|\<label for\="|encode_hint/', $str, PREG_GREP_INVERT);
	$str = str_replace(
		array('type="radio"', 'type="text"', 'type="submit"', ' id="_p_search_AND"'),
		array('type="hidden"', 'class="searchInput" type="text"',
			'class="searchButton" type="submit"', ''), $str);
	return "<div class=\"monobook_search\">\n" . implode("\n", $str) . "\n</div>";
}
?>
