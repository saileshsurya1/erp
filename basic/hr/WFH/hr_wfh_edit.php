<?php
   require_once('../../auth.php');
   require_once('../../config.php');
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
</style>
<?php 
if(isset($_POST['update'])) { // Update query
//print_r($_POST);exit;
$id         = $_GET['id'];
$fromdt     = $_POST['from_dt'];
$todt       = $_POST['to_dt'];
$stage_no   = 0;
$status     = 0;
  $sql = mysqli_query($con,"UPDATE `hr_wfh_emp_details` SET `from_dt`='$fromdt',`to_dt`='$todt',`status`='$status' WHERE id ='$id'");
  //echo "UPDATE `hr_wfh_emp_details` SET `from_dt`='$fromdt',`to_dt`='$todt' WHERE id =".$id; exit;
  if ($sql) {
   echo"<script>alert('Updated successfully');
   document.location.href='hr_wfh_list.php';</script>";
}
}
?>
<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con, "SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname from hr_wfh_emp_details x left join hr_employee_service_register y on x.mstr_emp_id=y.id left join mstr_emp z on x.mstr_emp_id=z.id 
WHERE x.id = '$id'");
$edit_value = mysqli_fetch_object($edit_data);
//echo"<pre>";print_r($edit_value);
}
?>
<?php require_once '../../new_header.php' ?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                  <h4 class="m-1">WFH Edit Page</h4>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <div class="list_icon text-right mt-1">
                     <a href="hr_wfh_list.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row" name="form" method="POST" class="forms-sample">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Employee Name :</label>
                                            <input type="hidden" name="emp_name" id = "emp_name" value="<?php echo $edit_value->fullname; ?>">
                                            <input class="form-control" value="<?php echo $edit_value->fullname; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Department :</label>
                                            <?php  
                                       $dep_id=$edit_value->dept_id;
                                       $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dep_id' and id !=0");
                                       $empdtlsm = mysqli_fetch_object($empdetailsm); ?>
                                            <input type="hidden" name="dept_name" id = "dept_name" value="<?php echo $empdtlsm->dept_name; ?>">
                                            <input class="form-control" value="<?php echo $empdtlsm->dept_name; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Location :</label>
                                        <?php  
                                        $location_id=$edit_value->loc_id;
                                        $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
                                        $empdtlsm = mysqli_fetch_object($empdetailsm); ?>
                                       <input type="hidden" name="loc_name" id = "loc_name" value="<?php echo $empdtlsm->lname; ?>">
                                            <input class="form-control" value="<?php echo $empdtlsm->lname; ?>" readonly>
                                      </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Department Head :</label>
                                            <?php  
                                             $dept_head=$edit_value->dep_head;
                                             $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                             $empdtlsm = mysqli_fetch_object($empdetailsm); ?>
                                            <input type="hidden" name="dept_head" id = "dept_head" value="<?php echo $empdtlsm->fullname; ?>">
                                            <input class="form-control" value="<?php echo $empdtlsm->fullname; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Reporting Authority :</label>
                                            <?php  
                                           $reporting_person=$edit_value->ra;
                                           $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                           $empdtlsm = mysqli_fetch_object($empdetailsm); ?>
                                            <input type="hidden" name="ra" id = "ra" value="<?php echo $empdtlsm->fullname; ?>">
                                            <input class="form-control" value="<?php echo $empdtlsm->fullname; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Designation :</label>
                                        <input type="hidden" name="designation" id = "designation" value="<?php echo $edit_value->designation; ?>">
                                            <input class="form-control" value="<?php echo $edit_value->designation; ?>" readonly>
                                      </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>WFH From Date :</label>
                                            <div class="input-group date" id="datepicker1">
                                            <input type="text" class="form-control" name="from_dt" id="from_dt" value="<?php echo $edit_value->from_dt; ?>" >
                                            <span class="input-group-addon">
                                            <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                          </span>
                                       </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>WFH To Date :</label>
                                            <div class="input-group date" id="datepicker2">
                                            <input class="form-control" name="to_dt" id="to_dt" value="<?php echo $edit_value->to_dt; ?>">
                                            <span class="input-group-addon">
                                          <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                          </span>
                                       </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Employee Code :</label>
                                        <input type="hidden" name="emp_code" id = "emp_code" value="<?php echo $edit_value->employee_id; ?>">
                                            <input class="form-control" value="<?php echo $edit_value->employee_id; ?>" readonly>
                                      </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                       <div class="chat-panel panel panel-default">
                                           <div class="panel-heading bg-dark">
                                              <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                                           </div>
                                          <div class="table-responsive">
                                              <table class="table table-striped table-bordered table-hover">
                                                 <thead>
                                                    <tr class="bg-success">
                                                       <th style="width: 73px;">Sl.NO</th>
                                                       <th>Status</th>
                                                       <th>Name</th>
                                                       <th>Operation Date</th>
                                                       <th>Message</th>
                                                    </tr>
                                                     </thead>
                                                     <tbody>
                                                        <tr>
                                                           <td></td>
                                                           <td class="text-warning2 fw-bolder"></td>
                                                           <td></td>
                                                           <td></td>
                                                           <td></td>
                                                        </tr>
                                                     </tbody>
                                                  </table>
                                               </div>
                                       </div>
                                   </div>
                                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                   <div class="chat-panel panel panel-default">
                                       <div class="panel-heading bg-dark">
                                          <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Modification Trail:</h5>
                                       </div>
                                      <div class="table-responsive">
                                          <table class="table table-striped table-bordered table-hover">
                                             <thead>
                                                <tr class="bg-success">
                                                   <th style="width: 73px;">Sl.NO</th>
                                                   <th>Status</th>
                                                   <th>Name</th>
                                                   <th>Operation Date</th>
                                                   <th>Message</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <tr>
                                                   <td></td>
                                                   <td class="text-warning2 fw-bolder"></td>
                                                   <td></td>
                                                   <td></td>
                                                   <td></td>
                                                </tr>
                                             </tbody>
                                          </table>
                                       </div>
                                     </div>
                                 </div>
                                 <div class="col-lg-4">
                                <input type="submit" value="Update" name="update" class="btn btn-primary btn-md " id="validationForm">
                             </div>
                          </form>
                       </div>
                    </div>
                 </div>           
              </div>
           </div>
        </div>                 
    </section>
</div>
 <?php require_once('../../new_footer.php'); ?>

 <script>
 $(function() {
   $('#datepicker1').datetimepicker({
       format: 'YYYY-MM-DD',
   });
   $('#datepicker2').datetimepicker({
       format: 'YYYY-MM-DD',
   });
  });
 $("#validationForm").click(function(){
//alert("hiiiiiii");
var fromdt = document.getElementById('from_dt').value;
var todt = document.getElementById('to_dt').value;

if( fromdt=="" || fromdt == null){
     alert("If want to change Please Enter From date");
     return false;
 }else if( todt=="" || todt == null){
     alert("If want to change Please Enter To date");
     return false;
 }else{
  return true;
 }
});
  
$(document).ready(function(){
$('#addUsersToAboTable').DataTable();

$('#getDataBtn').on('click',function(){
var data = new Object();
  
  $.each($('#addUsersToAboTable :checkbox:checked'),function(a,b){
     data[a] = $(this).val();
  });

console.log(data);
});
});
 </script>