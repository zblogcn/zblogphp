<?php

/**
 * Z-Blog with PHP.
 *
 * @author  Z-BlogPHP Team
 * @version 2.0 2013-07-05
 */
require '../function/c_system_base.php';
require '../function/c_system_admin.php';

$zbp->Load();

$action = 'TagPst';
if (!$zbp->CheckRights($action)) {
    $zbp->ShowError(6, __FILE__, __LINE__);
    die();
}

$type = (int) GetVars('type');
$typetitle = $type > 0 ? (ucfirst($zbp->GetPostType($type, 'name')) . '-') : '';

$blogtitle = $typetitle . $lang['msg']['tag_edit'];

require ZBP_PATH . 'zb_system/admin/admin_header.php';
require ZBP_PATH . 'zb_system/admin/admin_top.php';

?>
<?php
$tagid = null;
if (isset($_GET['id'])) {
    $tagid = (int) GetVars('id', 'GET');
    $action = 'TagEdt';
    if (!$zbp->CheckRights($action)) {
        $zbp->ShowError(6, __FILE__, __LINE__);
        die();
    }
} else {
    $tagid = 0;
    $action = 'TagNew';
    if (!$zbp->CheckRights($action)) {
        $zbp->ShowError(6, __FILE__, __LINE__);
        die();
    }
}

$tag = $zbp->GetTagByID($tagid);
if ($tag->ID == 0) {
    $tag->Type = (int) GetVars('type', 'GET');
}
?>
<div id="divMain">
    <div class="divHeader2">
        <?php echo $typetitle . $lang['msg']['tag_edit']; ?></div>
    <div class="SubMenu">
        <?php
        HookFilterPlugin('Filter_Plugin_Tag_Edit_SubMenu');
        ?>
    </div>
    <div id="divMain2" class="edit tag_edit">
        <form id="edit" name="edit" method="post" action="#" class="max-w-3xl">
            <input id="edtID" name="ID" type="hidden" value="<?php echo $tag->ID; ?>" />
            <input id="edtType" name="Type" type="hidden" value="<?php echo $tag->Type; ?>" />
            <div class="editmod">
                <label for="edtName" class="editinputname">
                    <span class="title"><?php echo $lang['msg']['name']; ?>:</span>
                    <span class="star">(*)</span>
                </label>
                <input id="edtName" class="edit" size="40" name="Name" maxlength="<?php echo $zbp->option['ZC_TAGS_NAME_MAX']; ?>" type="text" value="<?php echo $tag->Name; ?>" />
            </div>
            <div class="editmod">
                <label for="edtAlias" class="editinputname">
                    <span class="title"><?php echo $lang['msg']['alias']; ?>:</span>
                </label>
                <input id="edtAlias" class="edit" size="40" name="Alias" type="text" value="<?php echo $tag->Alias; ?>" />
            </div>
            <div class="editmod">
                <label for="cmbTemplate" class="editinputname">
                    <span class="title"><?php echo $lang['msg']['template']; ?>:</span>
                </label>
                <select class="edit" size="1" name="Template" id="cmbTemplate">
                    <?php echo OutputOptionItemsOfTemplate($tag->Template, array('single', '404', 'module', 'search', 'lm-'), array('list', 'tag')); ?></select>
            </div>
            <div class="editmod">
                <label for="edtIntro" class="editinputname">
                    <span class='title'><?php echo $lang['msg']['intro']; ?>:</span>
                </label>
                <textarea cols="3" rows="6" id="edtIntro" name="Intro"><?php echo htmlspecialchars($tag->Intro); ?></textarea>
            </div>
            <div class="editmod">
                <label for="edtAddNavbar" class="editinputname">
                    <span class="title"><?php echo $lang['msg']['add_to_navbar']; ?>:</span>
                </label>
                <input type="text" name="AddNavbar" id="edtAddNavbar" value="<?php echo (int) $zbp->CheckItemToNavbar('tag', $tag->ID); ?>" class="checkbox" />
            </div>
            <div id='response' class='editmod2'>
                <?php
                HookFilterPlugin('Filter_Plugin_Tag_Edit_Response');
                ?>
            </div>
            <div class="editmod">
                <input type="submit" class="button" value="<?php echo $lang['msg']['submit']; ?>" id="btnPost" onclick="return checkInfo();" />
            </div>
        </form>
        <script>
            function checkInfo() {
                document.getElementById("edit").action = "<?php echo BuildSafeCmdURL('act=TagPst'); ?>";

                if (!$("#edtName").val()) {
                    alert("<?php echo $lang['error']['72']; ?>");
                    return false
                }

            }
        </script>
        <script>
            ActiveLeftMenu("aTagMng");
        </script>
        <script>
            AddHeaderIcon("<?php echo $zbp->host . 'zb_system/image/common/tag_32.png'; ?>");
        </script>
        <script>
            AddHeaderFontIcon("icon-tags-fill");
        </script>
    </div>
</div>

<?php
require ZBP_PATH . 'zb_system/admin/admin_footer.php';

RunTime();
