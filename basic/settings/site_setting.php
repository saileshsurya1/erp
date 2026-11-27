<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
error_reporting(0);
$sesuserid = $_SESSION['ERP_SESS_ID'];

include "siteSettingFun.php";
$objSiteSetting = new Settingfun($con);

// Code for Fav Icon Saving
if(isset($_POST['savefav']))
{
  $succmsg = "";
  $errmsg = "";

  $filename = $_FILES["txtfavicon"]["name"];
  $tempname = $_FILES["txtfavicon"]["tmp_name"];
  $folder = "./images/" . $filename;

  //$updated = mysqli_query($con, "UPDATE site_setting_tbl SET value='$filename', updated_on=NOW(), updated_by='$sesuserid' WHERE code='fav'");
  $updated = $objSiteSetting->saveFavIcon($filename, $sesuserid);
  if($updated){
    if(move_uploaded_file($tempname, $folder)){
      $succmsg = "Fav Icon saved successfully";
    }
  }
  else{
    $errmsg = "Failed to save Fav Icon";
  }
}

// Code for Logo Saving
else if(isset($_POST['savelogo']))
{
  $succmsg = "";
  $errmsg = "";

  $filename = $_FILES["txtlogo"]["name"];
  $tempname = $_FILES["txtlogo"]["tmp_name"];
  $folder = "./images/" . $filename;

  //$updated = mysqli_query($con, "UPDATE site_setting_tbl SET value='$filename', updated_on=NOW(), updated_by='$sesuserid' WHERE code='logo'");
  $updated = $objSiteSetting->saveLogo($filename, $sesuserid);
  if($updated){
    if(move_uploaded_file($tempname, $folder)){
      $succmsg = "Logo saved successfully";
    }
  }
  else{
    $errmsg = "Failed to save Logo";
  }
}

// Code for Loader Saving
else if(isset($_POST['saveloader']))
{
  $succmsg = "";
  $errmsg = "";

  $filename = $_FILES["txtloader"]["name"];
  $tempname = $_FILES["txtloader"]["tmp_name"];
  $folder = "./images/" . $filename;

  //$updated = mysqli_query($con, "UPDATE site_setting_tbl SET value='$filename', updated_on=NOW(), updated_by='$sesuserid' WHERE code='loader'");
  $updated = $objSiteSetting->saveLoader($filename, $sesuserid);
  if($updated){
    if(move_uploaded_file($tempname, $folder)){
      $succmsg = "Loader saved successfully";
    }
  }
  else{
    $errmsg = "Failed to save Loader";
  }
}

// Code for Date Format Saving
else if(isset($_POST['savedate']))
{
  $succmsg = "";
  $errmsg = "";

  $date_type = mysqli_real_escape_string($con, $_POST['seldate']);

  //$updated = mysqli_query($con, "UPDATE site_setting_tbl SET value='$date_type', updated_on=NOW(), updated_by='$sesuserid' WHERE code='df'");
  $updated = $objSiteSetting->saveDateFormat($date_type, $sesuserid);
  if($updated){
    $succmsg = "Date Format saved successfully"; 
  }
  else{
    $errmsg = "Failed to save Date Format";
  }
}

// Code for Currency Saving
else if(isset($_POST['savecurrency']))
{
  $succmsg = "";
  $errmsg = "";

  $curr_name = mysqli_real_escape_string($con, strtoupper($_POST['selcurrency']));

  //$updated = mysqli_query($con, "UPDATE site_setting_tbl SET value='$curr_name', updated_on=NOW(), updated_by='$sesuserid' WHERE code='curr'");

  $updated = $objSiteSetting->saveCurrency($curr_name, $sesuserid);
  if($updated){
    $succmsg = "Currency saved successfully"; 
  }
  else{
    $errmsg = "Failed to save Currency";
  }
}

// Code for Time Format Saving
else if(isset($_POST['savetimeformat']))
{
  $succmsg = "";
  $errmsg = "";

  $time_format = mysqli_real_escape_string($con, strtoupper($_POST['seltimeformat']));

  //$updated = mysqli_query($con, "UPDATE site_setting_tbl SET value='$time_format', updated_on=NOW(), updated_by='$sesuserid' WHERE code='tmfrmt'");

  $updated = $objSiteSetting->saveTimeFormat($time_format, $sesuserid);

  if($updated){
    $succmsg = "Time Format saved successfully"; 
  }
  else{
    $errmsg = "Failed to save Time Format";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>: : Suryam Group : :</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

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
    <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <link href="../css/custom-menu.css" rel="stylesheet">

    <style type="text/css">
      .form-control {border-radius: 0px;}
      label{font-weight:100} 
      .bg-heading{
        background:#31708f; 
        color:#fff;
        padding:5px;
      }

      .succmsg{
        background-color:#a3f2a3;
      }

      .errmsg{
        /*background-color:#ff0000;*/
      }
    </style>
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
          <div class="col-lg-12"><h4 class="page-header"> SITE SETTINGS </h4> <?php //echo date('d/m/y'); ?></div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            <?php
            if(isset($succmsg)){
              echo "<div class='alert alert-success succmsg'><strong>$succmsg</strong></div>";
            }
            else if(isset($errmsg)){
              echo "<div class='alert alert-danger errmsg'><strong>$errmsg</strong></div>";
            }
            else{}
            ?>
          </div>
        </div>
         
        <div class="row">
          <div class="col-lg-12">
            <h6 class="bg-heading">Upload Site Information</h6>
          </div>
        </div>

        <?php
        // Code to fetch all site setting information
        $fetchAll = mysqli_query($con, "SELECT id, value FROM site_setting_tbl ORDER BY id");
        $arrCart = array();
        while($getData = mysqli_fetch_assoc($fetchAll)){
          $ID = $getData['id'];
          $imagename = $getData['value'];
          array_push($arrCart, $imagename);
        }?>
        <section class="well well-sm">
          <!-- Fav Icon Form -->
          <form method="post" enctype="multipart/form-data" style="border:1px solid #CCC; padding:8px">
            <div class="row">
              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Fav Icon Name</label>
                  <input type="text" class="form-control" placeholder="Fav Icon Name" name="txtfaviconname" id="txtfaviconname" value="Fav Icon" readonly />
                </div>
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Upload Fav Icon</label>
                  <input type="file" class="form-control" name="txtfavicon" id="txtfavicon" autocomplete="off" required />
                  <h6 class="text-primary"> <?php echo $arrCart[0]; ?> </h6>
                </div>
              </div>

              <div class="col-sm-2">
                <button type='submit' class='btn btn-info btn-xs mt-3' name='savefav' id='savefav'> Save </button>
                <!-- <button type='button' class='btn btn-warning btn-xs mt-3' id='editfav'> Edit </button> -->
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Fav Icon Preview</label>
                  <p><img src="images/<?php echo $arrCart[0];?>" class="img-rounded" style="height:100px" alt="Not Available" /></p>
                </div>
              </div>
            </div>
          </form>

          <br/>

          <!-- Logo Form -->
          <form method="post" enctype="multipart/form-data" style="border:1px solid #CCC; padding:8px">
            <div class="row">
              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Logo Name</label>
                  <input type="text" class="form-control" placeholder="Logo Name" name="txtlogoname" id="txtlogoname" value="Logo" readonly />
                </div>
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Upload Logo</label>
                  <input type="file" class="form-control" name="txtlogo" id="txtlogo" autocomplete="off" required />
                  <h6 class="text-primary"> <?php echo $arrCart[1]; ?> </h6>
                </div>
              </div>

              <div class="col-sm-2">
                <button type='submit' class='btn btn-info btn-xs mt-3' name='savelogo' id='savelogo'> Save </button>
                <!-- <button type='button' class='btn btn-warning btn-xs mt-3' id='editlogo'> Edit </button> -->
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Logo Preview</label>
                  <p><img src="images/<?php echo $arrCart[1];?>" class="img-rounded" style="height:100px" alt="Not Available" /></p>
                </div>
              </div>
            </div>
          </form>

          <br/>

          <!-- Loader Form -->
          <form method="post" enctype="multipart/form-data" style="border:1px solid #CCC; padding:8px">
            <div class="row">
              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Loader Name</label>
                  <input type="text" class="form-control" name="txtloadername" id="txtloadername" value="Loader" readonly />
                </div>
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Upload Loader</label>
                  <input type="file" class="form-control" name="txtloader" id="txtloader" autocomplete="off" required />
                  <h6 class="text-primary"> <?php echo $arrCart[2]; ?> </h6>
                </div>
              </div>

              <div class="col-sm-2">
                <button type='submit' class='btn btn-info btn-xs mt-3' name='saveloader'> Save </button>
                <!-- <button type='button' class='btn btn-warning btn-xs mt-3' id='editloader'> Edit </button> -->
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Loader Preview</label>
                  <p><img src="images/<?php echo $arrCart[2];?>" class="img-rounded" style="height:100px" alt="Not Available" /></p>
                </div>
              </div>
            </div>
          </form>

          <br/>

          <!-- Date Format -->
          <form method="post" enctype="multipart/form-data" style="border:1px solid #CCC; padding:8px">
            <div class="row">
              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Date Format </label>
                  <input type="text" class="form-control" placeholder="Date Format Name" name="txtdateformat" id="txtdateformat" value="Date Format" readonly />
                </div>
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Select Format</label>
                  <select class="form-control" name="seldate" id="seldate">
                    <option value="">--Select--</option>
                    <option value="d/m/y" <?php echo $arrCart[3]=='d/m/y' ? 'selected' : ''?> > DD/MM/YY </option>
                    <option value="y/m/d" <?php echo $arrCart[3]=='y/m/d' ? 'selected' : ''?> > YY/MM/DD </option>
                    <option value="m/d/y" <?php echo $arrCart[3]=='m/d/y' ? 'selected' : ''?> > MM/DD/YY </option>
                    <option value="d-m-y" <?php echo $arrCart[3]=='d-m-y' ? 'selected' : ''?> > DD-MM-YY </option>
                    <option value="y-m-d" <?php echo $arrCart[3]=='y-m-d' ? 'selected' : ''?> > YY-MM-DD </option>
                    <option value="m-d-y" <?php echo $arrCart[3]=='m-d-y' ? 'selected' : ''?> > MM-DD-YY </option>
                    <option value="d-m-Y" <?php echo $arrCart[3]=='d-m-Y' ? 'selected' : ''?> > DD-MM-YYYY </option>
                    <option value="d/m/Y" <?php echo $arrCart[3]=='d/m/Y' ? 'selected' : ''?> > DD/MM/YYYY </option>
                  </select>
                </div>
              </div>

              <div class="col-sm-2">
                <button type='submit' class='btn btn-info btn-xs mt-3' name='savedate'> Save </button>
                <!-- <button type='button' class='btn btn-warning btn-xs mt-3' id='editdate'> Edit </button> -->
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Date Format</label>
                  <?php
                  if($arrCart[3]=="d/m/y"){
                    $dateformattype = "DD/MM/YY";
                  }
                  else if($arrCart[3]=="y/m/d"){
                    $dateformattype = "YY/MM/DD";
                  }
                  else if($arrCart[3]=="m/d/y"){
                    $dateformattype = "MM/DD/YY";
                  }
                  else if($arrCart[3]=="d-m-y"){
                    $dateformattype = "DD-MM-YY";
                  }
                  else if($arrCart[3]=="m-d-y"){
                    $dateformattype = "MM-DD-YYYY";
                  }
                  else if($arrCart[3]=="y-m-d"){
                    $dateformattype = "YY-MM-DD";
                  }
                  else if($arrCart[3]=="d-m-Y"){
                    $dateformattype = "DD-MM-YYYY";
                  }
                  else if($arrCart[3]=="d/m/Y"){
                    $dateformattype = "DD/MM/YYYY"; 
                  }
                  else{}
                  ?>
                  <p class="text-primary" style="font-size:12px"> <b><?php echo $dateformattype;?></b> </p>
                </div>
              </div>
            </div>
          </form>

          <br/>

          <!-- Currency Format -->
          <form method="post" enctype="multipart/form-data" style="border:1px solid #CCC; padding:8px">
            <div class="row">
              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Currency Format</label>
                  <input type="text" class="form-control" placeholder="Date Format Name" name="txtdateformat" id="txtdateformat" value="Currency" readonly />
                </div>
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Select Format</label>
                  <select class="form-control" name="selcurrency" id="selcurrency">
                    <option value="">--Select--</option>
                    <?php
                    $fetch = mysqli_query($con, "SELECT country, currency, symbol FROM currency_master ORDER BY id");
                    while($getData = mysqli_fetch_object($fetch)){
                      $cntry_name = $getData->country;
                      $crncy_name = $getData->currency;
                      $crncy_symbol = $getData->symbol;

                      echo "<option value='$crncy_symbol'> $cntry_name - $crncy_name ($crncy_symbol) </option>";
                    }?>
                  </select>
                </div>
              </div>

              <div class="col-sm-2">
                <button type='submit' class='btn btn-info btn-xs mt-3' name='savecurrency'> Save </button>
                <!-- <button type='button' class='btn btn-warning btn-xs mt-3' id='editcurrency'> Edit </button> -->
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Currency Type</label>
                  <p class="text-primary" style="font-size:12px"> <b><?php echo $arrCart[4];?></b> </p>
                </div>
              </div>
            </div>
          </form>

          <br/>

          <!-- Time Format -->
          <form method="post" enctype="multipart/form-data" style="border:1px solid #CCC; padding:8px">
            <div class="row">
              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Time Format</label>
                  <input type="text" class="form-control" placeholder="Date Format Name" name="txttimeformat" id="txttimeformat" value="Time Format" readonly />
                </div>
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Select Format</label>
                  <select class="form-control" name="seltimeformat" id="seltimeformat">
                    <option value="">--Select--</option>
                    <option value="12HR" <?php echo $arrCart[5]=='12HR' ? 'selected' : ''?> >12 HR</option>
                    <option value="24HR" <?php echo $arrCart[5]=='24HR' ? 'selected' : ''?> >24 HR</option>
                  </select>
                </div>
              </div>

              <div class="col-sm-2">
                <button type='submit' class='btn btn-info btn-xs mt-3' name='savetimeformat'> Save </button>
                <!-- <button type='button' class='btn btn-warning btn-xs mt-3' id='editcurrency'> Edit </button> -->
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="favicon">Time Format Type</label>
                  <p class="text-primary" style="font-size:12px"> <b><?php echo $arrCart[5];?></b> </p>
                </div>
              </div>
            </div>
          </form>
        </section>
      </div>
    </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
      <!-- /#wrapper -->
   
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>

  </body>

  <script language="javascript">
    $(document).ready(function(){
      startclock();
      $('.succmsg').delay(2500).fadeOut();
      $('.errmsg').delay(2500).fadeOut();
    });
  </script>
</html>
