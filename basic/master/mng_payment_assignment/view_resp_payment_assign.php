<?php
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    date_default_timezone_set("Asia/Kolkata");
    require_once '../../new_header.php' ;
?>
<?php
if (isset($_GET['view_id'])) {
    $view_id = $_GET['view_id'];
     $res="SELECT * FROM `coll_collection_assignment_resp` WHERE `id`=' $view_id' ";
     $query = mysqli_query($con,$res);
    if ($fetch = mysqli_fetch_object($query)) {
        $resp_name = $fetch->resp_name;
        $payment_type = $fetch->payment_type;
        $buffer_days = $fetch->buffer_days;
        $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
        $created_by = $fetch->created_by;
        if($fetch->status==1) {
            $status= "Active";
        }else{
            $status= "Inactive";
        }
    }
}
?>
  <title>VIEW RESP PERSON FOR PAYMENT ASSIGNMENT</title>
  <style>
      #hist {
          display: none;
      }
      .size_td{
        width: 10% !important;
      }
    .size_table{
        width: 50% !important;
      }
  </style>
    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">VIEW RESP PERSON FOR PAYMENT ASSIGNMENT
                 <span class="float-right list_icon" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%);">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadFile('view_pdf.php', 'view_pdf.pdf')"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                      <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"onclick="view_excel_download()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                      <a href="" onclick="location.href = document.referrer; return false;" class="btn btn-light btn-sm" data-toggle="tooltip" data-placement="bottom" title="Go Back"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                  </span>
              </h4>
           </div>
         </div>
         <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row">
                      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">EMP Name</label>
                             <?php echo getAllemployeedetails($con,$resp_name);?>                     
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Payment Type:</label>
                             <?php echo $payment_type; ?>
                          </div>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Buffer Days:</label>
                             <?php echo $buffer_days; ?>                        
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Status:</label>
                             <?php echo ($fetch->status==1) 
                                                        ? '<span class="label label-success">Active</span>' 
                                                        : '<span class="label label-danger">Inactive</span>'; ?>  
                            <?php //echo $status; ?>
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">CREATED BY:</label>
                             <?php echo getAllemployeedetails($con,$created_by);?> 
                         </div>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">CREATED ON:</label>
                            <?php echo $created_on; ?>
                          </div>
                      </div>
                   </div>
                   <div class="clearfix"></div>
                </form>
             </div>
         </div>

         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                  <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0">History Trail:</h5>
                  </div>
                  <div class="panel-body">
                     <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                              <h4 class="panel-title">
                                 <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Details :</a>
                              </h4>
                           </div>
                           <div id="collapseOne" class="panel-collapse collapse in">
                              <div class="panel-body p-0">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>Action</th>
                                             <th>Action By</th>
                                             <th>Date</th>
                                             <th>Message</th>
                                             <th>IP Address</th>
                                             <!-- <th>Device ID</th> -->
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                            $id = $_GET['view_id'];
                                            $query_action = mysqli_query($con, "SELECT * FROM coll_collection_assignment_resp_hsty WHERE coll_id='$id' ORDER BY `id` DESC");
                                            
                                            if(mysqli_num_rows($query_action) == 0){
                                              echo '<tr><td colspan="6" class="text-center">No record found</td></tr>';
                                            }else{
                                              $i = 1;
                                              while ($fatch = mysqli_fetch_object($query_action)) {
                                          ?>
                                            <tr>
                                             <td><?php echo $i;?></td>
                                             <td class="text-warning2 fw-bolder">
                                               <?php echo $fatch->remarks; ?>
                                             </td>
                                             <td>
                                                <?php echo getAllemployeedetails($con,$fatch->action_by);?> 
                                              </td>
                                             <td><?php echo date('d-m-Y H:i:s', strtotime($fatch->created_on)); ?> </td>
                                             <td><?php echo $fatch->msg;?></td>
                                             <td><?php echo $fatch->ip_add; ?></td>
                                            </tr>
                                          <?php
                                                $i++;
                                              }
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
        </div>
      </section>
   </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript">
    function downloadFile(endpoint, filename) {
      var query = "<?php echo $res; ?>";
      var id = "<?php echo $view_id; ?>";
      var tab_type = "<?php echo $tab_type; ?>";

      var formData = new FormData();
      formData.append('id', id);
      formData.append('query', query);
      formData.append('tab_type', tab_type);

      var xhr = new XMLHttpRequest();
      xhr.open('POST', "<?php echo SITE_URL; ?>/basic/master/mng_payment_assignment/" + endpoint, true);
      xhr.responseType = 'blob';

      xhr.onload = function () {
        if (xhr.status === 200) {
          var blob = xhr.response;
          var link = document.createElement('a');
          link.href = window.URL.createObjectURL(blob);
          link.download = filename;
          link.click();
        } else {
          alert('Failed to download file. Please try again.');
        }
      };

      xhr.send(formData);
    }

    
    function view_excel_download() {
      var query = "<?php echo $res; ?>";
      var id = "<?php echo $view_id; ?>";
      var tab_type = "<?php echo $tab_type; ?>";

      var formData = new FormData();
      formData.append('id', id);
      formData.append('query', query);
      formData.append('tab_type', tab_type);

      var xhr = new XMLHttpRequest();
      xhr.open('POST', "<?php echo SITE_URL; ?>/basic/master/mng_payment_assignment/view_excel.php", true);
      xhr.responseType = 'blob';

      xhr.onload = function () {
        if (xhr.status === 200) {
          var blob = new Blob([xhr.response], { type: 'application/vnd.ms-excel' });
          var link = document.createElement('a');
          link.href = window.URL.createObjectURL(blob);
          link.download = "payment_assign_resco_view.xls";
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);
        } else {
          alert('Download failed');
        }
      };

      xhr.send(formData);
    }
</script>





