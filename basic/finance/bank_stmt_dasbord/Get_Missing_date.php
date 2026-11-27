<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
    
    $action = $_REQUEST['action'];
    if($action=="showemisDay"){
        $accid   = $_POST['accid'];
        $accNo = $_POST['accNo'];
        $initial_from_dt = $_POST['initial_from_dt'];
        $initial_to_dt   = $_POST['initial_to_dt'];

        $fdt = date('Y-m-d', strtotime($initial_from_dt));
        $tdt = date('Y-m-d', strtotime($initial_to_dt));

        $date_filter = " AND imp.`transac_dt` BETWEEN '".$fdt."' AND '".$tdt."' ";

        $qry_existing_dates = "SELECT DISTINCT DATE(imp.transac_dt) as transac_dt FROM `fin_banking_imports` imp INNER JOIN `fin_payment_entry` p ON (p.`bnkimprt_id` = imp.`id` AND p.`pay_approval_stat` NOT IN ('6','3')) LEFT JOIN `fin_statement_preview` stmt ON stmt.`id` = imp.`preview_id` WHERE imp.account_num='$accNo' $date_filter";

        $result_existing = mysqli_query($con, $qry_existing_dates);
        $existing_dates = [];
        while ($fetch = mysqli_fetch_assoc($result_existing)) {
            $existing_dates[$fetch['transac_dt']] = true;
        }

        // 2- Iterate through every calendar day in the period
        $missing_dates = [];
        $current_date  = new DateTime($fdt);
        $end_date      = new DateTime($tdt);

        while ($current_date <= $end_date) {
            $date_str = $current_date->format('Y-m-d');
            
            // 3- Check if the current date is NOT in the existing dates array
            if (!isset($existing_dates[$date_str])) {
                
                $day_of_week = $current_date->format('w');
                $day_type = 'No. Transaction';
                if ($day_of_week == 0) {
                    $day_type = 'Sunday';
                } else if ($day_of_week == 6) {
                    $day_type = 'Saturday';
                }
                
                // Add the missing date and its type to the list
                $missing_dates[] = [
                    'date' => $date_str,
                    'type' => $day_type
                ];
            }
            // Move to the next day
            $current_date->modify('+1 day');
        }
        
        ?> 	
        <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
            <div class="panel-heading" style="padding: 0; border-bottom: 1px solid #ddd;">
                <table class="table table-bordered" style="margin-bottom: 0;">
                    <tr class="warning">
                        <td style="width: 40%; vertical-align: middle;">
                            <strong>Account No. : </strong><span style="color:green; font-weight:bold;"><?=$accNo?></span>
                        </td>
                        <td style="width: 60%; vertical-align: middle;">
                            <strong>Period : </strong>
                            <span style="color:green;">
                                <?=date('d-m-Y',strtotime($initial_from_dt))?> to <?=date('d-m-Y',strtotime($initial_to_dt))?>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="panel-body" id="showledgerstmtdiv" style="padding: 0;">
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>
                        <tr class="info">
                            <th style="text-align: center; position: sticky; top: 0; background-color: #d9edf7; z-index: 5;">S/N</th>

                            <th style="text-align: center; position: sticky; top: 0; background-color: #d9edf7; z-index: 5;">Date</th>

                            <th style="text-align: center; position: sticky; top: 0; background-color: #d9edf7; z-index: 5;">Days Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (count($missing_dates) > 0) {
                            $sl = 0;
                            foreach ($missing_dates as $missing) {
                                $sl++;
                                $display_date = date('d-m-Y', strtotime($missing['date']));
                                $display_type = $missing['type'];
                                $row_style = '';
                                $row_class = '';
                                if ($display_type == 'Sunday') {
                                    $row_class = 'danger';
                                } else if ($display_type == 'Saturday') {
                                    $row_style = 'style="color:blue"';
                                }
                                ?>
                                <tr class="<?=$row_class?>">
                                    <td align="center"><?=$sl?></td>
                                    <td align="center"><?=$display_date?></td>
                                    <td align="center" <?=$row_style?>><?=$display_type?></td>
                                </tr>
                                <?php
                            }
                        } else { 
                            ?>
                            <tr>
                                <td colspan="3" align="center"><strong style="color:green;">All days accounted for in this period!</strong></td>
                            </tr>
                            <?php 
                        } ?> 
                    </tbody>
                </table>
            </div>
        </div>
        <?php
	}
?>