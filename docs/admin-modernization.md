# Z-BlogPHP 后台 UI 现代化（Basecoat + Tailwind v4）

> 2026-12-03 第三次改版：基础 UI 换成 [Basecoat](https://basecoatui.com/)（shadcn/ui 的纯 CSS + vanilla JS 实现），
> 后台外壳重做为「侧栏导航 + 顶部导航 + 侧栏抽屉 + 主区域」，历史类名全部通过 `@layer components` 桥接到 Basecoat 设计语言。
> 静态产物入库，运行时无 Node 依赖。

## 一、设计基线

| 层     | 来源                                                                          | 说明                                           |
| ------ | ----------------------------------------------------------------------------- | ---------------------------------------------- |
| 组件库 | `basecoat-css` 1.3.0（npm 包名 `basecoat-css`，同一仓库 `hunvreus/basecoat`） | 组件结构 + nova 风格包 + 行为脚本，MIT         |
| 构建   | Tailwind CSS v4.3（`@tailwindcss/cli`）                                       | CSS-first 配置，`@theme` / `@layer components` |
| 产物   | `zb_system/css/admin-modern.css`                                              | 单文件、已压缩，`filemtime()` 做缓存键         |
| 脚本   | `zb_system/script/basecoat/*.min.js`                                          | 由 `npm run vendor` 从 node_modules 复制       |

产物体积：约 375 KB（gzip ≈ 39 KB，brotli ≈ 30 KB）。组件全量引入是刻意选择——**插件不需要改构建就能直接用组件类**。

### 为什么是 Basecoat

- 纯 CSS 组件 + 极少 vanilla JS，无 React/Vue 运行时，符合 Z-BlogPHP「插件可任意编写 HTML」的模型；
- 语义类名（`.btn` / `.card` / `.input` / `.table` / `.badge` / `.alert` / `.field` / `.sidebar`…），插件复制即用；
- 自带亮/暗主题变量（`html.dark`），后台一键切换亮暗。

## 二、应用外壳

```
body.body-admin
└── .admin-app
    ├── aside#adminSidebar.sidebar.left        ← Basecoat sidebar 组件（>=768px 常驻，<768px 抽屉）
    │   └── nav
    │       ├── header.sidebar-brand           ← logo
    │       ├── section.app-nav > #leftmenu    ← 分组导航（ResponseAdmin_LeftMenu 输出）
    │       └── footer.sidebar-foot            ← 当前用户 + 退出
    └── .admin-main                            ← .sidebar 的相邻兄弟，Basecoat 自动补左外边距
        ├── header.header                      ← 汉堡按钮 / 面包屑 / #topmenu / 主题切换 / 用户菜单
        ├── section.main > #divMain            ← 页面内容（各页面函数输出）
        └── footer.admin-footer
```

- 抽屉行为完全交给 `script/basecoat/sidebar.js`：`aria-hidden` + `inert` + 遮罩（`<768px` 时 aside 自身即遮罩），
  断点切换、链接点击自动收起都由它处理；`script/admin-modern.js` 只同步汉堡按钮的 `aria-expanded`、Esc 关闭与跨断点复位。
- 用户菜单用 Basecoat `dropdown-menu` 组件（`aria-haspopup` / 键盘导航 / 外点关闭 / Esc）。
- 主题切换按钮写 `localStorage.themeMode`，`admin_header.php` 内联脚本在首帧前落地 `html.dark`，避免闪白。

## 三、DOM 契约（插件兼容，不可删改）

### JS 依赖的 id / class

| 名称                                                                                                                        | 类型     | 依赖方                                                                                                                              |
| --------------------------------------------------------------------------------------------------------------------------- | -------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| `#leftmenu` / `#topmenu`                                                                                                    | id       | `ActiveLeftMenu()` / `ActiveTopMenu()`                                                                                              |
| `li.on`                                                                                                                     | class    | 当前菜单高亮（ActiveLeftMenu 写入）                                                                                                 |
| `#divMain` / `#divMain2`                                                                                                    | id       | 页面容器；`#divMain2` 为 `display:flow-root`（模块拖拽依赖 float 几何）                                                             |
| `#adminSidebar` / `#adminSidebarToggle`                                                                                     | id       | 侧栏与汉堡按钮                                                                                                                      |
| `#avatar`                                                                                                                   | id       | 用户头像                                                                                                                            |
| `.divHeader` / `.divHeader2`                                                                                                | class    | `AddHeaderIcon()` / `AddHeaderFontIcon()` 注入图标与 `<span>`                                                                       |
| `.SubMenu` + `span.m-left` / `span.m-right` / `span.m-now`                                                                  | class    | `MakeSubMenu()` 输出；`.SubMenu` 为空时自动隐藏                                                                                     |
| `.content-box` / `.content-box-tabs` / `.tab-content` / `.default-tab`                                                      | class    | `c_admin_js_add.php` 选项卡切换                                                                                                     |
| `.tableFull` `.tableBorder` `.table_striped` `.table_hover` `.td5/.td10/.td15/.td20/.td25/.tdCenter` `.pagebar` `.now-page` | class    | 列表页                                                                                                                              |
| `.editmod` `.editmod2` `.editmod3` `.editinputname` `.edit` `.button` `.note` `.js-tip` `.cmt-note` `.star` `.search`       | class    | 表单                                                                                                                                |
| `input.checkbox` → `span.imgcheck`                                                                                          | class    | `c_admin_js_add.php` 把复选框渲染成开关；`.imgcheck` 必须 `display:inline-flex!important`（脚本会把 input 的 display 内联复制过来） |
| `.widget*` / `.siderbar-*`                                                                                                  | class    | 模块管理 jQuery-UI 拖拽，必须保留 float 几何                                                                                        |
| `.theme*` / `.plugin-*`                                                                                                     | class    | 主题 / 插件卡片与状态色                                                                                                             |
| `#tbStatistic` / `#tbUpdateInfo`                                                                                            | id       | 仪表盘增量刷新，**首行必须是表头 `<tr>`，其余行平铺**（`tr:first ~ tr`）                                                            |
| `#loading` / `#dialog-confirm` / `#dialog-form` / `tr.color1~4`                                                             | id/class | 既有行为                                                                                                                            |

### 不可移动的扩展点

- `Filter_Plugin_Admin_Header` / `Admin_Footer` / `Admin_Hint`
- `Filter_Plugin_Admin_LeftMenu`（`$leftmenus` 数组）/ `Admin_TopMenu`
- `Filter_Plugin_Admin_*Mng_SubMenu`
- `MakeLeftMenu` / `MakeTopMenu` / `MakeSubMenu` / `BuildSafeCmdURL` 签名不变

### 侧栏分组与历史插件

`ResponseAdmin_LeftMenu()` 仍向 `$leftmenus` 写扁平数组，渲染时按 `<li class="split">` 切成 `<div role="group"><h3>…</h3><ul>…</ul></div>`：

- 分隔符用 `data-group="标题"` 标注「紧随其后的这一组」；
- **第一组标题**（内容）由渲染层兜底，不占用数组元素；
- 分隔符前留了一个空占位 `<li class="split"><hr/></li>`：`AuditRecords` 等老插件用
  `array_unshift($m,'')` + `$m[0]=$m[1]` 把自己插到索引 1，会覆盖数字键 0 的元素，
  让占位符当牺牲品即可保持它们原来的落位；
- 插件用 `$leftmenus['key'] = MakeLeftMenu(...)` 追加的项落在最后一组（「扩展」），与旧版一致。

## 四、构建与产物

```bash
cd zb_system/css
npm install          # 首次
npm run build        # vendor(JS) + tailwind 编译 → ../admin-modern.css
npm run watch        # 开发监听
npm run vendor       # 仅同步 Basecoat 脚本到 ../script/basecoat/
```

- 源文件：`zb_system/css/src/admin.src.css`
  （`@import "tailwindcss"` + `@import "basecoat-css/nova"` + 品牌 token 覆盖 + 兼容桥 + 外壳）
- 扫描范围：`zb_system/admin/**/*.php`、`zb_system/function/*.php`、`zb_system/script/*.php`、
  `login.php`、`defend/*.php`、`zb_users/plugin/adminui_demo/main.php`；
  组件类（`.btn`/`.card`/`.input`…）静态产出、无需登记；**插件常用的一整套工具类**（间距 0–12、栅格 1–12 列、
  弹性/尺寸/文字/语义色/边框阴影等约 390 个）已用 `@source inline(...)` 全量登记，插件直接写类名即可，
  代价是 CSS 381KB→393KB（gzip 40KB→42KB）。清单见 `docs/admin-ui-development-guide.md` 附录九。
- `zb_system/css/admin.css` / `admin2.css` / `admin3.css` 已不再被后台引用，保留给未升级的外部引用。

## 五、主题

```css
:root {
    --primary: oklch(0.52 0.13 252);
    --radius: 0.625rem;
    --sidebar-width: 15rem;
}
.dark {
    --primary: oklch(0.66 0.13 252);
}
```

- 品牌色沿用 Z-Blog 蓝，映射到 Basecoat 的 `--primary`；历史 `admin-*` 颜色 token 用 `@theme inline` 指向
  Basecoat 语义色（`--card` / `--muted-foreground` / `--border`…），因此**旧模板里的 `text-admin-text` 等类自动跟随暗色**。
- 亮暗切换：顶栏月亮/太阳按钮 → `basecoat.theme.set()` → `localStorage.themeMode`。

## 六、已知注意事项

1. **登录失败报 HTTP 500**：Z-Blog 的 `ShowError()` 用异常渲染错误页，状态码恒为 500，不代表服务端错误。错误页已适配新样式。
2. **CSS 缓存**：`?v=filemtime()`，每次编译自动失效，无需手动强刷。
3. **编辑器**：UEditor 内部固定宽度会撑破双栏，已用 `.edui-default .edui-editor { width:100%!important }` 约束。
4. **模块管理**：`.widget-list` / `.siderbar-list` 依赖 float 几何，`#divMain2` 必须保持块级流式（不能用 flex/grid 容器）。
5. **旧皮肤插件**：`AdminColor`、`app_zblogcn_admin_css` 这类往旧 `.left/.header` 写死颜色与像素的插件，在新外壳下效果不可控，
   建议升级后台时停用。
6. jQuery / jQuery-UI 仍在（对话框、提示气泡、日期选择已按 Basecoat 视觉重绘）。
