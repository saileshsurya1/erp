<?php 
$filename = "DO_material_Excel.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php'); 
?>
<?php 
error_reporting(E_ALL);
$file = fopen($filename,"w");
$lineData = ["SL.NO","DO DATE","DO NO","CUSTOMER", "SO NO","FACTORY", "CREATED BY","STATUS","CREATED ON","STAGE","ORGANISATION","CUSTOMER PO","FACTORY CONTACT PERSON","CONTACT PERSON","FACTORY CELL","CELL","EMAIL","EMAIL","SO DATE", "MATERIAL", "HSN", "QUANTITY", "UOM", "DO ISSUE", "QTY PENDING", "QTY APPROVE","DELIVERY SCHEDULE"];
 fputcsv($file,$lineData);

if(isset($_GET['query'])) {

      $sessionid = $_SESSION['ERP_SESS_ID'];
      $pg_type =$_GET["pg_type"];
      $fromDate = $_GET["fromDate"];
      $toDate = $_GET["toDate"];
      $Processed_by = $_GET["Processed_by"];
      $status = $_GET["status"];
      $search_input_all=$_GET["search_input_all"];
      $query =$_GET["query"];
      $do_no = $_GET["do_no"]; 
      $so_no = $_GET["so_no"];
      $customer = $_GET["customer"];
      $factory =$_GET["factory"];
     
        // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
        // exit();

        if ($fromDate != '' && $toDate != '') {
            $query .= " AND DATE(x.created_on) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
        }
        if ($do_no != '') {
            $query .= " AND x.so_no ='" . $do_no . "' ";
        }
        if ($so_no != '') {
            $query .= " AND p.ref_id ='" . $so_no . "' ";
        }
         if ($customer != '') {
            $query .= " AND x.customer_id ='" . $customer . "' ";
        }
         if ($factory != '') {
            $query .= " AND x.factory ='" . $factory . "' ";
        }

        if ($Processed_by != '') {
            $query .= " AND x.created_by ='" . $Processed_by . "' ";
        }
        if ($status != '') {
            $query .= " AND x.`so_status` IN (". $status .") ";
        }

    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;

        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                $search_input_all1 = $date->format('Y-m-d');
                $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $query .= " AND (x.so_no LIKE '%" . $search_input_all . "%' OR fullname LIKE '%" . $search_input_all . "%' OR factory_name LIKE '%" . $search_input_all . "%' OR companynm LIKE '%" . $search_input_all . "%' OR p.ref_id LIKE '%" . $search_input_all . "%')";
        }
    }

      $short_by =" ORDER BY x.id DESC";
     // echo $query .= $short_by; exit();
      $result = mysqli_query($con, $query);
          $i=1;
          $j=1;
           $url = "crmwtp/do_details/approval_do_details.php?lo_type=pending";
           $menuid = getMenuById($con, $url);
          while ($fetch = mysqli_fetch_object($result)) {
            
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->so_status;
            $stage_no = $fetch->stage;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "crmwtp_solist_history";
            $fieldname = "do_id";
            $refid = $fetch->id;
            $refcolmn = "app_status";
            $getfield = "stage_remark";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = '';
            $subproj_id = '';
            $request_amount ='';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;
            //for status...                            
              if ($stat == '0') {
                  $status = 'Raised';
              } else {
                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }
            //for stage...
               if ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                   
                }elseif ($stat == 1) {
                    $fetchchk = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->approved_by'");
                    $upfetch = mysqli_fetch_object($fetchchk);
                    $data = "Approved By $upfetch->fullname";
                   
                } else {
                    $data = statuswithother($con,'crmwtp_solist_history','do_id',$fetch->id, $stat, 'action_by');
                }
           //for data fetching...
            $id =$fetch->id;
            $sql = mysqli_query($con,"SELECT x.*,z.`fullname`,c.`companynm`,c.`cusmail`,y.`shipping_contperson`,y.`shipping_phone`,y.`organisation`,f.`factory_name`,f.`email`,x.`factory_contact`,x.`factory_cell`,y.`ref_id`,y.`po_date` FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details y,crmwtp_factory f WHERE x.`created_by`=z.`id` AND x.`status`='1' AND c.`id`=x.`customer_id` AND x.`customer_id`=y.`customer` and x.`id`='$id' and x.`po_no`=y.`po_no` and x.`factory`=f.`id`");
            $fetch1 = mysqli_fetch_object($sql);
            $splyqr = mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE `id`='$fetch1->organisation'");
            $fthst = mysqli_fetch_object($splyqr);

            $do_date = date('d-m-Y', strtotime($fetch->so_date));;
            $do_no = $fetch->so_no;
            $customer = $fetch->companynm;
            $so_no = $fetch->ref_id;
            $factory = $fetch->factory_name;
            $createdby = $fetch->fullname;
            $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
            $organisation = $fthst->organisation;
            $customer_po = $fetch1->po_no;
            $factory_contact_person = $fetch1->factory_contact;
            $contact_person = $fetch1->shipping_contperson;
            $factory_cell = $fetch1->factory_cell;
            $cell = $fetch1->shipping_phone;
            $email = $fetch1->email;
            $email_secondary = $fetch1->cusmail;
            $so_date = date('d-m-Y', strtotime($fetch1->po_date));
            $delivery_schedule = $fetch1->delivery_schdl;

            
            if ($pg_type == 'pending'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {

                  $po_no=$fetch->po_no;
                  $soid=$fetch->id;
                  $cusid=$fetch->customer_id;
                  $result2 = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv`,s.`so_id` as soid FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m, crmwtp_soitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` AND x.`customer`='$cusid' and s.`so_id`='$soid' ORDER BY x.`id` DESC ");
                  while ($row3 = mysqli_fetch_object($result2)) {
                    $matid=$row3->material_id;
                    $soid=$row3->soid;
                    $sql2 = "SELECT SUM(x.qty_apprv) as total_issue,x.qty_balance FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE x.`po_no`='$po_no' and x.material_id='$matid' and x.so_id='$soid' and y.id=x.so_id  and y.so_status!=6  ";
                    $res2 = mysqli_query($con, $sql2);
                    $row2 = mysqli_fetch_object($res2);
           
                    $sl_no = $i++;
                    $material = $row3->model_name;
                    $hsn = $row3->hsn;
                    $quantity = $row3->qty;
                    $uom = $row3->uom;
                    $do_issue = $row2->total_issue;
                    $qty_pending = $row2->qty_balance;
                    $qty_approve = $row3->qty_apprv;

                  
                    $lineData = array($sl_no, $do_date, $do_no, $customer, $so_no, $factory, $created_by, $status, $created_on, $data, $organisation, $customer_po, $factory_contact_person, $contact_person, $factory_cell, $cell, $email, $email_secondary, $so_date, $material, $hsn, $quantity, $uom, $do_issue, $qty_pending, $qty_approve, $delivery_schedule);

                    fputcsv($file,$lineData);
                  }
                }
              }else{
                  $po_no=$fetch->po_no;
                  $soid=$fetch->id;
                  $cusid=$fetch->customer_id;
                  $result2 = mysqli_query($con,"SELECT x.*,c.*,m.`model_name`,s.`qty_apprv`,s.`so_id` as soid FROM `crmwtp_po_details` x,crmwtp_po_items c,crmwtp_product_details m, crmwtp_soitems s  WHERE  x.`po_no`=s.`po_no` AND x.`status`='1'  AND c.`po_id`=x.`id` AND c.`material_id`=m.`id` and s.`material_id`=m.`id` AND x.`customer`='$cusid' and s.`so_id`='$soid' ORDER BY x.`id` DESC ");
                  while ($row3 = mysqli_fetch_object($result2)) {
                    $matid=$row3->material_id;
                    $soid=$row3->soid;
                    $sql2 = "SELECT SUM(x.qty_apprv) as total_issue,x.qty_balance FROM `crmwtp_soitems` x, crmwtp_solist y  WHERE x.`po_no`='$po_no' and x.material_id='$matid' and x.so_id='$soid' and y.id=x.so_id  and y.so_status!=6  ";
                    $res2 = mysqli_query($con, $sql2);
                    $row2 = mysqli_fetch_object($res2);
           
                    $sl_no = $i++;
                    $material = $row3->model_name;
                    $hsn = $row3->hsn;
                    $quantity = $row3->qty;
                    $uom = $row3->uom;
                    $do_issue = $row2->total_issue;
                    $qty_pending = $row2->qty_balance;
                    $qty_approve = $row3->qty_apprv;

                  
                    $lineData = array($sl_no, $do_date, $do_no, $customer, $so_no, $factory, $created_by, $status, $created_on, $data, $organisation, $customer_po, $factory_contact_person, $contact_person, $factory_cell, $cell, $email, $email_secondary, $so_date, $material, $hsn, $quantity, $uom, $do_issue, $qty_pending, $qty_approve, $delivery_schedule);

                    fputcsv($file,$lineData);
                  }
              }
           }
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>