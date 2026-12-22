<?php
///template/ticket/tickets_add.php
?>
<div class="content-page">
    <div class="content">

        <!-- Start Content-->
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">

                                <li class="breadcrumb-item active">
                                    <?php echo _lang['new_ticket']; ?>
                                </li>
                                <li class="breadcrumb-item"><a href="./tickets">
                                        <?php echo _lang['my_tickets']; ?>
                                    </a></li>
                            </ol>
                        </div>
                        <h4 class="page-title">
                            <?php echo _lang['new_ticket']; ?>
                        </h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <form action="./tickets?add=r" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    
                                    <div class="col-xl-6">
                                        <div class="mb-3 mt-3 mt-xl-0">
                                            <label for="ticket_title" class="form-label">
                                                <?php echo _lang['title']; ?>
                                            </label>
                                            <input type="text" id="ticket_title" name="ticket_title" required
                                                class="form-control" placeholder="<?php echo _lang['enter_title']; ?>">
                                        </div>

                                    </div> <!-- end col-->
                                    <div class="col-xl-6">
                                        <div class="mb-3 mt-3 mt-xl-0">
                                            <label for="company_id" class="form-label">
                                                <?php echo _lang['company']; ?>
                                            </label>
                                            <select class="select2 form-control select2-multiple" data-toggle="select2" name="company_id" id="company_id" required>
                                                <option selected><?php echo (_lang['select']); ?></option>

                                                <?php
                                                while ($company_profilesDetails = $company_profilesResult->fetch_assoc()) {
                                                    $company_id = $company_profilesDetails['id'];
                                                    ?>
                                                    <option value="<?php echo ($company_id); ?>">
                                                        <?php echo ($company_profilesDetails['company_name']); ?></option>
                                                <?php } ?>
                                                </select>
                                        </div>
                                    </div>

                                    <div class="col-xl-6">

                                        <div class="mb-3 mt-3 mt-xl-0">
                                            <label for="type_id" class="form-label">
                                                <?php echo _lang['type']; ?>
                                            </label>

                                            <select class="form-control select2" data-toggle="select2" name="type_id"
                                                id="type_id">
                                                <option selected><?php echo (_lang['select']); ?></option>
                                                <?php

                                                foreach ($types as $group => $typeList) {
                                                    echo '<optgroup label="' . htmlspecialchars($group) . '">';
                                                    foreach ($typeList as $type) {
                                                        echo '<option value="' . htmlspecialchars($type['id']) . '">' . htmlspecialchars($group) . ' - ' . htmlspecialchars($type['type_name']) . '</option>';
                                                    }
                                                    echo '</optgroup>';
                                                }
                                                ?>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="col-xl-6">
                                        <div class="mb-3 mt-3 mt-xl-0">
                                            <label for="priority"
                                                class="form-label"><?php echo (_lang['priority']); ?></label>
                                            <select name="priority" class="form-control form-select" id="priority"
                                                required>
                                                <option selected value="low"><?php echo (_lang['low']); ?></option>
                                                <option value="medium"><?php echo (_lang['medium']); ?></option>
                                                <option value="high"><?php echo (_lang['high']); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="mb-3 mt-3 mt-xl-0">
                                            <label for="indicator_number" class="form-label">
                                                <?php echo _lang['indicator_number']; ?>
                                            </label>
                                            <input type="text" id="indicator_number" name="indicator_number" 
                                                class="form-control" placeholder="<?php echo _lang['indicator_number']; ?>">
                                        </div>

                                    </div> <!-- end col-->
                                    <div class="col-xl-6">

                                        <div class="mb-3 mt-3 mt-xl-0">
                                            <label for="attach_file" class="form-label">
                                                <?php echo _lang['attach_file']; ?>
                                            </label>

                                            <input type="file" name="attach_file" id="attach_file" class="form-control">

                                        </div>

                                    </div> <!-- end col-->
                                    <div class="col-xl-12">

                                        <div class="mb-3 mt-3 mt-xl-0">
                                            <label for="AssignTask" class="form-label">
                                                <?php echo _lang['assign']; ?>
                                                <?php echo _lang['admins']; ?>
                                            </label>
                                            <select class="select2 form-control select2-multiple" data-toggle="select2" id="members"
                                                name="members[]"  
                                                data-placeholder="<?php echo _lang['choose']; ?>" required>
                                                <option selected><?php echo (_lang['select']); ?>
                                                </option>
                                                <?php
                                                $rbacAdminsInfo = $rbacClass->getAdminsByOperationName('assign_other_operation');
                                                if ($rbacAdminsInfo) {
                                                    while ($rbacAdminsInfoDetail = $rbacAdminsInfo->fetch_assoc()) {
                                                        ?>
                                                        <option value="<?php echo $rbacAdminsInfoDetail['id']; ?>">
                                                            <?php echo $rbacAdminsInfoDetail['name']; ?>
                                                        </option>
                                                    <?php }
                                                } ?>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="row ">
                                    <div class="col-xl-12 ">

                                        <div class="mb-3 tab-pane show active">
                                            <label for="ticket_description" class="form-label">
                                                <?php echo _lang['description']; ?>
                                            </label>
                                            <div class="iweb-ticket-editor" dir="rtl">
                                                <div class="iweb-ticket-editor-toolbar" role="toolbar" aria-label="ابزار ویرایش توضیحات">
                                                    <button type="button" class="iweb-ticket-editor-btn" data-editor-command="bold" title="بولد" aria-label="بولد"><strong>ب</strong></button>
                                                    <label class="iweb-ticket-editor-color" title="رنگ متن">رنگ
                                                        <input type="color" id="iweb_ticket_text_color" value="#1f2937" aria-label="انتخاب رنگ متن">
                                                    </label>
                                                    <span class="iweb-ticket-editor-separator" aria-hidden="true"></span>
                                                    <button type="button" class="iweb-ticket-editor-btn" data-editor-command="justifyRight" title="راست چین" aria-label="راست چین">⇥ راست</button>
                                                    <button type="button" class="iweb-ticket-editor-btn" data-editor-command="justifyLeft" title="چپ چین" aria-label="چپ چین">چپ ⇤</button>
                                                    <span class="iweb-ticket-editor-separator" aria-hidden="true"></span>
                                                    <button type="button" class="iweb-ticket-editor-btn" data-editor-command="insertUnorderedList" title="فهرست نقطه‌ای" aria-label="فهرست نقطه‌ای">• فهرست</button>
                                                    <button type="button" class="iweb-ticket-editor-btn" data-editor-command="insertOrderedList" title="فهرست شماره‌دار" aria-label="فهرست شماره‌دار">۱. فهرست</button>
                                                </div>
                                                <div id="iweb_ticket_description_editor" class="iweb-ticket-editor-content"
                                                     contenteditable="true" role="textbox" aria-multiline="true"
                                                     aria-label="<?php echo htmlspecialchars(_lang['description'], ENT_QUOTES, 'UTF-8'); ?>"
                                                     data-placeholder="<?php echo htmlspecialchars(_lang['enter_description'], ENT_QUOTES, 'UTF-8'); ?>"></div>
                                                <textarea id="ticket_description" name="ticket_description" hidden></textarea>
                                                <div class="iweb-ticket-editor-error" id="iweb_ticket_editor_error" hidden>لطفاً توضیحات تیکت را وارد کنید.</div>
                                            </div>
                                        </div>

                                    </div> <!-- end col-->
                                    <?php if ($rbacClass->checkPermissionOperationByName('add_ticket_operation')) { ?>

                                        <div class="col-auto">
                                            <button type="submit" class="btn btn-primary mb-2">
                                                <?php echo _lang['submit']; ?>
                                            </button>
                                        </div>
                                    <?php } ?>
                                </div>
                            </form>
                        </div>
                        <!-- end row -->
                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col-->
        </div>
        <!-- end row-->

    </div> <!-- container -->

</div> <!-- content -->
<style>
/* Isolated rich text editor: only the iPanel new-ticket form. */
.iweb-ticket-editor{border:1px solid var(--bs-border-color,#d7e0eb);border-radius:11px;overflow:hidden;background:var(--bs-body-bg,#fff)}
.iweb-ticket-editor-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:6px;padding:9px 10px;border-bottom:1px solid var(--bs-border-color,#d7e0eb);background:var(--bs-tertiary-bg,#f3f6fa)}
.iweb-ticket-editor-btn{border:1px solid var(--bs-border-color,#cdd6e1);border-radius:6px;background:var(--bs-body-bg,#fff);color:var(--bs-body-color,#243245);padding:5px 10px;min-height:32px;font-size:12px;cursor:pointer}
.iweb-ticket-editor-btn:hover,.iweb-ticket-editor-btn:focus{border-color:#3b82f6;outline:none}
.iweb-ticket-editor-color{display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--bs-body-color,#243245);margin:0;padding:2px 6px}
.iweb-ticket-editor-color input{width:34px;height:29px;border:0;background:transparent;cursor:pointer;padding:1px}
.iweb-ticket-editor-separator{height:25px;border-inline-start:1px solid var(--bs-border-color,#cdd6e1);margin-inline:2px}
.iweb-ticket-editor-content{min-height:160px;padding:13px 15px;outline:0;line-height:1.9;color:var(--bs-body-color,#243245);background:var(--bs-body-bg,#fff);overflow-wrap:anywhere;white-space:normal}
.iweb-ticket-editor-content:empty:before{content:attr(data-placeholder);color:var(--bs-secondary-color,#94a3b8);pointer-events:none}
.iweb-ticket-editor-content:focus{box-shadow:inset 0 0 0 1px #3b82f6}
.iweb-ticket-editor-content ul,.iweb-ticket-editor-content ol{padding-inline-start:1.8rem;margin:6px 0}
.iweb-ticket-editor-error{color:#dc3545;font-size:12px;padding:7px 12px}
html[data-bs-theme="dark"] .iweb-ticket-editor,body[data-bs-theme="dark"] .iweb-ticket-editor{background:#1e293b;border-color:#475569}
html[data-bs-theme="dark"] .iweb-ticket-editor-content,body[data-bs-theme="dark"] .iweb-ticket-editor-content{background:#1e293b;color:#f1f5f9}
html[data-bs-theme="dark"] .iweb-ticket-editor-toolbar,body[data-bs-theme="dark"] .iweb-ticket-editor-toolbar{background:#263449;border-color:#475569}
html[data-bs-theme="dark"] .iweb-ticket-editor-btn,body[data-bs-theme="dark"] .iweb-ticket-editor-btn{background:#334155;color:#f8fafc;border-color:#475569}
</style>
<script>
(function(){
  function initEditor(){
    var editor=document.getElementById('iweb_ticket_description_editor');
    var field=document.getElementById('ticket_description');
    if(!editor||!field)return;
    var form=editor.closest('form');
    if(!form)return;
    if(editor.dataset.iwebEditorReady==='1')return;
    editor.dataset.iwebEditorReady='1';
    var error=document.getElementById('iweb_ticket_editor_error');
    var toolbar=editor.parentNode.querySelector('.iweb-ticket-editor-toolbar');
    // Keep the last cursor selection when clicking toolbar buttons / the color input.
    var savedRange=null;
    function saveRange(){var selection=window.getSelection();if(selection&&selection.rangeCount&&editor.contains(selection.anchorNode))savedRange=selection.getRangeAt(0).cloneRange();}
    function restoreRange(){editor.focus();if(savedRange){var sel=window.getSelection();sel.removeAllRanges();sel.addRange(savedRange);}}
    function sync(){field.value=editor.innerHTML; if(error)error.hidden=true;}
    editor.addEventListener('keyup',saveRange);
    editor.addEventListener('mouseup',saveRange);
    editor.addEventListener('input',sync);
    // Never import formatted HTML from elsewhere; prevents pasted scripts, external styles and links.
    editor.addEventListener('paste',function(e){e.preventDefault();var text=(e.clipboardData||window.clipboardData).getData('text/plain');document.execCommand('insertText',false,text);sync();});
    toolbar.querySelectorAll('[data-editor-command]').forEach(function(button){
      button.addEventListener('mousedown',function(e){e.preventDefault();});
      button.addEventListener('click',function(){restoreRange();document.execCommand(button.getAttribute('data-editor-command'),false,null);saveRange();sync();});
    });
    var color=document.getElementById('iweb_ticket_text_color');
    if(color)color.addEventListener('input',function(){restoreRange();document.execCommand('foreColor',false,this.value);saveRange();sync();});
    form.addEventListener('submit',function(e){
      sync();
      var actualText=(editor.innerText||editor.textContent||'').replace(/\u00a0/g,' ').trim();
      if(!actualText){e.preventDefault();if(error)error.hidden=false;editor.focus();}
    });
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initEditor);else initEditor();
})();
</script>
