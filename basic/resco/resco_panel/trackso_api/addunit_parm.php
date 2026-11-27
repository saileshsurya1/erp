<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>

<?php
if(isset($_POST['unitsbmt']))
{
  
  $unit_key = $_POST['unit_key'];
  $parameter_nm = $_POST['parameter_nm'];
  //$unit_name = $_POST['unit_name'];
  $data_type = $_POST['data_type'];
  $unit_of_measure = $_POST['unit_of_measure'];
  $description = $_POST['description'];
  $created_by=$_SESSION['ERP_SESS_ID']; 
  $date = date('y-m-d');
  $query = mysqli_query($con,"SELECT * FROM `resco_parameters` WHERE `unitkey_id` = '$unit_key' AND `parm_id` = '$parameter_nm'");
  
  if(mysqli_num_rows($query)<1)
  {
    $prj_details_insert = mysqli_query($con,"INSERT INTO `resco_parameters`(`unitkey_id`, `parm_id`, `data_type`, `unit_of_measure`, `description`, `created_by`, `status`) VALUES ('$unit_key', '$parameter_nm', '$data_type', '$unit_of_measure', '$description', '$created_by', '1')");
    if($prj_details_insert ){
          $msg="Parameters Add Is Successfully";
          //header("Location: addvalue.php?msg=$msg");
    }
    else {
       $msgel="Unsuccessfull in Parameters Adding...Retry Again";
    }
  }
  else{
    $msgel="Already added..";
  }

}
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
     
      <title> RESCO Add Parameter : Suryam Group</title>

      <!-- Bootstrap Core CSS -->
      <link href="../../../css/bootstrap.min.css" rel="stylesheet">

      <!-- MetisMenu CSS -->
      <link href="../../../css/metisMenu.min.css" rel="stylesheet">

      <!-- Timeline CSS -->
      <link href="../../../css/timeline.css" rel="stylesheet">

      <!-- Custom CSS -->
      <link href="../../../css/startmin.css" rel="stylesheet">

      <!-- Morris Charts CSS -->
      <link href="../../../css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
  
      <!-- jQuery -->
      <script src="../../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../../js/bootstrap.min.js"></script>
  
      <link rel="shortcut icon" href="../../images/favicon.png" />
  
      <!-- Calendar -->
      <script type="text/javascript" src="../../../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../../../calendar/datepicker.css"/>
      <!-- //Calendar -->

      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/> 
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">    
      <!-- // Used For Auto Typing Search-->    
  
      <!--Clock-->
      <script src="../../../js/clock.js" type="text/javascript"></script>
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
      <script>
      ////////////////get sub project name/////////////////   
      function load_unit(){
        var unit_key = $('#unit_key').val();
        //alert(unit_key);
        if(unit_key !=''){
          $.ajax({
            url:'get_untname.php',
            data:{unit_key_id:unit_key},
            type:'POST',
            success:function(response){
              var sd = $.trim(response);
              $('#unit_name').val(sd);
              
            }
          });
        }
        else{
          $('#unit_name').val('');
        }
      }
    </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php require_once('../../../header.php'); // include Header Portion ?>
          <?php require_once('../../../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header" style="font-weight: bolder; color: #752c2c; text-align: center;"><?php if(isset($_GET['p_id'])){ echo "Update Parameters" ; }else { echo "Add Parameters"; } ?></h4>
                <span><button onClick='javascript:location.href="unit_parm_dtls.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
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
                  <span style="font-size: 11px; font-weight: bolder; color: #b33c3c;">** Kindly don't refresh the page while entering Unit Parameters Details.</span>
                </legend>
                <div class="col-lg-12">
                  <div class="col-lg-3">  
                    <div class="form-group"> 
                      <label for="Unit">Unit</label>
                      <select name="unit_key" id="unit_key" class="form-control" onchange="load_unit();">
                        <?php
                        $getunt = mysqli_query($con, "SELECT * FROM `resco_tracso_unit` WHERE `status`='1' ");
                        $selected = "selected";
                        if(mysqli_num_rows($getunt) > 0)
                        {
                          echo "<option value=''>--SELECT UNITS--</option>";
                          while($ftchunt = mysqli_fetch_object($getunt))
                          {
                            echo '<option value="'. $ftchunt->unit_key . '">'.$ftchunt->unit_nm.'</option>';
                          }
                        }
                        else{
                          echo "no data found";
                        }
                        ?>
                      </select> 
                      <input type="hidden" name="unit_name" id="unit_name">
                    </div>
                    <div class="col-md-12" id="erroruntky" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="untkymsg"></strong> 
                    </div>
                  </div>
                  <!-- <div class="col-lg-3">  
                    <div class="form-group"> 
                      <label for="Parameters">Parameters</label>
                      <input type="text" name="parameter_nm" id="parameter_nm" class="form-control" autocomplete="off" placeholder="Enter Parameters..">
                    </div>
                    <div class="col-md-12" id="errorpar" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="parmsg"></strong> 
                    </div>
                  </div> -->
                  <div class="col-lg-3">  
                    <div class="form-group"> 
                      <label for="Parameters">Parameters</label>
                      <select name="parameter_nm" id="parameter_nm" class="form-control" onchange="load_unit();">
                        <?php
                        $getparm = mysqli_query($con, "SELECT * FROM `resco_trckso_parm1` WHERE `status`='1' ");
                        $selected = "selected";
                        if(mysqli_num_rows($getparm) > 0)
                        {
                          echo "<option value=''>--Select Parameters--</option>";
                          while($ftchparm = mysqli_fetch_object($getparm))
                          {
                            echo '<option value="'. $ftchparm->id . '">'.$ftchparm->name.'</option>';
                          }
                        }
                        else{
                          echo "no data found";
                        }
                        ?>
                      </select> 
                      <input type="hidden" name="unit_name" id="unit_name">
                    </div>
                    <div class="col-md-12" id="errorpar" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="parmsg"></strong> 
                    </div>
                  </div>
                  <div class="col-lg-3">  
                    <div class="form-group" > 
                      <label for="data_type">Data Type</label>
                      <input type="" name="data_type" id="data_type" class="form-control" autocomplete="off" placeholder="Enter Data Type..">  
                    </div>
                    <div class="col-md-12" id="errordtyp" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="dtypmsg"></strong> 
                    </div>
                  </div>
                  <div class="col-lg-3">  
                    <div class="form-group" > 
                      <label for="unit_of_measure">Unit Of Measure</label>
                      <input type="text" name="unit_of_measure" id="unit_of_measure" class="form-control" autocomplete="off" placeholder="Enter Unit Of Measure..">
                    </div>
                    <div class="col-md-12" id="errormesr" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="mesrmsg"></strong>   
                    </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="col-lg-3">  
                    <div class="form-group" > 
                      <label for="description">Description</label>
                      <input type="text" name="description" id="description" class="form-control" autocomplete="off" placeholder="Description..">
                    </div>
                    <div class="col-md-12" id="errordescr" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="descrmsg"></strong>   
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
        <?php require_once('../../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../../js/startmin.js"></script>
    </body>
    <script type="text/javascript">
      $(document).ready(function(){
        $("#unitsbmt").click(function(){
          var unit_key = $("#unit_key").val();
          var parameter_nm = $("#parameter_nm").val();
          var data_type = $("#data_type").val();
          var unit_of_measure = $("#unit_of_measure").val(); 
          var description = $("#description").val();
          if( unit_key ==''){
            $("#untkymsg").html("! Please Selet The Unit Name");
            $("#erroruntky").show().delay(6000).fadeOut();
            $('#unit_key').css("border","2px solid #ec1313");  
            $('#unit_key').focus();
            return false;
          }
          if( parameter_nm ==''){
            $('#unit_key').css("border","1px solid #D3D3D3"); 
            $("#parmsg").html("! Please Select The Parameters");
            $("#errorpar").show().delay(6000).fadeOut();
            $('#parameter_nm').css("border","2px solid #ec1313");  
            $('#parameter_nm').focus();
            return false;
          }
          if( data_type ==''){  
            $('#unit_key, #parameter_nm').css("border","1px solid #D3D3D3");  
            $("#dtypmsg").html("! Please Provide The Data Type");
            $("#errordtyp").show().delay(6000).fadeOut();
            $('#data_type').css("border","2px solid #ec1313");
            $('#data_type').focus();
            return false;
          }
          // if( unit_of_measure ==''){
          //   $('#parameter_nm,#data_type').css("border","1px solid #D3D3D3");
          //   $("#mesrmsg").html("! Please Provide The Unit Of Measure");
          //   $("#errormesr").show().delay(6000).fadeOut();
          //   $('#unit_of_measure').css("border","2px solid #ec1313");
          //   $('#unit_of_measure').focus();
          //   return false;
          // }
          // if( description ==''){
          //   $('#parameter_nm,#data_type,#unit_of_measure').css("border","1px solid #D3D3D3");
          //   $("#descrmsg").html("! Please Select The GST");
          //   $("#errordescr").show().delay(6000).fadeOut();
          //   $('#description').css("border","2px solid #ec1313");
          //   $('#description').focus();
          //   return false;
          // }
          else {
            return true;
          }
        });
      });
    </script>
    <script>
      $('document').ready(function(){
       var check_parm = false;
        $('#parameter_nm').on('change', function(){
          var parameter_nm = $('#parameter_nm').val();
          var unit_key = $('#unit_key').val();
          //alert(sub_p);
          if (parameter_nm == '') {
             check_parm = false;
            $("#parmsg").html("");
            $("#errorpar").show("");
            $("#data_type,#unit_of_measure,#description,#unitsbmt").prop('disabled',false);
            return;
          }
          if (parameter_nm != '' && unit_key!=''){
            $.ajax({
              url: 'getcheck_untparm_avaibility.php',
              type: 'POST',
              data: {unit_key:unit_key,parameter_nm :parameter_nm},
              success: function(response){

                if (response == '1' ) {
                  check_parm = false;
                  $("#parmsg").html("! Sorry... Parameters Already Taken");
                  $("#errorpar").show().delay(6000).fadeOut();
                  $("#data_type,#unit_of_measure,#description,#unitsbmt").prop('disabled',true);
                }else if (response == '0') {
                  check_parm = true;
                  // $("#subpmsg").html("! Username Available");
                  // $("#errorsubp").show();
                  $("#data_type,#unit_of_measure,#description,#unitsbmt").prop('disabled',false);
                  $("#errorpar").hide();
                }
              }
            });
          }
        });
      });
    </script>
    <script>
      $(function() {    
        $("#unit_key").chosen();
        $("#parameter_nm").chosen();
      });
    </script>
  </html>
  