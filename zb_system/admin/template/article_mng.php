<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台文章管理模板.
 *
 * 由 Admin_ArticleMng() 备好数据后 include，输出内容与原函数逐字一致。
 * 可用变量：$zbp、$p、$tableths、$tables
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['article_manage'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_ArticleMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2">';
echo '<form class="search" id="search" method="post" action="#">';

echo '<p>' . $zbp->lang['msg']['search'] . ':&nbsp;&nbsp;' . $zbp->lang['msg']['category'] . ' <select class="edit" size="1" name="category" style="width:140px;" ><option value="">' . $zbp->lang['msg']['any'] . '</option>';
foreach ($zbp->categoriesbyorder as $id => $cate) {
    echo '<option value="' . $cate->ID . '">' . $cate->SymbolName . '</option>';
}
echo '</select>&nbsp;&nbsp;&nbsp;&nbsp;' . $zbp->lang['msg']['type'] . ' <select class="edit" size="1" name="status" style="width:100px;" ><option value="">' . $zbp->lang['msg']['any'] . '</option> <option value="0" >' . $zbp->lang['post_status_name']['0'] . '</option><option value="1" >' . $zbp->lang['post_status_name']['1'] . '</option><option value="2" >' . $zbp->lang['post_status_name']['2'] . '</option></select>&nbsp;&nbsp;&nbsp;&nbsp;
    <label><input type="checkbox" name="istop" value="True"/>&nbsp;' . $zbp->lang['msg']['top'] . '</label>&nbsp;&nbsp;&nbsp;&nbsp;
    <input name="search" style="width:250px;" type="text" value="" /> &nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" class="button" value="' . $zbp->lang['msg']['submit'] . '"/></p>';
echo '</form>';

echo '<form method="post" action="' . $zbp->host . 'zb_system/cmd.php?act=PostBat&type=' . ZC_POST_TYPE_ARTICLE . '">';
echo '<div class="table-scroll-x">';
echo '<table border="1" class="tableFull tableBorder table_hover table_striped tableBorder-thcenter">';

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
echo '</p></form></div>';
echo '<script>ActiveLeftMenu("aArticleMng");</script>';
echo '<script>AddHeaderFontIcon("icon-stickies");</script>';
echo '<script>$(\'a.order_button\').parent().bind(\'mouseenter mouseleave\', function() {$(this).find(\'a.order_button\').toggleClass(\'element-visibility-hidden\');});</script>';
