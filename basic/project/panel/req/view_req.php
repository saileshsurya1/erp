<?php require_once('../../auth.php'); ?>

 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once('../../config.php'); ?>

<?php

if(isset($_GET['rid'])) // Delete query

{

$id = $_GET['rid'];

$del = "DELETE FROM `prj_requisition` WHERE `id`=".$id;

$delsql = mysqli_query($con , $del);



if($delsql) { $delmsg="Requisition Deleted Successfully."; }

}

?>

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Requisition Details: Suryam Group</title>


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

    

    <link rel="shortcut icon" href="images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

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
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- // -->



<!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">

        <script>

        $(document).ready(function() { 

          startclock ();

        })

        </script>



        <script>

$(document).ready(function() { 

  startclock ();

//   $('#proid').DataTable();

})

</script>
<script>
  $(document).ready(function () {
    $('#proid').DataTable({
      dom: 'lBfrtip',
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
  });

</script>

    </head>

    <body>



        <div id="wrapper">

            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

         <?php require_once('../../header.php'); // include Header Portion ?>

               

         <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

        <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">REQUISITION DETAILS</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

         

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   

          <div class="col-lg-12">

                        <div class="panel panel-default">

                            <div class="panel-heading">

                              <span> 

                                    <a href="view_req.php" class="btn btn-default btn-md active"><b>EPC Requisitions</b></a>  

                                    <a href="view_ofc_req.php" class="btn btn-info btn-xs"><b>Office Requisitions</b></a>

                                </span>

                                <span>

                                    <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="font-weight: bold; visibility: hidden;"></button>

                                    <!-- <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> --> 

                                </span>

                

                <span style="float:right;">

                <!-- <form name='search' method='get'>

                  <input type='text' name='search_by' placeholder='Search Name' autocomplete='off' style="width:95px;" required>

                  <input type='submit' value='Search' class="btn btn-success btn-xs">

                </form> -->

                </span> 

              

                            </div>

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped" id="proid">

                                        <thead> 

                                          <tr> 

                                                <th>Sl. No</th>

                                                <th>Req No</th>

                                                <th>Req Date</th>

                                                <th>Req Type</th>

                                                <th>Project Name</th>

                                                <th>Sub Project</th>

                                                <th>Billing Milestone</th>

                                                <th>BMS Amount</th>

                                                <th>Placed By</th>

                                                <th>Status</th>

                                                <th>Approval Date</th>

                                                <th>Approved By</th>

                                                <th>Operations</th>  

                                          </tr> 

                                        </thead> 

                                        <tbody>





<?php



        if(isset($_GET['search_by'])) // For Search

          {

            $search_by = mysqli_real_escape_string($con,$_GET['search_by']);

            $pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection

            $result = mysqli_query($con,"SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id,a.`approval_date`,b.`fullname`, c.`sub_bms`,c.`alias_name`,a.`approve` FROM `prj_requisition` x, `prj_order` y, `prj_order_details` z, `prj_req_approval` a, `mstr_emp` b, `prj_sub_bms` c WHERE x.`reqno` LIKE '%$search_by%' AND y.`id` = x.`project_name` AND x.`sub_work` = c.`id` AND x.`unique_id` = a.`unique_id` AND y.`unique_id` = z.`unique_id` AND a.`approved_by` = b.`id` AND x.`project_type` = 'EPC' ORDER BY x.`id` DESC limit $start,$limit");


          }

        else // For Normal

          {

            $emplyID = array("1","2","16","215","90","599","203","286","74"); // Setting Up the user id's who gonna access this.



            if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  

            { 

              //$pms = $_SESSION['ERP_SESS_ID'];

              $test = "SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' ORDER BY x.`id` DESC";

                    $result = mysqli_query($con,$test);

            }else{

              $usid = $_SESSION['ERP_SESS_ID'];

              $test = "SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' ORDER BY x.`id` DESC";

              $result = mysqli_query($con,$test);

            }

          }

        

          

    $total_results = mysqli_num_rows($result);

    if($total_results == 0) // Set For Record Not Found 

    {

      $Error_message="NO RECORDS FOUND.";

    }

   

$i=1; 

    while($fetchp=mysqli_fetch_object($result))

      {

?>

  <tr <?php if($fetchp->req_type=='Additional') { echo "style='background-color:#ff6f005e;'"; } else if($fetchp->req_type=='Manually' ) { echo "style='background-color:#FAFAD2;'"; } else { }?> > 

    <td><?php echo $i; ?></td> 

    <td><?php echo $fetchp->reqno; ?></td>

    <td><?php echo $fetchp->req_date; ?></td>

     <td>

      <?php

        $req_type = $fetchp->req_type;

         if($req_type == 'Additional'){

          echo "<b style='color:red;'>Additional</b>";

        }

        else if($req_type == 'Manually'){

          echo "<b style='color:red;'>Loose</b>";

        }else{

          echo $req_type;

        }

      ?>

    </td>

    <td><?php echo $fetchp->pname; ?></td>

    <td><?php echo $fetchp->spname; ?></td>

    <td><?php echo $fetchp->sub_bms." (". $fetchp->alias_name.")"; ?></td>

    <td><?php 

    $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$fetchp->unique_id' AND x.`material_name` = y.`id` AND x.`status`='1'");

      $tftch = mysqli_fetch_object($sql_fetchs);

                                   echo $tftch->tlvlu;

     ?></td>

    <td>

      <?php

        $place = mysqli_query($con, "SELECT b.`fullname` FROM `prj_requisition` x, `mstr_emp` b WHERE x.`reqno` = $fetchp->reqno AND x.`unique_id` ='$fetchp->unique_id' AND x.`placed_by` = b.`id` ");

        $placeby = mysqli_fetch_object($place);

        echo $placeby->fullname;

      ?>

    </td>

  <td>
       <?php if($fetchp->approve==0){echo'Pending at <b>Pintu Biswas </b>';}
            elseif($fetchp->approve==1){echo'Final Approved';}
            elseif($fetchp->approve==3){echo'1st satge Approved. Pending at <b>Vishwajeet Kumar,Sumit kumar,S.Vivekanand</b>';}
            elseif($fetchp->approve==4){echo'2nd stage Approved. Pending at <b>Kamlesh K Singh ,Akhilesh Kumar Singh</b>';}
            elseif($fetchp->approve==5){echo'Recheck';}
       else{echo'Cancelled';} 
       ?>
     </td>

    <?php

      $apv = mysqli_query($con, "SELECT *,DATE(approval_date) as adt FROM `prj_req_approval` WHERE `reqno` = $fetchp->reqno and `unique_id` ='$fetchp->unique_id' ");

      $apvby = mysqli_fetch_object($apv);

    ?>

    <td>

      <?php

        $apv_dt = $apvby->approval_date;

        if($apv_dt == ''){

          if($fetchp->approve==0)

          {

            echo "<b style='color:red;'>Not Approved</b>";

          }

          else{

            echo "--";

          }

        }else{

          echo $apvby->adt;

        }

      ?>

    </td>

    

    <td>

      <?php

        $apvd = $apvby->approved_by;

        if($apvd == ''){

          if($fetchp->approve==0)

          {

            echo "<b style='color:red;'>Not Approved</b>";

          }

          else{

            echo "--";

          }

        }else{

          $ft_apv = mysqli_query($con,"SELECT a.`fullname` FROM `prj_req_approval` x, `mstr_emp` a WHERE x.`reqno` = $fetchp->reqno AND x.`approved_by` = a.`id` and x.`unique_id` ='$fetchp->unique_id' ");

          $aprvd = mysqli_fetch_object($ft_apv);

          echo $aprvd->fullname;

        }

      ?>     

    </td>

    

    <td nowrap>

      <a href="view_rfq.php?id=<?php echo $fetchp->req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

      <!-- <a href="edit_receipt.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->

      <?php

        //$emplyID = array("1","2","16","215","90","74"); // Setting Up the user id's who gonna access this.

         $emplyID = array("316");

        if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  

        { 

      ?>

        <a href="view_req.php?rid=<?php echo $fetchp->req_id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a>

      <?php } ?>

    </td>

  </tr> 

<?php $i++; } ?>

<?php // Error Message For Record Not Found.

  if(isset($Error_message))

    {

  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";

    }

?>

                                        </tbody>

                                    </table>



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

        <center> <?php require_once('../../footer.php'); ?> </center>

        </div>

        <!-- /#wrapper -->



       



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

