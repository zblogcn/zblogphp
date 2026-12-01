<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台评论管理模板.
 *
 * 由 Admin_CommentMng() 备好数据后 include，输出内容与原函数逐字一致（表格外包一层 table-scroll-x）。
 * 可用变量：$zbp、$p、$ischecking、$tableths、$tables
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['comment_manage'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_CommentMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2">';

echo '<form class="search" id="search" method="post" action="#">';
echo '<p>' . $zbp->lang['msg']['search'] . '&nbsp;&nbsp;&nbsp;&nbsp;<input name="search" style="width:450px;" type="text" value="" /> &nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" class="button" value="' . $zbp->lang['msg']['submit'] . '"/></p>';
echo '</form>';
echo '<form method="post" action="' . $zbp->host . 'zb_system/cmd.php?act=CommentBat">';
echo '<input type="hidden" name="csrfToken" value="' . $zbp->GetCSRFToken() . '">';

echo '<div class="table-scroll-x">';
echo '<table border="1" class="tableFull tableBorder tableBorder-thcenter table_hover table_striped">';

echo implode($tableths) . $tables;

echo '</table>';
echo '</div>';
echo '<hr/>';

echo '<p style="float:right;">';

if ($ischecking) {
    echo '<input type="submit" name="all_del" onclick="return window.confirm(\'' . str_replace(array('"', '\''), '', $zbp->lang['msg']['confirm_operating']) . '\');"  value="' . $zbp->lang['msg']['all_del'] . '"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
    echo '<input type="submit" name="all_pass"  value="' . $zbp->lang['msg']['all_pass'] . '"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
} else {
    echo '<input type="submit" name="all_del" onclick="return window.confirm(\'' . str_replace(array('"', '\''), '', $zbp->lang['msg']['confirm_operating']) . '\');"  value="' . $zbp->lang['msg']['all_del'] . '"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
    echo '<input type="submit" name="all_audit"  value="' . $zbp->lang['msg']['all_audit'] . '"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
}

echo '</p>';

echo '<p class="pagebar">';

foreach ($p->Buttons as $key => $value) {
    if ($p->PageNow == $key) {
        echo '<span class="now-page">' . $key . '</span>&nbsp;&nbsp;';
    } else {
        echo '<a href="' . $value . '">' . $key . '</a>&nbsp;&nbsp;';
    }
}

echo '</p>';

echo '<hr/></form>';

echo '</div>';
echo '<script>ActiveLeftMenu("aCommentMng");</script>';
echo '<script>AddHeaderFontIcon("icon-chat-text-fill"); $(".cmt-note").tooltip();</script>';
echo '<script>$(\'a.order_button\').parent().bind(\'mouseenter mouseleave\', function() {$(this).find(\'a.order_button\').toggleClass(\'element-visibility-hidden\');});</script>';
