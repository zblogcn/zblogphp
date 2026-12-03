<?php

if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/*
 * AdminUIDemo — 新后台 UI 组件演示插件
 *
 * 演示新后台（Tailwind 现代化改造后）下插件可用的全部界面元素：
 * 菜单注入、子菜单、选项卡导航、表单、表格、分页、文本卡片、颜色徽章等。
 * 开发文档见 docs/admin-ui-development-guide.md
 */

RegisterPlugin('adminui_demo', 'ActivePlugin_adminui_demo');

function ActivePlugin_adminui_demo()
{
    global $zbp;

    $zbp->LoadLanguage('plugin', 'adminui_demo');

    // 左侧菜单注入（权限不足时 MakeLeftMenu 自动返回空串，不会显示）
    Add_Filter_Plugin('Filter_Plugin_Admin_LeftMenu', 'adminui_demo_LeftMenu');

    // 顶部菜单注入
    Add_Filter_Plugin('Filter_Plugin_Admin_TopMenu', 'adminui_demo_TopMenu');

    // 文章管理页子菜单注入（演示 *Mng_SubMenu 系列钩子）
    Add_Filter_Plugin('Filter_Plugin_Admin_ArticleMng_SubMenu', 'adminui_demo_ArticleSubMenu');

    // 页面管理页子菜单注入
    Add_Filter_Plugin('Filter_Plugin_Admin_PageMng_SubMenu', 'adminui_demo_PageSubMenu');
}

/**
 * 左侧菜单：在「插件管理」分组下加一个入口.
 *
 * @param mixed $leftmenus
 */
function adminui_demo_LeftMenu(&$leftmenus)
{
    global $zbp;

    $leftmenus['nav_adminui_demo'] = MakeLeftMenu(
        'admin',                                        // 所需权限 action
        $zbp->lang['adminui_demo']['nav_name'],    // 显示文本
        $zbp->host . 'zb_users/plugin/adminui_demo/main.php',
        'nav_adminui_demo',                        // <li> id
        'aAlmaAdminUIDemo',                             // <a> id（配合 ActiveLeftMenu 高亮）
        '',
        'icon-star-fill',                                // icon 字体类名
    );
}

/**
 * 顶部菜单.
 *
 * @param mixed $topmenus
 */
function adminui_demo_TopMenu(&$topmenus)
{
    global $zbp;

    $topmenus[] = MakeTopMenu(
        'admin',
        $zbp->lang['adminui_demo']['nav_name'],
        $zbp->host . 'zb_users/plugin/adminui_demo/main.php',
        '_self',
        '',
        'icon-star-fill',
    );
}

/**
 * 文章管理页右上角子菜单（MakeSubMenu 输出 span.m-left / span.m-right，兼容桥已定义样式）.
 */
function adminui_demo_ArticleSubMenu()
{
    global $zbp;

    echo MakeSubMenu(
        $zbp->lang['adminui_demo']['sub_demo'],
        $zbp->host . 'zb_users/plugin/adminui_demo/main.php',
        'm-right',
        '',
        '',
        '',
        'icon-star-fill',
    );
}

/**
 * 页面管理页子菜单（演示 m-left）.
 */
function adminui_demo_PageSubMenu()
{
    global $zbp;

    echo MakeSubMenu(
        $zbp->lang['adminui_demo']['sub_demo'],
        $zbp->host . 'zb_users/plugin/adminui_demo/main.php',
        'm-left',
        '',
        '',
        '',
        'icon-star-fill',
    );
}

function InstallPlugin_adminui_demo()
{
    global $zbp;

    // 预置默认配置，避免首次打开页面为空
    if (!$zbp->Config('adminui_demo')->HasKey('demo_text')) {
        $zbp->Config('adminui_demo')->demo_text = 'Hello 新后台';
        $zbp->Config('adminui_demo')->demo_select = 'b';
        $zbp->Config('adminui_demo')->demo_radio = 'a';
        $zbp->Config('adminui_demo')->demo_enabled = '1';
        $zbp->SaveConfig('adminui_demo');
    }
}

function UninstallPlugin_adminui_demo()
{
    global $zbp;

    $zbp->DelConfig('adminui_demo');
}
