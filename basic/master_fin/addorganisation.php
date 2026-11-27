<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $organisation =  mysqli_real_escape_string($con, $_POST['organisation']);
    $description =  mysqli_real_escape_string($con, $_POST['description']);
    $cin_no =  mysqli_real_escape_string($con, $_POST['cin_no']);
  
  if($_FILES['fa_id_pic']['name'] != ''){
    $exto = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);
  $fname = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_FILENAME);
    $fa_id = $fname.'-'.time().rand(1000,9999).'.'.$exto;

    $faupl = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], 'photo_id/'.$fa_id);
    } else {
    $fa_id = '';    
    } 
    if($_FILES['stmp_id_pic']['name'] != ''){
    $stmexto = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_EXTENSION);
    $sname = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_FILENAME);
    $sa_id = $sname.'-'.time().rand(1000,9999).'.'.$stmexto;

    $saupl = move_uploaded_file($_FILES["stmp_id_pic"]["tmp_name"], 'photo_id/'.$sa_id);
    } else {
    $sa_id = '';    
    } 
  
    $created_on = date('Y-m-d H:i:s');
    
    $insquery = "INSERT INTO `prj_organisation` (`organisation`, `description`, `cin_no`,`stmp_id_pic`,`ltrhead_image`, `created_on`, `status`) VALUES ('$organisation', '$description','$cin_no','$sa_id','$fa_id', '$created_on', '1')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {
      $msg = "<p style='color:#1578a5;'><strong>Organisation added successfully</strong></p>";
    }
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Organisation can not be added</strong></p>";
    }
  }
?>

<?php
  if (isset($_POST['upusrsbmt'])) {

    $id=$_GET['id'];
    $organisation =  mysqli_real_escape_string($con, $_POST['organisation']);
    $description =  mysqli_real_escape_string($con, $_POST['description']);
    $cin_no =  mysqli_real_escape_string($con, $_POST['cin_no']);


  if($_POST['fa_id_pic_u']!='' && $_FILES['fa_id_pic']['name']== FALSE)

    {

      $fa_id = $_POST['fa_id_pic_u']; // hidden value

    } else {
        if($_FILES['fa_id_pic']['name'] != ''){
        $exto = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);
    
    $fname = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_FILENAME);

        $fa_id = $fname.'-'.time().rand(1000,9999).'.'.$exto;

        $faupl = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], 'photo_id/'.$fa_id);
        } else {
        $fa_id = '';    
        }
    } 
    if($_POST['stmp_id_pic']!='' && $_FILES['stmp_id_pic']['name']== FALSE)

    {

      $sfa_id = $_POST['stmp_id_pic']; // hidden value

    } else {
        if($_FILES['stmp_id_pic']['name'] != ''){
        $stexto = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_EXTENSION);
    
    $sfname = pathinfo($_FILES['stmp_id_pic']['name'], PATHINFO_FILENAME);

        $sfa_id = $sfname.'-'.time().rand(1000,9999).'.'.$stexto;

        $sfaupl = move_uploaded_file($_FILES["stmp_id_pic"]["tmp_name"], 'photo_id/'.$sfa_id);
        } else {
        $sfa_id = '';    
        }
    }   

    $updqry = "UPDATE `prj_organisation` SET `organisation`='$organisation',`ltrhead_image`='$fa_id',`stmp_id_pic`='$sfa_id',`description`='$description',`cin_no`='$cin_no' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {
      $msg = "<p style='color:#1578a5;'><strong>Organisation details updated successfully</strong></p>";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if (isset($_GET['id'])) { echo "Update Organisation : Suryam Group";} else { echo "Add An Organisation : Suryam Group";} ?></title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script> -->
 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->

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
      
      $("#usrsbmt").click(function(){
        
        var organisation = $("#organisation").val();
        var description = $("#description").val();

        // Checking for Blank Fields.

        if( organisation ==''){
          $('#organisation').css("border","2px solid #ec1313");
          alert("Provide Organisation Name");
          $('#organisation').focus();
          return false;
        }

        else if( description ==''){
          $('#organisation').css("border","1px solid #D3D3D3");

          $('#description').css("border","2px solid #ec1313");
          alert("Provide Details Description of The Organisation");
          $('#description').focus();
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
          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
          <?php require_once('../header.php'); // include Header Portion ?>
                 
          <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
              <div class="row">
                <div class="col-lg-12">
                  <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update An Organisation :"; } else { echo "Add An Organisation" ;} ?></h4>
                </div>
                <!-- /.col-lg-12 -->
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
              </div>
         
              <!-- /.row -->
              <div class="row">
                <!-- Body Starts Here -->
                <span style="float:right;">
                  <a href="mngorg.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
                </span>
               
                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                <!-- START OF DEPARTMENT DETAILS -->
                <fieldset style="margin-left: 10px;">
                  <legend><h5><b style="color: #752c2c;">&nbsp;</b></h5></legend>
                  <div class="col-lg-12">
                    <div class="col-lg-4 col-md-4 col-sm-4">
                      <div class="form-group">
                        <label for="organisation">Organisation Name</label>
                        <input type="text" class="form-control" name="organisation" id="organisation" placeholder="Name of The Organisation" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->organisation; } ?>">
                      </div>
                    </div>
                     <div class="col-lg-4 col-md-4 col-sm-4">
                      <div class="form-group">
                        <label for="cin_no">CIN No.</label>
                        <input type="text" class="form-control" name="cin_no" id="cin_no" placeholder="CIN  of The Organisation" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->cin_no; } ?>">
                      </div>
                    </div>
          <div class="col-lg-4 col-md-4 col-sm-4">
            <div class="form-group">
            <label for="letter_head_image">Letter Head Image</label>
              <input type="file" name="fa_id_pic" id="fa_id_pic" class="form-control"  value= "" autocomplete="off">



                                        <?php

                                        if(isset($_GET['id'])){



                                        if($row->ltrhead_image!='')

                                                { 

                                                ?>

                                                <?php echo $row->ltrhead_image; ?>

                                                <input type="hidden" name="fa_id_pic_u" value="<?php  echo $row->ltrhead_image;  ?>"class= "form-control">

                                        <?php    } else { ?>
                                            <input type="hidden" name="fa_id_pic_u" value=""class= "form-control">
                                        <?php }  } ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 col-sm-4">
            <div class="form-group">
            <label for="letter_head_image">Stamp Image</label>
              <input type="file" name="stmp_id_pic" id="stmp_id_pic" class="form-control"  value= "" autocomplete="off">



                                        <?php

                                        if(isset($_GET['id'])){



                                        if($row->stmp_id_pic!='')

                                                { 

                                                ?>

                                                <?php echo $row->stmp_id_pic; ?>

                                                <input type="hidden" name="stmp_id_pic" value="<?php  echo $row->stmp_id_pic;  ?>"class= "form-control">

                                        <?php    } else { ?>
                                            <input type="hidden" name="stmp_id_pic" value=""class= "form-control">
                                        <?php }  } ?>
            </div>
          </div>    
                    <div class="col-lg-4 col-md-4 col-sm-4">
                      <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="3" style="resize: none;" placeholder="Description of The Organisation"><?php if(isset($_GET['id'])) { echo $row->description; } ?></textarea>
                      </div>
                    </div>
                  </div>

                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
                </fieldset>
                <!-- END OF DEPARTMENT DETAILS -->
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
