<?php
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<!-- 
::Page Nomenclature::

# Module Name: RESCO Module
# Page Name: addvalue.php <self page name>
# About Page: This page is used for listing cleaning details for admin.
        
# Creation By: Manaswini Samantaray 
# Creation Date:  <page creation date>

# Modification By: Puja Verma
# Modification Date: 06-08-2022

# Linked Page(s): 

-->
<?php

  if(isset($_POST['unitupdate']))
  {
    $id = $_GET['p_id'];
    $project = $_POST['project'];
    $sub_project = $_POST['sub_project'];
    $org_nm = $_POST['org_nm'];
    $state_nm = $_POST['state_nm'];
    $unit = $_POST['unitval'];
    // $gst = $_POST['gst'];
    // $basic_amount = $_POST['basicamount'];
    // $gstamount = $_POST['GSTamount'];
    $resco_per = $_POST['per'];

    $mode = $_POST['mode'];
    $billing_name = $_POST['billing_name'];
    $completion_date = $_POST['c_date'];
    $date = date('y-m-d');
    $created_by=$_SESSION['ERP_SESS_ID'];

    $prj_update = mysqli_query($con,"UPDATE resco_valuation_add SET `project_id`='$project',`subproject_id`='$sub_project', `org_nm`='$org_nm', `state_nm`='$state_nm', `unit_value`='$unit',`gst`='',`basic_amount`='',`gst_amount`='',`resco_per`='$resco_per',`mode` = '$mode',`billing_name` = '$billing_name',`completion_date` = '$completion_date',`status` = '1',`created_by` = '$created_by',`present_date` = '$date',`apvl_status` = '0',`approvl_by` = '0' WHERE `id`='$id'");
    //$last_id = mysqli_insert_id($con);

    $prj_update_insert = mysqli_query($con,"INSERT INTO `resco_valuation_update` (`project_id`,`subproject_id`, `org_nm`, `state_nm`, `unit_value`,`gst`, `basic_amount`, `gst_amount`,`resco_per`,`mode`,`billing_name`,`completion_date`,`status`,`created_by`,`present_date`) VALUES ('$project','$sub_project', '$org_nm', '$state_nm', '$unit','','','','$resco_per','$mode','$billing_name','$completion_date','1','$created_by','$date')");

    if($prj_update && $prj_update_insert ){
      $msg="Value Evaluation Update Is Successfully";
      //header("Location:addvalue.php?p_id=$id");
     ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="addvalue.php?msg=<?php echo $msg; ?>&p_id=<?php echo $id; ?>"} , 6000);
      </script>
     <?php
    }
    else {
      $msgel="Unsuccessfull in Value Evaluation Updating...Retry Again";
    }
    //*************notification update time************//
    $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project);
    $ftch_prj=mysqli_fetch_object($get_prj);
    $prj_name=$ftch_prj->pname;
    $last_id = $id;
    $frstapprvl ="489, 615"; //489-deepika biswal 615-jogashish sir
    $status_type = "Updated";
    $notmsg = "New Valuation Of " . $prj_name . " ".$status_type . " By " .$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$last_id,"Value Evaluation",$billing_name ,"",$frstapprvl,"resco/resco_panel/valuation_listing.php",$created_by);

  }

//***************add value Evaluation****************//
if(isset($_POST['unitsbmt']))
{
  $project = $_POST['project'];
  $sub_project = $_POST['sub_project'];
  $org_nm = $_POST['org_nm'];
  $state_nm = $_POST['state_nm'];
  $unit = $_POST['unitval'];
  // $gst = $_POST['gst'];
  // $basic_amount = $_POST['basicamount'];
  // $gstamount = $_POST['GSTamount'];
  $resco_per = $_POST['per'];
  $mode = $_POST['mode'];
  $billing_name = $_POST['billing_name'];
  $completion_date = $_POST['c_date'];
  $created_by=$_SESSION['ERP_SESS_ID']; 
  $date = date('y-m-d');
  $query = mysqli_query($con,"SELECT * FROM `resco_valuation_add` WHERE `project_id` = '$project' AND `subproject_id` = '$sub_project' AND apvl_status IN('0','1','2')");
  
  if(mysqli_num_rows($query)<1)
  {
    $prj_details_insert = mysqli_query($con,"INSERT INTO `resco_valuation_add` (`project_id`,`subproject_id`, `org_nm`, `state_nm`, `unit_value`,`gst`, `basic_amount`, `gst_amount`,`resco_per`,`mode`,`billing_name`,`completion_date`,`status`,`created_by`,`present_date`) VALUES ('$project','$sub_project', '$org_nm', '$state_nm', '$unit','','','','$resco_per','$mode','$billing_name','$completion_date','1','$created_by','$date')");
    $last_id = mysqli_insert_id($con);

    $prj_update_insert = mysqli_query($con,"INSERT INTO `resco_valuation_update` (`project_id`,`subproject_id`, `org_nm`, `state_nm`, `unit_value`,`gst`, `basic_amount`, `gst_amount`,`resco_per`,`mode`,`billing_name`,`completion_date`,`status`,`created_by`,`present_date`) VALUES ('$project','$sub_project', '$org_nm', '$state_nm', '$unit','','','','$resco_per','$mode','$billing_name','$completion_date','1','$created_by','$date')");

    if($prj_details_insert ){
          $msg="Value Evaluation Add Is Successfully";
          //header("Location: addvalue.php?msg=$msg");
    }
    else {
       $msgel="Unsuccessfull in Value Evaluation Adding...Retry Again";
    }
  }
  else{
    $msgel="Already added..";
  }

  //*************notification************//
  $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project);
  $ftch_prj=mysqli_fetch_object($get_prj);
  $prj_name=$ftch_prj->pname;

  $frstapprvl ="489, 615"; //489-deepika biswal 615-jogashish sir
  $status_type = "Added";
  $notmsg = "New Valuation Of " . $prj_name . " ".$status_type . " By " .$_SESSION['ERP_SESS_FULLNAME'];
  sendWfnotification($con,$notmsg,$last_id,"Value Evaluation",$billing_name ,"",$frstapprvl,"resco/resco_panel/valuation_listing.php",$created_by);
}
?>
<?php
if(isset($_GET['p_id']))
{
  $id = $_GET['p_id'];
  $get_data = mysqli_query($con,"SELECT x.*, y.pname FROM resco_valuation_add x, prj_project y WHERE x.project_id = y.id AND x.`id` = '$id'");
  $fetch = mysqli_fetch_object($get_data);
}
/////////////////////////////////////////////////////////////
// if (isset($_POST['sub_p_check'])) {
//     $sub_project = $_POST['sub_project'];
//     $sql = "SELECT * FROM resco_valuation_add WHERE subproject_id='$sub_project'";
//     $results = mysqli_query($db, $sql);
//     if (mysqli_num_rows($results) > 0) {
//       echo "taken"; 
//     }else{
//       echo 'not_taken';
//     }
//     exit();
//   }
////////////////////////////////////////////////////////////
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
     
      <title> RESCO Value Evaluation : Suryam Group</title>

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
      <script type="text/javascript" src="../../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
      <!-- //Calendar -->

      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/> 
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">    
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
       <script>
      ////////////////get sub project AND orgnization name/////////////////   
      function load_subprj()
      {
        var project = $('#project').val();
        // var taken = "<?php// if(isset($msg)) { echo $msg;} ?>";
        // alert(taken);
        if(project !=''){
          $.ajax({
            url:'resco_ajax/val_evalutn_ajax/get_subproject.php',
            data:{prj_id:project},
            type:'POST',
            success:function(response){
              var sd = $.trim(response);
              $('#sub').html(sd);
              
            }
          });
        }
        else{
          $('#sub_p').html('');
        }
        //// organization /////
        $.ajax({
          url:'resco_ajax/val_evalutn_ajax/get_orgname.php',
          data:{prj_id:project},
          type:'POST',
          dataType: 'json',
          beforeSend: function(){
            //alert(this.data); 
          },
          success:function(response){

            $.each(response, function(i,v){
              
              if(this.getdata == '1'){
                $('#org_nm').val(this.org_id);
                $('#org').val(this.org_name);
              }
              if(this.getdata == '0'){
                $('#org_nm').val(' ');
                $('#org').val(' ');
              }

            });
          }
        });
      }
    </script>

      <!-- <script type="text/javascript">
        $(document).ready(function () {
          $("#gst").change(function(){ 
            var unit = parseFloat($("#unitval").val()); 
            var gst = parseFloat($("#gst").val());
            var basic = parseFloat((unit*100)/(100+gst));
      
            var gst_amount = parseFloat(unit - basic);
            // alert(gst_amount);
            $("#GSTamount").val(gst_amount.toFixed(2));
            $("#basicamount").val(basic.toFixed(2));
          }); 
        });
      </script>
      <script type="text/javascript">
        $(document).ready(function () {
          $("#unitval").keyup(function(){
            var unit = parseFloat($("#unitval").val()); 
            var gst = parseFloat($("#gst").val());
            if(unit != '' && gst != '' )
            {
              var basic = parseFloat((unit*100)/(100+gst));
              var gst_amount = parseFloat(unit - basic);
              //alert(gst_amount);
              $("#GSTamount").val(gst_amount.toFixed(2));
              $("#basicamount").val(basic.toFixed(2));
            }
          });
        }); 
      </script> -->
      <?php
      // if(isset($_GET['p_id']))
      // { 
        ?>
        <!-- <script type="text/javascript">
          $(document).ready(function () {

          $("#gst").change(function(){
            var unit = parseFloat($("#unitval").val()); 
            var gst = parseFloat($("#gst").val());
            var basic = parseFloat((unit*100)/(100+gst));
            var gst_amount = parseFloat(unit - basic);
            //alert(gst_amount);
            $("#GSTamount").val(gst_amount.toFixed(2));
            $("#basicamount").val(basic.toFixed(2));
            });
          }); 
         </script>
         <script type="text/javascript">
          $(document).ready(function () {
            $("#unitval").keyup(function(){
              var unit = parseFloat($("#unitval").val()); 
              var gst = parseFloat($("#gst").val());
              //var gst_amount = parseFloat((unit*gst)/100);
              var basic = parseFloat((unit*100)/(100+gst));
              var gst_amount = parseFloat(unit - basic);
              //alert(gst_amount);
              $("#GSTamount").val(gst_amount.toFixed(2));
              $("#basicamount").val(basic.toFixed(2));
            });
          }); 
        </script>
        <script type="text/javascript">
          $(document).ready(function () {
            var unit = parseFloat($("#unitval").val()); 
            var gst = parseFloat($("#gst").val());
            var basic = parseFloat((unit*100)/(100+gst));
            var gst_amount = parseFloat(unit - basic);
            //alert(gst_amount);
            $("#GSTamount").val(gst_amount.toFixed(2));
            $("#basicamount").val(basic.toFixed(2));
          });
        </script> -->
      <?php
      //}
      ?>
      <script>
        $(document).ready(function(){
          $('#unitval').keypress(function(event) {
            if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) 
            {
              event.preventDefault();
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
              <h4 class="page-header" style="font-weight: bolder; color: #752c2c; text-align: center;"><?php if(isset($_GET['p_id'])){ echo "Update Value Evaluation" ; }else { echo "Add Value Evaluation"; } ?></h4>
                <span><button onClick='javascript:location.href="valuation_listing.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                </span>
                <?php 
                if(isset($msg)) { 
                  echo "<b style=color:#33D15B;>".$msg."</b>";
                } ?>
                <?php if(isset($msgel)) { echo "<b style=color:#D71313;>".$msgel."</b>"; } ?>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <form name="form" method="post" class="forms-sample" enctype='multipart/form-data' >
              <fieldset>
                <legend><h5><b style="color: #752c2c;">Details: </b></h5>
                  <span style="font-size: 11px; font-weight: bolder; color: #b33c3c;">** Kindly don't refresh the page while entering Value Evaluation Details.</span>
                </legend>
                <div class="col-lg-12">
                  <div class="col-lg-4">  
                    <div class="form-group"> 
                      <label for="project">Project</label>
                      <select name="project" id="project" class="form-control state" onchange="load_subprj();">
                        <?php
                        $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='RESCO'");
                        $selected = "selected";
                        if(mysqli_num_rows($getprj) > 0)
                        {
                          echo "<option value=''>--SELECT PROJECT--</option>";
                          while($ftchprj = mysqli_fetch_object($getprj))
                          {
                            if(isset($_GET['p_id'])){ ?>
                              <option value="<?php echo $ftchprj->id;?>" <?php if($ftchprj->id==$fetch->project_id ) { echo "selected"; }?> > <?php echo $ftchprj->pname;?></option>
                            <?php
                            }
                            else{
                              echo '<option value="'. $ftchprj->id . '">'.$ftchprj->pname.'</option>';
                            }
                            
                          }
                        }
                        else{
                          echo "<option value=''>Data Not Available</option>";
                        }
                        ?>
                      </select> 
                    </div>
                    <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="prjmsg"></strong> 
                    </div>
                  </div>
                  <div class="col-lg-4">  
                    <div class="form-group" id="sub"> 
                      <label for="sub_project">Sub Project</label>
                      <select name="sub_project" id="sub_p" class="form-control">  
                        <?php 
                        $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$fetch->project_id' AND `status`='1'");
                        echo "<option value=''>--Select-Sub-Project--</option>";
                        if(mysqli_num_rows($sub_project) > 0){
                          
                          while($sub_project_name = mysqli_fetch_object($sub_project))
                          {
                            if(isset($_GET['p_id'])){ 
                            ?>
                            <option value="<?php echo $sub_project_name->id; ?>" <?php if($sub_project_name->id == $fetch->subproject_id){ echo "selected";} ?> > <?php echo $sub_project_name->spname; ?></option> 
                             <?php 
                            }
                            else{
                              if($sub_project_name->pid!=0){
                                echo "<option value='".$sub_project_name->id."'>".$sub_project_name->spname."</option>";
                              }
                            }
                          }
                        }
                        ?>                 
                      </select> 
                    </div>
                    <div class="col-md-12" id="errorsubp" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="subpmsg"></strong> 
                    </div>
                  </div>
                  <div class="col-lg-4">  
                    <div class="form-group" > 
                      <label for="org_nm">Organization</label>
                      <?php
                      if(isset($_GET['p_id']))
                      { 
                        $get_org = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='".$fetch->org_nm."' ");
                        $ftch_org = mysqli_fetch_object($get_org);

                        $org_name = ( $get_org->num_rows > 0 ) ? $ftch_org->organisation : 'NA';
                      }
                      ?>
                      <input type="hidden" name="org_nm" id="org_nm" class="form-control" autocomplete="off" value="<?php if(isset($_GET['p_id'])){ echo $fetch->org_nm ; }?>" readonly>
                      <input type="text" name="org" id="org" class="form-control" autocomplete="off" readonly value="<?php if(isset($_GET['p_id'])){ echo $org_name; }?>">
                    </div>
                    <div class="col-md-12" id="errororg" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>   
                    </div>
                  </div>
                  <!-- <div class="col-lg-3">  
                    <div class="form-group gst" > 
                      <label for="gst">GST</label>
                      <select name="gst" id="gst" class="form-control">
                        <?php
                        //if(isset($_GET['p_id']))
                        { ?>
                          <option value="">--Select GST--</option>
                          <option value="5" <?php //if($fetch->gst=='5') { echo "selected";}?>>5%</option>
                          <option value="12" <?php //if($fetch->gst=='12') { echo "selected";}?>>12%</option>
                          <option value="18" <?php// if($fetch->gst=='18') { echo "selected";}?>>18%</option>
                          <option value="28" <?php //if($fetch->gst=='28') { echo "selected";}?>>28%</option>
                          <?php
                        //}else{ ?>
                          <option value="">--Select GST--</option>
                          <option value="5">5%</option>
                          <option value="12">12%</option>
                          <option value="18">18%</option>
                          <option value="28">28%</option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-md-12" id="errorgst" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="gstmsg"></strong>   
                    </div>
                  </div>   -->
                </div>
                <div class="col-lg-12">
                  <div class="col-lg-4">  
                    <div class="form-group"> 
                      <label for="State">State</label>
                      <select name="state_nm" id="state_nm" class="form-control">
                        <?php
                        $get_stat = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1' ORDER BY `sname` ASC");
                        $selected = "selected";
                        if(mysqli_num_rows($get_stat) > 0)
                        {
                          echo "<option value=''>--SELECT STATE--</option>";
                          while($ftchstat = mysqli_fetch_object($get_stat))
                          {
                            if(isset($_GET['p_id'])){ ?>
                              <option value="<?php echo $ftchstat->id;?>" <?php if($ftchstat->id==$fetch->state_nm ) { echo "selected"; }?> > <?php echo $ftchstat->sname;?></option>
                            <?php
                            }
                            else{
                              echo '<option value="'. $ftchstat->id . '">'.$ftchstat->sname.'</option>';
                            }
                            
                          }
                        }
                        else{
                          echo "<option value=''>Data Not Available</option>";
                        }
                        ?>
                      </select> 
                    </div>
                    <div class="col-md-12" id="errorstat" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="statmsg"></strong> 
                    </div>
                  </div> 
                  <div class="col-lg-4">  
                    <div class="form-group" > 
                      <label for="unitval">Unit Value</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="unitval" id="unitval" class="form-control" autocomplete="off" value="<?php if(isset($_GET['p_id'])){ echo $fetch->unit_value ; }?>">
                      </div>
                    </div>
                    <div class="col-md-12" id="erroruntvl" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="untvlmsg"></strong>   
                    </div>
                  </div>
                  <div class="col-lg-4">  
                    <div class="form-group" > 
                      <label for="per">RESCO Period (in Year)</label>
                      <input type="text" name="per" id="per" class="form-control" onkeypress="return validateNumber(event);" autocomplete="off" value="<?php if(isset($_GET['p_id'])){ echo $fetch->resco_per ; }?>" maxlength="2">
                    </div>
                    <div class="col-md-12" id="errorper" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="permsg"></strong>   
                    </div> 
                  </div>
                </div> 
                <div class="col-lg-12">  
                  <!-- <div class="col-lg-3">  
                    <div class="form-group" > 
                      <label for="GSTamount">GST Amount</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="GSTamount" id="GSTamount" class="form-control" readonly>
                      </div>
                    </div>
                  </div> -->
                  <!-- <div class="col-lg-3">  
                    <div class="form-group" > 
                      <label for="basicamount">Total Amount</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="basicamount" id="basicamount" class="form-control" onkeypress="return validateNumber(event);" autocomplete="off" readonly>
                      </div>
                    </div>
                  </div> -->
                  <div class="col-lg-4">  
                    <div class="form-group mode" > 
                      <label for="mode">Mode</label>
                      <select name="mode" id="mode" class="form-control">
                        <?php
                        if(isset($_GET['p_id']))
                        { ?>
                          <option value="">--Select Mode--</option>
                          <option value="Monthly" <?php if($fetch->mode=="Monthly"){ echo "selected"; }?>>Monthly </option>
                          <option value="Quarterly" <?php if($fetch->mode=="Quarterly"){ echo "selected"; }?>>Quarterly </option>
                          <option value="Half Yearly" <?php if($fetch->mode=="Half Yearly"){ echo "selected"; }?>>Half Yearly </option>
                          <option value="Yearly" <?php if($fetch->mode=="Yearly"){ echo "selected"; }?>>Yearly </option>
                                  <?php
                        }else{ ?>
                          <option value="">--Select Mode--</option>
                          <option value="Monthly">Monthly</option>
                          <option value="Quarterly">Quarterly</option>
                          <option value="Half Yearly">Half Yearly</option>
                          <option value="Yearly">Yearly</option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-md-12" id="errormod" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="modmsg"></strong>   
                    </div> 
                  </div>
                  <div class="col-lg-4">  
                    <div class="form-group" > 
                      <label for="billing_name">Billing Name</label>
                      <input type="text" name="billing_name" id="billing_name" class="form-control" autocomplete="off" value="<?php if(isset($_GET['p_id'])){ echo $fetch->billing_name ; }?>">
                    </div>
                    <div class="col-md-12" id="errorbil" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="bilmsg"></strong>   
                    </div>   
                  </div>
                  <div class="col-lg-4">  
                    <div class="form-group" > 
                      <label for="c_date">Completion Date</label>
                      <input type="text" name="c_date" id="c_date" class="form-control date" autocomplete="off" value="<?php if(isset($_GET['p_id'])){ echo $fetch->completion_date ; }?>">
                    </div>
                    <div class="col-md-12" id="errordt" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="dtmsg"></strong>   
                    </div>    
                  </div>  
                </div>
              </fieldset>
              <div class="col-lg-12">
                 <input type="submit" name="<?php if(isset($_GET['p_id'])){ echo "unitupdate";}else{ echo "unitsbmt";} ?>"  id="unitsbmt" value="<?php if(isset($_GET['p_id'])){ echo "UPDATE";}else{ echo "SUBMIT";} ?>"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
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
          var project = $("#project").val();
          var sub_project = $("#sub_p").val();
          var org_nm = $("#org_nm").val();
          var state_nm = $("#state_nm").val();
          var unitval = $("#unitval").val(); 
          // var gst = $("#gst").val();
          var basic = $("#basicamount").val();
          var gstamount = $("#GSTamount").val();
          var per = $("#per").val();
          var mode = $("#mode").val();
          var billing_name = $("#billing_name").val();
          var c_date = $("#c_date").val();

          if( project ==''){
            $("#prjmsg").html("! Please Select The Project");
            $("#errorprj").show().delay(6000).fadeOut();
            $('#project').css("border","2px solid #ec1313");
            $('#project').focus();
            return false;
          }
          if( sub_project ==''){
            $('#project').css("border","1px solid #D3D3D3");
            $("#subpmsg").html("! Please Select The Sub Project");
            $("#errorsubp").show().delay(6000).fadeOut();
            $('#sub_p').css("border","2px solid #ec1313");
            $('#sub_p').focus();
            return false;
          }
          if( org_nm =='' || org_nm =='0'){
            $('#project').css("border","1px solid #D3D3D3");
            $("#orgmsg").html("! Please Provide The Currect Organization");
            $("#errororg").show().delay(6000).fadeOut();
            $('#org_nm').css("border","2px solid #ec1313");
            $('#org_nm').focus();
            return false;
          }
          if( state_nm ==''){
            $('#project,#sub_p').css("border","1px solid #D3D3D3");
            $("#statmsg").html("! Please Select The State Name");
            $("#errorstat").show().delay(6000).fadeOut();
            $('#state_nm').css("border","2px solid #ec1313");
            $('#state_nm').focus();
            return false;
          }
          if( unitval ==''){
            $('#project,#sub_p,#state_nm').css("border","1px solid #D3D3D3");
            $("#untvlmsg").html("! Please Provide The Unit Value");
            $("#erroruntvl").show().delay(6000).fadeOut();
            $('#unitval').css("border","2px solid #ec1313");
            $('#unitval').focus();
            return false;
          }
          // if( gst ==''){
          //   $('#project,#sub_p,#unitval').css("border","1px solid #D3D3D3");
          //   $("#gstmsg").html("! Please Select The GST");
          //   $("#errorgst").show().delay(6000).fadeOut();
          //   $('#gst').css("border","2px solid #ec1313");
          //   $('#gst').focus();
          //   return false;
          // }
          if( per == ''){
            $('#project,#sub_p,#unitval,#gst,#state_nm').css("border","1px solid #D3D3D3");
            $("#permsg").html("! Please Provide The Year");
            $("#errorper").show().delay(6000).fadeOut();
            $('#per').css("border","2px solid #ec1313");
            $('#per').focus();
            return false;
          }
          if( mode == ''){
            $('#project,#sub_p,#unitval,#gst,#state_nm').css("border","1px solid #D3D3D3");
            $("#modmsg").html("! Please Select The Mode");
            $("#errormod").show().delay(6000).fadeOut();
            $('#mode').css("border","2px solid #ec1313");
            $('#mode').focus();
            return false;
          }
          if( billing_name == ''){
            $('#project,#sub_p,#unitval,#gst,#mode,#state_nm').css("border","1px solid #D3D3D3");
            $("#bilmsg").html("! Please Provide The Billing Name");
            $("#errorbil").show().delay(6000).fadeOut();
            $('#billing_name').css("border","2px solid #ec1313");
            $('#billing_name').focus();
            return false;
          }if( c_date == ''){
            $('#project,#sub_p,#unitval,#gst,#mode,#billing_name,#state_nm').css("border","1px solid #D3D3D3");
            $("#dtmsg").html("! Please Provide The Completion Date");
            $("#errordt").show().delay(6000).fadeOut();
            $('#c_date').css("border","2px solid #ec1313");
            $('#c_date').focus();
            return false;
          }
          else {
              return true;
          }
        });
      });
    </script>
    <script>
      $(function() {    
        $("#project").chosen();
        $("#sub_p").chosen();
        $("#gst").chosen();
        $("#mode").chosen();
        $("#state_nm").chosen();
      });
    </script>
    <script>
      $('document').ready(function(){
       var subprj_name = false;
        $('#sub').on('change', function(){
          var sub_p = $('#sub_p').val();
          var project = $('#project').val();
          //alert(sub_p);
          if (sub_p == '') {
            subprj_name = false;
            $("#subpmsg").html("");
            $("#errorsubp").show("");
            return;
          }
          if (sub_p != ''){
            $.ajax({
              url: 'resco_ajax/val_evalutn_ajax/getcheck_subprj_avaibility.php',
              type: 'POST',
              data: {sub_p : sub_p,project :project},
              success: function(response){

                if (response == '1' ) {
                  subprj_name = false;
                  $("#subpmsg").html("! Sorry... Sub Project Already Taken");
                  $("#errorsubp").show().delay(6000).fadeOut();
                  $("#unitval,#per,#billing_name,#c_date,#unitsbmt").prop('disabled',true);
                  $("#gst,#mode").prop('disabled',true).trigger('chosen:updated');

                }else if (response == '0') {
                  subprj_name = true;
                  // $("#subpmsg").html("! Username Available");
                  // $("#errorsubp").show();
                  $("#unitval,#per,#billing_name,#c_date,#unitsbmt").prop('disabled',false);
                  $("#gst,#mode").prop('disabled',false).trigger('chosen:updated');
                  $("#errorsubp").hide();
                }
              }
            });
          }
        });
      });
    </script>
  </html>
  