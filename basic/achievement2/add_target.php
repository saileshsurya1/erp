<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$db = new Dbfun($con);
//======================================================================================
# Module Name: Achievement Module
# Page Name: add_target.php
# About Page: This page is used by management team for Adding Targets.
# Creation By: Sreedhar
# Creation Date: 2023-04-05
# Modification By: Sandeep Kumar Jena
# Modification Date: 2023-04-08
# Linked Page(s): target_list.php
# Database Tables: target, target_dtls
//======================================================================================

if (isset($_POST['submit'])) {

	$createdby = $_SESSION['TASK_SESS_ID'];
	$my_date = date("Y-m-d H:i:s");


	$emploc = $_POST['emploc'];
	$tcategory = $_POST['tcategory'];

	$empname = $_POST['empname'];
	$ofname = $_POST['ofname'];
	$desgname = $_POST['desgname'];
	$posi = $_POST['posi'];
	$grade = $_POST['grade'];
	$supv1 = $_POST['supv1'];
	$cct = $_POST['cct'];
	$cc = $_POST['cc'];
	$fn = $_POST['fn'];
	$dept = $_POST['dept'];
	$ver = $_POST['ver'];
	$bu = $_POST['bu'];
	$skill = $_POST['skill'];
	$wksfid = $_POST['wksfid'];
	echo $sfsttime = $_POST['sfsttime'];
	echo $sfentime = $_POST['sfentime'];
	$fres = $_POST['fres'];
	$travel = $_POST['travel'];
	$cloc = $_POST['cloc'];
	$zone = $_POST['zone'];
	$state = $_POST['state'];
	echo $district = $_POST['district'] . "<br>";

	$p_waightage = $_POST['p_waightage'];



	$f_waightage = $_POST['f_waightage'];


	if ($tcategory == 4) {

		$sql = "INSERT INTO `target`(`emp_type`, `tar_cat`, `emp_id`, `ofc_id`, `grade_id`, `supervisor`, `cost_cat`, `cost_cent`, `func`, `vert`, `bu`, `skill`, `wrk_sft`, `sft_st_time`, `sft_end_time`, `fin_resp`, `travel`, `zone`, `state`, `district`, `created_by`, `created`) 
VALUES ('$emploc','$tcategory','$empname','$ofname','$grade','$supv1','$cct','$cc','$fn','$ver','$bu','$skill','$wksfid','$sfsttime','$sfentime','$fres','$travel','$zone','$state','$district','$createdby','$my_date')";


		$result = mysqli_query($con, $sql);

		// Generate the serial number
		$last_id = mysqli_insert_id($con);
		$serial_number = "T23" . str_pad($last_id, 6, "0", STR_PAD_LEFT);
		$serial = mysqli_query($con, "UPDATE `target` SET `tar_no`= '$serial_number' WHERE `id`= '$last_id'");


		$sql2 = "SELECT `id` FROM `target` WHERE `emp_id`='$empname'";
		$result1 = mysqli_query($con, $sql2);
		$row = mysqli_fetch_assoc($result1);
		$tar_id = $row['id'];

		$num_results = count($_POST['p_tdesc']);
		for ($i = 0; $i < $num_results; $i++) {

			$tcategory = 1;
			$p_tdesc = $_POST['p_tdesc'][$i];
			$p_tqua = $_POST['p_tqua'][$i];
			$p_uom = $_POST['p_uom'][$i];
			$p_freq = $_POST['p_freq'][$i];
			$p_tstd = $_POST['p_tstd'][$i];
			$p_tend = $_POST['p_tend'][$i];

			$sql3 = "INSERT INTO `target_dtls`(`tar_id`, `cat`, `descptn`, `frequency`, `start_time`, `end_time`, `weight_cent`, `qnty`, `uom`) 
    VALUES ('$tar_id','$tcategory','$p_tdesc','$p_freq','$p_tstd','$p_tend','$p_waightage','$p_tqua','$p_uom')";

			$result2 = mysqli_query($con, $sql3);

		}

		$num2_results = count($_POST['f_tdesc']);
		for ($i = 0; $i < $num2_results; $i++) {

			$tcategory = 2;

			$f_tdesc = $_POST['f_tdesc'][$i];
			$f_tamount = $_POST['f_tamount'][$i];
			$f_freq = $_POST['f_freq'][$i];
			$f_tstd = $_POST['f_tstd'][$i];
			$f_tend = $_POST['f_tend'][$i];

			$sql4 = "INSERT INTO `target_dtls`(`tar_id`, `cat`, `descptn`, `amnt`, `frequency`, `start_time`, `end_time`, `weight_cent`) 
    VALUES ('$tar_id','$tcategory','$f_tdesc','$f_tamount','$f_freq','$f_tstd','$f_tend','$f_waightage')";

			$result3 = mysqli_query($con, $sql4);

		}


	} elseif ($tcategory == 1) {

		$sql = "INSERT INTO `target`(`emp_type`, `tar_cat`, `emp_id`, `ofc_id`, `grade_id`, `supervisor`, `cost_cat`, `cost_cent`, `func`, `vert`, `bu`, `skill`, `wrk_sft`, `sft_st_time`, `sft_end_time`, `fin_resp`, `travel`, `zone`, `state`, `district`, `created_by`, `created`) 
    VALUES ('$emploc','$tcategory','$empname','$ofname','$grade','$supv1','$cct','$cc','$fn','$ver','$bu','$skill','$wksfid','$sfsttime','$sfentime','$fres','$travel','$zone','$state','$district','$createdby','$my_date')";


		$result = mysqli_query($con, $sql);

		// Generate the serial number
		$last_id = mysqli_insert_id($con);
		$serial_number = "T23" . str_pad($last_id, 6, "0", STR_PAD_LEFT);
		$serial = mysqli_query($con, "UPDATE `target` SET `tar_no`= '$serial_number' WHERE `id`= '$last_id'");

		// id geting code 

		$sql2 = "SELECT `id` FROM `target` WHERE `emp_id`='$empname'";
		$result1 = mysqli_query($con, $sql2);
		$row = mysqli_fetch_assoc($result1);
		$tar_id = $row['id'];

		

		$num_results = count($_POST['p_tdesc']);

		for ($i = 0; $i < $num_results; $i++) {

			$p_tdesc = $_POST['p_tdesc'][$i];
			$p_tqua = $_POST['p_tqua'][$i];
			$p_uom = $_POST['p_uom'][$i];
			$p_freq = $_POST['p_freq'][$i];
			$p_tstd = $_POST['p_tstd'][$i];
			$p_tend = $_POST['p_tend'][$i];

			$sql5 = "INSERT INTO `target_dtls`(`tar_id`, `cat`, `descptn`, `frequency`, `start_time`, `end_time`, `weight_cent`, `qnty`, `uom`) VALUES ('$tar_id','$tcategory','$p_tdesc','$p_freq','$p_tstd','$p_tend','$p_waightage','$p_tqua','$p_uom')";
			$result2 = mysqli_query($con, $sql5);

		}

	}

	if ($tcategory == 2) {

		$sql = "INSERT INTO `target`(`emp_type`, `tar_cat`, `emp_id`, `ofc_id`, `grade_id`, `supervisor`, `cost_cat`, `cost_cent`, `func`, `vert`, `bu`, `skill`, `wrk_sft`, `sft_st_time`, `sft_end_time`, `fin_resp`, `travel`, `zone`, `state`, `district`, `created_by`, `created`) 
VALUES ('$emploc','$tcategory','$empname','$ofname','$grade','$supv1','$cct','$cc','$fn','$ver','$bu','$skill','$wksfid','$sfsttime','$sfentime','$fres','$travel','$zone','$state','$district','$createdby','$my_date')";


		$result = mysqli_query($con, $sql);

		// Generate the serial number
		$last_id = mysqli_insert_id($con);
		$serial_number = "T23" . str_pad($last_id, 6, "0", STR_PAD_LEFT);
		$serial = mysqli_query($con, "UPDATE `target` SET `tar_no`= '$serial_number' WHERE `id`= '$last_id'");


		$sql2 = "SELECT `id` FROM `target` WHERE `emp_id`='$empname'";
		$result1 = mysqli_query($con, $sql2);
		$row = mysqli_fetch_assoc($result1);
		$tar_id = $row['id'];


		$num2_results = count($_POST['f_tdesc']);
		for ($i = 0; $i < $num2_results; $i++) {

			$f_tdesc = $_POST['f_tdesc'][$i];
			$f_tamount = $_POST['f_tamount'][$i];
			$f_freq = $_POST['f_freq'][$i];
			$f_tstd = $_POST['f_tstd'][$i];
			$f_tend = $_POST['f_tend'][$i];

			$sql6 = "INSERT INTO `target_dtls`(`tar_id`, `cat`, `descptn`, `amnt`, `frequency`, `start_time`, `end_time`, `weight_cent`) VALUES ('$tar_id','$tcategory','$f_tdesc','$f_tamount','$f_freq','$f_tstd','$f_tend','$f_waightage')";

			$result3 = mysqli_query($con, $sql6);

		}

	}

}
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Achievement : Suryam Group</title>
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

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->		
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>          
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
     
      <!-- Calendar -->
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <!-- //Calendar -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->

      <style type="text/css">
         .form-control { padding: 5px 5px; }
      </style>
    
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
            <script>
              $(document).ready(function () {
                  $('#empid').on('change', function () {
                      var empID = $(this).val();
                  //alert(empID);            
                      if (empID != '') {
                     $.ajax({
                              url:'target_utility.php',
                        dataType:'html',
                              data:{action:'getempdata',empID:empID,},
                              type:'POST',
                              success:function(res){
                                 var po="";
                           var desg="";
                           var dept="";
                           var cloc="";
                           var jsonData = JSON.parse(res);
                           desg = jsonData.designation;
                           po =jsonData.position;
                           supv=jsonData.fullname;
                           dept=jsonData.dept_name;
                           cloc=jsonData.lname;                           
                           $('#poid').val(po);
                           $('#desgid').val(desg);
                           $('#dptid').val(dept);
                           $('#clocid').val(cloc);                                
                              }
                          });
                      } else {
                          $('#desgid').html('<option value="">Select  desgid</option>');
                      }
                  });
              });
          </script>


         <script>

            function change_status(val) {
               var loc = val;

               if (loc == 1) {
                  $('#ofblock').css('display', 'block');
                  $('#ofloc').html("Office Employee Target Details:-");

               }
               else if (loc == 2) {
                  $('#ofblock').css('display', 'block');
                  $('#ofloc').html("Site Employee Target Details:-");

               }
               else if (loc == 3) {
                  $('#ofblock').css('display', 'block');
                  $('#ofloc').html("Factory Employee Target Details:-");

               }
               else {
                  $('#ofblock').css('display', 'none')

               }
            }

            function category(value) {
               var cat = value;


               if (cat == 1) {
                  $('#physicalblock').css('display', 'block');
                  $('#Financialblock').css('display', 'none');
                  $('.sub').css('display', 'block');


               }
               else if (cat == 2) {
                  $('#Financialblock').css('display', 'block');
                  $('#physicalblock').css('display', 'none');
                     $('.sub').css('display', 'block');

               }
               else if (cat == 4) {
                  $('#Financialblock').css('display', 'block');
                  $('#physicalblock').css('display', 'block');
                  $('#sub1').css('display', 'none');
                     $('.sub').css('display', 'block');

               }

               else {
                  $('#Financialblock').css('display', 'none');
                  $('#physicalblock').css('display', 'none');
                     $('.sub').css('display', 'block');

               }
            }


         </script>


         <style>
            #ofblock {
               display: none;
            }

            #physicalblock {
               display: none;
            }

            #Financialblock {
               display: none;
            }
            .sub{
                display:none;

            }
         </style>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row pt-2">
                  <div class="col-lg-10">
                     <h4 class="float-left"><b>Add Target</b></h4>
                  </div>
                  <div class="col-lg-2">
                     <a class="btn btn-primary float-right" href="target_list.php">Target List</a>
                  </div>
               </div><!-- /.row -->
               <div class="row">
               <form action="" name="form" method="post" class="forms-sample" onsubmit="return valid()">

                
<fieldset style="background-color:#bce8f1;padding:10px 0 10px 0;margin-top:2px;">
    <div class="col-lg-12">
        <div class="row ">
            <div class="col-lg-12">
                <div class="form-group">
                    <div class="col-lg-6"><label for="emploc">Employee Location</label>
                        <select name="emploc" id="emloid" class="form-control"
                            onchange="change_status(this.value);">
                            <option selected value="">--Select Employee Location--</option>
                            <option value="1">--Office--</option>
                            <option value="2">--Site--</option>
                            <option value="3">--Factory--</option>

                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="tcategory">Target Category</label>
                        <select name="tcategory" onchange="category(this.value);" id="tcid"
                            class="form-control">
                            <option selected value="">--Select Target Category--</option>
                            <option value="1">--Physical--</option>
                            <option value="2">--Financial--</option>
                            <option value="3">--Timeline--</option>
                            <option value="4">--All--</option>
                        </select>
                    </div>


                </div>
            </div>
        </div>
</fieldset>

<fieldset>
    <div class="row" id="ofblock">
        <div class="col-lg-12">
            <h4 id="ofloc" style="background-color:#bcf1d5;padding:10px 0 10px 5px;margin-top:2px;">
            </h4>
        </div>
        <div class="col-lg-12">
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="empid">Employee Name</label>


                    <select name="empname" id="empid" class="form-control"
                        aria-describedby="basic-addon1" data-toggle="tooltip">
                        <option value="">--Select Employee Name--</option>
                        <?php
                        $sql = "SELECT * FROM `mstr_emp` WHERE `status`='1'";
                        $result = mysqli_query($con, $sql);

                        while ($row = mysqli_fetch_object($result)) {
                            echo '<option value="' . $row->id . '">' . $row->fullname . '</option>';
                        }
                        ?>

                    </select>


                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="ofid">Office Name</label>
                    <select name="ofname" id="ofid" class="form-control">
                        <option value="" selected>--Select Office Name--</option>
                        <option value="1">Bhubaneswar</option>
                        <option value="2">Bihar</option>
                        <option value="3">Gurgaon</option>

                    </select>
                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="designation">Designation</label>
                    <input type="text" name="desgname" id="desgid" value="" class="form-control"
                        readonly>

                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="position">Position</label>
                    <input type="text" name="posi" id="poid" value="" class="form-control" readonly>
                </div>
            </div>

        </div>


        <div class="col-lg-12">
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="gid">Grade</label>
                    <select name="grade" id="gid" class="form-control">
                        <option value="">--Select Grade--</option>
                        <option value="1">A</option>
                        <option value="2">A+</option>
                        <option value="3">E</option>
                        <option value="4">E+</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="supvid">1st Lavel Supervisour</label>
                    <select name="supv1" id="supvid1" class="form-control">
                        <?php
                        $sql = "SELECT * FROM `mstr_emp` WHERE `status`='1'";
                        $result = mysqli_query($con, $sql);

                        while ($row = mysqli_fetch_object($result)) {
                            echo '<option value="' . $row->fullname . '">' . $row->fullname . '</option>';
                        }
                        ?>
                    </select>

                </div>
            </div>
            <!-- <div class="col-lg-3" style="background-color:white">
                    <div class="form-group">
                        <label for="supvid1">2nd Level Supervisor</label>
                        <select name="supv1" id="supvid1" class="form-control">
                            <option value="" selected>--Select 2nd Lv.Sup--</option>
                            <option value="">Poimidiuek</option>
                            <option value="">Zxcdid</option>
                            <option value="">Xyzdd</option>
                            <option value="">Sree</option>
                            <option value="">Abcde</option>
                        </select>
                    </div>
                </div> -->
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="coid">Cost Category</label>
                    <select name="cct" id="cctid" class="form-control">
                        <option value="" selected>--Select--</option>
                        <option value="1">OFFICE</option>
                        <option value="2">CMC</option>
                        <option value="3">KWA</option>
                        <option value="4">BIHAR</option>
                        <option value="5">CONSTRUCTION</option>
                        <option value="6">RWSS</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="cc">Cost Center</label>
                    <select name="cc" id="ccid" class="form-control">
                        <option value="" selected>--Select--</option>
                        <option value="1">BERHAMPUR</option>
                        <option value="2">BHUBANESWAR</option>
                        <option value="3">Gurgaon</option>
                        <option value="4">Katihar Factory</option>
                    </select>
                </div>
            </div>

        </div>


        <div class="col-lg-12">

            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="functin">Function</label>
                    <select name="fn" id="fnid" class="form-control">
                        <option value="" selected>--Select--</option>
                        <option value="1">SALES BERHAMPUR</option>
                        <option value="2">MAINTENANCE</option>
                        <option value="3">C & B</option>
                        <option value="4">TECH BIDDING</option>
                        <option value="5">ACCOUNTS</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="department">Department</label>
                    <input type="text" name="dept" class="form-control" id="dptid" value=""
                        readonly>
                </div>
            </div>
            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="vertical">Vertical</label>
                    <select name="ver" id="verid" class="form-control">
                        <option value="" selected>--Select vertical--</option>
                        <option value="1">Sales</option>
                        <option value="2">CMC & COLL</option>
                        <option value="3">Finance</option>
                        <option value="4">Tender</option>
                        <option value="5">HR</option>
                        <option value="6">Finance</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="bu">BU</label>
                    <select name="bu" id="buid" class="form-control">
                        <option value="" selected>--Select BU--</option>
                        <option value="1">MANUFACTURING</option>
                        <option value="2">EPC</option>
                        <option value="3">COMBINED</option>
                        <option value="4">NBI</option>

                    </select>
                </div>
            </div>

        </div>


        <div class="col-lg-12">

            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="skill">Skill</label>
                    <select name="skill" id="skid" class="form-control">
                        <option value="" selected>--Select Skill--</option>
                        <option value="1">SALES</option>
                        <option value="2">SALES</option>
                        <option value="3">TECHNICAL</option>
                        <option value="4">FINANCE</option>
                        <option value="5">OTHER</option>

                    </select>
                </div>
            </div>
            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="worksfit">Work Shift</label>
                    <select name="wksfid" id="wksfid" class="form-control">
                        <option value="" selected>--Select Work Shift--</option>
                        <option value="1">1st Shift</option>
                        <option value="2">2nd Shift</option>
                    </select>
                    <!-- <input type="text" name="wksfid" class="form-control" id="wksfid" placeholder="--Enter Work Shift--"> -->
                </div>
            </div>
            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="sfsttime">Shift Start Time</label>
                    <input type="time" name="sfsttime" class="form-control" id="sttime">
                </div>
            </div>
            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="sfendtime">Shift End Time</label>
                    <input type="time" name="sfentime" class="form-control" id="sfenid">
                </div>
            </div>
            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="fires">Financial Resp.</label>
                    <select name="fres" id="fresid" class="form-control">
                        <option value="" selected>--Select Res--</option>
                        <option value="1">LOW</option>
                        <option value="2">HIGH</option>
                        <option value="3">MEDIUM</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <label for="Travel">Travel</label>
                    <select name="travel" id="trid" class="form-control">
                        <option value="" selected>--Select travel--</option>
                        <option value="1">STATIC</option>
                        <option value="2">TRAVEL</option>
                    </select>
                </div>
            </div>

        </div>


        <div class="col-lg-12">




        </div>


        <div class="col-lg-12">
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="cloc">Current Location</label>
                    <input type="text" name="cloc" class="form-control" id="clocid" value=""
                        readonly>
                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="zone">Zone</label>
                    <select name="zone" id="znid" class="form-control">
                        <option value="" selected>--Select zone--</option>
                        <option value="1">East</option>
                        <option value="2">North</option>
                        <option value="3">Sout</option>
                        <option value="4">West</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="state">State</label>
                    <select name="state" id="stateid" class="form-control">
                        <option value="" selected>--Select State--</option>
                        <option value="1">Odisha</option>
                        <option value="2">Andhra Pradesh</option>
                        <option value="3">Delhi</option>
                        <option value="4">Maharastra</option>
                        <option value="5">Assam</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3" style="background-color:white">
                <div class="form-group">
                    <label for="district">District</label>
                    <select name="district" id="distid" class="form-control">
                        <option value="" selected>--Select District--</option>
                        <option value="1">Gajapati</option>
                        <option value="2">Ganjam</option>
                        <option value="3">Hydrabad</option>
                        <option value="4">Srikakulam</option>
                        <option value="5">Mumbai</option>
                        <option value="6">Bihar</option>
                    </select>
                </div>
            </div>


        </div>

    </div>
</fieldset>

<!-- end of office locaiton type div block code -->

<!--  code for target Category for physical  -->

<fieldset>
    <div class="row" id="physicalblock">
        <div class="col-lg-12">
            <h4 id="" style="background-color:#f1e2bc;padding:10px 0 10px 5px;margin-top:2px;">
                Physical Target For Office Employee:-</h4>
        </div>
        <div class="col-lg-12">

            <div class="col-lg-2" style="float:right;margin-right:17px;">Total Weightage % <input
                    type="tel" name="p_waightage" class="form-control" id="weight"
                    placeholder="in %" style="width:50px;margin:0 0 0 25px"></div>


        </div>
        <div class="input_fields_wrap1">
            <div class="col-lg-12">

                <div class="col-lg-3" style="background-color:white">
                    <div class="form-group">
                        <label for="Target">Target Description</label>
                        <input type="text" id="tdesid" name="p_tdesc[]" class="form-control"
                            placeholder="Enter hear">
                    </div>
                </div>
                <div class="col-lg-1" style="background-color:white">
                    <div class="form-group">
                        <label for="targetq">Quantity</label>
                        <input type="tel" id="tquaid" name="p_tqua[]" class="form-control"
                            placeholder="Quantify">
                    </div>
                </div>
                <div class="col-lg-1" style="background-color:white">
                    <div class="form-group">
                        <label for="uom">UOM</label>
                        <input type="text" id="uomid" name="p_uom[]" class="form-control"
                            placeholder="UOM">
                    </div>
                </div>
                <div class="col-lg-1" style="background-color:white">
                    <div class="form-group">
                        <label for="freq">Frequency</label>
                        <input type="tel" id="freqid" name="p_freq[]" class="form-control"
                            placeholder="Frequency">
                    </div>
                </div>
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="tstd">Target Start Date</label>
                        <input type="datetime-local" id="tstdid" name="p_tstd[]"
                            class="form-control">
                    </div>
                </div>
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="tend">Target End Date</label>
                        <input type="datetime-local" id="tendid" name="p_tend[]"
                            class="form-control">
                    </div>
                </div>
                <div class="col-lg-1" style="background-color:white">
                    <div class="form-group">
                        <label for="weig">Weightage</label>
                        <input type="tel" id="weigid" name="p_weig[]" class="form-control"
                            placeholder="in %">
                    </div>
                </div>
                <div class="form-group">
                    <button class="btn btn-primary btn-xs add_field_button1"
                        style="margin-top:25px">+</button>
                </div>

            </div>
            <!-- input filed end -->
        </div>
    
        <!-- row end -->
    </div>
</fieldset>
<!-- end of physicalblock Target Category code  -->



<!--  code for financialblock target Category  -->
<fieldset>
    <div class="row" id="Financialblock">
        <div class="col-lg-12">
            <h4 id="" style="background-color:#b4fafd;padding:10px 0 10px 5px;margin-top:2px;">
                Financial Target For Office Employee:-</h4>
        </div>
        <div class="col-lg-12">
            <div class="col-lg-6" style="float:right">

                <div class="col-lg-5">
                    <label for="">Total Weightage % </label>
                    <input type="tel" name="f_waightage" class="form-control" id="weight"
                        placeholder="--Enter Weightage--">
                </div>
            </div>
        </div>

        <div class="input_fields_wrap">
            <div class="col-lg-12">

                <div class="col-lg-3" style="background-color:white">
                    <div class="form-group">
                        <label for="targdes">Target Description</label>
                        <input type="text" id="tdesid" name="f_tdesc[]" class="form-control"
                            placeholder="Enter Target Description">
                    </div>
                </div>
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="Targeta">Target Amount</label>
                        <input type="tel" id="tamid" name="f_tamount[]" class="form-control"
                            placeholder="Enter Amount">
                    </div>
                </div>
                <div class="col-lg-1" style="background-color:white">
                    <div class="form-group">
                        <label for="freq">Frequency</label>
                        <input type="tel" id="freqid" name="f_freq[]" class="form-control"
                            placeholder="Frequency">
                    </div>
                </div>
                <div class="col-lg-1" style="background-color:white">
                    <div class="form-group">
                        <label for="weig">Weightage</label>
                        <input type="tel" id="weigid" name="f_weig[]" class="form-control"
                            placeholder="in %">
                    </div>
                </div>
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="tstd">Target Start Date</label>
                        <input type="datetime-local" id="tstdid" name="f_tstd[]"
                            class="form-control">
                    </div>
                </div>

                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="tend">Target End Date</label>
                        <input type="datetime-local" id="tendid" name="f_tend[]"
                            class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <button class="btn btn-primary btn-xs add_field_button"
                        style="margin-top:25px">+</button>

                </div>

            </div>
        </div>
       

    </div>

</fieldset>

<!-- end of Target Category code Financial -->

<!--  code for target Category  timeline-->



</div>
<!-- /#page-wrapper -->
<div class="row sub">
    <div class="col-lg-12" style="text-align:center">
        <div class="col-lg-10">
            <h4 class="errordiv " id="errstr" style="color:red"></h4>
        </div>
        <div class="col-lg-2"><button type="submit" name="submit" class="btn btn-primary btn-xxs " id="sub1"
            style="margin:10px;">submit</button></div>
            
    </div>
</div>
</form>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <script type="text/javascript">
        $(document).ready(function () {
            var max_fields = 5; //Maximum input boxes allowed
            var wrapper = $(".input_fields_wrap"); //Fields wrapper
            var add_button = $(".add_field_button"); //Add button ID

            var x = 1; //initlal text box count
            $(add_button).click(function (e) { //on add input button click
                e.preventDefault();
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment

                    $(wrapper).append(`
                    <div class="input_fields_wrap" >
                    <div class="col-lg-12" id="append">

                    <div class="col-lg-3" style="background-color:white">
                                            <div class="form-group">
                                                <label for="targdes">Target Description</label>
                                                <input type="text" id="tdesid" name="f_tdesc[]" class="form-control"
                                                    placeholder="Enter Target Description">
                                            </div>
                                        </div>
                                        <div class="col-lg-2" style="background-color:white">
                                            <div class="form-group">
                                                <label for="Targeta">Target Amount</label>
                                                <input type="tel" id="tamid" name="f_tamount[]" class="form-control"
                                                    placeholder="Enter Amount">
                                            </div>
                                        </div>
                                        <div class="col-lg-1" style="background-color:white">
                                            <div class="form-group">
                                                <label for="freq">Frequency</label>
                                                <input type="tel" id="freqid" name="f_freq[]" class="form-control"
                                                    placeholder="Frequency">
                                            </div>
                                        </div>
                                        <div class="col-lg-1" style="background-color:white">
                                            <div class="form-group">
                                                <label for="weig">Weightage</label>
                                                <input type="tel" id="weigid" name="f_weig[]" class="form-control"
                                                    placeholder="in %">
                                            </div>
                                        </div>
                                        <div class="col-lg-2" style="background-color:white">
                                            <div class="form-group">
                                                <label for="tstd">Target Start Date</label>
                                                <input type="datetime-local" id="tstdid" name="f_tstd[]" class="form-control">
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-2" style="background-color:white">
                                            <div class="form-group">
                                                <label for="tend">Target End Date</label>
                                                <input type="datetime-local" id="tendid" name="f_tend[]" class="form-control">
                                            </div>
                                        </div>
                            <button class="btn btn-danger btn-xs remove_field" style="margin-top:25px" >X</button>
                        </div>
`);
                }
            });
            $(wrapper).on("click", ".remove_field", function (e) { //user click on remove text
                e.preventDefault();
                $(this).parent('#append').remove();
                x--;
            });
        });
    </script>



    <script type="text/javascript">
        $(document).ready(function () {
            var max_fields = 5; //Maximum input boxes allowed
            var wrapper = $(".input_fields_wrap1"); //Fields wrapper
            var add_button = $(".add_field_button1"); //Add button ID

            var x = 1; //initlal text box count
            $(add_button).click(function (e) { //on add input button click
                e.preventDefault();
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment

                    $(wrapper).append(`
                    <div class="input_fields_wrap1"  >
                    <div class="col-lg-12" id="append">
                    <div class="col-lg-3" style="background-color:white">
                                            <div class="form-group">
                                                <label for="Target">Target Description</label>
                                                <input type="text" id="tdesid" name="p_tdesc[]" class="form-control"
                                                    placeholder="Enter hear">
                                            </div>
                                        </div>
                                        <div class="col-lg-1" style="background-color:white">
                                            <div class="form-group">
                                                <label for="targetq">Quantity</label>
                                                <input type="tel" id="tquaid" name="p_tqua[]" class="form-control"
                                                    placeholder="Quantify">
                                            </div>
                                        </div>
                                        <div class="col-lg-1" style="background-color:white">
                                            <div class="form-group">
                                                <label for="uom">UOM</label>
                                                <input type="text" id="uomid" name="p_uom[]" class="form-control"
                                                    placeholder="UOM">
                                            </div>
                                        </div>
                                        <div class="col-lg-1" style="background-color:white">
                                            <div class="form-group">
                                                <label for="freq">Frequency</label>
                                                <input type="tel" id="freqid" name="p_freq[]" class="form-control"
                                                    placeholder="Frequency">
                                            </div>
                                        </div>
                                        <div class="col-lg-2" style="background-color:white">
                                            <div class="form-group">
                                                <label for="tstd">Target Start Date</label>
                                                <input type="datetime-local" id="tstdid" name="p_tstd[]" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-2" style="background-color:white">
                                            <div class="form-group">
                                                <label for="tend">Target End Date</label>
                                                <input type="datetime-local" id="tendid" name="p_tend[]" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-1" style="background-color:white">
                                            <div class="form-group">
                                                <label for="weig">Weightage</label>
                                                <input type="tel" id="weigid" name="p_weig[]" class="form-control"
                                                    placeholder="in %">
                                            </div>
                                        </div>
                                    <button class="btn btn-danger btn-xs remove_field" style="margin-top:25px" >X</button>
                                </div>`);
                }
            });

            $(wrapper).on("click", ".remove_field", function (e) { //user click on remove text
                e.preventDefault();
                $(this).parent('#append').remove();
                x--;
            });
        });
    </script>


<script type="text/javascript">
    function valid(){
        var emname=$("#empid").val();
        var ofname=$("#ofid").val();
        var grade=$("#gid").val();
        var supv1st=$("#supvid1").val();
        var cctid=$("#ctid").val();
        var ccid=$("#ccid").val();
        var fnid=$("#fnid").val();

        if(emname==""){
            $("#empid").focus();
            $("#errstr").text("! Employee name is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }

        else if(ofname==""){
            $("#ofid").focus();
            $("#errstr").text("! Office name is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(grade==""){
            $("#gid").focus();
            $("#errstr").text("! Grade is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(supv1st==""){
            $("#gid").focus();
            $("#errstr").text("! 1st Level Supervisor is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(cctid==""){
            $("#gid").focus();
            $("#errstr").text("! Cost category is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(ccid==""){
            $("#gid").focus();
            $("#errstr").text("! Cost Center is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(fnid==""){
            $("#gid").focus();
            $("#errstr").text("! Funciton is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(verid==""){
            $("#gid").focus();
            $("#errstr").text("! Vertical is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(buid==""){
            $("#gid").focus();
            $("#errstr").text("! Bussiness Unit(BU) is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(skid==""){
            $("#gid").focus();
            $("#errstr").text("! Skill is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(wksfid==""){
            $("#gid").focus();
            $("#errstr").text("! Work Shift is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(sttime==""){
            $("#gid").focus();
            $("#errstr").text("! Shift Start Time is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(sfenid==""){
            $("#gid").focus();
            $("#errstr").text("! Shift End Time is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(fresid==""){
            $("#gid").focus();
            $("#errstr").text("! Financial Responce is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(trid==""){
            $("#gid").focus();
            $("#errstr").text("! Travel is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(znid==""){
            $("#gid").focus();
            $("#errstr").text("! Zone is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(stateid==""){
            $("#gid").focus();
            $("#errstr").text("! State is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(distid==""){
            $("#gid").focus();
            $("#errstr").text("! District is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(tdesid==""){
            $("#gid").focus();
            $("#errstr").text("! Target Description is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else if(tquaid==""){
            $("#gid").focus();
            $("#errstr").text("! Target Description is Required");
            $(".errordiv").show().delay(4000).fadeOut();
            return false;
        }
        else{
            
            return true;
        } 
    }
</script>	
   </body>
</html>