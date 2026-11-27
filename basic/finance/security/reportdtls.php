<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: securityreport.php
# About Page: This page is used for Security Reports.
# Creation By: Gayatri Gochhayat ..
# Creation Date: 29.03.2022
# Modification By: Sreedhar Panigrahi
# Modification Date: 28-12-2023
//======================================================================================
//=======functions for manufacture debtors and supplier financial report.
require_once('../../auth.php');
require_once('../../config.php');
include "securityFunctions.php";
$db = new Dbfunctions($con);
if(isset($_REQUEST['action']) && isset($_REQUEST['orgns']) && isset($_REQUEST['fdts']) && isset($_REQUEST['tdts']))
{
    $orgns = $_REQUEST['orgns'];
    if($orgns ==''){
        $orgcondition = '';
        $orgnname= 'All';
    }else {
        $orgcondition = "AND `organisation` = '".$_REQUEST['orgns']."'";
        $orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
        if($orgnname =='' || $orgnname == null){
            $orgnname ='Not Available';
        }
    }
    $fmdate = $_REQUEST['fdts'];
    $fdts=date("Y-m-d",strtotime($fmdate));
    $todate = $_REQUEST['tdts'];
    $tdts=date("Y-m-d",strtotime($todate));
    ?>
	<div class="col-lg-12 col-md-12 ">
		<div class="table-responsive">
			<table id="aptbl" width="100%" class="table table-bordered" border="1">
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
                        <?php if($_REQUEST['action'] == 'ALL'){?>
    					<th width="9%" style="text-align:center;">In Shape Of</th>
                        <?php }?>
                        <th width="7%" style="text-align:center;">Security Number</th>
    					<th width="7%" style="text-align:center;">Security Amount</th>
                        <?php if($_REQUEST['action'] == 'BG'){?>
    					<th width="7%" style="text-align:center;">FD NO Against BG</th>
                        <th width="7%" style="text-align:center;">FD Amount Against BG</th>
                        <?php }?>
                        <!-- <th width="9%" style="text-align:center;">In Form Of</th> -->
                        <th width="10%" style="text-align:center;">Department Name</th>
                        <th width="9%" style="text-align:center;">State</th>
    					<th width="7%" style="text-align:center;">Bank Name</th>
    					<th width="11%" style="text-align:center;">Prepare Date</th>
    					<th width="11%" style="text-align:center;">Expire Date</th>
                         <?php if($_REQUEST['action'] == 'BG'){?>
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
                    if($_REQUEST['action'] == 'ALL'){
                       $result =  mysqli_query($con,"SELECT `id`,`fd_id`,`type` AS `type`,`secrettype`,`security_no`,`security_amount`,`organisation`,`state`,`department`,`fd_amount`,`fd_usedamt`,`remaing_fdamt`,`created_on`,`status` FROM `fin_fd_useddetail` WHERE `created_on` BETWEEN '".$fdts."' AND '".$tdts."' UNION SELECT `id`, `fd_id`, 'BG' AS `type`, `secrettype`, `security_no`, `security_amount`, NULL AS `organisation`, NULL AS `state`, NULL AS `department`, `fd_amount`, `fd_usedamt`, `remaing_fdamt`, `created_on`, `status` FROM `fin_bg_useddetail` WHERE `created_on` BETWEEN '".$fdts."' AND '".$tdts."' UNION SELECT `id`, `fd_id`, 'DD' AS `type`, `secrettype`, `security_no`, `security_amount`, NULL AS `organisation`, NULL AS `state`, NULL AS `department`, `fd_amount`, `fd_usedamt`, `remaing_fdamt`, `created_on`, `status` FROM `fin_dd_useddetail` WHERE `created_on` BETWEEN '".$fdts."' AND '".$tdts."' $orgcondition "); //Sreedhar
                    }else if($_REQUEST['action'] == 'FD'){
                        $result = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE   `created_on` between '".$fdts."' AND '".$tdts."' $orgcondition ORDER BY `id` DESC"); 
                    }elseif($_REQUEST['action'] == 'DD'){
                        $result = mysqli_query($con, "SELECT * FROM `fin_dd_useddetail` WHERE  `created_on` between '".$fdts."' AND '".$tdts."' $orgcondition ORDER BY `id` DESC"); 
                    }elseif($_REQUEST['action'] == 'BG'){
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
                        <?php if($_REQUEST['action'] == 'ALL'){?>
                        <td><?php echo $fetch->type;?></td>
                        <?php }?> 
                        <td><?php echo $fetch->security_no;?></td>
                        <td><?php echo $fetch->security_amount;?></td>
                        <?php if($_REQUEST['action'] == 'BG'){?>
                        <td>----</td>
                        <td>----</td>
                        <?php }?>
                        <td class="text-center"><?php echo empty($department) ? 'Not Available' : $department; ?></td>
                        <td class="text-center"><?php echo empty($statename)? 'Not Available' : $statename;?></td>
                        <td class="text-center"><?php echo empty($bankname)? 'Not Available':$bankname;?></td>
                        <td class="text-center"><?php echo empty($preparedate)? 'Not Available':$preparedate;?></td>
                        <td class="text-center"><?php echo empty($expirydate)? 'Not Available':$expirydate;?></td>
                        <?php if($_REQUEST['action'] == 'BG'){?>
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
<?php }
?>	











