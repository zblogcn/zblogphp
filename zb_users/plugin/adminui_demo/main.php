<?php
require '../../../zb_system/function/c_system_base.php';

require '../../../zb_system/function/c_system_admin.php';

$zbp->Load();

// 未登录直接访问管理页时，跳转登录页而不是报错误 6
if (0 == $zbp->user->ID) {
    Redirect($zbp->host . 'zb_system/login.php');
}

// 权限检查：root = 仅管理员（对应 plugin.xml <level>1</level>），失败报错误 6
$action = 'root';
if (!$zbp->CheckRights($action)) {
    $zbp->ShowError(6);

    exit;
}

// 插件未启用时禁止访问管理页，报错误 48
if (!$zbp->CheckPlugin('adminui_demo')) {
    $zbp->ShowError(48);

    exit;
}

$blogtitle = $zbp->lang['adminui_demo']['page_title'];

// 注意：不要用 $lang 作为本页局部变量名 —— admin_header.php 依赖全局 $lang（系统语言包）

// ---- 表单提交处理（CSRF：CheckIsRefererValid + 隐藏域 csrfToken，字段名与旧版保持一致）----
$cfg = $zbp->Config('adminui_demo');
if (count($_POST) > 0 && '1' == GetVars('demo_submit', 'POST')) {
    CheckIsRefererValid();
    $cfg->demo_text = GetVars('demo_text', 'POST');
    $cfg->demo_select = GetVars('demo_select', 'POST');
    $cfg->demo_radio = GetVars('demo_radio', 'POST');
    $cfg->demo_enabled = ('1' == GetVars('demo_enabled', 'POST')) ? '1' : '0';
    $cfg->demo_intro = GetVars('demo_intro', 'POST');
    $zbp->SaveConfig('adminui_demo');
    $zbp->SetHint('good');
    Redirect('./main.php');
}

$demoLang = $zbp->lang['adminui_demo'];

// 真实站点数据：最新文章（表格与时间线共用）
$demo_posts = $zbp->GetPostList(null, [['=', 'log_Type', 0]], ['log_ID' => 'DESC'], 8);

require $blogpath . 'zb_system/admin/admin_header.php';

require $blogpath . 'zb_system/admin/admin_top.php';
?>
<div id="divMain">
  <div class="divHeader"><?php echo $blogtitle; ?></div>
  <div class="divHeader2"><?php echo $demoLang['page_subtitle']; ?></div>
  <div class="SubMenu">
    <a href="#sec-stats" class="button"><span><?php echo $demoLang['tab_overview']; ?></span></a>
    <a href="#sec-basecoat" class="button"><span><?php echo $demoLang['tab_basecoat']; ?></span></a>
    <a href="#sec-form" class="button"><span><?php echo $demoLang['tab_form']; ?></span></a>
    <a href="#sec-table" class="button"><span><?php echo $demoLang['tab_table']; ?></span></a>
    <a href="#sec-badges" class="button"><span><?php echo $demoLang['tab_color']; ?></span></a>
    <a href="https://github.com/zblogcn/zblogphp" target="_blank" class="button ml-auto"><span><i class="icon-box-arrow-up-right"></i> <?php echo $demoLang['help']; ?></span></a>
  </div>
  <div id="divMain2">
    <p class="note mb-6"><?php echo $demoLang['demo_note']; ?></p>

    <div class="space-y-6">

      <!-- ================= 数据统计卡（analytics-dashboard Overview 布局，真实站点数据） ================= -->
      <section id="sec-stats" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_stats']; ?></h2>
        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
          <article class="flex flex-col gap-4 rounded-lg border border-admin-border bg-card p-6">
            <div class="inline-flex gap-2 self-end rounded-sm bg-admin-accent/15 p-1 text-admin-accent">
              <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
              <span class="sr-only">Increase: </span>
              <span class="text-xs font-medium">12.4%</span>
            </div>
            <div>
              <strong class="block text-sm font-medium text-admin-muted"><?php echo $demoLang['card_stat_posts']; ?></strong>
              <p>
                <span class="text-2xl font-medium text-admin-text"><?php echo (int) $zbp->cache->all_article_nums; ?></span>
                <span class="text-xs text-admin-muted"><?php echo $demoLang['stats_note']; ?></span>
              </p>
            </div>
          </article>
          <article class="flex flex-col gap-4 rounded-lg border border-admin-border bg-card p-6">
            <div class="inline-flex gap-2 self-end rounded-sm bg-admin-accent/15 p-1 text-admin-accent">
              <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
              <span class="sr-only">Increase: </span>
              <span class="text-xs font-medium">4.1%</span>
            </div>
            <div>
              <strong class="block text-sm font-medium text-admin-muted"><?php echo $demoLang['card_stat_comments']; ?></strong>
              <p>
                <span class="text-2xl font-medium text-admin-text"><?php echo (int) $zbp->cache->all_comment_nums; ?></span>
                <span class="text-xs text-admin-muted"><?php echo $demoLang['stats_note']; ?></span>
              </p>
            </div>
          </article>
          <article class="flex flex-col gap-4 rounded-lg border border-admin-border bg-card p-6">
            <div class="inline-flex gap-2 self-end rounded-sm bg-admin-danger/15 p-1 text-admin-danger">
              <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
              </svg>
              <span class="sr-only">Decrease: </span>
              <span class="text-xs font-medium">2.6%</span>
            </div>
            <div>
              <strong class="block text-sm font-medium text-admin-muted"><?php echo $demoLang['card_stat_members']; ?></strong>
              <p>
                <span class="text-2xl font-medium text-admin-text"><?php echo (int) $zbp->cache->all_member_nums; ?></span>
                <span class="text-xs text-admin-muted"><?php echo $demoLang['stats_note']; ?></span>
              </p>
            </div>
          </article>
        </div>
      </section>

      <!-- ================= 表单（form-layouts Sectioned，字段名与保存流程不变） ================= -->
      <!-- ================= Basecoat 原生组件（后台基础 UI，可直接复制到插件页） ================= -->
      <section id="sec-basecoat" class="scroll-mt-20 rounded-xl border border-border bg-card p-6">
        <h2 class="text-base font-semibold text-foreground"><?php echo $demoLang['sec_basecoat']; ?></h2>
        <p class="mt-1 text-sm text-muted-foreground"><?php echo $demoLang['sec_basecoat_tip']; ?></p>

        <div class="mt-5 grid gap-6 lg:grid-cols-2">
          <!-- 按钮 -->
          <div>
            <h3 class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">Button</h3>
            <div class="flex flex-wrap items-center gap-2">
              <button type="button" class="btn" data-variant="primary">主要</button>
              <button type="button" class="btn" data-variant="secondary">次要</button>
              <button type="button" class="btn" data-variant="outline">描边</button>
              <button type="button" class="btn" data-variant="ghost">幽灵</button>
              <button type="button" class="btn" data-variant="destructive">危险</button>
              <button type="button" class="btn" data-size="sm" data-variant="outline">小号</button>
              <button type="button" class="btn" data-size="icon" data-variant="ghost" aria-label="设置"><i class="icon-gear"></i></button>
            </div>
          </div>

          <!-- 徽标 -->
          <div>
            <h3 class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">Badge</h3>
            <div class="flex flex-wrap items-center gap-2">
              <span class="badge" data-variant="primary">主要</span>
              <span class="badge" data-variant="secondary">次要</span>
              <span class="badge" data-variant="outline">描边</span>
              <span class="badge" data-variant="destructive">危险</span>
              <span class="badge" data-variant="ghost">幽灵</span>
            </div>
          </div>

          <!-- 表单 -->
          <div>
            <h3 class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">Field / Input</h3>
            <div class="grid gap-3">
              <div class="field">
                <label for="demo-bc-input">标题</label>
                <input class="input" id="demo-bc-input" type="text" placeholder="请输入标题" />
                <p>字段说明走 .field &gt; p，自动使用弱化色。</p>
              </div>
              <div class="field">
                <label for="demo-bc-select">分类</label>
                <select class="select" id="demo-bc-select">
                  <option>默认分类</option>
                  <option>图文混排</option>
                </select>
              </div>
              <div class="field">
                <label for="demo-bc-switch">开关（原生 checkbox + role=switch）</label>
                <input class="input" type="checkbox" role="switch" id="demo-bc-switch" checked />
              </div>
            </div>
          </div>

          <!-- 提示 -->
          <div>
            <h3 class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">Alert</h3>
            <div class="grid gap-3">
              <div class="alert" role="alert">
                <i class="icon-info-circle-fill"></i>
                <section><p>普通提示：保存成功或一般说明。</p></section>
              </div>
              <div class="alert" role="alert" data-variant="destructive">
                <i class="icon-exclamation-triangle-fill"></i>
                <section><p>危险提示：删除等不可撤销操作。</p></section>
              </div>
            </div>
          </div>

          <!-- 标签页 -->
          <div>
            <h3 class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">Tabs</h3>
            <div class="tabs">
              <div role="tablist" aria-label="示例标签页">
                <button type="button" role="tab" aria-selected="true" aria-controls="demo-bc-panel-1">概览</button>
                <button type="button" role="tab" aria-selected="false" aria-controls="demo-bc-panel-2">详情</button>
              </div>
              <div role="tabpanel" id="demo-bc-panel-1" class="pt-3">这里是概览面板（tabs.js 负责切换与键盘导航）。</div>
              <div role="tabpanel" id="demo-bc-panel-2" class="pt-3" hidden>这里是详情面板。</div>
            </div>
          </div>

          <!-- 下拉菜单 -->
          <div>
            <h3 class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">Dropdown menu</h3>
            <div class="dropdown-menu" id="demo-bc-dd">
              <button type="button" class="btn" data-variant="outline" aria-haspopup="menu" aria-controls="demo-bc-dd-menu" aria-expanded="false">
                操作 <i class="icon-chevron-down"></i>
              </button>
              <div data-popover aria-hidden="true" data-align="start">
                <div role="menu" id="demo-bc-dd-menu" aria-labelledby="demo-bc-dd-trigger">
                  <div role="heading">文章</div>
                  <a role="menuitem" href="#sec-basecoat"><i class="icon-pencil-square"></i>编辑</a>
                  <a role="menuitem" href="#sec-basecoat"><i class="icon-files"></i>复制</a>
                  <hr role="separator" />
                  <a role="menuitem" href="#sec-basecoat" data-variant="destructive"><i class="icon-trash"></i>删除</a>
                </div>
              </div>
            </div>
          </div>

          <!-- 进度 / 头像 / 空状态 -->
          <div>
            <h3 class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">Progress / Avatar / Kbd</h3>
            <div class="flex items-center gap-3">
              <div class="progress h-2 flex-1 rounded-full bg-muted"><span style="width:62%"></span></div>
              <span class="text-xs text-muted-foreground">62%</span>
            </div>
            <div class="mt-3 flex items-center gap-2">
              <span class="avatar"><img src="<?php echo $zbp->user->Avatar; ?>" alt="" /></span>
              <span class="avatar" data-size="sm"><img src="<?php echo $zbp->user->Avatar; ?>" alt="" /></span>
              <kbd class="kbd">Ctrl</kbd><span class="text-xs text-muted-foreground">+</span><kbd class="kbd">K</kbd>
            </div>
          </div>

          <!-- 空状态 -->
          <div>
            <h3 class="mb-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">Empty</h3>
            <div class="empty rounded-lg border border-dashed border-border px-4 py-6">
              <header>
                <figure><i class="icon-inbox text-2xl text-muted-foreground"></i></figure>
                <h3 class="mt-2 text-sm font-medium">暂无内容</h3>
                <p class="text-xs text-muted-foreground">列表为空时给一句可操作的说明。</p>
              </header>
            </div>
          </div>
        </div>
      </section>

      <section id="sec-form" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_form']; ?></h2>
        <form id="edit" name="edit" method="post" action="#" class="mt-2 divide-y divide-admin-border">
          <input type="hidden" name="csrfToken" value="<?php echo $zbp->GetCSRFToken(); ?>">
          <input type="hidden" name="demo_submit" value="1">

          <div class="grid grid-cols-1 gap-6 py-6 first:pt-0 md:grid-cols-3">
            <div>
              <h3 class="text-base font-semibold text-admin-text"><?php echo $demoLang['form_section_info']; ?></h3>
              <p class="mt-1 text-sm text-admin-muted"><?php echo $demoLang['field_text_tip']; ?></p>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:col-span-2">
              <div>
                <label for="demo_text" class="block text-sm font-medium text-admin-text"><?php echo $demoLang['field_text']; ?> <span class="star">*</span></label>
                <input type="text" name="demo_text" id="demo_text" value="<?php echo htmlspecialchars($cfg->demo_text); ?>" class="mt-1 w-full rounded-md border-admin-border text-sm text-admin-text shadow-xs" />
              </div>
              <div>
                <label for="demo_select" class="block text-sm font-medium text-admin-text"><?php echo $demoLang['field_select']; ?></label>
                <select name="demo_select" id="demo_select" class="mt-1 w-full rounded-md border-admin-border text-sm text-admin-text shadow-xs">
                  <option value="a" <?php if ('a' == $cfg->demo_select) {
                      echo 'selected="selected"';
                  } ?>>Option A</option>
                  <option value="b" <?php if ('b' == $cfg->demo_select) {
                      echo 'selected="selected"';
                  } ?>>Option B</option>
                  <option value="c" <?php if ('c' == $cfg->demo_select) {
                      echo 'selected="selected"';
                  } ?>>Option C</option>
                </select>
              </div>
              <div class="sm:col-span-2">
                <label for="demo_intro" class="block text-sm font-medium text-admin-text"><?php echo $demoLang['field_textarea']; ?></label>
                <textarea id="demo_intro" name="demo_intro" rows="3" class="mt-1 w-full rounded-md border-admin-border text-sm text-admin-text shadow-xs"><?php echo htmlspecialchars($cfg->HasKey('demo_intro') ? $cfg->demo_intro : ''); ?></textarea>
                <p class="mt-1 text-xs text-admin-muted"><?php echo $demoLang['demo_text_small']; ?></p>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 gap-6 py-6 md:grid-cols-3">
            <div>
              <h3 class="text-base font-semibold text-admin-text"><?php echo $demoLang['form_section_opts']; ?></h3>
              <p class="mt-1 text-sm text-admin-muted"><?php echo $demoLang['form_section_opts_desc']; ?></p>
            </div>
            <div class="space-y-4 md:col-span-2">
              <fieldset class="space-y-3">
                <legend class="sr-only"><?php echo $demoLang['field_radio']; ?></legend>
                <label for="demo_radio_a" class="flex items-center justify-between gap-4 rounded border border-admin-border bg-card p-3 text-sm font-medium shadow-sm transition-colors hover:bg-admin-bg has-checked:border-blue-600 has-checked:ring-1 has-checked:ring-blue-600">
                  <p class="text-admin-text"><?php echo $demoLang['radio_a']; ?></p>
                  <input type="radio" name="demo_radio" value="a" id="demo_radio_a" class="sr-only" <?php if ('a' == $cfg->demo_radio) {
                      echo 'checked="checked"';
                  } ?> />
                </label>
                <label for="demo_radio_b" class="flex items-center justify-between gap-4 rounded border border-admin-border bg-card p-3 text-sm font-medium shadow-sm transition-colors hover:bg-admin-bg has-checked:border-blue-600 has-checked:ring-1 has-checked:ring-blue-600">
                  <p class="text-admin-text"><?php echo $demoLang['radio_b']; ?></p>
                  <input type="radio" name="demo_radio" value="b" id="demo_radio_b" class="sr-only" <?php if ('b' == $cfg->demo_radio) {
                      echo 'checked="checked"';
                  } ?> />
                </label>
              </fieldset>

              <fieldset>
                <legend class="sr-only">Checkboxes</legend>
                <div class="flex flex-col items-start gap-3">
                  <label for="demo_cb_1" class="inline-flex items-center gap-3">
                    <input type="checkbox" class="size-5 rounded border-admin-border shadow-sm" id="demo_cb_1" />
                    <span class="font-medium text-admin-text"><?php echo $demoLang['cb_1']; ?></span>
                  </label>
                  <label for="demo_cb_2" class="inline-flex items-center gap-3">
                    <input type="checkbox" class="size-5 rounded border-admin-border shadow-sm" id="demo_cb_2" />
                    <span class="font-medium text-admin-text"><?php echo $demoLang['cb_2']; ?></span>
                  </label>
                </div>
              </fieldset>

              <div class="flex flex-wrap items-center gap-4">
                <label for="demo_enabled" class="relative inline-block h-8 w-14 rounded-full bg-admin-border transition-colors has-checked:bg-green-500">
                  <input type="checkbox" name="demo_enabled" id="demo_enabled" value="1" class="peer sr-only" <?php if ('1' == $cfg->demo_enabled) {
                      echo 'checked="checked"';
                  } ?> />
                  <span class="absolute inset-y-0 start-0 m-1 size-6 rounded-full bg-card transition-[inset-inline-start] peer-checked:start-6"></span>
                </label>
                <span class="text-sm font-medium text-admin-text"><?php echo $demoLang['field_enabled']; ?></span>
              </div>
            </div>
          </div>

          <div class="flex flex-wrap justify-end gap-3 py-6">
            <button type="button" class="rounded-md border border-admin-border bg-card px-4 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg"><?php echo $demoLang['btn_plain']; ?></button>
            <button type="submit" class="rounded-md bg-admin-primary px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-admin-sidebar"><?php echo $zbp->lang['msg']['submit']; ?></button>
          </div>
        </form>
      </section>

      <!-- ================= 表格（tables Base，真实文章数据）+ 分页（pagination Navigation） ================= -->
      <section id="sec-table" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_table']; ?></h2>
        <div role="region" aria-label="<?php echo $demoLang['sec_table']; ?>" tabindex="0" class="mt-4 overflow-x-auto">
          <table class="min-w-full divide-y-2 divide-admin-border">
            <thead class="ltr:text-left rtl:text-right">
              <tr class="*:font-medium *:text-admin-text">
                <th class="px-3 py-2 whitespace-nowrap"><?php echo $demoLang['th_id']; ?></th>
                <th class="px-3 py-2 whitespace-nowrap"><?php echo $demoLang['th_title']; ?></th>
                <th class="px-3 py-2 whitespace-nowrap"><?php echo $demoLang['th_author']; ?></th>
                <th class="px-3 py-2 whitespace-nowrap"><?php echo $demoLang['th_status']; ?></th>
                <th class="px-3 py-2 whitespace-nowrap"><?php echo $demoLang['th_time']; ?></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-admin-border">
              <?php foreach ($demo_posts as $post) { ?>
              <tr class="*:text-admin-text *:first:font-medium">
                <td class="px-3 py-2 whitespace-nowrap"><?php echo $post->ID; ?></td>
                <td class="px-3 py-2 whitespace-nowrap"><a href="<?php echo $post->Url; ?>" target="_blank"><?php echo htmlspecialchars($post->Title); ?></a></td>
                <td class="px-3 py-2 whitespace-nowrap"><?php echo htmlspecialchars($post->Author->Name); ?></td>
                <td class="px-3 py-2 whitespace-nowrap">
                  <?php if (0 == $post->Status) { ?>
                  <span class="rounded-full bg-admin-accent/15 px-2.5 py-0.5 text-xs font-medium text-admin-accent"><?php echo $post->StatusName; ?></span>
                  <?php } else { ?>
                  <span class="rounded-full bg-admin-bg px-2.5 py-0.5 text-xs font-medium text-admin-muted"><?php echo $post->StatusName; ?></span>
                  <?php } ?>
                </td>
                <td class="px-3 py-2 whitespace-nowrap"><?php echo $post->Time('Y-m-d'); ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>

        <p class="js-tip mt-3"><?php echo $demoLang['pagebar_tip']; ?></p>
        <nav aria-label="Pagination" class="mt-2">
          <ul class="flex flex-wrap justify-center gap-1 text-admin-text">
            <li>
              <a href="#" class="grid size-8 place-content-center rounded border border-admin-border transition-colors hover:bg-admin-bg rtl:rotate-180" aria-label="Previous page">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
              </a>
            </li>
            <li><a href="#" class="block size-8 rounded border border-admin-border text-center text-sm/8 font-medium transition-colors hover:bg-admin-bg">1</a></li>
            <li class="block size-8 rounded border border-indigo-600 bg-admin-primary text-center text-sm/8 font-medium text-white" aria-current="page">2</li>
            <li><a href="#" class="block size-8 rounded border border-admin-border text-center text-sm/8 font-medium transition-colors hover:bg-admin-bg">3</a></li>
            <li><a href="#" class="block size-8 rounded border border-admin-border text-center text-sm/8 font-medium transition-colors hover:bg-admin-bg">4</a></li>
            <li>
              <a href="#" class="grid size-8 place-content-center rounded border border-admin-border transition-colors hover:bg-admin-bg rtl:rotate-180" aria-label="Next page">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
              </a>
            </li>
          </ul>
        </nav>
      </section>

      <!-- ================= 手风琴（accordions Base，native details） ================= -->
      <section id="sec-accordions" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_accordions']; ?></h2>
        <div class="mt-4 space-y-2">
          <details class="group rounded-lg border border-admin-border bg-card [&_summary::-webkit-details-marker]:hidden">
            <summary class="flex cursor-pointer items-center justify-between gap-4 rounded-lg px-4 py-3 font-medium text-admin-text hover:bg-admin-bg">
              <span class="flex items-center gap-3"><span><?php echo $demoLang['acc_q1']; ?></span></span>
              <svg aria-hidden="true" class="size-5 shrink-0 transition-transform duration-300 group-open:-rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </summary>
            <div class="px-4 pb-4"><p class="text-pretty text-admin-text"><?php echo $demoLang['acc_a1']; ?></p></div>
          </details>
          <details class="group rounded-lg border border-admin-border bg-card [&_summary::-webkit-details-marker]:hidden">
            <summary class="flex cursor-pointer items-center justify-between gap-4 rounded-lg px-4 py-3 font-medium text-admin-text hover:bg-admin-bg">
              <span class="flex items-center gap-3"><span><?php echo $demoLang['acc_q2']; ?></span></span>
              <svg aria-hidden="true" class="size-5 shrink-0 transition-transform duration-300 group-open:-rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </summary>
            <div class="px-4 pb-4"><p class="text-pretty text-admin-text"><?php echo $demoLang['acc_a2']; ?></p></div>
          </details>
          <details class="group rounded-lg border border-admin-border bg-card [&_summary::-webkit-details-marker]:hidden">
            <summary class="flex cursor-pointer items-center justify-between gap-4 rounded-lg px-4 py-3 font-medium text-admin-text hover:bg-admin-bg">
              <span class="flex items-center gap-3"><span><?php echo $demoLang['acc_q3']; ?></span></span>
              <svg aria-hidden="true" class="size-5 shrink-0 transition-transform duration-300 group-open:-rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </summary>
            <div class="px-4 pb-4"><p class="text-pretty text-admin-text"><?php echo $demoLang['acc_a3']; ?></p></div>
          </details>
        </div>
      </section>

      <!-- ================= 头像（avatars Base + Initials，真实用户头像） ================= -->
      <section id="sec-avatars" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_avatars']; ?></h2>
        <div class="mt-4 flex flex-wrap items-center gap-4">
          <img alt="<?php echo htmlspecialchars($zbp->user->StaticName); ?>" src="<?php echo $zbp->user->Avatar; ?>" class="size-8 rounded-full object-cover" />
          <img alt="<?php echo htmlspecialchars($zbp->user->StaticName); ?>" src="<?php echo $zbp->user->Avatar; ?>" class="size-10 rounded-full object-cover" />
          <img alt="<?php echo htmlspecialchars($zbp->user->StaticName); ?>" src="<?php echo $zbp->user->Avatar; ?>" class="size-12 rounded-full object-cover" />
          <span class="flex size-10 items-center justify-center rounded-full bg-admin-primary/15 text-sm font-medium text-blue-700"><?php echo htmlspecialchars(mb_substr($zbp->user->StaticName, 0, 1, 'UTF-8')); ?></span>
          <span class="flex size-10 items-center justify-center rounded-full bg-admin-bg text-sm font-medium text-admin-text"><?php echo $demoLang['nav_name'][0]; ?></span>
          <div class="flex -space-x-2">
            <img alt="<?php echo htmlspecialchars($zbp->user->StaticName); ?>" src="<?php echo $zbp->user->Avatar; ?>" class="size-10 rounded-full object-cover ring-2 ring-white" />
            <span class="flex size-10 items-center justify-center rounded-full bg-admin-bg text-sm font-medium text-admin-text ring-2 ring-white">+9</span>
          </div>
        </div>
      </section>

      <!-- ================= 徽章（badges Base + 设计 token 色块） ================= -->
      <section id="sec-badges" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_badges']; ?></h2>
        <p class="mt-1 text-sm text-admin-muted"><?php echo $demoLang['color_tip']; ?></p>
        <div class="mt-4 flex flex-wrap items-center gap-2">
          <span class="rounded-full bg-admin-accent/15 px-2.5 py-0.5 text-sm whitespace-nowrap text-admin-accent"><?php echo $demoLang['badge_on']; ?></span>
          <span class="rounded-full bg-admin-danger/15 px-2.5 py-0.5 text-sm whitespace-nowrap text-admin-danger"><?php echo $demoLang['badge_off']; ?></span>
          <span class="rounded-full bg-admin-bg px-2.5 py-0.5 text-sm whitespace-nowrap text-admin-muted"><?php echo $demoLang['badge_draft']; ?></span>
          <span class="rounded-full border border-admin-muted px-2.5 py-0.5 text-sm whitespace-nowrap text-admin-text"><?php echo $demoLang['badge_tag']; ?></span>
        </div>
        <p class="mt-4 text-sm font-semibold text-admin-text"><?php echo $demoLang['color_title']; ?></p>
        <div class="mt-2 flex flex-wrap gap-2">
          <span class="rounded-admin bg-admin-primary px-3 py-1.5 text-xs font-medium text-white">bg-admin-primary</span>
          <span class="rounded-admin bg-admin-accent px-3 py-1.5 text-xs font-medium text-white">bg-admin-accent</span>
          <span class="rounded-admin bg-admin-danger px-3 py-1.5 text-xs font-medium text-white">bg-admin-danger</span>
          <span class="rounded-admin border border-admin-border bg-admin-bg px-3 py-1.5 text-xs font-medium text-admin-text">bg-admin-bg</span>
        </div>
      </section>

      <!-- ================= 面包屑（breadcrumbs Base） ================= -->
      <section id="sec-breadcrumbs" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_breadcrumbs']; ?></h2>
        <nav aria-label="Breadcrumb" class="mt-4">
          <ol class="flex items-center gap-1 text-sm text-admin-text">
            <li><a href="<?php echo $bloghost; ?>" class="block transition-colors hover:text-admin-text"><?php echo $demoLang['crumb_home']; ?></a></li>
            <li class="rtl:rotate-180">
              <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
              </svg>
            </li>
            <li><a href="#sec-stats" class="block transition-colors hover:text-admin-text"><?php echo $demoLang['crumb_admin']; ?></a></li>
            <li class="rtl:rotate-180">
              <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
              </svg>
            </li>
            <li><span class="block"><?php echo $demoLang['crumb_demo']; ?></span></li>
          </ol>
        </nav>
      </section>

      <!-- ================= 按钮组（button-groups Base + Main and secondary） ================= -->
      <section id="sec-buttons" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_buttons']; ?></h2>
        <div class="mt-4 flex flex-wrap items-center gap-4">
          <div class="inline-flex">
            <a href="#sec-stats" class="rounded-s-sm border border-admin-border px-3 py-2 font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text"><?php echo $demoLang['btn_view']; ?></a>
            <a href="#sec-form" class="-ms-px border border-admin-border px-3 py-2 font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text"><?php echo $demoLang['btn_edit']; ?></a>
            <button type="button" class="-ms-px rounded-e-sm border border-admin-border px-3 py-2 font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text disabled:pointer-events-auto disabled:opacity-50"><?php echo $demoLang['btn_delete']; ?></button>
          </div>
          <div class="inline-flex gap-2">
            <button type="button" class="rounded-md bg-admin-primary px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-admin-sidebar"><?php echo $zbp->lang['msg']['submit']; ?></button>
            <button type="button" class="rounded-md border border-admin-border bg-card px-4 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg"><?php echo $demoLang['btn_plain']; ?></button>
          </div>
        </div>
      </section>

      <!-- ================= 详情列表（details-list Base，真实站点信息） ================= -->
      <section id="sec-details" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_details']; ?></h2>
        <div class="mt-4 flow-root">
          <dl class="-my-3 divide-y divide-admin-border text-sm">
            <div class="grid grid-cols-1 gap-1 py-3 sm:grid-cols-3 sm:gap-4">
              <dt class="font-medium text-admin-text"><?php echo $demoLang['dl_version']; ?></dt>
              <dd class="text-admin-text sm:col-span-2">Z-BlogPHP <?php echo htmlspecialchars($zbp->version); ?></dd>
            </div>
            <div class="grid grid-cols-1 gap-1 py-3 sm:grid-cols-3 sm:gap-4">
              <dt class="font-medium text-admin-text"><?php echo $demoLang['dl_php']; ?></dt>
              <dd class="text-admin-text sm:col-span-2"><?php echo htmlspecialchars(PHP_VERSION); ?></dd>
            </div>
            <div class="grid grid-cols-1 gap-1 py-3 sm:grid-cols-3 sm:gap-4">
              <dt class="font-medium text-admin-text"><?php echo $demoLang['dl_url']; ?></dt>
              <dd class="text-admin-text sm:col-span-2"><a href="<?php echo $bloghost; ?>" target="_blank"><?php echo htmlspecialchars($bloghost); ?></a></dd>
            </div>
            <div class="grid grid-cols-1 gap-1 py-3 sm:grid-cols-3 sm:gap-4">
              <dt class="font-medium text-admin-text"><?php echo $demoLang['dl_db']; ?></dt>
              <dd class="text-admin-text sm:col-span-2"><?php echo htmlspecialchars($zbp->option['ZC_DATABASE_TYPE']); ?></dd>
            </div>
          </dl>
        </div>
      </section>

      <!-- ================= 分隔线（dividers Base） ================= -->
      <section id="sec-dividers" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_dividers']; ?></h2>
        <span class="mt-6 flex items-center">
          <span class="h-px flex-1 bg-admin-border"></span>
          <span class="shrink-0 px-4 text-admin-text"><?php echo $demoLang['badge_tag']; ?></span>
          <span class="h-px flex-1 bg-admin-border"></span>
        </span>
      </section>

      <!-- ================= 下拉（dropdown Base，页面内小 JS，模式同框架层用户菜单） ================= -->
      <section id="sec-dropdowns" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_dropdowns']; ?></h2>
        <div class="mt-4 flex flex-wrap items-start gap-6">
          <div class="relative inline-flex" data-demo-dropdown>
            <button type="button" data-demo-dropdown-trigger aria-haspopup="menu" aria-expanded="false" aria-controls="demoDropdownPanel1" class="inline-flex items-center gap-1.5 rounded border border-admin-border bg-card px-3 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text">
              <?php echo $demoLang['btn_view']; ?>
              <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
              </svg>
            </button>
            <div id="demoDropdownPanel1" data-demo-dropdown-panel role="menu" class="hidden absolute start-0 top-12 z-20 w-44 overflow-hidden rounded border border-admin-border bg-card shadow-sm">
              <a href="#sec-stats" role="menuitem" class="block px-3 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text"><?php echo $demoLang['tab_overview']; ?></a>
              <a href="#sec-table" role="menuitem" class="block px-3 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text"><?php echo $demoLang['tab_table']; ?></a>
              <a href="#sec-toasts" role="menuitem" class="block px-3 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text"><?php echo $demoLang['sec_toasts']; ?></a>
            </div>
          </div>
          <div class="relative inline-flex" data-demo-dropdown>
            <button type="button" data-demo-dropdown-trigger aria-haspopup="menu" aria-expanded="false" aria-controls="demoDropdownPanel2" class="inline-flex items-center gap-1.5 rounded border border-admin-border bg-card px-3 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text">
              <?php echo $demoLang['btn_edit']; ?>
              <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
              </svg>
            </button>
            <div id="demoDropdownPanel2" data-demo-dropdown-panel role="menu" class="hidden absolute start-0 top-12 z-20 w-44 overflow-hidden rounded border border-admin-border bg-card shadow-sm">
              <a href="#sec-accordions" role="menuitem" class="block px-3 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text"><?php echo $demoLang['sec_accordions']; ?></a>
              <a href="#sec-timelines" role="menuitem" class="block px-3 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text"><?php echo $demoLang['sec_timelines']; ?></a>
              <a href="#sec-tabs" role="menuitem" class="block px-3 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg hover:text-admin-text"><?php echo $demoLang['sec_tabs']; ?></a>
            </div>
          </div>
        </div>
      </section>

      <!-- ================= 空状态（empty-states「Create first item」） ================= -->
      <section id="sec-empty-states" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_empty']; ?></h2>
        <div class="mt-4 flex justify-center py-6">
          <div class="max-w-md text-center">
            <h3 class="text-lg font-semibold text-admin-text"><?php echo $demoLang['empty_title']; ?></h3>
            <p class="mt-2 text-pretty text-admin-muted"><?php echo $demoLang['empty_text']; ?></p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-x-4 gap-y-3">
              <button type="button" class="rounded-lg bg-admin-primary px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"><?php echo $demoLang['empty_btn']; ?></button>
              <a href="#sec-table" class="text-sm font-medium text-admin-primary underline underline-offset-4 hover:text-indigo-700"><?php echo $demoLang['empty_link']; ?></a>
            </div>
          </div>
        </div>
      </section>

      <!-- ================= 加载器（loaders Spinner） ================= -->
      <section id="sec-loaders" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_loaders']; ?></h2>
        <div class="mt-4 flex flex-wrap items-center gap-8">
          <div role="status" aria-label="Loading">
            <svg class="size-8 animate-spin text-admin-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
          <div class="flex items-center gap-3" role="status" aria-label="Loading">
            <svg class="size-5 animate-spin text-admin-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-sm text-admin-muted"><?php echo $demoLang['spinner_tip']; ?></span>
          </div>
        </div>
      </section>

      <!-- ================= 进度条（progress-bars Basic + labels） ================= -->
      <section id="sec-progress" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_progress']; ?></h2>
        <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
          <div role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" aria-label="Progress">
            <p class="text-sm font-medium text-admin-text">25%</p>
            <div class="mt-2 h-2 w-full rounded-full bg-admin-bg">
              <div class="h-full rounded-full bg-admin-primary" style="width: 25%"></div>
            </div>
          </div>
          <div role="progressbar" aria-valuenow="68" aria-valuemin="0" aria-valuemax="100" aria-label="Progress">
            <p class="text-sm font-medium text-admin-text">68%</p>
            <div class="mt-2 h-2 w-full rounded-full bg-admin-bg">
              <div class="h-full rounded-full bg-green-600" style="width: 68%"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- ================= 步骤（steps「Title, step/total and progress bar」） ================= -->
      <section id="sec-steps" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_steps']; ?></h2>
        <div class="mt-4 space-y-4">
          <div>
            <p class="text-xs font-medium text-admin-muted"><?php echo $demoLang['steps_label']; ?> 2/3</p>
            <div class="mt-2 overflow-hidden rounded-full bg-admin-bg">
              <div class="h-2 w-2/3 rounded-full bg-blue-500"></div>
            </div>
          </div>
          <div>
            <p class="text-xs font-medium text-admin-muted"><?php echo $demoLang['steps_label']; ?> 3/3</p>
            <div class="mt-2 overflow-hidden rounded-full bg-admin-bg">
              <div class="h-2 w-full rounded-full bg-blue-500"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- ================= 选项卡（tabs Base，页面内小 JS） ================= -->
      <section id="sec-tabs" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_tabs']; ?></h2>
        <div class="mt-4 overflow-x-auto">
          <div role="tablist" aria-label="<?php echo $demoLang['sec_tabs']; ?>" class="flex w-max gap-1">
            <button type="button" role="tab" id="demo-tab-0" aria-controls="demo-panel-0" aria-selected="true" tabindex="0" class="shrink-0 rounded-md px-3 py-2 text-sm font-medium text-admin-muted hover:text-admin-text aria-selected:bg-admin-bg aria-selected:text-admin-text">
              <?php echo $demoLang['tabd_1']; ?>
            </button>
            <button type="button" role="tab" id="demo-tab-1" aria-controls="demo-panel-1" aria-selected="false" tabindex="-1" class="shrink-0 rounded-md px-3 py-2 text-sm font-medium text-admin-muted hover:text-admin-text aria-selected:bg-admin-bg aria-selected:text-admin-text">
              <?php echo $demoLang['tabd_2']; ?>
            </button>
            <button type="button" role="tab" id="demo-tab-2" aria-controls="demo-panel-2" aria-selected="false" tabindex="-1" class="shrink-0 rounded-md px-3 py-2 text-sm font-medium text-admin-muted hover:text-admin-text aria-selected:bg-admin-bg aria-selected:text-admin-text">
              <?php echo $demoLang['tabd_3']; ?>
            </button>
          </div>
        </div>
        <div role="tabpanel" id="demo-panel-0" aria-labelledby="demo-tab-0" tabindex="0" class="mt-4 text-pretty text-admin-text">
          <?php echo $demoLang['demo_text_paragraph']; ?>
        </div>
        <div role="tabpanel" id="demo-panel-1" aria-labelledby="demo-tab-1" tabindex="0" hidden class="mt-4 text-pretty text-admin-text">
          <?php echo $demoLang['demo_tip']; ?>
        </div>
        <div role="tabpanel" id="demo-panel-2" aria-labelledby="demo-tab-2" tabindex="0" hidden class="mt-4 text-pretty text-admin-text">
          <?php echo $demoLang['js_tip_note']; ?>
        </div>
      </section>

      <!-- ================= 时间线（timelines Vertical，真实最新文章数据） ================= -->
      <section id="sec-timelines" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_timelines']; ?></h2>
        <ol class="relative mt-4 space-y-8 before:absolute before:-ms-px before:h-full before:w-0.5 before:rounded-full before:bg-admin-bg">
          <?php $demo_tl_i = 0;
          foreach ($demo_posts as $post) {
              ++$demo_tl_i;
              if ($demo_tl_i > 3) {
                  break;
              } ?>
          <li class="relative -ms-1.5 flex items-start gap-4">
            <span class="size-3 shrink-0 rounded-full bg-admin-primary"></span>
            <div class="-mt-2">
              <time class="text-xs/none font-medium text-admin-text"><?php echo $post->Time('Y-m-d'); ?></time>
              <h3 class="text-base font-bold text-admin-text"><a href="<?php echo $post->Url; ?>" target="_blank"><?php echo htmlspecialchars($post->Title); ?></a></h3>
              <p class="mt-0.5 text-sm text-admin-text"><?php echo htmlspecialchars($post->Author->Name); ?> · <?php echo htmlspecialchars($post->Category->Name); ?></p>
            </div>
          </li>
          <?php } ?>
        </ol>
      </section>

      <!-- ================= 提示浮层（toasts Success，页面内小 JS 关闭） ================= -->
      <section id="sec-toasts" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_toasts']; ?></h2>
        <div class="mt-4 max-w-md space-y-3">
          <div data-demo-toast role="status" class="overflow-hidden rounded-xl bg-card p-4 shadow-xl ring-1 ring-admin-border">
            <div class="flex items-start gap-3">
              <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-600 ring-1 ring-green-600/20 ring-inset">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
              </span>
              <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-admin-text"><?php echo $demoLang['toast_title']; ?></p>
                <p class="mt-1 text-sm text-admin-muted"><?php echo $demoLang['toast_text']; ?></p>
                <a href="#sec-table" class="mt-2 inline-block rounded-sm text-sm font-medium text-admin-accent underline underline-offset-4 hover:no-underline"><?php echo $demoLang['toast_link']; ?></a>
              </div>
              <button type="button" data-demo-toast-dismiss class="-m-1 shrink-0 rounded-md p-1 text-admin-muted hover:bg-admin-bg hover:text-admin-text">
                <span class="sr-only">Dismiss</span>
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- ================= 开关（toggles Base，装饰演示；可保存开关见上方表单） ================= -->
      <section id="sec-toggles" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_toggles']; ?></h2>
        <p class="mt-1 text-sm text-admin-muted"><?php echo $demoLang['toggle_tip']; ?></p>
        <div class="mt-4 flex flex-wrap items-center gap-8">
          <div class="flex items-center gap-3">
            <label for="demo_toggle_1" class="relative inline-block h-8 w-14 rounded-full bg-admin-border transition-colors has-checked:bg-green-500">
              <input type="checkbox" id="demo_toggle_1" class="peer sr-only" />
              <span class="absolute inset-y-0 start-0 m-1 size-6 rounded-full bg-card transition-[inset-inline-start] peer-checked:start-6"></span>
            </label>
            <span class="text-sm font-medium text-admin-text"><?php echo $demoLang['toggle_label_1']; ?></span>
          </div>
          <div class="flex items-center gap-3">
            <label for="demo_toggle_2" class="relative inline-block h-8 w-14 rounded-full bg-admin-border transition-colors has-checked:bg-admin-primary">
              <input type="checkbox" id="demo_toggle_2" class="peer sr-only" />
              <span class="absolute inset-y-0 start-0 m-1 size-6 rounded-full bg-card transition-[inset-inline-start] peer-checked:start-6"></span>
            </label>
            <span class="text-sm font-medium text-admin-text"><?php echo $demoLang['toggle_label_2']; ?></span>
          </div>
        </div>
      </section>

      <!-- ================= 模态（native &lt;dialog&gt;，原生 JS showModal/close） ================= -->
      <section id="sec-modal" class="scroll-mt-20 rounded-lg border border-admin-border bg-card p-6">
        <h2 class="text-base font-semibold text-admin-text"><?php echo $demoLang['sec_modal']; ?></h2>
        <div class="mt-4">
          <button type="button" data-demo-dialog-open class="rounded-md bg-admin-primary px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-admin-sidebar"><?php echo $demoLang['dlg_open']; ?></button>
        </div>
      </section>

    </div><!-- /.space-y-6 -->

    <dialog id="demoDialog" class="w-full max-w-md rounded-lg p-6 backdrop:bg-admin-primary/50">
      <h3 class="text-base font-semibold text-admin-text"><?php echo $demoLang['dlg_title']; ?></h3>
      <p class="mt-2 text-sm text-admin-muted"><?php echo $demoLang['dlg_text']; ?></p>
      <div class="mt-6 flex justify-end">
        <button type="button" data-demo-dialog-close class="rounded-md border border-admin-border bg-card px-4 py-2 text-sm font-medium text-admin-text transition-colors hover:bg-admin-bg"><?php echo $demoLang['dlg_close']; ?></button>
      </div>
    </dialog>

    <script type="text/javascript">ActiveLeftMenu("aAlmaAdminUIDemo");</script>
    <script type="text/javascript">AddHeaderIcon("<?php echo $bloghost . 'zb_users/plugin/adminui_demo/logo.png'; ?>");</script>
    <script type="text/javascript">
      // 全部为原生 JS（无框架、无 Alpine），CSP 下可内联（现有后台页面即如此）
      (function () {
        'use strict';

        // —— 下拉：模式同框架层用户菜单（点击触发器切换，点击外部 / Esc 关闭）——
        var ddRoots = document.querySelectorAll('[data-demo-dropdown]');
        function demoCloseDropdowns() {
          Array.prototype.forEach.call(document.querySelectorAll('[data-demo-dropdown-panel]'), function (p) {
            p.classList.add('hidden');
          });
          Array.prototype.forEach.call(document.querySelectorAll('[data-demo-dropdown-trigger]'), function (t) {
            t.setAttribute('aria-expanded', 'false');
          });
        }
        Array.prototype.forEach.call(document.querySelectorAll('[data-demo-dropdown-trigger]'), function (btn) {
          btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var root = btn.closest('[data-demo-dropdown]');
            var panel = root.querySelector('[data-demo-dropdown-panel]');
            var willOpen = panel.classList.contains('hidden');
            demoCloseDropdowns();
            if (willOpen) {
              panel.classList.remove('hidden');
              btn.setAttribute('aria-expanded', 'true');
            }
          });
        });
        document.addEventListener('click', function (e) {
          if (typeof e.target.closest === 'function' && e.target.closest('[data-demo-dropdown]')) {
            return;
          }
          demoCloseDropdowns();
        });
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') {
            demoCloseDropdowns();
          }
        });

        // —— 选项卡：HyperUI tabs Base 模式（aria-selected + hidden 面板切换）——
        // 只接管本页 #sec-tabs 里的那组，避免抢到页面更靠前的 Basecoat .tabs
        var tablist = document.querySelector('#sec-tabs [role="tablist"]');
        if (tablist) {
          var tabEls = tablist.querySelectorAll('[role="tab"]');
          function selectTab(selectedEl) {
            Array.prototype.forEach.call(tabEls, function (tabEl) {
              var isSelected = tabEl === selectedEl;
              tabEl.setAttribute('aria-selected', String(isSelected));
              tabEl.tabIndex = isSelected ? 0 : -1;
              var panel = document.getElementById(tabEl.getAttribute('aria-controls'));
              if (panel) {
                panel.hidden = !isSelected;
              }
            });
          }
          Array.prototype.forEach.call(tabEls, function (tabEl) {
            tabEl.addEventListener('click', function () {
              selectTab(tabEl);
            });
          });
        }

        // —— Toast 关闭按钮 ——
        Array.prototype.forEach.call(document.querySelectorAll('[data-demo-toast-dismiss]'), function (btn) {
          btn.addEventListener('click', function () {
            var toast = btn.closest('[data-demo-toast]');
            if (toast) {
              toast.remove();
            }
          });
        });

        // —— 原生 dialog 模态 ——
        var dialog = document.getElementById('demoDialog');
        var dlgOpen = document.querySelector('[data-demo-dialog-open]');
        var dlgClose = document.querySelector('[data-demo-dialog-close]');
        if (dialog && dlgOpen) {
          dlgOpen.addEventListener('click', function () {
            if (typeof dialog.showModal === 'function') {
              dialog.showModal();
            } else {
              dialog.setAttribute('open', 'open');
            }
          });
        }
        if (dialog && dlgClose) {
          dlgClose.addEventListener('click', function () {
            dialog.close();
          });
        }
      })();
    </script>
  </div>
</div>
<?php
require $blogpath . 'zb_system/admin/admin_footer.php';
RunTime();
?>
