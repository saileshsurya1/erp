<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible?>
<?php require_once('../config.php'); ?>
<?php  require_once('../new_header.php'); ?>

<script>
$(document).ready(function() {
  startclock ();
})
function downloadDocument() {
  var link = document.createElement('a');
  link.href = 'process_guide_format_control_module.docx';
  link.download = 'process_guide_format_control_module.docx';
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}
</script>

<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="page-header">Process Guide of Documentaion Format Control Module</h4>
        </div>
    </div>
    <div class="row">
        <!-- Body Starts Here -->
        
        <h5><u>Download Process Guide PPT:-</u></h5><span style="float:right;"><a href="#" class="btn btn-success btn-xs" onclick="downloadDocument()">Download Process Guide</a></span>
    </div>

    <div class="row">
        <h5><u>Download Developer Guide:-</u></h5><span style="float:right;"><a href="documents/format_control_used_tables.xlsx" class="btn btn-success btn-xs">Download Table Guide</a></span>
    </div>
    <div class="row">
        <h5><u>Download Master Format Control Process Guide PPT:-</u></h5><span style="float:right;"><a href="documents/process_guide_manage_format_control_module.docx" class="btn btn-success btn-xs">Download Master  Process Guide</a></span>
    </div>
    <div class="row">
        <h5><u>Download Master Format Control Developer Guide:-</u></h5><span style="float:right;"><a href="documents/manage_format_control_tables.xlsx" class="btn btn-success btn-xs">Download Table Guide</a></span>
    </div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
