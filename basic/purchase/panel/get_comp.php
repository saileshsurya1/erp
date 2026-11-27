<?php 
error_reporting(0);
require_once('../../config.php'); 
 
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'reason_') === 0) {
            $material_id = str_replace('reason_', '', $key);
              $reason = $value;
  $mid = mysqli_real_escape_string($con, trim($_POST['mid']));    
  

$get_up = mysqli_query($con, "UPDATE prj_cs_quotation_material join prj_cs_quotation ON prj_cs_quotation.unique_id = prj_cs_quotation_material.`unique_id` set  prj_cs_quotation_material.remrk= '$reason'
where prj_cs_quotation.`quote_no` = '$mid' AND prj_cs_quotation_material.matid='$material_id' ");



        }
    }
 
}


// Check if 'mid' is set in the POST request
if (isset($_POST['mid'])) {
    $mid = $_POST['mid'];
      $l1quo = $_POST['l1quo'];

    // Query to fetch material name and id based on the subgroup_id

$new ="SELECT z.`material_name`, z.id,z.`uom`,y.`qty`,y.`matid` FROM `prj_material` z,`prj_cs_quotation` x,`prj_cs_quotation_material` y WHERE x.`unique_id`=y.`unique_id` AND x.`quote_no`=$mid  AND y.`matid`=z.`id`";


    $get_res = mysqli_query($con, $new);
    
  
    
    // Check if query was successful
    if ($get_res && mysqli_num_rows($get_res) > 0) {
        ?>
        <!-- Add CSS for styling the table -->
        <style>
            #get_data {
                width: 100%;
                border-collapse: collapse;
            }
            #get_data td {
                border: 1px solid #ccc;
            }
            #get_data th  {
                background-color: #4CAF50;
                color: white;
                padding: 10px;
            }
             #get_data td {
                padding: 8px;
                text-align: center;
                background-color: #f9f9f9;
            }
            tr:nth-child(even) {
                background-color: #f2f2f2;
            }
        </style>
<form method="post" action=""  id="materialForm">
        <table id='get_data'>
            <tr>
                <th >Material Name</th>
                <th >LPP</th>
                <th> L1</th>
                <th> Material Rate  </th>
                <th>Reason</th>
             
            </tr>
        <?php

        // Loop through the results and display them
        while ($fetchml = mysqli_fetch_object($get_res)) {
            $material_name = $fetchml->material_name;
            $material_id = $fetchml->id;
            ?>
            <tr>
                <td ><?php echo $material_name; ?></td>
                <td >
                         <?php
                                   $m_id = $fetchml->id;

                                 $test2 = "SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' ) as L  ORDER BY L.created_on DESC ";

                                 $result2 = mysqli_query($con, $test2);
                               
                                 $lpp_item = 0;

                                 if ($rw = mysqli_num_rows($result2) > 0) {

                                    $fetchp2 = mysqli_fetch_object($result2);

                                    if ($fetchp2->yy != '') {

                                       $rate_ft = mysqli_query($con, "SELECT a.`rate`, z.`supl_name` AS spl_nm FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT t.`rate`, s.`supplier` AS spl_nm FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id'");

                                       if ($rww = mysqli_num_rows($rate_ft) > 0) {



                                          $rt = mysqli_fetch_object($rate_ft);

                                          $lpp_item = $rt->rate * $fetchml->qty;

                                          $rate_value = $rt->rate;

                                          echo $rt->rate;
                                    }
                                 }  } ?>
                   </td>
                          <td> 
                               <?php
                              $new2 = mysqli_query($con, "SELECT x.`rate` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y.`quote_no` =  $l1quo AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND x.`rate` <> 0 AND x.`matid`= " . $fetchml->id . " ORDER BY y.`total_sum_all` ASC");

                              $arrRate = array();



                              while ($fetchmX1 = mysqli_fetch_object($new2)) {



                                 $arrRate[] = $fetchmX1->rate;
                              }

                              $new1 = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `quote_no` = $l1quo  AND status='1' ORDER BY `total_sum_all` ASC");

                              //$fetchmX1 = mysqli_fetch_object($new);

                              $i = 0;

                              $arrSupRate = array();
                              $item_ratel1 =array();

                              while ($fetchmX = mysqli_fetch_object($new1)) { ?>
                                 <?php $bgClor1 = '';
                                 $bgClor2 = '';
                                 $newPa = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_material` x WHERE x.`matid`= " . $fetchml->id . " AND x.`unique_id` ='" . $fetchmX->unique_id."'");

                                 // $k = 1;

                                 $fetchmPa = mysqli_fetch_object($newPa);

                                 if ($arrSupSum[$i] == MIN($arrSupSum)) {
                                    $bgClor2 = "background: #a7ffeb;";
                                     $rate_values1[] = $fetchmPa->rate;
                                 }

                                 if ($fetchmPa->rate == MIN($arrRate)) {
                                    $bgClor1 = "background:#ffccbc;";
                                    
                                 }

                                 if ($fetchmPa->rate == 0) {
                                    $item_ratel1 = MIN($arrRate);
                                    
                                    $bgClor1 = "background:#fff9c4;";
                                 } else {
                                    $item_ratel1 = $fetchmPa->rate;
                                   
                                     
                                 }
                              }

                                echo $item_ratel1;  ?>
                            </td>
                            <td><?php
                              $new2 = mysqli_query($con, "SELECT x.`rate` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y.`quote_no` =  $mid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND x.`rate` <> 0 AND x.`matid`= " . $fetchml->id . " ORDER BY y.`total_sum_all` ASC");

                              $arrRate = array();



                              while ($fetchmX1 = mysqli_fetch_object($new2)) {



                                 $arrRate[] = $fetchmX1->rate;
                              }

                              $new1 = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `quote_no` = $mid  AND status='1' ORDER BY `total_sum_all` ASC");

                              //$fetchmX1 = mysqli_fetch_object($new);

                              $i = 0;

                              $arrSupRate = array();
                              $item_rate =array();

                              while ($fetchmX = mysqli_fetch_object($new1)) { ?>
                                 <?php $bgClor1 = '';
                                 $bgClor2 = '';
                                 $newPa = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_material` x WHERE x.`matid`= " . $fetchml->id . " AND x.`unique_id` ='" . $fetchmX->unique_id."'");

                                 // $k = 1;

                                 $fetchmPa = mysqli_fetch_object($newPa);

                                 if ($arrSupSum[$i] == MIN($arrSupSum)) {
                                    $bgClor2 = "background: #a7ffeb;";
                                     $rate_values1[] = $fetchmPa->rate;
                                 }

                                 if ($fetchmPa->rate == MIN($arrRate)) {
                                    $bgClor1 = "background:#ffccbc;";
                                    
                                 }

                                 if ($fetchmPa->rate == 0) {
                                    $item_rate = MIN($arrRate);
                                    
                                    $bgClor1 = "background:#fff9c4;";
                                 } else {
                                    $item_rate = $fetchmPa->rate;
                                    ${'item_ratea'.$fetchmX->quote_no}[]=$fetchmPa->rate;
                                     
                                 }

                                echo $item_rate ;} ?></td>
                            <?php if(($rate_value<$item_rate) ||($item_ratel1<$item_rate)){?>
                             <td>
                               <input type="text" name="reason_<?php echo $material_id; ?>" required placeholder="Enter reason"></td>
                               <input type="hidden" name="mid" value="<?php echo htmlspecialchars($mid); ?>"></td>
                  
                  <?php }else{ ?>
                 <td></td>
                  <?php } ?>
            </tr>
            <?php
        
        }
        ?>
        </table>
         <input type="submit" value="Submit" name='submit'>
    </form>
        <?php
    } else {
        echo 'No materials found for the given ID.';
    }
} else {
    echo 'Invalid request!';
}
?>
<script>
$(document).ready(function () {
    $('#materialForm').on('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_comp.php", // PHP file to handle submission
            data: $(this).serialize(), // Serialize form data
            beforeSend: function () {
                $('.loader').show(); // Show loader if necessary
            },
            success: function (response) {
                $('.loader').hide(); // Hide loader
                if (response) {
                    // Close the popup/modal after successful submission
                    $('#compopenmodal').modal('hide'); // Assuming you're using a modal framework like Bootstrap
                   // alert(response); // Optionally alert the user
                } else {
                    //alert(response); // Show the error message if something went wrong
                }
            },
            error: function () {
                alert('An error occurred while processing your request.');
            }
        });
    });
});

 
</script>