<?php

$filename = "rate_chart.csv";

 header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html"); 

 require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php

$file = fopen($filename,"w");

    $lineData = array("Sl. No.","Material","January","February","March","April","May","June","July","August","September","October","November","December");

    fputcsv($file,$lineData);

//$query = "SELECT * FROM (SELECT a.`matid`, b.`material_name`,z.`created_on` FROM `prj_cs_approval` x JOIN `prj_cs_approval_msg` y ON x.`rfq_no`=y.`rfq_no` JOIN `prj_cs_quotation` z ON z.`quote_no`=y.`quote_no` JOIN `prj_cs_quotation_material` a ON z.`unique_id`=a.`unique_id` JOIN  `prj_material` b ON b.`id` = a.`matid` WHERE  x.`status`='1' AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION  SELECT t.`material_id` as matid, b.`material_name`, s.`created_on` FROM `pur_rate_request` s JOIN `pur_rate_request_materials` t ON s.`unique_id`=t.`unique_id` JOIN `prj_material` b ON  b.`id` = t.`material_id` WHERE s.`no_of_stgs`=s.`current_no_of_stages` AND s.`status`='1' ) AS ts WHERE 1"; 

    

               
                $fdt = $_POST['yearpicker'];
            
                
                $mtrl_id = $_POST['mtrl_id'];
                
                $altbsurch = $_POST['search_input_all'];   
                $query2 = ''; $query3 = '';          
    
                  if($fdt != ''){
                $query2 .= " AND YEAR(z.`created_on`) = '$fdt'";
                $query3 .= " AND YEAR(s.`created_on`) = '$fdt'";
               } 
                
               if($mtrl_id!=''){
          $query2 .= " AND a.`matid`= '$mtrl_id'";
          $query3 .= " AND t.`material_id`= '$mtrl_id'";
        }
          if($altbsurch !=""){
         $query2 .= " AND ( YEAR(z.`created_on`) LIKE '%$altbsurch%' OR b.`material_name` LIKE '%$altbsurch%')";
         $query2 .= " AND ( YEAR(s.`created_on`) LIKE '%$altbsurch%' OR b.`material_name` LIKE '%$altbsurch%')";
      }
         
        $query2 .= " GROUP BY a.`matid`";
        $query3 .= " GROUP BY t.`material_id`";  
        $query = "WITH LatestApprovalMsg AS (
    SELECT rfq_no, MAX(id) AS max_id
    FROM prj_cs_approval_msg
    GROUP BY rfq_no
)
SELECT a.matid, b.material_name, z.created_on
FROM prj_cs_approval x
JOIN LatestApprovalMsg lam ON x.rfq_no = lam.rfq_no
JOIN prj_cs_approval_msg y ON lam.max_id = y.id
JOIN prj_cs_quotation z ON z.quote_no = y.quote_no
JOIN prj_cs_quotation_material a ON z.unique_id = a.unique_id
JOIN prj_material b ON b.id = a.matid
WHERE x.status = '1' " .$query2 ."

UNION ALL

SELECT t.material_id AS matid, b.material_name, s.created_on
FROM pur_rate_request s
JOIN pur_rate_request_materials t ON s.unique_id = t.unique_id
JOIN prj_material b ON b.id = t.material_id
WHERE s.no_of_stgs = s.current_no_of_stages
AND s.status = '1' " .$query3;     
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
        $data = array(
            $i,
            $fetch->material_name,
        );
        for($mnt=1; $mnt<13; $mnt++){

      //$test2 = "SELECT  L.`rate`, L.`created_on` FROM(SELECT a.`rate`, z.`created_on` FROM `prj_cs_approval` x JOIN `prj_cs_approval_msg` y ON x.`rfq_no`=y.`rfq_no` JOIN `prj_cs_quotation` z ON z.`quote_no`=y.`quote_no` ON `prj_cs_quotation_material` a ON z.`unique_id`=a.`unique_id` WHERE a.`matid`='$fetch->matid' AND MONTH(z.`created_on`)='$mnt' AND YEAR(z.`created_on`)='$fdt' AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION SELECT t.`rate`, s.`created_on` FROM `pur_rate_request` s ON `pur_rate_request_materials` t ON s.`unique_id`=t.`unique_id` WHERE s.`no_of_stgs`=s.`current_no_of_stages` AND s.`status`='1' and t.`material_id`='$fetch->matid' AND MONTH(s.`created_on`)='$mnt' and YEAR(s.`created_on`)='$fdt' ) AS  L ORDER BY L.`created_on` DESC";
      $test2 = "SELECT L.rate, L.created_on 
FROM (
    SELECT 
        a.rate, z.created_on 
    FROM 
        prj_cs_approval x 
        JOIN prj_cs_approval_msg y ON x.rfq_no = y.rfq_no 
        JOIN prj_cs_quotation z ON z.quote_no = y.quote_no 
        JOIN prj_cs_quotation_material a ON z.unique_id = a.unique_id 
        JOIN (
            SELECT rfq_no, MAX(id) AS max_id 
            FROM prj_cs_approval_msg 
            GROUP BY rfq_no
        ) AS y_max ON y.rfq_no = y_max.rfq_no AND y.id = y_max.max_id
    WHERE 
        a.matid = '$fetch->matid' 
        AND YEAR(z.created_on) = '$fdt' AND MONTH(z.created_on) = '$mnt'

    UNION ALL

    SELECT 
        t.rate, s.created_on 
    FROM 
        pur_rate_request s 
        JOIN pur_rate_request_materials t ON s.unique_id = t.unique_id 
    WHERE 
        s.no_of_stgs = s.current_no_of_stages 
        AND s.status = '1' 
        AND t.material_id = '$fetch->matid' 
        AND YEAR(s.created_on) = '$fdt' 
        AND MONTH(s.created_on) = '$mnt'
) AS L 
ORDER BY L.created_on DESC";  
        $result2 = mysqli_query($con,$test2);
        if(mysqli_num_rows($result2) > 0){
        $fetchp2=mysqli_fetch_object($result2);
        $rate = $fetchp2->rate;
      }else{
        $rate= '';
      }
      array_push($data, $rate);
  }
        fputcsv($file, $data);  
        $i++;
    }
}

fclose($file); 


// Download

readfile($filename);

// deleting file

unlink($filename);

exit();								



?>