<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['ownership'])){

$bike_no_id = $_POST['bike_no_id'];
$emp_id = $_POST['emp_id'];
$state_id = $_POST['state_id'];
$district_id = $_POST['district_id'];
$cost_center = mysqli_real_escape_string($con, $_POST['cost_center']);
$quality = $_POST['quality'];
$from_date =mysqli_real_escape_string($con, $_POST['from_date']);
$to_date = mysqli_real_escape_string($con, $_POST['to_date']);
$price = mysqli_real_escape_string($con, $_POST['price']);
$remarks = mysqli_real_escape_string($con, $_POST['remarks']);
$ownrshp = $_POST['ownrshp'];
$prty_name = mysqli_real_escape_string($con, $_POST['prty_name']);
$purpose = mysqli_real_escape_string($con, $_POST['purpose']);
$created_on = date('Y-m-d H:i:s');


$insqry = "INSERT INTO bike_ownership(bike_no_id,emp_id,state_id,district_id,cost_center,quality,from_date,to_date,price,remarks,ownrshp,prty_name,purpose,created_on,status)VALUES('$bike_no_id','$emp_id','$state_id','$district_id','$cost_center','$quality','$from_date','$to_date','$price','$remarks','$ownrshp','$prty_name','$purpose','$created_on','1')";

$sql=mysqli_query($con, $insqry);

if($sql){
    $msg= "Ownsership Assigned Successfully";
}
else{

  $msg = "Ownership Already Added";
}


}



 ?>
 <?php
if(isset($_POST['upownership'])){

$id = $_GET['id'];
$emp_id = $_POST['emp_id'];
$state_id = $_POST['state_id'];
$district_id = $_POST['district_id'];
$cost_center = mysqli_real_escape_string($con, $_POST['cost_center']);
$quality = $_POST['quality'];
$to_date = mysqli_real_escape_string($con, $_POST['to_date']);
$price = mysqli_real_escape_string($con, $_POST['price']);
$remarks = mysqli_real_escape_string($con, $_POST['remarks']);
$ownrshp = $_POST['ownrshp'];
$prty_name = mysqli_real_escape_string($con, $_POST['prty_name']);
$purpose = mysqli_real_escape_string($con, $_POST['purpose']);

$upsqry = mysqli_query($con, "UPDATE bike_ownership SET emp_id='$emp_id',state_id='$state_id',district_id='$district_id',cost_center='$cost_center',quality='$quality',to_date='$to_date',price='$price',remarks='$remarks', ownrshp='$ownrshp',prty_name='$prty_name',purpose='$purpose' WHERE id=".$id);

if($upsqry){

        $msg= "Ownsership Updated Successfully";
}
}

  ?>
 <?php
 if(isset($_GET['id'])){

    $id= $_GET['id'];
    $ftqry ="SELECT x.*,y.`fullname`,z.`sname`,a.`distname`,b.`bike_number` FROM `bike_ownership` x,`mstr_emp` y,`crmwtp_state` z,`crmwtp_district` a,`bike_details` b WHERE  x.`emp_id`=y.`id` AND x.`state_id`=z.`id` AND x.`district_id`=a.`id` AND x.`bike_no_id` = b.`id`  AND x.`status`='1' AND x.`id`=".$id;
    $fetch = mysqli_query($con, $ftqry);
    $result = mysqli_fetch_object($fetch);
 }




  ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Assign Ownership :" ;} ?> Suryam Group</title>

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
    $('#datetimepicker1,#datetimepicker2').datetimepicker({

      format:'YYYY-MM-DD',
    });
  });
</script>
<script>

  $(document).ready(function() {
    $("#bike_no_id").change(function() { 
      var bike = $(this).val();
      
      if(bike != "") {
        $.ajax({
          url:"check_owner.php",
          data:{bike_id:bike},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            var str = resp;
            var bykinfo = str.split("*");
           
            document.getElementById("bike_name").value = bykinfo[0];
            document.getElementById("engine_no").value = bykinfo[1];
            
           
            
            // alert(str);
          }
        });
      } 

    });
  });
</script>
<script> // New One
    $(document).ready(function() {
      $("#bike_no_id").change(function() { 
        var bikee = $(this).val();
      
        if(bikee != "") {
          $.ajax({
            url:"check_owner.php",
            data:{bikee_id:bikee},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
             

              var data = resp.split("-");
              $("#chk_byk").html(data[0]);
              if(data[1]==1) {
              document.getElementById("emp_id").disabled = true;
              document.getElementById("state_id").disabled = true;
              document.getElementById("district_id").disabled = true;
              
                            }
                            else
                            {
              document.getElementById("emp_id").disabled = false; 
               document.getElementById("state_id").disabled = false;
              document.getElementById("district_id").disabled = false;
                      
                            }
            }
          });
        } //else {
          //$("#gid").html("No records");
        //}
     });
    });
</script>
<script type="text/javascript">
     <?php if(!isset($_GET['id'])) {?>
  $(document).ready(function(){
    $("[id='ownrshp']").change(function(){
      if($(this).val()=="3rd Party"){

        $("#displaypurpose").show();

      }
      else {

        $("[id='prty_name']").val('');
        $("[id='purpose']").val('');
        $("#displaypurpose").hide();


      }
      });
  });
<?php } ?>
</script>
<script> // New One
    $(document).ready(function() {
      $("#emp_id").change(function() { 
        var prsn = $(this).val();
      
        if(prsn != "") {
          $.ajax({
            url:"check_owner.php",
            data:{prsn_id:prsn},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
             

              var data = resp.split("-");
              $("#chk_prsn").html(data[0]);
              if(data[1]==1) {
             
              document.getElementById("state_id").disabled = true;
              document.getElementById("district_id").disabled = true;
               document.getElementById("quality").disabled = true;
              
                            }
                            else
                            {
              
               document.getElementById("state_id").disabled = false;
              document.getElementById("district_id").disabled = false;
              document.getElementById("quality").disabled = false; 
                      
                            }
            }
          });
        } //else {
          //$("#gid").html("No records");
        //}
     });
    });
</script>

<script>
   $(document).ready(function(){
    $("#ownership").click(function(){

        var bike_no_id = $("#bike_no_id").val();
        var bike_name = $("#bike_name").val();
        var engine_no = $("#engine_no").val();
        var emp_id = $("#emp_id").val();
        var state_id = $("#state_id").val();
        var district_id = $("#district_id").val();
        var cost_center = $("#cost_center").val();
        var quality = $("#quality").val();
        var from_date = $("#from_date").val();
        var price = $("#price").val();
        var remarks = $("#remarks").val();
        var ownrshp = $("#ownrshp").val();

if (bike_no_id == ''){
$('#bike_no_id').css("border","2px solid #ec1313");
alert("Select Bike Number.");
$('#bike_no_id').focus();
return false;
}
else if (bike_name == '' ) {
$('#bike_no_id').css("border","1px solid #D3D3D3");

$('#bike_name').css("border","2px solid #ec1313");
alert("Enter Bike Name.");
$('#email_id').focus();
return false;
}
else if (engine_no == '' ) {
$('#bike_no_id,#bike_name').css("border","1px solid #D3D3D3");

$('#engine_no').css("border","2px solid #ec1313");
alert("Enter Engine No.");
$('#engine_no').focus();
return false;
}
else if (emp_id == '' ) {
$('#bike_no_id,#bike_name,#engine_no').css("border","1px solid #D3D3D3");

$('#emp_id').css("border","2px solid #ec1313");
alert("Select Person Handling.");
$('#emp_id').focus();
return false;
}
else if (state_id == '' ) {
$('#bike_no_id,#bike_name,#engine_no,#emp_id').css("border","1px solid #D3D3D3");

$('#state_id').css("border","2px solid #ec1313");
alert("Select State.");
$('#state_id').focus();
return false;
}
else if (district_id == '' ) {
$('#bike_no_id,#bike_name,#engine_no,#emp_id,#state_id').css("border","1px solid #D3D3D3");

$('#district_id').css("border","2px solid #ec1313");
alert("Select District.");
$('#district_id').focus();
return false;
}
else if (cost_center == '' ) {
$('#bike_no_id,#bike_name,#engine_no,#emp_id,#state_id,#district_id').css("border","1px solid #D3D3D3");

$('#cost_center').css("border","2px solid #ec1313");
alert("Enter Cost Center.");
$('#cost_center').focus();
return false;
}
else if (quality == '' ) {
$('#bike_no_id,#bike_name,#engine_no,#emp_id,#state_id,#district_id,#cost_center').css("border","1px solid #D3D3D3");

$('#quality').css("border","2px solid #ec1313");
alert("Select Quality.");
$('#quality').focus();
return false;
}
else if (from_date == '' ) {
$('#bike_no_id,#bike_name,#engine_no,#emp_id,#state_id,#district_id,#cost_center,#quality').css("border","1px solid #D3D3D3");

$('#from_date').css("border","2px solid #ec1313");
alert("Enter From Date.");
$('#from_date').focus();
return false;
}
else if (price == '' ) {
$('#bike_no_id,#bike_name,#engine_no,#emp_id,#state_id,#district_id,#cost_center,#quality,#from_date').css("border","1px solid #D3D3D3");

$('#price').css("border","2px solid #ec1313");
alert("Enter Price.");
$('#price').focus();
return false;
}
else if (remarks == '' ) {
$('#bike_no_id,#bike_name,#engine_no,#emp_id,#state_id,#district_id,#cost_center,#quality,#from_date,#price').css("border","1px solid #D3D3D3");

$('#remarks').css("border","2px solid #ec1313");
alert("Enter Remarks.");
$('#remarks').focus();
return false;
}
else if (( form.ownrshp[0].checked == false ) && ( form.ownrshp[1].checked == false ) && ( form.ownrshp[2].checked == false ) ) {
$('#bike_no_id,#bike_name,#engine_no,#emp_id,#state_id,#district_id,#cost_center,#quality,#from_date,#price,#remarks').css("border","1px solid #D3D3D3");

$('#ownrshp').css("border","2px solid #ec1313");
alert("Select Ownership.");
$('#ownrshp').focus();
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Assign Ownership :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                             <a href="mngownrshp.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>


                            <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bike_no_id">Vehicle Number</label>
                                    <select name="bike_no_id" id="bike_no_id" class="form-control">
                                        <?php 
                                        if(isset($_GET['id'])){

                                             echo '<option value="'.$result->bike_no_id.'">'.$result->bike_number.'</option>';
                                        }

                                        if(!isset($_GET['id'])) {?>
                                        <option value="">--Select--</option>
                                        <?php

                                        $bykqry=mysqli_query($con, "SELECT * FROM bike_details WHERE status='1'");
                                       while($bykft = mysqli_fetch_object($bykqry)){
                                         
                                        

                                        echo '<option value="'.$bykft->id.'">'.$bykft->bike_number.'</option>';

                                          }
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bike_name">Vehicle Name</label>
                                    <input type="text" name="bike_name" id="bike_name" class="form-control" value="" placeholder="Bike Name" autocomplete="off" readonly="">
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12"> <!-- for binding purpose -->
                            <b><p style="color: darkred;" id="chk_byk"></p></b>
                        </div>
                          <div class="col-lg-12">
                              <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="engine_no">Engine Number</label>
                                    <input type="text" name="engine_no" id="engine_no" class="form-control" value="" placeholder="Engine Number" autocomplete="off" readonly="">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="emp_id">Person Handling</label>
                                    <select name="emp_id" id="emp_id" class="form-control">
                                        <?php 
                                        if(isset($_GET['id'])){

                                             echo '<option value="'.$result->emp_id.'">'.$result->fullname.'</option>';
                                        }

                                        if(!isset($_GET['id'])) { ?>
                                        <option value="">--Select--</option>
                                        <?php

                                        $empqry=mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1'");
                                       while($empft = mysqli_fetch_object($empqry)){

                                        echo '<option value="'.$empft->id.'">'.$empft->fullname.'</option>';

                                          }
                                         }?>
                                    </select>
                                </div>
                            </div>

                          </div>
                          <div class="col-lg-12"> <!-- for binding purpose -->
                            <b><p style="color: darkred;" id="chk_prsn"></p></b>
                        </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="state_id">State</label>
                                    <select name="state_id" id="state_id"  class="form-control">
                                         <?php 
                                        if(isset($_GET['id'])){

                                             echo '<option value="'.$result->state_id.'">'.$result->sname.'</option>';
                                        }

                                         ?>
                                        
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT * FROM crmwtp_state WHERE status='1' ";
                                                $res = mysqli_query($con,$qry );
                                                while ($restat = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $restat->id .'">'. $restat->sname .'</option> ';
                                                }
                                            ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="district_id">District</label>
                                    <select name="district_id" id="district_id"  class="form-control">
                                      <?php
                                    
                                               if(isset($_GET['id'])){
                                                    echo '<option value="'. $result->district_id .'">'. $result->distname .'</option> ';
                                                }
                                            ?>
                                    
                                          <option value="">--Select--</option>
                                  
                                    </select>
                                </div>
                            </div>
                          </div>
                           <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="cost_center">Cost Center</label>
                                    <input type="text" name="cost_center" id="cost_center" placeholder="Cost Center" value="<?php if(isset($_GET['id'])){ echo $result->cost_center;} ?>"  class="form-control" autocomplete="off">
                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="quality">Quality</label>
                                    <select name="quality" id="quality"  class="form-control">
                                    <?php 
                                        if(isset($_GET['id'])){

                                             echo '<option value="'.$result->quality.'">'.$result->quality.'</option>';
                                        }

                                         ?>
                                          <option value="">--Select--</option>
                                          <option value="Good">Good</option>
                                          <option value="Bad">Bad</option>
                                  
                                    </select>
                                </div>
                            </div>

                            </div>
                          
             <div class="col-lg-12">
                        <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="from_date">From Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="from_date" id="from_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $result->from_date;} ?>" <?php if(isset($_GET['id'])){ echo 'readonly';} ?> class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="to_date">To Date</label>
                            <div class='input-group date' id='datetimepicker2'>
                                    <input type="text" name="to_date" id="to_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $result->to_date;} ?>"  class="form-control datepicker" autocomplete="off" <?php if(!isset($_GET['id'])) { echo 'readonly';} ?>>
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                                </div>
                            </div>
            </div>
            <div class="col-lg-12">
                              <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="price">Price</label>
                                     <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="price" id="price" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->price;} ?>" placeholder="Price" autocomplete="off" ></div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="remarks">Remarks</label>
                                     
                                    <textarea name="remarks" id="remarks" class="form-control" rows="3" autocomplete="off" placeholder="Remarks" ><?php if(isset($_GET['id'])){ echo $result->remarks;} ?></textarea>
                                </div>
                            </div>
            </div>
            <div class="col-lg-12">
                  
                    
                      <div class="col-lg-9">
                        <div class="form-group">
                          <label for="ownrshp">Ownership:</label><br>
                          <input type="radio" name="ownrshp" id="ownrshp" value="Surya International"<?php if(isset($_GET['id']) && $result->ownrshp == 'Surya International') { echo "checked"; } ?>> Surya International &nbsp; &nbsp;
                          <input type="radio" name="ownrshp" id="ownrshp" value="Suryam International" <?php if(isset($_GET['id']) && $result->ownrshp == 'Suryam International') { echo "checked"; } ?>> Suryam International &nbsp; &nbsp;
                          <input type="radio" name="ownrshp" id="ownrshp" value="3rd Party" <?php if(isset($_GET['id']) && $result->ownrshp == '3rd Party') { echo "checked"; } ?>> 3rd Party
                        </div>
                      </div>
            </div>
                <div class="col-lg-12" id="<?php if(isset($_GET['id'])) { echo 'displaypurpose1'; } else { echo 'displaypurpose'; } ?>" style="display: none;">
                       <div class="col-lg-6" >
                        <div class="form-group">
                          <label for="prty_name">3rd Party Name</label>
                          <input type="text" name="prty_name" id="prty_name" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->prty_name;} ?>" placeholder="3rd Party Name" autocomplete="off" style="resize: none;">
                        </div>
                      </div>
                      <div class="col-lg-6" >
                        <div class="form-group">
                          <label for="purpose">Purpose Of Ownership Not Transferred</label>
                          <textarea name="purpose" id="purpose" class="form-control" rows="2" placeholder="Purpose Of Ownership Not Transferred" autocomplete="off" style="resize: none;"><?php if(isset($_GET['id'])){ echo $result->purpose;} ?></textarea>
                        </div>
                      </div>
                  
                 
                    </div>
                                           
                        </fieldset>

                       <div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upownership"; } else { echo "ownership" ;} ?>" id="ownership"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                        </form>  
<script>
    
    $("#state_id").change(function() { 
        var state = $("#state_id").val();
        if(state != "") {
          $.ajax({
            url:"check_dist.php",
            data:{s_id:state},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#district_id").html(resp);
            }
          });
        } 
    });



</script>

<script>
           <?php if(isset($_GET['id'])) {?>
        $(document).ready(function() { 
      var bike = $("#bike_no_id").val();
      
      if(bike != "") {
        $.ajax({
          url:"check_owner.php",
          data:{bike_id:bike},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            var str = resp;
            var bykinfo = str.split("*");
           
            document.getElementById("bike_name").value = bykinfo[0];
            document.getElementById("engine_no").value = bykinfo[1];
            
           
            
            // alert(str);
          }
        });
      } 

    });
   <?php } ?>      
</script>


<script>
    <?php if(isset($_GET['id'])) {?>
      $(document).ready(function(){

<?php if($result->ownrshp=='3rd Party') { ?>
//alert('hhhh');
        $("#displaypurpose1").show();
    <?php  } ?>

    $("[id='ownrshp']").change(function(){
      if($(this).val()=="3rd Party"){
        
        $("[id='prty_name']").val('<?php echo $result->prty_name; ?>');
        $("[id='purpose']").val('<?php echo $result->purpose; ?>');
        $("#displaypurpose1").show();
      }
      else {
        
        $("[id='prty_name']").val('');
        $("[id='purpose']").val('');
        $("#displaypurpose1").hide();
      }
      });
  

  });
  
    <?php } ?>
</script>	 	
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
