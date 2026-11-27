<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php include_once "../../erp_reports/all_activity/function.php"; ?>
<?php error_reporting(0); ?>
<?php if(isset($_GET['p_id']) && isset($_GET['sub_id']))
{ 
  $session_id = $_SESSION['ERP_SESS_ID']; //- session id 
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address   
  
  $page=$_GET['page'];
     $p_id = $_GET['p_id'];
     $s_id = $_GET['sub_id'];
        if(isset($_POST['itemsbmt']))
            {

             $flagg = 'RemarkData_'.$_POST['flag_id'];
               $total = count($_POST['acpt']);
                $update_datess = $_POST[$flagg];
               
               for($x = 0; $x < $total; $x++)
                    {
                        $habitat = $_POST['habitat'][$x];
                        $date = $_POST['udate'][$x];
                        $raise = $_POST['uraise'][$x];
                        $unique = $_POST['unique'][$x];
                        $accept = $_POST['acpt'][$x];
                        $review = $_POST['review'][$x];
                        $update_date = date('Y-m-d');
                        $comment = mysqli_real_escape_string($con,$_POST['comment'][$x]);

                         // echo"INSERT INTO `main_accept` (`p_id`,`s_id`,`habitat`, `raise_date`, `raised`,`unique_id`,`accept`,`review`,`comment`,`update_date`,`status`) VALUES ('$p_id', '$s_id','$habitat','$date','$raise','$unique','$accept','$review','$comment','$update_date','1')";exit; 

            
                        $approve = mysqli_query($con,"INSERT INTO `main_accept` (`p_id`,`s_id`,`habitat`, `raise_date`, `raised`,`unique_id`,`accept`,`review`,`comment`,`update_date`,`omdate`,`status`) VALUES ('$p_id', '$s_id','$habitat','$date','$raise','$unique','$accept','$review','$comment','$update_date','$update_datess','1')");

                         // Define activity details
                              $module = "Maintenance";
                              $sub_module = "CMC Project Accepted"; 
                              $sts_dtls = "Raised"; // Action status details
                              $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;

                              // Call storeAllActivity AFTER successful insert
                              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
                          if($approve){
                          $message="CMC accepted";
 ?>
                      <script type="text/javascript">
                         setTimeout(function(){location.href="main_cmc_details.php?message=<?php echo $message; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id; ?>&page=<?php echo $page; ?>"} , 100);
                      </script>
                      
<?php
               }
             }
         }
         ?>
 <?php
     
if(isset($_POST['testsbmt']))
        {
                     $habitat = $_POST['h1'];
                     $empid = $_SESSION['ERP_SESS_ID'];
                     $project_type = $_POST['type_project'];
                     $periodic_test = $_POST['periodically_test'];
                     $assign_to = $_POST['person_assigned'];
                     $mode = $_POST['mode'];
                     $initial_month = $_POST['1st_month'];
                     $update_date = date('Y-m-d');
                     $unique_id = date('Ymdhis');
                     $test = mysqli_query($con,"INSERT INTO `main_test` (`project_id`,`subp_id`,`habitat`, `project_type`, `req_testing`,`assign_person`,`mode`,`initial_month`,`status`,`today_date`,`unique_id`,`created_by`) VALUES ('$p_id', '$s_id','$habitat','$project_type','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date','$unique_id','$empid')");
                     $test_archive = mysqli_query($con,"INSERT INTO `main_test_archive` (`project_id`,`subp_id`,`habitat`, `project_type`, `req_testing`,`assign_person`,`mode`,`initial_month`,`status`,`today_date`) VALUES ('$p_id', '$s_id','$habitat','$project_type','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date')");
                      $last_id = mysqli_insert_id($con);
                       // Define activity details
                              $module = "Maintenance";
                              $sub_module = "CMC Project Testing Assignment"; 
                              $sts_dtls = "Raised"; // Action status details
                              $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;

                              // Call storeAllActivity AFTER successful insert
                              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);

                      if($test && $test_archive ){
                          $message="Testing Assignment succeed";
?>
                        <script type="text/javascript">
                            setTimeout(function(){location.href="main_cmc_details.php?message=<?php echo $message; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id; ?>"} , 100);
                        </script>
<?php
                       }  
                  else {
                          $msgel="Testing Assignment failed...retry again";
                        }
                      $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$assign_to' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$assign_to'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
                     $fetchsql=mysqli_fetch_object($ftchmstrdata);
                     $nam=$fetchsql->dept_head;
                     $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
                     $efq=mysqli_fetch_object($eq);
                     $prj_name=$efq->pname;
                     $amount = "";
                     $apprv_id = "$assign_to,$nam";
                     $created_id= $_SESSION['ERP_SESS_ID'];
                     $msg = "New Testing Assignment of  ".  $habitat . " Habitat is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
                     // $last_id = mysqli_insert_id($con);
                     // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
                     $page_url = "maintenance/cmc_panel/main_prj.php";
                     sendWfnotification($con,$msg,$last_id,"Testing Assignment Message","",$amount,$apprv_id,$page_url,$created_id);  
                 }
        if(isset($_POST['washsbmt']))
                {
                     $empid = $_SESSION['ERP_SESS_ID'];
                     $habitat = $_POST['h1'];
                     $periodic_test = $_POST['main_periodic'];
                     $assign_to = $_POST['person_operating'];
                     $mode = $_POST['mode_back_wash'];
                     $initial_month = $_POST['weekday'];
                     $update_date = date('Y-m-d');
                     $unique_id = date('Ymdhis');
                     $backwash = mysqli_query($con,"INSERT INTO `main_backwash` (`project_id`,`subp_id`,`habitat`,`req_testing`,`assign_person`,`mode`,`weekday`,`unique_id`,`status`,`today_date`,`created_by`) VALUES ('$p_id', '$s_id','$habitat','$periodic_test','$assign_to','$mode','$initial_month','$unique_id','1','$update_date','$empid')");
                     $backwash_archive = mysqli_query($con,"INSERT INTO `main_backwash_archive` (`project_id`,`subp_id`,`habitat`,`req_testing`,`assign_person`,`mode`,`weekday`,`status`,`today_date`) VALUES ('$p_id', '$s_id','$habitat','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date')");
                     $last_id = mysqli_insert_id($con);
                      
                       // Define activity details
                              $module = "Maintenance";
                              $sub_module = "CMC Project Backwash Testing"; 
                              $sts_dtls = "Raised"; // Action status details
                              $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;

                              // Call storeAllActivity AFTER successful insert
                              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
                     if($backwash && $backwash_archive){
                        $message="Backwash Testing succeed";
                        ?>
                        <script type="text/javascript">
                           setTimeout(function(){location.href="main_cmc_details.php?message=<?php echo $message; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id; ?>"} , 100);
                        </script>
                        <?php
                          }
                         else{
                              $msgel="Backwash Testing failed...retry again";
                              }
                            $ftchmstr = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$assign_to' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$assign_to'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
                             $fetchs=mysqli_fetch_object($ftchmstr);
                             $nams=$fetchs->dept_head;
                             $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
                             $efq=mysqli_fetch_object($eq);
                             $prj_name=$efq->pname;
                             $amount = "";
                             $apprv_id = "$assign_to,$nams";
                             $created_id= $_SESSION['ERP_SESS_ID'];
                             $msg = "New Backwash Assignment of  ".   $habitat . " Habitat is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
                             $page_url = "maintenance/cmc_panel/main_prj.php";
                             sendWfnotification($con,$msg,$last_id,"Backwash Assignment Message","",$amount,$apprv_id,$page_url,$created_id);      
                         }
                 if(isset($_POST['testupdate']))
                         {
                             $habitat = $_POST['h1'];
                             $habitat = $_POST['h1'];
                             $project_type = $_POST['type_project'];
                             $periodic_test = $_POST['periodically_test'];
                             $assign_to = $_POST['person_assigned'];
                             $mode = $_POST['mode'];
                             $initial_month = $_POST['1st_month'];
                             $update_date = date('Y-m-d');
                             $update = mysqli_query($con,"UPDATE main_test SET`assign_person` = '$assign_to' WHERE `project_id`= '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$habitat'");
                             $test_archive = mysqli_query($con,"INSERT INTO `main_test_archive` (`project_id`,`subp_id`,`habitat`, `project_type`, `req_testing`,`assign_person`,`mode`,`initial_month`,`status`,`today_date`) VALUES ('$p_id', '$s_id','$habitat','$project_type','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date')");
                             $last_id = mysqli_insert_id($con);
                              // Define activity details
                              $module = "Maintenance";
                              $sub_module = "CMC Project Testing Assignment"; 
                              $sts_dtls = "Updated"; // Action status details
                              $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;

                              // Call storeAllActivity AFTER successful insert
                              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);

                            if($update && $test_archive){
                                $message="Testing Assignment updated";
                              ?>
                            <script type="text/javascript">
                            setTimeout(function(){location.href="main_cmc_details.php?message=<?php echo $message; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id; ?>"} , 100);
                           </script>
                            <?php
                         }
                         else{
                                $msgel=" Testing Assignment update  failed...retry again";
                             }
                           $xyz = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$assign_to' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$assign_to'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
                            $abc=mysqli_fetch_object($xyz);
                            $def=$abc->dept_head;
                            $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
                            $efq=mysqli_fetch_object($eq);
                            $prj_name=$efq->pname;
                            $amount = "";
                            $apprv_id = "$assign_to,$def";
                            $created_id= $_SESSION['ERP_SESS_ID'];
                            $msg = "New Testing Assignment of  ".  $habitat . " Habitat is Updated by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
                            $page_url = "maintenance/cmc_panel/main_prj.php";
                            sendWfnotification($con,$msg,$last_id,"Testing Assignment Message","",$amount,$apprv_id,$page_url,$created_id);
                        }
                 if(isset($_POST['washupdate']))
                            {
                              $habitat = $_POST['h1'];
                              $periodic_test = $_POST['main_periodic'];
                              $assign_to = $_POST['person_operating'];
                              $mode = $_POST['mode_back_wash'];
                              $initial_month = $_POST['weekday'];
                              $update_date = date('Y-m-d');
                              $update_wash = mysqli_query($con,"UPDATE main_backwash SET`assign_person` = '$assign_to' WHERE `project_id`= '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$habitat'");
                              $backwash_archive = mysqli_query($con,"INSERT INTO `main_backwash_archive` (`project_id`,`subp_id`,`habitat`,`req_testing`,`assign_person`,`mode`,`weekday`,`status`,`today_date`) VALUES ('$p_id', '$s_id','$habitat','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date')");
                              $last_id = mysqli_insert_id($con);

                               // Define activity details
                              $module = "Maintenance";
                              $sub_module = "CMC Project Backwash Assignment"; 
                              $sts_dtls = "Updated"; // Action status details
                              $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;

                              // Call storeAllActivity AFTER successful insert
                              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
                             if($update_wash && $backwash_archive){
                               $message="Backwash updated";
                               ?>
                               <script type="text/javascript">
                                setTimeout(function(){location.href="main_cmc_details.php?message=<?php echo $message; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id; ?>"} , 100);
                              </script>
                            <?php
                                } else {
                                     $msgel="Back wash update  failed...retry again";
                                     }
                                    $fgh = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$assign_to' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$assign_to'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
                                     $klm=mysqli_fetch_object($fgh);
                                     $ghi=$klm->dept_head;
                                     $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$p_id);
                                     $efq=mysqli_fetch_object($eq);
                                     $prj_name=$efq->pname;
                                     $amount = "";
                                     $apprv_id =" $assign_to,$ghi";
                                     $created_id= $_SESSION['ERP_SESS_ID'];
                                     $msg = "New Backwash Assignment of  ".  $habitat . " Habitat is Updated by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
                                     // $last_id = mysqli_insert_id($con);
                                     // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
                                     $page_url = "maintenance/cmc_panel/main_prj.php";
                                     sendWfnotification($con,$msg,$last_id,"Backwash Assignment Message","",$amount,$apprv_id,$page_url,$created_id); 
                                 }
                     $ab = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' ORDER BY z.`id` ASC ");
                            ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CMC maintenance: Suryam Group</title>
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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- Used For Auto Typing Search -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
        <!-- // Used For Auto Typing Search-->
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
        <style type="text/css">
            .transparent-bg {
   background-color: rgba(0,0,0,0.5); /* change the alpha value to adjust the transparency */
}
        </style>
            <script>
            $(document).ready(function() { 
              startclock ();
            })
            </script>
            <script type="text/javascript">
                // when the modal is displayed
                $('body').addClass('transparent-bg');

                // when the modal is hidden
                $('body').removeClass('transparent-bg');
            function getPic()
            {
               var select_search = document.getElementById('select_search').value;
               if(select_search == '7' )
               {
                 showDate();
               }
               else
               {
               $('#ldt').load('gettxtfld.php').fadeIn('fast');
               }
            }
            function showDate()
            {
                $('#spname').datetimepicker({
                    format:'YYYY-MM-DD',
                    widgetPositioning:{
                        horizontal: 'auto',
                        vertical: 'bottom'
                    }
                });
            }
             function closeDate(){
                  $('#spname').datepicker({
                  format: "YYYY-MM-DD"
                }).on('change', function(){
                    $('.datepicker').hide();
                });
             }
            </script>
            <script>
            $(document).ready(function(){
              $('#gp').tooltip({
                'selector': '',
                'placement': 'top',
                'container':'body'
              });
              $('#vill').tooltip({
                'selector': '',
                'placement': 'top',
                'container':'body'
              });
              $('#unit').tooltip({
                'selector': '',
                'placement': 'top',
                'container':'body'
              });
              $('#comp_dt').tooltip({
                'selector': '',
                'placement': 'top',
                'container':'body'
              });
              $('#raised').tooltip({
                'selector': '',
                'placement': 'top',
                'container':'body'
              });
              $('#acpt').tooltip({
                'selector': '',
                'placement': 'top',
                'container':'body'
              }); 
              $('#pend').tooltip({
                'selector': '',
                'placement': 'top',
                'container':'body'
              });
            $('#om').tooltip({
                'selector': '',
                'placement': 'top',
                'container':'body'
              });
            });
            </script>
</head>
<body>
    <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
             <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">CMC Maintenance Details</h4>
                       <span><button onClick='javascript:location.href="main_prj.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                </div>
                 <div class="row">
                    <div class="col-lg-4">
                       <label for='Organisation'>Organisation:</label>
                          <?php 
                               $p_id = $_GET['p_id'];
                               $s_id = $_GET['sub_id'];
                               $sql_Organisation=mysqli_query($con,"SELECT prj_organisation.organisation as orgnm,main_prj_add.organisation FROM prj_organisation LEFT JOIN main_prj_add ON main_prj_add.organisation =prj_organisation.id WHERE main_prj_add.project_id='$p_id' AND main_prj_add.subprj_id='$s_id'");
                               $f_Organisation = mysqli_fetch_object($sql_Organisation);
                               echo $f_Organisation->orgnm;
                            ?> 
                      </div>
                      <div class="col-lg-4">
                        <label for='Project'>Project:</label>
                         <?php if(isset($_GET['p_id'])){
                                    $p_id = $_GET['p_id'];
                                    $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$p_id' AND status='1'");
                                    $f_prj_name = mysqli_fetch_object($prj_name);
                                    echo $f_prj_name->pname;
                                }
                          ?> 
                      </div>
                      <div class="col-lg-4">
                           <label for='Subproject'>Sub-project:</label>
                           <?php
                                if(isset($_GET['sub_id']))
                                    {
                                     $s_id = $_GET['sub_id'];
                                     $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$s_id' AND status='1'");
                                     $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                                     echo $f_subprj_name->spname;
                                    }
                           ?> 
                      </div>
                      <?php
                          $cmc = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id' AND status='1' AND approve_status ='1'");
                             $fetch_cmc = mysqli_fetch_object($cmc);
                          $alter = mysqli_query($con,"SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id'  ORDER BY`id`");
                             $fetch_alter = mysqli_fetch_object($alter);
                        ?>
                      <div class="col-lg-4">
                         <label for='CMCper'>CMC per:</label> 
                          <?php
                            if(mysqli_num_rows($cmc) > 0)
                                {
                                echo $cmc_val = $fetch_cmc->main_time;
                                }
                            else{
                              $cmcper = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id' AND status='1'");
                              if(mysqli_num_rows($cmcper)>0)
                              {
                                $fetch_per = mysqli_fetch_object($cmcper);
                                echo $cmc_val = $fetch_per->main_time;
                              }
                              else{
                                $fetch = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'AND status='1'");
                                if(mysqli_num_rows($fetch)>0)
                                {
                                $fetch_per = mysqli_fetch_object($fetch);
                                echo $cmc_val = $fetch_per->cmc_per;
                              }
                              else
                              {
                                echo $cmc_val = '';
                              }
                              }
                            }
                        ?>
                         <input type="hidden" name="cmc_per" id="cmc_per" value="<?php if($cmc_val != ''){echo $cmc_val ;} ?>">
                      </div>
                      <div class="col-lg-4">
                         <label for='Mode'>Mode:</label> 
                           <?php
                              if(mysqli_num_rows($cmc) > 0)
                                  {
                                 echo $mode = $fetch_cmc->select_main_mode;
                                  }
                               else{
                                $cmcmode = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id` = '$s_id'");
                                    if(mysqli_num_rows($cmcper)>0)
                                          {
                                            echo $mode = $fetch_per->select_main_mode;
                                          }
                                          else{
                                            $fetch = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
                                             if(mysqli_num_rows($fetch)>0)
                                              {
                                                $fetch_per = mysqli_fetch_object($fetch);
                                                echo $mode = $fetch_per->mode;
                                              }
                                              else
                                              {
                                                echo $mode = '';
                                              }
                                          }
                                      }
                        ?>
                         <input type="hidden" name="mode" id="mode" value="<?php if($mode != ''){echo $mode ;} ?>">
                      </div>
                    </div>
                </div>
               <?php 
               if(isset($_GET['message'])) 
               { 
                  $message = $_GET['message'];
                  echo "<i style=color:#33D15B;>".$message."</i>";
                } 
                ?>
                 <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?>
                <div class="row">
                <!-- Body Starts Here -->    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="height: 40px;">
                                    <?php
                                     if(mysqli_num_rows($ab) == 0)
                                     {
                                        ?>
                                        <span>
                                              <button onClick='javascript:location.href="addumit.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD UNIT</button>
                                        </span>
                                    <?php
                                     }
                                    ?>
                             <?php
                                if(mysqli_num_rows($ab) != 0)
                                    {
                               ?>
                                <form name='search' method='get'>
                                   <span style="float:right;">
                                     <div class="col-lg-4">
                                       <input type='hidden' name='p_id' value="<?php echo $p_id; ?>" autocomplete='off' >
                                      <input type='hidden' name='sub_id' value="<?php echo $s_id; ?>" autocomplete='off' >
                                          <select  name="select_search"  id="select_search" style="height: 25px; " onchange="getPic()" class="form-control">
                                             <option value>--select by search--</option>
                                              <option value="1">District</option>
                                              <option value = "2">Block</option>
                                              <option value = "3">Gram Panchayat</option>
                                              <option value = "4">Village</option>
                                              <option value = "5">Habitat</option>
                                              <option value="6">Unit</option>
                                              <option value="7">Completed Date</option>
                                             </select>
                                        </div>
                                    <div class="col-lg-4" >
                                               <div id="ldt">

                                                 <input type='text' name='spname' placeholder='Search Project Details'  id="spname" autocomplete="off" style="margin-right: 20px; height: 25px;">&nbsp &nbsp &nbsp
                                                </div>
                                                </div>
                                                 <div class="col-lg-2">
                                        <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success btn-xs" >
                                      <!--   </div> -->
                                        
                                </div>
                                </span>     
                                </form>
                                
                                <?php
                              }
                              ?>
                               
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="main_cmc_details.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
                                            <tr> 
                                                <th>Slno</th>
                                                <th>Dist</th>
                                                <th>Block</th>
                                                <th id="gp" data-toggle="tooltip" title="Gram Panchayat">GP</th>
                                                <th id="vill" data-toggle="tooltip" title="Village">Vill</th>
                                                <th>Habitat</th> 
                                                <th id="unit" data-toggle="tooltip" title="Total Unit">Unit</th>
                                                <th id="comp_dt" data-toggle="tooltip" title="Last date of handover">Comp Dt</th>
                                                <th id="raised" data-toggle="tooltip" title="Total no.of handover raised including reviews">Raised</th>
                                                <th id="acpt" data-toggle="tooltip" title="Total no.of handover accepted">Acpt</th>
                                                <th id="pend" data-toggle="tooltip" title="Total no.of handover pending">Pend</th>
                                                <th>Status</th>
                                                <th id="om" data-toggle="tooltip" title="Operation & Maintenance Start Date">O&M Start Date</th>
                                                <th>Acpt</th>
                                                <th>Testing</th>
                                                <th>Operations</th>
                                               
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
// Pagination
    if(mysqli_num_rows($ab) == 0)
{
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` FROM `main_prj_add` WHERE project_id='$p_id' AND subprj_id='$s_id' AND `status`='1'");
}
 else{
     $query = mysqli_query($con, "SELECT COUNT(*) as `num`,x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' ");
  }
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    $limit = 15;                                 // How many items to show per page
    if(isset($_GET['page'])) { 
        $page = $_GET['page'];
    } else {
        $page = 0;
    }
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
    $first_number = $prev+1;                    // Mid Portion 
    $showing_limit = $first_number+2;           // Pagination
    $next = $showing_limit + 1;                 // Next page is page + 1
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;
    $pagination = "";
    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
        // Previous button
        if ($page > 1) 
         {
            $pagination.= "<a href=\"?page=1&p_id=".$p_id."&sub_id=".$s_id."\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev&p_id=".$p_id."&sub_id=".$s_id."\">« Previous</a> &nbsp;&nbsp;&nbsp;";
         }
        else
         {
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

         }
        
        
        if ($page > $last_number)
             {
                  for($i = $last_number; $i <= $last_number+2; $i++)
             
                {
                  $pagination .= '<a href="?page='.$i.'&p_id='.$p_id.'&sub_id='.$s_id.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'&p_id='.$p_id.'&sub_id='.$s_id.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next&p_id=".$p_id."&sub_id=".$s_id."\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage&p_id=".$p_id."&sub_id=".$s_id."\">Last »|</a>";
            }
        else
            {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<span class=\"disabled\">Last »|</span>";
            }
        
      
       $pagination.= "</div>\n";       
    }
    // echo $page;
                if(isset($_GET['spname'])) // For Search
                    {
                    $search = $_GET['select_search'];
                    if($search == 1)
                {
                   $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,w.distname FROM prj_order x,prj_order_details y,prj_order_add z,prj_district w WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND z.did = w.id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND  w.distname LIKE '%$spname%'  ORDER BY z.id");

                }
                else if($search == 2)
                {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,w.blockname FROM prj_order x,prj_order_details y,prj_order_add z,prj_block w WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND z.bid = w.id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND  w.blockname LIKE '%$spname%'  ORDER BY z.id");
                }
                else if($search == 3)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                   $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,w.gpname FROM prj_order x,prj_order_details y,prj_order_add z,prj_gpanchayat w WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND z.gid = w.id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND  w.gpname LIKE '%$spname%'  ORDER BY z.id");
                }
                 else if($search == 4)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,w.villagename FROM prj_order x,prj_order_details y,prj_order_add z,prj_village w WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND z.vid = w.id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND  w.villagename LIKE '%$spname%'  ORDER BY z.id");
                }
                 else if($search == 5)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND  z.habitatname LIKE '%$spname%'  ORDER BY z.id");
                }
                 else if($search == 6)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND  z.qty = '$spname'  ORDER BY z.id");
                }
                 else if($search == 7)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,w.* FROM prj_order x,prj_order_details y,prj_order_add z,main_accept w WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND z.habitatname = w.habitat AND x.project_name = '$p_id' AND y.sp_name = '$s_id' AND  w.update_date = '$spname'  ORDER BY z.id");
                }
                 // Prevent SQL-Injection
              }
                else // For Normal
                    {
                 
                if(mysqli_num_rows($ab) >0)
                {
                $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' ORDER BY z.`id` ASC limit $start,$limit"); 
               }
             else{
                 $result = mysqli_query($con,"SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id'   ORDER BY`id` ASC limit $start,$limit");
                }
              }
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
                    $i=$start; 
                        while($fetch=mysqli_fetch_object($result))
                            {
                    ?>
                    <tr>  
                       <td><?php echo $i; ?></td> 
                       <td><?php 
                       $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."' AND status='1'");
                        $f_dist_name = mysqli_fetch_object($dist_name);
                        echo $f_dist_name->distname;
                       ?>
                       </td>
                        <td><?php 
                      $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
                      $f_block_name = mysqli_fetch_object($block_name);
                        echo $f_block_name->blockname;
                       ?>
                       </td>
                       <td> 
                        <?php
                      $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."'AND status='1'");
                      $f_gp_name = mysqli_fetch_object($gname);
                      echo $f_gp_name->gpname;
                      ?>
                       </td>
                       <td> 
                        <?php
                      $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'AND status='1'");
                      $f_v_name = mysqli_fetch_object($vname);
                      echo $f_v_name->villagename;
                      ?>
                       </td>
                       <td><?php echo $fetch->habitatname; ?></td>
                       <td><?php echo $fetch->qty; ?></td>
                       <td>
                        <?php
                        $comp_date = mysqli_query($con,"SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1");
                        if(mysqli_num_rows($comp_date) > 0)
                        {
                            $fetch_date = mysqli_fetch_object($comp_date);
                            // if($fetch_date->accept )
                            // {
                                echo $fetch_date->raise_date;
                            // }
                        }
                        ?>
                        </td>
                        <td>
                          <?php 
                          if(mysqli_num_rows($ab) > 0)
                          {
                          $raise = mysqli_query($con,"SELECT x.*,x.id as xid,sum(raise_unit) as sum_raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.block='".$fetch->bid."' AND x.dist='".$fetch->did."' AND x.gp='".$fetch->gid."' AND x.vill='".$fetch->vid."' AND x.habitat = '$fetch->habitatname' GROUP BY x.habitat");
                          if (mysqli_num_rows($raise)>0) {
                            $fetch_raise = mysqli_fetch_object($raise);
                            echo $fetch_raise->sum_raise_unit;
                            $raise_unit = $fetch_raise->sum_raise_unit;
                          }
                          else{
                            $raise_unit = 0;
                            echo "No Raised Units";
                          }
                         }
                          elseif(mysqli_num_rows($ab) == 0){                        
                            $get_data = mysqli_query($con, "SELECT *, id AS zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id' AND did='$fetch->did' AND bid='$fetch->bid' AND gid='$fetch->gid' AND vid='$fetch->vid' AND habitatname='$fetch->habitatname' ORDER BY `id` ASC");

                            $fetch_raisess = mysqli_fetch_object($get_data);
                            echo $fetch_raisess->raise_unit;
                            $raise_unit = $fetch_raisess->raise_unit;
                          }
                           ?> 
                        </td>
                        <td>
                            <?php
                           if(mysqli_num_rows($ab) > 0)
                          {

                            $accept = mysqli_query($con," SELECT 
                                                        SUM(x.accept) AS sum_accept,
                                                        SUM(x.review) AS sum_review
                                                    FROM 
                                                        main_accept x
                                                    JOIN 
                                                        main_prj_details z ON x.habitat = z.habitat AND x.unique_id = z.unique_id
                                                    WHERE 
                                                        x.p_id = '$p_id' 
                                                        AND x.s_id = '$s_id' 
                                                        AND z.block = '".$fetch->bid."' 
                                                        AND z.dist = '".$fetch->did."' 
                                                        AND z.gp = '".$fetch->gid."' 
                                                        AND z.vill = '".$fetch->vid."' 
                                                        AND x.habitat = '$fetch->habitatname' 
                                                    GROUP BY 
                                                        x.habitat");
                                if(mysqli_num_rows($accept) > 0){
                                     $fetch_accept = mysqli_fetch_object($accept);
                                    echo $fetch_accept->sum_accept;
                                    $sum_accept = $fetch_accept->sum_accept;
                                    $sum_review = $fetch_accept->sum_review;
                                }
                                else{

                                  echo "0";
                                  $sum_accept = 0;
                                  $sum_review = 0;
                                }
                            }else{

                            }
                             ?>
                        </td>
                        <td><?php 
                        $pend = $raise_unit - $sum_accept ;
                        if($pend != '')
                        {
                          echo $pend;
                        }
                        else
                        {
                          echo "0";
                        }
                        ?></td>
                           <td>
                            <?php if(isset($fetch->first_stage_approve)){
                   if($fetch->first_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($fetch->first_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($fetch->first_stage_approve == '0'){
                      echo "<b style='color:red;'>Pending</b>";
                    }
                    if($fetch->first_stage_approve == '3'){
                      echo "<b style='color:#4112b3;'>Rejected </b>";
                    }
                }
                else{
                        echo"<b style='color:green;'>Approved</b>";
                    }

                ?></td>
                 <td>
                        <?php
                        // echo"SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1";
                        $comp_date = mysqli_query($con,"SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1");
                        if(mysqli_num_rows($comp_date) > 0)
                        {
                            $fetch_date = mysqli_fetch_object($comp_date);
                            if($fetch_date->omdate!='0000-00-00')
                            {
                                echo $fetch_date->omdate;
                                $updt_dt=$fetch_date->omdate;
                            }
                             elseif($fetch_date->omdate=='0000-00-00'){
                               echo"<b>O&M Not Start Yet</b>";
                            }
                        }
                        ?>
                        </td>
                <td>
                       <?php if(mysqli_num_rows($ab) > 0){ ?>
                        <button type="button" id="acpt<?php echo $fetch->zid; ?>" class="btn btn-warning btn-xs" onkeypress="return validateNumber(event);" >Accept</button>
                    <?php } elseif ($fetch->first_stage_approve == '1') { ?>
                        <button type="button" id="acpt<?php echo $fetch->zid; ?>" class="btn btn-warning btn-xs" onkeypress="return validateNumber(event);" >Accept</button>
                    <?php }?>
                    </td>
                        <td>
                       <?php
                          $test_query = mysqli_query($con,"SELECT * FROM `main_test` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1'");
                          
                          $backwash_query = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1'");
                            if(mysqli_num_rows($comp_date) > 0)
                            {
                          ?>
                          <button type="button" id="assign<?php echo $fetch->zid; ?>" class="btn btn-primary btn-xs"><?php if(mysqli_num_rows($test_query)>0 || mysqli_num_rows($backwash_query) >0) {echo "Re-assign";} else{ echo "Assign";}?></button></td>
                            <?php
                            }
                            if(mysqli_num_rows($ab) > 0){
                            ?>

                        <td><a href="cmc_details.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>&habitat=<?php echo $fetch->habitatname;?> " style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td> 
                       <?php  }
                       else { ?>
                        <td><a href="cmc_details.php?id=<?php echo $fetch->zid; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>&habitat=<?php echo $fetch->habitatname;?> " style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td> 
                        <?php  }  ?>
                    </tr>
                   
                    <script type="text/javascript">
                        $(document).ready(function(){
                            $("#itemsbmt<?php echo $fetch->zid; ?>").hide();
                           $("#showdetail<?php echo $fetch->zid; ?>").hide();
                           $("#assigndetails<?php echo $fetch->zid; ?>").hide();
                            $("#acpt<?php echo $fetch->zid; ?>").click(function(){
                                $("#showdetail<?php echo $fetch->zid; ?>").toggle();
                              $("#itemsbmt<?php echo $fetch->zid; ?>").toggle();  

                            });
                             $("#assign<?php echo $fetch->zid; ?>").click(function(){
                              var cmc_value = $("#cmc_per").val();
                              var mode_val = $('#mode').val();
                             if(cmc_value != '' && mode_val != '')
                             {
                           
                           $("#assigndetails<?php echo $fetch->zid; ?>").toggle();
                         }
                         else
                         {
                          alert("First Give Valuation Of Respective Project");
                         }
                         }); 
                        });
                    </script>
                   
                    
                    <tr>
                        <td colspan='14'>
                            
                            <form name="accept" method="post">
                            <table class="table table-striped" id="showdetail<?php echo $fetch->zid; ?>" border='5' bordercolor="darkred">
                                
                                <thead>
                                <tr>
                                    <th>SlNo</th>
                                    <th>Date</th>
                                    <th>Raised</th>
                                    <th>Accepted</th>
                                    <th>Reviewed</th>
                                    <th>Accept</th>
                                    <th>Review</th>
                                    <th>Pending</th>
                                    <th>Attachment</th>
                                    <th>Comments</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $check = mysqli_query($con,"SELECT x.*,x.id as xid,x.unique_id as xunique,x.raise_unit,y.* FROM main_prj_details x, main_prj y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.block='".$fetch->bid."' AND x.dist='".$fetch->did."' AND x.gp='".$fetch->gid."' AND x.vill='".$fetch->vid."' AND x.habitat = '$fetch->habitatname' AND x.status = '1'");
                                    if(mysqli_num_rows($check) > 0)
                                    {
                                   $table = mysqli_query($con,"SELECT x.*,x.unique_id as xunique,x.id as xid,x.raise_unit,y.* FROM main_prj_details x, main_prj y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.block='".$fetch->bid."' AND x.dist='".$fetch->did."' AND x.gp='".$fetch->gid."' AND x.vill='".$fetch->vid."' AND x.habitat = '$fetch->habitatname' AND x.status = '1'");
                                    }
                                    else{
                                       $table = mysqli_query($con,"SELECT *,id as zid FROM main_prj_add WHERE project_id = '$p_id' AND subprj_id = '$s_id' AND did='$fetch->did' AND bid='$fetch->bid' AND gid='$fetch->gid' AND vid='$fetch->vid' AND habitatname='$fetch->habitatname' AND status = '1'");
                                    }

                                $get_prj=mysqli_query($con,"SELECT pname FROM prj_project WHERE id=$p_id");
                                $get_prj_dtls=mysqli_fetch_object($get_prj);
                                $get_prj_dtls->pname;
                                $get_subprj=mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id=$s_id");
                                $get_subprj_dtls=mysqli_fetch_object($get_subprj);
                                $get_subprj_dtls->spname;
                             ?>
                          
<?php
                                   if(mysqli_num_rows($table) > 0)
                                   {
                                    $a=1;
                                    while($ftch_data = mysqli_fetch_object($table))
                                    {
                                   ?>
                                <tr>

                                    <td><?php echo $a;?>

                                        <input type="hidden" name="habitat[]" id="habitat<?php echo $fetch->zid; echo$a; ?>" value="<?php if(mysqli_num_rows($check) > 0)
                                        { echo $ftch_data->habitat; } else{ echo $ftch_data->habitatname ;} ?>">
                                    </td>
                                     <td>
                                        <?php
                                        if(mysqli_num_rows($check) > 0)
                                    {
                                         echo $ftch_data->date; 
                                     }
                                     else{
                                        echo $ftch_data->present_date;
                                     }
                                         ?>
                                         <input type="hidden" name="udate[]" id="udate<?php echo $fetch->zid; echo$a; ?>" value="<?php if(mysqli_num_rows($check) > 0) {echo $ftch_data->date;}else{ echo $ftch_data->present_date; } ?>">
                                     </td>
                                    <td><?php 
                                    if(mysqli_num_rows($check) > 0)
                                        {

                                    echo $ftch_data->raise_unit;

                                         $reise = $ftch_data->raise_unit;
                                     }
                                     else{
                                         echo $ftch_data->raise_unit;

                                         $reise = $ftch_data->raise_unit;
                                      
                                     }
                                          ?>
                                             <input type="hidden" name="rsunt" id="rsunt<?php echo $i; ?>" value="<?=$raise_unit?>"> 

                                         <input type="hidden" name="uraise[]" id="uraise<?php echo $fetch->zid; echo$a; ?>" value="<?php echo $ftch_data->raise_unit; ?>">
                                    </td>
                                    <td><?php
                                         if(mysqli_num_rows($check) > 0)
                                         {
                                            ?>
                                        
                                        <?php
                                        // if(mysqli_num_rows($check) > 0)
                                        // {
                                        $accept_query = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$ftch_data->habitat' AND `raise_date` = '$ftch_data->date' AND `unique_id` = '$ftch_data->unique_id'" );
                                        if(mysqli_num_rows($accept_query) > 0){
                                             $fetch_accept_query = mysqli_fetch_object($accept_query);
                                            echo $fetch_accept_query->sum_accept;
                                            $accept = $fetch_accept_query->sum_accept;
                                            $review = $fetch_accept_query->sum_review;
                                          
                                        }
                                         else{
                                            
                                            $accept = '0';
                                            $review = '0';
                                        }
                                    
                                    }

                                        else{
                                            ?>
                                               <input type="hidden" name="unique[]" id="unique<?php echo $fetch->zid; echo$a; ?>" >
                                        <?php
                                        // if(mysqli_num_rows($check) > 0)
                                        // {
                                        $accept_query = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$ftch_data->habitatname' AND `raise_date` = '$ftch_data->present_date'AND status='1'" );
                                        if(mysqli_num_rows($accept_query) > 0){
                                             $fetch_accept_query = mysqli_fetch_object($accept_query);
                                            echo $fetch_accept_query->sum_accept;
                                        $accept = $fetch_accept_query->sum_accept;
                                        $review = $fetch_accept_query->sum_review;
                                            //echo $fetch_accept_query->review;
                                            //echo "HELLO";
                                          
                                        }
                                         else{
                                            
                                            $accept = '0';
                                            $review = '0';
                                        }
                                            
                                        }
                                    
                                        ?>

                                             <input type="hidden" name="acceptttl" id="acceptttl<?php echo $i; ?>" value="<?=$sum_accept?>">
                                    </td>
                                    <td><?php
                                     echo $review;
                                    ?></td>
                                      <?php
                                        if($reise == ($accept + $review))
                                        {
                                        ?>
                                    <td>
                                         <input type="hidden" name="unique[]" id="unique<?php echo $fetch->zid; echo$a; ?>" value="<?php echo $ftch_data->xunique; ?>">
                                        <input type="text" name="acpt[]" value="" class="accepti<?php echo$i;?>" id="acpt<?php echo $fetch->zid; echo $a; ?>" readonly autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                     <td><input type="text" name="review[]" value="" id="review<?php echo $fetch->zid; echo$a; ?>" readonly autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                     <td>
                                        <?php
                                    }
                                    else{
                                    ?>
                                     <td>
                                      <input type="hidden" name="unique[]" id="unique<?php echo $fetch->zid; echo$a; ?>" value="<?php echo $ftch_data->xunique; ?>">
                                        <input type="text" name="acpt[]" id="acpt<?php echo $fetch->zid; echo$a; ?>" class="accepti<?php echo$i;?>" autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                        <?php
                                        if(mysqli_num_rows($ab) >0)
                                        {
                                          ?>

                                        
                                     <td><input type="text" name="review[]" id="review<?php echo $fetch->zid; echo$a; ?>" autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                     <?php
                                   }
                                   else
                                   {
                                    ?>
                                     <td><input type="text" name="review[]" id="review<?php echo $fetch->zid; echo$a; ?>" disabled autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                    <?php
                                   }
                                   ?>
                                     <td>

                                        <?php
                                    }
                                        $pending = $reise-($accept+$review);
                                        echo $pending;

                                        ?> 
                                        <input type="hidden" name="rvw" id="rvw<?php echo $fetch->zid; echo$a; ?>" value="<?php echo $pending; ?>">
                                        <!-- <input type="hidden" name="rvws" id="rvw<?php echo $i; ?>" value="<?php echo $pending; ?>"> -->

                                     </td>
                                      <td><?php
                                      if(mysqli_num_rows($check) > 0)
                                        {

                                       $file_array = $ftch_data->comp_cert;
                                       $array = explode(",",$file_array);
                                // print_r ($array);

                                 ?>
                                    <ul> 
                                    <?php
                                    foreach ($array as &$value)
                                    {
                                    ?>
                                    <li><a href="att_doc/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
                                        <?php
                                    }
                                }
                                    ?>
                                    </ul> 
                                </td>
                                 <?php
                                        if($reise == ($accept + $review))
                                        {
                                        ?>

                                 <td><textarea name="comment[]" id="commment<?php echo $fetch->zid; echo$a; ?>" disabled autocomplete ="off"></textarea></td> 
                                 <?php
                                 }
                                 else{
                                    ?>
                                    <td><textarea name="comment[]" id="commment<?php echo $fetch->zid; echo$a; ?>" autocomplete ="off"></textarea></td> 
                                    <?php
                                 }  
                                 ?>
                                </tr>

                          <script type="text/javascript">
                                $(document).ready(function(){
                             $("#acpt<?php echo $fetch->zid; echo $a; ?>").keyup(function(){
                                var raise = parseInt($('#rvw<?php echo $fetch->zid; echo $a; ?>').val());
                                var accept = parseInt($('#acpt<?php echo $fetch->zid; echo $a; ?>').val());
                                var review = parseInt($('#review<?php echo $fetch->zid; echo $a; ?>').val());
                                 var sum = parseInt(review) + parseInt(accept); 
                                 var rsunt = parseInt($('#rsunt<?php echo $i; ?>').val());                                 
                                  var acceptttl = parseInt($('#acceptttl<?php echo $i; ?>').val());
                                    var userInput = 0;
                                    var j = 1;
                                     document.querySelectorAll('.accepti<?php echo $i;?>').forEach(input => {

                                        var accept = parseInt($('#acpt<?php echo $fetch->zid; ?>'+j).val());



                                        const difference = rsunt - acceptttl;
                                        // Check if the user input matches the difference
                                       userInput = userInput + +accept;
                                         //alert(userInput);
                                        if (userInput == difference) {
                                            // Open the modal
                                        $('#myModal_<?php echo $i; ?>').modal('show');

                                             // document.getElementById('myModal_<?php echo $i; ?>').style.display = 'block';
                                        }
                                        j = j + +1;
                                        return userInput;

                                            //input.addEventListener('keyup', checkAndOpenModal);
                                        });
                                       window.addEventListener('click', function(event) {
                                        // alert(123);
                                            const modal = document.getElementById('myModal_<?php echo $i; ?>');
                                            if (event.target == modal) {
                                                modal.style.display = 'none';
                                            }
                                        });



                                 // var rsunt = $('#rsunt').val();
                                   // alert(userInput);
                                if(accept>raise)

                                {

                                    alert("You can accept maximum of "+raise);
                                     $('#acpt<?php echo $fetch->zid; echo$a; ?>').val('');
                                }
                                else if(sum >raise)
                                {
                                   
                                  alert("Check your inputs");
                                  $('#acpt<?php echo $fetch->zid; echo$a; ?>').val('');
                                  $('#review<?php echo $fetch->zid; echo$a; ?>').val('');
                                }
                               // else if (raise === accept) {
                                // else if (raise === accept) {
                                //     $('#myModal_<?php echo $i; ?>').modal('show');
                                //     //$('#itemsbmt<?php echo $fetch->zid; ?>').hide();

                                // }

                                // alert(raise);
                            });
                             $("#review<?php echo $fetch->zid; echo$a; ?>").keyup(function(){
                                var raise = parseInt($('#rvw<?php echo $fetch->zid; echo$a; ?>').val());

                                var review = parseInt($('#review<?php echo $fetch->zid; echo$a; ?>').val());
                                
                                 var accept = parseInt($('#acpt<?php echo $fetch->zid; echo$a; ?>').val());
                                 
                                  var sum = parseInt(review) + parseInt(accept);
                                if(review > raise)
                                {
                                  //alert("hello");
                                    alert("You can review maximum of "+raise);
                                    $('#review<?php echo $fetch->zid; echo$a; ?>').val('');
                                    
                                }
                                else if(sum >raise)
                                {
                                   
                                  alert("Check your inputs");
                                  $('#acpt<?php echo $fetch->zid; echo$a; ?>').val('');
                                  $('#review<?php echo $fetch->zid; echo$a; ?>').val('');
                                }
                                // alert(raise);
                            });
                         });
                            </script>

                                <?php
                                $a++;
                            }

                        }
                        else{
                              echo "<tr align='center'><td colspan='15'> No Records </td></tr>";
                             
                        }
                            ?>

                            </tbody>
                          
                            </table>
                              <?php
                            if(mysqli_num_rows($table) > 0)
                              {?>
                                <div id="myModal_<?php echo $i; ?>" class="modal">
                                     <div class="modal-dialog" style="width: 400px; height: 300px;">
                                        <div class="modal-content">
                                          <!-- <span class="close">&times;</span> -->
                                            <div class="modal-header">
                                               
                                               <h4 class="modal-title">Operation & Maintenance date For Project <b><?=$get_prj_dtls->pname?></b>,Subproject <b><?=$get_subprj_dtls->spname?></b> & Habitat <b><?=$fetch->habitatname?></b></h4>
                                            </div>
                                            <div class="modal-body">
                                             <input type="date" name="RemarkData_<?php echo $i; ?>" class="form-control">
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-primary" data-dismiss="modal" name="">ADD</button> 
                                               <!-- <button type="button" class="btn btn-danger" class="close-modal-button" data-dismiss="modal">Close</button>  -->
                                            </div>                                        
                                        </div>
                                     </div>
                                   </div> 
                                   <input type="hidden" value="<?php echo $i; ?>" name="flag_id">
                             <input type="submit" name="itemsbmt"  id="itemsbmt<?php echo $fetch->zid; ?>" value="SUBMIT"   class="btn btn-success mr-2" style="float: right;" >  
                             <?php
                           }
                           ?>
                            </form>
                        </td>
                    </tr>
        <tr>
                      <td colspan="14">
                       <div id="assigndetails<?php echo $fetch->zid; ?>" style = "border-style: solid; border-width: 5px; border-color: darkred;">
                       
                             <ul class="nav nav-pills" style="margin-left: 20px; margin-top: 10px;">
                                    <li class="active"><a href="#testing<?php echo $fetch->zid; ?>" data-toggle="tab">Testing Assignment</a>
                                    </li>
                                    <li><a href="#backwash<?php echo $fetch->zid; ?>" data-toggle="tab" >Backwash Assignment</a>
                                    </li>
                                   
                                </ul>
                                <div class="tab-content" style="margin-left: 20px; margin-right: 20px;">
                                <div class="tab-pane fade in active" id="testing<?php echo $fetch->zid; ?>">
                                     
                                  <form name="testing" method="POST">
                                        <h4>Testing Assignment</h4>
                                         <?php
                        $test_query = mysqli_query($con,"SELECT * FROM `main_test` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'");
                      
                        if(mysqli_num_rows($test_query) > 0)
                        {
                            $fetch_test = mysqli_fetch_object($test_query);
                            ?>
<!--                                         <div class="container" style="width: 80%";
 -->                                 <div class="row">
                                          <div class="col-lg-4">
                                           <div class="form-group">
                                           <label for="type_project">Type Of Project</label>
                                            <select name="type_project" id="type_project<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                              <option value="<?php echo $fetch_test->project_type; ?>"><?php echo $fetch_test->project_type; ?></option>
                                            </select>
                                            <input type="hidden" name="h1" id="h1" value="<?php echo $fetch->habitatname; ?>">
                                            </div>
                                          </div>
                                       
                                          
                                             
                                          
                                           <div class="col-lg-4">
                                            <div class="form-group">
                                            <label for="periodically_test">Periodically Testing Required</label>
                                             <select name="periodically_test" id="periodically_test<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                              <option value="<?php echo $fetch_test->req_testing; ?>"><?php echo $fetch_test->req_testing; ?></option>
                                            </select>
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                             
                                         
                                            <div class="form-group">
                                             <label for="person_assigned">Person Assigned</label>
                                            <select name="person_assigned" id="person_assigned<?php echo $fetch->zid; ?>" class="form-control operator">
                                                <?php
                                                $fullname = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_test->assign_person'");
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
                                $('#person_assigned<?php echo $fetch->zid; ?>').selectize({
                                sortField: 'text'
                                });
                                });
                                </script>
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                              
                                          
                                            <div class="form-group">
                                            <label for="mode">Mode</label>
                                               <select name="mode" id="mode<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                             <option value="<?php echo $fetch_test->mode; ?>"><?php echo $fetch_test->mode; ?></option>
                                            </select>
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                            
                                          
                                            <div class="form-group">
                                            <label for="1st_month">Day</label>
                                               <input type="text" name="1st_month" id="1st_month<?php echo $fetch->zid; ?>" class="form-control" value = "<?php echo $fetch_test->initial_month ; ?>" readonly>
                                            </div>
                                             <script type="text/javascript">
                                $(document).ready(function () {
                                $('#1st_month<?php echo $fetch->zid; ?>').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                  });
                                });
                                </script>
                                          </div>
                                        </div>
                                        <div class="row">
                                         
                                         <input type="submit" name="testupdate"  id="testupdate<?php echo $fetch->zid; ?>" value="UPDATE"   class="btn btn-success mr-2" style="float: right; margin-bottom: 20px;" > 
                                        
                                         </div> 
                                          <?php
                                }
                                else{
                                    ?>
                                    <div class="row">
                                          <div class="col-lg-4">
                                             
                                         
                                            <div class="form-group">
                                           <label for="type_project">Type Of Project</label>
                                            <select name="type_project" id="type_project<?php echo $fetch->zid; ?>" class="form-control">
                                              <option value="">--SELECT--</option>
                                              <option value="WTP">WTP</option>
                                              <option value="STP">STP</option>
                                              <option value="Medical">Medical</option>
                                              <option value="Power Plant">Power Plant</option>
                                              <option value="Street Light">Street Light</option>
                                            </select>
                                            <input type="hidden" name="h1" id="h1" value="<?php echo $fetch->habitatname; ?>">
                                            </div>
                                          </div>
                                       
                                          
                                             
                                          
                                           <div class="col-lg-4">
                                            <div class="form-group">
                                            <label for="periodically_test">Periodically Testing Required</label>
                                             <select name="periodically_test" id="periodically_test<?php echo $fetch->zid; ?>" class="form-control">
                                              <option value="">--SELECT--</option>
                                              <option value="Yes">YES</option>
                                               <option value="No">No</option>
                                            </select>
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                             
                                         
                                            <div class="form-group">
                                             <label for="person_assigned">Person Assigned</label>
                                            <select name="person_assigned" id="person_assigned<?php echo $fetch->zid; ?>" class="form-control operator">
                                              <option value="">--SELECT--</option>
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
                                $('#person_assigned<?php echo $fetch->zid; ?>').selectize({
                                sortField: 'text'
                                });
                                });
                                </script>
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                              
                                          
                                            <div class="form-group">
                                            <label for="mode">Mode</label>
                                               <select name="mode" id="mode<?php echo $fetch->zid; ?>" class="form-control">
                                              <option value="">--SELECT--</option>
                                               <option value="Weekly">Weekly</option>
                                              <option value="Monthly">Monthly</option>
                                              <option value="Quaterly">Quaterly</option>
                                               <option value="Half Yearly">Half yearly</option>
                                              <option value="Yearly">Yearly</option>
                                            </select>
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                            
                                          
                                            <div class="form-group">
                                            <label for="1st_month">1st Month</label>
                                               <input type="text" name="1st_month" id="1st_month<?php echo $fetch->zid; ?>" class="form-control">
                                            </div>
                                             <script type="text/javascript">
                                $(document).ready(function () {
                                $('#1st_month<?php echo $fetch->zid; ?>').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                  });
                                });
                                </script>
                                          </div>
                                        </div>
                                        <div class="row">
                                         
                                         <input type="submit" name="testsbmt"  id="testsbmt<?php echo $fetch->zid; ?>" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-bottom: 20px;" > 
                                        
                                         </div> 
                                    <?php

                                }
                                ?>
                                       <!-- </div> -->
                                     </form>

                                    </div>
                                  
                                     <div class="tab-pane fade" id="backwash<?php echo $fetch->zid; ?>">
                                        <h4>Backwash Assignment</h4>
                                        <form name="back_wash" method="Post">
                                       
                                       <!--  <div class="container"> -->
                                         <?php
                        $backwash_query = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'");
                      
                        if(mysqli_num_rows($backwash_query) > 0)
                        {
                            $fetch_backwash = mysqli_fetch_object($backwash_query);
                            ?>

                                        <div class="row">
                                          <div class="col-lg-4">
                                             
                                          
                                            <div class="form-group">
                                           <label for="main_periodic">Periodically Maintenance Required </label>
                                            <select name="main_periodic" id="main_periodic<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                            <option value="<?php echo $fetch_backwash->req_testing; ?>"><?php echo $fetch_backwash->req_testing; ?></option>  
                                            </select>
                                            <input type="hidden" name="h1" id="h1" value="<?php echo $fetch->habitatname; ?>">
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                              
                                            <div class="form-group">
                                            <label for="person_operating">Assigned Operator</label>
                                         
                                            <select name="person_operating" id="person_operating<?php echo $fetch->zid; ?>" class="form-control operator">
                                               <?php
                                                $fullname = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_backwash->assign_person'");
                                                $fetch_fullname = mysqli_fetch_object($fullname);
                                                ?>
                                                <option value="<?php echo $fetch_fullname->id ; ?>"><?php echo $fetch_fullname->fullname ; ?></option>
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
                                $('#person_operating<?php echo $fetch->zid; ?>').selectize({
                                sortField: 'text'
                                });
                                });
                                </script>
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                              
                                         
                                            <div class="form-group">
                                            <label for="mode_back_wash">Mode</label>
                                               <select name="mode_back_wash" id="mode_back_wash<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                                <option value="<?php echo $fetch_backwash->mode ;?> "><?php echo $fetch_backwash->mode ;?> </option>
                                            </select>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-lg-4">
                                           
                                         
                                            <div class="form-group">
                                             <label for="weekday">Day</label>
                                               <input type="text" name="weekday" id="weekday<?php echo $fetch->zid; ?>" class="form-control" value = "<?php echo $fetch_backwash->weekday ;?>" readonly>
                                            </div>
                                            <script type="text/javascript">
                                $(document).ready(function () {
                                $('#weekday<?php echo $fetch->zid; ?>').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                  });
                                });
                                </script>
                                          </div>
                                        </div>
                                        <div class="row">
                                  
                                         <input type="submit" name="washupdate"  id="washupdate<?php echo $fetch->zid; ?>" value="UPDATE"   class="btn btn-success mr-2" style="float: right; margin-bottom: 20px;" > 
                                       
                                         </div> 
                            <?php
                        }

                        else{
                        ?>
                                        <div class="row">
                                          <div class="col-lg-4">
                                             
                                          
                                            <div class="form-group">
                                           <label for="main_periodic">Periodically Maintenance Required </label>
                                            <select name="main_periodic" id="main_periodic<?php echo $fetch->zid; ?>" class="form-control">
                                              <option value="">--SELECT--</option>
                                              <option value="yes">YES</option>
                                               <option value="no">No</option>
                                            </select>
                                            <input type="hidden" name="h1" id="h1" value="<?php echo $fetch->habitatname; ?>">
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                              
                                            <div class="form-group">
                                            <label for="person_operating">Assigned Operator</label>
                                         
                                            <select name="person_operating" id="person_operating<?php echo $fetch->zid; ?>" class="form-control operator">
                                              <option value="0">--SELECT--</option>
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
                                $('#person_operating<?php echo $fetch->zid; ?>').selectize({
                                sortField: 'text'
                                });
                                });
                                </script>
                                            </div>
                                          </div>
                                        
                                          <div class="col-lg-4">
                                              
                                         
                                            <div class="form-group">
                                            <label for="mode_back_wash">Mode</label>
                                               <select name="mode_back_wash" id="mode_back_wash<?php echo $fetch->zid; ?>" class="form-control">
                                              <option value="">--SELECT--</option>
                                               <option value="Daily">Daily</option>
                                                <option value="Weekly">Weekly</option>
                                              <option value="Monthly">Monthly</option>
                                              <option value="Quaterly">Quaterly</option>
                                               <option value="Half Yearly">Half yearly</option>
                                              <option value="Yearly">yearly</option>
                                            </select>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-lg-4">
                                           
                                         
                                            <div class="form-group">
                                             <label for="weekday">WeekDay</label>
                                               <input type="text" name="weekday" id="weekday<?php echo $fetch->zid; ?>" class="form-control">
                                            </div>
                                            <script type="text/javascript">
                                $(document).ready(function () {
                                $('#weekday<?php echo $fetch->zid; ?>').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                  });
                                });
                                </script>
                                          </div>
                                        </div>
                                        <div class="row">
                                  
                                         <input type="submit" name="washsbmt"  id="washsbmt<?php echo $fetch->zid; ?>" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-bottom: 20px;" > 
                                       
                                         </div> 
                                         <?php
                                     }
                                     ?>
<!--                                        </div>
 -->                                     </form>
                                    </div>
                                  </div>

                       </div>
                       <script type="text/javascript">
  $(document).ready(function() {
  $("#myformnw<?=$i?>").submit(function(e) {
    e.preventDefault();
    $.ajax({
      type: "POST",
      url: "updt_ltcn.php",
      data: $('form.myrownw<?=$i?>').serialize(),
      success: function(data) {
        console.log(data);
        $("#GPSModal_<?=$fetchGPSDeta->id?>").modal("hide");
        $("#myformnw<?=$i?>")[0].reset();
         var mydt = $("#mydate").val();
        $.ajax({
                  url:"daily_travel.php",
                  data:{s_d:mydt},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#vn2").html(sd);
         }
        });
      }
    });
  });
});
  </script> 
<script>
// Form Validation
$(document).ready(function(){
    
$("#testsbmt<?php echo $fetch->zid; ?>").click(function(){
var project_type = $("#type_project<?php echo $fetch->zid; ?>").val(); 
// alert(project_type)  ; 
var test_periodically = $("#periodically_test<?php echo $fetch->zid; ?>").val();
var assigned_person = $("#person_assigned<?php echo $fetch->zid; ?>").val();
var mode = $("#mode<?php echo $fetch->zid; ?>").val();
var initial_month= $('#1st_month<?php echo $fetch->zid; ?>').val();
// var desc = $("#itemdesc").val();
// var tname = $("#tname").val();

// Checking for Blank Fields.
if(project_type == 0)
{
   
  $('#type_project<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
alert("Please provide project type");
$('#type_project<?php echo $fetch->zid; ?>').focus();
return false;
}
if( test_periodically == 0){
  $('#type_project<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
$('#periodically_test<?php echo $fetch->zid;?>').css("border","2px solid #ec1313");
alert("Please provide maintenance required");
$('#periodically_test<?php echo $fetch->zid; ?>').focus();
return false;
}
if( assigned_person == 0){
  $('#periodically_test<?php echo $fetch->zid; ?>,#type_project<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
$('.operator').css("border","2px solid #ec1313");
alert("Provide operator name");
$('#person_assigned<?php echo $fetch->zid; ?>').focus();
return false;
}
if( mode == 0){
    $('.operator').css("border","1px solid #D3D3D3");

  // $('#consumable').css("border","1px solid #D3D3D3");
   $('#periodically_test<?php echo $fetch->zid; ?>,#type_project<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
$('#mode<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
alert("Provide mode");
$('#mode<?php echo $fetch->zid; ?>').focus();
return false;
}
if( initial_month ==''){
    $('.operator').css("border","1px solid #D3D3D3");

  // $('#consumable').css("border","1px solid #D3D3D3");
   $('#periodically_test<?php echo $fetch->zid; ?>,#type_project<?php echo $fetch->zid; ?>,#mode<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
$('#1st_month<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
alert("Select date");
$('#1st_month<?php echo $fetch->zid; ?>').focus();
return false;
}
// if( desc ==''){
//   $('#consumable').css("border","1px solid #D3D3D3");
//      $('#itemname, #itemno, #itemcode, #itemtype').css("border","1px solid #D3D3D3");

// $('#itemdesc').css("border","2px solid #ec1313");
// alert("Provide description ");
// $('#itemdesc').focus();
// return false;
// }

else {
    return true;
}

});
$("#washsbmt<?php echo $fetch->zid; ?>").click(function(){
// var project_type = $("#type_project<?php echo $fetch->zid; ?>").val(); 
// alert(project_type)  ; 
var test_periodically = $("#main_periodic<?php echo $fetch->zid; ?>").val();
var assigned_person = $("#person_operating<?php echo $fetch->zid; ?>").val();
var mode = $("#mode_back_wash<?php echo $fetch->zid; ?>").val();
var initial_month= $('#weekday<?php echo $fetch->zid; ?>').val();
// var desc = $("#itemdesc").val();
// var tname = $("#tname").val();

// Checking for Blank Fields.
// if(project_type == 0)
// {
   
//   $('#type_project<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
// alert("Please provide project type");
// $('#type_project<?php echo $fetch->zid; ?>').focus();
// return false;
// }
if( test_periodically == 0){
  // $('#periodically_test<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
$('#main_periodic<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
alert("Please provide maintenance required");
$('#main_periodic<?php echo $fetch->zid; ?>').focus();
return false;
}
if( assigned_person == 0){
  $('#main_periodic<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
$('.operator').css("border","2px solid #ec1313");
alert("Provide operator name");
$('.operator').focus();
return false;
}
if( mode == 0){
    $('.operator').css("border","1px solid #D3D3D3");
  // $('#consumable').css("border","1px solid #D3D3D3");
   $('#main_periodic<?php echo $fetch->zid;?>').css("border","1px solid #D3D3D3");
$('#mode_back_wash<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
alert("Provide mode");
$('#mode_back_wash<?php echo $fetch->zid; ?>').focus();
return false;
}
if( initial_month ==''){
    $('.operator').css("border","1px solid #D3D3D3");
  // $('#consumable').css("border","1px solid #D3D3D3");
   $('#main_periodic<?php echo $fetch->zid;?>,#mode_back_wash<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
$('#weekday<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
alert("Select week");
$('#weekday<?php echo $fetch->zid; ?>').focus();
return false;
}
// if( desc ==''){
//   $('#consumable').css("border","1px solid #D3D3D3");
//      $('#itemname, #itemno, #itemcode, #itemtype').css("border","1px solid #D3D3D3");

// $('#itemdesc').css("border","2px solid #ec1313");
// alert("Provide description ");
// $('#itemdesc').focus();
// return false;
// }

else {
    return true;
}

});
});

</script>
                      </td>
                    </tr>
                    
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='16'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['spname']))
    {
   echo $pagination;
    } 
?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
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
<?php
}
?>