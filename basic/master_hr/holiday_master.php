<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['tsksbmt']))
{
    $year = mysqli_real_escape_string($con,$_POST['year']);
    $office_name = mysqli_real_escape_string($con,$_POST['office_name']);
    //$year = mysqli_escape_string($con,$_POST['year']);
    $unique = date("YmdHis");
    $current_date = date("Y-m-d H:i:s");
    $createdby =$_SESSION['ERP_SESS_ID'];
    $sql_insert = mysqli_query($con,"INSERT INTO hr_holidays(year,office,unique_id,created_on,created_by) VALUES('$year','$office_name','$unique','$current_date','$createdby')");

    if($sql_insert){
 
               $day = $_POST['day'];
               //print_r($day);
              
         foreach ($day as $key => $value) {
             $day1 = mysqli_real_escape_string($con,$_POST['day'][$key]);
             $t_date1 = mysqli_real_escape_string($con,$_POST['t_date'][$key]);//$t_date[$key];
             $program1 = mysqli_real_escape_string($con,$_POST['program'][$key]);

             $sql_insert1 =  mysqli_query($con,"INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$t_date1','$day1','$program1','$unique')");
            // echo "INSERT INTO hr_common_holidays(dated,day,program,unique_id) VALUES('$t_date1','$day1','$program1','$unique')";
         }      
                if($sql_insert1){
                    $msg = "Holidays master are Successfully Added";
                }
    }else {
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
       
        <title>Holiday Master: Suryam Group</title>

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

        $('#datetimepicker1').datetimepicker({format:'YYYY'});

    });



</script>
<script>

    $(function () {

        $('.date1').datetimepicker({format:'YYYY-MM-DD'});

    });



</script>

    </head>
    <script>
        $(document).ready(function(){
            var wrapper = $('.input_fields_wrap');
            var add_button = $('.add_field_button');
            var y = 1;

            $(add_button).click(function(a){
                a.preventDefault();
                //alert(y);
                 

                $(wrapper).append('<tr id="append"><td><div class="input-group" id="timepicker'+y+'" ><input type="text" class="form-control" name="t_date[]" id="t_dated'+y+'" data-id='+y+' autocomplete="off"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></td><td><input type="text" name="day[]" readonly id="day'+y+'" class="form-control"></td> <td><input type="text" name="program[]" id="program1" class="form-control" autocomplete="off"></td><td><button class="btn btn-danger btn-xs" id="remove_field">X</button></td></tr>');

                $('#timepicker'+y).datetimepicker({format:'YYYY-MM-DD'});

               
                $("#t_dated"+y).blur(function(){
                    var did = $(this).attr("data-id"); //data-id stored here
         var dates = $('#t_dated'+did).val();
         //alert(dates);
        //to calculate day
        var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        var d = new Date(dates);
         var dayName = days[d.getDay()];
 //alert(dayName);
         $('#day'+did).val(dayName);
    });

                y++;

            $(wrapper).on('click','#remove_field',function(e){
                e.preventDefault();
                $(this).closest('#append').remove();
            });
                                
                                  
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
                    <button onClick="window.location.href='attendance_master.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                </span> 
                                        
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>Holidays</b></h5></legend>    
                
                
<!-- Used For Auto Typing Search -->                
<script type="text/javascript">
  $(document).ready(function () {
      $('#proj').selectize({
          sortField: 'text'
      });
  });
</script>   
<!-- //Used For Auto Typing Search -->    
<script>
  $(document).ready(function(){
    $('#t_date').blur(function(){
        var a = $('#t_date').val();
        
        //to calculate day
        var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
var d = new Date(a);
var dayName = days[d.getDay()];
//alert(dayName);
$('#day').val(dayName);
    });
  });
</script>  

                        
                        <div class="col-lg-12">
                     <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Year</label>
                      <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" class="form-control" name="year" id="year" autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-calendar"></span>

                                    </span>

                                </div>
                    </div>
                  </div>
                        <script>
              $(document).ready(function(){
                  $('#year').blur(function(){
                    

                      yr = $(this).val();
                      //alert(yr);
                      if(yr != ''){
                          $.ajax({
                              url:'year_sunday.php',
                              data:{year:yr},
                              type:'POST',
                              success:function(bat){
                                  var sd = $.trim(bat);
                                  //$('#ss').html(sd);
                                  //alert(sd);
                                $('#sd').html(sd);
                              }

                          });
                      }
                  });

                  
              });
          </script>
           
                  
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
                      <label for="taskto"></label>
                <!-- <button  type="button" class="btn btn-primary btn-xs" style="font-weight: bold;" id="sd">Sundays</button>   -->
                  <div id="sd">
                    
                  </div>
                    </div>
                  </div>
                  </div>
                    
                </fieldset>
                    
                <div class="col-lg-12" id="ssp" style="margin-top: 20px;">
                        <fieldset><legend><h5><b>Common Holidays</b></h5></legend></fieldset>

                         <table class="table table-bordered" style="width: 70%">
                    <thead class="thead-dark"> 
                      <tr> 
                        
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Day</th>
                        <th style="text-align: center;">Program</th>
                        <th style="text-align: center;">ADD</th>
                      </tr>
                    </thead> 
                  <tbody class="input_fields_wrap">
                    <tr>
                        <td>
                             <div class='input-group date1'>

                                    <input type="text" class="form-control" name="t_date[]" id="t_date" required autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-calendar"></span>

                                    </span>

                                </div>
                        </td>
                        <td>
                            <input type="text" name="day[]" readonly id="day" class="form-control">
                        </td>
                        <td><input type="text" name="program[]" id="program" class="form-control" required autocomplete="off"></td>
                        <td><button class="btn btn-primary btn-xs add_field_button">+</button></td>
                    </tr>
                  </tbody>
              </table>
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
