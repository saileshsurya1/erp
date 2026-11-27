<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<?php   $enteredid=$_SESSION['ERP_SESS_ID']; ?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Expense payment request : Suryam Group<</title>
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

        

        <link rel="shortcut icon" href="../../images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">    
$(function () {
    $("#cltrackselect").change(function () {
        if ($(this).val() !== "") {
            $("#cltrckfname").show(); 
        } else {
        $("#cltrckfname").hide();
        }        
    }); 
});</script>
</head>

<body>
   <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
        <div id="page-wrapper">
            <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Journal Expense List</h4>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height:40px;">
                                <span style="float:right;">
                                <form name='search' method='get'>
                                    <input type='text' name='lname' placeholder='Search Category' autocomplete='off' style="width:95px;" required>
                                    <input type='submit' value='Search' class="btn btn-success btn-xs">
                                </form>
                                </span>
                            <?php if(isset($_GET['lname'])) { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="journalrequest.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
            </div>
                        <!-- panel heading ends-->
           <div class="panel-body">
               <div class="table-responsive">
                  <table class="table table-striped">
                      <thead>
                          <tr> 
                              <th>Slno</th>
                              <th>Ref No.</th>
                              <th>Expense For</th>
                              <th>Total Amount</th>
                              <th>Status</th> 
                              <th>Created By</th>
                              <th>Created On</th>
                              <th>Operations</th>
                          </tr> 
                      </thead>
                       <tbody>
<?php 
// pagination
if(isset($_GET['lname'])) // For Search
{
    $lname = mysqli_real_escape_string($con,$_GET['lname']); // Prevent SQL-Injection
    $selectdata=mysqli_query($con, "select  id from `mstr_emp` where fullname like '%$lname%' and status='1' ");
    if(mysqli_num_rows($selectdata)>0)
    {
        $data=mysqli_fetch_object($selectdata);
        $empid=$data->id;


        $query = mysqli_query($con,"SELECT COUNT(*) as `num` FROM `exp_journal_entry` x,`exp_journal_approval` y WHERE x.`status`='1'  and x.`id`= y.`journal_id` and (  (`pro_co_status`='0') or (y.`depthd_status`='0')  ) and x.`employee_name` LIKE '%$empid%'  AND `status`='1' and ( y.`pro_co_status`='1')");

        $total_pages = mysqli_fetch_array($query);
        $total_pages = $total_pages['num']; 
    }else{
        $total_pages = 0;
    }

}else{
    $query = mysqli_query($con,"SELECT COUNT(*) as `num` FROM `exp_journal_entry` x,`exp_journal_approval` y WHERE x.`status`='1'  and x.`id`= y.`journal_id` and (  (`pro_co_status`='0') or (y.`depthd_status`='0' and y.`pro_co_status`='1')  ) ");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
}

    $limit = 10;                                // How many items to show per page
    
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
            if(isset($_GET['lname'])) // For Search
                {
                     $lname = mysqli_real_escape_string($con,$_GET['lname']); // Prevent SQL-Injection
                    $selectdata=mysqli_query($con, "select id from `mstr_emp` where fullname like '%$lname%'  AND `status`='1' ");
                    if(mysqli_num_rows($selectdata)>0)
                    {
                      $data=mysqli_fetch_object($selectdata);
                      $empid=$data->id;

                      $result = mysqli_query($con,"SELECT x.* FROM `exp_journal_entry` x,`exp_journal_approval` y WHERE x.`status`='1'  and x.`id`= y.`journal_id` and (  (x.`prj_co`='$enteredid' and y.`proco_id`='$enteredid' and `pro_co_status`='0') or (x.`dept_head`='$enteredid' and y.`depthd_id`='$enteredid' and y.`depthd_status`='0' and y.`pro_co_status`='1')  ) and  x.`employee_name` LIKE '%$empid%'  AND `status`='1' and (`prj_co`='$enteredid' or `dept_head`='$enteredid')");
                      $total_results = mysqli_num_rows($result);
                    }else{
                    $total_results = 0;
                    }
                }
                 else // For Normal
                 {
                  $commid = array("330");
                  $finid = array("329");

                if (in_array($_SESSION['ERP_SESS_ID'], $commid)) {
                  $result = mysqli_query($con, "SELECT x.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`employee_name`=z.`emp_id` and z.`status`='1' and x.`id`= y.`journal_id` AND y.`depthd_status`='1' AND y.`comm_status`='0' AND x.`status`='1' ORDER BY x.`id` DESC limit $start,$limit");
                }
                else if (in_array($_SESSION['ERP_SESS_ID'], $finid)) {
                  $result = mysqli_query($con, "SELECT x.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`employee_name`=z.`emp_id` and z.`status`='1' and x.`id`= y.`journal_id` AND y.`comm_status`='1' AND y.`fin_status`='0' AND x.`status`='1' ORDER BY x.`id` DESC limit $start,$limit");
                }
                else {
                  $result = mysqli_query($con,"SELECT x.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`employee_name`=z.`emp_id`  and x.`status`='1'  and  z.`status`='1' and x.`id`= y.`journal_id` and (  ( y.`pro_co_status`='0' and $enteredid=z.`prj_co`) or ( y.`depthd_status`='0' and y.`pro_co_status`='1' and $enteredid=z.`dept_head` )) ORDER BY x.`id` desc  limit $start,$limit");
                }   

              $total_results = mysqli_num_rows($result);
             }
        if($total_results == 0) // Set For Record Not Found
        {
            $Error_message="NO RECORDS FOUND";
        }else{
     
$i=$start; 
$st=1;
    while($fetch=mysqli_fetch_object($result))  
      { ?>
        <tr>
          <td><?php  echo $st; ?></td> 
          <?php 
          $empname=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->entered_by' AND `status`='1'");
          $fetchempname=mysqli_fetch_object($empname);  ?>
          <td><?php echo $fetch->ref_no; ?></td>
         <?php  $prj_co=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->employee_name' AND `status`='1'");
          $fetchprj_co=mysqli_fetch_object($prj_co);
          $prj_co=$fetchprj_co->fullname; ?>
          <td><?php echo $prj_co; ?></td>
           <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
          <td>
<?php       if($fetch->apprvl_stg=='1'){
           echo '<b>Pending</b>(Project Coordinator)'; 
           }else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0')
           {
               echo '<b>Pending</b>(Department Head)';
           }else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0')
            {
                 echo "<b>Pending</b>(Commercial Department)";
           }else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0')
           {
              echo "<b>Pending</b>(Finance Department)";
           }else if($fetch->finl_aprvl=='1'){
            echo "<b>Approved</b>";  
           }  ?>
          </td>
          <td><?php  echo  $fetchempname->fullname;  ?></td>
          <td><?php echo $fetch->dt; ?></td>
          <th><a href="viewjournalentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View and Approval</b></a>
          </th>
        </tr> 
<?php $st++; } } ?>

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
 if(!isset($_GET['colname']) || isset($_GET['fname']))
    {
       echo $pagination;
    }
?>
                                 </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- panel body ends-->
                     </div>
                </div>
            </div>
<!-- /row ends here -->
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