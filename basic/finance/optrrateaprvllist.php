<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
include "operator_payment/clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<?php
if(isset($_POST['updtbtn'])){
  $hidrid = mysqli_real_escape_string($con, $_POST['hidrid']);
  $hidpjid = mysqli_real_escape_string($con, $_POST['hidpjid']); 
  $hidsbpjid = mysqli_real_escape_string($con, $_POST['hidsbpjid']); 
  $hidopid = mysqli_real_escape_string($con, $_POST['hidopid']);
  $hidoptyp = mysqli_real_escape_string($con, $_POST['hidoptyp']);
  $txtnewamnt = mysqli_real_escape_string($con, $_POST['txtnewamnt']);

  if($hidoptyp=='sngl_optr'){
    $getData = mysqli_query($con, "SELECT * FROM prj_optr_rate WHERE operatorid='$hidopid' AND status='1'");
    $tot = mysqli_num_rows($getData);

    if($tot==1){
      $arrData = mysqli_fetch_object($getData);
      $approvalstatus = $arrData->aprvstatus;

      if($approvalstatus==1 || $approvalstatus==2){
        $failed = "Amount already approved. Not possible to update";
      }

      else{
        $updtsql = "UPDATE prj_optr_rate SET optrrate='$txtnewamnt', holdstatus='0', updatestatus='1', updatedby='$sesid', updateddate=NOW()
                    WHERE id='$hidrid' AND operatorid='$hidopid' AND status='1' AND projectid='$hidpjid' AND subprojectid='$hidsbpjid'";
        $updated = mysqli_query($con, $updtsql);

        if($updated){
          $success = "Record updated successfully...";
        }
      }
    }
  }

  if($hidoptyp=='all_optr'){
    $getData = mysqli_query($con, "SELECT aprvstatus FROM prj_optr_rate WHERE projectid='$hidpjid' AND subprojectid='$hidsbpjid' AND status='1' AND uniqueid='$hidrid'");
    $arrData = mysqli_fetch_object($getData);
    $approvalstatus = $arrData->aprvstatus;

    if($approvalstatus==1 || $approvalstatus==2){
      $failed = "Amount already approved. Not possible to update";
    }

    else{
      $updtsql = "UPDATE prj_optr_rate SET optrrate='$txtnewamnt', holdstatus='0', updatestatus='1', updatedby='$sesid', updateddate=NOW()
                  WHERE projectid='$hidpjid' AND subprojectid='$hidsbpjid' AND status='1' AND uniqueid='$hidrid'";

      $updated = mysqli_query($con, $updtsql);
      if($updated){
        $success = "Record updated successfully...";
      }
    }
  }
}?>

<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>: : Suryam Group : :</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->

    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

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

    <link rel="shortcut icon" href="../images/favicon.png" />

    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <!-- Data tables-->

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <!-- Custom CSS -->

    <link href="../css/startmin.css" rel="stylesheet">

    <style type="text/css">
      .table-responsive {
        overflow-x: hidden;
      }

      .panel-default>.panel-heading .badge {
        color: #f5f5f5;
        background-color: #f0ad4e;
        font-size:10px;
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

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header"> OPERATOR RATE APPROVAL </h4>
          </div>
        </div>

        <div class="row">

        <!-- Body Starts Here -->   

          <div class="col-lg-12">

            <?php
            if(isset($success) && $success!=""){
              echo '<div class="alert alert-success msgdiv"><strong>Success ! </strong>' .$success. '</div>';
            }

            if(isset($failed) && $failed!=""){
              echo '<div class="alert alert-danger msgdiv"><strong>Warning ! </strong>' .$failed. '</div>';
            }?>

            <span><button onClick='javascript:location.href="optrrateaprvl.php"' class="btn btn-info btn-md">Add New</button></span>

            <button onClick='javascript:location.href="optrrateaprvllist.php"' class="btn btn-md btn-info"> <i class="fa fa-refresh" aria-hidden="true"></i> Refresh </button>

            <div class="panel panel-default">

              <div class="panel-heading">

                <?php

                # Calculate All Records

                //$fetchall = mysqli_query($con, "SELECT * FROM `prj_optr_rate` WHERE status='1' UNION SELECT * FROM `prj_optr_rate` WHERE status='1' GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id");

                $fetchall = mysqli_query($con, "SELECT * FROM `prj_optr_rate` GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)");

                $alltotal = mysqli_num_rows($fetchall);

                if($alltotal==0){
                  $alltotal = "";
                }
                else{
                  $alltotal = $alltotal;
                }

                # Calculate Total Pending Records

                if($sesid==89){

                  # First Approval

                  //$sql1 = "SELECT * FROM prj_optr_rate WHERE aprvstatus='0' AND status='1' GROUP BY projectid, subprojectid, optr_ratefor";

                  $sql1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='0' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";

                }

                if($sesid==1){

                  # Second Approval

                  //$sql1 = "SELECT * FROM prj_optr_rate WHERE aprvstatus='1' AND status='1' GROUP BY projectid, subprojectid, optr_ratefor";

                  $sql1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='1' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";

                }

                else{

                  //$sql1 = "SELECT * FROM prj_optr_rate WHERE aprvstatus='0' AND status='1' AND holdstatus='0' GROUP BY projectid, subprojectid, optr_ratefor";

                  $sql1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='0' AND status='1' AND holdstatus='0' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";

                }

                $result1 = mysqli_query($con, $sql1);

                $pending = mysqli_num_rows($result1);

                if($pending==0){

                  $pending = "";

                }else{

                  $pending = $pending;

                }

                # Calculate Total Approved Records

                //$result3 = mysqli_query($con, "SELECT * FROM prj_optr_rate WHERE aprvstatus='2' AND status='1' GROUP BY projectid, subprojectid, optr_ratefor");

                $result3 = mysqli_query($con, "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='2' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)");
                $apprvd = mysqli_num_rows($result3);

                if($apprvd==0){
                  $apprvd = "";
                }
                else{
                  $apprvd = $apprvd;
                }

                # Calculate Total Recheck Records

                //$result4 = mysqli_query($con, "SELECT * FROM prj_optr_rate WHERE holdstatus='1' AND status='1' GROUP BY projectid, subprojectid, optr_ratefor");

                $result4 = mysqli_query($con, "SELECT * FROM `prj_optr_rate` WHERE holdstatus='1' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)");
                $rechecked = mysqli_num_rows($result4);

                if($rechecked==0){
                  $rechecked = "";
                }
                else{
                  $rechecked = $rechecked;
                }

                # Calculate Total Cancelled Records

                //$result5 = mysqli_query($con, "SELECT * FROM prj_optr_rate WHERE status='0' GROUP BY projectid, subprojectid, optr_ratefor");

                $result5 = mysqli_query($con, "SELECT * FROM `prj_optr_rate` WHERE status='0' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)");
                $cancelled = mysqli_num_rows($result5);

                if($cancelled==0){
                  $cancelled = "";
                }
                else{
                  $cancelled = $cancelled;
                }?>

                <ul class="nav nav-tabs">
                  <li class="active"> <a data-toggle="tab" href="#home"> All <b><?php echo "(" .$alltotal. ")"; ?></b> </a> </li>
                  <li>
                    <?php
                    if($pending > 0){
                      echo '<a data-toggle="tab" href="#pendingdata"> Pending <span class="badge blnktxt">'."$pending".'</span></a>';
                    }
                    else{
                      echo '<a data-toggle="tab" href="#pendingdata"> Pending </a>';
                    }?>
                  </li>

                  <li>
                    <?php
                    if($apprvd > 0){
                      echo '<a data-toggle="tab" href="#approveddata"> Approved <b>' ."($apprvd)". '</b> </a> ';
                    }
                    else{
                      echo '<a data-toggle="tab" href="#approveddata"> Approved </a> ';
                    }?>
                  </li>

                  <li> 
                    <?php
                    if($rechecked > 0){
                      echo '<a data-toggle="tab" href="#recheckeddata"> Recheck <span class="badge blnktxt">' ."$rechecked". '</span></a>';
                    }
                    else{
                      echo '<a data-toggle="tab" href="#recheckeddata"> Recheck </a>';
                    }?>
                  </li>

                  <li>
                    <?php
                    if($cancelled > 0){
                      echo '<a data-toggle="tab" href="#canceldata"> Cancel <b>' ."($cancelled)". '</b></a>';
                    }
                    else{
                      echo '<a data-toggle="tab" href="#canceldata"> Cancel </a> ';
                    }?>
                  </li>
                </ul>
              </div>

              <div class="panel-body">
                <div class="table-responsive">
                  <div class="tab-content">

                    <!--Fetch All Records -->

                    <div id="home" class="tab-pane fade in active">
                      <table class="table table-striped table-condensed table-bordered datatbl">
                        <thead>
                          <tr class="bg-primary">
                            <th>#</th>
                            <th>Project Name</th>
                            <th>Sub Project Name</th>
                            <th>Operator</th>
                            <th>Rate</th>
                            <th>CMC Rate</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead> 

                        <tbody>
                          <?php

                          /*$sqlquery = "SELECT * FROM prj_optr_rate WHERE status='0' UNION

                                      SELECT * FROM prj_optr_rate WHERE status='1' GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id";*/

                          $sqlquery = "SELECT * FROM `prj_optr_rate` GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";      

                          $getdatas = mysqli_query($con, $sqlquery);
                          $totrows = mysqli_num_rows($getdatas);

                          if($totrows > 0)
                          {
                            $j=1;

                            while($fetchedata = mysqli_fetch_object($getdatas))
                            {
                              $rowid = $fetchedata->id;
                              $uniqueid = $fetchedata->uniqueid;
                              $prjid = $fetchedata->projectid;
                              $subprjid = $fetchedata->subprojectid;
                              $operatorid = $fetchedata->operatorid;

                              $aprvstatus = $fetchedata->aprvstatus;
                              $holdstatus = $fetchedata->holdstatus;
                              $updatestatus = $fetchedata->updatestatus;
                              $ratetype = $fetchedata->optr_ratefor;
                              $status_sts = $fetchedata->status;
                            ?>

                              <tr>
                                <td><?php echo $j;?></td>
                                <td><?php echo $objOptrPayment->getProjectName($prjid);?></td>
                                <td><?php echo $objOptrPayment->getSubProjectName($subprjid,$prjid);?></td>

                                <td>
                                  <?php
                                  $optr_type = $fetchedata->optr_ratefor;

                                  if($optr_type=='sngl_optr'){
                                    $optrname = $objOptrPayment->fetchOperatorNameById($operatorid);
                                    echo "<span class='text-primary'> $optrname </span>";
                                  }

                                  else{
                                    echo "<span class='text-danger'> Assigned Project wise </span>";
                                  }?>
                                </td>

                                <td><?php echo $fetchedata->optrrate;?></td>

                                <td></td>

                                <td>
                                  <?php
                                  if($aprvstatus==0 && $holdstatus==0 && $status_sts==1 && ($updatestatus==0 || $updatestatus==1)){
                                    echo "<span style='color:#00a6ff; font-weight:bold'> Raised </span>";
                                  }

                                  if($aprvstatus==1 && $holdstatus==0){
                                    echo "<span style='color:#1333e8; font-weight:bold'> Passed </span>";
                                  }

                                  if($aprvstatus==2 && $holdstatus==0){
                                    echo "<span style='color:#20e120; font-weight:bold'> Approved </span>";
                                  }

                                  if($aprvstatus==0 && $holdstatus==1){
                                    echo "<span style='color:#FF0000; font-weight:bold'> Recheck </span>";
                                  }

                                  if($aprvstatus==0 && $holdstatus==0 && $updatestatus==0 && $status_sts==0){
                                    echo "<span style='color:#FF0000; font-weight:bold'> Cancelled </span>";
                                  }?>
                                </td>

                                <td>
                                  <?php
                                  if($ratetype=='all_optr')
                                  {
                                    $Key = base64_encode("all_optr"); ?>

                                    <a href="view_optr_ratedetails.php?rid=<?=$uniqueid;?>&pid=<?=$prjid;?>&spid=<?=$subprjid;?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>
                                  <?php
                                  }

                                  if($ratetype=='sngl_optr'){
                                    $Key = base64_encode("sngl_optr");?>
                                    <a href="view_optr_ratedetails.php?rid=<?=$rowid;?>&opid=<?php echo base64_encode($operatorid);?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>
                                  <?php
                                  } ?>
                                </td>
                              </tr>

                              <?php
                              $j++;
                            }
                          }?>
                        </tbody>
                      </table>
                    </div>

                    <!--Fetch All Pending Records -->

                    <div id="pendingdata" class="tab-pane fade">
                      <table class="table table-striped table-condensed table-bordered datatbl">
                        <thead>
                          <tr class="bg-primary">

                            <th>#</th>
                            <th>Project Name</th>
                            <th>Sub Project Name</th>
                            <th>Operator</th>
                            <th>Rate</th>
                            <th>CMC Rate</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead> 

                        <tbody>
                          <?php
                          if($sesid==1){
                            /*$sqlquery1 =  "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='1' AND holdstatus='0' AND status='1' 

                                          GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id";*/

                            $sqlquery1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='1' AND holdstatus='0' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";
                          }

                          else{
                           /* $sqlquery1 =  "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='0' AND holdstatus='0' AND status='1' 

                                          GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id";*/

                            $sqlquery1 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='0' AND holdstatus='0' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";
                          }

                          $getdatas1 = mysqli_query($con, $sqlquery1);
                          $totrows1 = mysqli_num_rows($getdatas1);

                          if($totrows1 > 0)
                          {
                            $j=1;

                            while($fetchedata1 = mysqli_fetch_object($getdatas1))
                            {
                              $rowid1 = $fetchedata1->id;
                              $uniqueid = $fetchedata1->uniqueid;
                              $prjid = $fetchedata1->projectid;
                              $subprjid = $fetchedata1->subprojectid;
                              $operatorid = $fetchedata1->operatorid;
                              $aprvstatus = $fetchedata1->aprvstatus;
                              $holdstatus = $fetchedata1->holdstatus;
                              $updatestatus = $fetchedata1->updatestatus;
                              $ratetype = $fetchedata1->optr_ratefor;
                              $optrrate = $fetchedata1->optrrate;
                              $enteredby = $fetchedata1->approvedby;
                              $status_sts = $fetchedata1->status;
                            ?>

                              <tr>
                                <td><?php echo $j;?></td>

                                <td>
                                  <?php 
                                  $ProjectName = $objOptrPayment->getProjectName($prjid);
                                  echo $ProjectName;
                                  ?>
                                </td>

                                <td>
                                  <?php 
                                  $SubProjectName = $objOptrPayment->getSubProjectName($subprjid,$prjid);
                                  echo $SubProjectName;
                                  ?>
                                </td>

                                <td>
                                  <?php
                                  $optr_type = $fetchedata1->optr_ratefor;

                                  if($optr_type=='sngl_optr'){
                                    $optrname = $objOptrPayment->fetchOperatorNameById($operatorid);
                                    echo "<span class='text-primary'> $optrname </span>";
                                  }

                                  else{
                                    echo "<span class='text-danger'> Assigned Project wise </span>";
                                  }?>

                                </td>

                                <td><?php echo $optrrate;?></td>

                                <td></td>

                                <td>
                                  <?php
                                  if($aprvstatus==0 && $holdstatus==0 && ($updatestatus==0 || $updatestatus==1)){
                                    echo "<span style='color:#00a6ff; font-weight:bold'> Raised </span>";
                                  }

                                  if($aprvstatus==1 && $holdstatus==0){
                                    echo "<span style='color:#1333e8; font-weight:bold'> Passed </span>";
                                  }

                                  if($aprvstatus==0 && $holdstatus==1){
                                    echo "<span style='color:#FF0000; font-weight:bold'> Recheck </span>";
                                  }?>
                                </td>

                                <td>
                                  <?php
                                  # For Record Viewing Purpose

                                  if($ratetype=='all_optr'){
                                    $Key = base64_encode("all_optr");

                                    # For Record Updating Purpose
                                    if($enteredby==$sesid && $aprvstatus==0 && ($holdstatus==0 || $holdstatus==1))
                                    {?>
                                      <button class="btn btn-xs btn-warning" data-toggle="modal" onclick="openModal('<?php echo $uniqueid;?>', '<?php echo $prjid.'#'.$ProjectName;?>', '<?php echo $subprjid.'#'.$SubProjectName;?>', '<?php echo $operatorid;?>', '<?php echo $ratetype;?>', '<?php echo $optrrate;?>')"> Edit </button>
                                    <?php 
                                    }?>

                                    <a href="view_optr_ratedetails.php?rid=<?=$uniqueid;?>&pid=<?=$prjid;?>&spid=<?=$subprjid;?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>
                                  <?php
                                  }


                                  if($ratetype=='sngl_optr'){

                                    $Key = base64_encode("sngl_optr");

                                    # For Record Updating Purpose

                                    if($enteredby==$sesid && $aprvstatus==0 && ($holdstatus==0 || $holdstatus==1))
                                    {?>
                                      <button class="btn btn-xs btn-warning" data-toggle="modal" onclick="openModal('<?php echo $rowid1;?>', '<?php echo $prjid.'#'.$ProjectName;?>', '<?php echo $subprjid.'#'.$SubProjectName;?>', '<?php echo $operatorid;?>', '<?php echo $ratetype;?>', '<?php echo $optrrate;?>')"> Edit </button>
                                    <?php 
                                    }?>

                                    <a href="view_optr_ratedetails.php?rid=<?=$rowid1;?>&opid=<?php echo base64_encode($operatorid);?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>
                                  <?php 
                                  }?>
                                </td>

                              </tr>

                              <?php
                              $j++;
                            }
                          }?>
                        </tbody>
                      </table>
                    </div>



                    <!--Fetch All Approved Records -->

                    <div id="approveddata" class="tab-pane fade">
                      <table class="table table-striped table-condensed table-bordered datatbl">
                        <thead>
                          <tr class="bg-primary">

                            <th>#</th>

                            <th>Project Name</th>

                            <th>Sub Project Name</th>

                            <th>Operator</th>

                            <th>Rate</th>

                            <th>CMC Rate</th>

                            <th>Status</th>

                            <th>Action</th>

                          </tr>

                        </thead> 

                        <tbody>

                          <?php

                          //$sqlquery2 = "SELECT * FROM `prj_optr_rate` WHERE `aprvstatus`='2' AND `holdstatus`='0' AND `status`='1' GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id";



                          $sqlquery2 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='2' AND holdstatus='0' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";

                          

                          $getdatas2 = mysqli_query($con, $sqlquery2);

                          $totrows2 = mysqli_num_rows($getdatas2);

                          if($totrows2 > 0)

                          {

                            $j=1;

                            while($fetchedata2 = mysqli_fetch_object($getdatas2))

                            {

                              $rowid2 = $fetchedata2->id;

                              $uniqueid = $fetchedata2->uniqueid;

                              $prjid = $fetchedata2->projectid;

                              $subprjid = $fetchedata2->subprojectid;

                              $operatorid = $fetchedata2->operatorid;



                              $aprvstatus = $fetchedata2->aprvstatus;

                              $holdstatus = $fetchedata2->holdstatus;

                              $updatestatus = $fetchedata2->updatestatus;

                              $status = $fetchedata2->status;

                              $ratetype = $fetchedata2->optr_ratefor;

                            ?>

                              <tr>

                                <td><?php echo $j;?></td>

                                <td><?php echo $objOptrPayment->getProjectName($prjid);?></td>

                                <td><?php echo $objOptrPayment->getSubProjectName($subprjid,$prjid);?></td>

                                <td>

                                  <?php

                                  $optr_type = $fetchedata2->optr_ratefor;

                                  if($optr_type=='sngl_optr'){

                                    $optrname = $objOptrPayment->fetchOperatorNameById($operatorid);

                                    echo "<span class='text-primary'> $optrname </span>";

                                  }

                                  else{

                                    echo "<span class='text-danger'> Assigned Project wise </span>";

                                  }?>

                                </td>

                                <td><?php echo $fetchedata2->optrrate;?></td>

                                <td></td>



                                <td>

                                  <?php

                                  if($aprvstatus==2 && $holdstatus==0 && $status==1){

                                    echo "<span style='color:#25e825; font-weight:bold'> Approved </span>";

                                  }?>

                                </td>

                                

                                <td>

                                  <?php

                                  if($ratetype=='all_optr')

                                  {

                                    $Key = base64_encode("all_optr"); ?>



                                    <a href="view_optr_ratedetails.php?rid=<?=$uniqueid;?>&pid=<?=$prjid;?>&spid=<?=$subprjid;?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>

                                  <?php

                                  }

                                  if($ratetype=='sngl_optr'){

                                    $Key = base64_encode("sngl_optr");?>



                                    <a href="view_optr_ratedetails.php?rid=<?=$rowid2;?>&opid=<?php echo base64_encode($operatorid);?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>

                                  <?php 

                                  } ?>

                                </td>

                              </tr>

                              <?php

                              $j++;

                            }

                          }?>

                        </tbody>

                      </table>

                    </div>



                    <!--Fetch All Recheck Records -->

                    <div id="recheckeddata" class="tab-pane fade">
                      <table class="table table-striped table-condensed table-bordered datatbl">
                        <thead>
                          <tr class="bg-primary">
                            <th>#</th>
                            <th>Project Name</th>
                            <th>Sub Project Name</th>
                            <th>Operator</th>
                            <th>Rate</th>
                            <th>CMC Rate</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead> 
                        <tbody>

                          <?php
                          //$sqlquery3 = "SELECT * FROM `prj_optr_rate` WHERE `aprvstatus`='0' AND `holdstatus`='1' AND `status`='1' GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id";

                          $sqlquery3 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='0' AND holdstatus='1' AND status='1' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";

                          $getdatas3 = mysqli_query($con, $sqlquery3);
                          $totrows3 = mysqli_num_rows($getdatas3);
                          if($totrows3 > 0)
                          {
                            $i=1;
                            while($fetchedata3 = mysqli_fetch_object($getdatas3))
                            {
                              $rowid3 = $fetchedata3->id;
                              $uniqueid = $fetchedata3->uniqueid;
                              $prjid = $fetchedata3->projectid;
                              $subprjid = $fetchedata3->subprojectid;
                              $operatorid = $fetchedata3->operatorid;

                              $aprvstatus = $fetchedata3->aprvstatus;
                              $holdstatus = $fetchedata3->holdstatus;
                              $updatestatus = $fetchedata3->updatestatus;
                              $status = $fetchedata3->status;
                              $ratetype = $fetchedata3->optr_ratefor;
                              $optrrate = $fetchedata3->optrrate;
                              $enteredby = $fetchedata3->approvedby;
                            ?>

                              <tr>
                                <td><?php echo $i;?></td>
                                <td>
                                  <?php 
                                  $ProjectName = $objOptrPayment->getProjectName($prjid);
                                  echo $ProjectName;
                                  ?>
                                </td>

                                <td>
                                  <?php 
                                  $SubProjectName = $objOptrPayment->getSubProjectName($subprjid,$prjid);
                                  echo $SubProjectName;
                                  ?>
                                </td>

                                <td>
                                  <?php
                                  $optr_type = $fetchedata3->optr_ratefor;

                                  if($optr_type=='sngl_optr'){
                                    $optrname = $objOptrPayment->fetchOperatorNameById($operatorid);
                                    echo "<span class='text-primary'> $optrname </span>";
                                  }

                                  else{
                                    echo "<span class='text-danger'> Assigned Project wise </span>";
                                  }?>

                                </td>
                                <td><?php echo $fetchedata3->optrrate;?></td>
                                <td></td>

                                <td>
                                  <?php

                                  if($aprvstatus==0 && $holdstatus==1 && $status==1){

                                    echo "<span style='color:#FF0000; font-weight:bold'> Recheck </span>";

                                  }?>

                                </td>

                                <td>

                                  <?php

                                  # For Record Viewing Purpose

                                  if($ratetype=='all_optr')

                                  {

                                    $Key = base64_encode("all_optr"); 

                                    # For Record Updating Purpose

                                    if($enteredby==$sesid)

                                    { ?>

                                      <button class="btn btn-xs btn-warning" data-toggle="modal" onclick="openModal('<?php echo $uniqueid;?>', '<?php echo $prjid.'#'.$ProjectName;?>', '<?php echo $subprjid.'#'.$SubProjectName;?>', '<?php echo $operatorid;?>', '<?php echo $ratetype;?>', '<?php echo $optrrate;?>')"> Edit </button>

                                    <?php

                                    }?>

                                    <a href="view_optr_ratedetails.php?rid=<?=$uniqueid;?>&pid=<?=$prjid;?>&spid=<?=$subprjid;?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>

                                  <?php

                                  }


                                  if($ratetype=='sngl_optr'){

                                    $Key = base64_encode("sngl_optr");

                                    # For Record Updating Purpose

                                    if($enteredby==$sesid)

                                    { ?>

                                      <button class="btn btn-xs btn-warning" data-toggle="modal" onclick="openModal('<?php echo $rowid3;?>', '<?php echo $prjid.'#'.$ProjectName;?>', '<?php echo $subprjid.'#'.$SubProjectName;?>', '<?php echo $operatorid;?>', '<?php echo $ratetype;?>', '<?php echo $optrrate;?>')"> Edit </button>

                                    <?php

                                    }?>

                                    <a href="view_optr_ratedetails.php?rid=<?=$rowid3;?>&opid=<?php echo base64_encode($operatorid);?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>

                                  <?php 

                                  } ?>

                                </td>

                              </tr>

                              <?php

                              $i++;

                            }

                          }?>

                        </tbody>

                      </table>

                    </div>



                    <!--Fetch All Cancelled Records -->

                    <div id="canceldata" class="tab-pane fade">

                      <table class="table table-striped table-condensed table-bordered datatbl">

                        <thead>

                          <tr class="bg-primary">

                            <th>#</th>

                            <th>Project Name</th>

                            <th>Sub Project Name</th>

                            <th>Operator</th>

                            <th>Rate</th>

                            <th>CMC Rate</th>

                            <th>Status</th>

                            <th>Action</th>

                          </tr>

                        </thead> 

                        <tbody>

                          <?php

                          //$sqlquery4 = "SELECT * FROM `prj_optr_rate` WHERE `aprvstatus`='0' AND `holdstatus`='0' AND `status`='0' GROUP BY projectid, subprojectid, optr_ratefor ORDER BY id";

                          $sqlquery4 = "SELECT * FROM `prj_optr_rate` WHERE aprvstatus='0' AND holdstatus='0' AND status='0' GROUP BY IF(optr_ratefor = 'all_optr', concat(projectid, subprojectid, optr_ratefor, uniqueid), id)";


                          $getdatas4 = mysqli_query($con, $sqlquery4);

                          $totrows4 = mysqli_num_rows($getdatas4);

                          if($totrows4 > 0)

                          {

                            $j=1;

                            while($fetchedata4 = mysqli_fetch_object($getdatas4))

                            {

                              $rowid4 = $fetchedata4->id;

                              $uniqueid = $fetchedata4->uniqueid;

                              $prjid = $fetchedata4->projectid;

                              $subprjid = $fetchedata4->subprojectid;

                              $operatorid = $fetchedata4->operatorid;


                              $aprvstatus = $fetchedata4->aprvstatus;

                              $holdstatus = $fetchedata4->holdstatus;

                              $updatestatus = $fetchedata4->updatestatus;

                              $status = $fetchedata4->status;

                              $ratetype = $fetchedata4->optr_ratefor;

                            ?>

                              <tr>

                                <td><?php echo $j;?></td>

                                <td><?php echo $objOptrPayment->getProjectName($prjid);?></td>

                                <td><?php echo $objOptrPayment->getSubProjectName($subprjid,$prjid);?></td>

                                <td>

                                  <?php

                                  $optr_type = $fetchedata4->optr_ratefor;

                                  if($optr_type=='sngl_optr'){

                                    $optrname = $objOptrPayment->fetchOperatorNameById($operatorid);

                                    echo "<span class='text-primary'> $optrname </span>";

                                  }

                                  else{

                                    echo "<span class='text-danger'> Assigned Project wise </span>";

                                  }?>

                                </td>

                                <td><?php echo $fetchedata4->optrrate;?></td>

                                <td></td>

                                <td>

                                  <?php

                                  if($aprvstatus==0 && $holdstatus==0 && $status==0){

                                    echo "<span style='color:#FF0000; font-weight:bold'> Cancelled </span>";

                                  }?>

                                </td>

                                <td>

                                  <?php

                                  if($ratetype=='all_optr')

                                  {

                                    $Key = base64_encode("all_optr"); ?>

                                    <a href="view_optr_ratedetails.php?rid=<?=$uniqueid;?>&pid=<?=$prjid;?>&spid=<?=$subprjid;?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>

                                  <?php

                                  }

                                  if($ratetype=='sngl_optr'){

                                    $Key = base64_encode("sngl_optr");?>

                                    <a href="view_optr_ratedetails.php?rid=<?=$rowid4;?>&opid=<?php echo base64_encode($operatorid);?>&key=<?=$Key;?>" class="btn btn-xs btn-info"> View </a>

                                  <?php 

                                  } ?>

                                </td>

                              </tr>

                              <?php

                              $j++;

                            }

                          }?>

                        </tbody>

                      </table>

                    </div>



                  </div> <!-- End Tab Content -->

                </div> <!-- /.table-responsive -->

                

              </div> <!-- /.panel-body -->

              

            </div> <!-- /.panel -->

            

          </div> <!-- //Body Ends Here -->             

        

        </div> <!-- /.row -->

        

      </div><!-- /#page-wrapper -->

    <?php require_once('../footer.php'); ?>

    </div>

    <!-- /#wrapper -->



    <!--------------Modal to Update Operator Amount Directly--------------->

    <div class="modal fade" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">

      <div class="modal-dialog">

        <!-- Modal content-->

        <div class="modal-content">

          <div class="modal-header" style="background-color:#46b8da"><button type="button" id="btnclose" class="close" data-dismiss="modal">&times;</button></div>



          <div class="modal-body">

            <form method="post" id="frmoptramntupdt">

              <h5 class="text-primary text-center"> Update Operator's Rate </h5>

              <hr/>

              

              <div class="form-group text-danger">

                <label>Project Name : <span id="txtprojname"></span> </label> &nbsp;&nbsp;&nbsp;

                <label>Sub-project Name : <span id="txtsubprojname"></span> </label>

              </div>



              <div class="form-group">

                <label>Operator's Current Rate :</label>

                <input type="text" class="form-control" id="txtcurramnt" name="txtcurramnt" readonly />

              </div>



              <div class="form-group">

                <label>Operator's New Rate :</label>

                <input type="text" class="form-control" id="txtnewamnt" name="txtnewamnt" autocomplete="off" pattern="[0-9]+" />

              </div>



              <div class="form-group" style="display:none;">

                <input type="text" id="hidrid" name="hidrid" readonly /> 

                <input type="text" id="hidpjid" name="hidpjid" readonly />

                <input type="text" id="hidsbpjid" name="hidsbpjid" readonly />

                <input type="text" id="hidopid" name="hidopid" readonly />

                <input type="text" id="hidoptyp" name="hidoptyp" readonly />

              </div>

              

              <button type="submit" class="btn btn-info" name="updtbtn"> Update Amount </button>

            </form>

          </div>



        </div>

      </div>

    </div>

    <!---------------------------------------------------------------------->

   

    <!-- Metis Menu Plugin JavaScript -->

    <script src="../js/metisMenu.min.js"></script>



    <!-- Custom Theme JavaScript -->

    <script src="../js/startmin.js"></script>



    <script>

      $(document).ready(function(){

        startclock ();



        $('.datatbl').DataTable({
          dom: 'lBfrtip',
          pagingType: "full_numbers",

          stateSave: true,
          buttons: [
               {extend: 'copy'},
               {extend: 'csv'},
               {extend: 'excel'},
               {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
               {extend: 'print',
                 customize: function(win) {
                   $(win.document.body).addClass('white-bg');
                   $(win.document.body).css('font-size', '10px');
                   $(win.document.body).find('table')
                       .addClass('compact')
                       .css('font-size', 'inherit');
                   }
               }
            ]

        });



        $('#btnclose').click(function(){

          $("#frmoptramntupdt").trigger("reset");

        });

      });



      function openModal(rid, pjid, sbpjid, optrid, optrtype, optrrate){

        $('#myModal').modal('show');

        

        $('#hidrid').val(rid); 



        var projdls = pjid.split("#");

        $('#hidpjid').val(projdls[0]);

        $('#txtprojname').text(projdls[1]);



        var subprojdls = sbpjid.split("#");

        $('#hidsbpjid').val(subprojdls[0]);

        $('#txtsubprojname').text(subprojdls[1]);



        $('#hidopid').val(optrid);

        $('#hidoptyp').val(optrtype);



        $('#txtcurramnt').val(optrrate);

      }



      function blink_text(){

        $('.blnktxt').fadeOut(500);

        $('.blnktxt').fadeIn(500);

      }



      function hideMsgDiv(){

        $('.msgdiv').fadeOut(500);

      }



      setInterval(blink_text,1000);

      setInterval(hideMsgDiv,3000);

    </script>

  </body>

</html>