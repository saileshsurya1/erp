<?php require_once('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: view_orders.php <self page name>
# About Page: This page is used to show the list page of all order details like(EPC, RESCO, Corporate).
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-01-17

# Modification By: Jyotirani Panda
# Modification Date: 2022-10-18

# Linked Page(s): order_receipt.php
# Database Tables: 

-->

<?php
if(isset($_GET['id'])) // Delete query
{
$id = $_GET['id'];
$del="UPDATE `prj_order` SET `status`='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $delmsg="Order Deleted Successfully."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Order : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

      <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- // -->

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
  
})
</script>

 <script>
  $(document).ready(function () {
    $('#proid,#proid1').DataTable({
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Manage Order</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                <div class="tabbable-panel">
      <div class="tabbable-line">

        <ul class="nav nav-tabs tabtop">
         <?php
            $OrdID = array("55"); 
            if (in_array($_SESSION['ERP_SESS_ID'], $OrdID))  {
                $offactve='active';
                $epcactve='';
          ?>
          <li class="active"> <a href="#tab_default3" data-toggle="tab">OFFICE</a></li>
        <?php } else{
            $epcactve='active';
            $offactve='';
         ?>
          <li class="active"><a href="#tab_default1" data-toggle="tab">EPC</a></li>
          <!-- <li> <a href="#tab_default2" data-toggle="tab">RESCO</a></li> -->
          <li> <a href="#tab_default3" data-toggle="tab">OFFICE</a></li>
          <!-- <li><a href="#tab_default4" data-toggle="tab">POWERPLANT</a></li> -->
        <?php } ?>
        </ul>

        <div class="tab-content margin-tops">
          
            
			   
                <!-- /.row -->
                <div class="tab-pane fade in <?php echo  
                $epcactve; ?>" id="tab_default1">
                <!-- Body Starts Here -->    
					
					<div class="col-lg-12 table-responsive" style="overflow: unset;">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <!--<span><button onClick='javascript:location.href="order_receipt.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD ORDER</button>-->
                                </span>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <!-- <span style="float: right;">
                                        From Year: <input type="text" name="frdt" id="frdt" placeholder="From">
                                        To Year: <input type="text" name="todt" id="todt" placeholder="To">
                                    </span><br><br> -->
                                    <table id='proid' class="table table-striped" width="100%">
                                        <thead> 
                                            <tr> 
                                                <th>Sl.no</th>
                                                <th>Project Name</th>
                                                <th>Sub Project Name</th>
                                                <th>Client Name</th>
                                                <th>Order Closing Date</th>
                                                <th>Work order No.</th>
                                                <th>Work order Date.</th>
                                                <th style="text-align:center;">Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


    <?php
// Pagination

                if(isset($_GET['project_name'])) // For Search
                    {
                $project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection
              
                $result = mysqli_query($con,"SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' AND  y.approve_status ='1' ORDER BY y.`id`"); 
                    }
                else // For Normal
                    {
                // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                $test = "SELECT x.pname,y.*,z.sp_name,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1'  AND y.approve_status ='1' ORDER BY y.`id` DESC";
                $result = mysqli_query($con,$test); // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
                
                }
                    
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
        {
?>
    <tr> 
       <td><?php echo $cnt; ?></td> 
        <td><?php echo $fetchp->pname; ?></td>
        <td><?php echo $fetchp->spname; ?></td>
        <td>
            <?php 
                $cstmr = mysqli_query($con,"SELECT companynm FROM fin_customers WHERE id = '$fetchp->client_name' ");
                $ftch_cstmr = mysqli_fetch_object($cstmr);
                if(isset($ftch_cstmr->companynm)){
                    echo $ftch_cstmr->companynm;
                }else{
                    echo '';
                } 
            ?>
                
        </td>
        <td><?php echo $fetchp->close_date; ?></td>
         <td><?php echo $fetchp->pono; ?></td>
          <td> <?php echo $fetchp->loa_date; ?></td>
        <td nowrap style="text-align:center;">
            <a href="vw_orderdetails.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
            <!--<a href="order_receipt.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->
            <!-- <a href="view_orders.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->
            <?php
                $nqry = mysqli_query($con,"SELECT * FROM `prj_material_info` WHERE project_id = '$fetchp->id'");
                $ftcq = mysqli_num_rows($nqry);
                if($ftcq == 0){ 
            ?>
            <!--<a href="bill_material.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ADD BOM</b></a>-->
        <?php } ?>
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
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>  						
				 <!-- //Body Ends Here -->    	
                </div>

                <div class="tab-pane fade in" id="tab_default2">
                <!-- Body Starts Here -->    
                    
                                            
                 <!-- //Body Ends Here -->      
                </div>

                <div class="tab-pane fade in <?php echo  $offactve;
                 ?>" id="tab_default3">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12 table-responsive" style="overflow: unset;">
                        <div class="panel panel-default">
                            
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table id='proid1' class="table table-striped" width="100%">
                                        <thead> 
                                            <tr> 
                                                <th>Sl.no</th>
                                                <th>Project Name</th>
                                                <th>Sub Project Name</th>
                                                <th style="text-align:center;">Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
// Pagination

                if(isset($_GET['project_name'])) // For Search
                    {
                $project_name = mysqli_real_escape_string($con,$_GET['project_name']); // Prevent SQL-Injection
              
                $result = mysqli_query($con,"SELECT x.pname, y.spname,x.id as pid, y.id as spid FROM `prj_project` x, prj_subproject y WHERE x.ptype = 'Corporate' AND x.id = y.pid"); 
                    }
                else // For Normal
                    {
                // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                $test = "SELECT x.pname, y.spname,x.id as pid, y.id as spid FROM `prj_project` x, prj_subproject y WHERE x.ptype = 'Corporate' AND x.id = y.pid";
                $result = mysqli_query($con,$test); // Modified later

                // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                // $fetchp=mysqli_fetch_object($resultp);
                
                }
                    
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
   $cnt = 1;
    while($fetchp=mysqli_fetch_object($result))
        {
?>
    <tr> 
        <td><?php echo $cnt; ?></td> 
        <td><?php echo $fetchp->pname; ?></td>
        <td><?php echo $fetchp->spname; ?></td>
        
        <td nowrap style="text-align:center;">
            <?php
                //$nqry = mysqli_query($con,"SELECT * FROM `prj_material_info` WHERE project_id = '$fetchp->id'");
                //$ftcq = mysqli_num_rows($nqry);
                //if($ftcq == 0){ 
            ?>
            <a href="vw_ofc_mtrl.php?pid=<?php echo $fetchp->pid; ?>&spid=<?php echo $fetchp->spid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>
            <a href="office_material.php?pid=<?php echo $fetchp->pid; ?>&spid=<?php echo $fetchp->spid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>ASSIGN MATERIALS</b></a>

        <?php 
            //} 
        ?>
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
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>      
                </div>
                <!-- /.row -->
</div>
            </div>
        </div>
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
