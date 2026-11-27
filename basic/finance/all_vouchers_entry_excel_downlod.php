<?php
 require_once('../auth.php');
 require_once('../config.php'); 
 require_once('function.php');

  
if (isset($_GET['action'])) {
      if (isset($_GET['action']) && $_GET['action'] === "voucher_entry") {
            $sql = "SELECT * FROM fin_voucher order by updated desc, id desc";
            $result = $con->query($sql);
            $lineData1 = array("Vendor Voucher", "", "", "", "", "", "", "", "", "", "", "");
            $lineData2 = array("S/N", "Invoice No", "Invoice Date", "Invoice Amount", "Vendor Name", "Project Name", "Job Order", "Status");
            $filename = "Vendor_voucher" . time() . ".csv";

            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);


            //=========common report==========
            if ($result->num_rows > 0) {

                  while ($fetchp = $result->fetch_object()) {

                          $vchr_id = $fetchp->id;
                      
                        $que = mysqli_query($con, "SELECT SUM(totl) AS total FROM fin_voucher_details WHERE voucher_id = $vchr_id");    
                        if ($que) {
                            $row = mysqli_fetch_assoc($que);
                            if ($row !== null) {
                                $totl = $row['total'];
                            } 
                        }
                        $refno = $fetchp->refno;
                        $enterby = $fetchp->enterby;
                        $cdt = $fetchp->cdt;
                        $empcode = $fetchp->empcode;
                        $invtype = $fetchp->invtype;
                        $userdt = $fetchp->userdt;
                        $invno = $fetchp->invno;
                        $cinvno = $fetchp->cinvno;
                        $is_cancel = $fetchp->is_cancel;
                        $vendornm = $fetchp->vendornm;
                        $projnm = $fetchp->projnm;
                        $joborder = $fetchp->joborder;
                        $status = $fetchp->status;
                        //$status = $fetchp->chkstat;
                        $uniqid = $fetchp->uniqid;

                        if ($status == 3) {
                              $invno = $cinvno;
                              $stname = "Cancelled";
                        } else if ($status == 0) {
                              $stname = "Raised";
                        } else if ($status == 2) {
                              $stname = "Passed";
                        } else if ($status == 1) {
                              $stname = "Approved";
                        } else if ($status == 4) {
                              $stname = "Recheck Request";
                        }

                        $cdt = date('d-m-Y', strtotime($cdt));
                        $userdt = date('d-m-Y', strtotime($userdt));
                        $projnm = getDtls($con, 'pname', 'prj_project', 'id', $projnm);
                        $projnm = ucwords(strtolower($projnm));
                        $vendor = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $vendornm);
                        $vendor = ucwords(strtolower($vendor));
                        $matt = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE id='$joborder'");
                        while ($rowms = mysqli_fetch_object($matt)) {
                              $jon = $rowms->jon;
                        }
                        $sl++;
                        $lineData4 = array($sl, $invno, $userdt, $totl, $vendor, $projnm, $jon, $stname);
                        fputcsv($file, $lineData4);
                  }
            }
      }
      if (isset($_GET['action']) && $_GET['action'] === "voucher_entry_with_details") {
            $sql = "SELECT * FROM fin_voucher order by updated desc, id desc";
            $result = $con->query($sql);
           
            $lineData1 = array("", "", "", "", "", "All field details Vendor Voucher", "", "", "", "", "", "");
            $lineData2 = array("S/N", "Invoice No", "Invoice Date",  "Vendor Name", "Project Name", "Job Order","Organisation","Entered By","TDS","TDS Percentage (%)","TDSAmount","Total Inv. Amount", "Status");
            $filename = "Vendor_voucher" . time() . ".csv";

            $file = fopen($filename, "w");
            fputcsv($file, $lineData1);
            fputcsv($file, $lineData2);


            //=========common report==========
            if ($result->num_rows > 0) {

                  while ($fetchp = $result->fetch_object()) {

                         $vchr_id = $fetchp->id;
                         $refno = $fetchp->refno;
                         $enterby = $fetchp->enterby;
                         $cdt = $fetchp->cdt;
                         $empcode = $fetchp->empcode;
                         $invtype = $fetchp->invtype;
                         $userdt = $fetchp->userdt;
                         $invno = $fetchp->invno;
                         $cinvno = $fetchp->cinvno;
                         $is_cancel = $fetchp->is_cancel;
                         $vendornm = $fetchp->vendornm;
                         $projnm = $fetchp->projnm;
                         $joborder = $fetchp->joborder;
                         $status = $fetchp->status;
                         $uniqid = $fetchp->uniqid;
                         $istds= $fetchp->is_tds;
                         $que = mysqli_query($con, "SELECT SUM(totl) AS total FROM fin_voucher_details WHERE voucher_id = $vchr_id");    
                         if ($que) {
                             $row = mysqli_fetch_assoc($que);
                             if ($row !== null) {
                                 $totl = $row['total'];
                                 
                             } 
                         }
     
                        if($istds==1){$tds='Yes';}else{$tds='No';}

                        $tprs = $fetchp->tprs; 
                        $trspamnt = $fetchp->trspamnt; 
                        $org = $fetchp->org; 

                        if (!empty($org)) {
                            $query2 = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = $org");
                        
                            if ($query2) {
                                $row2 = mysqli_fetch_assoc($query2); // Corrected the syntax error
                        
                                if ($row2) {
                                     $organisation = $row2['organisation'];
                                
                                }
                            }
                        }



                        if ($status == 3) {
                              $invno = $cinvno;
                              $stname = "Cancelled";
                        } else if ($status == 0) {
                              $stname = "Raised";
                        } else if ($status == 2) {
                              $stname = "Passed";
                        } else if ($status == 1) {
                              $stname = "Approved";
                        } else if ($status == 4) {
                              $stname = "Recheck Request";
                        }

                        $cdt = date('d-m-Y', strtotime($cdt));
                        $userdt = date('d-m-Y', strtotime($userdt));
                        $projnm = getDtls($con, 'pname', 'prj_project', 'id', $projnm);
                        $projnm = ucwords(strtolower($projnm));
                        $vendor = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $vendornm);
                        $vendor = ucwords(strtolower($vendor));
                        $matt = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE id='$joborder'");
                        while ($rowms = mysqli_fetch_object($matt)) {
                              $jon = $rowms->jon;
                        }

                        $sl++;

                        $lineData4 = array($sl,$invno,$userdt,$vendor,$projnm,$jon,$organisation,$enterby,$tds, $tprs,$trspamnt,$totl,$stname);
                        fputcsv($file, $lineData4);
                  }
            }
      }
      //============csv================
      if ($file) {
            fclose($file);
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=" . $filename);
            header("Content-Type: application/csv");
            readfile($filename);
            unlink($filename);
            exit();
      }
      //============csv================
}
