/**
 * 把 basecoat 的浏览器端 JS 从 node_modules 复制到 zb_system/script/basecoat/。
 *
 * 为什么复制：运行时不允许依赖 Node，插件也要能直接 <script> 引用；
 * basecoat 组件脚本是普通 IIFE，按需加载即可（全部组件见 manifest 注释）。
 *
 * 用法：npm run vendor（build/watch 会自动先跑一次）
 */
const fs = require('fs');
const path = require('path');

const root = path.resolve(__dirname, '..');

// 包目录名在不同 npm 版本下可能是 basecoat-css 或 basecoat-css，两者都探测
const CANDIDATES = ['basecoat-css', 'basecoat-css', 'basecoat-css'];
const src = CANDIDATES
  .map((name) => path.join(root, 'node_modules', name, 'dist', 'js'))
  .find((dir) => fs.existsSync(dir));
const dest = path.resolve(root, '..', 'script', 'basecoat');

// 交付给后台运行时的组件（按需增删，其余组件可用 npm run vendor:all 补齐）
const COMPONENTS = [
  'basecoat',        // 核心：组件注册表 / init / theme
  'sidebar',         // 后台侧栏抽屉
  'dropdown-menu',   // 用户菜单 / 插件下拉
  'tabs',            // 标签页
  'toast',           // 轻提示
  'popover',         // 浮层
  'accordion',       // 折叠
];
// 说明：dialog / tooltip / progress / table / badge 等组件为纯 CSS，无需脚本。

function main() {
  if (!fs.existsSync(src)) {
    console.error('[vendor] basecoat 未安装，请先 npm install');
    process.exit(1);
  }
  fs.mkdirSync(dest, { recursive: true });

  let copied = 0;
  for (const name of COMPONENTS) {
    const from = path.join(src, `${name}.min.js`);
    if (!fs.existsSync(from)) {
      console.warn(`[vendor] 跳过 ${name}（未找到 ${name}.min.js）`);
      continue;
    }
    fs.copyFileSync(from, path.join(dest, `${name}.min.js`));
    copied += 1;
  }
  console.log(`[vendor] basecoat 脚本已同步 ${copied} 个 → ${path.relative(root, dest)}`);
}

main();