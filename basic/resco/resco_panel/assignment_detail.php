<?php
  require_once('../../auth.php'); 
  require_once('../../config.php');
  //error_reporting(0);
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php
if(isset($_GET['p_id']))
{
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];
  $bms = $_GET['bms'];
  $unique = $_GET['unique'];
  $today = date("y-m-d");
  $created_by_id = $_SESSION['ERP_SESS_ID'];

  $get_id = mysqli_query($con, "SELECT * FROM `resco_assignment` WHERE `unique_id`='$unique' AND `status`='1' ");
  $ftch_id = mysqli_fetch_object($get_id);


  /**************Add Cleaning / Checkup Assignment************/
  if(isset($_POST['submitnm']))
  {
    $unique_id = $_POST['unique'];
    $cleaning_type = $_POST['project'];
    $periodic_cleaning = $_POST['cleaning'];
    
    if($periodic_cleaning == 'yes')
    {
    
      $person_assigned_cleaning = $_POST['person_assigned'];
      $mode_cleaning = $_POST['mode'];
      if($mode_cleaning =='Manually')
      {
        $initialmonth_cleaning = $_POST['manualy_dt'];
        $date_update = $_POST['comp_date_initial_mnth'];
        //$manualy_dt = $_POST['manualy_dt'];
        $duratn = $_POST['duratn'];
        //$comp_date_initial_mnth = $_POST['comp_date_initial_mnth'];
      }
      else{
        $initialmonth_cleaning = $_POST['initial_month'];
        $date_update = $_POST['comp_date'];
        $duratn = '';
        //$manualy_dt = '';
        //$comp_date_initial_mnth = '';
      }
    }
    else{
      $person_assigned_cleaning = '';
      $mode_cleaning = '';
      $initialmonth_cleaning = '';
      $date_update = '';
    }

    $periodic_checkup = $_POST['cleaning1'];

    if($periodic_checkup == 'yes')
    {
   
      $person_assigned_checkup = $_POST['person_assigned1'];
      $mode_checkup = $_POST['mode1'];
      $initialmonth_checkup = $_POST['initial_month1'];
      $chkup_date_update = $_POST['comp_date_chkup'];

    }
    else{
      $person_assigned_checkup = '';
      $mode_checkup = '';
      $initialmonth_checkup = '';
      $chkup_date_update = '';

    }
    if($periodic_cleaning == 'yes' && $periodic_checkup == 'yes')
    {
      $assign = mysqli_query($con,"INSERT INTO `resco_assignment`(`unique_id`,`project_type`,`periodic_cleaning`,`cleaning_person_assigned`,`mode_cleaning`,`mode_update`,`cleaning_month`,`duratn`,`checkup_cleaning`,`person_assigned`,`mode_checkup`,`mode_update_chkup`,`month_checkup`,`created_by_id`,`status`,`created_on`) VALUES ('$unique_id','$cleaning_type','$periodic_cleaning','$person_assigned_cleaning','$mode_cleaning','$date_update','$initialmonth_cleaning','$duratn','$periodic_checkup','$person_assigned_checkup','$mode_checkup','$chkup_date_update','$initialmonth_checkup','$created_by_id','1','$today')");
      $last_id = mysqli_insert_id($con);
      
      $archive = mysqli_query($con,"INSERT INTO `resco_assign_archive`(`unique_id`,`project_type`,`periodic_cleaning`,`cleaning_person_assigned`,`mode_cleaning`,`cleaning_month`,`duratn`,`checkup_cleaning`,`person_assigned`,`mode_checkup`,`month_checkup`,`status`,`created_on`) VALUES ('$unique_id','$cleaning_type','$periodic_cleaning','$person_assigned_cleaning','$mode_cleaning','$initialmonth_cleaning','$duratn','$periodic_checkup','$person_assigned_checkup','$mode_checkup','$initialmonth_checkup','1','$today')");

      //**************notification cleaning***************//
      $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$person_assigned_cleaning' AND y.status='1' UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$person_assigned_cleaning'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
      $fetchsql=mysqli_fetch_object($getmstrdata);
      $dept_head=$fetchsql->dept_head;
      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;
      $amount = "";
      $created_id= $_SESSION['ERP_SESS_ID'];
      $msg = "New Cleaning Assignment of  ".  $bms . " Unit/BMS is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
      if($dept_head!=""){
        $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Cleaning Assignment","",$amount,$dept_head,$page_url,$created_id);
      }
        $page_url = "resco/resco_panel/cleaning_scedule_my.php";
      
      $apprv_id = "$person_assigned_cleaning";
      // $last_id = mysqli_insert_id($con);
      // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
      //$page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Cleaning Assignment","",$amount,$apprv_id,$page_url,$created_id);

      //**************notification checkup***************//
      $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$person_assigned_checkup' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$person_assigned_checkup'AND y.mstr_ref_id = x.ref_id AND y.status='1')");

      $fetchsql=mysqli_fetch_object($getmstrdata);

      $dept_head=$fetchsql->dept_head;
      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;
      $amount = "";
      $created_id= $_SESSION['ERP_SESS_ID'];
      $msg = "New Checkup Assignment of  ".  $bms . " Unit/BMS is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
      if($dept_head!=""){
        $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
        sendWfnotification($con,$msg,$last_id,"Checkup Assignment","",$amount,$dept_head,$page_url,$created_id);
      }
      
      $page_url = "resco/resco_panel/checkup_scedule_my.php";
      
      $apprv_id = "$person_assigned_checkup";
      
           // $last_id = mysqli_insert_id($con);
           // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
      //$page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Checkup Assignment","",$amount,$apprv_id,$page_url,$created_id);
    }
    else if($periodic_cleaning == 'yes' && $periodic_checkup == 'no')
    {
      $assign = mysqli_query($con,"INSERT INTO `resco_assignment`(`unique_id`,`project_type`,`periodic_cleaning`,`cleaning_person_assigned`,`mode_cleaning`,`mode_update`,`cleaning_month`,`duratn`,`checkup_cleaning`,`created_by_id`,`status`,`created_on`) VALUES ('$unique_id','$cleaning_type','$periodic_cleaning','$person_assigned_cleaning','$mode_cleaning','$date_update','$initialmonth_cleaning','$duratn','$periodic_checkup','$created_by_id','1','$today')");
      $last_id = mysqli_insert_id($con);

      $archive = mysqli_query($con,"INSERT INTO `resco_assign_archive`(`unique_id`,`project_type`,`periodic_cleaning`,`cleaning_person_assigned`,`mode_cleaning`,`cleaning_month`,`duratn`,`checkup_cleaning`,`status`,`created_on`) VALUES ('$unique_id','$cleaning_type','$periodic_cleaning','$person_assigned_cleaning','$mode_cleaning','$initialmonth_cleaning','$duratn','$periodic_checkup','1','$today')");
      //**************notification cleaning***************//
      $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$person_assigned_cleaning' AND y.status='1' UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$person_assigned_cleaning'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
      $fetchsql=mysqli_fetch_object($getmstrdata);
      $dept_head=$fetchsql->dept_head;
      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;
      $amount = "";
      $created_id= $_SESSION['ERP_SESS_ID'];
      $msg = "New Cleaning Assignment of  ".  $bms . " Unit/BMS is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
      if($dept_head!=""){
        $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Cleaning Assignment","",$amount,$dept_head,$page_url,$created_id);
      }
        $page_url = "resco/resco_panel/cleaning_scedule_my.php";
      
      $apprv_id = "$person_assigned_cleaning";
      // $last_id = mysqli_insert_id($con);
      // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
      //$page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Cleaning Assignment","",$amount,$apprv_id,$page_url,$created_id);
    }
    else if($periodic_cleaning == 'no' && $periodic_checkup == 'yes')
    {
      $assign = mysqli_query($con,"INSERT INTO `resco_assignment`(`unique_id`,`project_type`,`periodic_cleaning`,`checkup_cleaning`,`person_assigned`,`mode_checkup`,`mode_update_chkup`,`month_checkup`,`created_by_id`,`status`,`created_on`) VALUES ('$unique_id','$cleaning_type','$periodic_cleaning','$periodic_checkup','$person_assigned_checkup','$mode_checkup','$chkup_date_update','$initialmonth_checkup','$created_by_id','1','$today')");
      $last_id = mysqli_insert_id($con);

      $archive = mysqli_query($con,"INSERT INTO `resco_assign_archive`(`unique_id`,`project_type`,`periodic_cleaning`,`checkup_cleaning`,`person_assigned`,`mode_checkup`,`month_checkup`,`status`,`created_on`) VALUES ('$unique_id','$cleaning_type','$periodic_cleaning','$periodic_checkup','$person_assigned_checkup','$mode_checkup','$initialmonth_checkup','1','$today')");
      //echo "INSERT INTO `resco_assignment`(`unique_id`,`project_type`,`periodic_cleaning`,`checkup_cleaning`,`person_assigned`,`mode_checkup`,`month_checkup`,`status`,`created_on`) VALUES ('$unique','$cleaning_type','$periodic_cleaning','$periodic_checkup','$person_assigned_checkup','$mode_checkup','$initialmonth_checkup','1','$today')";

      //**************notification checkup***************//
      $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$person_assigned_checkup' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$person_assigned_checkup'AND y.mstr_ref_id = x.ref_id AND y.status='1')");

      $fetchsql=mysqli_fetch_object($getmstrdata);

      $dept_head=$fetchsql->dept_head;
      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;
      $amount = "";
      $created_id= $_SESSION['ERP_SESS_ID'];
      $msg = "New Checkup Assignment of  ".  $bms . " Unit/BMS is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
      if($dept_head!=""){
        $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
        sendWfnotification($con,$msg,$last_id,"Checkup Assignment","",$amount,$dept_head,$page_url,$created_id);
      }
      
      $page_url = "resco/resco_panel/checkup_scedule_my.php";
      
      $apprv_id = "$person_assigned_checkup";
      
           // $last_id = mysqli_insert_id($con);
           // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
      //$page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Checkup Assignment","",$amount,$apprv_id,$page_url,$created_id);

    }
    else{
      $assign = mysqli_query($con,"INSERT INTO `resco_assignment`(`unique_id`,`project_type`,`periodic_cleaning`,`checkup_cleaning`) VALUES ('$unique_id','$cleaning_type','$periodic_cleaning','$periodic_checkup',`created_by_id`,'1','$today')");
      $archive = mysqli_query($con,"INSERT INTO `resco_assign_archive`(`unique_id`,`project_type`,`periodic_cleaning`,`checkup_cleaning`) VALUES ('$unique_id','$cleaning_type','$periodic_cleaning','$periodic_checkup','$created_by_id','1','$today')");
    }
    if($assign && $archive)
    {
      $msg="Assignment Added Is Successfully";
      // header("Locaction:assignment_detail.php?msg=$msg&unique=$unique&bms=$bms&sub_id=$sub_id&p_id=$p_id");
    ?>
    <script type="text/javascript">
      setTimeout(function(){location.href="assignment_detail.php?msg=<?php echo $msg ;?>&unique= <?php echo $unique ; ?>&bms=<?php echo $bms ;?>&sub_id=<?php echo $sub_id ;?>&p_id=<?php echo $p_id;?>"} , 3000);
    </script>
    <?php
    }
    else {
      $msgel="Unsuccessfull In Assign...Retry Again";
    }
  }
  /**************Re-Assign Cleaning / Checkup Assignment************/
  if(isset($_POST['update']))
  {
    $cleaning_type = $_POST['project'];
    $periodic_cleaning = $_POST['cleaning'];
    if($periodic_cleaning == 'yes')
    {
      $person_assigned_cleaning = $_POST['person_assigned'];
      $mode_cleaning = $_POST['mode'];
      // $initialmonth_cleaning = $_POST['initial_month'];
      // $date_update = $_POST['comp_date'];
      if($mode_cleaning =='Manually')
      {
        $initialmonth_cleaning = $_POST['manualy_dt'];
        //$date_update = $_POST['comp_date_initial_mnth'];        
        $date_update = $_POST['comp_date'];
        $duratn = $_POST['duratn'];
      }
      else{
        $initialmonth_cleaning = $_POST['initial_month'];
        $date_update = $_POST['comp_date'];
        $duratn = '';
      }
    }
    else{
      $person_assigned_cleaning = '';
      $mode_cleaning = '';
      $initialmonth_cleaning = '';
      $date_update = 0;
    }
    $periodic_checkup = $_POST['cleaning1'];

    if($periodic_checkup == 'yes')
    {
      $person_assigned_checkup = $_POST['person_assigned1'];
      $mode_checkup = $_POST['mode1'];
      $initialmonth_checkup = $_POST['initial_month1'];
      $chkup_date_update = $_POST['comp_date_chkup'];
    }
    else{
      $person_assigned_checkup = '';
      $mode_checkup = '';
      $initialmonth_checkup = '';
      $chkup_date_update = 0;
    }

    if($person_assigned_cleaning != '' && $person_assigned_checkup != '')
    {
      $update = mysqli_query($con,"UPDATE resco_assignment SET periodic_cleaning = 'yes', cleaning_person_assigned = '$person_assigned_cleaning', mode_cleaning = '$mode_cleaning',`mode_update`='$date_update' ,cleaning_month ='$initialmonth_cleaning',duratn = '$duratn', checkup_cleaning = 'yes', person_assigned = '$person_assigned_checkup', mode_checkup = '$mode_checkup',mode_update_chkup ='$chkup_date_update',month_checkup = '$initialmonth_checkup',created_by_id ='$created_by_id' WHERE unique_id ='$unique'");
      $archive = mysqli_query($con,"INSERT INTO `resco_assign_archive`(`unique_id`,`project_type`,`periodic_cleaning`,`cleaning_person_assigned`,`mode_cleaning`,`cleaning_month`,`duratn`,`checkup_cleaning`,`person_assigned`,`mode_checkup`,`month_checkup`,`status`,`created_on`) VALUES ('$unique','$cleaning_type','$periodic_cleaning','$person_assigned_cleaning','$mode_cleaning','$initialmonth_cleaning','$duratn','$periodic_checkup','$person_assigned_checkup','$mode_checkup','$initialmonth_checkup','1','$today')");

      //**************notification cleaning***************//
      $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$person_assigned_cleaning' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$person_assigned_cleaning'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
      $fetchsql=mysqli_fetch_object($getmstrdata);
      $dept_head=$fetchsql->dept_head;
      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;
      $amount = "";
      $created_id= $_SESSION['ERP_SESS_ID'];
      $msg = "Re-Assignment Cleaning Assignment of  ".  $bms . " Unit/BMS is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
      $last_id = $ftch_id->id;
      if($dept_head !=""){
        $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
        sendWfnotification($con,$msg,$last_id,"Re-Assignment Cleaning Assignment","",$amount,$dept_head,$page_url,$created_id);
      }
      $page_url = "resco/resco_panel/cleaning_scedule_my.php";
      $apprv_id = "$person_assigned_cleaning";
      // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
      //$page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Re-Assignment Cleaning Assignment","",$amount,$apprv_id,$page_url,$created_id);

      //**************notification checkup***************//
      $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$person_assigned_checkup' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$person_assigned_checkup'AND y.mstr_ref_id = x.ref_id AND y.status='1')");

      $fetchsql=mysqli_fetch_object($getmstrdata);

      $dept_head=$fetchsql->dept_head;
      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;
      $amount = "";
      $created_id= $_SESSION['ERP_SESS_ID'];
      $msg = "Re-Assignment Checkup Assignment of  ".  $bms . " Unit/BMS is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
      $last_id = $ftch_id->id;
      if($dept_head !=""){
        $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
        sendWfnotification($con,$msg,$last_id,"Re-Assignment Checkup Assignment","",$amount,$dept_head,$page_url,$created_id);
      }
      $page_url = "resco/resco_panel/checkup_scedule_my.php";
      $apprv_id = "$person_assigned_checkup";
      // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
      // $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Re-Assignment Checkup Assignment","",$amount,$apprv_id,$page_url,$created_id);

    }
    else if($person_assigned_cleaning != '' && $person_assigned_checkup == '')
    {
      //echo "3";
      $update = mysqli_query($con,"UPDATE resco_assignment SET periodic_cleaning = 'yes', cleaning_person_assigned = '$person_assigned_cleaning', mode_cleaning = '$mode_cleaning',mode_update ='$date_update' ,cleaning_month ='$initialmonth_cleaning',duratn = '$duratn',created_by_id = '$created_by_id' WHERE unique_id ='$unique'");
      $archive = mysqli_query($con,"INSERT INTO `resco_assign_archive`(`unique_id`,`project_type`,`periodic_cleaning`,`cleaning_person_assigned`,`mode_cleaning`,`cleaning_month`,`duratn`,`checkup_cleaning`,`status`,`created_on`) VALUES ('$unique','$cleaning_type','$periodic_cleaning','$person_assigned_cleaning','$mode_cleaning','$initialmonth_cleaning','$duratn','$periodic_checkup','1','$today')");

      //**************notification cleaning***************//
      $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$person_assigned_cleaning' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$person_assigned_cleaning'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
      $fetchsql=mysqli_fetch_object($getmstrdata);
      $dept_head=$fetchsql->dept_head;
      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;
      $amount = "";
      $created_id= $_SESSION['ERP_SESS_ID'];
      $msg = "Re-Assignment Cleaning Assignment of  ".  $bms . " Unit/BMS is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
      $last_id = $ftch_id->id;
      if($dept_head !=""){
        $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
        sendWfnotification($con,$msg,$last_id,"Re-Assignment Cleaning Assignment","",$amount,$dept_head,$page_url,$created_id);
      }
      $page_url = "resco/resco_panel/cleaning_scedule_my.php";
      $apprv_id = "$person_assigned_cleaning";
      // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
      //$page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Re-Assignment Cleaning Assignment","",$amount,$apprv_id,$page_url,$created_id);
    }
    else if($person_assigned_cleaning == '' && $person_assigned_checkup != '')
    {
      $update = mysqli_query($con,"UPDATE resco_assignment SET checkup_cleaning = 'yes', person_assigned = '$person_assigned_checkup', mode_checkup = '$mode_checkup' ,mode_update_chkup='$chkup_date_update',month_checkup = '$initialmonth_checkup',created_by_id = '$created_by_id'  WHERE unique_id ='$unique'");
      //"UPDATE resco_assignment SET checkup_cleaning = 'yes' , person_assigned = '$person_assigned_checkup', mode_checkup = '$mode_checkup',month_checkup = 'initialmonth_checkup'  WHERE unique_id ='$unique'";
      $archive = mysqli_query($con,"INSERT INTO `resco_assign_archive`(`unique_id`,`project_type`,`periodic_cleaning`,`checkup_cleaning`,`person_assigned`,`mode_checkup`,`month_checkup`,`status`,`created_on`) VALUES ('$unique','$cleaning_type','$periodic_cleaning','$periodic_checkup','$person_assigned_checkup','$mode_checkup','$initialmonth_checkup','1','$today')");
      //**************notification checkup***************//
      $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$person_assigned_checkup' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$person_assigned_checkup'AND y.mstr_ref_id = x.ref_id AND y.status='1')");

      $fetchsql=mysqli_fetch_object($getmstrdata);

      $dept_head=$fetchsql->dept_head;
      $get_prj =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
      $ftch_prj=mysqli_fetch_object($get_prj);
      $prj_name=$ftch_prj->pname;
      $amount = "";
      $created_id= $_SESSION['ERP_SESS_ID'];
      $msg = "Re-Assignment Checkup Assignment of  ".  $bms . " Unit/BMS is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
      $last_id = $ftch_id->id;
      if($dept_head !=""){
        $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
        sendWfnotification($con,$msg,$last_id,"Re-Assignment Checkup Assignment","",$amount,$dept_head,$page_url,$created_id);
      }
      $page_url = "resco/resco_panel/checkup_scedule_my.php";
      $apprv_id = "$person_assigned_checkup";
      // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
      // $page_url = "resco/resco_panel/deetail_listing.php?p_id=$p_id&sub_id=$sub_id";
      sendWfnotification($con,$msg,$last_id,"Re-Assignment Checkup Assignment","",$amount,$apprv_id,$page_url,$created_id);
    }
    if($update && $archive){
      $msg="Assignment Update Is Successfully";
    ?>
      <!-- <script type="text/javascript">
        setTimeout(function(){location.href="assignment_detail.php?msg=<?php //echo $msg ;?>&sub_id=<?php// echo $sub_id ;?>&p_id=<?php// echo $p_id;?>&bms=<?php //echo $bms ;?>&unique=<?php //echo $unique ; ?>"} , 100);
      </script> -->
    <?php
    }
    else {
      $msgel="Unsuccessfull In Update...Retry Again";
    }
  }
  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Maintenance : Suryam Group</title>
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
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" ></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>    
      <!-- // Used For Auto Typing Search-->   
      <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>
      <script type="text/javascript">
        $(document).ready(function () {
          $('#scedule_date').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'
            }
          });
        });
      </script>

      <script>
        $(document).ready(function() {
          $('#maintain_table').DataTable({
              responsive: true,
              pagingType: "full_numbers",
              stateSave: true,
              "bDestroy": true
          });
        });
      </script>
      <script>
        // Form Validation
        $(document).ready(function(){
          $("#submitnm").click(function(){
            var cleaning = $("#cleaning").val(); 
            var person_assigned = $("#person_assigned").val(); 
            var mode = $("#mode").val(); 
            var initial_month = $("#initial_month").val(); 
            var checkup = $("#cleaning1").val();
            var person_assigned1 = $("#person_assigned1").val(); 
            var mode1 = $("#mode1").val(); 
            var initial_month1 = $("#initial_month1").val(); 
            if(cleaning == ' ')
            {
              $('#cleaning').css("border","2px solid #ec1313");
              alert("! Please Select The Periodic Cleaning ");
              $('#cleaning').focus();
              return false;
            }
            if(cleaning == 'yes' && person_assigned==''){
              $('#cleaning').css("border","1px solid #D3D3D3");
              $('#person_assigned').css("border","1px solid #ec1313");
              alert("! Please Select The Assign Person Of Cleaning");
              $('#person_assigned').focus();
              return false;
            }
            if(cleaning == 'yes' && mode==''){
              $('#cleaning,#person_assigned').css("border","1px solid #D3D3D3");
              $('#mode').css("border","1px solid #ec1313");
              alert("! Please Select The Mode Of Cleaning");
              $('#mode').focus();
              return false;
            }
            if(cleaning == 'yes' && initial_month=='' && mode!='Manually'){
              $('#cleaning,#person_assigned,#mode').css("border","1px solid #D3D3D3");
              $('#initial_month').css("border","1px solid #ec1313");
              alert("! Please Provide Date Of Cleaning");
              $('#initial_month').focus();
              return false;
            }
            if( checkup == ' '){
              $('#cleaning,#person_assigned,#mode,#initial_month').css("border","1px solid #D3D3D3");
              $('#cleaning1').css("border","2px solid #ec1313");
              alert("! Please Select The Periodic Checkup");
              $('#cleaning1').focus();
              return false;
            }
            if(checkup == 'yes' && person_assigned1==''){
              $('#cleaning,#person_assigned,#mode,#initial_month,#cleaning1').css("border","1px solid #D3D3D3");
              $('#person_assigned1').css("border","1px solid #ec1313");
              alert("! Please Select The Assign Person Of Checkup");
              $('#person_assigned1').focus();
              return false;
            }
            if(cleaning == 'yes' && mode1==''){
              $('#cleaning,#person_assigned,#mode,#initial_month,#cleaning1,#person_assigned1').css("border","1px solid #D3D3D3");
              $('#mode1').css("border","1px solid #ec1313");
              alert("! Please Select The Mode Of Checkup");
              $('#mode1').focus();
              return false;
            }
            if(cleaning == 'yes' && initial_month1==''){
              $('#cleaning,#person_assigned,#mode,#initial_month,#cleaning1,#person_assigned1,#mode1').css("border","1px solid #D3D3D3");
              //$('#initial_month1').css("border","1px solid #ec1313");
              alert("! Please Provide Date Of Checkup");
              $('#initial_month1').focus();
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
          <?php require_once('../../header.php'); // include Header Portion ?>
          <?php require_once('../../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Assignment</h4>
              <span>
                <button onClick='javascript:location.href="deetail_listing.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
              </span>
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>";} ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
            </div>
            <div class="col-lg-12" style="margin-bottom: 20px;">
              <div class="row">
                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                  <input type="hidden" name="pro_name" id="pro_name" value="<?php echo $p_id; ?>">
                  <input type="hidden" name="subpro_name" id="subpro_name" value="<?php echo $sub_id; ?>">
                  <input type="hidden" name="unique" id="unique" value="<?php echo $unique; ?>">
                  <?php 
                  $up_check = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `unique_id` = '$unique'");
                  if(mysqli_num_rows($up_check)>0)
                  {
                    $up_data = mysqli_fetch_object($up_check);
                  ?>
                    <fieldset>
                      <legend><h5>Cleaning Assignment</h5></legend>
                        <div class="col-lg-8 ">
                          <div class="col-lg-3">
                            <label for="project">Type Of Project:</label>
                            <select name="project" id="project" class="form-control" readonly>
                             <option value="<?php echo  $up_data->project_type;?>" selected=""> <?php echo  $up_data->project_type;?></option>
                            </select>
                          </div>
                          <div class="col-lg-3">
                            <label for="cleaning">Periodically Cleaning Req:</label>
                            <select name="cleaning" id="cleaning" class="form-control" >
                              <option value="<?php echo  $up_data->periodic_cleaning;?>" selected=""> <?php echo  $up_data->periodic_cleaning;?></option>
                              <?php
                              if($up_data->periodic_cleaning == 'no')
                              {
                              ?>
                                <option value="yes">YES</option>
                              <?php } ?>
                            </select>
                          </div>
                          <?php
                          if($up_data->periodic_cleaning == 'yes')
                          { ?>
                            <div class="col-lg-3">
                              <div class="form-group">
                                <label for="person_assigned">Person Assigned</label>
                                <select name="person_assigned" id="person_assigned" class="form-control" readonly>
                                  <?php
                                  $fullname = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$up_data->cleaning_person_assigned'");
                                  $fetch_fullname = mysqli_fetch_object($fullname);
                                  ?>
                                  <option value="<?php echo $fetch_fullname->id ;?>"><?php echo $fetch_fullname->fullname ;?></option>
                                  <?php
                                  $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ";
                                  $efq=mysqli_query($con,$eq); 
                                  while ($egq = mysqli_fetch_object($efq))
                                  {
                                    echo '<option value="'. $egq->id . '">'.$egq->fullname.'</option>';
                                  }
                                  ?>
                                </select>
                                <script type="text/javascript">
                                  $(document).ready(function () {
                                    $('#person_assigned').selectize({
                                    sortField: 'text'
                                    });
                                  });
                                </script>
                              </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                <label for="mode">Mode</label>
                                <select name="mode" id="mode" class="form-control" onchange="change_durtn();">
                                  <option value="<?php echo  $up_data->mode_cleaning;?>" selected=""> <?php echo $clean_mode = $up_data->mode_cleaning;?></option>
                                  <?php
                                  if($clean_mode != 'Daily')
                                  { ?>
                                    <option value="Daily">Daily</option>
                                  <?php
                                  }
                                  if($clean_mode != 'Weekly')
                                  {
                                  ?>
                                    <option value="Weekly">Weekly</option>
                                  <?php
                                  }
                                  if($clean_mode != 'fortnight')
                                  {
                                  ?>
                                    <option value="fortnight">fortnight</option>
                                  <?php
                                  }
                                  if($clean_mode != 'Monthly')
                                  {
                                  ?>
                                    <option value="Monthly">Monthly</option>
                                  <?php
                                  }
                                  if($clean_mode != 'Quaterly')
                                  {
                                  ?>
                                    <option value="Quaterly">Quaterly</option>
                                  <?php
                                  }
                                  if($clean_mode != 'Half Yearly')
                                  {
                                  ?>
                                    <option value="Half Yearly">Half yearly</option>
                                  <?php
                                  }
                                  if($clean_mode != 'Yearly')
                                  {
                                  ?>
                                    <option value="Yearly">Yearly</option>
                                  <?php
                                  } 
                                  if($clean_mode != 'Manually')
                                  {
                                  ?>
                                    <option value="Manually">Manually</option>
                                  <?php
                                  } ?>
                                </select>
                              </div>
                            </div>
                            <!--manual date start--->
                              <div class="col-lg-4 manualy_date">
                                <div class="form-group">
                                  <label for="manualy_dt">Date</label>
                                  <input type="text" name="manualy_dt" id="manualy_dt" class="form-control" value="<?php echo $up_data->cleaning_month; ?>" readonly>
                                </div>
                                <div class="form-group">
                                  <label for="duratn">Duration</label>
                                  <select name="duratn" id="duratn" class="form-control" onchange="change_durtn();">
                                    <!-- <option value="">--SELECT--</option> -->
                                    <option value="<?php echo  $up_data->duratn;?>" selected=""> <?php echo $clean_durtn = $up_data->duratn;?></option>
                                    <?php
                                    if($clean_durtn != '1')
                                    {
                                      ?>
                                      <option value="1">1</option>
                                      <?php
                                    }
                                    if($clean_durtn != '2')
                                    {
                                      ?>
                                      <option value="2">2</option>
                                      <?php
                                    }
                                    if($clean_durtn != '3')
                                    {
                                      ?>
                                      <option value="3">3</option>
                                      <?php
                                    }
                                    if($clean_durtn != '4')
                                    {
                                      ?>
                                      <option value="4">4</option>
                                      <?php
                                    }
                                    if($clean_durtn != '5')
                                    {
                                      ?>
                                      <option value="5">5</option>
                                      <?php
                                    }
                                    if($clean_durtn != '6')
                                    {
                                      ?>
                                      <option value="6">6</option>
                                      <?php
                                    }
                                    if($clean_durtn != '7')
                                    {
                                      ?>
                                      <option value="7">7</option>
                                      <?php
                                    }
                                    if($clean_durtn != '8')
                                    {
                                      ?>
                                      <option value="8">8</option>
                                      <?php
                                    }
                                    if($clean_durtn != '9')
                                    {
                                      ?>
                                      <option value="9">9</option>
                                      <?php
                                    }
                                    if($clean_durtn != '10')
                                    {
                                      ?>
                                      <option value="10">10</option>
                                      <?php
                                    }
                                    if($clean_durtn != '11')
                                    {
                                      ?>
                                      <option value="11">11</option>
                                      <?php
                                    }
                                    if($clean_durtn != '12')
                                    {
                                      ?>
                                      <option value="12">12</option>
                                      <?php
                                    }
                                    if($clean_durtn != '13')
                                    {
                                      ?>
                                      <option value="13">13</option>
                                      <?php
                                    }
                                    
                                    ?>
                                  </select>
                                </div>
                              </div>
                              <!--manual date end--->
                              <div class="col-lg-4 hide_initial_mnth">
                                <div class="form-group">
                                  <label for="initial_month">1st Month</label>
                                  <input type="text" name="initial_month" id="initial_month" class="form-control" value="<?php echo $up_data->cleaning_month; ?>" readonly>
                                </div>
                              </div>
                              <script>
                                $(function() {
                                  $('#mode').change(function(){
                                    if($('#mode').val() == 'Manually') {
                                      $('.manualy_date').show();
                                      $('.hide_initial_mnth').hide(); 
                                    } else{
                                      $('.manualy_date').hide();
                                      $('.hide_initial_mnth').show(); 
                                    } 
                                  });
                                });
                              </script>
                              <?php
                              if($up_data->mode_cleaning == 'Manually')
                              {
                                ?>
                                <script>
                                  $(function() {
                                    $(document).ready(function () {
                                      $('.manualy_date').show();
                                      $('.hide_initial_mnth').hide(); 
                                    });
                                  });
                                </script>
                                <?php 
                              }
                              if($up_data->mode_cleaning != 'Manually')
                              { 
                                ?>
                                <script>
                                  $(function() {
                                    $(document).ready(function () {
                                      $('.manualy_date').hide();
                                      $('.hide_initial_mnth').show(); 
                                    });
                                  });
                                </script>
                                <?php 
                              }
                              ?>

                            
                        </div>
                        <div class="col-lg-4" id="slot_list">
  <?php
  $mode = $up_data->mode_cleaning;
  $over_date = $up_data->mode_update;
  // $comp_date_cleaning = explode(" ", $over_date);
  // print_r($comp_date_cleaning);
  // $weekdate = end($comp_date_cleaning);
  if($over_date != 0)
  {

    $comp_date_cleaning = explode(" ", $over_date);
    // print_r($comp_date_cleaning);
    $weekdate = end($comp_date_cleaning);
  }
  else
  {

    $weekdate = $up_data->cleaning_month;
    $comp_date_cleaning = array();
  }
  $data = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$sub_id'");
  // echo "SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'";
  if(mysqli_num_rows($data)>0)
  {
    $fetch_details = mysqli_fetch_object($data);

  }
  else{
    $alt_data = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$sub_id'");
    //echo "SELECT * FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$sub_id'";
    $mode_data= mysqli_query($con,"SELECT * FROM resco_assign_archive WHERE `unique_id`='$unique' ORDER BY `id`  DESC LIMIT 1  ");
    //echo "SELECT * FROM resco_valuation_update WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'";

    if(mysqli_num_rows($alt_data)>0)
    {
      $fetch_details = mysqli_fetch_object($alt_data);
      while($data_mode = mysqli_fetch_object($mode_data))
      {
        $arr_mode[]=$data_mode->mode_cleaning;
      }

      $last_date = $fetch_details->completion_date;
      $duration = $fetch_details->resco_per;
      $final_date = new DateTime($last_date);
      $final_date->modify('+'.$duration.'Year');
      $last_dur = $final_date->format('Y-m-d');

      //print_r($arr_mode);    
      $arr_date = array();                   
      foreach ($arr_mode as $mode){
      // $i=1;
  
      //$weekdate = $up_data->cleaning_month;
        if($mode == 'Manually')
        {
          //echo "string";
          $startDate = $weekdate;

          $endDate = $last_dur;

          $diff = date_diff(date_create($startDate),date_create($endDate));
           $s = $diff->format("%R%a");

          //exit;
          for(; $s > 0;){
            
            $startDate =  date('Y-m-d', strtotime($startDate. ' +'.$up_data->duratn.' days'));
            $dayName =date("l", strtotime($startDate));
           
            if( $dayName!= "Sunday"){
              //echo $startDate;
              //echo $dayName; 
              //echo '<br>';
              $arr_date[]=$startDate;
              $weekdate = $startDate;
            }
            else{
              $weekdate = 0;
            }

            $diff = date_diff(date_create($startDate),date_create($endDate));
            $s = $diff->format("%R%a");
          }
        }
        else
        {
          while ($weekdate <= $last_dur) 
          {
            //echo "string1";
            if( $mode == 'Daily')
            {
   
              $weekdays= new DateTime($weekdate);
              $weekdays->modify('+1day');
              $next_day = $weekdays->format('Y-m-d');  
              $arr_date[]=$next_day;
              $weekdate = $next_day;
              // echo "1";
            }
            else if($mode == 'Weekly')
            {
              $weekdays= new DateTime($weekdate);
              $weekdays->modify('+7day');
              $next_day = $weekdays->format('Y-m-d');
              $arr_date[]=$next_day;
              $weekdate = $next_day;
              //echo "2";

            }
            else if($mode == 'fortnight')
            {
              $weekdays= new DateTime($weekdate);
              $weekdays->modify('+15day');
              $next_day = $weekdays->format('Y-m-d');
              $arr_date[]=$next_day;
              $weekdate = $next_day;
              //echo "2";
            }
            else if($mode == 'Monthly')
            {
              $weekdays= new DateTime($weekdate);
              $weekdays->modify('+1month');
              $next_day = $weekdays->format('Y-m-d');
              $arr_date[]=$next_day;
              $weekdate = $next_day;
              //echo "3";
            }
            else if($mode == 'Quaterly')
            {
              $weekdays= new DateTime($weekdate);
              $weekdays->modify('+3month');
              $next_day = $weekdays->format('Y-m-d');
              $arr_date[]=$next_day;
              $weekdate = $next_day;
              //echo "4";
            }
            else if($mode == 'Half Yearly')
            {
              $weekdays= new DateTime($weekdate);
              $weekdays->modify('+6month');
              $next_day = $weekdays->format('Y-m-d');
              $arr_date[]=$next_day;
              $weekdate = $next_day;
              //echo "5";
            }
            else if($mode== 'Yearly')
            {
              $weekdays= new DateTime($weekdate);
              $weekdays->modify('+12month');
              $next_day = $weekdays->format('Y-m-d');
              $arr_date[]=$next_day;
              $weekdate = $next_day;
              // echo "6";
            }
            else{
              $weekdate = 0;
            }
          }
        }
        

        // print_r($arr_date);
        // $today_date = date('Y-m-d');
        // if(!isset($_SESSION['comp']) ){
        //   if (isset($scedule_dates)) 
        //   {
        //     unset($scedule_dates);
        //   }
        //   foreach ($arr_date as $scedule_comp) {
        //     if( $scedule_comp > $today_date)
        //     {
        //       ${"arr" . $mode} = $scedule_comp;
        //       $scedule_dates[] = $scedule_comp;
        //     }
        //     else 
        //     {
        //       $comp_date[] = $scedule_comp;
        //       $already_comp[] = $scedule_comp;
        //     }
        //   }
        //   $weekdate = array_values($scedule_dates)[0] ;
        // }
        // print_r($scedule_dates);

        // unset($scedule_dates);
      }
      // print_r($comp_date);
      // print_r($scedule_dates);
      // unset($scedule_dates);
    }
    else
    {
      echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
    }
  }
  $last_comp = implode(" ",$comp_date_cleaning);
  // $past_date[] = $comp_date[];

  //print_r($already_comp_clean);
  ?>
  <label>CHECK Your Sceduled Dates:</label>
  <p style="border-style: double; overflow-y : scroll;height: 100px;">
    <?php
    $today_date = date('Y-m-d');
    //print_r($comp_date_cleaning);
    foreach($comp_date_cleaning as $comp_dates)
    {
      echo "<font color=red>".$comp_dates."</font></br>";
      $time_comp[] = $comp_dates; 
    }
    
    //   foreach($comp_date_cleaning as $comp_dates)
    // {
    //   if($comp_dates != $today_date)
    //   {
      
    //     echo "<font color=red>".$comp_dates."</font></br>";
    //   }
    //   else
    //   {
    //      echo "<font color=green>".$comp_dates."</font></br>";
    //   }


    if(!empty($arr_date))
    {
      foreach($arr_date as $upcome_date)
      {
        if($upcome_date < $today_date)
        {
        
          echo "<font color=red>".$upcome_date."</font></br>";
          $time_comp[] = $upcome_date;
        }
        else if($upcome_date >= $today_date)
        { 
          echo "<font color=green>".$upcome_date."</font></br>";
        }
      }
    }
    //print_r($time_comp);
    $time_comp_clean = implode(" ",$time_comp);
    ?>
  </p>
  <input type="hidden" name="comp_date" id="comp_date" value="<?php echo $last_comp; ?>">
                        </div>

              <?php
              
                //$_SESSION['comp'] = $last_comp;
                unset($arr_date);
              }
              else
              {
              ?>
                  <div id="load_cleaning"> </div>
                </div>
                <div class="col-lg-4">
                  <div id="slot_list" ></div>
                  <!-- <div id="slot_list_manual_dt" ></div> -->
                </div>
              <?php
              }
              if(isset($time_comp_clean))
              {
              ?>
                <input type="hidden" name="last_dates" id="last_dates" value="<?php echo $time_comp_clean; ?>">
              <?php
              }
              ?>

            <!-- <script>
              $(document).ready(function () {
                $("#mode").change(function(){
                  var project = $('#pro_name').val();
                  var subproject = $('#subpro_name').val();
                  var mode = $('#mode').val();
                  var initial_date = $('#initial_month').val();
                  var comp_scedule = $('#last_dates').val();
                  var unique = $('#unique').val();
                  if(mode != '')
                  {
                   
                    $.ajax({
                      //url:"slot_list_data.php",
                      url:"resco_ajax/unitrelated_ajax/get_clening_slotlist_data.php",
                      data:{p_id:project,s_id:subproject,mode:mode,date:initial_date,unique:unique,over:comp_scedule},
                      type:'POST',
                      success:function(data) {
                        var sd = $.trim(data);
                        $("#slot_list").html(sd);
                      }
                    });
                  }
                }); 
              });
            </script> -->
            <script>
              //$(document).ready(function () {
                //$("#duratn").change(function(){
                function change_durtn(){
                  var project = $('#pro_name').val();
                  var subproject = $('#subpro_name').val();
                  var mode = $('#mode').val();
                  var manualy_dt = $('#manualy_dt').val();
                  var duratn = $('#duratn').val();
                  var comp_scedule = $('#last_dates').val();
                  var initial_date = $('#initial_month').val();
                  var unique = $('#unique').val();
                  if($('#mode').val() == 'Manually' && manualy_dt !='' && duratn !='')
                  {
                   
                    $.ajax({
                      //url:"slot_list_data.php",
                      url:"resco_ajax/unitrelated_ajax/get_clening_slotlist_data1.php",
                      data:{p_id:project,s_id:subproject,mode:mode,manualy_dt:manualy_dt,duratn:duratn,unique:unique,over:comp_scedule},
                      type:'POST',
                      success:function(data) {
                        var sd = $.trim(data);
                        $("#slot_list").html(sd);
                      }
                    });
                  }
                  //else{
                    if(mode != 'Manually')
                    {
                     
                      $.ajax({
                        //url:"slot_list_data.php",
                        url:"resco_ajax/unitrelated_ajax/get_clening_slotlist_data.php",
                        data:{p_id:project,s_id:subproject,mode:mode,date:initial_date,unique:unique,over:comp_scedule},
                        type:'POST',
                        success:function(data) {
                          var sd = $.trim(data);
                          $("#slot_list").html(sd);
                        }
                      });
                    }
                  //}
                }
                //}); 
              //});
            </script>
             
          </fieldset>
          <fieldset>
            <legend><h5>Checkup/Checklist Assignment</h5></legend>
            <div class="col-lg-8">
              <div class="col-lg-3">
                <label for="cleaning1">Periodically Testing Req:</label>
                <select name="cleaning1" id="cleaning1" class="form-control" required>
                  <option value="<?php echo  $up_data->checkup_cleaning;?>" selected=""> <?php echo  $up_data->checkup_cleaning;?></option>
                  <?php
                  if($up_data->checkup_cleaning == 'no')
                  {
                  ?>
                    <option value="yes">yes</option>
                  <?php
                  }
                  ?>
                </select>
                </div>
                <?php
                if($up_data->checkup_cleaning == 'yes')
                {  
                ?>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="person_assigned1">Person Assigned</label>
                      <select name="person_assigned1" id="person_assigned1" class="form-control operator">
                        <?php
                        $fullname = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$up_data->person_assigned'");
                        $fetch_fullname = mysqli_fetch_object($fullname);
                        ?>
                        <option value="<?php echo $fetch_fullname->id ;?>"><?php echo $fetch_fullname->fullname ;?></option>
                        <?php
                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ";
                        $efq=mysqli_query($con,$eq); 
                          while ($egq = mysqli_fetch_object($efq))
                          {
                            echo '<option value="'. $egq->id . '">'.$egq->fullname.'</option>';
                          }
                        ?>
                      </select>
                      <script type="text/javascript">
                        $(document).ready(function () {
                          $('#person_assigned1').selectize({
                            sortField: 'text'
                          });
                        });
                      </script>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="mode1">Mode</label>
                      <select name="mode1" id="mode1" class="form-control" >
                        <option value="<?php echo  $up_data->mode_checkup;?>" selected=""> <?php echo $check_mode = $up_data->mode_checkup;?></option>
                        <?php
                        if($check_mode != 'Daily')
                        {
                        ?>
                          <option value="Daily">Daily</option>
                        <?php
                        }
                        if($check_mode != 'Weekly')
                        {
                        ?>
                          <option value=" Weekly">Weekly</option>
                        <?php
                        }
                        if($check_mode != 'fortnight')
                        {
                        ?>
                          <option value="fortnight">fortnight</option>
                        <?php
                        }
                        if($check_mode != 'Monthly')
                        {
                        ?>
                          <option value="Monthly">Monthly</option>
                        <?php
                        }
                        if($check_mode != 'Quaterly')
                        {
                        ?>
                          <option value="Quaterly">Quaterly</option>
                        <?php
                        }
                        if($check_mode != 'Half Yearly')
                        {
                        ?>
                          <option value="Half Yearly">Half yearly</option>
                        <?php
                        }
                        if($check_mode != 'Yearly')
                        {
                        ?>
                          <option value="Yearly">Yearly</option>
                        <?php
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="initial_month1">1st Month</label>
                        <input type="text" name="initial_month1" id="initial_month1" class="form-control" value="<?php echo $up_data->month_checkup;?>" readonly>
                      </div>
                    </div>
                  </div>
            </div>
            <div class="col-lg-4" id="check_slot_list">
  <?php
  $mode_chkup = $up_data->mode_checkup;
  $over_date_chkup = $up_data->mode_update_chkup;

  //  $comp_date_cleaning = explode(" ", $over_date);
  // // print_r($comp_date_cleaning);
  //  $weekdate = end($comp_date_cleaning);
  if($over_date_chkup != 0)
  {
    $comp_date_cheakup = explode(" ", $over_date_chkup);
    // print_r($comp_date_cleaning);
    $weekdate_chkup = end($comp_date_cheakup);
  }
  else
  {
    //echo "hello";
    $weekdate_chkup = $up_data->month_checkup;
    $comp_date_cheakup = array();
  }
  $arr_date_chkup = array();
  $data_chkup = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$sub_id'");
  // echo "SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'";
  if(mysqli_num_rows($data_chkup)>0)
  {
    $fetch_details = mysqli_fetch_object($data);

  }
  else
  {
    $alt_data_chkup = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$sub_id'");
    //echo "SELECT * FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$sub_id'";
    $mode_data_chkup= mysqli_query($con,"SELECT * FROM resco_assign_archive WHERE `unique_id`='$unique' ORDER BY `id`  DESC LIMIT 1  ");
    // echo "SELECT * FROM resco_valuation_update WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'";

    if(mysqli_num_rows($alt_data_chkup)>0)
    {
      $fetch_details_chkup = mysqli_fetch_object($alt_data_chkup);
      // while($data_mode = mysqli_fetch_object($mode_data))
      // {
      //   $arr_mode_chkup[]=$data_mode->mode_checkup;
      // }

      $last_date_chkup = $fetch_details_chkup->completion_date;
      $duration_chkup = $fetch_details_chkup->resco_per;
      $final_date_chkup = new DateTime($last_date_chkup);
      $final_date_chkup->modify('+'.$duration_chkup.'Year');
      $last_dur_chkup = $final_date_chkup->format('Y-m-d');

      // print_r($arr_mode);    
      // $weekdate = $up_data->cleaning_month;
      while ($weekdate_chkup <= $last_dur_chkup) 
      {
        if( $mode_chkup == 'Daily')
        {
     
          $weekdays_chkup= new DateTime($weekdate_chkup);
          $weekdays_chkup->modify('+1day');
          $next_day_chkup = $weekdays_chkup->format('Y-m-d');  
          $arr_date_chkup[]=$next_day_chkup;
          $weekdate_chkup = $next_day_chkup;
          // echo "1";
        }
        else if($mode_chkup == 'Weekly')
        {
          $weekdays_chkup= new DateTime($weekdate_chkup);
          $weekdays_chkup->modify('+7day');
          $next_day_chkup = $weekdays_chkup->format('Y-m-d');  
          $arr_date_chkup[]=$next_day_chkup;
          $weekdate_chkup = $next_day_chkup;
          // $weekdays= new DateTime($weekdate);
          // $weekdays->modify('+7day');
          // $next_day = $weekdays->format('Y-m-d');
          // $arr_date[]=$next_day;
          // $weekdate = $next_day;
          // echo "2";

        }
        else if($mode_chkup == 'fortnight')
        {
          
          $weekdays_chkup= new DateTime($weekdate_chkup);
          $weekdays_chkup->modify('+15day');
          $next_day_chkup = $weekdays_chkup->format('Y-m-d');  
          $arr_date_chkup[]=$next_day_chkup;
          $weekdate_chkup = $next_day_chkup;
        }
        else if($mode_chkup == 'Monthly')
        {
          $weekdays_chkup= new DateTime($weekdate_chkup);
          $weekdays_chkup->modify('+1month');
          $next_day_chkup = $weekdays_chkup->format('Y-m-d');  
          $arr_date_chkup[]=$next_day_chkup;
          $weekdate_chkup = $next_day_chkup;
          // echo "3";
        }
        else if($mode_chkup == 'Quaterly')
        {
          $weekdays_chkup= new DateTime($weekdate_chkup);
          $weekdays_chkup->modify('+3month');
          $next_day_chkup = $weekdays_chkup->format('Y-m-d');  
          $arr_date_chkup[]=$next_day_chkup;
          $weekdate_chkup = $next_day_chkup;
          // echo "4";
        }
        else if($mode_chkup == 'Half Yearly')
        {
          $weekdays_chkup= new DateTime($weekdate_chkup);
          $weekdays_chkup->modify('+6month');
          $next_day_chkup = $weekdays_chkup->format('Y-m-d');  
          $arr_date_chkup[]=$next_day_chkup;
          $weekdate_chkup = $next_day_chkup;
          // echo "5";
        }
        else if($mode_chkup== 'Yearly')
        {
          //echo $weekdate_chkup;
          $weekdays_chkup= new DateTime($weekdate_chkup);
          $weekdays_chkup->modify('+12month');
          $next_day_chkup = $weekdays_chkup->format('Y-m-d');  
          $arr_date_chkup[]=$next_day_chkup;
          $weekdate_chkup = $next_day_chkup;
          //echo "6";
        }
        else{
          $weekdate_chkup = 0;
        }
      }
    }
    else
    {
      echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
    }
  }
  $last_comp_chkup = implode(" ",$comp_date_cheakup);

  // $past_date[] = $comp_date[];
  //print_r($already_comp_clean);
  ?>
  <label>CHECK Your Sceduled Dates:</label>
  <p style="border-style: double; overflow-y : scroll;height: 100px;">
    <?php
    $today_date = date('Y-m-d');
    //print_r($comp_date_cleaning);
    foreach($comp_date_cheakup as $comp_dates)
    {
      echo "<font color=red>".$comp_dates."</font></br>";
      $time_comp[] = $comp_dates; 
    }
    if(!empty($arr_date_chkup))
    {
      foreach($arr_date_chkup as $upcome_date_chkup)
      {
        if($upcome_date_chkup < $today_date)
        {
          echo "<font color=red>".$upcome_date_chkup."</font></br>";
          $time_comp[] = $upcome_date_chkup;
        }
        else if($upcome_date_chkup >= $today_date)
        {
          echo "<font color=green>".$upcome_date_chkup."</font></br>";
        }
      }
    }

    $time_comp_chkup = implode(" ",$time_comp);
    ?>
  </p>
  <input type="hidden" name="comp_date_chkup" id="comp_date_chkup" value="<?php echo $last_comp_chkup; ?>">
              </div>

               <?php
              
              //$_SESSION['comp'] = $last_comp;
              unset($arr_date_chkup);
            }
            else
            {
            ?>
                <div id="load_checkup"> </div>
              </div>
              <div class="col-lg-4">
                <div id="check_slot_list" ></div>
              </div>
              <?php
             }
             
             ?>
              <input type="hidden" name="last_dates1" id="last_dates1" value="<?php echo $time_comp_chkup; ?>">
              <script type="text/javascript">
              $(document).ready(function () {
                $("#mode1").change(function(){
                  var project = $('#pro_name').val();
                  var subproject = $('#subpro_name').val();
                  var mode = $('#mode1').val();
                  var initial_date = $('#initial_month1').val();
                  var comp_scedule = $('#last_dates1').val();
                  var unique = $('#unique').val();
                  if(mode != '')
                  {
         
                    $.ajax({
                      // url:"check_slot_list_data.php",
                      url:"resco_ajax/unitrelated_ajax/get_chekup_slotlist_data.php",
                      data:{p_id:project,s_id:subproject,mode:mode,date:initial_date,unique:unique,over:comp_scedule},
                      type:'POST',
                      success:function(data) {
                        var sd = $.trim(data);
                        $("#check_slot_list").html(sd);
                      }
                    });
                  }
                }); 
              });
            </script>

           </fieldset>
              <?php
              unset($arr_date_chkup);
            }
            else{ ?>
              <fieldset>
                <legend><h5>Cleaning Assignment</h5></legend>
                <div class="col-lg-8">
                  <div class="col-lg-3">
                    <label for="project">Type Of Project:</label>
                    <select name="project" id="project" class="form-control">
                      <option value="resco" selected=""> RESCO</option>
                   </select>
                  </div>
                  <div class="col-lg-3">
                    <label for="cleaning">Periodically Cleaning Req:</label>
                    <select name="cleaning" id="cleaning" class="form-control">
                      <option value=" ">--SELECT--</option>
                      <option value="yes" >YES</option>
                      <option value="no" >NO</option>
                    </select>
                  </div>
                  <div id="load_cleaning">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div id="slot_list" > </div>
                </div>
              </fieldset>
              <fieldset>
                <legend><h5>Checkup/Checklist Assignment</h5></legend>
                <div class="col-lg-8">
                  <div class="col-lg-3">
                    <label for="cleaning1">Periodically Testing Req:</label>
                    <select name="cleaning1" id="cleaning1" class="form-control">
                      <option value=" ">--SELECT--</option>
                      <option value="yes" >YES</option>
                      <option value="no" >NO</option>
                    </select>
                  </div>
                  <div id="load_checkup">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div id="check_slot_list" ></div>
                </div>
              </fieldset>
            <?php
            }
            if(mysqli_num_rows($up_check)>0)
            {
            ?>
              <div class="col-lg-12">
                <div class="col-lg-2" style="float: right;">
                  <input type='submit' name="update" id="update" value='Update' class="btn btn-success" >
                </div>
              </div>
            <?php
            }
            else{
            ?>
              <div class="col-lg-12">
                <div class="col-lg-2" style="float: right;">
                  <input type='submit' name="submitnm" id="submitnm" value='Submit' class="btn btn-success" >
                </div>
              </div>
            <?php
            }
            ?>
                    </form>
                  </div>
                </div>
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

    <script type="text/javascript">
      $("#cleaning1").change(function(){
        var project =  $("#pro_name").val();
        var subproject = $("#subpro_name").val();
        var unique = $("#unique").val();
        var value = $("#cleaning1").val();
        if(value == 'yes')
        {
          $.ajax({
            // url:"load_checkupdata.php",
            url:"resco_ajax/unitrelated_ajax/get_chekup_asigndatafst.php",
            data:{p_id:project,s_id:subproject,unique:unique},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#load_checkup").html(sd);
            }
          });
        }
        else if(value == 'no'){
          $("#load_checkup").html('');
        }
      });
    </script>
    <script type="text/javascript">
      $("#cleaning").change(function(){
        var project =  $("#pro_name").val();
        var subproject = $("#subpro_name").val();
        var unique = $("#unique").val();
        var val = $("#cleaning").val();
        if(val == 'yes')
        {
          $.ajax({
            // url:"load_data.php",
            url:"resco_ajax/unitrelated_ajax/get_clening_asigndatafst.php",
            data:{p_id:project,s_id:subproject,unique:unique},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#load_cleaning").html(sd);
            }
          });
        }
        else if(val == 'no'){
          $("#load_cleaning").html('');
        }
      });
    </script>
<?php
} ?>