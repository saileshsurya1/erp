<?php
require_once('../../auth.php');
require_once('../../config.php');

if (isset($_POST['search_term'])) {
    $search_term = mysqli_real_escape_string($con, trim($_POST['search_term']));

    if ($search_term === '') {
        echo json_encode([]);
        exit;
    }

    // Search materials that are NOT deleted (status != 6), ordered by relevance
    $query = "SELECT `id`, `material_name`, `uom`, `code`
              FROM `prj_material`
              WHERE `material_name` LIKE '%$search_term%'
                AND `status` != 6
              ORDER BY
                CASE WHEN `material_name` LIKE '$search_term%' THEN 0 ELSE 1 END,
                `material_name` ASC
              LIMIT 10";

    $result = mysqli_query($con, $query);

    $materials = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $materials[] = [
                'id'            => $row['id'],
                'material_name' => $row['material_name'],
                'uom'           => $row['uom'],
                'code'          => $row['code'],
            ];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($materials);
    exit;
}
