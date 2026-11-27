<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: get_searchdata.php <self page name>
# About Page: This page is used for showing all the searched results in the search bar
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-08-20 <page creation date>

# Modification By:  Sushmita Bhadra<who recently modified this page>
# Modification Date: 2021-09-18 <page modification date>

# Linked Page(s):collection_list.php, sodetails_list, dispatch_details.php, get_searchdata.php, dofactory_list.php <pages name that link with this page>
  
# Database Tables:rtl_doitems, rtl_dolist, rtl_dispatch_items,`mstr_emp` ,fin_customers ,rtl_add_so  <tables name that link with this page>

-->
 <?php
if(isset($_POST['su_id']))  {
    if($_POST['su_id']=='product'){
         $sql1 = "SELECT * FROM `crmwtp_enquiry_prdcts` x,crmwtp_prdct_ctg y where x.prdct_id=y.id GROUP BY x.`prdct_id`";
          $res1 = mysqli_query($con, $sql1);
          if(mysqli_num_rows($res1) > 0) {
            echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
            echo "<option value=''>--Select--</option>";
            while($row1 = mysqli_fetch_object($res1)) {
              echo "<option value='".$row1->prdct_id."'>".$row1->prdct_name."</option>";
            }
            echo '</select>';
          }

    }
     if($_POST['su_id']=='product_category'){
         $sql1 = "SELECT * FROM `crmwtp_enquiry_prdcts` x,crmwtp_subprdct y where x.sub_prdct_id=y.id GROUP BY x.`sub_prdct_id`";
          $res1 = mysqli_query($con, $sql1);
          if(mysqli_num_rows($res1) > 0) {
            echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
            echo "<option value=''>--Select--</option>";
            while($row1 = mysqli_fetch_object($res1)) {
              echo "<option value='".$row1->sub_prdct_id."'>".$row1->sub_prdct_nme."</option>";
            }
            echo '</select>';
          }

    }
    if($_POST['su_id']=='stage'){
         
            echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
            echo "<option value=''>--Select--</option>";
            echo '<option value="">--Select--</option>
                  <option value="HOT">HOT</option>
                  <option value="WARM">WARM</option>
                  <option value="DEAD ENQUIRY">DEAD ENQUIRY</option>
                  <option value="FALSE ENQUIRY">FALSE ENQUIRY</option>';
            echo '</select>';

    }
     if($_POST['su_id']=='state'){
         
            $sql1 = "SELECT * FROM `crmwtp_enquiry` x,crmwtp_state y where x.state_id=y.id GROUP BY x.`state_id` order by y.`sname`";
            $res1 = mysqli_query($con, $sql1);
            if(mysqli_num_rows($res1) > 0) {
              echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
              echo "<option value=''>--Select--</option>";
              while($row1 = mysqli_fetch_object($res1)) {
                echo "<option value='".$row1->state_id."'>".$row1->sname."</option>";
              }
              echo '</select>';
            }

    }
     if($_POST['su_id']=='dist'){
         
             $sql1 = "SELECT * FROM `crmwtp_enquiry` x,crmwtp_district y where x.district_id=y.id GROUP BY x.`district_id` order by y.`distname`";
            $res1 = mysqli_query($con, $sql1);
            if(mysqli_num_rows($res1) > 0) {
              echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
              echo "<option value=''>--Select--</option>";
              while($row1 = mysqli_fetch_object($res1)) {
                echo "<option value='".$row1->district_id."'>".$row1->distname."</option>";
              }
              echo '</select>';
            }

    }


     //this is for the date part of collection_list.php &


     if($_POST['su_id']=='date'){// 1.) sodetails_list.php
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Search' autocomplete='off' style='width:150px;' required> ";
           

    }



 //this is for the employees part of collection_list.php

    if($_POST['su_id']=='employee'){// 2.) sodetails_list.php
         
             $sql1 = "SELECT * FROM `mstr_emp` x  where x.`status`='1' order by x.`fullname` ASC";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
                echo "<option value=''>--Select--</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->id."'>".$row1->fullname."</option>";
                }
                echo '</select>';
              }

    }

    //this is for the supplier/customer part of collection_list.php


    if($_POST['su_id']=='supplier'){// 3.) sodetails_list.php
             $sql1 = "SELECT x.* FROM `fin_customers` x,rtl_add_so y  where x.`status`='1' and x.cust_status='1' and x.id=y.customer group by y.customer order by x.`companynm` ASC";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
                echo "<option value=''>--Select--</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->id."'>".$row1->companynm."</option>";
                }
                echo '</select>';
              }

    }

     if($_POST['su_id']=='source'){
         
             $sql1 = "SELECT * FROM `crmwtp_enquiry` x  GROUP BY x.`portal_name`";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
                echo "<option value=''>--Select--</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->portal_name."'>".$row1->portal_name."</option>";
                }
                echo '</select>';
              }

    }
     if($_POST['su_id']=='status'){
         
             $sql1 = "SELECT * FROM `mstr_status`   ";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
                echo "<option value=''>--Select--</option>";
                echo "<option value='ALL'>ALL</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->id."'>".$row1->sname."</option>";
                }
                echo "<option value='TODAY'>Todays Followup</option>";
                echo '</select>';
              }

    }

    if($_POST['su_id']=='pi_no'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter PI No' autocomplete='off' style='width:150px;' required> ";
           

    }
    if($_POST['su_id']=='po_no'){// 4.) sodetails_list.php
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter SO No' autocomplete='off' style='width:150px;' required> ";
           

    }
     if($_POST['su_id']=='so_no'){// 5.) sodetails_list.php
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter DO No' autocomplete='off' style='width:150px;' required> ";
           

    }

  if($_POST['su_id']=='challan_no'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter Challan No' autocomplete='off' style='width:150px;' required> ";
           

    }
    if($_POST['su_id']=='segment'){
             $sql1 = "SELECT * FROM `crmwtp_prdct_ctg` x  where x.`status`='1'";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
                echo "<option value=''>--Select--</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->id."'>".$row1->prdct_name."</option>";
                }
                echo '</select>';
              }

    }

    
    if($_POST['su_id']=='factory'){// 6.) sodetails_list.php
             $sql1 = "SELECT * FROM `crmwtp_factory` x  where x.`status`='1'";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
                echo "<option value=''>--Select--</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->id."'>".$row1->factory_name."</option>";
                }
                echo '</select>';
              }

    }

    if($_POST['su_id']=='return_no'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter Retrun Inward No' autocomplete='off' style='width:150px;' required> ";
           

    }
    if($_POST['su_id']=='dispatch_no'){
         
            echo " <input type='text' name='p_name' id='p_name' placeholder='Enter Dispatch warranty No' autocomplete='off' style='width:150px;' required> ";
           

    }

    if($_POST['su_id']=='customer'){
             $sql1 = "SELECT x.* FROM `fin_customers` x,crmwtp_return_inward y  where x.`status`='1' and x.cust_status='1' and x.id=y.customer_id group by y.customer_id order by x.`companynm` ASC";
              $res1 = mysqli_query($con, $sql1);
              if(mysqli_num_rows($res1) > 0) {
                echo '<select name="p_name" id="p_name" required style="width:150px;height: 23.5px;">';
                echo "<option value=''>--Select--</option>";
                while($row1 = mysqli_fetch_object($res1)) {
                  echo "<option value='".$row1->id."'>".$row1->companynm."</option>";
                }
                echo '</select>';
              }

    }

   
} 
?>