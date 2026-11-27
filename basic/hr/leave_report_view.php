<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); //error_reporting(0);  ?>
<!-- 
   ::Page Nomenclature::
   # Module Name: HR Module <Module name for which is it used>
   # Page Name: leave_report_view.php <self page name>
   # About Page: This page is used for product add page.
   # Creation By: Smita Mishra <who created the page>
   # Creation Date: 2021-08-01 <page creation date>
   # Modification By: Smita Mishra <who recently modified this page>
   # Modification Date: 2022-03-05 <page modification date>approx.
   # Linked Page(s): locationwise_ofc.php, suryainternational_ofc.php
   # Database Tables: hr_add_monthly_leave, hr_leave_master, hr_employee_service_register, hr_leave_office, hr_outstation_duty_addnl_cl, hr_outstation_duty, hr_chk_leave, hr_leave_app, mstr_emp<tables name that link with this page>
   -->
<?php 
   $id=$_GET['id']; 
   ?>  
    <?php require_once('../new_header.php');?>
    <title>View Details: Suryam Group</title>
     
      <script>
         $('.backbtn').click(function() {
         
             alert("Go Back"); 
         });​
      </script>
      <script>
         $(document).ready(function(){ 
         	//alert('hello world');
         
         	document.getElementById('slyr').addEventListener('change',function(){
         
         		//alert("hi");
         
         		$chyr = $(this).val();
         
         		$emid = '<?php echo $_GET['id']; ?>';
         
         		window.location.href = "https://erpsurya.co.in/basic/hr/leave_report_view.php?id="+$emid+"&yrnw="+$chyr;
         	});
         
         });
      </script>
      <script>
         $(function() {
               $( "#datetimepicker2" ).datetimepicker({
   				format:"YYYY",
               //showWeek:true,

               //yearSuffix:"-CE",

               //showAnim: "slide"
             });
         });
      </script>
      <script>
         document.getElementById('slyr').addEventListener('change', function() {
           console.log('You selected: ', this.value);
         });
      </script>


      <div id="page-wrapper" >
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <?php
                     $query = mysqli_query($con, "SELECT `ref_id`, `emp_name` FROM `hr_employee_service_register` WHERE id='$id'");
                     
                           $res = mysqli_fetch_object($query);
                     
                     if($res->ref_id != 0){
                     
                     $nm = $res->emp_name; 
                     
                     } else{
                     
                       $ftchqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$res->emp_name'");
                     
                       $ftchres = mysqli_fetch_object($ftchqry);
                     
                       $nm = $ftchres->fullname;
                     
                     }           
                     
                     ?>
                  <h4 class="alert-success p-3 fw-bolder">LEAVE REPORT DETAILS OF - <i><?php echo strtoupper($nm); ?></i></h4>
               </div>
            </div>



            <div class="row">

               <?php $gt_yr = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                  $dt_res = mysqli_fetch_object($gt_yr);?><?php
                  $strt_frm = $dt_res->strated_from;
                  
                  $gt_mnth = date('m',strtotime($strt_frm));				
                  
                  if($gt_mnth=='4'){ 
                  ?>

               <div class="col-lg-12">
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label><b>SELECT YEAR: </b></label>
                     <select id='slyr' onchange="run()" style="width: 35%;text-align:center;border: 1px solid darkgoldenrod;height: 23px;">
                        <?php if(isset($_GET['yrnw'])){?>
                        <option value=""><?php echo $_GET['yrnw'];?></option>
                        <?php }else { ?>
                        <option value="">Select Year</option>
                        <?php }?>
                     </select>
                  </div>
               </div>
               <?php } else if($gt_mnth=='1') { ?>
               <div class="col-lg-12">
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label><b>SELECT YEAR: </b></label>
                     <select id='slyr1' style="width:52%;text-align:center;border:2px solid darkgoldenrod;">
                        <option value="">Select Year</option>
                     </select>
                  </div>
               </div>
               <?php } ?>
               
            </div>
              <div class="row">
               <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12"></div>
                 <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                     <h6 class="fw-bolder m-0 text-danger">**Close the window to go back to the previous page</h6>
                 </div>
                 <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                     <div class="list_icon mt-1 text-right"> 
                      <button type="button" onclick="javascript:window.close()" style="float:right; background-color:red;color:white;">Close <b>&#x2715;</b></button>
                     </div>
                 </div>
             </div>

            <!-- /.row -->
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <!-- Body Starts Here -->                  
                  <?php if(!isset($_GET['yrnw'])){ ?>	
                  
                  <fieldset>
                     <!--Showing current year data while no year is selected...start-->
                     <legend>
                        <h5 style="color:brown;font-size:17px;"><b>OVERALL INFORMATION TILL DATE: </b></h5>
                     </legend>
                     <?php            
                        $id=$_GET['id'];
                        
                        $result = mysqli_query($con,"SELECT w.lv_blnc, w.entrydt, w.lv_start_dt, w.date_of_joining, w.id FROM `hr_employee_service_register` w WHERE w.id = '$id'");		

                        $ftch = mysqli_fetch_object($result);

                        $lv_blnc = $ftch->lv_blnc;

                        $entry_dt = $ftch->entrydt;

                        $lv_strt_dt = $ftch->lv_start_dt;

                        $dt_of_joining = $ftch->date_of_joining;

                        $emp_reg_id = $ftch->id;			
                        ?>
                     <div class="table-responsive">
                        <table class="table table-bordered" style="border: 3px double black;">
                           <tr>
                              <td style="width:20%;">
                                 <h6><b>LEAVE PER MONTH</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><?php $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                                    $res1 = mysqli_fetch_object($a1);?><i><?php
                                    echo $res1->per_month;
                                    
                                    ?></i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>YEAR START</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php 
                                    $strt_dt = strtotime($res1->strated_from);
                                    
                                    $strt_dt1 = date("d-m-Y", $strt_dt);
                                    
                                    echo $strt_dt1;
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>YEAR END</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php
                                    $dt = $res1->strated_from;
                                    
                                    $gt_year = date('Y', strtotime($dt))."<br>";
                                    
                                    //echo $gt_year;
                                    
                                    if((($gt_year+1)%4) == 0){
                                    
                                    $effectiveDate = strtotime("+365 days", strtotime($dt));//leap year
                                    
                                    } else if((($gt_year+1)%4) != 0) {
                                    
                                    $effectiveDate = strtotime("+364 days", strtotime($dt));//not a leap year	
                                    
                                    }
                                    
                                    //$effectiveDate = strtotime("+364 days", strtotime($dt));
                                    
                                       $date_format = date("d-m-Y", $effectiveDate);
                                    
                                    echo $date_format;
                                    
                                    ?>
                                 </i></b>
                              </td>
                           </tr>
                           <?php
                              $id=$_GET['id'];
                              
                               $result = mysqli_query($con,"SELECT w.date_of_joining, w.ref_id, w.emp_name FROM `hr_employee_service_register` w WHERE w.id = '$id'");
                              
                              $doj = mysqli_fetch_object($result);

                              $ref_id_chk = $doj->ref_id;
                              
                              if($ref_id_chk == 0){
                              
                                 $emp_id = $doj->emp_name; 
                        
                                 } else{
                        
                                   $ftchqry = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE mstr_ref_id='$ref_id_chk'");
                        
                                   $ftchres = mysqli_fetch_object($ftchqry);
                        
                                   $emp_id = $ftchres->id;
                        
                                 }
                              
                              ?>			
                           <tr>
                              <td style="width:20%;">
                                 <h6><b>DATE OF JOINING</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i><?php
                                    $jd = strtotime($doj->date_of_joining); 
                                    
                                    $dt_of_join = date("d-m-Y", $jd);
                                    
                                    echo $dt_of_join;
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>LEAVE START DATE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php 
                                    $a = date ("d-m-Y", strtotime ($doj->date_of_joining ."+90 days"));
                                    
                                    echo $a; 
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>TODAY'S DATE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i><?php
                                    echo date("d-m-Y");
                                    
                                    ?></i></b>
                              </td>
                           </tr>
                           <tr>
                              <td style="width:20%;">
                                 <h6><b>OPENING DATE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b>
                                 <?php
                                    $current_dt = date('d-m-Y');
                                    
                                    	$ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1 offset 1"); //to get the second highest `started_from` date...						
                                    
                                    	
                                    
                                    	$resltdt = mysqli_fetch_object($ftchdt);						
                                    
                                    	if(isset($resltdt->strated_from)){							
                                    
                                    		$prv_strt_yr = $resltdt->strated_from;
                                    
                                    	} 
                                    
                                    	else {
                                    
                                    		$prv_strt_yr = '0000-00-00';
                                    
                                    	}
                                    
                                                       
                                    
                                    	$gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";
                                    
                                    	
                                    
                                    	if (isset($resltdt->strated_from)){
                                    
                                    	if((($gt_year1+1)%4) == 0){
                                    
                                    	$effectiveDate1 = strtotime("+365 days", strtotime($prv_strt_yr));//leap year
                                    
                                    	} else if((($gt_year1+1)%4) != 0) {
                                    
                                    	$effectiveDate1 = strtotime("+364 days", strtotime($prv_strt_yr));//not a leap year	
                                    
                                    	}
                                    
                                    	}else{
                                    
                                    	$effectiveDate1=0;	
                                    
                                    	}
                                    
                                    	
                                    
                                    	if($effectiveDate1 != '0'){
                                    
                                    	$effectiveDate3 = date('Y-m-d', ($effectiveDate1));
                                    
                                    	} else{
                                    
                                    		$effectiveDate3 = '0000-00-00';
                                    
                                    	}
                                    
                                    	
                                    
                                    	$date_format1 = date("d-m-Y", $effectiveDate1);
                                    
                                    	
                                    
                                    	$strt_yr_dt = $res1->strated_from;
                                    
                                    	$gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate1));
                                    
                                    	$gt_mnth = date('m', strtotime($gt_prv_mnth));
                                    
                                    	$gt_prv_dt = mysqli_query($con,"SELECT `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date)='$gt_mnth' ORDER BY `per_month_1st_date`");
                                    
                                    	
                                    
                                    	$cnt_res1 = mysqli_num_rows($gt_prv_dt);  
                                    
                                    	
                                    
                                    	if($cnt_res1<1 && $entry_dt != '0000-00-00'){
                                    
                                    	
                                    
                                    		$opening_dt = $entry_dt;
                                    
                                    		echo $opening_dt;
                                    
                                    	}
                                    
                                    	
                                    
                                    	else if((strtotime($a) >= strtotime($strt_dt1) && strtotime($a) <= strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a))){ //
                                    
                                    	//if end year date
                                    
                                    		$opening_dt = $a;
                                    
                                    		echo $opening_dt;
                                    
                                    	}
                                    
                                    	
                                    
                                    	else if((strtotime($current_dt) < strtotime($a))){
                                    
                                        $opening_dt = '0000-00-00';
                                    
                                    	echo $opening_dt;
                                    
                                           }
                                    
                                    	
                                    
                                    	else if($cnt_res1>0 && strtotime($current_dt)>strtotime($effectiveDate1)){ //check if previous year data exist...for next session
                                    
                                    		
                                    
                                    		$dt_format = date('Y-m-d', strtotime($date_format));
                                    
                                    		$ftch_dta = $dt;
                                    
                                    		$opening_dt = date('Y-m-d', strtotime('-1 day', strtotime($ftch_dta)));
                                    
                                    		echo $opening_dt;
                                    
                                    		
                                    
                                    	}
                                    
                                    	else if((strtotime($a) >= strtotime($strt_dt1) && strtotime($a) <= strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= $a)){ //
                                    
                                    	//if end year date
                                    
                                    		$opening_dt = $a;
                                    
                                    		echo $opening_dt;
                                    
                                    	}
                                    
                                    	else {
                                    
                                    		$opening_dt='0000-00-00';
                                    
                                    		echo $opening_dt;
                                    
                                    	}						 
                                    
                                    	
                                    
                                    ?>
                                 </b>
                              </td>
                              <td
                                 style="width:20%;">
                                 <h6><b>OPENING BALANCE(IN DAYS)</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b>
                                 <?php
                                    $current_dt = date('d-m-Y');
                                    
                                    $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1 offset 1");
                                    
                                    
                                    
                                    $resltdt = mysqli_fetch_object($ftchdt);
                                    
                                    
                                    
                                    if (isset($resltdt->strated_from)){
                                    
                                    	
                                    
                                    	$prv_strt_yr = $resltdt->strated_from;
                                    
                                    }else{
                                    
                                    	$prv_strt_yr = '0000-00-00';
                                    
                                    }					
                                    
                                                      
                                    
                                    $gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";
                                    
                                    
                                    
                                    if(isset($resltdt->strated_from)){
                                    
                                    if((($gt_year1+1)%4)==0){							
                                    
                                    $effectiveDate1 = strtotime("+365 days", strtotime($prv_strt_yr));//leap year
                                    
                                    } else if((($gt_year1+1)%4) != 0) {
                                    
                                    $effectiveDate1 = strtotime("+364 days", strtotime($prv_strt_yr));//not a leap year                        					
                                    
                                    }
                                    
                                    }else{
                                    
                                    $effectiveDate1 = 0;	
                                    
                                    }
                                    
                                    
                                    
                                    if($effectiveDate1 != '0'){
                                    
                                    $effectiveDate3 = date('Y-m-d', ($effectiveDate1));
                                    
                                    } else{
                                    
                                    	$effectiveDate3 = '0000-00-00';
                                    
                                    }
                                    
                                    
                                    
                                    $gtmnth = date('m', strtotime($effectiveDate3));
                                    
                                    
                                    
                                    $current_dt = date("d-m-Y");
                                    
                                    $ftch_qry11 = mysqli_query($con,"SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' ORDER BY `per_month_1st_date` desc LIMIT 1"); //match with id $empid
                                    
                                     
                                    
                                    
                                    
                                    $cnt_res = mysqli_num_rows($ftch_qry11);
                                    
                                    if($cnt_res1>0 && strtotime($current_dt)>strtotime($effectiveDate1)){ //check if previous year data exist...for next session
                                    
                                    	
                                    
                                    	$dt = date('Y-m-1', strtotime($effectiveDate3));
                                    
                                    	
                                    
                                    	$dt_qry = mysqli_query($con, "SELECT `monthly_cb` FROM `hr_add_monthly_leave` WHERE `emp_id`='$id' and `per_month_1st_date` = '$dt' order by `per_month_1st_date` DESC LIMIT 1 offset 0");
                                    
                                    
                                    
                                    $ftch_dta = mysqli_fetch_object($dt_qry);
                                    
                                    	
                                    
                                    	$opening_blnc = $ftch_dta->monthly_cb;
                                    
                                     	echo $opening_blnc;
                                    
                                    	
                                    
                                    }
                                    
                                    else if(($cnt_res1>0) && $entry_dt != '0000-00-00'){ //if leave start date is less than year then opening balance will be entered balance
                                    
                                    
                                    
                                    $opening_blnc = $lv_blnc;
                                    
                                    echo $opening_blnc;
                                    
                                    }
                                    
                                    
                                    
                                    else if(strtotime($current_dt) < strtotime($a)){
                                    
                                    $opening_blnc=0;
                                    
                                    $opening_blnc1=0;
                                    
                                    echo $opening_blnc1;
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                                    
                                    $query_date = ($dt_of_join);
                                    
                                    $get_dt = date('01-m-Y', strtotime($query_date));
                                    
                                    $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                                    
                                    
                                    
                                    if($days_between >=0 && $days_between <6){
                                    
                                    $deduct_lv = 0;
                                    
                                    }
                                    
                                    else if($days_between >=6 && $days_between < 16){
                                    
                                    $deduct_lv = 0.5;
                                    
                                    }
                                    
                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                    $deduct_lv = 1;
                                    
                                    }
                                    
                                    else {
                                    
                                    $deduct_lv = 1.5;
                                    
                                    }
                                    
                                    $date1 = $a;
                                    
                                    $date2 = $dt_of_join;
                                    
                                    
                                    
                                    $ts1 = $date1;
                                    
                                    $ts2 = $date2;
                                    
                                    
                                    
                                    $year1 = date('Y', strtotime($ts1));
                                    
                                    $year2 = date('Y', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    $month1 = date('m', strtotime($ts1));
                                    
                                    $month2 = date('m', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                                    
                                    
                                    
                                    $opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;
                                    
                                    				
                                    
                                    $prv_yr_end_dt = $effectiveDate1;
                                    
                                    $effective_yr = date('d-m-Y',$effectiveDate1);
                                    
                                    $joining_dt = $doj->date_of_joining;
                                    
                                    
                                    
                                    echo $opening_blnc1;
                                    
                                    //To calculate ob to show for calculating in detailsheet...
                                    
                                      $query_date = ($joining_dt);
                                    
                                    $get_dt = date('01-m-Y', strtotime($query_date));
                                    
                                    $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                                    
                                    
                                    
                                    
                                    
                                    if($days_between >=0 && $days_between <6){
                                    
                                    $deduct_lv = 0;
                                    
                                    }
                                    
                                    else if($days_between >=6 && $days_between < 16){
                                    
                                    $deduct_lv = 0.5;
                                    
                                    }
                                    
                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                    $deduct_lv = 1;
                                    
                                    }
                                    
                                    else {
                                    
                                    $deduct_lv = 1.5;
                                    
                                    }
                                    
                                    $date1 = $effective_yr;
                                    
                                    $date2 = $joining_dt;
                                    
                                    
                                    
                                    $ts1 = $date1;
                                    
                                    $ts2 = $date2;
                                    
                                    
                                    
                                    $year1 = date('Y', strtotime($ts1));
                                    
                                    $year2 = date('Y', strtotime($ts2));
                                    
                                    
                                    
                                    $month1 = date('m', strtotime($ts1));
                                    
                                    $month2 = date('m', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                                    
                                    
                                    
                                    $opening_blnc = ($diff*($res1->per_month))-$deduct_lv;
                                    
                                    //To calculate ob to show for calculating in detailsheet...
                                    
                                    	
                                    
                                    }
                                    
                                      else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt)) >= strtotime($a)){
                                    
                                    
                                    
                                    $query_date = ($dt_of_join);
                                    
                                    $get_dt = date('01-m-Y', strtotime($query_date));
                                    
                                    
                                    
                                    
                                    
                                    $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                                    
                                    
                                    
                                    
                                    
                                    if($days_between >=0 && $days_between <6){
                                    
                                    $deduct_lv = 0;
                                    
                                    }
                                    
                                    else if($days_between >=6 && $days_between < 16){
                                    
                                    $deduct_lv = 0.5;
                                    
                                    }
                                    
                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                    $deduct_lv = 1;
                                    
                                    }
                                    
                                    else {
                                    
                                    $deduct_lv = 1.5;
                                    
                                    }
                                    
                                    $date1 = $a;
                                    
                                    $date2 = $dt_of_join;
                                    
                                    
                                    
                                    $ts1 = $date1;
                                    
                                    $ts2 = $date2;
                                    
                                    
                                    
                                    $year1 = date('Y', strtotime($ts1));
                                    
                                    $year2 = date('Y', strtotime($ts2));					
                                    
                                    
                                    
                                    
                                    
                                    $month1 = date('m', strtotime($ts1));
                                    
                                    $month2 = date('m', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;					
                                    
                                    $opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;					
                                    
                                    $opening_blnc = 0;
                                    
                                    echo $opening_blnc1;
                                    
                                    }
                                    
                                    
                                    
                                    //ob for conjuctive sessions........start				
                                    
                                    
                                    
                                    //ob for conjuctive session.........end
                                    
                                    
                                    
                                    else if((strtotime($current_dt) < strtotime($a))){
                                    
                                    $opening_blnc=0;
                                    
                                    echo $opening_blnc;
                                    
                                    
                                    
                                    }
                                    
                                    
                                    
                                    //to carry forward current prv yr balance to next year....
                                    
                                    else if(isset($resltdt->strated_from)){
                                    
                                    if((strtotime($current_dt) > strtotime($effectiveDate1)) && ($cnt_res>0)){ //chk for next session,if current date is greater than end year date...and data row exists......
                                    
                                          
                                    
                                    $gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate));
                                    
                                    $prv_mnth = date('m', strtotime($gt_prv_mnth));
                                    
                                    $ftch_ob = mysqli_fetch_object($ftch_qry11);
                                    
                                    //get ob of previous month when going to next session.....start-----*-----------
                                    
                                    
                                    
                                    
                                    
                                    //to fetch opening balance of start date previous month  
                                    
                                    $dt_qry = mysqli_query($con, "SELECT `monthly_ob` FROM `hr_add_monthly_leave` WHERE emp_id='$id' and month(per_month_1st_date) = '$gtmnth' order by year(per_month_1st_date) desc limit 1 offset 0");
                                    
                                                  
                                    
                                                                  
                                    
                                    
                                    
                                    $ftch_dta = mysqli_fetch_object($dt_qry);
                                    
                                    if(isset($ftch_dta)){
                                    
                                    $ob = $ftch_dta->monthly_ob;					
                                    
                                    } else {
                                    
                                    $ob = 0;
                                    
                                    }
                                    
                                    
                                    
                                    //to fetch opening balance of start date previous month  					
                                    
                                    			
                                    
                                    
                                    
                                    //get ob of previous month when going to next session.....end--------*---------
                                    
                                    
                                    
                                    //fetch closing balance of year end date month
                                    
                                    $gt_yr = date("Y")-1;
                                    
                                    $chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$emp_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$prv_mnth' AND YEAR(a.`leave_date`)= '$gt_yr' order by `leave_date` desc");						
                                    
                                    $chk_res1t = mysqli_fetch_assoc($chk_qry1t);
                                    
                                    
                                    
                                    $chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.cancel_status='0' AND MONTH(a.`dated`) = '$prv_mnth' AND YEAR(a.`dated`)='$gt_yr' order by `dated` desc");						
                                    
                                    $chk_res2t = mysqli_fetch_assoc($chk_qry2t);
                                    
                                    
                                    
                                    $ftch1t= $chk_res1t['odlv'];
                                    
                                    $ftch2t= $chk_res2t['fh'];
                                    
                                    $ftch3t= $chk_res2t['sh'];
                                    
                                    $ftch4t= $chk_res2t['flh'];
                                    
                                    
                                    
                                    if(isset($ftch1t)){
                                    
                                    	$ftodt = $ftch1t;
                                    
                                    }else{
                                    
                                    	$ftodt = 0;
                                    
                                    }
                                    
                                    if(isset($ftch2t)){
                                    
                                    	$fthlt = $ftch2t * 0.5;
                                    
                                    }else{
                                    
                                    	$fthlt = 0;
                                    
                                    }
                                    
                                    if(isset($ftch3t)){
                                    
                                    	$ftslt = $ftch3t * 0.5;
                                    
                                    }else{
                                    
                                    	$ftslt = 0;
                                    
                                    }
                                    
                                    if(isset($ftch4t)){
                                    
                                    	$ftfldt = $ftch4t;
                                    
                                    }else{
                                    
                                    	$ftfldt = 0;
                                    
                                    }
                                    
                                    
                                    
                                    $allt = $fthlt+$ftslt+$ftfldt;
                                    
                                    
                                    
                                    $opening_blnc = ($ftodt+$ob)-($allt); 
                                    
                                    if($opening_blnc<=0){
                                    
                                    $opening_blnc = 0;
                                    
                                    }
                                    
                                    
                                    
                                    echo $opening_blnc;
                                    
                                    }
                                    
                                    }
                                    
                                    
                                    
                                    
                                    
                                    else {
                                    
                                    $opening_blnc = 0;
                                    
                                    }
                                    
                                    
                                    
                                    ?>
                                 </b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>MONTHS AS ON DATE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php
                                    if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                                    
                                    $date1 = date('d-m-Y');
                                    
                                    	
                                    
                                    	$date2 = $a;
                                    
                                    	
                                    
                                    	$ts1 = $date1;
                                    
                                    	$ts2 = $date2;
                                    
                                    
                                    
                                    	$year1 = date('Y', strtotime($ts1));
                                    
                                    	$year2 = date('Y', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    	 
                                    
                                    	$month1 = date('m', strtotime($ts1));
                                    
                                    	$month2 = date('m', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    
                                    
                                    	$diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                                    
                                    	echo $diff;	
                                    
                                    }
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00'){
                                    
                                    	$date1 = date('d-m-Y');
                                    
                                    	
                                    
                                    	$date2 = $a;
                                    
                                    	
                                    
                                    	$ts1 = $date1;
                                    
                                    	$ts2 = $date2;
                                    
                                    
                                    
                                    	$year1 = date('Y', strtotime($ts1));
                                    
                                    	$year2 = date('Y', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    	 
                                    
                                    	$month1 = date('m', strtotime($ts1));
                                    
                                    	$month2 = date('m', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    
                                    
                                    	$diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                                    
                                    	echo $diff;
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($current_dt) < strtotime($a))){
                                    
                                    echo "Yet to reach to Leave start date";
                                    
                                    }
                                    
                                    
                                    
                                    else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))) { //If start date is greater than previous end date that is = next year
                                    
                                    	$date1 = date("d-m-Y");
                                    
                                    	$date2 = $strt_dt1;
                                    
                                        $ts1 = $date1;
                                    
                                    	$ts2 = $date2;
                                    
                                    
                                    
                                    	$year1 = date('Y', strtotime($ts1));
                                    
                                    	$year2 = date('Y', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    	 
                                    
                                    	$month1 = date('m', strtotime($ts1));
                                    
                                    	$month2 = date('m', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    
                                    
                                    	$diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                                    
                                    	echo $diff;	
                                    
                                    }
                                    
                                    else if(strtotime($a) < strtotime($strt_dt1) || $entry_dt != '0000-00-00'){
                                    
                                    	$date1 = date("d-m-Y");
                                    
                                    	$date2 = $entry_dt;
                                    
                                    	
                                    
                                    	$ts1 = $date1;
                                    
                                    	$ts2 = $date2;
                                    
                                    
                                    
                                    	$year1 = date('Y', strtotime($ts1));
                                    
                                    	$year2 = date('Y', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    	 
                                    
                                    	$month1 = date('m', strtotime($ts1));
                                    
                                    	$month2 = date('m', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    
                                    
                                    	$diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                                    
                                    	echo $diff;
                                    
                                    }
                                    
                                    ?>
                                 </i></b>
                              </td>
                           </tr>
                           <tr>
                              <td style="width:20%;">
                                 <h6><b>LEAVE FOR MONTHS(IN DAYS)</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php
                                    if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))) {
                                    
                                    	$lv_as_on_month = $diff*($res1->per_month);
                                    
                                                echo $lv_as_on_month;
                                    
                                    }
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)))
                                    
                                    	
                                    
                                    {
                                    
                                    $lv_as_on_month = $diff*($res1->per_month);
                                    
                                                echo $lv_as_on_month;	
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($current_dt) < strtotime($a))){
                                    
                                    	echo "Yet to reach to Leave start date";
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))) {
                                    
                                    	
                                    
                                    $lv_as_on_month = $diff*($res1->per_month);
                                    
                                                echo $lv_as_on_month;
                                    
                                    //echo "gfgf";
                                    
                                    }
                                    
                                    
                                    
                                    else if(strtotime($a) < strtotime($strt_dt1)){
                                    
                                    	
                                    
                                    $lv_as_on_month = $diff*($res1->per_month);
                                    
                                                echo $lv_as_on_month;
                                    
                                    }
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>TOTAL LEAVE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;"><b><i>
                                 <?php 
                                    if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                                    
                                    	$total_lv = $lv_as_on_month+$opening_blnc;
                                    
                                    echo $total_lv;
                                    
                                    }
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00') {
                                    
                                    	
                                    
                                    $total_lv = $lv_as_on_month+$opening_blnc1;
                                    
                                    echo $total_lv;
                                    
                                    
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($current_dt) < strtotime($a))){
                                    
                                    	echo "Yet to reach to Leave start date";
                                    
                                    }
                                    
                                    
                                    
                                    else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))){
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    $total_lv1 = ($lv_as_on_month)+($opening_blnc);//adding ob in purpose of showing in basic information (total leave)
                                    
                                    echo $total_lv1;
                                    
                                    
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($a) < strtotime($strt_dt1)) || $entry_dt != '0000-00-00') {
                                    
                                    
                                    
                                    $total_lv = $lv_as_on_month+$opening_blnc;
                                    
                                    echo $total_lv;	
                                    
                                    }
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <h6><b>--</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <h6><b>
                                    --
                                    </b>
                                 </h6>
                              </td>
                           </tr>
                        </table>
                     </div>
                  </fieldset>
                  <?php } ?>
                  <!--Showing current year data while no year is selected...end-->
                  <!-- Showing Data According to Selected Year Start--dt 09/02/2022> -->
                     <?php if(isset($_GET['yrnw'])){  ?>
                     
                  <!--Showing data of selected year..--FILTER TO SHOW PREVIOUS YEAR DATA..start-->
                  <u><i style="padding-left:60%;color:red;"><b>**Close the window to go back to the previous page</b></i></u>
                  <button type="button" onclick="javascript:window.close()" style="float:right; background-color:red;color:white;">Close <b>&#x2715;</b></button>

                  <fieldset style="width:100%;">
                     <legend>
                        <h5><b>BASIC INFORMATION: </b></h5>
                     </legend>
                     <?php
                        $yrvw = $_GET['yrnw'];
                        
                        $data = explode('-',$yrvw,2);

                        $year1 = $data[0];
                        
                        $month1 = '04';
                        
                        $day1 = '01';
                        

                        $year2 = $data[1];
                        
                        $month2 = '03';
                        
                        $day2 = '31';
                        
                        
                        
                        $strt_dt_fltr = $year1 . "-" . str_pad($month1, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day1, 2, "0", STR_PAD_LEFT);
                        
                        $end_dt_fltr  = $year2 . "-" . str_pad($month2, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day2, 2, "0", STR_PAD_LEFT);
                        
                        

                           $id=$_GET['id'];
                        
                        $result = mysqli_query($con,"SELECT w.lv_blnc, w.entrydt, w.lv_start_dt, w.date_of_joining, w.id FROM `hr_employee_service_register` w WHERE w.id = '$id'");
                        
                        $ftch = mysqli_fetch_object($result);
                        
                        
                        
                        $lv_blnc = $ftch->lv_blnc;
 
                        $entry_dt = $ftch->entrydt;
                        
                        $lv_strt_dt = $ftch->lv_start_dt;
                        
                        
                        
                        $dt_of_joining = $ftch->date_of_joining;
                        
                        
                        
                        $emp_reg_id = $ftch->id;
                        
                        
                        
                        ?>
                     <div class="table-responsive">
                        <table class="table table-bordered" style="border: 3px double black;margin-top: 40px;">
                           <tr>
                              <td style="width:20%;">
                                 <h6><b>LEAVE PER MONTH</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><?php $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE strated_from='$strt_dt_fltr' AND x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                                    //echo "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE strated_from<'$strt_dt_fltr' AND x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1";
                                    
                                    $res1 = mysqli_fetch_object($a1);?><i><?php
                                    if(isset($res1->per_month)){
                                    
                                    echo $res1->per_month;
                                    
                                    } else {
                                    
                                    echo "No data exists!";
                                    
                                    }
                                    
                                    ?></i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>YEAR START</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php 
                                    if(isset($res1->strated_from)){
                                    
                                    $strt_dt = strtotime($res1->strated_from);	
                                    
                                    $strt_dt1 = date("d-m-Y", $strt_dt);
                                    
                                    echo $strt_dt1;
                                    
                                    }else {
                                    
                                    $strt_dt1='00-00-0000';	
                                    
                                    echo "No data exists!";	
                                    
                                    }
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>YEAR END</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php
                                    if(isset($res1->strated_from)){
                                    
                                    $dt = $res1->strated_from;	
                                    
                                    $gt_year = date('Y', strtotime($dt))."<br>";
                                    
                                    
                                    
                                    if((($gt_year+1)%4)==0){//leap year
                                    
                                    
                                    
                                    $effectiveDate = strtotime("+365 days", strtotime($dt));//leap year
                                    
                                    } 
                                    
                                    else if((($gt_year+1)%4) != 0) { //not a leap year
                                    
                                    
                                    
                                    $effectiveDate = strtotime("+364 days", strtotime($dt));//not a leap year	
                                    
                                    }
                                    
                                    
                                    
                                       $date_format = date("d-m-Y", $effectiveDate);
                                    
                                    echo $date_format;
                                    
                                    } else {
                                    
                                    	$date_format = '00-00-0000';
                                    
                                    	echo "No data exists!";
                                    
                                    }
                                    
                                    ?>
                                 </i></b>
                              </td>
                           </tr>
                           <?php
                              $id=$_GET['id'];
                              
                                       $result = mysqli_query($con,"SELECT w.date_of_joining, w.ref_id, w.emp_name FROM `hr_employee_service_register` w WHERE w.id = '$id'");
                              
                                       $doj = mysqli_fetch_object($result);
                              
                              
                              
                              $ref_id_chk = $doj->ref_id;
                              
                              if($ref_id_chk == 0){
                              
                                       $emp_id = $doj->emp_name; 
                              
                                       } else{
                              
                                         $ftchqry = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE mstr_ref_id='$ref_id_chk'");
                              
                                         $ftchres = mysqli_fetch_object($ftchqry);
                              
                                         $emp_id = $ftchres->id;
                              
                                       }
                              
                              ?>
                           <?php //echo $emp_id; ?>
                           <tr>
                              <td style="width:20%;">
                                 <h6><b>DATE OF JOINING</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i><?php
                                    $jd = strtotime($doj->date_of_joining); 
                                    
                                    $dt_of_join = date("d-m-Y", $jd);
                                    
                                    echo $dt_of_join;
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>LEAVE START DATE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php 
                                    $a = date ("d-m-Y", strtotime ($doj->date_of_joining ."+90 days"));
                                    
                                    echo $a; 
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>DATE(AS CURRENT DATE OF THIS YEAR)</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i><?php
                                    echo $end_dt_fltr;
                                    
                                    ?></i></b>
                              </td>
                           </tr>
                           <tr>
                              <td style="width:20%;">
                                 <h6><b>OPENING DATE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b>
                                 <?php
                                    $current_dt = $end_dt_fltr;
                                    
                                    $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `strated_from`<'$strt_dt_fltr' AND `type`='office' order by `strated_from` desc limit 1"); //to get the second highest `started_from` date...
                                    
                                    
                                    
                                    $resltdt = mysqli_fetch_object($ftchdt);
                                    
                                    
                                    
                                    if(isset($resltdt->strated_from)){
                                    
                                    
                                    
                                    $prv_strt_yr = $resltdt->strated_from;
                                    
                                    } 
                                    
                                    else {
                                    
                                    $prv_strt_yr = '0000-00-00';
                                    
                                    }
                                    
                                                   
                                    
                                    $gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";
                                    
                                    
                                    
                                    if (isset($resltdt->strated_from)){
                                    
                                    if((($gt_year1+1)%4)==0){
                                    
                                    $effectiveDate1 = strtotime("+365 days", strtotime($prv_strt_yr));//leap year
                                    
                                    } else if((($gt_year1+1)%4) != 0) {
                                    
                                    $effectiveDate1 = strtotime("+364 days", strtotime($prv_strt_yr));//not a leap year	
                                    
                                    }
                                    
                                    }else{
                                    
                                    $effectiveDate1=0;	
                                    
                                    }
                                    
                                    
                                    
                                    $date_format1 = date("d-m-Y", $effectiveDate1);
                                    
                                    
                                    
                                    if(isset($res1->strated_from)){
                                    
                                    $strt_yr_dt = $res1->strated_from;
                                    
                                    } else{
                                    
                                    $strt_yr_dt = '0000-00-00'; 	
                                    
                                    }
                                    
                                    
                                    
                                    $gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate1));
                                    
                                    $gt_mnth = date('m', strtotime($gt_prv_mnth));
                                    
                                    $gt_prv_yr11 = date('Y', strtotime($strt_yr_dt));
                                    
                                    $gt_prv_dt = mysqli_query($con,"SELECT `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date)='$gt_mnth' AND YEAR(per_month_1st_date)='$gt_prv_yr11' order by year(per_month_1st_date) desc");
                                    
                                    
                                    
                                    $cnt_res1 = mysqli_num_rows($gt_prv_dt);  
                                    
                                    
                                    
                                    if($cnt_res1<1 && $entry_dt != '0000-00-00'){
                                    
                                    
                                    
                                    $opening_dt = $entry_dt;
                                    
                                    echo $opening_dt;
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($a) >= strtotime($strt_dt1) && strtotime($a) <= strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a))){ //
                                    
                                    //if end year date
                                    
                                    $opening_dt = $a;
                                    
                                    echo $opening_dt;
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($current_dt) < strtotime($a))){
                                    
                                    $opening_dt = '0000-00-00';
                                    
                                    echo $opening_dt;
                                    
                                       }
                                    
                                    
                                    
                                    else if($cnt_res1>0 && strtotime($current_dt)>strtotime($effectiveDate1)){ //check if previous year data exist...for next session
                                    
                                    
                                    
                                    $dt_format = date('Y-m-d', strtotime($date_format));
                                    
                                    $ftch_dta = $dt;
                                    
                                    $opening_dt = date('Y-m-d', strtotime('-1 day', strtotime($ftch_dta)));
                                    
                                    echo $opening_dt;
                                    
                                    
                                    
                                    }
                                    
                                    else if((strtotime($a) >= strtotime($strt_dt1) && strtotime($a) <= strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= $a)){ //
                                    
                                    //if end year date
                                    
                                    $opening_dt = $a;
                                    
                                    echo $opening_dt;
                                    
                                    }
                                    
                                    else {
                                    
                                    $opening_dt='0000-00-00';
                                    
                                    echo $opening_dt;
                                    
                                    }
                                    
                                    
                                    
                                    
                                    
                                    ?>
                                 </b>
                              </td>
                              <td
                                 style="width:20%;">
                                 <h6><b>OPENING BALANCE(IN DAYS)</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b>
                                 <?php
                                    $current_dt = $end_dt_fltr;
                                    
                                    $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' AND `strated_from`<'$strt_dt_fltr' order by `strated_from` desc LIMIT 1");						
                                    
                                    $resltdt = mysqli_fetch_object($ftchdt);
                                    
                                    
                                    
                                    if (isset($resltdt->strated_from)){
                                    
                                    	
                                    
                                    	$prv_strt_yr = $resltdt->strated_from;
                                    
                                    }else{
                                    
                                    	$prv_strt_yr = '0000-00-00';
                                    
                                    }
                                    
                                    
                                    
                                    $gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";
                                    
                                    
                                    
                                    if (isset($resltdt->strated_from)){
                                    
                                    if((($gt_year1+1)%4)==0){
                                    
                                    	
                                    
                                    $effectiveDate1 = strtotime("+365 days", strtotime($prv_strt_yr));//leap year
                                    
                                    } else if((($gt_year1+1)%4)!=0) {
                                    
                                    $effectiveDate1 = strtotime("+364 days", strtotime($prv_strt_yr));//not a leap year
                                    
                                                      						
                                    
                                    }
                                    
                                    }else{
                                    
                                    $effectiveDate1 = 0;	
                                    
                                    }
                                    
                                    
                                    
                                    if($effectiveDate1 != '0'){
                                    
                                    $effectiveDate3 = date('Y-m-d', ($effectiveDate1));
                                    
                                    } else{
                                    
                                    	$effectiveDate3 = '0000-00-00';
                                    
                                    }
                                    
                                    
                                    
                                    $gtmnth = date('m', strtotime($effectiveDate3));
                                    
                                    
                                    
                                    $current_dt = $end_dt_fltr;
                                    
                                    $ftch_qry11 = mysqli_query($con,"SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND (`per_month_1st_date` BETWEEN '$strt_dt_fltr' AND '$end_dt_fltr') ORDER BY `per_month_1st_date` desc LIMIT 1"); //match with id $empid
                                    
                                     
                                    
                                    $cnt_res = mysqli_num_rows($ftch_qry11);
                                    
                                    if(($cnt_res1=='0') && $entry_dt != '0000-00-00'){ //if leave start date is less than year then opening balance will be entered balance//echo $strt_dt_fltr."<br>";
                                    
                                    
                                    
                                    $opening_blnc = $lv_blnc;
                                    
                                    echo $opening_blnc;
                                    
                                    }
                                    
                                    
                                    
                                    else if(strtotime($current_dt) < strtotime($a)){
                                    
                                    $opening_blnc=0;
                                    
                                    $opening_blnc1=0;
                                    
                                    echo $opening_blnc1;
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                                    
                                    $query_date = ($dt_of_join);
                                    
                                    $get_dt = date('01-m-Y', strtotime($query_date));
                                    
                                    $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                                    
                                    
                                    
                                    if($days_between >=0 && $days_between <6){
                                    
                                    $deduct_lv = 0;
                                    
                                    }
                                    
                                    else if($days_between >=6 && $days_between < 16){
                                    
                                    $deduct_lv = 0.5;
                                    
                                    }
                                    
                                    else if($days_between >= 16 && $days_between <26){
                                    
                                    $deduct_lv = 1;
                                    
                                    }
                                    
                                    else {
                                    
                                    $deduct_lv = 1.5;
                                    
                                    }
                                    
                                    $date1 = $a;
                                    
                                    $date2 = $dt_of_join;
                                    
                                    
                                    
                                    $ts1 = $date1;
                                    
                                    $ts2 = $date2;
                                    
                                    
                                    
                                    $year1 = date('Y', strtotime($ts1));
                                    
                                    $year2 = date('Y', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    $month1 = date('m', strtotime($ts1));
                                    
                                    $month2 = date('m', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                                    
                                    
                                    
                                    $opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;
                                    
                                    
                                    
                                    
                                    
                                    $prv_yr_end_dt = $effectiveDate1;
                                    
                                    $effective_yr = date('d-m-Y',$effectiveDate1);
                                    
                                    $joining_dt = $doj->date_of_joining;
                                    
                                    
                                    
                                    echo $opening_blnc1;
                                    
                                    //To calculate ob to show for calculating in detailsheet...
                                    
                                      $query_date = ($joining_dt);
                                    
                                    $get_dt = date('01-m-Y', strtotime($query_date));
                                    
                                    $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                                    
                                    
                                    
                                    
                                    
                                    if($days_between >=0 && $days_between <6){
                                    
                                    $deduct_lv = 0;
                                    
                                    }
                                    
                                    else if($days_between >=6 && $days_between < 16){
                                    
                                    $deduct_lv = 0.5;
                                    
                                    }
                                    
                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                    $deduct_lv = 1;
                                    
                                    }
                                    
                                    else {
                                    
                                    $deduct_lv = 1.5;
                                    
                                    }
                                    
                                    $date1 = $effective_yr;
                                    
                                    $date2 = $joining_dt;
                                    
                                    
                                    
                                    $ts1 = $date1;
                                    
                                    $ts2 = $date2;
                                    
                                    
                                    
                                    $year1 = date('Y', strtotime($ts1));
                                    
                                    $year2 = date('Y', strtotime($ts2));
                                    
                                    
                                    
                                    $month1 = date('m', strtotime($ts1));
                                    
                                    $month2 = date('m', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                                    
                                    
                                    
                                    $opening_blnc = ($diff*($res1->per_month))-$deduct_lv;
                                    
                                    //To calculate ob to show for calculating in detailsheet...
                                    
                                    	
                                    
                                    }
                                    
                                    
                                    
                                      else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt)) >= strtotime($a)){
                                    
                                    
                                    
                                    $query_date = ($dt_of_join);
                                    
                                    $get_dt = date('01-m-Y', strtotime($query_date));
                                    
                                    
                                    
                                    
                                    
                                    $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                                    
                                    
                                    
                                    
                                    
                                    if($days_between >=0 && $days_between <6){
                                    
                                    $deduct_lv = 0;
                                    
                                    }
                                    
                                    else if($days_between >=6 && $days_between < 16){
                                    
                                    $deduct_lv = 0.5;
                                    
                                    }
                                    
                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                    $deduct_lv = 1;
                                    
                                    }
                                    
                                    else {
                                    
                                    $deduct_lv = 1.5;
                                    
                                    }
                                    
                                    $date1 = $a;
                                    
                                    $date2 = $dt_of_join;
                                    
                                    
                                    
                                    $ts1 = $date1;
                                    
                                    $ts2 = $date2;
                                    
                                    
                                    
                                    $year1 = date('Y', strtotime($ts1));
                                    
                                    $year2 = date('Y', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    $month1 = date('m', strtotime($ts1));
                                    
                                    $month2 = date('m', strtotime($ts2));
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                                    
                                    
                                    
                                    $opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;
                                    
                                    
                                    
                                    $opening_blnc = 0;
                                    
                                    echo $opening_blnc1;
                                    
                                    }
                                    
                                    
                                    
                                    //ob for conjuctive sessions........start
                                    
                                    
                                    
                                    
                                    
                                    //ob for conjuctive session.........end
                                    
                                    
                                    
                                    else if((strtotime($current_dt) < strtotime($a))){
                                    
                                    $opening_blnc=0;
                                    
                                    echo $opening_blnc;
                                    
                                    
                                    
                                    }
                                    
                                    
                                    
                                    //to carry forward current prv yr balance to next year....
                                    
                                    else if(isset($resltdt->strated_from)){
                                    
                                    if((strtotime($current_dt) > strtotime($effectiveDate1)) && ($cnt_res>0)){ //chk for next session,if current date is greater than end year date...and data row exists......
                                    
                                          
                                    
                                    $gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate));
                                    
                                    $prv_mnth = date('m', strtotime($gt_prv_mnth));
                                    
                                    $ftch_ob = mysqli_fetch_object($ftch_qry11);
                                    
                                    
                                    
                                    
                                    
                                    $get_yr1=date('Y',strtotime($strt_dt_fltr));
                                    
                                    //to fetch opening balance of start date previous month
                                    
                                    //echo   "SELECT `monthly_ob` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date) = '$gtmnth' AND YEAR(per_month_1st_date)= '$get_yr1' ORDER BY year(per_month_1st_date) desc";
                                    
                                    $dt_qry = mysqli_query($con, "SELECT `monthly_ob` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date) = '$gtmnth' AND YEAR(per_month_1st_date)= '$get_yr1' ORDER BY year(per_month_1st_date) desc");
                                    
                                                                   
                                    
                                    
                                    
                                    $ftch_dta = mysqli_fetch_object($dt_qry);
                                    
                                    if(isset($ftch_dta)){
                                    
                                    $ob = $ftch_dta->monthly_ob;
                                    
                                    
                                    
                                    } else {
                                    
                                    $ob = 0;
                                    
                                    }
                                    
                                    
                                    
                                    //to fetch opening balance of start date previous month  
                                    
                                    
                                    
                                    
                                    
                                    //get ob of previous month when going to next session.....end--------*---------
                                    
                                    $get_yr=date('Y',strtotime($strt_dt_fltr));
                                    
                                    
                                    
                                    //fetch closing balance of year end date month
                                    
                                    $chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$emp_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$prv_mnth' AND YEAR(a.`leave_date`)= '$get_yr' order by `leave_date` desc");
                                    
                                    
                                    
                                    $chk_res1t = mysqli_fetch_assoc($chk_qry1t);
                                    
                                    
                                    
                                    $chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.cancel_status='0' AND MONTH(a.`dated`) = '$prv_mnth' AND YEAR(a.`dated`)= '$get_yr' order by `dated` desc");
                                    
                                    
                                    
                                    $chk_res2t = mysqli_fetch_assoc($chk_qry2t);
                                    
                                    
                                    
                                    $ftch1t= $chk_res1t['odlv'];
                                    
                                    $ftch2t= $chk_res2t['fh'];
                                    
                                    $ftch3t= $chk_res2t['sh'];
                                    
                                    $ftch4t= $chk_res2t['flh'];
                                    
                                    
                                    
                                    if(isset($ftch1t)){
                                    
                                    	$ftodt = $ftch1t;
                                    
                                    }else{
                                    
                                    	$ftodt = 0;
                                    
                                    }
                                    
                                    if(isset($ftch2t)){
                                    
                                    	$fthlt = $ftch2t * 0.5;
                                    
                                    }else{
                                    
                                    	$fthlt = 0;
                                    
                                    }
                                    
                                    if(isset($ftch3t)){
                                    
                                    	$ftslt = $ftch3t * 0.5;
                                    
                                    }else{
                                    
                                    	$ftslt = 0;
                                    
                                    }
                                    
                                    if(isset($ftch4t)){
                                    
                                    	$ftfldt = $ftch4t;
                                    
                                    }else{
                                    
                                    	$ftfldt = 0;
                                    
                                    }
                                    
                                    
                                    
                                    $allt = $fthlt+$ftslt+$ftfldt;
                                    
                                    
                                    
                                    $opening_blnc = ($ftodt+$ob)-($allt); 
                                    
                                    if($opening_blnc<=0){
                                    
                                    $opening_blnc = 0;
                                    
                                    }
                                    
                                    
                                    
                                    echo $opening_blnc;
                                    
                                    }
                                    
                                    }
                                    
                                    else if(($cnt_res1>0) && ($entry_dt != '0000-00-00')){ //if leave start date is less than year then opening balance will be available
                                    
                                    
                                    
                                    echo $opening_blnc = $lv_blnc;
                                    
                                    
                                    
                                      }
                                    
                                    
                                    
                                    else {
                                    
                                    $opening_blnc = 0;
                                    
                                    }
                                    
                                    
                                    
                                    ?>
                                 </b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>MONTHS AS ON DATE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php
                                    if((strtotime($current_dt) < strtotime($a))){
                                    
                                    echo "Yet to reach to Leave start date";
                                    
                                    
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                                    
                                    	$date1 = $end_dt_fltr;
                                    
                                    	
                                    
                                    		$date2 = $a;
                                    
                                    		
                                    
                                    		$ts1 = $date1;
                                    
                                    		$ts2 = $date2;
                                    
                                    
                                    
                                    		$year1 = date('Y', strtotime($ts1));
                                    
                                    		$year2 = date('Y', strtotime($ts2));
                                    
                                    		
                                    
                                    		
                                    
                                    		 
                                    
                                    		$month1 = date('m', strtotime($ts1));
                                    
                                    		$month2 = date('m', strtotime($ts2));
                                    
                                    		
                                    
                                    		
                                    
                                    
                                    
                                    		$diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                                    
                                    		echo $diff;	
                                    
                                    		
                                    
                                    	}
                                    
                                    
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00'){
                                    
                                    	$date1 = $end_dt_fltr;
                                    
                                    	
                                    
                                    	$date2 = $a;
                                    
                                    	
                                    
                                    	$ts1 = $date1;
                                    
                                    	$ts2 = $date2;
                                    
                                    
                                    
                                    	$year1 = date('Y', strtotime($ts1));
                                    
                                    	$year2 = date('Y', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    	 
                                    
                                    	$month1 = date('m', strtotime($ts1));
                                    
                                    	$month2 = date('m', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    
                                    
                                    	$diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                                    
                                    	echo $diff;
                                    
                                    	
                                    
                                    }
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (($resltdt->strated_from)!='')) { //If start date is greater than previous end date that is = next year
                                    
                                    	$date1 = $end_dt_fltr;
                                    
                                    	$date2 = $strt_dt1;
                                    
                                        $ts1 = $date1;
                                    
                                    	$ts2 = $date2;
                                    
                                    	
                                    
                                    	$year1 = date('Y', strtotime($ts1));
                                    
                                    	$year2 = date('Y', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    	 
                                    
                                    	$month1 = date('m', strtotime($ts1));
                                    
                                    	$month2 = date('m', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    
                                    
                                    	$diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                                    
                                    	echo $diff;	
                                    
                                    	
                                    
                                    }
                                    
                                    else if(strtotime($a) < strtotime($strt_dt1) || $entry_dt != '0000-00-00'){
                                    
                                    	$date1 = $end_dt_fltr;
                                    
                                    	$date2 = $entry_dt;
                                    
                                    	
                                    
                                    	$ts1 = $date1;
                                    
                                    	$ts2 = $date2;
                                    
                                    
                                    
                                    	$year1 = date('Y', strtotime($ts1));
                                    
                                    	$year2 = date('Y', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    	 
                                    
                                    	$month1 = date('m', strtotime($ts1));
                                    
                                    	$month2 = date('m', strtotime($ts2));
                                    
                                    	
                                    
                                    	
                                    
                                    
                                    
                                    	$diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                                    
                                    	echo $diff;
                                    
                                    	
                                    
                                    }
                                    
                                    ?>
                                 </i></b>
                              </td>
                           </tr>
                           <tr>
                              <td style="width:20%;">
                                 <h6><b>LEAVE FOR MONTHS(IN DAYS)</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <b><i>
                                 <?php
                                    if((strtotime($current_dt) < strtotime($a))){
                                    
                                    	echo "Yet to reach to Leave start date";
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))) {
                                    
                                    		$lv_as_on_month = $diff*($res1->per_month);
                                    
                                    	echo $lv_as_on_month;
                                    
                                    	}
                                    
                                    
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)))
                                    
                                    {
                                    
                                    $lv_as_on_month = $diff*($res1->per_month);
                                    
                                                echo $lv_as_on_month;	
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))) {
                                    
                                    	
                                    
                                    $lv_as_on_month = $diff*($res1->per_month);
                                    
                                                echo $lv_as_on_month;
                                    
                                    }
                                    
                                    
                                    
                                    else if(strtotime($a) < strtotime($strt_dt1)){
                                    
                                    	
                                    
                                    $lv_as_on_month = $diff*($res1->per_month);
                                    
                                                echo $lv_as_on_month;
                                    
                                    }
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="width:20%;">
                                 <h6><b>TOTAL LEAVE</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;"><b><i>
                                 <?php 
                                    if((strtotime($current_dt) < strtotime($a))){
                                    
                                    echo "Yet to reach to Leave start date";
                                    
                                    }
                                    
                                    
                                    
                                    
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                                    
                                    	//echo $resltdt->strated_from;
                                    
                                    	$total_lv = $lv_as_on_month+$opening_blnc;
                                    
                                    	echo $total_lv;
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00') {
                                    
                                    
                                    
                                    $total_lv = $lv_as_on_month+$opening_blnc1;
                                    
                                    echo $total_lv;
                                    
                                    
                                    
                                    }
                                    
                                    
                                    
                                    
                                    
                                    else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))){
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    $total_lv1 = ($lv_as_on_month)+($opening_blnc);//adding ob in purpose of showing in basic information (total leave)
                                    
                                    echo $total_lv1;
                                    
                                    }
                                    
                                    
                                    
                                    else if((strtotime($a) < strtotime($strt_dt1)) || $entry_dt != '0000-00-00') {
                                    
                                    
                                    
                                    $total_lv = $lv_as_on_month+$opening_blnc;
                                    
                                    echo $total_lv;	
                                    
                                    }
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <h6><b>--</b></h6>
                              </td>
                              <td style="text-align:center;font-size:15px;">
                                 <h6><b>
                                    --
                                    </b>
                                 </h6>
                              </td>
                           </tr>
                        </table>
                    </div>
                  </fieldset>
                  <?php } ?>

                  <!--Showing Data According to Selected Year End-->
                  <?php if(!isset($_GET['yrnw'])){ ?>
                  <fieldset style="margin-top: 25px;">
                     <legend>
                        <h4><b>MONTHLY LEAVE CALCULATION: </b></h4>
                        <div style="float:left;font-size=20px;">As on Date: <?php
                           if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                           
                           				$strtdt = $resltdt->strated_from;
                           
                           				$gtstrtyr = date('Y', strtotime($strtdt));
                           

                           				if((($gtstrtyr+1)%4) == 0){
                           
                           				$resdt = strtotime("+365 days", strtotime($strtdt));//leap year
                           
                           				} else if((($gtstrtyr+1)%4) != 0) {
                           
                           				$resdt = strtotime("+364 days", strtotime($strtdt));//not a leap year	
                           
                           				}
                           
                           				else{
                           
                           				$resdt=0;	
                           
                           				}
                           
                           			  $opening_fr_as_on_dt =date("d-m-Y",($resdt));
                           
                           			  
                           
                           			  echo $opening_fr_as_on_dt;
                           
                           
                           
                           } else {
                           
                           echo $opening_dt;
                           
                           }
                           
                           ?></div>
                        <div style="float:right;font-size=20px;">Opening Balance: 
                           <?php 
                              echo $opening_blnc;
                              
                              ?>
                        </div>
                     </legend>
                     <?php
                        $avl_blnc=$opening_blnc;//smita
                        
                        $avl_blnc1=$opening_blnc;//smita
                        
                        
                        
                        $strt_yr_dt = date('Y-m-d',strtotime($strt_dt1));
                        
                        $end_yr_dt = date('Y-m-d',strtotime($date_format));
                        
                        
                        
                        $find_dates_query = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$id' AND `per_month_1st_date` >= '$strt_yr_dt' AND `per_month_1st_date`<= '$end_yr_dt' order by `per_month_1st_date` asc");
                        
                        
                        	$p = 0;
                        
                        	while($row1 = mysqli_fetch_object($find_dates_query)){

                        ?>
                     <table class="table table-bordered">
                        <tr style="background-color:#a99595bd;">
                           <td style="float:left;">DATE</td>
                           <td style="float:left;"><?php echo $row1->per_month_1st_date . "<br>";
                              $dt = $row1->per_month_1st_date;
                              
                              ?>
                           </td>
                           <td colspan="2"></td>
                           <!--<td style="width:13%;">TOTAL LEAVE TAKEN</td>
                              <td style="width:6%;">
                              
                              <?php
                                 $avl_blnc1+=$row1->leave_per_month;
                                 
                                 $mnth = date('m', strtotime($dt));
                                 
                                 $yr = date('Y', strtotime($dt));
                                 
                                 //CHECK TOTAL LEAVE TAKEN IN MONTH,AND CLOSING AND OPENING BALANCE PER MONTH//
                                 
                                 	$chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$mnth' AND YEAR(a.`leave_date`) = '$yr'");
                                 
                                 
                                 
                                 	$chk_res1t = mysqli_fetch_assoc($chk_qry1t);
                                 
                                 	
                                 
                                 	$chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.cancel_status='0' AND MONTH(a.`dated`) = '$mnth' AND YEAR(a.`dated`) = '$yr'");
                                 
                                 	
                                 
                                 	$chk_res2t = mysqli_fetch_assoc($chk_qry2t);
                                 
                                 	
                                 
                                 	$ftch1t= $chk_res1t['odlv'];
                                 
                                 	$ftch2t= $chk_res2t['fh'];
                                 
                                 	$ftch3t= $chk_res2t['sh'];
                                 
                                 	$ftch4t= $chk_res2t['flh'];
                                 
                                 	
                                 
                                 	if(isset($ftch1t)){
                                 
                                 		$ftodt = $ftch1t;
                                 
                                 	}else{
                                 
                                 		$ftodt = 0;
                                 
                                 	}
                                 
                                 	if(isset($ftch2t)){
                                 
                                 		$fthlt = $ftch2t * 0.5;
                                 
                                 	}else{
                                 
                                 		$fthlt = 0;
                                 
                                 	}
                                 
                                 	if(isset($ftch3t)){
                                 
                                 		$ftslt = $ftch3t * 0.5;
                                 
                                 	}else{
                                 
                                 		$ftslt = 0;
                                 
                                 	}
                                 
                                 	if(isset($ftch4t)){
                                 
                                 		$ftfldt = $ftch4t;
                                 
                                 	}else{
                                 
                                 		$ftfldt = 0;
                                 
                                 	}
                                 
                                 
                                 
                                 	$allt = $fthlt+$ftslt+$ftfldt;
                                 
                                 echo $allt."<br>";
                                 
                                 $avl_blnc1 = ($avl_blnc1-$allt)+$ftodt;
                                 
                                          if($avl_blnc1<=0){
                                 
                                 	$avl_blnc1 = 0;
                                 
                                 }
                                 
                                          echo $avl_blnc1;
                                 
                                          if($avl_blnc<=0){
                                 
                                 	$avl_blnc = 0;
                                 
                                 }			
                                 
                                 ?>
                              
                              </td>-->
                           <td style="float:right;">REGULAR LEAVE</td>
                           <td style="text-align:right;width:9%;"><?php echo $row1->leave_per_month; 
                              $avl_blnc+=$row1->leave_per_month;//smita
                              
                              
                              
                                
                              
                              ?>
                           </td>
                        </tr>
                        <tr>
                           <table class="table table-bordered table-responsive">
                              <thead>
                                 <tr style="background-color:#a99595bd;">
                                    <td>LEAVE DATE</td>
                                    <td>ADDITIONAL OD LEAVE</td>
                                    <td>HALFDAY LEAVE</td>
                                    <td>FULLDAY LEAVE</td>
                                    <td>ADDITIONAL OFF</td>
                                    <!--<td>UNPAID LEAVE</td>-->
                                    <td>BALANCE</td>
                                 </tr>
                              </thead>
                              <?php
                                 $ftchao1 = mysqli_query($con,"SELECT x.`ao` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE x.`mstr_id`='$emp_id' AND x.`pyear`='$yr' AND x.`pmonth`='$mnth' AND y.`m_actn` = '1' AND x.`unique_id` = y.`hamd_req_id`");                 
                                 
                                     	$ftchaors1 = mysqli_fetch_object($ftchao1); 
                           
                                            $ao1 = $ftchaors1->ao;
                           
                                         if($ao1 > 0 ){
                           
                                         ?>
                              <tr>
                                 <td>
                                    <?php echo $dt;?>
                                 </td>
                                 <td>
                                    0
                                 </td>
                                 <td>
                                    0
                                 </td>
                                 <td>
                                    0
                                 </td>
                                 <td>
                                    <?php echo $ao1;?>
                                 </td>
                                 <td>
                                    <?php
                                       $avl_blnc = $avl_blnc + $ao1;
                                       
                                       			
                                       
                                       
                                       
                                       ?>
                                    <b style='color:red;font-size:15px;'><?php echo $avl_blnc;?></b>
                                 </td>
                                 <?php if($avl_blnc<0){ //smita
                                    $avl_blnc = 0;
                                    
                                    }?>
                              </tr>
                              <?php }
                                 $yr = date('Y', strtotime($dt));
                                 
                                 
                                 
                                 $mnth = date('m', strtotime($dt));
                                 
                                 $q1=mysqli_query($con, "SELECT a.`leave_date` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND YEAR(leave_date) = '$yr' AND a.`tl_apprv_cl`= 'TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(leave_date) = '$mnth'");
                                 
                                 //$q1=mysqli_query($con, "SELECT a.`leave_date` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND YEAR(leave_date) = '$yr' AND a.`tl_apprv_cl`= 'TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(leave_date) = '$mnth' UNION ALL SELECT a.`dated` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.unique_id=b.unique_id AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.created_by = '$emp_id' AND YEAR(dated) = '$yr' AND MONTH(dated) = '$mnth' ORDER BY leave_date asc");
                                 
                                     $count = mysqli_num_rows($q1);
                                 
                                  
                                 
                                 if($count > 0){ 
                                 
                                 	
                                 
                                    while($row = mysqli_fetch_object($q1)){
                                 
                                 
                                 
                                 ?>			 
                              <tr>
                                 <td>
                                    <?php 
                                       //fetch od leave dates...
                                       
                                       echo $row->leave_date;
                                       
                                       
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php
                                       $q4=mysqli_query($con, "SELECT a.`leave_type` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND a.leave_date='$row->leave_date' ORDER BY a.leave_date asc");
                                       
                                       
                                       
                                       $res = mysqli_fetch_assoc($q4);
                                       
                                       if (isset($res['leave_type'])){
                                       
                                           $lv = $res['leave_type'];
                                       
                                       	echo $lv;
                                       
                                       } else {
                                       
                                       	$lv = 0;
                                       
                                       	echo $lv;
                                       
                                       }
                                       
                                       
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php 
                                       /*$q5=mysqli_query($con, "SELECT a.`fullday`,a.`first_half`, a.`second_half` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row->leave_date'");
                                       
                                       
                                       
                                       $res2 = mysqli_fetch_assoc($q5);
                                       
                                       
                                       
                                       if($res2['fullday'] != ''){
                                       
                                       	$lv1 = 0;
                                       
                                       }else if($res2['first_half'] != ''){
                                       
                                       	$lv1 = 0.5;
                                       
                                       }else if($res2['second_half'] != ''){
                                       
                                       	$lv1 = 0.5;
                                       
                                       }else if($res2['second_half'] == ''){
                                       
                                       	$lv1 = 0;
                                       
                                       }else if($res2['first_half'] == ''){
                                       
                                       	$lv1 = 0;
                                       
                                       }else {
                                       
                                       	$lv1 = 0;
                                       
                                       }*/
                                       
                                       $lv1 = 0;
                                       
                                       echo $lv1;
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php 
                                       //fetch fullday
                                       
                                       /*$q6=mysqli_query($con, "SELECT a.`fullday` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row->leave_date'");
                                       
                                       
                                       
                                       
                                       
                                       	$res3 = mysqli_fetch_assoc($q6);
                                       
                                       	//echo $res3['fullday'];
                                       
                                       	if($res3['fullday'] != ''){
                                       
                                       		$lv2 = 1;
                                       
                                       		echo $lv2;
                                       
                                       	} 
                                       
                                       	else {
                                       
                                       		$lv2 = 0;
                                       
                                       		echo $lv2;
                                       
                                       	}*/
                                       
                                       	$lv2 = 0;
                                       
                                       		echo $lv2;
                                       
                                       
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php
                                       //Additional off--to be caculated from attendance
                                       
                                       $lv3 = 0;
                                       
                                       echo $lv3;
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php
                                       if($avl_blnc<0){ //smita
                                       
                                       	//$avl_blnc = 0;
                                       
                                       }
                                       
                                        if($avl_blnc<=0){$avl_blnc=0;}
                                       
                                                       $avl_blnc = $avl_blnc+$lv;
                                       
                                       echo "<b style='color:red;font-size:15px;'>".$avl_blnc."<b>";
                                       
                                       $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                       
                                       $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                       
                                       
                                       
                                       
                                       
                                       ?>
                                 </td>
                              </tr>
                              <?php }}
                              $q2=mysqli_query($con, "SELECT a.`created_on`, b.`id` FROM `hr_arrear_message` a, `hr_arrear_enrty` b WHERE a.`arrear_id`=b.`id` AND b.`emp_id` = '$emp_id' AND YEAR(a.`created_on`) = '$yr' AND a.`status`= '1' AND b.`status`='1' AND MONTH(a.`created_on`) = '$mnth' GROUP BY a.`arrear_id`");                                    
                                        $count2 = mysqli_num_rows($q2);                                    
                                    if($count2 > 0){
                                       while($row2 = mysqli_fetch_object($q2)){                                    
                                    ?>        
                                 <tr>
                                    <td>
                                       <?php
                                       echo date('Y-m-d', strtotime($row2->created_on));
                                          ?>
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       <?php
                                          $q5=mysqli_query($con, "SELECT `l_adjast` FROM `hr_arrear_enrty` WHERE `emp_id` = '$emp_id' AND `status`='1' AND `id`='$row2->id'");
                                          $res2 = mysqli_fetch_assoc($q5);                                          
                                          if (isset($res2['l_adjast'])){                                          
                                              $lv5 = $res2['l_adjast'];                                          
                                             echo '-'.$lv5;                                          
                                          } else {                                          
                                             $lv5 = 0;                                          
                                             echo $lv5;                                          
                                          }                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                           if($avl_blnc<=0){$avl_blnc=0;}                                          
                                           $avl_blnc = $avl_blnc-$lv5;
                                           echo $avl_blnc;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php } } 
                                 $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $mnth, $yr);
                                 
                                     $lastDateOfMonth = $yr . '-' . $mnth . '-' . $lastDayOfMonth;
                                 
                                     $acnvtd = date("Y-m-d", strtotime($a));
                                 
                                     $today = date("Y-m-d");
                                 
                                 
                                 
                                 $q8=mysqli_query($con, "SELECT a.`dated` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.unique_id=b.unique_id AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.created_by = '$emp_id' AND YEAR(dated) = '$yr' AND MONTH(dated) = '$mnth' ORDER BY dated asc");
                                 
                                  $count8 = mysqli_num_rows($q8);
                                 
                                 
                                 
                                 if($count8 > 0){ 
                                 
                                 $mid_month = false;
                                 
                                 while($row8 = mysqli_fetch_object($q8)){
                                 
                                 
                                 
                                 ?>			 
                              <tr>
                                 <td>
                                    <?php 
                                       echo $row8->dated;
                                       
                                       
                                       
                                       ?>
                                 </td>
                                 <td><?php
                                    $lv = 0;
                                    
                                    		echo $lv;
                                    
                                    		?>
                                 </td>
                                 <td>
                                    <?php 
                                       //echo "halfday";
                                       
                                       $q5=mysqli_query($con, "SELECT a.`fullday`,a.`first_half`, a.`second_half` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row8->dated'");
                                       
                                       
                                       
                                       $res2 = mysqli_fetch_assoc($q5);
                                       
                                       
                                       
                                       if($res2['fullday'] != ''){
                                       
                                       	$lv1 = 0;
                                       
                                       }else if($res2['first_half'] != ''){
                                       
                                       	$lv1 = 0.5;
                                       
                                       }else if($res2['second_half'] != ''){
                                       
                                       	$lv1 = 0.5;
                                       
                                       }else if($res2['second_half'] == ''){
                                       
                                       	$lv1 = 0;
                                       
                                       }else if($res2['first_half'] == ''){
                                       
                                       	$lv1 = 0;
                                       
                                       }else {
                                       
                                       	$lv1 = 0;
                                       
                                       }
                                       
                                       echo $lv1;
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php 
                                       //fetch fullday
                                       
                                       $q6=mysqli_query($con, "SELECT a.`fullday` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row8->dated'");
                                       
                                       
                                       
                                       
                                       
                                       	$res3 = mysqli_fetch_assoc($q6);
                                       
                                       	
                                       
                                       	if($res3['fullday'] != ''){
                                       
                                       		$lv2 = 1;
                                       
                                       		echo $lv2;
                                       
                                       	} 
                                       
                                       	else {
                                       
                                       		$lv2 = 0;
                                       
                                       		echo $lv2;
                                       
                                       	}
                                       
                                       
                                       
                                       ?>
                                 </td>
                                 <td>
                                    <?php
                                       //Additional off--to be caculated from attendance
                                       
                                       $lv3 = 0;
                                       
                                       echo $lv3;
                                       
                                       ?>
                                 </td>
                                 <?php
                                    //unpaid leave..........
                                    
                                    $time = date('i'); // Minutes
                                    
                                    $lv_strt = $row8->dated;
                                    
                                    $leave_dts = (strtotime($lv_strt));
                                    
                                    //echo $lv_strt."<br>";
                                    
                                    $acnvtd = date("Y-m-d", strtotime($a));
                                    
                                    $leave_start_dt = (strtotime($a));
                                    
                                    $gt_cmnth = strtotime($dt); //per month 1st date
                                    
                                    $gt_lvstmnth = strtotime($a);//leave start month
                                    
                                    $all = $lv1+$lv2+$lv3;
                                    
                                    if(strtotime($lv_strt)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && $mid_month == false) {
                                    
                                    
                                    
                                    $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
                                    
                                                if($days_between >=1 && $days_between <6){
                                    
                                                        $deduct_lv = 0;
                                    
                                                    }
                                    
                                                    else if($days_between >=6 && $days_between < 16){
                                    
                                                        $deduct_lv = 0.5;
                                    
                                                    }
                                    
                                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                                        $deduct_lv = 1;
                                    
                                                    }
                                    
                                                    else {
                                    
                                                        $deduct_lv = 1.5;
                                    
                                                    }
                                    
                                    
                                    
                                                    $leave_blncc1 = $res1->per_month - $deduct_lv;
                                    
                                                  
                                    
                                                    if($avl_blnc<=0){$avl_blnc=0;}
                                    
                                                    $avl_blnc = $avl_blnc+$leave_blncc1+(4.5)-$all;
                                    
                                    $mid_month = true;
                                    
                                    }
                                    
                                    //if(($leave_dts<$leave_start_dt)){
                                    
                                    else if(strtotime($lv_strt) < strtotime($acnvtd)){	
                                    
                                    $avl_blnc = ($avl_blnc);
                                    
                                    if($avl_blnc<0 && $avl_blnc!='-0.5'){
                                    
                                    		echo $all;
                                    
                                    		} else if($avl_blnc == '-0.5') {  
                                    
                                    		$lvall = '0.5';
                                    
                                    		echo $lvall;
                                    
                                    		} else if($avl_blnc == '1'){
                                    
                                    		$lval3 = '1';
                                    
                                    		echo $lval3;
                                    
                                    		}else if($avl_blnc == '0.5'){
                                    
                                    			$lval4 = '0.5';
                                    
                                    		echo $lval4;
                                    
                                    		}
                                    
                                    		else {
                                    
                                    		$val2 = $all;
                                    
                                    		//echo $val2;
                                    
                                    		}
                                    
                                    		if($avl_blnc<=0){$avl_blnc=0;}
                                    
                                    		$avl_blnc = $avl_blnc-$all;
                                    
                                    }//smita
                                    
                                    
                                    
                                 
                                    else if(strtotime($lv_strt) >= strtotime($acnvtd)){
                                    
                                    	$avl_blnc = ($avl_blnc-$all);
                                    
                                    	$val2 = 0;
                                    
                                    	//echo $val2;
                                    
                                    	//echo("hello smit");
                                    
                                    		
                                    
                                    } 
                                    

                                    ?>
                                 <!--<td></td>-->
                                 <td>
                                    <?php
                                       if($avl_blnc<0){ //smita
                                       
                                       	//$avl_blnc = 0;
                                       
                                       }
                                       
                                       
                                       
                                       echo "<b style='color:red;font-size:15px;'>".$avl_blnc."<b>";
                                       
                                       $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                       
                                       $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                       
                                       
                                       
                                       
                                       
                                       ?>
                                 </td>
                              </tr>
                              <?php }
                                 if(strtotime($lastDateOfMonth)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && strtotime($today) >= strtotime($acnvtd)  && $mid_month == false) {					
                                 
                                 $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
                                 
                                    if($days_between >=0 && $days_between <6){
                        
                                            $deduct_lv = 0;
                        
                                        }
                        
                                        else if($days_between >=6 && $days_between < 16){
                        
                                            $deduct_lv = 0.5;
                        
                                        }
                        
                                        else if($days_between >= 16 && $days_between <26 ){
                        
                                            $deduct_lv = 1;
                        
                                        }
                        
                                        else {
                        
                                            $deduct_lv = 1.5;
                        
                                        }
                        
                        
                        
                                        $leave_blncc1 = $res1->per_month - $deduct_lv;
                        
                                       
                        
                                        if($avl_blnc<=0){$avl_blnc=0;}
                        
                                        $avl_blnc = $avl_blnc+$leave_blncc1+(4.5);
                                 
                                 }
                                 
                                 }
                                 
                                 else if($count8 == '0'){ 
                                 

                                 if(strtotime($lastDateOfMonth)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && strtotime($today) >= strtotime($lastDateOfMonth)) {					
                                 
                                 $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
                                 
                                    if($days_between >=0 && $days_between <6){
                        
                                            $deduct_lv = 0;
                        
                                        }
                        
                                        else if($days_between >=6 && $days_between < 16){
                        
                                            $deduct_lv = 0.5;
                        
                                        }
                        
                                        else if($days_between >= 16 && $days_between <26 ){
                        
                                            $deduct_lv = 1;
                        
                                        }
                        
                                        else {
                        
                                            $deduct_lv = 1.5;
                        
                                        }
                        
                        
                        
                                        $leave_blncc1 = $res1->per_month - $deduct_lv;
                        
                                       
                        
                                        if($avl_blnc<=0){$avl_blnc=0;}
                        
                                        $avl_blnc = $avl_blnc+$leave_blncc1+(4.5);
                                 
                                 
                                 
                                 }?>
                              <td colspan="8" style="text-align: center;font-weight: bold;color: red;font-size: 16px;">
                                 No Leaves has been taken during this Time Period!
                              </td>
                              </tr>
                              <?php } 
                                 $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $mnth, $yr);
                                 
                                 
                                 
                                 $lastDateOfMonth = $yr . '-' . $mnth . '-' . $lastDayOfMonth;
                                 

                                 $ftchao = mysqli_query($con,"SELECT x.`ao` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE x.`mstr_id`='$emp_id' AND x.`pyear`='$yr' AND x.`pmonth`='$mnth' AND y.`m_actn` = '1' AND x.`unique_id` = y.`hamd_req_id`");                 
                           
                                     	$ftchaors = mysqli_fetch_object($ftchao); 
                           
                                         $ftchaorw = mysqli_num_rows($ftchao);
                           
                                         if($ftchaors->ao <= 0 ){
                           
                                         if($ftchaorw>0)
                           
                                         {
                           
                                            $ao = $ftchaors->ao;
                           
                                         }
                           
                                         else{
                           
                                             $ao = 0;
                           
                                         }
                           
                                         ?>
                              <tr>
                                 <td>
                                    <?php echo $lastDateOfMonth;?>
                                 </td>
                                 <td>
                                    0
                                 </td>
                                 <td>
                                    0
                                 </td>
                                 <td>
                                    0
                                 </td>
                                 <td>
                                    <?php echo $ao;?>
                                 </td>
                                 <td>
                                    <?php
                                       if($avl_blnc<0){ //smita
                                       
                                       	//$avl_blnc = 0;
                                       
                                       } 
                                       
                                       	$avl_blnc = $avl_blnc + $ao;

                                       ?>
                                    <b style='color:red;font-size:15px;'><?php echo $avl_blnc;?></b>
                                 </td>
                                 <?php if($avl_blnc<0){ //smita
                                    $avl_blnc = 0;
                                    
                                    }?>
                              </tr>
                              <?php }?>
                           </table>
                        </tr>
                     </table>
                     <?php $p++; } ?>
                  </fieldset>
                  <?php } ?>
                  <!------------------------------------------------------**********------------------------------------------------------->		
                  <!------- FOR PREVIOUS YEARS(FILTER, ON SELECT YEAR)--------------->
                  <?php 
                     if(isset($_GET['yrnw'])){ 
                     
                        $yrvw = $_GET['yrnw'];
                     
                     $data = explode('-',$yrvw,2);
                     $year1 = $data[0];
                     
                     $month1 = '04';
                     
                     $day1 = '01';
                     $year2 = $data[1];
                     
                     $month2 = '03';
                     
                     $day2 = '31';
                     $strt_dt = $year1 . "-" . str_pad($month1, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day1, 2, "0", STR_PAD_LEFT);
                     
                     $end_dt  = $year2 . "-" . str_pad($month2, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day2, 2, "0", STR_PAD_LEFT);
                     
                     //echo $strt_dt."<br>";
                     
                     //echo $end_dt;

                     ?>
                  <fieldset style="margin-top: 25px;">
                     <legend>
                        <h4><b>MONTHLY LEAVE CALCULATION: </b></h4>
                        <div style="float:left;font-size=20px;">As on Date: 
                           <?php
                              if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                              
                              				$strtdt = $resltdt->strated_from;
                              
                              				$gtstrtyr = date('Y', strtotime($strtdt));
                              
                              				//echo $gtstrtyr;
                              
                              				if((($gtstrtyr+1)%4) == 0){
                              
                              				$resdt = strtotime("+365 days", strtotime($strtdt));//leap year
                              
                              				} else if((($gtstrtyr+1)%4) != 0) {
                              
                              				$resdt = strtotime("+364 days", strtotime($strtdt));//not a leap year	
                              
                              				}
                              
                              				else{
                              
                              				$resdt=0;	
                              
                              				}
                              
                              			  $opening_fr_as_on_dt =date("d-m-Y",($resdt));						  
                              
                              			  echo $opening_fr_as_on_dt;
                              
                              } else {
                              
                              echo $opening_dt;
                              
                              }
                              
                              ?>
                        </div>
                        <div style="float:right;font-size=20px;">Opening Balance: 
                           <?php echo $opening_blnc;?>
                        </div>
                     </legend>
                     <?php
                        $avl_blnc=$opening_blnc;//smita
                        
                        $avl_blnc1=$opening_blnc;//smita
                        
                        $find_dates_query = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$id' AND `per_month_1st_date` >= '$strt_dt' AND `per_month_1st_date`<= '$end_dt'");
                        
                        
                        
                        
                        
                        	$p = 0;
                        
                        	while($row = mysqli_fetch_object($find_dates_query)){
                        
                        
                        
                        
                        
                        	
                        
                                 ?>
                     
                        <table class="table table-bordered">
                           <tr style="background-color:#a99595bd;">
                              <td style="float:left;">DATE</td>
                              <td style="float:left;"><?php echo $row->per_month_1st_date . "<br>";
                                 $dt = $row->per_month_1st_date;
                                 
                                  ?>
                              </td>
                              <td colspan="2"></td>
                              <!--<td style="width:13%;">TOTAL LEAVE TAKEN</td>
                                 <td style="width:6%;">
                                 
                                 <?php
                                    $avl_blnc1+=$row->leave_per_month;
                                    
                                    $mnth = date('m', strtotime($dt));
                                    
                                    $yr = date('Y', strtotime($dt));
                                    
                                    //CHECK TOTAL LEAVE TAKEN IN MONTH,AND CLOSING AND OPENING BALANCE PER MONTH//
                                    
                                    	$chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$mnth' AND YEAR(a.`leave_date`) = '$yr'");
                                    
                                    
                                    
                                    	$chk_res1t = mysqli_fetch_assoc($chk_qry1t);
                                    
                                    	
                                    
                                    	$chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.cancel_status='0' AND MONTH(a.`dated`) = '$mnth' AND YEAR(a.`leave_date`) = '$yr'");
                                    
                                    	
                                    
                                    	$chk_res2t = mysqli_fetch_assoc($chk_qry2t);
                                    
                                    	
                                    
                                    	$ftch1t= $chk_res1t['odlv'];
                                    
                                    	$ftch2t= $chk_res2t['fh'];
                                    
                                    	$ftch3t= $chk_res2t['sh'];
                                    
                                    	$ftch4t= $chk_res2t['flh'];
                                    
                                    	
                                    
                                    	if(isset($ftch1t)){
                                    
                                    		$ftodt = $ftch1t;
                                    
                                    	}else{
                                    
                                    		$ftodt = 0;
                                    
                                    	}
                                    
                                    	if(isset($ftch2t)){
                                    
                                    		$fthlt = $ftch2t * 0.5;
                                    
                                    	}else{
                                    
                                    		$fthlt = 0;
                                    
                                    	}
                                    
                                    	if(isset($ftch3t)){
                                    
                                    		$ftslt = $ftch3t * 0.5;
                                    
                                    	}else{
                                    
                                    		$ftslt = 0;
                                    
                                    	}
                                    
                                    	if(isset($ftch4t)){
                                    
                                    		$ftfldt = $ftch4t;
                                    
                                    	}else{
                                    
                                    		$ftfldt = 0;
                                    
                                    	}
                                    
                                    
                                    
                                    	$allt = $fthlt+$ftslt+$ftfldt;
                                    
                                    echo $allt."<br>";
                                    
                                    $avl_blnc1 = ($avl_blnc1-$allt)+$ftodt;
                                    
                                             if($avl_blnc1<=0){
                                    
                                    	$avl_blnc1 = 0;
                                    
                                    }
                                    
                                             echo $avl_blnc1;
                                    
                                             
                                    
                                             if($avl_blnc<=0){
                                    
                                    	$avl_blnc = 0;
                                    
                                    }			
                                    
                                    ?>
                                 
                                 </td>-->
                              <td style="float:right;">REGULAR LEAVE</td>
                              <td style="text-align:right;width:9%;"><?php echo $row->leave_per_month;
                                 $avl_blnc+=$row->leave_per_month;//smita
                                 
                                 
                                 
                                 			?>
                              </td>
                           </tr>
                           <tr>
                              <table class="table table-bordered">
                                 <thead>
                                    <tr style="background-color:#a99595bd;">
                                       <td>LEAVE DATE</td>
                                       <td>OD LEAVE</td>
                                       <td>HALFDAY LEAVE</td>
                                       <td>FULLDAY LEAVE</td>
                                       <td>ADDITIONAL OFF</td>
                                       <!--<td>UNPAID LEAVE</td>-->
                                       <td>BALANCE</td>
                                    </tr>
                                 </thead>
                                 <?php
                                    $ftchao1 = mysqli_query($con,"SELECT x.`ao` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE x.`mstr_id`='$emp_id' AND x.`pyear`='$yr' AND x.`pmonth`='$mnth' AND y.`m_actn` = '1' AND x.`unique_id` = y.`hamd_req_id`");                 
                                    
                                                  	$ftchaors1 = mysqli_fetch_object($ftchao1); 
                                    
                                                      
                                    
                                                     
                                    
                                                      
                                    
                                                         $ao1 = $ftchaors1->ao;
                                    
                                                      if($ao1 > 0 ){
                                    
                                                      
                                    
                                                      ?>
                                 <tr>
                                    <td>
                                       <?php echo $dt;?>
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       <?php echo $ao1;?>
                                    </td>
                                    <td>
                                       <?php
                                          $avl_blnc = $avl_blnc + $ao1;
                                          
                                          			
                                          
                                          
                                          
                                          ?>
                                       <b style='color:red;font-size:15px;'><?php echo $avl_blnc;?></b>
                                    </td>
                                    <?php if($avl_blnc<0){ //smita
                                       $avl_blnc = 0;
                                       
                                       }?>
                                 </tr>
                                 <?php }
                                    $yr = date('Y', strtotime($dt));
                                    
                                    
                                    
                                    $mnth = date('m', strtotime($dt));
                                    
                                    $q1=mysqli_query($con, "SELECT a.`leave_date` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND YEAR(leave_date) = '$yr' AND a.`tl_apprv_cl`= 'TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(leave_date) = '$mnth'");
                                    
                                    //$q1=mysqli_query($con, "SELECT a.`leave_date` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND YEAR(leave_date) = '$yr' AND a.`tl_apprv_cl`= 'TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(leave_date) = '$mnth' UNION ALL SELECT a.`dated` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.unique_id=b.unique_id AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.created_by = '$emp_id' AND YEAR(dated) = '$yr' AND MONTH(dated) = '$mnth' ORDER BY leave_date asc");
                                    
                                        $count = mysqli_num_rows($q1);
                                    
                                     
                                    
                                    if($count > 0){ 
                                    
                                    	
                                    
                                       while($row = mysqli_fetch_object($q1)){
                                    
                                    
                                    
                                    ?>			 
                                 <tr>
                                    <td>
                                       <?php 
                                          //fetch od leave dates...
                                          
                                          
                                          
                                          
                                          
                                          echo $row->leave_date;
                                          
                                          
                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          $q4=mysqli_query($con, "SELECT a.`leave_type` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND a.leave_date='$row->leave_date' ORDER BY a.leave_date asc");
                                          
                                          
                                          
                                          $res = mysqli_fetch_assoc($q4);
                                          
                                          if (isset($res['leave_type'])){
                                          
                                              $lv = $res['leave_type'];
                                          
                                          	echo $lv;
                                          
                                          } else {
                                          
                                          	$lv = 0;
                                          
                                          	echo $lv;
                                          
                                          }
                                          
                                          
                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                          /*$q5=mysqli_query($con, "SELECT a.`fullday`,a.`first_half`, a.`second_half` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row->leave_date'");
                                          
                                          
                                          
                                          $res2 = mysqli_fetch_assoc($q5);
                                          
                                          
                                          
                                          if($res2['fullday'] != ''){
                                          
                                          	$lv1 = 0;
                                          
                                          }else if($res2['first_half'] != ''){
                                          
                                          	$lv1 = 0.5;
                                          
                                          }else if($res2['second_half'] != ''){
                                          
                                          	$lv1 = 0.5;
                                          
                                          }else if($res2['second_half'] == ''){
                                          
                                          	$lv1 = 0;
                                          
                                          }else if($res2['first_half'] == ''){
                                          
                                          	$lv1 = 0;
                                          
                                          }else {
                                          
                                          	$lv1 = 0;
                                          
                                          }*/
                                          
                                          $lv1 = 0;
                                          
                                          echo $lv1;
                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                          //fetch fullday
                                          
                                          /*$q6=mysqli_query($con, "SELECT a.`fullday` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row->leave_date'");
                                          
                                          
                                          
                                          
                                          
                                          	$res3 = mysqli_fetch_assoc($q6);
                                          
                                          	//echo $res3['fullday'];
                                          
                                          	if($res3['fullday'] != ''){
                                          
                                          		$lv2 = 1;
                                          
                                          		echo $lv2;
                                          
                                          	} 
                                          
                                          	else {
                                          
                                          		$lv2 = 0;
                                          
                                          		echo $lv2;
                                          
                                          	}*/
                                          
                                          	$lv2 = 0;
                                          
                                          		echo $lv2;
                                          
                                          
                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          //Additional off--to be caculated from attendance
                                          
                                          $lv3 = 0;
                                          
                                          echo $lv3;
                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          if($avl_blnc<0){ //smita
                                          
                                          	//$avl_blnc = 0;
                                          
                                          }
                                          
                                           if($avl_blnc<=0){$avl_blnc=0;}
                                          
                                                          $avl_blnc = $avl_blnc+$lv;
                                          
                                          echo "<b style='color:red;font-size:15px;'>".$avl_blnc."<b>";
                                          
                                          $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                          
                                          $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                          
                                          
                                          
                                          
                                          
                                          ?>
                                    </td>
                                 </tr>
                                 <?php } } 
                                    $q2=mysqli_query($con, "SELECT a.`created_on`, b.`id` FROM `hr_arrear_message` a, `hr_arrear_enrty` b WHERE a.`arrear_id`=b.`id` AND b.`emp_id` = '$emp_id' AND YEAR(a.`created_on`) = '$yr' AND a.`status`= '1' AND b.`status`='1' AND MONTH(a.`created_on`) = '$mnth' GROUP BY a.`arrear_id`");                                    
                                        $count2 = mysqli_num_rows($q2);                                    
                                    if($count2 > 0){
                                       while($row2 = mysqli_fetch_object($q2)){                                    
                                    ?>        
                                 <tr>
                                    <td>
                                       <?php
                                       echo date('Y-m-d', strtotime($row2->created_on));
                                          ?>
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       <?php
                                          $q5=mysqli_query($con, "SELECT `l_adjast` FROM `hr_arrear_enrty` WHERE `emp_id` = '$emp_id' AND `status`='1' AND `id`='$row2->id'");
                                          $res2 = mysqli_fetch_assoc($q5);                                          
                                          if (isset($res2['l_adjast'])){                                          
                                              $lv5 = $res2['l_adjast'];                                          
                                             echo '-'.$lv5;                                          
                                          } else {                                          
                                             $lv5 = 0;                                          
                                             echo $lv5;                                          
                                          }                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                           if($avl_blnc<=0){$avl_blnc=0;}                                          
                                           $avl_blnc = $avl_blnc-$lv5;
                                           echo $avl_blnc;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php } }
                                    $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $mnth, $yr);
                                    
                                        $lastDateOfMonth = $yr . '-' . $mnth . '-' . $lastDayOfMonth;
                                    
                                        $acnvtd = date("Y-m-d", strtotime($a));
                                    
                                        $today = date("Y-m-d");
                                    
                                    
                                    
                                    $q8=mysqli_query($con, "SELECT a.`dated` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.unique_id=b.unique_id AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.created_by = '$emp_id' AND YEAR(dated) = '$yr' AND MONTH(dated) = '$mnth' ORDER BY dated asc");
                                    
                                     $count8 = mysqli_num_rows($q8);
                                    
                                    
                                    
                                    if($count8 > 0){ 
                                    
                                    $mid_month = false;
                                    
                                    while($row8 = mysqli_fetch_object($q8)){
                                    
                                    
                                    
                                    ?>			 
                                 <tr>
                                    <td>
                                       <?php 
                                          echo $row8->dated;
                                          
                                          
                                          
                                          ?>
                                    </td>
                                    <td><?php
                                       $lv = 0;
                                       
                                       		echo $lv;
                                       
                                       		?>
                                    </td>
                                    <td>
                                       <?php 
                                          //echo "halfday";
                                          
                                          $q5=mysqli_query($con, "SELECT a.`fullday`,a.`first_half`, a.`second_half` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row8->dated'");
                                          
                                          
                                          
                                          $res2 = mysqli_fetch_assoc($q5);
                                          
                                          
                                          
                                          if($res2['fullday'] != ''){
                                          
                                          	$lv1 = 0;
                                          
                                          }else if($res2['first_half'] != ''){
                                          
                                          	$lv1 = 0.5;
                                          
                                          }else if($res2['second_half'] != ''){
                                          
                                          	$lv1 = 0.5;
                                          
                                          }else if($res2['second_half'] == ''){
                                          
                                          	$lv1 = 0;
                                          
                                          }else if($res2['first_half'] == ''){
                                          
                                          	$lv1 = 0;
                                          
                                          }else {
                                          
                                          	$lv1 = 0;
                                          
                                          }
                                          
                                          echo $lv1;
                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php 
                                          //fetch fullday
                                          
                                          $q6=mysqli_query($con, "SELECT a.`fullday` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row8->dated'");
                                          
                                          
                                          
                                          
                                          
                                          	$res3 = mysqli_fetch_assoc($q6);
                                          
                                          	
                                          
                                          	if($res3['fullday'] != ''){
                                          
                                          		$lv2 = 1;
                                          
                                          		echo $lv2;
                                          
                                          	} 
                                          
                                          	else {
                                          
                                          		$lv2 = 0;
                                          
                                          		echo $lv2;
                                          
                                          	}
                                          
                                          
                                          
                                          ?>
                                    </td>
                                    <td>
                                       <?php
                                          //Additional off--to be caculated from attendance
                                          
                                          $lv3 = 0;
                                          
                                          echo $lv3;
                                          
                                          ?>
                                    </td>
                                    <?php
                                       //unpaid leave..........
                                       
                                       $time = date('i'); // Minutes
                                       
                                       $lv_strt = $row8->dated;
                                       
                                       $leave_dts = (strtotime($lv_strt));
                                       
                                       //echo $lv_strt."<br>";
                                       
                                       $acnvtd = date("Y-m-d", strtotime($a));
                                       
                                       $leave_start_dt = (strtotime($a));
                                       
                                       $gt_cmnth = strtotime($dt); //per month 1st date
                                       
                                       $gt_lvstmnth = strtotime($a);//leave start month
                                       
                                       $all = $lv1+$lv2+$lv3;
                                       
                                       if(strtotime($lv_strt)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && $mid_month == false) {
                                       
                                       
                                       
                                       $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
                                       
                                                   if($days_between >=1 && $days_between <6){
                                       
                                                           $deduct_lv = 0;
                                       
                                                       }
                                       
                                                       else if($days_between >=6 && $days_between < 16){
                                       
                                                           $deduct_lv = 0.5;
                                       
                                                       }
                                       
                                                       else if($days_between >= 16 && $days_between <26 ){
                                       
                                                           $deduct_lv = 1;
                                       
                                                       }
                                       
                                                       else {
                                       
                                                           $deduct_lv = 1.5;
                                       
                                                       }
                                       
                                       
                                       
                                                       $leave_blncc1 = $res1->per_month - $deduct_lv;
                                       
                                                     
                                       
                                                       if($avl_blnc<=0){$avl_blnc=0;}
                                       
                                                       $avl_blnc = $avl_blnc+$leave_blncc1+(4.5)-$all;
                                       
                                       $mid_month = true;
                                       
                                       }
                                       
                                       //if(($leave_dts<$leave_start_dt)){
                                       
                                       else if(strtotime($lv_strt) < strtotime($acnvtd)){	
                                       
                                       $avl_blnc = ($avl_blnc);
                                       
                                       if($avl_blnc<0 && $avl_blnc!='-0.5'){
                                       
                                       		echo $all;
                                       
                                       		} else if($avl_blnc == '-0.5') {  
                                       
                                       		$lvall = '0.5';
                                       
                                       		echo $lvall;
                                       
                                       		} else if($avl_blnc == '1'){
                                       
                                       		$lval3 = '1';
                                       
                                       		echo $lval3;
                                       
                                       		}else if($avl_blnc == '0.5'){
                                       
                                       			$lval4 = '0.5';
                                       
                                       		echo $lval4;
                                       
                                       		}
                                       
                                       		else {
                                       
                                       		$val2 = $all;
                                       
                                       		//echo $val2;
                                       
                                       		}
                                       
                                       		if($avl_blnc<=0){$avl_blnc=0;}
                                       
                                       		$avl_blnc = $avl_blnc-$all;
                                       
                                       }//smita
                                       
                                       else if(strtotime($lv_strt) >= strtotime($acnvtd)){
                                       
                                       	$avl_blnc = ($avl_blnc-$all);
                                       
                                       	$val2 = 0;
                                       
                                       	//echo $val2;
                                       
                                       	//echo("hello smit");

                                       } 
                                       
                                       
                                       ?>
                                    <!--<td></td>-->
                                    <td>
                                       <?php
                                          if($avl_blnc<0){ //smita
                                          
                                          	//$avl_blnc = 0;
                                          
                                          }
                                          
                                          
                                          
                                          echo "<b style='color:red;font-size:15px;'>".$avl_blnc."<b>";
                                          
                                          $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                          
                                          $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                          
                                          
                                          
                                          
                                          
                                          ?>
                                    </td>
                                 </tr>
                                 <?php }
                                    if(strtotime($lastDateOfMonth)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && strtotime($today) >= strtotime($acnvtd)  && $mid_month == false) {					
                                    
                                    $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
                                    
                                                if($days_between >=0 && $days_between <6){
                                    
                                                        $deduct_lv = 0;
                                    
                                                    }
                                    
                                                    else if($days_between >=6 && $days_between < 16){
                                    
                                                        $deduct_lv = 0.5;
                                    
                                                    }
                                    
                                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                                        $deduct_lv = 1;
                                    
                                                    }
                                    
                                                    else {
                                    
                                                        $deduct_lv = 1.5;
                                    
                                                    }
                                    
                                    
                                    
                                                    $leave_blncc1 = $res1->per_month - $deduct_lv;
                                    
                                                   
                                    
                                                    if($avl_blnc<=0){$avl_blnc=0;}
                                    
                                                    $avl_blnc = $avl_blnc+$leave_blncc1+(4.5);
                                    
                                    
                                    
                                    }
                                    
                                    }
                                    
                                    else if($count8 == '0'){ 
                                    
                                    
                                    
                                    	
                                    
                                    if(strtotime($lastDateOfMonth)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && strtotime($today) >= strtotime($lastDateOfMonth)) {					
                                    
                                    $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
                                    
                                                if($days_between >=0 && $days_between <6){
                                    
                                                        $deduct_lv = 0;
                                    
                                                    }
                                    
                                                    else if($days_between >=6 && $days_between < 16){
                                    
                                                        $deduct_lv = 0.5;
                                    
                                                    }
                                    
                                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                                        $deduct_lv = 1;
                                    
                                                    }
                                    
                                                    else {
                                    
                                                        $deduct_lv = 1.5;
                                    
                                                    }
                                    
                                    
                                    
                                                    $leave_blncc1 = $res1->per_month - $deduct_lv;
                                    
                                                   
                                    
                                                    if($avl_blnc<=0){$avl_blnc=0;}
                                    
                                                    $avl_blnc = $avl_blnc+$leave_blncc1+(4.5);
                                    
                                    
                                    
                                    }?>
                                 <td colspan="8" style="text-align: center;font-weight: bold;color: red;font-size: 16px;">
                                    No Leaves has been taken during this Time Period!
                                 </td>
                                 </tr>
                                 <?php } 
                                    $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $mnth, $yr);
                                    
                                    
                                    
                                    $lastDateOfMonth = $yr . '-' . $mnth . '-' . $lastDayOfMonth;
                                    
                                    
                                    
                                    
                                    
                                    $ftchao = mysqli_query($con,"SELECT x.`ao` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE x.`mstr_id`='$emp_id' AND x.`pyear`='$yr' AND x.`pmonth`='$mnth' AND y.`m_actn` = '1' AND x.`unique_id` = y.`hamd_req_id`");                 
                                    
                                              	$ftchaors = mysqli_fetch_object($ftchao); 
                                    
                                                  $ftchaorw = mysqli_num_rows($ftchao);
                                    
                                                  if($ftchaors->ao <= 0 ){
                                    
                                                  if($ftchaorw>0)
                                    
                                                  {
                                    
                                                     $ao = $ftchaors->ao;
                                    
                                                  }
                                    
                                                  else{
                                    
                                                      $ao = 0;
                                    
                                                  }
                                    
                                                  ?>
                                 <tr>
                                    <td>
                                       <?php echo $lastDateOfMonth;?>
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       0
                                    </td>
                                    <td>
                                       <?php echo $ao;?>
                                    </td>
                                    <td>
                                       <?php
                                          if($avl_blnc<0){ //smita
                                          
                                          	//$avl_blnc = 0;
                                          
                                          } 
                                          
                                          	$avl_blnc = $avl_blnc + $ao;
                                          
                                          				
                                          
                                          
                                          
                                          ?>
                                       <b style='color:red;font-size:15px;'><?php echo $avl_blnc;?></b>
                                    </td>
                                    <?php if($avl_blnc<0){ //smita
                                       $avl_blnc = 0;
                                       
                                       }?>
                                 </tr>
                                 <?php }?>
                              </table>
                           </tr>
                        </table>

                     <?php $p++; } ?>
                  </fieldset>
                  <?php } ?>

                  <!-- FOR PREVIOUS YEARS(FILTER, ON SELECT YEAR) END -->
                  <!-- //Body Ends Here -->   
               </div>
            </div>
         </section>
      </div>
      <!-- /# page wrapper -->


     <?php require_once('../new_footer.php'); ?>

      <?php 
         $gt_yr_dta = mysqli_query($con,"SELECT COUNT(*) As cntdata FROM `hr_leave_master`;");
         
         $ftch_yr_dta = mysqli_fetch_object($gt_yr_dta);
         
         $cnt_yr_dta = $ftch_yr_dta->cntdata;
         
         //echo $cnt_yr_dta;      
         
         ?>
      <script>
            var mySelect = $('#slyr');
            
            var startYear = (new Date().getFullYear())+1;//2021+1 = 2022
            
            //alert(startYear);
            
            var prevYear = new Date().getFullYear();// 2021
            
            //alert(prevYear);
            
            var dta = <?php echo $cnt_yr_dta ?>;
            
            //alert(dta);
            
            for (var i = 0; i < dta; i++) {
            
            startYear = startYear - 1;
            
            prevYear = prevYear - 1;
            
            mySelect.append(
            
            $('<option></option>').val(prevYear + "-" + startYear).html(prevYear + "-" + startYear)
            
            );
            
            }
      </script>
