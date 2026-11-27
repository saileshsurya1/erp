<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

 <?php 
if(isset($_POST['tsksbmt']))
{
    $year = mysqli_real_escape_string($con,$_POST['year']);
    $stared_from = mysqli_real_escape_string($con,$_POST['stared_from']);
    $type = mysqli_real_escape_string($con,$_POST['type']);
    $unique = date('YmdHis');
    $sql_insert = mysqli_query($con,"INSERT INTO hr_leave_master(year,strated_from,type,unique_id)VALUES('$year','$stared_from','$type','$unique')");

    if($sql_insert){
      if($type == 'office'){
        $per_month = mysqli_real_escape_string($con,$_POST['per_month']);
        $per_yr = mysqli_real_escape_string($con,$_POST['per_yr']);
         $sql_office = mysqli_query($con,"INSERT INTO hr_leave_office(per_month,per_year,unique_id)VALUES('$per_month','$per_yr','$unique')");
         $msg = "Data Has been inserted Successfully in Ofiice";
      }else{
          $from = $_POST['from'];
          foreach ($from as $key => $value) {
           $from1 = mysqli_real_escape_string($con,$_POST['from'][$key]);
           $to1 = mysqli_real_escape_string($con,$_POST['to'][$key]);
           $nm_days1 = mysqli_real_escape_string($con,$_POST['nm_days'][$key]);

           $sql_project = mysqli_query($con,"INSERT INTO hr_leave_project(frm,tto,no_of_days,unique_id)VALUES('$from1','$to1','$nm_days1','$unique')"); 
            $msg = "Data Has been inserted Successfully in Project";
          }
      }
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
       
        <title>Leave Master: Suryam Group</title>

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
// Form Validation
$(document).ready(function(){
  
$("#tsksbmt").click(function(){
var year = $('#year').val();
var start = $('#stared_from').val();
 var type = $('#type').val();
if(year == "")
{
  alert('Please Enter Year');
  $('#year').css('border','2px solid #ec1313');
  return false;
}
if(start == "")
{ 
  alert('Please Enter Leave Year');
  $('#year').css('border','2px solid #D3D3D3');
  $('#stared_from').css('border','2px solid #ec1313');
  return false;
}

if(type == ''){
  alert('Please Select Type');
   $('#year,#stared_from').css('border','2px solid #D3D3D3');
  $('#type').css('border','2px solid #ec1313');
  return false;
}
if(type == "office")
{
  var per_month = $('#per_month').val();
  var per_yr = $('#per_yr').val();
  if(per_month == ''){
    alert('Please Enter Per Month');
    $('#year,#stared_from').css('border','2px solid #D3D3D3');
    $('#per_month').css('border','2px solid #ec1313');
    return false;
  }



} else if( type == 'project'){
  $('#from0').prop('required',true);
  $('#to').prop('required',true);
  $('#nm_days').prop('required',true);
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
                        <h4 class="page-header">Leave Master</h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick="window.location.href='leave_master.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                </span> 
                                        
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>No. of Paid Leave Per Month</b></h5></legend>    
                   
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
                      <label for="taskto">Year</label>
                      <div class='input-group date' id='datetimepicker1'>

                                    <input type="text" class="form-control" name="year" id="year" autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-calendar"></span>

                                    </span>

                                </div>
                    </div>
                  </div>
                         
                     <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Leave Year From</label>
                      <div class='input-group date1'>

                                    <input type="text" class="form-control" name="stared_from" id="stared_from" autocomplete="off">

                                    <span class="input-group-addon">

                                        <span class="glyphicon glyphicon-calendar"></span>

                                    </span>

                                </div>
                    </div>
                  </div>
                  <input type="hidden" name="ss" id="ss0">
                   <div class="col-lg-3">
                            <div class="form-group">    
                              <label for="taskto">Type</label>
                              <select name="type" id="type" class="form-control">
                                  <option value="">SELECT TYPE</option>
                                  <option value="office">Office</option>
                                    <option value="project">Project</option>
  
                              </select>
                            </div>
                          </div>
                      </div>
                      <script>
                        $(document).ready(function(){
                          $('.new').hide();
                          $('.input_fields_wrap').hide();
                          $('#type').change(function(){
                              if($(this).val() == 'office'){
                               $('.new').show();
                               $('.input_fields_wrap').hide();
                               $('#per_month').keyup(function(){
                              var a = $(this).val();
                              if( a != ''){
                              var per_yr = a * 12;
                              $('#per_yr').val(per_yr);
                            }else{
                               $('#per_yr').val('');

                            }
                            });
                              }else if($(this).val() == 'project'){
                                 $('.input_fields_wrap').show();
                                 $('.new').hide();
                              }else{
                                 $('.input_fields_wrap').hide();
                                 $('.new').hide();
                              }
                          });
                          
                            
                        });
                      </script>
                      <script>
                        $(document).ready(function(){
                          var wrapper = $('.input_fields_wrap');
                          var add_button = $('.add_field_button');
                            var y = 1;
                            var x = 0;

                          $(add_button).click(function(a){
                            a.preventDefault();

                                 $('.am').each(function(){
                                 //$('.am').keyup(function(){
                                      var c = $(this).val();
                              var d = c - 1;
                              //alert(d);
                              $('#ss'+x).val(d);
                                
                                 // });                           
                              
                            //alert("hello");
                                                        
                            });
                         
                            $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-3"><div class="form-group"><label for="taskto">From</label><input type="text" class="form-control am" name="from[]" id="from'+y+'" data-id="'+y+'"autocomplete="off" required></div></div><div class="col-lg-3"><div class="form-group"><label for="taskto">To</label><input type="text" class="form-control mn" name="to[]" id="to'+y+'"  autocomplete="off" required></div></div><div class="col-lg-3"><div class="form-group"><label for="taskto">No of Days</label><input type="text" class="form-control" name="nm_days[]" id="nm_days" autocomplete="off" required></div> </div><div class="col-lg-3"><input type="hidden" name="ss" id="ss'+y+'"><button class="btn btn-danger btn-xs" id="remove_field">X</button></div></div>');
                            
                            var g = $('#ss'+x).val();
                            $('#to'+y).val(g);
                              
                         
                           
                       y++;
                        x++;
                            $(wrapper).on('click','#remove_field',function(e){
                                e.preventDefault();
                                $(this).closest('#append').remove();
                            });
                          });
                           $(document).on('keyup','.am', function(){
                          var h = $(this).val();
                           var m = h - 1;
                           var idd=$(this).data("id");
                           //alert(idd);
                           var u=idd+1;
                            
                              $('#to'+u).val(m);
                                 // $('#to'+z).val(n);

                          })
                        });
                      </script>
                      <div class="col-lg-12 new">   
                         <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Per Month</label>
                  
                          <input type="text" class="form-control" name="per_month" id="per_month" autocomplete="off">
                                
                    </div>
                  </div>
                    
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">Per Year</label>
                  
                          <input type="text" class="form-control" name="per_yr" id="per_yr" autocomplete="off" readonly>
                                
                    </div>
                  </div>   
                  </div>



                  <!-- start -->
                 
                    
                  
                  <!-- end here -->
                    <div class="col-lg-12 input_fields_wrap">
                    <div>   
                         <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">From</label>
                  
                          <input type="text" class="form-control am" name="from[]" id="from0" data-id="0" autocomplete="off">
                                
                    </div>
                  </div>
                    
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">To</label>
                  
                          <input type="text" class="form-control" name="to[]" id="to"  autocomplete="off">
                                
                    </div>
                  </div>   
                  <div class="col-lg-3">
                    <div class="form-group">    
                      <label for="taskto">No of Days</label>
                  
                          <input type="text" class="form-control" name="nm_days[]" id="nm_days" autocomplete="off">
                                
                    </div>
                  </div>  
                  <div class="col-lg-3">
                    <button class="btn btn-primary btn-xs add_field_button">+</button>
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
