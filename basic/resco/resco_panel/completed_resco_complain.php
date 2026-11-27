<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php error_reporting(0);?>
<?php 
    if(isset($_POST['cmprosbmt'])) // Update query
    {
            $empid = $_SESSION['ERP_SESS_ID'];

        $cmplnt_id = $_POST['cmplnt_id'];
        $complaint_status = $_POST['complaint_status'];
        $clsdur = $_POST['clsdur'];
        $dt = date("Y-m-d");
        $closedt = date("Y-m-d", strtotime($dt. ' + '.$clsdur.' days'));

        $up="UPDATE `main_complaints` SET `complaint_status`='$complaint_status',`clsdur`='$clsdur',`closedt`='$closedt' WHERE `id`=".$cmplnt_id;

        $upsql = mysqli_query($con , $up);
                       // $last_id = mysqli_insert_id($con);

        if($upsql) { ?> 
        <?php
            $msg="<p style='color:#1578a5;'><strong>Complaint Reopened Successfully</strong></p>"; 
        }
        $qry = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,a.created_on as created_dt,i.unit,j.cmplnt_assignedto FROM `main_complaints` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`resco_prjdetails` i,`main_complaints_assigned_to` j  WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`complaint_status`=d.`id` AND a.`status`='2' AND a.`hid`=i.`unit` AND j.`cmplnt_assignedto`!=".$empid." AND a.`id`=".$cmplnt_id."  AND a.`ticket_number`=j.`ticket_number` GROUP BY a.`ticket_number` ");

    $fetch = mysqli_fetch_object($qry);
    $ticket_number = $fetch->ticket_number;
    $complaint_assign = $fetch->cmplnt_assignedto;
    $hid = $fetch->unit;
    $empfname = $_SESSION['ERP_SESS_FULLNAME'];
    $costcent = $fetch->costcent;
    $sub_proj = $fetch->sub_proj;
    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$complaint_assign' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$complaint_assign'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
$fetchsql=mysqli_fetch_object($ftchmstrdata);
  $nam=$fetchsql->dept_head;
         $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$costcent);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;
         $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`=".$sub_proj);
         $efqs=mysqli_fetch_object($esq);
         $sprj_name=$efqs->spname;
         $amount = "";
$last_id="";
         $apprv_id ="$complaint_assign, $nam";
         $created_id = $empid;
    $msgs = "This  ticket number  ".  $ticket_number . " is Reopened by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for Project ". $prj_name  . " and Subproject " . $sprj_name ;
         // $last_id = mysqli_insert_id($con);
         // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
         $page_url = "resco/resco_panel/my_resco_complain.php";
         sendWfnotification($con,$msgs,$last_id,"Resco Complain Update Message",$ticket_number,$amount,$apprv_id,$page_url,$created_id);
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Completed Complaints : Suryam Group</title>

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
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Completed Complaints</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <?php if(isset($msg)) { echo $msg; } ?>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->       
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>&nbsp;</span>
                                <span style="float:right;">
                                    <form name='search' method='get'>
                                        <input type='text' name='cmplntsearch' placeholder='SearchByName/TicketNumber' autocomplete='off' style="width:197px;" required>
                                        <input type='submit' value='Search' class="btn btn-success btn-xs">
                                    </form>
                                </span>
                            <?php if(isset($_GET['cmplntsearch']))  { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="completed_resco_complain.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
                                            <tr> 
                                                <th>#</th>
                                                <th>From</th>
                                                <th>Assigned To</th>
                                                <th>Ticket Number</th>
                                                <th>Project Name</th>
                                                <th>Registered Date</th>
                                                <th>Status</th>
                                                <th>Closing Status</th>
                                                <th><center>Actions</center></th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) As `num` FROM `main_complaints_assigned_to` x, `main_complaints` y  WHERE y.`status`='2' AND y.`complaint_status` IN (4,5) AND x.ticket_number = y.ticket_number AND x.`cmplnt_assignedto`=".$_SESSION['ERP_SESS_ID']);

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
            // $result = mysqli_query($con,"SELECT x.*,y.pname,z.sname,a.cmplnt_assignedto ,g.fullname FROM `main_complaints` x, `prj_project` y, `mstr_status` z,`main_complaints_assigned_to` a ,`mstr_emp` g WHERE (x.`ticket_number` LIKE '%$cmplntsearch%' OR g.`fullname` LIKE '%$cmplntsearch%') AND a.`cmplnt_assignedto`=g.`id`  AND x.`ticket_number`=a.`ticket_number` AND x.`complaintby_id`=". $_SESSION['ERP_SESS_ID']." AND x.`costcent`= y.`id` AND x.`complaint_status`= z.`id` AND x.`status`='2' GROUP BY x.`ticket_number` ORDER BY x.`created_on` DESC");

            $result = mysqli_query($con,"SELECT x.*,y.cmplnt_assignedto,z.pname,a.sname,g.fullname FROM `main_complaints` x, `main_complaints_assigned_to` y, `prj_project` z, `mstr_status` a ,`mstr_emp` g WHERE (x.`ticket_number` LIKE '%$cmplntsearch%' OR g.`fullname` LIKE '%$cmplntsearch%') AND y.cmplnt_assignedto = ".$_SESSION['ERP_SESS_ID']." AND x.`complaint_status` IN (4,5) AND x.`ticket_number` = y.`ticket_number` AND x.`status`='2' AND x.`costcent`= z.`id` AND x.`complaint_status`= a.`id` AND x.`complaint_status`= a.`id` GROUP BY x.`ticket_number` ORDER BY `id` DESC");
        }
        else // For Normal
        {   

            $result = mysqli_query($con, "SELECT x.*,y.ticket_number,z.pname,a.sname FROM `main_complaints` x, `main_complaints_assigned_to` y, `prj_project` z, `mstr_status` a WHERE x.`ticket_number` = y.`ticket_number` AND x.`costcent`= z.`id` AND x.`complaint_status`= a.`id` AND x.`status`='2' AND y.`cmplnt_assignedto` = ".$_SESSION['ERP_SESS_ID']." AND x.`complaint_status` IN (4,5) ORDER BY `id` DESC limit $start,$limit");
            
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
                    $qry = mysqli_query($con, "SELECT x.*,y.fullname FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`cmplnt_assignedto`!= $fetch->complaintby_id AND x.`ticket_number`='". $fetch->ticket_number."'");

                    $a = 1;
                    while($fch = mysqli_fetch_object($qry)) {
                        echo $a.". ".$fch->fullname."</br>";
                        $a++;
                    }
                ?> 
            </td>
            <td><?php echo $fetch->ticket_number; ?></td>
            <td><?php echo $fetch->pname; ?></td>
            <td><?php echo $fetch->created_on; ?></td>
            <td><span style="color: #ff0000; font-weight: bold;"><?php echo $fetch->sname; ?></span></td>
            <td>
                <?php
                    $fthclsdt = mysqli_query($con, "SELECT `created_on` FROM `main_sitereports` WHERE `ticket_number`='$fetch->ticket_number' AND `complaint_status`='5' ORDER BY `created_on` DESC");
                    $getclsdt = mysqli_fetch_object($fthclsdt);

                    $cldt = date("Y-m-d", strtotime($getclsdt->created_on));
                    $crdt = date("Y-m-d", strtotime($fetch->closedt));
                    
                    if ($cldt > $crdt) {
                        $dt1 = date_create($cldt);
                        $dt2 = date_create($crdt);
                        $diff = date_diff($dt2,$dt1);
                        // $diffdays = $diff->format("%R%a");
                        $diffdays = $diff->format("%a");
                        echo "<span style='color: #d61818; font-weight: bold;'>".$diffdays." Days (Delayed)"."</span>";
                    }
                    else {
                        echo "<span style='color: #1eb575; font-weight: bold;'>"."On Time"."</span>";
                    }
                ?>
            </td>
            <td>
                <a href="view_resco_complain.php?id=<?php echo $fetch->id; ?>&sub_proj=<?php echo $fetch->sub_proj; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                <button id="track<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs"><strong>Track</strong></button>
                <?php 
                    if ($fetch->complaintby_id == $_SESSION['ERP_SESS_ID']) {
                ?>        
                <button name="reopencmplnt" id="reopencmplnt<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Reopen</strong></button>
                <?php } ?>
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
                        $selqry = mysqli_query($con, "SELECT x.*,y.sname FROM `main_sitereports` x, `mstr_status` y WHERE x.`complaint_status`= y.`id` AND x.`complaint_id` = ". $fetch->id." AND x.status='1'");
                                                    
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
                    <?php $k++; } ?>
                </table> 
            </td>
        </tr>

        <script type="text/javascript">
            jQuery(document).ready(function(){
                jQuery('#reopencmplnt<?php echo $fetch->id; ?>').on('click', function(event) {
                     jQuery('#cmplntreopen<?php echo $fetch->id; ?>').toggle('show');
                });
            });
        </script>
        <tr>
            <td colspan="9">
                <div id="cmplntreopen<?php echo $fetch->id; ?>" style="display: none;">
                    <div class="row">
                        <div class="col-lg-12" style="margin-bottom: 20px;">
                            <form class="forms-sample" name="cmplntreopen" method="POST">
                                <div class="col-lg-12">
                                    <div class="col-lg-2" style="display: none;">
                                        <div class="form-group">
                                            <label for="cmplnt_id">Complaint ID</label>
                                            <input type="text" name="cmplnt_id" id="cmplnt_id" class="form-control" value="<?php echo $fetch->id; ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="complaint_status">Complaint Status</label>
                                            <select name="complaint_status" id="complaint_status" class="form-control" required>
                                                <option value="">--- Select Status ---</option>
                                                <option value="6">Reopen</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="clsdur">Closing Duration</label>
                                            <div class="input-group">
                                                <input type="text" name="clsdur" id="clsdur" class="form-control" placeholder="Complaint Closing Duration" autocomplete="off">
                                                <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <input type="submit" name="cmprosbmt" id="cmprosbmt" value="Reopen Complaint" class="btn btn-primary mr-2" style="margin-top: 20px;">
                                    </div>
                                </div>
                            </form>    
                        </div>
                    </div>
                </div>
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
    <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

   

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>

    </body>
</html>
