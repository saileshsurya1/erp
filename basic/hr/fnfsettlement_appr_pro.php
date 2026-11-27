<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: fnfsettlement_appr_pro.php
            # About Page: This page is used for enter approvals and details from different admins.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-08-11 

            # Modification By: Sradha Suman Behera
            # Modification Date: 2021-09-03

            # Linked Page(s): mng_fnfsettlement_statement.php,get_empdata_resign.php(AJAX)
            # Database Tables: mstr_emp,hr_employee_service_register,fin_fnf,hr_department,hr_location,hr_fnf_hrentry,hr_fnf_deptentry,hr_fnf_adminentry,hr_fnf_financeentry,hr_fnf_supadmentry

        -->
<?php

   if(isset($_POST['submit_hr'])) // Add HR cODE
      {
          
          $resig_idhr = $_POST['resig_id'];
          
          //Checking for existance of resignation ID
           $chkext = mysqli_query($con,"SELECT `resig_id`,`id` FROM `hr_fnf_hrentry` WHERE `resig_id` ='$resig_idhr' AND `hr_clearance` = 'no' ");
            $ftchdata = mysqli_fetch_object($chkext);
              
            if(mysqli_num_rows($chkext) > 0)
                 {
				  $hrentry_idup = $ftchdata->id;
                  $memp1 = $_POST['emp'];
                  $hrentry_id =$ftchdata->id;
                  $srvc_reg_id1 = $_POST['srvc_reg_id'];
                  $lv_b = $_POST['lvb'];
                  $lv_ec = $_POST['lvec'];
	              $noticeprdapc = $_POST['noticeprdapc'];
                  $address = mysqli_real_escape_string($con,$_POST['comm_details']);
                  
                  $hr_clearance = mysqli_real_escape_string($con,$_POST['hr_clearance']);

	              $clearance_by = $_SESSION['ERP_SESS_ID'];

                  $clearance_on = date('Y-m-d H:i:s');
                      $upd_hrentry="UPDATE `hr_fnf_hrentry` SET `comm_details` = '$address', `hr_clearance` = '$hr_clearance', `clearance_by` = '$clearance_by', `clearance_on` = '$clearance_on', `lv_encash` = '$lv_ec' WHERE `id`=".$hrentry_idup;

                  $updhrentry = mysqli_query($con, $upd_hrentry);
                  
                  if($updhrentry){
                        // -------Loop for message entry.
                            
                             $resig_idhrmsg = $_POST['resig_id'];
                             $hr_message = mysqli_real_escape_string($con,$_POST['hr_message']);
                             $msg_by = $_SESSION['ERP_SESS_ID'];

                             $message_on = date('Y-m-d H:i:s');

                             $hrmsgentry="INSERT INTO `hr_fnf_hrentrymsg` (`hrentry_id`, `resig_id`, `hr_message`, `message_on`, `msg_by`,`status`) VALUES ('$hrentry_idup', '$resig_idhrmsg', '$hr_message', '$message_on','$msg_by', '1')";

                             $hrmsgentry2 = mysqli_query($con , $hrmsgentry);
							 
							 //HR Salary balance update.
							 
							 if($_POST['months']){   
                                 //echo $hrentry_idup;
                                            $hrsalb_del1= mysqli_query($con,"DELETE FROM `hr_fnf_hrsalbalance_entry` WHERE `hrentry_id`= '$hrentry_idup' ");
											//echo mysqli_error($con);
                                                  
                                      // -------Loop for salary balance entry.
                                       $month_count1 = count($_POST['months']);
                                        for($j = 0; $j < $month_count1;  $j++)
                                            {
                                           if($_POST['months'][0]!="") 
                                                {

                                                   $months1 = mysqli_real_escape_string($con,$_POST['months'][$j]);
                                                   $amounts1 = mysqli_real_escape_string($con,$_POST['amounts'][$j]);
                                                   $created_by1 = $_SESSION['ERP_SESS_ID'];
                                                   $created_on1 = date('Y-m-d H:i:s');

                                                     $salqry="INSERT INTO `hr_fnf_hrsalbalance_entry` (`hrentry_id`, `resig_id`, `months`, `amount`, `created_on`, `created_by`,`status`) VALUES ('$hrentry_idup', '$resig_idhrmsg', '$months1', '$amounts1', '$created_on1', '$created_by1', '1')";

                                                     $salqry_rs = mysqli_query($con , $salqry);
                                                     //echo mysqli_error($con);
                                                 }
                                             } 
                                     
                                               }else{
												   
												   $hrsalb_del12= mysqli_query($con,"DELETE FROM `hr_fnf_hrsalbalance_entry` WHERE `hrentry_id`= '$hrentry_idup' ");
											   }
                             
                                }
               } 
        else{
    
          $memp1 = $_POST['emp'];
          $resig_idhr = $_POST['resig_id'];
          $srvc_reg_id1 = $_POST['srvc_reg_id'];
          $lv_encash = $_POST['lvec'];
          $lv_balance = $_POST['lvb'];
	      $noticeprdapc = $_POST['noticeprdapc'];
          $address = mysqli_real_escape_string($con,$_POST['comm_details']);
          $hr_message = mysqli_real_escape_string($con,$_POST['hr_message']);
          $hr_clearance = mysqli_real_escape_string($con,$_POST['hr_clearance']);
          $created_by = $_SESSION['ERP_SESS_ID'];

          $created_on = date('Y-m-d H:i:s');
	      $clearance_by = $_SESSION['ERP_SESS_ID'];

          $clearance_on = date('Y-m-d H:i:s');
               $inrthrqry = "INSERT INTO `hr_fnf_hrentry` (`memp_id`,`resig_id`, `srvc_reg_id`, `comm_details`, `hr_clearance`, `clearance_by`, `clearance_on`,`created_by`,`created_on`, `status`) VALUES ('$memp1','$resig_idhr', '$srvc_reg_id1','$address', '$hr_clearance', '$clearance_by','$clearance_on','$created_by', '$created_on','1')";

                 $inrthrqryrs = mysqli_query($con, $inrthrqry);
                  
                 $last_id = mysqli_insert_id($con);
                 if($inrthrqryrs){
                          // -------Loop for message entry.
                         // echo $last_id;  
                         $resig_idhr2 = $_POST['resig_id'];
                         $hr_message = mysqli_real_escape_string($con,$_POST['hr_message']);
                         $msg_by = $_SESSION['ERP_SESS_ID'];

                         $message_on = date('Y-m-d H:i:s');

                         $hrmsgentry2="INSERT INTO `hr_fnf_hrentrymsg` (`hrentry_id`, `resig_id`, `hr_message`, `msg_by`,`message_on`,`status`) VALUES ('$last_id', '$resig_idhr2', '$hr_message', '$msg_by','$message_on', '1')";

                            $sql1 = mysqli_query($con , $hrmsgentry2);
                            if($sql1){
                              if($_POST['months']){            
            
            
                                      // -------Loop for documents entry.
                                       $month_count = count($_POST['months']);
                                        for($i = 0; $i < $month_count;  $i++)
                                            {
                                           if($_POST['months'][0]!="") 
                                                {

                                                   $months = mysqli_real_escape_string($con,$_POST['months'][$i]);
                                                   $amounts = mysqli_real_escape_string($con,$_POST['amounts'][$i]);
                                                   $created_by1 = $_SESSION['ERP_SESS_ID'];
                                                   $created_on1 = date('Y-m-d H:i:s');

                                                     $salqry="INSERT INTO `hr_fnf_hrsalbalance_entry` (`hrentry_id`, `resig_id`, `months`, `amount`, `created_on`, `created_by`,`status`) VALUES ('$last_id', '$resig_idhr', '$months', '$amounts', '$created_on1', '$created_by1', '1')";

                                                     $salqry_rs = mysqli_query($con , $salqry);
                                                     //echo mysqli_error($con);
                                                 }
                                             } 
                                     
                                               }
                                         }
         
         
                        
                        }
						
	  
	  }
	  //header("location: mng_fnfsettlement_statement.php");
       if($_SESSION['ltypes']=="fullnfinal1"){?>
        <script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";</script>
<?php
       } else {
       ?>
       <script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mng_fnfsettlement_statement.php";</script>
<?php 
    }
   }
      
?>
<!---------------------Ending of Hr Entry Insert Code----------------------------->


<!---------------------Starting of Department Entry Insert Code------------------->
<?php

  if(isset($_POST['submit_dept'])) // Add Department code
  {
     
      $resig_iddh = $_POST['resig_id'];
      
      //Checking for existance of resignation ID in Dept_entry
   $chkext1 = mysqli_query($con,"SELECT `resig_id`,`id` FROM `hr_fnf_deptentry` WHERE `resig_id` ='$resig_iddh' ");
   $ftchdata1 = mysqli_fetch_object($chkext1);
     
   if(mysqli_num_rows($chkext1) > 0)
     {
       $resig_dp2 = $_POST['resig_id'];
       $mempid_dp2 = $_POST['emp'];
       $service_dp2 = $_POST['service'];
       $dochndover2 = $_POST['dochndover'];
      
       $dept_clearance2 = $_POST['dept_clearance'];
   
      
       $clearance_by2 = $_SESSION['ERP_SESS_ID'];
       $clearance_on2 = date('Y-m-d H:i:s');
      //Update code for department entry
              $deptentry_id = $ftchdata1->id;
               $updatedeptqry = mysqli_query($con, "UPDATE `hr_fnf_deptentry` SET `dochndover` = '$dochndover2', `dept_clearance` = '$dept_clearance2', `clearance_dt` = '$clearance_on2', `clearance_by` = '$clearance_by2' WHERE `id`=".$deptentry_id);
                //echo mysqli_error($con);
                             if($updatedeptqry){
       
                      //echo 'update';
                                     // ------- message entry.
                                      if($_POST['dept_message']){       
                             
                                      
                                      $dept_message2 = mysqli_real_escape_string($con,$_POST['dept_message']);
                                      $msg_by2 = $_SESSION['ERP_SESS_ID'];

                                      $message_on2 = date('Y-m-d H:i:s');

                                      $deptmsgentryqry2="INSERT INTO `hr_fnf_deptentrymsg` (`deptentry_id`, `resig_id`, `dept_message`, `msg_by`,`msg_on`,`status`) VALUES ('$deptentry_id', '$resig_dp2', '$dept_message2', '$msg_by2','$message_on2', '1')";

                                      $deptmsgentry2 = mysqli_query($con , $deptmsgentryqry2);
                                          
                           //echo 'msg';
                                      }
        
                                      if($_POST['documents']){            
                                               $doc_del1= mysqli_query($con,"DELETE FROM `hr_fnf_dept_dochndover` WHERE `deptentry_id`= '$deptentry_id' ");
											//echo mysqli_error($con);
            
                                      // -------Loop for documents entry.
                                       $doc_results2 = count($_POST['documents']);
                                        for($i = 0; $i < $doc_results2;  $i++)
                                            {
                                           if($_POST['documents'][0]!="") 
                                                {

                                                   $document2 = mysqli_real_escape_string($con,$_POST['documents'][$i]);
                                                   $created_by2 = $_SESSION['ERP_SESS_ID'];
                                                   $created_on2 = date('Y-m-d H:i:s');

                                                     $docqry2="INSERT INTO `hr_fnf_dept_dochndover` (`resig_id`,`deptentry_id`, `document`, `created_on`, `created_by`,`status`) VALUES ('$resig_dp2', '$deptentry_id', '$document2', '$created_on2', '$created_by2', '1')";

                                                     $doc2 = mysqli_query($con , $docqry2);
                                                   //echo 'update doc';
                                                 }
                                             } 
                                     
                                                }
                                                 else{
												   
												   $doc_del2= mysqli_query($con,"DELETE FROM `hr_fnf_dept_dochndover` WHERE `deptentry_id`= '$deptentry_id' ");
											   }
                             
                                           if($_POST['pndngworks']){
                                               $pndngwrk_del1= mysqli_query($con,"DELETE FROM `hr_fnf_dept_pndngwork` WHERE `deptentry_id`= '$deptentry_id' ");
											//echo mysqli_error($con);
            
                                              //------=Loop for pending work entry. 
                                            $pndngwrk_results2 = count($_POST['pndngworks']);
                                            for($i = 0; $i < $pndngwrk_results2;  $i++)
                                                {
                                                if($_POST['pndngworks'][0]!="") 
                                                     {

                                                         $pndngwork2 = mysqli_real_escape_string($con,$_POST['pndngworks'][$i]);
                                                   $created_by3 = $_SESSION['ERP_SESS_ID'];
                                                   $created_on3 = date('Y-m-d H:i:s');

                                                         $pendngqry2="INSERT INTO `hr_fnf_dept_pndngwork` (`resig_id`,`deptentry_id`, `pndngwork`, `created_on`, `created_by`,`status`) VALUES ('$resig_dp2','$deptentry_id', '$pndngwork2', '$created_on3', '$created_by3', '1')";

                                                          $pndwrk2 = mysqli_query($con , $pendngqry2);
                                                           //echo mysqli_error($con);
                                                           //echo 'update pending';
                                                     }
                                                 }  
                         
       
                                                                     }
                                                  else{
												   
												   $pndngwrk_del2= mysqli_query($con,"DELETE FROM `hr_fnf_dept_pndngwork` WHERE `deptentry_id`= '$deptentry_id' ");
											   }
   }
   }
      else{
     
//Insert code for department entry
           $dochndover = $_POST['dochndover'];
           $dept_message = $_POST['dept_message'];
           $dept_clearance = $_POST['dept_clearance'];
           $resigid_dp = $_POST['resig_id'];
           $mempid_dp = $_POST['emp'];
           $srvcid_dp = $_POST['service'];
           $clearance_by = $_SESSION['ERP_SESS_ID'];
           $clearance_on = date('Y-m-d H:i:s');									
           $created_by = $_SESSION['ERP_SESS_ID'];
           $created_on = date('Y-m-d H:i:s');

$inrtdeptqry="INSERT INTO `hr_fnf_deptentry` (`memp_id`,`resig_id`,`srvc_reg_id`, `dochndover`, `dept_clearance`, `clearance_dt`,`clearance_by`, `created_by`, `created_on`, `status`) VALUES ('$mempid_dp','$resigid_dp', '$srvcid_dp', '$dochndover', '$dept_clearance', '$clearance_on', '$clearance_by', '$created_by', '$created_on', '1')";

$sqlqry_dept = mysqli_query($con , $inrtdeptqry);
 
$deptentry_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`


if($sqlqry_dept) 
 {

                                   // ------- message entry.
                                           if($_POST['dept_message']){  
                                      
                                      $dept_message = mysqli_real_escape_string($con,$_POST['dept_message']);
                                      $msg_by = $_SESSION['ERP_SESS_ID'];

                                      $msg_on = date('Y-m-d H:i:s');

                                      $deptmsgentryqry="INSERT INTO `hr_fnf_deptentrymsg` (`resig_id`,`deptentry_id`, `dept_message`, `msg_by`,`msg_on`,`status`) VALUES ('$resigid_dp','$deptentry_id', '$dept_message', '$msg_by','$msg_on', '1')";

                                      $deptmsgentry = mysqli_query($con , $deptmsgentryqry);
                                         /*echo mysqli_error($con);*/
                                           }

                                    // ------- documents entry.
                                       if($_POST['documents']){  
                                                   // -------Loop for documents entry.
                                         $doc_results = count($_POST['documents']);
                                            for($i = 0; $i < $doc_results;  $i++)
                                              {
                                               if($_POST['documents'][0]!="") {

                                               $document = mysqli_real_escape_string($con,$_POST['documents'][$i]);

                                               $docqry="INSERT INTO `hr_fnf_dept_dochndover` (`resig_id`,`deptentry_id`, `document`, `created_on`, `created_by`,`status`) VALUES ('$resigid_dp','$deptentry_id', '$document', '$created_on', '$created_by', '1')";

                                                $docentry = mysqli_query($con , $docqry);
                                                /*echo mysqli_error($con);*/
                                                     }
                                              } 
                                       }
    
    
    
                                    // ------- pending works entry.
                                       if($_POST['pndngworks']){  
                                              //------=Loop for pending work entry. 
                                          $pndngwrk_results = count($_POST['pndngworks']);
                                             for($i = 0; $i < $pndngwrk_results;  $i++)
                                             {
                                                if($_POST['pndngworks'][0]!="") {

                                                 $pndngwork = mysqli_real_escape_string($con,$_POST['pndngworks'][$i]);

                                                 $pendngqry="INSERT INTO `hr_fnf_dept_pndngwork` (`resig_id`,`deptentry_id`, `pndngwork`, `created_on`, `created_by`,`status`) VALUES ('$resigid_dp','$deptentry_id', '$pndngwork', '$created_on', '$created_by', '1')";

                                                 $pendngentry = mysqli_query($con , $pendngqry);
                                                 /*echo mysqli_error($con);*/
                                                    }
                                                    }  //ending of loop for pending work.
   
                                         }//ending of if clause.
      }

  }//ending of main else.
      //header("location: mng_fnfsettlement_statement.php");
  if($_SESSION['ltypes']=="fullnfinal1"){?>
        <script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";</script>
<?php
       } else {
     ?>
       <script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mng_fnfsettlement_statement.php";</script>
<?php 
}
  }//ending of main if.
?>
<!---------------------Ending of Department Entry Insert Code------------------->

<!---------------------Starting of Admin Entry Insert Code------------------->
<?php

  if(isset($_POST['submit_admin'])) // Add query
  {
      $empdh = $_POST['emp'];
      $resig_idadm = $_POST['resig_id'];
     
      //Checking for existance of resignation ID in Dept_entry
   $chkext2 = mysqli_query($con,"SELECT `resig_id`,`id` FROM `hr_fnf_adminentry` WHERE `resig_id` ='$resig_idadm' AND `admin_clearance` = 'no' ");
   $ftchdata2 = mysqli_fetch_object($chkext2);
     
   if(mysqli_num_rows($chkext2) > 0)
     {
      // echo 'hi';
//Update code for department entry
               $adminntry_id = $ftchdata2->id;
	           $asset_pen_charges = $_POST['sum_total'];
	           $admin_clearance = $_POST['admin_clearance'];
	           $asset_pen_charges = $_POST['sum_total'];
	           $clearance_dt = date('Y-m-d H:i:s');
	           $clearance_by = $_SESSION['ERP_SESS_ID'];
               $updatedeptqry = "UPDATE `hr_fnf_adminentry` SET `admin_clearance` = '$admin_clearance', `clearance_by` = '$clearance_by', `clearance_dt` = '$clearance_dt', `asset_pen_charges` = '$asset_pen_charges' WHERE `id`=".$adminntry_id;
               $updeptentry = mysqli_query($con, $updatedeptqry);
             //echo mysqli_error($con);
                             if($updeptentry){
                                 //echo "hi";
                                      $admin_message = $_POST['admin_message'];
                                     if($admin_message !== ''){
                                     // ------- message entry.
                             
                                      $resig_idadm = $_POST['resig_id'];
                                      $admin_message = mysqli_real_escape_string($con,$_POST['admin_message']);
                                      $msg_by = $_SESSION['ERP_SESS_ID'];

                                      $message_on = date('Y-m-d H:i:s');

                                      $admmsgentryqry="INSERT INTO `hr_fnf_adminentrymsg` (`adminentry_id`, `resig_id`, `admin_message`, `msg_by`,`msg_on`,`status`) VALUES ('$adminntry_id', '$resig_idadm', '$admin_message', '$msg_by','$message_on', '1')";

                                      $admmsgentry = mysqli_query($con , $admmsgentryqry);
									 }
								 
									 
									 
									 $doc_results3 = count($_POST['asset_no']);
                                       for($i = 0; $i < $doc_results3;  $i++)
                                           {
                                           if($_POST['asset_no'][0]!="") {
                                        $admientry_id = $ftchdata2->id;
                                        $resig_id = $_POST['resig_id'];
                                        $asset_id = $_POST['asset_id'][$i];
                                        $asset_no = mysqli_real_escape_string($con,$_POST['asset_no'][$i]);
                                        $reco_status = mysqli_real_escape_string($con,$_POST['reco_status'][$i]);
                                        $charges = mysqli_real_escape_string($con,$_POST['charges'][$i]);

                                         $assetqry_up="UPDATE `hr_fnf_adminassetdtls` SET `charges` = '$charges' WHERE `adminentry_id`='$admientry_id' AND `resig_id`= '$resig_id' AND `id`='$asset_id'";

                                          $sql3 = mysqli_query($con , $assetqry_up);
                                          //echo mysqli_error($con);
                                            }
                                             } 
									 
				
   }
   }
      else{
     
//Insert code for admin entry
      $empdh = $_POST['emp'];
      $resig_idadm = $_POST['resig_id'];
      $srvc_id = $_POST['srvc_id'];
      $asset_no = $_POST['asset_no'];
      $dept_message = $_POST['reco_status'];
      $charges = $_POST['charges'];
      $sum_total = $_POST['sum_total'];
      $admin_clearance = $_POST['admin_clearance'];
      $admin_message = $_POST['admin_message'];
      $clearance_by = $_SESSION['ERP_SESS_ID'];
      $created_by = $_SESSION['ERP_SESS_ID'];
      $created_on = date('Y-m-d H:i:s');
         

$inrtadmqry="INSERT INTO `hr_fnf_adminentry` (`memp_id`,`srvc_reg_id`,`resig_id`, `asset_pen_charges`, `admin_clearance`,`clearance_dt`,`clearance_by`, `created_by`, `created_on`, `status`) VALUES ('$empdh','$srvc_id','$resig_idadm','$sum_total', '$admin_clearance', '$created_on', '$clearance_by', '$created_by', '$created_on', '1')";

$sqlqry_admn = mysqli_query($con , $inrtadmqry);
 
$adminentry_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`


if($sqlqry_admn) 
 {

                                   // ------- message entry.
                             
                                      $resig_iddh = $_POST['resig_id'];
                                      $admin_message = mysqli_real_escape_string($con,$_POST['admin_message']);
                                      $msg_by = $_SESSION['ERP_SESS_ID'];

                                      $message_on = date('Y-m-d H:i:s');

                                      $admnmsgentryqry="INSERT INTO `hr_fnf_adminentrymsg` (`adminentry_id`,`resig_id`, `admin_message`, `msg_by`,`msg_on`,`status`) VALUES ('$adminentry_id','$resig_iddh', '$admin_message', '$msg_by','$message_on', '1')";

                                      $admnmsgentry = mysqli_query($con , $admnmsgentryqry);
                                      //echo mysqli_error($con);

        
  // -------Loop for documents entry.
$doc_results3 = count($_POST['asset_no']);
for($i = 0; $i < $doc_results3;  $i++)
  {
    if($_POST['asset_no'][0]!="") {
        $resig_iddh = $_POST['resig_id'];
        $asset_no = mysqli_real_escape_string($con,$_POST['asset_no'][$i]);
        $reco_status = mysqli_real_escape_string($con,$_POST['reco_status'][$i]);
        $charges = mysqli_real_escape_string($con,$_POST['charges'][$i]);

$assetqry="INSERT INTO `hr_fnf_adminassetdtls` (`adminentry_id`, `resig_id`,`asset_no`,`reco_status`, `charges`, `created_on`, `created_by`,`status`) VALUES ('$adminentry_id', '$resig_iddh', '$asset_no', '$reco_status', '$charges', '$created_on', '$created_by', '1')";

$sql3 = mysqli_query($con , $assetqry);
    //echo mysqli_error($con);
  }
 } 

   
}
      }
//header("location: mng_fnfsettlement_statement.php");
      if($_SESSION['ltypes']=="fullnfinal1"){?>
        <script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";</script>
<?php
       } else {
    ?>
      <script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mng_fnfsettlement_statement.php";</script>
<?php 
   }
  }
?>


<!---------------------Ending of Admin Entry Insert Code----------------------------->

<!---------------------Starting of Finance Entry Insert Code----------------------------->
<?php

  if(isset($_POST['submit_fin'])) // Add query
  {
     
      $resig_idfin = $_POST['resig_id'];
     
      //Checking for existance of resignation ID in Finance_entry
   $chkext3 = mysqli_query($con,"SELECT `resig_id`,`id` FROM `hr_fnf_financeentry` WHERE `resig_id` ='$resig_idfin' AND `fin_clearance` = 'no' ");
   $ftchdata3 = mysqli_fetch_object($chkext3);
     
   if(mysqli_num_rows($chkext3) > 0)
     {
       
//Update code for department entry
         $finentry_id = $ftchdata3->id;
         $emp_fin = $_POST['emp'];
         $resig_idfin = $_POST['resig_id'];
         $srvc_idfin = $_POST['srvc_id'];
         $early_sal = $_POST['early_sal'];
         $early_sal2  =floatval($early_sal);
         $l_adv = $_POST['l_adv'];
         $l_adv2  =floatval($l_adv);
         $aset_fin = $_POST['asset_fin'];
         $aset_fin2  =floatval($aset_fin);
         $exp_due = $_POST['exp_due'];
         $exp_due2  =floatval($exp_due);
         $other_due = $_POST['other_due'];
         $other_due2  =floatval($other_due);
         $fin_clearance = $_POST['fin_clearance'];
        
         $total_due = $early_sal2+$l_adv2+$aset_fin2+$exp_due2+$other_due2;
         $clearance_by = $_SESSION['ERP_SESS_ID'];
         $clearance_on = date('Y-m-d H:i:s');
         $created_by = $_SESSION['ERP_SESS_ID'];
         $created_on = date('Y-m-d H:i:s');
               $updatefinqry = mysqli_query($con, "UPDATE `hr_fnf_financeentry` SET `earlysal_due`= '$early_sal2', `loanadv_due` = '$l_adv2', `assetfin_due` = '$aset_fin2', `expense_due` = '$exp_due2', `other_due`= '$other_due2', `total_due` = '$total_due',`fin_clearance` = '$fin_clearance', `clearance_on` = '$clearance_on', `clearance_by` = '$clearance_by' WHERE `id`=".$finentry_id);
               
       //echo mysqli_error($con);
                             if($updatefinqry){
                                 //echo 'hi';
       
                                     // ------- message entry.
                             
                                     $resig_idfin = $_POST['resig_id'];
                                      $fin_message = mysqli_real_escape_string($con,$_POST['fin_message']);
                                      $msg_by = $_SESSION['ERP_SESS_ID'];

                                      $message_on = date('Y-m-d H:i:s');

                                      $finmsgentryqry1="INSERT INTO `hr_fnf_financeentrymsg` (`financeentry_id`,`resig_id`, `fin_message`, `created_by`,`created_on`,`status`) VALUES ('$finentry_id','$resig_idfin', '$fin_message', '$msg_by','$message_on', '1')";

                                      $finmsgentry1 = mysqli_query($con , $finmsgentryqry1);
                                      //echo mysqli_error($con);
   }
   }
      else{
     
//Insert code for admin entry
         $emp_fin = $_POST['emp'];
         $resig_idfin = $_POST['resig_id'];
         $srvc_idfin = $_POST['srvc_id'];
         $early_sal = $_POST['early_sal'];
         $early_sal1  =floatval($early_sal);
         $l_adv = $_POST['l_adv'];
         $l_adv1  =floatval($l_adv);
         $aset_fin = $_POST['asset_fin'];
         $aset_fin1  =floatval($aset_fin);
         $exp_due = $_POST['exp_due'];
         $exp_due1  =floatval($exp_due);
         $other_due = $_POST['other_due'];
         $other_due1  =floatval($other_due);
         $fin_clearance = $_POST['fin_clearance'];
        
         $total_due = $early_sal1+$l_adv1+$aset_fin1+$exp_due1+$other_due1;
         $clearance_by = $_SESSION['ERP_SESS_ID'];
         $clearance_on = date('Y-m-d H:i:s');
         $created_by = $_SESSION['ERP_SESS_ID'];
         $created_on = date('Y-m-d H:i:s');

$inrtfinqry="INSERT INTO `hr_fnf_financeentry` (`memp_id`,`resig_id`, `srvc_reg_id`,`earlysal_due`, `loanadv_due`, `assetfin_due`, `expense_due`, `other_due`,`total_due`, `fin_clearance`, `clearance_by`,`clearance_on`,`created_by`, `created_on`, `status`) VALUES ('$emp_fin','$resig_idfin','$srvc_idfin','$early_sal1', '$l_adv1', '$aset_fin1', '$exp_due1', '$other_due1', '$total_due','$fin_clearance', '$clearance_by','$clearance_on','$created_by', '$created_on', '1')";

$sqlinqry_fin = mysqli_query($con , $inrtfinqry);
 
$financeentry_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`
//echo mysqli_error($con);
if($sqlinqry_fin) 
 {

                                   // ------- message entry.
                             
                                      $resig_idfin = $_POST['resig_id'];
                                      $fin_message = mysqli_real_escape_string($con,$_POST['fin_message']);
                                      $msg_by = $_SESSION['ERP_SESS_ID'];

                                      $message_on = date('Y-m-d H:i:s');

                                      $finmsgentryqry="INSERT INTO `hr_fnf_financeentrymsg` (`financeentry_id`,`resig_id`, `fin_message`, `created_by`,`created_on`,`status`) VALUES ('$financeentry_id','$resig_idfin', '$fin_message', '$msg_by','$message_on', '1')";

                                      $finmsgentry = mysqli_query($con , $finmsgentryqry);
         //echo mysqli_error($con);

    
}
      }
//header("location: mng_fnfsettlement_statement.php");
      if($_SESSION['ltypes']=="fullnfinal1"){?>
        <script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";</script>
<?php
       } else {
     ?>
      <script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mng_fnfsettlement_statement.php";</script>
<?php 
   }
  }
?>
<!---------------------Ending of Finance Entry Insert Code----------------------------->


<!---------------------Starting of Super Admin Entry Insert Code----------------------------->

<?php

  if(isset($_POST['submit_sa'])) // Add query
  {
     
      $resig_idsa = $_POST['resig_id'];
      
      //Checking for existance of resignation ID in Dept_entry
   $chkext4 = mysqli_query($con,"SELECT `resig_id`,`id` FROM `hr_fnf_supadmentry` WHERE `resig_id` ='$resig_idsa' ");
   $ftchdata4 = mysqli_fetch_object($chkext4);
     
   if(mysqli_num_rows($chkext4)>0)
     {
//echo 'hi';
//Update code for super admin entry
      $supaentry_id = $ftchdata4->id;
      $empsa = $_POST['emp'];
      $resig_idsa = $_POST['resig_id'];
      $srvc_idsa = $_POST['srvc_id'];
      //echo $resig_idfin;
      $sal_amount = $_POST['sal_amount'];
      $lv_encsh = $_POST['lv_encsh'];
      $ded = $_POST['ded'];
      $fin_due = $_POST['fin_due'];
      $adm_due = $_POST['adm_due'];
      $fnl_payment = $_POST['fnl_payment'];
      $dor = $_POST['dor'];
      $noticeprd = $_POST['noticeprd'];
      $lwd = $_POST['lwd'];
      $awd = $_POST['alwd'];
      $dif = $_POST['dif'];
      $pds = $_POST['pds'];
      $waiver_acpt = $_POST['waiver_acpt'];
      $sa_clearance = $_POST['sa_clearance'];
      
      $created_by = $_SESSION['ERP_SESS_ID'];
      $created_on = date('Y-m-d H:i:s');
      $clearance_by = $_SESSION['ERP_SESS_ID'];
      $clearance_on = date('Y-m-d H:i:s');
               $updatedeptqry = mysqli_query($con, "UPDATE `hr_fnf_supadmentry` SET `lv_encash`= '$lv_encsh', `ded`= '$ded',`fin_due` = '$fin_due', `adm_due` = '$adm_due', `dor`= '$dor', `noticeprd`= '$noticeprd', `lwday`= '$lwd', `alwday`= '$awd', `difference`= '$dif', `pds`= '$pds', `waiver_acpt` = '$waiver_acpt', `sa_clearance` = '$sa_clearance', `clearance_on` = '$clearance_on',`clearance_by` = '$clearance_by', `created_by` = '$created_by', `created_on` = '$created_on' WHERE `id`=".$supaentry_id);
             //echo mysqli_error($con);
                             if($updatedeptqry){
       
       
                                     // ------- message entry.
                             
                                      $resigsa_id = $_POST['resig_id'];
                                      $sa_message = mysqli_real_escape_string($con,$_POST['sa_message']);
                                      $msg_by = $_SESSION['ERP_SESS_ID'];

                                      $message_on = date('Y-m-d H:i:s');

                                      $samsgentryqry2="INSERT INTO `hr_fnf_samsgentry` (`supadmentry_id`, `resig_id`, `sa_message`, `created_by`,`created_on`,`status`) VALUES ('$supaentry_id', '$resigsa_id', '$sa_message', '$msg_by','$message_on', '1')";

                                      $samsgentry2 = mysqli_query($con,$samsgentryqry2);
        
        
                                           
   }
       if($sa_clearance == 'yes')
       {
           $resig_up=mysqli_query($con,"UPDATE `fin_fnf` SET `status`='0', `closing_status`='4' WHERE `id`='$resig_idsa' ");
       }
   }
      else{
     
//Insert code for super admin entry
      $empsa = $_POST['emp'];
      $resig_idsa = $_POST['resig_id'];
      $srvc_idsa = $_POST['srvc_id'];
      //echo $resig_idfin;
      //$sal_amount = $_POST['sal_amount'];
      $lv_encsh = $_POST['lv_encsh'];
      $ded = $_POST['ded'];
      $fin_due = $_POST['fin_due'];
      $adm_due = $_POST['adm_due'];
      //$fnl_payment = $_POST['fnl_payment'];
      $dor = $_POST['dor'];
      $noticeprd = $_POST['noticeprd'];
      $lwd = $_POST['lwd'];
      $awd = $_POST['alwd'];
      $dif = $_POST['dif'];
      $pds = $_POST['pds'];
      $waiver_acpt = $_POST['waiver_acpt'];
      $sa_clearance = $_POST['sa_clearance'];
      
      $created_by = $_SESSION['ERP_SESS_ID'];
      $created_on = date('Y-m-d H:i:s');
      $clearance_by = $_SESSION['ERP_SESS_ID'];
      $clearance_on = date('Y-m-d H:i:s');

$inrtsaqry="INSERT INTO `hr_fnf_supadmentry` (`memp_id`,`resig_id`, `srvc_reg_id`,`lv_encash`, `ded`, `fin_due`, `adm_due`, , `dor`, `noticeprd`, `lwday`, `alwday`, `difference`, `waiver_acpt`, `sa_clearance`, `created_by`, `created_on`,`clearance_by`, `clearance_on`, `status`) VALUES ('$empsa','$resig_idsa', '$srvc_idsa','$lv_encsh', '$ded', '$fin_due', '$adm_due',  '$dor', '$noticeprd', '$lwd', '$awd', '$dif', '$waiver_acpt', '$sa_clearance', '$clearance_by', '$clearance_on','$created_by', '$created_on', '1')";

$sqlqry_sa = mysqli_query($con , $inrtsaqry);
 
$saentry_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`
//echo mysqli_error($con);
if($sqlqry_sa) 
 {

                                   // ------- message entry.
                             
                                      $resig_idsa = $_POST['resig_id'];
                                      $sa_message = mysqli_real_escape_string($con,$_POST['sa_message']);
                                      $msg_by = $_SESSION['ERP_SESS_ID'];

                                      $message_on = date('Y-m-d H:i:s');

                                      $samsgentryqry="INSERT INTO `hr_fnf_samsgentry` (`resig_id`,`supadmentry_id`, `sa_message`, `created_by`,`created_on`,`status`) VALUES ('$resig_idsa','$saentry_id', '$sa_message', '$msg_by','$message_on', '1')";

                                      $samsgentry = mysqli_query($con , $samsgentryqry);
         //echo mysqli_error($con);

        
  
 
 

//$msg="<p style='color:#1c920a;'><strong>Data Saved Successfully...</strong></p>";
   
}
          if($sa_clearance == 'yes')
       {
           $resig_up1=mysqli_query($con,"UPDATE `fin_fnf` SET `status`='0', `closing_status`='4' WHERE `id`='$resig_idsa' ");
       }
      }
           //header("location: mng_fnfsettlement_statement.php");
      if($_SESSION['ltypes']=="fullnfinal1"){?>
        <script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";</script>
<?php
       } else {
     
          ?>
       
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mng_fnfsettlement_statement.php";</script>
<?php 
}
   
  }
?>
<!---------------------Ending of Super Admin Entry Insert Code----------------------------->
