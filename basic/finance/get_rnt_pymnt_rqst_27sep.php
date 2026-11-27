<?php include("../config.php");setlocale(LC_MONETARY, 'en_IN'); ?>
<?php if(isset($_POST['org_id'])) {?>
<legend>
    <h6><strong style="color: #2bc59b;">Rent Details</strong></h6>
</legend>
<div class="table-responsive">
    <table class="table table-bordered table-responsive">
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th><input type="checkbox" class="form-check-input" id="choose_rnt_code" name="choose_rnt_code"> Code</th>
                <th>Payment Date</th>
                <th>Client</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>Amount</th>
            </tr>
        </thead>
        <script>
            $(document).ready(function() {
                $('#choose_rnt_code').click(function() {
                    $('.rnt_code,.rnt_pymnt_dt,.client,.p_id,.sp_id,.rate').attr('disabled', false);
                    var cal_sum = 0;
                    $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
                    if ($("#choose_rnt_code").is(":checked")) { 
                        $(".rate").each(function(){
                            cal_sum += +$(this).val();
                        });
                        $(".ttl_rate").val(cal_sum.toFixed(2));
                    }else{
                        $(".ttl_rate").val('');
                        //var cal_sum = 0;
                    } 
               });
            });
        </script>
        <tbody>
            <?php 
                $org_id = $_POST['org_id']; 
                $yr_nm = $_POST['yr_nm'];
                $mnth_nm = $_POST['mnth_nm'];
                $type = $_POST['type'];
                $purpose = $_POST['purpose'];
                /* old code commented 
                $qry_nw = mysqli_query($con,"SELECT x.* FROM `fin_payment_request_rent_details` x,`fin_payment_request_rent` y WHERE y.`payreq_id`= x.`payreq_id` AND y.`org_id` = '$org_id' AND y.`year`='$yr_nm' AND y.`month`='$mnth_nm' AND y.`type`='$type' AND y.`purpose`='$purpose' ");
                $qry_nw = mysqli_query($con,"SELECT y.* FROM `rent_entry_details` y WHERE y.`org_id` = '$org_id' AND y.`requirement`='$type' AND y.`purpose`='$purpose' AND y.`find_in_set('$mnth_nm-$yr_nm',emi_details)`");
                if(mysqli_num_rows($qry_nw) > 0){
                    while($mtrl=mysqli_fetch_object($qry_nw)){ 
                        $rnt[] = $mtrl->rnt_code;
                }
                $rntval = ' ';
                foreach ($rnt as $key => $value) {
                  // code...
                    if($key+1 !=sizeof($rnt)){ $com=" ,";}else{$com=" ";}
                    $rntval.="'".$value."'".$com ;
                }$qry = mysqli_query($con,"SELECT x.*,y.`rate`,z.`companynm`,a.`pname`,b.`spname` FROM `rent_entry_details` x,`rent_approval` y,`prj_creditor` z,`prj_project` a,`prj_subproject` b WHERE x.`req_no`=y.`req_no_rt` AND x.`owner_id`=z.`id` AND x.`currenr_rent_status`='1' AND x.`prj_id`=a.`id` AND x.`sp_id`= b.`id` AND x.`org_id`='$org_id' AND x.`requirement`='$type' AND x.`purpose`='$purpose' AND YEAR(x.`pymnt_dt`)='$yr_nm' AND MONTH(x.`pymnt_dt`)='$mnth_nm' AND x.`rent_code` NOT IN ($rntval)  ");*/ 
                $qry_nw = mysqli_query($con,"SELECT x.* FROM `fin_payment_request_rent_details` x,`fin_payment_request_rent` y WHERE y.`payreq_id`= x.`payreq_id` AND y.`org_id` = '$org_id' AND y.`year`='$yr_nm' AND y.`month`='$mnth_nm' AND y.`type`='$type' AND y.`purpose`='$purpose' ");
                if(mysqli_num_rows($qry_nw) == 0){
                        $qry = mysqli_query($con,"SELECT x.*,y.`rate`,z.`companynm`,a.`pname`,b.`spname` FROM `rent_entry_details` x,`rent_approval` y,`prj_creditor` z,`prj_project` a,`prj_subproject` b WHERE x.`req_no`=y.`req_no_rt` AND x.`owner_id`=z.`id` AND x.`currenr_rent_status`='1' AND x.`prj_id`=a.`id` AND x.`sp_id`= b.`id` AND x.`org_id`='$org_id' AND x.`requirement`='$type' AND x.`purpose`='$purpose' AND find_in_set('$mnth_nm-$yr_nm',emi_details) order by x.`rent_code` ASC");
                        $i =1;
                        while ($fetch=mysqli_fetch_object($qry)){
                            $paydate = $fetch->pymnt_dt;
                            $paydate = explode("-", $paydate);
                            $paymentdate = $paydate[2]."-".$mnth_nm."-".$yr_nm;
                        ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td> <input type="checkbox" class="form-check-input" id="rnt_chk_bx<?php echo $i; ?>" name="rnt_chk_bx[]" value="<?php echo $fetch->rate; ?>"> <input type="hidden" class="form-control rnt_code" id="rnt_code<?php echo $i; ?>" name="rnt_code[]" value="<?php echo $fetch->rent_code; ?>"  disabled><?php echo $fetch->rent_code; ?></td>
                        <td><input type="hidden" class="form-control rnt_pymnt_dt" id="rnt_pymnt_dt<?php echo $i; ?>" name="rnt_pymnt_dt[]" value="<?php echo $fetch->pymnt_dt; ?>"  disabled><?php echo $paymentdate; ?></td>
                        <td><input type="hidden" readonly="" class="form-control client" name="client[]" id="client<?php echo $i; ?>" value="<?php echo $fetch->companynm; ?>" disabled><?php echo $fetch->companynm; ?></td>
                        <td><input type="hidden" readonly="" class="form-control p_id" name="p_id[]" id="p_id<?php echo $i; ?>" value="<?php echo $fetch->prj_id; ?>" disabled><?php echo $fetch->pname; ?></td>
                        <td><input type="hidden" readonly="" class="form-control sp_id" name="sp_id[]" id="sp_id<?php echo $i; ?>" value="<?php echo $fetch->sp_id; ?>" disabled><?php echo $fetch->spname; ?></td>
                        <td><input type="hidden" readonly="" class="form-control rate" name="rate[]" id="rate<?php echo $i; ?>" value="<?php echo $fetch->rate; ?>" disabled><?php echo money_format('%!i', $fetch->rate);?></td>
                    </tr>
                    <script>
                        $('#rnt_chk_bx<?php echo $i; ?>').change(function() {
                            $("#choose_rnt_code"). removeAttr('checked');
                            var total = 0;
                            $(':checkbox:checked').each(function() {
                              total = total +  +$(this).val();
                            });
                            $(".ttl_rate").val(total.toFixed(2));
                        });     
                    </script>  
                    <script>
                        $(document).ready(function(){
                          $('#rnt_chk_bx<?php echo $i; ?>').click(function() {
                            $('#rnt_code<?php echo $i; ?>,#rnt_pymnt_dt<?php echo $i; ?>,#client<?php echo $i; ?>,#p_id<?php echo $i; ?>,#sp_id<?php echo $i; ?>,#rate<?php echo $i; ?>').attr('disabled', !this.checked);
                          });
                        });
                    </script>
                        <?php $i++; } 
                } else {
                $items = array();
                while($row = mysqli_fetch_array($qry_nw)){
                    $items[] = $row['rnt_code'];
                }
                $rentcode = "'" .implode("', '",$items). "'";
                /*old code $qry = mysqli_query($con,"SELECT x.*,y.`rate`,z.`companynm`,a.`pname`,b.`spname` FROM `rent_entry_details` x,`rent_approval` y,`prj_creditor` z,`prj_project` a,`prj_subproject` b WHERE x.`req_no`=y.`req_no_rt` AND x.`owner_id`=z.`id` AND x.`currenr_rent_status`='1' AND x.`prj_id`=a.`id` AND x.`sp_id`= b.`id` AND x.`org_id`='$org_id' AND x.`requirement`='$type' AND x.`purpose`='$purpose' AND YEAR(x.`pymnt_dt`)='$yr_nm' AND MONTH(x.`pymnt_dt`)='$mnth_nm' ");*/
                $qry = mysqli_query($con,"SELECT x.*,y.`rate`,z.`companynm`,a.`pname`,b.`spname` FROM `rent_entry_details` x,`rent_approval` y,`prj_creditor` z,`prj_project` a,`prj_subproject` b WHERE x.`req_no`=y.`req_no_rt` AND x.`owner_id`=z.`id` AND x.`currenr_rent_status`='1' AND x.`prj_id`=a.`id` AND x.`sp_id`= b.`id` AND x.`org_id`='$org_id' AND x.`requirement`='$type' AND x.`purpose`='$purpose' AND find_in_set('$mnth_nm-$yr_nm',emi_details) AND x.`rent_code` NOT IN ($rentcode) order by x.`rent_code` ASC");
                $i =1;
                while ($fetch=mysqli_fetch_object($qry)){?>
            <tr>
                <td>
                    <?php echo $i; ?> 
                    <?php 
                        $pay_dt = $fetch->pymnt_dt;
                        $end_dt = $fetch->rent_end_dt;
                        $date1_ts = strtotime($pay_dt);
                        $date2_ts = strtotime($end_dt);
                        $diff = $date2_ts - $date1_ts;
                        $final_op = round($diff / 86400); 
                        if ($final_op < 30) {
                           $dt_nw = $pay_dt;
                        }else {
                            $dt_nw = date('Y-m-d', strtotime($pay_dt. ' + 1 month'));
                        }
                    ?>
                    <input type="hidden" readonly="" class="form-control " name="rent_tbl_id" id="rent_tbl_id" value="<?php echo $fetch->id; ?>" >
                    <input type="hidden" readonly="" class="form-control " name="updt_dt" id="updt_dt" value="<?php echo $dt_nw; ?>" >   
                </td>
                <td> <input type="checkbox" class="form-check-input" id="rnt_chk_bx<?php echo $i; ?>" name="rnt_chk_bx[]" value="<?php echo $fetch->rate; ?>"> <input type="hidden" class="form-control rnt_code" id="rnt_code<?php echo $i; ?>" name="rnt_code[]" value="<?php echo $fetch->rent_code; ?>"  disabled><?php echo $fetch->rent_code; ?></td>
                <td><input type="hidden" class="form-control rnt_pymnt_dt" id="rnt_pymnt_dt<?php echo $i; ?>" name="rnt_pymnt_dt[]" value="<?php echo $fetch->pymnt_dt; ?>"  disabled><?php echo $fetch->pymnt_dt; ?></td>
                <td><input type="hidden" readonly="" class="form-control client" name="client[]" id="client<?php echo $i; ?>" value="<?php echo $fetch->companynm; ?>" disabled><?php echo $fetch->companynm; ?></td>
                <td><input type="hidden" readonly="" class="form-control p_id" name="p_id[]" id="p_id<?php echo $i; ?>" value="<?php echo $fetch->prj_id; ?>" disabled><?php echo $fetch->pname; ?></td>
                <td><input type="hidden" readonly="" class="form-control sp_id" name="sp_id[]" id="sp_id<?php echo $i; ?>" value="<?php echo $fetch->sp_id; ?>" disabled><?php echo $fetch->spname; ?></td>
                <td><input type="hidden" readonly="" class="form-control rate" name="rate[]" id="rate<?php echo $i; ?>" value="<?php echo $fetch->rate; ?>" disabled><?php echo money_format('%!i', $fetch->rate);?></td>
            </tr>
            <script>
                $('#rnt_chk_bx<?php echo $i; ?>').change(function() {
                  $("#choose_rnt_code"). removeAttr('checked');
                    var total = 0;
                    $(':checkbox:checked').each(function() {
                      total = total +  +$(this).val();
                    });
                $(".ttl_rate").val(total.toFixed(2));
                });
            </script>  
            <script>
                $(document).ready(function(){
                  $('#rnt_chk_bx<?php echo $i; ?>').click(function() {
                    $('#rnt_code<?php echo $i; ?>,#rnt_pymnt_dt<?php echo $i; ?>,#client<?php echo $i; ?>,#p_id<?php echo $i; ?>,#sp_id<?php echo $i; ?>,#rate<?php echo $i; ?>').attr('disabled', !this.checked);
                  });
                });
            </script>
            <?php $i++; } 
                }
            ?>
            <tr>
                <td colspan="5"></td>
                </td>
                <td ><b>Total Amount :</b></td>
                <td><input type="text" readonly="" class="ttl_rate" name="ttl_rate" id="ttl_rate" value="" style="border:none;"></td>
            </tr>
        </tbody>
    </table>
</div>
<?php } ?>