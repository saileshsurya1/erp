<?php 
error_reporting(0);
require_once('../../config.php'); 

// Check if 'mid' is set in the POST request
if (isset($_POST['mid'])) {
    $materialId = $_POST['mid'];

    // Query to fetch material name and id based on the subgroup_id
    $query = "
        SELECT *
        FROM prj_material
        WHERE subgroup_id = (
            SELECT subgroup_id 
            FROM prj_material
            WHERE id = $materialId
            AND subgroup_id <> ''
            AND subgroup_id IS NOT NULL
        )
        AND subgroup_id <> ''
        AND subgroup_id IS NOT NULL
    ";

    $get_res = mysqli_query($con, $query);
    
    // Check if query was successful
    if ($get_res && mysqli_num_rows($get_res) > 0) {
        ?>
        <!-- Add CSS for styling the table -->
        <style>
        /* Style the table */
            #get_data { width: 100%; border-collapse: collapse; }
            #get_data td { border: 1px solid #ccc; }
            #get_data th { background-color: #4CAF50; color: white; padding: 10px; }
            #get_data tr { padding: 8px; text-align: center; background-color: #f9f9f9; }
            tr:nth-child(even) { background-color: #f2f2f2; }

            /* Modal styles */
            .modal { display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.4); }
            .modal-content { background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 80%; }
            .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; }
            .close:hover, .close:focus { color: black; text-decoration: none; cursor: pointer; }
            #get_data {
                width: 100%;
                border-collapse: collapse;
                 margin: auto;
                 max-width: 1200px;
            }
            #get_data td {
                border: 1px solid #ccc;
            }
           #get_data th, #get_data td {
                border: 1px solid #ccc;
                padding: 8px;
                text-align: center;
                width: 100px; /* Adjust column width if needed */
            }
            #get_data th {
                background-color: #4CAF50;
                color: white;
            }
            
            #get_data tr:nth-child(even) {
                background-color: #f2f2f2;
            }
            
        </style>

        <table id='get_data'>
            <tr>
                <th >Material Name</th>
                <th >Category</th>
                <th >Subcategory</th>
                <th >Group</th>
                <th >Subgroup</th>
                <th >LPP</th>
                <th >Supplier Name</th>
                <th >LPP  Date</th>
                <th >Project Name </th>
            </tr>
        <?php

        // Loop through the results and display them
        while ($fetchml = mysqli_fetch_object($get_res)) {
            $material_name = $fetchml->material_name;
            $material_id = $fetchml->id;
            $get_cat=mysqli_query($con,"SELECT name FROM prj_category WHERE id='$fetchml->category_id'");
            $get_cate=mysqli_fetch_object($get_cat);
             $get_sucat=mysqli_query($con,"SELECT name FROM prj_subcategory WHERE id='$fetchml->subcategory_id'");
            $get_sucate=mysqli_fetch_object($get_sucat);
             $get_grp=mysqli_query($con,"SELECT name FROM prj_group WHERE id='$fetchml->group_id'");
            $get_grpp=mysqli_fetch_object($get_grp);
            $get_subgrp=mysqli_query($con,"SELECT name FROM prj_subgroup WHERE id='$fetchml->subgroup_id'");
            $get_subgrpp=mysqli_fetch_object($get_subgrp);
            $bgColor = ($materialId == $fetchml->id) ? 'pink' : 'white';
            ?>
            <tr style="background-color: <?php echo $bgColor; ?>;">
               <td><a style="cursor: pointer; color: blue;" onclick="openModal(<?php echo $material_id; ?>)"><?php echo $material_name; ?></a></td>

                <td ><?php  echo $get_cate->name; ?></td>
                <td ><?php  echo $get_sucate->name; ?></td>
                <td ><?php  echo $get_grpp->name; ?></td>
                <td ><?php  echo $get_subgrpp->name; ?></td>
                <td >
                    <?php
                     $m_id = $material_id;

                                 $test2 = "SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' ) as L  ORDER BY L.created_on DESC ";
                                 $result2 = mysqli_query($con, $test2);

                                 $lpp_item = 0;

                                 if ($rw = mysqli_num_rows($result2) > 0) {

                                    $fetchp2 = mysqli_fetch_object($result2);
                                    $yr= $fetchp2->yy;

                                    if ($fetchp2->yy != '') {

                                       


                               $ftqry = mysqli_query($con,"SELECT 
    a.`matid`, 
    a.`rate`, 
    z.`created_on`, 
    CASE 
        WHEN z.`supl_name` REGEXP '^[0-9]+$' THEN ps.`supplier_name` 
        ELSE z.`supl_name`
    END AS getsup,
    z.`prj_id`
FROM 
    `prj_cs_approval` x
JOIN 
    `prj_cs_approval_msg` y ON x.`rfq_no` = y.`rfq_no`
JOIN 
    `prj_cs_quotation` z ON z.`quote_no` = y.`quote_no`
JOIN 
    `prj_cs_quotation_material` a ON z.`unique_id` = a.`unique_id`
LEFT JOIN 
    `pur_supplier` ps ON z.`supl_name` = ps.`id`
WHERE 
    x.`status` = '1' 
    AND a.`matid` = '$m_id' 
    AND y.`id` IN (
        SELECT 
            MAX(`id`) 
        FROM 
            `prj_cs_approval_msg` 
        GROUP BY 
            `rfq_no`
    ) 
    AND YEAR(z.`created_on`) = '$yr'

UNION ALL

SELECT 
    t.`material_id`, 
    t.`rate`, 
    s.`created_on`, 
    CASE 
        WHEN s.`supplier` REGEXP '^[0-9]+$' THEN ps.`supplier_name` 
        ELSE s.`supplier`
    END AS getsup,
    s.`prj_id`
FROM 
    `pur_rate_request` s
JOIN 
    `pur_rate_request_materials` t ON s.`unique_id` = t.`unique_id`
LEFT JOIN 
    `pur_supplier` ps ON s.`supplier` = ps.`id`
WHERE 
    s.`no_of_stgs` = s.`current_no_of_stages` 
    AND t.`material_id` = '$m_id' 
    AND YEAR(s.`created_on`) = '$yr' 
    AND s.`status` = '1';
");


                                       if ($rww = mysqli_num_rows($ftqry) > 0) {



                                          $rt = mysqli_fetch_object($ftqry);

                                          $lpp_item = $rt->rate * $fetchml->qty;

                                          echo $rt->rate ;
                                       }
                                    }
                                 } 
                    ?>
                </td>
                <td ><?php  echo $rt->getsup; ?></td>

                  <td><?php   echo isset($rt->created_on) ? date('d/m/Y h:i A', strtotime($rt->created_on)) : ''; ?></td>
               <td><?php $prjj = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$rt->prj_id);

                                      $prj_ft = mysqli_fetch_object($prjj);



                                      echo $prj_ft->pname;?></td>
            </tr>
            <?php
        }
        ?>
        </table>
       <div id="myModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2>Material Details</h2>
                <div id="modal-content-body">
                    <!-- AJAX-loaded content will go here -->
                </div>
            </div>
        </div>

        <script>
function openModal(materialId) {
    document.getElementById('myModal').style.display = 'block';
    
    // Use AJAX to load material details into the modal
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "fetch_material_details.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.status === 'success') {
                // Build and display the table in the modal
                document.getElementById('modal-content-body').innerHTML = generateTable(response.data);
            } else {
                // Display error message if no data is found
                document.getElementById('modal-content-body').innerHTML = `<p>${response.message}</p>`;
            }
        }
    };
    xhr.send("id=" + materialId);  // Sending 'id' parameter
}

// Function to generate the table HTML from JSON data
function generateTable(data) {
    let table = `
        <table class="table table-striped table-bordered table-hover w-100">
            <thead>
                <tr style="background-color: #49afb9;">
                    <th>Sl. No</th>
                    <th>Material Name</th>
                    <th>Date</th>
                    <th>Price</th>
                    <th>Supplier Name</th>
                    <th>Project Name</th>
                    <th>Approval Type</th>
                </tr>
            </thead>
            <tbody>`;

    data.forEach(row => {
        table += `
            <tr>
                <td>${row.sl_no}</td>
                <td><a href="${row.openurl}" target="_blank">${row.material_name}</a></td>
                <td>${row.date}</td>
                <td>&#8377; ${row.rate}</td>
                <td>${row.supplier_name}</td>
                <td>${row.project_name}</td>
                <td>${row.approval}</td>
            </tr>`;
    });

    table += `</tbody></table>`;
    return table;
}


function closeModal() {
    document.getElementById('myModal').style.display = 'none';
}

// Close modal when user clicks outside
window.onclick = function(event) {
    var modal = document.getElementById('myModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>
        <?php
    } else {
        echo 'No materials found for the given ID.';
    }
} else {
    echo 'Invalid request!';
}
?>
