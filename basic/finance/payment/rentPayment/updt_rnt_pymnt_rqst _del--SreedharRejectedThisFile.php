<?php
include("../../../config.php");
setlocale(LC_MONETARY, 'en_IN');
include('rent_function.php');
?>
<?php if (isset($_POST['prqid'])) { ?>
    <legend>
        <h6><strong style="color: #2bc59b;">Rent Details</strong></h6>
    </legend>
    <div class="table-responsive">
        <table class="table table-bordered table-responsive">
            <thead class="bg-dark">
                <tr>
                    <th class="text-center">Sl. No.</th>
                    <th class="text-center"> Code</th>
                    <th class="text-center">EMI Code</th>
                    <th class="text-center">Payment Date</th>
                    <th class="text-center">Client</th>
                    <th class="text-center">Project</th>
                    <th class="text-center">Sub Project</th>
                    <th class="text-center">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $prqid = $_POST['prqid'];
                $tl_rte =  $_POST['tl_rt'];
                $qry = mysqli_query($con, "SELECT x.`rnt_pymnt_dt`,x.`client`,x.`rate`,x.rent_emi_code,x.`rnt_code`,x.`p_id`,x.`sp_id` FROM `fin_payment_request_rent_details` x WHERE x.`payreq_id`='$prqid' ");
                $i = 1;
                while ($fetch = mysqli_fetch_object($qry)) {
                    $rentpamt_dt = date(getdateformat($con), strtotime($fetch->rnt_pymnt_dt));
                    $companynm = getDtls($con, 'companynm', 'prj_creditor', 'id', $fetch->client);
                    $prjnm = getDtls($con, 'pname', 'prj_project', 'id', $fetch->p_id);
                    $subprjnm = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sp_id); ?>
                    <tr>
                        <td class="text-center"><?php echo $i; ?></td>
                        <td>
                            <input type="checkbox" class="form-check-input" id="rnt_chk_bx<?php echo $i; ?>" name="rnt_chk_bx[]" value="<?php echo $fetch->rate; ?>" checked>
                            <input type="hidden" class="form-control" id="rnt_code<?php echo $i; ?>" name="rnt_code[]" value="<?php echo $fetch->rnt_code; ?>">
                            <?php echo $fetch->rnt_code; ?>
                        </td>
                        <!-- Sreedhar start and End hear -->
                        <td class="text-center">
                            <input type="hidden" class="form-control rent_emi_code" name="rent_emi_code[]" id="rent_emi_code<?= $i; ?>" value="<?= $fetch->rent_emi_code; ?>">
                            <?= $fetch->rent_emi_code; ?>
                        </td>
                        <!-- Sreedhar start and End hear -->
                        <td>
                            <input type="hidden" readonly="" class="form-control" id="rnt_pymnt_dt<?php echo $i; ?>" name="rnt_pymnt_dt[]" value="<?php echo $rentpamt_dt; ?>">
                            <?php echo $rentpamt_dt; ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" readonly="" class="form-control" name="client[]" id="client<?php echo $i; ?>" value="<?php echo $fetch->client; ?>">
                            <?php echo $companynm; ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" readonly="" class="form-control" name="p_id[]" id="p_id<?php echo $i; ?>" value="<?php echo $fetch->p_id; ?>">
                            <?php echo $prjnm; ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" readonly="" class="form-control" name="sp_id[]" id="sp_id<?php echo $i; ?>" value="<?php echo $fetch->sp_id; ?>">
                            <?php echo $subprjnm; ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" readonly="" class="form-control rate" name="rate[]" id="rate<?php echo $i; ?>" value="<?php echo $fetch->rate; ?>">
                            <?php echo $fetch->rate; ?>
                        </td>
                    </tr>
                    <script>
                        $('#rnt_chk_bx<?php echo $i; ?>').change(function() {
                            var total = 0;
                            $(':checkbox:checked').each(function() {
                                total = total + +$(this).val();
                            });
                            $(".ttl_rate").val(total.toFixed(2));
                        });
                    </script>

                    <script>
                        $(document).ready(function() {
                            $('#rnt_chk_bx<?php echo $i; ?>').click(function() {
                                $('#rnt_code<?php echo $i; ?>,#rnt_pymnt_dt<?php echo $i; ?>,#client<?php echo $i; ?>,#p_id<?php echo $i; ?>,#sp_id<?php echo $i; ?>,#rate<?php echo $i; ?>').attr('disabled', !this.checked);

                            });
                        });
                    </script>

                <?php $i++;
                } ?>
                <tr>
                    <td colspan="6"></td>
                    <td><b>Total Amount :</b></td>
                    <td><input type="text" readonly="" class="ttl_rate" name="ttl_rate" id="ttl_rate" value="<?php echo number_format($tl_rte, 2, '.', ''); ?>" style="border:none;">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>


<?php } ?>

<?php
function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}
?>