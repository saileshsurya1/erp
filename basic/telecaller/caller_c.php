<?php
require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id'])) // Delete query
{
$id = $_GET['id'];
$del="DELETE  FROM `main_position_master` WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $delmsg="Position Name Deleted Successfully."; }
}
?>
<!-- <?php
$msg = $_GET['msg_'];

?> -->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Telecaller : Suryam Group</title>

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
<script>
$(document).ready(function(){
    $('table tr').click(function(){
        window.location = $(this).attr('src');
        return false;
    });
});
</script>
<style>
        table, th, td {
  border: 1px solid #ddd;;
        }
tr.point { cursor: pointer; }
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
                        <h4 class="page-header">Todays Followup</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                     <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="float:right;">
                    <form method="post" class="form-inline" action="download_detailsreport.php"> 
                        <input type="submit" name="caller_c" value="Download Excel" class="btn btn-warning btn-xs" style="margin:5px;"> 
                    </form> 
                </div>
                </div>
               
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
      <?php if(isset($delmsg)) { echo "<i style=color:#D71313; id='massage_view'>".$delmsg."</i>"; } ?>
            <?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>   
          <div class="col-lg-12">
                    <div class="panel panel-default">             

<div class="panel-heading">                    

    <div class="row">           



<div class="col-lg-5">
<label for="status">Project</label>


    <input type="text" name="project_search" id="project_search"  class="form-control" placeholder="Search by Project"/>

                        



</div>

<div class="col-lg-5">

<label for="status">Sub-Project</label> 

<input type="text" name="sub_search" id="sub_search"  class="form-control" placeholder="Search by Sub-Project"/>

            



</div>
<div class="col-lg-2">

<label for="status"></label>  
<input type="Submit" name="handover_ben" id="handover_ben"  class="form-control" style="background-color:green;color:white" onclick="showlist()"/>



            



</div>






<!-- /.col-lg-12 -->
<span style="float:right; padding-right:10px;">
                            <button id="refars" style="display: none;" onClick='javascript:location.href="caller_c.php"' class="btn btn-primary btn-xs">Refresh</button>
                            </span>
</div>

</div>

                        </div> 
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" id = "all_data_show">
                                    <table class="table table-striped">
                                        <thead> 
                    <tr> 
                    <th rowspan="3">Sl No</th><th rowspan="3">Project</th> <th rowspan="3">Sub project</th>
                                            <th rowspan="1" colspan="4">Clint</th> <th rowspan="1" colspan="4">Officers</th> 
                    </tr> 
                                        <tr> <td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td>
                    <td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td> </tr> 
                    </thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_project` where `status`='1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 10;                                 // How many items to show per page
    
  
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
  
    if(isset($_GET['ename'])) // For Search
                 {
          
        $ename = mysqli_real_escape_string($con,$_GET['ename']); // Prevent SQL-Injection
          // $result = mysqli_query($con,"SELECT * FROM `main_position_master` WHERE `position_name` LIKE '%$ename%'  AND `status`='1'  ORDER BY `position_name` asc");
                   $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
                   WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND x.pname LIKE '%$ename%'  ORDER BY x.id");
                 }
         else // For Normal
          {
  
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
    WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.id limit $start,$limit");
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
                                  <tr class="point" src="bo_flowup.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>"> 
                        <td class="tableRow"><?php echo $i; ?></td> 
                        
                        <td class="tableRow">
                        <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                        </td> 
                                              
                        <td class="tableRow">
                        <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                        </td>
                        <!-- Clint start -->
                        <td class="tableRow">
                        <?php 
                            // $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            // `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid");
                            //  $f_prj_bn = mysqli_num_rows($prj_bn);
                            //  echo $f_prj_bn;
                            $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1");          
                            $fetch1=mysqli_num_rows($result1);
                            echo $fetch1;
                             ?>
                        </td>
<td class="tableRow">
<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = DATE(NOW()) AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>

</td>
<td class="tableRow">
<?php 
                            // $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            // `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < CURRENT_TIMESTAMP AND status_update = 1");
                            //  $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                            //  echo $f_prj_bn_com;
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>


</td>
<td class="tableRow">
<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < DATE(NOW()) AND status_update = 0");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>

</td>
<!-- clint end -->
<!-- officer start -->
<td class="tableRow">
<?php 
                            // $prj_of = mysqli_query($con,"SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            //  $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                            $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1");           
                            $fetch1=mysqli_num_rows($result1);
                            echo $fetch1;
                             ?>
    </td>
<td class="tableRow">

<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = DATE(NOW()) AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < DATE(NOW()) AND status_update = 0");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
</td>

<!-- officer end -->





                    </tr>
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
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
                                <div id = "table_show">


</div>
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
        <script>    

function showlist()

{
document.getElementById("all_data_show").style.display = 'none';
document.getElementById("refars").style.display = 'block';
// $("#all_data_show_new").html('<div id="loader"></div><div id="pageoverlay"></div>');

var project_search = document.getElementById("project_search").value;

var sub_search =  document.getElementById("sub_search").value;
console.log(project_search);


$.ajax({

url:"caller_c_ajax.php",

data:{project_search : project_search,sub_search : sub_search },

type:'POST',

success:function(response) {
console.log(response);
var resp = $.trim(response);                  

$("#table_show").html(resp);

}

});

            

} 

</script>
<!-- msg time manage -->
        <script>

window.onload = function()
    {
        timedHide(document.getElementById('massage_view'), 10);
        function timedHide(element, seconds)
    {
        if (element) {
            setTimeout(function() {
                element.style.display = 'none';
            }, seconds*1000);
        }
    }
    }
</script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
