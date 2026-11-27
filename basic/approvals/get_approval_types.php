<?php include("../config.php"); ?>
<?php include_once('conditionsformatrix.php');
require_once('../approvalmatrixfunction.php');
 ?>
<?php include_once('functions.php');
function getEmpList($menuurl, $con) { 
   $menu = getMenuById($con, $menuurl);
$empList = array(); 
$empList_1 = array();  
    $mnu = '"'.$menu.'";s:7:"accType";s:1:"1";';
    $query6 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '0' AND `mnu_id` LIKE CONCAT('%$mnu%')");
    $sql6 = mysqli_num_rows($query6);
    if ($sql6 > 0) {
        $emplCon = '';
        $emplCon1 = '1';
    } else {
        $emplCon ='';
        $query5 = mysqli_query($con, "SELECT `dept_id`, `role` FROM `master_menu_access` WHERE `dept_id`<> '0' AND `mnu_id` LIKE CONCAT('%$mnu%')");
        $sql5 = mysqli_num_rows($query5);
        if ($sql5 > 0) {
            $emplCon2 = array();
            $emplCon .= " AND (  ";
            while($sql5 = mysqli_fetch_object($query5)){
                $emplCon .= " (pt.`department_id` = '$sql5->dept_id' AND pt.`access_type` = '$sql5->role') OR ";
                
                array_push($emplCon2,array('dept'=>$sql5->dept_id,'role'=>$sql5->role)); 
            }
       }
       if($sql5 == '0' && $sql6 == 0){
           $emplCon .= " AND (";
       }
       else if ($sql5 == '0'){
             $emplCon .= " OR";                        
            }                
    $query7 = mysqli_query($con, "SELECT `emp_id`  FROM `master_emp_mnu_access` WHERE `mnu_id` LIKE CONCAT('%$mnu%')");
    if (mysqli_num_rows($query7) > 0) { 
                            
        while($sql7 = mysqli_fetch_object($query7)){
                array_push($empList, $sql7->emp_id);
            }
          }
          $query10 = mysqli_query($con, "SELECT `emp_id`, `dept_id` FROM `master_emp_mnu_access` WHERE `dept_id`<>''");
          if (mysqli_num_rows($query10) > 0) {
            
          $sql10 = mysqli_fetch_object($query10);                        
          $arr14 = unserialize($sql->dept_id);
           foreach ($arr14 as $key => $value) {              
               $role = $value['role'];  
                 foreach ($role as $key2 => $value2) {                                                                    
                        if ($value2['accType'] == 1) { 
                            $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $value['deptID'] . " AND `role`=" . $value2['roleID']);                           
                            $sql12 = mysqli_fetch_object($query12);
                            $arr15 = unserialize($sql12->mnu_id);                                           
                            foreach ($arr15 as $key3 => $value3) {                                                
                                if ($value3['accType'] === 0) { 
                                    unset($arr15[$key3]);                                    
                                }
                                if(in_array($menu, $arr15)){
                                  array_push($empList_1, $sql10->emp_id);              
                                }                                             
                            }                            
                                                                
                        }
                } 
            }                                            
            }
            $result = array_merge($empList, $empList_1);
            
            $result_1 = mysqli_query($con, "SELECT `restict_emp`,`parent_id` FROM `master_menu`  WHERE `id` = '$menu'");
            $fetch_1 = mysqli_fetch_object($result_1);
            $arr16 = unserialize($fetch_1->restict_emp);
            if($arr16==''){$arr16=array();}
            $result = array_diff($result, $arr16);
            $empLists2 = implode(',',$result);
            $emplCon .= ' pt.id IN ('.$empLists2.')';
            //$emplCon3 = $empList;
            
            $emplCon .= ' )';
            
            $hrIDs = array();
$last_date = date("Y-m-d H:i:s",mktime (date("H"),date("i"),date("s"),(date("n")+1),0,date("Y")));
    $query = mysqli_query($con, "SELECT pt.* FROM (SELECT emp_data.`name`, x.*  FROM `hr_employee_service_register` x JOIN (SELECT y.`id` AS name, x.`id` FROM  `hr_employee_service_register` x JOIN `mstr_emp` y  ON ((x.`ref_id` = 0 AND x.`emp_name` = y.`id`) OR (x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id`))) emp_data ON emp_data.`id` = x.`id` ) AS pt WHERE (pt.`addnl_lst_wrking_dt`='0000-00-00') AND pt.`date_of_joining`< '$last_date' AND pt.`emp_srvc_reg_update` = '1' $emplCon");
    while($row = $query->fetch_assoc()) {
        $hrIDs[] = $row["name"];
    }
    }            
                    
    return $hrIDs;
}?>

<?php 
  if (isset($_POST['module'])) {
  
    $module = mysqli_real_escape_string($con, $_POST['module']);
    
    if($module=="#Tender"){
?>
  <!-- Tender -->
                              <div class="tab-pane" id="Tender">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">TENDER</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#tendsearch" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('tendsearchreqall')"><span>Searching <span class="badge"><?php echo allTendSearchingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#tendtechbid" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('tendtechbidreqall')"><span>Tech Bidding <span class="badge"><?php echo allTendTechBiddingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#tendcost" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('tendcostreqall')"><span>Costing <span class="badge"><?php echo allTendCostingReq($con,$sessionid); ?></span></a></li>
                                                <li><a href="#tendtest" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('tendtestreqall')">Testing<span class="badge"><?php echo allTendTestingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#orderentry" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('tendorderentry')"><span>Order Entry<span class="badge"><?php if((orderentrycount($con,$sessionid)) > 0){ echo orderentrycount($con,$sessionid);} ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Tender -->
                              <?php }  if($module=="#NBI"){?>
                              <!-- NBI -->
                              <div class="tab-pane" id="NBI">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">NBI</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#nbisearch" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('nbisearchreqall')"><span>Searching <span class="badge"><?php echo allnbiSearchingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#nbitechbid" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('nbitechbidreqall')"><span>Tech Bidding <span class="badge"><?php echo allnbiTechBiddingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#nbicost" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('nbicostreqall')"><span>Costing <span class="badge"><?php echo allnbiCostingReq($con,$sessionid); ?></span></span></a></li>
                                                <li><a href="#nbitest" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('nbitestreqall')"><span>Testing<span class="badge"><?php echo allnbiTestingReq($con,$sessionid); ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of NBI -->
                              <?php }  if($module=="#Project"){?>
                                <!-- Project -->
                            <div class="tab-pane" id="Project">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">PROJECT</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                 <li><a href="<?php echo SITE_URL; ?>/basic/master/additional_bms/add_bms_aprvl_list.php" class="btn-vertical" target="_blank"><span>Manage Additional BMS<span class="badge"><?php if(total_additional_bms($con,$sessionid)){ echo total_additional_bms($con,$sessionid); }?></span></span></a></li>
                                                 <li><a href="<?php echo SITE_URL; ?>/basic/master/additional_subbms/add_subbms_aprvl_list.php" class="btn-vertical" target="_blank"><span>Manage Additional Sub BMS<span class="badge"><?php if(total_additional_subbms($con,$sessionid)){ echo total_additional_subbms($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#orderapp" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('orderapp')">Order Receipt Approval<span class="badge"><?php if(order($con)){ echo order($con); }?></span></a></li>
                                                <li><a href="#orderReceiptupdt" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('orderReceiptupdt')">Order Receipt Update<span class="badge"><?php if(orderRreciptUpdate($con)){ echo orderRreciptUpdate($con); }?></span></a></li>
                                                
                                                <li><a href="#vendassign"  class="btn-vertical" data-toggle="pill" onclick="aprvltypes('vendassign')">Vendor assign <span class="badge"><?php if(venderassign($con, $sessionid)){ echo venderassign($con, $sessionid); }?></span></a></li>
                                                <li><a href="#bomapproval" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('bomapproval')">Bom Approval <span class="badge"><?php if(bomapproval($con)){ echo bomapproval($con); }?></span></a></li>
                                                <li><a href="#proreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('proreq')"><span>Procurment Request <span class="badge"><?php if(proc($con)){ echo proc($con); }?></span></span></a></li>
                                                <!--<li><a href="#vrreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('vrreq')"><span>Vendor Rate Request <span class="badge"><?php if(vendr($con)){ echo vendr($con); }?></span></span></a></li>-->
                                                <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/vender_rate_rqst/all_vender_request_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>Vendor Rate Request<span class="badge"><?php if(vendr($con,$jobapp)){ echo vendr($con,$jobapp); }?></span></span></a></li>
                                                 <li><a href="#adtnlvrreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('adtnlvrreq')"><span>Additional Vendor Rate Request <span class="badge"><?php if(vendor($con)){ echo vendor($con); }?></span></span></a></li>
                                                <li><a href="#clreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('clreq')"><span>Credit Limit Request<span class="badge"><?php if(criditlimit($con)){ echo criditlimit($con); }?></span></span></a></li>
                                                <!--<li><a href="#joreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('joreq')"><span>Job Order Request<span class="badge"><?php if(job_order($con,$jobapp)){ echo job_order($con,$jobapp); }?></span></span></a></li>-->
                                                <!--<li><a href="#joreqrecheck" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('joreqrecheck')">Job Order Recheck<span class="badge"><?php if(job_orderrecheck($con)){ echo job_orderrecheck($con); }?></span></a></li>-->
                                                <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/job_order_details/all_job_order_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>Job Order Request<span class="badge"><?php if(job_order($con,$jobapp)){ echo job_order($con,$jobapp); }?></span></span></a></li>
                                                <li><a href="#draw" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('draw')"><span>Drawing <span class="badge"><?php if(draw($con,$drawapp)){ echo draw($con,$drawapp); }?></span></span></a></li>
                                                <li><a href="<?php echo SITE_URL; ?>/basic/master/mng_bms/bms_aprvl_list.php" class="btn-vertical" target="_blank"><span>Manage BMS<span class="badge"><?php if(bms($con,$sessionid)){ echo bms($con,$sessionid); }?></span></span></a></li>                                                
                                                <li><a href="<?php echo SITE_URL; ?>/basic/master/mng_subms/sbms_aprvl_list.php" class="btn-vertical" target="_blank"><span>Manage SubBMS<span class="badge"><?php if(subbms($con,$sessionid)){ echo subbms($con,$sessionid); }?></span></span></a></li>                                                <li><a href="#villqty" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('villqty')"><span>Village Qty<span class="badge"><?php if(villqty($con)){ echo villqty($con); }?></span></span></a></li>
                                                <li><a href="#prjvaluation" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('prjvaluation')"><span>Project Valuation<span class="badge"><?php if(prjvaluation($con)){ echo prjvaluation($con); }?></span></span></a></li>
                                                <li><a href="#matreqst" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('matreqst')"><span>Material Request<span class="badge"><?php if(matreqst($con)){ echo matreqst($con); }?></span></span></a></li>
                                                <li><a href="#matissue" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('matissue')">Material Issue<span class="badge"><?php if(matissue($con,$sessionid)){ echo matissue($con,$sessionid); }?></span></a></li>
                                                <li><a href="#matrtngodown" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('matrtngodown')">Material Rtn to Godown<span class="badge"><?php if(matrtn_godown($con,$sessionid)){ echo matrtn_godown($con,$sessionid); }?></span></a></li>
                                                <li><a href="#matrtnsup" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('matrtnsup')">Material Rtn to Supplier<span class="badge"><?php if(matrtn_sup($con,$sessionid)){ echo matrtn_sup($con,$sessionid)+ mypendingreccount($con, $sessionid) + mypendinghldcount($con, $sessionid); }?></span></a></li>
                                                <li><a href="#matstoredispatch" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('matstoredispatch')">Store to Store Dispatch<span class="badge"><?php if(matstore_dispatch($con)){ echo matstore_dispatch($con); }?></span></a></li>
                                                <li><a href="#joreqcan" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('joreqcan')">Job Order Cancel Approval <span class="badge"><?php if(job_ordercan($con)){ echo job_ordercan($con); }?></span></a></li>

                                                <li><a href="#localpurc" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('localpurc')">Local Purchase <span class="badge"><?php if(localpur($con)){ echo localpur($con); }?></span></a></li>
                                             <li><a href="#prjdpr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('prjdpr')"><span>DPR<span class="badge"><?php if(projectdpr($con,$sessionid)){ echo projectdpr($con,$sessionid); }?></span></span></a></li>
                                             <!--<li><a href="#prjadj" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('prjadj')"><span>Additional Work Update<span class="badge"><?php if(projectadjwork($con)){ echo projectadjwork($con); }?></span></span></a></li>-->
                                             <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/adtnl_wrk_updt/all_adtnl_wrk_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>Additional Work Update<span class="badge"><?php if(projectadjwork($con)){ echo projectadjwork($con); }?></span></span></a></li>
                                           
                                             <li><a href="#workpreport" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('workpreport')"><span>Work Update<span class="badge"><?php if(wpreport($con,$sessionid)){ echo wpreport($con,$sessionid); }?></span></span></a></li>
                                            <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/job_order_details/block_jo/all_block_jo_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>Job Order Block<span class="badge"><?php if(block_jo($con,$sessionid)){ echo block_jo($con,$sessionid); }?></span></span></a></li>
                                             <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/job_order_details/unblock_jo/all_unblock_jo_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>Job Order UnBlock<span class="badge"><?php if(unblock_jo($con,$sessionid)){ echo unblock_jo($con,$sessionid); }?></span></span></a></li>
                                             <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/mng_basematerial/prj_mtrl_apprv_list.php" class="btn-vertical" target="_blank"><span>Base Material<span class="badge"><?php if(total_mtrl($con,$sessionid)){ echo total_mtrl($con,$sessionid); }?></span></span></a></li>
                                             <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/material_assignment/mtrl_assign_apprv_list.php" class="btn-vertical" target="_blank"><span>Assignment Material<span class="badge"><?php if(total_assignmtrl($con,$sessionid)){ echo total_assignmtrl($con,$sessionid); }?></span></span></a></li>
                                             <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/material_assignment/edit_mtrl_apprv_list.php" class="btn-vertical" target="_blank"><span>Assignment Update Material<span class="badge"><?php if(total_editassignmtrl($con,$sessionid)){ echo total_editassignmtrl($con,$sessionid); }?></span></span></a></li>
                                             <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/job_order_details/jo_acceptance/jo_acceptance_aprvl_list.php" class="btn-vertical" target="_blank"><span>JO Acceptance<span class="badge"><?php if(total_joacceptance($con,$sessionid)){ echo total_joacceptance($con,$sessionid); }?></span></span></a></li>
                                             <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/manpower_assignment/mypnd_manpwr_asign.php" class="btn-vertical" target="_blank"><span>Manpower Assignment<span class="badge"><?php if(manpwr_asign($con,$sessionid)){ echo manpwr_asign($con,$sessionid); }?></span></span></a></li>
                                              <li><a href="<?php echo SITE_URL; ?>/basic/project/panel/D2C_wrk_updt/D2C_wrk_updt_all.php?lo_type=pending" class="btn-vertical" target="_blank"><span>D2C Work Update<span class="badge"><?php if(projectD2Cwork($con,$sessionid)){ echo projectD2Cwork($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div> <!-- End of Project -->
                            <?php }  if($module=="#Purchase"){?>
                                <!-- Purchase -->
                              <div class="tab-pane" id="Purchase">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">PURCHASE</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <!--<ul class="nav nav-pills">
                                                <li><a href="#purratereqall" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('purratereqall')"><span>Rate Request <span class="badge"><?php if(allPurRateReq($con,$sessionid)){echo allPurRateReq($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#purcsreqall" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('purcsreqall')"><span>CS Request <span class="badge"><?php if(allPurCsReq($con,$sessionid)){echo allPurCsReq($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#potermreqall" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('potermreqall')"><span>PO Term <span class="badge"><?php if(allPurPoTermReq($con,$sessionid)){echo allPurPoTermReq($con,$sessionid);} ?></span></span></a></li>
                                        <li><a href="#poreplanall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('poreplanall')"><span>PO Replan <span class="badge"><?php if(ttl_poreplan($con,$sessionid)){ echo ttl_poreplan($con,$sessionid); } ?></span></span></a></li>
                                        <li><a href="#mrnreqall" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('mrnreqall')"><span>MRN <span class="badge"><?php if(allPurMrnReq($con,$sessionid)){echo allPurMrnReq($con,$sessionid);} ?></span></span></a></li>
                                        
                                             </ul>-->
                                             <ul class="nav nav-pills">
                                                <li><a href="#purratereqall" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('purratereq')"><span>Rate Request <span class="badge"><?php if(allPurRateReq($con,$sessionid)){echo allPurRateReq($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#purcsreqall" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('purcsreq')"><span>CS Request <span class="badge"><?php if(allPurCsReq($con,$sessionid)){echo allPurCsReq($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#potermreqall" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('purpoterm')"><span>PO Term <span class="badge"><?php if(allPurPoTermReq($con,$sessionid)){echo allPurPoTermReq($con,$sessionid); }?></span></span></a></li>
                                        <li><a href="#poreplanall" class="btn-vertical" data-toggle="pill" onclick="getAprvlPage('poreplanall')"><span>PO Replan <span class="badge"><?php if(ttl_poreplan($con,$sessionid)){ echo ttl_poreplan($con,$sessionid); } ?></span></span></a></li>
                                        <li><a href="#poacceptancereqall" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('purpoacceptance')"><span>PO Acceptance <span class="badge"><?php if(allPurPoAcceptanceReq($con,$sessionid)){echo allPurPoAcceptanceReq($con,$sessionid);} ?></span></span></a></li>
                                        <li><a href="#lcdraftreqall" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('purlcdraft')"><span>LC Draft <span class="badge"><?php if(allPurLcDraftReq($con,$sessionid)){echo allPurLcDraftReq($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#mrnreqall" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('purmrn')"><span>MRN <span class="badge"><?php if(allPurMrnReq($con,$sessionid)){echo allPurMrnReq($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="<?php echo SITE_URL; ?>/basic/purchase/panel/mngpendingshortsupplymrn.php" class="btn-vertical" target="_blank"><span>Shot Supply MRN <span class="badge"><?php if(totalShotSupplyMrnReq($con,$sessionid)){echo totalShotSupplyMrnReq($con,$sessionid);} ?></span></span></a></li>
                                        <li><a href="#vendorassn" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('vendorassn')"><span>Vendor Assessment <span class="badge"><?php echo ttl_vendorassn($con,$sessionid); ?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/purchase/panel/apprve_po_cancl_reqsts.php?po_cncl_type=pending" class="btn-vertical" target="_blank"><span>PO Cancel Requests<span class="badge"><?php if (totalpocnclrqst($con, $sessionid)>0 ){ echo totalpocnclrqst($con, $sessionid); }?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/purchase/panel/block/Po_block_approval.php" class="btn-vertical" target="_blank"><span>PO Block Requests<span class="badge"><?php if (totalpoblockrqst($con, $sessionid)>0 ){ echo totalpoblockrqst($con, $sessionid); }?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/purchase/panel/unblock/Po_unblock_approval.php" class="btn-vertical" target="_blank"><span>PO Unblock Requests<span class="badge"><?php if (totalpounblockrqst($con, $sessionid)>0 ){ echo totalpounblockrqst($con, $sessionid); }?></span></span></a></li>
                                                
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Purchase -->
                               <?php }  if($module=="#Expense"){?>
                              <!-- Expense -->
                              <div class="tab-pane" id="Expense">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">EXPENSE</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <?php if(totJournalExp($con,$sessionid)>0){ ?>
                                                <li><a href="#expjrent" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('expjrent')"><span>Journal <span class="badge"><?php echo totJournalExp($con,$sessionid); ?></span></span></a></li>
                                                <?php }
                                                if(cntTotPenExpPmt($con,$sessionid)>0){ ?>
                                                   <li><a href="#exppmt" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('exppmt')"><span>Payment <span class="badge"><?php echo cntTotPenExpPmt($con,$sessionid); ?></span></span></a></li>
                                                <?php }
                                                if(pnd_expbill_cnt($con,$sessionid)>0){ ?>
                                                    <li><a href="#expbill" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('expbill')"><span>Expense Bill <span class="badge"><?php echo pnd_expbill_cnt($con,$sessionid); ?></span></span></a></li>
                                                <?php } ?>
                                                <li><a href="#paymentreq" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('paymentreq')"><span>Payment Request <span class="badge"><?php if((TotalPaymentReQCount($con,$sessionid))>0){ echo TotalPaymentReQCount($con,$sessionid); }?></span></span></a></li>
                                                
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Expense -->
                              <?php }  if($module=="#Maintenance"){?>
                            <!-- Maintenance -->
                            <div class="tab-pane" id="Maintenance">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">MAINTENANCE</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#mntncprocreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('mntncprocreq')"><span>Procurment Request <span class="badge"><?php if(procrequest($con,$sessionid)){echo procrequest($con,$sessionid);}?></span></span></a></li>
                                                <li><a href="#maindpr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('maindpr')"><span>DPR<span class="badge"><?php if(maintenancedpr($con,$sessionid)){ echo maintenancedpr($con,$sessionid); }?></span></span></a></li>
                                                 <li><a href="#clientrqst" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('clientrqst')"><span>CMC Client<span class="badge"><?php if (client_req($con, $sessionid)) {
                                                     echo client_req($con, $sessionid);  } ?></span></span></a>
                                                 </li>
                                                 <li><a href="#valuationrqst" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('valuationrqst')"><span>CMC Valuation<span class="badge"><?php if (cmc_value($con, $sessionid)) {
                                                     echo cmc_value($con, $sessionid);  } ?></span></span></a>
                                                 </li>
                                                 <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_project/cmc_prj_apprv_list.php" class="btn-vertical" target="_blank"><span>CMC Project<span class="badge"><?php if(total_cmcprj($con,$sessionid)){ echo total_cmcprj($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/manage_complaints/complain_assignment/approval_assignment.php" class="btn-vertical" target="_blank"><span>Complain Assignment<span class="badge"><?php if(cmccomp_assign($con,$sessionid)){ echo cmccomp_assign($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/manage_complaints/sitereport/approval_sitereport.php" class="btn-vertical" target="_blank"><span>Pending Sitereports<span class="badge"><?php if(sitereport_pending($con,$sessionid)){ echo sitereport_pending($con,$sessionid); }?></span></span></a></li>

                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div> <!-- End of Maintenance -->
                            <?php }  if($module=="#CRMWTP"){?>
                              <!-- CRMWTP -->
                              <div class="tab-pane" id="CRMWTP">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">CRMWTP</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#soentry" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('soentry')"><span>SO Entry <?php if(so_entry($con)){ ?><span class="badge"> <?php echo so_entry($con);?> </span><?php } ?></span></a></li>
                                                <li><a href="#collctn" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('collctn')"><span>Collection <span class="badge"><?php  if(collctn($con)){ echo collctn($con);} ?></span></span></a></li>
                                                <li><a href="#doentry" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('doentry')"><span>DO Details <span class="badge"><?php if(do_entry($con)){ echo do_entry($con); } ?></span></span></a></li>
                                                <li><a href="#dispatch" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('dispatch')"><span>Dispatch <span class="badge"><?php if(dsptch($con)){ echo dsptch($con); } ?></span></span></a></li>
                                                <li><a href="#additionalinvoice" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('additionalinvoice')"><span>Additional Invoice <span class="badge"><?php if(addinv($con)){ echo addinv($con); } ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of CRMWTP -->
                               <?php }  if($module=="#HR"){?>
                            <!-- HR -->
                            <div class="tab-pane" id="HR">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">HR</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#loanadv" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('loanadv')"><span>Loan Advance <span class="badge"><?php if(ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)){ echo ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm); } ?></span></span></a></li>
                                                <li><a href="#salaryadv" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('salaryadv')"><span>Salary Advance <span class="badge"><?php  if(ttl_salaryadv($con,$sessionid)){ echo ttl_salaryadv($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#assetfin" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('assetfin')"><span>Asset Finance <span class="badge"><?php if(ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)){ echo ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm); } ?></span></span></a></li>
                                                <li><a href="#othrdduc" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('othrdduc')"><span>Other Deduction<span class="badge"><?php if(ttl_otherdduc($con,$sessionid)){ echo ttl_otherdduc($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#leaveapp" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('leaveapp')"><span>Leave Apply <span class="badge"><?php if(ttl_leaveapp($con,$sessionid)){ echo ttl_leaveapp($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#leavecan" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('leavecan')"><span>Leave Cancel <span class="badge"><?php  if(ttl_leavecan($con,$sessionid)){ echo ttl_leavecan($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#attendance" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('attendance')"><span>Attendance <span class="badge"><?php  if(ttl_attendance($con,$sessionid) || ttl_mnuf_attendance($con,$sessionid)){ echo ttl_attendance($con,$sessionid) + ttl_mnuf_attendance($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#resignation" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('resignation')"><span>Resignation <span class="badge"><?php  if(ttl_resignation($con,$sessionid)){echo ttl_resignation($con,$sessionid); } ?></span></span></a></li>
                                                 <li><a href="#regext" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('regext')"><span>Resignation Extention <span class="badge"><?php  if(ttl_regext($con,$sessionid)){echo ttl_regext($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#regwthdrw" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('regwthdrw')"><span>Resignation Withdraw<span class="badge"><?php  if(ttl_regwith($con,$sessionid)){echo ttl_regwith($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#nocmanage" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('nocmanage')"><span>NOC <span class="badge"><?php  if(mng_noc($con,$sessionid)){echo mng_noc($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#fnfsetelment" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('fnfsetelment')"><span>F&F <span class="badge"><?php  if(fnf($con,$sessionid)){echo fnf($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#attpro" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('attpro')"><span>Attendance Processing <span class="badge"><?php  if(ttl_attendanceprocessing($con,$depts,$h_levels)){echo ttl_attendanceprocessing($con,$depts,$h_levels); } ?></span></span></a></li>
                                                <li><a href="#salpro" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('salpro')"><span>Salary Processing <span class="badge"><?php  if(ttl_salaryprocessing($con,$sessionid)){echo ttl_salaryprocessing($con,$sessionid); } ?></span></span></a></li>
                                                 <li><a href="#salarearpro" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('salarrearpro')"><span>Arrear On Salary Processing <span class="badge"><?php  if(ttl_arrearonsalary($con)){echo ttl_arrearonsalary($con); } ?></span></span></a></li>
                                               
                                                <!--ADDED BY SMITA -->
                                                <li><a href="#od" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('od')"><span>Out of Office Duty<span class="badge"><?php  if(ttl_odaprv($con,$sessionid)){echo ttl_odaprv($con,$sessionid); } ?></span></span></a></li>
                                                <li><a href="#odleave" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('odleave')"><span>Compensatory Leave<span class="badge"><?php if(ttl_odleaveaprv($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_odleaveaprv($con,$sessionid)+ttl_odleaveaprvhr($con,$sessionid); } else if(ttl_odleaveaprvhr($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_odleaveaprvhr($con,$sessionid)+ ttl_odleaveaprv($con,$sessionid);} else if(ttl_odleaveaprv($con,$sessionid)){ echo ttl_odleaveaprv($con,$sessionid);} else {echo ''; } ?></span></span></a></li>
                                                <li><a href="#outod" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('outod')"><span>Return Post OD<span class="badge"><?php  if(ttl_outodaprv($con,$sessionid)){echo ttl_outodaprv($con,$sessionid); } ?></span></span></a></li>
                                                <!--ADDED BY SUBHANKAR TRIPATHY -->
                                                <!--<li><a href="#manpreq" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('manpreq')"><span>Manpower Recruitment<span class="badge"><?php //if($_SESSION['ERP_SESS_ID'] == '24'){echo ttl_manpreqaprv($con,$sessionid); }else if($_SESSION['ERP_SESS_ID'] == '1'){ echo ttl_manpreqaprv2($con,$sessionid);}?></span></span></a></li>-->
                                                <!--<li><a href="#jobdes" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('jobdes')"><span>Job Description<span class="badge"><?php //if($_SESSION['ERP_SESS_ID'] == '24'){echo ttl_jd1($con,$sessionid); }else if($_SESSION['ERP_SESS_ID'] == '1'){ echo ttl_jd2($con,$sessionid);}?></span></span></a></li>-->
                                                <!-- end by SUBHANKAR TRIPATHY -->
                                               
                                               <!--ADDED BY Sanjay -->
                                               <li><a href="#manpreq" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('manpreq')"><span>Manpower Recruitment  <span class="badge"><?php if(ttl_manpreqaprv($con,$sessionid)){ echo ttl_manpreqaprv($con,$sessionid);}?></span></span></a></li>
                                                <li><a href="#cancelmanpreq" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('cancelmanpreq')"><span>Cancel Assignment <span class="badge"><?php if(ttl_cancelmanpreqaprv($con,$sessionid)){ echo ttl_cancelmanpreqaprv($con,$sessionid);}?></span></span></a></li>

                                                <li><a href="#jobdes" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('jobdes')"><span>Job Description<span class="badge"><?php if(ttl_jdtotal($con,$sessionid)){echo ttl_jdtotal($con,$sessionid); } ?></span></span></a></li>
                                               <!--END BY Sanjay -->
                                                
                                                <li><a href="#onboarding" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('onboarding')"><span>Onboarding<span class="badge"><?php if(ttl_onboardaprv($con,$sessionid)){echo ttl_onboardaprv($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#docverify" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('docverify')"><span>Document Verification<span class="badge"><?php if(ttl_docvrfyaprv($con,$sessionid)){echo ttl_docvrfyaprv($con,$sessionid); }?></span></span></a></li>
                                                
                                                <li><a href="#lvassign" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('lvassign')"><span>Leave Assignment<span class="badge"><?php if(ttl_lvassignaprv($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312')){echo ttl_lvassignaprv($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#dpr_all" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('dpr_all')"><span>DPR All <span class="badge"><?php if(dprallpending($con,$sessionid)>0){ echo dprallpending($con,$sessionid); }?></span></span></a>
                                                </li>
                                                <li><a href="<?php echo SITE_URL; ?>/basic/hr/dpr_all_ics/all_ics_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>DPR All ICS<span class="badge"><?php if (dprallpending_ics($con, $sessionid)>0 ){ echo dprallpending_ics($con, $sessionid); }?></span></span></a></li>
                                                
                                                
                                                
                                                <li><a href="#bonus" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('bonus')"><span>Bonus <span class="badge"><?php if(bonuspending($con,$sessionid)>0){ echo bonuspending($con,$sessionid); }?></span></span></a>
                                                </li>
                                                
                                                
                                                
                                                <!--<li><a href="#promotion" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('promotion')"><span>Promotion<span class="badge"><?php if(ttl_promotion($con,$sessionid)){ echo ttl_promotion($con,$sessionid); } ?></span></span></a></li>-->
                                                <li><a href="#pti" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('pti')"><span>PTI <span class="badge"><?php if(ttl_pticnt($con, $sessionid)){ echo ttl_pticnt($con, $sessionid); } ?></span></span></a></li>
                                                <!--<li><a href="#transfer" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('transfer')">Transfer<span class="badge"><?php  if(ttl_transfer($con,$sessionid)){ echo ttl_transfer($con,$sessionid); } ?></span></a></li>-->
                                                <li><a href="#taxdeduct" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('taxdeduct')"><span>Tax Deduction <span class="badge"><?php  if(ttl_taxdeduct($con,$sessionid) && ($_SESSION['ERP_SESS_ID'] == '74' || $_SESSION['ERP_SESS_ID'] == '312')){ echo ttl_taxdeduct($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#fullnfinal" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('fullnfinal')"><span>Full and Final Settlement <span class="badge"><?php if($ttl_fnf){ echo $ttl_fnf; }?></span></span></a></li>
                                                <li><a href="#arrear" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('arrear')"><span>Arrear  <?php if(arrearattpending($con,$sessionid)>0){ echo '<span class="badge">'; echo arrearattpending($con,$sessionid); echo '</span>';}?></span></a></li>
                                                
                                                <!-------------wfh by chinmayee-------------->
                                                <li><a href="#wfh" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('wfh')"><span>WFH <span class="badge"> <?php if(wfhappending($con,$sessionid)>0){ echo wfhappending($con,$sessionid); }?></span></span></a>
                                                </li>
                                               <!-------------------End of wfh----------------------->
                                               <!-------------Reconcile by chinmayee-------------->
                                                <li><a href="#wfhreconcile" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('wfhreconcile')"><span>WFH Reconcile <span class="badge"><?php if(wfhrecappending($con,$sessionid)>0){ echo wfhrecappending($con,$sessionid); }?></span></span></a>
                                                </li>
                                               <!-------------------End of reconcile----------------------->
                                               <li><a href="#empbasicdtls" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('empbasicdtls')"><span>Employee Basic Details<span class="badge"><?php if(empbasicdtls($con, $sessionid)>0){ echo empbasicdtls($con, $sessionid); }?></span></span></a>
                                                </li>
                                                <li><a href="#empedudtls" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('empedudtls')"><span>Employee Educational Details<span class="badge"><?php if(empedudtls($con, $sessionid)>0){ echo empedudtls($con, $sessionid); }?></span></span></a>
                                                </li>
                                                <li><a href="#empsatudtls" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('empsatudtls')"><span>Employee Satutory Details<span class="badge"><?php if(empsatudtls($con, $sessionid)>0){ echo empsatudtls($con, $sessionid); }?></span></span></a>
                                                </li>
                                                <li><a href="#empblocking" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('empblocking')"><span>Emp ID Blocking<span class="badge"><?php if(manualidunblock($con, $sessionid)>0){ echo manualidunblock($con, $sessionid); }?></span></span></a>
                                                </li>
                                               
                                                
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div> <!-- End of HR -->
                              <!-- End of HR -->
                               <?php }  if($module=="#Retail"){?>
                               <!-- Retail -->
                              <div class="tab-pane" id="Retail">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">RETAIL</h4>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Retail -->
                               <?php }  if($module=="#Rent"){?>
                              <!-- Rent -->
                              <div class="tab-pane" id="Rent">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">RENT</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                   <li><a href="#rentrequest" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rentrequest')"><span>Rent Approval Request <span class="badge"><?php if((totalrentReq($con,$sessionid))>0){ echo totalrentReq($con,$sessionid); }?></span></span></a></li>
                                                 <li><a href="#rentdetails" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rentdetails')"><span>Rent Detail Request <span class="badge"><?php if((totalrentdetails($con,$sessionid))>0){ echo totalrentdetails($con,$sessionid); }?></span></span></a></li>
                                              
                                                
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div> 
                              <!-- End of Rent -->
                               <?php }  if($module=="#Hitomi"){?>
                               <!-- Hitomi -->
                              <div class="tab-pane" id="Hitomi">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Hitomi</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#assignedtome" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('assignedtome')"><span>Hitomi Assigned To Me <span class="badge"><?php if((totalhitomiassignedtome($con,$sessionid))>0){ echo totalhitomiassignedtome($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#assignedbyme" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('assignedbyme')"><span>Hitomi Assigned By Me <span class="badge"><?php if((totalhitomiassignedbyme($con,$sessionid))>0){ echo totalhitomiassignedbyme($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#finalcomplete" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('finalcomplete')"><span>Hitomi For Final Complete <span class="badge"><?php if((totalhitomifinalcomplete($con,$sessionid))>0){ echo totalhitomifinalcomplete($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Hitomi -->
                              <?php }  if($module=="#Telecaller"){?>
                              <!-- Telecaller -->
                              <div class="tab-pane" id="Telecaller">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">TELECALLER</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#telecallerpendinglist" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('telecaller_request')"><span>Officer <span class="badge"><?php if((total_telecaller($con,$sessionid)) > 0){ echo total_telecaller($con,$sessionid);} ?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Telecaller -->
                              <?php }  if($module=="#mySales"){?>
                              <!-- Sales DPR -->
                            <div class="tab-pane" id="mySales">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">SALES DPR</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                               <li><a href="#salesdpr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('salesdpr')"><span>DPR<span class="badge"><?php if(SALES($con,$sessionid)){ echo SALES($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div> <!-- specialcase DPR END -->
                               <?php }  if($module=="#myspecialcase"){?>
                              <!-- Sales DPR -->
                            <div class="tab-pane" id="myspecialcase">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">SPECIALCASE DPR</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                               <li><a href="#specialcasedpr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('specialcasedpr')"><span>DPR<span class="badge"><?php if(specialcase($con,$sessionid)){ echo specialcase($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div> <!-- specialcase DPR END -->
                             <?php }  if($module=="#Letter"){?>
                              <!-- Letter  start by souvik-->
                              <div class="tab-pane" id="Letter">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">LETTER</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <!--<li><a href="#hrappr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('hrappr')"><span>HR Letter <span class="badge"><?php if(HRPandingLetter($con,$sessionid)>0){echo HRPandingLetter($con,$sessionid);} ?></span></span></a></li>-->
                                                <!--<li><a href="#otherappr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('otherappr')"><span>Other Letter <span class="badge"><?php if(OtherPandingLetter($con,$sessionid)>0){echo OtherPandingLetter($con,$sessionid);} ?></span></span></a></li>-->
                                                <li><a href="../letter/panel/pending_letter.php" target="_blank" class="btn-vertical" ><span>Issued Letter <span class="badge"><?php if(HRPandingLetter($con,$sessionid)>0){echo HRPandingLetter($con,$sessionid);} ?></span></span></a></li>
<!--<li><a href="../letter/panel/pending_letter.php" target="_blank" class="btn-vertical" ><span>Other Letter <span class="badge"><?php if(OtherPandingLetter($con,$sessionid)>0){echo OtherPandingLetter($con,$sessionid);} ?></span></span></a></li>-->
                                                <li><a href="#recvltr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('recvltr')"><span>Received Letter Complete <span class="badge"><?php if(ReceivedLetter($con,$sessionid)>0){echo ReceivedLetter($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="../letter/panel/pending_issue_letter.php?pen_issue_ltr_type=pending" target="_blank" class="btn-vertical" ><span>Pending Issued Letter <span class="badge"><?php if(PndIssueLetter($con,$sessionid)>0){echo PndIssueLetter($con,$sessionid);} ?></span></span></a></li>
                                                <!-- 
                                                <li><a href="#hrappr" class="btn-vertical" data-toggle="pill"  id="hr" >HR Letter <span class="badge"><?php echo HRPandingLetter($con,$sessionid); ?></span></a></li>
                                                <li><a href="#otherappr" class="btn-vertical" data-toggle="pill"  id="other" >Other Letter <span class="badge"><?php echo OtherPandingLetter($con,$sessionid); ?></span></a></li> 
                                                -->
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Letter -->
                              <?php }  if($module=="#Asset"){?>
                               <!-- Asset -->
                               <div class="tab-pane" id="Asset">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">ASSET</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                  <li><a href="#assetitemreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetitemreq')"><span>Item Details <span class="badge"><?php if(itemrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo itemrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                                  <li><a href="#assetfieldreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetfieldreq')"><span>Field Details <span class="badge"><?php if(fieldrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo fieldrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>

                                                  <li><a href="#assetstockreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetstockreq')"><span>Stock Entry <span class="badge"><?php if(stockrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo stockrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>

                                                  <li><a href="#assetstockassign" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetstockassign')"><span>Stock Assignment <span class="badge"><?php if(stockassignAsset($con,$_SESSION['ERP_SESS_ID'])){ echo stockassignAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>

                                                  

                                                <li><a href="#assetprocreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('assetprocreq')"><span>Procurment Request <span class="badge"><?php if(procrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo procrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                                 <li><a href="#assetmainreq" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('assetmainreq')"><span>Maintenance Request <span class="badge"><?php if(mainrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo mainrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                                
                                                <!--****01-04-2024-->
                                                <li><a href="#assetrecovreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetrecovreq')"><span>Recovery <span class="badge"><?php if(recovrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo recovrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                                <!--****01-04-2024-->
                                                
                                                <!--****06-04-2024-->
                                                <li><a href="#assetinsurancereq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetinsurancereq')"><span>Insurance <span class="badge"><?php if(insurancerequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo insurancerequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                                <!--****06-04-2024-->
                                                
                                                <li><a href="#assetpollutionreq" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('assetpollutionreq')"><span>Pollution <span class="badge"><?php if(pollutionrequestAsset($con,$_SESSION['ERP_SESS_ID'])){ echo pollutionrequestAsset($con,$_SESSION['ERP_SESS_ID']);}?></span></span></a></li>
                                                
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <!-- End of Asset -->
                              <?php }  if($module=="#TargetVsAchievement"){?>
                               <!-- Target Vs achievement By #Sreedhar -->
                              <div class="tab-pane" id="TargetVsAchievement">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Target Vs Achievement</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#pendtarget" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendtarget')"><span>Targets <span class="badge"><?php if((totalTargetpen($con,$sessionid))>0){ echo totalTargetpen($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#pendachievement" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendachievement')"><span>Achievements <span class="badge"><?php if((totalAchpen($con,$sessionid))>0){ echo totalAchpen($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- Ebd if target Vs achievement  -->
                              <?php }  if($module=="#GeneralApproval"){?>
                              <!-- general approval STARTS gHere -->
                              <div class="tab-pane" id="GeneralApproval">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">GENERAL APPROVAL</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#generalaprvl" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('generalaprvl')"><span>Approval <span class="badge"><?php if((genaprvlpend($con,$sessionid))>0){ echo genaprvlpend($con,$sessionid); }?></span></span></a></li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- general approval ENDS gHere  -->
                               <?php }  if($module=="#Finance"){?>
                              <!-- Finance -->
                              <div class="tab-pane" id="Finance">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">FINANCE</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#fincheque" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('fincheque')"><span>Cheque Processing <span class="badge"><?php if (totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid)>0 ){ echo totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid); }?></span>    </span></a></li> 
                                                <li><a href="#finPattycashAccMapping" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finPattycashAccMapping')"><span>Patty Cash Account Mapping<span class="badge"><?php if (totalpattycashaccmap_apvl($con,$sessionid)>0 ){ echo totalpattycashaccmap_apvl($con,$sessionid); }?></span>    </span></a></li>
                                                 <!-- sree section -->
                                                <li><a href="#newoperator" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('newoperator')"><span>New Operator (SR)<span class="badge"><?php if(newoperatorPending($con,$sessionid)>0){ echo newoperatorPending($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#crlimitreport" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('crlimitreport')"><span>Credit Limit<span class="badge"><?php if(creditlimitcount($con,$sessionid)>0){ echo creditlimitcount($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#DirectDebitPay" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('DirectDebitPay')"><span>Direct Debit Payments<span class="badge"><?php if(directDebitPayCount($con,$sessionid)>0){ echo directDebitPayCount($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#pfrreport" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pfrreport')"><span>PFR Report<span class="badge"><?php if(pfr_Tot_Count($con,$sessionid)>0){ echo pfr_Tot_Count($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#supinvreport" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('supinvreport')"><span>Supplier Invoice<span class="badge"><?php if(SupInv_ShsupSuplrInvTot($con,$sessionid)>0){ echo SupInv_ShsupSuplrInvTot($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#vendinvprss" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('vendinvprss')"><span>Vendor Invoice <span class="badge"><?php if(totalVendInvcnt($con,$sessionid)>0){ echo totalVendInvcnt($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#TransportInvd" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('TransportInv')"><span>Transport Invoice<span class="badge"><?php if(TransportInvCount($con,$sessionid)>0){ echo TransportInvCount($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#AdjustmentInvd" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('AdjustmentInv')"><span>Adjsutment Invoice<span class="badge"><?php if(AdjustmentInvCount($con,$sessionid)>0){ echo AdjustmentInvCount($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#revmapingvd" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('revmaping')"><span>Reverse Mapping<span class="badge"><?php if(TotalRevMapping($con,$sessionid)>0){ echo TotalRevMapping($con,$sessionid);} ?></span></span></a></li>
                                                <!-- sree section end-->
                                                
                                                 <!-- payment request section by gayatri -->
                                                <li><a href="#finpay" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finpay')"><span>Payment Pending Request <span class="badge"><?php if (totalPayReq($con,$sessionid)>0 ){ echo totalPayReq($con,$sessionid);}?></span></span></a></li>
                                                <li><a href="#finpayhold" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finpayhold')"><span>Payment Hold Request <span class="badge"><?php if (totalholdReq($con,$sessionid)>0 ){ echo totalholdReq($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#finpayassign" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('finpayassign')"><span>Payment Assign Request <span class="badge"><?php if (totalassignReq($con,$sessionid)>0 ){ echo totalassignReq($con,$sessionid);} ?></span></span></a></li>
                                                <!-- payment request section by gayatri end -->
                                                <!--Added by Amit for Operator Application-->
                                                <li><a href="#Add_Optr" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('add_Optr')"><span>New Operator <span class="badge"><?php if(pendingAddOptr($con,$sessionid) > 0){ echo pendingAddOptr($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#Optr_Rate" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('optr_rate')"><span>Operator Rate <span class="badge"><?php if(pendingOptrRate($con,$sessionid) > 0){ echo pendingOptrRate($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#charity" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('charity')"><span>Charity<span class="badge"><?php if(charity($con,$sessionid)){ echo charity($con,$sessionid);}?></span><span></a></li>
                                                <li><a href="#fooding" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('fooding')"><span>Fooding Rates<span class="badge"><?php if(fooding($con,$sessionid)){ echo fooding($con,$sessionid);}?></span><span></a></li> 
                                                <li><a href="#Term_Loan" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('term_loan')"><span>Term Loan <span class="badge"><?php if(pendingTermLoan($con,$sessionid) > 0){ echo pendingTermLoan($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#limit_sanction" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('limit_sanction')"><span>Limit Sanction <span class="badge"><?php if (limit_sanc_pending($con,$sessionid)>0 ){ echo limit_sanc_pending($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#credit_note" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('credit_note')"><span>Credit Note <span class="badge"><?php if (pnd_cn_cnt($con,$sessionid)>0 ){ echo pnd_cn_cnt($con,$sessionid);}?></span></span></a></li>
                                                <li><a href="#working_capital" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('working_capital')"><span>Working Capital <span class="badge"><?php if (work_cap_pending($con,$sessionid)>0 ){ echo work_cap_pending($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#debit_note" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('debit_note')"><span>Debit Note <span class="badge"><?php if (pnd_dn_cnt($con,$sessionid)>0 ){  echo pnd_dn_cnt($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#securitytype" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('securitytype')"><span>Security Type<span class="badge"><?php if(totalsecurity($con,$sessionid)>0){ echo totalsecurity($con,$sessionid);} ?></span></span></a></li>
                                                <li><a href="#rxil" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('rxil')"><span>Bill Discounting<span class="badge"><?php if (totalrxildtls($con, $sessions)) { echo totalrxildtls($con, $sessions); } ?></span></span></a> </li>
                                                <li><a href="#bankingapproval" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('bankingapproval')"><span>Banking Payment Approval<span class="badge"><?php if(bankingapproval($con,$sessionid)){ echo bankingapproval($con,$sessionid);}?></span><span></a></li>
                                                <li><a href="#grouping" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('grouping')"><span>Grouping <span class="badge"><?php if((TotalGroupCount($con,$sessionid))>0){ echo TotalGroupCount($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#finbeu" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finbeu')"><span>Bank Excel Upload<span class="badge"><?php if(Bnk_excel_upload_pending($con,$sessionid)>0){ echo Bnk_excel_upload_pending($con,$sessionid);} ?></span><span></a></li>
                                                <li><a href="#finpayreassign" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finpayreassign')"><span>Payment Reassign<span class="badge"><?php if(totalpmntreassgn($con,$sessionid)){ echo totalpmntreassgn($con,$sessionid);}?></span><span></a></li>
                                                <li><a href="<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/ledger_linking_approval.php" class="btn-vertical" target="_blank"><span>Ledger Linking<span class="badge"><?php if (ledgerlinkingcount($con, $sessionid) > 0) echo ledgerlinkingcount($con, $sessionid); ?></span></span></a></li>
                                                <li><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/pending_statement.php" class="btn-vertical" target="_blank"><span>Collection Statement Without Change<span class="badge"><?php if (stmt_withoutchange_colunt($con, $sessionid) > 0) echo stmt_withoutchange_colunt($con, $sessionid); ?></span></span></a></li>
                                                <li><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_releasePaymnt/expired_payment.php" class="btn-vertical" target="_blank"><span>Payment Release<span class="badge"><?php if (payment_release_Count($con, $sessionid) > 0) echo payment_release_Count($con, $sessionid); ?></span></span></a></li>
                                                
                                                <li><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/pending_statement.php" class="btn-vertical" target="_blank"><span>Collection Statement With Change<span class="badge"><?php if (stmt_withchange_colunt($con, $sessionid) > 0) echo stmt_withchange_colunt($con, $sessionid); ?></span></span></a></li>
                                                <!---------Puja 06-08-2024---------->
                                                <li><a href="#finlc" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finlc')"><span>LC Processing <span class="badge"><?php if(totalLcProcessing($con,$sessionid)){ echo totalLcProcessing($con,$sessionid);}?></span><span></a></li>
                                                <li><a href="#finSinglBnkUpld" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finSinglBnkUpld')"><span>Single Bank Upload <span class="badge"><?php if (Alltotal_siglBnkUpload($con,$sessionid)>0 ){ echo Alltotal_siglBnkUpload($con,$sessionid); }?></span>    </span></a></li> 
                                                <li><a href="#finGstUpload" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finGstUpload')"><span>Gst Input Output <span class="badge"><?php if (Alltotal_gstInputOutput($con,$sessionid)>0 ){ echo Alltotal_gstInputOutput($con,$sessionid); }?></span>    </span></a></li>                                                 
                                                <li><a href="#finOfflinepay" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('finOfflinepay')"><span>FNF Offline Payment <span class="badge"><?php if (total_fnf_offlinepayment_apvl($con,$sessionid)>0 ){ echo total_fnf_offlinepayment_apvl($con,$sessionid); }?></span>    </span></a></li> 
                                                
                                                <li><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/Collection/virtual_credit_map_list.php" class="btn-vertical" target="_blank"><span>Virtual Credit Mapping<span class="badge"><?php if (virtual_credit_mapping($con, $sessionid) > 0) echo virtual_credit_mapping($con, $sessionid); ?></span></span></a></li>
                                                <!-- added shiva for Credit Mapping Statement -->
                                                <li><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/statement_credit_map_list.php" class="btn-vertical" target="_blank"><span>Credit Mapping Statement<span class="badge"><?php if (credit_mapping_statement($con, $sessionid) > 0) echo credit_mapping_statement($con, $sessionid); ?></span></span></a></li>
                                                
                                                <li><a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/pending_statement.php" class="btn-vertical" target="_blank"><span>Statement Mapping Approval<span class="badge"><?php if (Statementmapping($con, $sessionid) > 0) echo Statementmapping($con, $sessionid); ?></span></span></a></li>

             <!-- end shiva -->    
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- End of Finance -->
                          <?php }  if($module=="#Resco"){?>
                              <!-- Resco  start by puja-->
                              <div class="tab-pane" id="Resco">
                                    <div class="tender-sec">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">RESCO</h4>
                                            </div>
                                            <div class="col-lg-12 col-md-12 mb-2">
                                                <div class="ten-vertical">
                                                    <ul class="nav nav-pills">
                                                        <li><a href="#rescoprocreq" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('rescoprocreq')"><span>Procurement Request <span class="badge"><?php if((totalprocmntReq($con,$sessionid))>0){ echo totalprocmntReq($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/resco/resco_panel/manage_valuation/valuation_aprvl_list.php" class="btn-vertical" target="_blank"><span>Valuation<span class="badge"><?php if(totalevaluetn($con,$sessionid)){ echo totalevaluetn($con,$sessionid); }?></span></span></a></li>                                                        
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/resco/resco_panel/mng_project_unit/prj_unit_apprv_list.php" class="btn-vertical" target="_blank"><span> Unit <span class="badge"><?php if((total_unt($con,$sessionid))>0){ echo total_unt($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/resco/resco_panel/mng_device/device_approval.php" class="btn-vertical" target="_blank"><span> Device <span class="badge"><?php if((total_devic($con,$sessionid))>0){ echo total_devic($con,$sessionid); }?></span></span></a></li>
                                                        <!--<li><a href="#rescoclient_dtls" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('rescoclient_dtls')"><span> Client <span class="badge"><?php //if((total_client($con,$sessionid))>0){ echo total_client($con,$sessionid); }?></span></span></a></li> -->
                                                        <li><a href="#rescocompnent_dtls" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('rescocompnent_dtls')"><span> Check List <span class="badge"><?php if((total_component($con,$sessionid))>0){ echo total_component($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="#rescobill_dtls" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('rescobill_dtls')"><span> Bill <span class="badge"><?php if((total_bill($con,$sessionid))>0){ echo total_bill($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/resco/resco_panel/mng_client/client_approval.php" class="btn-vertical" target="_blank"><span> Client <span class="badge"><?php if((total_client($con,$sessionid))>0){ echo total_client($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="#rescdpr" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('rescdpr')"><span>DPR<span class="badge"><?php if(rescodprallpending($con,$sessionid)){ echo rescodprallpending($con,$sessionid); }?></span></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                              <!-- End of Resco by puja -->
                              <?php }  if($module=="#Master"){?>
                              <!-- Master -->
                              <div class="tab-pane" id="Master">
                                 <div class="tender-sec">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Master</h4>
                                       </div>
                                       <div class="col-lg-12 col-md-12 mb-2">
                                          <div class="ten-vertical">
                                             <ul class="nav nav-pills">
                                                <li><a href="#pendbnkaccount" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendbnkaccount')"><span>Bank Account <span class="badge"><?php if((ttlpendbnkacc($con,$sessionid))>0){ echo ttlpendbnkacc($con,$sessionid); }?></span></span></a></li>
                                                <li><a href="#pendltrmaster" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pendltrmaster')"><span>Letter Master <span class="badge"></span></span></a></li>
                                                <li><a href="#master_project" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('master_project')"><span>Project <span class="badge"><?php if((TotalprojectApproval($con,$sessionid))>0){ echo TotalprojectApproval($con,$sessionid); }?></span></span></a></li>
                                                 <li><a href="#penbenefimstr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('penbenefimstr')"><span> Beneficiary Account <span class="badge"><?php if((TotalPenBeniCount($con,$sessionid))>0){ echo TotalPenBeniCount($con,$sessionid); }?></span></span></a></li>
                                                 <li><a href="#mng_customer" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('mng_customer')"><span>Manage Customer <span class="badge"><?php if((customerpendingcount($con,$sessionid))>0){ echo customerpendingcount($con,$sessionid); }?></span></span></a></li>
                                                 <li><a href="#mng_creditor" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('mng_creditor')"><span>Manage Creditor <span class="badge"><?php if((TotalcreditorApproval($con,$sessionid))>0){ echo TotalcreditorApproval($con,$sessionid); }?></span></span></a></li>
                                        <!-- Added by Rakesh for master policy on dt:12/08/24 -->
                                                <li><a href="#policy" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('policy')"><span>Policy<span class="badge"><?php if((TotalpolicyApproval($con,$sessionid))>0){ echo TotalpolicyApproval($con,$sessionid);} ?></span></span></a></li>
                                                <!-- End by Rakesh -->
                                                <!-- Added by Rakesh for master quality on dt:12/08/24 -->
                                                <li><a href="#quality" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('quality')"><span>Quality<span class="badge"><?php if((TotalqualityApproval($con,$sessionid))>0){ echo TotalqualityApproval($con,$sessionid);} ?></span></span></a></li>
                                                <!-- End by Rakesh -->
                                        <li><a href="#manage_organisation" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('manage_organisation')"><span>Manage Organisation <span class="badge"><?php if((TotalorgCount($con,$sessionid))>0){ echo TotalorgCount($con,$sessionid); }?></span></span></a></li>
                                        <li><a href="#manage_bank" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('manage_bank')"><span>Manage Bank <span class="badge"><?php if((TotalbankCount($con,$sessionid))>0){ echo TotalbankCount($con,$sessionid); }?></span></span></a></li>
                                        <li><a href="#manage_location" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('manage_location')"><span>Manage Location <span class="badge"><?php if((TotalLocationCount($con,$sessionid))>0){ echo TotalLocationCount($con,$sessionid); }?></span></span></a></li>
                                        <!-- Master Purchase Created by Umesh -->
                                        <li><a href="#master_pur" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('master_pur')"><span>Purchase<span class="badge"><?php if((master_pur_TotalCount($con,$sessionid))>0){ echo master_pur_TotalCount($con,$sessionid); }?></span></span></a></li>
                                        <!-- Master HR Created by Bikash -->
                                        <li><a href="#master_hr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('master_hr')"><span>HR<span class="badge"><?php if((master_hr_TotalCount($con,$sessionid))>0){ echo master_hr_TotalCount($con,$sessionid); }?></span></span></a></li>
                                        <li><a href="#meeting" data-toggle="pill" class="btn-vertical" onclick="getAprvlPage('pendMeeting')"><span>MEETING<span class="badge"><?php if(ttl_meet($con,$sessionid)>0){ echo ttl_meet($con,$sessionid);} ?></span></span></a></li>
                                        
                                        <li><a href="#mstr_legal" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('mstr_legal')"><span>Legal<span class="badge"><?php if((Totallegal($con,$sessionid))>0){ echo Totallegal($con,$sessionid); }?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/manage_opening_balance/openingapproval_balance.php" class="btn-vertical" target="_blank"><span>Manage Opening Balance<span class="badge"><?php if((TotalOpnBlnc($con,$sessionid))>0){ echo TotalOpnBlnc($con,$sessionid); }?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blocking/pending_creditor_blocking.php?type=1" class="btn-vertical" target="_blank"><span>Creditor Blocking<span class="badge"><?php if (creditorblockingcount($con, $sessionid) > 0) echo creditorblockingcount($con, $sessionid); ?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blocking/pending_creditor_blocking.php?type=0" class="btn-vertical" target="_blank"><span>Creditor Unblocking<span class="badge"><?php if (creditorunblockingcount($con, $sessionid) > 0) echo creditorunblockingcount($con, $sessionid); ?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/pending_customer_blocking.php?type=1" class="btn-vertical" target="_blank"><span>Customer Blocking<span class="badge"><?php if (customerblockingcount($con, $sessionid) > 0) echo customerblockingcount($con, $sessionid); ?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/pending_virtual_account.php" class="btn-vertical" target="_blank"><span>Pending Virtual Account Approval<span class="badge"><?php if (virtual_account_count($con, $sessionid) > 0) echo virtual_account_count($con, $sessionid); ?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/pending_customer_blocking.php?type=0" class="btn-vertical" target="_blank"><span>Customer Unblocking<span class="badge"><?php if (customerunblockingcount($con, $sessionid) > 0) echo customerunblockingcount($con, $sessionid); ?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php" class="btn-vertical" target="_blank"><span>Auto-Blocking<span class="badge"><?php if (creditor_customer_auto_blockingcount($con, $sessionid) > 0) echo creditor_customer_auto_blockingcount($con, $sessionid); ?></span></span></a></li>
                                        <li><a href="#master_inventory" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('master_inventory')"><span>Inventory <span class="badge"><?php if((TotalinventoryApproval($con,$sessionid))>0){ echo TotalinventoryApproval($con,$sessionid); }?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=1" class="btn-vertical" target="_blank"><span>Creditor Blacklisting<span class="badge"><?php if (creditorblacklistingcount($con, $sessionid) > 0) echo creditorblacklistingcount($con, $sessionid); ?></span></span></a></li>
                                        <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=2" class="btn-vertical" target="_blank"><span>Creditor Whitelisting<span class="badge"><?php if (creditorwhitelistingcount($con, $sessionid) > 0) echo creditorwhitelistingcount($con, $sessionid); ?></span></span></a></li>
                                        <!-- Master HR End -->
                                        <!----------manage godown------->
                                        <!--<div class="row">
                                            <div class="col-md-12">
                                              <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">PROJECT</h4>
                                            </div>
                                            <div class="col-lg-12 col-md-12 mb-2">
                                              <div class="ten-vertical">
                                                 <ul class="nav nav-pills">
                                                    <li><a href="#godownmstr" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('godownmstr')"><span> Manage Godown <span class="badge"><?php if((ttlpendgodown($con,$sessionid))>0){ echo ttlpendgodown($con,$sessionid); }?></span></span></a></li>
                                                 </ul>
                                              </div>
                                            </div>
                                        </div>-->
                                    <!----------manage godown------->
                                             </ul>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!-- master end -->
                              <?php }  if($module=="#Collection"){?>
                                <!-- Collection -->
                            <div class="tab-pane coll" id="Collection">
                                <div class="tender-sec">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">COLLECTION</h4>
                                        </div>
                                        <div class="col-lg-12 col-md-12 mb-2">
                                            <div class="ten-vertical">
                                                <ul class="nav nav-pills">
                                                    <li><a href="#pi_details" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('pi_details')"><span>Bill Print <span class="badge"><?php if((total_PIandEI_Detls($con,$sessionid))>0){ echo total_PIandEI_Detls($con,$sessionid); }?></span></span></a></li>
                                                    <li><a href="#ei_details" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('ei_details')"><span>EI Details <span class="badge"><?php if((total_EIDetls($con,$sessionid))>0){ echo total_EIDetls($con,$sessionid); }?></span></span></a></li>
                                                    
                                                    <li class="cmcbill"> <a href="#cmcbillprint" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('cmcbillprint')"> <span>CMC Bill Print <?php
                                                    if( in_array($_SESSION['ERP_SESS_ID'], $collection_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collection_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $collection_approver['third_approver']) )
                                                    {
                                                        ?> <span class="badge"><?= (cmc_bill_print($con,$_SESSION['ERP_SESS_ID'])>0) ? cmc_bill_print($con,$_SESSION['ERP_SESS_ID']) : '';  ?></span> <?php
                                                    }
                                                    ?> </span> </a> </li>
                                                    <li class="ded_map_EI"> <a href="#ded_map_EI" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('ded_map_EI')"> <span>Deduction Mapping EI <?php  
                                                    $pmnt_assign_approver=pmnt_assign_approver($con,$_SESSION['ERP_SESS_ID']);
                                                    if( in_array($_SESSION['ERP_SESS_ID'], $pmnt_assign_approver['first_approver']) || in_array($_SESSION['ERP_SESS_ID'], $pmnt_assign_approver['second_approver']) || in_array($_SESSION['ERP_SESS_ID'], $pmnt_assign_approver['third_approver']) )
                                                    {
                                                        ?> <span class="badge"><?= (deduction_map_EI_pending($con,$_SESSION['ERP_SESS_ID'])>0) ? deduction_map_EI_pending($con,$_SESSION['ERP_SESS_ID']) : ''; ?></span> <?php 
                                                    }
                                                    ?> </span> </a> </li>
                                                    <li><a href="#colldpr" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('colldpr')"><span>DPR<span class="badge"><?php if(collectiondprallpending($con,$sessionid)){ echo collectiondprallpending($con,$sessionid); }?></span></span></a></li>
                                                    
                                                   <li>
                                                      <a href="#bill_followup" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('bill_followup')"><span>Bill Followup Attachment<span class="badge">
                                                      <?php echo bill_followup_attach_pend($con,$sessionid);?>
                                                      </span></span>
                                                      </a>
                                                   </li>
                                                   
                                                   <li>
                                                      <a href="#mailed_inf" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('mailed_inf')"><span>Invoice copy Mailed<span class="badge">
                                                      <?php echo mailed_inf_pend($con,$sessionid);?>
                                                      </span></span>
                                                      </a>
                                                   </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <!-- colection end-->
                            <?php }  if($module=="#Itdevelopment"){?>
                                <!-- Collection -->
                            <div class="tab-pane coll" id="Itdevelopment">
                                <div class="tender-sec">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">IT DEVELOPMENT</h4>
                                        </div>
                                        <div class="col-lg-12 col-md-12 mb-2">
                                            <div class="ten-vertical">
                                                <ul class="nav nav-pills">
                                                    <li ><a href="#reporterpend" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('taskdetails')"><span>Task <span class="badge"><?php if(Totaltask($con,$sessionid)>0){ echo Totaltask($con,$sessionid);} ?></span></span></a></li>
                                                    <li ><a href="#pendcomplain" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('complainaprvl')"><span>ERP Complain <span class="badge"><?php if(TotalErpcomplain($con,$sessionid)>0){ echo TotalErpcomplain($con,$sessionid);} ?></span></span></a></li>
                                                    <li ><a href="#pendbackend" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('backendchange')"><span>Backend Change Request <span class="badge"><?php if(TotalBackendchange($con,$sessionid)>0){ echo TotalBackendchange($con,$sessionid);} ?></span></span></a></li>
                                                    <li ><a href="#pendright" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('rightchange')"><span>Right Change Request <span class="badge"><?php if(TotalRightchange($con,$sessionid)>0){ echo TotalRightchange($con,$sessionid);} ?></span></span></a></li>
                                                    <li ><a href="#penderptable" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('erptable')"><span>ERP Table<span class="badge"><?php if(TotalErptable($con,$sessionid)>0){ echo TotalErptable($con,$sessionid);} ?></span></span></a></li>
                                                    <li ><a href="#pendrestriction" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('restrictiontest')"><span>Restriction Test<span class="badge"><?php if(Totalrestriction($con, $sessionid)>0){ echo Totalrestriction($con, $sessionid);} ?></span></span></a></li>
                                            
                                                    
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                           
                            <?php }  if($module=="#meeting"){?>
                                
                            <div class="tab-pane coll" id="meeting">
                                <div class="tender-sec">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">MEETING</h4>
                                        </div>
                                        <div class="col-lg-12 col-md-12 mb-2">
                                            <div class="ten-vertical">
                                                <ul class="nav nav-pills">
                                                     <li><a href="#pendMeeting" class="btn-vertical" data-toggle="pill"  onclick="getAprvlPage('pendMeeting')"><span>All<span class="badge"><?php if((ttl_meet($con,$sessionid))>0){ echo ttl_meet($con,$sessionid); }?></span></span></a></li>
       
                                                    
                                            
                                                    
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <!-- colection end-->
                            <?php } if($module=="#ddcrm"){   ?>
                                <!--- DD CRM START ----->
                                <div class="tab-pane coll" id="meeting">
                                    <div class="tender-sec">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">DD CRM</h4>
                                            </div>
                                            <div class="col-lg-12 col-md-12 mb-2">
                                                <div class="ten-vertical">
                                                    <ul class="nav nav-pills">
                                                        <!--<li><a href="#ddcrmChngDistribtrList" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmChngDistribtrList')"><span>Change Distributor<span class="badge"><?php if((chngDistibtrTotal($con,$sessionid))>0){ echo chngDistibtrTotal($con,$sessionid); }?></span></span></a></li>-->
                                                        <!--<li><a href="#ddcrmChngDistribtrBulkList" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmChngDistribtrBulkList')"><span>Change Distributor Bulk<span class="badge"><?php if((chngDistibtrBulkTotal($con,$sessionid))>0){ echo chngDistibtrBulkTotal($con,$sessionid); }?></span></span></a></li>-->
                                                        <!--<li><a href="#ddcrmexpricelist" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmexpricelist')"><span>Ex-Price List<span class="badge"><?php if((TotalExpricelist($con,$sessionid))>0){ echo TotalExpricelist($con,$sessionid); }?></span></span></a></li>-->
                                                        <!--<li><a href="#ddcrmspclexpricelist" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmspclexpricelist')"><span>Special Ex-Price List<span class="badge"><?php if((TotalspclExpricelist($con,$sessionid))>0){ echo TotalspclExpricelist($con,$sessionid); }?></span></span></a></li>-->
                                                        <!--<li><a href="#ddcrmspclexpricelist" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmforexpricelist')"><span>FOR Ex-Price List<span class="badge"><?php if((TotalforExpricelist($con,$sessionid))>0){ echo TotalforExpricelist($con,$sessionid); }?></span></span></a></li>-->
                                                        <!--<li><a href="#ddcrmmatcatlist" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmmatcatlist')"><span>Material Category List<span class="badge"><?php if((Totalmatcatlist($con,$sessionid))>0){ echo Totalmatcatlist($con,$sessionid); }?></span></span></a></li>-->
                                                        <!--<li><a href="#ddcrmdiscountlist" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmdiscountlist')"><span>Discount Approval List<span class="badge"><?php if((Totaldiscountlist($con,$sessionid))>0){ echo Totaldiscountlist($con,$sessionid); }?></span></span></a></li>-->
                                                        <!--<li><a href="#ddcrmcollectionlist" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmcollectionlist')"><span>Collection Approval List<span class="badge"><?php if((Totalcollectionlist($con,$sessionid))>0){ echo Totalcollectionlist($con,$sessionid); }?></span></span></a></li>-->
                                                        <li><a href="#ddcrmQuotionList" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('ddcrmQuotionList')"><span>Quotation<span class="badge"><?php if((quotationTotal($con,$sessionid))>0){ echo quotationTotal($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/mangePI/pi_convertDtls_apvrList.php" class="btn-vertical" target="_blank"><span>PI<span class="badge"><?php if((PITotal($con,$sessionid))>0){ echo PITotal($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/manage_DealerToDistbtrConvrsion/dlr_dstrbtr_vs.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>Dealer To Distributor Conversion<span class="badge"><?php if((DlrToDistibtr_Total($con,$sessionid))>0){ echo DlrToDistibtr_Total($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/manage_complainMstr/complain_aprovrList.php" class="btn-vertical" target="_blank"><span>Complain Type<span class="badge"><?php if((complainTyp_Total($con,$sessionid))>0){ echo complainTyp_Total($con,$sessionid); }?></span></span></a></li>
                                                        
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/so_details/pending_so_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>SO Details<span class="badge"><?php if((ttl_ddcrm_so_details($con,$sessionid))>0){ echo ttl_ddcrm_so_details($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/do_details/all_do_details_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>DO Details<span class="badge"><?php if((ttl_ddcrm_do_details($con,$sessionid))>0){ echo ttl_ddcrm_do_details($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/do_factory/invoiceing_pending.php?lo_type=pending" class="btn-vertical" target="_blank"><span>DO Factory<span class="badge"><?php if((ttl_ddcrm_dofactory_details($con,$sessionid))>0){ echo ttl_ddcrm_dofactory_details($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/collection/pending_collection.php?lo_type=pending" class="btn-vertical" target="_blank"><span>Collection<span class="badge"><?php if((Totalcollectionlist($con,$sessionid))>0){ echo Totalcollectionlist($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/mtrl_ctgrstn.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>Material Category List<span class="badge"><?php if((Totalmatcatlist($con,$sessionid))>0){ echo Totalmatcatlist($con,$sessionid); }?></span></span></a></li>
                                                        
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/pricelist.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>Ex-Price List<span class="badge"><?php if((TotalExpricelist($con,$sessionid))>0){ echo TotalExpricelist($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/specialpricelist.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>Special Ex-Price List<span class="badge"><?php if((TotalspclExpricelist($con,$sessionid))>0){ echo TotalspclExpricelist($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/forpricelist.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>FOR Ex-Price List<span class="badge"><?php if((TotalforExpricelist($con,$sessionid))>0){ echo TotalforExpricelist($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/discountlist.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>Discount Approval List<span class="badge"><?php if((Totaldiscountlist($con,$sessionid))>0){ echo Totaldiscountlist($con,$sessionid); }?></span></span></a></li>
                                                        
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/mange_changDistributor/chngDistibrReq_apvr_list.php" class="btn-vertical" target="_blank"><span>Change Distributor<span class="badge"><?php if((chngDistibtrTotal($con,$sessionid))>0){ echo chngDistibtrTotal($con,$sessionid); }?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/mange_changDistributorBulk/chngDistrbtrBulk_apvr_list.php" class="btn-vertical" target="_blank"><span>Change Distributor Bulk<span class="badge"><?php if((chngDistibtrBulkTotal($con,$sessionid))>0){ echo chngDistibtrBulkTotal($con,$sessionid); }?></span></span></a></li>
                                                        
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/debitor_credit_limit/vw_approval_credit_limit_req_overall.php" class="btn-vertical" target="_blank"><span>Debtor Credit Limit<span class="badge"><?php if(creditlimit_debtor($con,$sessionid)>0){echo creditlimit_debtor($con,$sessionid);} ?></span></span></a></li>
                                                        
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/material_moment/mrn_acceptance/mrn_acceptance_approval.php" target="_blank" class="btn-vertical"><span>Material Movement MRN <span class="badge"><?php if (material_movement_mrn($con, $sessionid) > 0) { echo material_movement_mrn($con, $sessionid); } ?></span></span></a></li>
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/rtl_procurement_reqst/approve_procurement_reqst.php" target="_blank" class="btn-vertical"><span>Retail Procurement Request<span class="badge"><?php if (rtl_prcrmnt_rqst($con, $sessionid) > 0) { echo rtl_prcrmnt_rqst($con, $sessionid); } ?></span></span></a></li>
                                                    <?php
                                                        /*$result_mnu = mysqli_query($con, "SELECT `allow_emp` FROM `master_menu` WHERE `id` = '1553' ");
                                                        $wheremnu2 = '';
                                                        $empLists3='';
                                                        $empList_2  = array();
                                                        $fetch = mysqli_fetch_object($result_mnu);
                                                        if($fetch->allow_emp==''){$arr = array();}else{
                                                            $arr = array_slice(unserialize($fetch->allow_emp),1);}
                                                            $empLists3 = implode(',',$arr);
                                                            if($empLists3!=''){
                                                            $wheremnu2 .= 'OR pt.name IN ('.$empLists3.')';
                                                        }*/
                                                        //Check Access for Enquiry List
                                                        $url = 'dd_crm/panel/enquiry_list.php';
                                                        $wheremnu = getEmpList($url, $con);
                                                        //print_r($wheremnu);
                                                            if (in_array($sessionid, $wheremnu)) {
                                                    ?>                
                                                        <li><a href="<?php echo SITE_URL; ?>/basic/dd_crm/panel/enquiry_list.php" class="btn-vertical" ><span>Enquiry List</span></a></li>
                                                    <?php }?>                  
                                                    
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                                <!--- DD CRM END ----->
                               <?php } if($module=="#factory_crm"){   ?>
                                <!--- Factory CRM START ----->
                              <div class="tab-pane coll" id="meeting">
                                 <div class="tender-sec">
                                       <div class="row">
                                          <div class="col-md-12">
                                             <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Factory CRM</h4>
                                          </div>
                                          <div class="col-lg-12 col-md-12 mb-2">
                                             <div class="ten-vertical">
                                                   <ul class="nav nav-pills">
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/mangeQuotation/quotation_apvr_list.php" class="btn-vertical" target="_blank"><span>Quotation<span class="badge"><?php if((factory_quotationTotal($con,$sessionid))>0){ echo factory_quotationTotal($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/mangePI/pi_convertDtls_apvrList.php" class="btn-vertical" target="_blank"><span>PI<span class="badge"><?php if((factory_PITotal($con,$sessionid))>0){ echo factory_PITotal($con,$sessionid); }?></span></span></a></li>
                                                      
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/so_details/pending_so_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>SO Details<span class="badge"><?php if((factory_ttl_ddcrm_so_details($con,$sessionid))>0){ echo factory_ttl_ddcrm_so_details($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/do_details/approval_do_details.php?lo_type=pending" class="btn-vertical" target="_blank"><span>DO Details<span class="badge"><?php if((factory_ttl_ddcrm_do_details($con,$sessionid))>0){ echo factory_ttl_ddcrm_do_details($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/do_factory/invoiceing_pending.php?lo_type=pending" class="btn-vertical" target="_blank"><span>DO Factory<span class="badge"><?php if((factory_ttl_ddcrm_dofactory_details($con,$sessionid))>0){ echo factory_ttl_ddcrm_dofactory_details($con,$sessionid); }?></span></span></a></li>
                                                      
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/pricelist.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>Ex-Price List<span class="badge"><?php if((factory_TotalExpricelist($con,$sessionid))>0){ echo factory_TotalExpricelist($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/specialpricelist.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>Special Ex-Price List<span class="badge"><?php if((factory_TotalspclExpricelist($con,$sessionid))>0){ echo factory_TotalspclExpricelist($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/forpricelist.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>FOR Ex-Price List<span class="badge"><?php if((factory_TotalforExpricelist($con,$sessionid))>0){ echo factory_TotalforExpricelist($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/Factory_CRM/panel/discountlist.php?diltodis_type=pending" class="btn-vertical" target="_blank"><span>Discount Approval List<span class="badge"><?php if((factory_Totaldiscountlist($con,$sessionid))>0){ echo factory_Totaldiscountlist($con,$sessionid); }?></span></span></a></li>
                                                   </ul>
                                             </div>
                                          </div>
                                       </div>
                                 </div>
                              </div> 
                              <!--- Factory CRM END ----->
                              <?php
                            } if($module=="#penalty"){
                                ?>
                                <!--- Penalty start ----->
                                <div class="tab-pane coll" id="meeting">
                                    <div class="tender-sec">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Penalty</h4>
                                            </div>
                                            <div class="col-lg-12 col-md-12 mb-2">
                                                <div class="ten-vertical">
                                                    <ul class="nav nav-pills">
                                                        <li><a href="#pndngpenalty" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pndngpenalty')"><span>Approve Penalty<span class="badge"><?php if((ttlpenaltyApproval($con,$sessionid))>0){ echo ttlpenaltyApproval($con,$sessionid); }?></span></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                                <!--- Penalty end ----->
                                <?php
                            }if($module=="#waveoff"){
                                ?>
                                <!--- Wave Off start ----->
                                <div class="tab-pane coll" id="meeting">
                                    <div class="tender-sec">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Wave off</h4>
                                            </div>
                                            <div class="col-lg-12 col-md-12 mb-2">
                                                <div class="ten-vertical">
                                                    <ul class="nav nav-pills">
                                                        <li><a href="#pndngwaveoff" class="btn-vertical" data-toggle="pill"  onclick="aprvltypes('pndngwaveoff')"><span>Approve Waveoff<span class="badge"><?php if((ttlwaveoffApproval($con,$sessionid))>0){ echo ttlwaveoffApproval($con,$sessionid); }?></span></span></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--- Wave Off end ----->
                                <?php }  if($module=="#Insurance"){?>
                              <!-- Expense -->
                              <div class="tab-pane" id="Insurance">
                                <div class="tender-sec">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">INSURANCE</h4>
                                        </div>
                                        <div class="col-lg-12 col-md-12 mb-2">
                                            <div class="ten-vertical">
                                                <ul class="nav nav-pills"> 
                                                   <li><a href="#mngdependent" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('mngdependent')"><span>Dependent Master <span class="badge"><?php if((TotalMngDepenCount($con,$sessionid))>0){ echo TotalMngDepenCount($con,$sessionid); }?></span></span></a></li>
                                                   <li><a href="#health_insurance" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('health_insurance')"><span>Health Insurance <span class="badge"><?php if((TotalHealthCount($con,$sessionid))>0){ echo TotalHealthCount($con,$sessionid); }?></span></span></a></li>
                                                </ul>
                                                    
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                              </div>
                              <?php }  if($module=="#Meeting"){?>
                                <!-- Meeting -->
                                <div class="tab-pane" id="Meeting">
                                    <div class="tender-sec">
                                        <div class="row">
                                           <div class="col-md-12">
                                               <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">MEETING</h4>
                                            </div>
                                            <div class="col-lg-12 col-md-12 mb-2">
                                                <div class="ten-vertical">
                                                    <ul class="nav nav-pills"> 
                                                        <li><a href="#mngschlmeet" class="btn-vertical" data-toggle="pill" onclick="aprvltypes('mngschlmeet')"><span>MEETING CREATION <span class="badge"><?php if((TotalMngSchlMeetCount($con,$sessionid))>0){ echo TotalMngSchlMeetCount($con,$sessionid); }?></span></span></a></li>              
                                                     </ul>
                                                 </div>
                                              </div>
                                           </div>
                                       </div>
                                    </div>
                                   <!-- End of Meeting -->
                                <?php
                                }if($module=="#Audit"){?>
                                    <!-- Audit -->
                                    <div class="tab-pane" id="Audit">
                                        <div class="tender-sec">
                                            <div class="row">
                                            <div class="col-md-12">
                                                <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Audit</h4>
                                                </div>
                                                <div class="col-lg-12 col-md-12 mb-2">
                                                    <div class="ten-vertical">
                                                        <ul class="nav nav-pills"> 
                                                            <li><a href="<?php echo SITE_URL; ?>/basic/audit/manage_audit/all_audit_list.php?lo_type=pending" class="btn-vertical" target="_blank"><span>Raise Audit <span class="badge"><?php if((ttl_raiseAudit_Approval($con,$sessionid))>0){ echo ttl_raiseAudit_Approval($con,$sessionid); }?></span></span></a></li>
                                                            <li><a href="<?php echo SITE_URL; ?>/basic/audit/manage_audit/all_audit_list.php?lo_type=my_reply_pending" class="btn-vertical" target="_blank"><span>Reply Audit <span class="badge"><?php if((ttl_replyAudit_Approval($con,$sessionid))>0){ echo ttl_replyAudit_Approval($con,$sessionid); }?></span></span></a></li>
                                                            <li><a href="<?php echo SITE_URL; ?>/basic/audit/manage_audit/all_audit_list.php?lo_type=my_adtcnf_tab" class="btn-vertical" target="_blank"><span>Auditor Confirmation <span class="badge"><?php if((ttl_AuditrConfmation_Approval($con,$sessionid))>0){ echo ttl_AuditrConfmation_Approval($con,$sessionid); }?></span></span></a></li>    
                                                            <li><a href="<?php echo SITE_URL; ?>/basic/audit/manage_audit/management_cnf_list.php?lo_type=mng_pending" class="btn-vertical" target="_blank"><span>Management Confirmation <span class="badge"><?php if((ttl_MangmntConfirmation_Approval($con,$sessionid))>0){ echo ttl_MangmntConfirmation_Approval($con,$sessionid); }?></span></span></a></li>                  
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    <!-- End of Audit -->
                                    <?php
                                }if($module=="#Inventory"){?>
                                    <div class="tab-pane" id="Inventory">
                                       <div class="tender-sec">
                                          <div class="row">
                                             <div class="col-md-12">
                                                <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Inventory</h4>
                                             </div>
                                             <div class="col-lg-12 col-md-12 mb-2">
                                                <div class="ten-vertical">
                                                   <ul class="nav nav-pills"> 
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Material-Internal-Request/vw_material_pending.php" class="btn-vertical" target="_blank"><span>Material Internal Request <span class="badge"><?php if((mtrl_internal_rqst($con,$sessionid))>0){ echo mtrl_internal_rqst($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Material-Issue/matrl_issue_mypending.php" class="btn-vertical" target="_blank"><span>Material Issue <span class="badge"><?php if((mtrl_issue($con,$sessionid))>0){ echo mtrl_issue($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Material-Return-To-Godown/matrl_return_pending.php" class="btn-vertical" target="_blank"><span>Material Return To Godown <span class="badge"><?php if((mtrl_rtrn_gdwn($con,$sessionid))>0){ echo mtrl_rtrn_gdwn($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Material-Return-To-Supplier/vw_mtrl_rtrn.php" class="btn-vertical" target="_blank"><span>Material Return To Supplier <span class="badge"><?php if((mtrl_rtrn_suplr($con,$sessionid))>0){ echo mtrl_rtrn_suplr($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Store-To-Store-Request/mtrl_str_dsptch_req_my_pend.php" class="btn-vertical" target="_blank"><span>Store To Store Request <span class="badge"><?php if((str_to_str_rqst($con,$sessionid))>0){ echo str_to_str_rqst($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/Store-To-Store-Dispatch/str_dsptch_dtl_pending.php" class="btn-vertical" target="_blank"><span>Store To Store Dispatch <span class="badge"><?php if((str_to_str_dispt($con,$sessionid))>0){ echo str_to_str_dispt($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/assemble/my_pend_assemble.php" class="btn-vertical" target="_blank"><span>Assemble <span class="badge"><?php if((invt_asmbl($con,$sessionid))>0){ echo invt_asmbl($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/inventory/deassemble/apvl_dsmbl_list.php" class="btn-vertical" target="_blank"><span>Disassemble <span class="badge"><?php if((invt_dsmbl($con,$sessionid))>0){ echo invt_dsmbl($con,$sessionid); }?></span></span></a></li>
                                                   </ul>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <?php }if($module=="#Amendment"){?>
                                    <div class="tab-pane" id="Amendment">
                                       <div class="tender-sec">
                                          <div class="row">
                                             <div class="col-md-12">
                                                <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Amendment</h4>
                                             </div>
                                             <div class="col-lg-12 col-md-12 mb-2">
                                                <div class="ten-vertical">
                                                   <ul class="nav nav-pills"> 
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/amendment/po_amendment/po_amendment_approval.php" class="btn-vertical" target="_blank"><span>PO Amendment<span class="badge"><?php if((po_amendment($con,$sessionid))>0){ echo po_amendment($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/amendment/jo_amendment/jo_amendment_approval.php" class="btn-vertical" target="_blank"><span>JO Amendment<span class="badge"><?php if((jo_amendment($con,$sessionid))>0){ echo jo_amendment($con,$sessionid); }?></span></span></a></li>

                                                  </ul>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                <?php }if($module=="#DirectCustomer"){?>
                                    <div class="tab-pane" id="DirectCustomer">
                                       <div class="tender-sec">
                                          <div class="row">
                                             <div class="col-md-12">
                                                <h4 class="text-center fw-bolder" style=" color:#2f3234e8; letter-spacing:1px; margin:0px; display: inline-block;">Direct Customer</h4>
                                             </div>
                                             <div class="col-lg-12 col-md-12 mb-2">
                                                <div class="ten-vertical">
                                                   <ul class="nav nav-pills">
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/direct_customer/customer_master/my_pending.php" class="btn-vertical" target="_blank"><span>Customer Master <span class="badge"><?php if((customer_master($con,$sessionid))>0){ echo customer_master($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/direct_customer/cp_master/my_pending.php" class="btn-vertical" target="_blank"><span>Channel Partner Master <span class="badge"><?php if((chnl_prtnr_mstr($con,$sessionid))>0){ echo chnl_prtnr_mstr($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/direct_customer/order/my_pending.php" class="btn-vertical" target="_blank"><span>Order <span class="badge"><?php if((dir_cstmr_ordre($con,$sessionid))>0){ echo dir_cstmr_ordre($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/direct_customer/customer_billing/my_pending.php" class="btn-vertical" target="_blank"><span>Billing to Customer <span class="badge"><?php if((bil_to_cstmr($con,$sessionid))>0){ echo bil_to_cstmr($con,$sessionid); }?></span></span></a></li>
                                                      <li><a href="<?php echo SITE_URL; ?>/basic/direct_customer/credit_limit/my_pending.php" class="btn-vertical" target="_blank"><span>Credit Limit <span class="badge"><?php if((dir_cstmr_crd_lmt($con,$sessionid))>0){ echo dir_cstmr_crd_lmt($con,$sessionid); }?></span></span></a></li>
                                                   </ul>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                <?php }
} ?>
