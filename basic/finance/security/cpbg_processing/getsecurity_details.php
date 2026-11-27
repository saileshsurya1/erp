<?php
// this file also used to add value after security type changed 
require_once('../../../auth.php');
require_once('../../../config.php');

$secrytpe = $_GET['secrytpe'];

$id = $_GET['id'];
$sl_id=$_GET['id'];
$organisation = $_GET['organisation'];

if ($secrytpe == 'FD') {
    $tdatel = date('Y-m-d');
    $sqs = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `fdexpr_date` > NOW() AND `status`='1'  AND `orgnist`='$organisation' AND `remaingfd_amt` > 0 ORDER BY `id` DESC") or die(mysqli_error($con));
} else if ($secrytpe == 'BG') {
    $tdatel = date('Y-m-d');
    $sqs = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `bgexpr_dt` > NOW() AND `status`='1' AND `bg_used_status`='0' AND `bg_used_status`='0' AND `orgnstion`='$organisation' ORDER BY `id` DESC") or die(mysqli_error($con));
} else if ($secrytpe == 'DD') {
    $tdatel = date('Y-m-d');
    $sqs = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `ddexpr_date` > NOW() AND `status`='1' AND `orgns_dd`='$organisation' ORDER BY `id` DESC");
} else if ($secrytpe == 'EMD') {
    $tdatel = date('Y-m-d');
    $sqs = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE  `status`='1' AND `emd_used_status`='0' AND `emd_used_status`='0' AND `orgnstion`='$organisation' ORDER BY `id` DESC");
} else if ($secrytpe == 'CPBG') {
    $tdatel = date('Y-m-d');
    $sqs = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE  `status`='1' AND `cpbg_used_status`='0' AND `cpbg_used_status`='0' AND `orgnstion`='$organisation' ORDER BY `id` DESC");
} else if ($secrytpe == 'SPBG') {
    $tdatel = date('Y-m-d');
    $sqs = mysqli_query($con, "SELECT * FROM `fin_spbgdtls` WHERE  `status`='1' AND `spbg_used_status`='0' AND `orgnstion`='$organisation' ORDER BY `id` DESC");
}

?>
<div class="col-lg-12">
    <input type="hidden" name="seconderyid[]" id="seconderyid" value="">
    <div class="table-responsive">
        <?php if ($secrytpe == 'FD' ||  $secrytpe == 'DD') { ?>

            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                <tr>
                    <th width="11%">Doc No</th>
                    <th width="11%">Amount</th>
                    <th width="5%">Used Amount</th>
                    <th width="8%">Remaining Amt</th>
                    <th width="8%">Expiry Date</th>
                    <th width="8%">Bank Name</th>
                    <th width="8%">Bank Ifsc</th>
                    <th width="9%">Status</th>
                    <th width="8%">Attach</th>
                </tr>
                <tr id="loadalldeatils<?php echo $id; ?>">
                    <td>
                        <div class="loadsub1">
                            <select name="doc_no[]" id="doc_no" class="form-control" required onchange="docnochange(this.value,'<?php echo $secrytpe; ?>','<?php echo $id; ?>','<?php echo $organisation; ?>')">
                                <option value="">---Select---</option>
                                <?php while ($details = mysqli_fetch_array($sqs)) {
                                    if ($secrytpe == 'FD') {
                                        $id = $details['id'];
                                        $name = $details['fd_no'];
                                    } else if ($secrytpe == 'BG') {
                                        $id = $details['id'];
                                        $name = $details['bgdoc_no'];
                                    } else if ($secrytpe == 'DD') {
                                        $id = $details['id'];
                                        $name = $details['dd_no'];
                                    } else if ($secrytpe == 'EMD') {
                                        $id = $details['id'];
                                        $name = 'EMD' . $id;
                                    } else if ($secrytpe == 'CPBG') {
                                        $id = $details['id'];
                                        $name = 'CPBG' . $id;
                                    } else if ($secrytpe == 'SPBG') {
                                        $id = $details['id'];
                                        $name = 'SPBG' . $id;
                                    }
                                ?>
                                    <option value="<?php echo $id; ?>"><?php echo $name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" required placeholder="Amount">

                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="fdamt_usdg[]" id="amtfd_emd_bg" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" autocomplete="off" required onkeypress="return isNumber(event)">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="ramtfd_emd[]" id="ramtfd_emd" class="form-control" placeholder="Remaining Amount" autocomplete="off" readonly>
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" autocomplete="off" required>
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" autocomplete="off" required>
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" autocomplete="off" required>
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" autocomplete="off" required>
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" required>
                        </div>
                    </td>
                </tr>
            </table>
        <?php } elseif ($secrytpe == 'BG'  || $secrytpe == 'EMD' || $secrytpe == 'CPBG' || $secrytpe == 'SPBG') { ?>
            <div class="col-md-12 row" id="hdslct">
                <div class="form-group">
                    <label for="secrytpe" style="font-size: 10px; font-weight: 700;"><?php echo $secrytpe; ?> Type</label>
                    <select name="doc_no[]" id="doc_no" class="form-control" required onchange="docnochangefunc(this.value,'<?php echo $secrytpe; ?>','<?php echo $id; ?>','<?php echo $organisation; ?>')" style="width:40%">
                        <option value="">---Select---</option>
                        <?php while ($details = mysqli_fetch_array($sqs)) {
                            $id = $details['id'];
                            if ($secrytpe == 'FD') {
                                $name = $details['fd_no'];
                            } else if ($secrytpe == 'BG') {
                                $name = $details['bgdoc_no'];
                            } else if ($secrytpe == 'DD') {
                                $name = $details['dd_no'];
                            } else if ($secrytpe == 'EMD') {
                                $name = 'EMD' . $id;
                            } else if ($secrytpe == 'CPBG') {
                                $name = 'CPBG' . $id;
                            } else if ($secrytpe == 'SPBG') {
                                $name = 'SPBG' . $id;
                            }
                        ?>
                            <option value="<?php echo $id; ?>"><?php echo $name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div id="loadaptbl" class="loadaptbl<?php echo $sl_id;?>"></div>
        <?php } elseif ($secrytpe == 'TC') { ?>
            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                <tr>
                    <th width="11%">Doc No</th>
                    <th width="11%">Amount</th>
                    <th width="8%">Attach</th>
                </tr>
                <tr id="loadalldeatils<?php echo $id; ?>">
                    <td>
                        <div>
                            <input type="text" name="doc_no_add_tc[]" id="doc_no" class="form-control detailsamt" required placeholder="Document Numbert">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" required placeholder="Actual Amount" onkeypress="return isNumber(event)" autocomplete="off">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                        </div>
                    </td>
                </tr>
            </table>
        <?php } elseif ($secrytpe == 'TD') { ?>
            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                <tr>
                    <th width="11%">Doc No</th>
                    <th width="11%">Amount</th>
                    <th width="8%">Attach</th>
                </tr>
                <tr id="loadalldeatils<?php echo $id; ?>">
                    <td>
                        <div>
                            <input type="text" name="doc_no_add_td[]" id="doc_no" class="form-control detailsamt" required placeholder="Document Numbert">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" required placeholder="Actual Amount" onkeypress="return isNumber(event)" autocomplete="off">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                        </div>
                    </td>
                </tr>
            </table>
        <?php } elseif ($secrytpe == 'RTGS') { ?>
            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                <tr>
                    <th width="11%">Doc No</th>
                    <th width="11%">Amount</th>
                    <th width="8%">Attach</th>
                </tr>
                <tr id="loadalldeatils<?php echo $id; ?>">
                    <td>
                        <div>
                            <input type="text" name="doc_no_add_rtgs[]" id="doc_no" class="form-control detailsamt" required placeholder="Document Numbert">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" required placeholder="Actual Amount" onkeypress="return isNumber(event)" autocomplete="off">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                        </div>
                    </td>
                </tr>
            </table>
        <?php } elseif ($secrytpe == 'Others') { ?>
            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                <tr>
                    <th width="11%">Doc No</th>
                    <th width="11%">Amount</th>
                    <th width="8%">Attach</th>
                </tr>
                <tr id="loadalldeatils<?php echo $id; ?>">
                    <td>
                        <div>
                            <input type="text" name="doc_no_add_othrs[]" id="doc_no" class="form-control detailsamt" required placeholder="Document Numbert">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="fdamt_usdg[]" id="fdamt_usdg" class="form-control tolval" onkeyup="addUsda();" required placeholder="Actual Amount" onkeypress="return isNumber(event)" autocomplete="off">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                        </div>
                    </td>
                </tr>
            </table>
        <?php } ?>
    </div>
</div>