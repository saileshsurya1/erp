<?php include("../config.php"); ?>
 <?php
if(isset($_POST['su_id']))  {
    
     if($_POST['su_id']=='date'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Search' autocomplete='off' style='width:150px;' required> ";
           

    }
     

    if($_POST['su_id']=='emp_code'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter Emp Code' autocomplete='off' style='width:150px;' required> ";
           

    }
    if($_POST['su_id']=='name'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter Emp Name' autocomplete='off' style='width:150px;' required> ";
           

    }


    if($_POST['su_id']=='email'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter Emp Email ID' autocomplete='off' style='width:150px;' required> ";
           

    }
    if($_POST['su_id']=='mobile'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter Emp Mobile No' autocomplete='off' style='width:150px;' required> ";
           

    }

     if($_POST['su_id']=='status'){
         
            echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
            echo "<option value=''>--Select--</option>";
            echo '<option value="1">Active</option>
                  <option value="0">Inactive</option>';
            echo '</select>';

    }
    if($_POST['su_id']=='punch_status'){
         
            echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
            echo "<option value=''>--Select--</option>";
            echo '<option value="1">Punched In</option>
                  <option value="2">Punched Out</option>
                  <option value="0">Reset Punched In</option>
                  ';
            echo '</select>';

    }

   
} 
?>