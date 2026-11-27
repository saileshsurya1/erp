<?php 
require_once('../../auth.php');
require_once('../../config.php');
require_once("../../mpdf/mpdf/mpdf.php"); 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
?>
<?php
  $action = $_REQUEST['action'];
  //== Project Details list filter PDF
  if($action == "prj_list"){
    //print_r($_POST); exit;
    $prj_id = $_GET['prj_id'];
    $type = $_GET['type'];
    $org_id = $_GET['org_id'];
    $status = $_GET['status'];
    $formdate = $_GET['formdate'];
    $tdate = $_GET['tdate'];
    $tab_listdata = $_GET['tab_listdata'];
    $search_input_all = $_GET['search_input_all'];
    $menuid = $_GET['menuid'];
    
    $where_con = '';
    $filter_where_con ='';

    if($prj_id!=""){
      $filter_where_con .= " AND (x.pname LIKE '%".$prj_id."%' || x.id LIKE '%".$prj_id."%')";
      //$filter_where_con .= " AND (pname='".$prj_id."' || id='".$prj_id."')";
    }
    if($type !=''){
      $filter_where_con .= " AND x.`ptype`='".$type."'";
    }

    if($org_id !=''){
      $filter_where_con .= " AND x.`ptype_org` ='".$org_id."'";
    }
    
    if($status !=''){
      if($status =='0'){
        $filter_where_con .= " AND x.`status` IN ('0','2')";
      }else{
        $filter_where_con .= " AND x.`status`='".$status."'";
      }
    }  
    if($formdate !='' && $tdate !=''){
      $date = DateTime::createFromFormat('d/m/Y', $formdate);
      $f_date = $date->format('Y-m-d');
      $date1 = DateTime::createFromFormat('d/m/Y', $tdate);
      $t_date = $date1->format('Y-m-d');
     
      $filter_where_con .= " AND date(x.created_on) BETWEEN '".$f_date."' AND '".$t_date."'";  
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
                $filter_where_con .= " AND date(x.created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            // Filter other fields (pname, id, ptype, organisation) if not a date
            $filter_where_con .= " AND (x.pname LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%' || x.ptype LIKE '%" . $search_input_all . "%' || y.organisation LIKE '%" . $search_input_all . "%')";
        }
    }


    
    if($col == "" && $ord == "desc"){
      $order_by = "ORDER BY x.`id` desc";
    }else{
      $order_by = " ORDER BY " .$col ." ". $ord;
    }

    if($tab_listdata =="pending_tab"){

      $where_con .=" WHERE x.`status` IN ('0','2')";

    }else if($tab_listdata=="approval_tab"){

      $where_con .=" WHERE x.`status`='1' ";

    }else if($tab_listdata == "recheck_tab"){

      $where_con .=" WHERE x.`status`='3' AND x.`created_by`='$sessionid' ";

    }else if($tab_listdata =="reject_tab"){

      $where_con .=" WHERE x.`status`='6' ";

    }else{
      $where_con .=" WHERE x.`status` NOT IN ('11') ";
      
    }


    //print_r($arr_mainid);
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
       ob_start();  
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
            <h3><center>Project Details</center></h3>
          </td>
        </tr>
      </table>
      <table class="mb-1">
        <tr class="success border_round border-bottom-2">
          <th width="5%">Sl No.</th>
          <th>Project Name</th>
          <th>Project ID</th>
          <th>Type</th>
          <th>Organization</th>
          <th>Created On</th>
          <th>Status</th>
          <th>Status Details</th>
        </tr>
        <?php
        $i = 0;
        $statement = mysqli_query($con,"SELECT x.*, CASE WHEN x.ptype_org <> '' THEN y.organisation ELSE '' END AS organisation FROM `prj_project` x LEFT JOIN `prj_organisation` y ON x.`ptype_org`=y.id $where_con $filter_where_con ORDER BY x.`id` DESC ");
        if($statement->num_rows > 0){
          while($fetch = $statement->fetch_object()){
            $i++;
            $prj_nm = $fetch->pname;
            $project_id = $fetch->id;
            $prj_type = $fetch->ptype;
            $created_by = $fetch->created_by;
            $status = $fetch->status;
            $stage_no = $fetch->stage_no;
            // organization
            $org_nm = $fetch->organisation; 
            

            $creatn_dt = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

            //- status with
            $histrytable = "prj_project_apvl_histry"; //- history table 
            $history_fornid = "prj_id";
            $maintbl_id = $project_id; // - main table id
            $histry_apvlid = "apvl_id"; //= history table approval by id
            $histry_act_status = 'approve_status'; //= history table where approval status store
            $histry_remrk = "remark"; //history table 

            $deptid = getdeptid($con, $created_by);
            
            $resultapp = mysqli_query($con,"SELECT * FROM `prj_project_apvl_histry` WHERE prj_id='$fetch->id' ORDER BY id DESC LIMIT 1");
            /*if($resultapp->num_rows == '0'){
              if($fetch->status == '1')$data = "Approved";
              if($fetch->status == '1')$color = 'color:Green';
            }else {*/
              if ($status == '0' || $status == '2') {
                $data =  payliststatuswith($con, $menuid, $stage_no, $status, $project_id, '', $deptid, '', $created_by);
                $color = 'color:Orange';
              } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $status, $histry_apvlid);
                if($status == '1')$color = 'color:Green';
                if($status == '3')$color = 'color:blue';
                if($status == '6')$color = 'color:red';
              }
            //}
            //= status
            if($status == '0'){
              $stat = 'Request Raised';
              $color = 'color:Orange';
            }else{
              if($resultapp->num_rows == 0){
                if($status == 1)$stat = "Approved";
                if($status == 1)$color = 'color:Green';
              }else {
                $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
                if($status == 1)$color = 'color:Green';
                if($status == 2)$color = 'color:Orange';
                if($status == 3)$color = 'color:blue';
                if($status == 6)$color = 'color:red';
              }
            }
            ?>
            <tr>
              <td><?php echo $i;?></td>
              <td><?php echo $prj_nm;;?></td>
              <td><?php echo $project_id;?></td>
              <td><?php echo $prj_type;?></td>
              <td><?php echo $org_nm;?></td>
              <td><?php echo $creatn_dt; ?></td>
              <td><span style="<?php echo $color;?>"><b><?php echo $stat;?></b></span></td>
              <td><span style="<?php echo $color;?>"><b><?php echo $data;?></b></span></td>
            </tr>
            <?php
          }
        }else{
          echo'<tr><td colspan="8" class="text_center">No Record Found</td></tr>';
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
    $mpdf->Output("Project_List".date("Y-m-d").".pdf", 'D');

    //out put in browser below output function
    //$mpdf->Output();
    exit;
  }
?>