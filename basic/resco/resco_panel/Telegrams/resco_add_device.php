<?php
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php
// if(isset($_GET['p_id']))
// {
  // $p_id = $_GET['p_id'];
  // $sub_id = $_GET['sub_id'];
  // $unit = urldecode($_GET['unit']);
  //urldecode($_GET['url']);
  //echo $unit; exit;
  //////////////////Device add data part/////////////////
  if(isset($_POST['device_sbmt']))
  {
    $project =  mysqli_real_escape_string($con, $_POST['project']);
    $sub_project =  mysqli_real_escape_string($con, $_POST['sub_project']);
    $unit =  mysqli_real_escape_string($con, $_POST['billing_milston']);
    $devicename =  mysqli_real_escape_string($con, $_POST['device_name']);
    $devicekey1 =  mysqli_real_escape_string($con, $_POST['device_key']);
    $devicekey = str_replace(' ', '_', trim($devicekey1));
    // $project = $p_id;
    // $sub_project = $sub_id;
    // $unit = mysqli_real_escape_string($con, $unit);
    $category =  $_POST['category']  ;
    $unit_created_on = mysqli_real_escape_string($con,$_POST['created_date']);
    $device_no =  mysqli_real_escape_string($con,$_POST['device_nu']);
    $expiry_date =  mysqli_real_escape_string($con,$_POST['expiry_date']);
    $brand =  mysqli_real_escape_string($con,$_POST['brand']);
    $brand_model =  mysqli_real_escape_string($con,$_POST['brand_model']);
    $start_hr =  mysqli_real_escape_string($con,$_POST['start_hr']);
    $start_min =  mysqli_real_escape_string($con,$_POST['start_min']);
    $end_hr =  mysqli_real_escape_string($con,$_POST['end_hr']);
    $end_min =  mysqli_real_escape_string($con,$_POST['end_min']);
    $tags =  mysqli_real_escape_string($con,$_POST['tags']);
    $mtr_type = '';
    $created_by = $_SESSION['ERP_SESS_ID'];
    $date = date('Y-m-d H:i:s');
    /*if($unit == "GIRL'S HOSTEL"){
      $unit = "GIRL\'S HOSTEL";
    } else {
      $unit = $unit;
    }*/
    if($category == 'Inverter')
    {
      $panel_brand =  mysqli_real_escape_string($con,$_POST['panel_brand']);
      $panel_model =  mysqli_real_escape_string($con,$_POST['panel_model']);
      $dc_capacity = mysqli_real_escape_string($con,$_POST['dc_capacity']);
      $ac_capacity =  mysqli_real_escape_string($con,$_POST['ac_capacity']);
      $panel_count =  mysqli_real_escape_string($con,$_POST['panel_count']);
      $device = mysqli_query($con,"INSERT INTO `resco_device_details`(`project`,`sub_project`,`unit`,`category`,`device_name`,`device_key`,`unit_created`,`device_ph`,`expiry_dt`,`brand`,`brand_model`,`operational_start_hr`,`operational_start_min`,`operational_end_hr`,`operational_end_min`,`panel_brand`,`panel_model`,`dc_capacity`,`ac_capacity`,`panel_count`,`tags`,`meter_type`,`created_by`,`created_on`,`status`) VALUES ('$project','$sub_project','$unit','$category','$devicename','$devicekey','$unit_created_on','$device_no','$expiry_date','$brand','$brand_model','$start_hr','$start_min','$end_hr','$end_min','$panel_brand','$panel_model','$dc_capacity','$ac_capacity','$panel_count','$tags','$mtr_type','$created_by','$date','1')");
      $get_last_id = mysqli_insert_id($con);
    }
    else if($category == 'WMS')
    {
      $device = mysqli_query($con,"INSERT INTO `resco_device_details`(`project`,`sub_project`,`unit`,`category`,`device_name`,`device_key`,`unit_created`,`device_ph`,`expiry_dt`,`brand`,`brand_model`,`operational_start_hr`,`operational_start_min`,`operational_end_hr`,`operational_end_min`,`tags`,`created_by`,`created_on`,`status`) VALUES ('$project','$sub_project','$unit','$category','$devicename','$devicekey','$unit_created_on','$device_no','$expiry_date','$brand','$brand_model','$start_hr','$start_min','$end_hr','$end_min','$tags','$created_by','$date','1')");
      $get_last_id = mysqli_insert_id($con);  
    }
    else if($category == 'Meter')
    {
      $meter_type =  mysqli_real_escape_string($con,$_POST['meter_type']);
      $device = mysqli_query($con,"INSERT INTO `resco_device_details`(`project`,`sub_project`,`unit`,`category`,`device_name`,`device_key`,`unit_created`,`device_ph`,`expiry_dt`,`brand`,`brand_model`,`operational_start_hr`,`operational_start_min`,`operational_end_hr`,`operational_end_min`,`meter_type`,`tags`,`created_by`,`created_on`,`status`) VALUES ('$project','$sub_project','$unit','$category','$devicename','$devicekey','$unit_created_on','$device_no','$expiry_date','$brand','$brand_model','$start_hr','$start_min','$end_hr','$end_min','$meter_type','$tags','$created_by','$date','1')");
      $get_last_id = mysqli_insert_id($con);
    }
    if($device){
      $msg ="Your Device Added Successfully";

      //*************notification Add time************//
      $apprv_id ="574"; //574 -bikram rout 
      $status_type = "Added";
      $created_id = $_SESSION['ERP_SESS_ID'];
      $last_id = $get_last_id ;
      $notmsg = "New Device " . $devicename . " Unit Key " .$devicekey . " " . $status_type . " By " .$_SESSION['ERP_SESS_FULLNAME']. " For " . $unit;
      sendWfnotification($con,$notmsg,$last_id,"Device Details",$devicekey ,"",$apprv_id,"resco/resco_panel/resco_device_list.php",$created_id);
      

    }
    else {
      $msgel="Unsuccessfull In Added RESCO Device...Retry Again";
    }
   
  }
  ?>
  <?php
  ///////////////////UPDATE DEVICE DATA ///////////////
  if(isset($_POST['device_update']))
  {
    $hidden_id =  mysqli_real_escape_string($con, $_POST['hidden_id']);

    $project =  mysqli_real_escape_string($con, $_POST['project']);
    $sub_project =  mysqli_real_escape_string($con, $_POST['sub_project']);
    $unit =  mysqli_real_escape_string($con, $_POST['billing_milston']);
    $devicename =  mysqli_real_escape_string($con, $_POST['device_name']);
    $devicekey1 =  mysqli_real_escape_string($con, $_POST['device_key']);
    $devicekey = str_replace(' ', '_', trim($devicekey1));
    // $project = $p_id;
    // $sub_project = $sub_id;
    // $unit = mysqli_real_escape_string($con, $unit);
    $category =  $_POST['category']  ;
    $unit_created_on = mysqli_real_escape_string($con,$_POST['created_date']);
    $device_no =  mysqli_real_escape_string($con,$_POST['device_nu']);
    $expiry_date =  mysqli_real_escape_string($con,$_POST['expiry_date']);
    $brand =  mysqli_real_escape_string($con,$_POST['brand']);
    $brand_model =  mysqli_real_escape_string($con,$_POST['brand_model']);
    $start_hr =  mysqli_real_escape_string($con,$_POST['start_hr']);
    $start_min =  mysqli_real_escape_string($con,$_POST['start_min']);
    $end_hr =  mysqli_real_escape_string($con,$_POST['end_hr']);
    $end_min =  mysqli_real_escape_string($con,$_POST['end_min']);
    $tags =  mysqli_real_escape_string($con,$_POST['tags']);
    $mtr_type = '';
    $created_by = $_SESSION['ERP_SESS_ID'];
    $date = date('Y-m-d H:i:s');
    /*if($unit == "GIRL'S HOSTEL"){
      $unit = "GIRL\'S HOSTEL";
    } else {
      $unit = $unit;
    }*/
    if($category == 'Inverter')
    {
      $panel_brand =  mysqli_real_escape_string($con,$_POST['panel_brand']);
      $panel_model =  mysqli_real_escape_string($con,$_POST['panel_model']);
      $dc_capacity = mysqli_real_escape_string($con,$_POST['dc_capacity']);
      $ac_capacity =  mysqli_real_escape_string($con,$_POST['ac_capacity']);
      $panel_count =  mysqli_real_escape_string($con,$_POST['panel_count']);
      $device = mysqli_query($con, "UPDATE `resco_device_details` SET `project`='$project', `sub_project`='$sub_project', `unit`='$unit', `category`='$category', `device_name`='$devicename', `device_key`='$devicekey', `unit_created`='$unit_created_on', `device_ph`='$device_no', `expiry_dt`='$expiry_date', `brand`='$brand', `brand_model`='$brand_model', `operational_start_hr`='$start_hr',`operational_start_min`='$start_min', `operational_end_hr`='$end_hr', `operational_end_min`='$end_min',`panel_brand`='$panel_brand', `panel_model`='$panel_model', `dc_capacity`='$dc_capacity', `ac_capacity`='$ac_capacity', `panel_count`='$panel_count', `tags`='$tags', `meter_type`='$mtr_type', `created_by`='$created_by', `created_on`='$date', `status`='1', `apval_status`='0', `aproval_by`='0' WHERE id='$hidden_id' ");
    }
    else if($category == 'WMS')
    {
      $device = mysqli_query($con, "UPDATE `resco_device_details` SET `project`='$project', `sub_project`='$sub_project', `unit`='$unit', `category`='$category', `device_name`='$devicename', `device_key`='$devicekey', `unit_created`='$unit_created_on', `device_ph`='$device_no', `expiry_dt`='$expiry_date', `brand`='$brand', `brand_model`='$brand_model', `operational_start_hr`='$start_hr',`operational_start_min`='$start_min', `operational_end_hr`='$end_hr', `operational_end_min`='$end_min', `tags`='$tags', `created_by`='$created_by', `created_on`='$date', `status`='1', `apval_status`='0', `aproval_by`='0' WHERE id='$hidden_id' ");
    }
    else if($category == 'Meter')
    {
      $meter_type =  mysqli_real_escape_string($con,$_POST['meter_type']);

      $device = mysqli_query($con, "UPDATE `resco_device_details` SET `project`='$project', `sub_project`='$sub_project', `unit`='$unit', `category`='$category', `device_name`='$devicename', `device_key`='$devicekey', `unit_created`='$unit_created_on', `device_ph`='$device_no', `expiry_dt`='$expiry_date', `brand`='$brand', `brand_model`='$brand_model', `operational_start_hr`='$start_hr',`operational_start_min`='$start_min', `operational_end_hr`='$end_hr', `operational_end_min`='$end_min', `tags`='$tags', `meter_type`='$meter_type', `created_by`='$created_by', `created_on`='$date', `status`='1', `apval_status`='0', `aproval_by`='0' WHERE id='$hidden_id' ");
    }
    if($device){
      $msg ="Your Device Updated Successfully";

      //*************notification Update time************//
      $apprv_id ="574"; //574 -bikram rout 
      $status_type = "Updated";
      $created_id = $_SESSION['ERP_SESS_ID'];
      $last_id = $_GET['id'];
      $notmsg = "New Device " . $devicename . " Unit Key " .$devicekey . " " . $status_type . " By " .$_SESSION['ERP_SESS_FULLNAME']. " For " . $unit;
      sendWfnotification($con,$notmsg,$last_id,"Device Details",$devicekey ,"",$apprv_id,"resco/resco_panel/resco_device_list.php",$created_id);
      ?>
     
      <!-- <script type="text/javascript">
        setTimeout(function(){location.href="add_device.php?msg=<?php echo $msg; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unit=<?php echo $unit; ?>"} , 100);
      </script> -->
      <?php

    }
    else {
      $msgel="Unsuccessfull In Updating RESCO Device...Retry Again";
    }
   
  }

  ?>
  <?php
  //////////////////Retrive all data /////////////////
    if(isset($_GET['id']))
    {
      $id = $_GET['id'];
      $data = mysqli_query($con,"SELECT * FROM `resco_device_details` WHERE id ='$id'");
      $fetch = mysqli_fetch_object($data);
    }
  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO DEVICE : Suryam Group</title>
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
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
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
      <script>
        ////////////////get sub project name/////////////////   
        function load_subprj(){
          var project = $('#project').val();
          if(project !=''){
            $.ajax({
              url:'resco_ajax/device_ajx/get_subproject.php',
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
            $("#billing_milston").val('');
            $("#device_name").val(''); 
            $("#device_key").val('');
            $("#created_date").val('');
            $("#device_nu").val('');
            $("#expiry_date").val('');
            $("#brand").val('');
            $("#brand_model").val('');
            $("#category").val('');
            $("#start_hr").val('');
            $("#start_min").val('');
            $("#end_hr").val('');
            $("#end_min").val('');
            $("#panel_brand").val('');
            $("#panel_model").val('');
            $("#dc_capacity").val('');
            $("#ac_capacity").val('');
            $("#panel_count").val('');
            $("#tags").val('');
            $("#meter_type").val('');
          }
        }
      </script>
      <script>
        //////////////get billing milstone ///////////
        function load_bilmilston()
        {
          var project = $('#project').val();
          var sub_p = $('#sub_p').val();
          if(sub_p !=''){
            $.ajax({
              url:'resco_ajax/device_ajx/get_bilmilston.php',
              data:{prj_id:project,sub_p:sub_p},
              type:'POST',
              success:function(response){
                var sd = $.trim(response);
                $('#billing_milston').html(sd);
              }
            });
          }
          else{
            $('#billing_milston').html('');
          }
        }
      </script>
      
      <script>
        $(document).ready(function(){
          $('#unitsbmt').hide();
          $("#category").change(function(){
            var category = $("#category").val();
            // var project = $("#project").val();
            // var sub_project = $("#sub_project").val();
            // var unit = $("#unit").val();
            if(category == 'Inverter')
            {
              $.ajax({
                url:"resco_ajax/device_ajx/inverter_form.php",
                //url:"inverter_form.php",
                type:'POST',
                data:{category:category},
                success:function(data) {
                  var sd = $.trim(data);
                  $("#form").html(sd);
                  $('#unitsbmt').show();
                }
              });
            }
            else if(category == 'WMS')
            {
              $.ajax({
                url:"resco_ajax/device_ajx/wms_form.php",
                type:'POST',
                data:{category:category},
                success:function(data) {
                  var sd = $.trim(data);
                  $("#form").html(sd);
                  $('#unitsbmt').show();
                }
              });
            }
            else if(category == 'Meter')
            {
              $.ajax({
                url:"resco_ajax/device_ajx/meter_form.php",
                type:'POST',
                data:{category:category},
                success:function(data) {
                  var sd = $.trim(data);
                  $("#form").html(sd);
                  $('#unitsbmt').show();
                }
              });
            }
            else{
              $("#form").html('');
              $('#unitsbmt').hide();
              alert("Please Choose a category");
            }
          });
        });
      </script>
      
      <?php 
      //**********edit part ajax meter wms inverter start************//
      if(isset($_GET['id']))
      { 
        ?>
        <script type="text/javascript">
        $(document).ready(function () {
            loadmypage();
            $('#unitsbmt').show();
          });
        function loadmypage()
        {
          var category = $("#category").val();
          var hidden_id = $("#hidden_id").val();
          if(category == 'Inverter')
          {
            $.ajax({
              url:"resco_ajax/device_ajx/inverter_form.php",
              type:'POST',
              data:{category:category,hidden_id:hidden_id},
              success:function(data) {
                var sd = $.trim(data);
                $("#form").html(sd);
                // $('#unitsbmt').show();
              }
            });
          }
          else if(category == 'WMS')
          {
            $.ajax({
              url:"resco_ajax/device_ajx/wms_form.php",
              type:'POST',
              data:{category:category,hidden_id:hidden_id},
              success:function(data) {
                var sd = $.trim(data);
                $("#form").html(sd);
                // $('#unitsbmt').show();
              }
            });
          }
          else if(category == 'Meter')
          {
            $.ajax({
              url:"resco_ajax/device_ajx/meter_form.php",
              type:'POST',
              data:{category:category,hidden_id:hidden_id},
              success:function(data) {
                var sd = $.trim(data);
                $("#form").html(sd);
                // $('#unitsbmt').show();
              }
            });
          }
        }
        </script>
      <?php 
      } 
      //************edit part ajax meter wms inverter end************//
      ?>
      <script>
        // Form Validation
        $(document).ready(function(){
          $("#unitsbmt").click(function(){     
            var project = $("#project").val();
            var sub_p = $("#sub_p").val();
            var billing_milston = $("#billing_milston").val();
            var device_name = $("#device_name").val(); 
            var device_key = $("#device_key").val();
            var unit_created = $("#created_date").val();
            var device_ph = $("#device_nu").val();
            var expiry_dt = $("#expiry_date").val();
            var brand = $("#brand").val();
            var brand_model = $("#brand_model").val();
            var category = $("#category").val();
            if( project ==''){
            $("#prjmsg").html("! Please Select The Project");
            $("#errorprj").show().delay(6000).fadeOut();
            $('#project').css("border","2px solid #ec1313");
            $('#project').focus();
            return false;
            }
            if( sub_p ==''){
              $('#project').css("border","1px solid #D3D3D3");
              $("#subpmsg").html("! Please Select The Sub Project");
              $("#errorsubp").show().delay(6000).fadeOut();
              $('#sub_p').css("border","2px solid #ec1313");
              $('#sub_p').focus();
              return false;
            }
            if( billing_milston =='' || billing_milston =='0'){
              $('#project').css("border","1px solid #D3D3D3");
              $("#bilmilmsg").html("! Please Select The Billing Milestone");
              $("#errorbilmil").show().delay(6000).fadeOut();
              $('#billing_milston').css("border","2px solid #ec1313");
              $('#billing_milston').focus();
              return false;
            }
            if(device_name == 0)
            {
              $('#device_name').css("border","2px solid #ec1313");
              alert("Please provide the device name");
              $('#device_name').focus();
              return false;
            }
            if( device_key == 0){
              $('#device_name').css("border","1px solid #D3D3D3");
              $('#device_key').css("border","2px solid #ec1313");
              alert("Please provide the device key");
              $('#device_key').focus();
              return false;
            }
            // if( unit_created == 0){
            //   $('#device_key').css("border","1px solid #D3D3D3");
            // $('#created_date').css("border","2px solid #ec1313");
            // alert("Please provide the unit created date");
            // $('#created_date').focus();
            // return false;
            // }

            // if( device_ph == 0){
            //   $('#created_date').css("border","1px solid #D3D3D3");
            // $('#device_nu').css("border","2px solid #ec1313");
            // alert("Please provide the device's phone number");
            // $('#device_nu').focus();
            // return false;
            // }
            // if(device_ph.length != 10)
            // {
            //    $('#created_date').css("border","1px solid #D3D3D3");
            // $('#device_nu').css("border","2px solid #ec1313");
            // alert("Please provide valid device's phone number");
            // $('#device_nu').focus();
            // return false;
            // }

            // if( expiry_dt == 0){
            //   $('#device_nu').css("border","1px solid #D3D3D3");
            // $('#expiry_date').css("border","2px solid #ec1313");
            // alert("Please provide the expiry date");
            // $('#expiry_date').focus();
            // return false;
            // }

            if( brand == 0){
              $('#expiry_date').css("border","1px solid #D3D3D3");
              $('#brand').css("border","2px solid #ec1313");
              alert("Please provide the brand");
              $('#brand').focus();
              return false;
            }
            if( brand_model == 0){
              $('#brand').css("border","1px solid #D3D3D3");
              $('#brand_model').css("border","2px solid #ec1313");
              alert("Please provide the brand model");
              $('#brand_model').focus();
              return false;
            }

            if( category == 'Inverter')
            {
              var ac_capacity = $("#ac_capacity").val();
              if( ac_capacity == 0){
                $('#brand_model').css("border","1px solid #D3D3D3");
                $('#ac_capacity').css("border","2px solid #ec1313");
                alert("Please provide ac capacity");
                $('#ac_capacity').focus();
                return false;
              }
            }
            if( category == 'Meter')
            {
              var meter_type = $("#meter_type").val();
              if( meter_type == 0){
                $('#brand_model').css("border","1px solid #D3D3D3");
                $('#meter_type').css("border","2px solid #ec1313");
                alert("Please provide meter type");
                $('#meter_type').focus();
                return false;
              }
            }
            else {
              return true;
            }

          });
        });
      </script>
      <style type="text/css">
        input[type="text"]::placeholder { 
          text-align: right;
          color: red;
        }
        input[type="Numbers"]::placeholder { 
          text-align: right;
          color: red;
        }
      </style>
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
              <h4 class="page-header"><?php if(isset($_GET['category'])){ echo "DEVICE DETAILS"; } else{ echo "ADD DEVICE";}?></h4>
              <span>
                <span>
                  <button onClick='javascript:location.href="resco_device_list.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                </span>
              </span>
              <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
              <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
              <form name="actual" method="post" class="forms-sample" enctype='multipart/form-data'>
                <!-- <input type="hidden" name="project" id="project" class="form-control" value="<?php //echo $p_id;?>"> -->
                <!-- <input type="hidden" name="sub_project" id="sub_project" class="form-control" value="<?php //echo $sub_id;?>">
                <input type="hidden" name="unit" id="unit" class="form-control" value="<?php //echo $unit;?>"> -->
                <?php
                if(isset($_GET['id']))
                {
                  $id = $_GET['id'];
                  ?>
                  <input type="hidden" name="hidden_id" id="hidden_id" class="form-control" value="<?php echo $id;?>">
                  <?php
                }
                ?>
                <div class="col-lg-12">
                  <div class="col-lg-3">  
                    <div class="form-group"> 
                      <label for="project">Project</label>
                      <select name="project" id="project" class="form-control" onchange="load_subprj();">
                        <?php
                        $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='RESCO'");
                        $selected = "selected";
                        if(mysqli_num_rows($getprj) > 0)
                        {
                          echo "<option value=''>--SELECT PROJECT--</option>";
                          while($ftchprj = mysqli_fetch_object($getprj))
                          {
                            if(isset($_GET['id'])){ ?>
                              <option value="<?php echo $ftchprj->id;?>" <?php if($ftchprj->id==$fetch->project ) { echo "selected"; }?> > <?php echo $ftchprj->pname;?></option>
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
                  <div class="col-lg-3">  
                    <div class="form-group" id="sub" onchange="load_bilmilston();"> 
                      <label for="sub_project">Sub Project</label>
                      <select name="sub_project" id="sub_p" class="form-control">  
                        <?php 
                        $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$fetch->project' AND `status`='1'");
                        echo "<option value=''>--Select-Sub-Project--</option>";
                        if(mysqli_num_rows($sub_project) > 0){
                          
                          while($sub_project_name = mysqli_fetch_object($sub_project))
                          {
                            if(isset($_GET['id'])){ 
                            ?>
                            <option value="<?php echo $sub_project_name->id; ?>" <?php if($sub_project_name->id == $fetch->sub_project){ echo "selected";} ?> > <?php echo $sub_project_name->spname; ?></option> 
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
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="billing_milston">Billing Milestone:</label>
                      <select name="billing_milston" id="billing_milston" class="form-control">
                        <?php 
                        $get_unt = mysqli_query($con, "SELECT unit FROM `resco_prjdetails` WHERE `prj_id` = '$fetch->project' AND `subprj_id`='$fetch->sub_project' AND `apvl_status`='1' AND `status`='1'");
                        echo "<option value=''>--Select Billing Milestone--</option>";
                        if(mysqli_num_rows($get_unt) > 0){
                          
                          while($ftch_unt = mysqli_fetch_object($get_unt))
                          {
                            if(isset($_GET['id'])){ 
                            ?>
                            <option value="<?php echo $ftch_unt->unit; ?>" <?php if($ftch_unt->unit == $fetch->unit){ echo "selected";} ?> > <?php echo $ftch_unt->unit; ?></option> 
                             <?php 
                            }
                            else{
                              
                              echo "<option value='".$ftch_unt->unit."'>".$ftch_unt->unit."</option>";
                              
                            }
                          }
                        }
                        ?>
                      </select>
                    </div>
                    <div class="col-md-12" id="errorbilmil" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="bilmilmsg"></strong> 
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="category">Device Category:</label>
                      <select name="category" id="category" class="form-control">
                        <?php
                        if(isset($_GET['category']))
                        {
                          $category = $_GET['category'];
                        ?>
                          <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                        <?php
                        }
                        else
                        {
                          if (isset($_GET['id'])) 
                          {
                            ?>
                            <option value="Inverter" <?php if($fetch->category=="Inverter") {echo "selected";} ?> >Inverter</option>
                            <option value="WMS" <?php if ($fetch->category=="WMS") {echo "selected";} ?> >WMS</option>
                            <option value="Meter" <?php if ($fetch->category=="Meter") {echo "selected";} ?> >Meter</option>
                            <?php
                          }
                          else
                          {
                          ?>
                            <option>--SELECT AN OPTION--</option>
                            <option value="Inverter">Inverter</option> 
                            <option value="WMS">WMS</option> 
                            <option value="Meter">Meter</option>
                          <?php
                          }
                        }
                        ?>
                      </select>
                    </div>
                  </div> 
                </div>
                <div id="form"></div>
                <div class="col-lg-12">
                  <!-- <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" > -->
                  <input type="submit" name="<?php if(isset($_GET['id'])){echo "device_update";}else{ echo "device_sbmt";} ?>"  id="unitsbmt" value="<?php if(isset($_GET['id'])){echo "UPDATE";}else{ echo "SUBMIT";} ?>"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >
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
      <script>
        $(function() {    
          $("#project").chosen();
          $("#sub_p").chosen();
          // $("#gst").chosen();
          // $("#mode").chosen();
        });
      </script>
      
    </body>
  </html>
<?php
//}
?>