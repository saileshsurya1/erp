<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: CMC Module
# Page Name: addvalue.php <self page name>
# About Page: this page is for adding details of a new project added in maintainance
        
# Creation By: Manaswini Samantaray 
# Creation Date:  <page creation date>

# Modification By: Snigdha Surachita Tripathy
# Modification Date: 16-08-2022

# Linked Page(s): 
# Database Tables: 

-->
<?php
// error_reporting(0);
if(isset($_POST['unitsbmt']))
{
  $project = $_POST['project'];
  $sub_project = $_POST['sub_project'];
$unit = $_POST['unitval'];
$gst = $_POST['gst'];
$basic_amount = $_POST['basicamount'];
$gstamount = $_POST['GSTamount'];
$cmc_per = $_POST['per'];
$mode = $_POST['mode'];
$billing_name = $_POST['billing_name'];
$completion_date = $_POST['c_date'];
$date = date('y-m-d');
$check=mysqli_query($con,"SELECT * from main_valuation_add where project_id='$project' and subproject_id='$sub_project' AND first_stage_approve!='3' AND second_stage_approve!='3'  ");
   $checkrows=mysqli_num_rows($check);
   if($checkrows>0) {
    $msg="Project valuation already exists!..";
    $history="-2";
   } else { 
      
    $prj_details_insert = mysqli_query($con,"INSERT INTO `main_valuation_add` (`project_id`,`subproject_id`,`unit_value`,`gst`, `basic_amount`, `gst_amount`,`cmc_per`,`mode`,`billing_name`,`completion_date`,`status`,`present_date`) VALUES ('$project','$sub_project', '$unit','$gst','$basic_amount','$gstamount','$cmc_per','$mode','$billing_name','$completion_date','1','$date')");
if($prj_details_insert ){
      $msg="CMC Handover is success";
      header("Location: addvalue.php?msg=$msg");

  }
  else {
       $msgel="Unsuccessfull in value adding...retry again";

}
}
}
if(isset($_POST['unitupdate']))
{
        $id = $_GET['id'];

  $project = $_POST['project'];
  $sub_project = $_POST['sub_project'];
$unit = $_POST['unitval'];
$gst = $_POST['gst'];
$basic_amount = $_POST['basicamount'];
$gstamount = $_POST['GSTamount'];
$cmc_per = $_POST['per'];
$mode = $_POST['mode'];
$billing_name = $_POST['billing_name'];
$completion_date = $_POST['c_date'];
$date = date('y-m-d');
$prj_details_update = mysqli_query($con,"UPDATE `main_valuation_add` SET `project_id`= '$project', `subproject_id`= '$sub_project',`unit_value`='$unit',`gst`='$gst',`basic_amount`='$basic_amount',`gst_amount`='$gstamount',`cmc_per`='$cmc_per',`mode`='$mode',`billing_name`='$billing_name',`completion_date`='$completion_date',`status`='1',`present_date`='$date' WHERE `id` = '$id'");
if($prj_details_update ){
    mysqli_query($con,"UPDATE main_valuation_add SET first_stage_approve='0',second_stage_approve='0' WHERE id='$id'");
      $msg="CMC Handover Updated successfully";
      header("Location: addvalue.php?msg=$msg");

  }
  else {
       $msgel="Unsuccessfull in value adding...retry again";

}
}


?>

<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `main_valuation_add` where `id`=".$id);
        $get_res = mysqli_fetch_object($fetch);
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
       <title><?php if(isset($_GET['id'])) { echo "Update CMC Valuation :"; } else { echo "Add CMC Valuation :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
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
  $('#c_date').datetimepicker({

      format:'YYYY-MM-DD',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
    });
  });
  </script>
<script type="text/javascript">
   $(document).ready(function(){
    $("#project").change(function(){
      var project = $("#project").val();
      if(project != '')
      {
         $.ajax({
                  url:"sub_project.php",
                  data:{s_id:project},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
                  $("#sub").html(sd);
                  
                 
      
       }

                });
       }
      
    });
   

  });
</script>

  <script type="text/javascript">
    $(document).ready(function () {
      $("#gst").change(function(){
       var unit = parseFloat($("#unitval").val()); 
       var gst = parseFloat($("#gst").val());
       var basic = parseFloat((unit*100)/(100+gst)).toFixed(2);
  
      var gst_amount = parseFloat(unit-basic).toFixed(2);
       // alert(gst_amount);
       $("#GSTamount").val(gst_amount);
       $("#basicamount").val(basic);

      }); 
    });
  </script>
  <script type="text/javascript">
    $(document).ready(function () {
      $("#unitval").keyup(function(){
       var unit = parseFloat($("#unitval").val()); 
       var gst = parseFloat($("#gst").val());
       var basic = parseFloat((unit*100)/(100+gst)).toFixed(2);
  
      var gst_amount = parseFloat(unit-basic).toFixed(2);
       // alert(gst_amount);
       $("#GSTamount").val(gst_amount);
       $("#basicamount").val(basic);

      }); 
    });
  </script>
<script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Project Valuation :"; } else { echo "Add Project Valuation :" ;} ?></h4>
                       <span><button onClick='javascript:location.href="valueevaluation.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                </span>
             <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">

                     <form name="form" method="post" class="forms-sample" enctype='multipart/form-data' >
            <div class="col-lg-12" style="border: 3px double darkgrey;padding: 10px;border-radius: 15px 30px;">

                      <fieldset>
                      <div class="col-lg-12">
                         <div class="col-lg-3">  
                                <div class="form-group"> 
                                        <label for="project">Project</label>
                                        <select name="project" id="project" class="form-control state">
                                            <option value="">--Select Project Name--</option>
                                            <?php
                                              if(isset($_GET['id']))
                         {

                          $eq = "SELECT * FROM `prj_project` WHERE `id`='$get_res->project_id' AND `ptype`='EPC' ";
                        
                            $efq=mysqli_query($con,$eq); 
                          $select = "selected";
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->pname.'</option>';
                          }
                          $eq = "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                            $efq=mysqli_query($con,$eq); 
                          
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '">'.$egq->pname.'</option>';
                          }
                         }
                         else{
                                            
                        $eq = "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                        $efq=mysqli_query($con,$eq); 

                        while ($egq = mysqli_fetch_object($efq))
                            {
                              $select='';
                            if($egq->id==$ftch_dtl->sub_type){
                              $select='selected';
                            } 
                          echo '<option value="'. $egq->id . '"'.$select.'>'.$egq->pname.'</option>';
                            }
                          }
                      ?>
                                        </select> 
                                </div>
                                  </div>
<script type="text/javascript">
  $(document).ready(function () {
      $('#project,#sub_p').selectize({
          sortField: 'text'
      });
  });
</script>

                  

                        <div class="col-lg-3" >  
                            <div class="form-group" id="sub" >
                                   <label for="sub_project">Sub Project</label>
                                        <select name="sub_project" id="sub_p" class="form-control">
                                           <option>--Select-Sub-Project--</option> 
                                          <?php
                      if(isset($_GET['id']))
                      {
                         $eq = "SELECT * FROM `prj_subproject` WHERE `id`='$get_res->subproject_id'";
                            $efq=mysqli_query($con,$eq); 
                          $select = "selected";
                           while($egq = mysqli_fetch_object($efq))
                           {
                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->spname.'</option>';
                          }
                      }
                      ?>  </select> 
                                </div>
                       </div>
                        <div class="col-lg-3">  
                                <div class="form-group" > 
                                        <label for="unitval">Unit Value</label>
                                        <input type="text" name="unitval" id="unitval" class="form-control" onkeypress="return validateNumber(event);" value="<?php if(isset($_GET['id'])) { echo $get_res->unit_value; } ?>" autocomplete="off">
                                      </div>

                        </div>
                        <div class="col-lg-3">  
                                <div class="form-group" > 
                                        <label for="gst">GST%</label>
                                       <select name="gst" id="gst" class="form-control">
                                         <?php if(isset($_GET['id'])){ echo "<option value='" . $get_res->gst ."'>" . $get_res->gst."</option>";}?>
                                         <option value="">--SELECT--</option>
                                         <option value="5">5%</option>
                                          <option value="12">12%</option>

                                           <option value="18">18%</option>
                                            <option value="28">28%</option>

                                       </select>
                                      </div>

                        </div>  
                        </div>
                        <div class="col-lg-12">  
                        <div class="col-lg-2">  
                                <div class="form-group" > 
                                        <label for="basicamount">Basic Amount</label>
                                        <input type="text" name="basicamount" id="basicamount" class="form-control" onkeypress="return validateNumber(event);" value="<?php if(isset($_GET['id'])) { echo $get_res->basic_amount; } ?>" autocomplete="off">
                                      </div>

                        </div>
                         <div class="col-lg-2">  
                                <div class="form-group" > 
                                        <label for="GSTamount">GST Amount</label>
                                        <input type="text" name="GSTamount" id="GSTamount" value="<?php if(isset($_GET['id'])) { echo $get_res->gst_amount; } ?>"  class="form-control">
                                      </div>

                        </div>
                         <div class="col-lg-2">  
                                <div class="form-group" > 
                                        <label for="per">CMC Period(in Years)</label>
                                        <input type="text" name="per" id="per" class="form-control" onkeypress="return validateNumber(event);" value="<?php if(isset($_GET['id'])) { echo $get_res->cmc_per; } ?>" autocomplete="off">
                                      </div>

                        </div>
                        <div class="col-lg-2">  
                                <div class="form-group" > 
                                        <label for="mode">Mode</label>
                                       <select name="mode" id="mode" class="form-control">
                                        <?php if(isset($_GET['id'])){ echo "<option value='" . $get_res->mode ."'>" . $get_res->mode."</option>";}?>
                                        <option value="">--SELECT--</option>
                                        <option value="Monthly">Monthly</option>
                                        <option value="Quarterly">Quarterly</option>
                                        <option value="Half Yearly">Half Yearly</option>
                                        <option value="Yearly">Yearly</option>
                                       </select>
                                      </div>

                        </div> 
                     
                        <div class="col-lg-2">  
                                <div class="form-group" > 

                                        <label for="billing_name">Billing Name</label>
                                        <input type="text" class="form-control" name="billing_name" id="billing_name" value="<?php if(isset($_GET['id'])) { echo $get_res->billing_name; } ?>" placeholder="Bill Name" autocomplete='off' >
                                      </div>
                                    </div>
                                   <div class="col-lg-2">  
                                   <div class="form-group" > 
                                        <label for="c_date">Completion Date</label>
                                        <input type="text" name="c_date" id="c_date" class="form-control date" value="<?php if(isset($_GET['id'])) { echo $get_res->completion_date; } ?>" autocomplete="off">
                                      </div>

                        </div> 
                        </div> 
                      </fieldset>
                  <div class="col-lg-12" style="margin-top: 70px;">
        <div class="form-group">
            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "unitupdate"; } else { echo "unitsbmt" ;} ?>" id="unitsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float: right;">
        </div>     
    </div>  
               <!-- <div class="col-lg-12">
                  <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
               </div> -->
                       
            </div>
                    </form>

                
                <p style="padding-top:20px;">&nbsp;</p>
                            
                 <!-- //Body Ends Here -->      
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
<script type="text/javascript">
  $(document).ready(function(){

  $("#unitsbmt").click(function(){
var state = $("#project").val(); 
var district = $("#sub_project").val(); 
var unitval = $("#unitval").val(); 

var Gst = $("#gst").val();
var basic = $("#basicamount").val();
var gstamount = $("#GSTamount").val();
var per = $("#per").val();
var mode = $("#mode").val();
var billing_name = $("#billing_name").val();
var date = $("#c_date").val();

if(state == 0)
{
   
  $('.state').css("border","2px solid #ec1313");
alert("Please provide Project");
$('#project').focus();
return false;
}
if( district == 0){
  $('.state').css("border","1px solid #D3D3D3");
$('.sub_project').css("border","2px solid #ec1313");
alert("Please provide Sub-Project");
$('#sub_project').focus() ;
return false;
}
if( unitval == 0){
  $('.state,.sub_project').css("border","1px solid #D3D3D3");
$('#unitval').css("border","2px solid #ec1313");
alert("Please provide the unit value");
$('#unitval').focus();
return false;
}
if( Gst == 0){
  $('.state,.sub_project,#unitval').css("border","1px solid #D3D3D3");
$('#gst').css("border","2px solid #ec1313");
alert("Please provide gst");
$('#gst').focus();
return false;
}
if( per == 0){
  $('.state,.sub_project,#unitval,#gst').css("border","1px solid #D3D3D3");

$('#per').css("border","2px solid #ec1313");
alert("Please provide CMC Per");
$('#per').focus();
return false;
}

if( mode == 0){
$('.state,.sub_project,#unitval,#gst,#per').css("border","1px solid #D3D3D3");
$('#mode').css("border","2px solid #ec1313");
alert("Please provide mode");
$('#mode').focus();
return false;
}
if( billing_name == 0){
  $('.state,.sub_project,#unitval,#gst,#per,#mode').css("border","1px solid #D3D3D3");

  // $('#billing_name').css("border","1px solid #D3D3D3");
$('#billing_name').css("border","2px solid #ec1313");
alert("Please provide billing name");
$('#billing_name').focus();
return false;
}
if( date == 0){
  $('.state,.sub_project,#unitval,#gst,#per,#mode,#billing_name').css("border","1px solid #D3D3D3");

  // $('#habitatname').css("border","1px solid #D3D3D3");
$('#c_date').css("border","2px solid #ec1313");
alert("Please provide completion date");
$('#c_date').focus();
return false;

}
else {
    return true;
}

});
});
</script>



 
    
</html>
   