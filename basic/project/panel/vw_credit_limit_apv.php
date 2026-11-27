<?php require_once('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible -->
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['id'])&&($_GET['type'])) // Update query
{
  $id = $_GET['id'];
  $type = $_GET['type'];
  
  if ($type == 'Vendor') {

    $updt="UPDATE `prj_credit_lmt_vndr` SET `is_approve`='1' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    include_once('Telegram/server/CrdtLmtApvTlgrm.php'); // Telegram Notification
  }
  if ($type == 'Supplier') {

    $updt="UPDATE `prj_credit_lmt_suplr` SET `is_approve`='1' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    include_once('Telegram/server/CrdtLmtApvTlgrm.php'); // Telegram Notification
  }
  if ($type == 'Employee') {

    $updt="UPDATE `prj_credit_lmt_empl` SET `is_approve`='1' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    include_once('Telegram/server/CrdtLmtApvTlgrm.php'); // Telegram Notification
  }
  if ($type == 'Others') {

    $updt="UPDATE `prj_credit_lmt_othr` SET `is_approve`='1' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    include_once('Telegram/server/CrdtLmtApvTlgrm.php'); // Telegram Notification
  }
  
    if($updsql) { $delmsg="Approved Successfully."; }
}
?>

<?php
if(isset($_GET['hid'])&&($_GET['type'])) // Update query
{
  $id = $_GET['hid'];
  $type = $_GET['type'];
  
  if ($type == 'Vendor') {

    $updt="UPDATE `prj_credit_lmt_vndr` SET `is_approve`='2' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  if ($type == 'Supplier') {

    $updt="UPDATE `prj_credit_lmt_suplr` SET `is_approve`='2' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  if ($type == 'Employee') {

    $updt="UPDATE `prj_credit_lmt_empl` SET `is_approve`='2' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  if ($type == 'Others') {

    $updt="UPDATE `prj_credit_lmt_othr` SET `is_approve`='2' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  
    if($updsql) { $delmsg="Approval On Hold."; }
}
?>

<?php
if(isset($_GET['cid'])&&($_GET['type'])) // Update query
{
  $id = $_GET['cid'];
  $type = $_GET['type'];
  
  if ($type == 'Vendor') {

    $updt="UPDATE `prj_credit_lmt_vndr` SET `is_approve`='3' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  if ($type == 'Supplier') {

    $updt="UPDATE `prj_credit_lmt_suplr` SET `is_approve`='3' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  if ($type == 'Employee') {

    $updt="UPDATE `prj_credit_lmt_empl` SET `is_approve`='3' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  if ($type == 'Others') {

    $updt="UPDATE `prj_credit_lmt_othr` SET `is_approve`='3' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  
    if($updsql) { $delmsg="Approval Cancelled."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Credit Limit Approval : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
  
  // $('#suplr_tbl').DataTable();
  // $('#empl_tbl').DataTable();
  // $('#othr_tbl').DataTable();
})
</script>

<script>
    $(document).ready(function(){

        $('#vndr_head').hide();
        $('#suplr_head').hide();
        $('#empl_head').hide();
        $('#othr_head').hide();

        $("#crdt_type").change(function(){

            var crdt = $("#crdt_type").val();
            if(crdt == 'Vendor'){
                $('#vndr_head').show();
                $('#suplr_head').hide();
                $('#empl_head').hide();
                $('#othr_head').hide();
                $('#vndr_tbl').DataTable();
            }
            if(crdt == 'Supplier'){
                $('#suplr_head').show();
                $('#vndr_head').hide();
                $('#empl_head').hide();
                $('#othr_head').hide();
                $('#suplr_tbl').DataTable();
            }
            if(crdt == 'Employee'){
                $('#empl_head').show();
                $('#suplr_head').hide();
                $('#vndr_head').hide();
                $('#othr_head').hide();
                $('#empl_tbl').DataTable();
            }
            if(crdt == 'Others'){
                $('#othr_head').show();
                $('#vndr_head').hide();
                $('#suplr_head').hide();
                $('#empl_head').hide();
                $('#othr_tbl').DataTable();
            }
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
                        <h4 class="page-header">Credit Limit Approval</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
      <?php if(isset($delmsg)) { echo "<b style=color:green;>".$delmsg."</b>"; } ?>   
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="credit_limit_req.php"' class="btn btn-success btn-xs" style="font-weight: bold;visibility: hidden;">RAISE REQUEST</button> 
                </span>
                                
                                <span style="float: right;">
                                    <select name="crdt_type" id="crdt_type" class="form-control">
                                        <option value="">Select Credit Type</option>
                                        <option value="Vendor">Vendor</option>
                                        <option value="Supplier">Supplier</option>
                                        <option value="Employee">Employee</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </span>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body" id="vndr_head">
                                <div class="table-responsive">
                                    <table id='vndr_tbl' class="table table-striped" width="100%">
                                        <thead> 
                                          <tr>
                                            <th style="text-align:center;">Sl.no</th>
                                            <th style="text-align:center;">Vendor Name</th>
                                            <th style="text-align:center;">JO No</th>
                                            <th style="text-align:center;">Job Order Value</th>
                                            <th style="text-align:center;">Credit %</th>
                                            <th style="text-align:center;">Credit Amount</th>
                                            <th style="text-align:center;">Operations</th>  
                                          </tr>
                                        </thead> 
                                        <tbody>


<?php
// Pagination

        if(isset($_GET['project_name'])) // For Search
          {
            $project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection
        
          $result = mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`"); 
          }
        else // For Normal
          {
        // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                $test = "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' ORDER BY x.`id` DESC";
        $result = mysqli_query($con,$test); // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
        
        }
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND";
    }
   
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
      {
?>
  <tr> 
    <td style="text-align:center;"><?php echo $cnt; ?></td> 
    <td style="text-align:center;"><?php echo $fetchp->vendor_name; ?></td>
    <td style="text-align:center;"><?php echo $fetchp->jo_no; ?></td>
    <td style="text-align:center;"><?php echo $fetchp->job_value; ?></td>
    <td style="text-align:center;"><?php echo $fetchp->vendor_credit_prcnt; ?></td>
    <td style="text-align:center;"><?php echo $fetchp->vendor_amount; ?></td>
    <td nowrap style="text-align:center;">
      <a href="?id=<?php echo $fetchp->id;?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a>
      <a href="?hid=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Hold?');"><b>Hold</b></a>
      <a href="?cid=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Cancel?');"><b>Cancel</b></a>    
    </td>
  </tr> 
<?php $cnt++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="panel-body" id="suplr_head">
                                <div class="table-responsive">

                                    <table id='suplr_tbl' class="table table-striped" width="100%">
                                        <thead> 
                                            <tr>
                                                <th style="text-align:center;">Sl.no</th>
                                                <th style="text-align:center;">Supplier Name</th>
                                                <th style="text-align:center;">PO No</th>
                                                <th style="text-align:center;">PO Order Value</th>
                                                <th style="text-align:center;">Credit %</th>
                                                <th style="text-align:center;">Credit Amount</th>
                                                <th style="text-align:center;">Operations</th>  
                                            </tr>
                                        </thead> 
                                        <tbody>


<?php
// Pagination

                if(isset($_GET['project_name'])) // For Search
                    {
                $project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection
              
                $result = mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`"); 
                    }
                else // For Normal
                    {
                // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                $test = "SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.suplr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' ORDER BY x.`id` DESC";
                $result = mysqli_query($con,$test); // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
                
                }
                    
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND";
        }
     
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
        {
?>
    <tr> 
       <td style="text-align:center;"><?php echo $cnt; ?></td> 
        <td style="text-align:center;"><?php echo $fetchp->supplier_name; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->po_no; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->po_value; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->suplr_credit_prcnt; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->suplr_amount; ?></td>
        <td nowrap style="text-align:center;">
            <a href="?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a>
            <a href="?hid=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Hold?');"><b>Hold</b></a>
            <a href="?cid=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Cancel?');"><b>Cancel</b></a>    
        </td>
    </tr> 
<?php $cnt++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="panel-body" id="empl_head">
                                <div class="table-responsive">

                                    <table id='empl_tbl' class="table table-striped" width="100%">
                                        <thead> 
                                            <tr>
                                                <th style="text-align:center;">Sl.no</th>
                                                <th style="text-align:center;">Employee Name</th>
                                                <th style="text-align:center;">Location</th>
                                                <th style="text-align:center;">Cost Centre</th>
                                                <th style="text-align:center;">Credit Amount</th>
                                                <th style="text-align:center;">Operations</th>  
                                            </tr>
                                        </thead> 
                                        <tbody>


<?php
// Pagination

                if(isset($_GET['project_name'])) // For Search
                    {
                $project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection
              
                $result = mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`"); 
                    }
                else // For Normal
                    {
                // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                $test = "SELECT x.*,y.fullname FROM `prj_credit_lmt_empl` x , `mstr_emp` y WHERE x.emplr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' ORDER BY x.`id` DESC";
                $result = mysqli_query($con,$test); // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
                
                }
                    
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND";
        }
     
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
        {
?>
    <tr> 
       <td style="text-align:center;"><?php echo $cnt; ?></td> 
        <td style="text-align:center;"><?php echo $fetchp->fullname; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->location; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->cst_cntr; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->emplr_amount; ?></td>
        <td nowrap style="text-align:center;">
            <a href="?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a>
            <a href="?hid=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Hold?');"><b>Hold</b></a>
            <a href="?cid=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Cancel?');"><b>Cancel</b></a>    
        </td>
    </tr> 
<?php $cnt++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="panel-body" id="othr_head">
                                <div class="table-responsive">

                                    <table id='othr_tbl' class="table table-striped" width="100%">
                                        <thead> 
                                            <tr>
                                                <th style="text-align:center;">Sl.no</th>
                                                <th style="text-align:center;">Name</th>
                                                <th style="text-align:center;">Location</th>
                                                <th style="text-align:center;">Credit Amount</th>
                                                <th style="text-align:center;">Operations</th>  
                                            </tr>
                                        </thead> 
                                        <tbody>


<?php
// Pagination

                if(isset($_GET['project_name'])) // For Search
                    {
                $project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection
              
                $result = mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`"); 
                    }
                else // For Normal
                    {
                // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                $test = "SELECT * FROM `prj_credit_lmt_othr` WHERE status ='1' AND `is_approve` = '0' ORDER BY `id` DESC";
                $result = mysqli_query($con,$test); // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
                
                }
                    
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND";
        }
     
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
        {
?>
    <tr> 
       <td style="text-align:center;"><?php echo $cnt; ?></td> 
        <td style="text-align:center;"><?php echo $fetchp->othr_name; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->othr_location; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->othr_amount; ?></td>
        <td nowrap style="text-align:center;">
            <a href="?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a>
            <a href="?hid=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Hold?');"><b>Hold</b></a>
            <a href="?cid=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Cancel?');"><b>Cancel</b></a>    
        </td>
    </tr> 
<?php $cnt++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
