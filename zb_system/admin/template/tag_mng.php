<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台标签管理模板.
 *
 * 由 Admin_TagMng() 备好数据后 include，输出内容与原函数逐字一致（表格外包一层 table-scroll-x）。
 * 可用变量：$zbp、$typetitle、$p、$tableths、$tables
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $typetitle . $zbp->lang['msg']['tag_manage'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_TagMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';

echo '<div id="divMain2">';
echo '<form class="search" id="edit" method="post" action="#">';
echo '<p>' . $zbp->lang['msg']['search'] . ':&nbsp;&nbsp;
    <input name="search" style="width:250px;" type="text" value="" /> &nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" class="button" value="' . $zbp->lang['msg']['submit'] . '"/></p>';
echo '</form>';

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
echo '</p></div>';

echo '<script>ActiveLeftMenu("aTagMng");</script>';
echo '<script>AddHeaderFontIcon("icon-tags-fill");</script>';
echo '<script>$(\'a.order_button\').parent().bind(\'mouseenter mouseleave\', function() {$(this).find(\'a.order_button\').toggleClass(\'element-visibility-hidden\');});</script>';
