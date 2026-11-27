<?php 
  require_once('../../../../config.php');
  require_once('../../../../auth.php'); 
  include_once('../../../../approvalmatrixfunction.php'); /// dynamic approval 
?>
<?php
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $menuid = $_POST['menuid'];
  $i =0;
  
  $total_aprv_stage = getTotalapprovalstage($con,$menuid);  // Get Total Approval Stage

  $all_clint_arr = array();
  $all_clint_arr1 = array();
  $emparray = array();
  if ( $_POST['tab_type']=='all_request' )///all
  {
    $result = mysqli_query($con,"SELECT reco_clnt.*,reco_clnt.id AS primryid, reco_clnt.created_by AS created_by_id, fin_cusmr.*, prj.pname, subprj.spname FROM resco_add_client AS reco_clnt 
      LEFT JOIN fin_customers AS fin_cusmr ON reco_clnt.client_id = fin_cusmr.id 
      LEFT JOIN prj_project AS prj ON  reco_clnt.prj_id= prj.id
      LEFT JOIN prj_subproject AS subprj ON  reco_clnt.subprj_id= subprj.id WHERE reco_clnt.status='1' ORDER BY reco_clnt.`id` DESC"); 
  
    // $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,x.id as zid,w.*,w.id as wid,u.* from prj_project x,prj_order y,prj_order_details z,prj_subproject w,fin_customers u WHERE x.id = y.project_name AND y.unique_id = z.unique_id AND z.sp_name = w.id AND y.client_name = u.id AND x.ptype = 'RESCO' ");

    $result1 = mysqli_query($con,"SELECT pr_ord.*, pr_ord_dtl.sp_name, prj.*, prj.id AS prj_id, subprj.id AS subprj_id, subprj.spname, fin_cusmr.companynm FROM `prj_order` pr_ord 
      INNER JOIN `prj_order_details` pr_ord_dtl ON pr_ord.unique_id=pr_ord_dtl.unique_id 
      INNER JOIN `prj_project` prj ON pr_ord.project_name = prj.id 
      INNER JOIN `prj_subproject` subprj ON pr_ord_dtl.sp_name=subprj.id
      INNER JOIN `fin_customers` fin_cusmr ON pr_ord.client_name = fin_cusmr.id WHERE prj.ptype ='RESCO'");
  }
  if ( $_POST['tab_type']=='my_pending' ) /// pending
  { 
    
    //$total =  gettotal_pendingcount($con,'resco_add_client','apval_status','currentapprovalstage',$menuid,$_SESSION['ERP_SESS_ID']);
    $total =  gettotal_pendingcount($con,'resco_add_client','apval_status','currentapprovalstage',$menuid,$_SESSION['ERP_SESS_ID'],'','','','subprj_id');
    if($total[0]>0)
    {
     
        $peding_stg = " AND `currentapprovalstage`= '$total[1]' AND (`apval_status`= '0' OR `apval_status`= '2') ".$total[2];
      $result = mysqli_query($con,"SELECT reco_clnt.*,reco_clnt.id AS primryid, reco_clnt.created_by AS created_by_id, fin_cusmr.*, prj.pname, subprj.spname FROM resco_add_client AS reco_clnt 
      LEFT JOIN fin_customers AS fin_cusmr ON reco_clnt.client_id = fin_cusmr.id 
      LEFT JOIN prj_project AS prj ON  reco_clnt.prj_id= prj.id
      LEFT JOIN prj_subproject AS subprj ON  reco_clnt.subprj_id= subprj.id WHERE reco_clnt.status='1' ".$peding_stg." ORDER BY reco_clnt.`id` DESC");
    }
  }
  if ( $_POST['tab_type']=='my_request' )///my request 
  {
    $result = mysqli_query($con,"SELECT reco_clnt.*,reco_clnt.id AS primryid, reco_clnt.created_by AS created_by_id, fin_cusmr.*, prj.pname, subprj.spname FROM resco_add_client AS reco_clnt 
      LEFT JOIN fin_customers AS fin_cusmr ON reco_clnt.client_id = fin_cusmr.id 
      LEFT JOIN prj_project AS prj ON  reco_clnt.prj_id= prj.id
      LEFT JOIN prj_subproject AS subprj ON  reco_clnt.subprj_id= subprj.id WHERE reco_clnt.status='1' AND reco_clnt.created_by='$sessionid'  ORDER BY reco_clnt.`id` DESC");  
    //$result1 ='';
  }
  if ( $_POST['tab_type']=='approved' )///approval
  {
    $result = mysqli_query($con,"SELECT reco_clnt.*,reco_clnt.id AS primryid, reco_clnt.created_by AS created_by_id, fin_cusmr.*, prj.pname, subprj.spname FROM resco_add_client AS reco_clnt 
      LEFT JOIN fin_customers AS fin_cusmr ON reco_clnt.client_id = fin_cusmr.id 
      LEFT JOIN prj_project AS prj ON  reco_clnt.prj_id= prj.id
      LEFT JOIN prj_subproject AS subprj ON  reco_clnt.subprj_id= subprj.id WHERE reco_clnt.status='1' AND reco_clnt.`apval_status`='1'  ORDER BY reco_clnt.`id` DESC");
    //$result1 ='';  
  }
  

  if($result->num_rows > 0)
  {

    while ($fetch = mysqli_fetch_object($result)) 
    {
      $i++;
      $emp_nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '".$fetch->aproval_by."' "); // employee name 
      $ftch_empnm = mysqli_fetch_object($emp_nm); 
      $emp_fullname = $ftch_empnm->fullname; 

      
      ////////////////////////////////////////////////////////////////////////
      $stage_no = $fetch->currentapprovalstage;  /// current stage 
      $apval_status = $fetch->apval_status; /// approval stage
      $prj_id = $fetch->prj_id; /// project id 
      $subprj_id = $fetch->subprj_id; /// sunproject id
      $created_by = $fetch->created_by_id;

      $dptid= getdeptid($con,$created_by); // get department id 

      /*$array =  payliststatus($con,$menuid,$stage_no,$apval_status);
      $status = $array[0];
      $color = $array[1];*/
      if($apval_status == '0'){
            $status = 'Request Raised';
            $color = 'color:Orange';
        }elseif($apval_status == '2'){
            $status =  getstatus($con,'resco_add_client_apvl','clint_id',$fetch->primryid,'approve_status');
            $color = 'color:blue';
        }else{
            $arrayde =  getstatusdetails($con,'resco_add_client_apvl','clint_id',$fetch->primryid,$apval_status,'approve_status');
            $status = $arrayde[0];
            $color = $arrayde[1];
        }

      if($apval_status == 0 || $apval_status == 2)
      {
        $data =  payliststatuswith($con,$menuid,$stage_no, $apval_status,$prj_id,$subprj_id,$dptid);
        
      }
      else
      {
         $data = $status.' BY '.$emp_fullname;
      }

      //if( ($fetch->created_by == $sessionid) && ($_POST['tab_type']=='my_request') )
      if( $_POST['tab_type']=='my_request' ) 
      {
        $edithtml = ( ($fetch->apval_status=='0' || $fetch->apval_status=='3') ) ? '<a href="client_add.php?id='.$fetch->primryid.'&menu_id='.$menuid.' "><button type="button" class="btn btn-warning mb-1 mr-1"><i class="glyphicon glyphicon-edit"></i> Edit</button></a>' :'';
      }
      else{
        $edithtml ='';
      }

      $all_clint_arr[] = array(
        "slno"=>$i,
        "prj_nm"=>$fetch->pname,
        "sub_prj"=>$fetch->spname,
        "client_nm"=>$fetch->companynm,
        "address"=>$fetch->biladd,
        "gst_in"=>$fetch->gstin,
        "mob_no"=>$fetch->mobileno,
        "mail_id"=>$fetch->cusmail,
        "status"=>'<span style=' . $color . '><b>' . $status . '</b></span>',
        //"pending_wth_status"=>'<b>' . $apval_status . '</b>',
        "pending_wth_status"=>'<span style=' . $color . '><b>' . $data . '</b></span>',
        "action_html"=>'<a href="client_view.php?id='.$fetch->primryid.'&p_id='.$fetch->prj_id.'&client='.$fetch->id.'&menu_id='.$menuid.' "> <button type="button" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i> View</button></a>'.$edithtml,
      );
    }
  }
  if ( $_POST['tab_type']=='all_request' )///all
  {
    if($result1->num_rows > 1)
    {
      while ($fetch1 = mysqli_fetch_object($result1)) 
      {
        
        $i++;
        $pending_wth_status= "<i style=color:green;><b>Approved</b></i>";
        
        $all_clint_arr1[] = array(
          "slno"=>$i,
          "prj_nm"=>$fetch1->pname,
          "sub_prj"=>$fetch1->spname,
          "client_nm"=>$fetch1->companynm,
          "address"=>$fetch1->client_address,
          "gst_in"=>$fetch1->client_gst,
          "mob_no"=>$fetch1->client_contact,
          "mail_id"=>$fetch1->client_mail,
          "status"=>$pending_wth_status,
          "pending_wth_status"=>$pending_wth_status,
          "action_html"=>'<a href="client_view.php?p_id='.$fetch1->prj_id.'&sub_id='.$fetch1->subprj_id.'&menu_id='.$menuid.' "> <button type="button" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i> View</button></a>',
        );
      }
      
    }
  }
  
  if ( $_POST['tab_type']=='all_request' )///all
  {
    $merged_numbers = array_merge($all_clint_arr, $all_clint_arr1);
    //echo json_encode( array_push($all_clint_arr['all'], $all_clint_arr1) );
    //echo json_encode($all_clint_arr );
    echo json_encode($merged_numbers);
  }
  else{
    echo json_encode($all_clint_arr);
  }
  

?>