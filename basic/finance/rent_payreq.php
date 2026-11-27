<?php include("../config.php"); ?>
<?php include("payment_includes/validationfunction.php"); ?>
<script>
    <?php if(!isset($_GET['prid'])) {?>
    $(document).ready(function(){
      $("#org_id").change(function(){
        if($(this).val() != ''){
          $('#year').attr('disabled', false);
          $('#month').attr('disabled', false);
          $('#type').attr('disabled', false);
          $('#purpose').attr('disabled', false);
        }
      })    
    })
    <?php } else { ?>
      $(document).ready(function(){
        $('#year').attr('disabled', false);
        $('#purpose').attr('disabled', false);
        $('#type').attr('disabled', false);
        $('#month').attr('disabled', false);
      })
    <?php } ?>
</script>
<script>//serach option in select box
    <?php if(!isset($_GET['prid'])) {?>
    $(document).ready(function () {
        $(".rentdetails").change(function(){
            if($(this).val() != ''){
                var org = $("#org_id").val();
                var yr = $("#year").val();
                var mnth = $("#month").val();
                var typ = $("#type").val();
                var prps = $("#purpose").val();
                if(org !='' && yr !='' && mnth !='' && typ !='' && prps !=''){
                    $.ajax({
                        url:"get_rnt_pymnt_rqst.php",
                        data:{org_id:org,yr_nm:yr,mnth_nm:mnth,type:typ,purpose:prps},
                        type:'POST',
                        success:function(response){
                          var resp = $.trim(response);
                          $("#rent_bind").html(resp);
                        }
                    })
                }
            }else {
                $("#rent_bind").html('');
            }
        });
        $('#month').change(function(){
            var monthnum = $("#month").val()-1;
           var monthname = getMonthName(monthnum);
           $("#rent_month_dtls").show();
           $("#rentmonth").val(monthname);
        });
        function getMonthName(monthNumber) {// Function used to get month name from number
          const date = new Date();
          date.setMonth(monthNumber - 1);

          return date.toLocaleString('en-US', { month: 'long' });
        }
    });
    <?php } ?>
</script> 
<script>
    $(document).ready(function(){
      $("#paysbmt").click(function(){
        var org_id = $("#org_id").val();
        var year = $("#year").val();
        var month = $("#month").val();
        var type = $("#type").val();
        var purpose = $("#purpose").val();
        if(org_id =='') {
          $("#org_idmsg").html("! Select Organisation");
          $("#errororg_id").show().delay(6000).fadeOut();
          $('#org_id').css("border","1px solid #ec1313");
          $('#org_id').focus();
          return false;
        }else if(year =='') {
          $("#yearmsg").html("! Select year");
          $("#erroryear").show().delay(6000).fadeOut();
          $('#year').css("border","1px solid #ec1313");
          $('#year').focus();
          return false;
        }else if (month =='') {
          $("#monthmsg").html("! Select Month");
          $("#errormonth").show().delay(6000).fadeOut();
          $('#month').css("border","1px solid #ec1313");
          $('#month').focus();
          return false;
        }else if (type =='') {
          $("#typemsg").html("! Select Type");
          $("#errortype").show().delay(6000).fadeOut();
          $('#type').css("border","1px solid #ec1313");
          $('#type').focus();
          return false;
        }else if (purpose =='') {
          $("#purposemsg").html("! Select Purpose");
          $("#errorpurpose").show().delay(6000).fadeOut();
          $('#purpose').css("border","1px solid #ec1313");
          $('#purpose').focus();
          return false;
        }else if($('input[type=checkbox]:checked').length == 0){
          $("#rent_bindmsg").html("! Select One Rent option Atleast");
          $("#errorrent_bind").show().delay(6000).fadeOut();
          $('#rent_bind').focus();
          return false;
        }else {
            return true;
        }
      });
    });
</script> 
<?php
    if(isset($_GET['prid'])) // Fetch query 
    {
      $prid = $_GET['prid'];
      $fthsplr = mysqli_query($con,"SELECT x.*,y.`organisation` FROM `fin_payment_request_rent` x,`prj_organisation` y WHERE x.`org_id`=y.`id` AND x.`payreq_id`='$prid'");
      $srow = mysqli_fetch_object($fthsplr);
    }
    ?>
<script>
    <?php if(isset($_GET['prid'])) {?>
      $(document).ready(function () {
        $.ajax({
          url:"updt_rnt_pymnt_rqst.php",
          data:{prqid:<?php echo $_GET['prid']; ?>,tl_rt:<?php echo $srow->ttl_rate; ?>},
          type:'POST',
          success:function(response){
            var resp = $.trim(response);
            $("#rent_bind").html(resp);
          }
        })
      })
    <?php }?>
</script> 
<div class="row mt-2">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Rent Payment Details</h4>
      </div>
 
    <div class="form-row">
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="org_id">Organisation</label>
                <select name="org_id" class="form-control rentdetails" id="org_id">
                    <?php if(isset($_GET['prid'])) {
                        echo "<option value='" . $srow->org_id ."'>" . $srow->organisation."</option>";
                        
                            } if(!isset($_GET['prid'])){?>
                    <option value="">--Select--</option>
                    <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1'");
                        while ($roworg = mysqli_fetch_object($orgn)) { 
                            echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                         } }?>            
                </select>
                <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="org_idmsg"></strong>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="year">Select Year</label>
            <select name="year" class="form-control rentdetails" id="year" disabled="">
                <?php if(isset($_GET['prid'])) {
                    echo "<option value='" . $srow->year ."'>" . $srow->year."</option>";
                    
                        }if(!isset($_GET['prid'])){?>
                <option value="">--Select--</option>
                <script type="text/javascript">
                    for (i = new Date().getFullYear(); i > 2000; i--)
                     {
                       $('#year').append($('<option />').val(i).html(i));
                     }
                    
                </script>
                <?php } ?>
            </select>
            <div class="col-md-12" id="erroryear" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="yearmsg"></strong>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="month">Select Payment Month</label>
            <select name="month" class="form-control rentdetails" id="month" disabled="">
                <?php if(isset($_GET['prid'])) {
                    $mnth =  $srow->month;
                    if($mnth == '01')
                    {
                    $mn_nm = 'Janaury';
                    }
                    else if($mnth == '02'){
                    $mn_nm = 'February';
                    }
                    else if($mnth == '03'){
                    $mn_nm = 'March';
                    }
                    else if($mnth == '04'){
                    $mn_nm = 'April';
                    }
                    else if($mnth == '05'){
                    $mn_nm = 'May';
                    }
                    else if($mnth == '06'){
                    $mn_nm = 'June';
                    }
                    else if($mnth == '07'){
                    $mn_nm = 'July';
                    }
                    else if($mnth == '08'){
                    $mn_nm = 'August';
                    }
                    else if($mnth == '09'){
                    $mn_nm = 'September';
                    }
                    else if($mnth == '10'){
                    $mn_nm = 'October';
                    }
                    else if($mnth == '11'){
                    $mn_nm = 'November';
                    }
                    else if($mnth == '12'){
                    $mn_nm = 'December';
                    }
                    echo "<option value='" . $srow->month ."'>" . $mn_nm."</option>";
                    
                    } if(!isset($_GET['prid'])){?>
                <option value=''>--Select--</option>
                <option value='01'>Janaury</option>
                <option value='02'>February</option>
                <option value='03'>March</option>
                <option value='04'>April</option>
                <option value='05'>May</option>
                <option value='06'>June</option>
                <option value='07'>July</option>
                <option value='08'>August</option>
                <option value='09'>September</option>
                <option value='10'>October</option>
                <option value='11'>November</option>
                <option value='12'>December</option>
                <?php } ?>
            </select>
            <div class="col-md-12" id="errormonth" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="monthmsg"></strong>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="display:none;color:red;font-size: 14px;" id="rent_month_dtls">
            <label for="type">Payment For Rent Period(Month)</label>
            <input class="form-control rentdetails" readonly id="rentmonth" value="" style="color:red;font-size: 14px;font-weight:500;"></input>
            <div class="col-md-12" id="errortype" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="typemsg"></strong>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="type">Type</label>
            <select name="type" class="form-control rentdetails" id="type" disabled="">
                <?php if(isset($_GET['prid'])) {
                    echo "<option value='" . $srow->type ."'>" . $srow->type."</option>";
                    
                        } if(!isset($_GET['prid'])){?>
                <option value="">---Select---</option>
                <?php $rnt_type = mysqli_query($con,"SELECT DISTINCT `rent_type` FROM `rent_approval` WHERE `status` = '1'");
                    while ($typ_ftch = mysqli_fetch_object($rnt_type)) { 
                        echo "<option value='" . $typ_ftch->rent_type ."'>" . $typ_ftch->rent_type."</option>";
                     } }?>
            </select>
            <div class="col-md-12" id="errortype" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="typemsg"></strong>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="purpose">Purpose</label>
            <select name="purpose" class="form-control rentdetails" id="purpose" disabled="">
                <?php if(isset($_GET['prid'])) {
                    echo "<option value='" . $srow->purpose ."'>" . $srow->purpose."</option>";
                    
                        } if(!isset($_GET['prid'])){?>,
                <option value="">---Select---</option>
                <?php $rnt_pr = mysqli_query($con,"SELECT DISTINCT `purpose` FROM `rent_approval` WHERE `status` = '1'");
                    while ($pr_ftch = mysqli_fetch_object($rnt_pr)) { 
                        echo "<option value='".$pr_ftch->purpose."'>" .$pr_ftch->purpose."</option>";
                     } }?>
            </select>
            <div class="col-md-12" id="errorpurpose" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="purposemsg"></strong>
            </div>
        </div>
    </div>
    <div class="col-md-12 col-lg-12 col-sm-12" id="errorrent_bind" style="display:none;" align="center">
        <strong style="color:red;font-size: 14px;" id="rent_bindmsg"></strong>
    </div>
    </br></br>
    <div class="col-lg-12 col-md-12 col-sm-12" id="rent_bind"></div>
</div>