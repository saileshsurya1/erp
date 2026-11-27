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
if(isset($_REQUEST['sbmtenqry'])){
  $remark = $_REQUEST['remark'];
  $action_taken = $_REQUEST['action_taken'];
  $status = $_REQUEST['status'];
  $followup_date = date('Y-m-d');
  $bill_id = $_REQUEST['bill_app_id'];
   $deduction_id=$_POST['deduction_id'];  

  $sql_insert = mysqli_query($con,"INSERT INTO coll_gst_deduction_followup(bill_id,deduct_id,followup_date,remark,action_taken,status,cllt_deduction) VALUES('$bill_id','$deduction_id','$followup_date','$remark','$action_taken','$status','$cllt_deduct_id')");
  $history = '-2';
}
?>
<?php

if(isset($_REQUEST['cd_submit'])){
  $cd_date = $_REQUEST['cd_date'];
  $cd_amount = $_REQUEST['cd_amount'];
  $bill_id1 = $_REQUEST['bill_id1'];
 $deduction_id=$_POST['deduction_id']; 
  $sql_cd_insert = mysqli_query($con,"INSERT INTO coll_gst_collection_deduction(cd_date,deduct_id,amount,bill_id,cllt_deduc) VALUES('$cd_date','$deduction_id','$cd_amount','$bill_id1','$cllt_deduct_id')");
  
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo " GST Deduction Followup:" ;} ?> : Suryam Group</title>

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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous"/>    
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

                    <div class="col-lg-12">

                        <h4 class="page-header"> GST DEDUCTION FOLLOWUP</h4>
                        <?php
                        $sql_orgn = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='$org_id'");
                        $fetch_orgn = mysqli_fetch_object($sql_orgn);
                        ?>
                        <span style="float:right;">
         <button onClick="window.location='gst_deduction.php?org=<?php echo $org_id;?>&frmdate=<?php echo $frmdate;?>&todate=<?php echo $todate;?>'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
      </span>
                          <h5 class="page-header" style="font-weight: bold;text-align:center;"><?php echo $fetch_orgn->organisation;?></h5>

                         <div class="col-lg-3">
                    <div class="form-group">
                        <label for="amount">FROM DATE</label>
                        <div class='input-group datetimepicker1' id='datepicker1'> 
                    <input type="text" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="">  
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
                    <input type="text" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off" value="">  
                    <span class="input-group-addon">                          
                    <span class="glyphicon glyphicon-calendar"></span>                        
                    </span>               
                    </div>
                     
                    </div>
                    
                  </div>
              <div class="col-lg-2" style="padding-top: 10px;">    
                    <input name="submitd" id="submitdt" type="submit" value="Search" class="btn btn-success btn-xs" style="border-radius: 0;"/>      
                    </div> 
                
                    </div>
                    <!-- /.col-lg-12 -->

                </div>
       
                 <script>
        $(document).ready(function(){
           // $('#organisation').change(function(){
           //      var org1 = $(this).val();
           // });
            $('#submitdt').click(function(){
                var frmdate1 = $('#frmdate').val();
                 var todate1 = $('#todate').val();
                var cllt_id = $('#cllt_d').val();
                var org = '<?php echo $org_id;?>';
                  //alert(org);
                if(frmdate1 != '' || todate1 != ''){
                    $.ajax({
                        url:'check_gst_deduction_followup.php',
                        data:{frmdate:frmdate1,todate:todate1,cllt_deduct:cllt_id,orgn:org},
                        type:'POST',
                        success:function(bata){
                            var sdk = $.trim(bata);
                            //alert(sd);
                            $('#tab_default_1').html(sdk);
                            $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
                        }

                    });
                }
            });

            
        });
    </script>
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
                  <th>BILL VALUE</th>
                  <th>DEPT</th>
                 
                  <th>ACCPTD</th>
                  <th>DED VAL</th>
                  <th>PANDING</th>
                  <th>FOLLOW UP</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  $whr = "";
                   if(isset($frmdate) && $frmdate!== "" && isset($todate) && $todate!== ""){
                              $whr .= "AND y.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                          }
                  $sql = mysqli_query($con,"SELECT x.*,z.amount,z.id as dedid,y.unique_id FROM prj_billprint x,coll_collection y,coll_cllt_deduction z WHERE z.collt_deduction='$cllt_deduct_id' AND z.unique_id=y.unique_id   AND  x.orgn='$org_id' AND y.bill_id=x.id AND z.app_status!= '1' $whr");
                  //echo "SELECT x.*,z.amount,y.unique_id FROM prj_billprint x,coll_collection y,coll_cllt_deduction z WHERE z.collt_deduction='$cllt_deduct_id' AND z.unique_id=y.unique_id AND y.bill_id=x.id $whr";
                  while($fetch = mysqli_fetch_object($sql)){ ?>
                    <tr>
                    <td><?php echo $i;?></td>
                    <td><?php echo $fetch->dated;?></td>
                    <td><a href="coll_view.php?bill_id=<?php echo $fetch->id;?>&unique=<?php echo $fetch->unique_id;?>&frmdt=<?php echo  $frmdate;?>&todt=<?php echo  $todate;?>&orgn=<?php echo $org_id;?>"><?php echo $fetch->id;?></a></td>
                    <td>
                      <?php
                          // $sql = mysqli_query($con,"SELECT x.*,y.pname,z.spname FROM prj_billprint x,prj_project y,prj_subproject z WHERE x.id = '$bill_id' AND x.project_id=y.id AND x.sp_id=z.id");
                          // $fetch = mysqli_fetch_object($sql);

                                            
              if($fetch->bill_type != '3'){

              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
            }else{
              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
            }
              $fetch_total = mysqli_fetch_object($sql_total);
              $total_amt = $fetch_total->sum_amt;
              $total_gst_vlu = $fetch_total->sum_gst_amt;
              $total_basic_vlu = $total_amt - $total_gst_vlu;
              echo $total_amt;
                          ?>
                    </td>
                    <td><?php echo $fetch->client_name;?></td>
                  
                    <td><?php  echo $total_amt;?></td>
                    <td><?php echo $fetch->amount;$f_amt=$fetch->amount;?></td>

                     <?php 
                     $get_pendamount = mysqli_query($con,"SELECT SUM(amount) as collet_amount from coll_gst_collection_deduction  where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch->dedid' and approve_status!='2'");
                   // echo "SELECT SUM(amount) as collet_amount from coll_collection_deduction  where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch->dedid' and approve_status!='2'";exit;

                     $get_coll_amount = mysqli_fetch_object($get_pendamount);

                       if($get_coll_amount!=''){
                        $colamount=$get_coll_amount->collet_amount;
                         $pend_amount=$fetch->amount-$colamount;

                       }else{
                        $pend_amount=$fetch->amount;

                       }
                       ?>
                     <td> <?php  echo $pend_amount;?></td>
                      <input type="hidden" name="pending_amount" id="pending_amount<?php echo $i?>" value="<?=$pend_amount?>">
                    <td><button id="follow_up<?php echo $i;?>" class="btn btn-success btn-xs" type="button"><strong>Follow Up</strong></button>
                      <?php 
                      $sql_comp = mysqli_query($con,"SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id'  AND   deduct_id='$fetch->dedid' ORDER BY id DESC LIMIT 1");
                      //echo "SELECT * FROM coll_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id' ORDER BY id DESC LIMIT 1";
                      $fetch_com = mysqli_fetch_object($sql_comp);
                      if(isset($fetch_com->status)){
                         $fcm = $fetch_com->status;
                      }else{
                           $fcm = "";
                      }
                       $sql_dmt = mysqli_query($con,"SELECT SUM(amount) AS dsum FROM coll_gst_collection_deduction WHERE bill_id='$fetch->id' AND cllt_deduc='$cllt_deduct_id' And deduct_id='$fetch->dedid' and approve_status!='2'");
                      // echo "SELECT SUM(amount) AS dsum FROM coll_collection_deduction WHERE bill_id='$fetch->id' AND cllt_deduc='$cllt_deduct_id' And deduct_id='$fetch->dedid' and approve_status!='2'";
                        $fetch_dmt = mysqli_fetch_object($sql_dmt);
                         if(isset($fetch_dmt->dsum)){
                        $de_sum = $fetch_dmt->dsum;
                      }else{
                           $de_sum ="";
                      }                                
                     
                      if($fcm =='complete'){?>
                      <button id="coll<?php echo $i;?>" class="btn btn-primary btn-xs" type="button" data-toggle="modal" data-target="#m<?php echo $i;?>"><strong>Collection</strong></button>
                         <?php } ?>
                      <div class="modal fade" id="m<?php echo $i;?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Deduction Of Collection</h4>
        </div>
        <div class="modal-body">
         <?php if($fcm == 'complete' AND $de_sum!= $f_amt){?>
         <div class="col-lg-12">
          <form method="POST">
          <div class="col-lg-4">
            <input type="hidden" name="bill_id1" value="<?php echo $fetch->id;?>">
             <input type="hidden" name="deduction_id" value="<?php echo $fetch->dedid;?>">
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
            <input type="text" name="cd_amount" autocomplete="off" class="form-control" id="cd_amount<?php echo $i;?>" placeholder="Amount" onkeypress="return isNumberKey(event)" value="" required>
          </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group">
              <label for=""></label>
              <input type="submit" name="cd_submit" class="btn btn-success">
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
              $get_details=mysqli_query($con,"SELECT *  FROM coll_gst_collection_deduction where bill_id='$fetch->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch->dedid'");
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
                     <!--<span><button onClick='javascript:location.href="#"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE LETTER</button>
                      <button onClick='javascript:location.href="#"' class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW AND EDIT</button>-->

                       <button id="close<?php echo $i; ?>" class="btn btn-danger btn-xs" style="float:right;" type="button"><strong>Close</strong></button>
                </span>
                  </td> 
                  </tr>
                  <tr>
                    <td colspan="12">
                      <?php 
                      $sql_complete = mysqli_query($con,"SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id'  AND  deduct_id='$fetch->dedid' ORDER BY id DESC LIMIT 1");
                      //echo "SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id' ORDER BY id DESC LIMIT 1";
                      $fetch_complete = mysqli_fetch_object($sql_complete);
                      if(isset($fetch_complete->status)){
                        $fc = $fetch_complete->status;
                      }else{
                           $fc = '';
                      }
                      if($fc != 'complete'){
                      ?>
                      <form method="POST" name="bill_followup">
                        <div class="col-lg-12">
                          <div class="col-lg-3">
                            <div class="form-group"> 
                            <input type="hidden" name="bill_app_id" value="<?php echo $fetch->id;?>"> 
                             <input type="hidden" name="deduction_id" value="<?php echo $fetch->dedid;?>">  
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
                    <option value="complete">Complete</option>
                    <option value="pending">Pending</option>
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
                            $sql_fetch_followup = mysqli_query($con,"SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch->id' AND cllt_deduction='$cllt_deduct_id' ORDER BY id DESC");
                            $e = 1;
                            while($fetch_followup = mysqli_fetch_object($sql_fetch_followup)){?>
                              <td><?php echo $e;?></td>
                              <td><?php echo $fetch_followup->followup_date;?></td>
                        <td><?php echo $fetch_followup->remark;?></td>
                        <td><?php echo $fetch_followup->action_taken;?></td>   
                          </tr>
                          <?php $e++; }?>
                        </tr>
                        </table>
                      </td>
                    </tr>
                </table>
                        </td>
                      </tr>
                <?php $i++;}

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
                  <th>BILL VALUE</th>
                  <th>DEPT</th>
                  <th>ACCPTD</th>
                  <th>DED VAL</th>
                  </tr>
                </thead>
              <tbody>
               <?php

                  $r = 1;
                 
                  $sql_cmp = mysqli_query($con,"SELECT x.*,z.amount,z.id as dedid,y.unique_id FROM prj_billprint x,coll_collection y,coll_cllt_deduction z WHERE z.collt_deduction='$cllt_deduct_id' AND z.unique_id=y.unique_id AND y.bill_id=x.id AND z.app_status = '1'  $whr");
                  //echo "SELECT x.*,z.amount,y.unique_id FROM prj_billprint x,coll_collection y,coll_cllt_deduction z WHERE z.collt_deduction='$cllt_deduct_id' AND z.unique_id=y.unique_id AND y.bill_id=x.id $whr";
                  while($fetch_cmp = mysqli_fetch_object($sql_cmp)){ ?>
                    <tr>
                    <td><?php echo $r;?></td>
                    <td><?php echo $fetch_cmp->dated;?></td>
                    <td><a href="coll_view.php?bill_id=<?php echo $fetch_cmp->id;?>&unique=<?php echo $fetch_cmp->unique_id;?>&frmdt=<?php echo  $frmdate;?>&todt=<?php echo  $todate;?>&orgn=<?php echo $org_id;?>"><?php echo $fetch_cmp->id;?></a></td>
                    <td>
                <?php
                          // $sql = mysqli_query($con,"SELECT x.*,y.pname,z.spname FROM prj_billprint x,prj_project y,prj_subproject z WHERE x.id = '$bill_id' AND x.project_id=y.id AND x.sp_id=z.id");
                          // $fetch_cmp = mysqli_fetch_cmp_object($sql);                               
              if($fetch_cmp->bill_type != '3'){

                $sql_total1 = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch_cmp->id'");
                  }else{
                $sql_total1 = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch_cmp->id'");
                   }
                $fetch_total1 = mysqli_fetch_object($sql_total1);
                $total_amt1 = $fetch_total1->sum_amt;
                $total_gst_vlu1 = $fetch_total1->sum_gst_amt;
                $total_basic_vlu1 = $total_amt1 - $total_gst_vlu1;
                echo $total_amt1;
              ?>
                    </td>
                    <td><?php echo $fetch_cmp->client_name;?></td>
           
                    <td><?php  echo $total_amt1;?></td>
                    <td><?php echo $fetch_cmp->amount;?></td>
                    <td>  <button id="follow_up_details<?php echo $r;?>" class="btn btn-success btn-xs" type="button"><strong>Follow Up</strong></button> 

                      <button id="coll<?php echo $r;?>" class="btn btn-primary btn-xs" type="button" data-toggle="modal" data-target="#s<?php echo $r;?>"><strong>Collection Details</strong></button>



<div class="modal fade" id="s<?php echo $r;?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Deduction Of Collection</h4>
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
              $get_details=mysqli_query($con,"SELECT *  FROM coll_gst_collection_deduction where bill_id='$fetch_cmp->id' and cllt_deduc='$cllt_deduct_id' and deduct_id='$fetch_cmp->dedid'");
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
                            $sql_fetch_followup = mysqli_query($con,"SELECT * FROM coll_gst_deduction_followup WHERE bill_id='$fetch_cmp->id' AND cllt_deduction='$cllt_deduct_id'  AND   deduct_id='$fetch_cmp->dedid' ORDER BY id DESC");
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
                $r++;

                 } 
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
 // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
        //setTimeout(2000); 
swal("DEDUCTION!", "Followup Successfully Done!", "success");
//alert('hello');
 

});
<?php } ?>
</script>
<script>
  <?php
  if(isset($_REQUEST['cd_submit'])){
  ?>
  $(document).ready(function(){
 // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
        //setTimeout(2000); 
swal("COLLECTION!", "Of Deduction Successfully Done!", "success");
//alert('hello');
 

});
<?php } ?>
</script>
