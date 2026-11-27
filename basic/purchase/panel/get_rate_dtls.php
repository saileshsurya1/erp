<?php 
error_reporting(0);
require_once('../../config.php'); 

if (isset($_POST['mid']) && isset($_POST['supl_name'])) {
    $materialId = $_POST['mid'];
    $suplName = $_POST['supl_name'];
    
    // Query to get all records for the given material_id and supplier name
    $query = "SELECT 
    prj_quotation_counter_update.*, 
    CASE 
        WHEN prj_quotation_counter_update.supp_name REGEXP '^[0-9]+$' THEN pur_supplier.supplier_name 
        ELSE prj_quotation_counter_update.supp_name 
    END AS getsup
FROM 
    prj_quotation_counter_update
LEFT JOIN 
    pur_supplier 
    ON prj_quotation_counter_update.supp_name = pur_supplier.id
WHERE 
    prj_quotation_counter_update.supp_name = '$suplName' 
    AND prj_quotation_counter_update.material_id = '$materialId';
";
    $get_res = mysqli_query($con, $query);
    
    if ($get_res && mysqli_num_rows($get_res) > 0) {
        // Get the material name using a separate query
        $getmt = mysqli_query($con, "SELECT material_name FROM prj_material WHERE id='$materialId'");
        $materialData = mysqli_fetch_object($getmt);
        
        // CSS styling for the table
        ?>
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
                <th>Serial No</th> <!-- Add Serial No column -->
                <th>Supplier Name</th>
                <th>Material Name</th>
                <th>Supplier Rate</th>
                <th>Negotiation Rate</th>
                <th>Creation Date</th>
            </tr>

            <?php
            // Initialize serial number
            $serialNo = 1;
            
            // Fetch all records and display them
            while ($fetchml = mysqli_fetch_object($get_res)) {
                ?>
                <tr>
                    <td><?php echo $serialNo; ?></td> <!-- Display serial number -->
                    <td><?php echo $fetchml->getsup; ?></td>
                    <td><?php echo $materialData->material_name; ?></td>
                    <td><?php echo $fetchml->customer_rate; ?></td>
                    <td><?php echo $fetchml->user_rate; ?></td>
                    <td><?php echo $fetchml->created_on; ?></td>
                </tr>
                <?php
                $serialNo++; // Increment the serial number
            }
            ?>
        </table>
        <?php
    } else {
        echo 'No Negotiation Details found for the given Supplier.';
    }
} else {
    echo 'Invalid request!';
}
?>
