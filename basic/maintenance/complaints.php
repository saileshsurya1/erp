<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(0); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">   

    <title>Complaints : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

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
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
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
                        <h4 class="page-header">All Complaints</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading" style="height: 40px;">
                        <div class="col-lg-4">
                          <span>
                            <button onClick='javascript:location.href="addcomplaint.php"' class="btn btn-success btn-xs" style="font-weight: bold;">REGISTER A COMPLAINT</button>
                          </span>
                        </div>
                        <div class="col-lg-4">
                          <span><center><strong style="color: #900000;"><?php if(isset($_GET['msg']) && $_GET['msg']=='404') { echo "Record Not Found"; } ?></strong></center></span>
                        </div>
                        <div class="col-lg-4">
                          <span style="float:right;">
                            <form name='search' method='get'>
                              <input type='text' name='cmplntsearch' placeholder='Search Ticket Number' autocomplete='off' style="width:140px;" required>
                              <input type='submit' value='Search' class="btn btn-success btn-xs">
                            </form>
                            </span>
                           <?php if(isset($_GET['cmplntsearch'])) { // Show Only if Search Action Performed ?>
                            <span style="float:right; padding-right:10px;">
                            <button onClick='javascript:location.href="complaints.php"' class="btn btn-primary btn-xs">Refresh</button>
                            </span>
                          <?php } ?>
                        </div>
                      </div>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th colspan="9">
                          <span style="float:right; padding-right:10px;">
                            <form method="post" class="form-inline" action="download_cmplnts.php">
                              <select name="emp_id" class="form-control" id="emp_id" style="width: 100px;">
                                <option value="ALL">ALL</option>
                                  <?php
                                    $empqry = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                                    while ($fthemp = mysqli_fetch_object($empqry)) {
                                      echo '<option value="'. $fthemp->id . '">' . $fthemp->fullname .'</option>';
                                    }
                                  ?>
                              </select>
                              <input type="submit" name="smtdown_cmp" value="Download" class="btn btn-warning btn-xs">
                            </form>
                          </span>
                        </th>
                      </tr>
                      <tr> 
                        <th>#</th>
                        <th>From</th>
                        <th>Assigned To</th>
                        <th>Ticket Number</th>
                        <th>Project Name</th>
                        <th>SubProject Name</th>
                        <th>Register Date</th>
                        <th>Complain Type</th>
                        <th>Ageing</th>
                        <th>Status</th>
                        <th>Closing Status</th>
                        <th>Close Date</th>
                        <th>Actions</th>
                      </tr> 
                    </thead>

                    <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `main_complaints` WHERE `status`='1'");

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
        if(isset($_GET['cmplntsearch'])) // For Search
        {
            $cmplntsearch = mysqli_real_escape_string($con,$_GET['cmplntsearch']); // Prevent SQL-Injection

            $result = mysqli_query($con,"SELECT x.*,y.pname,z.sname,a.spname,b.cname FROM `main_complaints` x, `prj_project` y, `mstr_status` z ,`prj_subproject` a,`main_complain_mstr` b  WHERE x.`ticket_number` LIKE '%$cmplntsearch%' AND x.`costcent`= y.`id` AND x.`sub_proj`=a.`id` AND x.`complaint_status`= z.`id` AND x.`cid`= b.`id` AND x.`status`='1'  GROUP BY x.`ticket_number` ORDER BY x.`created_on` DESC");
            
        }
        else // For Normal
            {
            $s_id =$_GET['sub_id'];
             $p_id = $_GET['p_id']; 
                          $habitat = $_GET['habitat'];          
         
        if(isset($_GET['sub_id']) && $_GET['p_id'] && $_GET['habitat']) 
               {
             $result = mysqli_query($con,"SELECT x.*,y.pname,z.sname,a.spname,b.cname FROM `main_complaints` x, `mstr_status` z , `prj_project` y,`prj_subproject` a,`main_complain_mstr` b WHERE x.`costcent`= ' $p_id' AND y.`id`='$p_id' AND x.`sub_proj`='$s_id' AND x.`sub_proj`=a.`id` AND x.`hid`='$habitat' AND  x.`complaint_status`= z.`id` AND x.`status`='1' AND x.`cid`= b.`id` GROUP BY x.`ticket_number` ORDER BY x.`created_on` DESC limit $start,$limit");
              }
         else
             {
            $result = mysqli_query($con,"SELECT x.*,y.pname,z.sname,a.spname,b.cname FROM `main_complaints` x, `prj_project` y, `mstr_status` z ,`prj_subproject` a ,`main_complain_mstr` b WHERE x.`costcent`= y.`id` AND x.`complaint_status`= z.`id` AND x.`status`='1' AND x.`sub_proj`=a.`id` AND x.`cid`= b.`id`  GROUP BY x.`ticket_number` ORDER BY x.`created_on` DESC limit $start,$limit");
            }
        }            
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found
        {
            $Error_message="NO RECORDS FOUND.";
        }

        $i=$start;
        while($fetch=mysqli_fetch_object($result))
          {
    ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $fetch->complaint_by; ?></td>
        <td>
          <?php
            $qry = mysqli_query($con, "SELECT y.fullname FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`ticket_number`= '$fetch->ticket_number' AND x.`cmplnt_assignedto`!=".$fetch->complaintby_id);

            $a = 1;
            while($fch = mysqli_fetch_object($qry)) {
              echo $a.". ".$fch->fullname."</br>";
              $a++;
            }
          ?>
        </td>
        <td><?php echo $fetch->ticket_number; ?></td>
            <td><?php echo $fetch->pname; ?></td>
            <td><?php echo $fetch->spname; ?></td>
            <td><?php echo $fetch->created_on; ?></td>
            <td><?php echo $fetch->cname; ?></td>
            <td><?php echo $fetch->clsdur; ?></td>
            <td><span style="color: #ff0000; font-weight: bold;"><?php echo $fetch->sname; ?></span></td>
            <td>
                <?php
                    $tktexist = mysqli_query($con, "SELECT `ticket_number` FROM `main_sitereports` WHERE `ticket_number`='$fetch->ticket_number'");
                    $cnttkt = mysqli_num_rows($tktexist);

                    // If Sitereports given under a ticket number
                    if ($cnttkt > 0) {
                      $fthclsdt = mysqli_query($con, "SELECT `created_on` FROM `main_sitereports` WHERE `ticket_number`='$fetch->ticket_number' AND `complaint_status`='5' ORDER BY `created_on` DESC");
                      $getclsdt = mysqli_fetch_object($fthclsdt);
                      $count = mysqli_num_rows($fthclsdt);

                      // Sitereports given & status closed
                      if ($count == 1) {
                        $crdt = date("Y-m-d", strtotime($getclsdt->created_on));
                        $cldt = date("Y-m-d", strtotime($fetch->closedt));
                        
                        if ($crdt > $cldt) {
                          $dt1 = date_create($cldt);
                          $dt2 = date_create($crdt);
                          $diff = date_diff($dt2,$dt1);
                          // $diffdays = $diff->format("%R%a");
                          $diffdays = $diff->format("%a");

                          // Sitereports given & status closed but closing date exceeded
                          echo "<span style='color: #d61818; font-weight: bold;'>".$diffdays." Days (Delayed)"."</span>";
                          }
                        }

                        // Sitereports given but status not closed
                        else if ($count == 0) {
                          $close = date("Y-m-d", strtotime($fetch->closedt));
                          $current = date("Y-m-d");

                          if ($current > $close) {
                            $fdt = date_create($close);
                            $sdt = date_create($current);
                            $diffcal = date_diff($sdt,$fdt);
                            $differ = $diffcal->format("%a");

                            // Sitereports given but status not closed & closing date exceeded
                            echo "<span style='color: #d61818; font-weight: bold;'>".$differ." Days (Delayed)"."</span>";
                          }

                          else {
                              // Sitereports given but status not closed & closing date not exceeded
                            echo "<span style='color: #1eb575; font-weight: bold;'>"."On Time"."</span>";
                          }
                        }
                    }

                    // If Sitereports not given under a ticket number
                    else if ($cnttkt == 0) {
                      $clsdt = date("Y-m-d", strtotime($fetch->closedt));
                      $crntdt = date("Y-m-d");

                      if ($crntdt > $clsdt) {
                        $dta = date_create($clsdt);
                        $dtb = date_create($crntdt);
                        $dtdiff = date_diff($dtb,$dta);
                        // $difference = $dtdiff->format("%R%a");
                        $difference = $dtdiff->format("%a");

                        // Sitereports not given & closing date exceeded
                        echo "<span style='color: #d61818; font-weight: bold;'>".$difference." Days (Delayed)"."</span>";
                      }

                      else {
                        // Sitereports not given but closing date not exceeded
                        echo "<span style='color: #1eb575; font-weight: bold;'>"."On Time"."</span>";
                      }
                    }
                ?>
            </td>
            <td>
              <?php
              // echo $fetch->complaint_status;
                      if ($fetch->complaint_status == '5') {
                        $cmpltqr = mysqli_query($con, "SELECT created_on FROM `main_sitereports` WHERE `ticket_number`= '".$fetch->ticket_number."' AND `complaint_status`='5'");
                        $fthcdt = mysqli_fetch_object($cmpltqr);
                        echo $cmpltdt = date("Y-m-d", strtotime($fthcdt->created_on));
                      }
                      else {
                        echo $cmpltdt = "Task is not completed yet";
                      }     
                ?>
            </td>
            <td nowrap>
                <a href="vwcomplaint.php?id=<?php echo $fetch->id; ?>&sub_proj=<?php echo $fetch->sub_proj; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                <button id="track<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>Track</strong></button>
            </td>
    </tr>

        <script>
        // This Script is Dynamic Hide/Show for "Tracking Report" Table.
        $(document).ready(function(){
            $("#showtrack<?php echo $fetch->id; ?>").hide();
            
            $("#track<?php echo $fetch->id; ?>").click(function(){
                $("#showtrack<?php echo $fetch->id; ?>").show();
            });
            $("#ctrack<?php echo $fetch->id; ?>").click(function(){
                $("#showtrack<?php echo $fetch->id; ?>").hide();
            });
        });
        </script>

        <?php
            if($fetch->complaint_status== 3 || $fetch->complaint_status== 2 || $fetch->complaint_status==1) {
                $color = "#009933";
            }   

            if($fetch->complaint_status== 6) {
                $color = "#cca300";
            }

            if($fetch->complaint_status== 5 || $fetch->complaint_status== 4) {
                $color = "#800000";
            }
        ?>
        <tr> 
            <td colspan='12'>
                <table class="table table-striped" id="showtrack<?php echo $fetch->id; ?>" border='5' bordercolor="<?php echo $color; ?>">
                    <tr> 
                        <th>#</th> 
                        <th>Report By</th>
                        <th>Work Update</th>
                        <th>Status</th>
                        <th>Reported Date</th>  
                        <th><button id="ctrack<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                    </tr>
                    <?php       
                        $selqry = mysqli_query($con, "SELECT x.created_on,x.wrkdtls,x.empfname,y.sname FROM `main_sitereports` x, `mstr_status` y WHERE x.`complaint_status`= y.`id` AND x.`complaint_id` = ". $fetch->id." AND x.`status`='1'");
                                                    
                        $k = 1;
                        while($fchqry = mysqli_fetch_object($selqry))
                        {
                    ?>
                    <tr> 
                        <td><?php echo $k; ?></td>
                        <td><?php echo $fchqry->empfname; ?></td>
                        <td><?php echo $fchqry->wrkdtls; ?></td>
                        <td><?php echo $fchqry->sname; ?></td>
                        <td><?php echo $fchqry->created_on; ?></td>
                        <td>&nbsp;</td>                                           
                    </tr>                  
                    <?php $k++; }   ?>
                </table> 
            </td>           
        </tr>
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
                </tbody>
            </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['cmplntsearch']))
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
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

   

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

    </body>
</html>
