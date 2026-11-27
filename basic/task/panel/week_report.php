<?php require_once('../../auth.php'); ?>
<?php require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Weekly Task Report : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <!-- SELECTIZE CDN -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- SELECTIZE CDN -->

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
		
		<link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<style type="text/css">
    .glyphicon {
        line-height: 0 !important;
    }

    #week_no option{
        font-weight: bold;
    }
</style>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
    $(document).ready(function () {
        $('#empid').selectize({
          sortField: 'text'
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        $('#datetimepicker1').datetimepicker({
            format:'YYYY-MMM',
            widgetPositioning:{
                horizontal: 'auto',
                vertical: 'bottom' 
            }
        });
    });
</script>

<!-- <script type="text/javascript">
    $(document).ready(function () {
        $('#datetimepicker2').datetimepicker({
            format:'MM',
            widgetPositioning:{
                horizontal: 'auto',
                vertical: 'bottom' 
            }
        });
    });
</script> -->
<?php if(!isset($_GET['emp_id'])){ ?>
<script>
    $(document).ready(function() {
        $("#rprt_yr_mnth").blur(function() { 
            var yrmnth = $(this).val();
            if(yrmnth != "") {
                $.ajax({
                    url:"getweek.php",
                    data:{ym:yrmnth},
                    type:'POST',
                    success:function(response) {
                        var resp = $.trim(response);
                        $("#week_no").html(resp);
                    }
                });
            } else {
                $("#week_no").html("<p>NO RECORDS FOUND</p>");
            }
        });
    });
</script>
<?php } ?>

<?php if(isset($_GET['emp_id'])){ ?>
    <script type="text/javascript">
        $(document).ready(function() {
            //$("#rprt_yr_mnth").blur(function() { 
                var yrmnth = '<?php echo $_GET['rprt_yr_mnth']; ?>';
                if(yrmnth != "") {
                    $.ajax({
                        url:"getweek.php",
                        data:{ym:yrmnth},
                        type:'POST',
                        success:function(response) {
                            var resp = $.trim(response);
                            $("#week_no").html(resp);
                        }
                    });
                } else {
                    $("#week_no").html("<p>NO RECORDS FOUND</p>");
                }
            //});
        });
    </script>
<?php } ?>

<script>
  $(document).ready(function() {
    $('#proid').DataTable({
        responsive: true,
    });
  })
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Weekly Task Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                <?php 
                    if(isset($_GET['emp_id'])){ 
                        $emid = $_GET['emp_id'];
                        $ymn = $_GET['rprt_yr_mnth'];
                        $week = $_GET['week_no'];
                ?>  
                    <form method="post" class="form-inline" action="downld_week_reprt.php?emp_id=<?php echo $emid ?>&rprt_yr_mnth=<?php echo $ymn ?>&week_no=<?php echo $week ?>"> 
                        <input type="submit" name="smtdown_treport" value="DOWNLOAD" class="btn btn-warning btn-xs" style="font-weight: bold;">
                    </form>
                <?php } ?>
                                
                </span>  
				
			<form name="form" method="get" class="forms-sample">							
				<div class="col-lg-12">
				   <div class="col-lg-3">	
    					<div class="form-group">
                            <label for="empid">Employee Name</label>		
                            <select name="emp_id" id="emp_id" class="form-control" required>	
                                <?php
                                    if(isset($_GET['emp_id'])){
                                        $ide = $_GET['emp_id'];
                                        $mnt = $_GET['rprt_yr_mnth'];
                                        $wk = $_GET['week_no'];

                                        $gti = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id = $ide ");
                                        $ftcid = mysqli_fetch_object($gti);

                                         echo "<option value='". $ftcid->id."'>" . $ftcid->fullname."</option>";
                                    } 
                                ?>								
                                <option value="">Select Employee</option>
                                <option value="ALL">ALL</option> 																
                                <?php 

                                    $sel = "SELECT * FROM mstr_emp WHERE status = '1' AND id!= '0'";
                                    $res = mysqli_query($con,$sel);
                                    while ($row = mysqli_fetch_object($res)) { 
                                    echo "<option value='". $row->id."'>" . $row->fullname."</option>";
                                } ?>
                               				
                            </select>             
                        </div>
					</div>

                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="byear">Year & Month</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="rprt_yr_mnth" id="rprt_yr_mnth" placeholder="Enter Year" value="<?php if(isset($_GET['emp_id'])){echo $mnt;} ?>">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="week_no">Week</label>
                            <select class="form-control" name="week_no" id="week_no">
                                <?php
                                    if(isset($_GET['emp_id'])){
                                        
                                        $wk = $_GET['week_no'];

                                        echo "<option value='". $wk."'>" . $wk."</option>";
                                    } 
                                ?>
                                <option value="">---------------------</option>
                            </select>
                        </div>
                    </div>

                    <!-- <div class="col-lg-2">
                        <div class="form-group">
                            <label for="month">Month</label>
                            <div class='input-group date' id='datetimepicker2'>
                                <input type="text" class="form-control" name="rprt_mnth" id="rprt_mnth" placeholder="Enter Month">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div> -->
					
					
					<input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">


												 
				</div>
			</form>	
<?php 
if(isset($_GET['emp_id'])) // Show only if `search` is made
{ ?>
   
				<div style="margin-top: 115px;">
                                    <table class="table table-bordered" style="border: 3px double black;" id="proid">
                                        <thead> 
											<tr style="background-color: black;color:#9d9d8d;font-weight: bold;"> 
												<th style="text-align: center;"rowspan="2">Employee Name</th>
                                                <th style="text-align: center;"rowspan="2">Dept.</th>
                                                <th style="text-align: center;" colspan="5">Task Assigned By Him</th>
												<th style="text-align: center;" colspan="5">Task Assigned To Him</th>
                                            </tr>
                                            <tr style="background-color: black;color:#9d9d8d;font-weight: bold;">
                                                <th>OB</th>
                                                <th>Task this week</th>
                                                <th>Solve this week</th>
                                                <th>Total Cmplt</th>
                                                <th>Closing Bal</th>

                                                <th>OB</th>
                                                <th>Task this week</th>
                                                <th>Solve this week</th>
                                                <th>Total Cmplt</th>
                                                <th>Closing Bal</th>
                                            </tr>	
											 
										</thead> 
										
                                        <tbody>
<?php  
$empid = $_GET['emp_id'];

if($empid == 'ALL'){

    //$alemp = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1'");


$EmployeeNameQry = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' AND id != '0' ");
while($EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry))
    {
        
$empid = $EmployeeNameFtch->id;
$weeks = $_GET['week_no'];
$expwk = explode('_',$weeks);
$stwk = $expwk[0];
$stwk1 = $expwk[1];


//------------- Fetching the department of Employee ---------------//
    $Dptqry = mysqli_query($con,"SELECT y.`dept_name` FROM `hr_assign_department` x, `hr_department` y WHERE x.`empname_id` = '$empid' AND x.`department_id` = y.`id` ");
    $Dptftch = mysqli_fetch_object($Dptqry);
//------------- End ---------------//

//------------- Fetching the Total task assigned by him ---------------//

    $TaskGvnQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND DATE(x.`created_on`) < '$stwk' GROUP BY x.`taskby_id`";

    $TaskGivenQry = mysqli_query($con,$TaskGvnQry);
    $TaskGivenFtch = mysqli_fetch_object($TaskGivenQry);
//------------- End ---------------//

//------------- Fetching the total task assigned to him ---------------//

    $TaskPndngQry="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND DATE(y.`created_on`) < '$stwk' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQry = mysqli_query($con,$TaskPndngQry);
    $TaskPendingFtch = mysqli_fetch_object($TaskPendingQry);
//------------- End ---------------//

//------------- Fetching the task assigned by him in particular week ---------------//

    $TaskGvnQry1="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND DATE(x.`created_on`) BETWEEN '$stwk' AND '$stwk1' GROUP BY x.`taskby_id`";

    $TaskGivenQry1 = mysqli_query($con,$TaskGvnQry1);
    $TaskGivenFtch1 = mysqli_fetch_object($TaskGivenQry1);
//------------- End ---------------//

//------------- Fetching the task assigned to him in particular week ---------------//

    $TaskPndngQry1="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND DATE(y.`created_on`) BETWEEN '$stwk' AND '$stwk1' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQry1 = mysqli_query($con,$TaskPndngQry1);
    $TaskPendingFtch1 = mysqli_fetch_object($TaskPendingQry1);
//------------- End ---------------//

//------------- Fetching the task completed by him in particular week ---------------//
    $TaskCmpltQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND x.`p_status` = '5' AND DATE(x.`created_on`) BETWEEN '$stwk' AND '$stwk1' GROUP BY x.`taskby_id`";

    $TaskCompletedQry = mysqli_query($con,$TaskCmpltQry);
    $TaskCompletedFtch = mysqli_fetch_object($TaskCompletedQry);
//------------- End ---------------//

//------------- Fetching the task completed by him ---------------//
    $TaskCmpltQry1="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND x.`p_status` = '5' AND DATE(x.`created_on`) < '$stwk' GROUP BY x.`taskby_id`";

    $TaskCompletedQry1 = mysqli_query($con,$TaskCmpltQry1);
    $TaskCompletedFtch1 = mysqli_fetch_object($TaskCompletedQry1);
//------------- End ---------------//

//------------- Fetching the task completed to him in particular week ---------------//
    $TaskPndngQrycmp="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND y.`p_status` = '5' AND DATE(y.`created_on`) BETWEEN '$stwk' AND '$stwk1' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQrycmp = mysqli_query($con,$TaskPndngQrycmp);
    $TaskPendingFtchcmp = mysqli_fetch_object($TaskPendingQrycmp);
//--------------   End -----------------//

//------------- Fetching the task completed to him ---------------//
    $TaskPndngQrycmp1="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND y.`p_status` = '5' AND DATE(y.`created_on`) < '$stwk' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQrycmp1 = mysqli_query($con,$TaskPndngQrycmp1);
    $TaskPendingFtchcmp1 = mysqli_fetch_object($TaskPendingQrycmp1);
//--------------   End -----------------//

    if(isset($TaskGivenFtch->nogiventask)){$gvn = $TaskGivenFtch->nogiventask;}else{$gvn = 0;}
    if(isset($TaskGivenFtch1->nogiventask)){$gvn1 = $TaskGivenFtch1->nogiventask;}else{$gvn1 = 0;}

    $mixtask = $gvn + $gvn1;
    
    if(isset($TaskCompletedFtch->nogiventask)){$tsk = $TaskCompletedFtch->nogiventask;}else{$tsk = 0;}
    if(isset($TaskCompletedFtch1->nogiventask)){$tsk1 = $TaskCompletedFtch1->nogiventask;}else{$tsk1 = 0;}
    $mixcmpt = $tsk + $tsk1;
    //echo $mixcmpt;

    $lefttsk = $mixtask - $mixcmpt;

    if(isset($TaskPendingFtch->nopendingtask)){$pndn = $TaskPendingFtch->nopendingtask;}else{$pndn = 0;}
    if(isset($TaskPendingFtch1->nopendingtask)){$pndn1 = $TaskPendingFtch1->nopendingtask;}else{$pndn1 = 0;}
    $totask = $pndn + $pndn1;

    if(isset($TaskPendingFtchcmp->nopendingtask)){$cmt = $TaskPendingFtchcmp->nopendingtask;}else{$cmt = 0;}
    if(isset($TaskPendingFtchcmp1->nopendingtask)){$cmt1 = $TaskPendingFtchcmp1->nopendingtask;}else{$cmt1 = 0;}
    $topendtask = $cmt + $cmt1;

    $pndtask = $totask - $topendtask; 

?>



            <tr> 
                <td><?php echo $EmployeeNameFtch->fullname; ?></td>
                <td><?php  if ( ! empty( $Dptftch ) ) { echo $Dptftch->dept_name ; } ?></td> 
                <td><?php if ( ! empty( $TaskGivenFtch ) ) { echo $TaskGivenFtch->nogiventask; }else{echo 0;} ?></td>
                <td><?php if ( ! empty( $TaskGivenFtch1 ) ) { echo $TaskGivenFtch1->nogiventask; }else{echo 0;} ?></td>
                <td><?php if ( ! empty( $TaskCompletedFtch ) ) { echo $TaskCompletedFtch->nogiventask; }else{echo 0;} ?></td>
                <td><?php if ( ! empty( $TaskCompletedFtch1 ) ) { echo $TaskCompletedFtch1->nogiventask; }else{echo 0;} ?></td>
                <td><?php echo $lefttsk; ?></td>
                <td><?php if ( ! empty( $TaskPendingFtch ) ) { echo $TaskPendingFtch->nopendingtask; }else{echo 0;} ?></td>
                <td><?php if ( ! empty( $TaskPendingFtch1 ) ) { echo $TaskPendingFtch1->nopendingtask; }else{echo 0;} ?></td>
                <td><?php if ( ! empty( $TaskPendingFtchcmp ) ) { echo $TaskPendingFtchcmp->nopendingtask; }else{echo 0;} ?></td>
                <td><?php if ( ! empty( $TaskPendingFtchcmp1 ) ) { echo $TaskPendingFtchcmp1->nopendingtask; }else{echo 0;} ?></td>
                <td><?php echo $pndtask; ?></td>
            </tr> 


<?php } } else{

    $weeks = $_GET['week_no'];
    $expwk = explode('_',$weeks);
    $stwk = $expwk[0];
    $stwk1 = $expwk[1];

//------------- Fetching the name of Employee ---------------//
    $EmpnameQry="SELECT `fullname` FROM `mstr_emp` WHERE `id` =".$empid;  
    $EmployeeNameQry = mysqli_query($con,$EmpnameQry);
    $EmployeeNameFtch = mysqli_fetch_object($EmployeeNameQry);
//------------- End ---------------//

//------------- Fetching the department of Employee ---------------//
    $Dptqry = mysqli_query($con,"SELECT y.`dept_name` FROM `hr_assign_department` x, `hr_department` y WHERE x.`empname_id` = '$empid' AND x.`department_id` = y.`id` ");
    $Dptftch = mysqli_fetch_object($Dptqry);
//------------- End ---------------//

//------------- Fetching the Total task assigned by him ---------------//

    $TaskGvnQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND DATE(x.`created_on`) < '$stwk' GROUP BY x.`taskby_id`";

    $TaskGivenQry = mysqli_query($con,$TaskGvnQry);
    $TaskGivenFtch = mysqli_fetch_object($TaskGivenQry);
//------------- End ---------------//

//------------- Fetching the total task assigned to him ---------------//

    $TaskPndngQry="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND DATE(y.`created_on`) < '$stwk' AND x.`taskto_id`='$empid' AND x.`taskto_id`!=y.`taskby_id` GROUP BY x.`taskto_id` " ;

    $TaskPendingQry = mysqli_query($con,$TaskPndngQry);
    $TaskPendingFtch = mysqli_fetch_object($TaskPendingQry);
//------------- End ---------------//

//------------- Fetching the task assigned by him in particular week ---------------//

    $TaskGvnQry1="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND DATE(x.`created_on`) BETWEEN '$stwk' AND '$stwk1' GROUP BY x.`taskby_id`";

    $TaskGivenQry1 = mysqli_query($con,$TaskGvnQry1);
    $TaskGivenFtch1 = mysqli_fetch_object($TaskGivenQry1);
//------------- End ---------------//

//------------- Fetching the task assigned to him in particular week ---------------//

    $TaskPndngQry1="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND DATE(y.`created_on`) BETWEEN '$stwk' AND '$stwk1' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQry1 = mysqli_query($con,$TaskPndngQry1);
    $TaskPendingFtch1 = mysqli_fetch_object($TaskPendingQry1);
//------------- End ---------------//

//------------- Fetching the task completed by him in particular week ---------------//
    $TaskCmpltQry="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND x.`p_status` = '5' AND DATE(x.`created_on`) BETWEEN '$stwk' AND '$stwk1' GROUP BY x.`taskby_id`";

    $TaskCompletedQry = mysqli_query($con,$TaskCmpltQry);
    $TaskCompletedFtch = mysqli_fetch_object($TaskCompletedQry);
//------------- End ---------------//

//------------- Fetching the task completed by him ---------------//
    $TaskCmpltQry1="SELECT count(*) as `nogiventask` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND x.`taskby_id`='$empid' AND x.`p_status` = '5' AND DATE(x.`created_on`) < '$stwk' GROUP BY x.`taskby_id`";

    $TaskCompletedQry1 = mysqli_query($con,$TaskCmpltQry1);
    $TaskCompletedFtch1 = mysqli_fetch_object($TaskCompletedQry1);
//------------- End ---------------//

//------------- Fetching the task completed to him in particular week ---------------//
    $TaskPndngQrycmp="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND y.`p_status` = '5' AND DATE(y.`created_on`) BETWEEN '$stwk' AND '$stwk1' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQrycmp = mysqli_query($con,$TaskPndngQrycmp);
    $TaskPendingFtchcmp = mysqli_fetch_object($TaskPendingQrycmp);
//--------------   End -----------------//

//------------- Fetching the task completed to him ---------------//
    $TaskPndngQrycmp1="SELECT count(*) as `nopendingtask` FROM `task_task_to` x, `task_task` y  where x.`taskto_match_id` = y.`taskto_match_id` AND y.`p_status` = '5' AND DATE(y.`created_on`) < '$stwk' AND x.`taskto_id`!=y.`taskby_id` AND x.`taskto_id`=".$empid;

    $TaskPendingQrycmp1 = mysqli_query($con,$TaskPndngQrycmp1);
    $TaskPendingFtchcmp1 = mysqli_fetch_object($TaskPendingQrycmp1);
//--------------   End -----------------//

    if(isset($TaskGivenFtch->nogiventask)){$gvn = $TaskGivenFtch->nogiventask;}else{$gvn = 0;}
    if(isset($TaskGivenFtch1->nogiventask)){$gvn1 = $TaskGivenFtch1->nogiventask;}else{$gvn1 = 0;}

    $mixtask = $gvn + $gvn1;
    
    if(isset($TaskCompletedFtch->nogiventask)){$tsk = $TaskCompletedFtch->nogiventask;}else{$tsk = 0;}
    if(isset($TaskCompletedFtch1->nogiventask)){$tsk1 = $TaskCompletedFtch1->nogiventask;}else{$tsk1 = 0;}
    $mixcmpt = $tsk + $tsk1;
    //echo $mixcmpt;

    $lefttsk = $mixtask - $mixcmpt;

    if(isset($TaskPendingFtch->nopendingtask)){$pndn = $TaskPendingFtch->nopendingtask;}else{$pndn = 0;}
    if(isset($TaskPendingFtch1->nopendingtask)){$pndn1 = $TaskPendingFtch1->nopendingtask;}else{$pndn1 = 0;}
    $totask = $pndn + $pndn1;

    if(isset($TaskPendingFtchcmp->nopendingtask)){$cmt = $TaskPendingFtchcmp->nopendingtask;}else{$cmt = 0;}
    if(isset($TaskPendingFtchcmp1->nopendingtask)){$cmt1 = $TaskPendingFtchcmp1->nopendingtask;}else{$cmt1 = 0;}
    $topendtask = $cmt + $cmt1;

    $pndtask = $totask - $topendtask;

?>				  
										
		<tr> 
			<td><?php echo $EmployeeNameFtch->fullname; ?></td>
			<td><?php  if ( ! empty( $Dptftch ) ) { echo $Dptftch->dept_name ; } ?></td> 
			<td><?php if ( ! empty( $TaskGivenFtch ) ) { echo $TaskGivenFtch->nogiventask; }else{echo 0;} ?></td>
			<td><?php if ( ! empty( $TaskGivenFtch1 ) ) { echo $TaskGivenFtch1->nogiventask; }else{echo 0;} ?></td>
            <td><?php if ( ! empty( $TaskCompletedFtch ) ) { echo $TaskCompletedFtch->nogiventask; }else{echo 0;} ?></td>
            <td><?php if ( ! empty( $TaskCompletedFtch1 ) ) { echo $TaskCompletedFtch1->nogiventask; }else{echo 0;} ?></td>
            <td><?php echo $lefttsk; ?></td>
            <td><?php if ( ! empty( $TaskPendingFtch ) ) { echo $TaskPendingFtch->nopendingtask; }else{echo 0;} ?></td>
            <td><?php if ( ! empty( $TaskPendingFtch1 ) ) { echo $TaskPendingFtch1->nopendingtask; }else{echo 0;} ?></td>
            <td><?php if ( ! empty( $TaskPendingFtchcmp ) ) { echo $TaskPendingFtchcmp->nopendingtask; }else{echo 0;} ?></td>
            <td><?php if ( ! empty( $TaskPendingFtchcmp1 ) ) { echo $TaskPendingFtchcmp1->nopendingtask; }else{echo 0;} ?></td>
            <td><?php echo $pndtask; ?></td>

		</tr> 
										
<?php } }?>			
									
                                    </tbody>
                                    </table>
                </div>

                                <!-- /.table-responsive -->
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>

