<?php
/***************************************************************
 * ProPortal
 * Copyright Â© 2010 ProMyBB, All Rights Reserved
 *
 * Website: http://www.promybb.com/
 * License: http://creativecommons.org/licenses/by-nc-sa/3.0/
 ***************************************************************/

define("IN_MYBB", 1);
define("IN_PORTAL", 1);
define('THIS_SCRIPT', 'portal.php');

// set the path to your forums directory here (without trailing slash)
$forumdir = "./";

// end editing

$change_dir = "./";

if(!@chdir($forumdir) && !empty($forumdir))
{
	if(@is_dir($forumdir))
	{
		$change_dir = $forumdir;
	}
	else
	{
		die("\$forumdir is invalid!");
	}
}

$templatelist = "pro_portal,pro_portal_left,pro_portal_page,pro_portal_right,pro_portal_block,pro_portal_announcement,calendar_mini,calendar_mini_weekrow,calendar_mini_weekrow_day,calendar_mini_weekdayheader, multipage, multipage_nextpage, multipage_page, multipage_page_current";

require_once $change_dir."/global.php";
require_once MYBB_ROOT."inc/functions_post.php";
require_once MYBB_ROOT."inc/functions_user.php";
require_once MYBB_ROOT."inc/class_parser.php";
$parser = new postParser;
require_once MYBB_ROOT."portal/inc/portal.class.php";
$proportal = new ProPortal;

// Dynamic year for copyright footer (auto-updates each year)
$portal_year = date("Y");








// Load portal language phrases
$lang->load("pro_portal");

// Check is portal installed
if(!$db->table_exists("portal_blocks") || !$db->table_exists("portal_pages") || !$db->table_exists("portal_settings"))
{
	error($lang->is_not_installed);
}

// Fetch the current URL
$portal_url = get_current_location();

add_breadcrumb($lang->nav_portal, "portal.php");

$plugins->run_hooks("pro_portal_start");

// Construct portal settings
$options = array(
	"order_by" => "id",
	"order_dir" => "ASC"
);
$query = $db->simple_select("portal_settings", "*", "", $options);
while($setting = $db->fetch_array($query))
{
	$setting['value'] = str_replace("\"", "\\\"", $setting['value']);
	$settings[$setting['name']] = $setting['value'];
}


$proportal->settings = &$settings;

// Newsticker defaults
$pp_nt_defaults = array(
	'newsticker_enabled' => '0',
	'newsticker_mode' => 'horizontal',
	'newsticker_fids' => '2',
	'newsticker_limit' => '10',
	'newsticker_speed' => '15000'
);
foreach($pp_nt_defaults as $k => $v)
{
	if(!isset($settings[$k]))
	{
		$settings[$k] = $v;
	}
}
require_once MYBB_ROOT."portal/inc/newsticker.php";

/**
 * Inject responsive CSS + Font Awesome + layout class (existing installs safe)
 */
function proportal_inject_responsive(&$portal)
{
	global $mybb;
	$bburl = rtrim($mybb->settings['bburl'], '/');
	$css = $bburl . '/portal/css/proportal-responsive.css';
	$fa = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css';

	$head_extra = '<link rel="stylesheet" type="text/css" href="' . htmlspecialchars($css, ENT_QUOTES, 'UTF-8') . '" />'
		. '<link rel="stylesheet" href="' . $fa . '" crossorigin="anonymous" referrerpolicy="no-referrer" />';

	if (stripos($portal, 'proportal-responsive.css') === false) {
		if (stripos($portal, '</head>') !== false) {
			$portal = preg_replace('/<\/head>/i', $head_extra . '</head>', $portal, 1);
		} else {
			$portal = $head_extra . $portal;
		}
	}

	// Mark first full-width layout table for mobile stacking (legacy templates)
	if (stripos($portal, 'pp-portal-layout') === false && stripos($portal, 'pp-layout') === false) {
		$portal = preg_replace(
			'/(<table[^>]*width=["\']100%["\'][^>]*)(>)/i',
			'$1 class="pp-portal-layout"$2',
			$portal,
			1
		);
		// if class already existed on tag, may double - fix simple case
		$portal = str_replace('class="pp-portal-layout" class="', 'class="pp-portal-layout ', $portal);
	}

	return $portal;
}



// Defaults for newsticker if missing (existing installs)
$pp_nt_defaults = array(
	'newsticker_enabled' => '0',
	'newsticker_mode' => 'horizontal',
	'newsticker_fids' => '2',
	'newsticker_limit' => '10',
	'newsticker_speed' => '15000'
);
foreach($pp_nt_defaults as $k => $v)
{
	if(!isset($settings[$k]))
	{
		$settings[$k] = $v;
	}
}


// This allows users to login if the portal is stored offsite or in a different directory
// Login is handled by MyBB core (member.php) for security on modern MyBB/PHP
if(isset($mybb->input['action']) && $mybb->input['action'] == "do_login")
{
	redirect("member.php?action=login");
}

// Define portal-related seo urls
if($mybb->settings['seourls'] == "yes" || ($mybb->settings['seourls'] == "auto" && $_SERVER['SEO_SUPPORT'] == 1))
{
	define('PAGE_URL', "page-{page}.html");
}
else
{
	define('PAGE_URL', "portal.php?pages={page}");
}

// Choosing portal template by column setting
if($proportal->settings['portalcolumns'] == "left"){ $portaltemplate = "pro_portal_left"; }
elseif($proportal->settings['portalcolumns'] == "right"){ $portaltemplate = "pro_portal_right"; }
else{ $portaltemplate = "pro_portal"; }

if($proportal->settings['portalcolumns'] == "left" || $proportal->settings['portalcolumns'] == "both")
{
	// Getting left blocks
	if ($fetch_blocks = $proportal->get_list("SELECT * FROM ".TABLE_PREFIX."portal_blocks WHERE zone='0' AND enabled='1' AND FIND_IN_SET(".$mybb->user['usergroup'].", visible) > 0 ORDER BY position")) {
		foreach ($fetch_blocks as $result_blocks) {
			$title = $result_blocks['title'];
			$file = $result_blocks['file'];
			$content = $result_blocks['content'];
			
			// Collapse block thing
			$expdisplay = '';
			$collapsed_name = "block_{$result_blocks['id']}_c";
			if(isset($collapsed[$collapsed_name]) && $collapsed[$collapsed_name] == "display: show;")
			{
				$expcolimage = "collapse_collapsed.gif";
				$expdisplay = "display: none;";
				$expaltext = "[+]";
			}
			else
			{
				$expcolimage = "collapse.gif";
				$expaltext = "[-]";
			}
			
			if($file != "0"){
				// Security: sanitize block filename (alphanumeric, dash, underscore only)
				$file = preg_replace("/[^a-zA-Z0-9_\-]/", "", (string)$file);
				if($file != "" && file_exists(MYBB_ROOT."portal/blocks/block_".$file.".php")) {
					ob_start();
					include_once(MYBB_ROOT."portal/blocks/block_".$file.".php");
					$content .= ob_get_contents();
					ob_end_clean();
				} else {
					$content = $lang->block_file_missing;
				}
			} else {
				$content = $result_blocks['content'];
			}
			
			if($result_blocks['custom'] == "0"){
				eval("\$leftblocks .= \"".$templates->get("pro_portal_block")."\";");
			} else {
				$leftblocks .= "<div style=\"padding-bottom:".$proportal->settings['horizontalspace']."px;\">".$content."</div>";
			}
		}
	} else {
		$title = $lang->left_block_none;
		$content = $lang->left_block_none_content;
		eval("\$leftblocks = \"".$templates->get("pro_portal_block")."\";");
	}
}

if($proportal->settings['portalcolumns'] == "right" || $proportal->settings['portalcolumns'] == "both")
{
	// Getting right blocks
	if ($fetch_blocks = $proportal->get_list("SELECT * FROM ".TABLE_PREFIX."portal_blocks WHERE zone='2' AND enabled='1' AND FIND_IN_SET(".$mybb->user['usergroup'].", visible) > 0 ORDER BY position")) {
		foreach ($fetch_blocks as $result_blocks) {
			$title = $result_blocks['title'];
			$file = $result_blocks['file'];
			$content = $result_blocks['content'];
			
			// Collapse block thing
			$expdisplay = '';
			$collapsed_name = "block_{$result_blocks['id']}_c";
			if(isset($collapsed[$collapsed_name]) && $collapsed[$collapsed_name] == "display: show;")
			{
				$expcolimage = "collapse_collapsed.gif";
				$expdisplay = "display: none;";
				$expaltext = "[+]";
			}
			else
			{
				$expcolimage = "collapse.gif";
				$expaltext = "[-]";
			}
			
			if($file != "0"){
				// Security: sanitize block filename (alphanumeric, dash, underscore only)
				$file = preg_replace("/[^a-zA-Z0-9_\-]/", "", (string)$file);
				if($file != "" && file_exists(MYBB_ROOT."portal/blocks/block_".$file.".php")) {
					ob_start();
					include_once(MYBB_ROOT."portal/blocks/block_".$file.".php");
					$content .= ob_get_contents();
					ob_end_clean();
				} else {
					$content = $lang->block_file_missing;
				}
			} else {
				$content = $result_blocks['content'];
			}
			
			if($result_blocks['custom'] == "0"){
				eval("\$rightblocks .= \"".$templates->get("pro_portal_block")."\";");
			} else {
				$rightblocks .= "<div style=\"padding-bottom:".$proportal->settings['horizontalspace']."px;\">".$content."</div>";
			}
		}
	} else {
		$title = $lang->right_block_none;
		$content = $lang->right_block_none_content;
		eval("\$rightblocks = \"".$templates->get("pro_portal_block")."\";");
	}
}

// Getting center module
if($mybb->input['pages'])
{
	$pages = isset($mybb->input['pages']) ? $db->escape_string($mybb->input['pages']) : '';
	if($pages === '')
	{
		redirect("portal.php");
	}
	$query = $db->simple_select("portal_pages", "*", "name='{$pages}'");
	$page_data = $db->fetch_array($query);
	if($page_data && $page_data['enabled'] == "1")
	{
		$visible = explode(",", $page_data['visible']);
		if(!in_array($mybb->user['usergroup'], $visible))
		{
			error_no_permission();
		}
		$title = $page_data['title'];
		$content = $page_data['content'];
		die($content);
		add_breadcrumb($title, $proportal->page_url($pages));
		//eval("\$centerblocks .= \"".$templates->get("pro_portal_page")."\";");
		echo $content;
		

	// Newsticker above center content
	$pp_newsticker = proportal_build_newsticker();
	if(!empty($pp_newsticker))
	{
		$newsticker = $pp_newsticker;
		// Only prepend to center if template has no {$newsticker} (legacy)
		// New responsive templates use {$newsticker} above columns
		$centerblocks = (isset($centerblocks) ? $centerblocks : '');
	}

		eval("\$portal = \"".$templates->get($portaltemplate)."\";");
		$portal = $proportal->page_title($portal, $title); // Change page title

		// Normalize ProPortal copyright + remove any duplicate right-side credit
		$portal_year = date("Y");



		$portal = preg_replace(
			'#(<td[^>]*class="smalltext"[^>]*>)\s*(?:<a[^>]*>)?\s*Pro Portal 1\.0.*?</td>#si',
			'$1Pro Portal 1.0 &copy; 2010 DragonFever | Updated '.$portal_year.' <a href="https://community.mybb.com/user-22201.html" target="_blank">Terzier</a></td>',
			$portal
		);
		// Remove leftover duplicate fragments (right-side "Update © YEAR Terzier")
		$portal = preg_replace('#Update\s*(?:&copy;|©)\s*\d{4}\s*Terzier#si', '', $portal);
		$portal = preg_replace('#<td[^>]*>\s*(?:&nbsp;|\s)*Updated?\s*(?:&copy;|©)?\s*\d{4}\s*(?:<a[^>]*>)?Terzier(?:</a>)?\s*</td>#si', '', $portal);

		$plugins->run_hooks("pro_portal_end");
		
	if(!isset($newsticker)) { $newsticker = function_exists('proportal_build_newsticker') ? proportal_build_newsticker() : ''; }
	// Legacy templates: inject ticker + mark layout if needed (new templates already have {$newsticker})
	if(!empty($newsticker) && strpos($portal, 'ticker-container') === false && strpos($portal, 'pp-newsticker') === false)
	{
		$pp_pos = stripos($portal, '<table width="100%"');
		if($pp_pos === false) { $pp_pos = stripos($portal, "class=\"pp-layout\""); }
		if($pp_pos !== false)
		{
			$portal = substr($portal, 0, $pp_pos) . $newsticker . substr($portal, $pp_pos);
		}
	}

	$portal = proportal_inject_responsive($portal);
	output_page($portal);
	} else {
		redirect("portal.php");
	}
}
else
{	
	// Getting center blocks
	if ($fetch_blocks = $proportal->get_list("SELECT * FROM ".TABLE_PREFIX."portal_blocks WHERE zone='1' AND enabled='1' AND FIND_IN_SET(".$mybb->user['usergroup'].", visible) > 0 ORDER BY position")) {
		foreach ($fetch_blocks as $result_blocks) {
			$title = $result_blocks['title'];
			$file = $result_blocks['file'];
			$content = $result_blocks['content'];
			
			// Collapse block thing
			$expdisplay = '';
			$collapsed_name = "block_{$result_blocks['id']}_c";
			if(isset($collapsed[$collapsed_name]) && $collapsed[$collapsed_name] == "display: show;")
			{
				$expcolimage = "collapse_collapsed.gif";
				$expdisplay = "display: none;";
				$expaltext = "[+]";
			}
			else
			{
				$expcolimage = "collapse.gif";
				$expaltext = "[-]";
			}
			
			if($file != "0"){
				// Security: sanitize block filename (alphanumeric, dash, underscore only)
				$file = preg_replace("/[^a-zA-Z0-9_\-]/", "", (string)$file);
				if($file != "" && file_exists(MYBB_ROOT."portal/blocks/block_".$file.".php")) {
					ob_start();
					include_once(MYBB_ROOT."portal/blocks/block_".$file.".php");
					$content .= ob_get_contents();
					ob_end_clean();
				} else {
					$content = $lang->block_file_missing;
				}
			} else {
				$content = $result_blocks['content'];
			}
			
			if($result_blocks['custom'] == "0"){
				eval("\$centerblocks .= \"".$templates->get("pro_portal_block")."\";");
			} else {
				$centerblocks .= "<div style=\"padding-bottom:".$proportal->settings['horizontalspace']."px;\">".$content."</div>";
			}
		}
	} else {
		$title = $lang->center_block_none;
		$content = $lang->center_block_none_content;
		eval("\$centerblocks .= \"".$templates->get("pro_portal_block")."\";");
	}
	

	// Newsticker above center content
	$pp_newsticker = proportal_build_newsticker();
	if(!empty($pp_newsticker))
	{
		$newsticker = $pp_newsticker;
		// Only prepend to center if template has no {$newsticker} (legacy)
		// New responsive templates use {$newsticker} above columns
		$centerblocks = (isset($centerblocks) ? $centerblocks : '');
	}

	eval("\$portal = \"".$templates->get($portaltemplate)."\";");

	// Normalize ProPortal copyright + remove any duplicate right-side credit
	$portal_year = date("Y");



	$portal = preg_replace(
		'#(<td[^>]*class="smalltext"[^>]*>)\s*(?:<a[^>]*>)?\s*Pro Portal 1\.0.*?</td>#si',
		'$1Pro Portal 1.0 &copy; 2010 DragonFever | Updated '.$portal_year.' <a href="https://community.mybb.com/user-22201.html" target="_blank">Terzier</a></td>',
		$portal
	);
	// Remove leftover duplicate fragments (right-side "Update © YEAR Terzier")
	$portal = preg_replace('#Update\s*(?:&copy;|©)\s*\d{4}\s*Terzier#si', '', $portal);
	$portal = preg_replace('#<td[^>]*>\s*(?:&nbsp;|\s)*Updated?\s*(?:&copy;|©)?\s*\d{4}\s*(?:<a[^>]*>)?Terzier(?:</a>)?\s*</td>#si', '', $portal);

	$plugins->run_hooks("pro_portal_end");
	
	
	if(!isset($newsticker)) { $newsticker = function_exists('proportal_build_newsticker') ? proportal_build_newsticker() : ''; }
	// Legacy templates: inject ticker + mark layout if needed (new templates already have {$newsticker})
	if(!empty($newsticker) && strpos($portal, 'ticker-container') === false && strpos($portal, 'pp-newsticker') === false)
	{
		$pp_pos = stripos($portal, '<table width="100%"');
		if($pp_pos === false) { $pp_pos = stripos($portal, "class=\"pp-layout\""); }
		if($pp_pos !== false)
		{
			$portal = substr($portal, 0, $pp_pos) . $newsticker . substr($portal, $pp_pos);
		}
	}

	$portal = proportal_inject_responsive($portal);
	output_page($portal);
}
?>