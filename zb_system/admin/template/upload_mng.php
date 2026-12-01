<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 *  后台上传附件管理模板.
 *
 * 由 Admin_UploadMng() 备好数据后 include，输出内容与原函数逐字一致（表格外包一层 table-scroll-x）。
 * 可用变量：$zbp、$p、$tableHeaders、$tables
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['upload_manage'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_UploadMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2">';

echo '<form class="search" name="upload" id="upload" method="post" enctype="multipart/form-data" action="' . BuildSafeCmdURL('act=UploadPst') . '">';
echo '<p>' . $zbp->lang['msg']['upload_file'] . ': </p>';
echo '<p><input type="file" name="file" size="60" />&nbsp;&nbsp;';
echo '<label><input type="checkbox" name="auto_rename" checked/>' . $zbp->lang['msg']['auto_rename_uploadfile'] . '</label>&nbsp;&nbsp;';
echo '<input type="submit" class="button" value="' . $zbp->lang['msg']['submit'] . '" onclick="" />&nbsp;&nbsp;';
echo '<input class="button" type="reset" value="' . $zbp->lang['msg']['reset'] . '" /></p>';
echo '</form>';

echo '<div class="table-scroll-x">';
echo '<table border="1" class="tableFull tableBorder tableBorder-thcenter table_hover table_striped">';

echo implode($tableHeaders) . $tables;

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
echo '<script>ActiveLeftMenu("aUploadMng");</script>';
echo '<script>AddHeaderFontIcon("icon-inboxes-fill");</script>';
echo '<script>$(\'a.order_button\').parent().bind(\'mouseenter mouseleave\', function() {$(this).find(\'a.order_button\').toggleClass(\'element-visibility-hidden\');});</script>';
