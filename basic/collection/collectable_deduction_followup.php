<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
if(isset($_REQUEST['cllt_deduct'])){
  $cllt_deduct_id = $_REQUEST['cllt_deduct'];
  $cllt_name = $_REQUEST['cllt_name'];
  $frmdate = $_REQUEST['frm_dt'];
  $todate = $_REQUEST['to_dt'];
  $org_id = $_REQUEST['orgn'];
}
?>
 <?php
 $history = '-1';
if(isset($_POST['sbmtenqry'])){
  $remark = $_POST['remark'];
  $action_taken = $_POST['action_taken'];
  $status = $_POST['status'];
  $followup_date = date('Y-m-d');
  $bill_id = $_POST['bill_app_id'];
  $bill_type = $_POST['bill_type'];
  $deduction_id=$_POST['deduction_id']; 
  $inv_no = $_POST['inv_no'];

  // $cllt_deduct_id = $_POST['cllt_deduct'];
  // $cllt_name = $_POST['cllt_name'];
  // $frmdate = $_POST['frm_dt'];
  // $todate = $_POST['to_dt'];
  // $org_id = $_POST['orgn']; 

  $sql_insert = mysqli_query($con,"INSERT INTO coll_deduction_followup(bill_type,bill_id,deduct_id,followup_date,remark,action_taken,status,cllt_deduction,inv_no) VALUES('$bill_type','$bill_id','$deduction_id','$followup_date','$remark','$action_taken','$status','$cllt_deduct_id','$inv_no')");

// "INSERT INTO coll_deduction_followup(bill_id,deduct_id,followup_date,remark,action_taken,status,cllt_deduction) VALUES('$bill_id','$deduction_id','$followup_date','$remark','$action_taken','$status','$cllt_deduct_id')";exit;
 $history = '-2';
 
}
?>
<?php

if(isset($_POST['cd_submit'])){
  $cd_date = $_POST['cd_date'];
  $cd_amount = $_POST['cd_amount'];
  $bill_id1 = $_POST['bill_id1'];
  $bill_type1 = $_POST['bill_type1'];
  $deduction_id=$_POST['deduction_id'];
  $cllt_deduct_id = $_POST['cllt_deduct'];
  $org_id = $_POST['orgn'];
  $inv_no = $_POST['inv_no1'];

  $sql="SELECT x.amount,x.org_id,z.*,y.subtypenm,x.collt_deduction,x.id as dedid FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.collt_deduction AND z.collection_approve='5' AND x.collt_deduction='$cllt_deduct_id'  AND x.org_id='$org_id' AND z.type='$bill_type1' AND x.id='$deduction_id' AND z.EI_invoice_no='$inv_no'";
  $query=mysqli_query($con,$sql);

  $row = mysqli_fetch_object($query);

  $get_pendamount = mysqli_query($con,"SELECT SUM(amount) as collet_amount from coll_collection_deduction  where bill_id='$bill_id1' and type='$bill_type1' and cllt_deduc='$cllt_deduct_id' and deduct_id='$deduction_id' and inv_no='$inv_no' and approve_status!='2'");
                    

  $get_coll_amount = mysqli_fetch_object($get_pendamount);

  if($get_coll_amount!=''){
  $colamount=$get_coll_amount->collet_amount;
  $pend_amount=$row->amount-$colamount;

  }else{
  $pend_amount=$row->amount;

  }

  if($pend_amount==$cd_amount){
  $status=1;

  $sq="SELECT * FROM coll_collection WHERE EI_invoice_no='$inv_no' group by unique_id";
  $q=mysqli_query($con,$sq);
  
  
    while($r=mysqli_fetch_object($q)){
      $unique_id=$r->unique_id;
      $sqlupdate = "UPDATE coll_cllt_deduction SET app_status='$status' WHERE unique_id='$unique_id' AND collt_deduction='$cllt_deduct_id'";
      $query1  = mysqli_query($con,$sqlupdate);
    }
     
  }else{
    $status=0;
  }
  // $cllt_name = $_POST['cllt_name'];
  // $frmdate = $_POST['frm_dt'];
  // $todate = $_POST['to_dt'];

  $sql_cd_insert = mysqli_query($con,"INSERT INTO coll_collection_deduction(type,cd_date,deduct_id,amount,bill_id,cllt_deduc,inv_no) VALUES('$bill_type1','$cd_date','$deduction_id','$cd_amount','$bill_id1','$cllt_deduct_id','$inv_no')");

  
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Deduction Followup:" ;} ?> : Suryam Group</title>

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
        <!-- <script src="../js/bootstrap.min.js"></script> -->
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>

  $(function () {

      $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
      //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

    });
</script>
<?php 
  $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
  $efq=mysqli_query($con,$eq); 
?>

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
                  <form action="collectable_deduction_followup.php" method="get">
                    <div class="col-lg-12">
                        <h4 class="page-header">DEDUCTION FOLLOWUP</h4>
                        <?php
                        $sql_orgn = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org_id'");
                        $fetch_orgn = mysqli_fetch_object($sql_orgn);
                        ?>
                        <span style="float:right;">
                           <a href="deduction.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                        </span>
                          <h5 class="page-header" style="font-weight: bold;text-align:center;"><?php echo $fetch_orgn->organisation;?></h5>

                      <div class="col-lg-3">
                      <div class="form-group">
                      <label for="amount">FROM DATE</label>
                      <div class='input-group datetimepicker1' id='datepicker1'> 
                      <input type="text" name="frm_dt" id="frm_dt" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="<?php if(isset($_GET['frm_dt'])){echo $_GET['frm_dt'];}?>">  
                      <span class="input-group-addon">                          
                      <span class="glyphicon glyphicon-calendar"></span>                        
                      </span>               
                      </div>

                      </div>
                      </div>
                      <div class="col-lg-3" >
                      <div class="form-group">
                      <label for="amount">TO DATE</label>
                      <div class='input-group datetimepicker1' id='datepicker2'> 
                      <input type="text" name="to_dt" id="to_dt" placeholder="To Date" class="form-control" autocomplete="off" value="<?php if(isset($_GET['to_dt'])){echo $_GET['to_dt'];}?>">
                      <span class="input-group-addon">                          
                      <span class="glyphicon glyphicon-calendar"></span>                        
                      </span>               
                      </div>

                      </div>

                      </div>
                      <input type="hidden" name="cllt_id" id="cllt_id" value="<?php  if(isset($_GET['cllt_id'])){echo $_GET['cllt_id'];}?>">

                      <input type="hidden" name="cllt_deduct" id="cllt_deduct" value="<?php  if(isset($_GET['cllt_deduct'])){echo $_GET['cllt_deduct'];}?>"> 

                      <input type="hidden" name="cllt_name" id="cllt_name" value="<?php  if(isset($_GET['cllt_name'])){echo $_GET['cllt_name'];}?>">
                      <input type="hidden" name="orgn" id="orgn" value="<?php  if(isset($_GET['orgn'])){echo $_GET['orgn'];}?>">
                      <div class="col-lg-2" style="padding-top: 10px;">    
                      <input name="submitd" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs"/>      
                      </div> 
                
                    </div>
                    <!-- /.col-lg-12 -->
                  </form>

                </div>
       
        
      <!-- /.row -->
                <div class="row">   
                <!-- Body Starts Here -->  
              
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample">
        <fieldset>
                    <legend><h5><?php echo $cllt_name;?>:</h5></legend>  
                    <input type="hidden" name="cllt_d"  id="cllt_d" value="<?php echo $cllt_deduct_id ;?>">
        
        <div class="col-lg-12">
          
   
                            
                            <div class="col-lg-12">
                                <section class="home-content-top">
  <div>
    
    <!--our-quality-shadow-->
    <div class="clearfix"></div>
    
    <div class="tabbable-panel margin-tops4 ">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop  tabsetting">
          <li class="active"> <a href="#tab_default_1" data-toggle="tab">PENDING</a> </li>
          <li> <a href="#tab_default_2" data-toggle="tab">COMPLETE</a> </li>
         
        </ul>
        <div class="tab-content margin-tops">
          <div class="tab-pane active fade in" id="tab_default_1">
            <div class="col-md-12">
              <table class="table table-striped">
                <thead>
                  <tr>
                  <th>SL NO.</th>
                  <th>BILL DATE</th>
                  <th>BILL NO.</th>
                  <th>BILL TYPE</th>
                  <th>BILL VALUE</th>
                  <th>DEPT</th>
                  <th>ACCPTD</th>
                  <th>DED VAL</th>
                  <th>COLLECT DED</th>
                  <!-- <th>PENDING</th> -->
                  <th>FOLLOW UP</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  $whr = "";
                   if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                              $whr .= "AND z.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                          }
                  $sql_r="SELECT x.amount,x.org_id,z.*,y.subtypenm,x.collt_deduction,x.id as dedid FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.collt_deduction AND z.collection_approve='7' AND x.collt_deduction='$cllt_deduct_id'  AND x.org_id='$org_id' $whr group by z.EI_invoice_no";
                  $sql1 = mysqli_query($con,$sql_r);
                  while($fetch1 = mysqli_fetch_object($sql1)){ 
                  if($fetch1->type==1){
                    $billprint="SELECT pd.dated,p.* FROM prj_billprint_ei p,prj_billprint_ei_dtl pd WHERE p.EI_inv_no=pd.EI_inv_no AND p.EI_inv_no='".$fetch1->EI_invoice_no."' AND p.approve_status='7' limit 0,1";
                  }else{
                    $billprint="SELECT * FROM coll_cmc_billprint_ei  WHERE EI_inv_no='".$fetch1->EI_invoice_no."' AND approve_status='7' limit 0,1";
                  }

                  $sql_deduction="SELECT SUM(x.amount) AS tot_amt,SUM(z.deduction) AS tot_deduction,SUM(z.cash_rcv) AS tot_cash_rcv FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.collt_deduction AND z.collection_approve='7' AND x.collt_deduction='$cllt_deduct_id'  AND x.org_id='$org_id' AND z.EI_invoice_no='$fetch1->EI_invoice_no' $whr";
                  $sql_deduct=mysqli_query($con,$sql_deduction);
                  $fetch2 = mysqli_fetch_object($sql_deduct);

                  $sql=mysqli_query($con,$billprint);
                  while($fetch = mysqli_fetch_object($sql)){ 
                  $client_name = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE id='".$fetch->client_id."' ORDER BY id DESC");
                  $res_clntname = mysqli_fetch_object($client_name);

                  $client = $res_clntname->companynm;
                  ?>
                  <tr>
                    <td><?php echo $i++;?></td>
                    <td><?php echo $fetch->dated;?></td>
                    <?php if($fetch->type==1){?>
                    <td><a href="EI_view.php?view_id=<?php echo $fetch->id;?>&tabtype='all_request'"><?php echo $fetch->EI_inv_no;?></a></td>
                    <?php }else{?>
                    <td><a href="cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&unique_id=<?php echo $fetch->unique_id;?>&tabtype=pending_bill&billtype=EI"><?php echo $fetch->EI_inv_no;?></a></td>
                    <?php }?>
                    <td><?php if($fetch->type==1){echo "Regular";}else{echo "Maintenace";}?></td>
                    <td>
                    <?php echo $fetch1->invoice_amount;?>
                    </td>
                    <td><?php echo $client;?></td>

                    <td><?php  echo $fetch2->tot_cash_rcv;?></td>
                    <td><?php echo $fetch2->tot_deduction;?></td>
                    <td><?php echo $fetch2->tot_amt; $f_amt=$fetch2->tot_amt;?></td>
                    <?php 
                    $get_pendamount = mysqli_query($con,"SELECT SUM(amount) as collet_amount from coll_collection_deduction  where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and type='$fetch->type' and deduct_id='$fetch1->dedid' and inv_no='$fetch1->EI_invoice_no' and approve_status!='2'");
                    //echo "SELECT SUM(amount) as collet_amount from coll_collection_deduction  where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch1->dedid' and approve_status!='2'";

                    $get_coll_amount = mysqli_fetch_object($get_pendamount);

                    if($get_coll_amount!=''){
                    $colamount=$get_coll_amount->collet_amount;
                    $pend_amount=$f_amt-$colamount;

                    }else{
                    $pend_amount=$f_amt;

                    }
                    $fetch1->dedid;
                    ?>
                    <!-- <td> <?php  echo $pend_amount;?></td> -->
                    <input type="hidden" name="pending_amount" id="pending_amount<?php echo $i?>" value="<?=$pend_amount?>">
                    <td><button id="follow_up<?php echo $i;?>" class="btn btn-success btn-xs" type="button"><strong>Follow Up</strong></button>
                    <?php 
                    $sql_comp = mysqli_query($con,"SELECT * FROM coll_deduction_followup WHERE bill_id='$fetch->id' AND  bill_type='$fetch->type' AND cllt_deduction='$cllt_deduct_id' AND inv_no='$fetch1->EI_invoice_no' AND deduct_id='$fetch1->dedid' ORDER BY id DESC LIMIT 1");
                    //echo "SELECT * FROM coll_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id' ORDER BY id DESC LIMIT 1";
                    $fetch_com = mysqli_fetch_object($sql_comp);
                    if(isset($fetch_com->status)){
                    $fcm = $fetch_com->status;
                    }else{
                    $fcm = "";
                    }
                    $sql_dmt = mysqli_query($con,"SELECT SUM(amount) AS dsum FROM coll_collection_deduction WHERE bill_id='$fetch->id' AND type='$fetch->type' AND cllt_deduc='$cllt_deduct_id' and inv_no='$fetch1->EI_invoice_no' AND deduct_id='$fetch1->dedid' and approve_status!='2'");
                    // echo "SELECT SUM(amount) AS dsum FROM coll_collection_deduction WHERE bill_id='$fetch->id' AND cllt_deduc='$cllt_deduct_id' And deduct_id='$fetch->dedid' and approve_status!='2'";
                    $fetch_dmt = mysqli_fetch_object($sql_dmt);
                    if(isset($fetch_dmt->dsum)){
                    $de_sum = $fetch_dmt->dsum;
                    }else{
                    $de_sum ="";
                    }                                

                    if($fcm =='2'){?>
                    <button id="coll<?php echo $i;?>" class="btn btn-primary btn-xs" type="button" data-toggle="modal" data-target="#m<?php echo $i;?>"><strong>Collection</strong></button>
                    <?php } ?>
                    <div class="modal fade" id="m<?php echo $i;?>" role="dialog">
                    <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content">
                    <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Deduction Of Collection Amount <?php echo $f_amt;?> of Bill (<?php echo $fetch->EI_inv_no;?>)</h4>
                    </div>
                    <div class="modal-body">
                    <div class="row">
                    <div class="col-lg-12">
                    <div class="row">
                    <?php if($fcm == '2' AND $de_sum!= $f_amt){?>
                    <form method="POST">
                    <div class="col-lg-4">
                    <input type="hidden" name="cllt_deduct" value="<?php  if(isset($_GET['cllt_deduct'])){echo $_GET['cllt_deduct'];}?>">
                    <input type="hidden" name="orgn" value="<?php  if(isset($_GET['orgn'])){echo $_GET['orgn'];}?>">
                    <input type="hidden" name="inv_no1" value="<?php echo $fetch1->EI_invoice_no;?>">
                    <input type="hidden" name="bill_id1" value="<?php echo $fetch->id;?>">
                    <input type="hidden" name="bill_type1" value="<?php echo $fetch->type;?>">
                    <input type="hidden" name="deduction_id" value="<?php echo $fetch1->dedid;?>">
                    <div class="form-group">
                    <label for="amount">DATE</label>
                    <div class='input-group datetimepicker1' id='datepicker2' > 
                    <input type="text" name="cd_date" id="cd_date" placeholder="Date" class="form-control" autocomplete="off" required>  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>

                    </div>
                    </div>
                    <div class="col-lg-4">
                    <div class="form-group">
                    <label for="cd_amount">AMOUNT</label>
                    <input type="text" name="cd_amount" autocomplete="off" class="form-control" id="cd_amount<?php echo $i;?>" placeholder="Amount" value="" required>
                    </div>
                    </div>
                    
                    <div class="col-lg-2">
                    <div class="form-group">
                    <label for=""></label>
                    <input type="submit" name="cd_submit" id='doc' class="btn btn-success">
                    </div>
                    </div>
                    </form>
                    <?php }?>
                    <table class="table table-striped">
                    <thead>
                    <tr>
                    <th>SlNo.</th>
                    <th>Date</th>
                    <th>AMOUNT</th>
                    <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $j=1;
                    $get_details=mysqli_query($con,"SELECT *  FROM coll_collection_deduction where bill_id='$fetch->id' and type='$fetch->type' and cllt_deduc='$cllt_deduct_id' and inv_no='$fetch1->EI_invoice_no' and deduct_id='$fetch1->dedid'");
                    while($fetch_dedutamount = mysqli_fetch_object($get_details)){   
                    ?>
                    <tr>
                    <td><?=$j?></td>
                    <td><?=$fetch_dedutamount->cd_date;?></td>
                    <td><?=$fetch_dedutamount->amount;?></td>
                    <td>
                    <?php 
                    if($fetch_dedutamount->approve_status==0){
                    echo "Panding";
                    }
                    else if($fetch_dedutamount->approve_status==2){
                    echo "<p style='color:red;'>Cancel</p>";
                    }else{
                    echo "Approve";
                    }
                    ?>

                    </td>
                    </tr>

                    <?php 
                    $j++;

                    } 

                    ?>
                    </tbody>
                    </table>
                    </div>
                    </div>
                    </div>
                    </div>
                    <?php if($fcm == 'complete' AND $de_sum != $f_amt){?>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                    <?php }?>
                    </div>

                    </div>
                    </div>
                    </td>
                  </tr>
 <script>
  $(document).ready(function(){

    $("#cd_amount<?php echo $i;?>").on('keyup',function(){

     var a =$("#cd_amount<?php echo $i;?>").val();

     var b =$("#pending_amount<?php echo $i;?>").val();

    // alert(a);

    if(Number(a)>Number(b)){
    alert("Amount to be collected should not be greater than the pending value");
    $("#cd_amount<?php echo $i;?>").val('');


    }

   
    });


  });

</script>

 <script>
        function isNumberKey(evt)
            {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
         }
        </script>

<script>


// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

    $("#showdetail<?php echo $i; ?>").hide();

    $("#follow_up<?php echo $i; ?>").click(function(){

    $("#showdetail<?php echo $i; ?>").slideDown();

      });

    $("#close<?php echo $i; ?>").click(function(){

    $("#showdetail<?php echo $i; ?>").fadeOut();

    
});
    });

</script>

                    <tr>
                      <td colspan="12">
                      <table class="table table-striped" id="showdetail<?php echo $i;?>"style="border: 3px double darkred;">
                      <tr>
                      <td colspan="10">
                      <span><!-- <button onClick='javascript:location.href="#"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE LETTER</button>
                      <button onClick='javascript:location.href="#"' class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW AND EDIT</button>
                      -->
                      <button id="close<?php echo $i; ?>" class="btn btn-danger btn-xs" style="float:right;" type="button"><strong>Close</strong></button>

                      </span>
                      </td> 
                      </tr>
                      <tr>
                      <td colspan="12">

                      <?php 
                      $sql_complete = mysqli_query($con,"SELECT * FROM coll_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id' AND deduct_id='$fetch1->dedid' AND inv_no='$fetch1->EI_invoice_no' AND bill_type='$fetch->type' ORDER BY id DESC LIMIT 1");
                      //echo "SELECT * FROM coll_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id'  AND  deduct_id='$fetch1->dedid' ORDER BY id DESC LIMIT 1";
                      $fetch_complete = mysqli_fetch_object($sql_complete);
                      if(isset($fetch_complete->status)){
                        $fc = $fetch_complete->status;
                      }else{
                           $fc = '';
                      }
                      if($fc != '2'){
                      ?>
                      <form method="POST" name="bill_followup">
                        <div class="col-lg-12">
                          <div class="col-lg-3">
                          <div class="form-group">
                          <input type="hidden" name="inv_no" value="<?php echo $fetch1->EI_invoice_no;?>">  
                          <input type="hidden" name="bill_app_id" value="<?php echo $fetch->id;?>"> 
                          <input type="hidden" name="bill_type" value="<?php echo $fetch->type;?>">  
                          <input type="hidden" name="deduction_id" value="<?php echo $fetch1->dedid;?>"> 
                          <label for="remark">REMARKS</label>
                          <textarea name="remark" id="remark" class="form-control" required="required"></textarea>

                          </div>
                          </div>
                          <div class="col-lg-3">
                          <div class="form-group">
                          <label for="actiontaken">ACTION TAKEN</label>
                          <textarea name="action_taken" id="action_taken" class="form-control"></textarea>


                          </div>
                          </div>
                          <div class="col-lg-3">
                            <div class="form-group">
                              <label for="sts"></label>
                              <select name="status" id="status" class="form-control">
                                <option value="">Choose Status</option>
                                  <option value="2">Complete</option>
                                  <option value="1">Pending</option>
                              </select>
                            </div>
                          </div>
                          
                          <input type="submit" name="sbmtenqry" id="sbmtenqry<?php echo $i;?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                      </form>
                    <?php } ?>
                    </td>
                    </tr>
                    <tr>
                      <td colspan="12">
                        <table id="ss<?php echo $i;?>"class="table table-striped" style="border: 3px double cadetblue;">
                          <tr>
                            <th>SL. No</th>
                            <th>DATE</th>
                          <th>REAMRK</th>
                          <th>ACTION TAKEN</th>
                          </tr>
                          <tr>
                            <?php
                            $sql_fetch_followup = mysqli_query($con,"SELECT * FROM coll_deduction_followup WHERE bill_id='$fetch->id' AND  bill_type='$fetch->type' AND cllt_deduction='$cllt_deduct_id' AND inv_no='$fetch1->EI_invoice_no' AND deduct_id='$fetch1->dedid' ORDER BY id DESC");
                            $e = 1;
                            while($fetch_followup = mysqli_fetch_object($sql_fetch_followup)){?>
                              <td><?php echo $e;?></td>
                              <td><?php echo $fetch_followup->followup_date;?></td>
                              <td><?php echo $fetch_followup->remark;?></td>
                              <td><?php echo $fetch_followup->action_taken;?></td>   
                          </tr>
                          <?php $e++;}?>
                        </tr>
                        </table>
                      </td>
                    </tr>
                </table>
                        </td>
                      </tr>
                <?php }}

                  ?>
                </tbody>
       
              </table>

           
               </div>
          </div>
          <div class="tab-pane fade" id="tab_default_2">
            <div class="col-md-12">

               <table class="table table-striped">
                  <thead>
                  <tr>
                  <th>SL NO.</th>
                  <th>BILL DATE</th>
                  <th>BILL NO.</th>
                  <th>BILL TYPE</th>
                  <th>BILL VALUE</th>
                  <th>DEPT</th>
                  <th>ACCPTD</th>
                  <th>DED VAL</th>
                  <th>COLLECT DED</th>
                  <!-- <th>PENDING</th> -->
                  <th>FOLLOW UP</th>
                  </tr>
                </thead>
              <tbody>
               <?php

                  $r = 1;
                 
                  $whr = "";
                   if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                              $whr .= "AND z.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                          }
                  $sql_r="SELECT x.amount,x.org_id,z.*,y.subtypenm,x.collt_deduction,x.id as dedid FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.collt_deduction AND z.collection_approve='7' AND x.collt_deduction='$cllt_deduct_id'  AND x.org_id='$org_id' $whr group by z.EI_invoice_no";
                  $sql1 = mysqli_query($con,$sql_r);
                  while($fetch1 = mysqli_fetch_object($sql1)){ 
                  if($fetch1->type==1){
                    $billprint="SELECT pd.dated,p.* FROM prj_billprint_ei p,prj_billprint_ei_dtl pd WHERE p.EI_inv_no=pd.EI_inv_no AND p.EI_inv_no='".$fetch1->EI_invoice_no."' AND p.approve_status='7' limit 0,1";
                  }else{
                    $billprint="SELECT * FROM coll_cmc_billprint_ei  WHERE EI_inv_no='".$fetch1->EI_invoice_no."' AND approve_status='7' limit 0,1";
                  }
                  $sql_deduction="SELECT SUM(x.amount) AS tot_amt,SUM(z.deduction) AS tot_deduction,SUM(z.cash_rcv) AS tot_cash_rcv FROM coll_cllt_deduction x,fin_grouping_subtype y,coll_collection z WHERE x.unique_id=z.unique_id AND y.id=x.collt_deduction AND z.collection_approve='7' AND x.collt_deduction='$cllt_deduct_id'  AND x.org_id='$org_id' AND z.EI_invoice_no='$fetch1->EI_invoice_no' $whr";
                  $sql_deduct=mysqli_query($con,$sql_deduction);
                  $fetch2 = mysqli_fetch_object($sql_deduct);
                  
                  $sql=mysqli_query($con,$billprint);
                  while($fetch = mysqli_fetch_object($sql)){ 
                  $client_name = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE id='".$fetch->client_id."' ORDER BY id DESC");
                  $res_clntname = mysqli_fetch_object($client_name);

                  $client = $res_clntname->companynm;
                  ?>
                  <tr>
                    <td><?php echo $r++;?></td>
                    <td><?php echo $fetch->dated;?></td>
                    <?php if($fetch->type==1){?>
                    <td><a href="EI_view.php?view_id=<?php echo $fetch->id;?>&tabtype='all_request'"><?php echo $fetch->EI_inv_no;?></a></td>
                    <?php }else{?>
                    <td><a href="cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&unique_id=<?php echo $fetch->unique_id;?>&tabtype=pending_bill&billtype=EI"><?php echo $fetch->EI_inv_no;?></a></td>
                    <?php }?>
                    <td><?php if($fetch->type==1){echo "Regular";}else{echo "Maintenace";}?></td>
                    <td>
                    <?php echo $fetch1->invoice_amount;?>
                    </td>
                    <td><?php echo $client;?></td>

                    <td><?php  echo $fetch2->tot_cash_rcv;?></td>
                    <td><?php echo $fetch2->tot_deduction;?></td>
                    <td><?php echo $fetch2->tot_amt; $f_amt=$fetch2->tot_amt;?></td>
                    <?php 
                    $get_pendamount = mysqli_query($con,"SELECT SUM(amount) as collet_amount from coll_collection_deduction  where bill_id='$fetch->id' and type='$fetch->type' and cllt_deduc='$cllt_deduct_id' and inv_no='$fetch1->EI_invoice_no' and deduct_id='$fetch1->dedid' and approve_status!='2'");
                    //echo "SELECT SUM(amount) as collet_amount from coll_collection_deduction  where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch1->dedid' and approve_status!='2'";

                    $get_coll_amount = mysqli_fetch_object($get_pendamount);

                    if($get_coll_amount!=''){
                    $colamount=$get_coll_amount->collet_amount;
                    $pend_amount=$f_amt-$colamount;

                    }else{
                    $pend_amount=$f_amt;

                    }
                    ?>
                    <!-- <td> <?php  echo $pend_amount;?></td> -->
                    <input type="hidden" name="pending_amount" id="pending_amount<?php echo $i?>" value="<?=$pend_amount?>">
                    <td><button id="follow_up_details<?php echo $r;?>" class="btn btn-success btn-xs" type="button"><strong>Follow Up</strong></button>

                      <button id="coll<?php echo $r;?>" class="btn btn-primary btn-xs" type="button" data-toggle="modal" data-target="#s<?php echo $r;?>"><strong>Collection Details</strong></button>



<div class="modal fade" id="s<?php echo $r;?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Deduction Of Collection Amount <?php echo $f_amt;?> of Bill (<?php echo $fetch->EI_inv_no;?>)</h4>
        </div>
        <div class="modal-body">
         
             <table class="table table-striped">
            <thead>
              <tr>
              <th>SlNo.</th>
              <th>Date</th>
              <th>AMOUNT</th>
              <th>Status</th>
             </tr>
            </thead>
            <tbody>
              <?php 
              $j=1;
              $get_details=mysqli_query($con,"SELECT *  FROM coll_collection_deduction where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and inv_no='$fetch1->EI_invoice_no' and type='$fetch->type' and deduct_id='$fetch1->dedid'");
              while($fetch_dedutamount = mysqli_fetch_object($get_details)){   
              ?>
            <tr>
              <td><?=$j?></td>
              <td><?=$fetch_dedutamount->cd_date;?></td>
              <td><?=$fetch_dedutamount->amount;?></td>
              <td>
                  <?php 
                 if($fetch_dedutamount->approve_status==0){

                  echo "Panding";
                  }
                  else if($fetch_dedutamount->approve_status==1){
                 echo "Approve";
                 
                  }else{
                   echo "<p style='color:red;'>Cancel</p>";
                  }
                  ?>

                </td>
            </tr>

              <?php 
              $j++;
               } 
             ?>
            </tbody>
          </table>
         </div>
        </div>
            
      </div>
      
    </div>




 <!--details !---></td>
</tr>
               
<script>

    $(document).ready(function(){

    $("#showdetails<?php echo $r; ?>").hide();

    $("#follow_up_details<?php echo $r; ?>").click(function(){

    $("#showdetails<?php echo $r; ?>").slideDown();

      });

    $("#closes<?php echo $r; ?>").click(function(){

    $("#showdetails<?php echo $r; ?>").fadeOut();

    
});
    });

</script>

                      <tr>
                        <td colspan="12">
                         <table class="table table-striped" id="showdetails<?php echo $r;?>"style="border:3px double darkred;">
                            <tr>
                  <td colspan="10">
                     <span><!-- <button onClick='javascript:location.href="#"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE LETTER</button>
                      <button onClick='javascript:location.href="#"' class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW AND EDIT</button>
 -->
                       <button id="closes<?php echo $r; ?>" class="btn btn-danger btn-xs" style="float:right;" type="button"><strong>Close</strong></button>

                </span>
                  </td> 
                  </tr>
                  
                    <tr>
                      <td colspan="12">
                        <table id="ss<?php echo $i;?>"class="table table-striped" style="border: 3px double cadetblue;">
                          <tr>
                            <th>SL.No</th>
                            <th>DATE</th>
                          <th>REAMRK</th>
                          <th>ACTION TAKEN</th>
                          </tr>
                          <tr>
                            <?php
                            $sql_fetch_followup = mysqli_query($con,"SELECT * FROM coll_deduction_followup WHERE bill_id='$fetch->id' AND  bill_type='$fetch->type' AND cllt_deduction='$cllt_deduct_id'  AND deduct_id='$fetch1->dedid' ORDER BY id DESC");
                            $e = 1;
                            while($fetch_followup = mysqli_fetch_object($sql_fetch_followup)){?>
                              <td><?php echo $e;?></td>
                              <td><?php echo $fetch_followup->followup_date;?></td>
                              <td><?php echo $fetch_followup->remark;?></td>
                              <td><?php echo $fetch_followup->action_taken;?></td>   
                          </tr>
                          <?php $e++;}?>
                        </tr>
                        </table>
                      </td>
                        </tr>
                        
                    
    <!--details !--->

           
                      </td>
                    </tr>
                </table>
                        </td>
                      </tr>

              
                <?php
                

                 } }
                 ?>
              </tbody>
              </table>
            
             </div>
          </div>         
</section>
</div>

        </div>
<!-- Used For Auto Typing Search -->        

<!-- //Used For Auto Typing Search -->      
        


  
        </fieldset>
          </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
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
<script>
  <?php
  if(isset($_REQUEST['sbmtenqry'])){
  ?>
  $(document).ready(function(){
  var clt_dedct=$("#cllt_deduct").val();
  var clt_nm=$("#cllt_name").val();
  var frm_date=$("#frm_dt").val();
  var to_date=$("#to_dt").val();
  var org=$("#orgn").val();
 // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);

        //setTimeout(2000); 
swal("DEDUCTION!", "Followup Successfully Done!", "success").then(function() {
    window.location.href = 'collectable_deduction_followup.php?cllt_deduct='+clt_dedct+'&cllt_name='+clt_nm+"&frm_dt="+frm_date+'&to_dt='+to_date+'&orgn='+org;

});
});
<?php } ?>
</script>
<script>
  <?php
  if(isset($_REQUEST['cd_submit'])){
  ?>
  $(document).ready(function(){
  var clt_dedct=$("#cllt_deduct").val();
  var clt_nm=$("#cllt_name").val();
  var frm_date=$("#frm_dt").val();
  var to_date=$("#to_dt").val();
  var org=$("#orgn").val();
 // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
 
        //setTimeout(2000); 
swal("COLLECTION!", "Of Deduction Successfully Done!", "success").then(function() {
    window.location.href = 'collectable_deduction_followup.php?cllt_deduct='+clt_dedct+'&cllt_name='+clt_nm+"&frm_dt="+frm_date+'&to_dt='+to_date+'&orgn='+org;
});


});
<?php } ?>
</script>
