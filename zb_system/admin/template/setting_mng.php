<?php
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

/**
 * 后台网站设置管理模板（HyperUI form-layouts 卡片式布局）.
 *
 * 由 Admin_SettingMng() 备好数据后 include。
 * 契约保留：tab1~tab6 / content-box / content-box-tabs / default-tab / tab-content
 * 结构类（c_admin_js_add.php 选项卡行为）；全部字段 name/id 与 ZC_* 配置键；
 * input.checkbox + imgcheck 开关转换机制；csrfToken 与保存流程
 * （BuildSafeCmdURL + checkDomain）；Filter_Plugin_Admin_SettingMng_SubMenu 原位。
 * 可用变量：$zbp、$decodedBlogHost
 *
 * @package Z-BlogPHP
 * @subpackage System/Administrator 后台管理
 */

echo '<div class="divHeader">' . $zbp->lang['msg']['settings'] . '</div>';
echo '<div class="SubMenu">';
foreach ($GLOBALS['hooks']['Filter_Plugin_Admin_SettingMng_SubMenu'] as $fpname => &$fpsignal) {
    $fpname();
}
echo '</div>';
?>
    <form method="post" action="<?php echo BuildSafeCmdURL('act=SettingSav'); ?>" onsubmit="return checkDomain();">
        <input type="hidden" name="csrfToken" value="<?php echo $zbp->GetCSRFToken(); ?>">
        <div id="divMain2">
            <div class="content-box">
                <!-- Start Content Box -->

                <div class="content-box-header">
                    <ul class="content-box-tabs">
                        <li><a href="#tab1" class="default-tab"><span><?php echo $zbp->lang['msg']['basic_setting']; ?></span></a></li>
                        <li><a href="#tab2"><span><?php echo $zbp->lang['msg']['global_setting']; ?></span></a></li>
                        <li><a href="#tab3"><span><?php echo $zbp->lang['msg']['page_setting']; ?></span></a></li>
                        <li><a href="#tab4"><span><?php echo $zbp->lang['msg']['comment_setting']; ?></span></a></li>
                        <li><a href="#tab5"><span><?php echo @$zbp->langs->msg->backend_setting; ?></span></a></li>
                        <li><a href="#tab6"><span><?php echo $zbp->lang['msg']['api_setting']; ?></span></a></li>
                    </ul>
                    <div class="clear"></div>
                </div>
                <!-- End .content-box-header -->

                <div class="content-box-content">

                    <div class="tab-content default-tab space-y-4" id="tab1">
<?php
echo '<section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-host-heading">';
echo '<div class="border-b border-gray-200 px-4 py-3"><h2 id="st-host-heading" class="text-sm font-semibold text-gray-900">博客地址</h2><p class="mt-0.5 text-xs text-gray-600">站点完整 URL，修改后需通过验证才能保存。</p></div>';
echo '<div class="grid grid-cols-1 gap-4 p-4">';
echo '<div>';
echo '<label for="ZC_BLOG_HOST" class="block text-sm font-medium text-gray-700">' . $zbp->lang['msg']['blog_host'] . '</label>';
echo '<input id="ZC_BLOG_HOST" name="ZC_BLOG_HOST" type="text" value="' . $decodedBlogHost . '" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" ' . (($zbp->option['ZC_PERMANENT_DOMAIN_ENABLE'] && (Null2Empty(GetValueInArray($zbp->option, 'ZC_PERMANENT_DOMAIN_FORCED_URL'))) == '') ? '' : 'readonly="readonly" ') . 'oninput="disableSubmit($(this).val())" />';
if ($zbp->ispermanent_domain) {
    echo '<p class="mt-1 text-xs text-gray-600">' . $zbp->lang['msg']['permanent_domain_is_enable'] . '</p>';
}
if ($zbp->ispermanent_domain && (Null2Empty(GetValueInArray($zbp->option, 'ZC_PERMANENT_DOMAIN_FORCED_URL')) == '') && $zbp->option['ZC_PERMANENT_DOMAIN_ENABLE']) {
    echo '<p class="mt-1 text-xs text-gray-600">' . $zbp->lang['msg']['blog_host_add'] . '</p>';
    echo '<div><span class="js-tip"></span>';
    echo '<p class="mt-1 text-xs text-gray-600"><label onclick="$(\'#ZC_BLOG_HOST\').prop(\'readonly\', $(\'#ZC_PERMANENT_DOMAIN_ENABLE\').val()==0?true:false);   if($(\'#ZC_PERMANENT_DOMAIN_ENABLE\').val()==0){enableSubmit();$(\'.js-tip\').html(\'\');}else {disableSubmit();}"><input type="text" id="ZC_PERMANENT_DOMAIN_ENABLE" name="ZC_PERMANENT_DOMAIN_ENABLE" class="checkbox" value="' . $zbp->option['ZC_PERMANENT_DOMAIN_ENABLE'] . '"/></label>' . $zbp->lang['msg']['permanent_domain'] . '<span style="display:none;"></span></p></div>';
    echo '<script>
var bCheck = false;
function disableSubmit(newurl){
    bCheck = true;
}
function enableSubmit(newurl){
    bCheck = false;
}
function checkDomain(){
    if(bCheck === false)return true;
    if(bCheck === true){
        var i = changeDomain($(\'#ZC_BLOG_HOST\').val());
        if(i === true)
            return true;
        else
            return false;
    }
}
function changeDomain(newurl){
    var token = "' . CreateWebToken("", (time() + 3600)) . '";
    newurl = newurl.replace(" ","");
    if(newurl.substr(newurl.length-1,1) != "/" ){
        newurl = newurl + "/";
    }
    url = bloghost + "zb_system/cmd.php?act=misc&type=ping&token=" + token;
    $(".js-tip").html("<em>' . $zbp->lang['msg']['verifying'] . '</em>");
    $.getJSON(url,{url:newurl},function(data) {
        if (data) {
          $(".js-tip").html(data.err.msg);
          if(data.err.code == 0){
            enableSubmit();
            return true;
          }
          console.log(data);
          disableSubmit();
          return false;
        }
      }).fail(function() {
        $(".js-tip").html("<em>' . $zbp->lang['msg']['verify_fail'] . '</em>");
        console.log( "error" );
        disableSubmit();
        return false;
      });
}
    </script>';
} else {
    echo '<script>
function checkDomain(){
    return true;
}
    </script>';
};
echo '</div>';
echo '</div>';
echo '</section>';
?>
                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-blog-info-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-blog-info-heading" class="text-sm font-semibold text-gray-900">博客信息</h2>
                                <p class="mt-0.5 text-xs text-gray-600">站点名称与副标题，显示在前台页面标题处。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2">
                                <div>
                                    <label for="ZC_BLOG_NAME" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['blog_name']; ?></label>
                                    <input id="ZC_BLOG_NAME" name="ZC_BLOG_NAME" type="text" value="<?php echo htmlspecialchars($zbp->option['ZC_BLOG_NAME']); ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                                <div>
                                    <label for="ZC_BLOG_SUBNAME" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['blog_subname']; ?></label>
                                    <input id="ZC_BLOG_SUBNAME" name="ZC_BLOG_SUBNAME" type="text" value="<?php echo htmlspecialchars($zbp->option['ZC_BLOG_SUBNAME']); ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                            </div>
                        </section>

                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-copyright-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-copyright-heading" class="text-sm font-semibold text-gray-900">版权说明</h2>
                                <p class="mt-0.5 text-xs text-gray-600"><?php echo $zbp->lang['msg']['copyright_add']; ?></p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4">
                                <div>
                                    <label for="ZC_BLOG_COPYRIGHT" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['copyright']; ?></label>
                                    <textarea cols="3" rows="6" id="ZC_BLOG_COPYRIGHT" name="ZC_BLOG_COPYRIGHT" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20"><?php echo htmlspecialchars($zbp->option['ZC_BLOG_COPYRIGHT']); ?></textarea>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="tab-content space-y-4" id="tab2">
                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-locale-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-locale-heading" class="text-sm font-semibold text-gray-900">区域与语言</h2>
                                <p class="mt-0.5 text-xs text-gray-600">时区与语言包影响全站的时间显示与后台文案。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2">
                                <div>
                                    <label for="ZC_TIME_ZONE_NAME" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['blog_timezone']; ?></label>
                                    <select id="ZC_TIME_ZONE_NAME" name="ZC_TIME_ZONE_NAME" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20">
                                        <?php echo CreateOptionsOfTimeZone($zbp->option['ZC_TIME_ZONE_NAME']); ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="ZC_BLOG_LANGUAGEPACK" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['blog_language']; ?></label>
                                    <select id="ZC_BLOG_LANGUAGEPACK" name="ZC_BLOG_LANGUAGEPACK" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20">
                                        <?php echo CreateOptionsOfLang($zbp->option['ZC_BLOG_LANGUAGEPACK']); ?>
                                    </select>
                                </div>
                            </div>
                        </section>

                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-debug-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-debug-heading" class="text-sm font-semibold text-gray-900">调试与安全</h2>
                                <p class="mt-0.5 text-xs text-gray-600">调试模式开启时会同时启用严格调试、错误警告与错误日志。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
                                <div>
                                    <label for="ZC_DEBUG_MODE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['debug_mode']; ?></label>
                                    <div class="mt-1"><input id="ZC_DEBUG_MODE" name="ZC_DEBUG_MODE" type="text" value="<?php echo $zbp->option['ZC_DEBUG_MODE']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_DEBUG_MODE_WARNING" class="block text-sm font-medium text-gray-700"><?php echo @$zbp->langs->msg->show_warning_error; ?></label>
                                    <div class="mt-1"><input id="ZC_DEBUG_MODE_WARNING" name="ZC_DEBUG_MODE_WARNING" type="text" value="<?php echo $zbp->option['ZC_DEBUG_MODE_WARNING']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_ADDITIONAL_SECURITY" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['additional_security']; ?></label>
                                    <div class="mt-1"><input id="ZC_ADDITIONAL_SECURITY" name="ZC_ADDITIONAL_SECURITY" type="text" value="<?php echo $zbp->option['ZC_ADDITIONAL_SECURITY']; ?>" class="checkbox" /></div>
                                </div>
                            </div>
                        </section>

                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-access-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-access-heading" class="text-sm font-semibold text-gray-900">访问与接口</h2>
                                <p class="mt-0.5 text-xs text-gray-600">CDN 访客 IP 识别、XML-RPC 接口与整站开关。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
                                <div>
                                    <label for="ZC_USING_CDN_GUESTIP_TYPE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['using_cdn_guest_type']; ?></label>
                                    <select id="ZC_USING_CDN_GUESTIP_TYPE" name="ZC_USING_CDN_GUESTIP_TYPE" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20">
                                        <?php echo CreateOptionsOfGuestIPType($zbp->option['ZC_USING_CDN_GUESTIP_TYPE']); ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="ZC_XMLRPC_ENABLE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['enable_xmlrpc']; ?></label>
                                    <div class="mt-1"><input id="ZC_XMLRPC_ENABLE" name="ZC_XMLRPC_ENABLE" type="text" value="<?php echo $zbp->option['ZC_XMLRPC_ENABLE']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_CLOSE_SITE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['close_site']; ?></label>
                                    <div class="mt-1"><input id="ZC_CLOSE_SITE" name="ZC_CLOSE_SITE" type="text" value="<?php echo $zbp->option['ZC_CLOSE_SITE']; ?>" class="checkbox" /></div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="tab-content space-y-4" id="tab3">
                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-pagelist-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-pagelist-heading" class="text-sm font-semibold text-gray-900">列表与分页</h2>
                                <p class="mt-0.5 text-xs text-gray-600">首页列表、分页条与搜索结果的条目数量。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
                                <div>
                                    <label for="ZC_DISPLAY_COUNT" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['display_count']; ?></label>
                                    <input id="ZC_DISPLAY_COUNT" name="ZC_DISPLAY_COUNT" type="text" value="<?php echo $zbp->option['ZC_DISPLAY_COUNT']; ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                                <div>
                                    <label for="ZC_PAGEBAR_COUNT" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['pagebar_count']; ?></label>
                                    <input id="ZC_PAGEBAR_COUNT" name="ZC_PAGEBAR_COUNT" type="text" value="<?php echo $zbp->option['ZC_PAGEBAR_COUNT']; ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                                <div>
                                    <label for="ZC_SEARCH_COUNT" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['search_count']; ?></label>
                                    <input id="ZC_SEARCH_COUNT" name="ZC_SEARCH_COUNT" type="text" value="<?php echo $zbp->option['ZC_SEARCH_COUNT']; ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                            </div>
                        </section>

                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-pagedisplay-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-pagedisplay-heading" class="text-sm font-semibold text-gray-900">显示选项</h2>
                                <p class="mt-0.5 text-xs text-gray-600">分类列表与代码高亮的展示方式。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2">
                                <div>
                                    <label for="ZC_DISPLAY_SUBCATEGORYS" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['display_subcategorys']; ?></label>
                                    <div class="mt-1"><input id="ZC_DISPLAY_SUBCATEGORYS" name="ZC_DISPLAY_SUBCATEGORYS" type="text" value="<?php echo $zbp->option['ZC_DISPLAY_SUBCATEGORYS']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_SYNTAXHIGHLIGHTER_ENABLE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['syntax_high_lighter']; ?></label>
                                    <div class="mt-1"><input id="ZC_SYNTAXHIGHLIGHTER_ENABLE" name="ZC_SYNTAXHIGHLIGHTER_ENABLE" type="text" value="<?php echo $zbp->option['ZC_SYNTAXHIGHLIGHTER_ENABLE']; ?>" class="checkbox" /></div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="tab-content space-y-4" id="tab4">
                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-comment-switch-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-comment-switch-heading" class="text-sm font-semibold text-gray-900">评论开关</h2>
                                <p class="mt-0.5 text-xs text-gray-600">评论提交、审核与验证码开关。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
                                <div>
                                    <label for="ZC_COMMENT_TURNOFF" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['comment_turnoff']; ?></label>
                                    <div class="mt-1"><input id="ZC_COMMENT_TURNOFF" name="ZC_COMMENT_TURNOFF" type="text" value="<?php echo $zbp->option['ZC_COMMENT_TURNOFF']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_COMMENT_AUDIT" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['comment_audit']; ?></label>
                                    <div class="mt-1"><input id="ZC_COMMENT_AUDIT" name="ZC_COMMENT_AUDIT" type="text" value="<?php echo $zbp->option['ZC_COMMENT_AUDIT']; ?>" class="checkbox" /></div>
                                    <p class="mt-1 text-xs text-gray-600"><?php echo $zbp->lang['msg']['comment_audit_comment']; ?></p>
                                </div>
                                <div>
                                    <label for="ZC_COMMENT_VERIFY_ENABLE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['comment_verify_enable']; ?></label>
                                    <div class="mt-1"><input id="ZC_COMMENT_VERIFY_ENABLE" name="ZC_COMMENT_VERIFY_ENABLE" type="text" value="<?php echo $zbp->option['ZC_COMMENT_VERIFY_ENABLE']; ?>" class="checkbox" /></div>
                                </div>
                            </div>
                        </section>

                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-comment-display-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-comment-display-heading" class="text-sm font-semibold text-gray-900">评论显示</h2>
                                <p class="mt-0.5 text-xs text-gray-600">评论列表的排序与每页显示数量。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2">
                                <div>
                                    <label for="ZC_COMMENT_REVERSE_ORDER" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['comment_reverse_order']; ?></label>
                                    <div class="mt-1"><input id="ZC_COMMENT_REVERSE_ORDER" name="ZC_COMMENT_REVERSE_ORDER" type="text" value="<?php echo $zbp->option['ZC_COMMENT_REVERSE_ORDER']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_COMMENTS_DISPLAY_COUNT" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['comments_display_count']; ?></label>
                                    <input id="ZC_COMMENTS_DISPLAY_COUNT" name="ZC_COMMENTS_DISPLAY_COUNT" type="text" value="<?php echo $zbp->option['ZC_COMMENTS_DISPLAY_COUNT']; ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="tab-content space-y-4" id="tab5">
                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-upload-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-upload-heading" class="text-sm font-semibold text-gray-900">上传设置</h2>
                                <p class="mt-0.5 text-xs text-gray-600">允许上传的文件类型与大小上限。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2">
                                <div>
                                    <label for="ZC_UPLOAD_FILETYPE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['allow_upload_type']; ?></label>
                                    <input id="ZC_UPLOAD_FILETYPE" name="ZC_UPLOAD_FILETYPE" type="text" value="<?php echo htmlspecialchars($zbp->option['ZC_UPLOAD_FILETYPE']); ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                                <div>
                                    <label for="ZC_UPLOAD_FILESIZE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['allow_upload_size']; ?></label>
                                    <input id="ZC_UPLOAD_FILESIZE" name="ZC_UPLOAD_FILESIZE" type="text" value="<?php echo $zbp->option['ZC_UPLOAD_FILESIZE']; ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                    <p class="mt-1 text-xs text-gray-600">upload_max_filesize=<?php echo ini_get('upload_max_filesize'); ?>&nbsp;&nbsp;post_max_size=<?php echo ini_get('post_max_size'); ?></p>
                                </div>
                            </div>
                        </section>

                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-backend-behavior-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-backend-behavior-heading" class="text-sm font-semibold text-gray-900">后台行为</h2>
                                <p class="mt-0.5 text-xs text-gray-600">后台列表与管理操作的展示方式。</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
                                <div>
                                    <label for="ZC_ARTICLE_INTRO_WITH_TEXT" class="block text-sm font-medium text-gray-700"><?php echo @$zbp->langs->msg->get_text_intro; ?></label>
                                    <div class="mt-1"><input id="ZC_ARTICLE_INTRO_WITH_TEXT" name="ZC_ARTICLE_INTRO_WITH_TEXT" type="text" value="<?php echo $zbp->option['ZC_ARTICLE_INTRO_WITH_TEXT']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_MANAGE_COUNT" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['manage_count']; ?></label>
                                    <input id="ZC_MANAGE_COUNT" name="ZC_MANAGE_COUNT" type="text" value="<?php echo $zbp->option['ZC_MANAGE_COUNT']; ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                                <div>
                                    <label for="ZC_POST_BATCH_DELETE" class="block text-sm font-medium text-gray-700"><?php echo @$zbp->langs->msg->enable_post_batch_delete; ?></label>
                                    <div class="mt-1"><input id="ZC_POST_BATCH_DELETE" name="ZC_POST_BATCH_DELETE" type="text" value="<?php echo $zbp->option['ZC_POST_BATCH_DELETE']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_DELMEMBER_WITH_ALLDATA" class="block text-sm font-medium text-gray-700"><?php echo @$zbp->langs->msg->delete_member_with_alldata; ?></label>
                                    <div class="mt-1"><input id="ZC_DELMEMBER_WITH_ALLDATA" name="ZC_DELMEMBER_WITH_ALLDATA" type="text" value="<?php echo $zbp->option['ZC_DELMEMBER_WITH_ALLDATA']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_CATEGORY_MANAGE_LEGACY_DISPLAY" class="block text-sm font-medium text-gray-700"><?php echo @$zbp->langs->msg->category_legacy_display; ?></label>
                                    <div class="mt-1"><input id="ZC_CATEGORY_MANAGE_LEGACY_DISPLAY" name="ZC_CATEGORY_MANAGE_LEGACY_DISPLAY" type="text" value="<?php echo $zbp->option['ZC_CATEGORY_MANAGE_LEGACY_DISPLAY']; ?>" class="checkbox" /></div>
                                </div>
                                <?php // 历史遗留：ZC_LOGIN_CSRFCHECK_ENABLE 字段已停用（原模板中亦为注释代码），此处仅保留记录。 ?>
                                <div>
                                    <label for="ZC_LOGIN_VERIFY_ENABLE" class="block text-sm font-medium text-gray-700"><?php echo @$zbp->langs->msg->enable_login_verify; ?></label>
                                    <div class="mt-1"><input id="ZC_LOGIN_VERIFY_ENABLE" name="ZC_LOGIN_VERIFY_ENABLE" type="text" value="<?php echo $zbp->option['ZC_LOGIN_VERIFY_ENABLE']; ?>" class="checkbox" /></div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="tab-content space-y-4" id="tab6">
                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-api-switch-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-api-switch-heading" class="text-sm font-semibold text-gray-900">API 开关</h2>
                                <p class="mt-0.5 text-xs text-gray-600"><?php echo $zbp->lang['msg']['enable_api_throttle_note']; ?></p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2">
                                <div>
                                    <label for="ZC_API_ENABLE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['enable_api']; ?></label>
                                    <div class="mt-1"><input id="ZC_API_ENABLE" name="ZC_API_ENABLE" type="text" value="<?php echo $zbp->option['ZC_API_ENABLE']; ?>" class="checkbox" /></div>
                                </div>
                                <div>
                                    <label for="ZC_API_THROTTLE_ENABLE" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['enable_api_throttle']; ?></label>
                                    <div class="mt-1"><input id="ZC_API_THROTTLE_ENABLE" name="ZC_API_THROTTLE_ENABLE" type="text" value="<?php echo $zbp->option['ZC_API_THROTTLE_ENABLE']; ?>" class="checkbox" /></div>
                                </div>
                            </div>
                        </section>

                        <section class="rounded-lg border border-gray-200 bg-white shadow-xs" aria-labelledby="st-api-params-heading">
                            <div class="border-b border-gray-200 px-4 py-3">
                                <h2 id="st-api-params-heading" class="text-sm font-semibold text-gray-900">API 参数</h2>
                                <p class="mt-0.5 text-xs text-gray-600"><?php echo $zbp->lang['msg']['api_throttle_max_reqs_note']; ?></p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2">
                                <div>
                                    <label for="ZC_API_THROTTLE_MAX_REQS_PER_MIN" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['api_throttle_max_reqs_per_min']; ?></label>
                                    <input id="ZC_API_THROTTLE_MAX_REQS_PER_MIN" name="ZC_API_THROTTLE_MAX_REQS_PER_MIN" type="text" value="<?php echo $zbp->option['ZC_API_THROTTLE_MAX_REQS_PER_MIN']; ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                                <div>
                                    <label for="ZC_API_DISPLAY_COUNT" class="block text-sm font-medium text-gray-700"><?php echo $zbp->lang['msg']['api_display_count']; ?></label>
                                    <input id="ZC_API_DISPLAY_COUNT" name="ZC_API_DISPLAY_COUNT" type="text" value="<?php echo $zbp->option['ZC_API_DISPLAY_COUNT']; ?>" class="mt-1 block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs transition-colors focus:border-admin-primary focus:outline-none focus:ring-2 focus:ring-admin-primary/20" />
                                </div>
                            </div>
                        </section>
                    </div>

                </div>
                <!-- End .content-box-content -->

            </div>
            <div class="flex items-center justify-end gap-3 pt-4">
                <input type="submit" class="button" value="<?php echo $zbp->lang['msg']['submit']; ?>" id="btnPost" onclick="" />
            </div>
        </div>
    </form>
<?php
echo '<script>ActiveTopMenu("topmenu2");</script>';
echo '<script>AddHeaderFontIcon("icon-gear-fill");</script>';
