<?php include("../config.php"); ?>
<!-- <script>
  <?php //if(!isset($_POST['prid'])) {?>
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
    <?php //} else { ?>
      $(document).ready(function(){
        $('#year').attr('disabled', false);
        $('#purpose').attr('disabled', false);
        $('#type').attr('disabled', false);
        $('#month').attr('disabled', false);
      })
    <?php //} ?>
</script> -->

<script>//serach option in select box
function getMonthName(monthNumber) {
  const date = new Date();
  date.setMonth(monthNumber - 1);

  return date.toLocaleString('en-US', { month: 'long' });
}
  <?php if(!isset($_POST['prid'])) {?>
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
    $("#month").change(function(){
      var month = $("#month").val();
      var previous = getMonthName(month-1);
      $("#rentmonthdetails").html("<span>Rent for "+previous+" month</span>");
    });
  });

<?php } ?>
<?php //if(!isset($_POST['prid'])) {?>
    /*$(document).ready(function () {
        $(".rentdetails").change(function(){
            if($(this).val() != ''){
                var org = $("#org_id").val();
                var yr = $("#year").val();
                var mnth = $("#month").val();
                var typ = $("#type").val();
                var prps = $("#purpose").val();
                if(org !='' && yr !='' && mnth !='' && typ !='' && prps !=''){
                    $.ajax({
                        url:"get_rent_pymnt_rqst.php",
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
    });*/
<?php //} ?>
</script> 
<script>
  $(document).ready(function(){
    $("#paysbmt").click(function(){
      if($('input[type=checkbox]:checked').length == 0) {
        alert('Please Select Atleast One Rent.');
        return false;
      }
    });
  });
</script>
<?php
  if(isset($_POST['prid'])) // Fetch query 
  {
    $prid = $_POST['prid'];
    $fthsplr = mysqli_query($con,"SELECT x.*,y.`organisation` FROM `fin_payment_request_rent` x,`prj_organisation` y WHERE x.`org_id`=y.`id` AND x.`payreq_id`='$prid'");
    $srow = mysqli_fetch_object($fthsplr);
  }
?>
<script>
<?php if(isset($_POST['prid'])) {?>
  $(document).ready(function () {
    $.ajax({
      url:"updt_rnt_pymnt_rqst.php",
      data:{prqid:<?php echo $_POST['prid']; ?>,tl_rt:<?php echo $srow->ttl_rate; ?>},
      type:'POST',
      success:function(response){
        var resp = $.trim(response);
        $("#rent_bind").html(resp);
      }
    })
  })
<?php }?>
</script>

<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Rent Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Organisation</label>
        <select name="org_id" class="form-control rentdetails" id="org_id">
          <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `id` = '".$_POST['pay_orgnstn']."'");
              $roworg = mysqli_fetch_object($orgn);
              echo "<option value='".$roworg->id."'>".$roworg->organisation."</option>";
          ?>            
        </select>
      </div>
    </div>
    <div class="col-lg-4">
      <label for="year">Select Year</label>
      <select name="year" class="form-control rentdetails" id="year">
        <?php 
          if(isset($_POST['prid'])) {
            echo "<option value='" . $srow->year ."'>" . $srow->year."</option>";
          }

          if(!isset($_POST['prid'])) {
        ?>
        <option value="">--Select--</option>

          <script type="text/javascript">
            for (i = new Date().getFullYear(); i > 2000; i--) {
              $('#year').append($('<option />').val(i).html(i));
            }
          </script>
        <?php } ?>
      </select>
    </div>
    <div class="col-lg-4">
      <label for="month">Select Month</label>
      <select name="month" class="form-control rentdetails" id="month">
      <?php 
        if(isset($_POST['prid'])) {
          $mnth =  $srow->month;

          if($mnth == '01') {
            $mn_nm = 'Janaury';
          }
          else if($mnth == '02') {
            $mn_nm = 'February';
          }
          else if($mnth == '03') {
            $mn_nm = 'March';
          }
          else if($mnth == '04') {
            $mn_nm = 'April';
          }
          else if($mnth == '05') {
            $mn_nm = 'May';
          }
          else if($mnth == '06') {
            $mn_nm = 'June';
          }
          else if($mnth == '07') {
            $mn_nm = 'July';
          }
          else if($mnth == '08') {
            $mn_nm = 'August';
          }
          else if($mnth == '09') {
            $mn_nm = 'September';
          }
          else if($mnth == '10') {
            $mn_nm = 'October';
          }
          else if($mnth == '11') {
            $mn_nm = 'November';
          }
          else if($mnth == '12') {
            $mn_nm = 'December';
          }
          
          echo "<option value='".$srow->month."'>".$mn_nm."</option>";

        } 

        if(!isset($_POST['prid'])) { ?>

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
      <span id="rentmonthdetails" style="color:red"></span>
    </div>
  </div>
  <div class="col-lg-12">

    <div class="col-lg-4">
      <label for="type">Type</label>
      <select name="type" class="form-control rentdetails" id="type">
        <?php 
          if(isset($_POST['prid'])) {
            echo "<option value='" . $srow->type ."'>" . $srow->type."</option>";
          }

          if(!isset($_POST['prid'])) { 
        ?>
        <option value="">---Select---</option>
        <?php 
          $rnt_type = mysqli_query($con,"SELECT DISTINCT `rent_type` FROM `rent_approval` WHERE `status` = '1'");
          while ($typ_ftch = mysqli_fetch_object($rnt_type)) { 
            echo "<option value='".$typ_ftch->rent_type ."'>".$typ_ftch->rent_type."</option>";
          } 
        }
        ?>
      </select>
    </div>
    <div class="col-lg-4">
      <label for="purpose">Purpose</label>
      <select name="purpose" class="form-control rentdetails" id="purpose">
        <?php 
          if(isset($_POST['prid'])) {
            echo "<option value='".$srow->purpose."'>".$srow->purpose."</option>";
          }

          if(!isset($_POST['prid'])) { 
        ?>
        <option value="">---Select---</option>
        <?php 
          $rnt_pr = mysqli_query($con,"SELECT DISTINCT `purpose` FROM `rent_approval` WHERE `status` = '1'");
          while ($pr_ftch = mysqli_fetch_object($rnt_pr)) { 
            echo "<option value='".$pr_ftch->purpose."'>".$pr_ftch->purpose."</option>";
          }
        }
        ?>
      </select>
    </div>
  </div>

  <div class="col-lg-12" id="rent_bind">

  </div>        
</div>