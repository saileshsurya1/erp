<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(0);  ?>
<?php
if(isset($_GET['del_id'])) // Delete query
{
$id = $_GET['del_id'];
$del="UPDATE `prj_valuation` SET `status`='0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $delmsg="Deleted Successfully."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Value Evaluation : Suryam Group</title>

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
         <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
        
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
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

<script>
  $(document).ready(function() {
    $('#maintain_table1,#maintain_table2,#maintain_table3').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <span>
                        <h4 class="page-header">CMC Value Evaluation</h4>
                       </span>
                    </div>
                </div>
            <div class="panel-heading" style="height: 40px;">
                <span>

                   <button onClick='javascript:location.href="addvalue.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD VALUE</button>
                </span>
            </div> 
                <!-- /.row -->
                <div class="row" style="margin-top:25px;">
                    <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?> 
                <!-- Body Starts Here -->    
                <div class="tabbable-panel">
                  <div class="tabbable-line">
                    <ul class="nav nav-tabs tabtop">
                      <li class="active"><a href="#tab_default1" data-toggle="tab">ALL</a></li>
                      <li> <a href="#tab_default2" data-toggle="tab">MY PENDING</a></li>
                      <li> <a href="#tab_default3" data-toggle="tab">APPROVED</a></li>
                    </ul>
                    <div class="tab-content margin-tops">
                    <!-- /.row -->
                    <div class="tab-pane fade in active " id="tab_default1">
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
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>SubProject</th>
                                                <th>CMC Value</th>
                                                <th>GST</th>
                                                <th>Basic</th>
                                                <th>GST Value</th>
                                                <th>CMC Per</th>
                                                <th>Billing Name</th>
                                                <th>Status</th>
                                                <th style="text-align:center;">Operations</th>
                                           </tr> 
                                        </thead> 
                                        <tbody>

<?php
              $i = 1;
                 $abs = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status = '1' AND y.status = '1'  ORDER BY x.`id` DESC")  ; 
                 while($fetch_data = mysqli_fetch_object($abs))
                 {
                $result = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$fetch_data->xid' AND `subprj_id` = '$fetch_data->yid' AND `maintenance`='Yes' ORDER BY `present_date` DESC "); 
                $result1 = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$fetch_data->xid' AND `subproject_id` = '$fetch_data->yid' ORDER BY `present_date` DESC");
               
     
    
     
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                    <tr>  
                     <td><?php echo $i; ?></td>
                        <td>
                          <?php 
   $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."'AND status='1'");
    $f_prj_name = mysqli_fetch_object($prj_name);
    echo $f_prj_name->pname;
   ?>
                        </td>
                        <td>
                           <?php 
   $subprj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->subprj_id."'AND status='1'");
    $f_subprj_name = mysqli_fetch_object($subprj_name);
    echo $f_subprj_name->spname;
   ?>
                        </td>
                        <td><?php echo $fetch->main_vlu;?></td>
                         <td><?php echo $fetch->main_gst;?></td>
                         <td><?php echo $fetch->main_basic;?></td>
                          <td><?php echo $fetch->main_gst_val;?></td>
                          <td><?php echo $fetch->main_time;?></td>
                          
                           <td><?php echo $fetch->main_bill_name;?></td>
                          <td>
                            <?php
          if($fetch->first_stage_aprrove == '1' && $fetch->second_stage_aprrove == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->first_stage_aprrove == '2' || $fetch->second_stage_aprrove == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->first_stage_aprrove == '0' && $fetch->second_stage_aprrove == '0'){
                      echo "<b style='color:red;'>Pending</b>";
                    }
                     if($fetch->first_stage_aprrove == '1' && $fetch->second_stage_aprrove == '0'){
                      echo "<b style='color:blue;'>Passed</b>";
                    }
                    if($fetch->first_stage_aprrove == '3' || $fetch->second_stage_aprrove == '3'){
                      echo "<b style='color:#5b6eb7;'>Rejected </b>";
                    } 
        //echo $fetch->select_main_mode;
                            ?>
                          </td>
                         <td>

                         
                     <a href="vw_cmc_valuation.php?idp=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
            </td>
                    </tr>
<?php $i++; }



if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {
?>
                                   
                    <tr> 
                    <td><?php echo $i; ?></td> 
                       <td>
                          <?php 
   $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch_back->project_id."'AND status='1'");
    $f_prj_name = mysqli_fetch_object($prj_name);
    echo $f_prj_name->pname;
   ?>
                        </td>
                        <td>
                           <?php 
   $subprj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch_back->subproject_id."'AND status='1'");
    $f_subprj_name = mysqli_fetch_object($subprj_name);
    echo $f_subprj_name->spname;
   ?>
                        </td>
                        <td><?php echo $fetch_back->unit_value;?></td>
                         <td><?php echo $fetch_back->gst;?></td>
                         <td><?php echo $fetch_back->basic_amount;?></td>
                          <td><?php echo $fetch_back->gst_amount;?></td>
                          <td><?php echo $fetch_back->cmc_per;?></td>
                          <?php //echo $fetch_back->mode;?>
                         <td><?php echo $fetch_back->billing_name;?></td>

                          <td>
                            <?php

           if($fetch_back->first_stage_approve == '1' && $fetch_back->second_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch_back->first_stage_approve == '2' || $fetch_back->second_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch_back->first_stage_approve == '0' && $fetch_back->second_stage_approve == '0'){
                      echo "<b style='color:red;'>Pending</b>";
                    }
                     if($fetch_back->first_stage_approve == '1' && $fetch_back->second_stage_approve == '0'){
                      echo "<b style='color:blue;'>Passed</b>";
                    }
                    if($fetch_back->first_stage_approve == '3' || $fetch_back->second_stage_approve == '3'){
                      echo "<b style='color:#5b6eb7;'>Rejected </b>";
                    }
                ?>
                          </td>
                  <td>
             <a href="vw_cmc_valuation.php?id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                 <?php if($fetch_back->first_stage_approve == '2' || $fetch_back->second_stage_approve == '2'){
            ?>
            <a href="addvalue.php?id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a></td><?php
             } ?>
                    </tr>
<?php $i++; }
}
}

 ?>
                                   </tbody>
                                 </table>
                               </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="tab-pane fade in  " id="tab_default2">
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
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>SubProject</th>
                                                <th>CMC Value</th>
                                                <th>GST</th>
                                                <th>Basic</th>
                                                <th>GST Value</th>
                                                <th>CMC Per</th>
                                                <th>Billing Name</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                                
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
 $k = 1;
             if(isset($_GET['project'])) // For Search
                    {
                $project = mysqli_real_escape_string($con,$_GET['project']); // Prevent SQL-Injection
              
                $result1 = mysqli_query($con,"SELECT x.* FROM `main_valuation_add` x ORDER BY x.`id`"); 
                    }
                else // For Normal
                    {
            $total_results=0;   
            if($_SESSION['ERP_SESS_ID'] == '16') { 
                $test = "SELECT x.*,y.`pname`,z.`spname` FROM `main_valuation_add` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subproject_id` = z.`id` AND x.`status` = '1' AND x.first_stage_approve='0' AND x.second_stage_approve='0'  ORDER BY x.`id` DESC";
                $result1 = mysqli_query($con,$test); // Modified later
                 $total_results = mysqli_num_rows($result1);
                }elseif ($_SESSION['ERP_SESS_ID'] == '202') {
                 $test = "SELECT x.*,y.`pname`,z.`spname` FROM `main_valuation_add` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subproject_id` = z.`id` AND x.`status` = '1' AND x.first_stage_approve='1' AND x.second_stage_approve='0' ORDER BY x.`id` DESC";
                 $result1 = mysqli_query($con,$test); // Modified later
                 $total_results = mysqli_num_rows($result1);

                }
                
                
                }
                    
       $Error_message='';
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
?>
                                   
                    
<?php 
if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {
?>
             <tr> 
   <td><?php echo $k; ?></td> 
                       <td>
                          <?php 
   $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch_back->project_id."'AND status='1'");
    $f_prj_name = mysqli_fetch_object($prj_name);
    echo $f_prj_name->pname;
   ?>
                        </td>
                        <td>
                           <?php 
   $subprj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch_back->subproject_id."'AND status='1'");
    $f_subprj_name = mysqli_fetch_object($subprj_name);
    echo $f_subprj_name->spname;
   ?>
                        </td>
                        <td><?php echo $fetch_back->unit_value;?></td>
                         <td><?php echo $fetch_back->gst;?></td>
                         <td><?php echo $fetch_back->basic_amount;?></td>
                          <td><?php echo $fetch_back->gst_amount;?></td>
                          <td><?php echo $fetch_back->cmc_per;?></td>
                          <?php //echo $fetch_back->mode;?>
                         <td><?php echo $fetch_back->billing_name;?></td>

                          <td>
                            <?php

           if($fetch_back->first_stage_approve == '1' && $fetch_back->second_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch_back->first_stage_approve == '2' || $fetch_back->second_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch_back->first_stage_approve == '0' && $fetch_back->second_stage_approve == '0'){
                      echo "<b style='color:red;'>Pending</b>";
                    }
                     if($fetch_back->first_stage_approve == '1' && $fetch_back->second_stage_approve == '0'){
                      echo "<b style='color:blue;'>Passed</b>";
                    }
                    if($fetch_back->first_stage_approve == '3' || $fetch_back->second_stage_approve == '3'){
                      echo "<b style='color:#5b6eb7;'>Rejected </b>";
                    }
                          ?>
                          </td>
<td>
               <a href="vw_cmc_valuation.php?id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                 <?php if($fetch_back->first_stage_approve == '2' || $fetch_back->second_stage_approve == '2'){
            ?>
            <a href="addvalue.php?id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a></td><?php
             } ?></td>
                    </tr>
<?php $k++; }
}
?>
</tbody>
      </table>
            </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="tab-pane fade in  " id="tab_default3">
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
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>SubProject</th>
                                                <th>CMC Value</th>
                                                <th>GST</th>
                                                <th>Basic</th>
                                                <th>GST Value</th>
                                                <th>CMC Per</th>
                                                <th>Billing Name</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                                
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              $j = 1;
            // if(isset($_GET['project'])) // For Search
            //         {
            //     $project = mysqli_real_escape_string($con,$_GET['project']); // Prevent SQL-Injection
              
            //     $result1 = mysqli_query($con,"SELECT x.* FROM `main_valuation_add` x ORDER BY x.`id`"); 
            //         }
            //     else // For Normal
            //         {
               $test = "SELECT x.*,y.`pname`,z.`spname` FROM `main_valuation_add` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subproject_id` = z.`id` AND x.`status` = '1' AND (x.first_stage_approve='1' AND x.second_stage_approve='1' ) ORDER BY x.`id` DESC";
                    $result1 = mysqli_query($con,$test); 
                  // }
?>
<?php 
   if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {
?>
                   <tr> 
                    <td><?php echo $j; ?></td> 
                       <td>
                          <?php 
   $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch_back->project_id."'AND status='1'");
    $f_prj_name = mysqli_fetch_object($prj_name);
    echo $f_prj_name->pname;
   ?>
                        </td>
                        <td>
                           <?php 
   $subprj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch_back->subproject_id."'AND status='1'");
    $f_subprj_name = mysqli_fetch_object($subprj_name);
    echo $f_subprj_name->spname;
   ?>
                        </td>
                        <td><?php echo $fetch_back->unit_value;?></td>
                         <td><?php echo $fetch_back->gst;?></td>
                         <td><?php echo $fetch_back->basic_amount;?></td>
                          <td><?php echo $fetch_back->gst_amount;?></td>
                          <td><?php echo $fetch_back->cmc_per;?></td>
                          <?php //echo $fetch_back->mode;?>
                         <td><?php echo $fetch_back->billing_name;?></td>

                          <td>
                            <?php

           if($fetch_back->first_stage_approve == '1' && $fetch_back->second_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch_back->first_stage_approve == '2' || $fetch_back->second_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch_back->first_stage_approve == '0' && $fetch_back->second_stage_approve == '0'){
                      echo "<b style='color:red;'>Pending</b>";
                    }
                     if($fetch_back->first_stage_approve == '1' && $fetch_back->second_stage_approve == '0'){
                      echo "<b style='color:blue;'>Passed</b>";
                    }
                    if($fetch_back->first_stage_approve == '3' || $fetch_back->second_stage_approve == '3'){
                      echo "<b style='color:#5b6eb7;'>Rejected </b>";
                    }
                      ?>
                          </td>
<td>

                         
                     <a href="vw_cmc_valuation.php?id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                 <?php if($fetch_back->first_stage_approve == '2' || $fetch_back->second_stage_approve == '2'){
            ?>
            <a href="addvalue.php?id=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                 </td>
             <?php } ?>
                    </tr>
<?php $j++; }
}
?>
</tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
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
