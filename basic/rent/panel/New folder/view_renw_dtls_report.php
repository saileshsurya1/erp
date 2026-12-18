<?php
// require_once('../auth.php');
require_once('../../config.php');
require_once('../../new_header.php'); ?>

<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];

    $up_ftch = mysqli_query($con, "SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`id`='$id'");

    $fetch = mysqli_fetch_object($up_ftch);
}
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
                <h4 class="">View Page</h4>
            </div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                <div class="list_icon text-right mt-1">
                    <a href="new_index.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="cmpny_nme">Organisation : </label>
                            Surya International Enterprise Private Limited
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                        <div class="form-group">
                            <label for="Product">Created By: </label>
                            <?php echo $fetch->fullname; ?>
                        </div>

                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">Rent Code: </label>
                            <?php echo $fetch->rent_code; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Req No.: </label>
                            <?php echo $fetch->req_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">Organisation: </label>
                            <?php echo $fetch->organisation; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Project Name: </label>
                            <?php echo $fetch->pname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Sub Project: </label>
                            <?php echo $fetch->spname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Requirement: </label>
                            <?php echo $fetch->requirement; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Purpose: </label>
                            <?php echo $fetch->purpose; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Machine Type: </label>
                            <?php echo $fetch->machine_type; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">House Type: </label>
                            <?php echo $fetch->house_type; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">House Position: </label>
                            <?php echo $fetch->house_position; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Locality: </label>
                            <?php echo $fetch->locality; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Owner: </label>
                            <?php echo $fetch->companynm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Contact No.: </label>
                            <?php echo $fetch->owner_cntct_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Alt. Contact No.: </label>
                            <?php echo $fetch->owner_alt_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Email: </label>
                            <?php echo $fetch->owner_email; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Address: </label>
                            <?php echo $fetch->owner_addrs; ?>
                        </div>
                    </div>
                    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label for="Product">Images: </label><br>
                        <div class="form-group mb-0" id="imgDiv">
                            <img src="images/15724180671458.jpg" width="150" class="thumbnail" height="100">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="date">Email: </label>
                            surya.group024@gmail.com
                        </div>
                    </div> -->
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Rent Details:</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Rent Start Date: </label>
                            <?php echo $fetch->rent_start_dt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Rent End Date: </label>
                            <?php echo $fetch->rent_end_dt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">SD Amount: </label>
                            <?php echo $fetch->sd_amount; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Shape: </label>
                            <?php echo $fetch->shape; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Payment Start From Date: </label>
                            <?php echo $fetch->pymnt_dt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Due Date: </label>
                            <?php echo $fetch->due_dt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Place: </label>
                            <?php echo $fetch->rent_place; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Increment: </label>
                            <?php echo $fetch->increment; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Rent Agreement No.: </label>
                            <?php echo $fetch->agrmnt_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Agreement Date: </label>
                            <?php echo $fetch->agrmnt_dt; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Agreement Attach: </label>
                            <a href="rent_attachment/<?php echo $fetch->agrmnt_attach;  ?>" target="_blank"><?php echo $fetch->agrmnt_attach; ?></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Pan No.: </label>
                            <?php echo $fetch->pan_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Pan Attach: </label>
                            <a href="rent_attachment/<?php echo $fetch->pan_attach;  ?>" target="_blank"><?php echo $fetch->pan_attach; ?></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <legend>
                    <h5><b>Terms & Conditions:-</b></h5>
                </legend>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr id="disp">
                            <th>Sl. No</th>
                            <th>Terms & Conditions</th>
                        </tr>
                    </thead>
                    <?php
                    $sql_fetchs = mysqli_query($con, "SELECT * FROM `rent_entry_terms_cndtn` WHERE `unique_id`=" . $fetch->unique_id);

                    $i = 1;
                    while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                        <tbody>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->terms_condtn; ?></td>
                            </tr>
                        </tbody>
                    <?php $i++;
                    } ?>
                </table>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <legend>
                    <h5><strong>EMI Payment Schedule</strong></h5>
                </legend>
                <span><strong>Rent Start Date :</strong><?php echo date("d-m-Y", strtotime($fetch->rent_start_dt)); ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span><strong>Rent End Date :</strong><?php echo date("d-m-Y", strtotime($fetch->rent_end_dt)); ?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span><strong>Payment Start From :</strong><?php echo date("d-m-Y", strtotime($fetch->pymnt_dt)); ?></span>
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Sl No.</th>
                            <th>Due Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $emidetails = mysqli_query($con, "SELECT * FROM `rent_emi_details` WHERE `rent_code`='" . $fetch->rent_code . "' ORDER by id ASC");
                        $i = 1;
                        while ($fetchemi = mysqli_fetch_object($emidetails)) {
                            $day = $fetchemi->day;
                            $month = $fetchemi->month;
                            $year = $fetchemi->year;
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td>
                                    <?php echo $day . "-" . $month . "-" . $year; ?>
                                </td>
                                <td>
                                    <?php echo $fetch->rent_rate; ?>
                                </td>
                                <td>
                                    <?php
                                    /* $time=strtotime($newDate);
                                    $month=date("m",$time);
                                    $year=date("Y",$time);*/
                                    $payrequestdetails = mysqli_query($con, "SELECT paid_status FROM `rent_emi_details` WHERE rent_code = '$fetch->rent_code' AND year ='" . $year . "' AND month ='" . $month . "' AND rent_type ='" . $fetch->requirement . "' AND purpose ='" . $fetch->purpose . "'");
                                    $getrent = mysqli_fetch_object($payrequestdetails);
                                    $rnt_code = $getrent->paid_status;
                                    if ($rnt_code == 2) {
                                        echo "Paid";
                                    } else {
                                        echo "Not Paid";
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php $i++;
                        } ?>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr class="bg-success">
                                <th style="width: 73px;">Sl.NO</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Message</th>
                                <th>Closing Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $renthistry = mysqli_query($con, "SELECT * FROM `rent_details_approval_history`  WHERE `rent_details_id` = $id GROUP BY `id` ");
                            $i = 1;

                            while ($row = mysqli_fetch_object($renthistry)) {
                            ?>
                                <tr>
                                    <td><?php echo $i ?></td>
                                    <td><?php echo $row->status; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><?php echo $row->message; ?></td>
                                    <td><?php echo $row->closed_date; ?></td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>


            </div>
            <!-----------------Collapsible Panel: ------------->
        </div>
    </section>
</div>
<!-- /#page-wrapper -->

<?php
require_once('../../new_footer.php'); 
?>

<!-- <div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <img src="" class="imagepreview" style="width: 100%;">
            </div>
        </div>
    </div>
</div> -->

<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    // modalimages js
    // $(function() {
    //       $('.pop').on('click', function() {
    //          $('.imagepreview').attr('src', $(this).find('img').attr('src'));
    //          $('#imagemodal').modal('show');   
    //       });      
    // });
</script>