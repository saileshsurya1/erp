<?php require_once('../../auth.php');
require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../../config.php');
require_once('../../new_header.php');

if (isset($_GET['id'])) {
   $id = $_GET['id'];
   $get_data = mysqli_query($con, "SELECT * FROM module_set_position WHERE id = '$id'");
   if ($get_data->num_rows > 0) {
      while ($fetch = mysqli_fetch_assoc($get_data)) {
         if ($fetch['abbreviation'] == "BH") {
            $table = 'module_bsns_unit';
         } else if ($fetch['abbreviation'] == "ZH") {
            $table = 'module_zone';
         } else if ($fetch['abbreviation'] == "DH") {
            $table = 'hr_department';
         } else if ($fetch['abbreviation'] == "VH") {
            $table = 'hr_department';
         } else if ($fetch['abbreviation'] == "PM") {
            $table = 'prj_project';
         } else if ($fetch['abbreviation'] == "PI") {
            $table = 'prj_project';
         } else if ($fetch['abbreviation'] == "SM") {
            $table = 'module_segment';
         }else if ($fetch['abbreviation'] == "FM") {
            $table = 'crmwtp_factory';
         }else if ($fetch['abbreviation'] == "LM") {
            $table = 'hr_location';
         }else if ($fetch['abbreviation'] == "OM") {
            $table = 'prj_organisation';
         }
         // Unit //Zone // Dept. // Project
         $pos_table = mysqli_query($con, "SELECT * FROM " . $table . " WHERE id ='" . $fetch['position'] . "'");
         $fetch_pos = mysqli_fetch_object($pos_table);
         // Sub-Project
         $sbpos_table = mysqli_query($con, "SELECT * FROM prj_subproject WHERE id ='" . $fetch['sub_prj'] . "'");
         $fetch_sbpos = mysqli_fetch_object($sbpos_table);
         // Mstr_Emp
         $emp_table = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id ='" . $fetch['head_name'] . "'");
         $fetch_name = mysqli_fetch_object($emp_table);
         $created_by = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id ='" . $fetch['created_by'] . "'");
         $fetch_cby = mysqli_fetch_object($created_by);
         // Main Table (Position-Set)
         $con_date = mysqli_query($con, "SELECT * FROM module_set_position WHERE id = '$id'");
         $fetch_now = mysqli_fetch_object($con_date);
         // Menu Table (Menu Name)
         $menunm = mysqli_query($con, "SELECT menu_nme FROM master_menu WHERE id = '" . $fetch['menu_id'] . "'");
         $fetch_menu = mysqli_fetch_object($menunm);
      }
   } else {
      echo "No data found in the table";
   }
}
?>

<script>
   $(function() {
      $('#datepicker1, #datepicker2').datetimepicker({
         format: 'YYYY-MM-DD',
      });
   });
</script>
<title>View Position: Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="panel tabbed-panel panel-success">
         <div class="clearfix panel-heading px-2">
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
               <h4 class="fw-bolder m-0 pt-1 text-center">View Postition</h4>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
               <div class="list_icon text-right">
               <!-- <a  class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="convertHTMLtoPDF()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                  <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="col-lg-12">
                  <h5 class="fw-bolder border-bottom">Position Details:</h5>
                  <div class="form-row">
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="project">Head of:</label>
                           <?php
                           if ($table == 'module_bsns_unit') {
                              echo $fetch_pos->unit_name . " ( Unit )";
                           } else if ($table == 'module_zone') {
                              echo $fetch_pos->zone_name . " ( Zone )";
                           } else if ($table == 'hr_department') {
                              echo $fetch_pos->dept_name . " ( Dept. )";
                           } else if ($table == 'module_segment') {
                              echo $fetch_pos->segment_name . " ( Segment )";
                           } else if ($table == 'crmwtp_factory') {
                              echo $fetch_pos->factory_name . " ( Factory )";
                           } else if ($table == 'prj_project') {
                              echo $fetch_pos->pname . " ( Project )";
                           ?>
                           <br><label for="sub-project">Sub-Project:</label>
                           <?php
                              echo $fetch_sbpos->spname;
                           }  else if ($table == 'hr_location') {
                               echo $fetch_pos->lname . " ( Location )";
                           } else if($table == 'prj_organisation'){
                              echo $fetch_pos->organisation . " ( Organisation )"; ?>
                              <br><label for="menu_Name">Menu Name:</label>
                              <?php
                              echo $fetch_menu->menu_nme;
                           } ?>
                           
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Name: </label>
                           <?php echo $fetch_name->fullname; ?>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Assigned By: </label>
                           <?php echo $fetch_cby->fullname; ?>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Assigned On:</label>
                           <?php echo $fetch_now->created_on; ?>
                        </div>
                     </div>
                  </div>
               </div>
               <?php if ($fetch_now->updated_by != '0') { ?>
                  <!-- approval trail -->
                  <?php
                  $edited = mysqli_query($con, "SELECT * FROM `module_set_position_records` WHERE  set_posn_id ='$id'");
                  if (mysqli_num_rows($edited) > 0) {
                  ?>
                     <div class="col-lg-12">
                        <div class="panel tabbed-panel panel-info">
                           <div class="panel-heading clearfix p-0">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <h4 class="fw-bolder text-center">SetPosition Trail:</h4>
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
                                          <td class="text-center"> <?php
                                                                     $name = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_edited_info->updated_by'");
                                                                     $fetch_name = mysqli_fetch_object($name);
                                                                     echo $fetch_name->fullname;
                                                                     ?></td>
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
require_once('../../new_footer.php');
?>

<script type="text/javascript">
      function convertHTMLtoPDF() {
        const { jsPDF } = window.jspdf;
        var doc = new jsPDF('l', 'mm', [1500, 1400]);
        doc.setHeaderFunction(function(pageNumber, pageCount) { // Set header function
          doc.setFontSize(12);
          doc.setTextColor('#333333');
          doc.text('Headline Text', doc.internal.pageSize.getWidth() / 2, 10, { align: 'center' });
          doc.text('Position Details', doc.internal.pageSize.getWidth() / 2, 10, { align: 'center' });
          doc.text('Page ' + pageNumber + ' of ' + pageCount, doc.internal.pageSize.getWidth() - 20, 10);
        });
        var pdfjs = document.querySelector('#divID');
        doc.html(pdfjs, {
          callback: function(doc) { doc.save("PDF_SET-Position.pdf"); },
          x: 20,
          y: 15
        });
      }
    </script>