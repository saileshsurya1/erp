<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php');?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['enquiryinf'])){

     
    
    $sls_stg = $_GET['sls_stg'];
    

   if($sls_stg == 'DEAD ENQUIRY' || $sls_stg == 'FALSE ENQUIRY'  ) {
    $createdby_id = $_SESSION['ERP_SESS_ID'];
   
    $custmr_name = mysqli_real_escape_string($con, $_POST['custmr_name']);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id']);
    $state_id = $_POST['state_id'];
    $district_id = $_POST['district_id'];
    $locality_id = $_POST['locality_id'];
    $mob_no = mysqli_real_escape_string($con, $_POST['mob_no']);
    $place = mysqli_real_escape_string($con, $_POST['place']);
    $enqry_status = '4';
    $follow_date = date('Y-m-d H:i:s');
   $created_on = date('Y-m-d H:i:s');
    $unique_id = rand(100000,999999);

    $insqry = "INSERT INTO crmretail_enquiry(createdby_id,sls_stg,custmr_name,email_id,state_id,district_id,locality_id,mob_no,place,enqry_status,follow_date,created_on,unique_id,status)VALUES('$createdby_id','$sls_stg','$custmr_name','$email_id','$state_id','$district_id','$locality_id', '$mob_no','$place','$enqry_status','$follow_date','$created_on','$unique_id','1')";
    
  }
  else {
    $createdby_id = $_SESSION['ERP_SESS_ID'];

    $custmr_name = mysqli_real_escape_string($con, $_POST['custmr_name']);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id']);
    $state_id = $_POST['state_id'];
    $district_id = $_POST['district_id'];
    $locality_id = $_POST['locality_id'];
    $mob_no = mysqli_real_escape_string($con, $_POST['mob_no']);
    $place = mysqli_real_escape_string($con, $_POST['place']);
    $com_name = mysqli_real_escape_string($con, $_POST['com_name']);
    $gst_no = mysqli_real_escape_string($con, $_POST['gst_no']);
    $bill_address = mysqli_real_escape_string($con, $_POST['bill_address']);
    $ship_address = mysqli_real_escape_string($con, $_POST['ship_address']);
    $follow_date = $_POST['follow_date'];
    $enqry_status = '1';
    $mode_contact = mysqli_real_escape_string($con, $_POST['mode_contact']);
    $portal_name = mysqli_real_escape_string($con, $_POST['portal_name']);
    $final_price = mysqli_real_escape_string($con, $_POST['final_price']);
    $created_on = date('Y-m-d H:i:s');
    $unique_id = rand(100000,999999);
    $enqry_follwup_dt = date('Y-m-d H:i:s');
    $insqry = "INSERT INTO crmretail_enquiry(createdby_id,sls_stg,custmr_name,email_id,state_id,district_id,locality_id,mob_no,place,com_name,gst_no,bill_address,ship_address,follow_date,enqry_status,mode_contact,portal_name,final_price,created_on,unique_id,enqry_follwup_dt,status)VALUES('$createdby_id','$sls_stg','$custmr_name','$email_id','$state_id','$district_id','$locality_id', '$mob_no','$place','$com_name','$gst_no','$bill_address','$ship_address','$follow_date','$enqry_status','$mode_contact','$portal_name','$final_price','$created_on','$unique_id','$enqry_follwup_dt','1')";
  }
    

$sql = mysqli_query($con, $insqry);


if($sql){

    $feat = count($_POST['model_id']);
    for($i=0; $i<$feat; $i++){

         $prdct_id = $_POST['prdct_id'][$i];
         $sub_prdct_id = $_POST['sub_prdct_id'][$i];
        $model_id = $_POST['model_id'][$i];


        $featinsqry = mysqli_query($con, "INSERT INTO crmretail_enquiry_prdcts(prdct_id,sub_prdct_id,model_id,unique_id,status)VALUES('$prdct_id','$sub_prdct_id','$model_id','$unique_id','1')");
         }
}

if ($sql) {
  $msg = "Enquiry Added Successfully";
}
else{ 
$msg = "Enquiry Already Added";
}

}

 ?>

 <?php 
if(isset($_POST['upenquiryinf'])){

$id= $_GET['id'];
$custmr_name = mysqli_real_escape_string($con, $_POST['custmr_name']);
$email_id = mysqli_real_escape_string($con, $_POST['email_id']);
$mob_no = mysqli_real_escape_string($con, $_POST['mob_no']);
$place = mysqli_real_escape_string($con, $_POST['place']);
$com_name = mysqli_real_escape_string($con, $_POST['com_name']);
$gst_no = mysqli_real_escape_string($con, $_POST['gst_no']);
$bill_address = mysqli_real_escape_string($con, $_POST['bill_address']);
$ship_address = mysqli_real_escape_string($con, $_POST['ship_address']);
$final_price = mysqli_real_escape_string($con, $_POST['final_price']);
$locality_id = $_POST['locality_id'];

$upsql = mysqli_query($con, "UPDATE crmretail_enquiry SET custmr_name='$custmr_name',place='$place', email_id='$email_id',mob_no='$mob_no',com_name='$com_name',gst_no='$gst_no',bill_address='$bill_address',ship_address='$ship_address',final_price='$final_price',`locality_id`='$locality_id' WHERE id=".$id);
if($upsql){

    $deleteqry1 =mysqli_query($con , "DELETE from `crmretail_enquiry_prdcts` where `unique_id`='$_POST[unique_id]'");
     $feat = count($_POST['model_id']);
    for($i=0; $i<$feat; $i++){

        $prdct_id = $_POST['prdct_id'][$i];
         $sub_prdct_id = $_POST['sub_prdct_id'][$i];

        $model_id = $_POST['model_id'][$i];

         $unique_id = $_POST['unique_id'];

        $featinsqry = mysqli_query($con, "INSERT INTO crmretail_enquiry_prdcts(prdct_id,sub_prdct_id,model_id,unique_id,status)VALUES('$prdct_id','$sub_prdct_id','$model_id','$unique_id','1')");
         }
}
if($upsql){
     $msg = "Enquiry Updated Successfully";
}

}


 ?>

 <?php
 if(isset($_GET['id'])){ //fetch query
    $id = $_GET['id'];

    $ftqry = mysqli_query($con, "SELECT x.*,y.`sname`,z.`distname` FROM `crmretail_enquiry` x,`crmwtp_state` y,`crmwtp_district` z WHERE x.`state_id`=y.`id` AND x.`district_id`=z.`id` AND x.`status`= '1' AND x.`id`=".$id);
    $result = mysqli_fetch_object($ftqry);

 }



  ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Enquiry Details :" ;} ?> Suryam Group</title>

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

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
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
   $(function () {
    $('#datetimepicker1').datetimepicker({

      format:'YYYY-MM-DD',
    });
  });
</script>

<script type="text/javascript">
$(document).ready(function() {
    var max         = 50; 
    var wrap        = $(".input_fields_wrap"); 
    var add         = $(".add_field_button"); 
   
    var x = 1;
    var y = 100;
   
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append" class="col-lg-12"> <div class="col-lg-3"> <div class="form-group">  <select name="prdct_id[]" id="prdct_id'+y+'" data-id="'+y+'" class="form-control" required> <option value="">--Select--</option> <?php $prdctqry=mysqli_query($con, "SELECT * FROM crmretail_prdct_ctg WHERE status='1' "); while ($resdet=mysqli_fetch_object($prdctqry)){echo '<option value="'. $resdet->id .'">'. $resdet->prdct_name .'</option> ';}?> </select> </div></div><div class="col-lg-3"> <div class="form-group">  <select name="sub_prdct_id[]" id="sub_prdct_id'+y+'" data-id="'+y+'" class="form-control" required> <option value="">--Select--</option> </select> </div></div><div class="col-lg-4"> <div class="form-group">   <select name="model_id[]" id="model_id'+y+'" data-id="'+y+'" class="form-control" required> <option value="">--Select--</option> </select> </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
          
        }

        
    
    $("#prdct_id"+y).change(function() { 
       // alert (y);
        var did = $(this).attr("data-id");
        var prdct = $("#prdct_id"+did).val();
       // alert(prdct);
        if(prdct != "") {
          $.ajax({
            url:"check_districts.php",
            data:{prd_id:prdct},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_prdct_id"+did).html(resp);
             
            }
          });
        } 
    });

    
    $("#sub_prdct_id"+y).change(function() { 

      var did = $(this).attr("data-id");

        var sub = $("#sub_prdct_id"+did).val();
        if(sub != "") {
          $.ajax({
            url:"check_districts.php",
            data:{su_id:sub},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#model_id"+did).html(resp);
             
            }
          });
        } 
    });


        y++;
        
    });
   
    $(wrap).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('#append').remove(); x--;
    })
});
</script>
<script>

$(document).ready(function(){
$("#enquiryinf").click(function(){

var custmr_name = $("#custmr_name").val();
var state_id = $("#state_id").val();
var district_id = $("#district_id").val();
var mob_no = $("#mob_no").val();
var place = $("#place").val();
var prdct_id = $("#prdct_id").val();
var sub_prdct_id = $("#sub_prdct_id").val();
var model_id = $("#model_id").val();

if (custmr_name == ''){
$('#custmr_name').css("border","2px solid #ec1313");
alert("Enter Costumer Name.");
$('#custmr_name').focus();
return false;
}

else if (state_id == "" ) {
$('#custmr_name,#email_id').css("border","1px solid #D3D3D3");

$('#state_id').css("border","2px solid #ec1313");
alert("Select State.");
$('#state_id').focus();
return false;
}
else if (district_id == '' ) {
$('#custmr_name,#email_id,#state_id').css("border","1px solid #D3D3D3");

$('#district_id').css("border","2px solid #ec1313");
alert("Select District.");
$('#district_id').focus();
return false;
}
else if (mob_no == '' ) {
$('#custmr_name,#email_id,#state_id,#district_id').css("border","1px solid #D3D3D3");

$('#mob_no').css("border","2px solid #ec1313");
alert("Enter Mobile Number.");
$('#mob_no').focus();
return false;
}
else if (place == '' ) {
$('#custmr_name,#email_id,#state_id,#district_id,#mob_no').css("border","1px solid #D3D3D3");

$('#place').css("border","2px solid #ec1313");
alert("Enter Place.");
$('#place').focus();
return false;
}
else if (prdct_id == '' ) {
$('#custmr_name,#email_id,#state_id,#district_id,#mob_no,#place').css("border","1px solid #D3D3D3");

$('#prdct_id').css("border","2px solid #ec1313");
alert("Select Product Category.");
$('#prdct_id').focus();
return false;
}
else if (sub_prdct_id == '' ) {
$('#custmr_name,#email_id,#state_id,#district_id,#mob_no,#place,#prdct_id').css("border","1px solid #D3D3D3");

$('#sub_prdct_id').css("border","2px solid #ec1313");
alert("Select Sub Product Category.");
$('#sub_prdct_id').focus();
return false;
}
else if (model_id == '' ) {
$('#custmr_name,#email_id,#state_id,#district_id,#mob_no,#place,#prdct_id,#model_id').css("border","1px solid #D3D3D3");

$('#model_id').css("border","2px solid #ec1313");
alert("Select Model.");
$('#model_id').focus();
return false;
}

else{

    return true;
}

})
})
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                   <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Enquiry Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
                
                         <span style="float:right;">
                            <a href="mngenqry.php<?php if(isset($_GET['page'])){ echo '?page='.$_GET['page']; } ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                 </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                      <?php if(!isset($_GET['id'])) {?>   
<fieldset><legend><h5><b></b></h5></legend> 


 <div class="col-lg-12">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="mob_chck">Mobile No</label>
                                    <input type="text" name="mob_chck" id="mob_chck" class="form-control"  value=""  placeholder="Mobile No" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                  
                                    <button type="button"  id="chck" class="btn btn-success btn-xs" style="margin-top: 25px;">Check</button>
                                </div>
                            </div>
       
</div>
    <div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="mobbb"></p></b>

                        </div>

<script> // New One

    $(document).ready(function() {

      $("#chck").click(function() { 

        var mob = $("#mob_chck").val();

      

        if(mob != "") {

          $.ajax({

            url:"check_mobile_enq.php",

            data:{mobile:mob},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);
              //var data = resp.split("-");

              $("#mobbb").html(resp);
              
            }

          });

        } 
     });

    });

</script>     
</fieldset>
<?php } ?>
<fieldset><legend><h5><b>Basic:</b></h5></legend>

                            <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="custmr_name">Customer Name</label>
                                    <input type="text" name="custmr_name" id="custmr_name" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->custmr_name;} ?>"  placeholder="Customer Name" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="email_id">Email</label>
                                    <input type="email" name="email_id" id="email_id" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->email_id;} ?>" placeholder="Email" autocomplete="off">
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="state_id">State</label>
                                    <select name="state_id" id="state_id"  class="form-control">

                                        <?php 
                                           if(isset($_GET['id'])){
                                             echo '<option value="'. $result->state_id .'">'. $result->sname .'</option> ';
                                           }
                                         if(!isset($_GET['id'])){ ?> 
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT * FROM crmwtp_state WHERE status='1' ";
                                                $res = mysqli_query($con,$qry );
                                                while ($restat = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $restat->id .'">'. $restat->sname .'</option> ';
                                                }
                                           } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="district_id">District</label>
                                    <select name="district_id" id="district_id"  class="form-control">
                                    <?php 
                                           if(isset($_GET['id'])){
                                             echo '<option value="'. $result->district_id .'">'. $result->distname .'</option> ';
                                           }
                                         if(!isset($_GET['id'])) {?>
                                          <option value="">--Select--</option>
                                   <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="locality_id">Locality</label>
                                    <select name="locality_id" id="locality_id"  class="form-control">
                                    <?php 
                                           if(isset($_GET['id'])){
                                            echo '<option value="">--Select--</option>';
                                             $sql = "SELECT * from `crmretail_locality` where status='1' ";
                                              $res = mysqli_query($con, $sql);
                                              if(mysqli_num_rows($res) > 0) {
                                                
                                                while($row = mysqli_fetch_object($res)) {
                                                  $select='';
                                                  if($result->locality_id==$row->id)
                                                  {
                                                    $select='selected';
                                                  }

                                                  echo "<option value='".$row->id."'".$select.">".$row->localityname."</option>";
                                                }
                                              }
                                           }
                                         if(!isset($_GET['id'])) {?>
                                          <option value="">--Select--</option>
                                   <?php }?>
                                    </select>
                                </div>
                            </div>
                            
                          </div>
                          <div class="col-lg-12">
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="mob_no">Mobile No.</label>
                                    <input type="text" name="mob_no" id="mob_no" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->mob_no;} ?>"  placeholder="Mobile No." autocomplete="off">
                                </div>
                            </div> 
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="place">Place</label>
                                    <input type="text" name="place" id="place" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->place;} ?>"  placeholder="Place" autocomplete="off">
                                </div>
                            </div>

                          </div>
          <?php if(isset($_GET['sls_stg'])  &&  ($_GET['sls_stg'] == 'HOT' || $_GET['sls_stg'] == 'WARM')){ ?>    
                          <div class="col-lg-12">

                           
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="com_name">Company Name</label>
                                    <input type="text" name="com_name" id="com_name" class="form-control" value=""  placeholder="Company Name"   autocomplete="off">
                                </div>

                            </div> 
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="gst_no">GST No.</label>
                                    <input type="text" name="gst_no" id="gst_no" class="form-control" value=""  placeholder="GST No."  autocomplete="off">
                                </div>
                            </div> 

                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bill_address">Billing Address</label>
                                    
                                     <textarea name="bill_address" id="bill_address" class="form-control" rows="4" placeholder="Billing Address"  autocomplete="off"></textarea>
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="ship_address">Shipping Address</label>
                                    
                                     <textarea name="ship_address" id="ship_address" class="form-control" rows="4" placeholder="Shipping Address"  autocomplete="off"></textarea>
                                </div>
                            </div>
                             
                            

                          </div>
                          <?php }?>
                          <?php if(isset($_GET['id']))
                                                     { ?>    
                          <div class="col-lg-12">

                           
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="com_name">Company Name</label>
                                    <input type="text" name="com_name" id="com_name" class="form-control" value="<?php  echo $result->com_name; ?>"  placeholder="Company Name"   autocomplete="off">
                                </div>

                            </div> 
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="gst_no">GST No.</label>
                                    <input type="text" name="gst_no" id="gst_no" class="form-control" value="<?php  echo $result->gst_no; ?>"  placeholder="GST No."  autocomplete="off">
                                </div>
                            </div> 

                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bill_address">Billing Address</label>
                                    
                                     <textarea name="bill_address" id="bill_address" class="form-control" rows="4" placeholder="Billing Address"  autocomplete="off"><?php  echo $result->bill_address;  ?></textarea>
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="ship_address">Shipping Address</label>
                                    
                                     <textarea name="ship_address" id="ship_address" class="form-control" rows="4" placeholder="Shipping Address"  autocomplete="off"><?php  echo $result->ship_address;  ?></textarea>
                                </div>
                            </div>
                             
                            

                          </div>
                          <?php }?>
                          </fieldset>
                           <fieldset><legend><h5><b>Product Info:</b></h5></legend>
<div class="input_fields_wrap">     
                           <div class="col-lg-12">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="prdct_id">Segment</label>
                                    <?php if(!isset($_GET['id'])) {?>
                                    
                                    <select name="prdct_id[]" id="prdct_id"  class="form-control">
                                           
                                    <option value="">--Select--</option>
                                     <?php
                                                $prdctqry = mysqli_query($con, "SELECT * FROM crmretail_prdct_ctg WHERE status='1' ");
                                               
                                                while ($resdet = mysqli_fetch_object($prdctqry))
                                                {
                                                    echo '<option value="'. $resdet->id .'">'. $resdet->prdct_name .'</option> ';
                                                }
                                            ?>
                                    </select>
                                <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="sub_prdct_id">Product Category</label>
                                     <?php if(!isset($_GET['id'])) {?>
                                    <select name="sub_prdct_id[]" id="sub_prdct_id"  class="form-control">
                                           
                                    <option value="">--Select--</option>
                                     
                                    </select>
                                <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="model_id">Model Name</label>
                                    <?php if(!isset($_GET['id'])) {?>
                                    <select name="model_id[]" id="model_id"  class="form-control">
                                           
                                    <option value="">--Select--</option>
                                   
                                    </select><?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_field_button">+</button>
                                     </div>
                            </div>
                               
                           </div>
                           <!-- <div class="col-lg-12" id ="add"> --> <!-- for binding -->
                            <?php 
if (isset($_GET['id'])) {
                                $ftcqry=mysqli_query($con, "SELECT x.*,y.`unique_id`,z.`model_name`,a.`prdct_name`,b.`sub_prdct_nme` FROM crmretail_enquiry_prdcts x, crmretail_enquiry y,crmretail_product_details z,`crmretail_prdct_ctg` a,`crmretail_subprdct` b WHERE x.`model_id`=z.`id`  AND y.`id`=$id AND y.`unique_id` = x.`unique_id` AND x.`status`='1' AND x.`prdct_id`=a.`id` AND x.`sub_prdct_id`=b.`id` order by x.`id` ASC");
                     $k = 1;   
                     $l = 199;   
                           while($req=mysqli_fetch_object($ftcqry)) {   ?>

<script>
   $(document).ready(function() { 
    $("#prdct_id<?php echo $l;?>").change(function() { 
	//alert('hi');
        var prdct = $("#prdct_id<?php echo $l;?>").val();
        if(prdct != "") {
          $.ajax({
            url:"check_districts.php",
            data:{prd_id:prdct},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_prdct_id<?php echo $l;?>").html(resp);
             
            }
          });
        } 
    });
	});
</script>

<script>
    $(document).ready(function() { 
    $("#sub_prdct_id<?php echo $l;?>").change(function() { 
        var sub = $("#sub_prdct_id<?php echo $l;?>").val();
        if(sub != "") {
          $.ajax({
            url:"check_districts.php",
            data:{su_id:sub},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#model_id<?php echo $l;?>").html(resp);
             
            }
          });
        } 
    });
	});
</script>		

	   

  <div id="append" class="col-lg-12">
    <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id ?>">
<div class="col-lg-3">
    <div class="form-group">
       
		 <select name="prdct_id[]"  <?php if($k > 1) { echo 'id="prdct_id'.$l.'"'; } else { echo 'id="prdct_id"'; } ?> class="form-control">
            <?php
                 

                    echo '<option value="'.$req->prdct_id.'">'.$req->prdct_name .'</option>';
                 
             ?>
            <option value="">--Select--</option>
            <?php $prdctqry=mysqli_query($con, "SELECT * FROM crmretail_prdct_ctg WHERE status='1' "); while ($resdet=mysqli_fetch_object($prdctqry)){echo '<option value="'. $resdet->id .'">'. $resdet->prdct_name .'</option> ';}?>
        </select>
    </div>
</div>
<div class="col-lg-3">
    <div class="form-group">
        <select name="sub_prdct_id[]" <?php if($k > 1) { echo 'id="sub_prdct_id'.$l.'"'; } else { echo 'id="sub_prdct_id"'; } ?> class="form-control">
            <?php
                 

                    echo '<option value="'.$req->sub_prdct_id.'">'.$req->sub_prdct_nme .'</option>';
                 
             ?>
            <option value="">--Select--</option>
        </select>
    </div>
</div>
<div class="col-lg-4">
    <div class="form-group">
        <select name="model_id[]" <?php if($k > 1) { echo 'id="model_id'.$l.'"'; } else { echo 'id="model_id"'; } ?>  class="form-control">
            <?php
                 

                    echo '<option value="'.$req->model_id.'">'.$req->model_name .'</option>';
                 
             ?>
            <option value="">--Select--</option>
        </select>
    </div>
</div>
    <?php if($k > 1) { ?> 
    <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
    <?php } ?>
</div>
 <?php $k++; $l++; } } ?>
                               
 </div> 
                       </fieldset>
<?php if(isset($_GET['sls_stg'])  &&  ($_GET['sls_stg'] == 'HOT' || $_GET['sls_stg'] == 'WARM')){ ?>                       
                       <fieldset><legend><h5><b>Follow Up:</b></h5></legend>
<div class="col-lg-12">
                        <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="follow_date">Follow Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="follow_date" id="follow_date" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off" required>
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="mode_contact">Mode Of Contact</label>
                                    <select name="mode_contact" id="mode_contact"  class="form-control" required>
                                         
                                    <option value="">--Select--</option>
                                    <option value="Call">Call</option>
                                    <option value="Email">Email</option>
                                    <option value="Online Chat">Online Chat</option>
                                    <option value="Message">Message</option>
                                    
                                    </select>
                                </div>
                            </div>
</div>
                     <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="portal_name">Where I Get?</label>
                                    <input type="text" name="portal_name" id="portal_name" class="form-control"  value=""  placeholder="Eg. India Mart, Just Dial" required autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="final_price">Final Price</label>
                                    <input type="text" name="final_price" id="final_price" class="form-control"  value=""  placeholder="Final Price"  autocomplete="off">
                                </div>
                            </div>
                           
                          </div>
                       </fieldset>
<?php } ?>

<?php if(isset($_GET['id'])){ ?>                       
                       <fieldset><legend><h5><b>Follow Up:</b></h5></legend>
<div class="col-lg-12">
                        <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="follow_date">Follow Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="follow_date" id="follow_date" placeholder="YYYY-MM-DD" value="<?php  echo $result->follow_date; ?>" class="form-control datepicker" autocomplete="off" readonly>
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="mode_contact">Mode Of Contact</label>
                                    <select name="mode_contact" id="mode_contact"  class="form-control" >
                                         <?php 
                                           
                                             echo '<option value="'. $result->mode_contact .'">'. $result->mode_contact .'</option> ';
                                           
                                          ?>
                                    </select>
                                </div>
                            </div>
</div>
                     <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="portal_name">Where I Get?</label>
                                    <input type="text" name="portal_name" id="portal_name" class="form-control"  value="<?php  echo $result->portal_name; ?>"  placeholder="Eg. India Mart, Just Dial" readonly autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="final_price">Final Price</label>
                                    <input type="text" name="final_price" id="final_price" class="form-control"  value="<?php  echo $result->final_price; ?>"  placeholder="Final Price"  autocomplete="off">
                                </div>
                            </div>
                           
                          </div>
                       </fieldset>
<?php } ?>
                       <div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upenquiryinf"; } else { echo "enquiryinf" ;} ?>" id="enquiryinf"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>

                        
                    </form>   
					
				
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
<script>
    
    $("#state_id").change(function() { 
        var state = $("#state_id").val();
        if(state != "") {
          $.ajax({
            url:"check_districts.php",
            data:{s_id:state},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#district_id").html(resp);
            }
          });
        } 
    });
    $("#district_id").change(function() { 
        var district_id = $("#district_id").val();
        if(district_id != "") {
          $.ajax({
            url:"check_locality.php",
            data:{l_id:district_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#locality_id").html(resp);
            }
          });
        } 
    });
</script>

<script>
    
    $("#prdct_id").change(function() { 
        var prdct = $("#prdct_id").val();
        if(prdct != "") {
          $.ajax({
            url:"check_districts.php",
            data:{prd_id:prdct},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_prdct_id").html(resp);
             
            }
          });
        } 
    });
</script>

<script>
    
    $("#sub_prdct_id").change(function() { 
        var sub = $("#sub_prdct_id").val();
        if(sub != "") {
          $.ajax({
            url:"check_districts.php",
            data:{su_id:sub},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#model_id").html(resp);
             
            }
          });
        } 
    });
</script>



        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
