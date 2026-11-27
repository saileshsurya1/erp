<?php require_once('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['id'])) // Delete query
{
  $id = $_GET['id'];
  if ($_SESSION['ERP_SESS_ID'] == '74') {

    $updt="UPDATE `pur_payment_approval` SET `one_level`='1' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  if ($_SESSION['ERP_SESS_ID'] == '83') {

    $updt="UPDATE `pur_payment_approval` SET `two_level`='1' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
  if ($_SESSION['ERP_SESS_ID'] == '1') {

    $updt="UPDATE `pur_payment_approval` SET `third_level`='1' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
  }
    if($updsql) { $delmsg="Approved Successfully."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Payment Approval : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
        <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
          startclock ();
        })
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
                        <h5 class="page-header" style="color: brown;">Payment Request Details</h5>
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
                                <span><button onClick='javascript:location.href="generate_po.php"' class="btn btn-success btn-xs" style="font-weight: bold;visibility: hidden;">RAISE PO</button> 
                </span>
                
                <span style="float:right;">
                <form name='search' method='get'>
                  <input type='text' name='po_no' placeholder='Search PO No' autocomplete='off' style="width:95px;" required>
                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                </form>
                </span> 
              <?php if(isset($_GET['po_no']))  { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="po_list.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span> 
              <?php } ?>
                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
            <table class="table table-striped">
              <thead> 
                      <tr> 
                        <th>Sl.no</th>
                        <th>PO No</th>
                        <th>Project</th>
                        <th>Sub Project</th> 
                        <th>Payment Type</th>
                        <th>Amount</th>
                        <th>Operations</th>
                      </tr> 
                    </thead> 
                  <tbody>


<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num, x.`po_no`, y.*, z.`pname`, a.`spname` FROM `pur_payment_approval` x, `pur_payment_req` y, `prj_project` z, `prj_subproject` a WHERE x.`one_level` = '1' AND x.`two_level` = '1' AND x.`third_level` = '1' AND y.`prj_id` = z.`id` AND y.`sp_id` = a.`id` ORDER BY `id` DESC");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 15;                                 // How many items to show per page
    
  
  if(isset($_GET['page'])) { 
    $page = $_GET['page'];
  } else {
    $page = 0;
  }
  
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
  
  $first_number = $prev+1;                    // Mid Portion 
  $showing_limit = $first_number+2;           // Pagination
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
        if ($page > 1) 
     {
      $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
      $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
     }
        else
     {
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

     }
    
    
    if ($page > $last_number)
         {
          for($i = $last_number; $i <= $last_number+2; $i++)
             
              {
                  $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
      }
    
        // Next button
        if ($page < $last_number)
        {
            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
        }
        else
        {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
        }
    
      
     $pagination.= "</div>\n";       
    }
        if(isset($_GET['po_no'])) // For Search
          {
            $po_no = mysqli_real_escape_string($con,$_GET['po_no']); // Prevent SQL-Injection
        
            $result = mysqli_query($con,"SELECT y.*,DATE(y.created_on) as apprv_date,y.id as po_id,z.`pname`, x.`spname`,a.`fullname` FROM `prj_po_order` y, `prj_project` z, `prj_subproject` x, `mstr_emp` a WHERE y.`po_no` LIKE '%$po_no%' AND y.`approve` = '1' AND y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`sp_id` = x.`id` ORDER BY y.`id` DESC limit $start,$limit"); 

          }
        elseif($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '215') // For Normal
          {
            $test = "SELECT x.`po_no`, y.*, z.`pname`, a.`spname` FROM `pur_payment_approval` x, `pur_payment_req` y, `prj_project` z, `prj_subproject` a WHERE x.`one_level` = '0' AND y.`prj_id` = z.`id` AND y.`sp_id` = a.`id` AND x.`unique_id` = y.`unique_id` ORDER BY `id` DESC limit $start,$limit";
            $result = mysqli_query($con,$test); // Modified later
        
        }
        elseif($_SESSION['ERP_SESS_ID'] == '83' || $_SESSION['ERP_SESS_ID'] == '215') // For Normal
          {
            $test = "SELECT x.`po_no`, y.*, z.`pname`, a.`spname` FROM `pur_payment_approval` x, `pur_payment_req` y, `prj_project` z, `prj_subproject` a WHERE x.`one_level` = '1' AND x.`two_level` = '0' AND y.`prj_id` = z.`id` AND y.`sp_id` = a.`id` AND x.`unique_id` = y.`unique_id` ORDER BY `id` DESC limit $start,$limit";
            $result = mysqli_query($con,$test); // Modified later
        
        }
        elseif($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '215') // For Normal
          {
            $test = "SELECT x.`po_no`, y.*, z.`pname`, a.`spname` FROM `pur_payment_approval` x, `pur_payment_req` y, `prj_project` z, `prj_subproject` a WHERE x.`one_level` = '1' AND x.`two_level` = '1' AND x.`third_level` = '0' AND y.`prj_id` = z.`id` AND y.`sp_id` = a.`id` AND x.`unique_id` = y.`unique_id` ORDER BY `id` DESC limit $start,$limit";
            $result = mysqli_query($con,$test); // Modified later
        
        }
        else // For Normal
          {
            $test = "SELECT x.`po_no`, y.*, z.`pname`, a.`spname` FROM `pur_payment_approval` x, `pur_payment_req` y, `prj_project` z, `prj_subproject` a WHERE x.`one_level` = '1' AND x.`two_level` = '1' AND x.`third_level` = '1' AND y.`prj_id` = z.`id` AND y.`sp_id` = a.`id` AND x.`unique_id` = y.`unique_id` ORDER BY `id` DESC limit $start,$limit";
            $result = mysqli_query($con,$test); // Modified later
        
        }
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
   
$i=$start; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
                    <tr> 
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetchp->po_no; ?></td>
                        <td><?php echo $fetchp->pname; ?></td>
                        <td><?php echo $fetchp->spname; ?></td>
                        <td>
                          <?php
                            $pt =  $fetchp->payment_type;
                            if($pt == 'advance'){
                              echo "Advance";
                            }if($pt == 'final'){
                              echo "Final";
                            }if($pt == 'intermediate'){
                              echo "Intermediate";
                            }
                            if($pt == 'credit'){
                              echo "Credit";
                            }
                          ?>
                        </td>
                        <td><?php echo "Rs. " .$fetchp->paid_amt; ?></td>
                        
                        <td nowrap>
                          <a class="btn btn-primary btn-xs" href="vw_payment_request.php?id=<?php echo $fetchp->id; ?>" style="text-decoration: none;"><b>VIEW</b></a>
                          <?php 
                            $apvID = array("74","83","1","215","216","2","219"); // Setting Up the user id's who gonna access this.
                            if (in_array($_SESSION['ERP_SESS_ID'], $apvID))  
                          { ?>
                            <a class="btn btn-success btn-xs" href="payment_approval.php?id=<?php echo $fetchp->id; ?>" style="text-decoration: none;" onClick="return confirm('Are you sure to Approve?');"><b>APPROVE</b></a>
                            <a class="btn btn-warning btn-xs" href="payment_approval.php?hid=<?php echo $fetchp->id; ?>" style="text-decoration: none;" onClick="return confirm('Are you sure to Hold?');"><b>HOLD</b></a>
                            <a class="btn btn-danger btn-xs" href="payment_approval.php?cid=<?php echo $fetchp->id; ?>" style="text-decoration: none;" onClick="return confirm('Are you sure to Cancel?');"><b>CANCEL</b></a>
                          <?php } ?>
                        </td>
                    </tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='7'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['client_name']))
    {
   echo $pagination;
    } 
?>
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
