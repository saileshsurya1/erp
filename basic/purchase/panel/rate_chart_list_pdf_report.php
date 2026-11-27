<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');


    $mpdf = new mPDF('c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L');  // L - landscape, P - portrait

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');
    ob_start();
    ?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">RATE CHART</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th>Material</th>
                                                <th>JANUARY</th>
                                                <th>FEBRUARY</th>
                                                <th>MARCH</th>
                                                 <th>APRIL</th>                                      
                                                <th>MAY</th>
                                                <th>JUNE</th>
                                                <th>JULY</th>
                                                <th>AUGUST</th>
                                                <th>SEPTEMBER</th>
                                                <th>OCTOBER</th>
                                                <th>NOVEMBER</th>
                                                <th>DECEMBER</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $fdt = $_GET['yearpicker'];
            
                
                $mtrl_id = $_GET['mtrl_id'];
                
                $altbsurch = $_GET['search_input_all'];  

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

                        
                        
                        $qry = mysqli_query($con,$query);
                            $i=1;
                            while ($result = mysqli_fetch_object($qry))
                            {
                                
                                

                        ?>
                            <tr>                              
            <td><?php echo $i;?></td>
            <td><?php echo $result->material_name;?></td>
            <?php for($mnt=1; $mnt<13; $mnt++){

      //$test2 = "SELECT  L.`rate`, L.`created_on` FROM(SELECT a.`rate`, z.`created_on` FROM `prj_cs_approval` x JOIN `prj_cs_approval_msg` y ON x.`rfq_no`=y.`rfq_no` JOIN `prj_cs_quotation` z ON z.`quote_no`=y.`quote_no` ON `prj_cs_quotation_material` a ON z.`unique_id`=a.`unique_id` WHERE a.`matid`='$result->matid' AND MONTH(z.`created_on`)='$mnt' AND YEAR(z.`created_on`)='$fdt' AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION SELECT t.`rate`, s.`created_on` FROM `pur_rate_request` s ON `pur_rate_request_materials` t ON s.`unique_id`=t.`unique_id` WHERE s.`no_of_stgs`=s.`current_no_of_stages` AND s.`status`='1' and t.`material_id`='$result->matid' AND MONTH(s.`created_on`)='$mnt' and YEAR(s.`created_on`)='$fdt' ) AS  L ORDER BY L.`created_on` DESC";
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
        a.matid = '$result->matid' 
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
        AND t.material_id = '$result->matid' 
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
      echo '<td>'.$rate.'</td>';
  }?>
            
                           </tr>
                        <?php $i++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;

        text-align: left;
    }
    th {
        background-color: #bce8f1;
    }

</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Rate_chart_report.pdf', 'D');
exit;
?>
