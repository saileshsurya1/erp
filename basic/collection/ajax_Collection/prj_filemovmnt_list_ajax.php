<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  
  $action = $_REQUEST['action'];
?>
<?php
  if($action=="prj_filemovmnt_list"){
    //print_r($_POST); exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
      if($_POST['page'] > 1)
      {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
      }else{
        $start = 0;
      }
    } else if(isset($_SESSION['pgNum'])){
      if($_POST['start']==0){
        $start = 0;
      }else{
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
      }
    }else{
      $start = 0;
    }

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $prj_id = $_POST['prj_id'];
    $subprj_id = $_POST['subprj_id'];
    $invic_no = $_POST['invic_no'];
    $folowupby = $_POST['folowupby'];
    $folowup_with = $_POST['folowup_with'];
    $rmrk = $_POST['rmrk'];
    $formdate = $_POST['formdate'];
    $tdate = $_POST['tdate'];
    $col = $_POST['col'];
    $ord = $_POST['ord'];
    $where_con = '';
    $where_con1 = '';
    $where_con2 = '';
 
    $output ="";
    $output1 ="";
    $all_data_arr = array();
    if($prj_id!=""){
        $where_con .= " AND y.`project_id`='".$prj_id."'";
    }
    if($subprj_id!=""){
        $where_con .= " AND y.sp_id='".$subprj_id."' ";
    }
    if($invic_no !=''){ 
        $where_con2 .= " AND y.EI_inv_no='".$invic_no."'";
        $where_con1 .= " AND y.inv_no='".$invic_no."'";
    }

    if($folowupby !=''){
        $where_con .= " AND x.created_by='".$folowupby."'";
    }
    if($folowup_with !=''){
        $where_con .= " AND col.jccflowdept='".$folowup_with."'";
    }
    
    if($rmrk !=''){
        $where_con3 .= " AND ((remark LIKE '%".$rmrk."%') || (clear_date LIKE '%".$rmrk."%'))";
    }
    if($formdate !='' && $tdate !=''){
		$date = DateTime::createFromFormat('d/m/Y', $formdate);
		$f_date = $date->format('Y-m-d');
		$date1 = DateTime::createFromFormat('d/m/Y', $tdate);
		$t_date = $date1->format('Y-m-d');

		$where_con4 = " AND y.`EI_invoice_date` BETWEEN '".$f_date."' AND '".$t_date."'";  
		$where_con5 = " AND y.`invoice_date` BETWEEN '".$f_date."' AND '".$t_date."'";  
    }


    if($col == "" && $ord == "desc"){
      $order_by = 'ORDER BY t.`id` desc';
    }else{
      $order_by = " ORDER BY " .$col ." ". $ord;
    }
    
    /*$query = "SELECT x.*,y.EI_inv_no AS all_invno,y.EI_invoice_date AS inv_date,p.pname,s.spname FROM `coll_bill_followup` x 
		INNER JOIN `prj_billprint_ei` y ON x.`bill_approve_id`=y.id
		LEFT JOIN `prj_project` p ON y.`project_id`=p.id
		LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id WHERE x.bill_type='EI'
		UNION
		SELECT x.*,y.inv_no AS all_invno,y.invoice_date AS inv_date,p.pname,s.spname FROM `coll_bill_followup` x 
		INNER JOIN `prj_billprint` y ON `bill_approve_id`=y.id
		LEFT JOIN `prj_project` p ON y.`project_id`=p.id
		LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id WHERE x.bill_type='PI'";*/
	/*$query = "SELECT x.*,y.EI_inv_no AS all_invno,y.EI_invoice_date AS inv_date,p.pname,s.spname,col.jccflowdept,z.mstr_type_value FROM `coll_bill_followup` x 
		INNER JOIN `prj_billprint_ei` y ON x.`bill_approve_id`=y.id
		LEFT JOIN `prj_project` p ON y.`project_id`=p.id
		LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
		LEFT JOIN `coll_jccflowdept` col ON x.`location`=col.id 
        LEFT JOIN `master_type_dtls` z ON (col.jccflowdept=z.id AND z.parent_name='master-jccflowlocation') WHERE x.bill_type='EI'
		UNION
		SELECT x.*,y.inv_no AS all_invno,y.invoice_date AS inv_date,p.pname,s.spname,col.jccflowdept,z.mstr_type_value FROM `coll_bill_followup` x 
		INNER JOIN `prj_billprint` y ON `bill_approve_id`=y.id
		LEFT JOIN `prj_project` p ON y.`project_id`=p.id
		LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
		LEFT JOIN `coll_jccflowdept` col ON x.`location`=col.id
        LEFT JOIN `master_type_dtls` z ON (col.jccflowdept=z.id AND z.parent_name='master-jccflowlocation') WHERE x.bill_type='PI' ";*/

    $query = "SELECT t.* FROM ( 
		    (SELECT x.*,CASE WHEN x.created_by <> '' THEN m.fullname ELSE '' END AS emp_fullname,y.EI_inv_no AS all_invno,y.EI_invoice_date AS inv_date,p.pname,s.spname,col.jccflowdept,z.mstr_type_value FROM `coll_bill_followup` x 
				INNER JOIN `prj_billprint_ei` y ON x.`bill_approve_id`=y.id
				LEFT JOIN `prj_project` p ON y.`project_id`=p.id
				LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
				LEFT JOIN `coll_jccflowdept` col ON x.`location`=col.id 
		        LEFT JOIN `master_type_dtls` z ON (col.jccflowdept=z.id AND z.parent_name='master-jccflowlocation')
		        LEFT JOIN `mstr_emp` m ON x.created_by=m.id WHERE x.bill_type='EI' $where_con $where_con2 $where_con4)
		    UNION
			(SELECT x.*,CASE WHEN x.created_by <> '' THEN m.fullname ELSE '' END AS emp_fullname ,y.inv_no AS all_invno,y.invoice_date AS inv_date,p.pname,s.spname,col.jccflowdept,z.mstr_type_value FROM `coll_bill_followup` x 
			INNER JOIN `prj_billprint` y ON `bill_approve_id`=y.id
			LEFT JOIN `prj_project` p ON y.`project_id`=p.id
			LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
			LEFT JOIN `coll_jccflowdept` col ON x.`location`=col.id
	        LEFT JOIN `master_type_dtls` z ON (col.jccflowdept=z.id AND z.parent_name='master-jccflowlocation') 
	        LEFT JOIN `mstr_emp` m ON x.created_by=m.id WHERE x.bill_type='PI' $where_con $where_con1 $where_con5)
        ) AS t $order_by";

    
    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    //$w = $query . ' LIMIT '.$start.', '.$limit.'';
    
    $statement = mysqli_query($con, $query);
   
    $total_data = $statement->num_rows;

    $statement = mysqli_query($con, $filter_query);
    if($total_data > 0){
        $i= $start + 1;
        $all_total_num = $total_data;

        while($fetch = $statement->fetch_object()){

            $main_id = $fetch->id;
            $project_nm = $fetch->pname;
            $subproject_nm = $fetch->spname;
            $inv_date = date('d-m-Y',strtotime($fetch->inv_date));
            $all_invno = $fetch->all_invno;
            //- get location 
            $loction = $fetch->mstr_type_value;

            $folowup_on = date('d-m-Y',strtotime($fetch->tdate));
            $followup_status = $fetch->followup_status;
            $bill_type = $fetch->bill_type;
            $arrival_date = $fetch->arrival_date;
            $tdate = $fetch->tdate;
            $emp_fullname = $fetch->emp_fullname;
            
            if($bill_type=="PI"){
              $pi_billprint_sql=mysqli_query($con,"SELECT * FROM prj_billprint WHERE inv_no='$all_invno' AND approve_status='7' AND followup_status='1'");
              if(mysqli_num_rows($pi_billprint_sql)>0){
                $pi_billprint_fetch=mysqli_fetch_object($pi_billprint_sql);
                $billprint_followup_status=$pi_billprint_fetch->followup_status;
                
                $closing_date=$pi_billprint_fetch->followup_comp_date;
                if($closing_date == 0000-00-00){
                  $ei_billprint_dtl_sql=mysqli_query($con,"SELECT * FROM prj_billprint_ei_dtl WHERE PI_inv_no='$all_invno' AND bill_type='PI' LIMIT 0,1");
                  if(mysqli_num_rows($ei_billprint_dtl_sql)>0){
                    $ei_dtl_fetch=mysqli_fetch_object($ei_billprint_dtl_sql);
                    $closing_date_time=$ei_dtl_fetch->created_date;
                    $closing_date = date('Y-m-d',strtotime($closing_date_time));
                  }else{
                    $closing_date="";
                  }
                }else{
                  $closing_date=$pi_billprint_fetch->followup_comp_date;
                }
              }else{
                $closing_date="";
              }
            }else{
              $ei_billprint_sql=mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE EI_inv_no='$all_invno' AND approve_status='7',AND followup_status='1'");
              if(mysqli_num_rows($ei_billprint_sql)>0){
                $ei_billprint_fetch=mysqli_fetch_object($ei_billprint_sql);
                $billprint_followup_status=$pi_billprint_fetch->followup_status;
                $closing_date=$pi_billprint_fetch->followup_comp_date;
              }else{
                $closing_date="";
              }
            }
            
            $y = "SELECT * FROM `coll_bill_followup_clear` WHERE followup_id='$main_id'";
            
            $get_folowclr = mysqli_query($con, "SELECT * FROM `coll_bill_followup_clear` WHERE followup_id='$main_id' $where_con3");
            $num = mysqli_num_rows($get_folowclr);
            //$all_total_num = $all_total_num + $num;
            if($num>0){
            	$ml = 0;

                while($ftch_folowclr = mysqli_fetch_object($get_folowclr)){
                	$ml++;

                	//- Schedule date and clear date 
                	if($ml == 1){
                		
							
                		if($ftch_folowclr->clear_date =='0000-00-00' || $ftch_folowclr->clear_date==''){
                			$schedul_dt = '';
                			$clear_dt ='';
                			$cleardate ='';
                			$staus = 'No Clear';
                			$class_style = 'badgecancelled';
                            $colr = 'color:red;';
                		}else{
                			//$schedul_dt = $ftch_folowclr->clear_date;
                			$schedul_dt = '';
                			$clear_dt = $ftch_folowclr->clear_date;
                			$cleardate = date('d-m-Y',strtotime($ftch_folowclr->clear_date));
                			$staus = 'Cleared';
                			$class_style = 'badgeapproved';
                			$colr = 'color:#419f0f;';
                		} 
                	}else{
                		if($ftch_folowclr->clear_date =='0000-00-00' || $ftch_folowclr->clear_date==''){
                		    $staus = 'No Clear';
	                		$class_style = 'badgecancelled';
	                		$colr = 'color:red;';
	                		$schedul_dt = date('d-m-Y',strtotime($ftch_folowclr->followup_date));
	                		$clear_dt ='';
                		    $cleardate ='';
                		}else{
                			$clear_dt ='';
                		    $cleardate =date('d-m-Y',strtotime($ftch_folowclr->clear_date));
                			$schedul_dt = '';
                			$staus = 'Clear';
	                		$class_style = 'badgecancelled';
	                		$colr = 'color:#419f0f;';

                		} 
                		/*$schedul_dt = $ftch_folowclr->followup_date;
                		$clear_dt ='';
                		$cleardt =$ftch_folowclr->clear_date;
                		/*$staus = 'No Clear';
                		$class_style = 'badgecancelled';
                		$colr = 'color:red;';*/
                	}
                	//- next follow update
            		if($ftch_folowclr->clear_date =='0000-00-00' || $ftch_folowclr->clear_date==''){
            			$next_followup = date('d-m-Y',strtotime($fetch->next_followup));
            		}else{
            			$next_followup ='';
            		}
            		//-aging
            		if(isset($clear_dt)){ 
						$datetime1 = date_create($arrival_date);
						$datetime2 = date_create($clear_dt);
						$interval = date_diff($datetime1, $datetime2);
						$aging = $interval->format('%a days');
                    }
            		$remark = $ftch_folowclr->remark;
            		$action_taken = $ftch_folowclr->action_taken;
            		if($ml == 1){
						$output .='
						<tr>
							<td rowspan="'.$num.'">'.$i.'</td>
							<td>'.$project_nm.'</td>
							<td>'.$subproject_nm.'</td>
							<td>'.$inv_date.'</td>
							<td>'.$all_invno.'</td>
							<td>'.$bill_type.'</td>
							<td>'.$schedul_dt.'</td>
							<td>'.$folowup_on.'</td>
							<td>'.$next_followup.'</td>
							<td>'.$cleardate.'</td>
							<td>'.$emp_fullname.'</td>
							<td>'.$loction.'</td>
							<td>'.$remark.'</td>
							<td>'.$action_taken.'</td>
							<td>'.$aging.'</td>
              <td>'.$closing_date.'</td>
							<td><span class="'.$class_style.'" style="'.$colr.'">'.$staus.'</span></td>
							
						</tr>';
					}else{
						$output .='
						<tr>
							<td>'.$project_nm.'</td>
							<td>'.$subproject_nm.'</td>
							<td>'.$inv_date.'</td>
							<td>'.$all_invno.'</td>
							<td>'.$bill_type.'</td>
							<td>'.$schedul_dt.'</td>
							<td>'.$folowup_on.'</td>
							<td>'.$next_followup.'</td>
							<td>'.$cleardate.'</td>
							<td>'.$emp_fullname.'</td>
							<td>'.$loction.'</td>
							<td>'.$remark.'</td>
							<td>'.$action_taken.'</td>
							<td>'.$aging.'</td>
              <td>'.$closing_date.'</td>
							<td><span class="'.$class_style.'" style="'.$colr.'">'.$staus.'</span></td>
							
						</tr>';

					}

				}

				$i++;
			}else{
				$schedul_dt ='';
				$cleardate = '';
				//-aging 
				$datetime1 = date_create($arrival_date);
				$datetime2 = date_create($tdate);
				$interval = date_diff($datetime1, $datetime2);
				$aging = $interval->format('%a days');
				$remark ='';
				$action_taken =''; 
				$staus = 'No Clear';
				$colr = 'color:red;';
				$class_style = 'badgecancelled';
				$output .='
					<tr>
						<td>'.$i.'</td>
						<td>'.$project_nm.'</td>
						<td>'.$subproject_nm.'</td>
						<td>'.$inv_date.'</td>
						<td>'.$all_invno.'</td>
						<td>'.$bill_type.'</td>
						<td>'.$schedul_dt.'</td>
						<td>'.$folowup_on.'</td>
						<td>'.date('d-m-Y',strtotime($fetch->next_followup)).'</td>
						<td>'.$cleardate.'</td>
						<td>'.$emp_fullname.'</td>
						<td>'.$loction.'</td>
						<td>'.$remark.'</td>
						<td>'.$action_taken.'</td>
						<td>'.$aging.'</td>
            <td>'.$closing_date.'</td>
						<td><span class="'.$class_style.'" style="'.$colr.'">'.$staus.'</span></td>
					</tr>';
					$i++;
			}
			/*<td>'.$main_id.'</td>
            <td>'.$y.'</td>*/
	        
        }
    }else{
    	$output .='<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
    }             
                                
    
    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    $end = $limit * $page;
    $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
      <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
          <nav>
            <ul class="pagination">';

              $total_links = ceil($total_data/$limit);
              $previous_link = '';
              $next_link = '';
              $page_link = '';

              //echo $total_links;

              if($total_links > 4)
              {
                if($page < 5)
                {
                  for($count = 1; $count <= 5; $count++)
                  {
                      $page_array[] = $count;
                  }
                  $page_array[] = '...';
                  $page_array[] = $total_links;
                }
                else
                {
                  $end_limit = $total_links - 5;
                  if($page > $end_limit)
                  {
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for($count = $end_limit; $count <= $total_links; $count++)
                    {
                      $page_array[] = $count;
                    }
                  }else{
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for($count = $page - 1; $count <= $page + 1; $count++)
                    {
                      $page_array[] = $count;
                    }
                    $page_array[] = '...';
                    $page_array[] = $total_links;
                  }
                }
              }
              else
              {  
                for($count = 1; $count <= $total_links; $count++)
                {
                  $page_array[] = $count;
                }
              }

              for($count = 0; $count < count($page_array); $count++)
              { 
                if($page == $page_array[$count])
                {
                    $page_link .= '
                    <li class="page-item active">
                      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                    </li>';

                    $previous_id = $page_array[$count] - 1;
                    if($previous_id > 0)
                    {
                        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                    }else{
                        $previous_link = '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Previous</a>
                        </li>
                      ';
                    }
                    $next_id = $page_array[$count] + 1;
                    if($next_id >= $total_links)
                    {
                        $next_link = '
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Next</a>
                        </li>';
                    }
                    else
                    {
                        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                    }
                }else{
                  if($page_array[$count] == '...')
                  {
                    $page_link .= '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">...</a>
                    </li>';
                  }
                  else
                  {
                    $page_link .= '
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                  }
                }  
              }

              $output1 .= $previous_link . $page_link . $next_link;
              $output1 .= '
            </ul>
          </nav>
        </div>
      </div>';

    //$response["tbl"] = $query;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
?>