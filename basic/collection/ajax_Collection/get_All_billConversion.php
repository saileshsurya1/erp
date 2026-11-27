<?php 
require_once('../../config.php'); 

$i=0;
$outer_tab_type=$_POST['outer_tab_val'];
$inner_tab_type=$_POST['inner_tab_val'];

/*for search filter start
/************************/
$where='';
if ( $_POST['project_id']!='' && $_POST['subproj_id']!='' ) 
{
  $where.='AND Project.id="'.$_POST['project_id'].'" AND Subproject.id="'.$_POST['subproj_id'].'" ';
}

if ( $_POST['project_id']!='' && $_POST['subproj_id']=='' ) 
{
  $where.='AND Project.id="'.$_POST['project_id'].'" ';
}
/*for search filter end
/************************/

$res_run_tab = mysqli_query($con,"SELECT Subproject.*, Project.id AS prj_id, Project.pname
                      FROM `prj_subproject` AS Subproject
                      LEFT JOIN `prj_project` AS Project ON Subproject.pid=Project.id
                      WHERE Subproject.status='1' AND Project.status='1' AND Project.ptype='EPC' ".$where." ");

/*FOR PROJECT TAB
*****************/
if (  $_POST['outer_tab_val']=='Project'  ) 
{
  ?>
  <thead> 
    <tr> 
      <th rowspan="2">SL.NO</th>
      <th rowspan="2">PROJECT</th>
      <th rowspan="2">SUBPROJECT</th>
      <th colspan="3" style="text-align: center;">CONVERSION TOTAL</th>
      <th colspan="3" style="text-align: center;"> BILL COMPLETED</th>
      <th colspan="3" style="text-align: center;">BILL PENDING</th>
    </tr> 
    <tr>
      <th>WORK</th>
      <th>SUPPLY</th>
      <th>TRIAL RUN</th>
      <th>WORK</th>
      <th>SUPPLY</th>
      <th>TRIAL RUN</th>
      <th>WORK</th>
      <th>SUPPLY</th>
      <th>TRIAL RUN</th>
    </tr>
  </thead>
  <tbody> 
  <?php
    if (  $_POST['inner_tab_val']=='Running'  ) 
    {

      if ( $res_run_tab->num_rows>0 ) 
      {
        while( $fetch_project_run = mysqli_fetch_object($res_run_tab) )
        {
          $i++;
          $project_id=$fetch_project_run->prj_id;
          $sub_prj_id=$fetch_project_run->id;
          ?>
          <tr>
            <td><?php echo $i;?></td>

            <td><a style="text-decoration: none;" href="billing_report.php?pid=<?php echo $project_id;?>&spid=<?php echo $sub_prj_id;?>&outer_tab=<?php echo $outer_tab_type;?>&inner_tab=<?php echo $inner_tab_type;?>"><?php echo $fetch_project_run->pname;?></a></td>

            <td><a style="text-decoration: none;" href="billing_report.php?pid=<?php echo $project_id;?>&spid=<?php echo $sub_prj_id;?>&outer_tab=<?php echo $outer_tab_type;?>&inner_tab=<?php echo $inner_tab_type;?>"><?php echo $fetch_project_run->spname;?></a></td>

            <!-- CONVERSION TOTAL START-->
            <td>
              <?php
                $work_conv_complt = mysqli_query($con,"SELECT SUM(cc) AS sum_cc FROM prj_add_conversion WHERE project_id='".$project_id."' AND subproject_id='".$sub_prj_id."' ");
                $fetch_work_conv_complt = mysqli_fetch_object($work_conv_complt);
                
                echo $conv_tot_work = ( $fetch_work_conv_complt->sum_cc!='' ) ? $fetch_work_conv_complt->sum_cc : "0";
              ?>
            </td>
            <td>
              <?php
              $conv_supply = mysqli_query($con,"SELECT SUM(unit_raised) AS tunit FROM prj_raise_bms WHERE prj_id='".$project_id."' AND sp_id='".$sub_prj_id."' ");
              $fetch_conv_supply = mysqli_fetch_object($conv_supply);

              echo $conv_tot_supply = ( $fetch_conv_supply->tunit!='' ) ? $fetch_conv_supply->tunit : "0";
              ?>
            </td>
            <td>
              <?php
              $trial_conv_complete = mysqli_query($con,"SELECT SUM(cc) AS sum_trial_cc FROM prj_add_trial_conversion WHERE project_id='".$project_id."' AND subproject_id='".$sub_prj_id."' ");
              $fetch_trial_conv_complete = mysqli_fetch_object($trial_conv_complete);

              echo $conv_total_trialrun = ( $fetch_trial_conv_complete->sum_trial_cc!='' ) ? $fetch_trial_conv_complete->sum_trial_cc : "0";
              
              ?>
            </td>
            <!-- CONVERSION TOTAL END -->

            <!-- BILL COMPLETED START-->
            <td>
              <?php
              $bill_compl_work = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_t_unit 
                                      FROM prj_billprint AS x
                                      LEFT JOIN prj_amt_details AS y ON x.unique_id=y.unique_id
                                      WHERE x.project_id='".$project_id."' AND x.sp_id='".$sub_prj_id."' AND x.bill_type='1'  AND x.first_approve_status='1' AND x.second_approve_status='1'");
              $fetch_bill_compl_work = mysqli_fetch_object($bill_compl_work);

              echo $tot_bill_compl_work = ( $fetch_bill_compl_work->sum_t_unit!='' ) ? $fetch_bill_compl_work->sum_t_unit : "0";
              ?>
            </td>
            <td>
              <?php
              $bill_compl_supply = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_supply_unit 
                                      FROM prj_billprint AS x
                                      LEFT JOIN prj_amt_details AS y ON x.unique_id=y.unique_id
                                      WHERE x.project_id='".$project_id."' AND x.sp_id='".$sub_prj_id."' AND x.bill_type='2' AND x.first_approve_status='1' AND x.second_approve_status='1'");
              $fetch_bill_compl_supply = mysqli_fetch_object($bill_compl_supply);

              echo $tot_bill_compl_supply = ( $fetch_bill_compl_supply->sum_supply_unit!='' ) ? $fetch_bill_compl_supply->sum_supply_unit : "0";
              ?>
            </td>
            <td>
              <?php
              $bill_compl_trialrun = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_trial_unit 
                                        FROM prj_billprint AS x
                                        LEFT JOIN prj_amt_trial_details AS y ON x.unique_id=y.unique_id
                                        WHERE x.project_id='".$project_id."' AND x.sp_id='".$sub_prj_id."' AND x.bill_type='3' AND x.first_approve_status='1' AND x.second_approve_status='1'");
              $fetch_bill_compl_trialrun = mysqli_fetch_object($bill_compl_trialrun);

              echo $tot_bill_compl_trialrun = ( $fetch_bill_compl_trialrun->sum_trial_unit!='' ) ? $fetch_bill_compl_trialrun->sum_trial_unit : "0";
              ?>
            </td>
            <!-- BILL COMPLETED END-->

            <!-- BILL PENDING START-->
            <td>
              <?php
              echo $bill_pending_wrk =  $conv_tot_work - $tot_bill_compl_work;
              ?>
            </td>
            <td>
              <?php
              echo $bill_pending_supply = $conv_tot_supply - $tot_bill_compl_supply;
              ?>
            </td>
            <td>
              <?php
              echo $bill_pending_trialrun = $conv_total_trialrun - $tot_bill_compl_trialrun;
              ?>
            </td>
            <!-- BILL PENDING END-->

          </tr>
          <?php
        }
      }
      else
      {
        ?>
        <tr> <td colspan="6">NO DATA FOUND</td> </tr>
        <?php
      }
    }
  ?>
  </tbody>
  <?php
}


/*FOR CMC TAB
**************/
if (  $_POST['outer_tab_val']=='CMC'  ) 
{
  ?>
  <thead> 
    <tr> 
      <th>SL.NO</th>
      <th>PROJECT</th>
      <th>SUBPROJECT</th>
      <th>UNIT TILL NO.</th>
      <th>PASSED</th>
      <th>BILLED</th>
      <th>UNBILLED</th>
    </tr>
  </thead> 
  <tbody>
    <?php
      if (  $_POST['inner_tab_val']=='Running'  ) 
      {

        if ( $res_run_tab->num_rows>0 )
        {
          while( $fetch_cmc_run = mysqli_fetch_object($res_run_tab) )
          {
            $i++;
            $project_id=$fetch_cmc_run->prj_id;
            $sub_prj_id=$fetch_cmc_run->id;
            ?>
            <tr>
              <td><?php echo $i;?></td>
              <td><?php echo $fetch_cmc_run->pname;?></td>
              <td><?php echo $fetch_cmc_run->spname;?></td>

              <!-- UNIT TILL NOW START-->
              <td>
                <?php
                $unit_till_query= mysqli_query($con,"SELECT main_time,select_main_mode FROM prj_valuation  WHERE project_id='".$project_id."' AND subprj_id='".$sub_prj_id."' ");
                if ( $unit_till_query->num_rows>0 ) 
                {
                  $fetch_unit_till =  mysqli_fetch_object($unit_till_query);

                   $cmc_per  = $fetch_perioud->main_time;
                   $mode = $fetch_perioud->select_main_mode;
                }
                else
                {
                  $unit_till_query= mysqli_query($con,"SELECT cmc_per,mode FROM main_valuation_add  WHERE project_id='".$project_id."' AND subproject_id='".$sub_prj_id."' ");
                  $fetch_unit_till =  mysqli_fetch_object($unit_till_query);

                  $cmc_per  = $fetch_perioud->cmc_per;
                  $mode = $fetch_perioud->mode;
                }

                if( $mode == 'Monthly')
                {
                  $time_period = 1;
                  $count_per = ($cmc_per * 12)/1; //for number of periods
                }
                if( $mode == 'Quarterly')
                {
                  $time_period = 3;
                  $count_per = ($cmc_per * 12)/3;
                }
                if( $mode == 'Half Yearly') 
                {
                  $time_period = 6;
                  $count_per = ($cmc_per * 12)/6;
                }
                if( $mode == 'Yearly')
                {
                  $time_period = 12;
                  $count_per = ($cmc_per * 12)/12;
                }
                ?>
              </td>
              <!-- UNIT TILL NOW END-->

              <!-- PASSED START-->
              <td>
                <?php
                $cmc_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='".$project_id."' AND subprj_id='".$sub_prj_id."' ");
                $fetch_cmc_passed = mysqli_fetch_object($cmc_passed);

                echo $tot_cmc_passed = ( $fetch_cmc_passed->sm_convert!='' ) ? $fetch_cmc_passed->sm_convert : "0";
                ?>
              </td>
              <!-- PASSED END-->

              <!-- BILLED START-->
              <td>
                <?php
                $cmc_billed = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_t_unit 
                                          FROM coll_cmc_billprint AS x
                                          LEFT JOIN coll_cmc_amt_details AS y ON x.unique_id=y.unique_id
                                          WHERE x.project_id='".$project_id."' AND x.sp_id='".$sub_prj_id."' AND x.first_approve_status='1' AND x.second_approve_status='1'");
                $fetch_cmc_billed = mysqli_fetch_object($cmc_billed);

                echo $tot_cmc_billed = ( $fetch_cmc_billed->sum_t_unit!='' ) ? $fetch_cmc_billed->sum_t_unit : "0";
                ?>
              </td>
              <!-- BILLED END-->

              <!-- UNBILLED START-->
              <td>
                <?php
                echo $total_unbilled = $tot_cmc_passed - $tot_cmc_billed;
                ?>
              </td>
              <!-- UNBILLED END-->

            </tr>
            <?php
          }
        }
        else
        {
          ?>
          <tr> <td colspan="7">NO DATA FOUND</td> </tr>
          <?php
        }

      }
    ?>
  </tbody>
  <?php
}
?>

