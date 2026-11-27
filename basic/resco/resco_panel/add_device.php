<?php
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<?php
if(isset($_GET['p_id']))
{
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];
  $unit = urldecode($_GET['unit']);
  //urldecode($_GET['url']);
  //echo $unit; exit;
  if(isset($_POST['unitsbmt']))
  {
    $devicename =  mysqli_real_escape_string($con, $_POST['device_name']);
    $devicekey =  mysqli_real_escape_string($con, $_POST['device_key']);
    $project = $p_id;
    $sub_project = $sub_id;
    $unit = mysqli_real_escape_string($con, $unit);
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
      $device = mysqli_query($con,"INSERT INTO `resco_device_details`(`project`,`sub_project`,`unit`,`category`,`device_name`,`device_key`,`unit_created`,`device_ph`,`expiry_dt`,`brand`,`brand_model`,`operational_start_hr`,`operational_start_min`,`operational_end_hr`,`operational_end_min`,`panel_brand`,`panel_model`,`dc_capacity`,`ac_capacity`,`panel_count`,`tags`,`meter_type`,`created_on`,`status`) VALUES ('$project','$sub_project','$unit','$category','$devicename','$devicekey','$unit_created_on','$device_no','$expiry_date','$brand','$brand_model','$start_hr','$start_min','$end_hr','$end_min','$panel_brand','$panel_model','$dc_capacity','$ac_capacity','$panel_count','$tags','$mtr_type','$date','1')");
             
			  //echo "INSERT INTO `resco_device_details`(`project`,`sub_project`,`unit`,`category`,`device_name`,`device_key`,`unit_created`,`device_ph`,`expiry_dt`,`brand`,`brand_model`,`operational_start_hr`,`operational_start_min`,`operational_end_hr`,`operational_end_min`,`panel_brand`,`panel_model`,`dc_capacity`,`ac_capacity`,`panel_count`,`tags`,`meter_type`,`created_on`,`status`) VALUES ('$project','$sub_project','$unit','$category','$devicename','$devicekey','$unit_created_on','$device_no','$expiry_date','$brand','$brand_model','$start_hr','$start_min','$end_hr','$end_min','$panel_brand','$panel_model','$dc_capacity','$ac_capacity','$panel_count','$tags','$mtr_type','$date','1')";
    }
    else if($category == 'WMS')
    {
      $device = mysqli_query($con,"INSERT INTO `resco_device_details`(`project`,`sub_project`,`unit`,`category`,`device_name`,`device_key`,`unit_created`,`device_ph`,`expiry_dt`,`brand`,`brand_model`,`operational_start_hr`,`operational_start_min`,`operational_end_hr`,`operational_end_min`,`tags`,`created_on`,`status`) VALUES ('$project','$sub_project','$unit','$category','$devicename','$devicekey','$unit_created_on','$device_no','$expiry_date','$brand','$brand_model','$start_hr','$start_min','$end_hr','$end_min','$tags','$date','1')");
        
    }
    else if($category == 'Meter')
    {
      $meter_type =  mysqli_real_escape_string($con,$_POST['meter_type']);
      $device = mysqli_query($con,"INSERT INTO `resco_device_details`(`project`,`sub_project`,`unit`,`category`,`device_name`,`device_key`,`unit_created`,`device_ph`,`expiry_dt`,`brand`,`brand_model`,`operational_start_hr`,`operational_start_min`,`operational_end_hr`,`operational_end_min`,`meter_type`,`tags`,`created_on`,`status`) VALUES ('$project','$sub_project','$unit','$category','$devicename','$devicekey','$unit_created_on','$device_no','$expiry_date','$brand','$brand_model','$start_hr','$start_min','$end_hr','$end_min','$meter_type','$tags','$date','1')");
    }
    if($device){
      $msg ="Your Device Added Successfully";
      ?>
     
      <script type="text/javascript">
        setTimeout(function(){location.href="add_device.php?msg=<?php echo $msg; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unit=<?php echo $unit; ?>"} , 100);
      </script>
      <?php

    }
    else {
      $msgel="Unsuccessfull in updating resco device...retry again";
    }
   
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
      <?php
      if(isset($_GET['category']))
      {
      ?>
        <script>
          $(document).ready(function(){
            $('#unitsbmt').hide();
            var category = $("#category").val();
            var project = $("#project").val();
            var sub_project = $("#sub_project").val();
            var unit = $("#unit").val();
            var key = $("#key").val();
            if(category == 'Inverter')
            {
              $.ajax({
                url:"inverter_form.php",
                type:'POST',
                data:{wcategory:category,project:project,sub_project:sub_project,unit:unit,key:key},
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
                url:"wms_form.php",
                type:'POST',
                data:{wcategory:category,project:project,sub_project:sub_project,unit:unit,key:key},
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
                url:"meter_form.php",
                type:'POST',
                data:{wcategory:category,project:project,sub_project:sub_project,unit:unit,key:key},
                success:function(data) {
                  var sd = $.trim(data);
                  $("#form").html(sd);
                  // $('#unitsbmt').show();
                }
              });
            }
          });
        </script>
      <?php
      }
      else
      {
      ?>
        <script>
          $(document).ready(function(){
            $('#unitsbmt').hide();
            $("#category").change(function(){
              var category = $("#category").val();
              var project = $("#project").val();
              var sub_project = $("#sub_project").val();
              var unit = $("#unit").val();
              if(category == 'Inverter')
              {
                $.ajax({
                  url:"inverter_form.php",
                  type:'POST',
                  data:{category:category,project:project,sub_project:sub_project,unit:unit},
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
                  url:"wms_form.php",
                  type:'POST',
                  data:{category:category,project:project,sub_project:sub_project,unit:unit},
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
                  url:"meter_form.php",
                  type:'POST',
                  data:{category:category,project:project,sub_project:sub_project,unit:unit},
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
      }
      ?>
      <script>
        // Form Validation
        $(document).ready(function(){
          $("#unitsbmt").click(function(){
            var device_name = $("#device_name").val(); 
            var device_key = $("#device_key").val();
            var unit_created = $("#created_date").val();
            var device_ph = $("#device_nu").val();
            var expiry_dt = $("#expiry_date").val();
            var brand = $("#brand").val();
            var brand_model = $("#brand_model").val();
            var category = $("#category").val();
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
                  <button onClick='javascript:location.href="device_details.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                </span>
              </span>
              <?php 
              if(isset($_GET['msg'])) { 
                $msg = $_GET['msg'];
                echo "<i style=color:#33D15B;>".$msg."</i>";
              } ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
              <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
              <form name="actual" method="post" class="forms-sample"  >
                <input type="hidden" name="project" id="project" class="form-control" value="<?php echo $p_id;?>">
                <input type="hidden" name="sub_project" id="sub_project" class="form-control" value="<?php echo $sub_id;?>">
                <input type="hidden" name="unit" id="unit" class="form-control" value="<?php echo $unit;?>">
                <?php
                if(isset($_GET['category']))
                {
                  $key = $_GET['key'];
                  ?>
                  <input type="hidden" name="key" id="key" class="form-control" value="<?php echo $key;?>">
                  <?php
                }
                ?>
                <div class="col-lg-12">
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
                        else{
                        ?>
                          <option>--SELECT AN OPTION--</option>
                          <option value="Inverter">Inverter</option> 
                          <option value="WMS">WMS</option> 
                          <option value="Meter">Meter</option>
                          <?php
                        }
                        ?>
                      </select>
                    </div>
                  </div> 
                </div>
                <div id="form"></div>
                <div class="col-lg-12">
                  <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >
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