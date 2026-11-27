<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
include "operator_payment/clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
$sesid = $_SESSION['ERP_SESS_ID'];
?>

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

     <link href="../css/responsive.css" rel="stylesheet">
    <link href="../css/custom-menu.css" rel="stylesheet">
<!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <style type="text/css">
      .table-responsive {
        overflow-x: hidden;
      }
    </style>
  </head>

  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header"> Setting of fooding rates </h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>

        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12">

            <button onClick='javascript:location.href="addfoodexpns.php"' class="btn btn-link btn-xs">Raise </button>

            <div class="panel panel-default">
      				<div class="panel-heading">

      					<ul class="nav nav-tabs">
      					  <li class="active"><a data-toggle="tab" href="#home"> All <span class="badge"><?php echo $totrecord;?></span></a></li>
      					  <li><a data-toggle="tab" href="#pendingdata"> Pending <span class="badge"><?php echo $pending;?></span></a></li>
      					  <!-- <li><a data-toggle="tab" href="#passeddata"> Passed <span class="badge"><?php //echo $passed;?></span></a></li> -->
      					  <li><a data-toggle="tab" href="#approveddata"> Approved <span class="badge"><?php echo $apprvd;?></span></a></li>
      					  <li><a data-toggle="tab" href="#recheckeddata"> Recheck <span class="badge"><?php echo $rechecked;?></span></a></li>
                  <li><a data-toggle="tab" href="#canceleddata"> Canceled <span class="badge"><?php echo $cancelled;?></span></a></li>
      					</ul>
      				</div>
      				<!-- /.panel-heading -->

  				<div class="panel-body">
                  <div class="table-responsive">
                    <div class="tab-content">
                      <!--Fetch All Records -->
                      <div id="home" class="tab-pane fade in active">
                        <table class="table table-striped table-condensed table-bordered optrdatatbl">
                          <thead>
                            <tr class="bg-primary">
                              <th></th>
                              <th>Location</th>
                              <th>No. of Person</th>
                              <th>Raised By</th>
                              <th>Raised on</th>
                              <th>Previous Rates</th>
                              <th>Amount</th>
                              <th>Applicable from</th>
                              <th>Status</th>
                              <th>Pending with</th>
                              <th>View</th>
                            </tr>
                          </thead>
                          <tbody>

                                <tr>
                                    <td align="center"></td>
                                    <td class="text-left text-primary"></td>
                                    <td class="text-left"></td>
                                    <td class="text-left"></td>
                                    <td class="text-left"></td>
                                    <td class="text-center"></td>
                                    <td class="text-left"></td>
                                    <td class="text-left"></td>

                                    <td class="text-left">

                                    </td>

                                    <td align="left" width="10%">

                                    </td>
                                </tr>


                          </tbody>
                        </table>
                      </div>

                      <!--Fetch All Pending Records -->
                      <div id="pendingdata" class="tab-pane fade">
                        <table class="table table-striped table-condensed table-bordered optrdatatbl">
                          <thead>
                            <tr class="bg-primary">
                              <th></th>
                              <th>Operator</th>
                              <th>Project</th>
                              <th>SubProject</th>
                              <th>State</th>
                              <th>District</th>
                              <th>Block</th>
                              <th>Habitat</th>
                              <th>Status</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            if($sesid==1){
                              $sts = "1";
                            }
                            else{
                              $sts = "Pend";
                            }
                            $arrDatas = $objOptrPayment->fetchAllDatas($sts);
                            if($arrDatas !="" || $arrDatas !=null)
                            {
                              $i = 1;
                              foreach($arrDatas as $datas)
                              {
                                $rowid = base64_encode($datas->id);
                                $aprvstatus = $datas->approvalstatus;
                                $holdstatus = $datas->holdstatus;
                                $status = $datas->status;
                                $optrid = base64_encode($datas->operatorid);
                              ?>
                                <tr>
                                  <td align="center"><?php echo $i;?></td>
                                  <td class="text-left text-primary"><?php echo $datas->operatorname;?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getProjectName($datas->prjid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getSubProjectName($datas->subprjid, $datas->prjid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getStateName($datas->stateid);?></td>
                                  <td class="text-center"><?php echo $objOptrPayment->getDistrictName($datas->distid, $datas->stateid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getBlockName($datas->blockid, $datas->stateid, $datas->distid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getHabitatName($datas->habitatid, $datas->stateid, $datas->distid, $datas->blockid);?></td>

                                  <td class="text-left">
                                    <?php
                                    if($aprvstatus==0 && $holdstatus==0 && $status==1){
                                      echo "Pending";
                                    }
                                     if($aprvstatus==1){
                                      echo "<span class='text-primary'> 1st Stage Approved </span>";
                                    }
                                    /* if($aprvstatus==2){
                                      echo "<span class='text-success'> 2nd Stage Approved </span>";
                                    }
                                    if($aprvstatus==0 && $holdstatus==1){
                                      echo "<span class='text-warning'> Recheck </span>";
                                    }
                                    if($aprvstatus==0 && $holdstatus==0 && $status==0){
                                      echo "<span class='text-danger'> Cancelled </span>";
                                    } */?>
                                  </td>

                                  <td align="left" width="10%">
                                    <?php
                                    $enteredid = $datas->enteredby;
                                    if($enteredid==$sesid && ($aprvstatus==2))
                                    {?>
                                      <a class='text-danger' href="addnewoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=rplc"> Replace </a>
                                    <?php
                                    }

                                    if($enteredid==$sesid && $aprvstatus==0 && $holdstatus==0 && $status==1)
                                    {?>
                                     <a class='text-warning' href="editoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=oedt"> Edit </a>
                                    <?php
                                    }?>
                                    <a class='text-success' href="optrdetails.php?id=<?=$rowid;?>&opid=<?=$optrid;?>"> View </a>
                                  </td>
                                </tr>
                              <?php
                              $i++;
                              }
                            }?>
                          </tbody>
                        </table>
                      </div>

                      <!--Fetch All Approved Records -->
                      <div id="approveddata" class="tab-pane fade">
                        <table class="table table-striped table-condensed table-bordered optrdatatbl">
                          <thead>
                            <tr class="bg-primary">
                              <th></th>
                              <th>Operator</th>
                              <th>Project</th>
                              <th>SubProject</th>
                              <th>State</th>
                              <th>District</th>
                              <th>Block</th>
                              <th>Habitat</th>
                              <th>Status</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $sts = "Approved";
                            $arrDatas = $objOptrPayment->fetchAllDatas($sts);
                            if($arrDatas !="" || $arrDatas !=null)
                            {
                              $i = 1;
                              foreach($arrDatas as $datas)
                              {
                                $rowid = base64_encode($datas->id);
                                $aprvstatus = $datas->approvalstatus;
                                $holdstatus = $datas->holdstatus;
                                $status = $datas->status;

                                $optrid = base64_encode($datas->operatorid);
                              ?>
                                <tr>
                                  <td align="center"><?php echo $i;?></td>
                                  <td class="text-left text-primary"><?php echo $datas->operatorname;?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getProjectName($datas->prjid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getSubProjectName($datas->subprjid, $datas->prjid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getStateName($datas->stateid);?></td>
                                  <td class="text-center"><?php echo $objOptrPayment->getDistrictName($datas->distid, $datas->stateid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getBlockName($datas->blockid, $datas->stateid, $datas->distid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getHabitatName($datas->habitatid, $datas->stateid, $datas->distid, $datas->blockid);?></td>

                                  <td class="text-left">
                                    <?php
                                    /* if($aprvstatus==0){
                                      echo "Pending";
                                    }
                                    if($aprvstatus==1){
                                      echo "<span class='text-primary'> 1st Stage Approved </span>";
                                    } */
                                    if($aprvstatus==2){
                                      echo "<span class='text-success'> 2nd Stage Approved </span>";
                                    }
                                    /* if($aprvstatus==3){
                                      echo "<span class='text-warning'> Recheck </span>";
                                    } */?>
                                  </td>

                                  <td align="left" width="10%">
                                    <?php
                                    $enteredid = $datas->enteredby;
                                    if($enteredid==$sesid && ($aprvstatus==2))
                                    {?>
                                      <a class='text-danger' href="addnewoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=rplc"> Replace </a>
                                    <?php
                                    }

                                    /* if($enteredid==$sesid && ($aprvstatus==0 || $aprvstatus==3))
                                    {?>
                                      <a class='text-warning' href="addnewoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>"> Edit </a>
                                    <?php
                                    } */?>
                                    <a class='text-success' href="optrdetails.php?id=<?=$rowid;?>&opid=<?=$optrid;?>"> View </a>
                                  </td>
                                </tr>
                              <?php
                              $i++;
                              }
                            }?>
                          </tbody>
                        </table>
                      </div>

                      <!--Fetch All Rechecked Records -->
                      <div id="recheckeddata" class="tab-pane fade">
                        <table class="table table-striped table-condensed table-bordered optrdatatbl">
                          <thead>
                            <tr class="bg-primary">
                              <th></th>
                              <th>Operator</th>
                              <th>Project</th>
                              <th>SubProject</th>
                              <th>State</th>
                              <th>District</th>
                              <th>Block</th>
                              <th>Habitat</th>
                              <th>Status</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $sts = "Rechecked";
                            $arrDatas = $objOptrPayment->fetchAllDatas($sts);
                            if($arrDatas !="" || $arrDatas !=null)
                            {
                              $i = 1;
                              foreach($arrDatas as $datas)
                              {
                                $rowid = base64_encode($datas->id);
                                $aprvstatus = $datas->approvalstatus;
                                $holdstatus = $datas->holdstatus;
                                $status = $datas->status;

                                $optrid = base64_encode($datas->operatorid);
                              ?>
                                <tr>
                                  <td align="center"><?php echo $i;?></td>
                                  <td class="text-left text-primary"><?php echo $datas->operatorname;?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getProjectName($datas->prjid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getSubProjectName($datas->subprjid, $datas->prjid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getStateName($datas->stateid);?></td>
                                  <td class="text-center"><?php echo $objOptrPayment->getDistrictName($datas->distid, $datas->stateid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getBlockName($datas->blockid, $datas->stateid, $datas->distid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getHabitatName($datas->habitatid, $datas->stateid, $datas->distid, $datas->blockid);?></td>

                                  <td class="text-left">
                                    <?php
                                    /* if($aprvstatus==0 && $holdstatus==0 && $status==1){
                                      echo "Pending";
                                    }
                                    if($aprvstatus==1){
                                      echo "<span class='text-primary'> 1st Stage Approved </span>";
                                    }
                                    if($aprvstatus==2){
                                      echo "<span class='text-success'> 2nd Stage Approved </span>";
                                    } */
                                    if($aprvstatus==0 && $holdstatus==1){
                                      echo "<span class='text-warning'> Recheck </span>";
                                    }
                                    /* if($aprvstatus==0 && $holdstatus==0 && $status==0){
                                      echo "<span class='text-danger'> Cancelled </span>";
                                    } */?>
                                  </td>

                                  <td align="left" width="10%">
                                    <?php
                                    $enteredid = $datas->enteredby;
                                    /* if($enteredid==$sesid && ($aprvstatus==2))
                                    {?>
                                      <a class='text-danger' href="addnewoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=rplc"> Replace </a>
                                    <?php
                                    } */
                                    if($enteredid==$sesid && $aprvstatus==0 && $holdstatus==1 && $status==1)
                                    {?>
                                      <a class='text-warning' href="editoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=oedt"> Edit </a>
                                    <?php
                                    }
                                    ?>
                                    <a class='text-success' href="optrdetails.php?id=<?=$rowid;?>&opid=<?=$optrid;?>"> View </a>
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
                      <div id="canceleddata" class="tab-pane fade">
                        <table class="table table-striped table-condensed table-bordered optrdatatbl">
                          <thead>
                            <tr class="bg-primary">
                              <th></th>
                              <th>Operator</th>
                              <th>Project</th>
                              <th>SubProject</th>
                              <th>State</th>
                              <th>District</th>
                              <th>Block</th>
                              <th>Habitat</th>
                              <th>Status</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $sts = "Cancelled";
                            $arrDatas = $objOptrPayment->fetchAllDatas($sts);
                            if($arrDatas !="" || $arrDatas !=null)
                            {
                              $i = 1;
                              foreach($arrDatas as $datas)
                              {
                                $rowid = base64_encode($datas->id);
                                $aprvstatus = $datas->approvalstatus;
                                $holdstatus = $datas->holdstatus;
                                $status = $datas->status;
                                $optrid = base64_encode($datas->operatorid);
                              ?>
                                <tr>
                                  <td align="center"><?php echo $i;?></td>
                                  <td class="text-left text-primary"><?php echo $datas->operatorname;?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getProjectName($datas->prjid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getSubProjectName($datas->subprjid, $datas->prjid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getStateName($datas->stateid);?></td>
                                  <td class="text-center"><?php echo $objOptrPayment->getDistrictName($datas->distid, $datas->stateid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getBlockName($datas->blockid, $datas->stateid, $datas->distid);?></td>
                                  <td class="text-left"><?php echo $objOptrPayment->getHabitatName($datas->habitatid, $datas->stateid, $datas->distid, $datas->blockid);?></td>

                                  <td class="text-left">
                                    <?php
                                    /* if($aprvstatus==0 && $holdstatus==0 && $status==1){
                                      echo "Pending";
                                    }
                                    if($aprvstatus==1){
                                      echo "<span class='text-primary'> 1st Stage Approved </span>";
                                    }
                                    if($aprvstatus==2){
                                      echo "<span class='text-success'> 2nd Stage Approved </span>";
                                    }
                                    if($aprvstatus==0 && $holdstatus==1){
                                      echo "<span class='text-warning'> Recheck </span>";
                                    }*/
                                    if($aprvstatus==3 && $holdstatus==0 && $status==0){
                                      echo "<span class='text-danger'> Cancelled </span>";
                                    }?>
                                  </td>

                                  <td align="left" width="10%">
                                    <a class='text-success' href="optrdetails.php?id=<?=$rowid;?>&opid=<?=$optrid;?>"> View </a>
                                  </td>
                                </tr>
                              <?php
                              $i++;
                              }
                            }?>
                          </tbody>
                        </table>
                      </div>

                    </div>
                  </div>
                  <!-- /.table-responsive -->
                </div>
                <!-- /.panel-body -->
              </div>
              <!-- /.panel -->
            </div>
          <!-- //Body Ends Here -->
          </div>
          <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
  </body>

  <script>
    $(document).ready(function(){
      startclock ();
      $('.optrdatatbl').DataTable({
        pagingType: "full_numbers",
        // stateSave: true
      });
    });
  </script>
</html>
