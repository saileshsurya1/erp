<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Manage Local Supplier: Suryam Group</title>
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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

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

       <?php require_once('../header.php'); // include Header Portion ?>              

       <?php require_once('../menu.php'); // include Menu Portion ?>              

    </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">Manage Local Supplier</h4>
                </div>
                         <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height:40px;">
             
           <span><button onClick='javascript:location.href="localsuplr.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Add Local Supplier</button>
            </span>
            
            <span style="float:right;">
            <form name='search' method='get'>
                <input type='text' name='lname' placeholder='Search Employee Name' autocomplete='off' style="width:130px;" required>
                <input type='submit' value='Search' class="btn btn-success btn-xs">
            </form>
            </span>
        <?php if(isset($_GET['lname'])) { // Show Only if Search Action Performed ?>
            <span style="float:right; padding-right:10px;">
            <button onClick='javascript:location.href="mnglclsuplr.php"' class="btn btn-primary btn-xs">Refresh</button>
            </span>
        <?php } ?>
        </div>
        <!-- panel heading ends-->

        <div class="panel-body">
             <div class="table-responsive">
                <table class="table table-striped">
                    <thead> 
                        <tr> 
                            <th> Slno. </th>
                            <th> Supplier Name </th>
                            <th> Supplier Type </th>
                            <th> Company Name </th> 
                            <th> Supply Place </th>
                            <th> Created By </th>
                            <th> Approval Status </th>
                            <th> Operations </th>
                        </tr> 
                    </thead>
                     <tbody>
<?php 
// pagination
if(isset($_GET['lname'])) // For Search
{
   $suplrnm = mysqli_real_escape_string($con,$_GET['lname']); // Prevent SQL-Injection
   $selectdata=mysqli_query($con, "SELECT COUNT(*) as `num` FROM `fin_local_supplier` WHERE `prmcontnm` LIKE '%$suplrnm%'  AND `status`='1' order by `id` desc ");
   $total_pages = mysqli_fetch_array($selectdata);
   $total_pages = $total_pages['num'];

}else{
    $query = mysqli_query($con,"SELECT COUNT(*) as `num` FROM `fin_local_supplier` WHERE `status`='1'  order by `id` desc");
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
            $suplrnm = mysqli_real_escape_string($con,$_GET['lname']); // Prevent SQL-Injection
            $result=mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `prmcontnm` LIKE '%$suplrnm%'  AND `status`='1'");
            $total_results =mysqli_num_rows($result);
        }                 
        else // For Normal
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_local_supplier` WHERE `status`='1' ORDER BY `id` desc  limit $start,$limit");
          $total_results = mysqli_num_rows($result);                        
        }                    
        
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }else{     
$i=$start; 
$st=1;
    while($fetch=mysqli_fetch_object($result))
        {  
        $sessionid=$_SESSION['ERP_SESS_ID'];
        $createdby=$fetch->created_by;
       // echo $createdby;           //echo $fetch->emp_type;  ?>
    <tr> 
        <td><?php  echo $st; ?></td>
        <td><?php echo $fetch->prmcontnm; ?></td>
        <td><?php echo $fetch->suplrtyp; ?></td>
        <td><?php echo $fetch->companynm; ?></td>
        <?php 
        $dept_head=mysqli_query($con,"SELECT * FROM `prj_state` WHERE `id`='$fetch->supplyplace'");
        $fetchdept_head=mysqli_fetch_object($dept_head); 
        $fetchcnt=mysqli_num_rows($dept_head);
        if($fetchcnt!=''){
            $pos=$fetchdept_head->sname;
        }else{
            $pos="NA";
        }                                              
        ?>
        <td><?php echo $pos; ?></td>

        <td>
        <?php 
        $created_by=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->created_by'");
        $fetchcreated_by=mysqli_fetch_object($created_by); 
        echo   $fetchcreated_by->fullname ;                                          
        ?>
        </td>
        <td><?php 
            if($fetch->isapprove=='1'){
                echo "<span style=color:Green;>Approved</span>";
            }else{
                echo "<span style=color:Red;>Pending</span>";
            }                          ?>
        </td>
        <th>
            <a href="viewlocalsuplr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>
            <?php if($fetch->isapprove=='0' && $sessionid==$createdby){?>
            <a href="localsuplr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs">
                <b>EDIT</b>
            </a>
            <?php } 
            if($fetch->isapprove=='0' && $sessionid==74){ ?>
            <a href="viewlocalsuplr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs">
                <b>APPROVAL</b>
            </a>
            <?php } ?>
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
<?php require_once('../footer.php'); ?>
</div>
<!-- /#wrapper -->
 <!-- Metis Menu Plugin JavaScript -->
<script src="../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->
<script src="../js/startmin.js"></script>
</body>
</html>