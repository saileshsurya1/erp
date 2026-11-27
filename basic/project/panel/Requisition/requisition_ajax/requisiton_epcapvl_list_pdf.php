<?php 
ob_start();
require_once('../../../../auth.php');
require_once('../../../../config.php');
require_once("../../../../mpdf/mpdf/mpdf.php"); 
include_once('../../../../approvalmatrixfunction.php'); /// dynamic approval 
?>
<?php
  $action = $_REQUEST['action'];
  
  //== Requisition EPC Details list filter Filter
  if($action == "requisiton_epc_apvllist"){
    //print_r($_GET); exit;

    $mpdf = $mpdf = new mPDF('c',    // mode - default ''
      '',    // format - A4, for example, default ''
      0,     // font size - default 0
      '',    // default font family
      15,    // margin_left
      15,    // margin right
      16,    // margin top
      16,    // margin bottom
      9,     // margin header
      9,     // margin footer
      'P');  // L - landscape, P - portrait

    $mpdf->setFooter('{PAGENO}');    
       

    $sessionid=$_SESSION['ERP_SESS_ID']; 
    
    $org_id = $_GET['org_id'];
    $prj_id = $_GET['prj_id'];
    //$subprj_id = $_GET['subprj_id'];
    $subprj_id = ($_GET['subprj_id']!='null') ? $_GET['subprj_id'] : '';;
    $bil_milestone = $_GET['bil_milestone'];
    $place_id = $_GET['place_id'];
    $status = $_GET['status'];
    $req_no = $_GET['req_no'];
    $formdate = $_GET['formdate'];
    $tdate = $_GET['tdate'];
    $menuid = $_GET['menuid'];
    $tab_listdata = $_GET['tab_listdata'];
    $search_input_all = $_GET['search_input_all'];
    
    $where_con = '';
    $where_data = '';
    $all_prj_arr = array();

    if($org_id !=''){
      $where_con .= " AND x.org_id='".$org_id."'";
    }
    if($prj_id!=""){
      $where_con .= " AND x.`project_name`='".$prj_id."'";
    }
    if($subprj_id!=""){
      $where_con .= " AND x.sp_id='".$subprj_id."' ";
      
    }
    if($bil_milestone !=''){
      $where_con .= " AND x.sub_work='".$bil_milestone."'";
    }

    if($place_id !=''){
      $where_con .= " AND x.placed_by='".$place_id."'";
    }
    if($status !=''){
      if($status =='0'){
        $where_con .= " AND a.approve IN ('0','2')";
      }else{
        $where_con .= " AND a.approve='".$status."'";
      }
      
    }
    if($req_no !=''){
      $where_con .= " AND x.reqno LIKE '%".$req_no."%'";
    }
    if($formdate !='' && $tdate !=''){
      $date = DateTime::createFromFormat('d/m/Y', $formdate);
      $f_date = $date->format('Y-m-d');
      $date1 = DateTime::createFromFormat('d/m/Y', $tdate);
      $t_date = $date1->format('Y-m-d');
     
      $where_con .= " AND x.`req_date` BETWEEN '".$f_date."' AND '".$t_date."'";  
    }
    //- for all search
    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                // Successfully parsed the date
                $search_input_all1 = $date->format('Y-m-d');
                $where_con .= " AND date(x.created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            // Filter other fields (pname, id, ptype, organisation) if not a date
            $where_con .= " AND (y.`pname` LIKE '%" . $search_input_all . "%' || z.`spname` LIKE '%" . $search_input_all . "%' || c.`sub_bms` LIKE '%" . $search_input_all . "%' || c.`alias_name` LIKE '%" . $search_input_all . "%' || m.`fullname` LIKE '%" . $search_input_all . "%' || x.`reqno` LIKE '%" . $search_input_all . "%'|| x.`req_type` LIKE '%" . $search_input_all . "%'|| o.`organisation` LIKE '%" . $search_input_all . "%')";
        }
    }
    //- tab wise 
    if($tab_listdata == "hold_tab"){  

      $where_data .=" AND a.`approve` IN ('4') AND  a.`approved_by`='$sessionid' ";

    }else{
      $where_data .= " AND a.`approve` IN ('0','2') ";
    }

    //echo $where_data; exit();
    //print_r($arr_mainid);
      
    ?>
    <style>
      *{
        margin: 0 !important;
        box-sizing: border-box;
        font-family: sans-serif;
      }
      table {
        font-size: 10px !important;
        font-family: sans-serif;
        vertical-align: top;
        border-collapse: collapse;
        text-align: left;
        width: 100%;
        border: 1px solid #000;
      }
      .bor-0{
        border: unset !important;
      }
      th ,td{
        border: 1px solid #000 ;
        text-align: left;
        padding: 5px;
      }
      .wid-50{width: 50%;}
      .text_center{text-align: center;}
      .border-bottom-2 {
        border-bottom: 1px solid #cbcbcb !important;
      }
      .bg-gray{
        background-color: #ccc !important;
      }
      .mb-1 {
        margin-bottom: 0.25rem!important;
      }
      .border-bottom-0 {
        border-bottom: 0!important;
      }
    </style> 
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <table class="mb-1">
        <tr class="success border_round border-bottom-2">
          <td class="bor-0 wid-50">
            <h3><center>Requisition EPC Approvals</center></h3>
          </td>
        </tr>
      </table>
      <table class="mb-1">
        <tr class="success border_round border-bottom-2">
          <th width="5%">Sl No.</th>
          <th>Req No</th>
          <th>Req Date</th>
          <th>Req Type</th>
          <th>Organisation</th>
          <th>Project Name</th>
          <th>Sub Project</th>
          <th>Billing Milestone</th>
          <th>BMS Amount</th>
          <th>Placed By</th>
          <th>Status</th>
          <th>Status With</th>
          <th>Approval Remark</th>
          <th>Approval Date</th>
        </tr>
        <?php
        $i = 0;
        $query = "SELECT x.`req_type`,x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, x.org_id, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,x.placed_by,m.`fullname`,o.organisation FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m,`prj_organisation` o WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`placed_by` = m.`id` AND x.org_id=o.id AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' $where_data $where_con ORDER BY x.`id` DESC"; 
        
      
        $statement = mysqli_query($con, $query);
        $total_data = $statement->num_rows; 
        if($total_data > 0){
          while($fetchp = $statement->fetch_object()){
            $i++;

            $reqno = $fetchp->reqno;
            $unique_id = $fetchp->unique_id; 
            $req_date= date('d-m-Y',strtotime($fetchp->req_date));
            //- requsiton type
            $req_type = $fetchp->req_type;
            if($req_type == 'Additional')$req_type_view = "<b style='color:red;'>Additional</b>";
            else if($req_type == 'Manually')$req_type_view ="<b style='color:red;'>Loose</b>";
            else $req_type_view =$req_type;

            $prj_nm = $fetchp->pname;
            $sub_prjnm = $fetchp->spname;
            //- orgnization name
            $org_nm = $fetchp->organisation;
            //- billing milstone
            $alias_nm = (($fetchp->alias_name!='') ? '('.$fetchp->alias_name.')' : '');
            $billing_milestone = $fetchp->sub_bms.$alias_nm;
            //- BMS Amount 
            $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$unique_id' AND x.`material_name` = y.`id` AND x.`status`='1'");
            $tftch = mysqli_fetch_object($sql_fetchs);
            $bms_amount = round($tftch->tlvlu, 2);

            $approve = $fetchp->approve; //- approve
            //- Placed By 
            $placed_by = $fetchp->placed_by;
            $place_bynm = $fetchp->fullname;
            //- stage no 
            $stage_no = $fetchp->current_stage;
            //- status with
            $histrytable = "prj_req_aprrove";
            $history_fornid = "prjm_id";
            $maintbl_id = $fetchp->req_id; // - main table id
            $histry_apvlid = "approve_by"; //= history table id
            $histry_act_status = 'status'; //= history table
            $histry_remrk = "approve_status"; //history table
            $stagenocol = "apprvstage_no"; //- history table stage no

            $deptid = getdeptid($con, $placed_by);

            if ($approve == 0 || $approve == 2) {
              $data =  payliststatuswith($con, $menuid, $stage_no, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, '', $placed_by);
              $stg_cl = 'color:#cf8e09';
            } else {
              $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $approve, $histry_apvlid);
              if($approve ==1)$stg_cl = 'color:#419f0f';
              if($approve ==3)$stg_cl = 'color:#a74402';
              if($approve ==4)$stg_cl = 'color:#696cff';
              if($approve ==6)$stg_cl = 'color:#ed063ed6';
            }
            //= status
            if($approve == '0'){
              $stat = 'Request Raised';
              $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
            }else{
              $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
              if($approve ==2)$st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
              if($approve ==6)$st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
              if($approve ==3)$st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
              if($approve ==1)$st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
              if($approve ==4)$st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
            }
            //- approval date approval by 
            $apv_dt_by = mysqli_query($con, "SELECT x.approved_by,x.approval_date, y.fullname FROM `prj_req_approval` x LEFT JOIN `mstr_emp` y ON x.`reqno` = $reqno AND x.`approved_by` = y.`id` WHERE x.`reqno` = $reqno  and `unique_id` ='$unique_id' ");
            $ftch_apvdtby = $apv_dt_by->fetch_object();
            $approval_bynm = $ftch_apvdtby->fullname;
            if($ftch_apvdtby->approval_date ==''){
              if($approve == 0){
                $approval_date = "<b style='color:red;'>Not Approved</b>";
              }else{
                $approval_date = '--';
              }
            }else{
              $approval_date = date('d-m-Y', strtotime($ftch_apvdtby->approval_date));
            }

            //--Approval Remark 
            if($approve == '3'){
              $approval_remark = "This stage is Recheck";
            }else if($approve == '1'){
              $approval_remark = "This stage is Approved";
            }else if($approve == '6'){
              $approval_remark = "This stage is Reject";
            }else if($approve == '4'){
              $approval_remark = "This stage is Hold";
            }else{
              $approval_remark = getapprovalremark($con,$menuid,$histrytable,$maintbl_id,$stage_no,$history_fornid,$stagenocol,$histry_act_status);
            }
            
            //- get total pending  project_id

            $approver =  checkbutton($con, $menuid, $stage_no, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by);

            $approvers_array = explode(",", $approver);
            $cntapprvrs = count($approvers_array);

            if($tab_listdata =="hold_tab"){

              $all_prj_arr[] = array(
                "slno"=>$i,
                "req_numbr"=>$reqno,
                "req_dt"=>$req_date,
                "req_type_view"=>$req_type_view,
                "org_name"=>$org_nm,
                "projct_name"=>$prj_nm,
                "sub_projct_name"=>$sub_prjnm,
                "billing_milestone"=>$billing_milestone,
                "bms_amnt"=>$bms_amount,
                "place_byname"=>$place_bynm,
                "status_all"=>'<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                "approval_remark_1"=>$approval_remark,
                "approval_dt"=>$approval_date,
              );
              $i++;
             

            }else{
              if (in_array($sessionid, $approvers_array)) {

                $all_prj_arr[] = array(
                  "slno"=>$i,
                  "req_numbr"=>$reqno,
                  "req_dt"=>$req_date,
                  "req_type_view"=>$req_type_view,
                  "org_name"=>$org_nm,
                  "projct_name"=>$prj_nm,
                  "sub_projct_name"=>$sub_prjnm,
                  "billing_milestone"=>$billing_milestone,
                  "bms_amnt"=>$bms_amount,
                  "place_byname"=>$place_bynm,
                  /*"status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$stat.'</span>',
                  "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',*/
                  "status_all"=>'<span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span>',
                  "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                  "approval_remark_1"=>$approval_remark,
                  "approval_dt"=>$approval_date,
                );
                $i++;
              }
            }
          }
        }

        $ke = $sl = 0;
        if($total_data > 0){
            foreach ($all_prj_arr as $key => $value) {
              $sl++;  
              ?>   
              <tr>
                <td><?php echo $sl;?></td>
                <td><?php echo $value['req_numbr'];?></td>
                <td><?php echo $value['req_dt'];?></td>
                <td><?php echo $value['req_type_view'];?></td>
                <td><?php echo $value['org_name'];?></td>
                <td><?php echo $value['projct_name'];?></td>
                <td><?php echo $value['sub_projct_name'];?></td>
                <td><?php echo $value['billing_milestone'];?></td>
                <td><?php echo $value['bms_amnt'];?></td>
                <td><?php echo $value['place_byname'];?></td>
                <td><?php echo $value['status_all'];?></td>
                <td><?php echo $value['data_all'];?></td>
                <td><?php echo $value['approval_remark_1'];?></td>
                <td><?php echo $value['approval_dt'];?></td>
                <td><?php echo $value['action_html_all'];?></td>
                  
              </tr>
              <?php 
            }
            if($sl==0){
                $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
            } 
        }else{
          $output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
        }
        ?>
      </table>
      <table>
    </div>
    <?php
    $content = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($content);

    //save the file put which location you need folder/filname
    $mpdf->Output("Requisition_epc_List".date("Y-m-d").".pdf", 'D');

    //out put in browser below output function
    //$mpdf->Output();
    exit;
  }
?>