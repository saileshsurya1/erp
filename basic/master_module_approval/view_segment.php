<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php');
require_once('../new_header.php');
?>
<?php
if (isset($_GET['id'])) {
   $id = $_GET['id'];
   $get_data = mysqli_query($con, "SELECT * FROM module_segment WHERE `id` = '$id'");
   $fetch = mysqli_fetch_object($get_data);
}
?>

<script>
   $(function() {
      $('#datepicker1, #datepicker2').datetimepicker({
         format: 'YYYY-MM-DD',
      });
   });
</script>
<title>View Segment: Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="panel tabbed-panel panel-success">
         <div class="clearfix panel-heading px-2">
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
               <h4 class="fw-bolder m-0 pt-1 text-center">View Segment</h4>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
               <div class="list_icon text-right">
                  <a onClick='javascript:location.href="segment_creation.php"'><i class="fa-solid fa-square-left fa-2xl"></i></a>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="col-lg-12">
                  <h5 class="fw-bolder border-bottom">Segment Details:</h5>
                  <div class="form-row">
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="project">Segement Name:</label>
                           <?php echo $fetch->segment_name; ?>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Purpose: </label>
                           <?php echo $fetch->purpose; ?>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Created By: </label>
                           <?php
                           $unit_created = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id ='$fetch->created_by'");
                           $fetch_bsns_unit = mysqli_fetch_object($unit_created);
                           echo $fetch_bsns_unit->fullname;
                           ?>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="subproject">Created On:</label>
                           <?php echo $fetch->created_on; ?>
                        </div>
                     </div>
                  </div>
               </div>
               <?php if ($fetch->updated_by != '0') { ?>
                  <!-- approval trail -->
                  <?php
                  $edited = mysqli_query($con, "SELECT * FROM `module_segment_records` WHERE  segment_id ='$id'");
                  if (mysqli_num_rows($edited) > 0) {
                  ?>
                     <div class="col-lg-12">
                        <div class="panel tabbed-panel panel-info">
                           <div class="panel-heading clearfix p-0">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <h4 class="fw-bolder text-center">Approved Trail:</h4>
                              </div>
                           </div>
                           <div class="table-responsive">
                              <table class="table table-striped table-bordered">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th class="text-center">Sl.NO</th>
                                       <th class="text-center">Updated By</th>
                                       <th class="text-center">Updated On</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                    $i = 1;
                                    while ($fetch_edited_info = mysqli_fetch_object($edited)) {
                                    ?>
                                       <tr>
                                          <td class="text-center"><?php echo $i ?></td>
                                          <td class="text-center">

                                             <?php
                                             $name = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_edited_info->updated_by'");
                                             $fetch_name = mysqli_fetch_object($name);
                                             echo $fetch_name->fullname;
                                             ?>
                                          </td>
                                          <td class="text-center"><?php echo $fetch_edited_info->updated_on; ?></td>
                                       </tr>
                                    <?php $i++;
                                    } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
               <?php }
               } ?>
            </div>
            <!-----------------Collapsible Panel: ------------->
         </div>
      </div>
   </section>
</div>
<?php
require_once('../new_footer.php');
?>