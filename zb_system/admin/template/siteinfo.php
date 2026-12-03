<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台首页（仪表盘）模板.
 *
 * 由 Admin_SiteInfo() 准备数据后 include，变量与重构前保持一致。
 * 依赖变量：$zbp、$statistic_html、$updateinfo_html、$thanks_html
 *
 * 结构契约（勿改）：
 *   #tbStatistic / #tbUpdateInfo 必须保留「首行 tr 作为表头、其余行平铺」的结构，
 *   c_admin_js_add.php 的 statistic()/updateinfo() 依赖
 *   `#tbStatistic tr:first ~ tr` 与 `#tbStatistic tr:first` 做增量替换。
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

$stat_cards = array(
    array('label' => $zbp->lang['msg']['all_artiles'], 'value' => (int) ($zbp->cache->all_article_nums ?? 0), 'icon' => 'icon-stickies'),
    array('label' => $zbp->lang['msg']['all_pages'], 'value' => (int) ($zbp->cache->all_page_nums ?? 0), 'icon' => 'icon-file-earmark-text'),
    array('label' => $zbp->lang['msg']['all_categorys'], 'value' => (int) ($zbp->cache->all_category_nums ?? 0), 'icon' => 'icon-folder-fill'),
    array('label' => $zbp->lang['msg']['all_tags'], 'value' => (int) ($zbp->cache->all_tag_nums ?? 0), 'icon' => 'icon-tags-fill'),
    array('label' => $zbp->lang['msg']['all_comments'], 'value' => (int) ($zbp->cache->all_comment_nums ?? 0), 'icon' => 'icon-chat-text-fill'),
    array('label' => $zbp->lang['msg']['all_members'], 'value' => (int) ($zbp->cache->all_member_nums ?? 0), 'icon' => 'icon-people-fill'),
);

echo '<div class="divHeader">' . $zbp->lang['msg']['info_intro'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_SiteInfo_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2">';

// 概览数据卡
echo '<div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">';
foreach ($stat_cards as $card) {
    echo '<div class="card">';
    echo '<div class="flex items-center gap-3 px-4 py-3">';
    echo '<span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary"><i class="' . $card['icon'] . '"></i></span>';
    echo '<div class="min-w-0 leading-tight">';
    echo '<div class="truncate text-xs text-muted-foreground">' . $card['label'] . '</div>';
    echo '<div class="text-lg font-semibold tabular-nums">' . $card['value'] . '</div>';
    echo '</div></div></div>';
}
echo '</div>';

// 网站信息
echo '<div class="card">';
echo '<div class="overflow-x-auto">';
echo '<table class="tableFull tableBorder table_striped table_hover" id="tbStatistic"><tr><th colspan="4" scope="col"><i class="icon-info-circle-fill"></i>&nbsp;' . $zbp->lang['msg']['site_analyze'];
if ($zbp->CheckRights('root')) {
    echo '&nbsp;&nbsp;<a href="javascript:statistic(\'' . BuildSafeCmdURL('act=misc&type=statistic&forced=1') . '\');" id="statistic" class="inline-flex items-center gap-1 text-xs font-normal text-muted-foreground hover:text-primary"><i class="icon-arrow-repeat" alt="' . $zbp->lang['msg']['refresh_cache'] . '" title="' . $zbp->lang['msg']['refresh_cache'] . '"></i><small>' . $zbp->lang['msg']['refresh_cache'] . '</small></a>';
}
echo '</th></tr>';
echo $statistic_html;
echo '</table>';
echo '</div></div>';

// 最新动态
echo '<div class="card">';
echo '<div class="overflow-x-auto">';
echo '<table class="tableFull tableBorder table_striped table_hover" id="tbUpdateInfo"><tr><th><i class="icon-flower2"></i>&nbsp;' . $zbp->lang['msg']['latest_news'];
if ($zbp->CheckRights('root')) {
    echo '&nbsp;&nbsp;<a href="javascript:updateinfo(\'' . BuildSafeCmdURL('act=misc&type=updateinfo') . '\');" class="inline-flex items-center gap-1 text-xs font-normal text-muted-foreground hover:text-primary"><i class="icon-arrow-repeat" alt="' . $zbp->lang['msg']['refresh'] . '" title="' . $zbp->lang['msg']['refresh'] . '"></i><small>' . $zbp->lang['msg']['refresh'] . '</small></a>';
}
echo '</th></tr>';
echo $updateinfo_html;
echo '</table>';
echo '</div></div>';

// 致谢
echo '<div class="card"><div class="overflow-x-auto">' . $thanks_html . '</div></div>';

echo '</div>';

echo '<script>ActiveTopMenu("topmenu1");</script>';
echo '<script>AddHeaderFontIcon("icon-house-door-fill");</script>';