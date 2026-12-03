<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台主题管理模板.
 *
 * 由 Admin_ThemeMng() 备好数据后 include，输出内容与原函数逐字一致。
 * 可用变量：$zbp、$allthemes
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['theme_manage'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_ThemeMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
echo '<div id="divMain2"><form id="frmTheme" method="post" action="../cmd.php?act=ThemeSet">';
echo '<input type="hidden" name="csrfToken" value="' . $zbp->GetCSRFToken() . '">';
echo '<input type="hidden" name="theme" id="theme" value="" />';
echo '<input type="hidden" name="style" id="style" value="" />';
echo '<div class="theme-grid">';

foreach ($allthemes as $theme) {
    echo "\n\n";

    echo '<div class="theme ' . ($theme->IsUsed() ? 'theme-now' : 'theme-other') . '"';
    echo ' data-themeid="' . htmlspecialchars($theme->id) . '"';
    echo ' data-themename="' . htmlspecialchars($theme->name) . '"';
    echo '>';
    echo '<div class="theme-name">';

    if (isset($zbp->lang[$theme->id]['theme_name'])) {
        $theme->name = $zbp->lang[$theme->id]['theme_name'];
    }

    if ($theme->IsUsed() && $theme->path && !in_array('AppCentre', $zbp->GetPreActivePlugin())) {
        echo '<a href="' . $theme->GetManageUrl() . '" title="' . $zbp->lang['msg']['manage'] . '"><i class="icon-tools"></i></a>&nbsp;&nbsp;';
    } else {
        echo '<i class="icon-layout-text-sidebar-reverse"></i>&nbsp;&nbsp;';
    }
    echo '<a target="_blank" href="' . htmlspecialchars($theme->url) . '" title=""><strong style="display:none;">' . htmlspecialchars($theme->id) . '</strong>';
    echo '<b>' . htmlspecialchars($theme->name) . '</b></a></div>';
    echo '<div class="theme-img"><span><img src="' . $theme->GetScreenshot() . '" title="' . htmlspecialchars($theme->name) . '" alt="' . htmlspecialchars($theme->name) . '" /></span></div>';
    echo '<div class="theme-author">' . $zbp->lang['msg']['author'] . ': <a target="_blank" href="' . htmlspecialchars($theme->author_url) . '">' . htmlspecialchars($theme->author_name) . '</a></div>';
    echo '<div class="theme-style">';
    echo '<select class="edit" size="1" title="' . $zbp->lang['msg']['style'] . '">';
    foreach ($theme->GetCssFiles() as $key => $value) {
        echo '<option value="' . htmlspecialchars($key) . '" ' . ($theme->IsUsed() ? ($key == $zbp->style ? 'selected="selected"' : '') : '') . '>' . basename($value) . '</option>';
    }
    echo '</select>';
    echo '<input type="button" onclick="$(\'#style\').val($(this).prev().val());$(\'#theme\').val(\'' . $theme->id . '\');$(\'#frmTheme\').submit();" class="theme-activate button" value="' . $zbp->lang['msg']['enable'] . '">';
    echo '</div>';
    echo '</div>';
}

echo '</div>'; // /.theme-grid
echo '</form></div>';
echo '<script>ActiveLeftMenu("aThemeMng");</script>';
echo '<script>AddHeaderFontIcon("icon-grid-1x2-fill");</script>';
