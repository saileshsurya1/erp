<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
if(isset($_POST['tsksbmt']))
{
    $office_name = mysqli_real_escape_string($con,$_POST['office_name']);
    $t_date = mysqli_real_escape_string($con,$_POST['t_date']);
    $in_time = mysqli_real_escape_string($con,$_POST['in_time']);
    $out_time = mysqli_real_escape_string($con,$_POST['out_time']);
    $frm_time = mysqli_real_escape_string($con,$_POST['frm_time']);
    $to_time = mysqli_real_escape_string($con,$_POST['to_time']);
    $launch_time = mysqli_real_escape_string($con,$_POST['launch_time']);
    $sql_insert = mysqli_query($con,"INSERT INTO hr_timing(office,dated,in_time,out_time,from_time,to_time,launch_break)VALUES('$office_name','$t_date','$in_time','$out_time','$frm_time','$to_time','$launch_time')");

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
       
        <title>Timing Master: Suryam Group</title>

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

        $('.date').datetimepicker({format:'hh:mm A'});

    });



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
var in_time = $("#in_time").val();
var out_time = $("#out_time").val();
var frm_time = $("#frm_time").val();
var to_time = $("#to_time").val();
var office_name = $("#office_name").val();
// Checking for Blank Fields.

if(office_name ==''){
$('#office_name').css("border","2px solid #ec1313");
alert("Enter the Office");
$('#office_name').focus();
return false;
} 

if(t_date ==''){
  ('#office_name').css("border","2px solid #D3D3D3");
$('#t_date').css("border","2px solid #ec1313");
alert("Enter the Date");
$('#t_date').focus();
return false;
} 

if(in_time ==''){
    $('#t_date,#office_name').css("border","2px solid #D3D3D3");
    $('#in_time').css("border","2px solid #ec1313");
        alert("Enter Office in time");
        $('#in_time').focus();
        return false;
}

if(out_time ==''){
    $('#in_time,#t_date,#office_name').css("border","2px solid #D3D3D3");
    $('#out_time').css("border","2px solid #ec1313");
        alert("Enter Office Out time");
        $('#out_time').focus();
        return false;
}
if(frm_time ==''){
    $('#out_time,#in_time,#t_date,#office_name').css("border","2px solid #D3D3D3");
    $('#frm_time').css("border","2px solid #ec1313");
        alert("Enter Lunch in time");
        $('#frm_time').focus();
        return false;
}
if(to_time ==''){
    $('#frm_time,#out_time,#in_time,#t_date,#office_name').css("border","2px solid #D3D3D3");
    $('#to_time').css("border","2px solid #ec1313");
        alert("Enter Lunch Over time");
        $('#to_time').focus();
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
                        <h4 class="page-header">Attendance</h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick="window.location.href='timing_master.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                </span> 
                                        
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>Add Timing Of Office</b></h5></legend>    
                
                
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
          while($fetch_office = mysqli_fetch_object($sql)){?>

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
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Office In Time</label>
                      <div class='input-group date'>

                                    <input type="text" class="form-control" name="in_time" id="in_time" autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-time"></span>

                                    </span>

                                </div>
                    </div>
                  </div>
            

                      <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Office Out Time</label>
                      <div class='input-group date'>

                                    <input type="text" class="form-control" name="out_time" id="out_time" autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-time"></span>

                                    </span>

                                </div>
                    </div>
                  </div>  
                  </div>
                                      
                </fieldset>
                <script>
                  $(document).ready(function(){
                     //var tdate = $('#t_date').val();

                     $("#to_time,#frm_time").blur(function(){

                        var tdate = '<?php echo date('Y/m/d');?>';
                        //alert(tdate);
                        var frm_time = $('#frm_time').val();
                        var too_time = $('#to_time').val();
                        var timeStart = new Date(tdate+" "+frm_time);//'2021-01-03' '10:00 AM'
                        //alert(timeStart);

                    var timeEnd = new Date(tdate+" "+too_time);

                    var diff = parseInt((timeEnd - timeStart) / 60000); //dividing by seconds and milliseconds

                    var minutes = parseInt(diff % 60);
                    var hours = parseInt((diff - minutes) / 60);
                    //alert(hours+":"+ minutes);
                    var hm = hours+":"+ minutes;
                    //alert(hm);
                    if(frm_time != '' && too_time != ''){
                    $('#launch_time').val(hm);
                  }else{

                      $('#launch_time').val('');
                  }
                     });


                  });
                </script>
                 <fieldset>
                    <legend><h5><b>Add Timing For Lunch</b></h5></legend>      
                    <div class="col-lg-12">
                     
                      <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">From</label>
                      <div class='input-group date'>

                                    <input type="text" class="form-control" name="frm_time" id="frm_time" autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-time"></span>

                                    </span>

                                </div>
                    </div>
                  </div> 
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">To</label>
                      <div class='input-group date'>

                                    <input type="text" class="form-control" name="to_time" id="to_time" autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-time"></span>

                                    </span>

                                </div>
                    </div>
                  </div> 
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Lunch Break</label>
                      

                  <input type="text" class="form-control" name="launch_time" id="launch_time" autocomplete="off" readonly>

                    </div>
                  </div>    
                    </div>
                    </fieldset>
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
