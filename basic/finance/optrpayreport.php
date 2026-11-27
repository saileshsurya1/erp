<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>


<?php

error_reporting(0);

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

        /* overflow-x: hidden; */

        font-size:11px;

      }

      .table-responsive::-webkit-scrollbar{

        background: #CCC;

        border-radius:10px;

        height:10px;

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

          <div class="col-lg-12"><h4 class="page-header"> Operator's Payment Report </h4></div>

        </div>

         

        <div class="row well well-sm">

          <form method="POST">

            <div class="col-lg-12">



              <div class="col-lg-3">

                <div class="form-group">

                  <label for="rate">Project</label>

                  <select class="form-control" name="selproject" id="selproject" required>

                    <option value="">--Select--</option>

                    <?php

                    $sqlproj = "SELECT id, pname FROM `prj_project` WHERE status='1' ORDER BY pname";

                    $result = mysqli_query($con, $sqlproj);

                    $numrows = mysqli_num_rows($result);

                    if($numrows > 0){

                      while($projdata = mysqli_fetch_object($result)){

                        echo "<option value='$projdata->id'> $projdata->pname </option>";

                      }

                    }?>

                  </select>

                </div>

              </div>



              <div class="col-lg-3">

                <div class="form-group">

                  <label for="rate">Sub Project</label>

                  <select class="form-control" name="selsubproject" id="selsubproject">

                    <option value="">--Select--</option>

                  </select>

                </div>

              </div>



              <div class="col-lg-1">

                <div class="form-group">

                  <button type="submit" name="srchbtn" class="btn btn-sm btn-default" style="margin-top:22px">

                    <i class="fa fa-search" aria-hidden="true"></i> Search 

                  </button>

                </div>

              </div>



              <div class="col-lg-1">

                <div class="form-group">

                  <button onclick="javascript:location.href='optrpayreport.php'" class="btn btn-sm btn-default" style="margin-top:22px">

                    <i class="fa fa-refresh" aria-hidden="true"></i> Refresh 

                  </button>

                </div>

              </div>



              <div class="col-lg-3">

                <label class="text-center" style="margin-top:22px">No of Operators : <input type="text" id="txtrowscount" readonly style="width:40%" /> </label>

              </div>



            </div>

          </form>



          <div class="col-lg-12">

            <div class="panel panel-default">

              <div class="panel-body">

                <div class="table-responsive">

                  <table class="table table-striped table-condensed table-bordered" id="optrTable"> 

                    <thead>

                      <tr class="bg-primary">

                        <th>Slno</th>

                        <th>Operator Name</th>

                        <th>Contact No</th>

                        <th>District</th>

                        <th>Block</th>

                        <th>Panchayat</th>

                        <th>Village</th>

                        <th>Rate</th>

                        <th>No of Month Assigned</th>

                        <th>No of Month Paid</th>

                        <th>No of Month Pending</th>

                        <!-- <th>No of Month Requested</th> -->

                        <th>Total Amount Paid</th>

                        <th>Action</th>

                      </tr>

                    </thead>

                    <tbody id="tbody">

                      <?php

                      # Code for fetching Operators Payment Details after Payment (Reporting Page)

                      if(isset($_POST['srchbtn'])){

                        $projID = $_POST['selproject'];

                        $subProjID = $_POST['selsubproject'];



                        if(isset($projID) && $projID!="" && $subProjID==""){

                          $sqlquery = "SELECT pom.*, pop.* FROM `prj_optr_master` pom, `prj_optr_prjdetails` pop 

                          WHERE pom.`status`='1' AND pom.`approvalstatus`='2' AND pom.operatorid=pop.optrid AND pop.prjid='$projID' ORDER BY pom.operatorname";

                        }

                        if(isset($projID) && $projID!="" && isset($subProjID) && $subProjID!=""){

                          $sqlquery = "SELECT pom.*, pop.* FROM `prj_optr_master` pom, `prj_optr_prjdetails` pop 

                          WHERE pom.`status`='1' AND pom.`approvalstatus`='2' AND pom.operatorid=pop.optrid AND pop.prjid='$projID' AND pop.subprjid='$subProjID' 

                          ORDER BY pom.operatorname";

                        }

                      }

                      else{

                        $sqlquery = "SELECT * FROM `prj_optr_master` WHERE `status`='1' AND `approvalstatus`='2' ORDER BY operatorname";

                      }

                      

                      $fetchdatas = mysqli_query($con, $sqlquery);

                      $totrows = mysqli_num_rows($fetchdatas);

                      if($totrows > 0)

                      {

                        $i=1;

                        while($result = mysqli_fetch_object($fetchdatas))

                        { $rowid = $result->id;

                          $optrid = $result->operatorid;

                          $optrID = base64_encode($optrid);



                          $fetchList = mysqli_query($con,"SELECT `prjid`, `subprjid`, `stateid`, `distid`, `blockid`, `gpid`, `villageid`, `fromdate`, `todate` FROM `prj_optr_prjdetails` WHERE `optrid`='$optrid'");

                          $arrData = mysqli_fetch_object($fetchList);



                          $prjid = $arrData->prjid;

                          $subprjid = $arrData->subprjid;



                          $stateid = $arrData->stateid;

                          $distid = $arrData->distid;

                          $blockid = $arrData->blockid;

                          $gpid = $arrData->gpid;

                          $villageid = $arrData->villageid;



                          $fromDate = $arrData->fromdate;

                          $toDate = $arrData->todate;

                        ?>

                          <tr>

                            <td> <?php echo $i; ?> </td>

                            <td class="text-primary"> <?=$result->operatorname;?> </td>

                            <td> <?php echo $result->operatorcontact;?> </td>

                            <td> <?php echo $districtname = $objOptrPayment->getDistrictName($distid, $stateid);?> </td>

                            <td> <?php echo $blockname = $objOptrPayment->getBlockName($blockid, $stateid, $distid);?> </td>

                            <td> <?php echo $panchayatname = $objOptrPayment->getPanchayatName($gpid, $stateid, $distid, $blockid);?> </td>

                            <td> <?php echo $villagename = $objOptrPayment->getVillageName($villageid, $stateid, $distid, $blockid, $gpid);?> </td>

                            <td> 

                              <?php

                              $sqlrate = mysqli_query($con,"SELECT `optrrate` FROM `prj_optr_rate` WHERE `operatorid`='$optrid' AND `projectid`='$prjid' AND `subprojectid`='$subprjid' AND `aprvstatus`='2'");

                              $numrows = mysqli_num_rows($sqlrate);

                              if($numrows > 0){

                                $getData = mysqli_fetch_object($sqlrate);

                                $optcost = $getData->optrrate;

                                if($optcost==""){$optcost = 0;}

                                else{$optcost = $optcost;}

                                echo $optcost;

                              }

                              else{echo "<span class='text-danger'> Not Assigned </span>";}

                              ?>

                            </td>



                            <td>

                              <?php

                              $ts1 = strtotime($fromDate);

                              $ts2 = strtotime($toDate);



                              $year1 = date('Y', $ts1);

                              $year2 = date('Y', $ts2);



                              $month1 = date('m', $ts1);

                              $month2 = date('m', $ts2);



                              echo $noofmonths = (($year2 - $year1) * 12) + ($month2 - $month1) + 1;

                              ?>

                            </td>



                            <td> <?php echo $totpaidmonth = $objOptrPayment->optrTotalPaidMonth($optrid,$optcost);?> </td>



                            <td> <?php echo $totpendmonth = $objOptrPayment->optrTotalPendingMonth($optrid,$noofmonths,$optcost);?> </td>



                            <!-- <td> 0 </td> -->



                            <td>

                              <?php

                              $paidAmnt = $objOptrPayment->optrTotalPaidAmnt($optrid);

                              echo round($paidAmnt, 2);

                              ?> 

                            </td>



                            <td> <a class='btn btn-info btn-xs' href="optrdetails.php?opid=<?=$optrID;?>"> Details </a> </td>

                          </tr>

                        <?php

                        $i++;

                        }

                      }?>

                    </tbody>

                  </table>

                  <input type="hidden" id="hidrowscount" value="<?php echo $totrows;?>" readonly />

                </div> <!-- /.table-responsive -->

              </div> <!-- /.panel-body -->

              

            </div>

            <!-- /.panel -->

          </div>              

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



    <script>

      $(document).ready(function(){ 

        startclock ();



        $('#optrTable').DataTable({

          dom: 'lBfrtip',
          pagingType: "full_numbers",
          //scrollX: true,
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



        // When Page is Load, then Show total number of rows

        $("#txtrowscount").val($("#hidrowscount").val());

       

        //Fetching Sub Project Name

        $('#selproject').on('change', function(){

          var prjid = $("#selproject").val();

          $.ajax({

            url: "operator_payment/ajaxprojdetails.php",

            type: "GET",

            data: {proj_id:prjid},

            success: function(data){

              $("#selsubproject").html(data);

            }

          });

        });



        //Fetch Operators Payment Details when Sub-project will change

        /*$('#selsubproject').on('change', function(){

          var projectid = $("#selproject").val();

          var subprojectid = $("#selsubproject").val();

        });*/

        

      });

    </script>

  </body>

</html>

