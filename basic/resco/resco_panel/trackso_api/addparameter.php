<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: RESCO Module
# Page Name: addparameter.php <self page name>
# About Page: This page is used for listing cleaning details for admin.
        
# Creation By: PUJA VERMA
# Creation Date:  <page creation date>
# Table name : resco_trckso_parm1
# Linked Page(s): 

-->
<?php


if(isset($_POST['unitsbmt'])) /// add query
{
  $parameter_nm = $_POST['parameter_nm'];
  $created_by=$_SESSION['ERP_SESS_ID']; 
  $query = mysqli_query($con,"SELECT * FROM `resco_trckso_parm1` WHERE `name` = '$parameter_nm'");
  
  if(mysqli_num_rows($query)<1)
  {
    $insert = mysqli_query($con,"INSERT INTO `resco_trckso_parm1`(`name`, `created_by`, `status`) VALUES ('$parameter_nm', '$created_by', '1')");
    if($insert ){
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


if(isset($_POST['unitupdate'])){ //update query
  $id = $_GET['id'];
  $parameter_nm = $_POST['parameter_nm'];
  $created_by=$_SESSION['ERP_SESS_ID'];
  $updt = mysqli_query($con, "UPDATE `resco_trckso_parm1` SET `name`='$parameter_nm', `created_by`='$created_by', `status`='1' WHERE `id`='$id'");
  if($updt){
    $msg="Parameters Update Is Successfully";
       
  }
  else {
    $msgel="Unsuccessfull in Parameters Updating...Retry Again";
  }
}
 
if(isset($_GET['id']))
{
  $id = $_GET['id'];
  $get_data = mysqli_query($con,"SELECT * FROM resco_trckso_parm1 WHERE `id` = '$id'");
  $fetch = mysqli_fetch_object($get_data);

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
                <span><button onClick='javascript:location.href="parameter_dtls.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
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
                      <label for="Parameters">Parameters</label>
                      <input type="text" name="parameter_nm" id="parameter_nm" class="form-control" autocomplete="off" placeholder="Enter Parameters.." value="<?php if(isset($_GET['id'])){ echo $fetch->name;}?>">
                    </div>
                    <div class="col-md-12" id="errorpar" style="display:none;" align="center">
                      <strong style="color:red;font-size: 14px;" id="parmsg"></strong> 
                    </div>
                  </div>
                  
                  <div class="col-lg-3">  
                    <div class="form-group" > 
                      <label for="description"></label>
                      <input type="submit" name="<?php if(isset($_GET['id'])){ echo "unitupdate";}else{ echo "unitsbmt";} ?>"  id="unitsbmt" value="<?php if(isset($_GET['id'])){ echo "UPDATE";}else{ echo "ADD";} ?>"   class="btn btn-success mr-2" style="margin-top: 20px;" > 
                    </div>
                  </div>
                </div>
              </fieldset>
              <!-- <div class="col-lg-12">
                 <input type="submit" name="<?php //if(isset($_GET['p_id'])){ echo "unitupdate";}else{ echo "unitsbmt";} ?>"  id="unitsbmt" value="<?php //if(isset($_GET['p_id'])){ echo "UPDATE";}else{ echo "SUBMIT";} ?>"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
              </div> -->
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
          var parameter_nm = $("#parameter_nm").val();
          
          if( parameter_nm ==''){
            $("#parmsg").html("! Please Provide The Parameters");
            $("#errorpar").show().delay(6000).fadeOut();
            $('#parameter_nm').css("border","2px solid #ec1313");  
            $('#parameter_nm').focus();
            return false;
          }
          else 
          {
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
          //alert(sub_p);
          if (parameter_nm == '') {
             check_parm = false;
            $("#parmsg").html("");
            $("#errorpar").show("");
            $("#data_type,#unit_of_measure,#description,#unitsbmt").prop('disabled',false);
            return;
          }
          if (parameter_nm != ''){
            $.ajax({
              url: 'getcheck_parms_avaibility.php',
              type: 'POST',
              data: {parameter_nm :parameter_nm},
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
  </html>
  