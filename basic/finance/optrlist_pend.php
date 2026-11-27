<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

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

      .glyphicon-refresh-animate {
        -animation: spin .7s infinite linear;
        -webkit-animation: spin2 .7s infinite linear;
      }

      @-webkit-keyframes spin2 {
        from { -webkit-transform: rotate(0deg);}
        to { -webkit-transform: rotate(360deg);}
      }

      @keyframes spin {
        from { transform: scale(1) rotate(0deg);}
        to { transform: scale(1) rotate(360deg);}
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

            <h4 class="page-header"> OPERATOR LISTS </h4>

          </div>

          <!-- /.col-lg-12 -->

        </div>

         

        <!-- /.row -->

        <div class="row">

        <!-- Body Starts Here -->   

          <div class="col-lg-12">

            <button onClick='javascript:location.href="addnewoptr.php"' class="btn btn-info btn-xs">Add New Operator</button>

            <button id="showModal" class="btn btn-info btn-xs" data-target="#myModal" data-toggle="modal" data-backdrop="static" data-keyboard="false">Export Data</button>

            <br/> <br/>

            <div class="panel panel-default">

                  <div class="panel-heading">

                     <?php

                # Calculate All Records

                $allrecords = mysqli_query($con, "SELECT * FROM prj_optr_master");

                $numRows = mysqli_num_rows($allrecords);

                if($numRows > 0){
                  $totrecord = $numRows;
                }else{
                  $totrecord = "";
                }


                     # Calculate Total Pending Records

                     if($sesid==89){

                       $sql1 = "SELECT count(approvalstatus) as totpending FROM prj_optr_master WHERE approvalstatus='1' AND status='1'";

                     }else{

                       $sql1 = "SELECT count(approvalstatus) as totpending FROM prj_optr_master WHERE approvalstatus='0' AND holdstatus='0' AND status='1'";

                     }



                     $result1 = mysqli_query($con, $sql1);

                     $arrpendingdata = mysqli_fetch_object($result1);

                     $pending = $arrpendingdata->totpending;

                     if($pending==0){

                       $pending = "";

                     }else{

                       $pending = $pending;

                     }



                     # Calculate Total Approved Records

                     $sql3 = "SELECT count(approvalstatus) as totapproved FROM prj_optr_master WHERE approvalstatus='2' AND status='1'";

                     $result3 = mysqli_query($con, $sql3);

                     $arrapprvdata = mysqli_fetch_object($result3);

                     $apprvd = $arrapprvdata->totapproved;

                     if($apprvd==0){

                       $apprvd = "";

                     }else{

                       $apprvd = $apprvd;

                     }



                     # Calculate Total Recheck Records

                     $sql5 = "SELECT count(approvalstatus) as totrecheck FROM prj_optr_master WHERE approvalstatus='0' AND holdstatus='1' AND status='1'";

                     $result5 = mysqli_query($con, $sql5);

                     $arrrecheckdata = mysqli_fetch_object($result5);

                     $rechecked = $arrrecheckdata->totrecheck;

                     if($rechecked==0){

                       $rechecked = "";

                     }else{

                       $rechecked = $rechecked;

                     }



                # Calculate Total Cancelled Records

                $sql6 = "SELECT count(approvalstatus) as totcanceled FROM prj_optr_master WHERE approvalstatus='3' AND holdstatus='0' AND status='0'";

                     $result6 = mysqli_query($con, $sql6);

                     $arrcancelleddata = mysqli_fetch_object($result6);

                     $cancelled = $arrcancelleddata->totcanceled;

                     if($cancelled==0){

                       $cancelled = "";

                     }else{

                       $cancelled = $cancelled;

                     }

                     ?>

               <ul class="nav nav-tabs">
                  <li><a href="optrlist.php"> All <span class="badge"><?php echo $totrecord;?></span></a></li>
                  <li class="active"><a href="optrlist_pend.php"> Pending <span class="badge"><?php echo $pending;?></span></a></li>
                  <li><a href="optrlist_aprv.php"> Approved <span class="badge"><?php echo $apprvd;?></span></a></li>
                  <li><a href="optrlist_rchk.php"> Recheck <span class="badge"><?php echo $rechecked;?></span></a></li>
                  <li><a href="optrlist_cncl.php"> Canceled <span class="badge"><?php echo $cancelled;?></span></a></li>
               </ul>

                  </div>

                  <!-- /.panel-heading -->

           
            <div class="panel-body">

                  <div class="table-responsive">

                    <div class="tab-content">

                      <!--Fetch All Pending Records -->

                      <div id="pendingdata" class="tab-pane fade in active">

                        <table class="table table-striped table-condensed table-bordered optrdatatbl"> 

                          <thead>

                            <tr class="bg-primary">

                              <th></th>

                              <th>Operator</th>
                              <th>Contact Number</th>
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

                            if($sesid==89){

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
                                  <td class="text-left text-primary"><?php echo $datas->operatorcontact;?></td>
                                  <td class="text-left"><?php echo $datas->pname;?></td> 
                                  <td class="text-left"><?php echo $datas->spname;?></td>
                                  <td class="text-left"><?php echo $datas->sname;?></td> 
                                  <td class="text-center"><?php echo $datas->distname;?></td>
                                  <td class="text-left"><?php echo $datas->blockname;?></td>
                                  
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
                                    $tempid = 544;

                                    if($enteredid==$sesid && ($aprvstatus==2))
                                    {?>
                                      <a class='btn btn-warning btn-xs' href="addnewoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=rplc"> Replace </a>
                                    <?php
                                    }

                                    //if($enteredid==$sesid && $aprvstatus==0 && $holdstatus==0 && $status==1)
                                    if($sesid==$tempid && $aprvstatus==0 && $holdstatus==0 && $status==1)
                                    {?>
                                     <a class='btn btn-danger btn-xs' href="editoptr.php?id=<?=$rowid;?>&opid=<?=$optrid;?>&key=oedt"> Edit </a>
                                    <?php
                                    }?>

                                    <a class='btn btn-info btn-xs' href="optrdetails.php?id=<?=$rowid;?>&opid=<?=$optrid;?>"> View </a>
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

    <?php require_once('../footer.php'); ?>

    </div>

    <!-- /#wrapper -->

   

    <!-- Metis Menu Plugin JavaScript -->

    <script src="../js/metisMenu.min.js"></script>



    <!-- Custom Theme JavaScript -->

    <script src="../js/startmin.js"></script>

    <!-- Modal For Downloading Operator Project & Sub-project wise -->
    <div class="modal fade" id="myModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" id="closeBtn">&times;</button>
            <h6 class="modal-title text-primary">Export Operator Details</h6>
          </div>

          <div class="modal-body">
            <form method="GET" id="modalForm" action="operatorcsv.php">
              <div class="row">
                <div class="col-lg-12">
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="project">Project Name</label>
                      <?php
                      echo "<select class='form-control' name='selprojname' id='selprojname' required>";
                      $sql1 = "SELECT id, pname FROM `prj_project` WHERE status='1' ORDER BY pname";
                      $result1 = mysqli_query($con, $sql1);
                      $numrows = mysqli_num_rows($result1);
                      if($numrows > 0){
                        echo "<option value=''>--Select--</option>";
                        while($projdata = mysqli_fetch_object($result1)){
                          echo "<option value='$projdata->id'> $projdata->pname </option>";
                        }
                      }
                      echo "</select>";
                      ?>
                    </div>
                  </div>

                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="subprj">Sub Project</label>
                      <select class='form-control' name='selsubprj' id='selsubprj' required>
                        <option value=''>--Select--</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <br/>

              <div class="row" id="imgDiv">
                <div class="col-lg-12 text-center"> 
                  <button class="btn btn-md btn-info">
                    <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate"></span> &nbsp; <i>Wait while fetching datas.....</i>
                  </button>
                </div>
              </div>

              <br/>
              <div class="row" id="btnDiv">
                <h5 id="successMsg" class="text-success text-center"></h5>
                <div class="col-lg-12 text-center"> <button type="submit" class="btn btn-success btn-xs" name="downloadData">Download Data</button> </div>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div> <!------- Modal End ------------>

  </body>

  <script>
    $(document).ready(function(){ 
      startclock ();
      $('#btnDiv').hide();
      $('#imgDiv').hide();

      $('.optrdatatbl').DataTable({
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

      $('#selprojname').on('change', function() {
        var prjVal = $("#selprojname").val();
        $('#btnDiv').hide();
        $.ajax({
          url: "operator_payment/ajaxprojdetails.php",
          type: "GET",
          data: {proj_id:prjVal},
          success: function(data){
            $("#selsubprj").html(data);
          }
        });
      });

      $('#selsubprj').on('change', function() {
        var prjVal = $("#selprojname").val();
        var subprjVal = $("#selsubprj").val();

        $('#btnDiv').hide();
        $('#imgDiv').hide();

        if(prjVal!="" && subprjVal!=""){
          $('#imgDiv').show();

          $('#imgDiv').delay(3000).fadeOut('slow');
          $('#btnDiv').delay(3001).show('slow');
        }
      });

      $('#closeBtn').on('click', function() {
        $('#modalForm').trigger("reset");
        $('#btnDiv').hide();
      });

    });
  </script>

</html>

