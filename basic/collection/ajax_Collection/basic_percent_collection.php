<?php include("../../config.php"); ?>

<!--Fetch Content into MODAL in Listing Section for inputter employee view -->


<?php
if (isset($_POST['parameter']) && ($_POST['parameter'] == 'basic_percent_modal') && !isset($_POST['pi_type'])) {

$view_id=$_POST['rowid'];
$WS_amt_details = mysqli_query($con,"SELECT x.unique_id,x.project_id,x.sp_id,y.* FROM prj_billprint x,prj_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'");

    if(mysqli_num_rows($WS_amt_details)>0){
        $i = 0;
        while ($fetch_WS_amt=mysqli_fetch_object($WS_amt_details)) {
            $basic_raise_id = $fetch_WS_amt->basic_raise_id;

            $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' AND type='".$fetch_WS_amt->bill_against."' ");
            $res_bms_billing = mysqli_fetch_object($prj_bms_billing);

            $basic_per = $res_bms_billing->billing_per;

            $for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$fetch_WS_amt->project_id."' AND sproject_id='".$fetch_WS_amt->sp_id."' ");

            $res_mng_tow = mysqli_fetch_object($for_mng_tow);



            if ( $fetch_WS_amt->bill_against == '1' ) 

            {
                echo "SELECT bms_work, bms_work_ssc, bms_work_uom FROM  prj_bms_work_mstr WHERE id='".$fetch_WS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ";
                $bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc, bms_work_uom FROM  prj_bms_work_mstr WHERE id='".$fetch_WS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");

                $res_bm_work = mysqli_fetch_object($bm_work);



                $bm_name = $res_bm_work->bms_work;

                $hsn = $res_bm_work->bms_work_ssc;

                $uom = $res_bm_work->bms_work_uom;

            }



            if ( $fetch_WS_amt->bill_against == '2' ) 

            {

                $bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc, bms_supply_uom FROM  prj_bms_supply_mstr WHERE id='".$fetch_WS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");

                $res_bm_supply = mysqli_fetch_object($bm_supply);



                $bm_name = $res_bm_supply->bms_supply;

                $hsn = $res_bm_supply->bms_supply_ssc;

                $uom = $res_bm_supply->bms_supply_uom;

            }

            

            $rate = $fetch_WS_amt->rate;

            $total_unit = $fetch_WS_amt->total_unit;

?>
    <tr>
        <td><?php echo ++$i; ?></td>
        <td><?php echo $bm_name; ?></td>
        <td><?php echo $basic_per; ?></td>
        <td><?php echo $total_unit; ?></td>
        <td><?php echo $rate; ?></td>
    </tr>

<?php 
        }
    }
}
if (isset($_POST['parameter']) && ($_POST['parameter'] == 'basic_percent_modal') && isset($_POST['pi_type']) && $_POST['pi_type']==1) {

    $view_id=$_POST['rowid'];
    $WS_amt_details = mysqli_query($con,"SELECT x.unique_id,x.project_id,x.sp_id,y.* FROM prj_billprint x,prj_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'");

    $WS_trial_details = mysqli_query($con,"SELECT x.unique_id,x.project_id,x.sp_id,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'");
    
        if(mysqli_num_rows($WS_amt_details)>0){
            $i = 0;
            while ($fetch_WS_amt=mysqli_fetch_object($WS_amt_details)) {
                $basic_raise_id = $fetch_WS_amt->basic_raise_id;
                if($basic_raise_id!="" && $basic_raise_id!=0){
                $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' AND type='".$fetch_WS_amt->bill_against."' ");
                $res_bms_billing = mysqli_fetch_object($prj_bms_billing);
    
                $basic_per = $res_bms_billing->billing_per;
                }else{
                $basic_per = $fetch_WS_amt->basic_percent;
                }
    
                $for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$fetch_WS_amt->project_id."' AND sproject_id='".$fetch_WS_amt->sp_id."' ");
    
                $res_mng_tow = mysqli_fetch_object($for_mng_tow);
    
                
    
                $rate = $fetch_WS_amt->rate;
    
                $total_unit = $fetch_WS_amt->total_unit;
    
    ?>
        <tr>
            <td><?php echo ++$i; ?></td>
            <td><?php echo $basic_per; ?></td>
            <td><?php echo $total_unit; ?></td>
            <td><?php echo $rate; ?></td>
        </tr>
    
    <?php 
            }
        }else if(mysqli_num_rows($WS_trial_details)>0){
                $i = 0;
                while ($fetch_WS_trial=mysqli_fetch_object($WS_trial_details)) {
                    
                    $basic_per = $fetch_WS_trial->basic_req_prcnt;
        
                    $rate = $fetch_WS_trial->rate;
        
                    $total_unit = $fetch_WS_trial->total_unit;
        
        ?>
            <tr>
                <td><?php echo ++$i; ?></td>
                <td><?php echo $basic_per; ?></td>
                <td><?php echo $total_unit; ?></td>
                <td><?php echo $rate; ?></td>
            </tr>
        
        <?php 
            }
        }
    }
?>