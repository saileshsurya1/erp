<?php require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>


<?php require_once '../new_header.php' ?>

<?php 
   if(isset($_POST['assigndept']))
   {	
   	if(isset($_GET['assignid'])){
   		$assgnid = $_GET['assignid'];
   	}
   
   	if(isset($_GET['type'])){
   		$typ = $_GET['type'];
   	}
   
   	$empId = $_SESSION['ERP_SESS_ID'];
   
   	$ctc = mysqli_real_escape_string($con, $_POST['ctc']);
   	$conso = $_POST['consolidated'];
   	$pf_applicability = $_POST['pf'];
   	$esi_applicability = $_POST['esi'];
   
   	$dept = $_POST['dept'];
   	$designtion = $_POST['designtion'];
   	$dept_head = $_POST['dept_head'];
   	$location = $_POST['location'];
   	$loc_type = $_POST['loc_type'];
   	$orgid = $_POST['orgid'];
   	$form_type = $_POST['form_type'];
   	
   	$frm_dt = $_POST['frmdt'];
   	$frm_mnth = $_POST['frmmnth'];
   	$increment = mysqli_real_escape_string($con, $_POST['increment']);
   	$current_sal = $_POST['present_ctc'];
   	
   
   	//update basic,hra,ca,ma...start....
   	$basic = $_POST['basic'];
   	$hra = $_POST['hra'];
   	$ca = $_POST['ca'];
   	$ma = $_POST['ma'];
   	$gross = $_POST['gross'];
   	//update basic,hra,ca,ma...end......
   
   	// Variables to catch Salary Increment variables
   
   	$mnthly_incentv = $_POST['incentv'];
   	$incentvyrly = $_POST['incentvyrly'];
   
   	$spclalownc_mnthly = $_POST['spal'];
   	$spclalownc_yrly = $_POST['spalyrly'];
   
   	$pfemp_mnthly = $_POST['pfemp'];
   	$pfemp_yrly = $_POST['pfempyrly'];
   	$pfemp_percnt = $_POST['pfempprcnt'];
   
   	$pfemplr_mnthly = $_POST['pfemplor'];
   	$pfemplr_yrly = $_POST['pfemploryrly'];
   	$pfemplr_percnt = $_POST['pfemplrprcnt'];
   
   	$esi_emp_mnthly = $_POST['esiemp'];
   	$esi_emp_yrly = $_POST['esiempyrly'];
   	$esi_emp_per = $_POST['esiempprcnt'];
   
   	$esi_emplr_mnthly = $_POST['esiemplor'];
   	$esi_emplr_yrly = $_POST['esiemploryrly'];
   	$esi_emplr_per = $_POST['esiemplrprcnt'];
   
   	$ttldeduct_mnthly = $_POST['ttldeductn'];
   	$ttldeduct_yrly = $_POST['ttldeductnyrly'];
   
   	$ntsal_mnthly = $_POST['ntsal'];
   	$ntsal_yrly = $_POST['ntsalyrly'];
       
   	$msg = $_POST['assign_msg'];
   
   	if($typ=='new'){
   
   		$get = mysqli_query($con, "SELECT `row_id`, `inc`, `prm`, `trm`, `status` FROM `hr_assignment_promotion_archive_new` WHERE `promo_new_emp_id`= '$assgnid' AND `status_action` = '1' GROUP BY `id` ASC LIMIT 0, 1");
   
   		}
   	else if($typ == 'old'){
   
   		$get = mysqli_query($con, "SELECT `row_id`, `inc`, `prm`, `trm`, `status` FROM `hr_assignment_promotion_archive_new` WHERE `employee_name`= '$assgnid'AND `status_action` = '1' GROUP BY `id` ASC LIMIT 0, 1");
   
   }
   		$fetch = mysqli_fetch_object($get);
   		
   		$dataId = $fetch->row_id;
   		$status = $fetch->status;
   
   		$inc = $fetch->inc;
   		$prm = $fetch->prm;
   		$trm = $fetch->trm;
   
   		if($form_type=="P"){$prm = $prm+1;}
   		else if($form_type=="I"){$inc = $inc+1;}
   		else if($form_type=="T"){$trm = $trm+1;}
   		else if($form_type=="PT"){$trm = $trm+1;$prm = $prm+1;}
   		else if($form_type=="IP"){$prm = $prm+1;$inc = $inc+1; }
   		else if($form_type=="IT"){$trm = $trm+1;$inc = $inc+1; }
   		else if($form_type=="PTI"){$trm = $trm+1;$inc = $inc+1;$prm = $prm+1; }
   		
   
   
   		//$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register_increment` SET `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `inc_last_status_hr` = '$inc_last_status_hr', `inc_last_updt_dt`='$inc_last_updt_dt', `inc_frm_dt`='$frm_dt', `inc_increment`='$increment', `inc_present_ctc`='$current_sal', `inc_final_status`='$inc_final_status', `inc_last_status_sadmin`='$inc_last_status_sadmin', `inc_hr_apprv_rjctn_msg`='$inc_hr_apprv_rjctn_msg', `inc_sadmin_apprv_rjctn_dt`='$inc_sadmin_apprv_rjctn_dt', `inc_sadmin_apprv_rjctn_msg`='$inc_sadmin_apprv_rjctn_msg', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$assgnid);
   
   		if($typ=='new'){
   
   		$upsql = mysqli_query($con, "INSERT INTO `hr_assignment_promotion_archive_new` SET `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `from_dt`='$frm_dt', `from_mnt`='$frm_mnth', `inc_increment`='$increment', `inc_present_ctc`='$current_sal', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross', `created_on` = NOW(), `incentive` = '$mnthly_incentv', `splalw` = '$spclalownc_mnthly', `epf_emp` = '$pfemp_mnthly', `epf_emr` = '$pfemplr_mnthly', `eps_emr` = '$pfemplr_mnthly', `esi_emp` = '$esi_emp_mnthly', `esi_emr` = '$esi_emplr_mnthly', `tot_ded` = '$ttldeduct_mnthly', `net_sal` = '$ntsal_mnthly', `promo_new_emp_id`= '$assgnid', `row_id` = '$dataId', `department` = '$dept', `designation` = '$designtion', `dept_head` = '$dept_head', `vertical_hd` = '$dept_head', `location` = '$location', `loc_type` = '$loc_type', `org_nm` = '$orgid', `status` = '$status', `inc` = '$inc', `prm` = '$prm', `trm` = '$trm', `form_type` = '$form_type', `created_by` = '$empId', `status_action` = '0', `status_dt` = NOW(), `status_by` = '$empId'");
   
   		}
   	else if($typ == 'old'){
   
   	
   	$upsql = mysqli_query($con, "INSERT INTO `hr_assignment_promotion_archive_new` SET `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `from_dt`='$frm_dt', `from_mnt`='$frm_mnth', `inc_increment`='$increment', `inc_present_ctc`='$current_sal', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross', `created_on` = NOW(), `incentive` = '$mnthly_incentv', `splalw` = '$spclalownc_mnthly', `epf_emp` = '$pfemp_mnthly', `epf_emr` = '$pfemplr_mnthly', `eps_emr` = '$pfemplr_mnthly', `esi_emp` = '$esi_emp_mnthly', `esi_emr` = '$esi_emplr_mnthly', `tot_ded` = '$ttldeduct_mnthly', `net_sal` = '$ntsal_mnthly', `employee_name`= '$assgnid', `row_id` = '$dataId', `department` = '$dept', `designation` = '$designtion', `dept_head` = '$dept_head', `vertical_hd` = '$dept_head', `location` = '$location', `loc_type` = '$loc_type', `org_nm` = '$orgid', `status` = '$status', `inc` = '$inc', `prm` = '$prm', `trm` = '$trm', `form_type` = '$form_type', `created_by` = '$empId', `status_action` = '0', `status_dt` = NOW(), `status_by` = '$empId'");
   }
   
   $lstInstId = mysqli_insert_id($con);
   
   $entry_date = date('Y-m-d H:i:s');
   	
     if($upsql){
     	$sql_query = mysqli_query($con, "INSERT INTO `hr_assignment_promotion_archive_history_details` (`message`,`created_at`,`created_by`,`remarks`,`pti_id`,`act_status`)VALUES( '$msg', '$entry_date',  '$empId', 'Raised', '$lstInstId','')");
     	$msg = "Updated Data Saved Successfully";
     	echo '<script>location.href="increment_allrequest.php?msg='.$msg.'"</script>';
   	  
     }
   } ?>
<?php
   if(isset($_GET['assignid']))
   {
   	$assnid = $_GET['assignid'];
   	$typ11= $_GET['type'];
   
   	if($typ11 == 'new'){
   		$qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.fullname, f.`id` AS dhId FROM `hr_assignment_promotion_archive_new` x, `hr_location` z, `hr_department` d,`mstr_emp` f WHERE x.`location` = z.`id` AND x.`department` = d.`id` AND x.`dept_head`=f.`id` AND x.`promo_new_emp_id`='$assnid' AND x.`status_action` = '1' ORDER BY x.`id` DESC LIMIT 0, 1");
   	}
   	if($typ11 == 'old'){
   		$qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.fullname, f.`id` AS dhId FROM `hr_assignment_promotion_archive_new` x, `hr_location` z, `hr_department` d,`mstr_emp` f WHERE x.`location` = z.`id` AND x.`department` = d.`id` AND x.`dept_head`=f.`id` AND x.`employee_name`='$assnid' AND x.`status_action` = '1' ORDER BY x.`id` DESC LIMIT 0, 1");
   	}
   	$result = mysqli_fetch_object($qry);
   }
   ?>



<script>
   if ( window.history.replaceState ) {
     window.history.replaceState( null, null, window.location.href );
   }
</script>

<script>
   $(document).ready(function(){
   	 $('#location').on('change', function() {
   		var loc = document.getElementById("location").value;
   		$.ajax({
             url:"get_emp_details.php",
             data:{location:loc},
             type:'POST',
             success:function(response) {
                 
                 document.getElementById("loc_type").innerHTML = response;
                  checkData();
             }
          });
   	});
   	
   	$('#dept').on('change', function() {
   		var dept = document.getElementById("dept").value;
   		$.ajax({
             url:"get_emp_details.php",
             data:{department:dept},
             type:'POST',
             success:function(response) {
                 document.getElementById("dept_head").innerHTML = response;
             }
           });
   	});
   });
</script>

<script>
   $(function () {
      $('#datetimepicker3').datetimepicker({
         format:'YYYY-MM',
         widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
         }
      });
      $('#datetimepicker2').datetimepicker({
         format:'YYYY-MM-DD',
         widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
         }
      });
   });
</script>
   
<script>
   function checkData()
   {
      var c = document.getElementById("ctc").value;
      var i = document.getElementById("increment").value;
      document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
      var x = document.getElementById("consolidated").value;
   
      
      var y = document.getElementById("present_ctc").value;
      var g = document.getElementById("basic").value;
      
      var CAvalue = $('#ca').val();
            var MAvalue = $('#ma').val();
            var HRAvalue = $('#hra').val();
            var loc_type = $('#loc_type').val();
   
         
   
      $.ajax({
       url:"get_gross_salary.php",
       data:{consoidt:x, basic:g, ctc:y, appoindfr:loc_type, hra:HRAvalue, ca:CAvalue, ma:MAvalue},
       type:'POST',
       success:function(response){
         
         var resp = $.trim(response);
         var str = resp;
         var info = str.split("*");
         document.getElementById("gross").value = info[0];
   
         $('#tblgross').val(info[0]);
               
               $('#grossyrly').val(info[5]);
   
               $('#incentv').val(info[1]); //Incentive Amount
               $('#incentvyrly').val(info[3]); //Yearly Incentive Amount
   
               $('#spal').val(info[2]); //Special Amount
               
               $('#spalyrly').val(info[4]); //Yearly Special Amount
   
               $('#pfempprcnt').val(info[6]); //PF Employee Percentage
               $('#pfemp').val(info[7]); //PF Employee Amount
               $('#pfempyrly').val(info[8]); //PF Employee Yearly Amount
   
               $('#pfemplor').val(info[9]); // PF EMPLOYER  Monthly Amount
               $('#pfemploryrly').val(info[10]); //PF EMPLOYER  Yearly Amount
               $('#pfemplrprcnt').val(info[11]); //PF EMPLOYER  Percentage
   
               $('#esiemp').val(info[12]); // ESI Employee  Monthly Amount
               $('#esiempyrly').val(info[13]); //ESI Employee  Yearly Amount
               $('#esiempprcnt').val(info[14]); //ESI Employee  Percentage
   
               $('#esiemplor').val(info[15]); // ESI EMPLOYER  Monthly Amount
               $('#esiemploryrly').val(info[16]); //ESI EMPLOYER  Yearly Amount
               $('#esiemplrprcnt').val(info[17]); //ESI EMPLOYER  Percentage
   
               $('#ttldeductn').val(info[18]); // TOTAL DEDUCTIONS
               $('#ttldeductnyrly').val(info[19]); // TOTAL DEDUCTIONS Yearly
   
               $('#ntsal').val(info[20]); // NET SALARY PAYABLE
               $('#ntsalyrly').val(info[21]); // NET SALARY PAYABLE Yearly
   
               $('#esi').val(info[24]);
               $('#pf').val(info[25]);
       }
     });
   
   }
</script>

<script>
   function isNumber(evt)
      {
       var charCode = (evt.which) ? evt.which : evt.keyCode;
       if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
         return false;
   
       return true;
      }
</script>
<!--script to auto calaulate hra which is half of basic....start....-->

<script>
   $(document).ready(function(){
      $("#basic").keyup(function(){
         var basic_val = document.getElementById("basic").value;
         document.getElementById("hra").value = basic_val/2;
      });
      
         $("#datetimepicker3").on('dp.change', function(e){
         var frmmnth_val = document.getElementById("frmmnth").value;          
         document.getElementById("frmdt").value = frmmnth_val+'-01';
      });
      $("#datetimepicker2").on('dp.change', function(e){
         var frmdt_val = document.getElementById("frmdt").value;
         const date = new Date(frmdt_val);
   const year = date.getFullYear();
   const month = date.getMonth() + 1;
         document.getElementById("frmmnth").value = year+'-'+month;
      });
   });   
</script>
<!--script to auto calaulate hra which is half of basic....end....-->
<script>
   $(document).ready(function(){
      $('#consolidated').on('change', function() {
         
         var x = document.getElementById("consolidated").value;
         
         var c = document.getElementById("ctc").value;
         var i = document.getElementById("increment").value;
         document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
         var y = document.getElementById("present_ctc").value;
         var g = document.getElementById("basic").value;
         var CAvalue = $('#ca').val();
            var MAvalue = $('#ma').val();
            var HRAvalue = $('#hra').val();
            var loc_type = $('#loc_type').val();
   
         if(y != '' && g != '' && CAvalue != '' && MAvalue != '' && HRAvalue != '' && loc_type != ''){
            $.ajax({
            url:"get_gross_salary.php",
            data:{consoidt:x, basic:g, ctc:y, appoindfr:loc_type, hra:HRAvalue, ca:CAvalue, ma:MAvalue},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              var str = resp;
              var info = str.split("*");
              document.getElementById("gross").value = info[0];
   
              $('#tblgross').val(info[0]);
               
               $('#grossyrly').val(info[5]);
   
               $('#incentv').val(info[1]); //Incentive Amount
               $('#incentvyrly').val(info[3]); //Yearly Incentive Amount
   
               $('#spal').val(info[2]); //Special Amount
               
               $('#spalyrly').val(info[4]); //Yearly Special Amount
   
               $('#pfempprcnt').val(info[6]); //PF Employee Percentage
               $('#pfemp').val(info[7]); //PF Employee Amount
               $('#pfempyrly').val(info[8]); //PF Employee Yearly Amount
   
               $('#pfemplor').val(info[9]); // PF EMPLOYER  Monthly Amount
               $('#pfemploryrly').val(info[10]); //PF EMPLOYER  Yearly Amount
               $('#pfemplrprcnt').val(info[11]); //PF EMPLOYER  Percentage
   
               $('#esiemp').val(info[12]); // ESI Employee  Monthly Amount
               $('#esiempyrly').val(info[13]); //ESI Employee  Yearly Amount
               $('#esiempprcnt').val(info[14]); //ESI Employee  Percentage
   
               $('#esiemplor').val(info[15]); // ESI EMPLOYER  Monthly Amount
               $('#esiemploryrly').val(info[16]); //ESI EMPLOYER  Yearly Amount
               $('#esiemplrprcnt').val(info[17]); //ESI EMPLOYER  Percentage
   
               $('#ttldeductn').val(info[18]); // TOTAL DEDUCTIONS
               $('#ttldeductnyrly').val(info[19]); // TOTAL DEDUCTIONS Yearly
   
               $('#ntsal').val(info[20]); // NET SALARY PAYABLE
               $('#ntsalyrly').val(info[21]); // NET SALARY PAYABLE Yearly
   
               $('#esi').val(info[24]);
               $('#pf').val(info[25]);
   
            }
          });
         } 
      });
   });
</script>
<script>
   $(document).ready(function(){
      $('#basic').keyup(function(){
         var x = document.getElementById("consolidated").value;
         var c = document.getElementById("ctc").value;
         var i = document.getElementById("increment").value;
         document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
         var y = document.getElementById("present_ctc").value;
         var g = document.getElementById("basic").value;
              var CAvalue = $('#ca').val();
               var MAvalue = $('#ma').val();
               var HRAvalue = $('#hra').val();
               var loc_type = $('#loc_type').val();
   
            if(y != '' && g != '' && CAvalue != '' && MAvalue != '' && HRAvalue != '' && loc_type != ''){
            $.ajax({
            url:"get_gross_salary.php",
            data:{consoidt:x, basic:g, ctc:y, appoindfr:loc_type, hra:HRAvalue, ca:CAvalue, ma:MAvalue},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              var str = resp;
              var info = str.split("*");
              document.getElementById("gross").value = info[0];

               $('#tblgross').val(info[0]);
   
              $('#grossyrly').val(info[5]);
   
                  $('#incentv').val(info[1]); //Incentive Amount
                  $('#incentvyrly').val(info[3]); //Yearly Incentive Amount
   
                  $('#spal').val(info[2]); //Special Amount
                  
                  $('#spalyrly').val(info[4]); //Yearly Special Amount
   
                  $('#pfempprcnt').val(info[6]); //PF Employee Percentage
                  $('#pfemp').val(info[7]); //PF Employee Amount
                  $('#pfempyrly').val(info[8]); //PF Employee Yearly Amount
   
                  $('#pfemplor').val(info[9]); // PF EMPLOYER  Monthly Amount
                  $('#pfemploryrly').val(info[10]); //PF EMPLOYER  Yearly Amount
                  $('#pfemplrprcnt').val(info[11]); //PF EMPLOYER  Percentage
   
                  $('#esiemp').val(info[12]); // ESI Employee  Monthly Amount
                  $('#esiempyrly').val(info[13]); //ESI Employee  Yearly Amount
                  $('#esiempprcnt').val(info[14]); //ESI Employee  Percentage
   
                  $('#esiemplor').val(info[15]); // ESI EMPLOYER  Monthly Amount
                  $('#esiemploryrly').val(info[16]); //ESI EMPLOYER  Yearly Amount
                  $('#esiemplrprcnt').val(info[17]); //ESI EMPLOYER  Percentage
   
                  $('#ttldeductn').val(info[18]); // TOTAL DEDUCTIONS
                  $('#ttldeductnyrly').val(info[19]); // TOTAL DEDUCTIONS Yearly
   
                  $('#ntsal').val(info[20]); // NET SALARY PAYABLE
                  $('#ntsalyrly').val(info[21]); // NET SALARY PAYABLE Yearly
   
                  $('#esi').val(info[24]);
                  $('#pf').val(info[25]);
   
            }
          });
         } 
      });
   
      //When CA Amount is changed then calculation is also changed.
      $('#ca,#ma,#hra').keyup(function(){
         var x = document.getElementById("consolidated").value;
         var c = document.getElementById("ctc").value;
         var i = document.getElementById("increment").value;
         document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
         var y = document.getElementById("present_ctc").value;
         var g = document.getElementById("basic").value;
   
         var CAvalue = $('#ca').val();
               var MAvalue = $('#ma').val();
               var HRAvalue = $('#hra').val();
               var loc_type = $('#loc_type').val();
   
            if(y != '' && g != '' && CAvalue != '' && MAvalue != '' && HRAvalue != '' && loc_type != ''){
            $.ajax({
            url:"get_gross_salary.php",
            data:{consoidt:x, basic:g, ctc:y, appoindfr:loc_type, hra:HRAvalue, ca:CAvalue, ma:MAvalue},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              var str = resp;
              var info = str.split("*");
              document.getElementById("gross").value = info[0];

               $('#tblgross').val(info[0]);
   
              $('#grossyrly').val(info[5]);
   
                  $('#incentv').val(info[1]); //Incentive Amount
                  $('#incentvyrly').val(info[3]); //Yearly Incentive Amount
   
                  $('#spal').val(info[2]); //Special Amount
                  
                  $('#spalyrly').val(info[4]); //Yearly Special Amount
   
                  $('#pfempprcnt').val(info[6]); //PF Employee Percentage
                  $('#pfemp').val(info[7]); //PF Employee Amount
                  $('#pfempyrly').val(info[8]); //PF Employee Yearly Amount
   
                  $('#pfemplor').val(info[9]); // PF EMPLOYER  Monthly Amount
                  $('#pfemploryrly').val(info[10]); //PF EMPLOYER  Yearly Amount
                  $('#pfemplrprcnt').val(info[11]); //PF EMPLOYER  Percentage
   
                  $('#esiemp').val(info[12]); // ESI Employee  Monthly Amount
                  $('#esiempyrly').val(info[13]); //ESI Employee  Yearly Amount
                  $('#esiempprcnt').val(info[14]); //ESI Employee  Percentage
   
                  $('#esiemplor').val(info[15]); // ESI EMPLOYER  Monthly Amount
                  $('#esiemploryrly').val(info[16]); //ESI EMPLOYER  Yearly Amount
                  $('#esiemplrprcnt').val(info[17]); //ESI EMPLOYER  Percentage
   
                  $('#ttldeductn').val(info[18]); // TOTAL DEDUCTIONS
                  $('#ttldeductnyrly').val(info[19]); // TOTAL DEDUCTIONS Yearly
   
                  $('#ntsal').val(info[20]); // NET SALARY PAYABLE
                  $('#ntsalyrly').val(info[21]); // NET SALARY PAYABLE Yearly
   
                  $('#esi').val(info[24]);
                  $('#pf').val(info[25]);
            }
          });
         } 
      });
      
   });
</script>
<script>
   $(document).ready(function(){
      
         var a = document.getElementById("consolidated").value;
         if(a == '' || a == 'n/a'){
            alert("Please enter consolidated or not");
            $("#consolidated").focus();
            return false;
         }
         else{
            return true;
         }
      });
   
</script>
<script>
   //Form field validation...
   $(document).ready(function(){
      
      $('#assigndept').on("click", function(){
         var increment = $("#increment").val();
        var frm_dt = $("#frmdt").val();
        var frmmnth = $("#frmmnth").val();
      
         var consolidated = $("#consolidated").val();
         var basic = $("#basic").val();
         var ca = $("#ca").val();
         var ma = $("#ma").val();
   
         var orgid = $("#orgid").val();
         var location = $("#location").val();
         var dept = $("#dept").val();
         var designtion = $("#designtion").val();
   
         var assign_msg = $('#assign_msg').val();
      
         if (increment == '') {
            
            $('#increment').css("border","2px solid #ec1313");
            alert("Enter Increment Amount");
            $('#increment').focus();
            return false;
         }  
   
         if (frm_dt == '' || frmmnth == '') {
            $('#increment').css("border","1px solid #D3D3D3");
            $('#frmdt').css("border","2px solid #ec1313");
            $('#frmmnth').css("border","2px solid #ec1313");
   
            alert("Enter From Date/Month");
            $('#frmdt').focus();
            $('#frmmnth').focus();
            return false;
         }
         
   
         if (basic == ''){
          $('#increment,#frmdt,#frmmnth,#consolidated').css("border","1px solid #D3D3D3");
          $('#basic').css("border","2px solid #ec1313");
   
            alert("Enter Basic Salary");
            $('#basic').focus();
            return false;  
         }
      
         if (ca == ''){
          $('#increment,#frmdt,#frmmnth,#consolidated,#basic').css("border","1px solid #D3D3D3");
          $('#ca').css("border","2px solid #ec1313");
   
            alert("Enter CA Amount");
            $('#ca').focus();
            return false;  
         }
      
         if (ma == ''){
          $('#increment,#frmdt,#frmmnth,#consolidated,#basic,#ca').css("border","1px solid #D3D3D3");
          $('#ma').css("border","2px solid #ec1313");
            alert("Enter MA Amount");
            $('#ma').focus();
            return false;  
         }
         if (orgid == ''){
          $('#increment,#frmdt,#frmmnth,#consolidated,#basic,#ca,#ma').css("border","1px solid #D3D3D3");
          $('#orgid').css("border","2px solid #ec1313");
            alert("Select Organigation");
            $('#orgid').focus();
            return false;  
         }
         if (location == ''){
           $('#increment,#frmdt,#frmmnth,#consolidated,#basic,#ca,#ma,#orgid').css("border","1px solid #D3D3D3");
          $('#location').css("border","2px solid #ec1313");
            alert("Select Location");
            $('#location').focus();
            return false;  
         }
         if (dept == ''){
           $('#increment,#frmdt,#frmmnth,#consolidated,#basic,#ca,#ma,#orgid,#location').css("border","1px solid #D3D3D3");
          $('#dept').css("border","2px solid #ec1313");
            alert("Select Department");
            $('#dept').focus();
            return false;  
         }
         if (designtion == ''){
           $('#increment,#frmdt,#frmmnth,#consolidated,#basic,#ca,#ma,#orgid,#location,#dept').css("border","1px solid #D3D3D3");
          $('#designtion').css("border","2px solid #ec1313");
            alert("Enter Designtion");
            $('#designtion').focus();
            return false;  
         }
         if (assign_msg == ''){
           $('#increment,#frmdt,#frmmnth,#consolidated,#basic,#ca,#ma,#orgid,#location,#dept,#designtion').css("border","1px solid #D3D3D3");
          $('#assign_msg').css("border","2px solid #ec1313");
            alert("Enter Reason");
            $('#assign_msg').focus();
            return false;  
         }
      });   
   });
</script>
<script type="text/javascript">
   function getPTIForm(f){
       document.getElementById("form_type").value = f;
       document.getElementById("consolidated").innerHTML += '<option value="<?php echo $result->consolidated_or_not;?>"><?php echo $result->consolidated_or_not;?></option>';
      document.getElementById("increment").value = 0;
      document.getElementById("present_ctc").value = '<?php if($result->inc_last_status_sadmin == 'Admin Approved'){ echo $result->inc_present_ctc;} else { echo $result->total_ctc; } ?>';
      document.getElementById("basic").value = '<?php if(isset($result->basic) != ''){ echo $result->basic;} ?>';
          $('#ca').val('<?php if(isset($result->ca) != ''){ echo $result->ca;} ?>');
         $('#ma').val('<?php if(isset($result->ma) != ''){ echo $result->ma;} ?>');
         $('#hra').val('<?php if(isset($result->hra) != ''){ echo $result->hra;} ?>');
         
         $('#loc_type').html('<option value="<?php echo $result->loc_type;?>"><?php echo $result->loc_type;?></option>');
         
          <?php $grdqry = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id` = '$result->org_nm' ";
      $qry_exe2 = mysqli_query($con,$grdqry);
      
      while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
      
            {
      
        $org_opt = '<option value="'. $qry_rslt2->org_nm .'">'. $qry_rslt2->organisation .'</option> ';
      
         }?>
               $("#orgid option:selected").each(function () {
                 $(this).removeAttr('selected'); 
                 });
               $('#orgid').innerHtml += '<?php echo $org_opt; ?>';
               
               
               <?php
      $grdqry = "SELECT * FROM hr_location WHERE status='1' AND `id` = '$result->location'";
      
      $qry_exe2 = mysqli_query($con,$grdqry);
      
      while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
      
         {
      
            $loc_opt = '<option value="'. $qry_rslt2->id .'" selected>'. $qry_rslt2->lname .'</option> ';
      
       } ?>
                 
                 $("#location option:selected").each(function () {
                 $(this).removeAttr('selected'); 
                 });
              $('#location').innerHtml += '<?php echo $loc_opt; ?>' ;                                   
             
                                                  
          <?php   
      $grdqry = "SELECT * FROM `hr_department` WHERE `status`='1' AND `id` = '$result->department' ";
      
      $qry_exe2 = mysqli_query($con,$grdqry);
      
      while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
      
         {
             $dept_opt = '<option value="'. $qry_rslt2->id .'" selected>'. $qry_rslt2->dept_name .'</option> ';
         }?>
                 $("#dept option:selected").each(function () {
                 $(this).removeAttr('selected'); 
                 });
                 $('#dept').innerHtml += '<?php echo $dept_opt; ?>'; 
                
                
                 $('#dept_head').html('<option value="<?php echo $result->dhId;?>" selected><?php echo $result->fullname;?></option>');
                 
                 $('#designtion').val('<?php if(isset($result->designation) != ''){ echo $result->designation;} ?>');
   
                 $('#esi').val('<?php if(isset($result->esi) != ''){ echo $result->esi;} ?>');
   
                 $('#pf').val('<?php if(isset($result->pf) != ''){ echo $result->pf;} ?>');
                 $('#frmdt').val('<?php if(isset($result->from_dt) != ''){ echo $result->from_dt;} ?>');
                $('#frmmnth').val('<?php if(isset($result->from_mnt) != ''){ echo $result->from_mnt;} ?>');
       
      $('.panel-heading .btn').removeClass('btn-primary');
      $('#orgid').attr("style", "pointer-events: auto;");
      $('#location').attr("style", "pointer-events: auto;");
      $('#dept').attr("style", "pointer-events: auto;"); 
      $('#designtion').attr("readonly", true);
      if(f=="P"||f=="IP"){
      $('#orgid').attr("style", "pointer-events: none;");
      $('#location').attr("style", "pointer-events: none;");
      $('#dept').attr("style", "pointer-events: none;"); 
      }
      if(f=="P"||f=="PT"||f=="PTI"||f=="IP"){  
         
      $('#designtion').attr("readonly", false);
      }
      if(f=="I"){$('.panel-heading button#incr').addClass('btn-primary');}
      if(f=="P"){$('.panel-heading button#prom').addClass('btn-primary');}
      if(f=="T"){$('.panel-heading button#trans').addClass('btn-primary');}
      if(f=="IP"){$('.panel-heading button#incr_prom').addClass('btn-primary');}
      if(f=="IT"){$('.panel-heading button#incr_trans').addClass('btn-primary');}
      if(f=="PT"){$('.panel-heading button#prom_trans').addClass('btn-primary');}
      if(f=="PTI"){$('.panel-heading button#prom_trans_incr').addClass('btn-primary');}
   if(f=="I"||f=="IT"||f=="IP"||f=="PTI"){
     $('#ctc_field').show();
     $('#increment_field').show();
     $('#present_ctc_field').show();
     $('#frmdt_field').show(); 
     $('#pf_field').show();
   $('#esi_field').show();
   $('#consolidated_field').show();
   $('#basic_field').show();
   $('#hra_field').show();
   $('#ca_field').show();
   $('#ma_field').show();
   $('#gross_field').show();
   $('#dept_field').show();
   $('#designtion_field').show();
   $('#orgid_field').show();
   $('#dept_head_field').show();
   $('#loc_type_field').show();
   $('#location_field').show();
   $('#frmmnth_field').show();
   $('#frmdt_field').hide(); 
     if(f=="I"){
     
      
     $('#dept_field').hide();
   $('#designtion_field').hide();
   $('#orgid_field').hide();
   $('#dept_head_field').hide();
   $('#loc_type_field').hide();
   $('#location_field').hide();
   }
   
     
   
   }
      else{
         $('#ctc_field').hide();
         $('#increment_field').hide();
         $('#present_ctc_field').hide();
         $('#frmmnth_field').hide();
         $('#frmdt_field').show();
         $('#pf_field').show();
         $('#esi_field').hide();
         $('#consolidated_field').hide();
         $('#basic_field').hide();
         $('#hra_field').hide();
         $('#ca_field').hide();
         $('#ma_field').hide();
         $('#gross_field').hide();
         $('#dept_field').show();
   $('#designtion_field').show();
   $('#orgid_field').show();
   $('#dept_head_field').show();
   $('#loc_type_field').show();
   $('#location_field').show();
    }
    checkData();
   }
   
</script>
<style>table.table tr, table.table th{ white-space:nowrap; }</style>

<?php
      if(isset($_GET['assignid']))
      {
      $assnid = $_GET['assignid'];
      $typ12= $_GET['type'];
       if($typ12 == 'new'){
      
      $qry2 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$assnid'");                  
      } else if($typ12 == 'old'){
      
      $qry2 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$assnid'");
      }
      $qry_res2 = mysqli_fetch_object($qry2);   
      $a2 = $qry_res2->fullname;
      }
      ?>


   <div id="page-wrapper">
      <section class="top-sec">

         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <h4 class="alert-success p-3"><?php if(isset($_GET['id'])) { echo "Update Increment :"; } else { echo "Manage Increment :" ;} ?></h4>
               <h4 class="page-header">Employee Name : <i><?php echo $a2;?></i></h4>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-1">
                     <div class="col-lg-10 col-md-10 col-sm-6 col-xs-12 pull-left px-2">
                        <button type="button" id="incr" class="btn btn-primary mb-1" onClick="return getPTIForm('I');">Increment</button>
                        <button type="button" id="prom" class="btn mb-1" onClick="return getPTIForm('P');">Promotion</button>
                        <button type="button" id="trans" class="btn mb-1" onClick="return getPTIForm('T');">Transform</button>
                        <button type="button" id="incr_prom" class="btn mb-1" onClick="return getPTIForm('IP');">Increment & Promotion</button>
                        <button type="button" id="incr_trans" class="btn mb-1" onClick="return getPTIForm('IT');">Increment & Transfer</button>
                        <button type="button" id="prom_trans" class="btn mb-1" onClick="return getPTIForm('PT');">Promotion & Transfer</button>
                        <button type="button" id="prom_trans_incr" class="btn mb-1" onClick="return getPTIForm('PTI');">Promotion, Transfer & Increment</button>
                     </div>
                     <div class=" col-lg-2 col-md-2 col-sm-6 col-xs-12 panel-title pull-right p-0">
                        <span style="float:right;">
                        <button onClick='javascript:location.href="increment_allrequest.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                        </span> 
                     </div>
                  </div>
                  <div class="panel-body p-0">
                     <!-- Body Starts Here -->  
                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                     
                     <form name="form" method="post" class="forms-sample" id="PTIForm">
                        <input type="hidden" name="form_type" value="I" id="form_type" />
                        <fieldset>
                           <legend>
                              <h5><b>Basic:</b></h5>
                           </legend>

                           <div class="form-row">

                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="ctc_field">
                                 <div class="form-group">
                                    <label for="ctc">CTC</label>                    					
                                    <input type="number" name="ctc" id="ctc" class="form-control" value= "<?php echo $result->inc_present_ctc; ?>" placeholder="CTC" autocomplete="off" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="increment_field">
                                 <div class="form-group">
                                    <label for="increment">Increment</label>
                                    <input type="text" name="increment" id="increment" class="form-control" placeholder="Increment" autocomplete="off" value="0" onkeyup="checkData();">	
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="present_ctc_field">
                                 <div class="form-group">
                                    <label for="present_ctc">Present CTC</label>
                                    <input type="number" name="present_ctc" id="present_ctc" class="form-control" placeholder="Present CTC" value= "<?php echo $result->inc_present_ctc;?>" readonly autocomplete="off">	
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="frmmnth_field">
                                 <div class="form-group">
                                    <label for="from_dt">From Month</label>
                                    <div class='input-group date' id='datetimepicker3'>
                                       <input type="text" name="frmmnth" id="frmmnth" class="form-control" placeholder="YYYY-MM" value= "" autocomplete="off">
                                       <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="frmdt_field" style="display: none;">
                                 <div class="form-group">
                                    <label for="from_dt">From Date</label>
                                    <div class='input-group date' id='datetimepicker2'>
                                       <input type="text" name="frmdt" id="frmdt" class="form-control" placeholder="YYYY-MM-DD" value= "" autocomplete="off">
                                       <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="pf_field">
                                 <div class="form-group">
                                    <label for="pf">PF Applicability</label>
                                    <input type="text" name="pf" id="pf" class="form-control"  value= "<?php echo $result->pf;?>" placeholder="PF Applicability" autocomplete="off" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="esi_field">
                                 <div class="form-group">
                                    <label for="esi">ESI Applicability </label>
                                    <input type="text" name="esi" id="esi" class="form-control"  value= "<?php  echo $result->esi;?>" placeholder="ESI Applicability" autocomplete="off" readonly>
                                    <!--<label id="esiblock" style="color:#31708f">ESI No : <span id="esimsg"><?php echo $dataesino;?></span></label>-->
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="consolidated_field">
                                 <div class="form-group">
                                    <label for="consolidated">Consolidated</label>
                                    <select name="consolidated" id="consolidated"  class="form-control">
                                       <?php   
                                          if(isset($result->consolidated_or_not) != '')
                                          {
                                          echo '<option value="'. $result->consolidated_or_not .'">'. $result->consolidated_or_not .'</option> ';?>
                                       <option value="">--Select--</option>
                                       <option value="Yes">Yes</option>
                                       <option value="No">No</option>
                                       <?php 
                                          }
                                          else {?>
                                       <option value="">--Select--</option>
                                       <option value="Yes">Yes</option>
                                       <option value="No">No</option>
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="basic_field">
                                 <div class="form-group">
                                    <label for="basic">BASIC</label>
                                    <input type="text" name="basic" id="basic" class="form-control"  value= "<?php echo $result->basic;?>" placeholder="BASIC" autocomplete="off" onkeypress="javascript: return isNumber(event);" >
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="hra_field">
                                 <div class="form-group">
                                    <label for="hra">HRA</label>
                                    <input type="text" name="hra" id="hra" class="form-control" value= "<?php echo $result->hra;?>" placeholder="HRA" autocomplete="off" onkeypress="javascript: return isNumber(event);">
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="ca_field">
                                 <div class="form-group">
                                    <label for="ca">CA</label>
                                    <input type="text" name="ca" id="ca" class="form-control" value= "<?php echo $result->ca;?>" placeholder="CA" autocomplete="off" onkeypress="javascript: return isNumber(event);">
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="ma_field">
                                 <div class="form-group">
                                    <label for="ma">MA</label>
                                    <input type="text" name="ma" id="ma" class="form-control" value= "<?php echo $result->ma;?>" placeholder="MA" autocomplete="off" onkeypress="javascript: return isNumber(event);">
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="gross_field">
                                 <div class="form-group">
                                    <label for="gross">Gross Salary</label>
                                    <input type="text" name="gross" id="gross" class="form-control" placeholder="Gross Pay" value= "<?php echo $result->gross;?>" style="background-color: lightgrey;color:black;" readonly> 
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="orgid_field" style="display: none;">
                                 <div class="form-group">
                                    <label for="organisation">From Organisation</label>
                                    <select name="orgid" id="orgid"  class="form-control" >
                                       <?php   
                                          if(isset($result->org_nm) !== ''){
                                          
                                          	 $grdqry = "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id` = '$result->org_nm' ";
                                          
                                              $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                              while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                              {
                                          
                                          
                                          
                                             echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->organisation .'</option> ';
                                          
                                             } ?>
                                       <option value="">--Select--</option>
                                       <?php
                                          $grdqry = "SELECT * FROM prj_organisation WHERE status='1' ";
                                          
                                          $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                          while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                          {
                                          
                                              echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->organisation .'</option> ';
                                          
                                          } 
                                          
                                          } else {?>
                                       <option value="">--Select--</option>
                                       <?php
                                          $grdqry = "SELECT * FROM prj_organisation WHERE status='1' ";
                                          
                                          $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                          while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                          {
                                          
                                              echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->organisation .'</option> ';
                                          
                                          } ?>	
                                       <?php }  ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="loc_type_field" style="display: none;">
                                 <div class="form-group">
                                    <label for="loc_type">Location Type</label>
                                    <select name="loc_type" id="loc_type"  class="form-control"  style="pointer-events: none;">
                                    <?php   
                                       if(isset($result->loc_type) != '')
                                       {
                                       echo '<option value="'. $result->loc_type .'">'. $result->loc_type .'</option> ';?>
                                    <?php 
                                       }
                                        ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="location_field" style="display: none;">
                                 <div class="form-group">
                                    <label for="Location">Location </label>
                                    <select name="location" id="location"  class="form-control">
                                       <?php   
                                          if(isset($result->location) !== ''){
                                              
                                              $grdqry = "SELECT * FROM hr_location WHERE status='1' AND `id` = '$result->location'";
                                          
                                              $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                              while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                              {
                                          
                                          
                                          
                                             echo '<option value="'. $result->location .'">'. $result->lname .'</option> ';?>
                                       <option value="">--Select--</option>
                                       <?php }?>      
                                       <option value="">--Select--</option>
                                       <?php
                                          $grdqry = "SELECT * FROM hr_location WHERE status='1' ";
                                          
                                          $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                          while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                          {
                                          
                                              echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->lname .'</option> ';
                                          
                                          } ?>
                                       <?php } else {?>
                                       <option value="">--Select--</option>
                                       <?php
                                          $grdqry = "SELECT * FROM hr_location WHERE status='1' ";
                                          
                                          $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                          while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                          {
                                          
                                              echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->lname .'</option> ';
                                          
                                          } ?>	
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="dept_field" style="display: none;">
                                 <div class="form-group">
                                    <label for="dept">Department</label>
                                    <select name="dept" id="dept"  class="form-control">
                                       <?php   
                                          if(isset($result->department) !== ''){
                                          
                                          
                                              $grdqry = "SELECT * FROM `hr_department` WHERE `status`='1' AND `id` = '$result->department' ";
                                          
                                              $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                              while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                              {
                                          
                                          
                                          
                                             echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';
                                           }?>
                                       <option value="">--Select--</option>
                                       <?php
                                          $grdqry = "SELECT * FROM hr_department WHERE status='1' ";
                                          
                                          $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                          while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                          {
                                          
                                              echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';
                                          
                                          } ?>
                                       <?php } else {?>
                                       <option value="">--Select--</option>
                                       <?php
                                          $grdqry = "SELECT * FROM hr_department WHERE status='1' ";
                                          
                                          $qry_exe2 = mysqli_query($con,$grdqry);
                                          
                                          while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                                          
                                          {
                                          
                                              echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';
                                          
                                          } ?>	
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="designtion_field" style="display: none;">
                                 <div class="form-group">
                                    <label for="designation">Designation</label>
                                    <input type="text" name="designtion" id="designtion" class="form-control" value= "<?php if(isset($result->designation) != ''){ echo $result->designation;} ?>" placeholder="Designation" autocomplete="off">
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="dept_head_field" style="display: none;">
                                 <div class="form-group">
                                    <label for="depthead">Department Head</label>
                                    <select name="dept_head" id="dept_head"  class="form-control" style="pointer-events: none;">
                                    <?php   
                                       if(isset($result->dept_head) !== ''){
                                       
                                       
                                       
                                          echo '<option value="'. $result->dhId  .'">'. $result->fullname .'</option> ';?>
                                    <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label>Comments</label>
                                    <textarea class="form-control" name="assign_msg" id="assign_msg" rows="3" style="resize: none;" required placeholder="Mention briefly why you want to Assign it"></textarea>                                    
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <center>
                                 <table class="salcomptbl">
                                    <tr>
                                       <td class="salcomp"><b>INCENTIVE</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="incentv" id="incentv" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="incentvyrly" id="incentvyrly" class="form-control" readonly>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="salcomp"><b>SPECIAL ALLOWANCES</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="spal" id="spal" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="spalyrly" id="spalyrly" class="form-control" readonly>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="salcomp"><b>GROSS SALARY</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="tblgross" id="tblgross" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="grossyrly" id="grossyrly" class="form-control" readonly>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td colspan="3" style="padding-top:5px;">
                                          <center><b style="color:red;"><u>DEDUCTIONS</u></b></center>
                                       </td>
                                    </tr>
                                    <br>	
                                    <tr>
                                       <td class="salcomp"><b>PF (EMPLOYEES CONTRIBUTION)</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="pfemp" id="pfemp" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="pfempyrly" id="pfempyrly" class="form-control" readonly>
                                       </td>
                                       <td><input type="text" name="pfempprcnt" id="pfempprcnt" class="form-control" readonly></td>
                                    </tr>
                                    <tr>
                                       <td class="salcomp"><b>PF (EMPLOYER CONTRIBUTION)</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="pfemplor" id="pfemplor" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="pfemploryrly" id="pfemploryrly" class="form-control" readonly>
                                       </td>
                                       <td><input type="text" name="pfemplrprcnt" id="pfemplrprcnt" class="form-control" readonly></td>
                                    </tr>
                                    <tr>
                                       <td class="salcomp"><b>ESI (EMPLOYEES CONTRIBUTION)</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="esiemp" id="esiemp" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="esiempyrly" id="esiempyrly" class="form-control" readonly>
                                       </td>
                                       <td><input type="text" name="esiempprcnt" id="esiempprcnt" class="form-control" readonly></td>
                                    </tr>
                                    <tr>
                                       <td class="salcomp"><b>ESI (EMPLOYER CONTRIBUTION)</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="esiemplor" id="esiemplor" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="esiemploryrly" id="esiemploryrly" class="form-control" readonly>
                                       </td>
                                       <td><input type="text" name="esiemplrprcnt" id="esiemplrprcnt" class="form-control" readonly></td>
                                    </tr>
                                    <tr>
                                       <!-- <td class="salcomp"><b>PROFESSIONAL TAX</b></td> -->
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="hidden" name="ptax" id="ptax" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="hidden" name="ptaxyrly" id="ptaxyrly" class="form-control" readonly>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="salcomp"><b>TOTAL DEDUCTIONS</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="ttldeductn" id="ttldeductn" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="ttldeductnyrly" id="ttldeductnyrly" class="form-control" readonly>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="salcomp"><b>NET SALARY PAYABLE</b></td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="ntsal" id="ntsal" class="form-control" readonly> 
                                       </td>
                                       <td class="salcomp" style="padding-top:5px;">
                                          <input type="text" name="ntsalyrly" id="ntsalyrly" class="form-control" readonly>
                                       </td>
                                    </tr>
                                 </table>
                              </center>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatedept"; } else { echo "assigndept" ;} ?>" id="assigndept"
                                 value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                           </div>
                        </fieldset>
                     </form>
                  </div>

               <p style="padding-top:20px;">&nbsp;</p>
               <?php
                  $assnid = $_GET['assignid'];
                  $typ11= $_GET['type'];
                  	if($typ11 == 'new'){
                       $chkqry = mysqli_query($con,"SELECT * FROM `hr_assignment_promotion_archive_new` WHERE `promo_new_emp_id` = '$assnid' AND `status` = '1'");
                  	} 
                     else if($typ11 == 'old'){
                  		$chkqry = mysqli_query($con,"SELECT * FROM `hr_assignment_promotion_archive_new` WHERE `employee_name` = '$assnid' AND `status` = '1'");	
                  	
                  	}
                  
                     $countdta = mysqli_num_rows($chkqry);
                  	if($countdta>0)
                  	{?>
               <fieldset>
                  <legend>
                     <h5><b>Previous Details:-</b></h5>
                  </legend>
                  <div class="panel-body">
                     <div class="table-responsive">
                        <table class="table table-bordered">
                           <thead>
                              <tr style="background-color:#a99595bd;">
                                 <th>#</th>
                                 <th>Employee Name</th>
                                 <th>From Date</th>
                                 <th>Department</th>
                                 <th>Designation</th>
                                 <th>Department Head</th>
                                 <th>Location</th>
                                 <th>Consolidated</th>
                                 <th>Organisation</th>
                                 <th>Increment</th>
                                 <th>Present CTC</th>
                                 <th>BASIC</th>
                                 <th>HRA</th>
                                 <th>CA</th>
                                 <th>MA</th>
                                 <th>PF</th>
                                 <th>ESI</th>
                                 <th>Gross</th>
                                 <th>Net Salary</th>
                                 <th>Status</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php 
                                 if($typ11 == 'new'){
                                   $olddataquery = mysqli_query($con , "SELECT y.*, a.`fullname`, c.`dept_name`, d.`lname`, o.`organisation` FROM `prj_organisation` o, `hr_department` c, `hr_location` d, `mstr_emp` a, `hr_assignment_promotion_archive_new` y WHERE y.`org_nm`=o.`id` AND y.`department`=c.`id` AND y.`dept_head` = a.`id` AND y.`location` = d.`id` AND y.`promo_new_emp_id` = '$assnid' AND y.`status` = '1' ORDER BY y.`id` DESC");    
                                 }
                                 else if($typ11 == 'old'){					  			
                                 $olddataquery = mysqli_query($con , "SELECT y.*, a.`fullname`, c.`dept_name`, d.`lname`, o.`organisation`  FROM `prj_organisation` o, `hr_department` c, `hr_location` d, `mstr_emp` a, `hr_assignment_promotion_archive_new` y WHERE y.`org_nm`=o.`id` AND y.`department`=c.`id` AND y.`dept_head` = a.`id` AND y.`location` = d.`id` AND y.`employee_name` = '$assnid' AND y.`status` = '1' ORDER BY y.`id` DESC");					  			
                                 }
                                 
                                 $i=1;
                                 while($row = mysqli_fetch_object($olddataquery))
                                 {?>                  
                              <tr>
                                 <td><?php echo $i; ?></td>
                                 <td>
                                    <?php
                                       if($typ11 == 'old'){			
                                       	$qry = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE id = '$row->employee_name'");
                                       }
                                       else if($typ11 == 'new'){
                                       	$qry = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE mstr_ref_id = '$row->promo_new_emp_id'");
                                       }
                                       $res = mysqli_fetch_object($qry);
                                       echo $res->fullname;  
                                       ?>
                                 </td>
                                 <td><?php echo $row->from_dt;  ?></td>
                                 <td><?php echo $row->dept_name;  ?></td>
                                 <td><?php echo $row->designation;  ?></td>
                                 <td> <?php echo $row->fullname;  ?></td>
                                 <td><?php echo $row->lname;  ?></td>
                                 <td> <?php echo $row->consolidated_or_not;  ?></td>
                                 <td><?php echo $row->organisation;?></td>
                                 <td>&#8377; <?php echo $row->inc_increment; ?></td>
                                 <td>&#8377; <?php echo $row->inc_present_ctc; ?></td>
                                 <td>&#8377; <?php echo $row->basic; ?></td>
                                 <td>&#8377; <?php echo $row->hra; ?></td>
                                 <td>&#8377; <?php echo $row->ca; ?></td>
                                 <td>&#8377; <?php echo $row->ma; ?></td>
                                 <td>&#8377; <?php echo $row->epf_emp + $row->epf_emr + $row->eps_emr;?></td>
                                 <td>&#8377; <?php echo $row->esi_emp + $row->esi_emr;?></td>
                                 <td>&#8377; <?php echo $row->gross; ?></td>
                                 <td>&#8377; <?php echo $row->net_sal; ?></td>
                                 <td><?php if($row->status_action == '1'){?> 
                                    <span class="text-success">Approved</span>
                                    <?php } else if($row->status_action == '6'){?>
                                    <span class="text-warning">Rejected</span>
                                    <?php } else{?>
                                    <span class="text-danger">Pending</span>
                                    <?php	}?>
                                 </td>
                              </tr>
                              <?php 
                                 $i++;
                                 } ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </fieldset>
               <?php 
                  }
                  else { ?>
               <fieldset>
                  <legend>
                     <h5><b>Previous Details:-</b></h5>
                  </legend>
                  <h4 style="color:red;"><b><i>No Previous Data has been Updated Yet!!! ll be Updated after Final Approval...</i></b></h4>
               </fieldset>
               <?php 
                  } ?>
               <!-- //Body Ends Here -->  
            </div>
         </div>
      </section>
   </div>
   <!-- /#page-wrapper -->
   <?php require_once('../new_footer.php'); ?>

