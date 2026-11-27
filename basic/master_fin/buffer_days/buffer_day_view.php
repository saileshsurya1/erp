<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");
require_once('../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
if (isset($_GET['id'])) {

   $id = $_GET['id'];
   
   $query = mysqli_query($con, "SELECT * FROM master_testrestriction_buffer_date WHERE id = '$id'");

   $fetch = mysqli_fetch_object($query);

}
?>
<title>VIEW BUFFER DAYS DETAILS</title>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center position-relative">View Buffer Days
               <span class="float-right list_icon" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%);">
                  <a href="download_bufferdays_list_view_pdf.php?mode=<?php echo "viewmode"; ?>&id=<?php echo $id; ?>"
                     class="btn btn-light btn-sm me-2"
                     data-toggle="tooltip"
                     data-placement="bottom"
                     title="Download Extension PDF"
                     target="_blank"
                     style="margin-right: 10px;">
                     <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                  </a>
                  <a href="download_bufferdays_list_view_excel.php?mode=<?php echo "excelview"; ?>&id=<?php echo $id; ?>"
                     class="btn btn-light btn-sm me-2"
                     data-toggle="tooltip"
                     data-placement="bottom"
                     title="Download Excel"
                     target="_blank"
                     style="margin-right: 10px;">
                     <i class="fa-solid fa-file-excel fa-xl" style="color: #107c41;"></i>
                  </a>
                  <a href=""
                     onclick="location.href = document.referrer; return false;"
                     class="btn btn-light btn-sm"
                     data-toggle="tooltip"
                     data-placement="bottom"
                     title="Go Back">
                     <i class="fa-duotone fa-square-left fa-2xl"></i>
                  </a>
               </span>
            </h4>
         </div>
      </div>

      <!-- Basic DETAILS -->
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
            <h5 class="fw-bolder border-bottom">Buffer Days Details:-</h5>
            <form name="form" method="post" class="forms-sample">
               <div class="form-row">

                  <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                     <div class="form-group">
                        <label>UNIQUE ID: </label>
                        <?php echo $fetch->unique_id; ?>
                     </div>
                  </div>

                  <!-- CREATED BY -->
                  <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                     <div class="form-group">
                        <label>CREATED BY: </label>
                        <?php echo getAllemployeedetails($con, $fetch->created_by);?>
                     </div>
                  </div>

                  <!-- CREATED NO -->
                  <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                     <div class="form-group">
                        <label>CREATED ON: </label>
                        <?php echo date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?>
                     </div>
                  </div>
                  <div class="clearfix"></div>
            </form>
         </div>
      </div>

      <!----------------- Frequency Buffer Days Details ---------------------->

      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-heading bg-dark">
                  <h5 class="fw-bolder m-0">Buffer Days Details:</h5>
               </div>
               <div class="panel-body">
                  <div class="panel-group" id="accordion">
                     <div class="panel panel-default">
                        <div id="collapseOne" class="panel-collapse collapse in">
                           <div class="panel-body p-0">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered">
                                    <thead>
                                       <tr class="bg-success">
                                          <th>SL NO</th>
                                          <th>FREQUENCY</th>
                                          <th>BUFFER DAYS</th>
                                          <th>CREATED BY</th>
                                          <th>CREATED ON</th>
                                          <th>IP ADDRESS</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                          $i = 1;
                                          $bufferquery = mysqli_query($con, "SELECT y.*, md.mstr_type_name FROM master_testrestriction_buffer_date_dtls y LEFT JOIN master_testrestriction_buffer_date a ON a.id = y.buffer_date_id LEFT JOIN master_type_dtls md ON y.frequency_name = md.id WHERE a.id = '$id' ORDER BY y.id DESC");
                                          if (mysqli_num_rows($bufferquery) > 0) {
                                             while ($bufferfatch = mysqli_fetch_object($bufferquery)) {
                                       ?>
                                          <tr>
                                             <td><?php echo $i++; ?></td>

                                             <td><?php echo $bufferfatch->mstr_type_name; ?></td>

                                             <td><?php echo $bufferfatch->buffer_days; ?></td>

                                             <td><?php echo getAllemployeedetails($con, $bufferfatch->created_by); ?></td>

                                             <td><?php echo date('d-m-Y H:i:s', strtotime($bufferfatch->created_on)); ?></td>

                                             <td><?php echo $bufferfatch->ip_address; ?></td>
                                          </tr>
                                          <?php
                                             }
                                          } else {
                                             echo '<tr><td colspan="5" class="text-center text-muted">No Buffer Days Details Found.</td></tr>';
                                          }
                                          ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
   </section>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
