<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible -->
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Procurement Order Status: Suryam Group</title>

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

        <!-- Data tables
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
 -->

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
      

    <script>
      function filterText()
      {
        var rex = new RegExp($('#filterText').val());
        if(rex =="/all/"){clearFilter()}else{
          $('.content').hide();
          $('.content').filter(function() {
          return rex.test($(this).text());
          }).show();
        }
      }
      
      function clearFilter()
        {
          $('.filterText').val('');
          $('.content').show();
        }
    </script>

        <script>
          $(document).ready(function() {
            startclock ();
          })
        </script>
<!--
        <script>
          $(document).ready(function() {
            startclock ();
            $('#proid').DataTable();
          })
        </script>
-->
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
                        <h4 class="page-header">Procurement Order Status</h4>
                    </div>
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
         
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span style="float:right;">
                                <form name='search' method='get'>
                                    <input type='text' name='ename' placeholder='Search Name' autocomplete='off' style="width:95px;" required>
                                    <input type='submit' value='Search' class="btn btn-success btn-xs">
                                </form>
                                </span>
                            <?php if(isset($_GET['ename'])) { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="po_status.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                            
                                <span>
                                    <tr>
                                        <td colspan="6">
                                            <select id='filterText' style='display:inline-block' onchange='filterText()'>
                                                <option disabled selected>Select</option>
                                                <option value="Completed">COMPLETE</option>
                                                <option value="Progress">PROGRESS</option>
                                                <option value="Pending">PENDING</option>
                                                <option value="all">All</option>
                                            </select>
                                        </td>
                                    </tr>
                                </span>
                            </div>
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="proid">
                                        <thead>

                                          <tr>
                                                <th>Sl. No</th>
                                                <th>PO No</th>
                                                <th>Date</th>
                                                <th>Project</th>
                                                <th>Complete Date</th>
                                                <th>Ageing</th>
                                                <th>Status</th>
                                                
                                                <th>Details</th>
                                          </tr>
                                        </thead>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num, x.po_no, x.created_on, x.prj_id, x.created_on as dte, a.pname FROM prj_po_order x, prj_project a WHERE x.prj_id=a.id ORDER BY x.id asc");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 150;                                 // How many items to show per page
    
    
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
    
    $next = $showing_limit + 1;                 // Next page is page + 1
    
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
    
        if(isset($_GET['ename'])) // For Search
                 {
            
                $ename = mysqli_real_escape_string($con,$_GET['ename']); // Prevent SQL-Injection
                $result = mysqli_query($con, "SELECT x.po_no, x.created_on, x.prj_id, a.`pname` FROM `prj_po_order` x, `prj_project` a WHERE x.prj_id=a.id AND (x.`po_no` LIKE '%$ename%' OR x.`created_on` LIKE '%$ename%' OR a.`pname` LIKE '%$ename%') ORDER BY x.`po_no` asc limit $start,$limit");

                 }
                 else // For Normal
                  {
                    
                    
    
        $result = mysqli_query($con,"SELECT x.po_no, x.created_on, x.prj_id, y.*, z.material_name as mat, a.pname FROM prj_po_order x, prj_dispatch_initial_po_material y, prj_material z, prj_project a WHERE x.po_no=y.po_no AND y.modl_id=z.id AND x.prj_id=a.id GROUP BY x.po_no ORDER BY x.po_no asc limit $start,$limit");


                  }
            
            $total_results = mysqli_num_rows($result);

        
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }


 $i = $start;

 while($nwobj = mysqli_fetch_object($result)) {

?>
  <tr class="content">
    <td><?php echo $i; ?></td>
    <td><?php echo $nwobj->po_no; ?></td>
    <td><?php echo $nwobj->created_on; ?></td>
    <td><?php echo $nwobj->pname; ?></td>
    <td>
        <?php
            $qrt1 = mysqli_query($con,"SELECT SUM(ordr_qty) as ttl_ordr FROM prj_dispatch_initial_po_material WHERE po_no = '$nwobj->po_no' ");
            $ftc2 = mysqli_fetch_object($qrt1);

            $qrt2 = mysqli_query($con,"SELECT SUM(dispatched_qty) as ttl_disp FROM prj_dispatch_initial_po_material WHERE po_no = '$nwobj->po_no'");
            $ftc1 = mysqli_fetch_object($qrt2);

            $qry3 = mysqli_query($con,"SELECT x.created_on FROM prj_dispatch x, prj_dispatch_initial_po_material y WHERE y.po_no = '$nwobj->po_no' AND x.`unique_id` = y.`unique_id` ORDER BY x.created_on DESC LIMIT 1 ");
            $ftc3 = mysqli_fetch_object($qry3);

            if(isset($ftc3->created_on)){echo $ftc3->created_on;}else{echo '';}
        ?>
    </td>
    <td>
        <?php
        if(isset($nwobj->created_on) && isset($ftc3->created_on)){
            $start_dte = strtotime($nwobj->created_on);
            $end_dte = strtotime($ftc3->created_on);
            $sec = $end_dte-$start_dte;
            $res = ceil($sec/86400);
            
                echo $res." days";
            }else{
                $start_dte = strtotime($nwobj->created_on);
                $enddate=date('Y-m-d H:i:s');
                $end_dte = strtotime($enddate);
                $sec = $end_dte-$start_dte;
                $res = ceil($sec/86400);
                    echo $res." days";
                //echo '';
            }
        ?>
    </td>
    <td><?php  if($ftc1->ttl_disp>=$ftc2->ttl_ordr){ echo "<b id='green' style='color:green;font-weight:bold;'>" ."Completed"."</b>"; }elseif($ftc1->ttl_disp<$ftc2->ttl_ordr & $ftc1->ttl_disp!=0){ echo "<b id='orange' style='color:orange;font-weight:bold;'>" ."Progress"; } elseif($ftc1->ttl_disp==0) { echo "<b id='red' style='color:red;font-weight:bold;'>" ."Pending"; } ?></td>
    
    
    <td nowrap>
        <a href="powise_report.php?po=<?php echo $nwobj->po_no; ?>&dt=<?php echo $nwobj->created_on; ?>&pid=<?php echo $nwobj->prj_id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs">
            <b>Details</b>
        </a>
    </td>
  </tr>
<?php $i++; } ?>

<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                    
<?php 
//Displaying Pagination. 
 if(!isset($_GET['ename']))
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
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
