# Z-BlogPHP 后台 Tailwind 现代化改造

> 2026-12-01 立项。方案：预编译静态 CSS、保留 DOM 契约、钩子原位保留、后台模板化、运行时零依赖新增。

## 一、DOM 契约清单（兼容宪法 — 不可破坏）

### 行为契约（JS 依赖，类名/ID 不可改名）

| 名称 | 类型 | 依赖方 |
|---|---|---|
| `SubMenu` | class | c_admin_js_add.php、页面结构 |
| `tab-content` | class | c_admin_js_add.php（选项卡切换） |
| `default-tab` | class | c_admin_js_add.php（选项卡切换） |
| `#divMain` / `#divMain2` | id | 页面框架、JS |
| `#response`~`#response5`, `#btnPost`, `#edt*`, `#cmb*` | id | zblogphp.js 表单行为 |
| `#leftmenu`, `#topmenu`, `#profile`, `#avatar`, `#msg`, `#msg2`, `#timemsg` | id | zblogphp.js |
| `#divEditLeft/#divEditRight/#divEditPost/#divBox/#divFloat/#divContent` | id | 编辑页 JS |
| `#user_status_0/1/2`, `#widget_source_*`, `#widget_id_*` | id | 动态生成，插件可依赖 |
| jQuery / jQuery-UI | 库 | 全部后台页面 + 插件，保留 |

### 结构类契约（插件输出 HTML 会使用，必须保持可渲染）

| 分组 | 类名 |
|---|---|
| 页面框架 | `divHeader` `divHeader2` `SubMenu` `split` `left` `main` `menu` `body-admin` `clear` `off-hide` |
| 表格 | `table_striped` `table_hover` `tableFull` `tableBorder` `tableBorder-thcenter` |
| 表格列宽 | `td5` `td10` `td15` `td20` `td25` `tdCenter` |
| 表单 | `editmod` `editmod2` `editmod3` `editinputname` `edit` `title` `checkbox` `radio` `button` `note` `search` `star` |
| 分页 | `pagebar` `now-page` |
| 选项卡 | `tab-content` `default-tab` |
| 子菜单 | `m-left` `m-right`（MakeSubMenu 输出） |
| 通用盒 | `content-box` `content-box-header` `content-box-tabs` `content-box-content` `js-tip` `btn-icon` |
| 模块管理 | `widget` `widget-list` `widget-list-header` `widget-list-note` `widget-title` `widget-action` `widget-left` `module-icon` `order_button` |
| 侧栏管理 | `siderbar-list` `siderbar-drop` `siderbar-header` `siderbar-note` `siderbar-sort-list` `roll` |
| 插件管理 | `plugin-list` `plugin-on` `plugin-note` `btn-disable` `btn-enable` `btn-manage` |
| 主题管理 | `theme` `theme-now` `theme-other` `theme-name` `theme-img` `theme-author` `theme-style` `theme-activate` |
| 评论 | `cmt-note` |
| 图标 | `icon-*`（icon 字体类名，全部保留原样） |

### 钩子契约（调用点不可移动/删除）

- 页面分发：`Filter_Plugin_Admin_Other_Action`（admin/index.php switch default）
- 头部：`Filter_Plugin_Admin_Header`（admin_header.php）
- 菜单：`Filter_Plugin_Admin_LeftMenu` / `TopMenu`（ResponseAdmin_* 内）
- 子菜单：`Filter_Plugin_Admin_{Article,Page,Category,Comment,Member,Upload,Tag,Plugin,Theme,Module,Setting}Mng_SubMenu`
- 编辑页子菜单：`Filter_Plugin_{Edit,Category_Edit,Tag_Edit,Module_Edit,Member_Edit}_SubMenu`
- 辅助函数签名不变：`MakeLeftMenu` `MakeTopMenu` `MakeSubMenu` `BuildSafeCmdURL`

### 安全契约

- `admin_header.php` 的 CSP / X-Frame-Options / csrfToken meta 保留
- 新 CSS 必须是预编译静态文件（CSP 禁内联样式表链接以外的方案）
- 编辑页插件内联 JS 依赖 CSP nonce 机制，不动

## 二、现状引用关系

| 文件 | 角色 |
|---|---|
| `zb_system/css/admin2.css` | 后台主样式（admin_header.php 引用）→ 本次替换目标 |
| `zb_system/css/admin.css` | 登录页/错误页/misc 使用 → 二期再迁 |
| `zb_system/css/admin3.css` | 未被引用（历史遗留） |
| `zb_system/css/jquery-ui.custom.css` | jQuery-UI，短期共存 |
| `zb_system/image/icon/icon.css` | icon 字体，保留 |

## 三、实施计划

### 阶段① 契约固化 ✅（本文档）

### 阶段② 构建管线 ✅
- `zb_system/css/src/admin.src.css`：Tailwind v4 源文件（`@import "tailwindcss"` + `@theme` 设计 token + `@layer components` 旧类名桥）
- `@tailwindcss/cli`（v4.3.5）编译为 `zb_system/css/admin-modern.css`（~58KB，纯静态入库）
- `zb_system/css/package.json`：`npm run build` 编译 / `npm run watch` 增量
- admin_header.php 已切换为引用 admin-modern.css（admin2.css 保留在树内但后台不再加载）

### 阶段③ 框架层 ✅
- admin_header/top/left/footer 重写，全部 id 与钩子原位保留
- 移动端（<1024px）左菜单 off-canvas 抽屉，原生 JS（zb_system/script/admin-modern.js，外链非内联，CSP 安全）

### 阶段③-b 壳结构重构：HyperUI「Top bar with sidebar」✅（2026-12-02）
- 顶栏改 HyperUI 通栏模式（左侧 logo 区 + 右侧 #topmenu 用户导航），底色新增 token
  `--color-admin-header: #3a6ea5`（经典蓝，用户指定），`.header` 使用 `bg-admin-header`
- 壳结构按 HyperUI「Top bar with sidebar」重排：`body`（挂 `.group` + `data-sidebar="closed"`）
  → 顶栏 → `.admin-shell`（flex 容器）→ 遮罩 + 侧栏（admin_left.php 输出）+ `.main` 内容区；
  admin_footer.php 同时闭合 `.main` 与 `.admin-shell`
- 侧栏：桌面 lg(64rem) 起 sticky 常驻（顶栏之下，宽 w-64），<lg off-canvas 抽屉；
  `ul#leftmenu` 仍由 `ResponseAdmin_LeftMenu()` 原位输出，`MakeLeftMenu` 等签名未动
- 抽屉 JS 重写为 HyperUI 壳自带 vanilla 模式：状态写 `body[data-sidebar=open|closed]`，
  样式由 `group-data-[sidebar=open]:*` / `max-lg:group-data-[sidebar=open]:*` 变体类响应；
  含遮罩点击关闭、Esc 关闭并归还焦点到汉堡按钮、lg 断点自动复位、开抽屉两帧后聚焦首个链接；
  附加保留旧行为：移动端点击 #leftmenu 导航后自动收起
- **抽屉相关 id 全部保留不变**：`#adminSidebarToggle`（admin_top.php）、`#adminSidebar`（aside，
  admin_left.php）、`#adminSidebarBackdrop`（遮罩，admin_left.php，位置由 aside 之后移到 aside 之前）
- 结构性变更（新增语义类，非契约破坏）：`body` 新增 `group` 类与 `data-sidebar` 属性；
  顶栏内新增 `.header-start` 包裹汉堡按钮 + logo；新增 `.admin-shell` 壳容器；
  旧 `admin-drawer-open`/`admin-drawer-lock` 类机制废弃删除
- 新增 `zb_system/css/src/components-3p.html`：HyperUI app-shells 三个 light 组件
  （Sidebar with page header / Sidebar with grouped links / Top bar with sidebar）完整标记采样库，
  每段前注释标注来源 URL；admin.src.css 增加 `@source "./components-3p.html"`，
  插件直接复制 HyperUI 片段也能有编译好的类名。该文件仅供扫描，不被任何页面加载
- 验证：php -l 三个框架文件通过；npm run build 重编译成功（产物含 group-data 变体与
  --color-admin-header）；浏览器 DOM 断言见附录

### 阶段④ 逐页迁移 + 模板化 ✅
- `zb_system/admin/template/`：12 个管理页模板全部就位，Admin_* 函数退化为「备数据 + include」
- 每页迁移均做 CLI 渲染字节级对比：迁移前后输出一致（唯一允许差异为 table-scroll-x 包裹层 +34 字节）
- 5 个编辑页响应式改造（桌面双栏 + sticky 右栏，<lg 单列），钩子位置经标记函数断言精确保留
- login/error/misc 现代化，逻辑与字段零改动
- updatedb.php 确认为 AJAX 端点（无 UI），按原样保留
- phpunit：57 tests / 146 assertions 全过

### 阶段⑤ 收尾 ✅
- 插件兼容回归：全 6 类钩子测试插件验证通过（44/44 断言）；现有插件静态审计无硬缺口
- 契约类审计：兼容桥覆盖全部历史类名（module-icon / order_button 与旧 admin2.css 一致为无规则标记类，非回归）

## 四、已知问题与注意事项

> **2026-12-02 更新：已去除 HyperUI 依赖。** 布局参考 TailAdmin（CSS 完全自实现），核心页面统一使用自研组件类：`.card` / `.card-hd` / `.card-bd` / `.page-title` / `.form-grid` / `.form-field-label` / `.dropdown` / `.dropdown-panel` / `.dropdown-item` / `.dropdown-divider`（定义于 admin.src.css @layer components）。侧栏 active 项为 TailAdmin 风格：`bg-admin-primary/10` + 主色文字 + `box-shadow: inset 3px 0 0` 左侧主色指示条；`#leftmenu` 支持嵌套 ul（应用多层导航）。此前 HyperUI 采样库（components-3p.html）已删除；第三方组件若需使用由插件自行携带样式。图标库集成 remixicon 为待定项。

1. **登录失败表现为 HTTP 500（更正）**：ZBP 的 `ShowError()` 抛异常渲染错误页，状态码即 500。登录密码错误时 `cmd.php?act=verify` 返回 500 + 「登录失败」错误页，master 分支同样如此——这是 ZBP 自身的错误页行为，不是服务器故障，也非本次改造引入。（2026-12-02 复核：修正此前"环境既有问题"的误判。）
2. **浏览器缓存**：CSS 引用 `?v={blogversion}` 只在版本发布时变化，开发期热更新需手动清缓存。生产发布时随 blogversion 更新自动失效。
3. **插件视觉交互风险（静态审计发现，未实测）**：`AdminColor`（折叠菜单样式覆写）与 `app_zblogcn_admin_css`（left-logo 注入）两个插件的自带 CSS 假设旧版几何，启用时建议人工过一遍与新框架的组合表现。
4. **模块管理页 .widget-list**：为兼容 jQuery-UI 拖拽（helper:clone + connectToSortable）保留旧版 float 几何，勿改回 grid/flex。
5. jQuery / jQuery-UI 按方案保留；日期控件换原生 `<input type="date">` 列为后续可选项。

