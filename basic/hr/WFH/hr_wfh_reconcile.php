<?php
   require_once('../../auth.php');
   require_once('../../config.php');
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<!-- date picker -->
   <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
   <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
   <!-- date picker -->
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
</style>
<script>
   function change_status(val) {
     var reconcile = val;

     if (reconcile == 1) {
        var dtToday = new Date($("#from_date").val());
        var dttToday = new Date($("#to_date").val());
        var month   = dtToday.getMonth() + 1;
        var day     = dtToday.getDate() + 1;
        var year    = dtToday.getFullYear();
        if(month < 10)
            month = '0' + month.toString();
        if(day < 10)
            day = '0' + day.toString();
        var maxDate = year + '-' + month + '-' + day;
     
        var month   = dttToday.getMonth() + 1;
        var day     = dttToday.getDate() - 1;
        var year    = dttToday.getFullYear();
        if(month < 10)
            month = '0' + month.toString();
        if(day < 10)
            day = '0' + day.toString();
        var minDate = year + '-' + month + '-' + day;
      
        $('#term_dt').attr('min', maxDate);
        $('#term_dt').attr('max', minDate);
        $('#reconcileblock').css('display', 'block');
        $('#ofloc').html("Treminate WFH Date:-");
        $("#ofidtitle").text("TERMINATION WFH DATE");

     } else if (reconcile == 2) {
        var dtToday = new Date($("#to_date").val());
        var month   = dtToday.getMonth() + 1;
        var day     = dtToday.getDate();
        var year    = dtToday.getFullYear();
        if(month < 10)
            month = '0' + month.toString();
        if(day < 10)
            day = '0' + day.toString();
        var maxDate = year + '-' + month + '-' + day;
        $('#term_dt').attr('min', maxDate);
        $('#reconcileblock').css('display', 'block');
        $('#ofloc').html("Treminate WFH Date:-");
        $("#ofidtitle").text("TERMINATION WFH DATE");
        $('#reconcileblock').css('display', 'block');
        $('#ofloc').html("Extend WFH Date:-");
        $("#ofidtitle").text("EXTENSION WFH DATE");
     }  else {
        $('#reconcileblock').css('display', 'none')
     }
  }
   </script>
   <script>
  // $( function() {
  //   var dateFormat = "yy-mm-dd",
  //     from = $( "#from" )
  //       .datepicker({
  //         defaultDate: "+1w",
  //         changeMonth: true,
  //         numberOfMonths: 3
  //       })
  //       .on( "change", function() {
  //         to.datepicker( "option", "minDate", getDate( this ) );
  //       }),
  //     to = $( "#to" ).datepicker({
  //       defaultDate: "+1w",
  //       changeMonth: true,
  //       numberOfMonths: 3
  //     })
  //     .on( "change", function() {
  //       from.datepicker( "option", "maxDate", getDate( this ) );
  //     });
 
  //   function getDate( element ) {
  //     var date;
  //     try {
  //       date = $.datepicker.parseDate( dateFormat, element.value );
  //     } catch( error ) {
  //       date = null;
  //     }
  //     return date;
  //   }
  // } );
  </script>
  <script>

   $(document).ready(function () {
    
      $(".dtt").datepicker({
        alert('hi');
            dateFormat: "yy-mm-dd",
            maxDate: 0,
            changeMonth: true,
            changeYear: true,
            onSelect: function(dateText) {
               //alert("hello");
               //tlfilter();
            }
         });
   });
</script>
   <style>
      #reconcileblock {
         display: none;
      }
   </style>
<?php 
if (isset($_POST['submit'])) {
  //print_r($_POST);exit;
    $id=$_GET['id'];
    $reconcile = $_POST['reconcile'];
    if($reconcile == 1){
      $extension_dt = '';
      $termination_dt = $_POST['term_dt'];
    }else if($reconcile == 2){
      $extension_dt = $_POST['term_dt'];
      $termination_dt = '';
    }

  $created_on  = date("Y-m-d H:i:s");
  $status      = $_POST['status'];
  $created_on  = date("Y-m-d H:i:s");
  $created_by  = $_SESSION['ERP_SESS_ID'];

  
  $sql="INSERT INTO `hr_wfh_reconcile_hist`(`wfh_id`, `extension_dt`, `termination_dt`, `created_on`, `status`, `created_by`) VALUES ('$id','$extension_dt','$termination_dt','$created_on','5','$created_by')";

  $result = mysqli_query($con,$sql);
  $last_id = $con->insert_id;

  $sql1="UPDATE `hr_wfh_emp_details` SET `reconcile_status`='0',`reconcile_stage`='0' WHERE id=".$id;
   $result=mysqli_query($con,$sql1);
  if ($result) {
     echo "<script>alert('Reconcile add Successfully.');window.location.replace('hr_wfh_list.php');</script>";
     echo mysqli_error($con); exit;
     exit();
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
                  <h4 class="m-1">WFH Reconcile Page</h4>
              </div>
              <div class="col-lg-6 col-md-4 col-sm-4 col-xs-6">
                 <div class="list_icon text-right mt-2">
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
                                            <input type="hidden" name="wfh_id" id="wfh_id" value="<?php echo $_GET['id']; ?>">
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
                                            <div class="input-group date" id="">
                                            <input type="text" class="form-control input-sm dtt" name="from_date" id="from_date" value="<?php echo $edit_value->from_dt; ?>" readonly>
                                            <span class="input-group-addon">
                                            <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                          </span>
                                       </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>WFH To Date :</label>
                                            <div class="input-group date" id="">
                                            <input class="form-control" name="to_date" id="to_date" value="<?php echo $edit_value->to_dt; ?>" readonly>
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
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label for="reconcile" >Reconcile Type :</label>
                                        <select class="form-control" name="reconcile" id="reconcile" class="form-control" onchange="change_status(this.value);">
                                            <option selected value="">Select Reconcile Type</option>
                                            <option value="1">Terminate WFH Date</option>
                                            <option value="2">Extend WFH Date</option>
                                        </select>
                                      </div>
                                    </div> 
                                    <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">  
                                  <div class="form-row" id="reconcileblock">
                                    <div class="panel panel-default">
                                       <div class="panel-heading">
                                          <h4 id="ofloc"></h4>
                                       </div>
                                       <div class="panel-body bg-dark">
                                          <div class="row">
                                             <div class="col-lg-12 ">
                                                   <div class="col-lg-4 " id="select">
                                                      <div class="form-group">
                                                         <label for="from_dt" id="from_dt">WFH FROM DATE</label>
                                                        <input class="form-control" name="from_dt" id="from_dt" value="<?php echo $edit_value->from_dt; ?>" readonly>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 " id="select">
                                                      <div class="form-group">
                                                         <label for="to_dt" id="to_dt">WFH TO DATE</label>
                                                        <input class="form-control" name="to_dt" id="to_dt" value="<?php echo $edit_value->to_dt; ?>" readonly>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 " id="select">
                                                      <div class="form-group">
                                                         <label for="term_dt" id="ofidtitle"></label>
                                                        <div class="input-group date" id="datepicker">
                                                        <input type="date" class="form-control" name="term_dt" id="term_dt" value="" class="disableFuturedate">
                                                        <!-- <input type="hidden" class="form-control" name="extd_dt" id="extd_dt" value="" > -->
                                                        <span class="input-group-addon">
                                                        <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                                       </span>
                                                      </div>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4">
                                                      <input type="submit" value="SUBMIT" name="submit" id="sbmt" class="btn btn-primary btn-md " >
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </form>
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
       $('#datepicker').datetimepicker({
           format: 'YYYY-MM-DD',
       });
       // $('#datepicker1').datetimepicker({
       //     format: 'YYYY-MM-DD',
       // });
       // $('#datepicker2').datetimepicker({
       //     format: 'YYYY-MM-DD',
       // });
      });
 </script>
 <script>
    $(document).ready(function() {
     $("#sbmt").click(function() {
        var reconcile = $("#reconcile").val();
        var from_dt = $("#from_dt").val();
        var to_dt = $("#to_dt").val();
        var term_dt = $("#term_dt").val();
     
       if( reconcile == 1 && term_dt == ''){
        $('#term_dt').css("border", "2px solid #ec1313");
        alert("please enter termination WFH date");
        $('#term_dt').focus();
        return false;
      }else if( reconcile == 2 && term_dt == ''){
        $('#term_dt').css("border", "2px solid #ec1313");
        alert("please enter Extension WFH date");
        $('#term_dt').focus();
        return false;
      }else{
        return true;
      }
  });
 });
 </script>
      


