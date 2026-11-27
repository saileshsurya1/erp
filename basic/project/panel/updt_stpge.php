<?php require_once('../../auth.php'); ?>
  <?php require_once('../../config.php'); 
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $actionType = isset($_POST['actionType']) ? $_POST['actionType'] : '';
  $stoppageName = $_POST["stoppageName"];
  $stoppageLat = $_POST["stoppageLat"];
  $stoppageLng = $_POST["stoppageLng"];
  $UserId = $_POST["UserId"];
  $year= $_POST["year"];
  if (!empty($_POST["stoppageAtt"])) {
      $imgid= $_POST["imgid"];
      $stoppageAtt = $_POST["stoppageAtt"];
      $fullPath = "../../site_user_pic/" . $stoppageAtt;
  } else {
       $imgid= '';
      $fullPath = null;
    //   echo "Image field cannot be blank.";
    //   exit;
  }
  $stoppageType = !empty($_POST["stoppageType"]) ? $_POST["stoppageType"] : (isset($_POST["stoppageTypep"]) ? $_POST["stoppageTypep"] : null);
  $stoppagePurpose = !empty($_POST["stoppagePurpose"]) ? $_POST["stoppagePurpose"] : (isset($_POST["stoppagePurposep"]) ? $_POST["stoppagePurposep"] : null);
  $stoppagePur = !empty($_POST["stoppagePur"]) ? $_POST["stoppagePur"] : (isset($_POST["stoppagePurp"]) ? $_POST["stoppagePurp"] : null);
  $stoppageCat = !empty($_POST["stoppageCat"]) ? $_POST["stoppageCat"] : (isset($_POST["stoppageCatp"]) ? $_POST["stoppageCatp"] : null);
  $UpdateUPStoppage = $_POST["id"];
  $UpdateUPStoppageunpl = $_POST["unid"];
  $UpdateUPStoppageall = $_POST["unallid"];
  $CreatedBy = $_SESSION['ERP_SESS_ID'];
  $CreatedAt = date('Y-m-d H:i:sa');
  if ($actionType === 'update') {
          // Handle update action
  if ($stoppageType == "Official") {
      $sql = "INSERT INTO `api_sur_upstoppage`(`upstoppage_name`, `emp_id`, `upstoppage_purpose`, `upstoppage_lat`, `upstoppage_lng`, `upstoppage_createdby`, `upstoppage_createdat`, `stoppagePur`, `stoppageCat`) 
              VALUES ('$stoppageName', '$UserId', '$stoppagePurpose', '$stoppageLat', '$stoppageLng', '$CreatedBy', '$CreatedAt', '$stoppagePur', '$stoppageCat')";
      $stmt = mysqli_query($con, $sql);
  }

  $sql2 = "INSERT INTO `dpr_all_stoppage`(`upstoppage_name`, `emp_id`,`dpr_status`,`dpr_date`, `upstoppage_purpose`, `upstoppage_lat`, `upstoppage_lng`, `upstoppage_createdby`, `upstoppage_createdat`, `stoppagePur`, `stoppageCat`, `stoppageAtt`,`imgid`) 
           VALUES ('$stoppageName', '$UserId','4','$year', '$stoppagePurpose', '$stoppageLat', '$stoppageLng', '$CreatedBy', '$CreatedAt', '$stoppagePur', '$stoppageCat', '$fullPath','$imgid')";
  $stmt2 = mysqli_query($con, $sql2);

  $sql1 = "UPDATE `api_user_location` SET `identified_stopage`='$stoppageName', `stopage_type`='$stoppageType', `stopage_purpose`='$stoppagePurpose', `stoppagePur`='$stoppagePur', `stoppageCat`='$stoppageCat', `stopage_stat`= 1 WHERE `id` = '$UpdateUPStoppage'";
  $stmt1 = mysqli_query($con, $sql1);
  }
   elseif ($actionType === 'edit') {
          // Handle edit action
    if ($stoppageType == "Official") {
        $sql = "UPDATE `api_sur_upstoppage`  SET `upstoppage_name` = '$stoppageName',`emp_id` = '$UserId',`upstoppage_purpose` = '$stoppagePurpose',`upstoppage_lat` = '$stoppageLat',`upstoppage_lng` = '$stoppageLng',`upstoppage_createdby` = '$CreatedBy',`upstoppage_createdat` = '$CreatedAt',`stoppagePur` = '$stoppagePur',  `stoppageCat` = '$stoppageCat'WHERE `upstoppage_id` = '$UpdateUPStoppageunpl'";
      $stmt = mysqli_query($con, $sql);
  }
  $sql2 = "UPDATE `dpr_all_stoppage` 
          SET `upstoppage_name` = '$stoppageName', 
              `emp_id` = '$UserId', 
              `dpr_date`='$year',
              `upstoppage_purpose` = '$stoppagePurpose', 
              `upstoppage_lat` = '$stoppageLat', 
              `upstoppage_lng` = '$stoppageLng', 
              `upstoppage_createdby` = '$CreatedBy', 
              `upstoppage_createdat` = '$CreatedAt', 
              `stoppagePur` = '$stoppagePur', 
              `stoppageCat` = '$stoppageCat',
              `imgid`='$imgid',
              `stoppageAtt` = CASE 
                                  WHEN '$fullPath' != '' THEN '$fullPath' 
                                  ELSE `stoppageAtt` 
                              END
          WHERE `upstoppage_id` = '$UpdateUPStoppageall'";
  $stmt2 = mysqli_query($con, $sql2);

  $sql1 = "UPDATE `api_user_location` SET `identified_stopage`='$stoppageName', `stopage_type`='$stoppageType', `stopage_purpose`='$stoppagePurpose', `stoppagePur`='$stoppagePur', `stoppageCat`='$stoppageCat', `stopage_stat`= 1 WHERE `id` = '$UpdateUPStoppage'";
  $stmt1 = mysqli_query($con, $sql1);
      }
       }
  ?>
