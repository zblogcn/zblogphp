# Z-BlogPHP 后台 UI 开发指南（Basecoat + Tailwind v4）

> 面向插件开发者。后台基础 UI 由 **Basecoat**（shadcn/ui 的纯 CSS + vanilla JS 实现，<https://basecoatui.com/>）提供，
> 所有组件类都已静态编译进 `zb_system/css/admin-modern.css`，**插件不需要任何构建步骤**，写 HTML 即可。

## 一、三条铁律

1. **优先用 Basecoat 组件类**：`.btn` `.card` `.input` `.table` `.badge` `.alert` `.field` `.avatar` `.empty` `.tabs` `.dropdown-menu`…
   它们永远可用（静态产出），不受 Tailwind 扫描范围限制。
2. **常用工具类已全量内置**：`zb_system/plugin/` 不在 Tailwind 扫描范围，所以系统把「插件常用的一整套工具类」
   预先登记在 `admin.src.css` 的 safelist 里（约 390 个，见下方清单）。**直接写类名即可，不需要构建、不需要改系统 CSS。**
   只有清单之外的极端写法（如 `mt-13`、`w-[37%]`、`grid-cols-7` 以外的断点组合）才会静默失效——那种情况用
   `style=""` 或插件自带 CSS 更稳。
3. **不要引入外部 CSS 框架**（Bootstrap / Tailwind CDN 等）：CSP 限制 + 会与后台样式冲突。

## 二、页面骨架（路径式插件页）

`plugin.xml` 里 `<path>main.php</path>`，`main.php` 顶部：

```php
<?php
require '../../../zb_system/function/c_system_base.php';
require '../../../zb_system/function/c_system_admin.php';

$zbp->Load();

$action = 'root';                       // root = 管理员，对应 plugin.xml <level>1</level>
if (!$zbp->CheckRights($action)) {
    $zbp->ShowError(6);
    die();
}
if (!$zbp->CheckPlugin('MyPlugin')) {
    $zbp->ShowError(48);
    die();
}

$blogtitle = $zbp->lang['MyPlugin']['page_title'];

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
  <div class="SubMenu"><!-- MakeSubMenu 输出，可留空 --></div>
  <div id="divMain2">
    <!-- 内容 -->
  </div>
</div>
<script>ActiveLeftMenu("aMyPlugin");</script>
<script>AddHeaderFontIcon("icon-star-fill");</script>
<?php
require $blogpath . 'zb_system/admin/admin_footer.php';
RunTime();
```

页面结构固定为 `#divMain > .divHeader / .SubMenu / #divMain2`，外壳（侧栏 / 顶栏 / 抽屉）由 `admin_header/top/footer` 负责。

## 三、组件速查

### 按钮

```html
<button type="button" class="btn">主要</button>
<button type="button" class="btn" data-variant="secondary">次要</button>
<button type="button" class="btn" data-variant="outline">描边</button>
<button type="button" class="btn" data-variant="ghost">幽灵</button>
<button type="button" class="btn" data-variant="destructive">危险</button>
<button type="button" class="btn" data-variant="link">链接</button>

<button type="button" class="btn" data-size="sm">小号</button>
<button type="button" class="btn" data-size="lg">大号</button>
<button type="button" class="btn" data-size="icon" aria-label="设置"><i class="icon-gear"></i></button>
```

> 历史类 `.button`（`<input type="submit" class="button">`）仍然可用，视觉与 Basecoat 一致；
> `input.button[type=submit]` 会自动是主色实心按钮。

### 卡片

```html
<section class="card">
    <header>
        <h2>卡片标题</h2>
        <p>副标题 / 说明</p>
    </header>
    <section>正文</section>
    <footer>底部操作</footer>
</section>
```

历史写法 `.card > .card-hd + .card-bd` 同样有效（兼容桥已适配），两者可混用。

### 表单

```html
<div class="field">
    <label for="foo">
        字段名
        <span class="star">*</span>
    </label>
    <input class="input" id="foo" name="foo" type="text" value="" />
    <p>字段说明自动弱化</p>
</div>

<div class="field">
    <label for="bar">下拉</label>
    <select class="select" id="bar" name="bar">
        <option>…</option>
    </select>
</div>

<div class="field">
    <label for="sw">开关</label>
    <input class="input" type="checkbox" role="switch" id="sw" name="sw" value="1" checked />
</div>

<textarea class="textarea" name="intro"></textarea>
```

历史写法同样有效：`.editmod` / `.editinputname` / `.edit` （`.edit` 已是 Basecoat 输入框外观）。

**开关**：后台脚本会把 `input.checkbox` 转成 `span.imgcheck` 开关，配合 `<label>` 使用即可：

```html
<label for="on">
    <input type="text" id="on" name="on" value="1" class="checkbox" />
    启用
</label>
```

### 表格 + 分页

```html
<div class="table-container">
    <!-- 或历史类 .table-scroll-x -->
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>标题</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>示例</td>
            </tr>
        </tbody>
    </table>
</div>
```

历史写法（系统列表页沿用）：`.tableFull .tableBorder .table_striped .table_hover .tableBorder-thcenter` +
`.td5/.td10/.td15/.td20/.td25/.tdCenter` + `.pagebar`/`.now-page`。

### 徽标 / 提示

```html
<span class="badge" data-variant="primary">主要</span>
<span class="badge" data-variant="secondary">次要</span>
<span class="badge" data-variant="outline">描边</span>
<span class="badge" data-variant="destructive">危险</span>

<div class="alert" role="alert">
    <i class="icon-info-circle-fill"></i>
    <section><p>普通提示</p></section>
</div>
<div class="alert" role="alert" data-variant="destructive">…</div>
```

历史类 `.note`、`.js-tip`（小号说明）、`.cmt-note` 保留。注意两种 `.note` 的语义：

- `<p class="note">` / `<div class="note">` → 灰底提示块；
- `<span class="note">` → 行内小字说明（0.9em、弱化色，无边框内边距）——老插件大量使用这种写法。

**裸控件也有默认外观**：不带 `.edit` / `.input` / `.button` 的 `input` / `select` / `textarea` 会自动获得 1px 边框与圆角
（沿用旧 `admin2.css` 的全局行为），插件里直接写 `<input type="text">` 不会再「没边框」；无 class 的
`input[type=submit]` 会呈现为主操作按钮。

### 标签页（Basecoat tabs，需脚本）

```html
<div class="tabs">
    <div role="tablist" aria-label="示例">
        <button type="button" role="tab" aria-selected="true" aria-controls="p1">概览</button>
        <button type="button" role="tab" aria-selected="false" aria-controls="p2">详情</button>
    </div>
    <div role="tabpanel" id="p1">…</div>
    <div role="tabpanel" id="p2" hidden>…</div>
</div>
```

系统设置页仍用历史选项卡（`.content-box` / `.content-box-tabs` / `.tab-content` / `.default-tab`），由 `c_admin_js_add.php` 驱动，两者互不冲突。

### 下拉菜单（Basecoat，需脚本）

```html
<div class="dropdown-menu" id="myMenu">
    <button type="button" class="btn" data-variant="outline" aria-haspopup="menu" aria-controls="myMenu-menu" aria-expanded="false">操作</button>
    <div data-popover aria-hidden="true" data-align="start">
        <div role="menu" id="myMenu-menu" aria-labelledby="myMenu-trigger">
            <div role="heading">分组标题</div>
            <a role="menuitem" href="?act=edit">
                <i class="icon-pencil-square"></i>
                编辑
            </a>
            <hr role="separator" />
            <a role="menuitem" data-variant="destructive" href="?act=del">
                <i class="icon-trash"></i>
                删除
            </a>
        </div>
    </div>
</div>
```

### 其他

`avatar`（头像）、`progress`、`empty`（空状态）、`item`（列表项）、`kbd`（快捷键）、`breadcrumb`、`tooltip`（`data-tooltip="…"`）、
`dialog`/`drawer`/`sheet`（原生 `<dialog>` + 类名，行为由浏览器提供）。
完整示例见插件 `zb_users/plugin/adminui_demo/`（左侧「界面演示」页）。

## 四、脚本

`admin_header.php` 已加载（均为本地文件，CSP 安全，全部 `defer`）：

| 文件                            | 能力                                                    |
| ------------------------------- | ------------------------------------------------------- |
| `basecoat/basecoat.min.js`      | 组件注册表 `window.basecoat.init/initAll/refresh/theme` |
| `basecoat/sidebar.min.js`       | 侧栏抽屉                                                |
| `basecoat/dropdown-menu.min.js` | 下拉菜单                                                |
| `basecoat/tabs.min.js`          | 标签页                                                  |
| `basecoat/popover.min.js`       | 浮层                                                    |
| `basecoat/toast.min.js`         | 轻提示 `toast(...)`                                     |
| `basecoat/accordion.min.js`     | 折叠                                                    |
| `admin-modern.js`               | 汉堡按钮 / 主题切换 / Esc                               |

- 组件在 DOMContentLoaded 自动初始化；**动态插入的 DOM** 由 MutationObserver 自动接管，
  也可以手动 `basecoat.initAll()`。
- 主题：`basecoat.theme.set('dark' | 'light')`、`basecoat.theme.toggle()`。
- 需要更多组件（dialog / drawer / select / combobox / command…）时，在仓库跑 `npm run vendor` 前把组件名加进
  `zb_system/css/scripts/vendor.js` 的列表，或直接用纯 CSS 组件（无需脚本）。

## 五、颜色与图标

- 只用语义色：`text-foreground` / `text-muted-foreground` / `text-primary` / `text-destructive` /
  `bg-card` / `bg-muted` / `bg-primary` / `border-border`。**不要写死 `#fff`、`bg-white`、`text-gray-500`**，否则暗色模式会破。
- 历史别名 `text-admin-text` / `bg-admin-surface` / `border-admin-border` 等仍可用，已映射到同一套语义色。
- 图标用系统图标字体：`<i class="icon-star-fill"></i>`（清单见 `zb_system/image/icon/icon.css`）。

## 六、提交与安全

```php
if (count($_POST) > 0) {
    CheckIsRefererValid();                  // 或 $zbp->ValidToken(GetVars('token','POST'), 'MyPlugin')
    // …保存
    $zbp->SetHint('good');
    Redirect('./main.php');
}
```

```html
<form method="post" action="#">
    <input type="hidden" name="csrfToken" value="<?php echo $zbp->GetCSRFToken(); ?>" />
    …
    <button type="submit" class="btn">保存</button>
</form>
```

- GET 写操作一律走 `BuildSafeCmdURL()`；POST 必须 `CheckIsRefererValid()` 或 `ValidToken()`。
- 页面必须经过 `admin_header.php` 开头（自带 CSP / csrfToken meta），不要在页面里写内联 `<script>`（CSP）。
- 输出用户数据一律 `htmlspecialchars()`。

## 七、常见坑

1. **`$lang` 是全局变量**：`admin_header.php` 用全局 `$lang`，别把 `$lang` 覆盖成插件自己的语言包（用 `$myLang = $zbp->lang['MyPlugin']`）。
2. **未登录访问插件页** → 直接 `Redirect` 登录页再 `die()`，不要让 `CheckRights` 抛错误 6。
3. **错误页是 500**：`ShowError()` 通过异常渲染，HTTP 状态恒为 500，属正常行为。
4. **暗色模式**：写死颜色会破；用语义色即可自动跟随。
5. **`#divMain2` 是块级流式容器**（`display:flow-root`）：想做栅格请自己包一层 `grid`/`flex`，不要指望父级是 flex。
6. **不要动外壳 DOM**：侧栏/顶栏由 `admin_left.php`、`admin_top.php` 输出，插件只在 `#divMain2` 内工作。

## 八、示例插件

`zb_users/plugin/adminui_demo/`

| 文件             | 内容                                                                                                         |
| ---------------- | ------------------------------------------------------------------------------------------------------------ |
| `plugin.xml`     | path 型插件声明                                                                                              |
| `include.php`    | 左侧菜单 / 顶部菜单 / 页面子菜单注册 + 安装卸载                                                              |
| `main.php`       | **Basecoat 组件速查（按钮/徽标/表单/提示/标签页/下拉/进度/头像/空状态）** + 可保存表单 + 表格分页 + 颜色徽章 |
| `language/*.php` | 三语语言包                                                                                                   |

## 九、附录：插件可直接使用的工具类清单

`safelist` 定义在 `zb_system/css/src/admin.src.css`，编译后写死在 `admin-modern.css` 里，插件页面直接写类名即可，
**不需要构建、不需要改系统 CSS**。清单之外的类只能改核心仓库的 `@source inline(...)` 再 `npm run build` 才会生成。

| 分组 | 可用类 |
|---|---|
| 间距（0–12） | `m-*` `mt-*` `mb-*` `ml-*` `mr-*` `mx-*` `my-*` `p-*` `pt-*` `pb-*` `pl-*` `pr-*` `px-*` `py-*` |
| 显示 / 弹性 | `block` `inline-block` `inline` `flex` `inline-flex` `grid` `contents` `hidden` `table` `flex-col` `flex-row` `flex-wrap` `flex-nowrap` `flex-1` `flex-none` `grow` `shrink` `shrink-0` `items-start` `items-center` `items-end` `items-stretch` `justify-start` `justify-center` `justify-between` `justify-end` `self-start` `self-center` `self-end` `order-1`~`order-3` |
| gap | `gap-0` ~ `gap-8` |
| 栅格 | `grid-cols-1`~`grid-cols-12`、`col-span-1`~`col-span-12`、`sm:`/`md:`/`lg:` 的 `grid-cols-2/3/4`、`xl:grid-cols-4` |
| 尺寸 | `w-full` `w-auto` `w-1/2` `w-1/3` `w-2/3` `w-1/4` `w-3/4` `w-6/8/10/12/16` `h-6/8/9/10/12/16` `min-w-0` `min-h-0` `max-w-md/lg/xl/3xl` `size-3/4/5/6/8/10` |
| 文字 | `text-xs/sm/base/lg/xl/2xl` `font-normal/medium/semibold/bold` `text-left/center/right` `leading-none/5/6/7` `truncate` `whitespace-nowrap` `tabular-nums` `break-all` `break-words` |
| 颜色（语义） | `text-foreground` `text-muted-foreground` `text-primary` `text-primary-foreground` `text-destructive` `text-card-foreground` `bg-background` `bg-card` `bg-muted` `bg-primary` `bg-primary-foreground` `bg-destructive` `bg-accent` `border-border` `border-input` `border-primary` `border-destructive` |
| 颜色（历史别名） | `text-admin-text/muted/primary/accent/danger` `bg-admin-bg/surface/primary/accent/danger` `border-admin-border` |
| hover 变体 | `hover:bg-muted` `hover:bg-accent` `hover:bg-primary/90` `hover:text-foreground` `hover:text-primary` `hover:text-destructive` |
| 边框 / 圆角 / 阴影 | `border` `border-0` `border-2` `border-t/b/l/r` `border-dashed` `rounded` `rounded-sm/md/lg/xl/2xl` `rounded-full` `shadow-xs/sm/md/lg` `ring-1` `ring-2` |
| 其它 | `relative` `absolute` `fixed` `sticky` `top-0` `right-0` `bottom-0` `left-0` `inset-0` `z-0/10/20` `overflow-hidden` `overflow-x-auto` `overflow-y-auto` `cursor-pointer` `opacity-50/60/70` `transition-colors` `space-y-1/2/3/4` `divide-y` `sr-only` `not-sr-only` `select-none` `pointer-events-none` `align-middle` `align-top` `list-disc` `list-none` |

不在清单里的写法（`mt-13`、`w-[37%]`、`bg-black`、`text-emerald-600`…）**不会生成也不会报错**，属于静默失效。
这类需求请用 `style="…"` 或插件自带 CSS（用 `var(--primary)` / `var(--border)` / `var(--radius)` 等设计变量，自动跟随亮暗）。
