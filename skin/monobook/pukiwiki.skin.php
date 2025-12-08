<?php
/**
 * Monobook for PukiWiki
 * by lunt
 *
 * Based on original Monobook's MediaWiki skin.
 *
 * @author     lunt
 * @license    http://www.gnu.org/licenses/gpl.html GPL 2 or later
 * @version    $Id: monobook.skin.php 1 2009-01-28 14:14:26Z lunt $
 */

// ------------------------------------------------------------
// Setting

// Set image
$logo = 'pukiwiki.png';
$favicon = '';

// Select navigation tabs as follows:
/* add, attachlist, attachlistall, backup, copy, diff, edit, filelist, freeze, help, list, new, rdf,
   recent, refer, related, reload, rename, rss, rss10, rss20, search, source, top, trackback, upload, yetlist */
$tabs = array('edit', 'diff', 'backup', 'new', 'list');

// Add an external class to external links
$enable_relink = FALSE;

// Enable access counter in footer
$enable_footer_counter = FALSE;

// ------------------------------------------------------------
// Code

if (! defined('UI_LANG')) die('UI_LANG is not set');
if (! isset($_LANG)) die('$_LANG is not set');
if (! defined('PKWK_READONLY')) die('PKWK_READONLY is not set');
if (! exist_plugin('monobook_navigation')) die('monobook_navigation plugin not found');
if (! exist_plugin('wikinote')) die('wikinote plugin not found');

// MenuBar & SideBar
$menu = exist_plugin_convert('menu') ? do_plugin_convert('menu') : '';
$side = exist_plugin_convert('side') ? do_plugin_convert('side') : '';

// wikinote plugin
$wikinote = new PluginWikinote();

// Background color
global $rule_page, $whatsdeleted, $interwiki;
$specialpages = array(
	$help_page,
	$rule_page,
	$whatsnew,
	$whatsdeleted,
	$interwiki
);
$background = (empty($vars['page']) || $wikinote->is_notepage() || in_array($vars['page'], $specialpages)) ?
	' class="specialbg"' : '';

// Login
$login = '';
if (exist_plugin('monobook_login')) {
 	do_plugin_init('monobook_login');
 	$login = plugin_monobook_login_inline();
}

// Navigation tab
$navigation_tab = plugin_monobook_navigation($wikinote, $tabs, $background);

// Title
global $plugin;
$display_title = $plugin === 'read' ? $wikinote->get_title($vars['page']) : $title;

// relink.inc.php
if ($enable_relink === TRUE && exist_plugin_convert('relink')) {
	$body = plugin_relink($body);
	$menu = plugin_relink($menu);
	$side = plugin_relink($side);
	$navigation_tab = plugin_relink($navigation_tab);
}

// Footer
$lastmodified = empty($lastmodified) ? '' : '<li id="lastmod">Last-modified: ' . $lastmodified . '</li>';
$siteadmin = ! empty($modifierlink) && ! empty($modifier) ?
	'<li>Site admin: <a href="' . $modifierlink . '">' . $modifier . '</a></li>' : '';
$footer_counter = $enable_footer_counter && exist_plugin_convert('counter') && plugin_counter_inline() ?
	'<li>This page has been accessed ' . number_format(plugin_counter_inline()) . ' times.</li>' : '';

// ------------------------------------------------------------
// Output

// HTTP headers
pkwk_common_headers();
header('Cache-control: no-cache');
header('Pragma: no-cache');
header('Content-Type: text/html; charset=' . CONTENT_CHARSET);

// HTML DTD
if (isset($pkwk_dtd)) {
	$meta_content_type = pkwk_output_dtd($pkwk_dtd);
} else {
	$meta_content_type = pkwk_output_dtd();
}
?>

<head>
 <?php echo $meta_content_type ?>
<?php if ($nofollow || ! $is_read)  { ?> <meta name="robots" content="NOINDEX,NOFOLLOW" /><?php } ?>
<?php if (PKWK_ALLOW_JAVASCRIPT && isset($javascript)) { ?> <meta http-equiv="Content-Script-Type" content="text/javascript" /><?php } ?>
 <title><?php echo $display_title ?> - <?php echo $page_title ?></title>
<?php if ($favicon) echo ' <link rel="shortcut icon" href="' . IMAGE_DIR . $favicon . '" type="image/x-icon" />' ?>
 <link rel="stylesheet" type="text/css" media="screen" href="<?php echo SKIN_DIR ?>monobook.css" />
<?php if ($side) echo ' <link rel="stylesheet" type="text/css" media="screen" href="' . SKIN_DIR . 'monobook.threecolumn.css" />' . "\n" ?>
 <link rel="stylesheet" type="text/css" media="print" href="<?php echo SKIN_DIR ?>monobook.print.css" />
 <link rel="alternate" type="application/rss+xml" title="RSS" href="<?php echo $_LINK['rss'] ?>" />
<?php echo $head_tag ?>
</head>
<body>
<div id="globalWrapper">
 <div id="menubar"><?php echo $menu ?></div>
 <div id="mainColumnWrapper">
  <div id="main-column">
   <?php echo $navigation_tab ?>
   <div id="content"<?php echo $background ?>>
    <h1 class="firstHeading"><?php echo $display_title ?></h1><div id="contentSub"></div>
    <?php echo $body ?><?php echo $notes ?>
   </div>
  </div>
 </div>
 <?php if($side) echo '<div id="sidebar">' . $side . '</div>' ?>
 <div style="clear:both;height:1em;"></div>
 <div id="logo"><a href="<?php echo get_script_uri() ?>" style="background-image: url(<?php echo IMAGE_DIR . $logo ?>);"></a></div>
 <div id="personal"><ul><?php echo $login ?></ul></div>
 <div id="footer">
     <?php echo $lastmodified ?>
     Owner: <a href="<?php echo $modifierlink ?>"><?php echo $modifier ?></a>
     &nbsp;&nbsp;&nbsp;HTML convert time: <?php echo elapsedtime() ?> sec.
     <p>
         <?php echo "Powered by " . S_COPYRIGHT ?>
         |&nbsp;<a href="https://ja.osdn.net/projects/pukibook/">Monobook for PukiWiki</a>
         &nbsp;|&nbsp;PHP: <?php echo PHP_VERSION ?>
     </p>
 <!-- <div id="footer">
      <div id="f-officialico">
      <a href="http://pukiwiki.sourceforge.jp/"><img src="<?php echo IMAGE_DIR ?>b_pukiwiki.official.png" alt="PukiWiki-official" /></a>
      </div>
      <div id="f-officialdevico">
      <a href="http://pukiwiki.sourceforge.jp/dev/"><img src="<?php echo IMAGE_DIR ?>b_pukiwiki.dev.png" alt="PukiWiki-dev" /></a>
      </div>
      <div id="f-list">
      <ul><?php echo $lastmodified . $siteadmin . $footer_counter ?>
      <li>convert time: <?php echo function_exists('elapsedtime') ? elapsedtime() : $taketime ?> sec</li>
      <li>Powered by PukiWiki</li>
      <li><a href="https://ja.osdn.net/projects/pukibook/">Monobook for PukiWiki</a></li>
      <li><a href="https://web.archive.org/web/20090214152658/http://www.luntf.com/">Monobook for PukiWiki</a></li>
      </ul>
      </div>
      <div style="clear:both;"></div>
      </div> -->
 </div>
</body>
</html>
