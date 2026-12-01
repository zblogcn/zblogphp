# Z-BlogPHP 新后台 UI 插件与后台开发指南

> 适用版本：admin-modern 分支起（后台 Tailwind 现代化改造后）。
> 姊妹文档：[改造方案与契约清单](admin-modernization.md)。
> 配套示例插件：`zb_users/plugin/alma_adminui_demo/`（启用后从左侧菜单「界面演示」或插件列表「管理」进入）。

## 一、新后台 UI 总览

| 层 | 说明 |
|---|---|
| 设计 token | `zb_system/css/src/admin.src.css` 的 `@theme` 段：`--color-admin-*`（primary/accent/danger/sidebar/bg/surface/text/muted/border）+ `--radius-admin` |
| 兼容桥 | 同文件 `@layer components`：把全部历史类名（divHeader/SubMenu/edit/table 系等）重定义为新样式。**插件旧 HTML 零修改即可获得新 UI** |
| 编译产物 | `zb_system/css/admin-modern.css`，纯静态入库。构建：`cd zb_system/css && npm run build`（仅开发时需要 Node） |
| 框架 | `admin_header/top/left/footer.php` 已 Tailwind 化；移动端（<1024px）左侧菜单为 off-canvas 抽屉（`zb_system/script/admin-modern.js`） |
| 行为 JS | jQuery + `zblogphp.js` + `c_admin_js_add.php` 保留不变（imgcheck 开关、tab 切换、ActiveLeftMenu 等依赖它） |

**铁律：历史类名（下表所列）是 DOM 契约，不可改名、不可删除、不可重新定义为相斥样式。**

## 二、插件接入后台的三种方式

### 方式 A：path 管理页（最常用）

`plugin.xml` 设 `<path>main.php</path>`，插件列表出现「管理」入口。骨架：

```php
<?php
require '../../../zb_system/function/c_system_base.php';
require '../../../zb_system/function/c_system_admin.php';

$zbp->Load();

// 1. 权限检查（root = 仅管理员，对应 plugin.xml <level>1</level>）
$action = 'root';
if (!$zbp->CheckRights($action)) {
    $zbp->ShowError(6);
    die();
}

// 2. 插件必须处于启用状态，否则报错误 48
if (!$zbp->CheckPlugin('MyPlugin')) {
    $zbp->ShowError(48);
    die();
}

$blogtitle = $zbp->lang['MyPlugin']['page_title'];

// 3. 表单提交处理（含 CSRF 校验），放在输出之前
if (count($_POST) > 0) {
    CheckIsRefererValid();
    $zbp->Config('MyPlugin')->foo = GetVars('foo', 'POST');
    $zbp->SaveConfig('MyPlugin');
    $zbp->SetHint('good');
    Redirect('./main.php');
}

require $blogpath . 'zb_system/admin/admin_header.php';
require $blogpath . 'zb_system/admin/admin_top.php';
?>
<div id="divMain">
  <div class="divHeader"><?php echo $blogtitle; ?></div>
  <div class="SubMenu"></div>
  <div id="divMain2">
    <!-- 内容 -->
    <script type="text/javascript">ActiveLeftMenu("aPluginMng");</script>
    <script type="text/javascript">AddHeaderIcon("<?php echo $bloghost . 'zb_users/plugin/MyPlugin/logo.png'; ?>");</script>
  </div>
</div>
<?php
require $blogpath . 'zb_system/admin/admin_footer.php';
RunTime();
?>
```

### 方式 B：挂进后台统一入口（Filter_Plugin_Admin_Other_Action）

```php
Add_Filter_Plugin('Filter_Plugin_Admin_Other_Action', 'myplugin_admin_page');

function myplugin_admin_page($action, &$admin_function) {
    if ($action == 'MyPageMng') {
        $admin_function = 'myplugin_Admin_MyPage';
        return PLUGIN_EXITSIGNAL_RETURN;
    }
}

function myplugin_Admin_MyPage() {
    echo '<div class="divHeader">我的页面</div>';
    echo '<div class="SubMenu">';
    foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_MyPageMng_SubMenu'] as $fpname => &$fpsignal) { $fpname(); }
    echo '</div><div id="divMain2">…</div>';
}
```

页面经 `cmd.php?act=MyPageMng` 访问，**必须在 actions 里注册 MyPageMng 所需权限**（`$GLOBALS['actions']['MyPageMng'] = array(...)` 或直接复用现有 action 字符串），否则 CheckRights 失败报错误 6。

### 方式 C：注入已有页面（钩子）

| 目标 | 钩子 | 用法 |
|---|---|---|
| 后台 `<head>` | `Filter_Plugin_Admin_Header` | 注入 CSS/JS（外链文件，CSP 下勿内联脚本；`<style>` 受 `style-src 'unsafe-inline'` 允许） |
| 左侧菜单 | `Filter_Plugin_Admin_LeftMenu` | `$menus['key'] = MakeLeftMenu(...)` |
| 顶部菜单 | `Filter_Plugin_Admin_TopMenu` | `$menus[] = MakeTopMenu(...)` |
| 各管理页子菜单 | `Filter_Plugin_Admin_{Article,Page,Category,Tag,Comment,Member,Upload,Theme,Module,Plugin,Setting}Mng_SubMenu` | 直接 `echo MakeSubMenu(...)` |
| 编辑页 | `Filter_Plugin_{Edit,Category_Edit,Tag_Edit,Module_Edit,Member_Edit}_SubMenu` 等 | 同上 |

菜单函数签名（不可变的公开 API）：

```php
MakeLeftMenu($requireAction, $strName, $strUrl, $strLiId, $strAId, $strImgUrl, $strIconClass = '');
MakeTopMenu($requireAction, $strName, $strUrl, $strTarget, $strLiId, $strIconClass = '');
MakeSubMenu($strName, $strUrl, $strClass = 'm-left', $strTarget = '', $strId = '', $strTitle = '', $strIconClass = '');
```

注意：链接到 `cmd.php?act=XXX` 的 URL 一律用 `BuildSafeCmdURL('act=XXX&...')` 自动附带 csrfToken，否则会话过期时被 CSRF 拦截。

## 三、页面布局契约

后台页面由外向内固定为：

```
#divMain
  ├─ .divHeader     页头标题（大）
  ├─ .divHeader2    页头副标题（可选）
  ├─ .SubMenu       页面级操作行（MakeSubMenu 输出 span.m-left / span.m-right）
  └─ #divMain2      正文容器
       ├─ .content-box / .content-box-tabs / .content-box-content   选项卡容器
       ├─ 表格 / 表单 / 卡片 …
```

页面尾部两行 JS 别忘了：

```html
<script type="text/javascript">ActiveLeftMenu("aPluginMng");</script>  <!-- 左菜单高亮 -->
<script type="text/javascript">AddHeaderIcon("…/logo.png");</script>   <!-- 顶部栏插件图标 -->
```

## 四、组件速查表

### 结构与文本

| 类名 | 用途 |
|---|---|
| `.divHeader` / `.divHeader2` | 页头大标题 / 副标题 |
| `.SubMenu` + `span.m-left` / `span.m-right` | 页面操作行（m-right 自动靠右） |
| `.note` | 提示条（圆角浅底卡片，放说明/公告） |
| `.js-tip` | 弱化小字辅助说明 |
| `.cmt-note` | 更小的注释文本 |
| `.star` | 必填项红色星号 |
| `.clear` / `.off-hide` | 清浮动 / 隐藏 |

### 表单

| 类名 | 用途 |
|---|---|
| `.editmod` / `.editmod2` / `.editmod3` | 表单字段容器（有间距/无间距两版） |
| `.editinputname` | 字段 label |
| `.edit` | 输入框/select/textarea 统一外观（w-full 圆角聚焦环） |
| `.button` | 按钮统一外观 |
| `.checkbox` / `.radio` | 复选/单选（checkbox 由后台 JS 转为 imgcheck 开关样式） |
| `.search` | 搜索输入框 |

写法示例：

```html
<p class="editmod">
  <label for="foo" class="editinputname">字段名 <span class="star">*</span></label>
  <input type="text" name="foo" id="foo" value="…" class="edit" size="40" />
  <span class="js-tip mt-2">辅助说明</span>
</p>
```

`editmod` 内未带 `.edit` 类的 input/select/textarea 也会获得统一样式（桥内有兜底选择器），但**推荐显式加 `.edit`**。

### 表格与分页

```html
<div class="table-scroll-x">          <!-- 窄屏横滑容器，列表表格必须包 -->
  <table border="1" class="tableFull tableBorder table_hover table_striped tableBorder-thcenter">
    <tr>
      <th class="td5">ID</th>          <!-- td5/10/15/20/25 列宽，tdCenter 居中 -->
      <th class="td25">标题</th>
    </tr>
    <tr>
      <td class="tdCenter">…</td>
      <td>…<span class="js-tip">副信息</span></td>
      <td><span class="btn-icon"><i class="icon-pencil-square"></i></span></td>
    </tr>
  </table>
</div>
<p class="pagebar">
  <span class="now-page">1</span>
  <a href="#">2</a>
</p>
```

| 类名 | 用途 |
|---|---|
| `.tableFull` / `.tableBorder` | 全宽表 / 带边框圆角卡片表 |
| `.table_striped` / `.table_hover` | 斑马纹 / 悬停高亮 |
| `.tableBorder-thcenter` | 表头居中 |
| `.td5` `.td10` `.td15` `.td20` `.td25` `.tdCenter` | 列宽 / 居中 |
| `.table-scroll-x` | 窄屏横滑容器（**列表表格必包**） |
| `.pagebar` + `.now-page` | 分页条 / 当前页 |

### 选项卡（插件内导航）

结构与设置页一致，`tab-content` / `default-tab` 是后台 JS 的行为契约类：

```html
<div class="content-box">
  <div class="content-box-header">
    <ul class="content-box-tabs">
      <li><a href="#tab1" class="default-tab"><span>概览</span></a></li>
      <li><a href="#tab2"><span>表单</span></a></li>
    </ul>
  </div>
  <div class="content-box-content">
    <div class="tab-content default-tab" style="border:none;padding:0px;margin:0;" id="tab1">…</div>
    <div class="tab-content" id="tab2">…</div>
  </div>
</div>
```

> **注意**：`.SubMenu` 与 `.content-box-tabs` 是两套独立体系，`c_admin_js_add.php` 的选项卡 JS 只驱动后者。SubMenu 里放 `#tabN` 纯锚点不会切换选项卡（用户看到"点不动"）。若想用 SubMenu 做选项卡快速导航，需小段 JS 把点击转发到对应 `.content-box-tabs li a` 并同步 `m-now` 高亮——完整写法见示例插件 `alma_adminui_demo/main.php` 尾部脚本。

### 状态与列表页（模块/插件/主题卡片类）

| 类名 | 用途 |
|---|---|
| `.plugin-list` / `.plugin-on` / `.plugin-note` | 插件卡片网格 / 启用态色 / 说明 |
| `.btn-enable` `.btn-disable` `.btn-manage` | 启用/禁用/管理操作 |
| `.widget` `.widget-title` `.widget-list` `.widget-left` | 模块卡片（float 几何与拖拽 JS 绑定，勿改布局方式） |
| `.theme` `.theme-now` `.theme-other` `.theme-img` `.theme-style` | 主题卡片 |
| `.siderbar-*` 系 | 侧栏管理 |

## 五、颜色与工具类（重要）

插件页面**优先使用兼容桥旧类名**（稳定、始终可用）。确需 Tailwind 工具类时，受以下规则约束：

1. **颜色一律走 admin-* token**：`text-admin-text / text-admin-muted / text-admin-primary / text-admin-accent / text-admin-danger / bg-admin-bg / bg-admin-surface / bg-admin-primary / bg-admin-accent / bg-admin-danger / border-admin-border`。不要写死色值（`text-red-500` 之类），否则与主题/暗色模式脱节。
2. **插件 PHP 不在 Tailwind 扫描范围**。`zb_users/plugin/` 下文件使用的工具类必须预先登记在 `zb_system/css/src/admin.src.css` 的 `@source inline(…)` safelist 中。当前已放行的工具类：

   - 布局：`grid` `grid-cols-1` `sm:grid-cols-2` `lg:grid-cols-3` `xl:grid-cols-4` `gap-2/3/4` `flex` `flex-wrap` `inline-flex` `items-center` `justify-center` `hidden` `w-full` `border` `rounded-admin` `rounded-full`
   - 间距：`mt-2/4` `mb-2/3/4` `p-3/4` `px-3/4` `py-2/3`
   - 文字：`text-xs/sm/base/lg` `font-medium/semibold`
   - 颜色：上表全部 admin-* token 及 `hover:bg-admin-bg` `hover:bg-admin-bg/40` `hover:text-admin-primary` `hover:bg-admin-primary/90` `hover:bg-admin-danger/90` `hover:border-admin-muted/40`

   需要新增时改 `admin.src.css` 的 safelist 并重新 `npm run build`（产物入库）。
3. **绝对禁止**在插件里自行引入 Tailwind CDN / Play CDN——CSP 会拦截，且与静态分发架构冲突。

## 六、图标

使用后台 icon 字体（`zb_system/image/icon/icon.css` 已全局加载）：

```html
<i class="icon-star-fill"></i>
<i class="icon-pencil-square"></i>
<i class="icon-trash"></i>
```

完整类名清单见技能资料 `zblogphp-admin-icons.md`（应用中心/本地开发技能目录内）。不使用 SVG。

## 七、提交与配置保存

```php
// 页面顶部（输出之前）
if (count($_POST) > 0) {
    CheckIsRefererValid();                      // 方式一：referer + 表单 csrfToken 隐藏域
    // $zbp->ValidToken(GetVars('token','POST'), 'MyPlugin');  // 方式二：插件独立 token
    $zbp->Config('MyPlugin')->foo = GetVars('foo', 'POST');
    $zbp->SaveConfig('MyPlugin');
    $zbp->SetHint('good');
    Redirect('./main.php');
}
```

```html
<form method="post" action="#">
  <input type="hidden" name="csrfToken" value="<?php echo $zbp->GetCSRFToken(); ?>">
  …
  <input type="submit" class="button" value="提交" />
</form>
```

 AJAX 动作：在请求中带 `ZBP_IN_AJAX`（或走 API 模块），错误用 `JsonError()` 结束，不要直接输出页面。

## 八、后台核心页面模板化（插件视角）

12 个管理页函数（`Admin_*`）已改为「备数据 + include `zb_system/admin/template/*.php` 模板」，模板内原位触发各 `*Mng_SubMenu` 钩子。对插件的意义：

- 钩子行为与旧版完全一致（调用点、触发顺序不变）；
- 想覆盖某个管理页输出的场景将来可基于模板优先级机制实现，插件输出结构请尽量沿用本表的类名体系，以便样式统一。

## 九、常见坑

- **变量名 `$lang` 是保留的**：`admin_header.php` 等框架文件在页面作用域内使用**全局** `$lang`（系统语言包，含 `lang_bcp47`、`msg` 等键）。插件页面若声明 `$lang = $zbp->lang['MyPlugin']` 会把它遮蔽掉，触发 `Undefined array key "lang_bcp47"` 致命错误。插件语言包一律用 `$demoLang = $zbp->lang['MyPlugin']` 这类别名。
- **未登录访问管理页**：直接报错误 6 的页面体验差，建议在 CheckRights 之前判断 `$zbp->user->ID == 0` 时 `Redirect` 到登录页（示例插件已内置此逻辑）。
- **错误页返回 HTTP 500 是正常行为**：`ShowError()` 抛异常渲染，状态码即 500——「登录失败」也表现为 500，不要误判为服务器故障。

## 十、安全与约束清单

- [ ] 所有页面走 `admin_header.php` 入口（自带 CSP、csrfToken meta），不要裸输出页面
- [ ] GET 写操作链接用 `BuildSafeCmdURL()`；POST 用 `CheckIsRefererValid()` 或 `ValidToken()`
- [ ] 新 action 必须注册所需权限，否则 CheckRights 报错误 6
- [ ] 用户输入输出一律 `htmlspecialchars()` 转义
- [ ] 不内联 `<script>`（CSP），JS 放外链文件；`<style>` 可以
- [ ] 历史类名契约不可改名（见 [契约清单](admin-modernization.md)）
- [ ] 不引外部大 UI 框架（Vue/React/Bootstrap 等），组件靠兼容桥 + safelist 工具类

## 十一、示例插件

`zb_users/plugin/alma_adminui_demo/` 覆盖了上述全部要素，建议启用后对照阅读：

| 文件 | 演示内容 |
|---|---|
| `plugin.xml` | path 管理入口声明 |
| `include.php` | 左菜单/顶菜单/文章与页面管理页子菜单注入 + 安装卸载钩子 |
| `main.php` | 选项卡导航（content-box）、表单（含真实 Config 保存 + CSRF）、表格（td 系 + btn-icon + table-scroll-x）、分页、note/js-tip 卡片、颜色 token 色板、徽章 |
| `language/*.php` | 三语语言包 |
