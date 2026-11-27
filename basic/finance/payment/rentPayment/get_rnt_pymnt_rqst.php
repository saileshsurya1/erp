<?php
include("../../../config.php");
setlocale(LC_MONETARY, 'en_IN');
include('rent_function.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

if (isset($_POST['org_id'])) {
    $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
    $yr_nm = mysqli_real_escape_string($con, $_POST['yr_nm']);
    $mnth_nm = mysqli_real_escape_string($con, $_POST['mnth_nm']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
    $EditId_payreqId = '';
    if (isset($_POST['EditId_payreqId'])) {
        $EditId_payreqId = mysqli_real_escape_string($con, $_POST['EditId_payreqId']);
    }

    // ✅ Added `x.id` to SELECT to avoid undefined variable
    $qry = mysqli_query($con, " SELECT x.id, x.pymnt_dt, x.owner_id, x.prj_id, x.sp_id, x.rent_code, x.rent_end_dt, y.day, y.month, y.year, y.emi_blnce AS rate, y.rent_emi_code FROM rent_entry_details x INNER JOIN rent_emi_details y ON x.rent_code = y.rent_code WHERE y.year = '$yr_nm' AND y.month = '$mnth_nm' AND y.rent_type = '$type' AND y.purpose = '$purpose' AND y.emi_Status IN ('0', '2') AND x.is_renew = '0' AND x.ent_status = '1' AND x.org_id = '$org_id' "); 
    //echo "SELECT x.id, x.pymnt_dt, x.owner_id, x.prj_id, x.sp_id, x.rent_code, x.rent_end_dt, y.day, y.month, y.year, y.emi_blnce AS rate, y.rent_emi_code FROM rent_entry_details x INNER JOIN rent_emi_details y ON x.rent_code = y.rent_code WHERE y.year = '$yr_nm' AND y.month = '$mnth_nm' AND y.rent_type = '$type' AND y.purpose = '$purpose' AND y.emi_Status IN ('0', '2') AND x.is_renew = '0' AND x.ent_status = '1' AND x.org_id = '$org_id'";
    ?>
    
    <legend>
        <h6><strong style="color: #2bc59b;">Rent Details1111</strong></h6>
    </legend>

    <div class="table-responsive">
        <table class="table table-bordered table-responsive">
            <thead class="bg-dark">
                <tr>
                    <th class="text-center">Sl. No.</th>
                    <th class="text-center"><input type="checkbox" class="form-check-input" id="choose_rnt_code"> Code</th>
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
                $i = 0;

                // Insert-mode data
                while ($fetch = mysqli_fetch_object($qry)) {
                    $i++;
                    $rate = number_format($fetch->rate, 2, '.', '');
                    $payment_date = "{$fetch->day}-{$fetch->month}-{$fetch->year}";
                    $companynm = getDtls($con, 'companynm', 'prj_creditor', 'id', $fetch->owner_id);
                    $prjnm = getDtls($con, 'pname', 'prj_project', 'id', $fetch->prj_id);
                    $subprjnm = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sp_id);

                    $diff = strtotime($fetch->rent_end_dt) - strtotime($fetch->pymnt_dt);
                    $dt_nw = ($diff < 30 * 86400) ? $fetch->pymnt_dt : date('Y-m-d', strtotime($fetch->pymnt_dt . ' +1 month')); ?>
                    <tr>
                        <td class="text-center">
                            <?= $i ?>
                            <input type="hidden" name="rent_tbl_id[]" id="rent_tbl_id<?= $i ?>" value="<?= $fetch->id ?>">
                            <input type="hidden" name="updt_dt[]" id="updt_dt<?= $i ?>" value="<?= $dt_nw ?>">
                        </td>
                        <td>
                            <input type="checkbox" class="form-check-input rnt_chk_bx" name="rnt_chk_bx[]" data-idx="<?= $i ?>" value="<?= $rate ?>">
                            <input type="hidden" name="rnt_code[]" id="rnt_code<?= $i ?>" value="<?= $fetch->rent_code ?>">
                            <?= $fetch->rent_code ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" name="rent_emi_code[]" id="rent_emi_code<?= $i ?>" value="<?= $fetch->rent_emi_code ?>">
                            <?= $fetch->rent_emi_code ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" name="rnt_pymnt_dt[]" id="rnt_pymnt_dt<?= $i ?>" value="<?= $payment_date ?>">
                            <?= $payment_date ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" name="client[]" id="client<?= $i ?>" value="<?= $fetch->owner_id ?>">
                            <?= $companynm ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" name="p_id[]" id="p_id<?= $i ?>" value="<?= $fetch->prj_id ?>">
                            <?= $prjnm ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" name="sp_id[]" id="sp_id<?= $i ?>" value="<?= $fetch->sp_id ?>">
                            <?= $subprjnm ?>
                        </td>
                        <td class="text-center">
                            <input type="hidden" name="rate[]" id="rate<?= $i ?>" value="<?= $rate ?>">
                            <?= $rate ?>
                        </td>
                    </tr>
                    <?php
                }

                // Edit-mode data
                if ($EditId_payreqId != '') {

                    $qry = mysqli_query($con, "SELECT x.* FROM fin_payment_request_rent_details x INNER JOIN fin_payment_request_rent y ON (y.id = x.last_rnt_req_id AND y.payreq_id = x.payreq_id) WHERE x.payreq_id = '$EditId_payreqId' AND y.org_id = '$org_id' AND y.year = '$yr_nm' AND y.month = '$mnth_nm' AND y.type = '$type' AND y.purpose = '$purpose'");
                    if ($qry && mysqli_num_rows($qry) > 0) {
                        while ($fetch = mysqli_fetch_object($qry)) {
                            $i++;
                            $payment_date = date('d-m-Y', strtotime($fetch->rnt_pymnt_dt));
                            $companynm = getDtls($con, 'companynm', 'prj_creditor', 'id', $fetch->client);
                            $prjnm = getDtls($con, 'pname', 'prj_project', 'id', $fetch->p_id);
                            $subprjnm = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->sp_id); ?>
                            <tr>
                                <td class="text-center">
                                    <?= $i ?>
                                    <input type="hidden" name="rent_tbl_id[]" id="rent_tbl_id<?= $i ?>" value="<?= $fetch->rent_tbl_id ?>">
                                    <input type="hidden" name="updt_dt[]" id="updt_dt<?= $i ?>" value="<?= $fetch->rnt_pymnt_dt ?>">
                                </td>
                                <td>
                                    <input type="checkbox" class="form-check-input rnt_chk_bx" name="rnt_chk_bx[]" data-idx="<?= $i ?>" value="<?= $fetch->rate ?>" checked>
                                    <input type="hidden" name="rnt_code[]" id="rnt_code<?= $i ?>" value="<?= $fetch->rnt_code ?>">
                                    <?= $fetch->rnt_code ?>
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="rent_emi_code[]" id="rent_emi_code<?= $i ?>" value="<?= $fetch->rent_emi_code ?>">
                                    <?= $fetch->rent_emi_code ?>
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="rnt_pymnt_dt[]" id="rnt_pymnt_dt<?= $i ?>" value="<?= $payment_date ?>">
                                    <?= $payment_date ?>
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="client[]" id="client<?= $i ?>" value="<?= $fetch->client ?>">
                                    <?= $companynm ?>
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="p_id[]" id="p_id<?= $i ?>" value="<?= $fetch->p_id ?>">
                                    <?= $prjnm ?>
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="sp_id[]" id="sp_id<?= $i ?>" value="<?= $fetch->sp_id ?>">
                                    <?= $subprjnm ?>
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="rate[]" id="rate<?= $i ?>" value="<?= $fetch->rate ?>">
                                    <?= $fetch->rate ?>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                }

                if ($i == 0) {
                    echo '<tr><td colspan="8" class="text-center text-danger">No EMI records found for the selected month.</td></tr>';
                }
                ?>
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="6"></td>
                    <td><b>Total Amount :</b></td>
                    <td><input type="text" readonly class="ttl_rate" name="ttl_rate" id="ttl_rate" style="border:none;"></td>
                </tr>
            </tfoot>
        </table>
    </div>

<?php } ?>