<?php include("../../config.php"); ?>
<?php  error_reporting(0);?>
        
<!-- jQuery -->
<script src="../../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="../../js/bootstrap.min.js"></script>

    <?php
        if(isset($_POST['prid'])) {
            $pid = $_POST['prid'];
            $spide = $_POST['spr_id'];

    ?>

        <!-- <fieldset>
            <legend><h5><b>Material Details</b></h5></legend>
        </fieldset> -->
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <td colspan="10"></td>
                <td colspan="3"><center><b>AS PER BOM</b></center></td>
                <td colspan="3"><center><b>AS PER REGULAR RATE</b></center></td>
            </tr>
          <tr>
            <th>Sl. No</th>
            <th >
            <input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;width: 75;">&nbsp; BMS Name
            </th>
            <th>SUBBMS Name</th>

            <th style="width: 100px;">Work Desc</th>                            
            <th style="width:75px;">UOM</th>
            <th style="width:75px;">Quantity</th>
            <th style="width:75px;">Unit Rate</th>
            <th style="width: 100px;">GST(IN %)</th>
            <th style="width:75px;">GST Value</th>
            <th style="width:75px;">Total Value</th>
            <th style="width: 100px;">BOM RATE</th>
            <th style="width:75px;">BOM AMOUNT</th>
            <th style="width:75px;">Profit&Loss</th>
            <th style="width:75px;">REGULAR RATE</th>
            <th style="width:75px;">AMOUNT</th>
            <th style="width:75px;">Profit&Loss</th>
          </tr>
        </thead>

    <?php   
    // echo "SELECT x.* ,x.id as sbms_id,y.*  FROM `prj_sub_bms` x,`prj_bms_work_mstr` y WHERE x.`project_id` = '$pid' AND x.`sproject_id`= '$spide' AND x.`bms_type` = 'Work' AND y.`id`=x.`main_bms_id` ORDER BY x.`id`";exit;
      $sql_fetchs = mysqli_query($con,"SELECT x.* ,x.id as sbms_id,y.*  FROM `prj_sub_bms` x,`prj_bms_work_mstr` y WHERE x.`project_id` = '$pid' AND x.`sproject_id`= '$spide' AND x.`bms_type` = 'Work' AND y.`id`=x.`main_bms_id` ORDER BY x.`id` ");
       $i=1;
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
    ?>
    
    <tbody>

        <tr>
            <td><?php echo $i; ?></td>
             <td>
                <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $i; ?>">

                <input type="hidden" name="bms_id<?php echo $i; ?>" id="bms_id<?php echo $i; ?>" class="form-control" value="<?php echo $bms=$fetchs->main_bms_id; ?>" readonly required>
                <?php echo $fetchs->bms_work; ?>
            </td>
            <td>
                <!-- <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $i; ?>"> -->

                <input type="hidden" name="subbms_id<?php echo $i; ?>" id="subbms_id<?php echo $i; ?>" class="form-control" value="<?php echo $sbms=$fetchs->sbms_id; ?>" readonly required>
                <?php echo $fetchs->sub_bms; ?>
            </td>
            <td>
                <textarea name="wrk_desc<?php echo $i; ?>" id="wrk_desc<?php echo $i; ?>" class="form-control" readonly><?php echo $fetchs->bms_work_desc; ?></textarea>
            </td>                                  
            <td>
                <input type="text" name="uom<?php echo $i; ?>" id="uom<?php echo $i; ?>"  value="<?php echo $fetchs->uom; ?>" class="form-control " required readonly autocomplete='off'>
                
            </td>
             <td>
                <input type="text" name="qty<?php echo $i; ?>" id="qty<?php echo $i; ?>" class="form-control qtyadd" required onKeyPress="return validateNumber(event)" readonly autocomplete='off' >
            </td>
            <td>
            <input type="text" name="unit_rate<?php echo $i; ?>" id="unit_rate<?php echo $i; ?>" class="form-control unitadd" onkeypress="return validateNumber(event);" autocomplete="off" readonly>
            </td>
            <td>  
                <select name="cgst<?php echo $i; ?>" id="cgst<?php echo $i; ?>" class="form-control cgst" readonly>
                  <?php if(isset($_GET['id'])){ echo "<option value='" . $fetchs->cgst ."'%>" . $fetchs->cgst."%</option>";}?>
                      <option value="">SELECT</option>
                      <option value="0">0%</option>
                      <option value="5">5%</option>
                      <option value="12">12%</option>
                      <option value="18">18%</option>
                      <option value="28">28%</option>
               </select>
            </td>
         
            <td>
                <input type="text" name="gst_value<?php echo $i; ?>" id="gst_value<?php echo $i; ?>" class="form-control unitgst" required readonly autocomplete='off'>
            </td>
            <td>
                <input type="text" name="total_value<?php echo $i; ?>" id="total_value<?php echo $i; ?>" class="form-control unitttl" required readonly autocomplete='off'>
            </td>
             <?php
               $sql1="SELECT SUM(y.vendor_rate) AS vrt FROM prj_bill_material x,prj_bom_labour y,prj_sub_bms z WHERE x.unique_id = y.unique_id AND y.sub_work_lbr = z.id AND z.id=$bms GROUP BY z.sub_bms ORDER BY y.sub_work_lbr ";
               $resultvnd = mysqli_query($con,$sql1);
                $rowbasvnd = mysqli_fetch_object($resultvnd);
                $sumvnd = $rowbasvnd->vrt;
             ?>
            <td>                    
                <input type="text" name="bom_rate<?php echo $i; ?>" id="bom_rate<?php echo $i; ?>" value="<?php echo $sumvnd; ?>" class="form-control" required readonly autocomplete='off'>
                 <input type="hidden" name="gst_bom<?php echo $i; ?>" id="gst_bom<?php echo $i; ?>" class="form-control bomgst" required >
            </td>
            <td>
                <input type="text" name="bom_amt<?php echo $i; ?>" id="bom_amt<?php echo $i; ?>" class="form-control" required readonly autocomplete='off'>
            </td>
           <td> 
            <input type="text" name="prlo<?php echo $i; ?>" id="prlo<?php echo $i; ?>" class="form-control prlo" required  class="form-control bomamt" readonly autocomplete='off'>
          </td>  
<?php
 // echo "SELECT x.*, y.*, z.* ,x.`id`FROM `prj_rate_rqst` x, `prj_rate_rqst_prjct` y,`prj_rate_rqst_sp` z WHERE x.`unique_id`=y.`unique_id` AND x.`unique_id`=z.`unique_id` AND x.`bms_id`='$sbms' ORDER BY x.`id` DESC limit 1";exit();
$qry=mysqli_query($con, "SELECT x.*, y.*, z.* ,x.`id`FROM `prj_rate_rqst` x, `prj_rate_rqst_prjct` y,`prj_rate_rqst_sp` z WHERE x.`unique_id`=y.`unique_id` AND x.`unique_id`=z.`unique_id` AND x.`bms_id`='$sbms' ORDER BY x.`id` DESC limit 1");
$myqry=mysqli_fetch_object($qry);
$sumvnds=$myqry->unit_rate;
?>
<td>                    
                <input type="text" name="reg_rate<?php echo $i; ?>" id="reg_rate<?php echo $i; ?>" value="<?php echo $sumvnds; ?>" class="form-control regrate" required readonly autocomplete='off'>
                 <input type="hidden" name="gst_reg<?php echo $i; ?>" id="gst_reg<?php echo $i; ?>" class="form-control reggst" required >

            </td>
            <td>
                <input type="text" name="reg_amt<?php echo $i; ?>" id="reg_amt<?php echo $i; ?>" class="form-control regamt" required readonly autocomplete='off'>
            </td>
           <td> <input type="text" name="regprlo<?php echo $i; ?>" id="regprlo<?php echo $i; ?>" class="form-control regprlo" required  class="form-control regprlo" readonly autocomplete='off'>
</td> 
  </tr>

    </tbody>
 <script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};
</script>
    <script>
        $('#choose_mat<?php echo $i; ?>').click(function(){
            if ($("#choose_mat<?php echo $i; ?>").is(":checked")) {
                 $('#qty<?php echo $i; ?>').removeAttr('readonly');
                $('#unit_rate<?php echo $i; ?>').removeAttr('readonly');
                $('#cgst<?php echo $i; ?>').removeAttr('readonly');
               }else{
                 $('#qty<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#unit_rate<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#cgst<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#bom_rate<?php echo $i; ?>').attr('readonly');
                $('#bom_amt<?php echo $i; ?>').attr('readonly');
                 $('#reg_rate<?php echo $i; ?>').attr('readonly');
                $('#reg_amt<?php echo $i; ?>').attr('readonly');
             }
        });
    </script>
    <script>
$("#qty<?php echo $i; ?>").keyup(function(){
        var cg = $("#cgst<?php echo $i; ?>").val();
        var qty = $("#qty<?php echo $i; ?>").val();

        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var bom_rate = $("#bom_rate<?php echo $i; ?>").val();
        var prlo = $("#prlo<?php echo $i; ?>").val();
        var cgst = Number($("#cgst<?php echo $i; ?>").val());
        var mix = Number(qty*unit_rate);
        var gstv = (mix*cgst)/100;
        var ttl = +mix+gstv;
        var mixx = Number(qty*bom_rate);
        var gstvv = (mixx*cgst)/100;
        var ttll = +mixx+gstvv;
        var pl= ttll-ttl;
        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);
        $("#gst_bom<?php echo $i; ?>").val(gstvv);
        $("#bom_amt<?php echo $i; ?>").val(ttll);
        $("#prlo<?php echo $i; ?>").val(pl);

      });
</script>
 <script>
$("#unit_rate<?php echo $i; ?>").keyup(function(){
        var cg = $("#cgst<?php echo $i; ?>").val();
        var qty = $("#qty<?php echo $i; ?>").val();

        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var bom_rate = $("#bom_rate<?php echo $i; ?>").val();
        var prlo = $("#prlo<?php echo $i; ?>").val();
        var cgst = Number($("#cgst<?php echo $i; ?>").val());
        var mix = Number(qty*unit_rate);
        var gstv = (mix*cgst)/100;
        var ttl = +mix+gstv;
        var mixx = Number(qty*bom_rate);
        var gstvv = (mixx*cgst)/100;
        var ttll = +mixx+gstvv;
        var pl= ttll-ttl;
        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);
        $("#gst_bom<?php echo $i; ?>").val(gstvv);
        $("#bom_amt<?php echo $i; ?>").val(ttll);
        $("#prlo<?php echo $i; ?>").val(pl);

      });
</script>
<script>
    $("#cgst<?php echo $i; ?>").change(function(){
        var cg = $("#cgst<?php echo $i; ?>").val();
        var qty = $("#qty<?php echo $i; ?>").val();
        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var bom_rate = $("#bom_rate<?php echo $i; ?>").val();
        var prlo = $("#prlo<?php echo $i; ?>").val();
        var cgst = Number($("#cgst<?php echo $i; ?>").val());
        var mix = Number(qty*unit_rate);
        var gstv = (mix*cgst)/100;
        var ttl = +mix+gstv;
        var mixx = Number(qty*bom_rate);
        var gstvv = (mixx*cgst)/100;
        var ttll = +mixx+gstvv;
        var pl= ttll-ttl;
        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);
        $("#gst_bom<?php echo $i; ?>").val(gstvv);
        $("#bom_amt<?php echo $i; ?>").val(ttll);
        $("#prlo<?php echo $i; ?>").val(pl);

       });
</script>
<script>
$("#qty<?php echo $i; ?>").keyup(function(){
        var cg1 = $("#cgst<?php echo $i; ?>").val();
        var qty1 = $("#qty<?php echo $i; ?>").val();

        var unit_rate1 = $("#unit_rate<?php echo $i; ?>").val();
        var reg_rate = $("#reg_rate<?php echo $i; ?>").val();
        var regprlo = $("#regprlo<?php echo $i; ?>").val();
        var cgst1 = Number($("#cgst<?php echo $i; ?>").val());
        var mix1 = Number(qty1*unit_rate1);
        var gstv1 = (mix1*cgst1)/100;
        var ttl1 = +mix1+gstv1;
        var mixx1 = Number(qty1*reg_rate);
        var gstvv1 = (mixx1*cgst1)/100;
        var ttll1 = +mixx1+gstvv1;
        var pl1= ttll1-ttl1;
        $("#gst_value<?php echo $i; ?>").val(gstv1);
        $("#total_value<?php echo $i; ?>").val(ttl1);
        $("#gst_reg<?php echo $i; ?>").val(gstvv1);
        $("#reg_amt<?php echo $i; ?>").val(ttll1);
        $("#regprlo<?php echo $i; ?>").val(pl1);

      });
</script>
<script>
$("#unit_rate<?php echo $i; ?>").keyup(function(){
        var cg1 = $("#cgst<?php echo $i; ?>").val();
        var qty1 = $("#qty<?php echo $i; ?>").val();

        var unit_rate1 = $("#unit_rate<?php echo $i; ?>").val();
        var reg_rate = $("#reg_rate<?php echo $i; ?>").val();
        var regprlo = $("#regprlo<?php echo $i; ?>").val();
        var cgst1 = Number($("#cgst<?php echo $i; ?>").val());
        var mix1 = Number(qty1*unit_rate1);
        var gstv1 = (mix1*cgst1)/100;
        var ttl1 = +mix1+gstv1;
        var mixx1 = Number(qty1*reg_rate);
        var gstvv1 = (mixx1*cgst1)/100;
        var ttll1 = +mixx1+gstvv1;
        var pl1= ttll1-ttl1;
        $("#gst_value<?php echo $i; ?>").val(gstv1);
        $("#total_value<?php echo $i; ?>").val(ttl1);
        $("#gst_reg<?php echo $i; ?>").val(gstvv1);
        $("#reg_amt<?php echo $i; ?>").val(ttll1);
        $("#regprlo<?php echo $i; ?>").val(pl1);

      });
</script>
<script>
    $("#cgst<?php echo $i; ?>").change(function(){
        var cg1 = $("#cgst<?php echo $i; ?>").val();
        var qty1 = $("#qty<?php echo $i; ?>").val();
        var unit_rate1 = $("#unit_rate<?php echo $i; ?>").val();
        var reg_rate1 = $("#reg_rate<?php echo $i; ?>").val();
        var regprlo1 = $("#regprlo<?php echo $i; ?>").val();
        var cgst1 = Number($("#cgst<?php echo $i; ?>").val());
        var mix1 = Number(qty1*unit_rate1);
        var gstv1 = (mix1*cgst1)/100;
        var ttl1 = +mix1+gstv1;
        var mixx1 = Number(qty1*reg_rate1);
        var gstvv1 = (mixx1*cgst1)/100;
        var ttll1 = +mixx1+gstvv1;
        var pl1= ttll1-ttl1;
        $("#gst_value<?php echo $i; ?>").val(gstv1);
        $("#total_value<?php echo $i; ?>").val(ttl1);
        $("#gst_reg<?php echo $i; ?>").val(gstvv1);
        $("#reg_amt<?php echo $i; ?>").val(ttll1);
        $("#regprlo<?php echo $i; ?>").val(pl1);

       });
</script>
<?php
                $i++; 
                } 
            ?>
            <tr>
                <td colspan="5"><b><button type="button" class="btn btn-success" id="ttl">CLICK TO CALCULATE TOTAL</button></b></td>
                <td><input type="text" name="qty" id="qty" class="form-control" readonly></td>

                <td><input type="text" name="unit" id="unit" class="form-control" readonly></td>
                <td colspan="1"></td>
                <td><input type="text" name="gstl" id="gstl" class="form-control" readonly></td>
                <td><input type="text" name="ttlamt" id="ttlamt" class="form-control" readonly></td>
            </tr>
            <tr>
                <td colspan="3"><b>STANDARD TERMS AND CONDITIONS</b></td>
                <td colspan="6">
                    <textarea name="terms" id="terms" placeholder="Enter Terms and Conditions" class="form-control"></textarea>
                </td>
                <td colspan="2"><b>REMARK</b></td>
                <td colspan="7">
                    <textarea name="remark" id="remark" placeholder="Enter Remarks" class="form-control"></textarea>
                </td>
            </tr>
        </table>
                

        <?php } ?>
    

    <script>
        $(document).ready(function() {
          $('#choose_all_mat').click(function() {
            $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
            if ($("#choose_all_mat").is(":checked")) {
                $('.cgst').removeAttr('readonly'); 
                $('.qtyadd').removeAttr('readonly');  
                $('.unitadd').removeAttr('readonly');  
 
            }else{
                $('.cgst').attr('readonly', 'readonly');
                $('.qtyadd').attr('readonly', 'readonly');
                $('.unitadd').attr('readonly', 'readonly');
             }
          });
        });
    </script>
 <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".qtyadd").each(function(){
                sum += +$(this).val();

            });
            $("#qty").val(sum);
        });
    </script>
    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitadd").each(function(){
                sum += +$(this).val();

            });
            $("#unit").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitgst").each(function(){
                sum += +$(this).val();

            });
            $("#gstl").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitttl").each(function(){
                sum += +$(this).val();

            });
            $("#ttlamt").val(sum);
        });
    </script>
                <div class="col-lg-12"><br>
                   <input type="submit" name="<?php if((isset($_GET['id']))||(isset($_GET['unique_id']))){echo "upratesbmt";} else{echo "ratesbmt";}?>" id="ratesbmt"
                   value="<?php if((isset($_GET['id']))||(isset($_GET['unique_id']))) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                </div>