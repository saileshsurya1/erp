<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->user_id) && !empty($data->auth)) {
    $user_id = mysqli_real_escape_string($con, $data->user_id);
    $auth = mysqli_real_escape_string($con, $data->auth);
     $dpr_status = (int) $data->dpr_status;
    $sql1 = "SELECT * FROM mstr_emp WHERE id = '$user_id' AND auth_key = '$auth'";
    $result1 = mysqli_query($con, $sql1);

    if (mysqli_num_rows($result1) > 0) {
        $erpid = $user_id; // Assuming `$erpid` is the user ID
if ($dpr_status == 3) {
        // Query definitions
        $queries = [
            'all' => "SELECT main_dpr.*, main_dpr.id AS xid, main_dpr_problem.*, main_dpr_prblm_dtls.*, 
                        main_dpr_problem.id AS prblmid, main_dpr_problem.status AS sstatus
                      FROM main_dpr
                      LEFT JOIN main_dpr_problem ON main_dpr.id = main_dpr_problem.dpr_id
                      LEFT JOIN main_dpr_prblm_dtls ON main_dpr.id = main_dpr_prblm_dtls.dpr_id
                      WHERE main_dpr.prjproblemss != ''
                      GROUP BY main_dpr.pdate, main_dpr.created_on
                      ORDER BY main_dpr.pdate DESC",

            'my' => "SELECT main_dpr.*, main_dpr.id AS xid, main_dpr_problem.*, main_dpr_prblm_dtls.*, 
                        main_dpr_problem.id AS prblmid, main_dpr_problem.status AS sstatus
                      FROM main_dpr
                      LEFT JOIN main_dpr_problem ON main_dpr.id = main_dpr_problem.dpr_id
                      LEFT JOIN main_dpr_prblm_dtls ON main_dpr.id = main_dpr_prblm_dtls.dpr_id
                      WHERE main_dpr.prjproblemss != '' AND main_dpr_problem.raised_by = '$erpid'
                      GROUP BY main_dpr.pdate, main_dpr.created_on
                      ORDER BY main_dpr.pdate DESC",

            'solved' => "SELECT main_dpr.*, main_dpr.id AS xid, main_dpr_problem.*, main_dpr_prblm_dtls.*, 
                            main_dpr_problem.id AS prblmid, main_dpr_problem.status AS sstatus
                          FROM main_dpr
                          LEFT JOIN main_dpr_problem ON main_dpr.id = main_dpr_problem.dpr_id
                          LEFT JOIN main_dpr_prblm_dtls ON main_dpr.id = main_dpr_prblm_dtls.dpr_id
                          WHERE main_dpr.prjproblemss != '' AND main_dpr_problem.raised_by = '$erpid' 
                                AND (main_dpr_problem.status = '1' OR main_dpr_problem.status = '3')
                          GROUP BY main_dpr.pdate, main_dpr.created_on
                          ORDER BY main_dpr.pdate DESC",

            'pending' => "SELECT main_dpr.*, main_dpr.id AS xid, main_dpr_problem.*, main_dpr_prblm_dtls.*, 
                            main_dpr_problem.id AS prblmid, main_dpr_problem.status AS sstatus
                          FROM main_dpr
                          LEFT JOIN main_dpr_problem ON main_dpr.id = main_dpr_problem.dpr_id
                          LEFT JOIN main_dpr_prblm_dtls ON main_dpr.id = main_dpr_prblm_dtls.dpr_id
                          WHERE main_dpr.prjproblemss != '' AND main_dpr_problem.raised_by = '$erpid' 
                                AND main_dpr_problem.status = '2'
                          GROUP BY main_dpr.pdate, main_dpr.created_on
                          ORDER BY main_dpr.pdate DESC",
        ];
} elseif ($dpr_status == 2) {
    $queries = [
        'all' => "SELECT resco_dpr.*, resco_dpr.rdate AS pdate, resco_dpr.rescoID AS xid, 
                    resco_dpr_problem.*, resco_dpr_prblm_dtls.*, 
                    resco_dpr_problem.id AS prblmid, resco_dpr_problem.status AS sstatus
                 FROM resco_dpr
                 LEFT JOIN resco_dpr_problem ON resco_dpr.rescoID = resco_dpr_problem.dpr_id
                 LEFT JOIN resco_dpr_prblm_dtls ON resco_dpr.rescoID = resco_dpr_prblm_dtls.dpr_id
                 WHERE resco_dpr.prjproblemss != ''
                 GROUP BY resco_dpr.rdate, resco_dpr.created_date
                 ORDER BY resco_dpr.rdate DESC",

        'my' => "SELECT resco_dpr.*, resco_dpr.rdate AS pdate, resco_dpr.rescoID AS xid,
                    resco_dpr_problem.*, resco_dpr_prblm_dtls.*,
                    resco_dpr_problem.id AS prblmid, resco_dpr_problem.status AS sstatus
                 FROM resco_dpr
                 LEFT JOIN resco_dpr_problem ON resco_dpr.rescoID = resco_dpr_problem.dpr_id
                 LEFT JOIN resco_dpr_prblm_dtls ON resco_dpr.rescoID = resco_dpr_prblm_dtls.dpr_id
                 WHERE resco_dpr.prjproblemss != '' AND resco_dpr_problem.raised_by = '$erpid'
                 GROUP BY resco_dpr.rdate, resco_dpr.created_date
                 ORDER BY resco_dpr.rdate DESC",

        'solved' => "SELECT resco_dpr.*, resco_dpr.rdate AS pdate, resco_dpr.rescoID AS xid,
                    resco_dpr_problem.*, resco_dpr_prblm_dtls.*,
                    resco_dpr_problem.id AS prblmid, resco_dpr_problem.status AS sstatus
                 FROM resco_dpr
                 LEFT JOIN resco_dpr_problem ON resco_dpr.rescoID = resco_dpr_problem.dpr_id
                 LEFT JOIN resco_dpr_prblm_dtls ON resco_dpr.rescoID = resco_dpr_prblm_dtls.dpr_id
                 WHERE resco_dpr.prjproblemss != '' AND resco_dpr_problem.raised_by = '$erpid'
                    AND (resco_dpr_problem.status = '1' OR resco_dpr_problem.status = '3')
                 GROUP BY resco_dpr.rdate, resco_dpr.created_date
                 ORDER BY resco_dpr.rdate DESC",

        'pending' => "SELECT resco_dpr.*, resco_dpr.rdate AS pdate, resco_dpr.rescoID AS xid,
                    resco_dpr_problem.*, resco_dpr_prblm_dtls.*,
                    resco_dpr_problem.id AS prblmid, resco_dpr_problem.status AS sstatus
                 FROM resco_dpr
                 LEFT JOIN resco_dpr_problem ON resco_dpr.rescoID = resco_dpr_problem.dpr_id
                 LEFT JOIN resco_dpr_prblm_dtls ON resco_dpr.rescoID = resco_dpr_prblm_dtls.dpr_id
                 WHERE resco_dpr.prjproblemss != '' AND resco_dpr_problem.raised_by = '$erpid'
                    AND resco_dpr_problem.status = '2'
                 GROUP BY resco_dpr.rdate, resco_dpr.created_date
                 ORDER BY resco_dpr.rdate DESC"
    ];
}elseif($dpr_status == 5){

        $queries = [
    'all' => "SELECT coll_dpr.*, 
                     coll_dpr.dpr_date AS pdate, 
                     coll_dpr.id AS xid, 
                     coll_dpr_problem.*, 
                     coll_dpr_prblm_dtls.*, 
                     coll_dpr_problem.id AS prblmid, 
                     coll_dpr_problem.status AS sstatus 
              FROM coll_dpr
              LEFT JOIN coll_dpr_problem ON coll_dpr.id = coll_dpr_problem.dpr_id
              LEFT JOIN coll_dpr_prblm_dtls ON coll_dpr.id = coll_dpr_prblm_dtls.dpr_id
              WHERE coll_dpr.prjproblemss != ''
              GROUP BY coll_dpr.dpr_date, coll_dpr.created_on
              ORDER BY coll_dpr.dpr_date DESC",

    'my' => "SELECT coll_dpr.*, 
                    coll_dpr.dpr_date AS pdate, 
                    coll_dpr.id AS xid, 
                    coll_dpr_problem.*, 
                    coll_dpr_prblm_dtls.*, 
                    coll_dpr_problem.id AS prblmid, 
                    coll_dpr_problem.status AS sstatus 
             FROM coll_dpr
             LEFT JOIN coll_dpr_problem ON coll_dpr.id = coll_dpr_problem.dpr_id
             LEFT JOIN coll_dpr_prblm_dtls ON coll_dpr.id = coll_dpr_prblm_dtls.dpr_id
             WHERE coll_dpr.prjproblemss != '' 
                   AND coll_dpr_problem.raised_by = '$erpid'
             GROUP BY coll_dpr.dpr_date, coll_dpr.created_on
             ORDER BY coll_dpr.dpr_date DESC",

    'solved' => "SELECT coll_dpr.*, 
                        coll_dpr.dpr_date AS pdate, 
                        coll_dpr.id AS xid, 
                        coll_dpr_problem.*, 
                        coll_dpr_prblm_dtls.*, 
                        coll_dpr_problem.id AS prblmid, 
                        coll_dpr_problem.status AS sstatus 
                 FROM coll_dpr
                 LEFT JOIN coll_dpr_problem ON coll_dpr.id = coll_dpr_problem.dpr_id
                 LEFT JOIN coll_dpr_prblm_dtls ON coll_dpr.id = coll_dpr_prblm_dtls.dpr_id
                 WHERE coll_dpr.prjproblemss != '' 
                       AND coll_dpr_problem.raised_by = '$erpid' 
                       AND (coll_dpr_problem.status = '1' OR coll_dpr_problem.status = '3')
                 GROUP BY coll_dpr.dpr_date, coll_dpr.created_on
                 ORDER BY coll_dpr.dpr_date DESC",

    'pending' => "SELECT coll_dpr.*, 
                         coll_dpr.dpr_date AS pdate, 
                         coll_dpr.id AS xid, 
                         coll_dpr_problem.*, 
                         coll_dpr_prblm_dtls.*, 
                         coll_dpr_problem.id AS prblmid, 
                         coll_dpr_problem.status AS sstatus 
                  FROM coll_dpr
                  LEFT JOIN coll_dpr_problem ON coll_dpr.id = coll_dpr_problem.dpr_id
                  LEFT JOIN coll_dpr_prblm_dtls ON coll_dpr.id = coll_dpr_prblm_dtls.dpr_id
                  WHERE coll_dpr.prjproblemss != '' 
                        AND coll_dpr_problem.raised_by = '$erpid' 
                        AND coll_dpr_problem.status = '2'
                  GROUP BY coll_dpr.dpr_date, coll_dpr.created_on
                  ORDER BY coll_dpr.dpr_date DESC"
];

}elseif($dpr_status == 1){
    $queries = [
       'all' => "SELECT additional_dpr.*, additional_dpr.pdate, additional_dpr.id AS xid, 
                 additional_dpr_problem.*, additional_dpr_prblm_dtls.*, 
                 additional_dpr_problem.id AS prblmid, additional_dpr_problem.status AS sstatus 
          FROM additional_dpr 
          LEFT JOIN additional_dpr_problem ON additional_dpr.id = additional_dpr_problem.dpr_id 
          LEFT JOIN additional_dpr_prblm_dtls ON additional_dpr.id = additional_dpr_prblm_dtls.dpr_id 
          WHERE `additional_dpr`.`prjproblemss` != '' 
          GROUP BY additional_dpr.pdate, additional_dpr.created_on 
          ORDER BY additional_dpr.pdate DESC",

'my' => "SELECT additional_dpr.*, additional_dpr.pdate, additional_dpr.id AS xid, 
                additional_dpr_problem.*, additional_dpr_prblm_dtls.*, 
                additional_dpr_problem.id AS prblmid, additional_dpr_problem.status AS sstatus 
         FROM additional_dpr 
         LEFT JOIN additional_dpr_problem ON additional_dpr.id = additional_dpr_problem.dpr_id 
         LEFT JOIN additional_dpr_prblm_dtls ON additional_dpr.id = additional_dpr_prblm_dtls.dpr_id 
         WHERE `additional_dpr`.`prjproblemss` != '' 
           AND additional_dpr_problem.raised_by = '$erpid' 
         GROUP BY additional_dpr.pdate, additional_dpr.created_on 
         ORDER BY additional_dpr.pdate DESC",

'solved' => "SELECT additional_dpr.*, additional_dpr.pdate, additional_dpr.id AS xid, 
                   additional_dpr_problem.*, additional_dpr_prblm_dtls.*, 
                   additional_dpr_problem.id AS prblmid, additional_dpr_problem.status AS sstatus 
            FROM additional_dpr 
            LEFT JOIN additional_dpr_problem ON additional_dpr.id = additional_dpr_problem.dpr_id 
            LEFT JOIN additional_dpr_prblm_dtls ON additional_dpr.id = additional_dpr_prblm_dtls.dpr_id 
            WHERE `additional_dpr`.`prjproblemss` != '' 
              AND additional_dpr_problem.raised_by = '$erpid' 
              AND (additional_dpr_problem.status = '1' OR additional_dpr_problem.status = '3') 
            GROUP BY additional_dpr.pdate, additional_dpr.created_on 
            ORDER BY additional_dpr.pdate DESC",

'pending' => "SELECT additional_dpr.*, additional_dpr.pdate, additional_dpr.id AS xid, 
                    additional_dpr_problem.*, additional_dpr_prblm_dtls.*, 
                    additional_dpr_problem.id AS prblmid, additional_dpr_problem.status AS sstatus 
             FROM additional_dpr 
             LEFT JOIN additional_dpr_problem ON additional_dpr.id = additional_dpr_problem.dpr_id 
             LEFT JOIN additional_dpr_prblm_dtls ON additional_dpr.id = additional_dpr_prblm_dtls.dpr_id 
             WHERE `additional_dpr`.`prjproblemss` != '' 
               AND additional_dpr_problem.raised_by = '$erpid' 
               AND additional_dpr_problem.status = '2' 
             GROUP BY additional_dpr.pdate, additional_dpr.created_on 
             ORDER BY additional_dpr.pdate DESC",

        ];
}elseif($dpr_status == 6){
    $queries = [
          'all' => "SELECT special_case_dpr.*, 
                 special_case_dpr.id AS xid, 
                 special_case_dpr_problem.*, 
                 special_case_dpr_prblm_dtls.*, 
                 special_case_dpr_problem.id AS prblmid, 
                 special_case_dpr_problem.status AS sstatus 
          FROM special_case_dpr 
          LEFT JOIN special_case_dpr_problem ON special_case_dpr.id = special_case_dpr_problem.dpr_id 
          LEFT JOIN special_case_dpr_prblm_dtls ON special_case_dpr.id = special_case_dpr_prblm_dtls.dpr_id 
          WHERE `special_case_dpr`.`prjproblemss` != '' 
          GROUP BY special_case_dpr.pdate, special_case_dpr.created_on 
          ORDER BY special_case_dpr.pdate DESC",

'my' => "SELECT special_case_dpr.*, 
                special_case_dpr.id AS xid, 
                special_case_dpr_problem.*, 
                special_case_dpr_prblm_dtls.*, 
                special_case_dpr_problem.id AS prblmid, 
                special_case_dpr_problem.status AS sstatus 
         FROM special_case_dpr 
         LEFT JOIN special_case_dpr_problem ON special_case_dpr.id = special_case_dpr_problem.dpr_id 
         LEFT JOIN special_case_dpr_prblm_dtls ON special_case_dpr.id = special_case_dpr_prblm_dtls.dpr_id 
         WHERE `special_case_dpr`.`prjproblemss` != '' 
           AND special_case_dpr_problem.raised_by = '$erpid' 
         GROUP BY special_case_dpr.pdate, special_case_dpr.created_on 
         ORDER BY special_case_dpr.pdate DESC",

'solved' => "SELECT special_case_dpr.*, 
                   special_case_dpr.id AS xid, 
                   special_case_dpr_problem.*, 
                   special_case_dpr_prblm_dtls.*, 
                   special_case_dpr_problem.id AS prblmid, 
                   special_case_dpr_problem.status AS sstatus 
            FROM special_case_dpr 
            LEFT JOIN special_case_dpr_problem ON special_case_dpr.id = special_case_dpr_problem.dpr_id 
            LEFT JOIN special_case_dpr_prblm_dtls ON special_case_dpr.id = special_case_dpr_prblm_dtls.dpr_id 
            WHERE `special_case_dpr`.`prjproblemss` != '' 
              AND special_case_dpr_problem.raised_by = '$erpid' 
              AND (special_case_dpr_problem.status = '1' OR special_case_dpr_problem.status = '3') 
            GROUP BY special_case_dpr.pdate, special_case_dpr.created_on 
            ORDER BY special_case_dpr.pdate DESC",

'pending' => "SELECT special_case_dpr.*, 
                    special_case_dpr.id AS xid, 
                    special_case_dpr_problem.*, 
                    special_case_dpr_prblm_dtls.*, 
                    special_case_dpr_problem.id AS prblmid, 
                    special_case_dpr_problem.status AS sstatus 
             FROM special_case_dpr 
             LEFT JOIN special_case_dpr_problem ON special_case_dpr.id = special_case_dpr_problem.dpr_id 
             LEFT JOIN special_case_dpr_prblm_dtls ON special_case_dpr.id = special_case_dpr_prblm_dtls.dpr_id 
             WHERE `special_case_dpr`.`prjproblemss` != '' 
               AND special_case_dpr_problem.raised_by = '$erpid' 
               AND special_case_dpr_problem.status = '2' 
             GROUP BY special_case_dpr.pdate, special_case_dpr.created_on 
             ORDER BY special_case_dpr.pdate DESC",

        ];
 }elseif($dpr_status == 4){
    $queries = [
        'all' => "SELECT 
                    prj_dpr.dpr_date AS pdate,prj_dpr.prjproblems as prjproblemss, 
                    MAX(prj_dpr.id) AS xid, prj_dpr_problem.*,
                    GROUP_CONCAT(prj_dpr_problem.id) AS prblmid, 
                    GROUP_CONCAT(prj_dpr_problem.status) AS sstatus, 
                    GROUP_CONCAT(prj_dpr_cocodinator.co_ordinator_id) AS co_ordinator_id
                FROM prj_dpr 
                LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id 
                LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id 
                LEFT JOIN prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id 
                WHERE prj_dpr.prjproblems != '' 
                GROUP BY prj_dpr.dpr_date, prj_dpr.created_on 
                ORDER BY prj_dpr.dpr_date DESC",

            'my' => "SELECT 
                prj_dpr.dpr_date AS pdate,prj_dpr.prjproblems as prjproblemss, prj_dpr_problem.*, 
                MAX(prj_dpr.id) AS xid, 
                GROUP_CONCAT(prj_dpr_problem.id) AS prblmid, 
                GROUP_CONCAT(prj_dpr_problem.status) AS sstatus, 
                GROUP_CONCAT(prj_dpr_cocodinator.co_ordinator_id) AS co_ordinator_id
            FROM prj_dpr 
            LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id 
            LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id 
            LEFT JOIN prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id 
            WHERE prj_dpr.prjproblems != '' 
            AND prj_dpr_problem.raised_by = '$erpid' 
            GROUP BY prj_dpr.dpr_date, prj_dpr.created_on 
            ORDER BY prj_dpr.dpr_date DESC",

            'solved' => "SELECT 
                prj_dpr.dpr_date AS pdate,prj_dpr.prjproblems as prjproblemss, prj_dpr_problem.*, 
                MAX(prj_dpr.id) AS xid, 
                GROUP_CONCAT(prj_dpr_problem.id) AS prblmid, 
                GROUP_CONCAT(prj_dpr_problem.status) AS sstatus, 
                GROUP_CONCAT(prj_dpr_cocodinator.co_ordinator_id) AS co_ordinator_id
            FROM prj_dpr 
            LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id 
            LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id 
            LEFT JOIN prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id 
            WHERE prj_dpr.prjproblems != '' 
            AND prj_dpr_problem.raised_by = '$erpid' 
            AND (prj_dpr_problem.status = '1' OR prj_dpr_problem.status = '3') 
            GROUP BY prj_dpr.dpr_date, prj_dpr.created_on 
            ORDER BY prj_dpr.dpr_date DESC",

            'pending' => "SELECT 
                prj_dpr.dpr_date AS pdate,prj_dpr.prjproblems as prjproblemss, prj_dpr_problem.*, 
                MAX(prj_dpr.id) AS xid, 
                GROUP_CONCAT(prj_dpr_problem.id) AS prblmid, 
                GROUP_CONCAT(prj_dpr_problem.status) AS sstatus, 
                GROUP_CONCAT(prj_dpr_cocodinator.co_ordinator_id) AS co_ordinator_id
            FROM prj_dpr 
            LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id 
            LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id 
            LEFT JOIN prj_dpr_cocodinator ON prj_dpr.id = prj_dpr_cocodinator.dpr_id 
            WHERE prj_dpr.prjproblems != '' 
            AND prj_dpr_problem.raised_by = '$erpid' 
            AND prj_dpr_problem.status = '2' 
            GROUP BY prj_dpr.dpr_date, prj_dpr.created_on 
            ORDER BY prj_dpr.dpr_date DESC",

        ];
 }
           $results = [];
        foreach ($queries as $key => $query) {
            $result = mysqli_query($con, $query);
             $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
            //  print_r($data);echo'<pre>;
            $dpr_status = isset($data->dpr_status) ? (int) $data->dpr_status : null;

            // Adding raised_by and updated_by fullnames
            foreach ($data as &$row) {
                // Fetch fullname for raised_by
                if (!empty($row['raised_by'])) {
                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='" . $row['raised_by'] . "'");
                    $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                    $row['raised_by_name'] = $fetch_dpr_by ? $fetch_dpr_by->fullname : null;
                } else {
                    $row['raised_by_name'] = null;
                }

                // Fetch fullname for update_by
                if (!empty($row['update_by'])) {
                    $update_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='" . $row['update_by'] . "'");
                    $fetch_update_by = mysqli_fetch_object($update_by);
                    $row['update_by_name'] = $fetch_update_by ? $fetch_update_by->fullname : null;
                } else {
                    $row['update_by_name'] = null;
                }
                // if($dpr_status == 4){
                if (!empty($row['co_ordinator_id'])) {
    // Split the concatenated IDs into an array
    $coordinator_ids = explode(',', $row['co_ordinator_id']);
    
    // Prepare a query to fetch all names in a single query using IN clause
    $ids = implode("','", $coordinator_ids);
    $query = "SELECT fullname FROM `mstr_emp` WHERE id IN ('$ids')";
    $update_by_co = mysqli_query($con, $query);
    
    // Fetch all names and concatenate them
    $names = [];
    while ($fetch_update_by_co = mysqli_fetch_object($update_by_co)) {
        $names[] = $fetch_update_by_co->fullname;
    }
    
    // Join all names into a single string
    $row['co_ordinator_name'] = implode(', ', $names);
} else {
    $row['co_ordinator_name'] = null;
}

              }
            // }

            $results[$key] = [
                'count' => mysqli_num_rows($result),
                'data' => $data,
            ];
        }
        // Response
        $response = [
            'status' => 200,
            'message' => 'Credential matched.',
            'results' => $results,
        ];
    } else {
        http_response_code(401);
        $response = [
            'status' => 401,
            'message' => 'Credential mismatch.',
        ];
    }
} else {
    http_response_code(400);
    $response = [
        'status' => 400,
        'message' => 'Incomplete data.',
    ];
}

echo json_encode($response);
?>
