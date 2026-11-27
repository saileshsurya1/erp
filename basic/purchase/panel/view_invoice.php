<?php require_once('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['id'])) // Delete query
{
$id = $_GET['id'];
$del="UPDATE `pur_invoice` SET `status`='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $delmsg="Invoice Deleted Successfully."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Invoice Details : Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">Invoice Details</h5>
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
                                <span><button onClick='javascript:location.href="invoice_process.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE INVOICE</button> 
                </span>
                
                <span style="float:right;">
                <form name='search' method='get'>
                  <input type='text' name='invc_no' placeholder='Search Invoice No' autocomplete='off' style="width:95px;" required>
                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                </form>
                </span> 
              <?php if(isset($_GET['invc_no']))  { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="view_invoice.php"' class="btn btn-primary btn-xs">Refresh</button>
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
                        <th>Ref No</th>
                        <th>Invoice Type</th>
                        <th>Invoice No</th>
                        <th>Invoice Date</th>
                        <th>Supplier Name</th>
                        <th>Organisation</th>
                        <th>Operations</th>
                      </tr> 
                    </thead> 
                  <tbody>


<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `pur_invoice` where `status`='1' ");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 50;                                 // How many items to show per page
    
  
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
        if(isset($_GET['invc_no'])) // For Search
          {
            $invc_no = mysqli_real_escape_string($con,$_GET['invc_no']); // Prevent SQL-Injection
        
            $result = mysqli_query($con,"SELECT x.*,DATE(x.`invc_date`) as indt,y.`organisation` FROM `pur_invoice` x, `prj_organisation` y WHERE x.`invc_no` LIKE '%$invc_no%' AND x.`organisation` = y.`id` AND x.`status` = '1' ORDER BY x.`id` DESC limit $start,$limit");

          }
        else // For Normal
          {
            $test = "SELECT x.*,DATE(x.`invc_date`) as indt,y.`organisation` FROM `pur_invoice` x, `prj_organisation` y WHERE x.`organisation` = y.`id` AND x.`status` = '1' ORDER BY x.`id` DESC limit $start,$limit";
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
                        <td><?php echo $fetchp->ref_no; ?></td> 
                        <td>
                          <?php
                            $pt =  $fetchp->invc_type;
                            if($pt == 'tax_invoice'){
                              echo "Tax Invoice";
                            }if($pt == 'debit_note'){
                              echo "Debit Note";
                            }if($pt == 'credit_note'){
                              echo "Credit Note";
                            }
                          ?>
                        </td>
                        <td><?php echo $fetchp->invc_no; ?></td>
                        <td><?php echo $fetchp->indt; ?></td>
                        <td><?php echo $fetchp->suplr_name; ?></td>
                        <td><?php echo $fetchp->organisation; ?></td>
                        <td nowrap>
                          <a class="btn btn-primary btn-xs" href="vw_invc_dtls.php?id=<?php echo $fetchp->id; ?>" style="text-decoration: none;"><b>VIEW</b></a>
                          <a class="btn btn-danger btn-xs" href="view_invoice.php?id=<?php echo $fetchp->id; ?>" style="text-decoration: none;"><b>DELETE</b></a>
                        </td>
                    </tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";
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
