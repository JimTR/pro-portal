<?php
/**
 * ProPortal Newsticker - based on Mobile-friendly jQuery CSS3 Responsive Ticker
 */
if (!defined("IN_PORTAL") && !defined("IN_MYBB")) {
	die("Direct access not allowed.");
}

if (!function_exists('proportal_build_newsticker')) {
	function proportal_build_newsticker()
	{
		global $db, $mybb, $proportal;

		if (empty($proportal->settings['newsticker_enabled']) || (string)$proportal->settings['newsticker_enabled'] !== '1') {
			return '';
		}

		$fids_raw = isset($proportal->settings['newsticker_fids']) ? $proportal->settings['newsticker_fids'] : '';
		$fid_parts = array_filter(array_map('intval', explode(',', $fids_raw)));
		if (empty($fid_parts)) {
			return '';
		}
		$fids = implode(',', $fid_parts);
		$limit = max(1, min(50, intval(isset($proportal->settings['newsticker_limit']) ? $proportal->settings['newsticker_limit'] : 10)));
		// Minimum 15 seconds between items
		$speed = max(15000, intval(isset($proportal->settings['newsticker_speed']) ? $proportal->settings['newsticker_speed'] : 15000));

		$unviewable = get_unviewable_forums();
		$unviewwhere = $unviewable ? " AND t.fid NOT IN ($unviewable)" : '';

		$query = $db->query("
			SELECT t.tid, t.subject
			FROM " . TABLE_PREFIX . "threads t
			WHERE t.visible='1' AND t.closed NOT LIKE 'moved|%' AND t.fid IN (" . $fids . ")
			{$unviewwhere}
			ORDER BY t.dateline DESC
			LIMIT {$limit}
		");

		$lis = '';
		$first = true;
		while ($row = $db->fetch_array($query)) {
			$subj = htmlspecialchars_uni($row['subject']);
			$link = htmlspecialchars_uni($mybb->settings['bburl'] . '/' . get_thread_link($row['tid']));
			$class = $first ? 'ticker-active' : 'not-active';
			$lis .= '<div class="' . $class . '"><li><span>' . $subj . ' &ndash; <a href="' . $link . '">read more</a></span></li></div>';
			$first = false;
		}
		if ($lis === '') {
			return '';
		}

		$bburl = rtrim($mybb->settings['bburl'], '/');
		$css_url = $bburl . '/portal/ticker/ticker.css';
		$js_url = $bburl . '/portal/ticker/ticker.js';

		// HTML structure matches Mobile-friendly News Ticker demo
		$html = '';
		$html .= '<link rel="stylesheet" type="text/css" href="' . htmlspecialchars_uni($css_url) . '" />';
		$html .= '<div class="ticker-container" id="pp-ticker-container">';
		$html .= '<div class="ticker-caption"><p>Breaking News</p></div>';
		$html .= '<ul>' . $lis . '</ul>';
		$html .= '</div>';
		// jQuery (MyBB usually has it; load if missing) + ticker.js + set speed + pause on hover already in ticker.js
		$html .= '<script type="text/javascript">';
		$html .= 'window.ppTickerSpeed = ' . intval($speed) . ';';
		$html .= '(function(){';
		$html .= 'function loadTicker(){';
		$html .= 'if(typeof jQuery==="undefined"){var s=document.createElement("script");s.src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js";s.onload=function(){loadTickerJs();};document.head.appendChild(s);}else{loadTickerJs();}';
		$html .= '}';
		$html .= 'function loadTickerJs(){';
		$html .= 'if(window.ppTickerLoaded)return;window.ppTickerLoaded=true;';
		$html .= 'var s=document.createElement("script");s.src="' . htmlspecialchars_uni($js_url) . '";document.head.appendChild(s);';
		$html .= '}';
		$html .= 'if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",loadTicker);}else{loadTicker();}';
		$html .= '})();';
		$html .= '</script>';

		return $html;
	}
}
