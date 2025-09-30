<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Wrapper -->
<div id="wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="nav-breadcrumb" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo lang_base_url(); ?>"><?php echo trans("home"); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $title; ?></li>
                    </ol>
                </nav>

                <h1 class="page-title"><?php echo trans("settings"); ?></h1>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12 col-md-3">
                <div class="row-custom">
                    <!-- load profile nav -->
                    <?php $this->load->view("settings/_setting_tabs"); ?>
                </div>
            </div>

            <div class="col-sm-12 col-md-9">
                <div class="row-custom">
                    <div class="profile-tab-content">
                        <!-- include message block -->
                        <?php $this->load->view('partials/_messages'); ?>

                        <?php echo form_open_multipart("profile_controller/shop_settings_post"); ?>

                        <div class="form-group">
                            <label class="control-label">Présentation du profil</label>
                            <textarea id="ckEditor" name="about_me" class="form-control form-textarea"><?php echo html_escape($user->about_me); ?></textarea>
                        </div>

                        <button type="submit" name="submit" value="update" class="btn btn-md btn-custom"><?php echo trans("save_changes") ?></button>
                        <?php echo form_close(); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Wrapper End-->

<!-- Ckeditor js -->
<script src="<?php echo base_url(); ?>assets/vendor/ckeditor/ckeditor.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/ckeditor/lang/<?php echo $this->selected_lang->ckeditor_lang; ?>.js"></script>
<script>
$( document ).ready(function() {
  var ckEditor = document.getElementById('ckEditor');
  if (ckEditor != undefined && ckEditor != null) {
      CKEDITOR.replace('ckEditor', {
          language: '<?php echo $this->selected_lang->ckeditor_lang; ?>',
          removeButtons: 'Save',
          allowedContent: true,
          extraPlugins: 'videoembed,oembed'
      });
  }

  function selectFile(fileUrl) {
      window.opener.CKEDITOR.tools.callFunction(1, fileUrl);
  }

  CKEDITOR.on('dialogDefinition', function (ev) {
      var editor = ev.editor;
      var dialogDefinition = ev.data.definition;

      // This function will be called when the user will pick a file in file manager
      var cleanUpFuncRef = CKEDITOR.tools.addFunction(function (a) {
          $('#ckFileManagerModal').modal('hide');
          CKEDITOR.tools.callFunction(1, a, "");
      });
      var tabCount = dialogDefinition.contents.length;
      for (var i = 0; i < tabCount; i++) {
          var browseButton = dialogDefinition.contents[i].get('browse');
          if (browseButton !== null) {
              browseButton.onClick = function (dialog, i) {
                  editor._.filebrowserSe = this;
                  var iframe = $('#ckFileManagerModal').find('iframe').attr({
                      src: editor.config.filebrowserBrowseUrl + '&CKEditor=body&CKEditorFuncNum=' + cleanUpFuncRef + '&langCode=en'
                  });
                  $('#ckFileManagerModal').appendTo('body').modal('show');
              }
          }
      }
  });

  CKEDITOR.on('instanceReady', function (evt) {
      $(document).on('click', '.btn_ck_add_image', function () {
          if (evt.editor.name != undefined) {
              evt.editor.execCommand('image');
          }
      });
      $(document).on('click', '.btn_ck_add_video', function () {
          if (evt.editor.name != undefined) {
              evt.editor.execCommand('videoembed');
          }
      });
      $(document).on('click', '.btn_ck_add_iframe', function () {
          if (evt.editor.name != undefined) {
              evt.editor.execCommand('iframe');
          }
      });
  });
});
</script>
