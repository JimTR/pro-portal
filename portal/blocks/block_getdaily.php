<?php
/***************************************************************
 * ProPortal - Today's Posts block (search.php?action=getdaily)
 * Styled like other ProPortal blocks (tborder / thead / trow)
 ***************************************************************/

if (!defined("IN_PORTAL")) {
	die("This file cannot be viewed directly!");
}

global $db, $mybb, $lang, $theme, $parser, $expcolimage, $expaltext, $expdisplay, $result_blocks;

$unviewable = get_unviewable_forums();
$unviewwhere = $unviewable ? " AND t.fid NOT IN ($unviewable)" : "";

$today_start = mktime(0, 0, 0, (int)date("n"), (int)date("j"), (int)date("Y"));
$threadlimit = 8;
$altbg = alt_trow();
$threadlist = "";

$query = $db->query("
	SELECT t.tid, t.subject, t.fid, t.dateline, t.replies, t.views, t.uid, t.username
	FROM ".TABLE_PREFIX."threads t
	WHERE t.visible='1' AND t.closed NOT LIKE 'moved|%' AND t.dateline >= '".intval($today_start)."'
	{$unviewwhere}
	ORDER BY t.dateline DESC
	LIMIT ".intval($threadlimit)
);

while($thread = $db->fetch_array($query))
{
	$subject = $parser->parse_badwords($thread['subject']);
	$subject = htmlspecialchars_uni($subject);
	if(my_strlen($subject) > 28)
	{
		$subject = my_substr($subject, 0, 28)."...";
	}
	$link = $mybb->settings['bburl']."/".get_thread_link($thread['tid']);
	$date = my_date($mybb->settings['dateformat'], $thread['dateline']);
	$time = my_date($mybb->settings['timeformat'], $thread['dateline']);

	if($thread['uid'] == 0)
	{
		$poster = htmlspecialchars_uni($thread['username']);
	}
	else
	{
		$poster = build_profile_link(htmlspecialchars_uni($thread['username']), $thread['uid']);
	}

	$threadlist .= "<tr>
		<td class=\"{$altbg}\">
			<strong><a href=\"".htmlspecialchars_uni($link)."\">{$subject}</a></strong>
			<span class=\"smalltext\"><br />
			{$poster}<br />
			{$date} {$time}
			</span>
		</td>
	</tr>";
	$altbg = alt_trow();
}

$more = $mybb->settings['bburl']."/search.php?action=getdaily";

if($threadlist == "")
{
	$threadlist = "<tr><td class=\"{$altbg}\"><span class=\"smalltext\">No posts today.</span></td></tr>";
}

$footer_row = "<tr>
	<td class=\"".alt_trow()."\" align=\"center\">
		<span class=\"smalltext\"><a href=\"".htmlspecialchars_uni($more)."\"><strong><i class=\"fa-solid fa-calendar-day\"></i> View all today's posts</strong></a></span>
	</td>
</tr>";

echo "<table border=\"0\" cellspacing=\"".$theme['borderwidth']."\" cellpadding=\"".$theme['tablespace']."\" class=\"tborder\">
	<tr>
		<td class=\"thead\"><div class=\"expcolimage\"><img src=\"{$theme['imgdir']}/{$expcolimage}\" id=\"block_{$result_blocks['id']}_img\" class=\"expander\" alt=\"{$expaltext}\" title=\"{$expaltext}\" /></div>
		<strong>Today's Posts</strong></td>
	</tr>
	<tbody style=\"{$expdisplay}\" id=\"block_{$result_blocks['id']}_e\">
		{$threadlist}
		{$footer_row}
	</tbody>
</table>";
?>
