<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 if(isset($_POST['bkedtls'])){

    $bike_name = mysqli_real_escape_string($con, $_POST['bike_name']);
    $bike_number = mysqli_real_escape_string($con, $_POST['bike_number']);
    $engine_number = mysqli_real_escape_string($con, $_POST['engine_number']);
    $created_on = date('Y-m-d H:i:s');
    $unique_id = rand(10000,99999);

$insqry = "INSERT INTO bike_details(bike_name,bike_number,engine_number,created_on,unique_id,status) VALUES('$bike_name','$bike_number','$engine_number','$created_on','$unique_id','1') ";
$sql = mysqli_query($con, $insqry);


if($sql){

     $paper = count($_POST['bike_paper']);
      for($i=0; $i<$paper; $i++){

     $bike_paper = $_POST['bike_paper'][$i];
     $expry_date = $_POST['expry_date'][$i];
     $exn = pathinfo($_FILES['bike_paper_pic']['name'][$i], PATHINFO_EXTENSION);
     $prdt_pic = time().rand(1000,9999).'.'.$exn;
     $pdtupl = move_uploaded_file($_FILES["bike_paper_pic"]["tmp_name"][$i], 'bike_paper_img/'.$prdt_pic);

     $img_qry = mysqli_query($con, "INSERT INTO bike_paper_image(bike_paper,bike_paper_pic,expry_date,unique_id,status)VALUES('$bike_paper','$prdt_pic','$expry_date','$unique_id','1')");

}
}

if($sql){

    $msg="Vehicle Details Added Successfully";
}
else{

  $msg = "Vehicle Details Already Exists";
}

 }


 ?>

 <?php
 if(isset($_POST['upbkedtls'])){
$id = $_GET['id'];
$bike_name = mysqli_real_escape_string($con, $_POST['bike_name']);
$bike_number = mysqli_real_escape_string($con, $_POST['bike_number']);
$engine_number = mysqli_real_escape_string($con, $_POST['engine_number']);

$upqry="UPDATE bike_details SET bike_name='$bike_name',bike_number='$bike_number',engine_number='$engine_number' WHERE id=".$id ;
$upsql = mysqli_query($con, $upqry);


if($upsql){

    $deleteqry1 =mysqli_query($con , "DELETE from `bike_paper_image` where `unique_id`='$_POST[unique_id]'");
    $paper = count($_POST['bike_paper']);
      for($i=0; $i<$paper; $i++){
        
     $unique_id = $_POST['unique_id'];
     $bike_paper = $_POST['bike_paper'][$i];
     $expry_date = $_POST['expry_date'][$i];
     if(isset($_POST['bike_paper_pic_u'][$i])!='' && $_FILES['bike_paper_pic']['name'][$i]== FALSE) //For File update with existing value
         {


              $prdt_pic = $_POST['bike_paper_pic_u'][$i]; // hidden value
         }
else{
     $exn = pathinfo($_FILES['bike_paper_pic']['name'][$i], PATHINFO_EXTENSION);
     $prdt_pic = time().rand(1000,9999).'.'.$exn;
     $pdtupl = move_uploaded_file($_FILES["bike_paper_pic"]["tmp_name"][$i], 'bike_paper_img/'.$prdt_pic);
}
     $img_qry = mysqli_query($con, "INSERT INTO bike_paper_image(bike_paper,bike_paper_pic,expry_date,unique_id,status)VALUES('$bike_paper','$prdt_pic','$expry_date','$unique_id','1')");

}
}

if($upsql){

    $msg = "Vehicle Details Updated Successfully";
}


 }



  ?>
 <?php
 if(isset($_GET['id'])){ //fetchqry

    $id = $_GET['id'];

    $ftqry = mysqli_query($con, "SELECT * FROM bike_details WHERE id=".$id);

    $result= mysqli_fetch_object($ftqry);
 }


  ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Vehicle Details :" ;} ?> Suryam Group</title>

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
<script type="text/javascript">
$(document).ready(function() {
    var max         = 10; 
    var wrap        = $(".input_fields_wrap"); 
    var add         = $(".add_field_button"); 
   
    var x = 1; 
    var y = 5;
    $(add).click(function(e){ 
        e.preventDefault();
        if(x < max){ 
            x++; 
            
           $(wrap).append('<div id="append" class="col-lg-12"> <div class="col-lg-3"> <div class="form-group"> <select name="bike_paper[]" id="bike_paper" class="form-control" required> <option value="">--Select--</option> <option value="RC">RC</option> <option value="Environment Certificate">Environment Certificate</option> <option value="Insurance">Insurance</option><option value="Others">Others</option> </select> </div></div><div class="col-lg-3"> <div class="form-group"> <input type="file" name="bike_paper_pic[]" id="bike_paper_pic" class="form-control" value="" autocomplete="off" required></div></div><div class="col-lg-3"> <div class="form-group"> <div class="input-group date" id="datetimepicker'+y+'"> <input type="text" name="expry_date[]" id="expry_date" class="form-control" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span> </div></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
          
        }

          $('#datetimepicker'+y).datetimepicker({ format:'YYYY-MM-DD',  });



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
        $("#bkedtls").click(function(){

            var bike_name = $("#bike_name").val();
            var bike_number = $("#bike_number").val();
            var engine_number = $("#engine_number").val();
            // var maint_card = $("#maint_card").val();
            <?php if(!isset($_GET['id'])) {?>
            var bike_paper = $("#bike_paper").val();
            var bike_paper_pic = $("#bike_paper_pic").val();
            <?php } ?>

if (bike_name == ''){
$('#bike_name').css("border","2px solid #ec1313");
alert("Enter Bike Name");
$('#bike_name').focus();
return false;
}
else if (bike_number == '' ) {
$('#bike_name').css("border","1px solid #D3D3D3");

$('#bike_number').css("border","2px solid #ec1313");
alert("Enter Bike Number");
$('#bike_number').focus();
return false;
}
else if (engine_number == '' ) {
$('#bike_name,#bike_number').css("border","1px solid #D3D3D3");

$('#engine_number').css("border","2px solid #ec1313");
alert("Enter Engine Number");
$('#engine_number').focus();
return false;
}
else if (bike_paper == '' ) {
$('#bike_name,#bike_number,#engine_number').css("border","1px solid #D3D3D3");

$('#bike_paper').css("border","2px solid #ec1313");
alert("Select Bike Paper");
$('#bike_paper').focus();
return false;
}
else if (bike_paper_pic == '' ) {
$('#bike_name,#bike_number,#engine_number,#bike_paper').css("border","1px solid #D3D3D3");

$('#bike_paper_pic').css("border","2px solid #ec1313");
alert("Upload Bike Paper Image");
$('#bike_paper_pic').focus();
return false;
}


else{
    return true;
}

        })

    })
    

</script>
<script type="text/javascript">
  $(document).ready(function(){
    $('#bike_paper_pic').change(function(){
      var fp = $("#bike_paper_pic");
      var lg = fp[0].files.length; // get length
      var items = fp[0].files;
      var fileSize = 0;
       
      if (lg > 0) {
        for (var i = 0; i < lg; i++) {
          fileSize = fileSize+items[i].size; // get file size
        }
        if(fileSize > 600000) {
          alert('Image size must not be more than 200 KB');
          $('#bike_paper_pic').val('');
        }
      }
    });
  });
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                       
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Vehicle Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                             <a href="mngbikedtls.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>

                            <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bike_name">Vehicle Name</label>
                                    <input type="text" name="bike_name" id="bike_name" class="form-control"  value="<?php if(isset($_GET['id'])) { echo $result->bike_name;} ?>"  placeholder="Vehicle Name" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bike_number">Vehicle Number</label>
                                    <input type="text" name="bike_number" id="bike_number" class="form-control" value="<?php if(isset($_GET['id'])) { echo $result->bike_number;} ?>" placeholder="Vehicle Number" autocomplete="off">
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="engine_number">Engine Number</label>
                                    <input type="text" name="engine_number" id="engine_number" class="form-control"  value="<?php if(isset($_GET['id'])) { echo $result->engine_number;} ?>"  placeholder="Engine Number" autocomplete="off">
                                </div>
                            </div>
                            <!-- <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="maint_card">Maintaince Card</label>
                                    <input type="text" name="maint_card" id="maint_card" class="form-control" value="" placeholder="Maintaince Card" autocomplete="off">
                                </div>
                            </div> -->
                          </div>
<div class="input_fields_wrap">                         
                          <div class="col-lg-12">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="bike_paper">Vehicle Paper</label>
                                   <?php if(!isset($_GET['id'])) {?>
                                   <select name="bike_paper[]" id="bike_paper"  class="form-control">
                                          
                                    <option value="">--Select--</option>
                                    <option value="RC">RC</option>
                                    <option value="Environment Certificate">Environment Certificate</option>
                                    <option value="Insurance">Insurance</option>
                                    <option value="Others">Others</option>
                                   
                                    </select>
                               <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                 <div class="form-group">
                                        <label for="bike_paper_pic">Documents</label>
                                        <?php if(!isset($_GET['id'])) {?>
                                        <input type="file" name="bike_paper_pic[]" id="bike_paper_pic" class="form-control"  value="" autocomplete="off">
                                              <?php } ?>
                             </div>
                            </div>

                            <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="oth_lett">Expiry Date</label>

                                        <?php if (!isset($_GET['id'])) {?>

                                        <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" name="expry_date[]" id="expry_date" class="form-control" placeholder="YYYY-MM-DD"  value= "" autocomplete="off">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          

                          </div>

                            <?php } ?>

                                               

                                         </div>

                                </div>
                            <div class="col-lg-3">
                                     <div class="form-group">
                                    <button class="btn btn-primary btn-xs add_field_button">+</button>
                                     </div>
                                    </div>
                    
</div>
<?php 
            if (isset($_GET['id'])) {
                                $benftqry=mysqli_query($con, "SELECT x.*,y.`unique_id` FROM bike_paper_image x, bike_details y WHERE y.`id`=$id AND y.`unique_id` = x.`unique_id` AND y.`status`='1'");
                     $l = 1;      
                           while($rebenft=mysqli_fetch_object($benftqry)) { 
                            ?>
                   <div id="append" class="col-lg-12">
                    <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
                    <div class="col-lg-3">
                        <div class="form-group">
                            <select name="bike_paper[]" id="bike_paper" class="form-control" >
                               <?php  if(isset($_GET['id']))
                                            {
                                                echo '<option value="'.$rebenft->bike_paper.'">'.$rebenft->bike_paper.'</option>';
                                            } 
                                ?>
                                <option value="">--Select--</option>
                                <option value="RC">RC</option>
                                <option value="Environment Certificate">Environment Certificate</option>
                                <option value="Registrationa Card">Registrationa Card</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <input type="file" name="bike_paper_pic[]" id="bike_paper_pic" class="form-control" value="" autocomplete="off" >
                             <?php
                                        if(isset($_GET['id'])){

                                        if($rebenft->bike_paper_pic!='')
                                                { 
                                                ?>
                                                <img src="<?php echo 'bike_paper_img/'.$rebenft->bike_paper_pic; ?>" height=120 width=150>
                                                <input type="hidden" name="bike_paper_pic_u[]" value="<?php echo $rebenft->bike_paper_pic; ?> "class= "form-control">
                                        <?php    }  } ?>
                        </div>
                    </div>
                    <div class="col-lg-3">              

                                    <div class="form-group">


                                        <div class='input-group date' id='datetimepicker2'>

                                    <input type="text" name="expry_date[]" id="expry_date" value="<?php echo $rebenft->expry_date; ?>" class="form-control" placeholder="YYYY-MM-DD"  value= "" autocomplete="off">

                                <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>

                                </span>

                          

                          </div>


                                               

                                         </div>

                                </div>
                     <?php if($l >1) {?>
                    <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                       <?php } ?>
                </div>
                     <?php $l++; }} ?>
</div>


                        </fieldset>

                        <div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upbkedtls"; } else { echo "bkedtls" ;} ?>" id="bkedtls"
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

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
