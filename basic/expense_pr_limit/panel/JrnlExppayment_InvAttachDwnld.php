<?php
require_once('../../auth.php');
require_once('../../config.php');

// ini_set('log_errors', 1);
// ini_set('error_log', 'uploads/exp_journal/custom-error.log');

ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);
//======================================================================================
# Module Name: Expense Module
# Page Name: Journal expense invoice attachmetn downlod .php
# About Page: This page is used for Invoice attachment download based on the Month selectiong
# Creation By: Sreedhar Panigrahi
# Creation Date: 2025-01-01
# Modification By: Sreedhar Panigrahi 
# Modification Date: 2025-01-07
# Linked Page(s): 
# Database Tables: exp_journal_entry, exp_journal_expenditure,exp_journal_attachment  etc
//====================================================================================== 
// if (session_id() == "") {
//     session_start();
// }

$action = $_POST['action'];
if ($action == 'HeadWiseDownload') {
    $response = ["success" => false, "message" => "", "downloadUrl" => ""];
    $errorLogs = [];
    try {
        // Validate Parameters
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $createdDateTime = date('Y-m-d H:i:s');

        $HeadId = $_POST['HeadId'] ? $_POST['HeadId'] : null;
        $startdate = $_POST['startdate'] ? $_POST['startdate'] : null;
        $todate = $_POST['todate'] ? $_POST['todate'] : null;

        if (!$HeadId || !$startdate || !$todate) {
            throw new Exception("Missing required parameters.");
        }

        $FullstartDate = date('Y-m-d', strtotime($startdate));
        $Fulltodate = date('Y-m-t', strtotime($todate));

        $downloadBasePath = 'uploads/Exp_journal_Download/';
        $basePath = 'uploads/exp_journal/';

        // Query to fetch employee details
        $sqlchk = mysqli_query($con, "SELECT x.id, x.ref_no, x.dt AS entryDate,x.created_on, x.employee_name, x.total_amount AS TotalAmount, y.id AS expanditureId, y.amount, y.exp_dt, m.fullname  FROM `exp_journal_entry` x INNER JOIN exp_journal_expenditure y ON (x.id = y.journal_id) INNER JOIN mstr_emp m ON (x.employee_name = m.id)  WHERE y.expense_reasons = '$HeadId'  AND x.dt BETWEEN '$FullstartDate' AND '$Fulltodate'  AND x.finl_aprvl = '1'  ORDER BY `x`.`dt` ASC");

        if (!$sqlchk) {
            error_log("SQL Error: " . mysqli_error($con)); // Log SQL errors
            throw new Exception("Database query failed.");
        }


        $totalRows = mysqli_num_rows($sqlchk);
        // error_log("Total rows found: " . $totalRows);

        if ($totalRows === 0) {
            error_log("No data found for the given criteria.");
            throw new Exception("No data found for the given criteria.");
        }

        // Fetch the first row to extract employee details
        $row = mysqli_fetch_object($sqlchk);
        if (!$row) {
            error_log("Failed to fetch the first row for employee details.");
            throw new Exception("No data found for the given criteria.");
        }

        $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype`  where  id='$HeadId' ");
        while ($fthbms = mysqli_fetch_object($getbmsqr)) {
            $subtypenm =  $fthbms->subtypenm;
        }

        $EmployeeName = $row->fullname;

        // Define paths for folder and ZIP file
        $foldernameCreate = $subtypenm . '_' . $FullstartDate . '_' . $Fulltodate;
        $folderPath = $downloadBasePath . $foldernameCreate;
        // error_log("Folder path name --- " . $folderPath);
        $zipFilePath = $folderPath . '.zip';
        // error_log("ZIP File name --- " . $zipFilePath);

        // Check if the ZIP file already exists
        if (file_exists($zipFilePath)) {
            $response['success'] = true;
            $response['message'] = "File is ready for download.";
            $response['downloadUrl'] = SITE_URL . '/basic/expense/panel/' . $zipFilePath;
            echo json_encode($response);
            exit;
        }

        // Create the main folder if it does not exist
        if (!file_exists($folderPath) && !mkdir($folderPath, 0777, true)) {
            error_log("Failed to create directory: " . $folderPath);
            throw new Exception('Failed to create directory: ' . $folderPath);
        }
        // error_log("Root folder created successfully --- $folderPath");

        // Reset query pointer to the start to fetch all rows
        mysqli_data_seek($sqlchk, 0); // Move pointer back to the first row

        // Process the query results
        $processedMonths = [];
        $filePaths = [];
        while ($row = mysqli_fetch_object($sqlchk)) {

            // Extract entry date and process folder creation by month
            $entryDate = $row->entryDate;
            $entryDateMonthYear = date('F-Y', strtotime($entryDate));

            $created_on         = $row->created_on;
            $basePath = (date('Y-m-d', strtotime($created_on)) < '2025-07-30') ? "uploads/exp_journal/" : "../JournalExpense/Uploads/"; // Comment this line if the Journal expense new work is not lived

            // Check if month folder is already created
            if (!in_array($entryDateMonthYear, $processedMonths)) {
                $processedMonths[] = $entryDateMonthYear;
                $monthFolderPath = $folderPath . '/' . $entryDateMonthYear;

                // Create the folder for the month
                if (!file_exists($monthFolderPath)) {
                    if (!mkdir($monthFolderPath, 0777, true)) {
                        error_log("Failed to create directory: $monthFolderPath");
                        throw new Exception("Failed to create directory: $monthFolderPath");
                    }
                }
            }

            // Process files for this record
            $id = $row->id;
            $ref_no = $row->ref_no;
            $exp_dt = $row->exp_dt;
            $amount_Indi = $row->amount;
            $files_new_name = $EmployeeName . ' - ' . $ref_no . ' - (' . $exp_dt . ') - Rs ' . $amount_Indi;  

            // Fetch attachments for this record
            $oldAttachmentsDate = '2023-11-06';
            if ($exp_dt > $oldAttachmentsDate) {
                $sql = mysqli_query($con, "SELECT id, attachment FROM exp_journal_attachment WHERE expenditure_id = '{$row->expanditureId}' AND journal_id = '$id'");
                if (!$sql) {
                    error_log("SQL Error while fetching attachments: " . mysqli_error($con));
                    throw new Exception("Failed to fetch the attachments for journal ID: $id");
                }
            } else {
                $sql = mysqli_query($con, "SELECT id, attachment FROM exp_journal_expenditure WHERE id = '{$row->expanditureId}' AND journal_id = '$id'");
                if (!$sql) {
                    error_log("SQL Error while fetching attachments: " . mysqli_error($con));
                    throw new Exception("Failed to fetch the attachments for journal ID: $id");
                }
            }

            $count = mysqli_num_rows($sql);

            if ($count > 0) {
                $i = 1;
                while ($fileRow = mysqli_fetch_object($sql)) {
                    $attachment = trim($fileRow->attachment ?? '');
                    $sourceFile = $basePath . $attachment;

                    // ✅ Skip blank attachment names immediately
                    if (empty($attachment)) {
                        $errorLogs[] = "File name (Attachment) not present in Database for Record :<b> ($exp_dt - $amount_Indi) </b>";
                        error_log("Skipping blank attachment for journal ID: $id, exp_id: {$row->expanditureId}");
                        $i++;
                        continue;
                    }

                    // ✅ Ensure it's a valid file (not a folder)
                    if (!file_exists($sourceFile) || !is_file($sourceFile)) {
                        $errorLogs[] = "Source File missing or invalid path on server: <b>$sourceFile</b>";
                        error_log("Invalid or missing attachment file: $sourceFile for journal ID: $id");
                        $i++;
                        continue;
                    }

                    // ✅ Define destination file
                    $destinationFile = $monthFolderPath . '/' . basename($sourceFile);

                    // ✅ Copy safely
                    if (!copy($sourceFile, $destinationFile)) {
                        error_log("Failed to copy file: $sourceFile to $destinationFile");
                        throw new Exception("Failed to copy file: $sourceFile");
                    }

                    // ✅ Rename after copy
                    $extension = pathinfo($destinationFile, PATHINFO_EXTENSION);
                    $newFileName = $files_new_name . '.' . $extension;
                    $renamedFile = $monthFolderPath . '/' . $newFileName;

                    if (!rename($destinationFile, $renamedFile)) {
                        error_log("Failed to rename file: $destinationFile to $renamedFile");
                        throw new Exception("Failed to rename file to: $newFileName");
                    }

                    $filePaths[] = $renamedFile;
                    $i++;
                }
            } else {
                $errorLogs[] = "No attachments found for Journal Expense Req.: <b>$ref_no</b>";
            }
        }

        // error_log("Processing completed. Total files created: " . count($filePaths));

        // After processing all rows, log completion and proceed to ZIP creation
        // ZIP file creation logic
        $zip = new ZipArchive();
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            error_log("ZIP Creation Error: Failed to open or create ZIP file.");
            throw new Exception("Failed to create ZIP file.");
        }

        foreach ($filePaths as $filePath) {
            if (file_exists($filePath)) {
                $relativePath = str_replace($folderPath . '/', '', $filePath);
                $zip->addFile($filePath, $relativePath);
                // error_log("Added file to ZIP: $filePath");
            } else {
                error_log("File missing while adding to ZIP: $filePath");
            }
        }

        if (!$zip->close()) {
            error_log("ZIP Creation Error: ZIP file was not created.");
            throw new Exception("ZIP file was not created.");
        }

        // error_log("ZIP file created successfully: $zipFilePath");




        $it = new RecursiveDirectoryIterator($folderPath, RecursiveDirectoryIterator::SKIP_DOTS);
        $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $file) {
            $file->isDir() ? rmdir($file) : unlink($file);
        }
        rmdir($folderPath);

        // Return success response
        $response['success'] = true;
        $response['ErrorPrints'] = $errorLogs;
        $response['message'] = "File is ready for download.";
        $response['downloadUrl'] = SITE_URL . '/basic/expense/panel/' . $zipFilePath;
        error_log("Download URL: " . $response['downloadUrl']);
    } catch (Exception $e) {
        error_log("ZIP Creation Error: " . $e->getMessage());
        error_log($e->getTraceAsString());
        $response['message'] = $e->getMessage();
    }

    echo json_encode($response);
} else if ($action == 'InvCreateDownload') {
    $response = ["success" => false, "message" => "", "downloadUrl" => ""];
    $errorLogs = [];
    try {
        // Validate Parameters
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $createdDateTime = date('Y-m-d H:i:s');

        $EmployeeId = $_POST['EmplyeeId'] ? $_POST['EmplyeeId'] : null;
        $startdate = $_POST['startdate'] ? $_POST['startdate'] : null;
        $todate = $_POST['todate'] ? $_POST['todate'] : null;

        if (!$EmployeeId || !$startdate || !$todate) {
            throw new Exception("Missing required parameters.");
        }

        $FullstartDate = date('Y-m-d', strtotime($startdate));
        $Fulltodate = date('Y-m-t', strtotime($todate));

        $downloadBasePath = 'uploads/Exp_journal_Download/';
        $basePath = 'uploads/exp_journal/';

        // Query to fetch employee details
        $sqlchk = mysqli_query($con, "SELECT x.id, x.ref_no, x.dt AS entryDate, x.created_on, x.employee_name, x.total_amount AS TotalAmount, y.id AS expanditureId, y.amount, y.exp_dt, m.fullname  FROM `exp_journal_entry` x INNER JOIN exp_journal_expenditure y ON (x.id = y.journal_id) INNER JOIN mstr_emp m ON (x.employee_name = m.id)  WHERE x.employee_name = '$EmployeeId'  AND x.dt BETWEEN '$FullstartDate' AND '$Fulltodate'  AND x.finl_aprvl = '1'  ORDER BY `x`.`dt` ASC");

        if (!$sqlchk) {
            error_log("SQL Error: " . mysqli_error($con)); // Log SQL errors
            throw new Exception("Database query failed.");
        }

        $totalRows = mysqli_num_rows($sqlchk);
        error_log("Total rows found: " . $totalRows);

        if ($totalRows === 0) {
            error_log("No data found for the given criteria.");
            throw new Exception("No data found for the given criteria.");
        }

        // Fetch the first row to extract employee details
        $row = mysqli_fetch_object($sqlchk);
        if (!$row) {
            error_log("Failed to fetch the first row for employee details.");
            throw new Exception("No data found for the given criteria.");
        }

        $EmployeeName = $row->fullname;

        // Define paths for folder and ZIP file
        $foldernameCreate = $EmployeeName . '_' . $FullstartDate . '_' . $Fulltodate;
        $folderPath = $downloadBasePath . $foldernameCreate;
        $zipFilePath = $folderPath . '.zip';


        // Check if the ZIP file already exists
        if (file_exists($zipFilePath)) {
            $response['success'] = true;
            $response['message'] = "File is ready for download.";
            $response['downloadUrl'] = SITE_URL . '/basic/expense/panel/' . $zipFilePath;
            echo json_encode($response);
            exit;
        }

        // Create the main folder if it does not exist
        if (!file_exists($folderPath) && !mkdir($folderPath, 0777, true)) {
            error_log("Failed to create directory: " . $folderPath);
            throw new Exception('Failed to create directory: ' . $folderPath);
        }

        // Reset query pointer to the start to fetch all rows
        mysqli_data_seek($sqlchk, 0); // Move pointer back to the first row

        // Process the query results
        $processedMonths = [];
        $filePaths = [];
        while ($row = mysqli_fetch_object($sqlchk)) {

            // Extract entry date and process folder creation by month
            $entryDate = $row->entryDate;
            $entryDateMonthYear = date('F-Y', strtotime($entryDate));

            $created_on         = $row->created_on;
            $basePath = (date('Y-m-d', strtotime($created_on)) < '2025-07-30') ? "uploads/exp_journal/" : "../JournalExpense/Uploads/"; // Comment this line if the Journal expense new work is not livedF

            // Check if month folder is already created
            if (!in_array($entryDateMonthYear, $processedMonths)) {
                $processedMonths[] = $entryDateMonthYear;
                $monthFolderPath = $folderPath . '/' . $entryDateMonthYear;

                // Create the folder for the month
                if (!file_exists($monthFolderPath)) {
                    if (!mkdir($monthFolderPath, 0777, true)) {
                        error_log("Failed to create directory: $monthFolderPath");
                        throw new Exception("Failed to create directory: $monthFolderPath");
                    }
                }
            }

            // Process files for this record
            $id = $row->id;
            $ref_no = $row->ref_no;
            $exp_dt = $row->exp_dt;
            $amount_Indi = $row->amount;
            $files_new_name = $ref_no . '- ( ' . $exp_dt . ' ) - Rs ' . $amount_Indi;


            // Fetch attachments for this record
            $oldAttachmentsDate = '2023-11-06';
            if ($exp_dt > $oldAttachmentsDate) {
                $sql = mysqli_query($con, "SELECT id, attachment FROM exp_journal_attachment WHERE expenditure_id = '{$row->expanditureId}' AND journal_id = '$id'");
                if (!$sql) {
                    error_log("SQL Error while fetching attachments: " . mysqli_error($con));
                    throw new Exception("Failed to fetch the attachments for journal ID: $id");
                }
            } else {
                $sql = mysqli_query($con, "SELECT id, attachment FROM exp_journal_expenditure WHERE id = '{$row->expanditureId}' AND journal_id = '$id'");
                if (!$sql) {
                    error_log("SQL Error while fetching attachments: " . mysqli_error($con));
                    throw new Exception("Failed to fetch the attachments for journal ID: $id");
                }
            }

            $count = mysqli_num_rows($sql);
            if ($count > 0) {
                $i = 1;
                while ($fileRow = mysqli_fetch_object($sql)) {
                    // error_log("Attachment fetched: " . print_r($fileRow, true)); // Log attachment data
                    $attachment = trim($fileRow->attachment ?? '');
                    $sourceFile = $basePath . $attachment;

                    // ✅ Skip if attachment name is blank or null
                    if (empty($attachment)) {
                        $errorLogs[] = "File name (Attachment) not present in Database for Record :<b> ($exp_dt - $amount_Indi) </b>";
                        error_log("Skipping blank attachment for journal ID: $id, exp_id: {$row->expanditureId}");
                        $i++;
                        continue;
                    }

                    // ✅ Check if the source path is valid and not a directory
                    if (!file_exists($sourceFile) || !is_file($sourceFile)) {
                        $errorLogs[] = "Source file missing or invalid on server: <b>$sourceFile</b>";
                        error_log("Invalid or missing attachment file: $sourceFile for journal ID: $id");
                        $i++;
                        continue;
                    }

                    // ✅ Copy the file safely
                    $destinationFile = $monthFolderPath . '/' . basename($sourceFile);
                    if (!copy($sourceFile, $destinationFile)) {
                        error_log("Failed to copy file: $sourceFile to $destinationFile");
                        throw new Exception("Failed to copy file: $sourceFile");
                    }

                    // ✅ Rename after copy
                    $extension = pathinfo($destinationFile, PATHINFO_EXTENSION);
                    $newFileName = $files_new_name . '.' . $extension;
                    $renamedFile = $monthFolderPath . '/' . $newFileName;

                    if (!rename($destinationFile, $renamedFile)) {
                        error_log("Failed to rename file: $destinationFile to $renamedFile");
                        throw new Exception("Failed to rename file to: $newFileName");
                    }

                    $filePaths[] = $renamedFile;
                    $i++;
                }
            } else {
                $errorLogs[] = "No attachments found for Journal Expense Req.: <b>$ref_no</b>";
            }
        }


        // After processing all rows, log completion and proceed to ZIP creation
        // ZIP file creation logic
        $zip = new ZipArchive();
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            error_log("ZIP Creation Error: Failed to open or create ZIP file.");
            throw new Exception("Failed to create ZIP file.");
        }

        foreach ($filePaths as $filePath) {
            if (file_exists($filePath)) {
                $relativePath = str_replace($folderPath . '/', '', $filePath);
                $zip->addFile($filePath, $relativePath);
                error_log("Added file to ZIP: $filePath");
            } else {
                error_log("File missing while adding to ZIP: $filePath");
            }
        }

        if (!$zip->close()) {
            error_log("ZIP Creation Error: ZIP file was not created.");
            throw new Exception("ZIP file was not created.");
        }

        error_log("ZIP file created successfully: $zipFilePath");

        $it = new RecursiveDirectoryIterator($folderPath, RecursiveDirectoryIterator::SKIP_DOTS);
        $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $file) {
            $file->isDir() ? rmdir($file) : unlink($file);
        }
        rmdir($folderPath);

        // Return success response
        $response['success'] = true;
        $response['ErrorPrints'] = $errorLogs;
        $response['message'] = "File is ready for download.";
        $response['downloadUrl'] = SITE_URL . '/basic/expense/panel/' . $zipFilePath;
        error_log("Download URL: " . $response['downloadUrl']);
    } catch (Exception $e) {
        error_log("ZIP Creation Error: " . $e->getMessage());
        error_log($e->getTraceAsString());
        $response['message'] = $e->getMessage();
    }

    echo json_encode($response);
} else if ($action == 'FolderClearDelet') {

    $response = ["success" => false, "message" => ""];

    try {
        $action = isset($_POST['action']) ? $_POST['action'] : null;
        if ($action === 'FolderClearDelet') {
            $folderPath = 'uploads/Exp_journal_Download/';

            if (!is_dir($folderPath)) {
                throw new Exception("The folder does not exist: $folderPath");
            }

            $fileDeleted = 0;
            $subDirDeleted = 0;

            // Loop through the folder contents
            $files = array_diff(scandir($folderPath), array('.', '..'));
            foreach ($files as $file) {
                $filePath = $folderPath . $file;

                if (is_file($filePath)) {
                    if (unlink($filePath)) {
                        $fileDeleted++;
                    } else {
                        throw new Exception("Failed to delete file: $filePath");
                    }
                } else if (is_dir($filePath)) {
                    if (deleteDirectory($filePath)) {
                        $subDirDeleted++;
                    } else {
                        throw new Exception("Failed to delete subdirectory: $filePath");
                    }
                }
            }

            $response['success'] = true;
            $response['message'] = "Folder cleared successfully. Deleted Files: $fileDeleted, Deleted Subdirectories: $subDirDeleted.";

            if ($fileDeleted == 0 && $subDirDeleted == 0) {
                $response['message'] = "No files or directories were found to delete.";
            }
        } else {
            throw new Exception("Invalid action specified.");
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    } finally {
        echo json_encode($response);
    }
}

function deleteDirectory($dirPath)
{
    if (!is_dir($dirPath)) {
        return false;
    }

    $files = array_diff(scandir($dirPath), array('.', '..'));
    foreach ($files as $file) {
        $filePath = $dirPath . '/' . $file;
        if (is_file($filePath)) {
            if (!unlink($filePath)) {
                return false; // Stop if any file deletion fails
            }
        } else if (is_dir($filePath)) {
            if (!deleteDirectory($filePath)) {
                return false; // Stop if subdirectory deletion fails
            }
        }
    }

    return rmdir($dirPath); // Remove the directory itself
}
