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
  $dprtmnt =mysqli_real_escape_string($con , $_POST['dprtmnt']);   
  $wrktp =mysqli_real_escape_string($con , $_POST['wrktp']);
  $state =mysqli_real_escape_string($con , $_POST['state']);

  $datamove=mysqli_query($con,"INSERT INTO dolr_ordr_gnrt(ordr_no,todydt,ordr_dt,stateid,wrktyp,dprtmnt,created_on,created_by,status) VALUES ('$ordrno','$todaysdate','$ordr_dt','$state','$wrktp','$dprtmnt','$current_date','$createdby','1')");

  if($datamove)
  {
      $last_id = mysqli_insert_id($con); 
      $pstn = count($_POST['pstn']);
      $totalsum=0;
      $pstn = count($_POST['pstn']);
      for($i = 0; $i < $pstn; $i++)
      {
        $pstn1=mysqli_real_escape_string($con, $_POST['pstn'][$i]);
        $prsnnm1=mysqli_real_escape_string($con , $_POST['prsnnm'][$i]);        
        $apnddatamove=mysqli_query($con,"INSERT INTO `dolr_ordr_gnrt_postndetls` (`dolr_ordr_gnrt_id`,    postn,    prsn_name) VALUES ('$last_id',          '$pstn1',          '$prsnnm1' )");
      }
    }
  if($datamove)
  {
    //$msg="Dollar payment assign added with order no. $ordrno";
    header("Location: dolrorderlist.php");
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
  $dprtmnt =mysqli_real_escape_string($con , $_POST['dprtmnt']);
  $wrktp =mysqli_real_escape_string($con , $_POST['wrktp']);
  $state =mysqli_real_escape_string($con , $_POST['state']);

$datamove=mysqli_query($con,"UPDATE dolr_ordr_gnrt  SET `stateid` = '$state', `wrktyp` = '$wrktp', `dprtmnt` = '$dprtmnt' WHERE `id`='$id'");

  if($datamove)
  {
    $deletedata=mysqli_query($con,"DELETE FROM  dolr_ordr_gnrt_postndetls where `dolr_ordr_gnrt_id`='$id' "); 
    if($deletedata)
      {
        $totalsum=0;
        $pstn = count($_POST['pstn']);
        for($i = 0; $i < $pstn; $i++)
        {          
            $pstn1=mysqli_real_escape_string($con, $_POST['pstn'][$i]);
            $prsnnm1=mysqli_real_escape_string($con , $_POST['prsnnm'][$i]);  
            $apnddatamove = mysqli_query($con,"INSERT into dolr_ordr_gnrt_postndetls(dolr_ordr_gnrt_id,    postn,    prsn_name) VALUES ('$id',  '$pstn1','$prsnnm1')");
        }
        if(isset($apnddatamove) || isset($datamove))
          {
            header("Location: dolrorderlist.php");
          }else{
            $msg="Dollar payment assign failed to updates..";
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
  $(document).ready(function () {
    $('#state').selectize({
      sortField: 'text'
    });
  });  
</script>

<script>
  $(document).ready(function () {
    $('#dprtmnt').selectize({
      sortField: 'text'
    });
  });
</script> 

<script>
  $(function(){
    $('#datepicker1').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>

<script type="text/javascript">  
$(document).ready(function()
 {
  //var max_fields      = 10; //Maximum input boxes allowed
  var wrapper         = $(".input_fields_wrap"); //Fields wrapper
  var add_button      = $(".add_field_button"); //Add button ID
  var y =100;
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault(); //max input box allowed
         //   if(x < max_fields){ //max input box allowed
           //   x++;
           $(wrapper).append('<tr id="append"><td style="color: blue;" align="center"><select class="form-control" name="pstn[]" id="pstn'+y+'" data-id="'+y+'" ><?php echo '<option value="">'."--Select Position--".'</option>';  $sqlqwerty=mysqli_query($con,"SELECT postn,id FROM `dolr_postn` WHERE status='1'"); while($fetchstate=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>'; } ?></select></td><td style="color: blue;" align="center"><input type="text" class="form-control" name="prsnnm[]" id="prsnnm'+y+'" placeholder="Enter Name Here" required autocomplete="off" ></td><td align="center"><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button> </td> </tr>'); 
           //add input box
       //  }
          $("#prcntg"+y).keyup(function(){        
            var did = $(this).attr("data-id");
            var coltblamnt = $("#coltblamnt").val();
            var prcntg = $("#prcntg"+did).val();
            var calutedamnt=(coltblamnt*prcntg)/100;
            var calutedamnt = calutedamnt.toFixed(2);
            $("#calcamnt"+did).val(calutedamnt);
            totalcalctn();
          });
          // $("#pstn"+y).change(function(){ 
          //    var did = $(this).attr("data-id");
          //    var pstn = $("#pstn"+did).val();
          //   if( pstn != ''){
          //     $.ajax(
          //     {
          //       url:"dolrpsnm.php",
          //       data:{pstn:pstn},
          //       type:'POST',
          //       success:function(hulk)
          //       {
          //         var sd = $.trim(hulk);
          //        // $("#prsnnm").val(sd);
          //         $("#prsnnm"+did).val(sd);
          //       }
          //     });
          //   }
          // });          
      y++;
    });
   
$(wrapper).on("click","#remove_field", function(e){ //user click on remove text
     e.preventDefault();
    $(this).closest('#append').remove();
    percent();
    totlprcnt();
  });
});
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
  var odrvl = $("#odrvl").val();
  var dedctnprcnt = $("#dedctnprcnt").val();
  var agstprcnt =$("#agstprcnt").val();
  var ttlprcnt =$("#ttlprcnt").val();
  var ttlprcnt =parseFloat(ttlprcnt);
  var colgstprcnt=$('#colgstprcnt').val(); 
  var colgstprcnt=parseFloat(colgstprcnt);
  if( ordrno ==''){
    $('#ordrno').css("border","2px solid #ec1313");
    alert("Order Number cannot be empty");
    $('#ordrno').focus();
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
  else if( colgstprcnt ==''){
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
                           <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Dollar Order Details :"; } else { echo "Dollar Order Details :" ;} ?></h4>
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
          $id=$_GET['id'];
          $query = mysqli_query($con,"select * from dolr_ordr_gnrt where id='$id'");
          $fetch = mysqli_fetch_object($query);
        }
        $ze=0;
           ?>
            <div class="col-lg-12">  
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> Order Number :</label>
                               <input type="text" class="form-control" name="ordrno" value="<?php if(isset($_GET['id'])) { if($fetch->ordr_no!=''){ echo "$fetch->ordr_no";} else{ echo "NA";} }  ?>" id="ordrno"  <?php if(isset($_GET['id'])) { echo "readonly";  }?> autocomplete="off" placeholder="Enter Order Number" >
                               <span id="messagebox"></span>            
                            </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                          <label for="ltr_ctg_nm"> Order Date :</label>
                            <div class="input-group"  id='datepicker1'>
                              <input type="text" name="ordr_dt" id="ordr_dt" class="form-control" value="<?php if(isset($_GET['id'])) { if($fetch->ordr_dt!=''){ echo "$fetch->ordr_dt";} else{ echo "NA";} }  ?>" placeholder="From Date" autocomplete="off" required <?php if(isset($_GET['id'])) { ?> readonly <?php }?>>
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="ltr_ctg_nm">  Today's Date :</label>
                               <input type="text" class="form-control" name="todaysdate" id="todaysdate" value="<?php if(isset($_GET['id'])) { echo $fetch->ordr_dt; }else{echo  date('Y-m-d'); } ?>" readonly>
                               <!-- <input type="hidden" class="form-control" name="acfrmnm" id="acfrmnm" value="<?php //  echo $empid ; ?>" > -->
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> Department :</label>
                               <select class="form-control"  name="dprtmnt" id="dprtmnt">
                                  <?php
                                  if(isset($_GET['id'])) {  
                                  $sqlqwerty=mysqli_query($con,"SELECT dprtmnt,id FROM `dolr_dprtmnt` WHERE id='$fetch->dprtmnt'");
                                  $fetchstate=mysqli_fetch_object($sqlqwerty);
                                  echo '<option value="'.$fetchstate->id.'">'.$fetchstate->dprtmnt.'</option>';
                                  }
                                  echo '<option value="">'."--Select Department--".'</option>';
                                  $sqlqwerty=mysqli_query($con,"SELECT dprtmnt,id FROM `dolr_dprtmnt` WHERE status='1'");
                                  while($fetchstate=mysqli_fetch_object($sqlqwerty)){
                                  echo '<option value="'.$fetchstate->id.'">'.$fetchstate->dprtmnt.'</option>';
                                  } ?>
                            </select>
                            </div>
                        </div> 
            </div>   
            <div class="col-lg-12">      
                        <div class="col-lg-3">              
                            <div class="form-group">
                              <label for="ltr_ctg_nm"> Work Type:</label>               
                              <input type="text" class="form-control" name="wrktp" id="wrktp" value="<?php if(isset($_GET['id'])) { if($fetch->wrktyp!=''){ echo "$fetch->wrktyp";} else{ echo "NA";} }  ?>" placeholder="Enter Work Type" autocomplete="off">
                            </div>
                        </div>
                     
                        <div class="col-lg-3">              
                          <div class="form-group">
                            <label for="ltr_ctg_nm">State :</label>
<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
                            <select class="form-control"  name="state" id="state">
                          <?php  
                          
                            if(isset($_GET['id'])) {  
                              $sqlqwerty=mysqli_query($con,"SELECT sname,id FROM `prj_state` WHERE id='$fetch->stateid'");
                              $fetchstate=mysqli_fetch_object($sqlqwerty);
                              echo '<option value="'.$fetchstate->id.'">'.$fetchstate->sname.'</option>';
                            }
                              echo '<option value="">'."--Select State--".'</option>';
                              $sqlqwerty=mysqli_query($con,"SELECT sname,id FROM `prj_state`");
                              while($fetchstate=mysqli_fetch_object($sqlqwerty)){
                                echo '<option value="'.$fetchstate->id.'">'.$fetchstate->sname.'</option>';
                              }
                           ?>
                            </select>
                          </div>
                        </div>
                        
                        
                 </div>
                <br>
                    <div class="col-lg-12">                    
                    <!-- /.col-lg-12 --> <!-- <?php //if(isset($msg)) { echo $msg; } ?> -->
                  <table class="table table-bordered">
                    <thead class="thead-dark"> 
                      <tr> 
                        <th style="text-align: center;">Position</th>
                        <th style="text-align: center;">Name</th>
                        <th style="text-align: center;">Action</th>
                      </tr>
                    </thead> 
                  <tbody class="input_fields_wrap">
<?php
if(isset($_GET['id'])){
$y=1;
$t=200;
$z=1; 
$id=$_GET['id'];
$sqlquery=mysqli_query($con,"SELECT * from dolr_ordr_gnrt_postndetls WHERE dolr_ordr_gnrt_id='$id'");
while($data=mysqli_fetch_object($sqlquery)){ ?>
<tr id="append"> 
                        <td style="color: blue;" align="center">
                          <select class="form-control" name="pstn[]" id='<?php echo "pstn$t"; ?>'>
                          <?php
        //testing starts here...........................
                          if(isset($_GET['id'])) {  
                              $sqlqwerty=mysqli_query($con,"SELECT postn,id FROM `dolr_postn` WHERE id='$data->postn'");
                              $fetchstate=mysqli_fetch_object($sqlqwerty);
                              echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>';
                            }
        //testing ends here...  ...   ...    ...    ...    ...
                              echo '<option value="">'."--Select Position--".'</option>';
                              $sqlqwerty=mysqli_query($con,"SELECT postn,id FROM `dolr_postn` WHERE status='1'");
                              while($fetchstate=mysqli_fetch_object($sqlqwerty)){
                                echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>';
                              }
                           ?>
                            </select>
                        </td>
                        <td style="color: blue;" align="center">
                          <input type="text" class="form-control" name="prsnnm[]" id='<?php echo "prsnnm$t"; ?>' value="<?php if(isset($_GET['id'])) { if($data->prsn_name!=''){ echo "$data->prsn_name";} else{ echo "NA";} }  ?>" placeholder="Enter Name Here" >
                        </td>
                        
<script type="text/javascript">
$(document).ready(function(){

    $("#prcntg<?php echo $t; ?>").keyup(function(){  
     var coltblamnt = $("#coltblamnt").val();
     var prcntg = $("#prcntg<?php echo $t; ?>").val();
     var calutedamnt=(coltblamnt*prcntg)/100;
     var calutedamnt = calutedamnt.toFixed(2);
    $("#calcamnt<?php echo $t; ?>").val(calutedamnt);
    totalcalctn();
    });    
});
</script>
                        <td style="color: blue;" align="center">
                          <?php if($z==1){  ?>
                          <button class="btn btn-primary btn-xs add_field_button">+</button>
                          <?php }else{ ?>
                            <button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X 
                            </button>
                          <?php } ?>
                        </td>
                    </tr>
<?php $t++;
      $z++; 
} }?>
                    <?php if(!isset($_GET['id'])){ ?>
                    <tr> 
                        <td style="color: blue;" align="center">
                          <select class="form-control" name="pstn[]" id="pstn">
                            <?php
                            echo '<option value="">'."--Select Position--".'</option>';
                            $sqlqwerty=mysqli_query($con,"SELECT postn,id FROM `dolr_postn` WHERE status='1'");
                            while($fetchstate=mysqli_fetch_object($sqlqwerty))
                            {
                              echo '<option value="'.$fetchstate->id.'">'.$fetchstate->postn.'</option>';
                            }
                            ?>
                          </select>
                        </td>

                        <td style="color: blue;" align="center">
                          <input type="text" class="form-control" name="prsnnm[]" id="prsnnm" placeholder="Enter Name Here" >
                        </td>
                        <td style="color: blue;" align="center">
                          <button class="btn btn-primary btn-xs add_field_button">+</button>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                  </table>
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
function totlprcnt(){
  var totalsum= 0;
  $(".persum").each(function() 
  {
    totalsum += +$(this).val();
  });
  var totalsum = totalsum.toFixed(2);
  $("#ttlprcnt").val(totalsum);   
}
function totalcalctn(){
  var getdata= 0;
  $(".amnty").each(function() 
  {
    getdata += +$(this).val();
  });
  var getdata = getdata.toFixed(2);
  $("#ttlamnt").val(getdata);
}
function agst_amnt(){
var odrvl = $("#odrvl").val();
var agstprcnt = $("#agstprcnt").val();
 var dou=0;
  if(odrvl!='' && agstprcnt!='')
  {
    var agramnt=(odrvl*agstprcnt)/100;
    var agramnt = agramnt.toFixed(2);
    $("#agstamnt").val(agramnt);  
  }else{
    $("#agstamnt").val(dou);
  }
}
function col_dedtn_amnt(){
var odrvl = $("#odrvl").val();
var dedctnprcnt = $("#dedctnprcnt").val();
    var dou=0;
  if(odrvl!='' && dedctnprcnt!=''){
    var dedtnamnt=(odrvl*dedctnprcnt)/100;
    var dedtnamnt = dedtnamnt.toFixed(2);
    $("#dedctn").val(dedtnamnt);
    var colamnt=odrvl-dedtnamnt;
    var colamnt = colamnt.toFixed(2);
    $("#coltblamnt").val(colamnt); 
  }else{
    $("#dedctn").val(dou);
    $("#coltblamnt").val(dou);
  }
}
function colpercent(){
  var colgstprcnt = $("#colgstprcnt").val();
  var coltblamnt = $("#coltblamnt").val();
  var dou=0;
  if(colgstprcnt!='' && coltblamnt!=''){
    var coltnamnt=(colgstprcnt*coltblamnt)/100;
    var coltnamnt = coltnamnt.toFixed(2);
    $("#colgstamnt").val(coltnamnt);
    var agstamnt = $("#agstamnt").val();
    var coltnagramnt= +agstamnt + +coltnamnt;
    var coltnagramnt = coltnagramnt.toFixed(2);
    $("#colagramnt").val(coltnagramnt);
  }else{
    $("#colgstamnt").val(dou);
    $("#colagramnt").val(dou); 
  }
}
function percent(){
  var coltblamnt = $("#coltblamnt").val();
  var prcntg = $("#prcntg").val();
  var dou=0;
  if(coltblamnt!='' && prcntg!=''){
    var calutedamnt=(coltblamnt*prcntg)/100;
    var calutedamnt = calutedamnt.toFixed(2);
    $("#calcamnt").val(calutedamnt);
    totalcalctn();    
  }else{
    $("#calcamnt").val(dou);
  }
}
$("#odrvl").keyup(function(){
  agst_amnt();   //agreement amount
  col_dedtn_amnt(); // collective amount and deduction amount
  colpercent();    //collection amount change
  var coltblamnt = $("#coltblamnt").val();
  $(".persum").each(function()
  {
    var percnt = $(this).val();
    var totalcaltn=(coltblamnt*percnt)/100;
    var totalcaltn = totalcaltn.toFixed(2);
    $(this).closest('#append').find('.amnty').val(totalcaltn);
    //totlprcnt();
  });
  percent();     // only first percentage change
  totlprcnt();
});
$("#dedctnprcnt").keyup(function(){
  agst_amnt();
  col_dedtn_amnt();
  colpercent();
  var coltblamnt = $("#coltblamnt").val();
  $(".persum").each(function() 
  {
    var percnt = $(this).val();
    var totalcaltn=(coltblamnt*percnt)/100;
    var totalcaltn = totalcaltn.toFixed(2);
    $(this).closest('#append').find('.amnty').val(totalcaltn); 
    //totlprcnt();
  });
  percent();
  totlprcnt();
});
$("#agstprcnt").keyup(function(){
  agst_amnt();
  col_dedtn_amnt();
  colpercent();
  percent();
  totlprcnt();
});
$("#colgstprcnt").keyup(function(){
  agst_amnt();
  col_dedtn_amnt();
  colpercent();
  percent();
  totlprcnt();
});  

$("#prcntg").keyup(function(){
  agst_amnt();
  col_dedtn_amnt();
  colpercent();
  percent();
  totlprcnt();
});

// $("#pstn").change(function(){
//   var pstn = $("#pstn").val();
//   if( pstn != ''){
//     $.ajax(
//     {
//       url:"dolrpsnm.php",
//       data:{pstn:pstn},
//       type:'POST',
//       success:function(hulk)
//       {
//         var sd = $.trim(hulk);
//         $("#prsnnm").val(sd);
//       }
//     });
//   }
// });

</script>
<!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>        
    </body>
</html>