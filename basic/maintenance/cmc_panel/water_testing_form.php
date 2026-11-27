<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php error_reporting(0); ?>
<?php if(isset($_GET['unique']))
{
    $unique = $_GET['unique'];
    $project = $_GET['p_id'];
    $unit = $_GET['unit'];
    $schedule_date = $_GET['schedule_date'];
   // $schedule_date = '2021-04-05';

    if(isset($_POST['unitsbmt']))
    {
      $date = $_POST['d1'];
      $standard_value = $_POST['standard_v'];
      $total_unit = $_POST['t_unit'];
      $unit_no = $_POST['unit_no'];
      $raw_water_value = mysqli_real_escape_string($con,$_POST['raw_water_value']);
      $treated_water_value = mysqli_real_escape_string($con,$_POST['treated_water_value']);
      $sample_no = mysqli_real_escape_string($con,$_POST['sample_no']);
      $test_status = $_POST['test_status'];
      //$issue = $_POST['issue'];
      if($test_status == 'Issue')
      {
        $issue = $_POST['issue'];
      }
      else{
        $issue = '';
      }
     

      $updated_by = $_SESSION['ERP_SESS_ID'];
      $current_date = date('Y-m-d');
      $total = count($_FILES['photo']['name']);
      for( $x=0 ; $x < $total ; $x++ )
       {
        $fname8 = pathinfo($_FILES['photo']['name'][$x], PATHINFO_FILENAME);
$exn8 = pathinfo($_FILES['photo']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['photo']['name'][$x]=='') // Returns Filename without extention  a)
{ 
  $docs8 =  '';
 }
else
{
  $docs8 = $fname8.'-'.time().'.'.$exn8;
}

$target = "testingwater_update/";
$target = $target . $docs8;
$pic=($_FILES['photo']['name'][$x]);
if(move_uploaded_file($_FILES['photo']['tmp_name'][$x], $target)) {
    //Tells you if its all ok
    echo "The file ". basename( $_FILES['photo']['name'][$x]). " has been uploaded, and your information has been added to the directory";
} else {
    //Gives and error if its not
    echo "Sorry, there was a problem uploading your file.";
}
//  
$filepath[]= $docs8;

// $file_uopload = mysqli_query($con,"INSERT INTO `main_prj_details` (`comp_cert`) VALUES ('$docs8')");
   }
// print_r($filepath);
$file_name = implode(",",$filepath);

// echo"INSERT INTO `main_test_report`(`scedule_date`,`date`,`standard_val`,`updated_by`,`unit_no`,`raw_water_value`,`treated_water_value`,`sample_no`, `testing_photo`,`testing_status`,`issue`,`unique_id`,`status`,`present_date`) VALUES ('$schedule_date','$date','$standard_value','$updated_by','$unit_no','$raw_water_value','$treated_water_value','$sample_no','$file_name','$test_status','$issue','$unique','1','$current_date')";exit;
 $backwash_update = mysqli_query($con,"INSERT INTO `main_test_report`(`scedule_date`,`date`,`standard_val`,`updated_by`,`unit_no`,`raw_water_value`,`treated_water_value`,`sample_no`, `testing_photo`,`testing_status`,`issue`,`unique_id`,`status`,`present_date`) VALUES ('$schedule_date','$date','$standard_value','$updated_by','$unit_no','$raw_water_value','$treated_water_value','$sample_no','$file_name','$test_status','$issue','$unique','1','$current_date')");
         $last_id = mysqli_insert_id($con);

  if($test_status == 'Issue')
 {
 $id = mysqli_insert_id($con);
 $action_taken = '';


 $issue_update = mysqli_query($con,"INSERT INTO `main_issue` (`unique_id`,`scedule_date`,`issue`,`updated_by` ,`status`, `issue_date`,`present_date`) VALUES ('$unique','$schedule_date','$issue','$updated_by','1','$current_date','$current_date')");
}

if($backwash_update){
      $msg="Water Testing is success";
      header("Location: water_testing_form.php?msg=$msg&unique=$unique&unit=$unit&schedule_date=$schedule_date");

  }
  else {
       $msgel="Unsuccessfull in handover...retry again";
}
    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.`id`='$updated_by' UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1'AND y.`id`='$updated_by')");
     $rows = mysqli_fetch_object($ftchmstrdata);
     $get_data=$rows->dept_head;
$epf=mysqli_query($con, "SELECT created_by FROM `main_test` WHERE project_id='$project' AND   unique_id='$unique' ");
$epfo=mysqli_fetch_object($epf);
 $createdby=$epfo->created_by;
 $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project);
  $efq=mysqli_fetch_object($eq);
  $prj_name=$efq->pname;
 $frstapprvr = $createdby.",".$get_data;
   $status_type = "Added";
   $notmsg = "Testing Report Of Unit Number " . $unit_no . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for " . $prj_name;
     sendWfnotification($con,$notmsg,$last_id,"CMC Testing Update",$unit_no,"",$frstapprvr,"maintenance/cmc_panel/testing_scedule.php",$updated_by);
      }
      
    ?>
    
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>CMC Testing Update : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        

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
<!-- <script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <link href="../../css/startmin.css" rel="stylesheet">
        <!-- // -->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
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
      <div id="page-wrapper">
         <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Testing Water</h4>
                <span><button onClick='javascript:location.href="testing_scedule.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                  </span>
                  <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                         
              </div>
                    <!-- /.col-lg-12 -->
          </div>
         
         
          <div class="row">
           
           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                    <div class="col-lg-12">
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="s_date">Schedule Date:</label>

                  <input type="text" name="s_d" id="s_d" class= "form-control"value="<?php echo $_GET['schedule_date']; ?>" readonly>
                        </div>
                      </div>
                     <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="date">Date:</label>

                  <input type="text" name="d1" id="d1" class= "form-control"value="<?php echo date('Y-m-d'); ?>" readonly>
                      
                            </div>

                        </div> 
                        
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="standard_v">Standard Value:</label>

                  <input type="text" name="standard_v" id="standard_v" class= "form-control" readonly>
                      
                            </div>

                        </div>
                        <div class="col-lg-3">
                        <div class="form-group">
                          <label for="t_unit">Total Unit:</label>

                  <input type="text" name="t_unit" id="t_unit" class= "form-control"value="<?php echo $_GET['unit']; ?>" readonly>
                        </div>
                      </div>
                      <?php
                      $query = mysqli_query($con,"SELECT COUNT(*) as `num` from `main_test_report` where `status`='1' AND `unique_id` ='$unique'AND `scedule_date`='$schedule_date'");
                      $fetch_num = mysqli_fetch_object($query);
                      $total = $fetch_num->num;
                      ?>
                       <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="unit_tested">Unit Tested:</label>

                  <input type="text" name="unit_tested" id="unit_tested" class= "form-control" value="<?php if($total != '0'){ echo $total;}else echo "0"; ?>" readonly>
                      
                            </div>

                        </div>
                        <?php
                        $unit_tested = mysqli_query($con,"SELECT * from `main_test_report` where `status`='1' AND `unique_id` ='$unique'AND `scedule_date`='$schedule_date'");
                        $unit_array = array();

                        while($fetch_testedunit = mysqli_fetch_object($unit_tested))
                        {
                          $unit_array[] = $fetch_testedunit->unit_no;
                        }
                        ?>
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="unit_no">Unit No:</label>

                 <select name="unit_no" id="unit_no" class="form-control">
                  <option value="">--SELECT TEST NUMBER---</option>
                   <?php
                   $total = $_GET['unit'];
                   if(!empty($unit_array))
                   {
                   foreach ($unit_array as $value) {
                   
                   for($i=1; $i<=$total; $i++)
                   {
                    if($i != $value)
                    {
                    ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php
                  } 
                   }
                 }
               }else{
                for($i=1; $i<=$total; $i++)
                   {
                    
                    ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php
                  
                   }

               }
                   ?>
                 </select>
                      
                            </div>

                        </div>
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="raw_water_value">Raw Water Value:</label>

                  <input type="text" name="raw_water_value" id="raw_water_value" class= "form-control" autocomplete="off" >
                      
                            </div>

                        </div>
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="treated_water_value">Treated Water Value:</label>

                  <input type="text" name="treated_water_value" id="treated_water_value" class= "form-control" autocomplete="off" >
                      
                            </div>

                        </div>
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="sample_no">Sample no:</label>

                  <input type="text" name="sample_no" id="sample_no" class= "form-control" autocomplete="off" >
                      
                            </div>

                        </div>
                    <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="photo"> Testing Photo:</label>

                  <input type="file" name="photo[]" id="photo" class="form-control attach" autocomplete="off" multiple>
                      
                            </div>

                        </div>
                            <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="test_status">Test Status:</label>

                 <select name="test_status" id="test_status" class="form-control">
                  <option value="">--SELECT STATUS--</option>
                   <option value="OK">OK</option>
                   <option value="Issue">Issue Raised</option>
                 </select>
                      
                            </div>

                        </div>
                       
                          

                    </div>
                    <div class="col-lg-12">
                    <div class="col-lg-3">
                            <div id="issue_upload"></div>
                         
                        </div>
                        </div>

            
            <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
            </div>
            
         </form>
         </div>
         </div>   
         <script type="text/javascript">
          $(document).ready(function() {
            $("#test_status").change(function() {
               var issue = $("#test_status").val();
               if(issue == 'Issue')
               {
              $.post( "test_issue.php", function( data ) {
 
             $( "#issue_upload" ).html( data );
              });
            }
            else{
              $( "#issue_upload" ).html(''); 
            }
            });
        });
         </script>  
         <script type="text/javascript">
           $(document).ready(function() {
            $("#unit_no").change(function() {
            var total_unit = $('#t_unit').val();

            var test_unit = $('#unit_tested').val();

            if(total_unit == test_unit)
            {
              $("#unit_no").prop('disabled', 'disabled');
              $("#raw_water_value").prop('disabled', 'disabled');
              $("#treated_water_value").prop('disabled', 'disabled');
              $("#sample_no").prop('disabled', 'disabled');
              $("#photo").prop('disabled', 'disabled');
              $("#test_status").prop('disabled', 'disabled');
              $("#unitsbmt").hide();
            }
            // else{
            //   $("#unit_no").prop('disabled', false);
            //   $("#raw_water_value").prop('disabled', 'disabled');
            //   $("#treated_water_value").prop('disabled', 'disabled');
            //   $("#sample_no").prop('disabled', 'disabled');
            //   $("#photo").prop('disabled', 'disabled');
            //   $("#test_status").prop('disabled', 'disabled');
            //   $("#unitsbmt").hide();
            // }
          });
           });
         </script>
 <script type="text/javascript">
  $(document).ready(function(){

  $("#unitsbmt").click(function(){
   
var unit = $("#unit_no").val();
var raw_water_value = $("#raw_water_value").val();
var treated_water_value = $("#treated_water_value").val();
var sample_no = $("#sample_no").val();

var pic = $("#photo").val();

var test_status = $("#test_status").val();
var issue = $("#issue").val();

if(unit == '')
{ 
 
  $('#unit_no').css("border","2px solid #ec1313");
alert("Please provide unit no");
$('#unit_no').focus();
return false;
}
else if( raw_water_value == ''){
  $('#unit_no').css("border","1px solid #D3D3D3");
$('#raw_water_value').css("border","2px solid #ec1313");
alert("Please provide Raw Water Value");
$('#raw_water_value').focus() ;
return false;
}
else if( treated_water_value == ''){
  $('#unit_no,#raw_water_value').css("border","1px solid #D3D3D3");
$('#treated_water_value').css("border","2px solid #ec1313");
alert("Please provide treated water value");
$('#treated_water_value').focus() ;
return false;
}
else if( sample_no == ''){
  $('#unit_no,#raw_water_value,#treated_water_value').css("border","1px solid #D3D3D3");
$('#sample_no').css("border","2px solid #ec1313");
alert("Please provide sample no");
$('#sample_no').focus() ;
return false;
}


else if( pic ==''){
     
        $('#unit_no,#raw_water_value,#treated_water_value,#sample_no').css("border","1px solid #D3D3D3");

        $('#photo').css("border","2px solid #ec1313");
        alert("Please attach picture");
        $('#photo').focus();
        return false;
    
      }
else if( test_status == ''){
  $('#unit_no,#raw_water_value,#treated_water_value,#sample_no,#photo').css("border","1px solid #D3D3D3");
$('#test_status').css("border","2px solid #ec1313");
alert("Please provide status of test");
$('#test_status').focus();
return false;
}
else if( issue == ''){
  $('#unit_no,#raw_water_value,#treated_water_value,#sample_no,#photo,#test_status').css("border","1px solid #D3D3D3");

$('#issue').css("border","2px solid #ec1313");
alert("Please provide issue in testing");
$('#issue').focus();
return false;
}

else {
    return true;
}

});
});
</script>
           
        
         
        
        

      
    </div>
  </div>

      
  
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
      
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
    </body>
      <script type="text/javascript">
        $(document).ready(function() { 
          var total = parseInt($("#total_unit").val());
          var comp = parseInt($("#comp_unit").val());
      // alert(total);
          $("#comp_unit").keyup(function(){
            getUnit();
      var total = parseInt($("#total_unit").val());
      // alert(total);
      if($("#comp_unit").val() != '')
      {
       var comp = parseInt($("#comp_unit").val());
}
else{
  var comp = 0;
}
      
       var pend = parseInt(total-comp);
      
       $("#pend_unit").val(pend);
     

       });  
       //alert("hyyyy");  
       

          $("#pend_unit").val(total);
       
        });
      </script>
      <script type="text/javascript">
        function getUnit()
        {
          var total = parseInt($("#total_unit").val());
       var comp = parseInt($("#comp_unit").val());
       
       
       if(total<comp)
       {
        $("#comp_unit").val(total);
       }
        }
      </script>


        </html>

        <?php
      }
      ?>
