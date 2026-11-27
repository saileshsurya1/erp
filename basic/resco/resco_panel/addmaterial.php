<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<?php if(isset($_GET['p_id']) && isset($_GET['sub_id']))
{
    $p_id = $_GET['p_id'];
    $s_id = $_GET['sub_id'];
    ?>
    <?php
    if(isset($_POST['unitsbmt']))
    {
      $material = $_POST['mname'];
      $date = date('Y-m-d H:i:s');
     
      $insert = mysqli_query($con,"INSERT INTO `resco_material_add` (`project_id`,`subproject_id`,`material`,`created_on`,`status`) VALUES ('$p_id', '$s_id','$material','$date','1')");
      if($insert){
        $msg="RESCO material added"; 
        ?>

        <!-- <script type="text/javascript">
          setTimeout(function(){location.href="addmaterial.php?msg=<?php// echo $msg; ?>&p_id=<?php// echo $p_id; ?>&sub_id=<?php ///echo $s_id; ?>"} , 100);
        </script> -->
      <?php 
      }
      else {
        $msgel="Denied RESCO material...retry again";
      }
    }
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Assign Material : Suryam Group</title>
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
      <!-- <script type="text/javascript" src="../../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
      <!-- //Calendar -->
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" /> 
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css"/>    
      <!-- // Used For Auto Typing Search-->    
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
      $(document).ready(function() { 
        startclock ();
      })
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
              <h4 class="page-header">Assign Material</h4>
              <span>
                <button onClick='javascript:location.href="material_details.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
              </span>
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>";} ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <div class="row">
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
              <input type="hidden" name="project" id="project" value="<?php echo $p_id;?>">
              <input type="hidden" name="sub_p" id="sub_p" value="<?php echo $s_id;?>">
              <div class="col-lg-12">
                <div class="col-lg-3">  
                  <div class="form-group" id="material_all"> 
                    <label for="mname">Material</label>
                    <select name="mname" class="form-control material" id="mname"> 
                      <option value="">--Select Material--</option>
                      <?php
                      $prjqry = "SELECT * FROM `prj_material` WHERE uom!='' AND hsn_code!='' AND `status`='1' ORDER BY `material_name` ASC";
                      $fetprjqry=mysqli_query($con,$prjqry); 
                      while ($getprj = mysqli_fetch_object($fetprjqry))
                      { 
                        echo '<option value="'. $getprj->id . '">' . $getprj->material_name .'</option>';
                      }
                      ?>
                    </select>
                    <!-- <script type="text/javascript">
                      $(document).ready(function () {
                        $('#mname').selectize({
                          sortField: 'text'
                        });
                      });
                    </script> -->
                  </div>
                  <div class="col-md-12" id="errormterial" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="mterialmsg"></strong> 
                  </div>
                </div>
              </div>
              <div></div>
              <div class="col-lg-12">
                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >    
              </div>
            </form>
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
    <script>
      $(function() {    
        $("#mname").chosen();
      });
    </script>
    <script>
      $(document).ready(function(){
        $('#unitsbmt').hide();
        $("#mname").change(function(){
           $('#unitsbmt').show();
        });
      });
    </script>
  </html>
    <script>
    $('document').ready(function(){
     var materil_name = false;
      $('#mname').on('change', function(){
        var sub_p = $('#sub_p').val();
        var project = $('#project').val();
        var mterial_nm = $('#mname').val();
        //alert(mterial_nm);
        if (mterial_nm == '') {
          materil_name = false;
          $("#mterialmsg").html("");
          $("#errormterial").show(""); 
          $("#unitsbmt").hide();  
          return;
        }
        if (mterial_nm != ''){
          $.ajax({
            url: 'resco_ajax/assing_material_ajx/getcheck_materil_avaibility.php',
            type: 'POST',
            data: {project:project, sub_p:sub_p, mterial_nm : mterial_nm},
            success: function(response){

              if (response == '1' ) {
                materil_name = false;
                $("#mterialmsg").html("! Sorry... Materials Name Already Exist");
                $("#errormterial").show().delay(6000).fadeOut();
                $("#unitsbmt").prop('disabled',true);

              }else if (response == '0') {
                materil_name = true;
                // $("#mterialmsg").html("! Username Available");
                // $("#errormterial").show();
                $("#unitsbmt").prop('disabled',false);
                $("#errormterial").hide();
              }
            }
          });
        }
      });
    });
  </script>
<?php
}
?>
