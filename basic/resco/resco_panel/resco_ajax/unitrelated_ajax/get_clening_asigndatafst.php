
<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php');
?>
  <?php
  if(isset($_POST['p_id']) && isset($_POST['s_id']))
  {
    $p_id = $_POST['p_id'];
    $s_id = $_POST['s_id'];
    $unique = $_POST['unique'];
    ?>
    <div class="col-lg-3">
      <input type="hidden" name="pro_name" id="pro_name" value="<?php echo $p_id?>">
      <input type="hidden" name="subpro_name" id="subpro_name" value="<?php echo $s_id?>">
      <input type="hidden" name="unique" id="unique" value="<?php echo $unique?>">                   
      <div class="form-group">
        <label for="person_assigned">Person Assigned</label>
        <select name="person_assigned" id="person_assigned" class="form-control">
          <option value="">--SELECT--</option>
          <?php
          $get_emp = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1'");
          while ($ftch_emp = mysqli_fetch_object($get_emp))
          {
            echo '<option value="'. $ftch_emp->id . '">'.$ftch_emp->fullname.'</option>';
          }
          ?>
        </select>
        <script type="text/javascript">
          $(document).ready(function () {
            $('#person_assigned').selectize({
              sortField: 'text'
            });
          });
        </script>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="mode">Mode</label>
        <select name="mode" id="mode" class="form-control" onchange="get_cleanslot();get_cleanslot1();">
          <option value="">--SELECT--</option>
          <option value="Daily">Daily</option>
          <option value="Weekly">Weekly</option>
          <option value="fortnight">fortnight</option>
          <option value="Monthly">Monthly</option>
          <option value="Quaterly">Quaterly</option>
          <option value="Half Yearly">Half yearly</option>
          <option value="Yearly">Yearly</option>
          <option value="Manually">Manually</option>
        </select>
      </div>
    </div>
    <div class="col-lg-4 hide_initial_mnth">
      <div class="form-group">
        <label for="initial_month">1st Month</label>
        <input type="text" name="initial_month" id="initial_month" class="form-control" onblur="get_cleanslot();">
      </div>
      <script>
        $(document).ready(function () {
          $('#initial_month').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'
            }
          });
        });
      </script>
      <!-- <script>
        $(document).ready(function () {
          $("#initial_month").blur(function(){
            var project = $('#pro_name').val();
            var subproject = $('#subpro_name').val();
            var mode = $('#mode').val();
            var initial_date = $('#initial_month').val();
            var unique = $('#unique').val();
            if(mode != '' && initial_date!='')
            {
              $.ajax({
                // url:"slot_list.php",
                url:"resco_ajax/unitrelated_ajax/get_clening_slotlistfst.php",
                data:{p_id:project,s_id:subproject,mode:mode,date:initial_date,unique:unique},
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  $("#slot_list").html(sd);
                }
              });
            }
            else{
              $("#slot_list").html('');
            }
          }); 
        });
      </script> -->
      <!-- <script>
        function get_cleanslot(){
            var project = $('#pro_name').val();
            var subproject = $('#subpro_name').val();
            var mode = $('#mode').val();
            var initial_date = $('#initial_month').val();
            var unique = $('#unique').val();
            if(mode != '' && initial_date!='')
            {
              $.ajax({
                //url:"slot_list.php",
                url:"resco_ajax/unitrelated_ajax/get_clening_slotlistfst.php",
                data:{p_id:project,s_id:subproject,mode:mode,date:initial_date,unique:unique},
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  $("#slot_list").html(sd);
                }
              });
            }
            else{
              $("#slot_list").html('');
            }
        }
      </script> -->
    </div>
    <!------ manual date ------>
    <div class="col-lg-4" id="manualy_date">
      <div class="form-group">
        <label for="manualy_dt">Date</label>
        <input type="text" name="manualy_dt" id="manualy_dt" class="form-control" onblur="get_cleanslot();">
      </div>
      <div class="form-group">
        <label for="duratn">Duration</label>
        <select name="duratn" id="duratn" class="form-control" onchange="get_cleanslot();">
          <option value="">--SELECT--</option>
          <option value="1">1</option>
          <option value="2">2</option>
          <option value="3">3</option>
          <option value="4">4</option>
          <option value="5">5</option>
          <option value="6">6</option>
          <option value="7">7</option>
          <option value="8">8</option>
          <option value="9">9</option>
          <option value="10">10</option>
          <option value="11">11</option>
          <option value="12">12</option>
          <option value="13">13</option>
        </select>
      </div>
      <script>
      $(document).ready(function () {
        $('#manualy_dt').datetimepicker({
          format:'YYYY-MM-DD',
          daysOfWeekDisabled: [0],
          widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'
          }
        });
      });
    </script>
    <!-- <script>
      function get_dtmnth_cal()
      {
        var manualy_dt = $('#manualy_dt').val();
        var duratn = $('#duratn').val();
        if($('#mode').val() == 'Manually' && manualy_dt != '' && duratn!='')
        {
          $.ajax({
            url:"resco_ajax/unitrelated_ajax/get_month_calcultn.php",
            data:{manualy_dt:manualy_dt,duratn:duratn},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#initial_dt_mnth").val(sd);
            }
          });
        }
        else{
          $("#initial_dt_mnth").val('');
        }
        
      }
    </script> -->
    <!-- <script>
      function get_cleanslot1(){
        var project = $('#pro_name').val();
        var subproject = $('#subpro_name').val();
        var mode = $('#mode').val();
        var manualy_dt = $('#manualy_dt').val();
        var duratn = $('#duratn').val();
        var initial_dt_mnth = $('#initial_dt_mnth').val();
        var unique = $('#unique').val();
        if($('#mode').val() == 'Manually' && manualy_dt!='' && duratn!='')
        {
          $.ajax({
            //url:"slot_list.php",
            url:"resco_ajax/unitrelated_ajax/get_clening_slotlistfst1.php",
            data:{p_id:project,s_id:subproject,manualy_dt:manualy_dt,unique:unique,duratn:duratn,initial_dt_mnth:initial_dt_mnth,mode:mode},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#slot_list").html(sd);
            }
          });
        }
        else{
          $("#slot_list").html('');
        }
      }
    </script> -->
    </div>
    <script>
      $(function() {
        $('#manualy_date').hide(); 
        $('#mode').change(function(){
          if($('#mode').val() == 'Manually') {
              $('#manualy_date').show();
              $('.hide_initial_mnth').hide(); 
          } else {
            $('#manualy_date').hide();
            $('.hide_initial_mnth').show(); 
          } 
        });
      });
    </script>
    <script>
      function get_cleanslot(){
        var project = $('#pro_name').val();
        var subproject = $('#subpro_name').val();
        var mode = $('#mode').val();
        var manualy_dt = $('#manualy_dt').val();
        var initial_date = $('#initial_month').val();
        var duratn = $('#duratn').val();
        var initial_dt_mnth = $('#initial_dt_mnth').val();
        var unique = $('#unique').val();
        if($('#mode').val() == 'Manually' && manualy_dt!='' && duratn!='')
        {
          $.ajax({
            //url:"slot_list.php",
            url:"resco_ajax/unitrelated_ajax/get_clening_slotlistfst1.php",
            data:{p_id:project,s_id:subproject,manualy_dt:manualy_dt,unique:unique,duratn:duratn,initial_dt_mnth:initial_dt_mnth,mode:mode},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#slot_list").html(sd);
            }
          });
        }
        else if(mode != 'Manually' && initial_date!='')
        {
          $.ajax({
            //url:"slot_list.php",
            url:"resco_ajax/unitrelated_ajax/get_clening_slotlistfst.php",
            data:{p_id:project,s_id:subproject,mode:mode,date:initial_date,unique:unique},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#slot_list").html(sd);
            }
          });
        }
        else{
          $("#slot_list").html('');
        }
      }
    </script>
    
  <?php
  }  ?>

