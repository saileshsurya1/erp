<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['rqstsbmt'])) // Add query     
{    
  
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");
  $ordrno=mysqli_real_escape_string($con , $_POST['ordrno']);      // pick up this one as order number
  $todaysdate =mysqli_real_escape_string($con , $_POST['todaysdate']);     // pick up this one as order date  
  $ordr_dt =mysqli_real_escape_string($con , $_POST['ordr_dt']);
  $dprtmnt =mysqli_real_escape_string($con , $_POST['dpmntid']);   
  $wrktp =mysqli_real_escape_string($con , $_POST['wrktp']);
  $state =mysqli_real_escape_string($con , $_POST['stateid']);
  $odrvl =mysqli_real_escape_string($con , $_POST['odrvl']);      /// pick up this value as order value
  $dedctnprcnt =mysqli_real_escape_string($con , $_POST['dedctnprcnt']);
  $dedctn =mysqli_real_escape_string($con , $_POST['dedctn']);
  $coltblamnt=mysqli_real_escape_string($con , $_POST['coltblamnt']);
  $agstprcnt=mysqli_real_escape_string($con , $_POST['agstprcnt']);
  $agstamnt=mysqli_real_escape_string($con , $_POST['agstamnt']);
  $colgstprcnt=mysqli_real_escape_string($con , $_POST['colgstprcnt']);
  $colgstamnt=mysqli_real_escape_string($con , $_POST['colgstamnt']);
  $colagramnt=mysqli_real_escape_string($con , $_POST['colagramnt']);    ///pick up this value as dollar value
  $ttlprcnt=mysqli_real_escape_string($con , $_POST['ttlprcnt']);
  $ttlamnt=mysqli_real_escape_string($con , $_POST['ttlamnt']);


  $datamove=mysqli_query($con,"INSERT INTO dolr_pymnt_entry(ordr_no,todydt,ordr_dt,stateid,wrktyp,dprtmnt,ordr_val,dedn_prcnt,dedn_amnt,coltvamnt,agr_prcnt,agr_amnt,col_prcnt,col_amnt,col_agr_amnt,ttl_prcnt,ttl_amnt,created_on,created_by,status) VALUES ('$ordrno','$todaysdate','$ordr_dt','$state','$wrktp','$dprtmnt','$odrvl','$dedctnprcnt','$dedctn','$coltblamnt','$agstprcnt','$agstamnt','$colgstprcnt','$colgstamnt','$colagramnt','$ttlprcnt','$ttlamnt','$current_date','$createdby','1')");
  if($datamove)
  {
      $last_id = mysqli_insert_id($con); 
      $pstn = count($_POST['pstn']);
      $totalsum=0;
        for($i = 0; $i < $pstn; $i++)
        {
          if($_POST['pstn'][$i]!='' && $_POST['calcamnt'][$i]!='' && $_POST['prcntg'][$i]!='' && $_POST['prsnnm'][$i]!=''){
          $pstn1=mysqli_real_escape_string($con, $_POST['pstn'][$i]);
          $calcamnt1=mysqli_real_escape_string($con , $_POST['calcamnt'][$i]);  ///$qty1
          $prcntg1=mysqli_real_escape_string($con , $_POST['prcntg'][$i]);  ///$rate1
          $prsnnm1=mysqli_real_escape_string($con , $_POST['prsnnm'][$i]);
          $apnddatamove=mysqli_query($con,"INSERT INTO `dolr_pymnt_entry_detls` (`dlr_pymnt_entry_id`,    postn,    prsnnm,    prcnt,     calcamnt) VALUES ('$last_id',          '$pstn1',          '$prsnnm1'          ,'$prcntg1',          '$calcamnt1')");
        }
      }
  }
  if($datamove)
  { header("Location: dolrlist.php");
    
  }else{
    $msg="Dollar payment assign failed...";
  }
}

if(isset($_POST['updatesbmt'])) // update query
{
  $id = $_GET['id'];
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");
  $ordrno=mysqli_real_escape_string($con , $_POST['ordrno']);
  $todaysdate =mysqli_real_escape_string($con , $_POST['todaysdate']);
  $dprtmnt =mysqli_real_escape_string($con , $_POST['dpmntid']);
  $wrktp =mysqli_real_escape_string($con , $_POST['wrktp']);
  $state =mysqli_real_escape_string($con , $_POST['stateid']);
  $odrvl =mysqli_real_escape_string($con , $_POST['odrvl']);
  $dedctnprcnt =mysqli_real_escape_string($con , $_POST['dedctnprcnt']);
  $dedctn =mysqli_real_escape_string($con , $_POST['dedctn']);
  $coltblamnt=mysqli_real_escape_string($con , $_POST['coltblamnt']);
  $agstprcnt=mysqli_real_escape_string($con , $_POST['agstprcnt']);
  $agstamnt=mysqli_real_escape_string($con , $_POST['agstamnt']);
  $colgstprcnt=mysqli_real_escape_string($con , $_POST['colgstprcnt']);
  $colgstamnt=mysqli_real_escape_string($con , $_POST['colgstamnt']);
  $colagramnt=mysqli_real_escape_string($con , $_POST['colagramnt']);
  $ttlprcnt=mysqli_real_escape_string($con , $_POST['ttlprcnt']);
  $ttlamnt=mysqli_real_escape_string($con , $_POST['ttlamnt']);

$datamove=mysqli_query($con,"UPDATE dolr_pymnt_entry  SET `stateid` = '$state', `wrktyp` = '$wrktp', `dprtmnt` = '$dprtmnt' ,`ordr_val` = '$odrvl', `dedn_prcnt`='$dedctnprcnt' , `dedn_amnt`='$dedctn' , `coltvamnt`='$coltblamnt' , `agr_prcnt`='$agstprcnt' , `agr_amnt`= '$agstamnt' , `col_prcnt`= '$colgstprcnt' , `col_amnt`= '$colgstamnt',`col_agr_amnt`='$colagramnt',`ttl_prcnt`='$ttlprcnt',`ttl_amnt`='$ttlamnt'  WHERE `id`='$id'");

  if($datamove)
  {
    $deletedata=mysqli_query($con,"DELETE FROM  dolr_pymnt_entry_detls where `dlr_pymnt_entry_id`='$id' "); 
    if($deletedata)
      {
        $totalsum=0;
        $pstn = count($_POST['pstn']);
        for($i = 0; $i < $pstn; $i++)
        {
         if($_POST['pstn'][$i]!='' && $_POST['calcamnt'][$i]!='' && $_POST['prcntg'][$i]!='' && $_POST['prsnnm'][$i]!='')
          {
            $pstn1=mysqli_real_escape_string($con, $_POST['pstn'][$i]);   
            $calcamnt1=mysqli_real_escape_string($con , $_POST['calcamnt'][$i]);   ///$qty1
            $prcntg1=mysqli_real_escape_string($con , $_POST['prcntg'][$i]);  ///$rate1
            $prsnnm1=mysqli_real_escape_string($con , $_POST['prsnnm'][$i]);    

            $apnddatamove=mysqli_query($con,"INSERT into dolr_pymnt_entry_detls(dlr_pymnt_entry_id,    postn,    prsnnm,    prcnt,     calcamnt) VALUES ('$id',          '$pstn1',          '$prsnnm1'          ,'$prcntg1',          '$calcamnt1')");
          }
          if(isset($apnddatamove) || isset($datamove))
          {
            header("Location: dolrlist.php");      
          }else{
            $msg="Dollar payment assign failed to updates..";
          }
        }
      }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">     
        <title>Dollar Assign : Suryam Group</title>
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
  // $(document).ready(function () {
  //   $('#state').selectize({
  //     sortField: 'text'
  //   });
  // });  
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
  var ordrno = $("#ordrno").val();
 // alert(ordrno+"boom");
  if(ordrno!='')
  {
    orderchange();
    $('#orderdtls').load('dolrasigndetls.php?ordid='+ordrno).fadeIn('fast');    
  }
  else
  { 
    orderchange();
    $('#orderdtls').load('dolrasigndetls.php?ordid='+ordrno).fadeOut('fast');
  }
}
</script>

<script>
// Form Validation
$(document).ready(function(){ 
//testing start
//testing end
  $("#rqstsbmt").click(function(){ 
  var ordrno= $("#ordrno").val();        
  var dprtmnt = $("#dprtmnt").val();
  var wrktp = $("#wrktp").val();
  var state = $("#state").val();
  var odrvl = $("#odrvl").val();colgstprcnt
  var ordr_dt = $("#ordr_dt").val();
  var dedctnprcnt = $("#dedctnprcnt").val();
  var agstprcnt =$("#agstprcnt").val();
  var ttlprcnt =$("#ttlprcnt").val();
  var ttlprcnt =parseFloat(ttlprcnt);//colgstprcnt  ordr_dt
  var colgstprcnt=$('#colgstprcnt').val(); 
  var colgstprcnt=parseFloat(colgstprcnt);
  if( ordrno ==''){
    $('#ordrno').css("border","2px solid #ec1313");
    alert("Order Number cannot be empty");
    $('#ordrno').focus();
    return false;
  }
  else if( ordr_dt ==''){
  $('#dprtmnt,#ordrno,#wrktp,#state,#odrvl,#dedctnprcnt').css("border","1px solid #D3D3D3");
  $('#ordr_dt').css("border","2px solid #ec1313");
  alert("Enter order date %");
  $('#ordr_dt').focus();
  return false;
  }
  else if( dprtmnt ==''){
    $('#ordrno').css("border","1px solid #D3D3D3");
    $('#dprtmnt').css("border","2px solid #ec1313");
    alert("Enter Department");
    $('#dprtmnt').focus();
    return false;
  }
  else if( wrktp ==''){
    $('#dprtmnt,#ordrno').css("border","1px solid #D3D3D3");
    $('#wrktp').css("border","2px solid #ec1313");
    alert("Enter Work Type");
    $('#wrktp').focus();
    return false;
  }
  else if( state ==''){
  $('#dprtmnt,#ordrno,#wrktp').css("border","1px solid #D3D3D3");
  $('#state').css("border","2px solid #ec1313");
  alert("Select State");
  $('#state').focus();
  return false;
  }
  else if( odrvl ==0){
  $('#dprtmnt,#ordrno,#wrktp,#state').css("border","1px solid #D3D3D3");
  $('#odrvl').css("border","2px solid #ec1313");
  alert("Enter Order Value");
  $('#odrvl').focus();
  return false;
  }
  else if( dedctnprcnt ==''){
  $('#dprtmnt,#ordrno,#wrktp,#state,#odrvl').css("border","1px solid #D3D3D3");
  $('#dedctnprcnt').css("border","2px solid #ec1313");
  alert("Enter Deduction Percentage");
  $('#dedctnprcnt').focus();
  return false;
  }
  else if( agstprcnt ==''){
  $('#dprtmnt,#ordrno,#wrktp,#state,#odrvl,#dedctnprcnt').css("border","1px solid #D3D3D3");
  $('#agstprcnt').css("border","2px solid #ec1313");
  alert("Enter Agreement %");
  $('#agstprcnt').focus();
  return false;
  }
  else if( colgstprcnt ==0){
  $('#dprtmnt,#ordrno,#wrktp,#state,#odrvl,#dedctnprcnt,#agstprcnt').css("border","1px solid #D3D3D3");
  $('#colgstprcnt').css("border","2px solid #ec1313");
  alert("Enter Collection %");
  $('#colgstprcnt').focus();
  return false;
  }
  else if( ttlprcnt > colgstprcnt ){
  $('#dprtmnt,#ordrno,#wrktp,#state,#odrvl,#dedctnprcnt').css("border","1px solid #D3D3D3");
  $('#ttlprcnt,#colgstprcnt').css("border","2px solid #ec1313");
  alert("Total Percentage must be equal or less than Collection Percentage");
  $('#ttlprcnt,#colgstprcnt').focus();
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
                           <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Assign Dollar :"; } else { echo "Assign Dollar Entry :" ;} ?></h4>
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
                    <?php if(isset($msg)) { ?>
                      <a onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                    <?php }else { ?>
                     <a onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                     <?php } ?>
                  </span> 
                </div>
                  <form name="form" method="POST" class="forms-sample">
                  <fieldset>
                    <legend><h5><b>Payment info:</b></h5></legend> 
<?php 
        if(isset($_GET['id'])){
          $getid=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.`ordr_no` as orderno,z.`sname`,a.`dprtmnt` as dept FROM `dolr_pymnt_entry` x,`dolr_ordr_gnrt` y,`prj_state` z,`dolr_dprtmnt` a WHERE x.`stateid`=z.`id` and x.`dprtmnt`=a.`id` and x.`ordr_no`=y.`id` and x.`status`='1' and x.`id`='$getid'");
          $fetch = mysqli_fetch_object($query);
          }   ?>

            
<input type="hidden" name="odnmbr" id="odnmbr" value="<?php if(isset($_GET['id'])){ echo $fetch->ordr_no; } ?>">
 <input type="hidden" name="getid" id="getid" value="<?php if(isset($_GET['id'])){ echo $getid; } ?>">
            <div class="col-lg-12">  
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> Order Number :</label>
                              <select class="form-control" name="ordrno" id="ordrno" required onchange="getcname()">
                          <?php
//testing starts here...........................
                          if(isset($_GET['id'])) {  
                              $sqlqwerty=mysqli_query($con,"SELECT ordr_no,id FROM `dolr_ordr_gnrt` WHERE id='$fetch->ordr_no'");
                              $fetchstate=mysqli_fetch_object($sqlqwerty);
                              echo '<option value="'.$fetch->id.'">'.$fetchstate->ordr_no.'</option>';
                            }else{
                              echo '<option value="">'."--Select Order Number--".'</option>';
                              $sqlqwerty=mysqli_query($con,"SELECT ordr_no,id FROM `dolr_ordr_gnrt` WHERE status='1'");
                              while($fetchstate=mysqli_fetch_object($sqlqwerty)){
                                echo '<option value="'.$fetchstate->id.'">'.$fetchstate->ordr_no.'</option>';
                              }
                            }
 //testing ends here...  ...   ...    ...    ...    ...                              
?>
                            </select>
                               <span id="messagebox"></span>            
                            </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                          <label for="ltr_ctg_nm"> Order Date :</label>
                              <input type="text" class="form-control" name="ordr_dt" id="ordr_dt" value="<?php if(isset($_GET['id'])){ echo "$fetch->ordr_dt"; } ?>" readonly>
                              
                          </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="ltr_ctg_nm">  Today's Date :</label>
                               <input type="text" class="form-control" name="todaysdate" id="todaysdate" value="<?php if(isset($_GET['id'])) { echo $fetch->todydt; }else{echo  date('Y-m-d'); } ?>" readonly>
                               <!-- <input type="hidden" class="form-control" name="acfrmnm" id="acfrmnm" value="<?php //  echo $empid ; ?>" > -->
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                          <label for="ltr_ctg_nm"> Department :</label>
                              <input type="text" class="form-control"  name="dprtmnt" id="dprtmnt" value="<?php if(isset($_GET['id'])){ echo "$fetch->dept"; } ?>" readonly>
                              <input type="hidden" class="form-control"  name="dpmntid" id="dpmntid" value="<?php if(isset($_GET['id'])){ echo "$fetch->dprtmnt"; } ?>" readonly>
                          </div>
                        </div> 
            </div>   
            <div class="col-lg-12">      
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> Work Type:</label>               
                              <input type="text" class="form-control" name="wrktp" id="wrktp" value="<?php if(isset($_GET['id'])){ echo "$fetch->wrktyp"; } ?>"  placeholder="Work Type Here" readonly>
                            </div>
                        </div>
                     
                        <div class="col-lg-3">              
                          <div class="form-group">
                            <label for="ltr_ctg_nm">State :</label>
<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
                            <input type="text" class="form-control" name="state" id="state"  placeholder="State Name Here" value="<?php if(isset($_GET['id'])){ echo "$fetch->sname"; } ?>" readonly>
                            <input type="hidden" class="form-control" name="stateid" id="stateid" value="<?php if(isset($_GET['id'])){ echo "$fetch->stateid"; } ?>" placeholder="State Name Here" readonly>
                          </div>
                        </div>
                      </div>
<div id="orderdtls">
</div>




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

function orderchange(){
    var ordrno = $("#ordrno").val();
    if( ordrno != '')
    {
      $.ajax(
      {
        url:"dolr_detls.php",
        data:{order:ordrno},
        type:'POST',
        success:function(hulk) 
        {
          var sd = $.trim(hulk);
          var str = sd;
          var orderinfo = str.split("*");
          document.getElementById("ordr_dt").value = orderinfo[0];
          document.getElementById("dprtmnt").value = orderinfo[1];
          document.getElementById("wrktp").value = orderinfo[2];
          document.getElementById("state").value = orderinfo[3];
          document.getElementById("stateid").value = orderinfo[4];
          document.getElementById("dpmntid").value = orderinfo[5];
        }
      });
    }else{
      //alert("under else part");
      $("#ordr_dt").val("");
      $("#dprtmnt").val("");
      $("#wrktp").val("");
      $("#state").val("");
      $("#stateid").val("");
      $("#dpmntid").val("");
    }
}

</script>
<script type="text/javascript">
$(document).ready(function () {
    loadmypage();
  });
function loadmypage()
{
  var getid = $("#getid").val();

  var odnmbr = $("#odnmbr").val();
  if(getid != '')
  {
    $('#orderdtls').load('dolrasigndetls.php?getid='+getid+'&odnmbr='+odnmbr).fadeIn('fast');
  }
} //+'&odrno='+odrno+'&coltn='+coltn
</script>
<!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>        
    </body>
</html>
