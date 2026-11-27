<?php //require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
if(isset($_POST['assigndept']))
{
	//echo "welcome";
	if(isset($_GET['assignid'])){
		$assgnid = $_GET['assignid'];
	}

	if(isset($_GET['type'])){
		$typ = $_GET['type'];
	}

	//$emp_name = mysqli_real_escape_string($con, $_POST['empname']);
	//$emp_code = mysqli_real_escape_string($con , $_POST['emp_code']);
	//$joining_dt = mysqli_real_escape_string($con , $_POST['joining_dt']);
	//$lv_start = mysqli_real_escape_string($con , $_POST['lv_start']);
	//$lv_balance = mysqli_real_escape_string($con , $_POST['lv_balance']);
	//$assgn_dtnm = mysqli_real_escape_string($con , $_POST['dtnm']);
	//$grade = mysqli_real_escape_string($con , $_POST['grade']);
	//$dept_id = mysqli_real_escape_string($con, $_POST['dept']);
	//$designtion = mysqli_real_escape_string($con, $_POST['designtion']); 
	//$dept_head = $_POST['dept_head'];
	//$location = $_POST['location'];

	$ctc = mysqli_real_escape_string($con, $_POST['ctc']);
	$conso = $_POST['consolidated'];
	$pf_applicability = $_POST['pf'];
	$esi_applicability = $_POST['esi'];
	$inc_last_status_hr = 'Pending';
	$inc_hr_apprv_rjctn_dt = '' ;
	$inc_final_status = 'Pending';
	$inc_last_updt_dt = date("Y-m-d");
	$inc_hr_apprv_rjctn_msg = '';
	$frm_dt = $_POST['frmdt'];
	$increment = mysqli_real_escape_string($con, $_POST['increment']);
	$current_sal = $_POST['present_ctc'];
	$inc_last_status_sadmin = '';
	$inc_sadmin_apprv_rjctn_dt = '';
	$inc_sadmin_apprv_rjctn_msg = '';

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
    $basic_yrly = ($basic * 12);
    $hra_yrly = ($hra*12);
    $ca_yrly = ($ca*12);
    $ma_yrly = ($ma*12);
    $gross_yrly = ($gross*12);

	if($typ=='new'){
		$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register_increment` SET `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `inc_last_status_hr` = '$inc_last_status_hr', `inc_last_updt_dt`='$inc_last_updt_dt', `inc_frm_dt`='$frm_dt', `inc_increment`='$increment', `inc_present_ctc`='$current_sal', `inc_final_status`='$inc_final_status', `inc_last_status_sadmin`='$inc_last_status_sadmin', `inc_hr_apprv_rjctn_msg`='$inc_hr_apprv_rjctn_msg', `inc_sadmin_apprv_rjctn_dt`='$inc_sadmin_apprv_rjctn_dt', `inc_sadmin_apprv_rjctn_msg`='$inc_sadmin_apprv_rjctn_msg', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$assgnid);
	
		if($upsql){
			$updateQuery = "UPDATE `hr_employee_service_register_increment` SET

											`inc_last_updt_dt` = NOW(),
											`inc_frm_dt` = NOW(),
											`basic` = '$basic', 
											`hra` = '$hra',
											`ca` = '$ca',
											`ma` = '$ma',
											`gross` = '$gross',
											`basic_yrly` = '$basic_yrly',
											`hra_yrly` = '$hra_yrly',
											`ca_yrly` = '$ca_yrly',
											`ma_yrly` = '$ma_yrly',
											`gross_yrly` = '$gross_yrly',

											`incentv_mnthly` = '$mnthly_incentv',
											`incentv_yrly` = '$incentvyrly',

											`spclalownc_mnthly` = '$spclalownc_mnthly',
											`spclalownc_yrly` = '$spclalownc_yrly',

											`pf_employee_mnthly` = '$pfemp_mnthly',
											`pf_employee_yrly` = '$pfemp_yrly',
											`pf_employee_per` = '$pfemp_percnt',

											`pf_employer_mnthly` = '$pfemplr_mnthly',
											`pf_employer_yrly` = '$pfemplr_yrly',
											`pf_employer_per` = '$pfemplr_percnt',

											`esi_employee_mnthly` = '$esi_emp_mnthly',
											`esi_employee_yrly` = '$esi_emp_yrly',
											`esi_employee_per` = '$esi_emp_per',

											`esi_employer_mnthly` = '$esi_emplr_mnthly',
											`esi_employer_yrly` = '$esi_emplr_yrly',
											`esi_employer_per` = 'esi_emplr_per',

											`ttldeduct_mnthly` = '$ttldeduct_mnthly',
											`ttldeduct_yrly` = '$ttldeduct_yrly',

											`ntsal_mnthly` = '$ntsal_mnthly',
											`ntsal_yrly` = '$ntsal_yrly'

										WHERE `ref_id`=".$assgnid;

			mysqli_query($con, $updateQuery);
		}
	}
	else if($typ == 'old'){
		$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register_increment` SET `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `inc_last_status_hr` = '$inc_last_status_hr', `inc_last_updt_dt`='$inc_last_updt_dt', `inc_frm_dt`='$frm_dt', `inc_increment`='$increment', `inc_present_ctc`='$current_sal', `inc_final_status`='$inc_final_status', `inc_last_status_sadmin`='$inc_last_status_sadmin', `inc_hr_apprv_rjctn_msg`='$inc_hr_apprv_rjctn_msg', `inc_sadmin_apprv_rjctn_dt`='$inc_sadmin_apprv_rjctn_dt', `inc_sadmin_apprv_rjctn_msg`='$inc_sadmin_apprv_rjctn_msg', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `emp_name`=".$assgnid);
	
		if($upsql){
		 $updateQuery = "UPDATE `hr_employee_service_register_increment` SET
											`inc_last_updt_dt` = NOW(),
											`inc_frm_dt` = NOW(),
											`basic` = '$basic', 
											`hra` = '$hra',
											`ca` = '$ca',
											`ma` = '$ma',
											`gross` = '$gross',
											`basic_yrly` = '$basic_yrly',
											`hra_yrly` = '$hra_yrly',
											`ca_yrly` = '$ca_yrly',
											`ma_yrly` = '$ma_yrly',
											`gross_yrly` = '$gross_yrly',

											`incentv_mnthly` = '$mnthly_incentv',
											`incentv_yrly` = '$incentvyrly',

											`spclalownc_mnthly` = '$spclalownc_mnthly',
											`spclalownc_yrly` = '$spclalownc_yrly',

											`pf_employee_mnthly` = '$pfemp_mnthly',
											`pf_employee_yrly` = '$pfemp_yrly',
											`pf_employee_per` = '$pfemp_percnt',

											`pf_employer_mnthly` = '$pfemplr_mnthly',
											`pf_employer_yrly` = '$pfemplr_yrly',
											`pf_employer_per` = '$pfemplr_percnt',

											`esi_employee_mnthly` = '$esi_emp_mnthly',
											`esi_employee_yrly` = '$esi_emp_yrly',
											`esi_employee_per` = '$esi_emp_per',

											`esi_employer_mnthly` = '$esi_emplr_mnthly',
											`esi_employer_yrly` = '$esi_emplr_yrly',
											`esi_employer_per` = 'esi_emplr_per',

											`ttldeduct_mnthly` = '$ttldeduct_mnthly',
											`ttldeduct_yrly` = '$ttldeduct_yrly',

											`ntsal_mnthly` = '$ntsal_mnthly',
											`ntsal_yrly` = '$ntsal_yrly'

										WHERE `emp_name`=".$assgnid;

			mysqli_query($con, $updateQuery);
		}
	}
  if($upsql){
	  $msg = "Increment Data Saved Successfully";
  }
} ?>

<?php
if(isset($_GET['assignid']))
{
	$assnid = $_GET['assignid'];
	$typ11= $_GET['type'];

	if($typ11 == 'new'){
		$qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.fullname FROM `hr_employee_service_register` x, `hr_location` z, `hr_department` d,`mstr_emp` f WHERE x.`location_id` = z.`id` AND x.`department_id` = d.`id` AND x.`dept_head`=f.`id` AND x.`ref_id`='$assnid'");
	}
	if($typ11 == 'old'){
		$qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.fullname FROM `hr_employee_service_register` x, `hr_location` z, `hr_department` d,`mstr_emp` f WHERE x.`location_id` = z.`id` AND x.`department_id` = d.`id` AND x.`dept_head`=f.`id` AND x.`emp_name`='$assnid'");
	}
	$result = mysqli_fetch_object($qry);
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Salary & Department :"; } else { echo "Assign Salary & Department :" ;} ?> : Suryam Group</title>

    <!-- Bootstrap Core CSS -->

    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->

    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->

    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->

    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->

    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->

    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

    <!--[if lt IE 9]>

    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

    <![endif]-->

        
    <!-- jQuery -->

    <script src="../js/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->

    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

    <!-- DATETIMEPICKER CDNs -->

    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- DATETIMEPICKER CDNs -->

    <link rel="shortcut icon" href="../images/favicon.png" />

    <!--Clock-->

    <script src="../js/clock.js" type="text/javascript"></script>

		<!--//Clock-->
		<script src="https://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
		<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>  

		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script>
			$(document).ready(function() { 
			  startclock ();
			});
		</script>

<script>
		  if ( window.history.replaceState ) {
		    window.history.replaceState( null, null, window.location.href );
		  }
		</script>
<script type="text/javascript">//serach option in select box
	   	$(document).ready(function ()
	   	{
	      /*$("#grade").selectize({
	        sortField: 'text'
	      });*/
        $("#dept").selectize({
          sortField: 'text'
      	});
		  	$('#dept_head').selectize({
	        sortField: 'text'
				});
		  	$('#location').selectize({
	        sortField: 'text'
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
  	});
	</script>

<script>
		function checkData()
		{
			var c = document.getElementById("ctc").value;
			var i = document.getElementById("increment").value;
			document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
			var x = document.getElementById("consolidated").value;

			//if(x == 'Yes'){
	    document.getElementById("pf").value = 'No';
	    document.getElementById("esi").value = 'No';
			//}
			//else {
			document.getElementById("pf").value = 'Yes';
		  //document.getElementById("esi").value = 'No';
			var y = document.getElementById("present_ctc").value;
			var g = document.getElementById("basic").value;

			$.ajax({
		    url:"get_gross_salary.php",
		    data:{consoidt:x, basic:g, ctc:y},
		    type:'POST',
		    success:function(response){
		    	console.log(response);
		      var resp = $.trim(response);
		      var str = resp;
		      var info = str.split("*");
		      document.getElementById("gross").value = info[0];

		      $('#tblgross').val(info[0]);
		      var yearlysal = parseFloat(info[0] * 12).toFixed(2);
		      $('#grossyrly').val(yearlysal);

		      $('#incentv').val(info[1]); //Incentive Amount
		      $('#incentvyrly').val(info[1] * 12); //Yearly Incentive Amount

		      $('#spal').val(info[2]); //Special Amount
		      var yearlyapclamnt = parseFloat(info[2] * 12).toFixed(2);
		      $('#spalyrly').val(yearlyapclamnt); //Yearly Special Amount

		      //document.getElementById("repo_person").value = empinfo[1];

		      $('#pfempprcnt').val(info[6]); //PF Employee Percentage
		      $('#pfemp').val(info[7]); //PF Employee Monthly Amount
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

		      $('#ttldeductn').val(info[20]); // TOTAL DEDUCTIONS
		      $('#ttldeductnyrly').val(info[21]); // TOTAL DEDUCTIONS Yearly

		      $('#ntsal').val(info[22]); // NET SALARY PAYABLE
		      $('#ntsalyrly').val(info[23]); // NET SALARY PAYABLE Yearly
		    }
		  });
		//}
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
			  //alert("Check data");
				var basic_val = document.getElementById("basic").value;
				document.getElementById("hra").value = basic_val/2;
			});
		});	
	</script>

	<!--script to auto calaulate hra which is half of basic....end....-->	
<script>
		$(document).ready(function(){
			$('#consolidated'). on('change', function() {
				//alert("hii");
				var x = document.getElementById("consolidated").value;
				//alert(x);
				//var y = document.getElementById("ctc").value;
				var c = document.getElementById("ctc").value;
				var i = document.getElementById("increment").value;
				document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
				var y = document.getElementById("present_ctc").value;
				var g = document.getElementById("basic").value;

				if(y != '' && g != ''){
					$.ajax({
	          url:"get_gross_salary.php",
	          data:{consoidt:x, basic:g, ctc:y},
	          type:'POST',
	          success:function(response) {
	            var resp = $.trim(response);
	            var str = resp;
	            var info = str.split("*");
	            document.getElementById("gross").value = info[0];

	            $('#tblgross').val(info[0]);
			      	var yearlysal = parseFloat(info[0] * 12).toFixed(2);
			      	$('#grossyrly').val(yearlysal);

			      	$('#incentv').val(info[1]); //Incentive Amount
		      		$('#incentvyrly').val(info[1] * 12); //Yearly Incentive Amount

		      		$('#spal').val(info[2]); //Special Amount
		      		var yearlyapclamnt = parseFloat(info[2] * 12).toFixed(2);
		      		$('#spalyrly').val(yearlyapclamnt); //Yearly Special Amount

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

				      $('#ttldeductn').val(info[20]); // TOTAL DEDUCTIONS
		      		$('#ttldeductnyrly').val(info[21]); // TOTAL DEDUCTIONS Yearly

		      		$('#ntsal').val(info[22]); // NET SALARY PAYABLE
		      		$('#ntsalyrly').val(info[23]); // NET SALARY PAYABLE Yearly

	          }
	        });
				} 
			});
		});
	</script>

<script>
	$(document).ready(function(){
		//function checkData(){
		$('#basic').keyup(function(){
			var x = document.getElementById("consolidated").value;
			var c = document.getElementById("ctc").value;
			var i = document.getElementById("increment").value;
			document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
			var y = document.getElementById("present_ctc").value;
			var g = document.getElementById("basic").value;

			if(x != '' && y != ''){
				$.ajax({
		      url:"get_gross_salary.php",
		      data:{consoidt:x, basic:g, ctc:y},
		      type:'POST',
		      success:function(response) {
		        var resp = $.trim(response);
		        var str = resp;
		        var info = str.split("*");
		        document.getElementById("gross").value = info[0];

		        $('#tblgross').val(info[0]);
		      	var yearlysal = parseFloat(info[0] * 12).toFixed(2);
		      	$('#grossyrly').val(yearlysal);


		      	$('#incentv').val(info[1]); //Incentive Amount
		      	$('#incentvyrly').val(info[1] * 12); //Yearly Incentive Amount

		      	$('#spal').val(info[2]); //Special Amount
		      	var yearlyapclamnt = parseFloat(info[2] * 12).toFixed(2);
		      	$('#spalyrly').val(yearlyapclamnt); //Yearly Special Amount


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

			      $('#ttldeductn').val(info[20]); // TOTAL DEDUCTIONS
		      	$('#ttldeductnyrly').val(info[21]); // TOTAL DEDUCTIONS Yearly

		      	$('#ntsal').val(info[22]); // NET SALARY PAYABLE
		      	$('#ntsalyrly').val(info[23]); // NET SALARY PAYABLE Yearly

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

			if(x != '' && y != ''){
				$.ajax({
		      url:"get_gross_salary.php",
		      data:{consoidt:x, basic:g, ctc:y, ca:CAvalue, ma:MAvalue, hra:HRAvalue},
		      type:'POST',
		      success:function(response) {
		        var resp = $.trim(response);
		        var str = resp;
		        var info = str.split("*");
		        document.getElementById("gross").value = info[0];

		        $('#tblgross').val(info[0]);
		      	var yearlysal = parseFloat(info[0] * 12).toFixed(2);
		      	$('#grossyrly').val(yearlysal);

		      	$('#incentv').val(info[1]); //Incentive Amount
		      	$('#incentvyrly').val(info[1] * 12); //Yearly Incentive Amount

		      	$('#spal').val(info[2]); //Special Amount
		      	var yearlyapclamnt = parseFloat(info[2] * 12).toFixed(2);
		      	$('#spalyrly').val(yearlyapclamnt); //Yearly Special Amount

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

			      $('#ttldeductn').val(info[20]); // TOTAL DEDUCTIONS
		      	$('#ttldeductnyrly').val(info[21]); // TOTAL DEDUCTIONS Yearly

		      	$('#ntsal').val(info[22]); // NET SALARY PAYABLE
		      	$('#ntsalyrly').val(info[23]); // NET SALARY PAYABLE Yearly
		      }
		    });
			} 
		});

	});
</script>

<script>
	$(document).ready(function(){
		$( "#assigndept" ).click(function() {	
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
	});
</script>

<script>
	/*$(document).ready(function(){
		//function checkData(){
		$('#ca').keyup(function(){
			var c = document.getElementById("ctc").value;
			var i = document.getElementById("increment").value;
			document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
			//alert (res);
			var x = document.getElementById("consolidated").value;
			//alert(x);
			if(x == 'Yes'){
		    document.getElementById("pf").value = 'No';
		    document.getElementById("esi").value = 'No';

		    $('#pfempprcnt').val(0); //PF Employee Percentage
      	$('#pfemp').val(0); //PF Employee Amount
      	$('#pfempyrly').val(0); //PF Employee Yearly Amount

      	$('#pfemplor').val(0); // PF EMPLOYER  Monthly Amount
      	$('#pfemploryrly').val(0); //PF EMPLOYER  Yearly Amount
      	$('#pfemplrprcnt').val(0); //PF EMPLOYER  Percentage
			}
			else if(x == 'No'){
				document.getElementById("pf").value = 'Yes';
		    //document.getElementById("esi").value = 'No';
				var y = document.getElementById("present_ctc").value;
				//alert(y);
				var g = document.getElementById("basic").value;
				//alert(g);

				$.ajax({
	        url:"increment_fetch_data.php",
	        data:{consoidt:x, basic:g, ctc:y},
	        type:'POST',
	        success:function(response) {
	          var resp = $.trim(response);
	          var str = resp;
	          var info = str.split("*");
	          document.getElementById("esi").value = info[0];
	          //document.getElementById("repo_person").value = empinfo[1];

	          $('#incentv').val(info[1]); //Incentive Amount
		      	$('#incentvyrly').val(info[1] * 12); //Yearly Incentive Amount

		      	$('#spal').val(info[2]); //Special Amount
		      	var yearlyapclamnt = parseFloat(info[2] * 12).toFixed(2);
		      	$('#spalyrly').val(yearlyapclamnt); //Yearly Special Amount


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

			      $('#ttldeductn').val(info[20]); // TOTAL DEDUCTIONS
		      	$('#ttldeductnyrly').val(info[21]); // TOTAL DEDUCTIONS Yearly


		      	$('#ntsal').val(info[22]); // NET SALARY PAYABLE
		      	$('#ntsalyrly').val(info[23]); // NET SALARY PAYABLE Yearly
	        }
	      });
			}
		});
	});*/
</script>

<script>
	/*$(document).ready(function(){
		//function checkData(){
		$('#basic').keyup(function(){
			var c = document.getElementById("ctc").value;
			var i = document.getElementById("increment").value;
			document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
			//alert (res);
			var x = document.getElementById("consolidated").value;
			//alert(x);
			if(x == 'Yes'){
		    document.getElementById("pf").value = 'No';
		    document.getElementById("esi").value = 'No';

		    $('#pfempprcnt').val(0); //PF Employee Percentage
      	$('#pfemp').val(0); //PF Employee Amount
      	$('#pfempyrly').val(0); //PF Employee Yearly Amount

      	$('#pfemplor').val(0); // PF EMPLOYER  Monthly Amount
      	$('#pfemploryrly').val(0); //PF EMPLOYER  Yearly Amount
      	$('#pfemplrprcnt').val(0); //PF EMPLOYER  Percentage
			}
			else if(x == 'No'){
				document.getElementById("pf").value = 'Yes';
    		//document.getElementById("esi").value = 'No';
				var y = document.getElementById("present_ctc").value;
				//alert(y);
				var g = document.getElementById("basic").value;
				//alert(g); 

				$.ajax({
          url:"increment_fetch_data.php",
          data:{consoidt:x, basic:g, ctc:y},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            var str = resp;
            var info = str.split("*");
            document.getElementById("esi").value = info[0];
            //document.getElementById("repo_person").value = empinfo[1];
            // alert(str);

            $('#incentv').val(info[1]); //Incentive Amount
		      	$('#incentvyrly').val(info[1] * 12); //Yearly Incentive Amount

		      	$('#spal').val(info[2]); //Special Amount
		      	var yearlyapclamnt = parseFloat(info[2] * 12).toFixed(2);
		      	$('#spalyrly').val(yearlyapclamnt); //Yearly Special Amount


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

			      $('#ttldeductn').val(info[20]); // TOTAL DEDUCTIONS
		      	$('#ttldeductnyrly').val(info[21]); // TOTAL DEDUCTIONS Yearly

		      	$('#ntsal').val(info[22]); // NET SALARY PAYABLE
		      	$('#ntsalyrly').val(info[23]); // NET SALARY PAYABLE Yearly
          }
        });
			}
		});
	});*/
</script>

<script>
	/*$(document).ready(function(){
		//function checkData(){
		$('#consolidated').on('change', function() {

			var c = document.getElementById("ctc").value;
			var i = document.getElementById("increment").value;
			document.getElementById("present_ctc").value = parseInt(c) + parseInt(i);
			var x = document.getElementById("consolidated").value;

			if(x == 'Yes'){
		    document.getElementById("pf").value = 'No';
		    document.getElementById("esi").value = 'No';

		    var grossamount = $('#gross').val();
		    $('#tblgross').val( parseFloat(grossamount).toFixed(2) );
			  var yearlysal = parseFloat( grossamount * 12 ).toFixed(2);
			  $('#grossyrly').val(yearlysal);

			  $('#pfempprcnt').val(0); //PF Employee Percentage
      	$('#pfemp').val(0); //PF Employee Amount
      	$('#pfempyrly').val(0); //PF Employee Yearly Amount

      	$('#pfemplor').val(0); // PF EMPLOYER  Monthly Amount
      	$('#pfemploryrly').val(0); //PF EMPLOYER  Yearly Amount
      	$('#pfemplrprcnt').val(0); //PF EMPLOYER  Percentage


      	$('#esiemp').val(0); // ESI Employee  Monthly Amount
	      $('#esiempyrly').val(0); //ESI Employee  Yearly Amount
	      $('#esiempprcnt').val(0); //ESI Employee  Percentage

	      $('#esiemplor').val(0); // ESI EMPLOYER  Monthly Amount
	      $('#esiemploryrly').val(0); //ESI EMPLOYER  Yearly Amount
	      $('#esiemplrprcnt').val(0); //ESI EMPLOYER  Percentage

	      $('#ttldeductn').val(0); // TOTAL DEDUCTIONS
		    $('#ttldeductnyrly').val(0); // TOTAL DEDUCTIONS Yearly

			}
			else if(x == 'No'){
				document.getElementById("pf").value = 'Yes';
		    //document.getElementById("esi").value = 'No';
				var y = document.getElementById("present_ctc").value;
				var g = document.getElementById("basic").value;

				$.ajax({
			    url:"increment_fetch_data.php",
			    data:{consoidt:x, basic:g, ctc:y},
			    type:'POST',
	        success:function(response) {
	        	var resp = $.trim(response);
	          var str = resp;
	          var info = str.split("*");
	          document.getElementById("esi").value = info[0];
	          //document.getElementById("repo_person").value = empinfo[1];

	          var grossamount = $('#gross').val();
				    $('#tblgross').val( parseFloat(grossamount).toFixed(2) );
					  var yearlysal = parseFloat( grossamount * 12 ).toFixed(2);
					  $('#grossyrly').val(yearlysal);

					  $('#incentv').val(info[1]); //Incentive Amount
		      	$('#incentvyrly').val(info[1] * 12); //Yearly Incentive Amount


		      	$('#spal').val(info[2]); //Special Amount
		      	var yearlyapclamnt = parseFloat(info[2] * 12).toFixed(2);
		      	$('#spalyrly').val(yearlyapclamnt); //Yearly Special Amount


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

			      $('#ttldeductn').val(info[20]); // TOTAL DEDUCTIONS
		      	$('#ttldeductnyrly').val(info[21]); // TOTAL DEDUCTIONS Yearly

		      	$('#ntsal').val(info[22]); // NET SALARY PAYABLE
		      	$('#ntsalyrly').val(info[23]); // NET SALARY PAYABLE Yearly

	        }
			  });
			}
		});
	});*/
</script>

<script>
	//Form field validation...
	$(document).ready(function(){
		$("#assigndept").click(function(){
		
			var increment = $("#increment").val();
      var frm_dt = $("#frmdt").val();
		
			var consolidated = $("#consolidated").val();
			var basic = $("#basic").val();
			var ca = $("#ca").val();
			var ma = $("#ma").val();
		
			if (increment == '') {
				$('#increment').css("border","1px solid #D3D3D3");
				$('#increment').css("border","2px solid #ec1313");
				alert("Enter Increment Amount");
				$('#increment').focus();
				return false;
			}	
	
			if (frm_dt == '') {
				$('#increment').css("border","1px solid #D3D3D3");
    		$('#frmdt').css("border","2px solid #ec1313");

				alert("Enter Increment Date");
				$('#frmdt').focus();
				return false;
    	}
	
			/*if (consolidated == ''){
			
		    $('#frmdt,#increment').css("border","1px solid #D3D3D3");

		    $('#consolidated').css("border","2px solid #ec1313");

			alert("Enter Consolidated or not");

			$('#consolidated').focus();

			return false;	
				
			}*/

			if (basic == ''){
		    $('#increment,#frmdt,#consolidated').css("border","1px solid #D3D3D3");
		    $('#basic').css("border","2px solid #ec1313");

				alert("Enter Basic Salary");
				$('#basic').focus();
				return false;	
			}
		
			if (ca == ''){
		    $('#increment,#frmdt,#consolidated,#basic').css("border","1px solid #D3D3D3");
		    $('#ca').css("border","2px solid #ec1313");

				alert("Enter CA Amount");
				$('#ca').focus();
				return false;	
			}
		
			if (ma == ''){
		    $('#increment,#frmdt,#consolidated,#basic,#ca').css("border","1px solid #D3D3D3");
		    $('#ma').css("border","2px solid #ec1313");
				alert("Enter MA Amount");
				$('#ma').focus();
				return false;	
			}
		});	
	});
</script>

<style>
.grd,.consolidt{
	visibility:hidden;
}
</style>
</head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
						  <?php require_once('../header.php'); // include Header Portion ?>    
						  <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
           	<?php 
						if($typ11 == 'new'){
							$a = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$assnid'");
						}
						else if($typ11 == 'old'){
							$a = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$assnid'");
						}
						$a1 = mysqli_fetch_object($a);
						$a2 = $a1->fullname;
						?>

            <div id="page-wrapper">
				 			<div class="row">
                <div class="col-lg-12">
                  <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Increment :"; } else { echo "Manage Increment :" ;} ?></h4>
                  <h4 class="page-header">Employee Name : <i><?php echo $a2;?></i></h4>
								</div>
              </div>
			   
                <!-- /.row -->
                <div class="row">
	                <!-- Body Starts Here -->  
									<span style="float:right;">
										<button onClick='javascript:location.href="increment_allrequest.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
									</span>					
									<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
										<form name="form" method="post" class="forms-sample">
											<fieldset>
                    		<legend><h5><b>Basic:</b></h5></legend>	
					
											  <div class="col-lg-12">
													<div class="col-lg-4">
														<div class="form-group">
                    					<label for="ctc">CTC</label>
                    					<!--<input type="number" name="ctc" id="ctc" class="form-control" value= "<?php //if(isset($result->total_ctc) != ''){ echo $result->total_ctc;} ?>" placeholder="CTC" autocomplete="off" readonly>-->
															<input type="number" name="ctc" id="ctc" class="form-control" value= "<?php if($result->inc_last_status_sadmin == 'Admin Approved'){ echo $result->inc_present_ctc;} else { echo $result->total_ctc; } ?>" placeholder="CTC" autocomplete="off" readonly>
														</div>
													</div>

													<div class="col-lg-4">
														<div class="form-group">
															<label for="increment">Increment</label>
															<input type="text" name="increment" id="increment" class="form-control" placeholder="Increment" autocomplete="off" onkeyup="checkData();">	
														</div>
													</div>

													<div class="col-lg-4">
                            <div class="form-group">
                              <label for="present_ctc">Present CTC</label>
															<input type="number" name="present_ctc" id="present_ctc" class="form-control" placeholder="Present CTC" readonly autocomplete="off">	
														</div>
                        	</div> 
					  						</div>
					  
                    		<div class="col-lg-12">
                        	<div class="col-lg-4">
                    				<div class="form-group">
                    					<label for="from_dt">From Date</label>
                    					<div class='input-group date' id='datetimepicker3'>
                                <input type="text" name="frmdt" id="frmdt" class="form-control" placeholder="YYYY-MM" value= "<?php if(isset($result->inc_frm_dt) != ''){ echo $result->inc_frm_dt;} ?>" autocomplete="off">
																<span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                              </div>
                    				</div>
                    			</div>
							
													<div class="col-lg-4">
		                    		<div class="form-group">
		                  				<label for="pf">PF Applicability</label>
		                  				<input type="text" name="pf" id="pf" class="form-control"  value= "<?php if($result->pf == ''){ if($result->consolidated_or_not == 'Yes'){echo 'No';} else if($result->consolidated_or_not == 'No'){ echo 'Yes';} else { echo '';} } else { echo $result->pf; } ?>" placeholder="PF Applicability" autocomplete="off" readonly>
		                    		</div>
                    			</div>

													<div class="col-lg-4">
	                    			<div class="form-group">
	                    				<label for="esi">ESI Applicability </label>

															<?php 
														  /*$qry = "SELECT * FROM `hr_mstr_sal_component` WHERE `grade` = '$result->grade_name'";
														  $exec_qry = mysqli_query($con, $qry);
														  $ftch = mysqli_fetch_object($exec_qry);*/
														   
														  $qrydta31 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI APPLICABLE UPTO'";
														  $qry_exc31 = mysqli_query($con, $qrydta31);
														  $fetch31 = mysqli_fetch_object($qry_exc31);
														  $amount_fr_esi = $fetch31->value;
														  
														  $qrydta = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYEE'";
														  $qry_exc = mysqli_query($con, $qrydta);
														  $fetch = mysqli_fetch_object($qry_exc);
														  $a = $fetch->value;
														  $b = $result->basic;
														  $c = round($b*($a/100), 2);
														  
														  $qrydta1 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPS'";
														  $qry_exc1 = mysqli_query($con, $qrydta1);
														  $fetch1 = mysqli_fetch_object($qry_exc1); 
														  $a1 = $fetch1->value;
														  $b1 = $result->basic;
														  $c1 = round($b1*($a1/100), 2);
														  
														  $qrydta2 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPF'";
														  $qry_exc2 = mysqli_query($con, $qrydta2);
														  $fetch2 = mysqli_fetch_object($qry_exc2); 
														  $a2 = $fetch2-> value;
														  $b2 = $result->basic;
														  $c2 = $b2*($a2/100);
										  
														  $fnl_sal = $result->total_ctc;
														  $c21 = $c1+$c2;
														  $sal1 = $fnl_sal-$c21;//for internal calculation
														  //gross calculation
														  $qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
														  $qry_exc4 = mysqli_query($con, $qrydta4);
														  $fetch4 = mysqli_fetch_object($qry_exc4);
														  $a4 = $fetch4->value;
														  $amnt_to_cal_gross = round($sal1*100/(100+$a4), 2);
														  if($amnt_to_cal_gross<=$amount_fr_esi){
															  $esi = 'Yes';

															  if(isset($_GET['assignid'])){
																	$assgnid = $_GET['assignid'];

																  $getsql = mysqli_query($con, "SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE `ref_id`='$assgnid' OR `emp_name`= '$assgnid'");
															  	$fetchdata = mysqli_fetch_object($getsql);

															  	$reffid = $fetchdata->ref_id;
															  	$empnameid = $fetchdata->emp_name;

															  	if($reffid==0){
															  		$getesino = mysqli_query($con, "SELECT statutory_esi_no FROM `hr_employee_service_register` WHERE `emp_name`= '$assgnid'");
															  		$fetchesino = mysqli_fetch_object($getesino);
															  		$dataesino = $fetchesino->statutory_esi_no;
															  	}
															  	if($reffid==$assgnid){
															  		$getesino = mysqli_query($con, "SELECT statutory_esi_no FROM `hr_employee_service_register` WHERE `ref_id`= '$assgnid'");
															  		$fetchesino = mysqli_fetch_object($getesino);
															  		$dataesino = $fetchesino->statutory_esi_no;
															  	}

															  	if($dataesino!="" || $dataesino!=null){
															  		$dataesino = $dataesino;
															  	}
															  	else{
															  		$dataesino = "Not Available";
															  	}
																}
														  }
														  else{
															  $esi = 'No';
														  }
															?>
	                    				<input type="text" name="esi" id="esi" class="form-control"  value= "<?php if($result->esi == ''){if($result->consolidated_or_not == 'Yes'){echo 'No';} else if($result->consolidated_or_not == 'No'){ echo $esi;} else { echo '';} } else { echo $result->esi; } ?>" placeholder="ESI Applicability" autocomplete="off" readonly>

	                    				<label id="esiblock" style="color:#31708f">ESI No : <span id="esimsg"><?php echo $dataesino;?></span></label>
	                    			</div>
	                        </div>
												</div>
					
												<div class="col-lg-12">
													<div class="col-lg-4">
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

													<!--<div class="form-group">
													<label for="grade">Grade</label>
														<select name="grade" id="grade"  class="form-control">

                              <?php   
                             	/* 
                             	if(isset($result->grade) !== ''){
                                echo '<option value="'. $result->grade .'">'. $result->grade_name .'</option> ';?>
                                <option value="">--Select--</option>

                              <?php
                              //$grdqry = "SELECT * FROM hr_mstr_grade WHERE status='1' ";

                              //$qry_exe2 = mysqli_query($con,$grdqry);

                              //while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))
                              //{
                                //echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->grade_name .'</option> ';
                              //} ?>
                              <?php }*/?> 
											
														</select>
													</div>-->
						
													<div class="col-lg-4">
		                    		<div class="form-group">
		                    			<label for="basic">BASIC</label>
		                    			<input type="text" name="basic" id="basic" class="form-control"  value= "<?php if(isset($result->basic) != ''){ echo $result->basic;} ?>" placeholder="BASIC" autocomplete="off" onkeypress="javascript: return isNumber(event);" >
		                    		</div>
							            </div>

													<div class="col-lg-4">
														<div class="form-group">
		                    			<label for="hra">HRA</label>
		                    			<input type="text" name="hra" id="hra" class="form-control" value= "<?php if(isset($result->hra) != ''){ echo $result->hra;} ?>" placeholder="HRA" autocomplete="off" onkeypress="javascript: return isNumber(event);">
							              </div>
							            </div>
                    		</div>

												<div class="col-lg-12">	
													<div class="col-lg-4">
														<div class="form-group">
															<label for="ca">CA</label>
															<input type="text" name="ca" id="ca" class="form-control" value= "<?php if(isset($result->ca) != ''){ echo $result->ca;} ?>" placeholder="CA" autocomplete="off" onkeypress="javascript: return isNumber(event);">
														</div>
													</div>
													<div class="col-lg-4">
														<div class="form-group">
														<label for="ma">MA</label>
														<input type="text" name="ma" id="ma" class="form-control" value= "<?php if(isset($result->ma) != ''){ echo $result->ma;} ?>" placeholder="MA" autocomplete="off" onkeypress="javascript: return isNumber(event);">
														</div>
													</div>

													<div class="col-lg-4">
														<div class="form-group">
															<label for="gross">Gross Salary</label>
															<input type="text" name="gross" id="gross" class="form-control" placeholder="Gross Pay" value= "<?php if(isset($result->gross) != ''){ echo $result->gross;} ?>" style="background-color: lightgrey;color:black;" readonly> 
														</div>
													</div>
												</div>

												<div class="col-lg-12">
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

															<tr><td colspan="3" style="padding-top:5px;"><center><b style="color:red;"><u>DEDUCTIONS</u></b></center></td></tr><br>	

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
												
							          <div class="col-lg-12">
													<input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatedept"; } else { echo "assigndept" ;} ?>" id="assigndept"
							              value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="float:right;">
							          </div>
				
											</fieldset> 
										</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
