<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

        
<?php
if(isset($_REQUEST['approve_id'])){
    $approve_id = $_REQUEST['approve_id'];
    $billid = $_REQUEST['billid'];
    $cll_deducid = $_REQUEST['cll_deducid'];
    $deduct_id = $_REQUEST['deduct_id'];

    if($_SESSION['ERP_SESS_ID'] == '74'){
        $sql_update = mysqli_query($con,"UPDATE coll_gst_collection_deduction SET approve_status='1' WHERE id='$approve_id'");
        $sql_select = mysqli_query($con,"SELECT y.unique_id,y.amount FROM coll_collection x,coll_cllt_deduction y WHERE x.bill_id='$billid' AND x.unique_id=y.unique_id AND y.collt_deduction='$cll_deducid' And y.id='$deduct_id'");
        $fetch_select = mysqli_fetch_object($sql_select); 
          $sql_select2 = mysqli_query($con,"SELECT SUM(amount)  AS sm_amt FROM coll_gst_collection_deduction WHERE bill_id='$billid' AND cllt_deduc='$cll_deducid' AND approve_status='1'And deduct_id='$deduct_id'");
          //echo $fetch_select->amount;
          $fetch_select2 = mysqli_fetch_object($sql_select2);
          if($fetch_select->amount == $fetch_select2->sm_amt){
         $sql_update1 = mysqli_query($con,"UPDATE coll_cllt_deduction SET app_status='1' WHERE unique_id='$fetch_select->unique_id' AND collt_deduction='$cll_deducid' AND  id='$deduct_id'");
        }
         //echo "UPDATE coll_cllt_deduction SET app_status='1' WHERE unique_id='$fetch_select->unique_id' AND collt_deduction='cll_deducid'";
    }
}
?>
<?php
if(isset($_REQUEST['reject_id'])){
    $reject_id = $_REQUEST['reject_id'];
    $billid = $_REQUEST['billid'];
    $cll_deducid = $_REQUEST['cll_deducid'];
        $deduct_id = $_REQUEST['deduct_id'];


    if($_SESSION['ERP_SESS_ID'] == '74'){
        $sql_update = mysqli_query($con,"UPDATE coll_gst_collection_deduction SET approve_status='2' WHERE id='$reject_id'");
        $sql_select = mysqli_query($con,"SELECT y.unique_id FROM coll_collection x,coll_cllt_deduction y WHERE x.bill_id='$billid' AND x.unique_id=y.unique_id AND y.collt_deduction='$cll_deducid' And y.id='$deduct_id'");
        $fetch_select = mysqli_fetch_object($sql_select); 
         $sql_update1 = mysqli_query($con,"UPDATE coll_cllt_deduction SET app_status='0' WHERE unique_id='$fetch_select->unique_id' AND collt_deduction='$cll_deducid' AND  id='$deduct_id'");

         //echo "UPDATE coll_cllt_deduction SET app_status='1' WHERE unique_id='$fetch_select->unique_id' AND collt_deduction='cll_deducid'";
    }
}
?>
<?php
if(isset($_REQUEST['approve_ids'])){
    $approve_id = $_REQUEST['approve_ids'];
    $billid = $_REQUEST['billids'];
    $cll_deducid = $_REQUEST['cll_deducids'];
    $deduct_id = $_REQUEST['deduct_ids'];

    if($_SESSION['ERP_SESS_ID'] == '74'){
        $sql_update = mysqli_query($con,"UPDATE cmc_coll_gst_collection_deduction SET approve_status='1' WHERE id='$approve_id'");
        $sql_select = mysqli_query($con,"SELECT y.unique_id,y.amount FROM cmc_coll_collection x,cmc_coll_cllt_deduction y WHERE x.bill_id='$billid' AND x.unique_id=y.unique_id AND y.collt_deduction='$cll_deducid' And y.id='$deduct_id'");
        $fetch_select = mysqli_fetch_object($sql_select); 
          $sql_select2 = mysqli_query($con,"SELECT SUM(amount)  AS sm_amt FROM cmc_coll_gst_collection_deduction WHERE bill_id='$billid' AND cllt_deduc='$cll_deducid' AND approve_status='1' And deduct_id='$deduct_id'");
           $fetch_select->amount;
          $fetch_select2 = mysqli_fetch_object($sql_select2);
          if($fetch_select->amount == $fetch_select2->sm_amt){
         $sql_update1 = mysqli_query($con,"UPDATE cmc_coll_cllt_deduction SET app_status='1' WHERE unique_id='$fetch_select->unique_id' AND collt_deduction='$cll_deducid' AND  id='$deduct_id'");
        }
         //echo "UPDATE coll_cllt_deduction SET app_status='1' WHERE unique_id='$fetch_select->unique_id' AND collt_deduction='cll_deducid'";
    }
}
?>
<?php
if(isset($_REQUEST['reject_ids'])){
    $reject_id = $_REQUEST['reject_ids'];
    $billid = $_REQUEST['billids'];
    $cll_deducid = $_REQUEST['cll_deducids'];
        $deduct_id = $_REQUEST['deduct_ids'];


    if($_SESSION['ERP_SESS_ID'] == '74'){
        $sql_update = mysqli_query($con,"UPDATE cmc_coll_gst_collection_deduction SET approve_status='2' WHERE id='$reject_id'");
        $sql_select = mysqli_query($con,"SELECT y.unique_id FROM cmc_coll_collection x,cmc_coll_cllt_deduction y WHERE x.bill_id='$billid' AND x.unique_id=y.unique_id AND y.collt_deduction='$cll_deducid' And y.id='$deduct_id' ");
        $fetch_select = mysqli_fetch_object($sql_select); 
         $sql_update1 = mysqli_query($con,"UPDATE cmc_coll_cllt_deduction SET app_status='0' WHERE unique_id='$fetch_select->unique_id' AND collt_deduction='$cll_deducid' AND  id='$deduct_id'");

         //echo "UPDATE coll_cllt_deduction SET app_status='1' WHERE unique_id='$fetch_select->unique_id' AND collt_deduction='cll_deducid'";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Bill Print View : : Collection Deduction Details</title>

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

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->
        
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
$(document).ready(function() { 
  
  $('#proid').DataTable();
})
$(document).ready(function() { 
  
  $('#proid1').DataTable();
})
$(document).ready(function() { 
  
  $('#proid2').DataTable();
})
$(document).ready(function() { 
  
  $('#proid3').DataTable();
})

</script>
<style>
  @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
.heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
.heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
.content-quality{float:left;width:193px;}
.content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
.content-quality p span{display:block;}
.tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
.tabtop .active a:before{content:"♦";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
.tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
.tabtop .active a:hover{color:#fff !important;}
.tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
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
.panel {margin-top: 0px;}
.panel .panel-heading { padding: 5px 5px 0 5px;}
.panel .nav-tabs {border-bottom: none;}

/* inactive tabs */ 
.ss > li > a               { background-color: #f5f5f5; color: #676767; border-color: #dddddd; border-width: 1px; padding: 5px 15px; line-height: 2; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; }} 
.ss > li > a:active        { background-color: #f5f5f5; color: #676767;}
.ss > li > a:focus         { background-color: #f5f5f5; color: #676767;} 
.ss > li > a:hover         { background-color: #eeeeee; color: #676767; border-color: #dddddd;} 

/* active tabs */ 
.nav > li.active > a:hover  {color: #222222;} 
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
                        <h4 class="page-header">DEDUCTION COLLECTION DETAILS</h4>
                    </div>
                    <!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    <div class="col-lg-12">

    <div  class="panel panel-default panel-fade">
                  
                        <div class="panel-heading">

                                <ul class="nav nav-tabs ss">
                                 <li class="item1 active"><a href="#project" data-toggle="tab"><i class="fa fa-briefcase fa-fw"></i>PROJECT</a></li>
                                    <li class="item2"><a href="#cmc" data-toggle="tab"><span class="glyphicon glyphicon-cog"></span>CMC</a></li>
                                   <!--  <li><a href="#resco" data-toggle="tab"><i class="glyphicon glyphicon-list"></i>RESCO</a></li> -->
                                </ul>
 <div class="panel-body">
 <div class="tab-content">
     <div class="tab-pane fade in active" id="project">

                        <div class="panel panel-default">
                            <div class="panel-heading">
                   <ul class="nav nav-tabs tabtop  tabsetting">
                     <li class="active prj"> <a href="#tab_default_1" data-toggle="tab">PENDING</a> </li>
                       <li> <a href="#tab_default_2" data-toggle="tab">COMPLETE</a> </li>
                      </ul> 
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                     <div class="tab-content">
                                          
                                             <div class="tab-pane active fade in" id="tab_default_1"> 
                                    <table class="table table-striped" id="proid">
                                        <thead> 
                                            <tr> 
                                                <th>SL.NO.</th>
                                                <th>BILL DT</th>
                                               <th>BILL NO</th>
                                                <th>BILL VALUE</th>
                                                <th>DEPT</th>
                                                <th>DED VALUE</th> 
                                                <th>COL VALUE</th> 
                                                <th>STATUS</th>
                                                <?php
                                                    if ($_SESSION['ERP_SESS_ID'] == '74') {
                                                ?>
                                                <th>Operation</th>
                                             <?php } ?>
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                        
                                            <?php
                                            $i = 1;
                                            $sql_query = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_gst_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND x.approve_status='0'");


                                           // echo "SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND x.approve_status=0";exit;

                                            while($fetch = mysqli_fetch_object($sql_query)){?>
                                                <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fetch->dated;?></td>
                                                    <td><?php echo $fetch->bill_id;?></td>
                                                    <td>
                                                        <?php
                                                         if($fetch->bill_type != '3'){

                  $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->bill_id'");
                   }else{
                      $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->bill_id'");
                   }
                    $fetch_total = mysqli_fetch_object($sql_total);
                    $total_amt = $fetch_total->sum_amt;
                    $total_gst_vlu = $fetch_total->sum_gst_amt;
                    $total_basic_vlu = $total_amt - $total_gst_vlu;
                    echo $total_amt;
                                                        ?>
                           </td>
                                                      <td><?php echo $fetch->client_name;?></td>
                                                    
                                                       <td><?php echo $fetch->d_amt;?></td>
                                                       <td><?php echo $fetch->amount;?></td>
                                                                                                             
                                                       <td>
                                                           <?php
                                                           if($fetch->approve_status == 1){
                                                            echo "<p style='color:green;'>Approved</p>";
                                                           }if($fetch->approve_status == 2){
                                                            echo "<p style='color:red;'>Cancel</p>";
                                                           }else{
                                                             echo "<p style='color:red;'>Pending</p>";
                                                           }
                                                           ?>
                                                       </td>
                                                       <?php
                                                        if ($_SESSION['ERP_SESS_ID'] == '74') {
                                                       ?>


                                                        <td nowrap>
                                                            <?php
                                                            if($fetch->approve_status != 0){
                                                                echo "Completed";
                                                            }else{
                                                            ?>
                                                            <a href="collection_gst_deduction.php?approve_id=<?php echo $fetch->id;?>&billid=<?php echo $fetch->bill_id;?>&cll_deducid=<?php echo $fetch->cllt_deduc;?>&deduct_id=<?php echo $fetch->deduct_id;?>">
                                                            <button  class="btn btn-primary btn-xs" style="font-weight: bold;">APPROVE</button></a>
                                                              <a href="collection_gst_deduction.php?reject_id=<?php echo $fetch->id;?>&billid=<?php echo $fetch->bill_id;?>&cll_deducid=<?php echo $fetch->cllt_deduc;?>&deduct_id=<?php echo $fetch->deduct_id;?>"><button  class="btn btn-danger btn-xs" style="font-weight: bold;">Cancel</button> </a>
                                                            <?php }?>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                          <?php  
                                       $i++;
                                      }
                                          ?>
                                      
                                        </tbody>
                                    </table>
                                </div>


 <div class="tab-pane fade" id="tab_default_2">

       <table class="table table-striped" id="proid1">
                                        <thead> 
                                            <tr> 
                                                <th>SL.NO.</th>
                                                <th>BILL DT</th>
                                                <th>BILL NO</th>
                                                <th>BILL VALUE</th>
                                                <th>DEPT</th>
                                                <th>DED VALUE</th> 
                                                <th>COL VALUE</th> 
                                                <th>STATUS</th>
                                                <?php
                                                    if ($_SESSION['ERP_SESS_ID'] == '74') {
                                                ?>
                                                <th>Operation</th>
                                             <?php } ?>
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                        
                                            <?php
                                            $i = 1;
                                            $sql_query = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_gst_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND x.approve_status!='0'");

                                            //echo "SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id";exit;

                                            while($fetch = mysqli_fetch_object($sql_query)){?>
                                                <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fetch->dated;?></td>
                                                    <td><?php echo $fetch->bill_id;?></td>
                                                    <td>
                                                        <?php
                                                         if($fetch->bill_type != '3'){

              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->bill_id'");
                }else{
              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->bill_id'");
                }
              $fetch_total = mysqli_fetch_object($sql_total);
              $total_amt = $fetch_total->sum_amt;
              $total_gst_vlu = $fetch_total->sum_gst_amt;
              $total_basic_vlu = $total_amt - $total_gst_vlu;
              echo $total_amt;
               ?>
                                                    </td>
                                                      <td><?php echo $fetch->client_name;?></td>
                                                       <td><?php echo $fetch->d_amt;?></td>
                                                       <td><?php echo $fetch->amount;?></td>                                                    
                                                       <td>
                                                           <?php
                                                           if($fetch->approve_status == 1){
                                                            echo "<p style='color:green;'>Approved</p>";
                                                           }if($fetch->approve_status == 2){
                                                            echo "<p style='color:red;'>Cancel</p>";
                                                           
                                                           }

                                                           ?>
                                                       </td>
                                                       <?php
                                                        if ($_SESSION['ERP_SESS_ID'] == '74') {
                                                       ?>
                                                        <td nowrap>
                                                            <?php
                                                            if($fetch->approve_status != 0){
                                                                echo "Completed";
                                                            }else{
                                                            ?>
                                                            <a href="collection_gst_deduction.php?approve_id=<?php echo $fetch->id;?>&billid=<?php echo $fetch->bill_id;?>&cll_deducid=<?php echo $fetch->cllt_deduc;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">APPROVE</button></a>
                                                            <!--    <a href="collection_deduction.php?reject_id=<?php echo $fetch->id;?>&billid=<?php echo $fetch->bill_id;?>&cll_deducid=<?php echo $fetch->cllt_deduc;?>"><button  class="btn btn-danger btn-xs" style="font-weight: bold;">Reject</button> -->
                                                            <?php }?>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                          <?php  
                                      $i++;}
                                          ?>
                                      
                                        </tbody>
                                    </table>

                                     </div>
                            </div>
                                </div>
                                <!-- /.table-responsive -->
                            </div>


                        </div>
                            <!-- /.panel-body -->
                        </div>
                      </div>

                      <div class="tab-pane fade" id="cmc">

                          <div class="panel panel-default">
                            <div class="panel-heading">
                   <ul class="nav nav-tabs tabtop  tabsetting">
                     <li class="active asd"> <a href="#tab_default_3" data-toggle="tab">PENDING</a> </li>
                       <li> <a href="#tab_default_4" data-toggle="tab">COMPLETE</a> </li>
                      </ul>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                     <div class="tab-content">
                                          
                                             <div class="tab-pane active fade in" id="tab_default_3"> 
                                    <table class="table table-striped" id="proid2">
                                        <thead> 
                                            <tr> 
                                                <th>SL.NO.</th>
                                                <th>BILL DT</th>
                                                <th>BILL NO</th>
                                                <th>BILL VALUE</th>
                                                <th>DEPT</th>
                                                <th>DED VALUE</th> 
                                                <th>COL VALUE</th> 
                                                <th>STATUS</th>
                                                <?php
                                                    if ($_SESSION['ERP_SESS_ID'] == '74') {
                                                ?>
                                                <th>Operation</th>
                                             <?php } ?>
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                        
                                            <?php
                                            $i = 1;
                                            $sql_query = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM cmc_coll_gst_collection_deduction x,coll_cmc_billprint y,cmc_coll_collection c,cmc_coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND x.approve_status='0'");


                                           // echo "SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND x.approve_status=0";exit;

                                            while($fetch = mysqli_fetch_object($sql_query)){?>
                                                <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fetch->dated;?></td>
                                                    <td><?php echo $fetch->bill_id;?></td>
                                                    <td>
              <?php                                       
                 $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->bill_id'");
               
                  $fetch_total = mysqli_fetch_object($sql_total);
                  $total_amt = $fetch_total->sum_amt;
                  $total_gst_vlu = $fetch_total->sum_gst_amt;
                  $total_basic_vlu = $total_amt - $total_gst_vlu;
                  echo $total_amt;
                                                        ?>
                                                    </td>
                                                      <td><?php echo $fetch->client_name;?></td>
                                                    
                                                       <td><?php echo $fetch->d_amt;?></td>
                                                       <td><?php echo $fetch->amount;?></td>
                                                                                                             
                                                         <td>
                                                           <?php
                                                           if($fetch->approve_status == 1){
                                                            echo "<p style='color:green;'>Approved</p>";
                                                           }if($fetch->approve_status == 2){
                                                            echo "<p style='color:red;'>Cancel</p>";
                                                           }
                                                           if($fetch->approve_status == 0){
                                                            echo "<p style='color:red;'>Pending</p>";
                                                           }
                                                           ?>
                                                       </td>
                                                       <?php
                                                        if ($_SESSION['ERP_SESS_ID'] == '74') {
                                                       ?>
                                                        <td nowrap>
                                                            <?php
                                                            if($fetch->approve_status != 0){
                                                                echo "Completed";
                                                            }else{
                                                            ?>
                                                            <a href="collection_gst_deduction.php?approve_ids=<?php echo $fetch->id;?>&billids=<?php echo $fetch->bill_id;?>&cll_deducids=<?php echo $fetch->cllt_deduc;?>&deduct_ids=<?php echo $fetch->deduct_id;?>&tab=item2">
                                                            <button  class="btn btn-primary btn-xs" style="font-weight: bold;">APPROVE</button></a>
                                                              <a href="collection_gst_deduction.php?reject_ids=<?php echo $fetch->id;?>&billids=<?php echo $fetch->bill_id;?>&cll_deducids=<?php echo $fetch->cllt_deduc;?>&deduct_ids=<?php echo $fetch->deduct_id;?>&tab=item2"><button  class="btn btn-danger btn-xs" style="font-weight: bold;">Cancel</button> </a>
                                                            <?php }?>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                          <?php  
                                      $i++;}
                                          ?>
                                      
                                        </tbody>
                                    </table>
                                </div>


 <div class="tab-pane fade" id="tab_default_4">

       <table class="table table-striped" id="proid3">
                                        <thead> 
                                            <tr> 
                                                <th>SL.NO.</th>
                                                <th>BILL DT</th>
                        <th>BILL NO</th>
                                                <th>BILL VALUE</th>
                                                <th>DEPT</th>
                                                <th>DED VALUE</th> 
                                                <th>COL VALUE</th> 
                                                <th>STATUS</th>
                                                <?php
                                                    if ($_SESSION['ERP_SESS_ID'] == '74') {
                                                ?>
                                                <th>Operation</th>
                                             <?php } ?>
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                        
                                            <?php
                                            $i = 1;
                                            $sql_query = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM cmc_coll_gst_collection_deduction x,coll_cmc_billprint y,cmc_coll_collection c,cmc_coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND x.approve_status!='0'");


                                            //echo "SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id";exit;

                                            while($fetch = mysqli_fetch_object($sql_query)){?>
                                                <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fetch->dated;?></td>
                                                    <td><?php echo $fetch->bill_id;?></td>
                                                    <td>
                  <?php
                 $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->bill_id'");
                  
                          $fetch_total = mysqli_fetch_object($sql_total);
                          $total_amt = $fetch_total->sum_amt;
                          $total_gst_vlu = $fetch_total->sum_gst_amt;
                          $total_basic_vlu = $total_amt - $total_gst_vlu;
                          echo $total_amt;
                                                        ?>
                                                    </td>
                                                      <td><?php echo $fetch->client_name;?></td>
                                                    
                                                       <td><?php echo $fetch->d_amt;?></td>
                                                       <td><?php echo $fetch->amount;?></td>
                                                                                                             
                                                        <td>
                                                           <?php
                                                           if($fetch->approve_status == 1){
                                                            echo "<p style='color:green;'>Approved</p>";
                                                           }if($fetch->approve_status == 2){
                                                            echo "<p style='color:red;'>Cancel</p>";
                                                           }
                                                           ?>
                                                       </td>
                                                       <?php
                                                        if ($_SESSION['ERP_SESS_ID'] == '74') {
                                                       ?>
                                                        <td nowrap>
                                                            <?php
                                                            if($fetch->approve_status !=0){
                                                                echo "Completed";
                                                            }else{
                                                            ?>
                                                            <a href="collection_gst_dedcution.php?approve_id=<?php echo $fetch->id;?>&billid=<?php echo $fetch->bill_id;?>&cll_deducid=<?php echo $fetch->cllt_deduc;?>&tab=item2"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">APPROVE</button></a>
                                                            <!--    <a href="collection_deduction.php?reject_id=<?php echo $fetch->id;?>&billid=<?php echo $fetch->bill_id;?>&cll_deducid=<?php echo $fetch->cllt_deduc;?>"><button  class="btn btn-danger btn-xs" style="font-weight: bold;">Reject</button> -->
                                                            <?php }?>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                          <?php  
                                      $i++;}
                                          ?>
                                      
                                        </tbody>
                                    </table>
                           </div>
                            </div>
                                </div>
                                <!-- /.table-responsive -->
                            </div>


                        </div>
                            <!-- /.panel-body -->
                        </div>
                      </div>

                      </div>
                     </div>



     <script>
        $(document).ready(function(){

            var tab =  '<?php echo "." .$_GET['tab'];?>';
            var tabname = '<?php echo $_GET['tab'];?>'; //for 
            if(tabname == 'item2'){
               $('li.active').removeClass('active'); 
               $(tab).addClass('active');
               $('#project').removeClass('active');
               $('#cmc').addClass('active in');
               $('li.asd').addClass('active');
               $('li.prj').addClass('active');  
              }
                           //$('#ss1').val('');
         
             });
       </script>



                    </div>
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
