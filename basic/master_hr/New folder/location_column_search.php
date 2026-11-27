<?php include("../config.php");
 ?>

 <?php
if(isset($_POST['su_id']))  {



	if($_POST['su_id']=='date'){
         
            echo " <div class='input-group so_date'> <input type='text' name='p_name' id='p_name' placeholder='Date' autocomplete='off' class='form-control' onblur='load_data()' required> <span class='input-group-addon'><i class='fa-duotone fa-calendar-days' style='--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;'></i></span></div> ";
    }

    if($_POST['su_id']=='employee'){
         
             $sql1 = "SELECT * FROM `mstr_emp` x  where x.`status`='1' order by x.`fullname` ASC";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required class="form-control select2" onchange="load_data()">';
                echo "<option value=''>--Select--</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->id."'>".$row1->fullname."</option>";
                }
                echo '</select>';
              }
    }

    if($_POST['su_id']=='lname'){
             $sql1 = "SELECT * FROM `hr_location` WHERE `status`='1' ORDER BY `lname`";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required class="form-control select2" onchange="load_data()">';
                echo "<option value=''>--Select--</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->lname."'>".$row1->lname."</option>";
                }
                echo '</select>';
              }
    }


      if ($_POST['su_id'] == 'ltype') {
          echo '<select name="p_name" id="p_name" required class="form-control select2" onchange="load_data()">';
          echo '<option value="">--Select--</option>';
          echo '<option value="office">Office</option>';
          echo '<option value="project">Project</option>';
          echo '</select>';
      }



} 
?>
 <script type="text/javascript">

   $(function(){    

    $('.select2').select2();

      });

    $('.so_date').datetimepicker({
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          format:'YYYY-MM-DD',
          icons: {
           time:'fa-sharp fa-solid fa-alarm-clock',
           date:'fa-duotone fa-trash-can',
           up:'fa fa-chevron-up',
           down:'fa fa-chevron-down',
           previous:'fa fa-chevron-left',
           next:'fa fa-chevron-right',
           today:'fa fa-chevron-up',
           clear:'fa fa-trash',
           close:'fa fa-close'
         },
      });
</script>