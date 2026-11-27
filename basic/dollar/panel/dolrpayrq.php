<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['rqstsbmt'])) // Add query
{   
  $createdby =$_SESSION['ERP_SESS_ID'];                             /// pick up this
  $current_date = date("Y-m-d H:i:s");                              /// pick up this 
  $reqby=mysqli_real_escape_string($con , $_POST['reqby']);
  $reqdate =mysqli_real_escape_string($con , $_POST['reqdate']);
                                                                    /// pick up this  entrydate    
                                                                    ///payment== debit
  $recvnm =mysqli_real_escape_string($con , $_POST['recvnm']);      /// pick up this headname
  $ordrno =mysqli_real_escape_string($con , $_POST['ordrno']);      /// pick up this  orderno.
  $worktyp =mysqli_real_escape_string($con , $_POST['worktyp']);
  $against =mysqli_real_escape_string($con , $_POST['against']);
  $mop =mysqli_real_escape_string($con , $_POST['mop']);
  $ordramnt =mysqli_real_escape_string($con , $_POST['ordramnt']);
  $dedctnprcnt=mysqli_real_escape_string($con , $_POST['dedctnprcnt']);
  $dednamnt=mysqli_real_escape_string($con , $_POST['dednamnt']);
  $coltn=mysqli_real_escape_string($con , $_POST['coltn']);
  $dolramnt=mysqli_real_escape_string($con , $_POST['dolramnt']);
  $dolrpaid=mysqli_real_escape_string($con , $_POST['dolrpaid']);
  $dolrblnc=mysqli_real_escape_string($con , $_POST['dolrblnc']);
  $mssg=mysqli_real_escape_string($con , $_POST['mssg']);

  //request Number Generate starts here
$prrecd=mysqli_query($con,"select reqno from `dolr_paymnt_rqst` where status='1' ORDER BY `id` DESC limit 1");      //    used_For_Generating_Refence_Number
  $cntrd=mysqli_num_rows($prrecd);
  if($cntrd>0)
  {
    $rqnodata=mysqli_fetch_object($prrecd);
    $pr_reqno = $rqnodata->reqno;
    $get=explode("R",$pr_reqno);
    $incr=$get[1]+1;
    $str='DPR';
    $str.=$incr;
    $reqno=$str;
  }
  else{
   $reqno='DPR1';
  }
  //request Number Generate ends here

$datamove=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst(reqno,entrydate,rcvprsn,odrno,wrktp,agnst,mop,ordr_loa_amnt,dednprcnt,dednamnt,coltn,dolramnt,dolrpaid,dolrblnc,aprvrnm,created_on,created_by,status) VALUES ('$reqno','$reqdate','$recvnm','$ordrno','$worktyp','$against','$mop','$ordramnt','$dedctnprcnt','$dednamnt','$coltn','$dolramnt','$dolrpaid','$dolrblnc','338','$current_date','$createdby','1')");

$last_id = mysqli_insert_id($con);                                /// pick up this...

$insertsql=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_aprvl (dolr_py_rqid,aprvr_stg,aprvr_id,updated_on,msg) VALUES ('$last_id','0','$createdby','$current_date','$mssg')");
  if($against=='order'){
    $prcntg=mysqli_real_escape_string($con , $_POST['prcntg']);
    $amnt=mysqli_real_escape_string($con , $_POST['amnt']);
    $paid=mysqli_real_escape_string($con , $_POST['paid']);
    $balnc=mysqli_real_escape_string($con , $_POST['balnc']);
    $rqst=mysqli_real_escape_string($con , $_POST['rqst']);       /// pick up this...

    $datamove=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_orderdtl(dolr_py_rqid,ordrprcnt,ordramnt,ordrpaid,ordrblnc,ordrrqst) VALUES ('$last_id','$prcntg','$amnt','$paid','$balnc','$rqst')");
    $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET agnst_amount='$rqst' WHERE id='$last_id' ");

    //$datamove=mysqli_query($con,"INSERT INTO dolr_head_statement(entrydate,dollar_head,orderno,amnttype,amount,refid,created_by,created_on,status) VALUES ('$reqdate','$recvnm','$ordrno','debit','$rqst','$last_id','$createdby','$current_date','1')");
  }else{
    $bilamnt=mysqli_real_escape_string($con , $_POST['bilamnt']);
    $dednprcnt=mysqli_real_escape_string($con , $_POST['dednprcnt']);
    $coltndednamnt=mysqli_real_escape_string($con , $_POST['coltndednamnt']);
    $colnexptd=mysqli_real_escape_string($con , $_POST['colnexptd']);
    $prcntg=mysqli_real_escape_string($con , $_POST['prcntg']);
    $amnt=mysqli_real_escape_string($con , $_POST['amnt']);
    $totlprcnt=mysqli_real_escape_string($con , $_POST['totlprcnt']);
    $totlamnt=mysqli_real_escape_string($con , $_POST['totlamnt']);
    $ttladlamnt=mysqli_real_escape_string($con , $_POST['ttladlamnt']);
    $sum=mysqli_real_escape_string($con , $_POST['sum']);

    $datamove=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_coltndtl(dolr_py_rqid,coltnbilamnt,coltndednprcnt,coltndednamnt,colnexptd,prcntg,amnt,totlprcntcolamnt,totlamnt,totladlamnt,totlsum) VALUES ('$last_id','$bilamnt','$dednprcnt','$coltndednamnt','$colnexptd','$prcntg','$amnt','$totlprcnt','$totlamnt','$ttladlamnt','$sum')");

    $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET agnst_amount='$sum' WHERE id='$last_id' ");

    //$datamove=mysqli_query($con,"INSERT INTO dolr_head_statement(entrydate,dollar_head,orderno,amnttype,amount,refid,created_by,created_on,status) VALUES ('$reqdate','$recvnm','$ordrno','debit','$sum','$last_id','$createdby','$current_date','1')");

    $latestid=mysqli_insert_id($con);  
    if($datamove)
    {
      $positn = count($_POST['positn']);      
      $totalsum=0;
      for($i = 0; $i < $positn; $i++)
      {         
        $positn1=mysqli_real_escape_string($con, $_POST['positn'][$i]); 
        $frallowed1=mysqli_real_escape_string($con , $_POST['frallowed'][$i]);      ///   $qty1
        $frpaid1=mysqli_real_escape_string($con , $_POST['frpaid'][$i]); //framnt
        $frprcnt1=mysqli_real_escape_string($con , $_POST['frprcnt'][$i]);  ///$rate1  framnt
        $framnt1=mysqli_real_escape_string($con , $_POST['framnt'][$i]);  // fradlamnt
        if(isset($_POST['fradlamnt'][$i])){
          $fradlamnt1=mysqli_real_escape_string($con , $_POST['fradlamnt'][$i]); //frttlamnt
        }else{
          $fradlamnt1=0;
        }
        $frttlamnt1=mysqli_real_escape_string($con , $_POST['frttlamnt'][$i]);

        $apnddatamove=mysqli_query($con,"INSERT INTO `dolr_paymnt_rqst_coltndtl_otherdtl` (`dolr_py_rqid`,`coltn_dtl_id`,    `position`,    `allowed`,    `paid`,     `prcnt_coltn`, `amount`, `adl_amnt`, `totl_amnt`) VALUES ('$last_id','$latestid',          '$positn1',          '$frallowed1'          , '$frpaid1' , '$frprcnt1','$framnt1','$fradlamnt1','$frttlamnt1')");
      }
    }
  };
  if($datamove)
  {
    header("Location: dolrpaylist.php");
  }else{
    $msg="Dollar payment Request failed...";
  }
}
if(isset($_POST['updatesbmt'])) // update query    
{
  $id = $_GET['id']; 
  $recvnm =mysqli_real_escape_string($con , $_POST['recvnm']);   /// pick up this headname
  $against =mysqli_real_escape_string($con , $_POST['against']);
  $mop =mysqli_real_escape_string($con , $_POST['mop']);
  $mssg =mysqli_real_escape_string($con , $_POST['mssg']);  
  /// check against
  $ckhag=mysqli_query($con,"SELECT agnst,created_on,created_by FROM dolr_paymnt_rqst where id='$id'");
  $ftchfragnst = mysqli_fetch_object($ckhag);
  $preagnst=$ftchfragnst->agnst; 
   $created_on=$ftchfragnst->created_on;
   $created_by=$ftchfragnst->created_by;
  if($against==$preagnst){
    $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET `rcvprsn`='$recvnm',`agnst`='$against',`mop`='$mop' WHERE `id`='$id'");
    $insertsql=mysqli_query($con,"UPDATE dolr_paymnt_rqst_aprvl SET msg='$mssg' WHERE dolr_py_rqid='$id' AND  aprvr_id='$created_by' AND updated_on='$created_on' AND aprvr_stg='0'");


    if($against=='order')
    {
      $prcntg=mysqli_real_escape_string($con , $_POST['prcntg']);
      $amnt=mysqli_real_escape_string($con , $_POST['amnt']);
      $paid=mysqli_real_escape_string($con , $_POST['paid']);
      $balnc=mysqli_real_escape_string($con , $_POST['balnc']);
      $rqst=mysqli_real_escape_string($con , $_POST['rqst']);
      $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst_orderdtl SET `ordrprcnt`='$prcntg',`ordramnt`='$amnt',`ordrpaid`='$paid',`ordrblnc`='$balnc',`ordrrqst`='$rqst' WHERE `dolr_py_rqid`='$id'");
      $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET agnst_amount='$rqst' WHERE id='$id' ");
      //$datamove=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$rqst' , dollar_head='$recvnm'  WHERE refid='$id' and amnttype='debit' ");
    }else
    {
      $bilamnt=mysqli_real_escape_string($con , $_POST['bilamnt']);
      $dednprcnt=mysqli_real_escape_string($con , $_POST['dednprcnt']);
      $coltndednamnt=mysqli_real_escape_string($con , $_POST['coltndednamnt']);
      $colnexptd=mysqli_real_escape_string($con , $_POST['colnexptd']);
      $prcntg=mysqli_real_escape_string($con , $_POST['prcntg']);
      $amnt=mysqli_real_escape_string($con , $_POST['amnt']);
      $totlprcnt=mysqli_real_escape_string($con , $_POST['totlprcnt']);
      $totlamnt=mysqli_real_escape_string($con , $_POST['totlamnt']);
      $ttladlamnt=mysqli_real_escape_string($con , $_POST['ttladlamnt']);
      $sum=mysqli_real_escape_string($con , $_POST['sum']);
      $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst_coltndtl SET `coltnbilamnt`='$bilamnt',`coltndednprcnt`='$dednprcnt',`coltndednamnt`='$coltndednamnt',`colnexptd`='$colnexptd',`prcntg`='$prcntg',`amnt`='$amnt' ,`totlprcntcolamnt`='$totlprcnt',`totlamnt`='$totlamnt',`totladlamnt`='$ttladlamnt',`totlsum`='$sum'    WHERE `dolr_py_rqid`='$id'");
      $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET agnst_amount='$sum' WHERE id='$id'");

      //$datamove=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$sum' , dollar_head='$recvnm'  WHERE refid='$id' and amnttype='debit' ");


      $datamove=mysqli_query($con,"SELECT id FROM dolr_paymnt_rqst_coltndtl WHERE `dolr_py_rqid`='$id'");
      $getdata=mysqli_fetch_object($datamove);
      $latestid=$getdata->id;

       $datamove=mysqli_query($con,"DELETE FROM dolr_paymnt_rqst_coltndtl_otherdtl WHERE `dolr_py_rqid`='$id'");

      //$latestid=mysqli_insert_id($con); 
        if($datamove)
        {
          $positn = count($_POST['positn']);
          
          $totalsum=0;
          for($i = 0; $i < $positn; $i++)
          {         
            $positn1=mysqli_real_escape_string($con, $_POST['positn'][$i]); 
            $frallowed1=mysqli_real_escape_string($con , $_POST['frallowed'][$i]);      ///   $qty1
            $frpaid1=mysqli_real_escape_string($con , $_POST['frpaid'][$i]); //framnt
            $frprcnt1=mysqli_real_escape_string($con , $_POST['frprcnt'][$i]);  ///$rate1  framnt
            $framnt1=mysqli_real_escape_string($con , $_POST['framnt'][$i]);  // fradlamnt
            if(isset($_POST['fradlamnt'][$i])){
              $fradlamnt1=mysqli_real_escape_string($con , $_POST['fradlamnt'][$i]); //frttlamnt
            }else{
              $fradlamnt1=0;
            }
            $frttlamnt1=mysqli_real_escape_string($con , $_POST['frttlamnt'][$i]);

            $apnddatamove=mysqli_query($con,"INSERT INTO `dolr_paymnt_rqst_coltndtl_otherdtl` (`dolr_py_rqid`,`coltn_dtl_id`,    `position`,    `allowed`,    `paid`,     `prcnt_coltn`, `amount`, `adl_amnt`, `totl_amnt`) VALUES ('$id','$latestid',          '$positn1',          '$frallowed1'          , '$frpaid1' , '$frprcnt1','$framnt1','$fradlamnt1','$frttlamnt1')");
          }
        }
    }
  }else{
    if($against=='order')
        {  
            $prcntg=mysqli_real_escape_string($con , $_POST['prcntg']);
            $amnt=mysqli_real_escape_string($con , $_POST['amnt']);
            $paid=mysqli_real_escape_string($con , $_POST['paid']);
            $balnc=mysqli_real_escape_string($con , $_POST['balnc']);
            $rqst=mysqli_real_escape_string($con , $_POST['rqst']);
            
            $deletedata=mysqli_query($con,"DELETE FROM  dolr_paymnt_rqst_coltndtl where `dolr_py_rqid`='$id' ");
            $delapnd=mysqli_query($con,"DELETE FROM dolr_paymnt_rqst_coltndtl_otherdtl WHERE `dolr_py_rqid`='$id'");
            
            $datamove=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_orderdtl(dolr_py_rqid,ordrprcnt,ordramnt,ordrpaid,ordrblnc,ordrrqst) VALUES ('$id','$prcntg','$amnt','$paid','$balnc','$rqst')");
            $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET agnst_amount='$rqst' WHERE id='$id' ");
            $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$rqst' , dollar_head='$recvnm'  WHERE refid='$id' and amnttype='debit' ");
        }else{
          $bilamnt=mysqli_real_escape_string($con , $_POST['bilamnt']);
          $dednprcnt=mysqli_real_escape_string($con , $_POST['dednprcnt']);
          $coltndednamnt=mysqli_real_escape_string($con , $_POST['coltndednamnt']);
          $colnexptd=mysqli_real_escape_string($con , $_POST['colnexptd']);
          $prcntg=mysqli_real_escape_string($con , $_POST['prcntg']);
          $amnt=mysqli_real_escape_string($con , $_POST['amnt']);
          $totlprcnt=mysqli_real_escape_string($con , $_POST['totlprcnt']);
          $totlamnt=mysqli_real_escape_string($con , $_POST['totlamnt']);
          $ttladlamnt=mysqli_real_escape_string($con , $_POST['ttladlamnt']);
          $sum=mysqli_real_escape_string($con , $_POST['sum']);

          $deletedata=mysqli_query($con,"DELETE FROM  dolr_paymnt_rqst_orderdtl where `dolr_py_rqid`='$id' ");
          $last_id=$id;
          $datamove=mysqli_query($con,"INSERT INTO dolr_paymnt_rqst_coltndtl(dolr_py_rqid,coltnbilamnt,coltndednprcnt,coltndednamnt,colnexptd,prcntg,amnt,totlprcntcolamnt,totlamnt,totladlamnt,totlsum) VALUES ('$id','$bilamnt','$dednprcnt','$coltndednamnt','$colnexptd','$prcntg','$amnt','$totlprcnt','$totlamnt','$ttladlamnt','$sum')");
           $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET agnst_amount='$sum' WHERE id='$id' ");

           $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$sum' , dollar_head='$recvnm'  WHERE refid='$id' and amnttype='debit' ");

          $latestid=mysqli_insert_id($con);
            if($datamove)
            {
              $positn = count($_POST['positn']);
              
              $totalsum=0;
              for($i = 0; $i < $positn; $i++)
              {         
                $positn1=mysqli_real_escape_string($con, $_POST['positn'][$i]); 
                $frallowed1=mysqli_real_escape_string($con , $_POST['frallowed'][$i]);      ///   $qty1
                $frpaid1=mysqli_real_escape_string($con , $_POST['frpaid'][$i]); //framnt
                $frprcnt1=mysqli_real_escape_string($con , $_POST['frprcnt'][$i]);  ///$rate1  framnt
                $framnt1=mysqli_real_escape_string($con , $_POST['framnt'][$i]);  // fradlamnt
                if(isset($_POST['fradlamnt'][$i])){
                  $fradlamnt1=mysqli_real_escape_string($con , $_POST['fradlamnt'][$i]); //frttlamnt
                }else{
                  $fradlamnt1=0;
                }
                $frttlamnt1=mysqli_real_escape_string($con , $_POST['frttlamnt'][$i]);

                $apnddatamove=mysqli_query($con,"INSERT INTO `dolr_paymnt_rqst_coltndtl_otherdtl` (`dolr_py_rqid`,`coltn_dtl_id`,    `position`,    `allowed`,    `paid`,     `prcnt_coltn`, `amount`, `adl_amnt`, `totl_amnt`) VALUES ('$last_id','$latestid',          '$positn1',          '$frallowed1'          , '$frpaid1' , '$frprcnt1','$framnt1','$fradlamnt1','$frttlamnt1')");
              }
            }
        }
        $datamove=mysqli_query($con,"UPDATE dolr_paymnt_rqst SET `rcvprsn`='$recvnm',`agnst`='$against',`mop`='$mop' WHERE `id`='$id'");
  }
    if(isset($apnddatamove) || isset($datamove))
    {
      header("Location: dolrpaylist.php");   
    }else{
      $msg="Dollar payment assign failed to updates...";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">     
        <title>Dollar Payment Request : Suryam Group</title>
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
        
        <link rel="shortcut icon" href="../../images/favicon.png" />

        <!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
 // $(document).ready(function () {
   // $('#ordrno').selectize({
     // sortField: 'text'
    //});
  //});  
</script>


<script>
  //$(document).ready(function () {
    //$('#recvnm').selectize({
     // sortField: 'text'
   // });
 // });
</script>

<script>
function getcname()
{
  var against = $("#against").val();
  var ordrno = $("#ordrno").val();
  var coltn = $("#coltn").val();
  if(against != '' && against=="order" && ordrno!='')
  {
    $('#orderdtls').load('dolrpayrqfrdolr.php?id='+ordrno).fadeIn('fast');    
  }
  else if(against != '' && against=="collection" && ordrno!='')
  { 
    $('#orderdtls').load('dolrpayrqfrcoltn.php?id='+ordrno+'&coltn='+coltn).fadeIn('fast');
  }else
  {
    $('#orderdtls').load('dolrpayrqfrdolr.php?id='+ordrno).fadeOut('fast');
    $('#orderdtls').load('dolrpayrqfrcoltn.php?id='+ordrno).fadeOut('fast');
  }
}
</script>



<script>
// Form Validation
$(document).ready(function(){ 

  $("#rqstsbmt").click(function(){          
  // var rqno = $(").val();  reqby       
  var recvnm = $("#recvnm").val();
  var ordrno = $("#ordrno").val();
  var against = $("#against").val();
  var mop = $("#mop").val();
  var rqst = $("#rqst").val();  
  var bilamnt = $("#bilamnt").val();
  var prcntg = $("#prcntg").val();
  var prcntg = parseInt(prcntg);
  var totlprcnt = $("#totlprcnt").val();
  var totlprcnt = parseInt(totlprcnt);
  // Checking for Blank Fields.
  if( recvnm ==''){
    $('#recvnm').css("border","2px solid red");
    alert("Select Recieve Person");
    $('#recvnm').focus();
    return false;
  }
  else if( ordrno ==''){
    $('#recvnm').css("border","1px solid #D3D3D3");
    $('#ordrno').css("border","2px solid #ec1313");
    alert("Select Order Number");
    $('#ordrno').focus();
    return false;
  }
  else if( against ==''){
    $('#recvnm,#ordrno').css("border","1px solid #D3D3D3");
    $('#against').css("border","2px solid #ec1313");
    alert("Select Against ");
    $('#against').focus();
    return false;
  }
  else if( mop ==''){
  $('#recvnm,#ordrno,#against').css("border","1px solid #D3D3D3");
  $('#mop').css("border","2px solid #ec1313");
  alert("Select Mode of Payment");
  $('#mop').focus();
  return false;
  }
  else if( against =='order' && rqst==0){
    $('#recvnm,#ordrno').css("border","1px solid #D3D3D3");
    $('#rqst').css("border","2px solid #ec1313");
    alert("Enter Request Amount :");
    $('#rqst').focus();
    return false;
  }
  else if( against =='collection' && bilamnt==0){
    $('#recvnm,#ordrno').css("border","1px solid #D3D3D3");
    $('#bilamnt').css("border","2px solid #ec1313");
    alert("Enter Billing Amount :");
    $('#bilamnt').focus();
    return false;
  }
  else if( against =='collection' && (totlprcnt > prcntg) ){
    $('#recvnm,#ordrno').css("border","1px solid #D3D3D3");
    $('#totlprcnt','#prcntg').css("border","2px solid #ec1313");
    alert("Total Percentage must be equal or less than Required Percentage :");
    $('#totlprcnt').focus();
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
                           <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Assign Dollar :"; } else { echo "Dollar Payment Request Entry :" ;} ?></h4>
                           <?php if(isset($_GET['id'])) { ?>
                             <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while updating payment request.</span><br>
                           <?php }else { ?>
                            <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while requesting payment.</span><br>
                           <?php } ?>
                           
                           <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    </div>
                    <!-- /.col-lg-12 -->
              </div>
                <div class="row">
                  <span style="float:right;">
                    <?php if(isset($msg)){ ?>
                      <a href="dolrpaylist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                    <?php }else{ ?>
                     <a href="dolrpaylist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                     <?php } ?>
                  </span> 
                </div>
                  <form name="form" method="POST" class="forms-sample">
                  <fieldset>
                    <legend><h5><b>Payment Request info:</b></h5></legend> 
<?php 
if(isset($_GET['id'])){
  $id=$_GET['id'];
  $chkagnt = mysqli_query($con,"SELECT agnst FROM `dolr_paymnt_rqst` WHERE status='1' AND id='$id'");
  $ftchfragnst = mysqli_fetch_object($chkagnt);
  if($ftchfragnst->agnst=='collection')
  {
  $query = mysqli_query($con,"SELECT x.* , y.`name` , y.`secname` , y.`id` as yid, z.`fullname` , a.`coltnbilamnt` , a.`coltndednprcnt` , a.`coltndednamnt` ,a.`colnexptd`,a.`prcntg`,a.`amnt`, b.`ordr_no`, b.`id`as ordr_id FROM `dolr_paymnt_rqst` x,`dolr_head` y,`mstr_emp` z , `dolr_paymnt_rqst_coltndtl` a , `dolr_ordr_gnrt` b WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` AND x.`status`='1' AND x.`id`=a.`dolr_py_rqid` AND b.`id`=x.`odrno` AND x.`id`='$id' order by id desc");

  $fetch = mysqli_fetch_object($query);
  }else{
  $query = mysqli_query($con,"SELECT x.*,y.`name`,y.`secname` , y.`id` as yid,z.`fullname`,a.`ordrprcnt`,a.`ordramnt`,a.`ordrpaid`,a.`ordrblnc`,a.`ordrrqst`,b.`ordr_no`,b.`id`as ordr_id FROM `dolr_paymnt_rqst` x,`dolr_head` y,`mstr_emp` z,`dolr_paymnt_rqst_orderdtl` a,`dolr_ordr_gnrt` b WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` AND x.`status`='1' AND x.`id`=a.`dolr_py_rqid` AND b.`id`=x.`odrno` AND x.`id`='$id' order by id desc");
  $fetch = mysqli_fetch_object($query);
  }
} ?>


<input type="hidden" name="idpass" id="idpass" value="<?php if(isset($_GET['id'])) { echo $fetch->id; }else{ echo "demo"; } ?>" >
<input type="hidden" name="agnstpass" id="agnstpass" value="<?php if(isset($_GET['id'])) { echo $fetch->agnst; } ?>" >
<input type="hidden" name="odrno" id="odrno" value="<?php if(isset($_GET['id'])) { echo $fetch->id; } ?>" >
<?php
        $ze=0;
        $enteredid=$_SESSION['ERP_SESS_ID'];
        $enteredby=$_SESSION['ERP_SESS_FULLNAME'];
        $empunm=$_SESSION['ERP_SESS_USER'];
        $emputyp=$_SESSION['ERP_SESS_USERTYPE'];
        $dt = date('Y-m-d');    ?>
            <div class="col-lg-12">
                <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="ltr_ctg_nm">  Date :</label>
                       <input type="text" class="form-control" name="reqdate" id="reqdate" value="<?php if(isset($_GET['id'])) { echo $fetch->entrydate; }else{echo  date('Y-m-d'); } ?>" readonly>        
                    </div>
                </div>
                <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="ltr_ctg_nm"> Request By :</label>
                       <input type="text" class="form-control" name="reqby" value="<?php if(isset($_GET['id'])) { if($fetch->fullname!=''){ echo "$fetch->fullname"; } else{ echo "NA";} }else{ echo $enteredby;}  ?>" id="reqby"  readonly>           
                    </div>
                </div>
                <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="ltr_ctg_nm"> Receive Person :</label>
                       <select class="form-control"  name="recvnm" id="recvnm">
                          <?php
                          if(isset($_GET['id'])){
                          echo '<option value="'.$fetch->yid.'">'.$fetch->name." ".$fetch->secname.'</option>';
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
                      <label for="ltr_ctg_nm"> Order Number :</label>
                      <select class="form-control"  name="ordrno" id="ordrno" >
                        <?php 
                        if(isset($_GET['id'])){ 
                            $sqlcmd=mysqli_query($con,"SELECT ordr_no FROM `dolr_ordr_gnrt` WHERE id='$fetch->odrno'" );
                            $data=mysqli_fetch_object($sqlcmd);
                        echo '<option value="'.$fetch->odrno.'">'.$data->ordr_no.'</option>';
                        }else{
                        echo '<option value="">'."--Select Order Number--".'</option>';
                            $sqlqwerty=mysqli_query($con,"SELECT x.`ordr_no`,y.`ordr_no` as ordernmbr FROM `dolr_pymnt_entry` x,`dolr_ordr_gnrt` y WHERE x.`ordr_no`=y.`id` and x.`status`='1'");
                            while($fetchstate=mysqli_fetch_object($sqlqwerty)){
                              echo '<option value="'.$fetchstate->ordr_no.'">'.$fetchstate->ordernmbr.'</option>';
                            }
                          } 
                         ?>
                    </select>
               
                    </div>
                </div>
            </div>   
            <div class="col-lg-12">
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Work Type :</label>

                     <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" step="0.01" class="form-control" name="worktyp"  id="worktyp" value="<?php if(isset($_GET['id'])) { if($fetch->wrktp!=''){ echo "$fetch->wrktp";} else{ echo "NA";} }  ?>" readonly>
                    </div> 
                  </div>
                </div>         
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Against :</label>
<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
                    <select class="form-control"  name="against" id="against" onchange="getcname()">
                      <?php  
                      if(isset($_GET['id'])) 
                      { 
                        echo '<option value="'.$fetch->agnst.'">'.$fetch->agnst.'</option>';
                      }  ?>
                      <option value="">--Select  Against--</option>
                      <option value="order">Order</option>
                      <option value="collection">Collection</option>
                    </select>
                  </div>
                </div>
                
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Mode of payment :</label>
<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
                    <select class="form-control"  name="mop" id="mop">
                      <?php  
                      if(isset($_GET['id'])) 
                      {  
                        echo '<option value="'.$fetch->mop.'">'.$fetch->mop.'</option>';
                      }  ?>
                      <option value="">--Select Mode of Payment--</option>
                      <option value="CH">CH</option>
                      <option value="RTGS">RTGS</option>
                      <option value="DD">DD</option>
                    </select>
                  </div>
                </div>
            </div>
            <div class="col-lg-12">
              <div class="col-lg-3">              
                <div class="form-group">
                  <label for="ltr_ctg_nm">Order Amount :</label>
                  <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" step="0.01" class="form-control" name="ordramnt" id="ordramnt" value="<?php if(isset($_GET['id'])) { if($fetch->ordr_loa_amnt!=''){ echo "$fetch->ordr_loa_amnt";} else{ echo "NA";} }  ?>" readonly>
                  </div> 
                </div>
              </div>         
    <div class="col-lg-3">
      <div class="form-group">
        <label for="ltr_ctg_nm">Deduction %:</label>
        <!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
        <div class="input-group">
          <input type="text" step="0.01" class="form-control" name="dedctnprcnt" id="dedctnprcnt" value="<?php if(isset($_GET['id'])) { if($fetch->dednprcnt!=''){ echo "$fetch->dednprcnt";} else{ echo "NA";} }  ?>" readonly>
          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
        </div>
      </div>
    </div>

    <div class="col-lg-3">              
      <div class="form-group">
        <label for="ltr_ctg_nm">Deduction Amount:</label>
        <!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" step="0.01" class="form-control" name="dednamnt" id="dednamnt" value="<?php if(isset($_GET['id'])) { if($fetch->dednamnt!=''){ echo "$fetch->dednamnt";} else{ echo "NA";} }  ?>"  readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3">              
      <div class="form-group">
        <label for="ltr_ctg_nm">Collection:</label>
        <!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" step="0.01" class="form-control" name="coltn" id="coltn" value="<?php if(isset($_GET['id'])) { if($fetch->coltn!=''){ echo "$fetch->coltn";} else{ echo "NA";} }  ?>" readonly>
        </div>
      </div>
    </div>
</div>
<div class="col-lg-12">
  <div class="col-lg-3">              
    <div class="form-group">
      <label for="ltr_ctg_nm">Dollar Amount :</label>
      <div class="input-group">
      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
      <input type="text" step="0.01" class="form-control" name="dolramnt" id="dolramnt" value="<?php if(isset($_GET['id'])) { if($fetch->dolramnt!=''){ echo "$fetch->dolramnt";} else{ echo "NA";} }  ?>" readonly>
      </div> 
    </div>
  </div>         
  <div class="col-lg-3">              
    <div class="form-group">
      <label for="ltr_ctg_nm">Dollar Paid :</label>
      <!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
      <div class="input-group">
      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
      <input type="text" step="0.01" class="form-control" name="dolrpaid" id="dolrpaid" value="<?php if(isset($_GET['id'])) { if($fetch->dolrpaid!=''){ echo "$fetch->dolrpaid";} else{ echo "NA";} }  ?>" readonly>
      </div> 
    </div>
  </div>

  <div class="col-lg-3">              
    <div class="form-group">
      <label for="ltr_ctg_nm">Dollar Balance:</label>
      <!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
      <div class="input-group">
      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
      <input type="text" step="0.01" class="form-control" name="dolrblnc" id="dolrblnc" value="<?php if(isset($_GET['id'])) { if($fetch->dolrblnc!=''){ echo "$fetch->dolrblnc";} else{ echo "NA";} }  ?>" readonly>
      </div> 
    </div>
  </div>

  <?php 
if(isset($_GET['id'])){
  $chkagnt = mysqli_query($con,"SELECT msg FROM `dolr_paymnt_rqst_aprvl` WHERE dolr_py_rqid='$id' AND  aprvr_id='$fetch->created_by' AND updated_on='$fetch->created_on' AND aprvr_stg='0'");
  $ftchfragnst = mysqli_fetch_object($chkagnt);
  $msg=$ftchfragnst->msg; 
}?>

  <div class="col-lg-3">
      <div class="form-group">
        <label for="ltr_ctg_nm"> Add Message :</label>
        <textarea name="mssg" id="mssg" class="form-control"  rows="1" cols="40" style="resize:none" placeholder="Add Message Here" required><?php if(isset($_GET['id'])){ echo "$msg"; } ?></textarea>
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
$("#ordrno").change(function(){
orderchange();  
getcname();
})
//   ########################### NEW ##########
function orderchange(){
  var ordrno = $("#ordrno").val();
  if( ordrno != ''){
    $.ajax(
    {
      url:"dolrwrktp.php",
      data:{ordrno:ordrno},
      type:'POST',
      success:function(hulk)
      {
        var sd = $.trim(hulk);
        var str = sd;
        var orderinfo = str.split("*");
        document.getElementById("worktyp").value = orderinfo[0];
        document.getElementById("ordramnt").value = orderinfo[1];
        document.getElementById("dedctnprcnt").value = orderinfo[2];
        document.getElementById("dednamnt").value = orderinfo[3];
        document.getElementById("dolramnt").value = orderinfo[4];
        document.getElementById("coltn").value = orderinfo[5];
        document.getElementById("dolrpaid").value = orderinfo[6];
        document.getElementById("dolrblnc").value = orderinfo[7];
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
  var agnstpass = $("#agnstpass").val();
  var odrno = $("#odrno").val();
  //alert(odrno);
  //alert(idpass+" "+agnstpass);
var coltn = $("#coltn").val();
  if(idpass != '' && agnstpass!='' && agnstpass=="order" )
  {
    $('#orderdtls').load('dolrpayrqfrdolr.php?eid='+idpass).fadeIn('fast');
  }
  if(idpass != '' && agnstpass!='' && agnstpass=="collection")
  {
    $('#orderdtls').load('dolrpayrqfrcoltn.php?eid='+idpass+'&odrno='+odrno+'&coltn='+coltn).fadeIn('fast');
  }
}
</script>
<!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>        
    </body>
</html>