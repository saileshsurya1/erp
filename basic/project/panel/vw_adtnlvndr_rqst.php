<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(0);  ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>ADDITIONAL VENDOR REQUEST : Suryam Group</title>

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
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!-- Data tables-->
          <!--<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">-->
          <!--<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>-->
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
  $(document).ready(function () {
    $('#maintain_table1,#maintain_table2,#maintain_table3,#maintain_table4').DataTable({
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
<!--<script>-->
<!--  $(document).ready(function() {-->
<!--    $('#maintain_table1,#maintain_table2,#maintain_table3,#maintain_table4').DataTable({-->
<!--        responsive: true,-->
<!--        pagingType: "full_numbers",-->
<!--        stateSave: true,-->
<!--        "bDestroy": true-->
<!--    });-->
<!--  });-->
<!--</script>-->
<style>
    @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
  .content-quality{float:left;width:193px;}
  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
  .content-quality p span{display:block;}
  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
  .tabtop .active a:hover{color:#fff !important;}
  .tabtop .active a{background-color:#5cb85c !important;color:#FFF !important;}
  .margin-tops{margin-top:30px;}
  .tabtop li a:last-child{padding:10px 22px;}
  .thbada{padding:10px 28px !important;}
  section p{font-family:'Lato', sans-serif;}
  .margin-tops4{margin-top:20px;}
  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
  .services a:hover{color:#000;}
  .services h1{margin-top:0px !important;}
  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
</style>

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
                        <h4 class="page-header">ADDITIONAL VENDOR REQUEST</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <div class=" panel panel-default">

                <div class="panel-heading">
                                <span> 
                                    <a href="vw_adtnlvndr_rqst.php" class="btn btn-default btn-md active"><b>ADDITIONAL RATE</b></a>  
                                    <a href="vw_regular_vendor_request.php" class="btn btn-info btn-xs"><b>VENDORWISE RATE</b></a>
                                </span>
                            </div>
                    <?php 
                $appfirstid=array('853');
                $prsnid=$_SESSION['ERP_SESS_ID'];
                if(!in_array($prsnid,$appfirstid)){
                 ?>
               <div class="panel-heading">
                <span>

                  <button onClick='javascript:location.href="add_adtnl_vndrrqst.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Raise Additional Request</button>
                </span>

            </div>
        <?php } ?>
        </div>
               <div class="row" style="margin-top:1px;">
                    <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?> 
                <!-- Body Starts Here -->   
                                <div class="container-fluid">
 
                <div class="tabbable-panel">
                  <div class="tabbable-line"> 
                            <ul class="nav nav-tabs tabtop">
                      <li><a href="#tab_default1" data-toggle="tab">ALL</a></li>
                      <li class="active"> <a href="#tab_default2" data-toggle="tab">MY PENDING</a></li>
                    <li> <a href="#tab_default4" data-toggle="tab">MY REQUEST</a></li>

                      <li> <a href="#tab_default3" data-toggle="tab">APPROVED</a></li>
                    </ul>
                    <div class="tab-content margin-tops">
                    <!-- /.row -->
                    <div class="tab-pane fade in" id="tab_default1">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                   <table class="table table-striped" id="maintain_table1">
                                        <thead> 
                                             <tr> 
                                                <th>Sl.no</th>
                                                <th>Project Name</th>
                                                <th>SubProject Name</th>
                                                <th>Raised By</th>
                                                <th>Created Date</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                              </tr> 
                                        </thead> 
                                        <tbody>
<?php
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_adtnl_rate_rqst` where `status`='1' ");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    $limit = 20;                                 // How many items to show per page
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
        if(isset($_GET['prj_name'])) // For Search
          {
            $prj_name = mysqli_real_escape_string($con,$_GET['prj_name']); // Prevent SQL-Injection
        
            $result = mysqli_query($con,"SELECT x.*,y.`pname` ,a.*,z.`spname`, x.`id` as xid,x.`unique_id` as unq FROM `prj_adtnl_rate_rqst` x, `prj_project` y , `prj_subproject` z , `prj_adtnl_rqst` a WHERE y.`pname` LIKE '%$prj_name%' AND x.`prj_id` = y.`id` AND x.`subprj_id`=z.`id`  AND x.`unique_id`=a.`unique_id` AND  x.`status` = '1' ORDER BY x.`id` DESC ");
          }

        else // For Normal
          {
            // echo "SELECT x.*,y.`pname`,a.*,z.`spname`, x.`id` as xid FROM `prj_adtnl_rate_rqst` x, `prj_project` y , `prj_subproject` z , `prj_rate_rqst_sp` a WHERE x.`prj_id` = y.`id` AND a.`sp_id`=z.`id` AND x.`unique_id`=a.`unique_id` AND  x.`status` = '1' ORDER BY x.`id` DESC";exit();
        $test = "SELECT x.*,y.`pname`,a.*,z.`spname`, x.`id` as xid,x.`unique_id` as unq  FROM `prj_adtnl_rate_rqst` x, `prj_project` y , `prj_subproject` z , `prj_adtnl_rqst` a WHERE x.`prj_id` = y.`id` AND x.`subprj_id`=z.`id` AND x.`unique_id`=a.`unique_id` AND  x.`status` = '1' GROUP BY x.`unique_id` ORDER BY x.`id` DESC ";
            $result = mysqli_query($con,$test); // Modified later
        
        }
          
    // $total_results = mysqli_num_rows($result);
    // if($total_results == 0) // Set For Record Not Found 
    // {
    //   $Error_message="NO RECORDS FOUND.";
    // }
   
$i=$start; 
    while($fetchp=mysqli_fetch_object($result))
      {

?>
                    <tr>  
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetchp->pname; ?></td> 
                        <td><?php echo $fetchp->spname; ?></td> 

                        <td>
                         <?php
                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                            $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                            echo $fetch_dpr_by->fullname;
                          ?> 
                       </td>
                        

                        <td><?php echo $fetchp->created_on; ?></td>
                        <td>
                          <?php
                           if($fetchp->stg1_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                           } else if($fetchp->stg1_approve =='1' && $fetchp->stg2_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Kamlesh K Singh/Akhilesh Kumar Singh/Babita Singh/DIKSHA SINGH</b>";
                           }
                           else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='1' ){
                            echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                           }
                            else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:green;'>Approved By Akhilesh Kumar Singh</b>";
                           } else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:green;'>Approved By Babita Singh</b>";
                           }else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:green;'>Approved By DIKSHA SINGH</b>";
                           }
                           else if($fetchp->stg1_approve =='2' && $fetchp->stg1_approved_by=='82'){
                            echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                           }
                           else if($fetchp->stg1_approve =='2' && $fetchp->stg1_approved_by=='288'){
                            echo "<b style='color:orange;'>Rechecked By S.Vivekanand</b>";
                           }
                           else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='1'){
                            echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                           }else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:orange;'>Rechecked By Babita Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:orange;'>Rechecked By Akhilesh Kumar Singh</b>";
                           }else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:orange;'>Rechecked By DIKSHA SINGH</b>";
                           }else if($fetchp->stg1_approve =='3' && $fetchp->stg1_approved_by=='82'){
                            echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                           }else if($fetchp->stg1_approve =='3' && $fetchp->stg1_approved_by=='288'){
                            echo "<b style='color:red;'>Rejected By S.Vivekanand</b>";
                           }
                            else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='1'){
                            echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:red;'>Rejected By Akhilesh Kumar Singh</b>";
                           }else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:red;'>Rejected By Babita Singh</b>";
                           }else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:red;'>Rejected By DIKSHA SINGH</b>";
                           }
                          ?>
                        </td>
                        <td nowrap>
                          <a href="view_adtnl_rate.php?id=<?php echo $fetchp->xid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                          <!-- <a href="rate_rqst.php?id=<?php echo $fetchp->xid; ?>&unique_id=<?php echo $fetchp->unq;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                          <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->  
                        </td>
                    </tr> 
<?php $i++; } ?>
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
                    </div>
                
                    <!-- /.row -->
                    <div class="tab-pane fade in active" id="tab_default2">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                     <div class="panel-heading">
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table2">
                                        <thead> 
                                             <tr> 
                        <th>Sl.no</th>
                        <th>Project Name</th>
                        <th>SubProject Name</th>
                        <th>Raised By</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th>Operations</th>
                      </tr> 
                                        </thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_adtnl_rate_rqst` where `status`='1' ");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 20;                                 // How many items to show per page
    
  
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
    if($_SESSION['ERP_SESS_ID'] == '82') //For Normal
          {
            $test = "SELECT x.*,y.`pname` ,a.`spname`,z.* ,x.`id` as xid  FROM `prj_adtnl_rate_rqst` x, `prj_project` y ,`prj_adtnl_rqst` z ,`prj_subproject` a WHERE x.`stg1_approve` = '0' AND x.`stg2_approve` = '0' AND x.`prj_id` = y.`id` AND  x.`status` = '1' AND x.`unique_id`=z.`unique_id` AND x.`subprj_id`=a.`id`   GROUP BY x.`unique_id` ORDER BY x.`id` DESC ";
            $result = mysqli_query($con,$test); // Modified later
          }

        elseif($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '12' || $_SESSION['ERP_SESS_ID'] == '42') //For Normal
          {
            $test = "SELECT x.*,y.`pname` ,a.`spname`,z.*,x.`id` as xid  FROM `prj_adtnl_rate_rqst` x, `prj_project` y ,`prj_adtnl_rqst` z ,`prj_subproject` a WHERE x.`stg1_approve` = '1' AND x.`stg2_approve` = '0' AND x.`prj_id` = y.`id` AND  x.`status` = '1' AND x.`unique_id`=z.`unique_id` AND x.`subprj_id`=a.`id` GROUP BY x.`unique_id` ORDER BY x.`id` DESC ";
            $result = mysqli_query($con,$test); //Modified later
          }
          
    // $total_results = mysqli_num_rows($result);
    // if($total_results == 0) // Set For Record Not Found 
    // {
    //   $Error_message="NO RECORDS FOUND.";
    // }
   
$i=$start; 
    while($fetchp=mysqli_fetch_object($result))
      {

?>
                    <tr>  
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetchp->pname; ?></td> 
                        <td><?php echo $fetchp->spname; ?></td> 

                        <td>
                         <?php
                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                            $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                            echo $fetch_dpr_by->fullname;
                          ?> 
                       </td>
                        

                        <td><?php echo $fetchp->created_on; ?></td>
                        <td>
                          <?php
                           if($fetchp->stg1_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                           } else if($fetchp->stg1_approve =='1' && $fetchp->stg2_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Kamlesh K Singh/Akhilesh Kumar Singh/Babita Singh/DIKSHA SINGH</b>";
                           }
                           else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='1' ){
                            echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                           }
                            else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:green;'>Approved By Akhilesh Kumar Singh</b>";
                           } else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:green;'>Approved By Babita Singh</b>";
                           }else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:green;'>Approved By DIKSHA SINGH</b>";
                           }
                           else if($fetchp->stg1_approve =='2' && $fetchp->stg1_approved_by=='82'){
                            echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                           }
                           else if($fetchp->stg1_approve =='2' && $fetchp->stg1_approved_by=='288'){
                            echo "<b style='color:orange;'>Rechecked By S.Vivekanand</b>";
                           }
                           else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='1'){
                            echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                           }else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:orange;'>Rechecked By Babita Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:orange;'>Rechecked By Akhilesh Kumar Singh</b>";
                           } else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:orange;'>Rechecked By DIKSHA SINGH</b>";
                           }else if($fetchp->stg1_approve =='3' && $fetchp->stg1_approved_by=='82'){
                            echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                           }else if($fetchp->stg1_approve =='3' && $fetchp->stg1_approved_by=='288'){
                            echo "<b style='color:red;'>Rejected By S.Vivekanand</b>";
                           }
                            else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='1'){
                            echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:red;'>Rejected By Akhilesh Kumar Singh</b>";
                           }else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:red;'>Rejected By Babita Singh</b>";
                           }else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:red;'>Rejected By DIKSHA SINGH</b>";
                           }
                          ?>
                        </td>
                        <td nowrap>
                          <a href="view_adtnl_rate.php?id=<?php echo $fetchp->xid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                        </td>
                    </tr> 
<?php $i++; } ?>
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
                    </div>
                                    <!-- /.row -->
                    <div class="tab-pane fade in " id="tab_default4">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                     <div class="panel-heading">
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table4">
                                        <thead> 
                                             <tr> 
                        <th>Sl.no</th>
                        <th>Project Name</th>
                        <th>SubProject Name</th>
                        <th>Raised By</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th>Operations</th>
                      </tr> 
                                        </thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_adtnl_rate_rqst` where `status`='1' ");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 20;                                 // How many items to show per page
    
  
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
        if(isset($_GET['prj_name'])) // For Search
          {
            $prj_name = mysqli_real_escape_string($con,$_GET['prj_name']); // Prevent SQL-Injection
        
            $result = mysqli_query($con,"SELECT x.*,y.`pname` ,a.*,z.`spname`, x.`id` as xid,x.`unique_id` as unq  FROM `prj_adtnl_rate_rqst` x, `prj_project` y , `prj_subproject` z , `prj_adtnl_rqst` a  WHERE y.`pname` LIKE '%$prj_name%'   AND x.`prj_id` = y.`id` AND x.`subprj_id`=z.`id` AND x.`created_by`='$_SESSION[ERP_SESS_ID]' AND x.`unique_id`=a.`unique_id` AND  x.`status` = '1' ORDER BY x.`id` DESC ");
          }

        else // For Normal
          {
            // echo "SELECT x.*,y.`pname`,a.*,z.`spname`, x.`id` as xid FROM `prj_adtnl_rate_rqst` x, `prj_project` y , `prj_subproject` z , `prj_rate_rqst_sp` a WHERE x.`prj_id` = y.`id` AND a.`sp_id`=z.`id` AND x.`unique_id`=a.`unique_id` AND  x.`status` = '1' ORDER BY x.`id` DESC";exit();
        $test = "SELECT x.*,y.`pname`,a.*,z.`spname`, x.`id` as xid,x.`unique_id` as unq  FROM `prj_adtnl_rate_rqst` x, `prj_project` y , `prj_subproject` z , `prj_adtnl_rqst` a WHERE x.`prj_id` = y.`id` AND x.`subprj_id`=z.`id` AND x.`unique_id`=a.`unique_id` AND  x.`status` = '1' AND x.`created_by`='$_SESSION[ERP_SESS_ID]' GROUP BY x.`unique_id`  ORDER BY x.`id` DESC ";
            $result = mysqli_query($con,$test); // Modified later
        
        }
          
    // $total_results = mysqli_num_rows($result);
    // if($total_results == 0) // Set For Record Not Found 
    // {
    //   $Error_message="NO RECORDS FOUND.";
    // }
   
$i=$start; 
    while($fetchp=mysqli_fetch_object($result))
      {

?>
                    <tr>  
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetchp->pname; ?></td> 
                        <td><?php echo $fetchp->spname; ?></td> 

                        <td>
                         <?php
                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                            $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                            echo $fetch_dpr_by->fullname;
                          ?> 
                       </td>
                        

                        <td><?php echo $fetchp->created_on; ?></td>
                        <td>
                          <?php
                           if($fetchp->stg1_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                           } else if($fetchp->stg1_approve =='1' && $fetchp->stg2_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Kamlesh K Singh/Akhilesh Kumar Singh/Babita Singh/DIKSHA SINGH</b>";
                           }
                           else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='1' ){
                            echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                           }
                            else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:green;'>Approved By Akhilesh Kumar Singh</b>";
                           } else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:green;'>Approved By Babita Singh</b>";
                           }else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:green;'>Approved By DIKSHA SINGH</b>";
                           }
                           else if($fetchp->stg1_approve =='2' && $fetchp->stg1_approved_by=='82'){
                            echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                           }
                           else if($fetchp->stg1_approve =='2' && $fetchp->stg1_approved_by=='288'){
                            echo "<b style='color:orange;'>Rechecked By S.Vivekanand</b>";
                           }
                           else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='1'){
                            echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                           }else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:orange;'>Rechecked By Babita Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:orange;'>Rechecked By Akhilesh Kumar Singh</b>";
                           }else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:orange;'>Rechecked By DIKSHA SINGH</b>";
                           }else if($fetchp->stg1_approve =='3' && $fetchp->stg1_approved_by=='82'){
                            echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                           }else if($fetchp->stg1_approve =='3' && $fetchp->stg1_approved_by=='288'){
                            echo "<b style='color:red;'>Rejected By S.Vivekanand</b>";
                           }
                            else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='1'){
                            echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:red;'>Rejected By Akhilesh Kumar Singh</b>";
                           }else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:red;'>Rejected By Babita Singh</b>";
                           }else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:red;'>Rejected By DIKSHA SINGH</b>";
                           }
                          ?>
                        </td>
                        <td nowrap>
                          <a href="view_adtnl_rate.php?id=<?php echo $fetchp->xid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                          
                          <a href="add_adtnl_vndrrqst.php?id=<?php echo $fetchp->xid; ?>&unique_id=<?php echo $fetchp->unq;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                          <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->  
                        </td>
                    </tr> 
<?php $i++; } ?>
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
                    </div>
                
                    <!-- /.row -->
                    <div class="tab-pane fade in " id="tab_default3">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                     <div class="panel-heading">
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table3">
                                        <thead> 
                                             <tr> 
                        <th>Sl.no</th>
                        <th>Project Name</th>
                        <th>SubProject Name</th>
                        <th>Raised By</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th>Operations</th>
                      </tr> 
                                        </thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_adtnl_rate_rqst` where `status`='1' ");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 20;                                 // How many items to show per page
    
  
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
        if(isset($_GET['prj_name'])) // For Search
          {
            $prj_name = mysqli_real_escape_string($con,$_GET['prj_name']); // Prevent SQL-Injection
        
            $result = mysqli_query($con,"SELECT x.*,y.`pname` ,a.*,z.`spname`, x.`id` as xid,x.`unique_id` as unq FROM `prj_adtnl_rate_rqst` x, `prj_project` y , `prj_subproject` z , `prj_adtnl_rqst` a WHERE y.`pname` LIKE '%$prj_name%' AND x.`prj_id` = y.`id` AND x.`subprj_id`=z.`id`  AND x.`unique_id`=a.`unique_id` AND  x.`status` = '1' AND x.`stg1_approve`='1' AND x.`stg2_approve`='1' ORDER BY x.`id` DESC ");
          }

        else // For Normal
          {
        $test = "SELECT x.*,y.`pname`,a.*,z.`spname`, x.`id` as xid,x.`unique_id` as unq  FROM `prj_adtnl_rate_rqst` x, `prj_project` y , `prj_subproject` z , `prj_adtnl_rqst` a WHERE x.`prj_id` = y.`id` AND x.`subprj_id`=z.`id` AND x.`unique_id`=a.`unique_id` AND  x.`status` = '1' AND x.`stg1_approve`='1' AND x.`stg2_approve`='1' GROUP BY x.`unique_id` ORDER BY x.`id` DESC ";
            $result = mysqli_query($con,$test); // Modified later
        
        }
          
    $total_results = mysqli_num_rows($result);
    // if($total_results == 0) // Set For Record Not Found 
    // {
    //   $Error_message="NO RECORDS FOUND.";
    // }
   
$i=$start; 
    while($fetchp=mysqli_fetch_object($result))
      {

?>
                    <tr>  
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetchp->pname; ?></td> 
                        <td><?php echo $fetchp->spname; ?></td> 

                        <td>
                         <?php
                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                            $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                            echo $fetch_dpr_by->fullname;
                          ?> 
                       </td>
                        

                        <td><?php echo $fetchp->created_on; ?></td>
                        <td>
                          <?php
                           if($fetchp->stg1_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                           } else if($fetchp->stg1_approve =='1' && $fetchp->stg2_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Kamlesh K Singh/Akhilesh Kumar Singh/Babita Singh/DIKSHA SINGH</b>";
                           }
                           else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='1' ){
                            echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                           }
                            else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:green;'>Approved By Akhilesh Kumar Singh</b>";
                           } else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:green;'>Approved By Babita Singh</b>";
                           }else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:green;'>Approved By DIKSHA SINGH</b>";
                           }
                           else if($fetchp->stg1_approve =='2' && $fetchp->stg1_approved_by=='82'){
                            echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                           }
                           else if($fetchp->stg1_approve =='2' && $fetchp->stg1_approved_by=='288'){
                            echo "<b style='color:orange;'>Rechecked By S.Vivekanand</b>";
                           }
                           else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='1'){
                            echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                           }else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:orange;'>Rechecked By Babita Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:orange;'>Rechecked By Akhilesh Kumar Singh</b>";
                           }else if($fetchp->stg2_approve =='2' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:orange;'>Rechecked By DIKSHA SINGH</b>";
                           }else if($fetchp->stg1_approve =='3' && $fetchp->stg1_approved_by=='82'){
                            echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                           }else if($fetchp->stg1_approve =='3' && $fetchp->stg1_approved_by=='288'){
                            echo "<b style='color:red;'>Rejected By S.Vivekanand</b>";
                           }
                            else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='1'){
                            echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='12'){
                            echo "<b style='color:red;'>Rejected By Akhilesh Kumar Singh</b>";
                           }else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='42'){
                            echo "<b style='color:red;'>Rejected By Babita Singh</b>";
                           }
                           else if($fetchp->stg2_approve =='3' && $fetchp->stg2_approved_by =='895'){
                            echo "<b style='color:red;'>Rejected By DIKSHA SINGH</b>";
                           }
                          ?>
                        </td>
                        <td nowrap>
                          <a href="view_adtnl_rate.php?id=<?php echo $fetchp->xid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                        </td>
                    </tr> 
<?php $i++; } ?>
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
                    </div>
                </div>
                 </div>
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
