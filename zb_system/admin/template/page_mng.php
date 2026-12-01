<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台页面管理模板.
 *
 * 由 Admin_PageMng() 备好数据后 include，输出内容与原函数逐字一致（表格外包一层 table-scroll-x）。
 * 可用变量：$zbp、$p、$tableths、$tables
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['page_manage'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_PageMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2">';
echo '<!--<form class="search" id="search" method="post" action="#"></form>-->';

echo '<form method="post" action="' . $zbp->host . 'zb_system/cmd.php?act=PostBat&type=' . ZC_POST_TYPE_PAGE . '">';
echo '<div class="table-scroll-x">';
echo '<table border="1" class="tableFull tableBorder tableBorder-thcenter table_hover table_striped">';

echo implode($tableths) . $tables;

echo '</table>';
echo '</div>';
echo '<hr/><p class="pagebar">';
foreach ($p->Buttons as $key => $value) {
    if ($p->PageNow == $key) {
        echo '<span class="now-page">' . $key . '</span>&nbsp;&nbsp;';
    } else {
        echo '<a href="' . $value . '">' . $key . '</a>&nbsp;&nbsp;';
    }
}
if ($zbp->CheckRights('PostBat') && $zbp->option['ZC_POST_BATCH_DELETE']) {
    echo '<input  style="float:right;" type="submit" name="all_del" onclick="return window.confirm(\'' . str_replace(array('"', '\''), '', $zbp->lang['msg']['confirm_operating']) . '\');" value="' . $zbp->lang['msg']['all_del'] . '">';
}
echo '</p><form></div>';
echo '<script>ActiveLeftMenu("aPageMng");</script>';
echo '<script>AddHeaderFontIcon("icon-stickies-fill");</script>';
echo '<script>$(\'a.order_button\').parent().bind(\'mouseenter mouseleave\', function() {$(this).find(\'a.order_button\').toggleClass(\'element-visibility-hidden\');});</script>';
