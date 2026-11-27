<?php
   require_once('../../auth.php');
   require_once('../../config.php');
?>
<?php
if (isset($_POST['sbmt'])) {
   //print_r($_POST['sbmt']);exit;
  //alert(hi);
  $sl = 1;
  $total_record     = count($_POST['update']); 
  $unique_id        = $sl++.'-'.WFH.'-'.date("Y-m-d H:i:s"); 
  $stage            = $_POST['stage'];
  $appr_status      = $_POST['appr_status'];
  $remark           = $_POST['remark'];
  $created_on       = date("Y-m-d H:i:s");
  $created_by       = $_SESSION['ERP_SESS_ID'];
  $status           = $_POST['status'];

  $sql="INSERT INTO `hr_wfh_details`(`unique_id`, `stage`,`no_of_person`, `appr_status`, `remark`, `created_on`, `created_by`, `status`) VALUES ('$unique_id','0','$total_record','$appr_status','$remark','$created_on','$created_by','0')"; 
   
  $sql6 = mysqli_query($con, $sql);

 foreach($_REQUEST["update"] as $updatekey=>$total_record){
//print_r( $_REQUEST );exit;
  //print_r($_POST['mstr_emp_id']);
  $mstr_emp_id      = $_POST['mstr_emp_id'][$updatekey];
  $service_reg_id   = $_POST['srvc_reg_id'][$updatekey];
  $dept_id          = $_POST['dept_id'][$updatekey];
  $loc_id           = $_POST['loc_id'][$updatekey];
  $dept_head        = $_POST['dep_head'][$updatekey];
  $ra               = $_POST['ra'][$updatekey];
  $emp_code         = $_POST['emp_code'][$updatekey];
  $fromdt           = $_POST['from_dt'][$updatekey];
  $todt             = $_POST['to_dt'][$updatekey];
  $purpose          = $_POST['purpose'][$updatekey];

  $sql1="INSERT INTO `hr_wfh_emp_details`(`unique_id`,`mstr_emp_id`, `srvc_reg_id`, `dept_id`, `loc_id`, `dep_head`, `ra`, `emp_code`, `from_dt`, `to_dt`, `purpose`, `created_on`, `created_by`, `status`) VALUES ('$unique_id','$mstr_emp_id','$service_reg_id','$dept_id','$loc_id','$dept_head','$ra','$emp_code','$fromdt','$todt','$purpose','$created_on','$created_by','0')";
 //echo "INSERT INTO `hr_wfh_emp_details`(`unique_id`,`mstr_emp_id`, `srvc_reg_id`, `dept_id`, `loc_id`, `dept_head`, `ra`, `emp_code`, `from_dt`, `to_dt`, `purpose`, `created_on`, `created_by`, `status`) VALUES ('$unique_id','$mstr_emp_id','$service_reg_id','$dept_id','$loc_id','$dep_head','$ra','$emp_code','$fromdt','$todt','$purpose','$created_on','$created_by','0')"; exit;
 $sql7 = mysqli_query($con, $sql1);
 }
  if ($sql7) {
       echo "<script>alert('data inserted Successfully.');window.location.replace('hr_wfh_list.php');</script>";
      }
      // else{
      //    $echomsg='Please select atleast one row.';
      // }
   }
?>
<?php require_once '../../new_header.php' ?>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                     <h4 class="m-1">WFH Attendance Form</h4>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <div class="list_icon text-right mt-1">
                     <a href="hr_wfh_list.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
               </div>
               <div class="row">
                  <form class="form-row" action="" name="myform" method="POST" class="forms-sample" >
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                           <div class="panel-body p-1">
                              <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="dept">Department:</label>
                                       <select class="form-control" name="dept" id="dept" onchange="tlfilter()">
                                          <option value="">--- Select Department ---</option>
                                          <?php
                                             $eqr = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `status` = '1' and id !='0' order by  dept_name ASC");
                                             while ($deptnm = mysqli_fetch_object($eqr))
                                               {
                                                    echo '<option value="'. $deptnm->id .'">'. $deptnm->dept_name .'</option> ';
                                                }
                                              ?>
                                       </select>
                                    </div>
                                 </div>
                                 <!-- <div class="col-lg-3">
                                    <div class="form-group">
                                       <label for="ltr_ctg_nm">  WFH From Date :</label>
                                       <div class="input-group date" id="datepicker1">
                                          <input type="text" class="form-control" placeholder="Select Date" autocomplete="off" >
                                          <span class="input-group-addon">
                                          <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-3">
                                    <div class="form-group">
                                       <label for="ltr_ctg_nm">WFH To Date :</label>
                                       <div class="input-group date" id="datepicker2">
                                          <input type="text" class="form-control" placeholder="Select Date" value="" autocomplete="off" >
                                          <span class="input-group-addon">
                                          <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                          </span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-3">
                                    <div class="form-group">
                                       <label for="ltr_ctg_nm">  Purpose/Message :</label>
                                       <textarea class="form-control" rows="1" placeholder="Enter Your Message" ></textarea>
                                    </div>
                                 </div> -->
                                 <div class="col-md-2">
                           <div class="form-group" id="resetdiv" style="display: none;">                           
                              <input type="hidden" value="Date Reset" class="btn btn-sm btn-warning" onclick="resetForm()" style="margin-top: 20px;"> 
                           </div>
                        </div>
                           </div>
                        </div>
                         <div class="form-group" id="errordiv">
                             <strong style="color:red;" id="errstr"></strong>
                             </div>
                          <!-- <div class="form-group">
                           <?php if(isset($echomsg)) { echo "<strong style=color:red;><b>".$echomsg."</b></strong>"; } ?> -->
                          </div>
                           <div class="panel panel-default">
                              <div class="panel-body p-1" id="tlist">
                              <div class="table-responsive">
                                 <table class="table  table-bordered table-condensed" id="data">
                                       <thead>
                                          <tr class="bg-warning">
                                             <th> <input type="checkbox" name="allchk" id="allchk" value="All" ></th>
                                          <th class="text-center">Slno</th>
                                          <th class="text-center">Employee Name</th>
                                          <th class="text-center">Department</th>
                                          <th class="text-center">Location</th>
                                          <th class="text-center">Department Head</th>
                                          <th class="text-center">Reporting Authority</th>
                                          <th class="text-center">Employee Code</th>
                                          <th class="text-center">Designation</th>
                                          <th class="text-center">WFH From Date</th>
                                          <th class="text-center">WFH To Date</th>
                                          <th class="text-center">Purpose/Message</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                          $sl=1;
                                          $result = mysqli_query($con,"SELECT x.id as empID, y.fullname as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id,y.id as mstrempId FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1'
                                           UNION 
                                           (SELECT x.id as empID, x.emp_name as name,y.designation,x.department_id,x.location_id,x.dept_head,x.reporting_person,x.employee_id,y.id as mstrempId FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1') order by  name ASC");
                                            while ($row = mysqli_fetch_object($result)) {
                                       ?>
                                       <script>
                                          $(function() {
                                              $('#datepicker5<?php echo $row->empID;?>').datetimepicker({
                                                  format: 'YYYY-MM-DD',
                                              });
                                              $('#datepicker6<?php echo $sl;?>').datetimepicker({
                                                  format: 'YYYY-MM-DD',
                                              });
                                          });
                                       </script>
                                       <tr>
                                          <td>
                                             <input type="checkbox" name="update[<?php echo $row->empID; ?>]" class="form-check-input check" id="allchkbtn<?php echo $sl; ?>"value="<?php echo $row->empID; ?>">
                                             
                                          </td>
                                          <td><?php echo $sl++; ?></td>
                                          <td><?php echo $row->name;?>
                                          <input type="hidden" name="mstr_emp_id[]" class="form-check-input" value="<?php echo $row->mstrempId;?>">
                                          </td>
                                          <td>
                                             <?php  
                                             $dept_id=$row->department_id;
                                             $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                                               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
                                               <input type="hidden" name="dept_id[]" class="form-check-input" value="<?php echo $empdtlsm->dept_id;?>">
                                          </td>
                                          <td><?php  
                                             $location_id=$row->location_id;
                                             $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0 ");
                                               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
                                                  <input type="hidden" name="loc_id[]" class="form-check-input" value="<?php echo $empdtlsm->loc_id;?>"></td>
                                               </td>
                                          <td><?php  
                                             $dept_head=$row->dept_head;
                                             $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
                                               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?><input type="hidden" name="dep_head[]" class="form-check-input" value="<?php echo $empdtlsm->fullname;?>"></td>
                                          <td><?php  
                                             $reporting_person=$row->reporting_person;
                                             $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
                                               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                                               <input type="hidden" name="ra[]" class="form-check-input" value="<?php echo $empdtlsm->fullname;?>">
                                            </td>
                                          <td><?php echo $row-> employee_id; ?>
                                          <input type="hidden" name="emp_code[]" class="form-check-input" value="<?php echo $row-> employee_id;?>">
                                          </td>
                                          <td><?php echo $row-> designation;?>
                                             <input type="hidden" name="srvc_reg_id[]" class="form-check-input" value="<?php echo $row->empID;?>">
                                          </td>
                                          <td><div class="input-group date" id="datepicker5<?php echo $sl;?>">
                                             <input type="text" class="form-control fdt" name="from_dt[]" id="fdt" placeholder="Select Date" value="" autocomplete="off" readonly required>
                                             <span class="input-group-addon">
                                             <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                             </span>
                                          </div></td>
                                          <td><div class="input-group date" id="datepicker6<?php echo $sl;?>">
                                             <input type="text" class="form-control tdt" name="to_dt[]" id="tdt" placeholder="Select Date" value="" autocomplet
                                                e="off" readonly required>
                                             <span class="input-group-addon">
                                             <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                             </span>
                                          </div></td>
                                          <td><input type="text" class="form-control purpose" name ="purpose[]" id="purpose" value = ""rows="1" placeholder="Enter Your Message" readonly required></td>
                                       </tr>
                                       <?php } ?> 
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <div class="col-lg-12">
                           <div class="col-lg-4">
                              <lable for="message"><b>Message:</b> </lable><textarea col="70" row="70" class="form-control " name="remark" id="remark"placeholder="Add any message here." style="margin-bottom:15px;"></textarea>
                           </div>
                           <div class="form-group" id="errorremarks" style="display:none;padding-top: 28px;">
                             <strong style="color:red;" id="remarksmmsg"></strong>
                             </div> 
                           <div class="col-lg-8">
                           <input type="submit" name="sbmt" id="sbmt" value="ADD" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
/////////////////////// for date and time ///////////////////////////////
        
         $(function() {
             $('#datepicker1').datetimepicker({
                 format: 'YYYY-MM-DD',
             });
             $('#datepicker2').datetimepicker({
                 format: 'YYYY-MM-DD',
             });

           });
//////////////////////////////// For ALL Checkbox ////////////////////////////////             
         $('#allchk').click(function () {
         $('input:checkbox').not(this).prop('checked', this.checked);
         });
           
 //////////////////////////////////For Validation/////////////////////////////////////////////   
       
           $(document).ready(function() {
           $("#sbmt").click(function() {
            //event.preventDefault();
            var remarks = $("#remark").val();
            var check_data = document.querySelectorAll("input[name^='update']:checked");
            var purpose = document.querySelectorAll('[id^=purpose]');
            var f_date = document.querySelectorAll('[id^=fdt]');
            var to_date = document.querySelectorAll('[id^=tdt]');
   // Checking for Blank Fields.
            if((check_data.length) == 0){
                  $(data).css("border", "2px solid #ec1313");
                  alert("Select altist one Row.");
                  return false;
            }
            // else if(check_data.length > 0){
            // alert("! Please enter From Date,To Date,purpose of the checked rows");
            //   return false;
            //  }
            else if (remarks == '') {
               $("#remarksmmsg").html("Remarks Requer");
               $("#errorremarks").show().delay(6000).fadeOut();
               $('#remarks').css("border","1px solid #ec1313");
               $('#remarks').focus();
            return false;
         } 
      //    else if((check_data.length) > 0){
      //       for (let i = 1; i <= check_data; i++) {
      //          if ($("#purpose" + i).val() == '') {
      //             $("#purpose" + i).css("border", "2px solid #ec1313");
      //           //   $('#estage' + i).html("Stage Name Should Fillup");
      //           //   $('#errorstage' + i).show().delay(6000).fadeOut();
      //             return false;
      //          }
              
      //     }
      // }
    else {
    return true;
   }
  });
 });
                                                                                             
////////////////////For Department filter//////////////////////////////
       
         $("#dept").on('change', function () {
             var dept          = $("#dept").val();
             var fdt           = $("#fdt").val();
             var tdt           = $("#tdt").val();
             var purpose       = $("#purpose").val();
             var getFltrTLList = 'getFltrTLList';
            // alert(dept);
             if ((dept != '') || (dept == '' )) {
               if(dept != ''){
                  $("#resetdiv").show();
               }
             $.ajax({
                 url: "wfhajax.php",
                 type: "POST",
                 data: {getFltrTLList:getFltrTLList,
                                 dept:dept,
                                 fdt:fdt,
                                 tdt:tdt,
                                 purpose:purpose},
                 success: function(res) {
                      //console.log(res);
                      $("#tlist").html(res);
         
                 }
             });
         }else{
               alert("! Please enter from date and to date");
            }
      }); 
         function resetForm() {
            if($("#dept").val()!=""){
               $("#dept").val("");
               $("#resetdiv").hide();
               tlfilter();
            }
         }
            // });
      
       $(document).ready(function () {
       $('input:text').prop('readOnly', true);

       $('input:checkbox').on('click', function () {
           if ($(this).prop('checked')) {
               $(this).parent().nextAll().find('input').prop('readOnly', false);
           } else {
               $(this).parent().nextAll().find('input').prop('readOnly', true);
           }
       });
   });
      </script>
      