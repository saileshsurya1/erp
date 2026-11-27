<?php 
include("../../../config.php");

function getMonthName($monthNumber) {
    $months = [
        '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
        '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
        '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
    ];
    
    return $months[$monthNumber] ;
}


function getPreviousMonth($month) {
    if (!is_numeric($month) || $month < 1 || $month > 12) {
        return "Invalid month";
    }
    $dateString = "2024-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-01"; 
    $previousMonth = date("F", strtotime("-1 month", strtotime($dateString)));
    
    return $previousMonth;
}

function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
  {
    $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
     while ($fetchs = mysqli_fetch_object($sqlqry)) 
     {
         $returnfld = $fetchs->$scrchfld;
     }
     return $returnfld;
  }


if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete_attachment') {
    $file = $_POST['file'];
    $payreq_id = $_POST['payreq_id'];

    $filePath = '../uploads/rentpayment/' . $file;

    // Get current attachments from the database
    $query = "SELECT attachments FROM fin_payment_request_rent WHERE payreq_id = '$payreq_id'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $attachments = $row['attachments'];
        // Convert string to array, remove the file, then convert back to string
        $files = explode(',', $attachments);
        $files = array_map('trim', $files); // Trim whitespace
        $updatedFiles = array_filter($files, function($f) use ($file) {
            
            return $f !== $file;
        });

        $newAttachments = implode(',', $updatedFiles);

        // Update the database
        $updateSql = "UPDATE fin_payment_request_rent SET attachments = '$newAttachments' WHERE payreq_id = '$payreq_id'";

        $updateResult = mysqli_query($con, $updateSql);

        if ($updateResult) {
            // Delete the file from the server
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            echo "success";
        } else {
            echo "Database update failed.";
        }
    } else {
        echo "Record not found.";
    }
}

?>
