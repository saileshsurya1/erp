<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
//$tyyp = $_GET['type'];
//echo $tyyp;
if(isset($_POST['assigndept'])){
//echo "welcome";

if(isset($_GET['assignid'])){
$assgnid= $_GET['assignid'];
}

if(isset($_GET['type'])){
$typ= $_GET['type'];
}
//$emp_name = mysqli_real_escape_string($con, $_POST['empname']);
$emp_code = mysqli_real_escape_string($con , $_POST['emp_code']);
$joining_dt = mysqli_real_escape_string($con , $_POST['joining_dt']);
$lv_start = mysqli_real_escape_string($con , $_POST['lv_start']);
$lv_balance = mysqli_real_escape_string($con , $_POST['lv_balance']);
$assgn_dtnm = mysqli_real_escape_string($con , $_POST['dtnm']);
//$grade = mysqli_real_escape_string($con , $_POST['grade']);
$dept_id = mysqli_real_escape_string($con, $_POST['dept']);
$designtion = mysqli_real_escape_string($con, $_POST['designtion']); 
$dept_head = $_POST['dept_head'];
$location = $_POST['location'];
$ctc = mysqli_real_escape_string($con, $_POST['ctc']);
$conso = $_POST['consolidated'];
$pf_applicability = $_POST['pf'];
$esi_applicability = $_POST['esi'];
$apprv_rcnt_status = 'Pending';
$apprv_rcnt_dt = '';
$last_updated_dt = date("Y-m-d");
$apprv_rejct_msg = '';

//fetch department and vertical head from master
$gt_vhead = mysqli_query($con,"SELECT `vertical_head` FROM `hr_department` WHERE `id`='$dept_id'");
$gt_vhead_ftch = mysqli_fetch_object($gt_vhead);
$gt_vhead_result = $gt_vhead_ftch->vertical_head;
//fetch department and vertical head from master

//update basic,hra,ca,ma...start....
$basic = $_POST['basic'];
$hra = $_POST['hra'];
$ca = $_POST['ca'];
$ma = $_POST['ma'];
$gross = $_POST['gross'];
//update basic,hra,ca,ma...end......

//insertion into archive table
/*$sql1 = mysqli_query("SELECT `ref_id` FROM hr_employee_service_register_demo WHERE id='$assgnid'");
	  $res1 = mysqli_fetch_object($sql1);
	  if($res1->ref_id != 0){
		$sql2 = mysqli_query ("INSERT INTO hr_assignment_leave_archive (row_id, employee_name, joining_date, emp_code, leave_strt_dt, leave_balance, entry_date, recent_apprv_status, apprv_rcnt_date, grade, department, designation, dept_head, location, ctc, consolidated_or_not, pf_applicability, esi_applicability, created_on, status, last_updated_date)
		SELECT  id, (SELECT `id` FROM `mstr_emp` WHERE `mstr_ref_id`='$res1->ref_id'), date_of_joining, employee_id, lv_start_dt, lv_blnc, entrydt, apprv_rcnt_status, apprv_rcnt_dt, grade, department_id, position, dept_head, location_id, total_ctc, consolidated_or_not, pf, esi, 'date(Y-m-d h:i:s)', '1', last_updated_dt 
		FROM    hr_employee_service_register_demo
		WHERE   id = '$assgnid'"); 
		$qry_exec1 = mysqli_query($con,$sql2);
	  }
	  else {
		$sql3 = mysqli_query ("INSERT INTO hr_assignment_leave_archive (row_id, employee_name, joining_date, emp_code, leave_strt_dt, leave_balance, entry_date, recent_apprv_status, apprv_rcnt_date, grade, department, designation, dept_head, location, ctc, consolidated_or_not, pf_applicability, esi_applicability, created_on, status, last_updated_date)
		SELECT  id, emp_name, date_of_joining, employee_id, lv_start_dt, lv_blnc, entrydt, apprv_rcnt_status, apprv_rcnt_dt, grade, department_id, position, dept_head, location_id, total_ctc, consolidated_or_not, pf, esi, 'date(Y-m-d h:i:s)', '1', last_updated_dt 
		FROM    hr_employee_service_register_demo
		WHERE   id = '$assgnid'");   
	  }*/
//insertion into archive table..add basic, hra,ca,ma
if($typ == 'new'){
$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register_demo` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rejct_msg', `vrticl_hd`='$gt_vhead_result', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross' WHERE `ref_id`=".$assgnid );
if($upsql){
$upsql21= mysqli_query($con, "UPDATE `hr_employee_service_register` SET `last_updated_dt`='$last_updated_dt' WHERE `ref_id`=".$assgnid);	
}
}
else if($typ == 'old'){
$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register_demo` SET `employee_id`= '$emp_code', `date_of_joining`= '$joining_dt', `lv_start_dt`= '$lv_start', `lv_blnc`= '$lv_balance', `entrydt`= '$assgn_dtnm', `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `total_ctc`='$ctc', `consolidated_or_not`='$conso', `pf`='$pf_applicability', `esi`='$esi_applicability', `apprv_rcnt_status` = '$apprv_rcnt_status', `last_updated_dt`='$last_updated_dt', `apprv_rejct_msg`='$apprv_rejct_msg', `vrticl_hd`='$gt_vhead_result', `basic`='$basic', `hra`='$hra', `ca`='$ca', `ma`='$ma', `gross`='$gross'  WHERE `emp_name`=".$assgnid );	
if($upsql){
$upsql21= mysqli_query($con, "UPDATE `hr_employee_service_register` SET `last_updated_dt`='$last_updated_dt' WHERE `emp_name`=".$assgnid);	
}
}
  if($upsql){
	  
	  $msg ="Assigned Successfully";
	  
    }

}
?>

<?php
if(isset($_GET['assignid'])){

$assnid = $_GET['assignid'];

$typ11= $_GET['type'];

if($typ11 == "new"){	
//echo "hi"
$qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.`fullname` FROM `hr_employee_service_register` x, `hr_location` z, `hr_department` d,`mstr_emp` f WHERE x.`location_id` = z.`id` AND x.`department_id` = d.`id` AND x.`dept_head`=f.`id` AND x.`ref_id` = '$assnid'");
}
else if($typ11 == "old"){
	//echo "hellooo";
$qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.`fullname` FROM `hr_employee_service_register` x, `hr_location` z, `hr_department` d,`mstr_emp` f WHERE x.`location_id` = z.`id` AND x.`department_id` = d.`id` AND x.`dept_head`=f.`id` AND x.`emp_name` = '$assnid'");	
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
})
</script>

<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>

 <script type="text/javascript">//serach option in select box


   $(document).ready(function () {
      //$("#grade").selectize({
          //sortField: 'text'
      //});
        /*$("#dept").selectize({
          sortField: 'text'
      });*/
	  /*$('#dept_head').selectize({
          sortField: 'text'
			});*/
	  /*$('#location').selectize({
          sortField: 'text'
			});	*/	
  });


</script>
<script>

   $(function () {

    $('#datetimepicker2,#datetimepicker3').datetimepicker({

      format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
      

    });

  });

</script>


<script>

$(document).ready(function() {
$("#joining_dt").datepicker({
    dateFormat: 'yy-mm-dd',
onSelect: function (dateText, inst)
    {
        //alert(dateText); 
		var d = dateText;
		//alert(d);
		document.getElementById("lv_start").value =  moment(d).add(90, 'days').format('YYYY-MM-DD');
		//close();
		}
   
});
});
 //new Date(startDate.getTime() + day);moment().add(15,'days').format('DD-MM-YYYY')

</script>
<script>
function myFunction() {
	var x = document.getElementById("consolidated").value;
	//alert(x);
	if(x == 'Yes'){
    document.getElementById("pf").value = 'No';
    document.getElementById("esi").value = 'No';
	}
	else if(x == 'No'){
	document.getElementById("pf").value = 'Yes';
    //document.getElementById("esi").value = 'No';
	var y = document.getElementById("ctc").value;
	var g = document.getElementById("basic").value;
	//alert(g); 
	$.ajax({

          url:"fetch_data.php",

          data:{consoidt:x, basic:g, ctc:y},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var info = str.split("*");

           

            document.getElementById("esi").value = info[0];

            //document.getElementById("repo_person").value = empinfo[1];

              // alert(str);

          }

        });
	
	}
}
</script>	
<script>
function checkData(){
	//var x = document.getElementById("ctc").value;
	var x = document.getElementById("consolidated").value;
	var y = document.getElementById("ctc").value;
	var g = document.getElementById("basic").value;
	if(x == 'No'){
		$.ajax({

          url:"fetch_data.php",

          data:{consoidt:x, basic:g, ctc:y},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var info = str.split("*");

           

            document.getElementById("esi").value = info[0];

            //document.getElementById("repo_person").value = empinfo[1];

              // alert(str);

          }

        });
	}
}
</script>
<script>
function checkDatagrd(){
	//alert("hii");
	var x = document.getElementById("consolidated").value;
	var y = document.getElementById("ctc").value;
	var g = document.getElementById("basic").value;
	if(x == 'No'){
		$.ajax({

          url:"fetch_data.php",

          data:{consoidt:x, basic:g, ctc:y},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var info = str.split("*");

           

            document.getElementById("esi").value = info[0];

            //document.getElementById("repo_person").value = empinfo[1];

              // alert(str);

          }

        });
	}
}
//}
</script>
<script>
function myFunctionn() {
	var x = document.getElementById("dept").value;
	//var y = document.getElementById("emp_nm").value;
	//alert(x);
	$.ajax({
		
          url:"fetch_depthead_promotion.php",

          data:{dept:x},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var info = str.split('*');

           

            document.getElementById("dept_head").value = info[0];

            //document.getElementById("repo_person").value = empinfo[1];

              //alert(str);

          }

        });
	
	}
</script>

<script>
function isNumber(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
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
	$( "#assigndept" ).click(function() {	
		var a = document.getElementById("consolidated").value;
		if(a == ''){
			alert("Please enter consolidated or not");
			$("#consolidated").focus();
			return false;
		}else{
			return true;
		}
	});
});
</script>

<script>
$(document).ready(function(){
//function checkData(){
	$("#ctc").keyup(function(){
		//alert("hello");
	var x = document.getElementById("consolidated").value;
	//alert(x);
	var y = document.getElementById("ctc").value;
	var g = document.getElementById("basic").value;
	if(x != '' && g != ''){
		$.ajax({

          url:"get_gross_salary.php",

          data:{consoidt:x, basic:g, ctc:y},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var info = str.split("*");

           

            document.getElementById("gross").value = info[0];

            //document.getElementById("repo_person").value = empinfo[1];

              // alert(str);

          }

        });
	} 
//}
});
});
</script>
	
<script>
	$(document).ready(function(){
	$('#consolidated'). on('change', function() {
	var x = document.getElementById("consolidated").value;
	//alert(x);
	var y = document.getElementById("ctc").value;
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
		//alert("hello");
	var x = document.getElementById("consolidated").value;
	//alert(x);
	var y = document.getElementById("ctc").value;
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

          }

        });
	} 
	
});
});
</script>

<script>
//field validation start.....
$(document).ready(function(){
	$("#assigndept").click(function(){
		//alert("Hello world");
		var emp_nm =$("#empname").val();

        var emp_code = $("#emp_code").val();
		
		var joining_dt = $("#joining_dt").val();
		
		var lv_strt_dt = $("#lv_start").val();
		
		var lv_blnc = $("#lv_balance").val();
		
		var from_date = $("#dtnm").val();
		
		var dept = $("#dept").val();
		
		var designation = $("#designtion").val();
		
		var dept_head = $("#dept_head").val();
		
		var location = $("#location").val();
		
		var ctc = $("#ctc").val();
		
		var basic = $("#basic").val();
		
		var hra = $("#hra").val();
		
		var ca = $("#ca").val();
		
		var ma = $("#ma").val();
		
		var gross = $("#gross").val();
		
		var consolidated = $("#consolidated").val();
		
		var pf = $("#pf").val();
		
		var esi = $("#esi").val();
		//return false;
		
	if (emp_nm == '') {

	$('#empname').css("border","1px solid #D3D3D3");

	$('#empname').css("border","2px solid #ec1313");

	alert("Employee Name Field has No Value!");

	$('#empname').focus();

	return false;

	}
   
   /*if (emp_code == '') {

	$('#empname').css("border","1px solid #D3D3D3");

	$('#emp_code').css("border","2px solid #ec1313");

	alert("Employee Code Field has No Value!");

	$('#emp_code').focus();

	return false;

	}*/
	
	if (joining_dt == '') {

	$('#empname,#emp_code').css("border","1px solid #D3D3D3");

	$('#joining_dt').css("border","2px solid #ec1313");

	alert("Joining Date Field has No Value!");

	$('#joining_dt').focus();

	return false;

	}
	
	if (lv_strt_dt == '') {

	$('#empname,#emp_code,#joining_dt').css("border","1px solid #D3D3D3");

	$('#lv_start').css("border","2px solid #ec1313");

	alert("Leave Start Date has No Value!");

	$('#lv_start').focus();

	return false;

	}
	
	if (lv_blnc == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start').css("border","1px solid #D3D3D3");

	$('#lv_balance').css("border","2px solid #ec1313");

	alert("Enter Leave Balance!");

	$('#lv_balance').focus();

	return false;

	}
	
	if (from_date == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance').css("border","1px solid #D3D3D3");

	$('#dtnm').css("border","2px solid #ec1313");

	alert("Enter Date Till Which the Leave Balance is being Added!");

	$('#dtnm').focus();

	return false;

	}
	
	if (dept == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm').css("border","1px solid #D3D3D3");

	$('#dept').css("border","2px solid #ec1313");

	alert("Department Field is Empty!");

	$('#dept').focus();

	return false;

	}
	
	if (designation == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept').css("border","1px solid #D3D3D3");

	$('#designtion').css("border","2px solid #ec1313");

	alert("Designation Field is Empty!");

	$('#designtion').focus();

	return false;

	}
	
	if (dept_head == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion').css("border","1px solid #D3D3D3");

	$('#dept_head').css("border","2px solid #ec1313");

	alert("Department Head Field is Empty!");

	$('#dept_head').focus();

	return false;

	}
	
	if (location == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head').css("border","1px solid #D3D3D3");

	$('#location').css("border","2px solid #ec1313");

	alert("Location Field is Empty!");

	$('#location').focus();

	return false;

	}
	
	if (ctc == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location').css("border","1px solid #D3D3D3");

	$('#ctc').css("border","2px solid #ec1313");

	alert("CTC Field is Empty!");

	$('#ctc').focus();

	return false;

	}
	
	if (basic == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location,#ctc').css("border","1px solid #D3D3D3");

	$('#basic').css("border","2px solid #ec1313");

	alert("Basic Field is Empty!");

	$('#basic').focus();

	return false;

	}
	
	if (hra == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location,#ctc,#basic').css("border","1px solid #D3D3D3");

	$('#hra').css("border","2px solid #ec1313");

	alert("HRA Field is Empty!");

	$('#hra').focus();

	return false;

	}
	
	if (ca == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location,#ctc,#basic,#hra').css("border","1px solid #D3D3D3");

	$('#ca').css("border","2px solid #ec1313");

	alert("CA Field is Empty!");

	$('#ca').focus();

	return false;

	}
	
	if (ma == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location,#ctc,#basic,#hra,#ca').css("border","1px solid #D3D3D3");

	$('#ma').css("border","2px solid #ec1313");

	alert("MA Field is Empty!");

	$('#ma').focus();

	return false;

	}
	
	if (gross == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location,#ctc,#basic,#hra,#ca,#ma').css("border","1px solid #D3D3D3");

	$('#gross').css("border","2px solid #ec1313");

	alert("Gross Field is Empty!");

	$('#gross').focus();

	return false;

	}
	
	/*if (consolidated == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location,#ctc,#basic,#hra,#ca,#ma,#gross').css("border","1px solid #D3D3D3");

	$('#consolidated').css("border","2px solid #ec1313");

	alert("Choose Consolidated or Not!");

	$('#consolidated').focus();

	return false;

	}*/
	
	if (pf == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location,#ctc,#basic,#hra,#ca,#ma,#gross,#consolidated').css("border","1px solid #D3D3D3");

	$('#pf').css("border","2px solid #ec1313");

	alert("PF Field is Empty!");

	$('#pf').focus();

	return false;

	}
	
	if (esi == '') {

	$('#empname,#emp_code,#joining_dt,#lv_start,#lv_balance,#dtnm,#dept,#designtion,#dept_head,#location,#ctc,#basic,#hra,#ca,#ma,#gross,#consolidated,#pf').css("border","1px solid #D3D3D3");

	$('#esi').css("border","2px solid #ec1313");

	alert("ESI Field is Empty!");

	$('#esi').focus();

	return false;

	}
	
	});
});	
//field validation end.......
</script>

	</head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Leave Assignment :"; } else { echo "Leave Assignment :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="assign_leave_allrequest.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Basic:</b></h5></legend>	
					<div class="col-lg-12">

                    		<div class="col-lg-4">

                    			<div class="form-group">

                    				<label for="Emp_name">Employee Name </label>

                    				<select name="empname" id="empname" class="form-control" readonly>
									
									<?php
									
                                          //if(isset($_GET['assignid'])){
										   if($result->ref_id != 0){
											   $qry1 = mysqli_query($con,"SELECT `id`, `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$result->ref_id'");
											   $qry_res = mysqli_fetch_object($qry1);
                                            echo '<option value="'.$qry_res->id.'">'.$qry_res->fullname. '</option>';
                                          } else {
											 $qry2 = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$result->emp_name'");
											   $qry_res2 = mysqli_fetch_object($qry2);
                                            echo '<option value="'.$result->emp_name.'">'.$qry_res2->fullname. '</option>'; 
										  }
									//}
                                         ?>


                                    </select> 

                    			</div>

                    		</div>
							
							<div class="col-lg-4">

                    		<div class="form-group">

                    				<label for="emp_code">Employee Code </label>

                    				<input type="text" name="emp_code" id="emp_code" class="form-control" value= "<?php if(isset($result->employee_id) != ''){ echo $result->employee_id;} ?>" placeholder="Employee Code" autocomplete="off" readonly="">
									
							</div>

                    		</div>
							
							<div class="col-lg-4">

                    		<div class="form-group">

                    				<label for="joining_date">Joining Date </label>
									
									<div class='input-group'>
										<div class="input-group-addon">
										 <i class="fa fa-calendar">
										 </i>
										</div>
										<input type="text" name="joining_dt" id="joining_dt" class="form-control dtfrmt" placeholder="YYYY-MM-DD" value= "<?php if(isset($result->date_of_joining) != ''){ echo $result->date_of_joining;} ?>"  autocomplete="off">
									</div>
									
									<!--<div class='input-group date' id='datetimepicker1'>

                                        <input type="text" name="joining_dt" id="joining_dt" class="form-control jdt " placeholder="YYYY-MM-DD"  value= "<?php //if(isset($result->date_of_joining) != ''){ echo $result->date_of_joining;} ?>" autocomplete="off">
										
										<span class="input-group-addon">

                                            <span class="glyphicon glyphicon-calendar"></span>

                                        </span>

                                    </div>-->

                    		</div>

                    		</div>
                    		

                    </div>
                           
                    <div class="col-lg-12">

                            <div class="col-lg-4">
								<div class="form-group">
                                    <label for="leave start">Leave Start</label>
										<div class='input-group date' id='datetimepicker2'>

										<input type="text" name="lv_start" id="lv_start" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($result->lv_start_dt) != '0000-00-00'){ echo $result->lv_start_dt;} else {echo date ("Y-m-d", strtotime ($result->date_of_joining ."+90 days"));} ?>" autocomplete="off" readonly>
										
										<span class="input-group-addon">

											<span class="glyphicon glyphicon-calendar"></span>

										</span>

										</div>
                                </div>

                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">

                                    <label for="leave_balance">Leave Balance</label>

                                    <input type="text" name="lv_balance" id="lv_balance" class="form-control" value= "<?php if(isset($result->lv_blnc) != ''){ echo $result->lv_blnc;} ?>" placeholder="Leave Balance" autocomplete="off">


                                </div>
                            </div> 
							
							<div class="col-lg-4">
                                <div class="form-group">

                                    <label for="datefield">Date</label>

                                    <div class='input-group date' id='datetimepicker3'>

                                        <input type="text" name="dtnm" id="dtnm" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($result->entrydt) != ''){ echo $result->entrydt;} ?>" autocomplete="off">
										
										<span class="input-group-addon">

                                            <span class="glyphicon glyphicon-calendar"></span>

                                        </span>

                                    </div>

                                </div>
                            </div>    

                    </div> 
					  
					  <div class="col-lg-12">
						<!--<div class="col-lg-4">
							<div class="form-group">
							<label for="grade">Grade</label>
								<select name="grade" id="grade"  class="form-control" onchange="checkDatagrd();">

                                            <?php   

                                            if(isset($result->grade) !== ''){



                                               echo '<option value="'. $result->grade .'">'. $result->grade_name .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $grdqry = "SELECT * FROM hr_mstr_grade WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->grade_name .'</option> ';

                                                } ?>
                                     
                                            <?php } else {?>
											<option value="">--Select--</option>
											<?php

                                                $grdqry = "SELECT * FROM hr_mstr_grade WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->grade_name .'</option> ';

                                                } ?>	
											<?php } ?>
									</select>
							</div>
						</div>-->
						<div class="col-lg-4">
							<div class="form-group">
								<label for="dept">Department</label>
									
								<select name="dept" id="dept" class="form-control"  readonly onchange="myFunctionn()">

                                            <?php   

                                            if(isset($result->department_id) !== ''){



                                               echo '<option value="'. $result->department_id .'">'. $result->dept_name .'</option> ';?>
                                               <!--<option value="">--Select--</option>-->

                                            <?php

                                                /*$grdqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';

                                                } */?>
                                     
                                            <?php } //else {?>
											<!--<option value="">--Select--</option>-->
											<?php

                                                /*$grdqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';

                                                } ?>	
											<?php }*/ ?>
									</select>
							</div>
						</div>
						<div class="col-lg-4">
                            <div class="form-group">

                                <label for="designation">Designation</label>

                                <input type="text" name="designtion" id="designtion" readonly class="form-control" value= "<?php if(isset($result->position) != ''){ echo $result->position;} ?>" placeholder="Designation" autocomplete="off">

							</div>
                        </div> 
						<div class="col-lg-4">
                                <div class="form-group">

                                <label for="depthead">Department Head</label>
									
								<select name="dept_head" id="dept_head"  class="form-control" readonly>

                                            <?php   

                                            if(isset($result->dept_head) !== ''){



                                               echo '<option value="'. $result->dept_head .'">'. $result->fullname .'</option> ';?>
                                               <!--<option value="">--Select--</option>-->

                                            <?php

                                                /*$grdqry = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->fullname .'</option> ';

                                                } */?>
                                     
                                            <?php } //else {?>
											<!--<option value="">--Select--</option>-->
											<?php

                                                /*$grdqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';

                                                } ?>	
											<?php } */?>
								</select>


                                </div>
                        </div>
					</div>
					  
                      <div class="col-lg-12">
                          
                            <div class="col-lg-4">
                                <div class="form-group">

                                    <label for="Location">Location </label>

                    				<select name="location" id="location"  class="form-control" readonly>

                                            <?php   

                                            if(isset($result->location_id) !== ''){



                                               echo '<option value="'. $result->location_id .'">'. $result->lname .'</option> ';?>
                                               <!--<option value="">--Select--</option>-->

                                            <?php

                                                /*$grdqry = "SELECT * FROM hr_location WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->lname .'</option> ';

                                                } */?>
                                     
                                            <?php } //else {?>
											<!--<option value="">--Select--</option>-->
											<?php

                                                /*$grdqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';

                                                } ?>	
											<?php }*/ ?>
									</select>


                                </div>
                            </div> 
							<div class="col-lg-4">

                    			<div class="form-group">

                    				<label for="ctc">CTC</label>

                    				<input type="text" name="ctc" id="ctc" class="form-control" readonly value= "<?php if(isset($result->total_ctc) != ''){ echo $result->total_ctc;} ?>" placeholder="CTC" autocomplete="off" onkeyup="checkData();" onkeypress="javascript: return isNumber(event);">

                    			</div>

                    		</div>
							
							<div class="col-lg-4">

                    			<div class="form-group">

                    				<label for="basic">BASIC</label>

                    				<input type="text" name="basic" id="basic" class="form-control" readonly value= "<?php if(isset($result->basic) != ''){ echo $result->basic;} ?>" placeholder="BASIC" autocomplete="off" onkeypress="javascript: return isNumber(event);" onkeyup="checkDatagrd();">

                    			</div>

                    		</div>

                      </div> 
					  
					  <div class="col-lg-12">
						<div class="col-lg-4">
							<div class="form-group">

                    			<label for="hra">HRA</label>

                    			<input type="text" name="hra" id="hra" class="form-control" readonly value= "<?php if(isset($result->hra) != ''){ echo $result->hra;} ?>" placeholder="HRA" autocomplete="off" readonly onkeypress="javascript: return isNumber(event);">

                    		</div>

                    	</div>
						<div class="col-lg-4">
							<div class="form-group">

                    			<label for="ca">CA</label>

                    			<input type="text" name="ca" id="ca" class="form-control" readonly value= "<?php if(isset($result->ca) != ''){ echo $result->ca;} ?>" placeholder="CA" autocomplete="off" onkeypress="javascript: return isNumber(event);">

                    		</div>
						</div>
						
						<div class="col-lg-4">
							<div class="form-group">

                    			<label for="ma">MA</label>

                    			<input type="text" name="ma" id="ma" class="form-control" readonly value= "<?php if(isset($result->ma) != ''){ echo $result->ma;} ?>" placeholder="MA" autocomplete="off" onkeypress="javascript: return isNumber(event);">

                    		</div>

                    	</div>
					  </div>
                      
					  <div class="col-lg-12">
					       <div class="col-lg-3">
								<div class="form-group">
									<label for="gross">Gross Salary</label>
									<input type="text" name="gross" id="gross" class="form-control" readonly placeholder="Gross Pay" value="<?php if(isset($result->gross) != ''){ echo $result->gross; } ?>" required style="background-color: lightgrey;color:black;" readonly> 
								</div>
							</div>

                    		<div class="col-lg-3">

                    			<div class="form-group">

                    				<label for="consolidated">Consolidated</label>

                    				<select name="consolidated" id="consolidated"  class="form-control"  readonly onchange="myFunction()">

                                            <?php   

                                            if(isset($result->consolidated_or_not) != ''){

											   echo '<option value="'. $result->consolidated_or_not .'">'. $result->consolidated_or_not .'</option> ';?>
                                               <!--<option value="">--Select--</option>
												<option value="Yes">Yes</option>
												<option value="No">No</option>-->
												
                                            <?php } //else {?>
											 
									
											<!--<option value="">--Select--</option>
											<option value="Yes">Yes</option>
											<option value="No">No</option>-->
                                            <?php //} ?>
									</select>  
                    			</div>

                    		</div>

                    		<div class="col-lg-3">

                    			<div class="form-group">

                    				<label for="pf">PF Applicability</label>

                    				<input type="text" name="pf" id="pf" class="form-control"  value= "<?php if($result->pf == ''){ if($result->consolidated_or_not == 'Yes'){echo 'No';} else if($result->consolidated_or_not == 'No'){ echo 'Yes';} else { echo '';} } else { echo $result->pf; } ?>" placeholder="PF Applicability" autocomplete="off"readonly>

                    			</div>

                    		</div>
							<div class="col-lg-3">

                    			<div class="form-group">

                    				<label for="esi">ESI Applicability</label>
									
									<?php 
									
									  //$qry = "SELECT * FROM `hr_mstr_sal_component` WHERE `grade` = '$result->grade_name'";
									  //$exec_qry = mysqli_query($con, $qry);
									  //$ftch = mysqli_fetch_object($exec_qry);
									   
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
									  
									  
									  
									  $fnl_sal=$result->total_ctc;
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
									  }else{
										  $esi = 'No';
									  }
									?>

                    				<input type="text" name="esi" id="esi" class="form-control"  value= "<?php if($result->esi == ''){if($result->consolidated_or_not == 'Yes'){echo 'No';} else if($result->consolidated_or_not == 'No'){ echo $esi;} else { echo '';} } else { echo $result->esi; } ?>" placeholder="ESI Applicability" autocomplete="off" readonly>

                    			</div>

                    		</div>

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
