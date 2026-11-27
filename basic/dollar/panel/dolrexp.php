<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['rqstsbmt'])) // Add query      
{
  $createdby =$_SESSION['ERP_SESS_ID'];   /// pick up this createdby
  $current_date = date("Y-m-d H:i:s");    /// pick up this   createdon
                                          /// expense== credit
  $dolrhd=mysqli_real_escape_string($con , $_POST['dolrhd']);   /// pick up this dollar head
  $reqdate=mysqli_real_escape_string($con , $_POST['reqdate']);   /// pick up this entrydate
  $hdcode =mysqli_real_escape_string($con , $_POST['hdcode']);
  $ordrno =mysqli_real_escape_string($con , $_POST['ordrno']);  ////pickup this   oredrno.
  $dolrty =mysqli_real_escape_string($con , $_POST['dolrty']);
  $crdrblnc =mysqli_real_escape_string($con , $_POST['crdrblnc']);
  $current_date = date("Y-m-d H:i:s");
  
  $prrecd=mysqli_query($con,"SELECT refno FROM `dolr_expense_entry` where status='1' ORDER BY `id` DESC limit 1");  //    used_For_Generating_Refence_Number
  $cntrd=mysqli_num_rows($prrecd);
  if($cntrd>0)
  {
    $rqnodata=mysqli_fetch_object($prrecd);
    $pr_reqno = $rqnodata->refno;
    $get=explode("E",$pr_reqno);
    $incr=$get[1]+1;
    $str='DE';
    $str.=$incr;
    $refno=$str;
  }
  else{
   $refno='DE1';
  }
  $datamove=mysqli_query($con,"INSERT INTO dolr_expense_entry(refno,entrydt,dolrhead,headcode,orderno,dolrtyp,crdrbalnc,aprvl_status,aprvrnm,holdstatus,created_on,created_by,status) VALUES ('$refno','$reqdate','$dolrhd','$hdcode','$ordrno','$dolrty','$crdrblnc','0','43','0','$current_date','$createdby','1')");

  $last_id = mysqli_insert_id($con);                         /// pickup this   refid.
  $datamove=mysqli_query($con,"INSERT INTO dolr_expense_aprvl(dolr_exp_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$last_id','0','0','0','','$current_date')");

  if($dolrty=='order')
  {
    $odrval=mysqli_real_escape_string($con , $_POST['odrval']);   /// pickup this   amount
    $datamove=mysqli_query($con,"INSERT INTO dolr_expense_order(dolr_exp_id,ordervalue) VALUES ('$last_id','$odrval')");
    $datamove=mysqli_query($con,"UPDATE dolr_expense_entry SET dolrtyp_amount='$odrval' WHERE id='$last_id'");
    $datamove=mysqli_query($con,"INSERT INTO dolr_head_statement(entrydate,dollar_head,orderno,amnttype,amount,refid,aprov_status,created_by,created_on,status) VALUES ('$reqdate','$dolrhd','$ordrno','credit','$odrval','$last_id','0','$createdby','$current_date','1')");


    $datamove=mysqli_query($con,"INSERT INTO dolr_orderno_statement(entered_id,typ,amnt,orderno_id,entdate,aprv_status,created_by,created_on,status) VALUES ('$last_id','credit','$odrval','$ordrno','$reqdate','0','$createdby','$current_date','1')");


    $datamove=mysqli_query($con,"INSERT INTO dolr_ordr_stmt_postn_dtls(enterid , orderno ,  amount, entry_dt, aprv_status,created_on ,created_by,status,agnst_typ) VALUES ('$last_id','$ordrno','$odrval','$reqdate','0','$current_date','$createdby','1','order')");
  }else
  {
    $totlamnt =mysqli_real_escape_string($con , $_POST['totlamnt']);    

    $datamove=mysqli_query($con,"INSERT INTO dolr_expense_coltn(dolr_exp_id,totlamnt) VALUES ('$last_id','$totlamnt')");
    $coltnid = mysqli_insert_id($con);
    $datamove=mysqli_query($con,"UPDATE dolr_expense_entry SET dolrtyp_amount='$totlamnt' WHERE id='$last_id'");

    $datamove=mysqli_query($con,"INSERT INTO dolr_head_statement(entrydate,dollar_head,orderno,amnttype,amount,refid,aprov_status,created_by,created_on,status) VALUES ('$reqdate','$dolrhd','$ordrno','credit','$totlamnt','$last_id','0','$createdby','$current_date','1')");
    
    $datamove=mysqli_query($con,"INSERT INTO dolr_orderno_statement(entered_id,typ,amnt,orderno_id,entdate,aprv_status, created_by ,created_on,status) VALUES ('$last_id','credit','$totlamnt','$ordrno','$reqdate','0','$createdby','$current_date','1')");

    $positn = count($_POST['positn']);
    $totalsum=0;
    for($i = 0; $i < $positn; $i++)
    {
      $positn1=mysqli_real_escape_string($con , $_POST['positn'][$i]);
      $amount1=mysqli_real_escape_string($con , $_POST['amount'][$i]);
      $dte1=mysqli_real_escape_string($con , $_POST['dte'][$i]);
      $prsnnm1=mysqli_real_escape_string($con , $_POST['prsnnm'][$i]);
      $datamove=mysqli_query($con,"INSERT INTO dolr_expense_coltn_apnd(dolr_exp_id , dolr_exp_coltn_id, postn , amount,date,prsnnm) VALUES ('$last_id','$coltnid','$positn1','$amount1','$dte1','$prsnnm1')");
      // dolr_ordr_stmt_postn_dtls starts      ......................................
      $datamove=mysqli_query($con,"INSERT INTO dolr_ordr_stmt_postn_dtls(enterid , orderno , prsnnm, postn , amount, entry_dt, aprv_status,created_on ,created_by,status,agnst_typ) VALUES ('$last_id','$ordrno','$prsnnm1','$positn1','$amount1','$dte1','0','$current_date','$createdby','1','collection')");
      // echo "<br> INSERT INTO dolr_ordr_stmt_postn_dtls(enterid , prsnnm, postn , amount, entry_dt, aprv_status,created_on ,created_by,status) VALUES ('$last_id','$prsnnm1','$positn1','$amount1','$dte1','0','$current_date','$createdby','1')  <br>";
      // dolr_ordr_stmt_postn_dtls ends here   ......................................
    }
  
  }
    if($datamove)
    {
      header("Location: dolrexplist.php ");
    }else{
      $msg="Dollar Expense Entry failed...";
    }
}



if(isset($_POST['updatesbmt'])) // update query
{
  $id = $_GET['id']; 
  $createdby =$_SESSION['ERP_SESS_ID'];   /// pick up this createdby
  $current_date = date("Y-m-d H:i:s");
  $dolrhd =mysqli_real_escape_string($con , $_POST['dolrhd']);
  $dolrty =mysqli_real_escape_string($con , $_POST['dolrty']);
 
  $ckhag=mysqli_query($con,"SELECT dolrtyp,orderno,entrydt FROM dolr_expense_entry where id='$id'");
  $ftchfrdolrtyp = mysqli_fetch_object($ckhag);
  $orderno=$ftchfrdolrtyp->orderno;
  $predolrtyp=$ftchfrdolrtyp->dolrtyp;
  $entrydt=$ftchfrdolrtyp->entrydt;
  if($dolrty==$predolrtyp){
    $datamove=mysqli_query($con,"UPDATE dolr_expense_entry SET `dolrhead`='$dolrhd',`dolrtyp`='$dolrty' WHERE `id`='$id'");
    if($dolrty=='order')
    {
      $odrval=mysqli_real_escape_string($con , $_POST['odrval']);
      $datamove=mysqli_query($con,"UPDATE dolr_expense_order SET `ordervalue`='$odrval' WHERE `dolr_exp_id`='$id'");
      $datamove1=mysqli_query($con,"UPDATE dolr_expense_entry SET dolrtyp_amount='$odrval' WHERE id='$id'");
      $datamove2=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$odrval' , dollar_head='$dolrhd'  WHERE refid='$id' and amnttype='credit'");

      $datamove3=mysqli_query($con,"UPDATE dolr_orderno_statement SET amnt='$odrval' WHERE entered_id='$id' and typ='credit'");
      
      $datamove4=mysqli_query($con,"UPDATE dolr_ordr_stmt_postn_dtls SET amount='$odrval' WHERE enterid='$id' AND agnst_typ='order' ");

    }else
    {
      $totlamnt=mysqli_real_escape_string($con , $_POST['totlamnt']);
      $datamove=mysqli_query($con,"UPDATE dolr_expense_coltn SET `totlamnt`='$totlamnt' WHERE `dolr_exp_id`='$id'");  
      $datamove=mysqli_query($con,"UPDATE dolr_expense_entry SET dolrtyp_amount='$totlamnt' WHERE id='$id'");  
      $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$totlamnt' , dollar_head='$dolrhd'  WHERE refid='$id' and amnttype='credit'"); 

      $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET amnt='$totlamnt' WHERE entered_id='$id' and typ='credit'");

      $datamove=mysqli_query($con,"SELECT id FROM dolr_expense_coltn WHERE `dolr_exp_id`='$id'");
      $getdata=mysqli_fetch_object($datamove);
      $latestid=$getdata->id;
      $datamove=mysqli_query($con,"DELETE FROM dolr_expense_coltn_apnd WHERE `dolr_exp_id`='$id'");
      $datamove=mysqli_query($con,"DELETE FROM dolr_ordr_stmt_postn_dtls WHERE `enterid`='$id'");
      //$latestid=mysqli_insert_id($con);
        if($datamove)
        {
          $positn = count($_POST['positn']);
          $totalsum=0;
          for($i = 0; $i < $positn; $i++)
          {
            $positn1=mysqli_real_escape_string($con , $_POST['positn'][$i]);
            $amount1=mysqli_real_escape_string($con , $_POST['amount'][$i]);
            $dte1=mysqli_real_escape_string($con , $_POST['dte'][$i]);
            $prsnnm1=mysqli_real_escape_string($con , $_POST['prsnnm'][$i]);
            $apnddatamove=mysqli_query($con,"INSERT INTO `dolr_expense_coltn_apnd` (`dolr_exp_id`,`dolr_exp_coltn_id`,    `postn`,    `amount`,    `date`,`prsnnm`) VALUES ('$id','$latestid',          '$positn1',          '$amount1'          , '$dte1','$prsnnm1')");
            $datamove=mysqli_query($con,"INSERT INTO dolr_ordr_stmt_postn_dtls(enterid , orderno , prsnnm, postn , amount, entry_dt, aprv_status,created_on ,created_by,status,agnst_typ) VALUES ('$id','$orderno','$prsnnm1','$positn1','$amount1','$dte1','0','$current_date','$createdby','1','collection')");
          }
        }
    }
  }else{
    if($dolrty=='order')
    {  
            $odrval=mysqli_real_escape_string($con , $_POST['odrval']);            
            $deletedata=mysqli_query($con,"DELETE FROM  dolr_expense_coltn where `dolr_exp_id`='$id' ");
            $delapnd=mysqli_query($con,"DELETE FROM dolr_expense_coltn_apnd WHERE `dolr_exp_id`='$id'");            
            $datamove=mysqli_query($con,"DELETE FROM dolr_ordr_stmt_postn_dtls WHERE `enterid`='$id'");
            $datamove=mysqli_query($con,"INSERT INTO dolr_expense_order(dolr_exp_id,ordervalue) VALUES ('$id','$odrval')");
            $datamove=mysqli_query($con,"UPDATE  dolr_expense_entry SET dolrtyp_amount='$odrval' WHERE id='$id'");
            $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$odrval' , dollar_head='$dolrhd'  WHERE refid='$id' and amnttype='credit' ");

            $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET amnt='$odrval' WHERE entered_id='$id' and typ='credit'");

            $datamove=mysqli_query($con,"INSERT INTO dolr_ordr_stmt_postn_dtls(enterid , orderno ,  amount, entry_dt, aprv_status,created_on ,created_by,status,agnst_typ) VALUES ('$id','$orderno','$odrval','$entrydt','0','$current_date','$createdby','1','order')");
        }else{
                $totlamnt=mysqli_real_escape_string($con , $_POST['totlamnt']);
                $deletedata=mysqli_query($con,"DELETE FROM  dolr_expense_order where `dolr_exp_id`='$id' ");
                $last_id=$id;
                $datamove=mysqli_query($con,"INSERT INTO dolr_expense_coltn(dolr_exp_id,totlamnt) VALUES ('$id','$totlamnt')");
                $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$totlamnt' , dollar_head='$dolrhd'  WHERE refid='$id' and amnttype='credit'"); 

                $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET amnt='$totlamnt' WHERE entered_id='$id' and typ='credit'");
                
                $latestid=mysqli_insert_id($con);
                $datamove=mysqli_query($con,"UPDATE dolr_expense_entry SET dolrtyp_amount='$totlamnt' WHERE id='$id'");
                if($datamove)
                {
                  $positn = count($_POST['positn']);
                  $totalsum=0;
                  for($i = 0; $i < $positn; $i++)
                  {
                    $positn1=mysqli_real_escape_string($con , $_POST['positn'][$i]);
                    $amount1=mysqli_real_escape_string($con , $_POST['amount'][$i]);
                    $dte1=mysqli_real_escape_string($con , $_POST['dte'][$i]);
                    $prsnnm1=mysqli_real_escape_string($con , $_POST['prsnnm'][$i]);              
                    $apnddatamove=mysqli_query($con,"INSERT INTO `dolr_expense_coltn_apnd` (`dolr_exp_id`,`dolr_exp_coltn_id`,`postn`,`amount`,`date`,`prsnnm`) VALUES ('$last_id','$latestid', '$positn1','$amount1','$dte1','$prsnnm1')");
                    $datamove=mysqli_query($con,"INSERT INTO dolr_ordr_stmt_postn_dtls(enterid , orderno , prsnnm, postn , amount, entry_dt, aprv_status,created_on ,created_by,status,agnst_typ) VALUES ('$id','$orderno','$prsnnm1','$positn1','$amount1','$dte1','0','$current_date','$createdby','1','collection')");
                  }
                }
        }
        $datamove=mysqli_query($con,"UPDATE dolr_expense_entry SET `dolrhead`='$dolrhd',`dolrtyp`='$dolrty' WHERE `id`='$id'");
    }
    if(isset($apnddatamove) || isset($datamove))
    {
      header("Location: dolrexplist.php ");    
    }else{
      $msg="Dollar Expense failed to update...";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">     
        <title>Dollar Expense Entry: Suryam Group</title>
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
        <!-- WARNING: Respond.js doesn't work if you view the page via file:  // -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />

        <!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- // Used For Auto Typing Search-->
 <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href=
    "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
 
</script>


<script>
  $(function(){
    $('#datepicker1').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>

<script>
function getcname()
{
  var dolrty = $("#dolrty").val();
  var ordrno = $("#ordrno").val();
  if(dolrty != '' && dolrty=="order" && ordrno!='')
  {
    $('#orderdtls').load('dolrexpfrdolr.php?id='+ordrno).fadeIn('fast');    
  }
  else if(dolrty != '' && dolrty=="collection" && ordrno!='')
  { 
    $('#orderdtls').load('dolrexpfrcoltn.php?id='+ordrno).fadeIn('fast');
  }else
  {
    $('#orderdtls').load('dolrexpfrdolr.php?id='+ordrno).fadeOut('fast');
    $('#orderdtls').load('dolrexpfrcoltn.php?id='+ordrno).fadeOut('fast');
  }
}
</script>

<script type="text/javascript">
</script>
<script>
// Form Validation
$(document).ready(function(){ 

  $("#rqstsbmt").click(function(){  
  var dolrhd = $("#dolrhd").val();
  var hdcode = $("#hdcode").val();
  var ordrno = $("#ordrno").val();
  var dolrty = $("#dolrty").val();
  var odrval = $("#odrval").val();
  var odrval = parseInt(odrval);
  // Checking for Blank Fields.
  if( dolrhd ==''){
    $('#dolrhd').css("border","2px solid red");
    alert("Select Dollar Head");
    $('#dolrhd').focus();
    return false;
  }
  else if( ordrno ==''){
    $('#dolrhd').css("border","1px solid #D3D3D3");
    $('#ordrno').css("border","2px solid #ec1313");
    alert("Select Order Number");
    $('#ordrno').focus();
    return false;
  }
  else if( dolrty ==''){
    $('#dolrhd,#hdcode,#ordrno').css("border","1px solid #D3D3D3");
    $('#dolrty').css("border","2px solid #ec1313");
    alert("Select Dollar Type !!! ");
    $('#dolrty').focus();
    return false;
  }
  else if( odrval =='' ){
    $('#dolrhd,#hdcode,#ordrno').css("border","1px solid #D3D3D3");
    $('#dolrty').css("border","2px solid #ec1313");
    alert("Select Dollar Type !!! ");
    $('#dolrty').focus();
    return false;
  }
  else if( odrval==0 ){
    alert("order choosen");
    return false;
    $('#dolrhd,#hdcode,#ordrno').css("border","1px solid #D3D3D3");
    $('#odrval').css("border","2px solid #ec1313");
    alert("Enter Request Amount :");
    $('#rqst').focus();
    return false;
  }
  else {
    return true;
  }
  });
});
</script>

    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?> 
            </nav>
             <!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE ---------------------------------->
             <div id="page-wrapper">
              <div class="row">
                    <div class="col-lg-12">
                           <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Dollar Expense Update :"; } else { echo "Dollar Expense Entry :" ;} ?></h4>
                           <?php if(isset($_GET['id'])) { ?>
                             <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while updating Dollar Expense.</span><br>
                           <?php }else { ?>
                            <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while Dollar Expense Entry.</span><br>
                           <?php } ?>
                           
                           <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    </div>
                    <!-- /.col-lg-12 -->
              </div>
                <div class="row">                                                                          
                  <span style="float:right;">
                    <?php if(isset($msg)){ ?>
                      <a href="dolrexplist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                    <?php }else{ ?>
                     <a href="dolrexplist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                     <?php } ?>
                  </span> 
                </div>
                  <form name="form" method="POST" class="forms-sample">
                  <fieldset>
                    <legend><h5><b>Payment Request info:</b></h5></legend> 
<?php 

if(isset($_GET['id'])){
  $id=$_GET['id'];
  $chkagnt = mysqli_query($con,"SELECT dolrtyp FROM `dolr_expense_entry` WHERE status='1' AND id='$id'");
  $ftchfragnst = mysqli_fetch_object($chkagnt);
  if($ftchfragnst->dolrtyp=='collection')
  {
  $query = mysqli_query($con,"SELECT x.*,y.`name`,y.`secname`,z.`ordr_no`,a.`fullname`,b.`totlamnt` FROM `dolr_expense_entry` x,`dolr_head` y,`dolr_pymnt_entry` z,`mstr_emp` a,`dolr_expense_coltn` b WHERE x.`dolrhead` = y.`id` and x.`orderno` = z.`id` and x.`created_by`=a.`id` and x.`status`='1' AND x.`id`='$id' and x.`id`=b.`dolr_exp_id` order by id desc");
  $fetch = mysqli_fetch_object($query);
  }else{
  $query = mysqli_query($con,"SELECT x.*,y.`name`,y.`secname`,z.`ordr_no`,a.`fullname`,b.`ordervalue` FROM `dolr_expense_entry` x,`dolr_head` y,`dolr_pymnt_entry` z,`mstr_emp` a,`dolr_expense_order` b WHERE x.`dolrhead` = y.`id` and x.`orderno` = z.`id` and x.`created_by`=a.`id` and x.`status`='1' AND x.`id`='$id' and x.`id`=b.`dolr_exp_id` order by id desc");
  $fetch = mysqli_fetch_object($query);
  }
}    ?>

<input type="hidden" name="idpass" id="idpass" value="<?php if(isset($_GET['id'])) { echo $fetch->id; }else{ echo "demo"; } ?>" >
<input type="hidden" name="agnstpass" id="agnstpass" value="<?php if(isset($_GET['id'])) { echo $fetch->agnst; } ?>" >
<input type="hidden" name="odrno" id="odrno" value="<?php if(isset($_GET['id'])) { echo $fetch->orderno; } ?>" >
<?php
        $ze=0;
        $enteredid=$_SESSION['ERP_SESS_ID'];
        $enteredby=$_SESSION['ERP_SESS_FULLNAME'];
        $empunm=$_SESSION['ERP_SESS_USER'];
        $emputyp=$_SESSION['ERP_SESS_USERTYPE'];
        $dt = date('Y-m-d'); ?>
            <div class="col-lg-12">
                <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltr_ctg_nm">  Date : </label>
                       <input type="text" class="form-control" name="reqdate" id="reqdate" value="<?php if(isset($_GET['id'])) { echo $fetch->entrydt; }else{echo  date('Y-m-d'); } ?>" readonly>
                       <!-- <input type="hidden" class="form-control" name="acfrmnm" id="acfrmnm" value="<?php //  echo $empid ; ?>" > -->             
                    </div>
                </div>
                
                <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="ltr_ctg_nm"> Entered By : </label>
                       <input type="text" class="form-control" name="entdby" value="<?php if(isset($_GET['id'])) { if($fetch->fullname!=''){ echo "$fetch->fullname"; } else{ echo "NA";} }else{ echo $enteredby;}  ?>" id="entdby"  readonly>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltr_ctg_nm"> Dollar Head :</label>
                       <select class="form-control"  name="dolrhd" id="dolrhd">
                          <?php
                          if(isset($_GET['id'])){
                          echo '<option value="'.$fetch->dolrhead.'">'.$fetch->name." ".$fetch->secname.'</option>';
                          }
                          echo '<option value="">'."--Select Receiver--".'</option>';
                          $sqlqwerty=mysqli_query($con,"SELECT name,secname,id FROM `dolr_head` WHERE status='1'");
                          while($fetchrecvrprsn=mysqli_fetch_object($sqlqwerty)){
                          echo '<option value="'.$fetchrecvrprsn->id.'">'.$fetchrecvrprsn->name." ".$fetchrecvrprsn->secname.'</option>';
                          } ?>
                    </select>
                    </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Code :</label>
                      <input type="text" step="0.01" class="form-control" name="hdcode"  id="hdcode" value="<?php if(isset($_GET['id'])) { if($fetch->headcode!=''){ echo "$fetch->headcode";} else{ echo "NA";} }  ?>" readonly>
                  </div>
                </div>               
            </div> 
             <div class="col-lg-12">
                 <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="ltr_ctg_nm"> Order Number :</label>
                      <select class="form-control"  name="ordrno" id="ordrno" onchange="getcname()" >
                        <?php
                        if(isset($_GET['id'])){ 
                            $sqlcmd=mysqli_query($con,"SELECT ordr_no FROM `dolr_ordr_gnrt` WHERE id='$fetch->ordr_no'" );
                            $data=mysqli_fetch_object($sqlcmd);
                        echo '<option value="'.$fetch->orderno.'">'.$data->ordr_no.'</option>';
                        }else{
                        echo '<option value="">'."--Select Order Number--".'</option>';
                            $sqlqwerty=mysqli_query($con,"SELECT x.`ordr_no`,y.`ordr_no` as ordernmbr FROM `dolr_pymnt_entry` x,`dolr_ordr_gnrt` y WHERE x.`ordr_no`=y.`id` and x.`status`='1'");
                            while($fetchstate=mysqli_fetch_object($sqlqwerty)){
                              echo '<option value="'.$fetchstate->ordr_no.'">'.$fetchstate->ordernmbr.'</option>';
                            }
                          } ?>
                    </select>
                    </div>
                </div>
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Dollar Type :</label>
<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
                    <select class="form-control"  name="dolrty" id="dolrty" onchange="getcname()">
                      <?php
                      if(isset($_GET['id'])) 
                      {
                        echo '<option value="'.$fetch->dolrtyp.'">'.$fetch->dolrtyp.'</option>';
                      } ?>
                      <option value="">--Select  Dollar Type--</option>
                      <option value="order">Order</option>
                      <option value="collection">Collection</option>
                    </select>
                  </div>
                </div>
                
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Credit Debit Balance :</label>
<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" step="0.01" class="form-control" name="crdrblnc"  id="crdrblnc" value="0" readonly>
                    </div>
                  </div>
                </div>
            </div>
<div id="orderdtls">
  
</div>
                </fieldset>
                <div class="col-lg-12">
                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt" ;} ?>" id="rqstsbmt" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "REQUEST" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                </div>
                </form>
                <p style="padding-top:20px;">&nbsp;</p>
           </div>
                <!-- /.row -->
          </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
       </div> 
        <!-- /#wrapper -->
<script type="text/javascript">

//   ################################# NEW ##########
$("#dolrhd").change(function(){
dolrhdchng();  
//getcname();
})
//   ########################### NEW ##########
function dolrhdchng(){
  var dolrhd = $("#dolrhd").val();
  //alert(dolrhd)
      if( dolrhd != ''){
        $.ajax(
        {
          url:"dolrhdchkpid.php",
          data:{s_nm:dolrhd},
          type:'POST',
          success:function(hulk) 
          {
            var sd = $.trim(hulk);
            $("#hdcode").val(sd);
          }
        });
      }  
}
</script>
<script type="text/javascript">
$(document).ready(function () {
    loadmypage();
  });
function loadmypage()
{
  var idpass = $("#idpass").val();
  var ordrno = $("#ordrno").val();
  var dolrty = $("#dolrty").val();
  if(idpass != '' && dolrty!='' && dolrty=="order" )
  {
    $('#orderdtls').load('dolrexpfrdolr.php?eid='+idpass).fadeIn('fast');
  }
  if(idpass != '' && dolrty!='' && dolrty=="collection")
  {
    $('#orderdtls').load('dolrexpfrcoltn.php?eid='+idpass+'&ordrno='+ordrno).fadeIn('fast');
  }
} //+'&odrno='+odrno+'&coltn='+coltn
</script>
<!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>        
    </body>
</html>