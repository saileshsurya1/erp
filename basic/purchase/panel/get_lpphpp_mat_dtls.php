<?php 
error_reporting(0);
require_once('../../config.php'); 

// Check if 'mid' is set in the POST request
if (isset($_POST['mid'])) {
     $materialId = $_POST['mid'];
    $type = $_POST['type']; // Capture the type (type1, type2, type3)
    
    // Fetch the last purchase date
    $test2 = "SELECT MAX(L.created_on) as yy FROM (
                SELECT z.created_on 
                FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z, prj_cs_quotation_material a 
                WHERE x.rfq_no=y.rfq_no 
                AND y.cs_status='4' 
                AND z.quote_no=y.quote_no 
                AND z.unique_id=a.unique_id 
                AND a.matid='$materialId' 
                UNION 
                SELECT s.created_on 
                FROM pur_rate_request s, pur_rate_request_materials t 
                WHERE s.unique_id=t.unique_id 
                AND s.no_of_stgs=s.current_no_of_stages 
                AND s.status='1' 
                AND t.material_id='$materialId'
              ) as L 
              ORDER BY L.created_on DESC";

    $result2 = mysqli_query($con, $test2);
    $fetchp2 = mysqli_fetch_object($result2);
    $last_purchase_date = $fetchp2->yy; // Save the last purchase date
    
    // Query to fetch material name and details
    $query = "SELECT 
    a.`rate`, 
    CASE 
        WHEN z.`supl_name` REGEXP '^[0-9]+$' THEN ps.`supplier_name`
        ELSE z.`supl_name`
    END AS spl_nm, 
    z.`created_on`, 
    z.`prj_id` 
FROM 
    `prj_cs_approval` x
JOIN 
    `prj_cs_approval_msg` y ON x.`rfq_no` = y.`rfq_no`
JOIN 
    `prj_cs_quotation` z ON z.`quote_no` = y.`quote_no`
LEFT JOIN 
    `pur_supplier` ps ON z.`supl_name` = ps.`id`
JOIN 
    `prj_cs_quotation_material` a ON z.`unique_id` = a.`unique_id`
WHERE 
    y.`cs_status` = '4' 
    AND a.`matid` = '$materialId'

UNION 

SELECT 
    t.`rate`, 
    CASE 
        WHEN s.`supplier` REGEXP '^[0-9]+$' THEN ps2.`supplier_name`
        ELSE s.`supplier`
    END AS spl_nm, 
    s.`created_on`, 
    s.`prj_id` 
FROM 
    `pur_rate_request` s
LEFT JOIN 
    `pur_supplier` ps2 ON s.`supplier` = ps2.`id`
JOIN 
    `pur_rate_request_materials` t ON s.`unique_id` = t.`unique_id`
WHERE 
    s.`no_of_stgs` = s.`current_no_of_stages` 
    AND s.`status` = '1' 
    AND t.`material_id` = '$materialId';
";

    $get_res = mysqli_query($con, $query);
    
    // Check if query was successful
    if ($get_res && mysqli_num_rows($get_res) > 0) {
        $rates = [];
        $data = [];
        
        // Loop through the results to collect rates and data
        while ($fetchml = mysqli_fetch_object($get_res)) {
            $rates[] = $fetchml->rate; // Store all rates
            $data[] = $fetchml; // Store fetched data for reuse
        }

        // Get the highest and lowest rates
        $highest_rate = max($rates);
        $lowest_rate = min($rates);

        ?>
        <!-- Add CSS for styling the table -->
        <style>
            #get_data {
                width: 100%;
                border-collapse: collapse;
            }
            #get_data td, #get_data th {
                border: 1px solid #ccc;
                padding: 8px;
                text-align: center;
            }
            #get_data th {
                background-color: #4CAF50;
                color: white;
            }
            tr:nth-child(even) {
                background-color: #f2f2f2;
            }
            .highlight-row {
                background-color: #ffcccb !important; /* Light red background for the last purchase date */
            }
            .highest-row {
                background-color: #d4edda !important; /* Light green for highest price */
            }
            .lowest-row {
                background-color: #ef6767 !important; /* Light pink for lowest price */
            }
        </style>

        <table id='get_data'>
            <tr>
                <th>Material Name</th>
                <th>Rate</th>
                <th>Supplier Name</th>
                <th>Creation Date</th>
                <th>Project Name</th>
            </tr>
        <?php

        // Loop through the data again to display and apply the correct CSS class
        foreach ($data as $fetchml) {
            $getmat = mysqli_query($con, "SELECT material_name FROM prj_material WHERE id='$materialId'");
            $getmaterial = mysqli_fetch_object($getmat);
            $material_name = $getmaterial->material_name;

            // Initialize an empty array for row classes
            $row_classes = [];
            $tooltip_text = ''; // Initialize tooltip text variable

            // Conditional highlight based on type
            if ($type == 'type1' && $fetchml->created_on == $last_purchase_date) {
                $row_classes[] = 'highlight-row';
                $tooltip_text = 'LAST PURCHASE PRICE'; // Last Purchase Price
            } elseif ($type == 'type2' && $fetchml->rate == $lowest_rate) {
                $row_classes[] = 'lowest-row';
                $tooltip_text = 'LOWEST PURCHASE PRICE'; // Lowest Rate
            } elseif ($type == 'type3' && $fetchml->rate == $highest_rate) {
                $row_classes[] = 'highest-row';
                $tooltip_text = 'HIGHEST PURCHASE PRICE'; // Highest Purchase Price
            }

            // Join all applicable classes
            $final_class = implode(' ', $row_classes);

            ?>
            <!-- Apply the tooltip to the row -->
            <tr class="<?php echo $final_class; ?>" title="<?php echo $tooltip_text; ?>">
                <td><?php echo $material_name; ?></td>
                <td><?php echo $fetchml->rate; ?></td>
                <td><?php echo $fetchml->spl_nm; ?></td>
                <td><?php echo date('d/m/Y h:i A', strtotime($fetchml->created_on)); ?></td>
                <td><?php 
                    $prjj = mysqli_query($con, "SELECT * FROM prj_project WHERE id=".$fetchml->prj_id);
                    $prj_ft = mysqli_fetch_object($prjj);
                    echo $prj_ft->pname;
                ?></td>
            </tr>
            <?php
        }
        ?>
        </table>
        <?php
    } else {
        echo 'No materials found for the given ID.';
    }
} else {
    echo 'Invalid request!';
}
?>
