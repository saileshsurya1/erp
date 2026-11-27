<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['rqstsbmt'])) // Add query      
{   
  $createdby =$_SESSION['ERP_SESS_ID'];   //  dolrhd , hdcode , ordrno , dolrty , crdrblnc
  $current_date = date("Y-m-d H:i:s"); // refno reqno person amount  utr  ordrno  entdate aprvlstg holdstatus  created_by  status 
  $reqno=mysqli_real_escape_string($con , $_POST['reqno']);
  $reqdate=mysqli_real_escape_string($con , $_POST['reqdate']);

  $person=mysqli_real_escape_string($con , $_POST['dolrhd']);
  $amount =mysqli_real_escape_string($con , $_POST['amount']);
  $utr =mysqli_real_escape_string($con , $_POST['utr']);
  $agnst =mysqli_real_escape_string($con , $_POST['agnst']);
  $mop =mysqli_real_escape_string($con , $_POST['mop']);
  $ordrno =mysqli_real_escape_string($con , $_POST['ordrnoid']);
  $paydate=mysqli_real_escape_string($con , $_POST['paydate']);
  $mssg =mysqli_real_escape_string($con , $_POST['mssg']);

        // aprvlstg  holdstatus  created_by 
  $prrecd=mysqli_query($con,"select refno from `dolr_p_ent` where status='1' ORDER BY `id` DESC limit 1");     // used_For_Generating_Refence_Number
  $cntrd=mysqli_num_rows($prrecd);
  if($cntrd>0)
  {
    $rqnodata=mysqli_fetch_object($prrecd);
    $pr_reqno = $rqnodata->refno;
    $get=explode("E",$pr_reqno);
    $incr=$get[1]+1;
    $str='DPE';
    $str.=$incr;
    $refno=$str;
  }
  else{
   $refno='DPE1';
  }
$datamove = mysqli_query($con,"INSERT INTO dolr_p_ent(refno,reqno,person,amount,agnst,mop,utr,ordrno,entdate,aprvlstg,holdstatus,created_by,created_on,status,aprvid,paydate) VALUES ('$refno','$reqno','$person','$amount','$agnst','$mop','$utr','$ordrno','$reqdate','0','0','$createdby','$current_date','1','89','$paydate')");
  
$last_id = mysqli_insert_id($con);
$datamove = mysqli_query($con,"INSERT INTO dolr_p_ent_aprvl(aprvdt,dolr_p_ent_id,aprvrid,msg) VALUES ('$reqdate','$last_id','$createdby','$mssg')");

$datamove=mysqli_query($con,"INSERT INTO dolr_head_statement(entrydate,dollar_head,orderno,amnttype,amount,refid,aprov_status,created_by,created_on,status) VALUES ('$reqdate','$person','$ordrno','debit','$amount','$last_id','4','$createdby','$current_date','1')");

$datamove=mysqli_query($con,"INSERT INTO dolr_orderno_statement(entered_id,typ,amnt,orderno_id,entdate,aprv_status,created_by,created_on,status) VALUES ('$last_id','debit','$amount','$ordrno','$paydate','4','$createdby','$current_date','1')");
  
  if($datamove)
  {
    header("Location: dolrpyentrylist.php "); 
  }else{
    $msg="Dollar Payment Entry failed...";
  }
}

if(isset($_POST['updatesbmt'])) // update query
{
  $id = $_GET['id']; 
  $createdby =$_SESSION['ERP_SESS_ID'];
  $person=mysqli_real_escape_string($con , $_POST['dolrhd']);
  $amount =mysqli_real_escape_string($con , $_POST['amount']);
  $utr =mysqli_real_escape_string($con , $_POST['utr']);
  $agnst =mysqli_real_escape_string($con , $_POST['agnst']);
  $mop =mysqli_real_escape_string($con , $_POST['mop']);
  $reqdate=mysqli_real_escape_string($con , $_POST['reqdate']);
  $mssg =mysqli_real_escape_string($con , $_POST['mssg']);

  $datamove=mysqli_query($con,"UPDATE dolr_p_ent SET `person`='$person',`amount`='$amount',`mop`='$mop',`utr`='$utr' WHERE `id`='$id'");

  $datamove = mysqli_query($con,"DELETE FROM dolr_p_ent_aprvl WHERE dolr_p_ent_id='$id'");
  $datamove = mysqli_query($con,"INSERT INTO  dolr_p_ent_aprvl (aprvdt,dolr_p_ent_id,aprvrid,msg) VALUES ('$reqdate','$id','$createdby','$mssg')");

  $datamove=mysqli_query($con,"UPDATE dolr_head_statement SET amount='$amount' , dollar_head='$person'  WHERE refid='$id' and amnttype='debit'");
  $datamove=mysqli_query($con,"UPDATE dolr_orderno_statement SET amnt='$amount' WHERE entered_id='$id' and typ='debit'");
    if(isset($datamove))
    {
      header("Location: dolrpyentrylist.php ");
    }else{
      $msg="Dollar Payment Entry Failed to Update...";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">     
    <title>Dollar Payment Entry: Suryam Group</title>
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
<!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href=
    "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
  $(function(){
    $('#datepicker1').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<script type="text/javascript">
</script>
<script>
// Form Validation
$(document).ready(function(){ 
  $("#rqstsbmt").click(function(){    //reqno  dolrhd   amount  mop  utr 
  var reqno = $("#reqno").val();
  var dolrhd = $("#dolrhd").val();
  var amount = $("#amount").val();
  var mop = $("#mop").val();
  var utr = $("#utr").val();
  var paydate = $("#paydate").val();
  // Checking for Blank Fields.
  if( reqno ==''){
    $('#reqno').css("border","2px solid #ec1313");
    alert("Select Request Number");
    $('#reqno').focus();
    return false;
  }
  else if( dolrhd ==''){
    $('#reqno').css("border","1px solid #D3D3D3");
    $('#dolrhd').css("border","2px solid #ec1313");
    alert("Select Dollar Head");
    $('#dolrhd').focus();
    return false;
  }
  else if( amount ==''){
    $('#reqno,#dolrhd').css("border","1px solid #D3D3D3");
    $('#amount').css("border","2px solid #ec1313");
    alert("Enter Amount ");
    $('#amount').focus();
    return false;
  }
  else if( mop =='' ){
    $('#reqno,#amount,#dolrhd').css("border","1px solid #D3D3D3");
    $('#mop').css("border","2px solid #ec1313");
    alert("Mode of Payment !!! ");
    $('#mop').focus();
    return false;
  }
  else if( utr=='' ){
    $('#reqno,#amount,#dolrhd,#mop').css("border","1px solid #D3D3D3");
    $('#utr').css("border","2px solid #ec1313");
    alert("Enter UTR !!! ");
    $('#utr').focus();
    return false;
  }
  else if( paydate=='' ){
    $('#reqno,#amount,#dolrhd,#mop,#utr').css("border","1px solid #D3D3D3");
    $('#paydate').css("border","2px solid #ec1313");
    alert("Choose paymnt Date !!! ");
    $('#paydate').focus();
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
                           <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Dollar Payment Entry Update :"; } else { echo "Dollar Payment Entry :" ;} ?></h4>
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
                      <a href="dolrpyentrylist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                    <?php }else{ ?>
                     <a href="dolrpyentrylist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                     <?php } ?>
                  </span> 
                </div>
                  <form name="form" method="POST" class="forms-sample">
                  <fieldset>
                    <legend><h5><b>Payment Request info:</b></h5></legend> 
<?php 
if(isset($_GET['id'])){
  $id=$_GET['id'];
      $query = mysqli_query($con,"SELECT x.*,y.`reqno` as rqn,z.`name`,z.`secname`,a.`ordr_no`,b.`fullname` FROM `dolr_p_ent` x,`dolr_paymnt_rqst` y,`dolr_head` z,`dolr_pymnt_entry` a,`mstr_emp` b WHERE x.`status`='1' and x.`reqno`=y.`id`  and x.`person`=z.`id` and x.`ordrno`=a.`id` and x.`created_by`=b.`id` and x.`id`='$id' ");
      $fetch = mysqli_fetch_object($query);
} ?>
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
                      <label for="ltr_ctg_nm"> Today's Date : </label>
                       <input type="text" class="form-control" name="reqdate" id="reqdate" value="<?php if(isset($_GET['id'])) { echo $fetch->entdate; }else{echo  date('Y-m-d'); } ?>" readonly>           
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
                    <label for="ltr_ctg_nm">Request Number :</label>
                    <select class="form-control"  name="reqno" id="reqno">
                          <?php
                          if(isset($_GET['id']))
                          {
                            echo '<option value="'.$fetch->reqno.'">'.$fetch->rqn.'</option>';
                          }else
                          {
                            echo '<option value="">'."--Select Request Number--".'</option>';
                            $sqlqwerty=mysqli_query($con,"SELECT id,reqno FROM `dolr_paymnt_rqst` WHERE status='1' and aprvstg='3'");
                            while($fetchrecvrprsn=mysqli_fetch_object($sqlqwerty))
                            {
                              echo '<option value="'.$fetchrecvrprsn->id.'">'."$fetchrecvrprsn->reqno".'</option>';
                            }
                          }
                           ?>
                    </select>
                  </div>
                </div> 
                <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltr_ctg_nm"> Order Number :</label>
     <?php                 
if(isset($_GET['id'])){
$id=$_GET['id'];
$sqlcmd=mysqli_query($con,"SELECT ordr_no FROM `dolr_ordr_gnrt` WHERE id='$fetch->ordr_no'");
$data=mysqli_fetch_object($sqlcmd);
}  ?>
                      <input type="text" class="form-control" name="ordrnonm" id="ordrnonm" value="<?php if(isset($_GET['id'])) { if($fetch->ordr_no!=''){ echo "$data->ordr_no"; } else{ echo "NA";} } ?>"  readonly>
                      <input type="hidden" class="form-control" name="ordrnoid" id="ordrnoid" value="<?php if(isset($_GET['id'])) { if($fetch->ordrno!=''){ echo "$fetch->ordrno"; } else{ echo "NA";} } ?>" >
                    </div>
                </div>
                
            </div>
             <div class="col-lg-12">
                 <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Against :</label>
                    <input type="text" class="form-control" name="agnst" id="agnst" value="<?php if(isset($_GET['id'])) { if($fetch->agnst!=''){ echo "$fetch->agnst"; } else{ echo "NA";} } ?>" readonly>
                  </div>
                </div>
                 <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltr_ctg_nm"> Dollar Head(Person) :</label>
                      <select class="form-control"  name="dolrhd" id="dolrhd">
                          <?php
                          if(isset($_GET['id'])){
                          echo '<option value="'.$fetch->person.'">'.$fetch->name." ".$fetch->secname.'</option>';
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
                      <label for="ltr_ctg_nm"> Amount :</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="number" step="0.01" class="form-control" name="amount"  id="amount" value="<?php if(isset($_GET['id'])) { if($fetch->amount!=''){ echo "$fetch->amount"; } else{ echo "NA";} } ?>">
                      </div>
                    </div>
                </div>                
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Mode of Payment:</label>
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
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">UTR Number :</label>
                    <input type="text" class="form-control" name="utr" id="utr" value="<?php if(isset($_GET['id'])) { if($fetch->utr!=''){ echo "$fetch->utr"; } else{ echo "NA";} } ?>">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">    
                    <label for="pydt">Payment Date :</label>
                      <div class="input-group"  id='datepicker1'>
                      <input type="text" class="form-control" name="paydate" id="paydate" value="<?php if(isset($_GET['id'])) { if($fetch->paydate!=''){ echo "$fetch->paydate"; } else{ echo "NA"; } } ?>" autocomplete="off">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                  </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
     <?php                 
if(isset($_GET['id'])){
$id=$_GET['id'];
$sqlcmd=mysqli_query($con,"SELECT msg FROM `dolr_p_ent_aprvl` WHERE dolr_p_ent_id='$fetch->id'");
$data=mysqli_fetch_object($sqlcmd);
}  ?>
                      <label for="ltr_ctg_nm"> Add Message :</label>
                      <textarea name="mssg" id="mssg" class="form-control"  rows="1" cols="40" style="resize:none" required><?php if(isset($_GET['id'])){ echo $data->msg; } ?></textarea>
                    </div>
                </div>
            </div>

                </fieldset>
                <div class="col-lg-12">
                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt" ;} ?>" id="rqstsbmt" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
</script>
<script type="text/javascript">
  
//   ########################### NEW ##########
$("#reqno").change(function(){
  var reqno = $("#reqno").val();
  if( reqno != ''){
    $.ajax(
    {
      url:"dolrpydtls.php",
      data:{reqno:reqno},
      type:'POST',
      success:function(hulk)
      {
        var sd = $.trim(hulk);
        var str = sd;
        var orderinfo = str.split("*");
        document.getElementById("ordrnonm").value = orderinfo[0];
        document.getElementById("agnst").value = orderinfo[1];
       document.getElementById("ordrnoid").value =orderinfo[2];
      }
    });          
  }else{
    $("#ordrnonm").val("");
        $("#agnst").val("");
       $("#ordrnoid").val("");
  }
})
</script>
<!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>        
    </body>
</html>