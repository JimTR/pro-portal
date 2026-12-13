<?php
/***************************************************************
 * ProPortal
 * Copyright � 2010 ProMyBB, updated 2026 for MyBB 1.8 / PHP 8+, updated 2026 for MyBB 1.8 / PHP 8+, All Rights Reserved
 *
 * Website: http://www.promybb.com/
 * License: http://creativecommons.org/licenses/by-nc-sa/3.0/
 ***************************************************************/

// Disallow direct access to this file for security reasons
if(!defined("IN_MYBB"))
{
	die("Direct initialization of this file is not allowed.<br /><br />Please make sure IN_MYBB is defined.");
}

$page->add_breadcrumb_item($lang->portal_info, "index.php?module=portal/info");

$plugins->run_hooks("admin_portal_info_begin");

if(!$mybb->input['action'])
{
	$plugins->run_hooks("admin_portal_info_start");
	
	$page->output_header($lang->portal_info);
	
	$sub_tabs['portal_info'] = array(
		'title' => $lang->portal_info,
		'link' => "index.php?module=portal/info",
		'description' => $lang->portal_info_description
	);

	$page->output_nav_tabs($sub_tabs, 'portal_info');
	
	// Get the number of blocks
	$query = $db->simple_select("portal_blocks", "COUNT(id) AS numblocks");
	$blocksnum = my_number_format($db->fetch_field($query, "numblocks"));
	
	// Get the number of enabled blocks
	$query = $db->simple_select("portal_blocks", "COUNT(id) AS numblocks", "enabled='1'");
	$activeblocksnum = my_number_format($db->fetch_field($query, "numblocks"));
	
	// Get the number of disabled blocks
	$passiveblocksnum = $blocksnum - $activeblocksnum;
	
	// Get the number of left sided blocks
	$query = $db->simple_select("portal_blocks", "COUNT(id) AS numblocks", "zone='0'");
	$leftblocksnum = my_number_format($db->fetch_field($query, "numblocks"));
	
	// Get the number of centered blocks
	$query = $db->simple_select("portal_blocks", "COUNT(id) AS numblocks", "zone='1'");
	$centerblocksnum = my_number_format($db->fetch_field($query, "numblocks"));
	
	// Get the number of right sided blocks
	$rightblocksnum = $blocksnum - ($leftblocksnum + $centerblocksnum);
	
	// Description box
	echo '<div class="success_message" style="margin-bottom: 15px; padding: 12px 15px; background: #f0f7fc; border: 1px solid #b8d4e8; border-radius: 3px;">
		<strong style="font-size: 14px; color: #1a5276;">Welcome to ProPortal</strong>
		<p style="margin: 8px 0 0 0; line-height: 1.5;">Thank you for downloading ProPortal.</p>
		<p style="margin: 6px 0 0 0; line-height: 1.5;">ProPortal is a powerful portal extension for MyBB. It provides an advanced blocks system, PHP-powered blocks, custom blocks, page management, and more.</p>
		<p style="margin: 6px 0 0 0; line-height: 1.5;">This package has been updated and maintained so that it can run properly on modern MyBB 1.8.x installations and current PHP versions (PHP 8.0+).</p>
	</div>';

	$table = new Table;
	/*$table->construct_header($lang->portal_information, array('width' => '100%', 'colspan' => '4'));*/
	
	$table->construct_cell("<strong>{$lang->portal_version}</strong>", array('width' => '25%'));
	$table->construct_cell("1.0 <span style=\"color:#666;font-size:11px;\">(Updated 2026)</span>", array('width' => '25%'));
	$table->construct_cell("<strong>{$lang->portal_publishdate}</strong>", array('width' => '25%'));
	$table->construct_cell("19.01.2010", array('width' => '25%'));
	$table->construct_row();
	
	$table->construct_cell("<strong>{$lang->portal_blocksnum}</strong>", array('width' => '25%'));
	$table->construct_cell("{$blocksnum}", array('width' => '25%'));	
	$table->construct_cell("<strong>{$lang->portal_activeblocksnum}</strong>", array('width' => '25%'));
	$table->construct_cell("{$activeblocksnum}", array('width' => '25%'));
	$table->construct_row();
	
	$table->construct_cell("<strong>{$lang->portal_passiveblocksnum}</strong>", array('width' => '25%'));
	$table->construct_cell("{$passiveblocksnum}", array('width' => '25%'));	
	$table->construct_cell("<strong>{$lang->portal_leftsidenum}</strong>", array('width' => '25%'));
	$table->construct_cell("{$leftblocksnum}", array('width' => '25%'));
	$table->construct_row();
	
	$table->construct_cell("<strong>{$lang->portal_centernum}</strong>", array('width' => '25%'));
	$table->construct_cell("{$centerblocksnum}", array('width' => '25%'));	
	$table->construct_cell("<strong>{$lang->portal_rightsidenum}</strong>", array('width' => '25%'));
	$table->construct_cell("{$rightblocksnum}", array('width' => '25%'));
	$table->construct_row();
	
	$table->output($lang->portal_information);

	// Credits & Update Information
	$table = new Table;
	$table->construct_cell("<strong>Update Date</strong>", array('width' => '25%'));
	$table->construct_cell("Wednesday, 09 September 2026, 11:00 AM", array('width' => '75%', 'colspan' => 3));
	$table->construct_row();

	$table->construct_cell("<strong>Original Author</strong>", array('width' => '25%'));
	$table->construct_cell("<a href=\"https://community.mybb.com/user-2975.html\" target=\"_blank\" style=\"font-weight:bold; color:#1a5276; text-decoration:none;\">DragonFever</a> &nbsp;|&nbsp; <a href=\"https://community.mybb.com/thread-63463.html\" target=\"_blank\" style=\"font-size:11px;\">visit thread (Thread Closed)</a> &nbsp;<a href=\"https://community.mybb.com/thread-63150.html\" target=\"_blank\" style=\"font-size:11px;\">and this</a>", array('width' => '75%', 'colspan' => 3));
	$table->construct_row();

	$table->construct_cell("<strong>Mirror / Cleanup</strong>", array('width' => '25%'));
	$table->construct_cell("<a href=\"https://community.mybb.com/user-20768.html\" target=\"_blank\" style=\"font-weight:bold; color:#1a5276; text-decoration:none;\">Steven</a> &nbsp;|&nbsp; <a href=\"https://community.mybb.com/thread-88552.html\" target=\"_blank\" style=\"font-size:11px;\">visit thread</a>", array('width' => '75%', 'colspan' => 3));
	$table->construct_row();

	$table->construct_cell("<strong>Author / Contributor</strong>", array('width' => '25%'));
	$table->construct_cell("<a href=\"https://community.mybb.com/user-8020.html\" target=\"_blank\" style=\"font-weight:bold; color:#1a5276; text-decoration:none;\">pavemen</a>", array('width' => '75%', 'colspan' => 3));
	$table->construct_row();

	$table->construct_cell("<strong>Author / Maintainer</strong>", array('width' => '25%'));
	$table->construct_cell("<a href=\"https://community.mybb.com/user-22201.html\" target=\"_blank\" style=\"font-weight:bold; color:#1a5276; text-decoration:none;\">Terzier</a>", array('width' => '75%', 'colspan' => 3));
	$table->construct_row();

	$table->construct_cell("<strong>Contribution</strong>", array('width' => '25%'));
	$table->construct_cell('
<form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_blank" style="margin:0; display:inline-flex; align-items:center; gap:8px; flex-wrap:wrap;">
	<input type="hidden" name="cmd" value="_xclick" />
	<input type="hidden" name="business" value="terziersampurno@gmail.com" />
	<input type="hidden" name="item_name" value="ProPortal Donation" />
	<input type="hidden" name="currency_code" value="USD" />
	<label style="font-size:12px; color:#333;">Amount (USD):</label>
	<input type="number" name="amount" value="10.00" min="1" step="0.01" style="width:80px; padding:5px 8px; border:1px solid #ccc; border-radius:3px; font-size:13px;" />
	<button type="submit" style="background:#0070ba; color:#fff; font-weight:bold; font-size:13px; padding:6px 14px; border:none; border-radius:4px; cursor:pointer; box-shadow:0 1px 3px rgba(0,0,0,0.2);">
		<img src="https://www.paypalobjects.com/webstatic/icon/pp258.png" alt="PayPal" style="height:16px; vertical-align:middle; margin-right:6px;" /> Donate via PayPal
	</button>
</form>
<br /><span style="font-size:11px; color:#666; margin-top:6px; display:inline-block;">Please consider contributing to support the maintenance of this and other classic plugins.</span>
', array('width' => '75%', 'colspan' => 3));
	$table->construct_row();

	$table->output("Credits &amp; Update Information");

	$table = new Table;
	$changelog_html = "<div style=\"line-height:1.55; font-size:13px;\">"
		."<p style=\"margin:0 0 10px 0;\"><strong>Version 1.0 (Updated 2026)</strong> - Maintenance release for MyBB 1.8.x &amp; PHP 8+</p>"
		."<ul style=\"margin:0 0 8px 18px; padding:0;\">"
		."<li><strong>PHP 8+ compatibility</strong> - removed deprecated <code>eregi()</code>; safer block includes.</li>"
		."<li><strong>Installer fix</strong> - load <code>DB_Base</code> correctly for modern MyBB.</li>"
		."<li><strong>Security hardening</strong> - sanitize block filenames, <code>intval</code> on IDs/groups, login via MyBB core (<code>member.php</code>).</li>"
		."<li><strong>Visibility queries</strong> - <code>REGEXP</code> replaced with <code>FIND_IN_SET</code>.</li>"
		."<li><strong>Newsticker</strong> - Breaking News (typewriter / horizontal / vertical / marquee), FID filter, on/off, min 15s, pause on hover.</li>"
		."<li><strong>Blocks</strong> - <code>getnew</code> &amp; <code>getdaily</code> styled like other ProPortal blocks.</li>"
		."<li><strong>Announcements</strong> - print/send links updated (text / Font Awesome friendly).</li>"
		."<li><strong>Responsive layout</strong> - <code>proportal-responsive.css</code>; flex templates for new installs.</li>"
		."<li><strong>Font Awesome 6</strong> - icons where applicable (CDN).</li>"
		."<li><strong>Credits panel</strong> - authors, threads, PayPal form, maintainer links.</li>"
		."<li><strong>Copyright footer</strong> - auto year via <code>date(\"Y\")</code>.</li>"
		."</ul></div>";
	$table->construct_cell($changelog_html, array("colspan" => 4));
	$table->construct_row();
	$table->output("Changelog / What Changed");

	$table = new Table;
	$future_html = "<div style=\"line-height:1.55; font-size:13px;\">"
		."<p style=\"margin:0 0 8px 0;\"><strong>Suggested future work (PR / roadmap)</strong></p>"
		."<ul style=\"margin:0 0 10px 18px; padding:0;\">"
		."<li>Full CSRF <code>verify_post_check</code> on every admin form action.</li>"
		."<li>Deeper XSS review for custom HTML/PHP blocks (admin-trusted content).</li>"
		."<li>Safer alternatives to remaining legacy <code>eval()</code> template usage.</li>"
		."<li>One-click ACP re-import of <code>proportal_templates.xml</code>.</li>"
		."<li>Optional vanilla-JS newsticker (no jQuery dependency).</li>"
		."<li>More block presets with shared styling.</li>"
		."<li>Clear docs: module install vs classic plugin activation.</li>"
		."</ul>"
		."<p style=\"margin:0 0 8px 0;\"><strong>Known limitations</strong></p>"
		."<ul style=\"margin:0 0 0 18px; padding:0;\">"
		."<li>Module architecture (<code>portal.php</code> + admin), not a pure <code>inc/plugins</code> plugin.</li>"
		."<li>Existing sites need template DB update (or CSS fallback) for full flex layout.</li>"
		."<li>Custom PHP blocks require trusted admins only.</li>"
		."<li>Legacy ProMyBB news feed may be offline (empty Latest News).</li>"
		."</ul></div>";
	$table->construct_cell($future_html, array("colspan" => 4));
	$table->construct_row();
	$table->output("Roadmap &amp; Known Limitations");

	$table = new Table;
	$cmp_html = "<div style=\"line-height:1.55; font-size:13px;\">"
		."<p style=\"margin:0 0 10px 0;\">Rough comparison with typical portal solutions on "
		."<a href=\"https://community.mybb.com/\" target=\"_blank\">community.mybb.com</a>. Not an official ranking.</p>"
		."<table width=\"100%\" cellpadding=\"6\" cellspacing=\"0\" style=\"border-collapse:collapse; font-size:12px;\">"
		."<tr style=\"background:#e8f0f8;\">"
		."<th align=\"left\" style=\"border-bottom:1px solid #ccc;\">Aspect</th>"
		."<th align=\"left\" style=\"border-bottom:1px solid #ccc;\">ProPortal (this package)</th>"
		."<th align=\"left\" style=\"border-bottom:1px solid #ccc;\">Typical MyBB portal plugins</th></tr>"
		."<tr><td style=\"border-bottom:1px solid #eee;\"><strong>Architecture</strong></td>"
		."<td style=\"border-bottom:1px solid #eee;\">Standalone module (<code>portal.php</code> + Admin Pro Portal)</td>"
		."<td style=\"border-bottom:1px solid #eee;\">Often <code>inc/plugins</code> + hooks</td></tr>"
		."<tr><td style=\"border-bottom:1px solid #eee;\"><strong>Blocks</strong></td>"
		."<td style=\"border-bottom:1px solid #eee;\">Zones L/C/R, PHP files, custom HTML, group visibility</td>"
		."<td style=\"border-bottom:1px solid #eee;\">Varies; many settings-only</td></tr>"
		."<tr><td style=\"border-bottom:1px solid #eee;\"><strong>Custom pages</strong></td>"
		."<td style=\"border-bottom:1px solid #eee;\">Built-in page management</td>"
		."<td style=\"border-bottom:1px solid #eee;\">Often separate or none</td></tr>"
		."<tr><td style=\"border-bottom:1px solid #eee;\"><strong>Modern PHP / 1.8</strong></td>"
		."<td style=\"border-bottom:1px solid #eee;\">2026 maintenance build</td>"
		."<td style=\"border-bottom:1px solid #eee;\">Many abandoned</td></tr>"
		."<tr><td style=\"border-bottom:1px solid #eee;\"><strong>Responsive</strong></td>"
		."<td style=\"border-bottom:1px solid #eee;\">CSS + flex templates (2026)</td>"
		."<td style=\"border-bottom:1px solid #eee;\">Theme-dependent</td></tr>"
		."<tr><td style=\"border-bottom:1px solid #eee;\"><strong>Pros</strong></td>"
		."<td style=\"border-bottom:1px solid #eee;\">Flexible blocks, pages, newsticker, PHP 8 ready</td>"
		."<td style=\"border-bottom:1px solid #eee;\">Simpler activate when maintained</td></tr>"
		."<tr><td><strong>Cons</strong></td>"
		."<td>Legacy weight; template sync; not core portal</td>"
		."<td>Often unmaintained; fewer advanced features</td></tr>"
		."</table>"
		."<p style=\"margin:10px 0 0 0; font-size:11px; color:#666;\">"
		."Pick ProPortal for a full block/page system; pick smaller plugins for a lightweight homepage.</p></div>";
	$table->construct_cell($cmp_html, array("colspan" => 4));
	$table->construct_row();
	$table->output("Compared to Similar MyBB Portal Solutions");


	
	$table = new Table;
	
	require_once MYBB_ROOT."inc/class_feedparser.php";
	$feed_parser = new FeedParser();
	$feed_parser->parse_feed("http://www.promybb.com/latest_news.php");
	
	if($feed_parser->error == '')
	{
		foreach($feed_parser->items as $item)
		{
			if($item['date_timestamp'])
			{
				$stamp = my_date($mybb->settings['dateformat'], $item['date_timestamp']).", ".my_date($mybb->settings['timeformat'], $item['date_timestamp']);
			}
			else
			{
				$stamp = '';
			}
			
			$content = $item['description'];
			
			$news .= "<p><span style=\"font-size: 16px;\"><strong>".$item['title']."</strong></span><br />{$stamp}<br /><br />{$content}<strong><br /><br /><a href=\"{$item['link']}\" target=\"_blank\">&raquo; {$lang->portal_read_more}</a></strong></p><hr />";
		}
	}
	
	$table->construct_cell("<div style='height: 200px; overflow: auto;'>{$news}</div>");
	$table->construct_row();
	
	$table->output($lang->portal_latest_news);
	
	$page->output_footer();
}

?>