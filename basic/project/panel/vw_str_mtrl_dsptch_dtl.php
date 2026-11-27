<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php');

 ?>
 <?php require_once('../../workflownotif.php'); ?>


<?php
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['approve'])){

     $getid = $_GET['id'];
   
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    mysqli_query($con,"UPDATE prj_str_ttl SET first_stage_aprrove='1' WHERE id='$getid'");

    $squeryl = mysqli_query($con,"INSERT INTO `prj_str_ttl_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");

    //WF Notification added

    $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_str_ttl` x  WHERE x.`id` = $getid  AND x.`status` = '1' ");
    $fetch = mysqli_fetch_object($sql_fetch);
    $frm_str=$fetch->frm_store;
    $to_str=$fetch->to_store;
    $req_no=$fetch->req_no;
    $req_dt=$fetch->req_dt;

    $from_godown = getDtls($con,'inventory_name','prj_inventory','id',$frm_str);
    $to_godown = getDtls($con,'inventory_name','prj_inventory','id',$to_str);

    $notmsg = "Store to store Dispatched From Godown: ". $from_godown. " to Godown: ".$to_godown."  Req No:". $req_no. " and Request date:".$req_dt." Request by:".$_SESSION['ERP_SESS_FULLNAME']." is pending for approval";
    sendWfnotification($con,$notmsg,$getid,"Store to store Request",$req_no,'','16',"project/panel/str_dsptch_dtl_pending.php",$prsnid);
    //End Notification

echo '<script>location.href="str_dsptch_dtl.php"</script>';
  

  } 

 if(isset($_POST['sec_approve'])){

     $getid = $_GET['id'];

    
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

    mysqli_query($con,"UPDATE prj_str_ttl SET second_stage_aprrove='1' WHERE id='$getid'");
   
    $squeryl = mysqli_query($con,"INSERT INTO `prj_str_ttl_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");

     $gid = $_GET['id'];
      $sql_fetchs = mysqli_query($con,"SELECT x.*, y.`mtrl_name`,y.`dsptch_qty`,z.`orgn_id` FROM `prj_str_ttl` x, `prj_str_ttl_mat` y,prj_str_dsptch z WHERE x.`id` = $gid AND x.`unique_id` = y.`unique_id` and z.`id`=x.`row_id`  ");
       while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
         $mtrl_name = $fetchs->mtrl_name;
         $orgn_id = $fetchs->orgn_id;
         $reqd_qty = $fetchs->dsptch_qty;
         $frm_str = $fetchs->frm_store;
         $to_str = $fetchs->to_store;
         $created_on = date('Y-m-d H:i:s');
         $date=date('Y-m-d');

    //Store stock update in from store
        $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$frm_str' AND `material_id`='$mtrl_name'  and `org_id`='$orgn_id' and status='1' ";
        $result_chk2=mysqli_query($con , $query_chk2);
        if(mysqli_num_rows($result_chk2) > 0) 
        {
            $row_chk2=mysqli_fetch_object($result_chk2);
            $updatedstk=$row_chk2->stock_qty-$reqd_qty;

            $query2="UPDATE `prj_godown_stock` SET `stock_qty`='$updatedstk',`modified_on`='$created_on' WHERE `godown_id`='$frm_str' AND `material_id`='$mtrl_name'  and `org_id`='$orgn_id' and status='1'";
            $result2=mysqli_query($con , $query2);

        }
        else{
            $query2="INSERT INTO `prj_godown_stock` SET `godown_id`='$frm_str' , `material_id`='$mtrl_name'  , `org_id`='$orgn_id' , status='1',`stock_qty`='$reqd_qty',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);
        }

        //Store stock date wise entry in from store
        $query_chk2="SELECT * FROM `prj_godown_stock_dtwise` WHERE `godown_id`='$frm_str' AND `material_id`='$mtrl_name'  and `org_id`='$orgn_id' and status='1' order by id desc LIMIT 1 ";
          $result_chk2=mysqli_query($con , $query_chk2);
          if(mysqli_num_rows($result_chk2) > 0) 
          {
            $row_chk2=mysqli_fetch_object($result_chk2);
            $opening_stock=$row_chk2->closing_stock;
            $closing_stock=$row_chk2->closing_stock-$reqd_qty;

            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$frm_str' , `material_id`='$mtrl_name'  , `org_id`='$orgn_id'  ,`date`='$date',`status`='1',`stock_qty`='$reqd_qty',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='2',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);

          }
          else{
            $opening_stock=0;
            $closing_stock=$reqd_qty;
            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$frm_str' , `material_id`='$mtrl_name'  , `org_id`='$orgn_id'  ,`date`='$date',`status`='1',`stock_qty`='$reqd_qty',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='2',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);
          }

        //Store stock update in To store
        $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$to_str' AND `material_id`='$mtrl_name'  and `org_id`='$orgn_id' and status='1' ";
        $result_chk2=mysqli_query($con , $query_chk2);
        if(mysqli_num_rows($result_chk2) > 0) 
        {
            $row_chk2=mysqli_fetch_object($result_chk2);
            $updatedstk=$row_chk2->stock_qty+$reqd_qty;

            $query2="UPDATE `prj_godown_stock` SET `stock_qty`='$updatedstk',`modified_on`='$created_on' WHERE `godown_id`='$to_str' AND `material_id`='$mtrl_name'  and `org_id`='$orgn_id' and status='1'";
            $result2=mysqli_query($con , $query2);

        }
        else{
            $query2="INSERT INTO `prj_godown_stock` SET `godown_id`='$to_str' , `material_id`='$mtrl_name'  , `org_id`='$orgn_id' , status='1',`stock_qty`='$reqd_qty',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);
        }
        //Store stock date wise entry in to store
        $query_chk2="SELECT * FROM `prj_godown_stock_dtwise` WHERE `godown_id`='$to_str' AND `material_id`='$mtrl_name'  and `org_id`='$orgn_id' and status='1' order by id desc LIMIT 1 ";
          $result_chk2=mysqli_query($con , $query_chk2);
          if(mysqli_num_rows($result_chk2) > 0) 
          {
            $row_chk2=mysqli_fetch_object($result_chk2);
            $opening_stock=$row_chk2->closing_stock;
            $closing_stock=$row_chk2->closing_stock+$reqd_qty;

            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$to_str' , `material_id`='$mtrl_name'  , `org_id`='$orgn_id'  ,`date`='$date',`status`='1',`stock_qty`='$reqd_qty',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);

          }
          else{
            $opening_stock=0;
            $closing_stock=$reqd_qty;
            $query2="INSERT INTO `prj_godown_stock_dtwise` SET `godown_id`='$to_str' , `material_id`='$mtrl_name'  , `org_id`='$orgn_id'  ,`date`='$date',`status`='1',`stock_qty`='$reqd_qty',`opening_stock`='$opening_stock',`closing_stock`='$closing_stock',`type`='1',`created_on`='$created_on' ";
            $result2=mysqli_query($con , $query2);
          }
    }

    //WF Notification added

    $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_str_ttl` x  WHERE x.`id` = $getid  AND x.`status` = '1' ");
    $fetch = mysqli_fetch_object($sql_fetch);
    $frm_str=$fetch->frm_store;
    $to_str=$fetch->to_store;
    $req_no=$fetch->req_no;
    $req_dt=$fetch->req_dt;
    $req_by_id=$fetch->req_by;

    $from_godown = getDtls($con,'inventory_name','prj_inventory','id',$frm_str);
    $to_godown = getDtls($con,'inventory_name','prj_inventory','id',$to_str);

    $notmsg = "Store to store Dispatched From Godown: ". $from_godown. " to Godown: ".$to_godown."  Req No:". $req_no. " and Request date:".$req_dt." Request by:".$_SESSION['ERP_SESS_FULLNAME']." is Successfully Approved.";
    sendWfnotification($con,$notmsg,$getid,"Store to store Request",$req_no,'',$req_by_id,"project/panel/str_dsptch_dtl_pending.php",$prsnid);
    //End Notification


   echo '<script>location.href="str_dsptch_dtl.php"</script>';
  
 }


if(isset($_POST['reject']))
{
  $getid = $_GET['id'];

 $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);

  if($_SESSION['ERP_SESS_ID'] == '696' || $_SESSION['ERP_SESS_ID'] == '52') {   


  mysqli_query($con,"UPDATE prj_str_ttl SET first_stage_aprrove='3' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '16') {

    mysqli_query($con,"UPDATE prj_str_ttl SET second_stage_aprrove='3' WHERE id='$getid'");
    } 

  $squeryl = mysqli_query($con,"INSERT INTO `prj_str_ttl_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");

  //WF Notification added

    $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_str_ttl` x  WHERE x.`id` = $getid  AND x.`status` = '1' ");
    $fetch = mysqli_fetch_object($sql_fetch);
    $frm_str=$fetch->frm_store;
    $to_str=$fetch->to_store;
    $req_no=$fetch->req_no;
    $req_dt=$fetch->req_dt;
    $req_by_id=$fetch->req_by;

    $from_godown = getDtls($con,'inventory_name','prj_inventory','id',$frm_str);
    $to_godown = getDtls($con,'inventory_name','prj_inventory','id',$to_str);

    $notmsg = "Store to store Dispatched From Godown: ". $from_godown. " to Godown: ".$to_godown."  Req No:". $req_no. " and Request date:".$req_dt." Request by:".$_SESSION['ERP_SESS_FULLNAME']." is Rejected.";
    sendWfnotification($con,$notmsg,$getid,"Store to store Request",$req_no,'',$req_by_id,"project/panel/str_dsptch_dtl_pending.php",$prsnid);
    //End Notification

   echo '<script>location.href="vw_str_dsptch.php"</script>';
}


if(isset($_POST['recheck']))
{

  $getid = $_GET['id'];

  //echo $reject_id;
  $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);


    if($_SESSION['ERP_SESS_ID'] == '696' || $_SESSION['ERP_SESS_ID'] == '52') {   

  mysqli_query($con,"UPDATE prj_str_ttl SET first_stage_aprrove='2' WHERE id='$getid'");

     }elseif ($_SESSION['ERP_SESS_ID'] == '16') {

    mysqli_query($con,"UPDATE prj_str_ttl SET second_stage_aprrove='2' WHERE id='$getid'");
    }

$squeryl = mysqli_query($con,"INSERT INTO `prj_str_ttl_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");

//WF Notification added

    $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_str_ttl` x  WHERE x.`id` = $getid  AND x.`status` = '1' ");
    $fetch = mysqli_fetch_object($sql_fetch);
    $frm_str=$fetch->frm_store;
    $to_str=$fetch->to_store;
    $req_no=$fetch->req_no;
    $req_dt=$fetch->req_dt;
    $req_by_id=$fetch->req_by;

    $from_godown = getDtls($con,'inventory_name','prj_inventory','id',$frm_str);
    $to_godown = getDtls($con,'inventory_name','prj_inventory','id',$to_str);

    $notmsg = "Store to store Dispatched From Godown: ". $from_godown. " to Godown: ".$to_godown."  Req No:". $req_no. " and Request date:".$req_dt." Request by:".$_SESSION['ERP_SESS_FULLNAME']." is Recheck.";
    sendWfnotification($con,$notmsg,$getid,"Store to store Request",$req_no,'',$req_by_id,"project/panel/str_dsptch_dtl_pending.php",$prsnid);
    //End Notification
   echo '<script>location.href="str_dsptch_dtl.php"</script>';
} 
 ?>
<?php

    if (isset($_POST['apvsbmt'])) { // This one for Approval 

        $req_no = $_POST['req_no'];
        $to_str = $_POST['to_str'];
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $random = date('Ymdhis');

        $ins_qry = mysqli_query($con,"INSERT INTO `prj_str_slct` (`unique_id`, `req_no`, `to_store`, `created_on`, `created_by`) VALUES ('$random', '$req_no', '$to_str', '$created_on', '$created_by')");

        if($ins_qry){
            $choose_matrl = count($_POST['choose_mat']);

            for($i=0; $i < $choose_matrl ; $i++) { 

                $mat_id = $_POST['mat_id'][$i];
                $uom = $_POST['uom'][$i];
                $reqd_qty = $_POST['reqd_qty'][$i];

                $new_query = "INSERT INTO `prj_str_slct_mtrl` (`unique_id`, `mat_id`, `uom`, `reqd_qty`) VALUES ('$random','$mat_id','$uom','$reqd_qty')";
                $new_sql = mysqli_query($con, $new_query);
            }
        }

        if($ins_qry){
            $msg = 'Dispatched Successfully';
        } 
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Store to Store Dispatch Details: Suryam Group</title>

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

        <!-- SELECTIZE CDNs -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- SELECTIZE CDNs -->
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
  #disp th{
    text-align: center;
  }
</style>

<script>
    $(document).ready(function () {
        $('#to_str').selectize({
            sortField: 'text'
        });
        $('#choose_all_mat').click(function() {
            //alert("HELLO");
            $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
        });
    });
</script>

<script>
    $(document).keypress(function(event){
        if (event.which == '13') {
            event.preventDefault();
        }
    });
</script>

<script>
    $('#choose_mat<?php echo $i; ?>').click(function(){
      var isuq = $("#blnc_qty<?php echo $i; ?>").val();
      if (($("#choose_mat<?php echo $i; ?>").is(":checked")) && isuq != 0 ) {
        $('#issued_qty<?php echo $i; ?>').removeAttr('readonly');
      } 

      else{
        $('#issued_qty<?php echo $i; ?>').attr('readonly', 'readonly');
      }
    });

    $('#choose_all_mat').click(function(){
      var isuq = $("#blnc_qty<?php echo $i; ?>").val();
        if (($("#choose_all_mat").is(":checked")) && isuq != 0 ) {
          $('.issu_qty').removeAttr('readonly');
        } 

        else{
          $('.issu_qty').attr('readonly', 'readonly');
        }
      
    });
</script>
<!-- <script>
    $(document).ready(function () { 
        $("#apvsbmt").click(function(){
            //alert("HELLO");
            var ide = '<?php echo $fetchs->id ;?>';
            var dataId = $('#reqd_qty'+ide).attr("data-id");
            var rq_val = $('#reqd_qty'+ide).val();
            var lft = $('#lft'+dataId).val();
            if(rq_val > lft){
                alert("Entered Qty cannot be greater than "+lft+" Nos");
            }
        });
    });
</script> -->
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
                        <h5 class="page-header" style="color: brown;">STORE TO STORE DISPATCH DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
             
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   
            <?php 
                if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
            ?>
                <fieldset>
                    <legend><h5><b>Store to Store dispatch Details:-</b></h5></legend>
                    <?php
                        $gtid = $_GET['id'];
                        $ftqr = mysqli_query($con,"SELECT a.*,y.`fullname`, z.`inventory_name`,x.`orgn_id` FROM `prj_str_dsptch` x, `mstr_emp` y, `prj_inventory` z,prj_str_ttl a WHERE a.`id` = $gtid AND x.`req_by_id` = y.`id` AND x.`frm_str` = z.`id` and a.`row_id`=x.`id` ");
                        $nwqr = mysqli_fetch_object($ftqr); 
                    ?>
                    <div class="col-lg-12">
                        <div class="col-lg-1">
                            <label>Req No: </label>
                            <?php echo $nwqr->req_no; ?>
                        </div>
                        <div class="col-lg-2">
                            <label>Req Date: </label>
                            <?php echo $nwqr->req_dt; ?>
                        </div>
                        <div class="col-lg-3">
                            <label>Req By: </label>
                            <?php echo $nwqr->fullname; ?>
                        </div>
                        <div class="col-lg-3">

                            <label>Organisation : </label>
                           <?php
                                $sel1 = "SELECT * from prj_organisation WHERE status = '1' and id='$nwqr->orgn_id' ";
                                $res1 = mysqli_query($con,$sel1); 
                                $getunitor1 = mysqli_fetch_object($res1);
                                echo $getunitor1->organisation;
                            ?>
                        </div>

                        <div class="col-lg-3">
                            <label>From Store: </label>
                            <?php echo $nwqr->inventory_name; ?>
                        </div>
                    </div>
                </fieldset>

                <form name="form" method="post" class="forms-sample">
                    <fieldset>
                        <input type="hidden" name="req_no" id="req_no" class="form-control" value="<?php echo $nwqr->req_no; ?>">
                        <table class="table table-bordered table-hover" style="margin-top: 25px;">
                          <thead>
                            <tr id="disp">
                                <th><!-- <input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;"> -->Sl. No</th>
                                <th>Material Name</th>
                                <th>UOM</th>
                                <th>Required Qty</th>
                                <th>Dispatch Qty</th>
                                <th>Pending Qty</th>
                            </tr>
                          </thead>

                          <?php 
                            $sql_fetchs = mysqli_query($con,"SELECT y.*, z.`material_name`,z.`id` FROM `prj_str_ttl_mat` y, `prj_material` z WHERE y.`unique_id` = '$nwqr->unique_id' AND y.`mtrl_name` = z.`id` ");

                            $i = 1;
                            // $fetchs = mysqli_fetch_object($sql_fetchs);

                            while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                                
                                <tbody>
                                    <tr>
                                        <td>
                                            <!-- <input type="checkbox" class="form-check-input" id="choose_mat<?php //echo $i; ?>" name="choose_mat[]" value="<?php //echo $fetchs->id; ?>"> -->
                                            &nbsp;<?php echo $i; ?>
                                        </td>
                                        <td>
                                            <?php echo $fetchs->material_name; ?>
                                            <input type="hidden" name="mat_id[]" id="mat_id" value="<?php echo $fetchs->id; ?>">
                                        </td>
                                        <td>
                                            <?php echo $fetchs->uom; ?>
                                            <input type="hidden" name="uom[]" id="uom" value="<?php echo $fetchs->uom; ?>">
                                        </td>
                                        
                                        <td>
                                            <input type="text" name="reqd_qty[]" id="reqd_qty<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->reqd_qty; ?>" class="form-control" data-id="<?php echo $fetchs->id; ?>" readonly>
                                        </td>
                                        <td>
                                            <?php
                                                $gtid = $_GET['id'];
                                                $mtrq = mysqli_query($con,"SELECT y.`dsptch_qty` FROM `prj_str_ttl` x, `prj_str_ttl_mat` y WHERE  x.`unique_id` = y.`unique_id` AND y.`mtrl_name` = '$fetchs->id' and x.`id`='$gtid'");
                                                $ftmt = mysqli_fetch_object($mtrq);
                                                //echo $ftmt->reqd_qty;

                                                if(isset($fetchs->reqd_qty)){$rqd = $fetchs->reqd_qty;}else{$rqd = 0;}
                                                if(isset($ftmt->dsptch_qty)){$alrqd = $ftmt->dsptch_qty;}else{$alrqd = 0;}

                                                $lft_qty = $rqd - $alrqd;
                                            ?>
                                            <input type="hidden" name="lft" id="lft<?php echo $fetchs->id; ?>" value="<?php echo $lft_qty; ?>">
                                            <input type="text" name="alrd_assgn[]" id="alrd_assgn" class="form-control" readonly value="<?php if(isset($ftmt->dsptch_qty)){ echo $ftmt->dsptch_qty;}else{echo 0;} ?>">
                                        </td>
                                        <td><?php echo $lft_qty; ?></td>
                                    </tr>
                                </tbody>

                                <script type="text/javascript">
                                    var ide = '<?php echo $fetchs->id ;?>';
                                    $('#reqd_qty'+ide).keyup(function(){
                                        var dataId = $(this).attr("data-id");
                                        var rq_val = parseFloat($(this).val());
                                        var lft = parseFloat($('#lft'+dataId).val());
                                        if(rq_val > lft){
                                            alert("Entered Qty cannot be greater than "+lft+" Nos");
                                        }
                                    });  
                                </script>

                            <?php $i++; } ?>
                        </table>

                        <div class="col-lg-12">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="fto_str">To Store:</label>
                                    <span>
                                        <?php
                                            if(isset($_GET['id'])){
                                                $inc = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id = '$nwqr->to_store' ");
                                                $ftinc = mysqli_fetch_object($inc); 
                                                echo  $ftinc->inventory_name;
                                            }
                                        ?>
                                    </span>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <label for="fto_str">Remark:</label>
                             <?php echo $nwqr->ds_remark; ?>
                        </div>

                       
                    </fieldset>
                </form>


              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
                <?php 
    $get_appv = mysqli_query($con,"SELECT * FROM prj_str_ttl where id='$gtid'");
       $appvstatus = mysqli_fetch_object($get_appv);
        $app_first  = $appvstatus->first_stage_aprrove;
        $app_second  = $appvstatus->second_stage_aprrove;
        if($app_first==0)
        {
          $appfirstid=array('696','52');
          $appsecondid=array();
        }
        else{
          $appfirstid=array('696','52');
          $appsecondid=array('16');
        }

    if((in_array($prsnid,$appfirstid) && $app_first==0) || (in_array($prsnid,$appsecondid) && $app_second==0)){
     ?>
    <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-7">

          <ul class="nav nav-tabs tabtop">
          <li class="active"><a href="#tab_default1" style="font-weight: bold;" data-toggle="tab">APPROVE</a></li>
          <li> <a href="#tab_default2" style="font-weight: bold;" data-toggle="tab">RECHECK </a></li>
          <li> <a href="#tab_default3" style="font-weight: bold;" data-toggle="tab">REJECT </a></li>
        </ul>

          </div>
          </div>
          </div>
         
           <div class="tab-content margin-tops">
          <div class="tab-pane fade in active" id="tab_default1">
            <div class="col-lg-12">
            <form method="post"> 
              <div class="col-lg-6">
                <div class="form-group"><br>
                  <label for="pname">Message</label>
                
                 <textarea  class="form-control" name="reas" required> </textarea>
                      


                </div> 
               
               <?php 
               
               if($app_first  == '1'){ 
                          ?>
                       
           <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="sec_approve" type="submit">APPROVE</button>
                     <?php }else{ ?>
          <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
                     <?php 
                      }
                    ?> 
             

              </div>
           </form>
            </div>
        </div>

         <div class="tab-pane fade in" id="tab_default2">
          <div class="col-lg-12">
            <form method="post" action=""> 
              <div class="col-lg-6">
                
                <div class="form-group"><br>
                  <label for="pname">Message</label>
                 <textarea  class="form-control" name="reas"> </textarea>
                </div>
                <button class="btn btn-success btn-xs" style="font-weight: bold;" name="recheck" type="submit">RECHECK</button>
              </div>
            </form>
            </div>
         </div>


         <div class="tab-pane fade in" id="tab_default3">
          <div class="col-lg-12">
             <form method="post" action="">
              <div class="col-lg-6">
               
                <div class="form-group"><br>
                  <label for="pname">Message</label>
                
                 <textarea  class="form-control" name="reas"> </textarea>

                </div>
                <button type="submit" class="btn btn-success btn-xs" style="font-weight: bold;"  name="reject" type="submit">REJECT</button>
              </div>
            </form>
            </div>
         </div>
       </div> 
   <?php } ?>
        
      <table class="table table-bordered table-hover table-responsive">
              <tbody><tr id="disp1">
                <th>Sl. No</th>
                <th>Status</th>
                <th>By</th>
                <th>Date</th>
                <th>Messgae</th>  
              </tr>
          <?php 
            $resultapp = mysqli_query($con,"SELECT * from prj_str_ttl_aprrove where prjm_id='$gtid'");
            $a=1;
            while($ftchappv = mysqli_fetch_object($resultapp)){

          ?>
                          
              <tr>
                <td><?=$a;?></td>
                <td> 
                  <?php 
                  if($ftchappv->status == '0'){
                       echo "<b style='color:orange;'>Raised</b>";
                       }
                  if($ftchappv->status == '2'){
                         echo "<b style='color:green;'>Approved</b>";
                         }
                        if($ftchappv->status == '3'){
                        echo "<b style='color:orange;'>Recheck</b>";
                        }
                       if($ftchappv->status == '1'){
                       echo "<b style='color:blue;'>Passed</b>";
                       }
                    if($ftchappv->status == '4'){
                           echo "<b style='color:red;'>Rejected</b>";
                      }
                  ?>    
                </td>
                <td><?=getEmpName($con,$ftchappv->approve_by)?></td>
                <td><?=$ftchappv->approve_date;?></td>
                <td><?=$ftchappv->dtlmsg;?></td>
        </tr>
<?php 
$a++;
}
?>
</tbody>


  </table>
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
