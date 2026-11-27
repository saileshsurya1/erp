<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>

<?php
error_reporting(0);

  $id=$_GET['id'];
  $sub_proj=$_GET['sub_proj'];
  if(isset($_GET['sub_proj'])==$sub_proj) {
  $qry = mysqli_query($con,"SELECT a.*,b.pname,b.id as pid,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt FROM `main_complaints` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`id`=".$id."");
  
}
else {
  $qry = mysqli_query($con,"SELECT a.*,b.sname,c.*,a.created_on as created_dt,c.id as pid,e.distname,f.blockname,g.gpname,h.villagename FROM `main_complaints` a, `prj_state` b, `prj_project` c,`prj_district` e, `prj_block` f, `prj_gpanchayat` g, `prj_village` h WHERE a.`costcent`=c.`id` AND a.`sid`=b.`id` AND a.`did`=e.`id` AND a.`bid`=f.`id` AND a.`gpid`=g.`id` AND a.`vid`=h.`id` AND a.`status`='1' AND a.`id`=".$id);

}
  $fetch = mysqli_fetch_object($qry);
  $prj_id = $fetch->pid;
   $prj_qry = "SELECT * FROM `prj_project` WHERE `id`='".$prj_id."'";
     $prj_qry_result = mysqli_query($con, $prj_qry);
     while ($row = mysqli_fetch_assoc($prj_qry_result)) {
        $prj_org = $row['ptype_org'];
     }
      $subprj_query = "SELECT * FROM `prj_organisation` WHERE `id` ='$prj_org'"; 
       $subprj_result = mysqli_query($con, $subprj_query);
        while ($row = mysqli_fetch_assoc($subprj_result)) {
           $orgId = $row['id'] ;
           $orgName = $row['organisation'];
        }
        
$qry1 = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt,j.habitatname FROM `main_complaints` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`prj_order_add` j WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`hid`=j.`id` AND a.`id`=".$id."");

  $fetch1 = mysqli_fetch_object($qry1);
?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
$wrntclm = '';
$nowrntclm='';
$dmgmatloc='';
$prblm = '';
$actiontkn='';
$organisation='';
$godown = '';
$materials='';
$matslno='';
 function uploadImage($file,$folderpath)
               {
                 $info = getimagesize($file['tmp_name']);
                     if (isset($info['mime'])) 
                     {
                        if ($info['mime'] == "image/jpeg")
                         {
                           $img = imagecreatefromjpeg($file['tmp_name']);
                         } elseif ($info['mime'] == "image/png") 
                         {
                            $img = imagecreatefrompng($file['tmp_name']);
                         } else 
                         {
                             return "Only select jpg or png image";
                         }
                        if (isset($img)) 
                        {
                          $output_image = time() . '.jpg';
                          $output_path = $folderpath . $output_image;
                          if (move_uploaded_file($file['tmp_name'], $output_path)) 
                          {
                            imagejpeg($img, $output_path, 40);
                            return $output_image;
                          }
                        }
                     } else 
                     {
                       return "Only select jpg or png image";
                     }
                }
  if(isset($_POST['usrsbmt'])) // Add query
  { 
            $id = $_GET['id'];
            $ticket_number = $fetch->ticket_number;
            $complaint_by = $fetch->complaintby_id;
            $empid = $_SESSION['ERP_SESS_ID'];
            $empfname = $_SESSION['ERP_SESS_FULLNAME'];
            $costcent = $_POST['costcent'];
            $sub_proj = $_POST['sub_proj'];
            $sid = $_POST['sid'];
            $did = $_POST['did'];
            $bid = $_POST['bid'];
            $gpid = $_POST['gpid'];
            $vid = $_POST['vid'];
            $hid = $_POST['hid'];
            $geoloc = mysqli_real_escape_string($con,$_POST['geoloc']);
            $geotime = date("Y-m-d H:i:s", strtotime($_POST['geotime']));
            $sitereachtime = date("Y-m-d H:i:s", strtotime($_POST['sitereachtime']));
            $lstloc = mysqli_real_escape_string($con,$_POST['lstloc']);
            $comptime = date("Y-m-d H:i:s", strtotime($_POST['comptime']));
            $discvr = mysqli_real_escape_string($con,$_POST['discvr']);
            $wrntclm = mysqli_real_escape_string($con,$_POST['wrntclm']);
            $nowrntclm = mysqli_real_escape_string($con, $_POST['nowrntclm']);
            $dmgmatloc = mysqli_real_escape_string($con, $_POST['dmgmatloc']);
            $lbrexp = mysqli_real_escape_string($con, $_POST['lbrexp']);
            $fuelexp = mysqli_real_escape_string($con, $_POST['fuelexp']);
            $otherexp = mysqli_real_escape_string($con, $_POST['otherexp']);
            $otherexpdtls = mysqli_real_escape_string($con, $_POST['otherexpdtls']);
            // $cuscntct = $_POST['cuscntct'];
            $wrkdtls = mysqli_real_escape_string($con, $_POST['wrkdtls']);
            $complaint_status = $_POST['complaint_status'];
            $created_on = date('Y-m-d H:i:s');
            $unique_id = rand(10000,1000000);
            $sitepic_name = uploadImage($_FILES['sitepic'],'images/sites/');
            $befrpic_name = uploadImage($_FILES['befrpic'],'images/beforewrk/');
            $wrkpic_name = uploadImage($_FILES['wrkpic'],'images/works/');
            $aftrpic_name = uploadImage($_FILES['aftrpic'],'images/afterwrk/');
            $lbrpic_name = uploadImage($_FILES['lbrpic'],'images/labourpics/');
            $fuelpic_name = uploadImage($_FILES['fuelpic'],'images/fuelpics/');
            $insquery = "INSERT INTO `main_sitereports` (`unique_id`, `complaint_id`, `complaint_by`, `ticket_number`, `empid`, `empfname`, `costcent`,  `sub_proj`,`sid`, `did`, `bid`, `gpid`, `vid`,`hid`, `geoloc`, `geotime`, `sitereachtime`, `lstloc`, `comptime`, `discvr`, `wrntclm`, `nowrntclm`, `dmgmatloc`, `lbrexp`, `fuelexp`, `otherexp`, `otherexpdtls`, `sitepic`, `befrpic`, `wrkpic`, `aftrpic`, `lbrpic`, `fuelpic`, `wrkdtls`, `cuscntct`, `created_on`, `complaint_status`, `status`) VALUES ('$unique_id', '$id', '$complaint_by' , '$ticket_number', '$empid', '$empfname', '$costcent', '$sub_proj','$sid', '$did', '$bid', '$gpid', '$vid','$hid', '$geoloc', '$geotime', '$sitereachtime', '$lstloc', '$comptime', '$discvr', '$wrntclm', '$nowrntclm', '$dmgmatloc', '$lbrexp', '$fuelexp', '$otherexp', '$otherexpdtls', '$sitepic_name', '$befrpic_name', '$wrkpic_name', '$aftrpic_name', '$lbrpic_name', '$fuelpic_name', '$wrkdtls', '', '$created_on', '$complaint_status', '1')";
              $sql = mysqli_query($con, $insquery);
             // File upload configuration
             $last_id = mysqli_insert_id($con);
             $insertValuesSQL = uploadImage($_FILES['othrpics'],'images/otherpics/');
            // Insert image file name into database
            $insert = mysqli_query($con,"INSERT INTO main_sitereports_otherpics (unique_id,ticket_number,othrpics,created_on,status) VALUES ('$unique_id','$ticket_number','$insertValuesSQL','$created_on','1')");
            if($insert){
              $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';
              $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';
              $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;
              $statusMsg = "Files are uploaded successfully.".$errorMsg;
            }
            else {
              $statusMsg = "Sorry, there was an error uploading your file.";
            }
          
      

      if ($sql) {

        $num_results = count($_POST['prblm']);

        for($i = 0; $i < $num_results; $i++) {
          $prblm = $_POST['prblm'][$i];
          $actiontkn = $_POST['actiontkn'][$i];
          
          $inquery = "INSERT INTO `main_problems` (`prblm`, `actiontkn`, `unique_id`, `created_on`, `status`) VALUES ('$prblm', '$actiontkn', '$unique_id', '$created_on', '1')";

          $newsql = mysqli_query($con, $inquery);
        }
        if($sql && ($_POST['materials']!='')){
        // if (isset($_POST['matcheck']) && $_POST['matcheck'] == 'check') {
          $numresults = count($_POST['materials']);

          for($j = 0; $j < $numresults; $j++) {
            $organisation = $_POST['organisation'][$j];
            $godown = $_POST['godown'][$j];
            $materials = $_POST['materials'][$j];
             $matslno = $_POST['matslno'][$j];
             $damage = $_POST['damage'][$j];
             $theft = $_POST['theft'][$j];
             $lpp = $_POST['lpp'][$j];
             $prj_id = $_POST['prj_id'];
             $subPrj_id = $_POST['subPrj_id'];
             
            $query = "INSERT INTO `main_materials_replaced` (`organisation`,`godown`,`materials`,`lpp`,`matslno`, `unique_id`, `created_on`, `status`) VALUES ('$organisation','$godown','$materials','$lpp','$matslno', '$unique_id', '$created_on', '1')";

            $url= $_SERVER['HTTP_HOST'];    
            $url.= $_SERVER['REQUEST_URI'];   
            $createdBy = $_SESSION['ERP_SESS_ID'];
            $transacDate = date('Y-m-d');
            $createdAt = date("Y-m-d h:i:sa");
        	mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$materials','$transacDate','0','$matslno','Use','Maintenance Complaint','NA','NA','NA','$godown','$organisation','$prj_id','$subPrj_id','$unique_id','Material Used in Maintenance Complaint', '$createdBy','NA','$createdBy','$createdAt','$url')");	
        	
        	mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$materials','$transacDate','0','$damage','Damage','Maintenance Complaint','NA','NA','NA','$godown','$organisation','$prj_id','$subPrj_id','$unique_id','Material Damage in Maintenance Complaint', '$createdBy','NA','$createdBy','$createdAt','$url')");	
        		
        	mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$materials','$transacDate','0','$theft','Theft','Maintenance Complaint','NA','NA','NA','$godown','$organisation','$prj_id','$subPrj_id','$unique_id','Material Theft in Maintenance Complaint', '$createdBy','NA','$createdBy','$createdAt','$url')");	


            $que = mysqli_query($con, $query);
            // print_r($query);
            // die();
          }
        }        

        $up="UPDATE `main_complaints` SET `complaint_status`='$complaint_status' WHERE `id`=".$id;

        $upsql = mysqli_query($con , $up);
        if($upsql) {
          $msg = "<p style='color:#1578a5;'><strong>Report submitted & Complaint status updated successfully</strong></p>";
          $history="-2";
        }
            echo '<script>location.href="mycomplaints.php"</script>';


      }

      else {
        $msg = "<p style='color:#1578a5;'><strong>Report can't be submitted</strong></p>";
      }
   }

  if(isset($_POST['usersbmt'])) // Add query

  { 

    $id = $_GET['id'];

    $ticket_number = $fetch->ticket_number;

    $complaint_by = $fetch->complaintby_id;

    $empid = $_SESSION['ERP_SESS_ID'];

    $empfname = $_SESSION['ERP_SESS_FULLNAME'];

    $costcent = $_POST['costcent'];

    $sid = $_POST['sid'];

    $did = $_POST['did'];

    $bid = $_POST['bid'];

    $gpid = $_POST['gpid'];

    $vid = $_POST['vid'];

    $geoloc = mysqli_real_escape_string($con,$_POST['geoloc']);

    $geotime = date("Y-m-d H:i:s", strtotime($_POST['geotime']));

    $sitereachtime = date("Y-m-d H:i:s", strtotime($_POST['sitereachtime']));

    $lstloc = mysqli_real_escape_string($con,$_POST['lstloc']);

    $comptime = date("Y-m-d H:i:s", strtotime($_POST['comptime']));

    $discvr = mysqli_real_escape_string($con,$_POST['discvr']);

    $wrntclm = $_POST['wrntclm'];

    $nowrntclm = mysqli_real_escape_string($con, $_POST['nowrntclm']);

    $dmgmatloc = mysqli_real_escape_string($con, $_POST['dmgmatloc']);

    $lbrexp = mysqli_real_escape_string($con, $_POST['lbrexp']);

    $fuelexp = mysqli_real_escape_string($con, $_POST['fuelexp']);

    $otherexp = mysqli_real_escape_string($con, $_POST['otherexp']);

    $otherexpdtls = mysqli_real_escape_string($con, $_POST['otherexpdtls']);

    $cuscntct = $_POST['cuscntct'];

    $wrkdtls = mysqli_real_escape_string($con, $_POST['wrkdtls']);

    $complaint_status = $_POST['complaint_status'];

    $created_on = date('Y-m-d H:i:s');

    $unique_id = rand(10000,1000000);



    $sitepic = $_FILES['sitepic'];

    $sitepic_name = $sitepic['name'];

    $sitepic_tmpname = $sitepic['tmp_name'];



    $befrpic = $_FILES['befrpic'];

    $befrpic_name = $befrpic['name'];

    $befrpic_tmpname = $befrpic['tmp_name'];



    $wrkpic = $_FILES['wrkpic'];

    $wrkpic_name = $wrkpic['name'];

    $wrkpic_tmpname = $wrkpic['tmp_name'];



    $aftrpic = $_FILES['aftrpic'];

    $aftrpic_name = $aftrpic['name'];

    $aftrpic_tmpname = $aftrpic['tmp_name'];



    $lbrpic = $_FILES['lbrpic'];

    $lbrpic_name = $lbrpic['name'];

    $lbrpic_tmpname = $lbrpic['tmp_name'];



    $fuelpic = $_FILES['fuelpic'];

    $fuelpic_name = $fuelpic['name'];

    $fuelpic_tmpname = $fuelpic['tmp_name'];



    // Check whether the file already exists or not

    if(file_exists('images/sites/'.$sitepic_name)){

      $i = 1;

      while(file_exists('images/sites/'.$i."_".$sitepic_name)){

        $i++;

      }

      $sitepic_name = $i."_".$sitepic_name;

    }



    if(file_exists('images/beforewrk/'.$befrpic_name)){

      $i = 1;

      while(file_exists('images/beforewrk/'.$i."_".$befrpic_name)){

        $i++;

      }

      $befrpic_name = $i."_".$befrpic_name;

    }



    if(file_exists('images/works/'.$wrkpic_name)){

      $i = 1;

      while(file_exists('images/works/'.$i."_".$wrkpic_name)){

        $i++;

      }

      $wrkpic_name = $i."_".$wrkpic_name;

    }



    if(file_exists('images/afterwrk/'.$aftrpic_name)){

      $i = 1;

      while(file_exists('images/afterwrk/'.$i."_".$aftrpic_name)){

        $i++;

      }

      $aftrpic_name = $i."_".$aftrpic_name;

    }



    if(file_exists('images/labourpics/'.$lbrpic_name)){

      $i = 1;

      while(file_exists('images/labourpics/'.$i."_".$lbrpic_name)){

        $i++;

      }

      $lbrpic_name = $i."_".$lbrpic_name;

    }



    if(file_exists('images/fuelpics/'.$fuelpic_name)){

      $i = 1;

      while(file_exists('images/fuelpics/'.$i."_".$fuelpic_name)){

        $i++;

      }

      $fuelpic_name = $i."_".$fuelpic_name;

    }



    if (move_uploaded_file($sitepic_tmpname, 'images/sites/'.$sitepic_name) && move_uploaded_file($befrpic_tmpname, 'images/beforewrk/'.$befrpic_name) && move_uploaded_file($wrkpic_tmpname, 'images/works/'.$wrkpic_name) && move_uploaded_file($aftrpic_tmpname, 'images/afterwrk/'.$aftrpic_name)) {





      move_uploaded_file($lbrpic_tmpname, 'images/labourpics/'.$lbrpic_name);

      move_uploaded_file($fuelpic_tmpname, 'images/fuelpics/'.$fuelpic_name);



      $insquery = "INSERT INTO `main_sitereports` (`unique_id`, `complaint_id`, `complaint_by`, `ticket_number`, `empid`, `empfname`, `costcent`, `sid`, `did`, `bid`, `gpid`, `vid`, `geoloc`, `geotime`, `sitereachtime`, `lstloc`, `comptime`, `discvr`, `wrntclm`, `nowrntclm`, `dmgmatloc`, `lbrexp`, `fuelexp`, `otherexp`, `otherexpdtls`, `sitepic`, `befrpic`, `wrkpic`, `aftrpic`, `lbrpic`, `fuelpic`, `wrkdtls`, `cuscntct`, `created_on`, `complaint_status`, `status`) VALUES ('$unique_id', '$id', '$complaint_by' , '$ticket_number', '$empid', '$empfname', '$costcent', '$sid', '$did', '$bid', '$gpid', '$vid', '$geoloc', '$geotime', '$sitereachtime', '$lstloc', '$comptime', '$discvr', '$wrntclm', '$nowrntclm', '$dmgmatloc', '$lbrexp', '$fuelexp', '$otherexp', '$otherexpdtls', '$sitepic_name', '$befrpic_name', '$wrkpic_name', '$aftrpic_name', '$lbrpic_name', '$fuelpic_name', '$wrkdtls', '$cuscntct', '$created_on', '$complaint_status', '1')";



      $sql = mysqli_query($con, $insquery);



      // File upload configuration

      $targetDir = "images/otherpics/";

      $allowTypes = array('jpg','png','jpeg','gif','jfif');

      

      $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = '';

      if(!empty(array_filter($_FILES['othrpics']['name']))){

        foreach($_FILES['othrpics']['name'] as $key=>$val){

          // File upload path

          $fileName = basename($_FILES['othrpics']['name'][$key]);



          $i = 0;

          while(file_exists('images/otherpics/'.$fileName)) {

            $i++;

            $fileName = $i."_".$fileName;

          }

      

          $targetFilePath = $targetDir . $fileName;

          // Check whether file type is valid

          $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);

          

          if(in_array($fileType, $allowTypes)){

            // Upload file to server

            if(move_uploaded_file($_FILES["othrpics"]["tmp_name"][$key], $targetFilePath)){

              $insertValuesSQL = $fileName;

            }

            else {

              $errorUpload .= $_FILES['othrpics']['name'][$key].', ';

            }

          }

          else {

            $errorUploadType .= $_FILES['othrpics']['name'][$key].', ';

          }

          

          if(!empty($insertValuesSQL)){

            $insertValuesSQL = trim($insertValuesSQL,',');

            // Insert image file name into database

            $insert = mysqli_query($con,"INSERT INTO main_sitereports_otherpics (unique_id,ticket_number,othrpics,created_on,status) VALUES ('$unique_id','$ticket_number','$insertValuesSQL','$created_on','1')");

            if($insert){

              $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';

              $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';

              $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;

              $statusMsg = "Files are uploaded successfully.".$errorMsg;

            }

            else {

              $statusMsg = "Sorry, there was an error uploading your file.";

            }

          }

        } 

      }



      if ($sql) {



        $num_results = count($_POST['prblm']);



        for($i = 0; $i < $num_results; $i++) {

          $prblm = $_POST['prblm'][$i];

          $actiontkn = $_POST['actiontkn'][$i];

          

          $inquery = "INSERT INTO `main_problems` (`prblm`, `actiontkn`, `unique_id`, `created_on`, `status`) VALUES ('$prblm', '$actiontkn', '$unique_id', '$created_on', '1')";



          $newsql = mysqli_query($con, $inquery);

        }

        

        if (isset($_POST['matcheck']) && $_POST['matcheck'] == 'check') {

          $numresults = count($_POST['materials']);



          for($j = 0; $j < $numresults; $j++) {

            $materials = $_POST['materials'][$j];

            $matslno = $_POST['matslno'][$j];

            

            $query = "INSERT INTO `fin_materials_replaced` (`materials`, `matslno`, `unique_id`, `created_on`, `status`) VALUES ('$materials', '$matslno', '$unique_id', '$created_on', '1')";



            $que = mysqli_query($con, $query);

          }

        }        



        $up="UPDATE `main_complaints` SET `complaint_status`='$complaint_status' WHERE `id`=".$id;



        $upsql = mysqli_query($con , $up);

        if($upsql) {

          $msg = "<p style='color:#1578a5;'><strong>Report submitted & Complaint status updated successfully</strong></p>";

          $history="-2";

        }

      }



      else {

        $msg = "<p style='color:#1578a5;'><strong>Report can't be submitted</strong></p>";

      }
       echo '<script>location.href="mycomplaints.php"</script>';


    }



    else {

      $msg = "<p style='color:#1578a5;'><strong>Your Report Has Already Been Submitted</strong></p>";

    }

   }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Add Site Report : Suryam Group</title>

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
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
             <?php if(isset($_GET['sub_proj'])==$sub_proj) {?> 

 <script>
  // Form Validation
  $(document).ready(function(){
    
    $("#usrsbmt").click(function(){
      
      var geoloc = $("#geoloc").val();
      var geotime = $("#geotime").val();
      var sitereachtime = $("#sitereachtime").val();
      var lstloc = $("#lstloc").val();
      var comptime = $("#comptime").val();
      var discvr = $("#discvr").val();
      var prblm = $("#prblm").val();
      var actiontkn = $("#actiontkn").val();
      var materials = $("#materials").val();
      var matslno = $("#matslno").val();
      var wrntclm = $("#wrntclm").val();
      // var nowrntclm = $("#nowrntclm").val();
      var dmgmatloc = $("#dmgmatloc").val();
      var lbrexp = $("#lbrexp").val();
      var fuelexp = $("#fuelexp").val();
      var otherexp = $("#otherexp").val();
      var otherexpdtls = $("#otherexpdtls").val();
      var sitepic = $("#sitepic").val();
      var befrpic = $("#befrpic").val();
      var wrkpic = $("#wrkpic").val();
      var aftrpic = $("#aftrpic").val();
      var lbrpic = $("#lbrpic").val();
      var fuelpic = $("#fuelpic").val();
      var othrpics = $("#othrpics").val();
      var wrkdtls = $("#wrkdtls").val();
      // var cuscntct = $("#cuscntct").val();
      var complaint_status = $("#complaint_status").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( geoloc ==''){

        $('#geoloc').css("border","2px solid #ec1313");
        alert("Provide the location where you started your work");
        $('#geoloc').focus();
        return false;
      }

      else if( geotime ==''){
        $('#geoloc').css("border","1px solid #D3D3D3");

        $('#geotime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you started your journey");
        $('#geotime').focus();
        return false;
      }

      else if( sitereachtime ==''){
        $('#geoloc, #geotime').css("border","1px solid #D3D3D3");

        $('#sitereachtime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you started your work at the site");
        $('#sitereachtime').focus();
        return false;
      }

      else if( lstloc ==''){
        $('#geoloc, #geotime, #sitereachtime').css("border","1px solid #D3D3D3");

        $('#lstloc').css("border","2px solid #ec1313");
        alert("Provide the last location where you finished your work at the end of the day");
        $('#lstloc').focus();
        return false;
      }

      else if( comptime ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc').css("border","1px solid #D3D3D3");

        $('#comptime').css("border","2px solid #ec1313");
        alert("Provide the exact time when you finished your work today");
        $('#comptime').focus();
        return false;
      }

      else if( discvr ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime').css("border","1px solid #D3D3D3");

        $('#discvr').css("border","2px solid #ec1313");
        alert("Provide the total distance you covered today");
        $('#discvr').focus();
        return false;
      }
      // else if( lbrexp ==''){
      //   $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc').css("border","1px solid #D3D3D3");

      //   $('#lbrexp').css("border","2px solid #ec1313");
      //   alert("Provide total labour expenses");
      //   $('#lbrexp').focus();
      //   return false;
      // }

      // else if (!lbrexp.match(numbers)) {
      //   $('#lbrexp').css("border","2px solid #ec1313");
      //   alert("Provide the labour amount in numbers");
      //   $('#lbrexp').focus();
      //   return false;
      // }

      // else if( fuelexp == ''){  
      //   $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp').css("border","1px solid #D3D3D3");

      //   $('#fuelexp').css("border","2px solid #ec1313");
      //   alert("Provide total fuel expenses");
      //   $('#fuelexp').focus();
      //   return false;
      // }

      // else if (!fuelexp.match(numbers)) {
      //   $('#fuelexp').css("border","2px solid #ec1313");
      //   alert("Provide the fuel amount in numbers");
      //   $('#fuelexp').focus();
      //   return false;
      // }

      // else if( otherexp == ''){  
      //   $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp').css("border","1px solid #D3D3D3");

      //   $('#otherexp').css("border","2px solid #ec1313");
      //   alert("Provide other expenses in total");
      //   $('#otherexp').focus();
      //   return false;
      // }

      // else if (!otherexp.match(numbers)) {
      //   $('#otherexp').css("border","2px solid #ec1313");
      //   alert("Provide other total amount in numbers");
      //   $('#otherexp').focus();
      //   return false;
      // }

      // else if( otherexpdtls == ''){  
      //   $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp').css("border","1px solid #D3D3D3");

      //   $('#otherexpdtls').css("border","2px solid #ec1313");
      //   alert("Mention other expenses briefly");
      //   $('#otherexpdtls').focus();
      //   return false;
      // }

      else if( sitepic ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls').css("border","1px solid #D3D3D3");

        $('#sitepic').css("border","2px solid #ec1313");
        alert("Provide a photo of the site/location");
        $('#sitepic').focus();
        return false;
      }

      else if( befrpic ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic').css("border","1px solid #D3D3D3");

        $('#befrpic').css("border","2px solid #ec1313");
        alert("Provide a photo of the material before repairing");
        $('#befrpic').focus();
        return false;
      }

      

      else if( wrkpic == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic').css("border","1px solid #D3D3D3");

        $('#wrkpic').css("border","2px solid #ec1313");
        alert("Provide a pic during work time");
        $('#wrkpic').focus();
        return false;
      }

     
      else if( aftrpic == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic, #wrkpic').css("border","1px solid #D3D3D3");

        $('#aftrpic').css("border","2px solid #ec1313");
        alert("Provide a photo after repairing the material or installing the new material");
        $('#aftrpic').focus();
        return false;
      }

      

      else if( wrkdtls == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic, #wrkpic, #aftrpic').css("border","1px solid #D3D3D3");

        $('#wrkdtls').css("border","2px solid #ec1313");
        alert("Briefly describe your today's work details");
        $('#wrkdtls').focus();
        return false;
      }


      else if( complaint_status == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #dmgmatloc, #lbrexp, #fuelexp, #otherexp, #otherexpdtls,  #sitepic, #befrpic, #wrkpic, #aftrpic, #wrkdtls, #cuscntct').css("border","1px solid #D3D3D3");

        $('#complaint_status').css("border","2px solid #ec1313");
        alert("Select the status of the complaint by the end of the day");
        $('#complaint_status').focus();
        return false;
      }

      else {
        return true;
      }

    });
  });

</script>
<script>
    $(document).ready(function() {
        $("#godown").change(function() { 
          var gdwn_id = $(this).val();
          if(gdwn_id != "") {
            $.ajax({
              url:"get_materials.php",
              data:{godown_id:gdwn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                   $("#materials").html(resp);
              }
            });
          }
          else {
        $("#materials").html("<option value=''>Select A Godown First</option>");
      }
        });
    });
</script>
<script>
    $(document).ready(function() {
    $("#materials").change(function() { 
        var materials = $(this).val();
        if(materials != "") {
            $.ajax({
                url: "get_lpp.php",
                data: { materials: materials },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    // Use .val() to set the value of input field
                    $("#lpp").val(resp);
                }
            });
        }
    });
});

</script>
<script>
  $(document).ready(function() {
    $("#sid").change(function() { 
      var state_id = $(this).val();
      if(state_id != "") {
        $.ajax({
          url:"district.php",
          data:{sid:state_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#did").html(resp);
          }
        });
      } else {
        $("#did").html("<option value=''>Select A State First</option>");
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#did").change(function() { 
      var district_id = $(this).val();
      if(district_id != "") {
        $.ajax({
          url:"block.php",
          data:{did:district_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#bid").html(resp);
          }
        });
      } else {
        $("#bid").html("<option value=''>Select A District First</option>");
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#bid").change(function() { 
      var block_id = $(this).val();
      if(block_id != "") {
        $.ajax({
          url:"gp.php",
          data:{bid:block_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#gpid").html(resp);
          }
        });
      } else {
        $("#gpid").html("<option value=''>Select A Block First</option>");
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#gpid").change(function() { 
      var gp_id = $(this).val();
      if(gp_id != "") {
        $.ajax({
          url:"village.php",
          data:{gpid:gp_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#vid").html(resp);
          }
        });
      } else {
        $("#vid").html("<option value=''>Select A Gram Panchayat First</option>");
      }
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addProblem"); //Fields wrapper
    var add_button      = $(".AddPrblm"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"> <label for="prblm">Problem</label><textarea name="prblm[]" id="prblm" class="form-control" rows="3" placeholder="Problem faced during work" style="resize: none;" ></textarea></div></div><div class="col-lg-6"><div class="form-group"> <label for="actiontkn">Action Taken</label><textarea name="actiontkn[]" id="actiontkn" class="form-control" rows="3" placeholder="Actions taken for the problem" style="resize: none;" ></textarea></div></div><label>Action</label><br><button class="btn btn-danger remove_problem" style="margin-top:5px;">Remove</button></div>'); //add input box
      }
    });

    $(wrapper).on("click",".remove_problem", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function() {
    var maxfields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addMaterial"); //Fields wrapper
    var addbtn      = $(".Add"); //Add button ID
   
    var i = 1; //initlal text box count
    var z = 2;
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
                   // var item = i;

        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-2"><div class="form-group"><label for="organisation">Select Organisation</label><select class="form-control" name="organisation[]" id="organisation'+i+'" data-id="'+i+'" ><option value="<?=$orgId?>"><?=$orgName?></option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="godown">Select Godown</label><select class="form-control" name="godown[]" id="godown'+i+'" data-id="'+i+'" ><option value="">------ SELECT ------</option><?php $qry = "SELECT * FROM prj_inventory WHERE status = '1' "; $fqry = mysqli_query($con, $qry); while ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->id . '">' . $getqry->inventory_name .'</option>'; }?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="materials">Select Material</label><select class="form-control" name="materials[]" id="materials'+i+'" data-id="'+i+'" ><option value="">------ No Data ------</option></select></div></div><div class="col-lg-1"><div class="form-group"><label for="qty">LPP</label><input type="text" name="lpp[]" id="lpp'+i+'" data-id="'+i+'" placeholder="lpp" autocomplete="off" readonly class="form-control" value=""></div></div><div class="col-lg-1"><div class="form-group"><label for="qty">Use</label><input type="number" name="matslno[]" id="qty'+i+'" data-id="'+i+'" class="form-control" placeholder="Enter Required Quantity" > </div></div><div class="col-lg-1"><div class="form-group"><label for="qty">Damage</label><input type="number" name="damage[]" id="qty_d'+i+'" data-id="'+i+'" class="form-control" placeholder="Enter Required Quantity" > </div></div><div class="col-lg-1"><div class="form-group"><label for="qty">Theft</label><input type="number" name="theft[]" id="qty_t'+i+'" data-id="'+i+'" class="form-control" placeholder="Enter Required Quantity" > </div></div><label>Action</label><br><button class="btn btn-danger remove_material">Remove</button></div>'); //add input box

      }
     // $('#Add').on('click',function() {

        $("#godown"+z).change(function() { 
                
           var dataId = $(this).attr("data-id");
           var gdwn_id = $("#godown"+dataId).val();
          //var gdwn_id = $(this).val();

          if(gdwn_id != "") {

            $.ajax({
                                     

              url:"get_materials.php",
              data:{godown_id:gdwn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                   $("#materials"+dataId).html(resp);
              }
            });
          }
          else {
        $("#materials"+dataId).html("<option value=''>Select A Godown First</option>");
      }
        });
    $("#materials"+z).change(function() { 
      var dataIde = $(this).attr("data-id");
      var materials = $("#materials"+dataIde).val();
        // var materials = $(this).val();
        if(materials != "") {
            $.ajax({
                url: "get_lpp.php",
                data: { materials: materials },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    // Use .val() to set the value of input field
                    $("#lpp"+dataIde).val(resp);
                }
            });
        }
    });


     z++;
    });

    $(wrapper).on("click",".remove_material", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); i--;
    });
  });


</script>
<script type="text/javascript">
$(document).ready(function(){
$(".details").hide();
  $("#btndlt").click(function(){
    $(".details").toggle();
  });
});
</script>
<script type="text/javascript">
$(document).ready(function(){
$(".addbtndlts").hide();
  $("#btndlts").click(function(){
    $(".addbtndlts").toggle();
  });
});
</script>
<script type="text/javascript">
  $(function () {
    $("#matcheck").click(function () {
      if ($(this).is(":checked")) {
        $(".addMaterial").show();

        $("#materials").removeAttr("disabled");
        $("#matslno").removeAttr("disabled");
        $("#add").removeAttr("disabled");
        $("#materials").focus();
      }
      else {
         $(".addMaterial").hide();

        $("#materials").attr("disabled", "disabled");
        $("#matslno").attr("disabled", "disabled");
        $("#add").attr("disabled", "disabled");
        $("#materials").val("");
        $("#matslno").val("");
        $("#materials").removeAttr("style");
        $("#matslno").removeAttr("style");
       // $("#delete").trigger( "click" ); 
        $('.newMaterial').css('display','none');

      }
    });
  });
</script>
<!-- <script type="text/javascript">
  $(function () {
    $("#procheck").click(function () {
      if ($(this).is(":checked")) {
        $(".addProblem").show();
      }
      else {
         $(".addProblem").hide();
      }
    });
  });
</script> -->
<script type="text/javascript">
$(document).ready(function(){
$(".statusdetails").hide();
  $("#stacheck").click(function(){
    $(".statusdetails").toggle();
  });
});
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("input[name='wrntclm']").change(function(){
      if($(this).val()=="No"){
        $("#nowrntclm").attr("required",true);
        $("#displayreason").show();
      }
      else {
        $("#displayreason").hide();
         $("#nowrntclm").removeAttr("required");
      }
      });
  });
</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("input[name='storlclm']").change(function(){
      if($(this).val()=="Yes"){
        $("#dmgmatloc").attr("required",true);
        $("#displaysloc").show();
      }
      else {
        $("#displaysloc").hide();
        $("#dmgmatloc").removeAttr("required");

      }
      });
  });
</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("input[name='procheck']").change(function(){
      if($(this).val()=="Yes"){
        $("#prblm").attr("required",true);
        $("#actiontkn").attr("required",true);

        $(".addProblem").show();
      }
      else {
        $(".addProblem").hide();
        $("#actiontkn").removeAttr("required");
        $("#prblm").removeAttr("required");

      }
      });
  });
</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("input[name='matcheck']").change(function(){
      if($(this).val()=="Yes"){
        $("#organisation").attr("required",true);
        $("#godown").attr("required",true);
        $("#materials").attr("required",true);
        $("#qty").attr("required",true);
        $(".addMaterials").show();
      }
      else {
        $(".addMaterials").hide();
        $("#organisation").removeAttr("required");
        $("#godown").removeAttr("required");
        $("#materials").removeAttr("required");
        $("#qty").removeAttr("required");

      }
      });
  });
</script>
<script>
   $(function () {
      $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({
          format:'DD-MM-YYYY LT',
           
        });      
  });
</script>
<?php } else { ?>
  <script>

  // Form Validation

  $(document).ready(function(){

    

    $("#usersbmt").click(function(){

      

      var geoloc = $("#geoloc").val();

      var geotime = $("#geotime").val();

      var sitereachtime = $("#sitereachtime").val();

      var lstloc = $("#lstloc").val();

      var comptime = $("#comptime").val();

      var discvr = $("#discvr").val();

      var prblm = $("#prblm").val();

      var actiontkn = $("#actiontkn").val();

      var materials = $("#materials").val();

      var matslno = $("#matslno").val();

      var wrntclm = $("#wrntclm").val();

      var nowrntclm = $("#nowrntclm").val();

      var dmgmatloc = $("#dmgmatloc").val();

      var lbrexp = $("#lbrexp").val();

      var fuelexp = $("#fuelexp").val();

      var otherexp = $("#otherexp").val();

      var otherexpdtls = $("#otherexpdtls").val();

      var sitepic = $("#sitepic").val();

      var befrpic = $("#befrpic").val();

      var wrkpic = $("#wrkpic").val();

      var aftrpic = $("#aftrpic").val();

      var lbrpic = $("#lbrpic").val();

      var fuelpic = $("#fuelpic").val();

      var othrpics = $("#othrpics").val();

      var wrkdtls = $("#wrkdtls").val();

      var cuscntct = $("#cuscntct").val();

      var complaint_status = $("#complaint_status").val();



      // Checking for Blank Fields.

      var numbers = /^[0-9]+\.?[0-9]*$/;



      if( geoloc ==''){



        $('#geoloc').css("border","2px solid #ec1313");

        alert("Provide the location where you started your work");

        $('#geoloc').focus();

        return false;

      }



      else if( geotime ==''){

        $('#geoloc').css("border","1px solid #D3D3D3");



        $('#geotime').css("border","2px solid #ec1313");

        alert("Provide the exact time when you started your journey");

        $('#geotime').focus();

        return false;

      }



      else if( sitereachtime ==''){

        $('#geoloc, #geotime').css("border","1px solid #D3D3D3");



        $('#sitereachtime').css("border","2px solid #ec1313");

        alert("Provide the exact time when you started your work at the site");

        $('#sitereachtime').focus();

        return false;

      }



      else if( lstloc ==''){

        $('#geoloc, #geotime, #sitereachtime').css("border","1px solid #D3D3D3");



        $('#lstloc').css("border","2px solid #ec1313");

        alert("Provide the last location where you finished your work at the end of the day");

        $('#lstloc').focus();

        return false;

      }



      else if( comptime ==''){

        $('#geoloc, #geotime, #sitereachtime, #lstloc').css("border","1px solid #D3D3D3");



        $('#comptime').css("border","2px solid #ec1313");

        alert("Provide the exact time when you finished your work today");

        $('#comptime').focus();

        return false;

      }



      else if( discvr ==''){

        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime').css("border","1px solid #D3D3D3");



        $('#discvr').css("border","2px solid #ec1313");

        alert("Provide the total distance you covered today");

        $('#discvr').focus();

        return false;

      }



      else if( prblm ==''){

        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr').css("border","1px solid #D3D3D3");



        $('#prblm').css("border","2px solid #ec1313");

        alert("Mention the problems you faced today during your work");

        $('#prblm').focus();

        return false;

      }



      else if( actiontkn ==''){

        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm').css("border","1px solid #D3D3D3");



        $('#actiontkn').css("border","2px solid #ec1313");

        alert("Describe what are the actions you took for the respected problem");

        $('#actiontkn').focus();

        return false;

      }



      // else if( materials ==''){

      //   $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn').css("border","1px solid #D3D3D3");



      //   $('#materials').css("border","2px solid #ec1313");

      //   alert("Select the material you replaced during your work");

      //   $('#materials').focus();

      //   return false;

      // }



      // else if( matslno ==''){

      //   $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials').css("border","1px solid #D3D3D3");



      //   $('#matslno').css("border","2px solid #ec1313");

      //   alert("Provide the Serial Number of the respected material you replaced");

      //   $('#matslno').focus();

      //   return false;

      // }



      else if( ( form.wrntclm[0].checked == false ) && ( form.wrntclm[1].checked == false ) ){

        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #matslno').css("border","1px solid #D3D3D3");



        $('#wrntclm').css("border","2px solid #ec1313");

        alert("Please choose the warrenty claim field: Yes or No");

        return false;

      }



      // else if( nowrntclm ==''){

      //   $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm').css("border","1px solid #D3D3D3");



      //   $('#nowrntclm').css("border","2px solid #ec1313");

      //   alert("Mention the reason why the warrenty of the material was not claimeds");

      //   $('#nowrntclm').focus();

      //   return false;

      // }



      else if( dmgmatloc ==''){

        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm').css("border","1px solid #D3D3D3");



        $('#dmgmatloc').css("border","2px solid #ec1313");

        alert("Provide the location where you kept the damaged material");

        $('#dmgmatloc').focus();

        return false;

      }



      else if( lbrexp ==''){

        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm').css("border","1px solid #D3D3D3");



        $('#lbrexp').css("border","2px solid #ec1313");

        alert("Provide total labour expenses");

        $('#lbrexp').focus();

        return false;

      }



      else if (!lbrexp.match(numbers)) {

        $('#lbrexp').css("border","2px solid #ec1313");

        alert("Provide the labour amount in numbers");

        $('#lbrexp').focus();

        return false;

      }



      else if( fuelexp == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp').css("border","1px solid #D3D3D3");
        $('#fuelexp').css("border","2px solid #ec1313");
        alert("Provide total fuel expenses");
        $('#fuelexp').focus();
        return false;
      }
  else if (!fuelexp.match(numbers)) {
        $('#fuelexp').css("border","2px solid #ec1313");
        alert("Provide the fuel amount in numbers");
        $('#fuelexp').focus();
        return false;
      }
  else if( otherexp == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp').css("border","1px solid #D3D3D3");
        $('#otherexp').css("border","2px solid #ec1313");
        alert("Provide other expenses in total");
        $('#otherexp').focus();
        return false;
      }
   else if (!otherexp.match(numbers)) {
        $('#otherexp').css("border","2px solid #ec1313");
        alert("Provide other total amount in numbers");
        $('#otherexp').focus();
        return false;
      }
    else if( otherexpdtls == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp').css("border","1px solid #D3D3D3");
        $('#otherexpdtls').css("border","2px solid #ec1313");
        alert("Mention other expenses briefly");
        $('#otherexpdtls').focus();
        return false;
      }
     else if( sitepic ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls').css("border","1px solid #D3D3D3");
        $('#sitepic').css("border","2px solid #ec1313");
        alert("Provide a photo of the site/location");
        $('#sitepic').focus();
        return false;
      }
      else if( befrpic ==''){
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic').css("border","1px solid #D3D3D3");
        $('#befrpic').css("border","2px solid #ec1313");
        alert("Provide a photo of the material before repairing");
        $('#befrpic').focus();
        return false;
      }
      else if( wrkpic == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic').css("border","1px solid #D3D3D3");
        $('#wrkpic').css("border","2px solid #ec1313");
        alert("Provide a pic during work time");
        $('#wrkpic').focus();
        return false;
      }
      else if ( parseFloat($("#wrkpic")[0].files[0].size / 1024).toFixed(2) > 1024 ) {
        alert('During Work/Repair Photo size must be less than 1MB.');
        return false;
      }
 else if( aftrpic == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic, #wrkpic').css("border","1px solid #D3D3D3");
        $('#aftrpic').css("border","2px solid #ec1313");
        alert("Provide a photo after repairing the material or installing the new material");
        $('#aftrpic').focus();
        return false;
      }
 else if ((lbrpic != '') && (parseFloat($("#lbrpic")[0].files[0].size / 1024).toFixed(2) > 1024) ) {
        alert('All Labours Photo size must be less than 1MB.');
        $('#lbrpic').focus();
        return false;
      }
      else if ( (fuelpic != '') && (parseFloat($("#fuelpic")[0].files[0].size / 1024).toFixed(2) > 1024) ) {
        alert('Fuel Expenses Photo size must be less than 1MB.');
        $('#fuelpic').focus();
        return false;
      }
    else if( wrkdtls == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic, #wrkpic, #aftrpic').css("border","1px solid #D3D3D3");
        $('#wrkdtls').css("border","2px solid #ec1313");
        alert("Briefly describe your today's work details");
        $('#wrkdtls').focus();
        return false;
      }
      else if( cuscntct == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls, #sitepic, #befrpic, #wrkpic, #aftrpic, #wrkdtls').css("border","1px solid #D3D3D3");
        $('#cuscntct').css("border","2px solid #ec1313");
        alert("Provide Customer's contact number");
        $('#cuscntct').focus();
        return false;
      }
      else if( complaint_status == ''){  
        $('#geoloc, #geotime, #sitereachtime, #lstloc, #comptime, #discvr, #prblm, #actiontkn, #materials, #wrntclm, #nowrntclm, #lbrexp, #fuelexp, #otherexp, #otherexpdtls,  #sitepic, #befrpic, #wrkpic, #aftrpic, #wrkdtls, #cuscntct').css("border","1px solid #D3D3D3");
        $('#complaint_status').css("border","2px solid #ec1313");
        alert("Select the status of the complaint by the end of the day");
        $('#complaint_status').focus();
        return false;
      }
      else {
        return true;
      }
    });
  });
</script>
<script>

  $(document).ready(function() {

    $("#sid").change(function() { 

      var state_id = $(this).val();

      if(state_id != "") {

        $.ajax({

          url:"district.php",

          data:{sid:state_id},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $("#did").html(resp);

          }

        });

      } else {

        $("#did").html("<option value=''>Select A State First</option>");

      }

    });

  });

</script>

<script>

  $(document).ready(function() {

    $("#did").change(function() { 

      var district_id = $(this).val();

      if(district_id != "") {

        $.ajax({

          url:"block.php",

          data:{did:district_id},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $("#bid").html(resp);

          }

        });

      } else {

        $("#bid").html("<option value=''>Select A District First</option>");

      }

    });

  });

</script>

<script>

  $(document).ready(function() {

    $("#bid").change(function() { 

      var block_id = $(this).val();

      if(block_id != "") {

        $.ajax({

          url:"gp.php",

          data:{bid:block_id},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $("#gpid").html(resp);

          }

        });

      } else {

        $("#gpid").html("<option value=''>Select A Block First</option>");

      }

    });

  });

</script>

<script>

  $(document).ready(function() {

    $("#gpid").change(function() { 

      var gp_id = $(this).val();

      if(gp_id != "") {

        $.ajax({

          url:"village.php",

          data:{gpid:gp_id},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $("#vid").html(resp);

          }

        });

      } else {

        $("#vid").html("<option value=''>Select A Gram Panchayat First</option>");

      }

    });

  });

</script>



<script type="text/javascript">

  $(document).ready(function() {

    var max_fields      = 10; //Maximum input boxes allowed

    var wrapper         = $(".addProblem"); //Fields wrapper

    var add_button      = $(".AddPrblm"); //Add button ID

   

    var x = 1; //initlal text box count

    $(add_button).click(function(e){ //on add input button click

      e.preventDefault();

      if(x < max_fields){ //max input box allowed

        x++; //text box increment

    

        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"> <label for="prblm">Problem</label><textarea name="prblm[]" id="prblm" class="form-control" rows="3" placeholder="Problem faced during work" style="resize: none;" ></textarea></div></div><div class="col-lg-6"><div class="form-group"> <label for="actiontkn">Action Taken</label><textarea name="actiontkn[]" id="actiontkn" class="form-control" rows="3" placeholder="Actions taken for the problem" style="resize: none;" ></textarea></div></div><label>Action</label><br><button class="btn btn-danger remove_problem" style="margin-top:5px;">Remove</button></div>'); //add input box

      }

    });



    $(wrapper).on("click",".remove_problem", function(e){ //user click on remove text

        e.preventDefault(); 

    $(this).parent('#append').remove(); x--;

    });

  });

</script>



<script type="text/javascript">

  $(document).ready(function() {

    var maxfields      = 10; //Maximum input boxes allowed

    var wrapper         = $(".addMaterial"); //Fields wrapper

    var addbtn      = $(".Add"); //Add button ID

   

    var i = 1; //initlal text box count

    $(addbtn).click(function(e){ //on add input button click

      e.preventDefault();

      if(i < maxfields){ //max input box allowed

        i++; //text box increment

    

        $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"><label for="materials">Select Material</label><select class="form-control" name="materials[]" id="materials" ><option value="">------ SELECT ------</option><?php $qry = "SELECT * FROM `prj_material` where `status`='1' ORDER BY `id`"; $fqry = mysqli_query($con, $qry); while ($getqry = mysqli_fetch_object($fqry)) { echo '<option value="'. $getqry->material_name . '">' . $getqry->material_name .'</option>'; }?></select></div></div><div class="col-lg-5"><div class="form-group"><label for="matslno">Material Serial No.</label><input type="text" class="form-control" name="matslno[]" id="matslno" autocomplete="off" ></div></div><label>Action</label><br><button class="btn btn-danger remove_material">Remove</button></div>'); //add input box



      }

    });



    $(wrapper).on("click",".remove_material", function(e){ //user click on remove text

        e.preventDefault(); 

    $(this).parent('#append').remove(); i--;

    });

  });

</script>



<script type="text/javascript">

  $(function () {

    $("#matcheck").click(function () {

      if ($(this).is(":checked")) {

        $("#materials").removeAttr("disabled");

        $("#matslno").removeAttr("disabled");

        $("#add").removeAttr("disabled");

        $("#materials").focus();

      }

      else {

        $("#materials").attr("disabled", "disabled");

        $("#matslno").attr("disabled", "disabled");

        $("#add").attr("disabled", "disabled");

        $("#materials").val("");

        $("#matslno").val("");

        $("#materials").removeAttr("style");

        $("#matslno").removeAttr("style");

       // $("#delete").trigger( "click" ); 

        $('.newMaterial').css('display','none');



      }

    });

  });

</script>



<script type="text/javascript">

  $(document).ready(function(){

    $("input[type='radio']").change(function(){

      if($(this).val()=="No"){

        $("#displayreason").show();

      }

      else {

        $("#displayreason").hide();

      }

      });

  });

</script>



<script>

   $(function () {

      $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({

          format:'DD-MM-YYYY LT',

           

        });      

  });

</script>
<?php } ?>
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
                    <h3 class="page-header" style="font-weight: bolder; color: #7c8788;">Add Site Report For Complaint Ticket Number: <?php echo $fetch->ticket_number; ?></h3>
                </div>
                <!-- /.col-lg-12 -->
              </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                <span style="float:right;">
                  <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-danger btn-xs" style="font-weight: bold;">Back</button>
                </span>
                <?php if(isset($statusMsg)) { echo "<i style=color:#33D15B;>".$statusMsg."</i>"; } ?>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
              
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
             <?php if(isset($_GET['sub_proj'])==$sub_proj) {?> 
          <legend><h5><b style="color: #ce2727;">Projects & Site Details You Are Working Under:<input type="checkbox" name="btndlt" id="btndlt"></b> </h5></legend>
              <div class="details" >

            <!-- START OF WORKING-PROJECT -->
            <fieldset style="margin-left: 10px;">
              <!-- <legend><h5><b style="color: #ce2727;">Project & Subproject Details:</b> </h5></legend> -->
               <div class="col-lg-12">
                <div class="col-lg-6">
                  <div class="form-group">
                      <label for="costcent">Project Name</label>
                      <select name="costcent" id="costcent" class="form-control" readonly >
                        <option value="<?php echo $fetch->costcent; ?>"><?php echo $fetch->pname; ?></option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                      <label for="costcent">SubProject Name</label>
                      <select name="sub_proj" id="sub_proj" class="form-control" readonly>
                        <option value="<?php echo $fetch->sub_proj; ?>"><?php echo $fetch->spname; ?></option>
                      </select>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="sname">State</label>
                      <select name="sid" id="sid" class="form-control" required readonly>
                        <option value="<?php echo $fetch->sid; ?>"><?php echo $fetch->sname; ?></option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="dname">District</label>
                      <select name="did" id="did" class="form-control" required readonly>
                        <option value="<?php echo $fetch->did; ?>"><?php echo $fetch->distname; ?></option>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="bname">Block</label>
                      <select name="bid" id="bid" class="form-control" required readonly>
                        <option value="<?php echo $fetch->bid; ?>"><?php echo $fetch->blockname; ?></option>
                      </select>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="gpname">Gram Panchayat</label>
                    <select name="gpid" id="gpid" class="form-control" required readonly>
                      <option value="<?php echo $fetch->gpid; ?>"><?php echo $fetch->gpname; ?></option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="vname">Village</label>
                    <select name="vid" id="vid" class="form-control" required readonly>
                      <option value="<?php echo $fetch->vid; ?>"><?php echo $fetch->villagename; ?></option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="hname">Habitat</label>
                    <select name="hid" id="hid" class="form-control" required readonly>
                      <option value="<?php echo $fetch->hid; ?>"><?php if(isset($fetch1->habitatname)){ echo $fetch1->habitatname; }else { echo $fetch->hid; } ?></option>
                    </select>
                  </div>
                </div>
              </div>
            </fieldset>
          </div>
            <!-- END OF SITE-DETAILS -->

            <!-- START OF WORK-DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #ce2727;">Work Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="geoloc">Journey Started From</label>
                    <input type="text" name="geoloc" id="geoloc" class="form-control" placeholder="Location" autocomplete="off">
                  </div>  
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="geotime">Starting Time With Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type='text' class="form-control" name="geotime" id="geotime" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>  
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="sitereachtime">Reached Site At</label>
                    <div class='input-group date' id='datetimepicker2'>
                      <input type='text' class="form-control" name="sitereachtime" id="sitereachtime" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="lstloc">Last Location</label>
                    <input type="text" name="lstloc" id="lstloc" class="form-control" placeholder="Last Worked Place" autocomplete="off">
                  </div>  
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="comptime">Closure/Completion Time</label>
                    <div class='input-group date' id='datetimepicker3'>
                      <input type='text' class="form-control" name="comptime" id="comptime" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>  
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="discvr">Distance Covered</label>
                    <div class="input-group">
                      <input type="number" name="discvr" id="discvr" class="form-control" placeholder="in kms" autocomplete="off">
                      <span class="input-group-addon"><b>KMs</b></span>
                    </div>
                  </div>  
                </div>
              </div>
 <!-- START OF WORK DETAILS IN BRIEF -->

            <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Work Details In Brief:<input type="checkbox" name="btndlts" id="btndlts"></b></h6></legend>
                 <div class="addbtndlts" style="display: none;">
                    <div class="col-lg-12">
                      <div class="col-lg-8">
                        <div class="form-group">
                          <label for="wrkdtls">Work Details In Brief</label>
                          <textarea class="form-control" rows="3" name="wrkdtls" id="wrkdtls" style="resize: none;" placeholder="Describe your today's work in details"></textarea>
                        </div>
                      </div>
                      <!-- <div class="col-lg-4">
                        <div class="form-group">
                          <label for="cuscntct">Customer's Contact Number</label>
                          <input type="text" name="cuscntct" id="cuscntct" class="form-control" autocomplete="off">
                        </div>
                      </div>  -->
                    </div>
                  </div>
                  </fieldset>
                </div>
              </div>
     <!-- END OF WORK DETAILS IN BRIEF -->
              <!-- START OF ADD-PROBLEM -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Problems Faced During Work <label for="procheck">Click On Yes If Any Problem Faced During Work</label>
                        <input type="radio" name="procheck" id="procheck" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="procheck" id="procheck" value="No"> No</b></b></h6></legend>
                    <div class="addProblem" style="display: none;">
                      <div class="col-lg-12">
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="prblm">Problem</label>
                            <textarea name="prblm[]" id="prblm" class="form-control" rows="3" placeholder="Problem faced during work" style="resize: none;"></textarea>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label for="actiontkn">Action Taken</label>
                            <textarea name="actiontkn[]" id="actiontkn" class="form-control" rows="3" placeholder="Actions taken for the problem" style="resize: none;"></textarea>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add More Issues</label>
                            <div id="AddPrblm">
                              <button class="btn btn-primary AddPrblm" id="addprblm">Add</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
              </div>
              <!-- END OF ADD-PROBLEM -->
            

              

              <!-- START OF EXPENSES -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                  <legend><h6><b style="color: #ce2727;">Expenses Made:</b></h6></legend>
                  <div class="col-lg-12">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="lbrexp">Labour Expenses</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="lbrexp" id="lbrexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                          <label for="lbrpic">Photo With All Labours</label>
                          <input type="file" name="lbrpic" id="lbrpic" class="form-control">
                        </div>
                      </div>
                   </div>
                  <div class="col-lg-12">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="fuelexp">Fuel Expenses</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="fuelexp" id="fuelexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                          <label for="fuelpic">Photo Proof of Fuel Expenses</label>
                          <input type="file" name="fuelpic" id="fuelpic" class="form-control">
                        </div>
                      </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label for="otherexp">Other Expenses</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="otherexp" id="otherexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                          <label for="othrpics">Photo Proofs of Other Expenses</label>
                          <input type="file" name="othrpics" id="othrpics" class="form-control">
                        </div>
                      </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="otherexpdtls">Mention Briefly About Other Expenses</label>
                        <textarea class="form-control" rows="3" name="otherexpdtls" id="otherexpdtls" style="resize: none;" placeholder="Mention in details about the other expenses"></textarea>
                      </div>
                    </div>
                  </div>
                </fieldset>
                </div>
              </div>
              <!-- END OF EXPENSES -->

              <!-- PHOTOS GALLERY -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Photos Gallery:</b><small style="color: #ce2727; padding-left: 20px; font-weight: bolder; font-size: 11px;">(*The size of every photo should be less than 1 MB)</small></h6></legend>                    
                    <div class="col-lg-12">
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="sitepic">Site Photo</label>
                          <input type="file" name="sitepic" id="sitepic" class="form-control">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="befrpic">Before Repair Photo</label>
                          <input type="file" name="befrpic" id="befrpic" class="form-control">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="wrkpic">Photo During Work/Repair</label>
                          <input type="file" name="wrkpic" id="wrkpic" class="form-control">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="aftrpic">After Repair Photo</label>
                          <input type="file" name="aftrpic" id="aftrpic" class="form-control">
                        </div>
                      </div>
                    </div>
                
                  </fieldset>
                </div>
              </div>
              <!-- END OF PHOTOS GALLERY -->

              <!-- PHOTOS GALLERY -->
              
              <!-- END OF PHOTOS GALLERY -->
            </fieldset>
            <!-- END OF WORK-DETAILS -->

            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #ce2727;">Current Status:</b></h5></legend>

              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="complaint_status">Complaint Status By The End Of The Day</label>
                  <select class="form-control" name="complaint_status" id="complaint_status">
                      <?php
                        $sql = mysqli_query($con, "SELECT * FROM mstr_status where  id=2||id=3|| id=4||id=5 ||id=8");
                        while ($result = mysqli_fetch_object($sql)) {
                      ?>
                      <option value="<?php echo $result->id; ?>"><?php echo $result->sname; ?></option>
                      <?php } ?>
                    </select>
                </div>
              </div>
            </div>
            </fieldset>
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #ce2727;">Closure Status:Click on the checkbox If the Work Status is Completed Or Closed<input type="checkbox" name="stacheck" id="stacheck" value="check"></b></h5></legend>
            <div class="statusdetails" >
<!-- START OF MATERIAL-REPLACEMENT -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Material Replaced ?<label for="matcheck">Check If Any Materials Replaced</label>
                          <!-- <input type="checkbox" name="matcheck" id="matcheck" value="check"> -->
                        <input type="radio" name="matcheck" id="matcheck" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="matcheck" id="matcheck" value="No"> No</b></h6></legend>
                    <div class="addMaterials" style="display: none;">
                        
                        <input type="hidden" name="prj_id" value="<?=$prj_id?>" />
                        <input type="hidden" name="subPrj_id" value="<?=$_GET['sub_proj']?>" />
                        <?php
                             $prj_qry = "SELECT * FROM `prj_project` WHERE `id`='".$prj_id."'";
                             $prj_qry_result = mysqli_query($con, $prj_qry);
                             while ($row = mysqli_fetch_assoc($prj_qry_result)) {
                                $prj_org = $row['ptype_org'];
                             }
                              $subprj_query = "SELECT * FROM `prj_organisation` WHERE `id` ='$prj_org'"; 
                               $subprj_result = mysqli_query($con, $subprj_query);
                                while ($row = mysqli_fetch_assoc($subprj_result)) {
                                   $orgId = $row['id'] ;
                                   $orgName = $row['organisation'];
                                }
                        ?>
                        
                        <div class="addMaterial" style="display: none;">
                          <div class="col-lg-12">
                            <div class="col-lg-2">
                              <div class="form-group">
                                <label for="organisation">Select Organisation</label>
                                <select name="organisation[]" id="organisation" class="form-control">
                                    <option value='<?=$orgId?>'><?=$orgName?></option>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-2">
                              <div class="form-group">
                                <label for="godown">Select Godown</label>
                                <select name="godown[]" id="godown" class="form-control">
                  <option value="">Select Godown</option>
                  <?php
                    $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                    
                      while ($rorg = mysqli_fetch_object($qryorg)) { 
                        echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                      }
                  ?>
                </select>
                              </div>
                            </div>
                            <div class="col-lg-2">
                              <div class="form-group">
                                <label for="materials">Select Material</label>
                                <select name="materials[]" id="materials" class="form-control">
                                   <option value="">---No Data---</option>
                  
                              </select>
                              </div>
                            </div>
                                <div class="col-lg-1">
                      <div class="form-group">
                       <label for="qty">LPP</label>
                       <input type="text" name="lpp[]" id="lpp" placeholder="lpp" autocomplete="off" readonly class="form-control" value="">
                      </div>
                     </div>
                     <div class="col-lg-1">
                      <div class="form-group">
                       <label for="qty">Use</label>
                        <input type="number" name="matslno[]" id="qty" class="form-control" placeholder="Enter Required Quantity" >
                      </div>
                     </div>
                     <div class="col-lg-1">
                      <div class="form-group">
                       <label for="qty">Damage</label>
                        <input type="number" name="damage[]" id="qty_d" class="form-control" placeholder="Enter Required Quantity" >
                      </div>
                     </div>
                     <div class="col-lg-1">
                      <div class="form-group">
                       <label for="qty">Theft</label>
                        <input type="number" name="theft[]" id="qty_t" class="form-control" placeholder="Enter Required Quantity" >
                      </div>
                     </div>
                            <div class="col-lg-2">
                              <div class="form-group">
                                <label>Add More Material</label>
                                <div id="Add">
                                  <a href="javascript:void(0)" class="btn btn-primary Add" id="Add">Add</a>
                                </div>
                              </div>
                            </div>
                          </div>
                    </div>
              
              <!-- END OF MATERIAL-REPLACEMENT -->

              <!-- START OF MATERIAL-WARRENTY-STATUS -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Material Warranty Status :: <label for="wrntclm">Material Warranty Claimed Or Not?</label>
                          <input type="radio" name="wrntclm" id="wrntclm" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="wrntclm" id="wrntclm" value="No"> No</b></h6></legend>
                    <div class="col-lg-12">
                      <div class="col-lg-10" id="displayreason" style="display: none;">
                        <div class="form-group">
                          <label for="nowrntclm">If No, Mention Why?</label>
                          <textarea name="nowrntclm" id="nowrntclm" class="form-control" rows="2" placeholder="Mention properly why the material warrenty was not claimed" style="resize: none;"></textarea>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
              </div>
              <!-- END OF MATERIAL-WARRENTY-STATUS -->

              <!-- START OF DAMAGED-MATERIAL-STORAGE -->
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <fieldset>
                    <legend><h6><b style="color: #ce2727;">Damaged Material Storage:: <label for="storlclm">Storage Location Used Or Not?</label>
                          <input type="radio" name="storlclm" id="storlclm" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="storlclm" id="storlclm" value="No"> No</b></h6></legend>
                    <div class="col-lg-12">
                      <div class="col-lg-6" id="displaysloc" style="display: none;">
                        <div class="form-group">
                          <label for="dmgmatloc">Storage Location Of The Damaged Material</label>
                          <select name="dmgmatloc" id="dmgmatloc" class="form-control">
                  <option value="">Select Godown</option>
                  <?php
                    $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                    
                      while ($rorg = mysqli_fetch_object($qryorg)) { 
                        echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                      }
                  ?>
                          </select>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
              </div>
            </div>
          </fieldset>
         </div>
       </div>
     </fieldset>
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
              <!-- END OF DAMAGED-MATERIAL-STORAGE -->
            <div class="col-lg-12">
               <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD REPORT" class="btn btn-success mr-2" style="float:right;">
            </div>                   
                    
          
        <?php }
        else{ ?>
          
            <!-- START OF WORKING-PROJECT -->

            <fieldset style="margin-left: 10px;">

              <legend><h5><b style="color: #ce2727;">Project You Are Working Under:</b></h5></legend>

              <div class="col-lg-12">

                <div class="col-lg-6">

                  <div class="form-group">

                      <label for="costcent">Cost Center</label>

                      <select name="costcent" id="costcent" class="form-control">

                        <option value="<?php echo $fetch->pid; ?>"><?php echo $fetch->pname; ?></option>

                      </select>

                  </div>

                </div>

              </div>

            </fieldset>

            <!-- END OF WORKING-PROJECT -->



            <!-- START OF SITE-DETAILS -->

            <fieldset style="margin-left: 10px;">

              <legend><h5><b style="color: #ce2727;">Site Details:</b></h5></legend>

              <div class="col-lg-12">

                <div class="col-lg-4">

                  <div class="form-group">

                      <label for="sname">State</label>

                      <select name="sid" id="sid" class="form-control" >

                        <option value="<?php echo $fetch->sid; ?>"><?php echo $fetch->sname; ?></option>

                      </select>

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                      <label for="dname">District</label>

                      <select name="did" id="did" class="form-control" >

                        <option value="<?php echo $fetch->did; ?>"><?php echo $fetch->distname; ?></option>

                      </select>

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                      <label for="bname">Block</label>

                      <select name="bid" id="bid" class="form-control" >

                        <option value="<?php echo $fetch->bid; ?>"><?php echo $fetch->blockname; ?></option>

                      </select>

                  </div>

                </div>

              </div>

              <div class="col-lg-12">

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="gpname">Gram Panchayat</label>

                    <select name="gpid" id="gpid" class="form-control" >

                      <option value="<?php echo $fetch->gpid; ?>"><?php echo $fetch->gpname; ?></option>

                    </select>

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="vname">Village</label>

                    <select name="vid" id="vid" class="form-control" >

                      <option value="<?php echo $fetch->vid; ?>"><?php echo $fetch->villagename; ?></option>

                    </select>

                  </div>

                </div>

              </div>

            </fieldset>

            <!-- END OF SITE-DETAILS -->



            <!-- START OF WORK-DETAILS -->

            <fieldset style="margin-left: 10px;">

              <legend><h5><b style="color: #ce2727;">Work Details:</b></h5></legend>

              <div class="col-lg-12">

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="geoloc">Journey Started From</label>

                    <input type="text" name="geoloc" id="geoloc" class="form-control" placeholder="Location" autocomplete="off">

                  </div>  

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="geotime">Starting Time With Date</label>

                    <div class='input-group date' id='datetimepicker1'>

                      <input type='text' class="form-control" name="geotime" id="geotime" autocomplete="off">

                      <span class="input-group-addon">

                        <span class="glyphicon glyphicon-calendar"></span>

                      </span>

                    </div>

                  </div>

                </div>  

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="sitereachtime">Reached Site At</label>

                    <div class='input-group date' id='datetimepicker2'>

                      <input type='text' class="form-control" name="sitereachtime" id="sitereachtime" autocomplete="off">

                      <span class="input-group-addon">

                        <span class="glyphicon glyphicon-calendar"></span>

                      </span>

                    </div>

                  </div>

                </div>

              </div>

              <div class="col-lg-12">

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="lstloc">Last Location</label>

                    <input type="text" name="lstloc" id="lstloc" class="form-control" placeholder="Last Worked Place" autocomplete="off">

                  </div>  

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="comptime">Closure/Completion Time</label>

                    <div class='input-group date' id='datetimepicker3'>

                      <input type='text' class="form-control" name="comptime" id="comptime" autocomplete="off">

                      <span class="input-group-addon">

                        <span class="glyphicon glyphicon-calendar"></span>

                      </span>

                    </div>

                  </div>  

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="discvr">Distance Covered</label>

                    <div class="input-group">

                      <input type="text" name="discvr" id="discvr" class="form-control" placeholder="in kms" autocomplete="off">

                      <span class="input-group-addon"><b>KMs</b></span>

                    </div>

                  </div>  

                </div>

              </div>



              <!-- START OF ADD-PROBLEM -->

              <div class="col-lg-12">

                <div class="col-lg-12">

                  <fieldset>

                    <legend><h6><b style="color: #ce2727;">Problems Faced During Work</b></h6></legend>

                    <div class="addProblem">

                      <div class="col-lg-12">

                        <div class="col-lg-4">

                          <div class="form-group">

                            <label for="prblm">Problem</label>

                            <textarea name="prblm[]" id="prblm" class="form-control" rows="3" placeholder="Problem faced during work" style="resize: none;"></textarea>

                          </div>

                        </div>

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label for="actiontkn">Action Taken</label>

                            <textarea name="actiontkn[]" id="actiontkn" class="form-control" rows="3" placeholder="Actions taken for the problem" style="resize: none;"></textarea>

                          </div>

                        </div>

                        <div class="col-lg-2">

                          <div class="form-group">

                            <label>Add More Issues</label>

                            <div id="AddPrblm">

                              <button class="btn btn-primary AddPrblm" id="addprblm">Add</button>

                            </div>

                          </div>

                        </div>

                      </div>

                    </div>



                  </fieldset>

                </div>

              </div>

              <!-- END OF ADD-PROBLEM -->         



              <!-- START OF MATERIAL-REPLACEMENT -->

              <div class="col-lg-12">

                <div class="col-lg-12">

                  <fieldset>

                    <legend><h6><b style="color: #ce2727;">Material Replaced ?</b></h6></legend>

                    <div class="col-lg-12">

                      <div class="col-lg-3">

                        <div class="form-group">

                          <label for="matcheck">Check If Any Materials Replaced</label><br>

                          <input type="checkbox" name="matcheck" id="matcheck" value="check">

                        </div>

                      </div>

                      <div class="col-lg-9">

                        <div class="addMaterial">

                          <div class="col-lg-12">

                            <div class="col-lg-4">

                              <div class="form-group">

                                <label for="materials">Select Material</label>

                                <select class="form-control" name="materials[]" id="materials" disabled="disabled">

                                  <option value="">------ SELECT ------</option>

                                  <?php



                                    $qry = "SELECT * FROM `prj_material` where `status`='1' ORDER BY `id`";

                                    $fqry = mysqli_query($con, $qry);



                                    while ($getqry = mysqli_fetch_object($fqry)) {

                                      echo '<option value="'. $getqry->material_name . '">' . $getqry->material_name .'</option>';

                                    }

                                  ?>

                                </select>

                              </div>

                            </div>

                            <div class="col-lg-5">

                              <div class="form-group">

                                <label for="matslno">Material Serial No.</label>

                                <input type="text" class="form-control" name="matslno[]" id="matslno" disabled="disabled" autocomplete="off">

                              </div>

                            </div>

                            <div class="col-lg-3">

                              <div class="form-group">

                                <label>Add More Material</label>

                                <div id="Add">

                                  <a href="javascript:void(0)" class="btn btn-primary Add" id="add" disabled="disabled">Add</a>

                                </div>

                              </div>

                            </div>

                          </div>

                        </div>

                      </div>

                    </div>

                  </fieldset>

                </div>

              </div>

              <!-- END OF MATERIAL-REPLACEMENT -->



              <!-- START OF MATERIAL-WARRENTY-STATUS -->

              <div class="col-lg-12">

                <div class="col-lg-12">

                  <fieldset>

                    <legend><h6><b style="color: #ce2727;">Material Warranty Status</b></h6></legend>

                    <div class="col-lg-12">

                      <div class="col-lg-3">

                        <div class="form-group">

                          <label for="wrntclm">Material Warranty Claimed Or Not?</label><br>

                          <input type="radio" name="wrntclm" id="wrntclm" value="Yes"> Yes &nbsp; &nbsp;

                          <input type="radio" name="wrntclm" id="wrntclm" value="No"> No

                        </div>

                      </div>

                      <div class="col-lg-9" id="displayreason" style="display: none;">

                        <div class="form-group">

                          <label for="nowrntclm">If No, Mention Why?</label>

                          <textarea name="nowrntclm" id="nowrntclm" class="form-control" rows="2" placeholder="Mention properly why the material warrenty was not claimed" style="resize: none;" ></textarea>

                        </div>

                      </div>

                    </div>

                  </fieldset>

                </div>

              </div>

              <!-- END OF MATERIAL-WARRENTY-STATUS -->



              <!-- START OF DAMAGED-MATERIAL-STORAGE -->

              <div class="col-lg-12">

                <div class="col-lg-12">

                  <fieldset>

                    <legend><h6><b style="color: #ce2727;">Damaged Material Storage</b></h6></legend>

                    <div class="col-lg-12">

                      <div class="col-lg-6">

                        <div class="form-group">

                          <label for="dmgmatloc">Storage Location Of The Damaged Material</label>

                          <input type="text" name="dmgmatloc" id="dmgmatloc" class="form-control" placeholder=" Location where the damaged material has been kept" autocomplete="off">

                        </div>

                      </div>

                    </div>

                  </fieldset>

                </div>

              </div>

              <!-- END OF DAMAGED-MATERIAL-STORAGE -->



              <!-- START OF EXPENSES -->

              <div class="col-lg-12">

                <div class="col-lg-12">

                  <fieldset>

                  <legend><h6><b style="color: #ce2727;">Expenses Made:</b></h6></legend>

                  <div class="col-lg-12">

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="lbrexp">Labour Expenses</label>

                        <div class="input-group">

                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                          <input type="text" name="lbrexp" id="lbrexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off">

                        </div>

                      </div>

                    </div>

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="fuelexp">Fuel Expenses</label>

                        <div class="input-group">

                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                          <input type="text" name="fuelexp" id="fuelexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off">

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="col-lg-12">

                    <div class="col-lg-5">

                      <div class="form-group">

                        <label for="otherexp">Other Expenses</label>

                        <div class="input-group">

                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                          <input type="text" name="otherexp" id="otherexp" class="form-control" onkeypress="return validateNumber(event);" placeholder="9699.99" autocomplete="off">

                        </div>

                      </div>

                    </div>

                    <div class="col-lg-7">

                      <div class="form-group">

                        <label for="otherexpdtls">Mention Briefly About Other Expenses</label>

                        <textarea class="form-control" rows="3" name="otherexpdtls" id="otherexpdtls" style="resize: none;" placeholder="Mention in details about the other expenses"></textarea>

                      </div>

                    </div>

                  </div>

                </fieldset>

                </div>

              </div>

              <!-- END OF EXPENSES -->



              <!-- PHOTOS GALLERY -->

              <div class="col-lg-12">

                <div class="col-lg-12">

                  <fieldset>

                    <legend><h6><b style="color: #ce2727;">Photos Gallery:</b><small style="color: red; padding-left: 20px; font-weight: bolder; font-size: 11px;">(*The size of every photo should be less than 1 MB)</small></h6></legend>                    

                    <div class="col-lg-12">

                      <div class="col-lg-3">

                        <div class="form-group">

                          <label for="sitepic">Site Photo</label>

                          <input type="file" name="sitepic" id="sitepic" class="form-control">

                        </div>

                      </div>

                      <div class="col-lg-3">

                        <div class="form-group">

                          <label for="befrpic">Before Repair Photo</label>

                          <input type="file" name="befrpic" id="befrpic" class="form-control">

                        </div>

                      </div>

                      <div class="col-lg-3">

                        <div class="form-group">

                          <label for="wrkpic">Photo During Work/Repair</label>

                          <input type="file" name="wrkpic" id="wrkpic" class="form-control">

                        </div>

                      </div>

                      <div class="col-lg-3">

                        <div class="form-group">

                          <label for="aftrpic">After Repair Photo</label>

                          <input type="file" name="aftrpic" id="aftrpic" class="form-control">

                        </div>

                      </div>

                    </div>

                    <div class="col-lg-12">

                      <div class="col-lg-4">

                        <div class="form-group">

                          <label for="lbrpic">Photo With All Labours</label>

                          <input type="file" name="lbrpic" id="lbrpic" class="form-control">

                        </div>

                      </div>

                      <div class="col-lg-4">

                        <div class="form-group">

                          <label for="fuelpic">Photo Proof of Fuel Expenses</label>

                          <input type="file" name="fuelpic" id="fuelpic" class="form-control">

                        </div>

                      </div>

                      <div class="col-lg-4">

                        <div class="form-group">

                          <label for="othrpics">Photo Proofs of Other Expenses</label>

                          <input type="file" name="othrpics[]" id="othrpics" class="form-control">

                        </div>

                      </div>

                    </div>

                  </fieldset>

                </div>

              </div>

              <!-- END OF PHOTOS GALLERY -->



              <!-- PHOTOS GALLERY -->

              <div class="col-lg-12">

                <div class="col-lg-12">

                  <fieldset>

                    <legend><h6><b style="color: #ce2727;">Others:</b></h6></legend>

                    <div class="col-lg-12">

                      <div class="col-lg-8">

                        <div class="form-group">

                          <label for="wrkdtls">Work Details In Brief</label>

                          <textarea class="form-control" rows="3" name="wrkdtls" id="wrkdtls" style="resize: none;" placeholder="Describe your today's work in details"></textarea>

                        </div>

                      </div>

                      <div class="col-lg-4">

                        <div class="form-group">

                          <label for="cuscntct">Customer's Contact Number</label>

                          <input type="text" name="cuscntct" id="cuscntct" class="form-control" autocomplete="off">

                        </div>

                      </div> 

                    </div>

                  </fieldset>

                </div>

              </div>

              <!-- END OF PHOTOS GALLERY -->

            </fieldset>

            <!-- END OF WORK-DETAILS -->



            <fieldset style="margin-left: 10px;">

              <legend><h5><b style="color: #ce2727;">Complaint Status:</b></h5></legend>

              <div class="col-lg-12">

                <div class="col-lg-6">

                  <div class="form-group">

                    <label for="complaint_status">Complaint Status By The End Of The Day</label>

                    <select class="form-control" name="complaint_status" id="complaint_status">

                      <?php

                        $sql = mysqli_query($con, "SELECT * FROM mstr_status");

                        while ($result = mysqli_fetch_object($sql)) {

                      ?>

                      <option value="<?php echo $result->id; ?>"><?php echo $result->sname; ?></option>

                      <?php } ?>

                    </select>

                </div>

              </div>

            </fieldset>



            <div class="col-lg-12">

               <input type="submit" name="usersbmt" id="usersbmt" value="ADD REPORT" class="btn btn-success mr-2" style="float:right;">

            </div>                   

                    
              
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
          </form>
        <?php } ?>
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
