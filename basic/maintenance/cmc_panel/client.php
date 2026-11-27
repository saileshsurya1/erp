<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(0);  ?>
<?php
if(isset($_GET['del_id'])) // Delete query
{
$id = $_GET['del_id'];
$del="UPDATE `main_client_add` SET `status`='0' WHERE `id`=".$id;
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
       

        <title>CMC Maintenance : Suryam Group</title>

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
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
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
<!-- <script>
  $(document).ready(function() {
    $('#maintain_table1,#maintain_table2,#maintain_table3,#maintain_table4').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        stateSave: true,
        "bDestroy": true
    });
  });
</script> -->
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
                        <h4 class="page-header">CMC Client</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               <div class="panel-heading" style="height: 40px;">
                <span>

                  <button onClick='javascript:location.href="addclient.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD CLIENT</button>
                </span>
            </div> 
               <div class="row" style="margin-top:5px;">
                    <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?> 
                <!-- Body Starts Here -->    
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
                    <div class="tab-pane fade in " id="tab_default1">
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
                                                <th>Sub-Project</th>
                                                <th>Client</th>
                                                <th>Address</th>
                                                <th>GST IN</th>
                                                <th>Cell</th>
                                                <th>Mail</th>
                                                <th>Status</th>
                                                <th>Details</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
     $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_client_add x,fin_customers y WHERE x.client_id = y.id ORDER BY x.`id` DESC");
    // $prsnsid = $_SESSION['ERP_SESS_ID'];
 

                    
                $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,x.id as zid,w.*,w.id as wid,u.* from prj_project x,prj_order y,prj_order_details z,prj_subproject w,fin_customers u WHERE x.id = y.project_name AND y.unique_id = z.unique_id AND z.sp_name = w.id AND y.client_name = u.id AND x.ptype = 'EPC' ");
                    
       
     
$i=1; 

if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {

            ?>
             <tr>  
                       <td><?php echo $i;?></td> 
                     <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$fetch_back->project_id."'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '".$fetch_back->subprj_id."'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                      <td><?php echo $fetch_back->prmcontnm;?></td>
                      <td><?php echo $fetch_back->biladd;?></td>
                       <td><?php echo $fetch_back->gstin;?></td> 
                       <td><?php echo $fetch_back->mobileno;?></td> 
                     <td><?php echo $fetch_back->cusmail;?></td> 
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
                      echo "<b style='color:#19c2d3;'>Passed</b>";
                    }
                    if($fetch_back->first_stage_approve == '3' || $fetch_back->second_stage_approve == '3'){
                      echo "<b style='color:#4112b3;'>Rejected </b>";
                    }
                ?>
                          </td>
                                           <td><a href="view_client.php?id=<?php echo $fetch_back->xid; ?>&p_id=<?php echo $fetch_back->project_id; ?>&client=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>

       
           </td>
   
                    </tr>
<?php $i++; }
}


 
if(mysqli_num_rows($result)>1)
{
    while($fetch=mysqli_fetch_object($result))
        {

?>
                                   
                    <tr>  
                        <td><?php echo $i; ?></td> 
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$fetch->xid."'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '".$fetch->wid."'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                            <td><?php echo $fetch->prmcontnm;?></td>
                           <td><?php echo $fetch->client_address;?></td>
                           <td><?php echo $fetch->client_gst;?></td>
                           <td><?php echo $fetch->client_contact;?></td>
                           <td><?php echo $fetch->client_mail;?></td>
                           <td>
                           <?php echo "<b style='color:green;'>Approved</b>"?>
                          </td>
                        <td><a href="view_client.php?p_id=<?php echo $fetch->xid; ?>&sub_id=<?php echo $fetch->wid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
                    </tr>
                    <?php $i++; } } ?>
                  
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
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>Sub-Project</th>
                                                <th>Client</th>
                                                <th>Address</th>
                                                <th>GST IN</th>
                                                <th>Cell</th>
                                                <th>Mail</th>
                                                <th>Status</th>
                                                <th>Details</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              
                    
               if($_SESSION['ERP_SESS_ID'] == '544') { 
                   $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_client_add x,fin_customers y WHERE x.client_id = y.id AND x.first_stage_approve='0' AND x.second_stage_approve='0'"); 
                // $result1 = mysqli_query($con,$test); // Modified later
                 $total_results = mysqli_num_rows($result1);
                }elseif ($_SESSION['ERP_SESS_ID'] == '615') {

                   $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_client_add x,fin_customers y WHERE x.client_id = y.id AND x.first_stage_approve='1' AND x.second_stage_approve='0'"); 
                 // $result1 = mysqli_query($con,$test); // Modified later
                 $total_results = mysqli_num_rows($result1);

                }  
     
                  if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {

            ?>
             <tr>  
                       <td><?php echo $i;?></td> 
                     <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$fetch_back->project_id."'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '".$fetch_back->subprj_id."'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                      <td><?php echo $fetch_back->prmcontnm;?></td>
                      <td><?php echo $fetch_back->biladd;?></td>
                       <td><?php echo $fetch_back->gstin;?></td> 
                       <td><?php echo $fetch_back->mobileno;?></td> 
                     <td><?php echo $fetch_back->cusmail;?></td> 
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
                      echo "<b style='color:#19c2d3;'>Passed</b>";
                    }
                    if($fetch_back->first_stage_approve == '3' || $fetch_back->second_stage_approve == '3'){
                      echo "<b style='color:#4112b3;'>Rejected </b>";
                    }
                ?>
                          </td>
                                           <td><a href="view_client.php?id=<?php echo $fetch_back->xid; ?>&p_id=<?php echo $fetch_back->project_id; ?>&client=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
                    </tr>
<?php $i++; }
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
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>Sub-Project</th>
                                                <th>Client</th>
                                                <th>Address</th>
                                                <th>GST IN</th>
                                                <th>Cell</th>
                                                <th>Mail</th>
                                                <th>Status</th>
                                                <th>Details</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
// echo "SELECT x.*,x.id as xid,y.* FROM main_client_add x,fin_customers y WHERE x.client_id = y.id AND x.create_by='$_SESSION[ERP_SESS_ID]' ORDER BY x.`id` DESC"; exit();
                          $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_client_add x,fin_customers y WHERE x.client_id = y.id AND x.create_by='$_SESSION[ERP_SESS_ID]' ORDER BY x.`id` DESC");
                  if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {

            ?>
             <tr>  
                        <td><?php echo $i;?></td> 
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$fetch_back->project_id."'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                        </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '".$fetch_back->subprj_id."'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                      <td><?php echo $fetch_back->prmcontnm;?></td>
                      <td><?php echo $fetch_back->biladd;?></td>
                      <td><?php echo $fetch_back->gstin;?></td> 
                      <td><?php echo $fetch_back->mobileno;?></td> 
                      <td><?php echo $fetch_back->cusmail;?></td> 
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
                             echo "<b style='color:#19c2d3;'>Passed</b>";
                             }
                         if($fetch_back->first_stage_approve == '3' || $fetch_back->second_stage_approve == '3'){
                             echo "<b style='color:#4112b3;'>Rejected </b>";
                             }
                             ?>
                       </td>
                       <td><a href="view_client.php?id=<?php echo $fetch_back->xid; ?>&p_id=<?php echo $fetch_back->project_id; ?>&client=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a><?php if($fetch_back->first_stage_approve == '2' || $fetch_back->second_stage_approve == '2'){ ?><a href="addclient.php?id=<?php echo $fetch_back->xid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a><?php } ?></td>
                    </tr>
                    <?php
                     $i++;
                     }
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
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>Sub-Project</th>
                                                <th>Client</th>
                                                <th>Address</th>
                                                <th>GST IN</th>
                                                <th>Cell</th>
                                                <th>Mail</th>
                                                <th>Status</th>
                                                <th>Details</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
               $test = "SELECT x.*,x.id as xid,y.* FROM main_client_add x,fin_customers y WHERE x.client_id = y.id AND x.first_stage_approve='1' AND x.second_stage_approve='1'";
               $result1 = mysqli_query($con,$test); // Modified later
$i=1; 
if(mysqli_num_rows($result)>1)
{
    while($fetch=mysqli_fetch_object($result))
        {

?>
                                   
                    <tr>  
                        <td><?php echo $i; ?></td> 
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$fetch->xid."'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '".$fetch->wid."'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                            <td><?php echo $fetch->prmcontnm;?></td>
                           <td><?php echo $fetch->client_address;?></td>
                           <td><?php echo $fetch->client_gst;?></td>
                           <td><?php echo $fetch->client_contact;?></td>
                           <td><?php echo $fetch->client_mail;?></td>
                           <td>
                           <?php echo "<b style='color:green;'>Approved</b>"?>
                          </td>
                        <td><a href="view_client.php?p_id=<?php echo $fetch->xid; ?>&sub_id=<?php echo $fetch->wid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
                    </tr>
                    <?php $i++; } }
                  if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {

            ?>
             <tr>  
                       <td><?php echo $i;?></td> 
                     <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '".$fetch_back->project_id."'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '".$fetch_back->subprj_id."'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                      <td><?php echo $fetch_back->prmcontnm;?></td>
                      <td><?php echo $fetch_back->biladd;?></td>
                       <td><?php echo $fetch_back->gstin;?></td> 
                       <td><?php echo $fetch_back->mobileno;?></td> 
                     <td><?php echo $fetch_back->cusmail;?></td> 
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
                      echo "<b style='color:#19c2d3;'>Passed</b>";
                    }
                    if($fetch_back->first_stage_approve == '3' || $fetch_back->second_stage_approve == '3'){
                      echo "<b style='color:#4112b3;'>Rejected </b>";
                    }
                ?>
                          </td> 
                                           <td><a href="view_client.php?id=<?php echo $fetch_back->xid; ?>&p_id=<?php echo $fetch_back->project_id; ?>&client=<?php echo $fetch_back->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
            </td>
 
   
                    </tr>
<?php $i++; }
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
