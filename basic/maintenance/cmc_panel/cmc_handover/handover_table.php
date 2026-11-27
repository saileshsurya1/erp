<?php
require_once('../../../config.php');
if (isset($_POST['s_d']) && isset($_POST['p_id'])) {
    $p_id     = $_POST['s_d'];   // project id
    $sub_prid = $_POST['p_id']; // subproject id

    $test = "SELECT x.*, x.id as xid, y.*, z.*, z.id as zid,z.sid as state_id
                    FROM prj_order x, prj_order_details y, prj_order_add z
                    WHERE x.unique_id = y.unique_id
                      AND x.unique_id = z.unique_id
                      AND x.project_name = '$p_id'
                      AND y.sp_name = '$sub_prid'
                    ORDER BY z.id";

    $result = mysqli_query($con, $test);
?>
        <div class="tab-content">
            <div class="tab-pane fade active in" id="tab-info-1">
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="listing_tableID">
                        <thead class="bg-dark">
                            <tr>
                                <th><input type="checkbox" name="chkbox_all" id="chkbox_all" class="form-check-input check"></th>
                                <th class="text-center ">SlNO</th>
                                <th class="text-center ">State</th>
                                <th class="text-center ">Dist</th>
                                <th class="text-center ">Block</th>
                                <th class="text-center ">GP</th>
                                <th class="text-center ">Village</th>
                                <th class="text-center ">Habitat</th>
                                <th class="text-center ">Unit</th>
                                <th class="text-center ">WC</th>
                                <th class="text-center ">Raised</th>
                                <th class="text-center ">Handovered</th>
                                <th class="text-center ">Review</th>
                                <th class="text-center ">Acpt Pending</th>
                                <th class="text-center ">Pending Raise</th>
                                <th class="text-center ">Raise Unit</th>
                                <th class="text-center ">Tr St</th>
                                <th class="text-center ">Tr Comp</th>
                                <th class="text-center ">Comp Cert</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php
                            $i = 1;
                            if (mysqli_num_rows($result) > 0) {
                                while ($fetch_id = mysqli_fetch_object($result)) {
                            ?>
                                    <tr class="paginate-row" data-row="<?php echo $i; ?>">
                                        <td><input type="checkbox" name="chkbox_ind[]" id="chkbox_ind[]" class="form-check-input check" value="<?php echo $i; ?>"></td>
                                        <td><?php echo $i; ?></td>

                                        <?php
                                        $state_res  = mysqli_query($con, "SELECT id,sname FROM `prj_state` WHERE id = '{$fetch_id->state_id}' AND status='1'");
                                        $state_name = mysqli_fetch_object($state_res);
                                        ?>
                                        <td>
                                            <?php echo $state_name->sname; ?>
                                            <input type="hidden" name="state<?php echo $i; ?>" id="state<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->state_id; ?>">
                                        </td>

                                        <?php
                                        $dist_res  = mysqli_query($con, "SELECT id,distname FROM `prj_district` WHERE id = '{$fetch_id->did}' AND status='1'");
                                        $dist_name = mysqli_fetch_object($dist_res);
                                        ?>
                                        <td>
                                            <?php echo $dist_name->distname; ?>
                                            <input type="hidden" name="dist<?php echo $i; ?>" id="dist<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->did; ?>">
                                        </td>

                                        <?php
                                        $block_res  = mysqli_query($con, "SELECT id,blockname FROM `prj_block` WHERE id = '{$fetch_id->bid}' AND status='1'");
                                        $block_name = mysqli_fetch_object($block_res);
                                        ?>
                                        <td>
                                            <?php echo $block_name->blockname; ?>
                                            <input type="hidden" name="block<?php echo $i; ?>" id="block<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->bid; ?>">
                                        </td>

                                        <?php
                                        $gp_res  = mysqli_query($con, "SELECT id,gpname FROM `prj_gpanchayat` WHERE id = '{$fetch_id->gid}' AND status='1'");
                                        $gp_name = mysqli_fetch_object($gp_res);
                                        ?>
                                        <td>
                                            <?php echo $gp_name->gpname; ?>
                                            <input type="hidden" name="gp<?php echo $i; ?>" id="gp<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->gid; ?>">
                                        </td>

                                        <?php
                                        $vill_res  = mysqli_query($con, "SELECT id,villagename FROM `prj_village` WHERE id = '{$fetch_id->vid}' AND status='1'");
                                        $vill_name = mysqli_fetch_object($vill_res);
                                        ?>
                                        <td>
                                            <?php echo $vill_name->villagename; ?>
                                            <input type="hidden" name="vill<?php echo $i; ?>" id="vill<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->vid; ?>">
                                        </td>

                                        <td>
                                            <?php echo $fetch_id->habitatname; ?>
                                            <input type="hidden" name="habitat<?php echo $i; ?>" id="habitat<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->habitatname; ?>">
                                        </td>

                                        <td>
                                            <?php $total_unit = $fetch_id->qty;
                                            echo $total_unit; ?>
                                            <input type="hidden" name="qty<?php echo $i; ?>" id="qty<?php echo $i; ?>" class="form-control" value="<?php echo $fetch_id->qty; ?>">
                                        </td>

                                        <td>
                                            <?php
                                            $comp_res      = mysqli_query($con, "SELECT SUM(`cmplt_unit`) AS complete_unit FROM prj_dpr_subwork WHERE `project_name` = '$p_id' AND `sub_prj_id` = '$sub_prid' AND `habitat` = '{$fetch_id->habitatname}' AND status='1'");
                                            $comp_fetch    = mysqli_fetch_object($comp_res);
                                            $complete_unit = ($comp_fetch->complete_unit != '') ? $comp_fetch->complete_unit : 0;
                                            echo $complete_unit;
                                            ?>
                                            <input type="hidden" name="comp_unit<?php echo $i; ?>" id="comp_unit<?php echo $i; ?>" class="form-control" value="<?php echo $complete_unit; ?>">
                                        </td>

                                        <td>
                                            <?php
                                            $raise_unit = 0;
                                            $raise_res = mysqli_query($con, "SELECT x.*, x.id as xid, sum(raise_unit) as sum_raise_unit, y.*
                                                        FROM `main_prj_details` x, `main_prj` y
                                                        WHERE x.p_id = y.id
                                                        AND y.project = '$p_id'
                                                        AND y.sub_project = '$sub_prid'
                                                        AND x.dist = '{$fetch_id->did}'
                                                        AND x.block = '{$fetch_id->bid}'
                                                        AND x.gp = '{$fetch_id->gid}'
                                                        AND x.habitat = '{$fetch_id->habitatname}'
                                                        GROUP BY x.habitat");
                                            if (mysqli_num_rows($raise_res) > 0) {
                                                $fetch_raise = mysqli_fetch_object($raise_res);
                                                $raise_unit  = $fetch_raise->sum_raise_unit;
                                            }
                                            // echo $raise_unit;
                                            $review = mysqli_query($con, "SELECT sum(review) as review_sum FROM main_accept WHERE  p_id = '$p_id' AND`s_id` = '$sub_prid' AND habitat = '$fetch_id->habitatname' AND status='1' ");
                                            if (mysqli_num_rows($review) > 0) {
                                                $fetch_review = mysqli_fetch_object($review);
                                                $review = $fetch_review->review_sum;
                                            } else {
                                                echo "0";
                                            }
                                            echo $raise_unit - $review;
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            
                                            $hand_over_res  = mysqli_query($con, "SELECT sum(accept) as sum_accept FROM `main_accept` WHERE `p_id` = '$p_id' AND `s_id` = '$sub_prid' AND `habitat` = '{$fetch_id->habitatname}' AND status='1'");
                                            if (mysqli_num_rows($hand_over_res) > 0) {
                                                $fetch_handover = mysqli_fetch_object($hand_over_res);
                                                $handovered     = $fetch_handover->sum_accept;
                                            }
                                            echo $handovered;
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            
                                            $review_res = mysqli_query($con, "SELECT sum(review) as review_sum FROM `main_accept` WHERE `p_id` = '$p_id' AND `s_id` = '$sub_prid' AND `habitat` = '{$fetch_id->habitatname}' AND status='1'");
                                            if (mysqli_num_rows($review_res) > 0) {
                                                $fetch_review = mysqli_fetch_object($review_res);
                                                $review       = $fetch_review->review_sum;
                                            }
                                            echo $review;
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            $acpt_pending = $raise_unit - ($handovered + $review);
                                            echo $acpt_pending;
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            $pending_raise = $total_unit - $handovered - $acpt_pending;
                                            echo $pending_raise;
                                            ?>
                                            <input type="hidden" name="pndng" id="pndng<?php echo $i; ?>" value="<?php echo $pending_raise; ?>">
                                        </td>

                                        <td>
                                            <input type="text" name="raise_unit<?php echo $i; ?>" id="raise_unit<?php echo $i; ?>" class="form-control raise" value="" autocomplete="off" onkeypress="return validateNumber(event);" style="width: 60px;">
                                        </td>

                                        <td></td>
                                        <td></td>

                                        <td>
                                            <input type="file" name="file_att<?php echo $i; ?>[]" id="file_att<?php echo $i; ?>" class="form-control attach" value="" style="width:160px;" autocomplete="off" multiple>
                                        </td>
                                    </tr>
                            <?php
                                    $i++;
                                }
                            } else {
                                echo "<tr><td colspan='18' style='color:red;'><center>No data available in table</center></td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <div id="cmc_table">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div id="entries_info"></div>
                        </div>
                        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                        <div class="pagination justify-content-center mb-0" id="pagination_ul"></div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

   
    <div class="row">
        <div class="col-lg-12 mt-2">
            <input type="submit" name="itemsbmt" id="itemsbmt"
                value="SUBMIT" class="btn btn-success mr-2" style="float: right;">
        </div>
    <?php
}
    ?>
    <script type="text/javascript">
        $('#chkbox_all').click(function() {
            if ($(this).is(':checked')) {
                $('.check').prop('checked', true);
            } else {
                $('.check').prop('checked', false);
            }
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.raise').hide();
            $('.attach').hide();
            $(".check").click(function() {
                var sList = "";
                $('.check').each(function() {
                    var chk = $(this).val();

                    if ($(this).is(':checked')) {
                        console.log(chk);
                        $('#raise_unit' + chk).show();
                        $('#file_att' + chk).show();
                    } else {
                        $('#raise_unit' + chk).hide();
                        $('#file_att' + chk).hide();
                    }
                });
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $(".check").click(function() {
                var sList = "";
                $('.check').each(function() {
                    var chk = $(this).val();

                    if ($(this).is(':checked')) {
                        var pending = $('#pndng' + chk).val();
                        if (pending == '0') {
                            $('#raise_unit' + chk).prop('disabled', true);
                            $('#file_att' + chk).prop('disabled', true);
                        } else {
                            $('#raise_unit' + chk).prop('disabled', false);
                            $('#file_att' + chk).prop('disabled', false);
                            $('#raise_unit' + chk).blur(function() {
                                var raise = $('#raise_unit' + chk).val();
                                raise = parseFloat(raise);
                                pending = parseFloat(pending);

                                if (raise > pending) {
                                    alert("You cannot raise more than " + pending);
                                    $('#raise_unit' + chk).val(pending);
                                }
                            });
                        }
                    }
                });
            });
        });
    </script>

    <script type="text/javascript">
        $("#itemsbmt").click(function() {
            var checked = $(".check:checked").length > 0;
            if (!checked) {
                alert("Please check at least one checkbox");
                return false;
            }
        });
    </script>

    <script type="text/javascript">
        $("#itemsbmt").click(function() {
            var sList = "";
            $('.check').each(function() {
                var chk = $(this).val();
                if ($(this).is(':checked')) {
                    $('#raise_unit' + chk).prop('required', true);
                    // $('#file_att'+chk).prop('required', true);//coment according to tester(manish)
                } else {
                    $('#raise_unit' + chk).prop('required', false);
                    //$('#file_att'+chk).prop('required', false);//coment according to tester(manish)
                }
            });
        });
    </script>

    <script type="text/javascript">
        function validateNumber(event) {
            var key = window.event ? event.keyCode : event.which;
            if (event.keyCode === 8 || event.keyCode === 46) {
                return true;
            } else if (key < 48 || key > 57) {
                return false;
            } else {
                return true;
            }
        };
    </script>

    <script>
        $(document).ready(function() {
            const rowsPerPage = 10; // change as needed
            const $rows = $('#tableBody .paginate-row');
            const totalRows = $rows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage);

            
            function showPage(page) {
                $rows.hide();
                const start = (page - 1) * rowsPerPage;
                const end = Math.min(start + rowsPerPage, totalRows);
                $rows.slice(start, end).show();

                currentPage = page;
                buildPagination(currentPage);

                if (totalRows === 0) {
                    $('#entries_info').text('Showing 0 to 0 of 0 entries');
                } else {
                    $('#entries_info').text('Showing ' + (start + 1) + ' to ' + end + ' of ' + totalRows + ' entries');
                }
            }

           
            function buildPagination(currentPage) {
                let html = '';

                // Previous button
                html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}" data-page="prev">
                            <a class="page-link" href="javascript:void(0);">Previous</a>
                        </li>`;

                // Page numbers with ellipsis
                for (let p = 1; p <= totalPages; p++) {
                    if (
                        p === 1 ||
                        p === totalPages ||
                        (p >= currentPage - 1 && p <= currentPage + 1)
                    ) {
                        html += `<li class="page-item ${p === currentPage ? 'active' : ''}" data-page="${p}">
                                    <a class="page-link" href="javascript:void(0);">${p}</a>
                                </li>`;
                    } else if (
                        (p === currentPage - 2 && p > 1) ||
                        (p === currentPage + 2 && p < totalPages)
                    ) {
                        html += `<li class="page-item disabled"><a class="page-link">...</a></li>`;
                    }
                }

                // Next button
                html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}" data-page="next">
                            <a class="page-link" href="javascript:void(0);">Next</a>
                        </li>`;

                $('#pagination_ul').html(html);
            }

           

            let currentPage = 1;

            if (totalRows > 0) {
                showPage(1);
            }

            $('#pagination_ul').on('click', 'li', function() {
                if ($(this).hasClass('disabled')) return;

                let page = $(this).data('page');
                if (page === 'prev') page = currentPage - 1;
                if (page === 'next') page = currentPage + 1;

                showPage(page);
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#itemsbmt').on('click', function() {
                let selectedData = [];

                // loop through ALL rows regardless of which page is showing
                $('#tableBody .paginate-row').each(function() {
                    const $row = $(this);
                    const $chk = $row.find('.check');

                    if ($chk.is(':checked')) {
                        const rowIndex = $row.data('row');

                        selectedData.push({
                            state: $('#state' + rowIndex).val(),
                            dist: $('#dist' + rowIndex).val(),
                            block: $('#block' + rowIndex).val(),
                            gp: $('#gp' + rowIndex).val(),
                            vill: $('#vill' + rowIndex).val(),
                            habitat: $('#habitat' + rowIndex).val(),
                            qty: $('#qty' + rowIndex).val(),
                            comp_unit: $('#comp_unit' + rowIndex).val(),
                            raise_unit: $('#raise_unit' + rowIndex).val()
                        });
                    }
                });

                console.log(selectedData); // send this via AJAX to PHP

            });
        });
    </script>