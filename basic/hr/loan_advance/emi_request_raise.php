<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once '../../new_header.php'; 
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Loan EMI Raise
                    <span class="float-right list_icon mt-1">
                        <a href="loanadv_emi_req.php">
                            <i class="fa-duotone fa-square-left fa-xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <form class="form-inline" Action="loanadv_emi_req_add.php" method="get">
                            <div class="form-group col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <select name="org_id" id="org_id" class="form-control select2" required>
                                    <option value="">--Select Organisation--</option>
                                    <?php $orgn = mysqli_query($con,"SELECT id,organisation FROM `prj_organisation` WHERE `status` = '1' ");
                                        while ($roworg = mysqli_fetch_object($orgn)) { 
                                            echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                                        } 
                                    ?>
                                </select>
                            </div>
                            <div class="form-group col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="input-group datetimepicker1" id="datetimepicker1">
                                    <input type="text" name="my_details" id="datetimepicker1" class="form-control datetimepicker1" value="" placeholder="Year-Month" autocomplete="off" required>
                                    <span class="input-group-addon">
                                        <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <input type="submit" name="getemi" value="RAISE" class="btn btn-success">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        $("#po_comp").change(function() {
            var sals = $(this).val();
            if (sals != "") {
                window.location.href = "new_addpo_order.php?po_comp=" + sals;
            }
        });
    });
</script>
<script>
    $(function() {
        $('.datetimepicker1').datetimepicker({
            format: 'YYYY-MM',
        });
    });
</script>
