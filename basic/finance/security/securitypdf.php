<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL Security report. 
# About Page: This page is used for All Security report listing excel download
# Creation By: Sreedhar Panigrahi
# Creation Date: 
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Linked Page(s): for the Security report 
# Database Tables: 
//======================================================================================
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
include "securityFunctions.php";
$db = new Dbfunctions($con);
if (isset($_REQUEST['action'])) {
    $mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'P');
    $mpdf->setFooter('{PAGENO}');
    ob_start();
      $orgns = $_REQUEST['organisation_id'];
      $fmdate = $_REQUEST['frm_date'];
      $fdts = date("Y-m-d", strtotime($fmdate));
      $todate = $_REQUEST['t_date'];
      $tdts = date("Y-m-d", strtotime($todate));
      $orgns = $_REQUEST['orgns'];
      if ($orgns == '') {
            $orgcondition = '';
            $orgnname = 'All';
      } else {
            $orgcondition = "AND `organisation` = '" . $_REQUEST['orgns'] . "'";
            $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
            if ($orgnname == '' || $orgnname == null) {
                  $orgnname = 'Not Available';
            }
      }
      ?>
      <div class="col-lg-12 col-md-12 ">
		<div class="table-responsive">
			<table id="aptbl" width="100%" class="table table-bordered" border="1" style="border-collapse: collapse;">
                <thead>
                    <tr>
                        <td colspan="8" align="center">
                            <p class="text-danger"><strong>Period : </strong><?php echo $fmdate;?> to <?php echo $todate;?></p>
                        </td>
                        <td colspan="8" align="center">
                            <p class="text-danger"><strong>Organisation : </strong><?php echo $orgnname;?></p>
                        </td>
                    </tr>
    				<tr class="info">
    					<th width="5%" style="text-align:center;">SL.</th>
                        <th width="7%" style="text-align:center;">Purpose</th>
                        <?php if($_REQUEST['action'] == 'alldetails'){?>
    					<th width="9%" style="text-align:center;">In Shape Of</th>
                        <?php }?>
                        <th width="7%" style="text-align:center;">Security Number</th>
    					<th width="7%" style="text-align:center;">Security Amount</th>
                        <?php if($_REQUEST['action'] == 'bgdetails'){?>
    					<th width="7%" style="text-align:center;">FD NO Against BG</th>
                        <th width="7%" style="text-align:center;">FD Amount Against BG</th>
                        <?php }?>
                        <!-- <th width="9%" style="text-align:center;">In Form Of</th> -->
                        <th width="10%" style="text-align:center;">Department Name</th>
                        <th width="9%" style="text-align:center;">State</th>
    					<th width="7%" style="text-align:center;">Bank Name</th>
    					<th width="11%" style="text-align:center;">Prepare Date</th>
    					<th width="11%" style="text-align:center;">Expire Date</th>
                         <?php if($_REQUEST['action'] == 'bgdetails'){?>
    					<th width="7%" style="text-align:center;">Claim Date</th>
                        <?php }?>
    					<th width="8%" style="text-align:center;">Cancelled Date</th>
    					<th width="5%" style="text-align:center;">Remarks</th>
    					<th width="5%" style="text-align:center;">Amendment/Renew (Y/N)</th>
    					<th width="5%" style="text-align:center;">Amendment/Renew Date</th>
                        <th width="5%" style="text-align:center;">Returned Credit Amount</th>
    					<th width="5%" style="text-align:center;">Returned Credit Dt</th>
    				</tr>
                <thead>
                    <tbody>
				<?php 
                    if($_REQUEST['action'] == 'alldetails'){
                        // $result = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` UNION ALL SELECT * FROM `fin_dd_useddetail` UNION ALL SELECT * FROM `fin_bg_useddetail`"); // Old one 
                        $result =  mysqli_query($con,"SELECT `id`,`fd_id`,`type` AS `type`,`secrettype`,`security_no`,`security_amount`,`organisation`,`state`,`department`,`fd_amount`,`fd_usedamt`,`remaing_fdamt`,`created_on`,`status` FROM `fin_fd_useddetail` WHERE `created_on` BETWEEN '".$fdts."' AND '".$tdts."' UNION SELECT `id`, `fd_id`, 'BG' AS `type`, `secrettype`, `security_no`, `security_amount`, NULL AS `organisation`, NULL AS `state`, NULL AS `department`, `fd_amount`, `fd_usedamt`, `remaing_fdamt`, `created_on`, `status` FROM `fin_bg_useddetail` WHERE `created_on` BETWEEN '".$fdts."' AND '".$tdts."' UNION SELECT `id`, `fd_id`, 'DD' AS `type`, `secrettype`, `security_no`, `security_amount`, NULL AS `organisation`, NULL AS `state`, NULL AS `department`, `fd_amount`, `fd_usedamt`, `remaing_fdamt`, `created_on`, `status` FROM `fin_dd_useddetail` WHERE `created_on` BETWEEN '".$fdts."' AND '".$tdts."' $orgcondition "); //Sreedhar
                       
                    }else if($_REQUEST['action'] == 'fddetails'){
                        $result = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE   `created_on` between '".$fdts."' AND '".$tdts."' $orgcondition ORDER BY `id` DESC"); 
                    }elseif($_REQUEST['action'] == 'dddetails'){
                        $result = mysqli_query($con, "SELECT * FROM `fin_dd_useddetail` WHERE  `created_on` between '".$fdts."' AND '".$tdts."' $orgcondition ORDER BY `id` DESC"); 
                    }elseif($_REQUEST['action'] == 'bgdetails'){
                        $result = mysqli_query($con, "SELECT * FROM `fin_bg_useddetail` WHERE  `created_on` between '".$fdts."' AND '".$tdts."' $orgcondition ORDER BY `id` DESC"); 
                    }
                    $i=1;
                    if($row = mysqli_num_rows($result)>0){
                    while($fetch = mysqli_fetch_object($result))
                    { 
                        $dept = $fetch->department;
                        $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dept'");
                        $getnmdprts = mysqli_fetch_object($getdpr);
                        $department=$getnmdprts->department; 
                        $state = $fetch->state;
                        $getstate = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `id`='$state'");
                        $getstatedtl = mysqli_fetch_object($getstate);
                        $statename = $getstatedtl->sname; 
                        if($fetch->type == 'FD'){
                            $getfddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetch->fd_id'");
                           while($getfddtl = mysqli_fetch_object($getfddetails)){
                               $bankname = $getfddtl->fd_banknm;
                               $preparedate = $getfddtl->fd_date;
                               $expirydate = $getfddtl->fdexpr_date;
                           }
                        }elseif($fetch->type == 'BG'){
                            $getfddetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetch->fd_id'");
                            $getfddtl = mysqli_fetch_object($getfddetails);
                            $bankname = $getfddtl->bg_bnknm;
                            $preparedate = $getfddtl->bgpreprd_dt;
                            $expirydate = $getfddtl->bgexpr_dt;
                        }elseif($fetch->type == 'DD'){
                            $getfddetails = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetch->fd_id'");
                            $getfddtl = mysqli_fetch_object($getfddetails);
                            $bankname = $getfddtl->dd_banknm;
                            $preparedate = $getfddtl->dd_date;
                            $expirydate = $getfddtl->ddexpr_date;
                        }
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->secrettype;?></td>
                        <?php if($_REQUEST['action'] == 'alldetails'){?>
                        <td><?php echo $fetch->type;?></td>
                        <?php }?> 
                        <td><?php echo $fetch->security_no;?></td>
                        <td><?php echo $fetch->security_amount;?></td>
                        <?php if($_REQUEST['action'] == 'bgdetails'){?>
                        <td>----</td>
                        <td>----</td>
                        <?php }?>
                        <td class="text-center"><?php echo empty($department) ? 'Not Available' : $department; ?></td>
                        <td class="text-center"><?php echo empty($statename)? 'Not Available' : $statename;?></td>
                        <td class="text-center"><?php echo empty($bankname)? 'Not Available':$bankname;?></td>
                        <td class="text-center"><?php echo empty($preparedate)? 'Not Available':$preparedate;?></td>
                        <td class="text-center"><?php echo empty($expirydate)? 'Not Available':$expirydate;?></td>
                        <?php if($_REQUEST['action'] == 'bgdetails'){?>
                        <td>----</td>
                        <?php }?>
                        <td>---</td>
                        <td>---</td>
                        <td>---</td>
                        <td>---</td>
                        <td>---</td>
                        <td>---</td>
                                       
                    </tr>
                <?php  $i++;} } else { echo "<tr><td colspan='17' class='text-center text-danger fw-bolder'>No results found for your current filters.</td></tr>";}?>
                </tbody>
			</table>
		</div>
	</div>
      <?php 
      $html = ob_get_contents();
      ob_end_clean();
      $mpdf->WriteHTML($html);
      $mpdf->Output('Target_list' . time() . '.pdf', 'I');
      //$mpdf->Output('Target_list'.time().'.pdf','D');
      exit();
}?>
