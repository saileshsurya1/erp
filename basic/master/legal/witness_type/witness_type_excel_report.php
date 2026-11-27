<?php
    $filename = "witness_type_report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    
        $sessionid = $_SESSION['ERP_SESS_ID'];
        if(isset($_GET['query'])){
            $query = $_GET['query'];
        }
        if(isset($_GET['tab'])){
            $tab = $_GET['tab'];
        }
            $file = fopen($filename, "w");
            if(isset($_GET['action'])){
                $lineData = array("Sl No", "Witness Type", "Comment", "Created By", "Created On");

            } else {
                $lineData = array("Sl No", "Witness Type", "Comment", "Created By", "Created On");

            }
            fputcsv($file, $lineData);

            if(isset($_GET['action'])){

                $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
                $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
             
                $searchwitness_type = isset($_GET['searchwitness_type']) ? $_GET['searchwitness_type'] : '';
                $search_comment = isset($_GET['search_comment']) ? $_GET['search_comment'] : '';
            
                $creator = isset($_GET['creator']) ? $_GET['creator'] : '';

                $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';

                if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                    $query .= " AND date(c.`created_on`) BETWEEN '$newfrmDate' AND '$newtoDate'";
                } else if ($newfrmDate !== 'null') {
                    $query .= " AND c.`created_on` LIKE '%$newfrmDate%'";
                } else if ($newtoDate !== 'null') {
                    $query .= " AND c.`created_on` LIKE '%$newtoDate%'";
                }
                
                else if ($searchwitness_type != '') {
                    $query .= " AND c.`witness_type`='$searchwitness_type'";
                }
             
                else if ($creator != '') {
                    $query .= " AND c.`created_by`='$creator'";
                }
 
                else if ($search_input_all != '') {
                        $query .= " AND (c.`id` LIKE '%" . $search_input_all . "%' OR c.`witness_type` LIKE '%" . $search_input_all . "%' OR c.`comment` LIKE '%" . $search_input_all . "%')";
                    }
                
                $sortby = " ORDER BY c.`id` ASC";
                $query .= $sortby;
                // echo $query;exit;
                $result = mysqli_query($con,$query);
            } else {
                $newquery =  $query ." ORDER BY c.`id` ASC";
                $result = mysqli_query($con,$newquery);
            }
            $i=1;
            while ($fetch = mysqli_fetch_object($result))
            {
                $slno = $i;
                 //for data fetching...
                 $empid = $fetch->created_by;
                 $witness_type = $fetch->witness_type;
                 $comment = $fetch->comment;
                 $emp_name = getAllemployeedetails($con, $fetch->created_by, true);
                $created_on = date('d-m-Y h:i:s A', strtotime($fetch->created_on));

                    if(isset($_GET['action'])){
                        $lineData = array($slno, $witness_type, $comment, $emp_name, $created_on);
                    } else {
                        $lineData = array($slno, $witness_type, $comment, $emp_name, $created_on);
                    }
                    fputcsv($file, $lineData);
                    $i++;
                }            
            

    fclose($file);
    readfile($filename);
     // deleting file
    unlink($filename);
    exit();

?>