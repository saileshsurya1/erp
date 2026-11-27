<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php error_reporting(0); ?>
<?php if(isset($_GET['unique']))
{
       $p_id = $_GET['p_id'];
   $s_id = $_GET['s_id'];
   $habitat = $_GET['habitat'];
   $unique = $_GET['unique'];
    $unit = $_GET['unit'];
    $schedule_date = $_GET['schedule_date'];
    //$time_comp = $_GET['time_comp'];
    $passed_array = unserialize($_GET['time_comp']);

    if(isset($_POST['unitsbmt'])) // Add query
{    # code...
        $empid = $_SESSION['ERP_SESS_ID'];

$scedule_order = $_POST['scedule_date'];
$total = count($_POST['scedule_date']);
// echo $total;exit;
$present_date = date('Y-m-d');
for($i = 0; $i < $total; $i++) { 
  $j = $i+1;
echo $scedule_order =  $_POST['scedule_date'][$i];
$letter_no = mysqli_real_escape_string($con,$_POST['letter_no'][$i]);
$data_insert=mysqli_query($con,"INSERT INTO `main_test_update`(`unique_id`,`scedule_date`,`letter_no`,`status`,`present_date`) VALUES ('$unique','$scedule_order','$letter_no','1','$present_date')");
$last_id = mysqli_insert_id($con);
 $attach_photo = count($_FILES['photo'.$j]['name']);
 for( $x=0 ; $x < $attach_photo ; $x++ )
       {
         $fname8 = pathinfo($_FILES['photo'.$j]['name'][$x], PATHINFO_FILENAME);
$exn8 = pathinfo($_FILES['photo'.$j]['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['photo'.$j]['name'][$x]=='') // Returns Filename without extention  a)
{ 
  $docs8 =  '';
 }
else
{
  $docs8 = $fname8.'-'.time().'.'.$exn8;
}

$target = "testedwater_doc/";
$target = $target . $docs8;
$pic=($_FILES['photo'.$j]['name'][$x]);
if(move_uploaded_file($_FILES['photo'.$j]['tmp_name'][$x], $target)) {
    //Tells you if its all ok
    echo "The file ". basename( $_FILES['photo'.$j]['name'][$x]). " has been uploaded, and your information has been added to the directory";
    $pic_insert = mysqli_query($con,"INSERT INTO `main_test_pic_attach_update`(`update_id`,`picture_name`) VALUES ('$last_id','$docs8')");


} else {
    //Gives and error if its not
    echo "Sorry, there was a problem uploading your file.";
}
}
}
if($data_insert && $pic_insert){
      $msg="Water data update is success";
      header("Location: testing_update.php?msg=$msg&unique=$unique&unit=$unit&schedule_date=$schedule_date");

  }
  else {
       $msgel="Unsuccessfull in Testing Update...retry again";
}
    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.`id`='$empid' UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1'AND y.`id`='$empid')");
     $rows = mysqli_fetch_object($ftchmstrdata);
     $get_data=$rows->dept_head;
$epf=mysqli_query($con, "SELECT created_by FROM `main_test` WHERE project_id='$p_id' AND  unique_id='$unique' ");
$epfo=mysqli_fetch_object($epf);
 $createdby=$epfo->created_by;
 $frstapprvr = $createdby.",".$get_data;
      $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subproject` where `id`=".$s_id);
        $get_res1 = mysqli_fetch_object($fetch1);
         $res=$get_res1->spname;
          $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
         $efq=mysqli_fetch_object($eq);
         $prj_name=$efq->pname;

   $status_type = "Updated";
   $notmsg = "Testing Assignment For ". $habitat . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name ." ,Subproject ". $res ." On ". $present_date;
     sendWfnotification($con,$notmsg,$last_id,"CMC Testing Assignment",$habitat,"",$frstapprvr,"maintenance/cmc_panel/testing_scedule.php",$empid);

  // echo $add_item;
}

    // print_r($passed_array);
   // $schedule_date = '2021-04-05';


      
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

<script type="text/javascript">
$(document).ready(function() 
    {
        var max_fields      = 5; //Maximum input boxes allowed
        var wrapper         = $(".input_fields_wrap"); //Fields wrapper
        var add_button      = $(".add_feild_button"); //Add button ID
       
        var x = 1; //initlal text box count
        $(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
                x++; //text box increment
          
               $(wrapper).append('<div id="append" class = "row"><div class="col-lg-3"><div class="form-group"><select name="scedule_date[]" id="scedule_date" class="form-control" required><option value="">--SELECT SCEDULE DATE---</option><?php foreach($passed_array as $date) { ?><option value="<?php echo $date; ?>"><?php echo $date; ?></option><?php } ?></select></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="letter_no[]" id="letter_no" class= "form-control" autocomplete="off" required></div></div><div class="col-lg-3"><div class="form-group"><input type="file" name="photo'+x+'[]" id="photo" class="form-control attach" autocomplete="off" multiple required></div></div> <button class="btn btn-danger btn-xs remove_field">x</button></div>'); //add input box
    } 
    
    
    
    
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    })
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
              <h4 class="page-header">UPDATE TEST</h4>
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
                <div class="input_fields_wrap">
                    <div class="row">
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="scedule_date">Scedule Date:</label>

                <select name="scedule_date[]" id="scedule_date" class="form-control" required>
                  <option value="">--SELECT SCEDULE DATE---</option>
                   <?php
                   
                   foreach($passed_array as $date)
                   {
                    ?>
                    <option value="<?php echo $date; ?>"><?php echo $date; ?></option>
                    <?php
                   }
                   ?>
                 </select>
                      
                            </div>

                        </div>

                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="letter_no">Letter No:</label>

                  <input type="text" name="letter_no[]" id="letter_no" class= "form-control" autocomplete="off" required>
                      
                            </div>

                        </div>
                     
                    <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="photo"> Letter Accept Photo:</label>

                  <input type="file" name="photo1[]" id="photo" class="form-control attach" autocomplete="off" multiple required>
                      
                            </div>

                        </div>

            
                       <div class="col-lg-2">
                        <button class="btn btn-primary btn-xs add_feild_button">+</button>
                       </div>
                          
</div>
                    </div>
                   
            <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
            </div>
            
         </form>
         </div>
         </div>   
        
        
         
        
        

      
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
   


        </html>

        <?php
      }
      ?>
