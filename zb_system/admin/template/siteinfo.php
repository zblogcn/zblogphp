<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台管理显示网站信息模板.
 *
 * 由 Admin_SiteInfo() 备好数据后 include，输出内容与原函数逐字一致。
 * 可用变量：$zbp、$statistic_html、$updateinfo_html、$thanks_html
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['info_intro'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_SiteInfo_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2">';

echo '<table class="tableFull tableBorder table_striped table_hover" id="tbStatistic"><tr><th colspan="4"  scope="col"><i class="icon-info-circle-fill"></i>&nbsp;' . $zbp->lang['msg']['site_analyze'];
if ($zbp->CheckRights('root')) {
    echo '&nbsp;&nbsp;<a href="javascript:statistic(\'' . BuildSafeCmdURL('act=misc&type=statistic&forced=1') . '\');" id="statistic"><i class="icon-arrow-repeat" style="font-size:small; margin-right: 0.2em;"  alt="' . $zbp->lang['msg']['refresh_cache'] . '" title="' . $zbp->lang['msg']['refresh_cache'] . '"></i><small>' . $zbp->lang['msg']['refresh_cache'] . '</small>' . '</a>';
}
echo ' </th></tr>';

echo $statistic_html;

echo '</table>';

echo '<table class="tableFull tableBorder table_striped table_hover" id="tbUpdateInfo"><tr><th><i class="icon-flower2"></i>&nbsp;' . $zbp->lang['msg']['latest_news'];
if ($zbp->CheckRights('root')) {
    echo '&nbsp;&nbsp;<a href="javascript:updateinfo(\'' . BuildSafeCmdURL('act=misc&type=updateinfo') . '\');"><i class="icon-arrow-repeat" style="font-size:small; margin-right: 0.2em;" alt="' . $zbp->lang['msg']['refresh'] . '" title="' . $zbp->lang['msg']['refresh'] . '"></i><small>' . $zbp->lang['msg']['refresh'] . '</small></a>';
}
echo ' </th></tr>';

echo $updateinfo_html;

echo '</table>';

echo '</div>';

echo $thanks_html;
echo '<script>ActiveTopMenu("topmenu1");</script>';
echo '<script>AddHeaderFontIcon("icon-house-door-fill");</script>';
