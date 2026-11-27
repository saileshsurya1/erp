<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
?>  
<?php
 if(isset($_POST['usrsbmt'])) // Add query
  {
    $segmtb = mysqli_real_escape_string($con, $_POST['segmtb']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $insquery = "INSERT INTO `tend_bulk_files` (`bulk_segment`, `approval_list`, `created_by`, `created_on`, `status`) VALUES ('$segmtb', '1', '$created_by', '$created_on', '1')";
    $sql = mysqli_query($con, $insquery);
     if ($sql) {
         $last_id = mysqli_insert_id($con);
     if ($_FILES['upldloa']['size'] > 0) {

    //get the csv file
    $file = $_FILES['upldloa']['tmp_name'];
    $handle = fopen($file,"r");
    $enqry_status = '0';
    $status = 1;
    //loop through the csv file and insert into database

   $i=1;
    while ($data = fgetcsv($handle)) {
      //print_r($data);exit();
        if($i>1)
        {
        
        
        if (isset($data[0]) && $data[0] !='') {
            mysqli_query($con ,"INSERT INTO `tend_sview_bulk_apv`( `bulk_id`, `tdr`, `tender_authour`, `tend_brief`,`b_documentfees`,`b_emd`, `tend_bamount`, `bulk_location`, `b_state`, `b_due_date`,`b_tenderno`, `created_by`, `enqry_status`, `created_on`, `status`)  VALUES
                (
                    '".$last_id."',
                    '".addslashes($data[0])."',
                    '".addslashes($data[1])."',
                    '".addslashes($data[2])."',
                    '".addslashes($data[3])."',
                    '".addslashes($data[4])."',
                    '".addslashes($data[5])."',
                    '".addslashes($data[6])."',
                    '".addslashes($data[7])."',
                    '".addslashes(date("Y-m-d", strtotime($data[8])))."',
                    '".addslashes($data[9])."', 
                    '".$created_by."',
                    '".$enqry_status."',
                    '".$created_on."',
                    '".$status."'
                )
            ");
        }

      }
        $i++;
    } 
  
    //
    
//

  
 $msg = "Bulk files data has been added successfully";
 //redirect
  header("Location:bulk_pending.php?msg=$msg");

  //die;

} 
  
  } else{

     $msg = "Bulk files data can't be added or Similar data already exist";
    }
  }
 ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Add Bulk Files : Suryam Group</title>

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
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> -->
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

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
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php echo "Add Tender Bulk Files" ; ?></h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
        <span style="float:right;">
           <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
        </span>
        <?php if(isset($_GET['msg'])) {
                $msg = $_GET['msg'];
               // echo $msg;
               echo "<i style=color:#33D15B;><strong>".$msg."</strong></i>";
                } ?>
        
        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;"> Details:</b></h5></legend>
               <div class="col-lg-12">
                   <div class="col-lg-4">
                       <div class="form-group">
                         <label for="segmtb">Segement</label>
                         <select class="form-control" name="segmtb" id="segmtb">
                            <option value="">--- Select Segements ---</option>
                            <option value="Water Treatment">Water Treatment</option>
                            <option value="RO Plant">RO Plant</option>
                            <option value="Solar Tender">Solar Tender</option>
                            <option value="Empanelment">Empanelment</option>
                            <option value="Battery Op Vehicle">Battery Op Vehicle</option>
                            <option value="Smart City">Smart City</option>
                            <option value="Solid Waste Manageme">Solid Waste Manageme</option>    
                            <option value="Medical Equipment">Medical Equipment</option>
                            <option value="HDPE Tender">HDPE Tender</option>
                            <option value="Led Light">Led Light</option>
                            <option value="Kusum Schem And Jal">Kusum Schem And Jal</option>
                            <option value="Smart Meters">Smart Meters</option>
                            <option value="EV Charging">EV Charging</option>
                            <option value="Desalination">Desalination</option> 
                            <option value="DBFOT">DBFOT</option>
                            <option value="Gas Pipelines">Gas Pipelines</option>
                            <option value="FAR And IRP Vessel">FAR And IRP Vessel</option>
                            <option value="Mines">Mines</option>
                            <option value="Water Generator">Water Generator</option>
                            <option value="Solar Tree And Smart">Solar Tree And Smart</option>
                            <option value="Pilot Plant">Pilot Plant</option>
                            <option value="Thermal Energy Stora">Thermal Energy Stora</option> 
                            <option value="Uniform And Dresses">Uniform And Dresses</option>
                            <option value="Praking Tenders">Praking Tenders</option>
                            <option value="Air Quality Monitori">Air Quality Monitori</option>
                            <option value="Air Purification">Air Purification</option> 
                            <option value="ERP Solution">ERP Solution</option>
                            <option value="IT Softwares">IT Softwares</option>
                            <option value="Smart Labs">Smart Labs</option>
                            <option value="Ultrafiltration">Ultrafiltration</option>         
                        </select>  
                       </div>
                   </div>

                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                      <label for="upldloa">Upload</label>
                      <input type="file" name="upldloa" id="upldloa" class="form-control">
                  </div>
                </div>
               </div>      
            </fieldset><br>

         <div class="col-lg-12">
           <input type="submit" name="usrsbmt" id="usrsbmt" value="Submit" class="btn btn-success mr-2" style="float:right;">
         </div>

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
