<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['p_id']))
{
 $p_id = $_GET['p_id'];
 $sub_id = $_GET['sub_id'];
 $bms = $_GET['bms'];
 $unique = $_GET['unique'];
 $today = date("y-m-d");
 
  if(isset($_POST['unitsbmt']))
    {
      $remark = mysqli_escape_string($con,$_POST['remark']);
      $total = count($_FILES['warrenty']['name']);
      for( $x=0 ; $x < $total ; $x++ )
       {
        $fname8 = pathinfo($_FILES['warrenty']['name'][$x], PATHINFO_FILENAME);
$exn8 = pathinfo($_FILES['warrenty']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['warrenty']['name'][$x]=='') // Returns Filename without extention  a)
{ 
  $docs8 =  '';
 }
else
{
  $docs8 = $fname8.'-'.time().'.'.$exn8;
}

$target = "warrenty/";
$target = $target . $docs8;
$pic=($_FILES['warrenty']['name'][$x]);
if(move_uploaded_file($_FILES['warrenty']['tmp_name'][$x], $target)) {
    //Tells you if its all ok
    echo "The file ". basename( $_FILES['warrenty']['name'][$x]). " has been uploaded, and your information has been added to the directory";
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

$total_other = count($_FILES['other']['name']);
      for( $x=0 ; $x < $total_other ; $x++ )
       {
        $fname8 = pathinfo($_FILES['other']['name'][$x], PATHINFO_FILENAME);
$exn8 = pathinfo($_FILES['other']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['other']['name'][$x]=='') // Returns Filename without extention  a)
{ 
  $docs8 =  '';
 }
else
{
  $docs8 = $fname8.'-'.time().'.'.$exn8;
}

$target = "other/";
$target = $target . $docs8;
$pic=($_FILES['other']['name'][$x]);
if(move_uploaded_file($_FILES['other']['tmp_name'][$x], $target)) {
    //Tells you if its all ok
    echo "The file ". basename( $_FILES['other']['name'][$x]). " has been uploaded, and your information has been added to the directory";
} else {
    //Gives and error if its not
    echo "Sorry, there was a problem uploading your file.";
}
//  
$filepath_other[]= $docs8;

// $file_uopload = mysqli_query($con,"INSERT INTO `main_prj_details` (`comp_cert`) VALUES ('$docs8')");
   }
// print_r($filepath);
   $file_name_other = implode(",",$filepath_other);

 $accept = mysqli_query($con,"INSERT INTO `resco_accept`(`unique_id`,`attach_file`,`attach_other`,`accept_status`,`remark`,`status`,`created_on`) VALUES ('$unique','$file_name','$file_name_other','1','$remark','1','$today')");


if($accept){
      $msg="accept is success";
      header("Location: accept_detail.php?msg=$msg&unique=$unique&bms=$bms&sub_id=$sub_id&p_id=$p_id");

  }
  else {
       $msgel="Unsuccessfull in accept...retry again";
}
}
 if(isset($_POST['unitreview']))
    {
      
      $total = count($_FILES['warrenty']['name']);
      for( $x=0 ; $x < $total ; $x++ )
       {
        $fname8 = pathinfo($_FILES['warrenty']['name'][$x], PATHINFO_FILENAME);
$exn8 = pathinfo($_FILES['warrenty']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['warrenty']['name'][$x]=='') // Returns Filename without extention  a)
{ 
  $docs8 =  '';
 }
else
{
  $docs8 = $fname8.'-'.time().'.'.$exn8;
}

$target = "warrenty/";
$target = $target . $docs8;
$pic=($_FILES['warrenty']['name'][$x]);
if(move_uploaded_file($_FILES['warrenty']['tmp_name'][$x], $target)) {
    //Tells you if its all ok
    echo "The file ". basename( $_FILES['warrenty']['name'][$x]). " has been uploaded, and your information has been added to the directory";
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

$total_other = count($_FILES['other']['name']);
      for( $x=0 ; $x < $total_other ; $x++ )
       {
        $fname8 = pathinfo($_FILES['other']['name'][$x], PATHINFO_FILENAME);
$exn8 = pathinfo($_FILES['other']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['other']['name'][$x]=='') // Returns Filename without extention  a)
{ 
  $docs8 =  '';
 }
else
{
  $docs8 = $fname8.'-'.time().'.'.$exn8;
}

$target = "other/";
$target = $target . $docs8;
$pic=($_FILES['other']['name'][$x]);
if(move_uploaded_file($_FILES['other']['tmp_name'][$x], $target)) {
    //Tells you if its all ok
    echo "The file ". basename( $_FILES['other']['name'][$x]). " has been uploaded, and your information has been added to the directory";
} else {
    //Gives and error if its not
    echo "Sorry, there was a problem uploading your file.";
}
//  
$filepath_other[]= $docs8;

// $file_uopload = mysqli_query($con,"INSERT INTO `main_prj_details` (`comp_cert`) VALUES ('$docs8')");
   }
// print_r($filepath);
   $file_name_other = implode(",",$filepath_other);

 $review = mysqli_query($con,"INSERT INTO `resco_accept`(`unique_id`,`attach_file`,`attach_other`,`accept_status`,`remark`,`status`,`created_on`) VALUES ('$unique','$file_name','$file_name_other','0','$remark','1','$today')");

if($review){
      $msg="review is success";
      header("Location: accept_detail.php?msg=$msg&unique=$unique&bms=$bms&sub_id=$sub_id&p_id=$p_id");

  }
  else {
       $msgel="Unsuccessfull in review...retry again";
}
}

 

?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>RESCO Maintenance : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>


       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">
                                $(document).ready(function () {
                                $('#scedule_date').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                   
                                  });
                                });
                                </script>

<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        stateSave: true,
        "bDestroy": true
    });
  });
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
          
               $(wrapper).append(' <div id="append" class="row"><div class="col-lg-3"><div class="form-group"><label for="bms">UNIT/BMS:</label><input type="text" name="bms[]" id="bms" class= "form-control" autocomplete="off" ></div></div><div class="col-lg-3"><div class="form-group"><label for="scedule_date">Complete Date:</label><input type="text" name="scedule_date[]" id="scedule_date'+x+'" class= "form-control" autocomplete="off" ></div></div><div class="col-lg-2"><button class="btn btn-danger btn-xs remove_field">x</button></div></div>'); //add input box
    } 
    
    $(document).ready(function () {
                                $('#scedule_date'+x).datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                   
                                  });
                                });
    
    
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    })
});
</script>
 <script>
// Form Validation
$(document).ready(function(){
    
$("#unitsbmt").click(function(){
var remark = $("#remark").val(); 

// var other = $("#other").val();

if(remark == 0)
{
   
  $('#remark').css("border","2px solid #ec1313");
alert("Please give remark");
$('#remark').focus();
return false;
}


else {
    return true;
}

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
                        <h4 class="page-header">Acceptance</h4>
                          <span><button onClick='javascript:location.href="deetail_listing.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                </span>
                         <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <div class="col-lg-12" style="margin-bottom: 20px;">
                    

                    <div class="row">
           
           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <div class="col-lg-12">
              <div class="col-lg-4">
                <label for="project">Project:</label>
                <?php 
                        $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                       ?>
              </div>
               <div class="col-lg-4">
                       <label for="sub_project">Sub Project:</label> 
                       <?php 
                        $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                       ?>
                    </div>
                    <div class="col-lg-4">
                       <label for="bms">BMS:</label> 
                       <?php
                       echo $bms;
                       ?>
                    </div>
                        <div class="col-lg-4">        

                    <div class="form-group"> 

                    <label for="warrenty"> Warrenty:</label>

                  <input type="file" name="warrenty[]" id="warrenty" class="form-control attach" autocomplete="off" multiple>
                      
                            </div>

                        </div>
                        <div class="col-lg-4">        

                    <div class="form-group"> 

                    <label for="other"> Others:</label>

                  <input type="file" name="other[]" id="other" class="form-control other" autocomplete="off" multiple>
                      
                            </div>

                        </div>
                        <div class="col-lg-4">        

                    <div class="form-group"> 

                    <label for="remark"> Remarks:</label>

                  <input type="text" name="remark" id="remark" class="form-control other" autocomplete="off" >
                      
                            </div>

                        </div>
                          <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
           
                <input type="submit" name="unitreview"  id="unitreview" value="Review"   class="btn btn-primary mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
            </div>
                </div>
            
                
         </form>
         </div>
       </div>
               

                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
<?php
}
?>
