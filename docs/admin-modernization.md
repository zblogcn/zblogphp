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

### 阶段② 构建管线
- `zb_system/css/src/admin.css`：Tailwind v4 源文件（`@import "tailwindcss"` + `@theme` 设计 token + `@layer components` 旧类名桥）
- `@tailwindcss/cli` 编译为 `zb_system/css/admin2.css` 的替代品（同名替换，缓存 key 沿用 `?v={blogversion}`）
- 新增 `zb_system/css/package.json` + 构建说明，编译产物入库

### 阶段③ 框架层（admin_header / admin_top / admin_left / admin_footer）
- 新语义标记 + Tailwind 类，全部 id 与钩子原位保留
- 移动端左菜单 off-canvas（原生 JS ~50 行）
- `MakeLeftMenu/MakeTopMenu/MakeSubMenu` 签名与输出结构不动

### 阶段④ 逐页迁移 + 模板化
- 新增 `zb_system/admin/template/*.php`，Admin_* 函数退化为「备数据 + include 模板」
- SubMenu 钩子调用点写入模板内
- 顺序：SiteInfo → ArticleMng → edit.php → 其余管理页
- 每页迁移后对照原函数逐钩子核验

### 阶段⑤ 收尾
- 热门插件全钩子类型回归；`updatedb.php`、登录页补漏
- 表格窄屏方案统一（overflow-x 横滑）
- jQuery-UI 短期共存；日期控件换 `<input type="date">`（可选）
