<?php

require_once('../../../../auth.php');

require_once('../../../../config.php');

date_default_timezone_set("Asia/Calcutta");
$sessionid=$_SESSION['ERP_SESS_ID'];

$action=$_REQUEST['action'];

class Presntrd_And_Gen
{
    public static function GetRecord($con,$Unit,$Project,$SubProject)
    {

        $TotalPresRead = $TotalPrevRead = 0;
        $YesterDay = date('Y-m-d',strtotime("-1 days"));

        $sql="SELECT y.id as untbmsid FROM `resco_untbill_details` x 
        LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` 
        WHERE x.`pid`='$Unit' AND x.status='1' ORDER BY y.unit ASC";
        $result = mysqli_query($con,$sql);
        while($fetch=mysqli_fetch_object($result)) 
        { 
            //$Units = $fetch->untbmsid;
            $get_prevdt = mysqli_query($con, "SELECT * FROM `resco_bill_unitvalu` WHERE `prj_id`='$Project' AND `sub_pid`='$SubProject' AND `grupbms`='$Unit'  AND indibisulbms_id= '$fetch->untbmsid' ORDER BY id DESC LIMIT 1");

            $ftch_prevdt = mysqli_fetch_object($get_prevdt);

            $LastBillDate = ($ftch_prevdt->bill_dt !='') ? $ftch_prevdt->bill_dt : $YesterDay;

            $TotalPrevRead += ($ftch_prevdt->pr_reading !=0 ) ? $ftch_prevdt->pr_reading : 0 ;

            $sql3 = "SELECT  TRIM(`device_key`) AS device_key  FROM `resco_device_details` WHERE `project`= '$Project' AND `sub_project` = '$SubProject' AND `unit` = '$fetch->untbmsid' AND `status` = '1' AND apval_status='2' AND category ='Meter' ORDER BY id DESC";
            $get_devky= mysqli_query($con,$sql3);

            if(mysqli_num_rows($get_devky) >0)
            {
                while($ftch_dvcky=mysqli_fetch_object($get_devky)) 
                {
                    $dkey=$ftch_dvcky->device_key;

                    $q = "SELECT x.unitkey_id, x.Total_AC_Active_Energy AS totl_ac_ctengry  
                      FROM `resco_trackso_untdatadtls` x
                      WHERE x.unitkey_id = '".$dkey."' AND DATE(x.Trackso_Date) BETWEEN '".$LastBillDate."' AND '".$YesterDay."' ORDER BY x.Trackso_Date DESC LIMIT 1 ";
                    $get_lstrecord=mysqli_query($con,$q);
                    $ftch_lastrecord = mysqli_fetch_object($get_lstrecord);

                    $sum_val = $ftch_lastrecord->totl_ac_ctengry ;
                    $TotalPresRead += $sum_val;
                    //$totl_sum_prentrd += $sum_val;
                }
            }
        }

      $TotalGen = $TotalPresRead - $TotalPrevRead;
      $ReturnArray['PresRead']= $TotalPresRead;
      $ReturnArray['Gen'] = $TotalGen;
      return $ReturnArray;
    }
}

// Filter unit bill List

if ($action =="unit_bil_list") 
{
    //print_r($_POST);

    $table      = '';
    $byear   = $_POST["byear"];
    $bmonth     = $_POST["bmonth"];

    $whr_complit="";
    if ($byear!='' || $bmonth!='') {
        $searchDate = $byear."-".$bmonth;
        $whr_complit .=" AND x.bill_dat like '$searchDate%' ";

    }
    else 
    {
        $whr_complit .="AND 1=1";
    }
    
    $table .='<table class="table table-bordered w-100 dataTable no-footer" role="grid" id="datatable" border="1">
        <thead>
            <tr>
                <th>Sl.No.</th>
                <th>PROJECT</th>
                <th>SUB PROJ</th>
                <th>UNIT NAME</th>
                <th>LAST BILL DATE</th>
                <th>LAST READING</th>
                <th>PRESENT DATE</th>
                <th>PRESENT READING</th> 
                <th>UNIT GEN</th>
                <th>AMOUNT</th>
                <th>SATUS</th>
                <th>NEXT BILL DATE</th>
                <th>VIEW</th>
            </tr>
        </thead>
        <tbody>'; 
            $result = mysqli_query($con,"SELECT x.*, y.pname, z.spname,a.unitname FROM `resco_unitwise_calcultn` x 
                LEFT JOIN prj_project y ON x.project = y.id 
                LEFT JOIN prj_subproject z ON x.sub_p = z.id 
                LEFT JOIN resco_unitbill a ON x.unitnm = a.id
                WHERE x.status ='1' AND x.`fst_status_apvl` IN ('1') AND x.`secnd_status_apvl` IN ('1') GROUP BY x.unitnm ORDER BY x.id DESC");
            $i=0;
            $tolt_prevrd='0';
            while($fetch=mysqli_fetch_object($result)) 
            { 
                $i++;
                $p_id= $fetch->project;
                $sub_id = $fetch->sub_p;
                $unt_id = $fetch->unitnm;
                $unit_name = $fetch->unitname;
                $newdt = new DateTime();
                $to_date = $newdt->modify("-1 days")->format('Y-m-d');
                /*$main_unt_id=$db->getRecordsfromDatabase("SELECT y.id as untbmsid","`resco_untbill_details` x  LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id`","x.`pid`='$unt_id' AND x.status='1'","y.unit ASC","");*/

                $sql_bil_dtls = mysqli_query($con,"SELECT x.*, x.id AS prmanetid, y.* FROM              resco_bill_unitvalu_invice x 
                  LEFT JOIN resco_bill_unitvalu y ON x.`id`=y.`bil_invic_id` 
                  WHERE x.p_id='$fetch->project' AND x.sub_id='$fetch->sub_p' AND x.grupbmsid='$fetch->unitnm' AND x.apval_status!='7' ORDER BY x.id DESC LIMIT 1 ");
                
                $ftch_bil_dtls = $sql_bil_dtls->fetch_object();
                if($sql_bil_dtls->num_rows > 0){
                  $last_bill_dt = date('d-m-Y', strtotime($ftch_bil_dtls->bill_dt));
                  $last_bill_dt1 = $ftch_bil_dtls->bill_dt;
                  $last_reding = $ftch_bil_dtls->totl_presnt_rd;
                  $totl_amount = $ftch_bil_dtls->total_value_amnt;
                  $prev_dt = $ftch_bil_dtls->prev_dt;
                  $last_bill_moth = date('m',strtotime($ftch_bil_dtls->bill_dt));

                }else{
                  $last_reding = '0';
                  $last_bill_dt='0';
                  $totl_amount ='0';
                  $newdt1 = new DateTime();
                  $last_bill_dt1 = $newdt1->modify("-1 days")->format('Y-m-d');
                }

                /*$en_ledgdtls=$db->getEPCstatement2($p_id,$sub_id,$unt_id);
                $ledgdtls=json_decode($en_ledgdtls,true);
                print_r($ledgdtls);
                $totl_pr_read=$ledgdtls['totl_pr_read'];
                $totl_genratn=$ledgdtls['totl_genratn'];*/

                $res = Presntrd_And_Gen::GetRecord($con,$unt_id,$p_id,$sub_id); // corrent reading and genration
                if($res['PresRead'] !='0'){
                    $PresRead = number_format((float)$res['PresRead'], 2, '.', ''); //$res['PresRead'];
                    $Gen = number_format((float)$res['Gen'], 2, '.', ''); //$res['Gen'];
                }else{
                    $PresRead = $ftch_bil_dtls->totl_presnt_rd_fst;
                    $Gen = 0;
                }
                
                $curent_moth = date("m");
                if($last_bill_moth== $curent_moth){
                    $stat = '<i style=color:green;>RAISED</i>';
                }else{
                    $stat = '<i style=color:red;>NOT RAISED</i>';
                }
                if($last_bill_dt !='0'){
                    $get_billdt = $last_bill_dt;
                    $next_dt = date('01-m-Y', strtotime('+1 month', strtotime($get_billdt)));
                    

                }else{
                    $next_dt = date('01-m-Y');
                }
                    
                /*if ($byear != '' || $bmonth != '') 
                {
                  
                    $action_html = "<a href='unt_billist_dtls.php?p_id=$fetch->project&sub_id=$fetch->sub_p&unt_id=$fetch->unitnm&byear=$byear&bmonth=$bmonth' style='text-decoration:none;' class='btn btn-primary'><b>View</b></a>";
                }
                else{
                  
                    $action_html = "<a href='unt_billist_dtls.php?p_id=$fetch->project&sub_id=$fetch->sub_p&unt_id=$fetch->unitnm' style='text-decoration:none;' class='btn btn-primary'><b>View</b></a>";
                  
                }*/
                $action_html = "<a href='unt_billist_dtls.php?p_id=$fetch->project&sub_id=$fetch->sub_p&unt_id=$fetch->unitnm' style='text-decoration:none;' class='btn btn-primary'><b>View</b></a>";
                $table .='<tr>

                    <td>'.$i.'</td>

                    <td>'.$fetch->pname.'</td>

                    <td>'.$fetch->spname.'</td>

                    <td>'.$fetch->unitname.'</td>

                    <td>'.$last_bill_dt.'</td>

                    <td>'.$last_reding.'</td>

                    <td>'.$presnt_bil_dt = date('d-m-Y').'</td>

                    <td>'.$PresRead.'</td>

                    <td>'.$Gen.'</td>
                    <td>'.$totl_amount.'</td>

                    <td>'.$stat.'</td>
                    <td>'.$next_dt.'</td>
                    <td>'.$action_html.'</td>
                </tr>';
            }
        $table .='</tbody></table>';
    echo $table;

}
if ($action =="unit_bil_listdtls") 
{
    $whr_complit ='';
    $table_data = '';
    //$curnt_year = $_POST['byear'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $p_id = $_POST['p_id'];
    $sub_id = $_POST['sub_id'];
    $unt_id = $_POST['unt_id'];
    
    $searchDate = $byear = date('Y');

    /*if($curnt_year!=''){
        $whr_complit .=" AND y.bill_dt like '$searchDate%' ";
    }*/
    if($from_date && $to_date){

        $date1 = date("Y-m-d", strtotime($from_date));
        $date2 = date("Y-m-d", strtotime($to_date));

        $whr_complit .=" AND DATE(bill_dat) BETWEEN '$date1' AND '$date2' ";
    }
    else{
        $whr_complit .=" AND bill_dat like '$searchDate%' ";
    } 
       
    ?>
    <table class="table table-bordered w-100 dataTable no-footer" role="grid" id="datatable" border='1'>
        <thead>
            <tr style="background-color:#d9edf7">
                <th>SlNO</th>
                <th style="min-width:80px;">Request Date</th>
                <th style="min-width:80px;">Previous Date</th>
                <th style="min-width: 80px;">Previous Reading</th>
                <th style="min-width:80px;">Present Date</th>
                <th style="min-width: 80px;">Present Reading</th>
                <th style="min-width: 80px;">Generation</th>
                <th style="min-width:80px;">BILL Status</th>
                <th style="min-width: 80px;">Reading Status</th>
                <th style="min-width: 80px;">Enter Value</th>
                <th style="min-width: 80px;">Email Status</th>
                <th style="min-width: 80px;">RAISE</th>
                <th style="min-width: 80px;">MAIL Details</th>
                <th style="min-width:80px;">Pending With</th>
            </tr>
        </thead>
        <tbody>
            <?php
            /*$result = mysqli_query($con, "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 
                LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`
                WHERE y.`status`= '1' AND y.`prj_id`='$p_id' AND y.`sub_pid`='$sub_id' AND y.`grupbms`='$unt_id' $whr_complit GROUP BY y.bill_dt ORDER BY y.bill_dt ASC");*/

            //get total unit from group bms main table start 
            $mtch_indivdualbms = mysqli_query($con,"SELECT COUNT(x.unity) AS cunttotl1 FROM `resco_untbill_details` x 
                LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$unt_id' AND x.status='1'"); 
            $ftch_indivdualbms =  mysqli_fetch_object($mtch_indivdualbms);
            $totl_cuntbms = $ftch_indivdualbms->cunttotl1;

            $result = mysqli_query($con, "SELECT *, id AS prmanetid FROM `resco_bill_unitvalu_invice` WHERE `p_id`='$p_id' AND `sub_id`='$sub_id' AND `grupbmsid`='$unt_id' $whr_complit ORDER BY id ASC");
             
            $i=0;
            while($fetch=mysqli_fetch_object($result)) 
            { 
                $i++;
                $total_presntrd = $fetch->totl_presnt_rd_fst;
                $total_genratn=  $fetch->totl_genratn_fst;
                $total_prevrd = $total_presntrd - $total_genratn;
                
                if($fetch->apval_status =='0'){ 
                    $stus = '<b style=color:blue;>Raised</b>'; }
                if($fetch->apval_status =='1'){ 
                    $stus = '<b style=color:green;>Approved</b>'; }
                if($fetch->apval_status =='2'){ 
                    $stus = '<b style=color:#31b0d5;>Passed</b>'; }
                if($fetch->apval_status =='6'){ 
                    $stus = '<b style=color:#0f6d69;>Recheck</b>'; }
                if($fetch->apval_status =='7'){ 
                    $stus = '<b style=color:red;>Reject</b>'; }
                
                //get total unit COME from group bms start
                $get_billing_tbldata = mysqli_query($con, "SELECT COUNT(indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu` WHERE `prj_id`='$p_id' AND `sub_pid`='$sub_id' AND `grupbms`='$unt_id' GROUP BY bil_invic_id ORDER BY bil_invic_id ASC"); 
                $ftch_billing_tbldata = mysqli_fetch_object($get_billing_tbldata);
                $totl_singlbms = $ftch_billing_tbldata->cunttotl;

                if($totl_singlbms == $totl_cuntbms)
                {
                    $resding_stats = '<b style=color:green;>CAPTURED</b>';
                }
                if($totl_singlbms != $totl_cuntbms){
                    $resding_stats = '<b>NOT CAPTURED</b>';
                }
                //get total unit from group bms end 

                if(($fetch->apval_status=='0' || $fetch->apval_status=='6') && $fetch->created_by==$sessionid) {
                    $action_statsedit = "<a href='unt_bilvalu_dtls_edit.php?id=$fetch->prmanetid&p_id=$p_id&sub_id=$sub_id&unt_id=$unt_id' style='text-decoration:none;border-radius: 3rem;' class='btn btn-warning'>Update</i></a>";
                }

                if($fetch->email_stats =='0'){ 
                    $email_st= '<b style=color:orange;>Not Send</b>';
                }
                if($fetch->email_stats =='1'){
                    $email_st= '<b style=color:green;>Send</b>';
                }
                
                ?>
                <tr>
                    <td><?php  echo $i; ?></td>
                    <td><?php  echo date('d-m-Y', strtotime($fetch->invice_dat)); ?></td>
                    <td><?php  echo date('d-m-Y', strtotime($fetch->prev_dat)); ?></td>
                    <td><?php  echo $total_prevrd; ?></td>
                    <td><?php  echo $bill_dt = date('d-m-Y', strtotime($fetch->bill_dat)); ?></td>
                    <td><?php  echo $total_presntrd; ?></td>
                    <td><?php  echo $total_genratn; ?></td>
                    <td><?php  echo $stus ;?></td>
                    <td><?php  echo $resding_stats;?></td>
                    <td>
                        <?php if(($fetch->apval_status=='0' || $fetch->apval_status=='6') && $fetch->created_by==$sessionid) 
                        {
                            ?>
                            <a href="unt_bilvalu_dtls_edit.php?id=<?php echo $fetch->prmanetid;?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id; ?>" style="text-decoration:none;border-radius: 3rem;"  class="btn btn-warning">Update</i></a>
                            <?php 
                        }   ?>
                        <a href="unt_bilvalu_dtlsview.php?id=<?php echo $fetch->prmanetid;?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id; ?>&bill_dt=<?php echo $bill_dt;?>" style="text-decoration:none;border-radius: 3rem;" class="btn btn-primary">Details</a>
                    </td>
                    <td><?php  echo $email_st ;?></td>
                    <td>
                        <?php
                        if($fetch->apval_status =='1' && $fetch->email_stats =='0'){ 
                        ?>
                            <button class="btn btn-success" type="button" data-toggle="modal" data-target="#untdetail" style="border-radius: 3rem;" onclick="showuntbil_mail_dtls(<?=$fetch->prmanetid?>,<?=$p_id?>,<?=$sub_id?>,<?=$unt_id?>,<?=$bill_dt?>)"><strong>Email</strong></button>
                            <?php
                        }
                        else if($fetch->apval_status =='1' && $fetch->email_stats =='1')
                        {
                            ?>
                            <button class="btn btn-success" onclick="return confirm('Already Email Send');" style="border-radius: 3rem;"><strong>Email</strong></button>  
                            <?php
                        }else{
                            ?>
                            <button class="btn btn-success" onclick="return confirm('Before Approval Can Not Send Email');" style="border-radius: 3rem;"><strong>Email</strong></button>
                            <?php
                        }
                        ?>
                    </td>
                    <td>
                        <a href="unt_bill_maildtls.php?id=<?=$fetch->prmanetid;?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id; ?>&bill_dt=<?php echo $bill_dt; ?>" style="text-decoration:none;border-radius: 3rem;" class="btn btn-primary"><b>View</b></a>
                    </td>
                    <td>
                        <?php
                        $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                        $fetch_name = mysqli_fetch_object($name);
                        $fetch_name->fullname;
                        if($fetch->apval_status=='0'){
                          echo "<span style='color: #0f6d69;'>Pending With DEEPIKA BISWAL </span>";
                        }if($fetch->apval_status=='2'){
                          echo "<span style='color: #0f6d69;'>Pending With JOGASHISH BARIK</span>";
                        }if($fetch->apval_status=='1'){
                          echo "<span style='color: #0f6d69;'>Approved By $fetch_name->fullname </span>";
                        }
                        if($fetch->apval_status=='6'){
                          echo "<span style='color: #0f6d69;'>Recheck By $fetch_name->fullname </span>";
                        }
                        if($fetch->apval_status=='7'){
                          echo "<span style='color: #0f6d69;'>Reject By $fetch_name->fullname </span>";
                        }

                        ?>
                    </td>
                </tr>
                <?php
            }
            $next_i = $result->num_rows + 1;
            //$next_result = mysqli_query($con,"SELECT bill_dt,totl_presnt_rd,totl_genratn FROM resco_bill_unitvalu WHERE `prj_id`=  '$p_id' AND `sub_pid`='$sub_id' AND `grupbms`='$unt_id' ORDER BY id DESC LIMIT 1");
            $next_result = mysqli_query($con,"SELECT `bill_dat`, `totl_presnt_rd_fst`, `totl_genratn_fst`,`apval_status` FROM `resco_bill_unitvalu_invice` WHERE `p_id`='$p_id' AND `sub_id`='$sub_id' AND `grupbmsid`='$unt_id' AND apval_status!='7' ORDER BY id DESC LIMIT 1"); 
            $next_fetch=mysqli_fetch_object($next_result);
            if($next_fetch->bill_dat !=''){
                $next_date = date('d-m-Y',strtotime($next_fetch->bill_dat));
            }else{
                $next_date = '';
            }
            
            $res = Presntrd_And_Gen::GetRecord($con,$unt_id,$p_id,$sub_id); // corrent reading and genration
             
            if($res['PresRead'] !='0'){
                $PresRead = number_format((float)$res['PresRead'], 2, '.', ''); //$res['PresRead'];
                $Gen = number_format((float)$res['Gen'], 2, '.', ''); //$res['Gen'];
            }else{
                $PresRead = $next_fetch->totl_presnt_rd_fst;
                $Gen = 0;
            }
            ?>
            <tr>
                <td><?= $next_i ?></td>
                <td></td>
                <td><?=$next_date ?></td>
                <td><?= $next_fetch->totl_presnt_rd_fst ?></td>
                <td><?= date('d-m-Y') ?></td>
                <td><?=$PresRead?></td>
                <td><?=$Gen ?></td>
                <td><?php echo '<b style=color:red;>NOT RAISED</b>';?></td>
                <td><?php echo '<b>NOT CAPTURED</b>';?></td>
                <td>
                    <?php
                    if($next_fetch->apval_status=='')
                    {
                        ?>
                        <a href="unt_bilvalu_dtls.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id; ?>" style="text-decoration:none;border-radius: 3rem;" class="btn btn-success">Value</a>
                        <?php
                    }
                    else if($next_fetch->apval_status=='1')
                    {
                        ?>
                        <a href="unt_bilvalu_dtls.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id; ?>" style="text-decoration:none;border-radius: 3rem;" class="btn btn-success">Value</a>
                        <?php
                    }else{
                        ?>
                        <button class="btn btn-success" onclick="return confirm('Before Approval Bill Not Raised');" style="text-decoration:none;border-radius: 3rem;">Value</button>
                        <?php
                    }
                    ?>
                </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <?php
    //echo $table_data;
}
if ($action =="showmodal_maildata") 
{
    $model_id = $_POST['model_id'];
    $p_id = $_POST['p_id'];
    $sub_id = $_POST['sub_id'];
    $unt_id = $_POST['unt_id'];
    $bill_dt = $_POST['bill_dt'];
    

    ?>
    <input type="hidden" name="hiddenid" value="<?php echo $model_id; ?>">
    <input type="hidden" name="p_id" value="<?php echo $p_id; ?>">
    <input type="hidden" name="sub_id" value="<?php echo $sub_id; ?>">
    <input type="hidden" name="unt_id" value="<?php echo $unt_id; ?>">
    <input type="hidden" name="bill_dt" value="<?php echo $bill_dt; ?>">
    
    <div class ="row">
        <div class="col-lg-12" >
            <!--  <h4 class="modal-title" style="text-align: center;">Send Mail</h4> -->
        </div>
    </div>
    <div class ="row">
        <div class="col-lg-12">
          <table class="table table-striped tblbrder">
            <thead>
              <tr style="background-color: #eca0a0; ">
                <th>SlNo.</th>
                <th>Mail ID</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $j = 1;
              
              $get_mailid = mysqli_query($con, "SELECT * FROM `resco_untbil_emldetails` WHERE `untset_id`='$unt_id' AND status='1' ORDER BY email DESC");
              if(mysqli_num_rows($get_mailid))
              {
                while ($fetch_mail_dtls = mysqli_fetch_object($get_mailid))
                {
                ?>
                  <tr>
                    <td><?php echo $j; ?></td>
                    <td>
                      <?php echo $fetch_mail_dtls->email; ?>
                      <input type="hidden" name="email_id[]" id="email_id" value="<?php echo $fetch_mail_dtls->email; ?>">
                    </td>
                  </tr>
                <?php
                $j++;

                }
              }else{
                echo "<tr><td colspan='2' style='text-align:center;'> No Record Found </td></tr>";
              }
              ?>
            </tbody>  
          </table>
        </div>
    </div>
    <?php
}
?>