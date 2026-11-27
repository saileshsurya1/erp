<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
?>
<?php
    $action = $_REQUEST['action'];
    if($action == "filemovmnt_list"){
        $prj_id = $_GET['prj_id'];
        $subprj_id = $_GET['subprj_id'];
        $invic_no = $_GET['invic_no'];
        $folowupby = $_GET['folowupby'];
        $folowup_with = $_GET['folowup_with'];
        $rmrk = $_GET['rmrk'];
        $formdate = $_GET['formdate'];
        $tdate = $_GET['tdate'];
        $col = $_GET['col'];
        $ord = $_GET['ord'];
        $where_con = '';
        $where_con1 = '';
        $where_con2 = '';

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
            ) AS t ORDER BY t.`id` DESC";
        $result = mysqli_query($con, $query);
        $output.=
            '<table border=1>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>Invoice Date</th>
                        <th>Invoice No.</th>
                        <th>Bill Type</th>
                        <th>Schedule Date</th>
                        <th>Followuped On</th>
                        <th>Next Followup</th>
                        <th>Clear Date</th>
                        <th>Followuped By</th>
                        <th>Followup With</th>
                        <th>Remarks</th>
                        <th>Action</th>
                        <th>Ageing</th>
                        <th>Closing Date</th>
                        <th>Status</th>
                    </tr>
                </thead>';
                if($result->num_rows > 0){
                    $i = 1;
                    while($fetch = $result->fetch_object()){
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
                                    $aging = $interval->format('%a');
                                }
                                $remark = $ftch_folowclr->remark;
                                $action_taken = $ftch_folowclr->action_taken;
                              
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
                                $i++;
                            }
                        }else{
                            $schedul_dt ='';
                            $cleardate = '';
                            //-aging 
                            $datetime1 = date_create($arrival_date);
                            $datetime2 = date_create($tdate);
                            $interval = date_diff($datetime1, $datetime2);
                            $aging = $interval->format('%a');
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
                       
                    }
                }
                $output.=
            '</table>';

        header("Content-type: application/octet-stream");
        header("Content-Disposition: attachment; filename=Project_File_Movement.xls");
        header("Pragma: no-cache");
        header("Expires: 0"); 
        echo $header."\n".$output;
    }
?>
