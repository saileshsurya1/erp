<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification 
include_once "../../erp_reports/all_activity/function.php";
error_reporting(0);
?>
<?php
// error_reporting(0);
$prsnid = $_SESSION['ERP_SESS_ID']; //- session id 
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
if(isset($_POST['unitsbmt']))
{
        $project = $_POST['project'];
        $sub_project = $_POST['sub_project'];
        $prjmco = $_POST['prjmco'];
        $unit = $_POST['unitval'];
        $gst = $_POST['gst'];
        $basic_amount = $_POST['basicamount'];
        $gstamount = $_POST['GSTamount'];
        $cmc_per = $_POST['per'];
        $mode = $_POST['mode'];
        $billing_name = $_POST['billing_name'];
        $completion_date =  $_POST['c_date'];
        $date = date('y-m-d');
        $empid = $_SESSION['ERP_SESS_ID'];
        $check=mysqli_query($con,"SELECT id from main_valuation_add where project_id='$project' and subproject_id='$sub_project' AND first_stage_approve!='3' AND second_stage_approve!='3'");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {
            $msg="Project valuation already exists!..";
            $history="-2";
         } else { 
            // echo"INSERT INTO `main_valuation_add` (`project_id`,`subproject_id`,`prjmco`,`unit_value`,`gst`, `basic_amount`, `gst_amount`,`cmc_per`,`mode`,`billing_name`,`completion_date`,`status`,`present_date`,`create_by`) VALUES ('$project','$sub_project','$prjmco','$unit','$gst','$basic_amount','$gstamount','$cmc_per','$mode','$billing_name','$completion_date','1','$date','$empid')";exit();
            $prj_details_insert = mysqli_query($con,"INSERT INTO `main_valuation_add` (`project_id`,`subproject_id`,`prjmco`,`unit_value`,`gst`, `basic_amount`, `gst_amount`,`cmc_per`,`mode`,`billing_name`,`completion_date`,`status`,`present_date`,`create_by`) VALUES ('$project','$sub_project','$prjmco','$unit','$gst','$basic_amount','$gstamount','$cmc_per','$mode','$billing_name','$completion_date','1','$date','$empid')");
             $last_id = mysqli_insert_id($con);

              $module ="Maintenance";
              $sub_module = "CMC Valuation"; 
              $sts_dtls = "Raised"; // put action status details
              $module_dtls = "maintenance/cmc_panel/vw_cmc_valuation.php?id=" . $last_id;
              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $prsnid);

            if($prj_details_insert ){
                  $msg="CMC Valuation is success";
                 echo "<script>window.location.href = 'valueevaluation.php?msg=$msg';</script>";
                }
              else {
                   $msgel="Unsuccessfull in value adding...retry again";
                }
            }
               $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`=".$project);
               $efq=mysqli_fetch_object($eq);
               $prj_name=$efq->pname;
               $frstapprvr ="89,1075";
               $status_type = "Added";
               $notmsg = "New Valuation Of " . $prj_name . " ".$status_type . " By " .$_SESSION['ERP_SESS_FULLNAME'];
               sendWfnotification($con,$notmsg,$last_id,"CMC Add Valuation",$billing_name ,"",$frstapprvr,"maintenance/cmc_panel/valueevaluation.php",$empid);      
}
if(isset($_POST['unitupdate']))
{
            $id = $_GET['id'];
            $project = $_POST['project'];
            $sub_project = $_POST['sub_project'];
            $prjmco = $_POST['prjmco'];
            $unit = $_POST['unitval'];
            $gst = $_POST['gst'];
            $basic_amount = $_POST['basicamount'];
            $gstamount = $_POST['GSTamount'];
            $cmc_per = $_POST['per'];
            $mode = $_POST['mode'];
            $billing_name = $_POST['billing_name'];
            $completion_date = '';
            $date = date('y-m-d');
            $empid = $_SESSION['ERP_SESS_ID'];
            $prj_details_update = mysqli_query($con,"UPDATE `main_valuation_add` SET `project_id`= '$project', `subproject_id`= '$sub_project',`prjmco`='$prjmco',`unit_value`='$unit',`gst`='$gst',`basic_amount`='$basic_amount',`gst_amount`='$gstamount',`cmc_per`='$cmc_per',`mode`='$mode',`billing_name`='$billing_name',`completion_date`='$completion_date',`status`='1',`present_date`='$date',`create_by`='$empid' WHERE `id` = '$id'");
            $last_id = mysqli_insert_id($con);

              $module ="Maintenance";
              $sub_module = "CMC Valuation"; 
              $sts_dtls = "Updated"; // put action status details
              $module_dtls = "maintenance/cmc_panel/vw_cmc_valuation.php?id=" . $id;
              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $prsnid);
           if($prj_details_update ){
                  mysqli_query($con,"UPDATE main_valuation_add SET first_stage_approve='0',second_stage_approve='0' WHERE id='$id'");
                    $msg="CMC Valuation Updated successfully";
                     echo "<script>window.location.href = 'valueevaluation.php?msg=$msg';</script>";
                                }
                          else {
                           $msgel="Unsuccessfull in value adding...retry again";
                               }
                             $eq =mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`=".$project);
                             $efq=mysqli_fetch_object($eq);
                             $prj_name=$efq->pname;
                             $frstapprvr ="89,1075";
                             $status_type = "Updated";
                             $notmsg = "New Valuation Of " . $prj_name . " ".$status_type . " By " .$_SESSION['ERP_SESS_FULLNAME'];
                             sendWfnotification($con,$notmsg,$last_id,"CMC Add Valuation",$billing_name ,"",$frstapprvr,"maintenance/cmc_panel/valueevaluation.php",$empid);   
}
?>
<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `main_valuation_add` where `id`=".$id);
        $get_res = mysqli_fetch_object($fetch);
    }
    if(isset($_GET['idp'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['idp'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_valuation` where `id`=".$id);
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
            <!-- <script type="text/javascript">
              $(document).ready(function () {
              $('#c_date').datetimepicker({
                  format:'YYYY-MM-DD',
                  widgetPositioning:{
                  horizontal: 'auto',
                  vertical: 'bottom'
                }
                });
              });
            </script> -->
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
                       <?php 
                           if(isset($_GET['msg'])) { 
                           $msg = $_GET['msg'];
                          echo "<i style=color:#33D15B;>".$msg."</i>";
                           } 
                        ?>
                       <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?>
                      </div>
                    </div>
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
                                                    $eq = "SELECT id,pname FROM `prj_project` WHERE `id`='$get_res->project_id' AND `ptype`='EPC' ";
                                                    $efq=mysqli_query($con,$eq); 
                                                    $select = "selected";
                                                     while($egq = mysqli_fetch_object($efq))
                                                       {
                                                         echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->pname.'</option>';
                                                       }
                                                     $eq = "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                                                         $efq=mysqli_query($con,$eq); 
                                                             while($egq = mysqli_fetch_object($efq))
                                                               {
                                                                echo '<option value="'. $egq->id . '">'.$egq->pname.'</option>';
                                                               }
                                                    }
                                                    else if(isset($_GET['idp']))
                                                   {
                                                    $eq = "SELECT id,pname FROM `prj_project` WHERE `id`='$get_res->project_id' AND `ptype`='EPC' ";
                                                    $efq=mysqli_query($con,$eq); 
                                                    $select = "selected";
                                                     while($egq = mysqli_fetch_object($efq))
                                                       {
                                                         echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->pname.'</option>';
                                                       }
                                                     $eq = "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                                                         $efq=mysqli_query($con,$eq); 
                                                             while($egq = mysqli_fetch_object($efq))
                                                               {
                                                                echo '<option value="'. $egq->id . '">'.$egq->pname.'</option>';
                                                               }
                                                    }
                                                else{
                                                    $eq = "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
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
                                                         $eq = "SELECT id,spname FROM `prj_subproject` WHERE `id`='$get_res->subproject_id'";
                                                            $efq=mysqli_query($con,$eq); 
                                                          $select = "selected";
                                                           while($egq = mysqli_fetch_object($efq))
                                                           {
                                                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->spname.'</option>';
                                                           }
                                                      }
                                                     else if(isset($_GET['idp']))
                                                      {
                                                         $eq = "SELECT id,spname FROM `prj_subproject` WHERE `id`='$get_res->subprj_id'";
                                                            $efq=mysqli_query($con,$eq); 
                                                          $select = "selected";
                                                           while($egq = mysqli_fetch_object($efq))
                                                           {
                                                            echo '<option value="'. $egq->id . '" '.$select.'>'.$egq->spname.'</option>';
                                                           }
                                                      }
                                                     ?> 
                                                </select> 
                                        </div>
                                    </div>
                                    <div class="col-lg-2">  
                                        <div class="form-group" > 
                                            <label for="prjmco">Project Maintenance Cost</label>
                                                <input type="text" name="prjmco" id="prjmco" class="form-control" onkeypress="return validateNumber(event);" value="<?php if(isset($_GET['id'])) { echo $get_res->prjmco; }elseif(isset($_GET['idp'])){
                                                        if($get_res->unit_cost=='0.00'){
                                                            echo $get_res->main_value;
                                                        }else
                                                        {
                                                            $unt_val = $get_res->main_value;
                                                            $results = mysqli_query($con, "SELECT SUM(z.qty) AS totalqty FROM prj_order_add z, `prj_order_details` y, prj_order x WHERE x.`project_name` = '$get_res->project_id' AND y.`sp_name` = '$get_res->subprj_id' AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id`");

                                                            if ($results) {
                                                                $rowbase = mysqli_fetch_assoc($results);
                                                                $sums = $rowbase['totalqty'];
                                                                 $ttl_unt = $unt_val * $sums;
                                                                $ttl_unt = $unt_val * $sums;
                                                                $formatted_ttl_unt = number_format($ttl_unt, 2); // Format $ttl_unt with 2 decimal places

                                                                echo $formatted_ttl_unt;
                                                            } else {
                                                                echo "Error executing the query: " . mysqli_error($con);
                                                            }
                                                            }
                                                    }  ?>" autocomplete="off">
                                        </div>
                                    </div>
                                   <div class="col-lg-2">  
                                         <div class="form-group" > 
                                             <label for="billing_name">Billing Name</label>
                                               <input type="text" class="form-control" name="billing_name" id="billing_name" value="<?php if(isset($_GET['id'])) { echo $get_res->billing_name; } else if(isset($_GET['idp'])) { echo $get_res->main_bill_name; }?>" placeholder="Bill Name" autocomplete='off' >
                                         </div>
                                    </div>
                                     <div class="col-lg-2">  
                                       <div class="form-group" > 
                                          <label for="c_date">Start Date</label>
                                            <input type="date" name="c_date" id="c_date" class="form-control date" value="<?php if(isset($_GET['id'])) { echo $get_res->completion_date; } ?>" autocomplete="off">
                                        </div>
                                    </div>   
                              </div>
                              <div class="col-lg-12"> 
                               <div class="col-lg-2">  
                                        <div class="form-group" > 
                                            <label for="unitval">Billing Per Unit</label>
                                                <input type="text" name="unitval" id="unitval" class="form-control" onkeypress="return validateNumber(event);" value="<?php if(isset($_GET['id'])) { echo $get_res->unit_value; }elseif(isset($_GET['idp'])){echo $get_res->main_vlu;} ?>" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-lg-2">  
                                        <div class="form-group" > 
                                            <label for="gst">GST%</label>
                                               <select name="gst" id="gst" class="form-control">
                                                   <?php if(isset($_GET['id'])){ echo "<option value='" . $get_res->gst ."'>" . $get_res->gst."</option>";}
                                                        else if(isset($_GET['idp'])){ echo "<option value='" . $get_res->main_gst ."'>" . $get_res->main_gst."</option>";}
                                                   ?>
                                                      <option value="">--SELECT--</option>
                                                      <!-- <option value="0">0%</option> -->
                                                      <option value="5">5%</option>
                                                      <option value="12">12%</option>
                                                      <option value="18">18%</option>
                                                      <option value="28">28%</option>
                                                </select>
                                        </div>
                                    </div> 
                                    <div class="col-lg-2">  
                                        <div class="form-group" > 
                                             <label for="basicamount">Basic Amount</label>
                                            <input type="text" name="basicamount" id="basicamount" class="form-control" onkeypress="return validateNumber(event);" value="<?php if(isset($_GET['id'])) { echo $get_res->basic_amount; } 
                                            else if(isset($_GET['idp'])) { echo $get_res->main_basic; }?>" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-lg-2">  
                                        <div class="form-group" > 
                                            <label for="GSTamount">GST Amount</label>
                                               <input type="text" name="GSTamount" id="GSTamount" value="<?php if(isset($_GET['id'])) { echo $get_res->gst_amount; } else if(isset($_GET['idp'])) { echo $get_res->main_gst_val; } ?>"  class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-2">  
                                        <div class="form-group" > 
                                            <label for="per">CMC Period(in Years)</label>
                                             <input type="text" name="per" id="per" class="form-control" onkeypress="return validateNumber(event);" value="<?php if(isset($_GET['id'])) { echo $get_res->cmc_per; }  else if(isset($_GET['idp'])) { echo $get_res->main_time; }?>" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-lg-2">  
                                        <div class="form-group" > 
                                             <label for="mode">Mode</label>
                                                <select name="mode" id="mode" class="form-control">
                                                   <?php if(isset($_GET['id'])){ echo "<option value='" . $get_res->mode ."'>" . $get_res->mode."</option>";}
                                                   else if(isset($_GET['idp'])){ echo "<option value='" . $get_res->select_main_mode ."'>" . $get_res->select_main_mode."</option>";}?>
                                                    <option value="">--SELECT--</option>
                                                    <option value="Monthly">Monthly</option>
                                                    <option value="Quarterly">Quarterly</option>
                                                    <option value="Half Yearly">Half Yearly</option>
                                                    <option value="Yearly">Yearly</option>
                                                </select>
                                          </div>
                                    </div> 
                                   
                               </div> 
                          </fieldset>
                            <div class="col-lg-12" style="margin-top: 70px;">
                                 <div class="form-group">
                                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "unitupdate"; } else { echo "unitsbmt" ;} ?>" id="unitsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float: right;">
                                 </div>     
                            </div>  
                        </div>
                    </form>
                <p style="padding-top:20px;">&nbsp;</p>
            </div>
        </div>
        <?php require_once('../../footer.php'); ?>
    </div>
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
            var prjmco = $("#prjmco").val(); 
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
            alert("Please Enter Project");
            $('#project').focus();
            return false;
            }
            if( district == 0){
              $('.state').css("border","1px solid #D3D3D3");
            $('.sub_project').css("border","2px solid #ec1313");
            alert("Please Enter Sub-Project");
            $('#sub_project').focus() ;
            return false;
            }
            if( unitval == 0){
              $('.state,.sub_project').css("border","1px solid #D3D3D3");
            $('#unitval').css("border","2px solid #ec1313");
            alert("Please Enter the unit value");
            $('#unitval').focus();
            return false;
            }
            if( prjmco == 0){
              $('.state,.sub_project,#unitval,#prjmco').css("border","1px solid #D3D3D3");
            $('#prjmco').css("border","2px solid #ec1313");
            alert("Please Enter Project Maintenance Cost");
            $('#prjmco').focus();
            return false;
            }
            if( Gst == 0){
              $('.state,.sub_project,#unitval,#prjmco,#gst').css("border","1px solid #D3D3D3");
            $('#gst').css("border","2px solid #ec1313");
            alert("Please Enter Project Maintenance Cost");
            $('#gst').focus();
            return false;
            }
            if( per == 0){
              $('.state,.sub_project,#unitval,#prjmco,#gst').css("border","1px solid #D3D3D3");

            $('#per').css("border","2px solid #ec1313");
            alert("Please Enter CMC Per");
            $('#per').focus();
            return false;
            }
            if( mode == 0){
            $('.state,.sub_project,#unitval,#prjmco,#gst,#per').css("border","1px solid #D3D3D3");
            $('#mode').css("border","2px solid #ec1313");
            alert("Please Enter mode");
            $('#mode').focus();
            return false;
            }
            if( billing_name == 0){
            $('.state,.sub_project,#unitval,#gst,#per,#mode,#prjmco').css("border","1px solid #D3D3D3");
            $('#billing_name').css("border","2px solid #ec1313");
            alert("Please Enter billing name");
            $('#billing_name').focus();
            return false;
            }
            if( date == 0){
             $('.state,.sub_project,#unitval,#gst,#per,#mode,#billing_name,#prjmco').css("border","1px solid #D3D3D3");
            $('#c_date').css("border","2px solid #ec1313");
            alert("Please Enter completion date");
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
   