<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台插件管理模板.
 *
 * 由 Admin_PluginMng() 备好数据后 include，输出内容与原函数逐字一致（表格外包一层 table-scroll-x）。
 * 可用变量：$zbp、$allplugins、$plugins
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['plugin_manage'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_PluginMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2">';

echo '<div class="table-scroll-x">';
echo '<table border="1" class="tableFull tableBorder tableBorder-thcenter table_hover table_striped plugin-list">';
echo '<tr>

    <th></th>
    <th>' . $zbp->lang['msg']['name'] . '</th>
    <th>' . $zbp->lang['msg']['author'] . '</th>
    <th>' . $zbp->lang['msg']['date'] . '</th>
    <th></th>
    </tr>';

foreach ($plugins as $plugin) {
    echo '<tr>';
    echo '<td class="td5 tdCenter' . ($plugin->type == 'plugin' ? ' plugin' : '') . ($plugin->IsUsed() ? ' plugin-on' : '') . '" data-pluginid="' . htmlspecialchars($plugin->id) . '"><img ' . ($plugin->IsUsed() ? '' : 'style="opacity:0.2"') . ' src="' . $plugin->GetLogo() . '" alt="" width="32" height="32" /></td>';
    echo '<td class="td25"><span class="plugin-note" title="' . htmlspecialchars($plugin->note) . '">' . htmlspecialchars($plugin->name) . ' ' . htmlspecialchars($plugin->version) . '</span></td>';
    echo '<td class="td20"><a href="' . htmlspecialchars($plugin->author_url) . '" target="_blank">' . htmlspecialchars($plugin->author_name) . '</a></td>';
    echo '<td class="td20">' . htmlspecialchars($plugin->modified) . '</td>';
    echo '<td class="td10 tdCenter">';

    if ($plugin->type == 'plugin') {
        if ($plugin->IsUsed()) {
            echo '<a href="' . BuildSafeCmdURL('act=PluginDis&amp;name=' . htmlspecialchars($plugin->id)) . '" title="' . $zbp->lang['msg']['disable'] . '" class="btn-icon btn-disable" data-pluginid="' . htmlspecialchars($plugin->id) . '"><i class="icon-cancel on"></i></a>';
            echo '&nbsp;&nbsp;&nbsp;&nbsp;';
        } else {
            echo '<a href="' . BuildSafeCmdURL('act=PluginEnb&amp;name=' . htmlspecialchars($plugin->id)) . '" title="' . $zbp->lang['msg']['enable'] . '" class="btn-icon btn-enable" data-pluginid="' . htmlspecialchars($plugin->id) . '"><i class="icon-power off"></i></a>';
        }
    }

    if ($plugin->IsUsed() && $plugin->CanManage()) {
        echo '<a href="' . $plugin->GetManageUrl() . '" title="' . $zbp->lang['msg']['manage'] . '" class="btn-icon btn-manage" data-pluginid="' . htmlspecialchars($plugin->id) . '"><i class="icon-tools"></i></a>';
    }

    echo '</td>';

    echo '</tr>';
}
echo '</table>';
echo '</div>';
echo '</div>';
echo '<script>ActiveLeftMenu("aPluginMng");';
echo 'AddHeaderFontIcon("icon-puzzle-fill"); $(".plugin-note").tooltip();</script>';
