<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
error_reporting(0);?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>

<?php if(isset($_GET['unique']) )
{
  $pid=$_GET['pid'];
    $unique = $_GET['unique'];
    // $s_id = $_GET['sub_id'];
    // $habitat = $_GET['habitat'];
    $unit = $_GET['unit'];
    $scedule_date = $_GET['sceduledate'];

    if(isset($_POST['unitsbmt']))
    {
      $date = $_POST['d1'];
      $remark = $_POST['re_mark'];
      $comp_unit = $_POST['comp_unit'];
      $pend_unit = $_POST['pend_unit'];
      $current_date = date('Y-m-d');
      $updated_by = $_SESSION['ERP_SESS_ID'];
      $total = count($_FILES['photo']['name']);
      for( $x=0 ; $x < $total ; $x++ ) {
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

$target = "backwash_update/";
$target = $target . $docs8;
$pic=($_FILES['photo']['name'][$x]);
if(move_uploaded_file($_FILES['photo']['tmp_name'][$x], $target)) {
    //Tells you if its all ok
    echo "The file ". basename( $_FILES['photo']['name'][$x]). " has been uploaded, and your information has been added to the directory";
} else {
    //Gives and error if its not
    echo "Sorry, there was a problem uploading your file.";
}
$filepath[]= $docs8;
   }
$file_name = implode(",",$filepath);
 $backwash_update = mysqli_query($con,"INSERT INTO `main_backwash_update` (`unique_id`,`scedule_date`,`updated_by`,`date`,`remark`,`photo`,`comp_unit`,`pend_unit`, `status`, `present_date`) VALUES ('$unique','$scedule_date','$updated_by','$date','$remark','$file_name','$comp_unit','$pend_unit','1','$current_date')");
         $last_id = mysqli_insert_id($con);

if($backwash_update){
      $msg="Backwash Update is success";
      header("Location: backwash_updateform.php?msg=$msg&unique=$unique&unit=$unit&sceduledate=$scedule_date");

  }
  else {
       $msgel="Unsuccessfull in handover...retry again";
}
 $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.`id`='$updated_by' UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1'AND y.`id`='$updated_by')");
     $rows = mysqli_fetch_object($ftchmstrdata);
     $get_data=$rows->dept_head;
$epf=mysqli_query($con, "SELECT created_by FROM `main_backwash` WHERE project_id='$pid' AND   unique_id='$unique' ");
$epfo=mysqli_fetch_object($epf);
 $createdby=$epfo->created_by;
 $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$pid);
  $efq=mysqli_fetch_object($eq);
  $prj_name=$efq->pname;
 $frstapprvr = $createdby.",".$get_data;
   $status_type = "Added";
   $notmsg = "Backwash Report Of Unit Number " .  $unit . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." for " . $prj_name;
     sendWfnotification($con,$notmsg,$last_id,"CMC Testing Update",$unit_no,"",$frstapprvr,"maintenance/cmc_panel/testing_scedule.php",$updated_by);
      }
    
    ?>
    
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>CMC Backwash Update : Suryam Group</title>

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
              <h4 class="page-header">Update Backwash</h4>
                <span><button onClick='javascript:location.href="backwashupdate.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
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

                    <label for="date">Date:</label>

                  <input type="text" name="d1" id="d1" class= "form-control"value="<?php echo date('Y-m-d'); ?>">
                      
                            </div>

                        </div>
                         <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="remark">Remark:</label>

                  <input type="text" name="re_mark" id="re_mark" class= "form-control" >
                      
                            </div>

                        </div>
                        <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="photo">Photo:</label>

                  <input type="file" name="photo[]" id="photo" class="form-control attach"autocomplete="off" multiple>
                      
                            </div>

                        </div>
                        <?php
                        $today_date = date('Y-m-d');
                        $scedule_date = $_GET['sceduledate'];
                         if($today_date <= $scedule_date)
                        {
                          $update = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `unique_id`='$unique'AND`status` ='1'AND `scedule_date`='$scedule_date' ORDER BY `id` DESC LIMIT 1");
                          if(mysqli_num_rows($update)>0)
                          {
                           
                            $fetch_up = mysqli_fetch_object($update);
                          ?>
                          <input type="hidden" name="total_unit" id="total_unit" class="form-control" value="<?php echo $fetch_up->pend_unit;?>" >
                          <?php
                        }
                        else{
                          ?>
                          <input type="hidden" name="total_unit" id="total_unit" class="form-control" value="<?php echo $_GET['unit'];?>" >
                          <?php
                        }
                        }
                        else{
                        ?>
                         <input type="hidden" name="total_unit" id="total_unit" class="form-control" value="<?php echo $_GET['unit'];?>" >
                         <?php
                       }
                       ?>
                          <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="comp_unit">Unit Completed:</label>

                  <input type="text" name="comp_unit" id="comp_unit" class="form-control" >
                      
                            </div>

                        </div>
                         <div class="col-lg-3">        

                    <div class="form-group"> 

                    <label for="pend_unit">Unit Pending:</label>

                  <input type="text" name="pend_unit" id="pend_unit" class="form-control" readonly>
                      
                            </div>

                        </div>
                       
            
            </div>
                                  <div>
                                


        </div>
            
            <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
            </div>
            
         </form>
         </div>   
           
           <?php
           
          $present_update = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `unique_id`='$unique'AND`status` ='1'");
        
           if(mysqli_num_rows($present_update)>0)
           {
            $i=1;
           
            ?>
         <div class="table-responsive">
          <table class="table table-striped" id="maintain_table">
              <thead> 
                  <tr> 
                      <th>SlNO</th>
                      <th>Date</th>
                      <th>Remarks</th>
                      <th>Photo</th>
                      <th>Unit Completed</th>
                      <th>Unit pending</th>
                     
                      
                  </tr> 
              </thead> 
              <tbody>
                <?php
                 while($fetch_data = mysqli_fetch_object($present_update))
            {
              ?>
                <tr>
                  <td><?php echo $i;?></td>
                  <td><?php echo $fetch_data->date; ?></td>
                  
                  <td><?php echo $fetch_data->remark; ?></td>
                  <td><?php $file_array = $fetch_data->photo;
    $array = explode(",",$file_array);
// print_r ($array);

 ?>
    <ul> 
    <?php
    foreach ($array as $value)
    {
    ?>
    <li><a href="backwash_update/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
        <?php
    }
    ?>
    </ul> </td>
                  <td><?php echo $fetch_data->comp_unit; ?></td>
                  <td><?php echo $fetch_data->pend_unit; ?></td>
                </tr>
                <?php
                $i++;
              }

              ?>
           </tbody>
          </table>
          </div>
         <?php
        
       }
         
         ?> 
        
        

      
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
      <script type="text/javascript">
  $(document).ready(function(){

  $("#unitsbmt").click(function(){
var date = $("#d1").val(); 
var remark = $("#re_mark").val(); 
var photo = $("#photo").val(); 

var unit_completed = $("#comp_unit").val();
var unit_pending = $("#pend_unit").val();

if(date == '')
{
   
  $('#d1').css("border","2px solid #ec1313");
alert("Please provide date");
$('#d1').focus();
return false;
}
if( remark == ''){
  $('#d1').css("border","1px solid #D3D3D3");
$('#re_mark').css("border","2px solid #ec1313");
alert("Please provide remark");
$('#re_mark').focus() ;
return false;
}
if( photo == ''){
  $('#d1,#re_mark').css("border","1px solid #D3D3D3");
$('#photo').css("border","2px solid #ec1313");
alert("Please attach picture");
$('#photo').focus();
return false;
}
if( unit_completed == ''){
  $('#d1,#re_mark,#photo').css("border","1px solid #D3D3D3");
$('#comp_unit').css("border","2px solid #ec1313");
alert("Please provide unit completed");
$('#comp_unit').focus();
return false;
}
if( unit_pending == ''){
  $('#d1,#re_mark,#photo,#comp_unit').css("border","1px solid #D3D3D3");

$('#pend_unit').css("border","2px solid #ec1313");
alert("Please provide pending unit");
$('#pend_unit').focus();
return false;
}

else {
    return true;
}

});
});
</script>
        </html>

        <?php
      }
      ?>
