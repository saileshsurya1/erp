<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php
  if(isset($_POST['add'])) // Add query
  {
    $price_per_km = mysqli_real_escape_string($con,$_POST['price_per_km']);
    $created_by=$_SESSION['ERP_SESS_ID'];
    $date = date("Y-m-d h:i:sa");
    $sql = mysqli_query($con ,"insert into `mstr_fuel_reimb_rt` (`price_per_km` , `created_by`, `created_at`, `status`) values ('$price_per_km','$created_by',NOW(),'1')");
    if($sql)
    { 
      $msg="Fuel Price Added Successfully.";
    }else
    {
      $msg="Failed !!! Fuel Price can not be added!!! Error !!!";
    }
  }
?>
<?php
  if(isset($_GET['id']))
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `mstr_fuel_reimb_rt` where `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>
<?php
  if (isset($_POST['update'])) {
    $id=$_GET['id'];
    $date = date("Y-m-d h:i:sa");
    $price_per_km =  mysqli_real_escape_string($con, $_POST['price_per_km']);
    $updated_by=$_SESSION['ERP_SESS_ID'];
    $updqry = "UPDATE `mstr_fuel_reimb_rt` SET `price_per_km`='$price_per_km',`updated_by`='$updated_by',`updated_at`='$date' WHERE `id`=".$id;
    $updsql = mysqli_query($con, $updqry);
    if ($updsql) {
      $msg = "<p style='color:#1578a5;'><strong>Department details updated successfully</strong></p>";
    }
  }
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Update Fuel Reimbursement Rate :"; } else { echo "Add Fuel Reimbursement Rate :" ;} ?> : Suryam Group</title>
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
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
      <!-- // Used For Auto Typing Search-->
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>
      <script>
        $(document).ready(function(){          
          $("#fulereimb").click(function(){
            var price_per_km = $("#price_per_km").val();
            if( price_per_km ==""){ 
              $('#emptyp,#procodintr,#depthed').css("border","1px solid #D3D3D3");
              $('#price_per_km').css("border","2px solid #ec1313");
              alert("Fuel Price can't be blank");
              $('#price_per_km').focus();
              return false;
            } else {
              return true;
            }
          });
          $(".numbers").each(function () {
        $(this).keyup(function () {
          this.value = this.value.replace(/[^0-9\.]/g,'');
        });
      });
        });
      </script>
    </head>
    <body>
      <div id="wrapper">
      <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;"  >
          <?php require_once('../header.php'); // include Header Portion ?>
          <?php require_once('../menu.php'); // include Menu Portion ?>              
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Add Fuel Reimbursement Rate</h4>
            </div>
          </div>               
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->  
            <span style="float:right;">
              <?php if(isset($msg)) {?>
                <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
              <?php }else{ ?>
                <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
              <?php } ?>
            </span>                 
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <form name="form" method="post" class="forms-sample">
              <fieldset>
                <legend><h5><b>&nbsp;</b></h5></legend> 
                <?php if(isset($_GET['id'])) {
                $id=$_GET['id'];
                $emptype=mysqli_query($con,"select * from `mstr_emp_type` where id='$id'");
                $emptypedata=mysqli_fetch_object($emptype);
                }
                $emp = "SELECT * FROM `mstr_emp` where status='1'";
                ?>
                <div class="col-lg-12">
                  <div class="col-lg-3">              
                    <div class="form-group"> 
                      <label for="ltr_ctg_nm">Price per km</label>
                      <input type="text" class="form-control numbers" name="price_per_km" id="price_per_km" placeholder="Enter Price..." value="<?php if(isset($_GET['id'])) { echo $row->price_per_km; } ?>" >
                    </div> 
                  </div>
                  <div class="col-lg-3" id="prco"> 
                    <div class="col-lg-6">  
                      <div class="form-group">
                      <div> &nbsp;</div>
                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "update";}else{ echo "add";}?>" id="fulereimb" value="<?php if(isset($_GET['id'])) { echo "UPDATE";}else{ echo "ADD";}?>" class="btn btn-success mr-2" style="float:right;">
                      </div>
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