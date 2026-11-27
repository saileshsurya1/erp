<!--
   ::Page Nomenclature::
   # Module Name: HR - ARREAR
   # Page Name:  Arrear payment Rquest (addarrearattdnc.php)
   # About Page: This page is used Request raise for arrear Payment.
   # Creation By: Subhankar Tripathy
   # Creation Date: 
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s):
   # Database Tables:
   -->
<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php require_once ('../../new_header.php'); ?>
<?php include('../../workflownotif.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
<script>
            $(document).ready(function() { 
            $('.all_request_table').DataTable();
          })
</script>
<?php $currentMonth = date('n');
$currentYear = date('Y');

if($currentMonth == 01) {
    $lastMonth = 12;
    $lastYear = $currentYear - 1;
}
else {
    $lastMonth = $currentMonth -1;
    $lastYear = $currentYear;
}

if($lastMonth < 10) {
    $lastMonth = '0' . $lastMonth;
}

$lastDayOfMonth = date('t', $lastMonth);

$lastDateOfPreviousMonth = $lastYear . '-' . $lastMonth . '-' . $lastDayOfMonth;

?>



<script>

$(document).ready(function() { 

  startclock ();
  showlist();
})

</script>
<script> 
     $(document).ready(function(){
             
                 $(".ofcid").hide();
                 $(".deptid").hide();
                 $('#emp_type').on('change', function() {
                   var test = $(this).val();
       
                   //$("#option" + test).show();
                   if ( test == 'office')
                     {
                       $(".ofcid").show();
                       $(".deptid").hide();
                      }     
                   else if( test == 'project' ){
                       $(".deptid").show();
                       $(".ofcid").hide();
                       }
                   else{
                      $(".ofcid").hide();
                      $(".deptid").hide();
                      }
                  }); });
        function showlist()
         { 
             $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
              var org_nm = $('#org_nm').val();
              var emp_type = $('#emp_type').val();
              if(emp_type == 'office'){ var ofc_dept_id = $('#ofc_id').val(); }
              else if(emp_type == 'project'){ var ofc_dept_id = $('#dept_id').val(); }
              else{ var ofc_dept_id = ''; }
              var year = $('#yearpicker').val();
              var emp = $('#emp_nm').val();
              var month = $('#monthpicker').val(); 
           $('#emp_nm').val('');
            $.ajax({
              url:"salary_ajax.php",
              data:{orgntn:org_nm,emptype:emp_type,year:year,month:month,ofcdptid:ofc_dept_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);                  
                  $("#suppdtls").html(resp);
              }
            });
                    
        } 
        function showlist1()
          {
    $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
          var org_nm = $('#org_nm').val();
          var emp_type = $('#emp_type').val();
          if(emp_type == 'office'){ var ofc_dept_id = $('#ofc_id').val(); }
          else if(emp_type == 'project'){ var ofc_dept_id = $('#dept_id').val(); }
          else{ var ofc_dept_id = ''; }
          var year = $('#yearpicker').val();
          var emp = $('#emp_nm').val();
          var month = $('#monthpicker').val(); 
           $('#emp_nm').val('');
            $.ajax({
              url:"../get_salary_details_1.php",
              data:{orgntn:org_nm,emptype:emp_type,year:year,month:month,ofcdptid:ofc_dept_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);                  
                  $("#suppdtls").html(resp);
              }
            });
                    
        } 
        function showlist2()
          {
             $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
                var org_nm = $('#org_nm').val();
                var emp_type = $('#emp_type').val();
                if(emp_type == 'office'){ var ofc_dept_id = $('#ofc_id').val(); }
                else if(emp_type == 'project'){ var ofc_dept_id = $('#dept_id').val(); }
                else{ var ofc_dept_id = ''; }
                var year = $('#yearpicker').val();
                var emp = $('#emp_nm').val();
                var month = $('#monthpicker').val(); 
                $('#emp_nm').val('');
            $.ajax({
              url:"../get_salary_details_2.php",
              data:{orgntn:org_nm,emptype:emp_type,year:year,month:month,ofcdptid:ofc_dept_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);                  
                  $("#suppdtls").html(resp);
              }
            });
                    
        } 
         
</script>



  <script>
	// Form Validation
	$(document).ready(function() {
		$("#adddetails").click(function() {
            var remarks = $("#remarks").val();
            var check_data = document.querySelectorAll("input[name^='choose_emp']:checked");
			// Checking for Blank Fields.
		 if((check_data.length) == 0){
                  $("#subhan_vali").css("border", "2px solid #ec1313");
                  alert("Select altist one Request.");
                  return false;
            }
	    	else if (remarks == '') {
			$("#remarksmmsg").html("Remarks Requer");
               $("#errorremarks").show().delay(6000).fadeOut();
                $('#remarks').css("border","1px solid #ec1313");
               $('#remarks').focus();
			return false;
	    	}
			 else {
				return true;
			}
		});
	});
</script>
<?php 
if(isset($_POST['adddetails'])) // Add query
   {
    $arrear_id = 169;
       $dateCurrent = date('Y-m-d');
       $arrear_cal_id = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr` WHERE `arrear_id` = '$arrear_id' AND `status` = '1' AND (applicable_date = '$dateCurrent' OR applicable_date < '$dateCurrent') ORDER BY arrear_id ASC LIMIT 1");
       $arrearcaldata = mysqli_fetch_object($arrear_cal_id);
       $arrear_calculation_id = $arrearcaldata->arrear_calculation_id;
       $year = $_POST['year'];
       $month = $_POST['month'];
       $org = $_POST['org'];
       $created_on = date('Y-m-d H:i:s');
       $created_by = $_SESSION['ERP_SESS_ID'];
       $status = 0;
       $stage_no = 0;
      $remarks = mysqli_real_escape_string($con, $_POST['remarks']);
      $insqry = mysqli_query($con, "INSERT INTO `hr_arrear_salary_mstr` (`arrear_id`,`year`, `month`, `remarks`,`stage_no`,`status`,`created_on`,`created_by`,`org`,`arrear_cal_id`) VALUES 
      ('$arrear_id','$year','$month', '$remarks', '$stage_no','$status','$created_on','$created_by','$org','$arrear_calculation_id')");
      $last_id = mysqli_insert_id($con);

$chk = count($_POST['choose_emp']);
for($i=0; $i<$chk; $i++){
    $id = $_POST['choose_emp'][$i];
    $id = $id - 1;
$emp_id = $_POST['emp_id'][$id];
$employ_id = $_POST['employ_id'][$id];
$grade = $_POST['grade'][$id];

$ctc = $_POST['ctc'][$id];
$pay_day = $_POST['pay_day'][$id];
$ctc_pay = $_POST['ctc_pay'][$id];
$basic = $_POST['basic'][$id];
$hra = $_POST['hra'][$id];
$ca = $_POST['ca'][$id];
$ma = $_POST['ma'][$id];
$epfempr = $_POST['epfempr'][$id];
$epf = $_POST['epf'][$id];
$esi_emye = $_POST['esi_emye'][$id];
$gross = $_POST['gross'][$id];
$sp = $_POST['sp'][$id];
$food = $_POST['food'][$id];
$esi_empr = $_POST['esi_empr'][$id];
$net = $_POST['total_net'][$id];

$consol = $_POST['consol'][$id];
$esi = $_POST['esi'][$id];
$epfappli = $_POST['epfappli'][$id];

$s_adv = $_POST['sadv'][$id];
$l_adv = $_POST['ladv'][$id];
$ast_fin = $_POST['astfin'][$id];
$netwfood = $_POST['total_netwfooding'][$id];

$expn_sql_prev=  "INSERT INTO `hr_arrear_salary_detail` (`arrear_salary_id`,`emp_id`,`arrear_days`,`ctc_pay`,`basic`,`hra`,`ca`,`ma`,`sp`,`gross`,`esiemye`,`epf`,`esiempr`,`sadv`,`ladv`,`ast`,`net`,`grade`,`ctc`,`dection`,`consol`,`epfempr`,`total_netwfooding`) 
    VALUES ('$last_id','$emp_id','$arrear_days','$ctc_pay','$basic','$hra','$ca','$ma','$sp','$gross','$esi_emye','$epf','$esi_empr','$s_adv','$l_adv','$ast_fin','$net','$grade','$ctc','$dection','$consol','$epfempr','$netwfood')";
    $sql7 = mysqli_query($con, $expn_sql_prev);
}
$url = 'hr/arrear/mngarrearpayment.php';
             $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
             $getmenid = mysqli_fetch_object($getmenuid);
             $menuid = $getmenid->id;

             $employeeid = getapprover($con,$menuid,$stage_no,$status);
             $last_id = $last_id;
             $notificationmsg = "Arrear Apply Raised By ".$_SESSION['ERP_SESS_FULLNAME']. "is pending for 1st stage approval";
             sendWfnotification($con,$notificationmsg,$last_id,"Arrear_leave",'','',$employeeid,"hr/arrear/mngarrearpayment.php",'');
             echo "<script>window.location.href = 'mngarrearpayment.php'</script>";
       
       
   }?>

        <div id="page-wrapper">
         <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <ul class="nav nav-tabs">
                              <!--<li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">All</a></li>-->
                              <!--<li class=""><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Pending</a></li>-->
                              <!--<li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Approved</a></li>-->
                              <!--<li class=""><a href="#tab-info-4" data-toggle="tab" aria-expanded="false">Cancel</a></li>-->
                           </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder text-center">Payment for Arrear</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                <!--<a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>-->
                                <!--<a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>-->
                                <!--<a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>-->
                                <!--<a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a>-->
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Back" href="<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrearpayment.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                                <!--<a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>-->
                            </div>
                        </div>
                     </div>
                      <div class="panel-body p-0">
                        <div class="tab-content">
                             <div class="panel-heading">
                                   <div class="row">
                                      <form class="" name="search" method="get" action="">
                                           <div class="form-row">
                                            <div class="col-lg-12">            
				    <div class="panel panel-default">            	
				        <div class="panel-heading">                    
				            <div class="row">						
							    <div class="col-lg-2">
								   <select name="org_nm" id="org_nm" class="form-control" onchange="showlist()">
								     <option value="">--Select Organisation--</option>
										<?php 
											$sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
											while($rr = mysqli_fetch_object($sqll)){
												$ids = $rr->id;
												$organisation = $rr->organisation;
												?><option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option><?php	
											} ?>			
													
								   </select>
							    </div>
							    <!--<div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select name="loc" class="form-control" id="loc" onchange="showlist()">
                                       <option value="">---Select Location---</option>
                                            <?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`"); 
							                   while($fetch=mysqli_fetch_object($result))
	                                        {?>
	    	                                   <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option><?php	
											} ?>	
                                     </select>
                                </div>-->
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select name="emp_type" class="form-control" id="emp_type" onchange="showlist()">
                                       <option value="">--Select Employee Type--</option>
                                        <option value="office">Office</option>	
                                        <option value="project">Project</option>	
                                     </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 ofcid">
                                    <select name="ofc_id" class="form-control" id="ofc_id" onchange="showlist()">
                                       <option value="">--Select Office Location--</option>
                                            <?php $result = mysqli_query($con,"SELECT * FROM `hr_location` WHERE `status`='1' AND `loc_type`='office' ORDER BY `lname`"); 
							                   while($fetch=mysqli_fetch_object($result))
	                                        {?>
	    	                                   <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->lname; ?></option><?php	
											} ?>	
                                     </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 deptid">
                                    <select name="dept_id" class="form-control" id="dept_id" onchange="showlist()">
                                       <option value="">--Select Department--</option>
                                        <?php $resultdp = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status`='1' ORDER BY `dept_name`"); 
							                   while($fetchdp=mysqli_fetch_object($resultdp))
	                                        {?>
	    	                                   <option value="<?php echo $fetchdp->id; ?>"><?php echo $fetchdp->dept_name; ?></option><?php	
											} ?>	
                                     </select>
                                </div>
							    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                     <select name="yearpicker" class="form-control" id="yearpicker" onchange="showlist()">
                                         <script type="text/javascript">
                                                 for (i = new Date().getFullYear(); i > 2000; i--)
                                                    {
                                                       var selected ='';
                                                        if(i===<?php echo $lastYear;?>){selected = "selected"}
                                                         //$('#yearpicker').append($('<option />').val(i).html(i));
                                                          $("#yearpicker").append($('<option '+selected+'></option>').val(i).html(i));
                                                    }         
                                          </script>
                                     </select>
                                 </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                              
                                             <select name="monthpicker" class="form-control" id="monthpicker" onchange="showlist()">
                                                    
                                                <option value="01" <?php if($lastMonth=='01'){ echo "selected";}?>>January</option>
                                                <option value="02" <?php if($lastMonth=='02'){ echo "selected";}?>>February</option>
                                                <option value="03" <?php if($lastMonth=='03'){ echo "selected";}?>>March</option>
                                                <option value="04" <?php if($lastMonth=='04'){ echo "selected";}?>>April</option>
                                                <option value="05" <?php if($lastMonth=='05'){ echo "selected";}?>>May</option>
                                                <option value="06" <?php if($lastMonth=='06'){ echo "selected";}?>>June</option>
                                                <option value="07" <?php if($lastMonth=='07'){ echo "selected";}?>>July</option>
                                                <option value="08" <?php if($lastMonth=='08'){ echo "selected";}?>>August</option>
                                                <option value="09" <?php if($lastMonth=='09'){ echo "selected";}?>>September</option>
                                                <option value="10" <?php if($lastMonth=='10'){ echo "selected";}?>>October</option>
                                                <option value="11" <?php if($lastMonth=='11'){ echo "selected";}?>>November</option>
                                                 <option value="12" <?php if($lastMonth=='12'){ echo "selected";}?>>December</option>
                                                    
                                                </select>

                                 </div>
                                  <div class="col-lg-2">
                            
                                      <input type="text" name="emp_nm" id="emp_nm" class="form-control" placeholder="Search by Employee Name" />
                                  </div>
                            </div>
                                      </form>
                                   </div>
                                   
                               </div>
                           <div class="tab-pane fade active in" id="listing_reqtab">
                              <form method="post" action="a.php" class="form-inline" enctype="multipart/form-data"> 
                                <div class="table-responsive">
                                      
                                    <table class="table table-striped table-bordered table-hover w-100 table-one" id="subhan_vali">
                         
                                        <tbody id="suppdtls">
                                        
                                        </tbody>
                                    </table>
                                </div>
                                 <div class="panel-heading text-right">
                                     
                                   <textarea  class="form-control" name="remarks" id="remarks" rows="4" cols="50"></textarea > 
                                    <div class="col-md-12" id="errorremarks" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="remarksmmsg"></strong>
                                         
                                          </div>
                                   <input type="submit" name="adddetails" id="adddetails" value="Submit" class="btn btn-success mr-2" />             
                                   
                                   
                                  
                                     </div>
                                     </form>  
                             </div>
                             <!--<div id="suppdtls">-->
                                        
                             <!--           </div>-->
                             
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
