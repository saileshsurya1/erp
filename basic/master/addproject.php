<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['prjsbmt'])) // Add query
{
 $pname = mysqli_real_escape_string($con,$_POST['pname']);
 $ptype = $_POST['ptype'];
 $ptype_org = $_POST['ptype_org'];

 $check=mysqli_query($con,"SELECT * from prj_project where pname='$pname' and ptype='$ptype'");
  $checkrows=mysqli_num_rows($check);
   if($checkrows>0) {
    $msg="Project Already Exists....";
   } else {  


$created_on = date('Y-m-d H:i:s');

 $query="INSERT INTO `prj_project` (`pname`, `ptype`, `ptype_org`,`created_on`, `status`) 
                                    VALUES ('$pname', '$ptype', '$ptype_org','$created_on', '1')";

$sql = mysqli_query($con , $query);
if($sql) { 
$msg="Project Name Added Successfully."; 
}
}
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
$id = $_GET['id'];
$pname = mysqli_real_escape_string($con,$_POST['pname']);
$ptype = $_POST['ptype'];
$ptype_org = $_POST['ptype_org'];
$up="UPDATE `prj_project` SET `pname`='$pname',`ptype`='$ptype', `ptype_org`='$ptype_org'WHERE `id` = $id";

//echo $up; exit();

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Project Name Updated Successfully."; 
}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_project` where `id`=".$id);
$row = mysqli_fetch_object($fetch);
}
?>


<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title><?php if(isset($_GET['id'])) { echo "Update Project :"; } else { echo "Add Project :" ;} ?> : Suryam Group</title>

      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">

      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">

      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">

      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">

      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->

      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>

      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
      $(document).ready(function() { 
        startclock ();
      })
      </script>
      <script>
        // Form Validation
        $(document).ready(function(){
          
          $("#prjsbmt").click(function(){
            
          var pname = $("#pname").val();
          var ptype = $("#ptype").val();
          var ptype_org = $("#ptype_org").val();

          // Checking for Blank Fields.

          if(pname ==''){
          $('#pname').css("border","2px solid #ec1313");
          alert("Enter the Project Name");
          $('#pname').focus();
          return false;
          } else if(ptype ==''){
          $('#pname').css("border","1px solid #D3D3D3");
          $('#ptype').css("border","2px solid #ec1313");
          alert("Enter Project Type");
          $('#ptype').focus();
          return false;
          }
          else if(ptype =='RESCO' && ptype_org==''){
          $('#pname,#ptype').css("border","1px solid #D3D3D3");
          $('#ptype_org').css("border","2px solid #ec1313");
          alert("Select Organization");
          $('#ptype').focus();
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
          $('#orgdiv').hide();
          $('#ptype').change(function(){
            if(($('#ptype').val()=='RESCO') || ($('#ptype').val()=='EPC')){
              $('#orgdiv').show();
            }else{
              $('#orgdiv').hide();
            }
          });
        });
        <?php 
        if(isset($_GET['id'])) 
        {
          ?>
          $(function() {
            //$('#orgdiv1').hide();
            if(($('#ptype').val()=='RESCO') || ($('#ptype').val()=='EPC'))
            {
              $('#orgdiv').show();
            }else{
              $('#orgdiv').hide();
            }
          });
          <?php
        }
        ?>
      </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
          <?php 
            require_once('../header.php'); // include Header Portion 
                 
            require_once('../menu.php'); // include Menu Portion 
          ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Project :"; } else { echo "Add Project :" ;} ?></h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->  
            <span style="float:right;">
              <button onClick='javascript:location.href="mngproject.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
            </span>         
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <form name="form" method="post" class="forms-sample">
              <fieldset>
                <legend><h5><b>&nbsp;</b></h5></legend>  
                <div class="col-lg-12">
                  <div class="col-lg-5">        
                    <div class="form-group">
                      <label for="pname">Project Name</label>
                      <input type="text" class="form-control" name="pname" id="pname" value="<?php if(isset($_GET['id'])) { echo $row->pname; } ?>" placeholder="Project Name" autocomplete='off'>
                    </div>
                  </div>
                  <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="ptype">Project Type</label>
                      <select name="ptype" id="ptype" class="form-control">
                        <?php
                        if(isset($_GET['id'])){ 
                          echo "<option value='$row->ptype'>$row->ptype</option>";
                        }
                        ?>
                        <option value="">Select Type</option>
                        <option value="EPC">EPC</option>
                        <option value="RESCO">RESCO</option>
                        <option value="Corporate">Corporate</option>
                      </select>
                    </div>
                  </div>
                  <!-- <div class="col-lg-4" id="<?php if(!isset($_GET['id'])){ echo 'orgdiv';} else{ echo 'orgdiv1'; } ?>"> -->    
                  <div class="col-lg-4" id="orgdiv">    
                    <div class="form-group">
                      <label for="Organization">Organization:</label>
                      <select name="ptype_org" id="ptype_org" class="form-control">
                        <option value="">---Select Org---</option>
                          <?php
                          $sorg = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1'") or die(mysqli_error($con));
                          $selected = "selected";
                          while($ftchorg = mysqli_fetch_object($sorg))
                          {
                            if(isset($_GET['id']))
                            {
                              ?>
                              <option value="<?php echo $ftchorg->id; ?>" <?php if($row->ptype_org == $ftchorg->id){ echo $selected;}?> ><?php echo $ftchorg->organisation;?></option>
                              <?php
                            }else{
                              echo "<option value='".$ftchorg->id."'>".$ftchorg->organisation."</option>";
                            }
                          } ?>

                        </select>
                    </div>
                  </div>
                  <div class="col-lg-12"> 
                    <div class="form-group">
                      <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
                      value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                    </div>
                  </div>
                </div>
              </fieldset> 
            </form>
            <p style="padding-top:20px;">&nbsp;</p>
            <!-- //Body Ends Here -->     
          </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
    </body>
  </html>
 