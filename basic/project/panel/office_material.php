<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: office_material.php <self page name>
# About Page: This page is used to assign material for Corporate project.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-01-17

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-13

# Linked Page(s): getuomnew.php, get_ofc_mat.php, input_ofc_form.php, ftch_ofc_mat.php
# Database Tables: prj_ofc_bom, prj_ofc_mat

-->

<?php
  $_SESSION['UNIQUE'] = date("Ymdhis");
?>

<?php
$history="-1";
if(isset($_POST['mat_sbmt'])) // Add query
{
 
 $project_id = $_GET['pid'];
 //echo $project_id;
 $sproject_id = $_GET['spid'];
 $created_on = date('Y-m-d H:i:s');
 $random = date('Ymdhis'); 

$query="INSERT INTO `prj_ofc_bom` (`unique_id`, `prj_id`, `sprj_id`, `created_on`, `status`) VALUES ('$random', '$project_id' , '$sproject_id', '$created_on', '1')";

$sql = mysqli_query($con , $query);

if($sql){

    $nmt = count($_POST['mat_id']);
    for ($i=0; $i <$nmt ; $i++) { 

        $mat_id = $_POST['mat_id'][$i];
        $uom = $_POST['uom_upd'][$i];
        $bms_work_upd = $_POST['bms_work_upd'][$i];
        $bms_supply_upd = $_POST['bms_supply_upd'][$i];

        $new_query = "INSERT INTO `prj_ofc_mat` (`unique_id`, `bms_supply`, `bms_work`, `mat_id`, `uom`) VALUES ('$random' , '$bms_supply_upd', '$bms_work_upd', '$mat_id', '$uom')";

        $new_sql = mysqli_query($con, $new_query);
        //$last_id = mysqli_insert_id($con);
        //echo $last_id;
        
    }
    $del_tmp = mysqli_query($con,"DELETE FROM `prj_bom_ofc_temp`");
}

if($sql) { 
    $msg="Materials Added Successfully."; 
    $history="-2";
}
}
?>
 
<!DOCTYPE html>
<html lang="en">
   <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Add Office Material: Suryam Group</title>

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
    
        <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->

        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
         <script>
          $(document).ready(function() {
            startclock ();
          })
        </script>

        <script>
          $(document).ready(function() {
            startclock ();
            $('#proid').DataTable();
            // $('#mat_name').selectize({
            //   sortField: 'text'
            // });
          })
        </script>

        <style>
          td{
            padding: 4px !important;
            border: 2px solid darkgrey !important;
          }
        </style>

<script>
// Form Validation
$(document).ready(function(){
  
$("#mat_sbmt").click(function(){

  var sub_work = $("#sb_ids").val();

  // Checking for Blank Fields.

  if( sub_work ==''){
  $('#sb_ids').css("border","2px solid #ec1313");
  alert("Select BMS Supply");
  $('#sb_ids').focus();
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <div class="col-lg-6">
              <h4 class="page-header">Office Material</h4>
            </div>
            <div class="col-lg-6">
              
            </div>
          </div>
        </div>

                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                  <?php
                    if(isset($_GET['pid'])){
                      $pid = $_GET['pid'];
                    }else{
                      $pid = $_GET['edit_id'];
                    }

                    if(isset($_GET['spid'])){
                      $spid = $_GET['spid'];
                    }else{
                      $spid = $_GET['edit_spid'];
                    }
                  ?>       
                </span>

        <span style="float:right;">
          <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span> 
              <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>     
          
        <form name="form" method="post" class="forms-sample">
          <fieldset>
            <div class="col-lg-12" style="margin-top:25px;text-align: center;">
                <div class="col-lg-4">              
                  <div class="form-group">
                      <label for="prjct"><h5 style="font-weight:bold;color: darkred;">Project: </h5></label>
                      <?php
                        if(isset($_GET['pid'])){
                          $pid = $_GET['pid'];
                        }else{
                          $pid = $_GET['edit_id'];
                        }
                        $prjqry = mysqli_query($con,"SELECT * FROM prj_project WHERE `id`='$pid'");
                        $prjobj = mysqli_fetch_object($prjqry);
                        echo $prjobj->pname;
                      ?>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="sbprjct"><h5 style="font-weight:bold;color: darkred;">Sub Project: </h5></label>
                    <?php
                      if(isset($_GET['spid'])){
                        $spid = $_GET['spid'];
                      }else{
                        $spid = $_GET['edit_spid'];
                      }
                      $sprjqry = mysqli_query($con,"SELECT * FROM prj_subproject WHERE status = '1' AND id = '$spid'");
                      $sprjobj = mysqli_fetch_object($sprjqry);
                      echo $sprjobj->spname;
                    ?>
                  </div>
                </div>
            </div>
        </fieldset>

<?php if(!isset($_GET['edit_id'])){ ?>
        <fieldset>
          <?php
            $pid = $_GET['pid']; 
            $spid = $_GET['spid'];

            $rest = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE `project_id` = $pid AND `bms_type` = 'Work' AND FIND_IN_SET('$spid',`sproject_id`) ORDER BY `sub_bms` ASC");

            $rest1 = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE `project_id` = $pid AND `bms_type` = 'Supply' AND FIND_IN_SET('$spid',`sproject_id`) ORDER BY `sub_bms` ASC");
            
          ?>

          <div class="col-lg-12">
            <div class="col-lg-3">
              <div class="form-group">
                <label>BMS (Supply)</label>
                <select class="form-control" name="sb_ids" id="sb_ids">
                  <option value="">Select BMS</option>
                  <?php  
                    while($rtw1 = mysqli_fetch_object($rest1)){
                      echo "<option value='$rtw1->id'>$rtw1->sub_bms</option>";
                    }
                  ?>
                </select>
              </div>
            </div>

            <div class="col-lg-3">
              <div class="form-group">
                <label>BMS (Work)</label>
                <select class="form-control" name="sb_id" id="sb_id">
                  <option value="">Select BMS</option>
                  <?php  
                    while($rtw = mysqli_fetch_object($rest)){
                      echo "<option value='$rtw->id'>$rtw->sub_bms</option>";
                    }
                  ?>
                </select>
              </div>
            </div>
          </div>
        </fieldset>
        <input type="hidden" name="unqid" id="unqid" value="<?php echo $_SESSION['UNIQUE']; ?>">
        <!-- Scripts for enter multiple materials entry as per BMS (Serialize) -->
        <script>
          $(document).ready(function() {
            $("#sb_ids").change(function() { 
              var sbm = $(this).val();
              var sbmsp = $('#sb_ids').val();
              var unqt = $('#unqid').val();
              //alert(sbm);
              if(sbm != "") {
                $.ajax({
                  url:"get_ofc_mat.php",
                  data:{sb_no:sbm,sb_spl:sbmsp,unq:unqt},
                  type:'POST',
                  success:function(response) {
                    var resp = $.trim(response);
                    //alert(resp);
                    $("#sbdtl").html(resp);
                  }
                });
              }else {
                $("#sbdtl").html("No Details Found");
              }
            });
          });
        </script>

        <script>
          $("#sb_ids").change(function(){
            //$("#reqsbmt").hide();
            var sb_id = $(this).val();

            if(sb_id != ''){
              $("#sbdtl").show();
              $("#addMat").show();
            }else{
              $("#addMat").hide();
            }
          });
        </script>

        <script>
          $(document).on('click','#addMat',function(e) {
            $("#sbdtl").hide();
            $("#addMat").hide();
            $("#vw_dtls").show();
            $("#isid1").removeAttr('style');
            var data = $("#sbdtl").find('*').serialize();
            $.ajax({
              data: data,
              type: "POST",
              url: "input_ofc_form.php",
              success: function(response){
                //alert(response);
                alert("Data Submitted Successfully");
              }
            });
          });
        </script>

        <script>
          $(document).ready(function() {
            $("#vw_dtls").click(function() { 
              var unq = $("#unqt").val();
              if(unq != "") {
                $.ajax({
                  url:"ftch_ofc_mat.php",
                  data:{unqi:unq},
                  type:'POST',
                  success:function(response){
                    var resp = $.trim(response);
                    //alert(response);
                    $("#view_all").html(resp);
                  }
                });
              } 
            });
          });
        </script>
      <!-- END -->
      <input type="hidden" name="unqt" id="unqt" value="<?php echo $_SESSION['UNIQUE']; ?>">
        <div id="sbdtl"></div>
        <div class="col-lg-12">
          <div class="col-lg-6">
            <input type="button" name="addMat" id="addMat" style="float: right;display: none;font-weight: bolder;" class="btn btn-primary mr-2" value="ADD">
          </div>
        </div>

        <div class="col-lg-12" id="vw_mat" style="margin-top: 20px;">
          <div class="col-lg-4">
            <input type="button" class="btn btn-warning" name="vw_dtls" id="vw_dtls" style="display: none;" value="VIEW DETAILS">
          </div>
        </div>

        <div class="col-lg-12" id="view_all" style="margin-top: 15px;">
        
        </div>

<?php } ?>

        <fieldset>
          <?php if(isset($_GET['edit_id'])){ ?>

            <?php
              $prid = $_GET['edit_id'];
              $spide = $_GET['edit_spid'];
              $try = mysqli_query($con,"SELECT unique_id FROM prj_ofc_bom WHERE prj_id = '$prid' AND sprj_id = '$spide' ");
              $ftr = mysqli_fetch_object($try);

              //$color = substr(md5(rand()), 0, 6);
              //echo $color;
            ?>

            <script type="text/javascript">
              function getedtdtls2()
                {
                  if (document.getElementById('unqt') != null) {
                      var unqidd = document.getElementById('unqt').value;
                    }
                  //alert(unqidd);
                  $('#isid1').load('get_refresh_mat.php?unq='+unqidd).fadeIn('fast');
                }
            </script>

            <input type="hidden" name="unqt" id="unqt" value="<?php echo $ftr->unique_id; ?>">

            <input type="button" name="refresh" id="refresh" style="float: right;margin-top: 10px;font-weight: bolder;" class="btn btn-primary mr-2" value="REFRESH">
          <div id="isid1" class="isid1">
            <div class="col-lg-12" style="border:3px double cadetblue;margin-top: 10px;">

              <?php                 
                $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`sub_bms`, y.`id` as bmi FROM `prj_ofc_mat` x, `prj_sub_bms` y, `prj_ofc_bom` z WHERE z.`prj_id`= $prid AND z.`sprj_id` = $spid AND x.`unique_id` = z.`unique_id` AND x.`bms_supply` = y.`id` AND z.`status`='1' GROUP BY y.`sub_bms` ");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
              ?>
            
            <table class="table table-bordered table-hover" style="margin-top: 10px;">
              <thead>
                <tr>
                  <th>Billing Milestone</th>
                  <th>Sl. No</th>
                  <th>Materials</th>
                  <th>UOM</th>
                  <th>Action</th>
                </tr>
              </thead>
     
                  <tbody>

                    <?php
                      $sql_fetch1 = mysqli_query($con,"SELECT x.*,y.`sub_bms`, a.`material_name`, a.`id` as mtlid FROM `prj_ofc_mat` x, `prj_sub_bms` y, `prj_ofc_bom` z, `prj_material` a WHERE z.`prj_id`= $prid AND z.`sprj_id` = $spid AND x.`bms_supply` = y.`id` AND z.`status`='1' AND x.`bms_supply` = '$fetchs->bmi' AND x.`mat_id` = a.`id` AND x.`unique_id` = z.`unique_id` "); 

                      $cntu = mysqli_num_rows($sql_fetch1);
                      
                    ?>

                    <td rowspan="<?php echo $cntu+1; ?>" style="background: lightgreen;font-weight: bold;">
                      <?php if (isset($fetchs->sub_bms)) { echo $fetchs->sub_bms; } ?>
                    </td>

                    <?php
                      $jk = 1;
                      while ($fetchs1 = mysqli_fetch_object($sql_fetch1)) {
                    ?>

                    <tr>
                      
                      <td><?php echo $jk; ?>
                        <input type="hidden" name="bms_work_upd1[]" id="bms_work_upd1" value="<?php echo $fetchs1->bms_work; ?>">
                        <input type="hidden" name="bms_supply_upd1[]" id="bms_supply_upd1" value="<?php echo $fetchs1->bms_supply; ?>">
                      </td>
                      <td><?php if (isset($fetchs1->material_name)) { echo $fetchs1->material_name; } ?>
                        <input type="hidden" name="mat_upd[]" id="mat_upd" value="<?php echo $fetchs1->mtlid; ?>">
                      </td>
                      <td><?php if (isset($fetchs1->uom)) { echo $fetchs1->uom; } ?>
                        <input type="hidden" name="uom_upd[]" id="uom_upd" value="<?php echo $fetchs1->uom; ?>">
                      </td>
                      
                      <td align="center">
                        <a href="javascript:rcDelete('<?php echo $fetchs1->id; ?>','<?php echo $fetchs1->unique_id; ?>')" >
                          <i class="fa fa-close" aria-hidden="true" style="color:red;"></i>
                        </a>
                      </td>
                    </tr>
                    <script type="text/javascript">
                      function rcDelete(rcid,unq)
                      {
                        $('#isid1').load('get_del_bom.php?rcid='+rcid).fadeIn('fast');
                      }
                    </script>

                    <?php $jk++; } ?>
                  </tbody>
              </table>

              <?php $i++;} ?>
            </div>
</div>

<script>
    $(document).ready(function() {
        $("#refresh").click(function() { 
          var unq = $("#unqt").val();
          if(unq != "") {
              $.ajax({
                url:"get_refresh_mat.php",
                data:{unqd:unq},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    $("#isid1").html(resp);
                }
              });
          } else {
              $("#isid1").html("<p>NO RECORDS FOUND</p>");
          }
        });
    });
</script>

<?php
  $pid = $_GET['edit_id']; 
  $spid = $_GET['edit_spid'];

  $rest = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE `project_id` = $pid AND `bms_type` = 'Work' AND FIND_IN_SET('$spid',`sproject_id`) ORDER BY `sub_bms` ASC");

  $rest1 = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE `project_id` = $pid AND `bms_type` = 'Supply' AND FIND_IN_SET('$spid',`sproject_id`) ORDER BY `sub_bms` ASC");
  
?>

      <div class="col-lg-12" style="margin-top: 20px;">
        
        <div class="col-lg-3">
          <div class="form-group">
            <label>BMS (Supply)</label>
            <select class="form-control" name="sb_ids" id="sb_ids">
              <option value="">Select BMS</option>
              <?php
                while($rtw1 = mysqli_fetch_object($rest1)){
                  echo "<option value='$rtw1->spid'>$rtw1->sub_bms</option>";
                }
              ?>
            </select>
          </div>
        </div>

        <div class="col-lg-3">
          <div class="form-group">
            <label>BMS (Work)</label>
            <select class="form-control" name="sb_id" id="sb_id">
              <option value="">Select BMS</option>
              <?php  
                while($rtw = mysqli_fetch_object($rest)){
                  echo "<option value='$rtw->sid'>$rtw->sub_bms</option>";
                }
              ?>
            </select>
          </div>
        </div>
      </div>

        <script>
          $(document).ready(function() {
            $("#sb_id").change(function() { 
              var sbm = $(this).val();
              var sbmsp = $('#sb_ids').val();
              var unqt = $('#unqid').val();
              //alert(sbm);
              if(sbm != "") {
                $.ajax({
                  url:"get_ofc_mat_edit.php",
                  data:{sb_no:sbm,sb_spl:sbmsp,unq:unqt},
                  type:'POST',
                  success:function(response) {
                    var resp = $.trim(response);
                    //alert(resp);
                    $("#sbdtl").html(resp);
                  }
                });
              }else {
                $("#sbdtl").html("No Details Found");
              }
            });
          });
        </script>

        <script>
          $("#sb_ids").change(function(){
            //$("#reqsbmt").hide();
            var sb_id = $(this).val();

            if(sb_id != ''){
              $("#sbdtl").show();
              $("#addMat").show();
            }else{
              $("#addMat").hide();
            }
          });
        </script>

        <script>
          $(document).on('click','#addMat',function(e) {
            $("#sbdtl").hide();
            $("#addMat").hide();
            //$("#vw_dtls").show();
            $("#isid1").removeAttr('style');
            var data = $("#sbdtl").find('*').serialize();
            $.ajax({
              data: data,
              type: "POST",
              url: "input_sb_form_edit.php",
              success: function(e){
                alert("Data Submitted Successfully");
              }
            });
          });
        </script>

        <script>
          $(document).on("keyup", ".qtyunit", function() {
            var sum = 0;
            $(".qtyunitm").each(function() {
              sum += +$(this).val();
            });
            $("#ttl").val(sum);
          });
        </script>

      <!-- </div> -->
      <!-- <div class="accordion"> -->
          
        <div id="sbdtl"></div>
        <input type="button" name="addMat" id="addMat" style="float: right;display: none;font-weight: bolder;" class="btn btn-success mr-2" value="ADD">

        <!-- <div class="col-lg-12" id="vw_mat" style="margin-top: 20px;">
      <div class="col-lg-4">
        <input type="button" class="btn btn-warning" name="vw_dtls" id="vw_dtls" style="display: none;" value="VIEW DETAILS">
      </div>
    </div>

    <div class="col-lg-12" id="view_all" style="margin-top: 15px;">
      
    </div> -->

              
          <?php } ?>
        </fieldset>

        <div class="col-lg-12">
          <div class="form-group">
            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upmat_sbmt"; } else { echo "mat_sbmt" ;} ?>" id="mat_sbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
          </div>
        </div>

</form>
              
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
</html>