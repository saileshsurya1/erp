<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
if(isset($_POST['tsksbmt']))
{
    $office_name = mysqli_real_escape_string($con,$_POST['office_name']);
    $t_date = mysqli_real_escape_string($con,$_POST['t_date']);
    $l_cm1 = mysqli_real_escape_string($con,$_POST['l_cm1']);
    $l_cm2 = mysqli_real_escape_string($con,$_POST['l_cm2']);
    $l_cm3 = mysqli_real_escape_string($con,$_POST['l_cm3']);
    $l_cm4 = mysqli_real_escape_string($con,$_POST['l_cm4']);
    $er_lv1 = mysqli_real_escape_string($con,$_POST['er_lv1']);
    $er_lv2 = mysqli_real_escape_string($con,$_POST['er_lv2']);
    $er_lv3 = mysqli_real_escape_string($con,$_POST['er_lv3']);
    $er_lv4 = mysqli_real_escape_string($con,$_POST['er_lv4']);
    $sql_insert = mysqli_query($con,"INSERT INTO hr_late(office,dated,late_cm1,late_cm2,late_cm3,late_cm4,early_lv1,early_lv2,early_lv3,early_lv4)VALUES('$office_name','$t_date','$l_cm1','$l_cm2','$l_cm3','$l_cm4','$er_lv1','$er_lv2','$er_lv3','$er_lv4')");

    if($sql_insert){
      $msg = "Timing are Successfully Added";
    }else{
      $msg="Network Error... Kindly Try Again.";
    }

}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Late Coming: Suryam Group</title>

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
        <script src="../js/bootstrap.min.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
        
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

 <!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />        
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

        $('.date1').datetimepicker({format:'YYYY-MM-DD'});

    });



</script>

    </head>
  <script>
// Form Validation
$(document).ready(function(){
  
$("#tsksbmt").click(function(){
  
var t_date = $("#t_date").val();
var office_name = $("#office_name").val();
var l_cm1 = $("#l_cm1").val();
var l_cm2 = $("#l_cm2").val();// Checking for Blank Fields.
var l_cm3 = $("#l_cm3").val();
var l_cm4 = $("#l_cm4").val();

var er_lv1 = $("#er_lv1").val();
var er_lv2 = $("#er_lv2").val();// Checking for Blank Fields.
var er_lv3 = $("#er_lv3").val();
var er_lv4 = $("#er_lv4").val();

if(t_date ==''){
$('#office_name').css("border","2px solid #D3D3D3")
$('#t_date').css("border","2px solid #ec1313");
alert("Enter the Date");
$('#t_date').focus();
return false;
} 

if(office_name ==''){
    $('#t_date').css("border","2px solid #D3D3D3");
    $('#office_name').css("border","2px solid #ec1313");
        alert("Please Select Ofiice");
        $('#office_name').focus();
        return false;
}

if(l_cm1 ==''){
    $('#office_name,#t_date').css("border","2px solid #D3D3D3");
    $('#l_cm1').css("border","2px solid #ec1313");
        alert("Enter 1ST Attempt");
        $('#l_cm1').focus();
        return false;
}

if(l_cm2 ==''){
    $('#l_cm1,#office_name,#t_date').css("border","2px solid #D3D3D3");
    $('#l_cm2').css("border","2px solid #ec1313");
        alert("Enter 2ND Attempt");
        $('#l_cm2').focus();
        return false;
}
if(l_cm3 ==''){
    $('#l_cm1,#l_cm2,#office_name,#t_date').css("border","2px solid #D3D3D3");
    $('#l_cm3').css("border","2px solid #ec1313");
        alert("Enter 3RD Attempt");
        $('#l_cm3').focus();
        return false;
}
if(l_cm4 ==''){
    $('#l_cm1,#l_cm2,#l_cm3,#office_name,#t_date').css("border","2px solid #D3D3D3");
    $('#l_cm4').css("border","2px solid #ec1313");
        alert("Enter 4th Attempt");
        $('#l_cm4').focus();
        return false;
}
if(er_lv1 ==''){
    $('#l_cm1,#l_cm2,#l_cm3,#l_cm4,#office_name,#t_date').css("border","2px solid #D3D3D3");
    $('#er_lv1').css("border","2px solid #ec1313");
        alert("Enter 1ST Attempt");
        $('#er_lv1').focus();
        return false;
}
if(er_lv2 ==''){
    $('#l_cm1,#l_cm2,#l_cm3,#l_cm4,#er_lv1,#office_name,#t_date').css("border","2px solid #D3D3D3");
    $('#er_lv2').css("border","2px solid #ec1313");
        alert("Enter 2ND Attempt");
        $('#er_lv2').focus();
        return false;
}
if(er_lv3 ==''){
    $('#l_cm1,#l_cm2,#l_cm3,#l_cm4,#er_lv1,#er_lv2,#office_name,#t_date').css("border","2px solid #D3D3D3");
    $('#er_lv3').css("border","2px solid #ec1313");
        alert("Enter 3RD Attempt");
        $('#er_lv3').focus();
        return false;
}
if(er_lv4 ==''){
    $('#l_cm1,#l_cm2,#l_cm3,#l_cm4,#er_lv1,#er_lv2,#er_lv3,#office_name,#t_date').css("border","2px solid #D3D3D3");
    $('#er_lv4').css("border","2px solid #ec1313");
        alert("Enter 4TH Attempt");
        $('#er_lv4').focus();
        return false;
}
else {
  return true;
}

});
});

</script>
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
                        <h4 class="page-header">Late Coming and Early Leave</h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick="window.location.href='late_comming_master.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                </span> 
                                        
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                
                   
<!-- Used For Auto Typing Search -->                
  <script type="text/javascript">
    $(document).ready(function () {
        $('#proj').selectize({
            sortField: 'text'
        });
    });
  </script>   
<!-- //Used For Auto Typing Search -->  

                        <div class="col-lg-12">
                          <div class="col-lg-3">
                            <div class="form-group">    
                              <label for="taskto">Ofiice</label>
                              <select name="office_name" id="office_name" class="form-control">
                                  <option value="">SELECT OFFICE</option>
                                  <?php 
                                    $sql = mysqli_query($con,"SELECT lname,id FROM hr_location WHERE loc_type ='office' AND status ='1'");
                                    while($fetch_office = mysqli_fetch_object($sql)){ 
                                  ?>
                                    <option value="<?php echo $fetch_office->id;?>"><?php echo $fetch_office->lname;?></option>
                                  <?php } ?>
                              </select>
                            </div>
                          </div>
                     <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Date</label>
                      <div class='input-group date1'>

                                    <input type="text" class="form-control" name="t_date" id="t_date" autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-calendar"></span>

                                    </span>

                                </div>
                    </div>
                  </div>
                      </div>
                      <div class="col-lg-12">   
                        <fieldset>
                    <legend><h5><b>Late Coming</b></h5></legend>    
                      <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Late Coming  1st Attempt</label>
                     
                                    <input type="number" class="form-control" name="l_cm1" id="l_cm1" autocomplete="off" placeholder="Minutes">

                    </div>
                  </div>
                      <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Late Coming  2nd Attempt</label>

                                    <input type="number" class="form-control" name="l_cm2" id="l_cm2" autocomplete="off" placeholder="Minutes">                   
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Late Coming 3rd Attempt</label>
                     
                                    <input type="number" class="form-control" name="l_cm3" id="l_cm3" autocomplete="off" placeholder="Minutes">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Late Coming 4th Attempt</label>
                      
                                    <input type="number" class="form-control" name="l_cm4" id="l_cm4" autocomplete="off" placeholder="Minutes">
                    </div>
                  </div>
                  </fieldset>
                  </div>
                          
                <div class="col-lg-12">   
                        <fieldset>
                    <legend><h5><b>Early Leaving</b></h5></legend>    
                      <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Early Leaving  1st Attempt</label>
                    
                                    <input type="number" class="form-control" name="er_lv1" id="er_lv1" autocomplete="off" placeholder="Minutes" >              
                    </div>
                  </div>
                      <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Early Leaving  2nd Attempt</label>

                                    <input type="number" class="form-control" name="er_lv2" id="er_lv2" autocomplete="off" placeholder="Minutes">

                                  
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Early Leaving 3rd Attempt</label>
                     
                                    <input type="number" class="form-control" name="er_lv3" id="er_lv3" autocomplete="off" placeholder="Minutes">
                                   
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Early Leaving 4th Attempt</label>
                    
                                    <input type="number" class="form-control" name="er_lv4" id="er_lv4" autocomplete="off" placeholder="Minutes">                                   

                                </div>
                    </div>
                  </div>
                  </fieldset>
                  </div>
                <div class="col-lg-12">
                    <?php
                    if(isset($_POST['edit_id'])){}
                    ?>
                   <input type="submit" name="<?php if(isset($_GET['edit_id'])){echo "uptsksbmt";} else{echo "tsksbmt";}?>" id="tsksbmt"
                   value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                </div>                   
                    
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
