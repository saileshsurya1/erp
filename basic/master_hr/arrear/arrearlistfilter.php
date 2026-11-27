<?php
require_once('../../auth.php');
require_once('../../config.php');
date_default_timezone_set("Asia/Calcutta");
include_once('../../approvalmatrixfunction.php');
if (isset($_POST["intValue"])) {
  //print_r($_POST["fromDate"]);exit; 
    $table      = '';
    $tabId      = $_POST["intValue"];
    $fromDate   = $_POST["fromDate"];
    $toDate     = $_POST["toDate"];
    $arrname    = $_POST["arrname"];
    $arrcname   = $_POST["arrcname"];
    $status     = $_POST['status']; 
    $wherecon="";
    if ($fromDate && $toDate) {
        $date1 = date("Y-m-d", strtotime($fromDate));
        $date2 = date("Y-m-d", strtotime($toDate));
        $wherecon .="  AND DATE(a.created_on) BETWEEN '$date1' AND '$date2' ";
    }
    if ($arrname) {
        $wherecon .=" AND b.mstr_type_value = '".$arrname."' ";
    }
    if ($arrcname) {
     $wherecon .=" AND c.mstr_type_value = '".$arrcname."' ";
    }
    if ($status) {
     $wherecon .=" AND a.status = '".$status."' ";
    }
    if($tabId == 1){
        $result=mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a, master_type_dtls b,master_type_dtls c WHERE a.arrear_id=b.id AND a.arrear_calculation_id=c.id ".$wherecon." ORDER BY `id` DESC");
    }else if($tabId == 2){
        $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a, master_type_dtls b,master_type_dtls c WHERE a.arrear_id=b.id AND a.arrear_calculation_id=c.id AND a.status='0' ".$wherecon." ORDER BY `id` DESC");
    }else if($tabId == 3){
        $result=mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a, master_type_dtls b,master_type_dtls c WHERE a.arrear_id=b.id AND a.arrear_calculation_id=c.id AND a.status='1' ".$wherecon." ORDER BY `id` DESC");
    }else if($tabId == 4){
        $result=mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a, master_type_dtls b,master_type_dtls c WHERE a.arrear_id=b.id AND a.arrear_calculation_id=c.id AND a.status='6' ".$wherecon." ORDER BY `id` DESC");
    }else if($tabId == 5){
        $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a, master_type_dtls b,master_type_dtls c WHERE a.arrear_id=b.id AND a.arrear_calculation_id=c.id AND a.status='3' ".$wherecon." ORDER BY `id` DESC");
    }else if($tabId == 6){
        $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a, master_type_dtls b,master_type_dtls c WHERE a.arrear_id=b.id AND a.arrear_calculation_id=c.id AND a.status='4' ".$wherecon." ORDER BY `id` DESC");
    }
    
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr class="bg-dark">
                <th class="sn px-2">S/N</th>
                <th class="text-center pi px-2">DATE</th>
                <th class="text-center invoicenum px-2">ARREAR NAME</th>
                <th class="text-center rwqno px-2">CALCULATION ON</th>
                <th class="text-center status px-2">STATUS</th>
                <th class="text-center operations px-2">PENDING WITH</th>
                <th class="text-center viewp px-2">OPERATIONS</th>
            </tr>
            </thead><tbody>';
            $i = 1;
            while ($row  = mysqli_fetch_object($result)) {
                $created_on=$row->created_on;
                $created = date('d M Y,h:i A', strtotime($created_on));
//arrear name
                $arrear=$row->arrear_id;
                $empdetailsm = mysqli_query($con, "SELECT y.mstr_type_value,y.id as arr_id FROM `master_type_dtls` y WHERE y.id=$arrear");
                $empdtlsm = mysqli_fetch_object($empdetailsm);
// arrear calculation
                $arrear_c=$row->arrear_calculation_id;
                $empdetailsm = mysqli_query($con, "SELECT y.mstr_type_value,y.id as arrc_id FROM `master_type_dtls` y WHERE y.id=$arrear_c");
                $empdtlsm1 = mysqli_fetch_object($empdetailsm);

//status
                //$table = "hr_arrear_mstr_dtls"; //details table name
                $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
                $refid = $row->id; //parent id of main table
                $refcolmn = "approved_status";
                $stat = $row->status;
                if ($stat == 0) {
                    $status = 'Request Raised';
                    $color = 'color:orange';
                } else if ($stat == 1 || $stat == 2) {
                    $getfield = "remarks"; //to fetch approved by id from details table
                    $status =  getstatus($con, 'hr_arrear_mstr_dtls', $fieldname, $refid, $getfield, $refcolmn);
                    $color = 'color:green';
                }else{
                    $getfield = "approved_status"; //to fetch approved by id from details table
                    $array =  getstatusdetails($con, 'hr_arrear_mstr_dtls', $fieldname, $refid,$stat,$getfield);
                    $status = $array[0];
                    $color = $array[1];
                }


//pending with
                $empid = $row->created_by;
                $url = "master_hr/arrear/arrear_list.php";
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $row->stage_no;
                $stat = $row->status;
                if ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                    $color = 'color:Red';
                } else {
                    $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $row->id, $stat, 'emp_name');
                    $color = 'color:Green';
                }
    $table .='<tr>
             <td>'.$i++.'</td>
             <td>'.$created.'</td>
             <td>'.$empdtlsm->mstr_type_value.'</td>
             <td>'.$empdtlsm1->mstr_type_value.'</td>
             <td>';
                    // $stage_no = $row->stage; 
                    // $stat = $row->status; 
                    //  $url = "hr/arrear/arrear_list.php";
                    // // $url = "master_hr/arrear/arrear_list.php";
                    // $menuid = getMenuById($con,$url); // provide menu id
                    // $array =  payliststatus($con,$menuid,$stage_no,$stat);;
                    // $status = $array[0];
                    // $color = $array[1];
                
    $table .='<b style="'.$color.'">'.$status.'
              </td>
              <td>';
    $table .='<b style="'.$color.'">'. $data.'</td>
             <td class="text-center viewp">
                <a href="arrear_view.php?id='.$row->id.'" class="btn btn-primary btn-xs fw-bolder">View</a>
             </td>
          </tr>';
        }
    $table .='</tbody></table></div></div>';
    echo $table;
}
?>