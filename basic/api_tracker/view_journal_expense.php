<?php
    //Include database connection details
    require_once('../config.php');
    require_once('checkauth.php');   //Auth key check exist or not
    $id=$_POST['id'];
    $response=array();
    $response1=array();
    $response3=array();
    $response4=array();
    $response5=array();
    $response6=array();
    $query = mysqli_query($con,"SELECT x.*, b.`pname` from `exp_journal_entry` x, `prj_project` b WHERE x.`project`=b.`id` AND x.`id`='$id'");
    if(mysqli_num_rows($query) > 0) 
        {   
        $row = mysqli_fetch_object($query);
        $crtd= date('Y-m-d',strtotime($row->created_on)); 
        $sqlqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$row->entered_by'");
        $fetchqwerty=mysqli_fetch_object($sqlqwerty);
        if($row->entered_by_empcode=='0'){ $emp_code = "NA";}else{ $emp_code = $row->entered_by_empcode;}
        $sqlqwerty1=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$row->employee_name'");
        $fetchqwerty1=mysqli_fetch_object($sqlqwerty1);
        if($row->enteredfor_empcode=='0'){ $expanse_emp_code = "NA";}else{ $expanse_emp_code = $row->enteredfor_empcode;}   
        $expfordetail=mysqli_query($con,"SELECT * FROM mstr_emp_type WHERE emp_id='$row->employee_name'");
        $mstrdata=mysqli_fetch_object($expfordetail);
        $emp_type=$mstrdata->emp_type; 
        $prj_co=$mstrdata->prj_co;
        $dept_head=$mstrdata->dept_head;
        if($emp_type=='0'){ $empl_type = "Site Employee"; }else{ $empl_type = "Office Employee"; }
        if($prj_co!=0){
            $sqlqwerty3=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$prj_co'");
            $fetchqwerty3=mysqli_fetch_object($sqlqwerty3);
            $prj_codntr = $fetchqwerty3->fullname;
        }else{
            $prj_codntr = "NA";
        }
        if($dept_head!=0){ 
          $sqlqwerty2=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$dept_head'");
          $fetchqwerty2=mysqli_fetch_object($sqlqwerty2);   

          $dep_head1 =$fetchqwerty2->fullname;

        }else{

          $dep_head1 = "NA";

        } 

        $subprojectid=$row->subproject;

        if($subprojectid==0){ $sub_project = "NA"; } else{

        $sqlsubprojnm=mysqli_query($con,"SELECT spname from `prj_subproject` WHERE id=$subprojectid");

        $fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm); 

        $sub_project = $fetchsubprojnm->spname;

        }

        

        $billmilestoneid=$row->billing_milestone;

        if($billmilestoneid==0){ $bms_id = "NA"; }else{  

        $sqlbill=mysqli_query($con,"SELECT sub_bms from `prj_sub_bms` WHERE id=$billmilestoneid");

        $fetchbillmilestone=mysqli_fetch_object($sqlbill); $bms_id = $fetchbillmilestone->sub_bms;

        }
        if($row->apprvl_stg=='1'){
        $status = 'Pending(Project Coordinator)'; 
        }else if($row->apprvl_stg=='2' && $row->finl_aprvl=='0')
        {
        $status = 'Pending(Department Head)';
        }else if($row->apprvl_stg=='3' && $row->finl_aprvl=='0')
        {
        $status = 'Pending(Commercial Employee)';
        }else if($row->apprvl_stg=='4' && $row->finl_aprvl=='0')
        {
        $status = 'Pending(Commercial Head)';

        }else if($row->apprvl_stg=='5' && $row->finl_aprvl=='0')

        {

        $status = 'Pending(Financial Employee)';

        }else if($row->apprvl_stg=='6' && $row->finl_aprvl=='0')

        {

        $status = 'Pending(Financial Head)';

        }

        else if($row->finl_aprvl=='1'){
        $status = 'Approved';
        }
        $orgisatn=$row->organisation;
        if($orgisatn=='' || $orgisatn==0){
        $org = "NA";
        }else{
        $orgnm=mysqli_query($con,"SELECT * FROM prj_organisation WHERE `status`='1' AND id='$orgisatn'");
        $orgdetl=mysqli_fetch_object($orgnm);
        $org = $orgdetl->organisation;
        } 
        if($row->sht_attch!=''){$attch_url2 = "https://dev-test-erp.co.in/basic/expense/panel/uploads/exp_journal/".$row->sht_attch; $attch_file2 = $row->sht_attch;  }else{

        $attch_url2=""; $attch_file2 = "NA";
       }
        $jrnlid=$row->id;                      
        $expenditure = mysqli_query($con,"SELECT x.*,x.id as expID, y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$jrnlid' AND y.`id`=x.`expense_reasons` ORDER BY x.`id` ");
        while($expendituredata = mysqli_fetch_object($expenditure)) {
        $response7=array();     
        $column=$expendituredata->col_nm;
        if($expendituredata->expense_reasons_subgroup==0 || $expendituredata->lnkwith==''){
        $subrsn='NA';
        $subrsn_id='NA';
        }else{
        $subqry=mysqli_query($con,"SELECT *, $column  from $expendituredata->lnkwith WHERE id='$expendituredata->expense_reasons_subgroup'");
        $submitdt=mysqli_fetch_object($subqry);
        $subrsn=$submitdt->$column;
        $subrsn_id=$submitdt->id;
        }
        if ($expendituredata->attachment!="") {
            $attch_url = "https://dev-test-erp.co.in/basic/expense/panel/uploads/exp_journal/".$expendituredata->attachment;
            $attch_file = $expendituredata->attachment; 
            $attchmentinfo = array("attachment" => $attch_file,"attachment" => $attch_file,"attachmenturl" => $attch_url);
            array_push($response7,$attchmentinfo);
        }else{
            $queryimg = mysqli_query($con,"SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='$jrnlid' AND `expenditure_id`='$expendituredata->expID'");
            $numFields = mysqli_num_rows($queryimg);
            while($fetchimg = mysqli_fetch_array($queryimg)){
                if($fetchimg['attachment']!=''){
                    $attch_url = "https://dev-test-erp.co.in/basic/expense/panel/uploads/exp_journal/".$fetchimg['attachment'];
                    $attch_file = $fetchimg['attachment']; 
                }else{
                    $attch_url=""; $attch_file = "NA";
                }
                $attchmentinfo = array("ImgID" => $fetchimg['id'],"attachment" => $attch_file,"attachment" => $attch_file,"attachmenturl" => $attch_url);
                array_push($response7,$attchmentinfo);
            }
        }
        


        $journal_info = array("ID" => $expendituredata->expID, "ExpDate" => $expendituredata->exp_dt, "ExpResn" => $expendituredata->subtypenm, "ExpResnID" => $expendituredata->id, "ResnSubCatID" => $subrsn_id, "ResnSubCat" =>$subrsn, "Amount" => $expendituredata->amount, "Attachment" =>$response7, "Remark" => utf8_encode($expendituredata->remark));
        array_push($response3,$journal_info);
        }


        $org_expenditure = mysqli_query($con,"SELECT x.*,x.id as expID,y.* FROM exp_journal_expenditure_orginal x ,fin_grouping_subtype y WHERE journal_id='$jrnlid' AND y.`id`=x.`expense_reasons` ORDER BY x.id ");
        while($org_expendituredata = mysqli_fetch_object($org_expenditure)) {
            $response8=array();     
            $org_column=$org_expendituredata->col_nm;
            if($org_expendituredata->expense_reasons_subgroup==0 || $org_expendituredata->lnkwith==''){
                $subrsn1='NA';
                $subrsn_id1='NA';
            }else{
            $subqry1=mysqli_query($con,"SELECT *,$org_column  from $org_expendituredata->lnkwith WHERE id='$org_expendituredata->expense_reasons_subgroup'");                          
            $submitdt1=mysqli_fetch_object($subqry1);
            $subrsn1=$submitdt1->$org_column;
            $subrsn_id1=$submitdt1->id;
           }

            if ($org_expendituredata->attachment!="") {
                $attch_url = "https://dev-test-erp.co.in/basic/expense/panel/uploads/exp_journal/".$org_expendituredata->attachment;
                $attch_file = $org_expendituredata->attachment; 
                $attchmentinfo = array("attachment" => $attch_file,"attachment" => $attch_file,"attachmenturl" => $attch_url);
                array_push($response8,$attchmentinfo);
            }else{
                //echo "SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='$jrnlid' AND `expenditure_id`='$org_expendituredata->expID'";
                $org_queryimg = mysqli_query($con,"SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='$jrnlid' AND `expenditure_id`='$org_expendituredata->expID'");
                while($fetchimg = mysqli_fetch_array($org_queryimg)){

                if($fetchimg['attachment']!=''){
                    $attch_url = "https://dev-test-erp.co.in/basic/expense/panel/uploads/exp_journal/".$fetchimg['attachment'];
                    $attch_file = $fetchimg['attachment']; 
                    $attchmentinfo = array("ImgID" => $fetchimg['id'],"attachment" => $attch_file,"attachment" => $attch_file,"attachmenturl" => $attch_url);
                    array_push($response8,$attchmentinfo);
                }
                // else{
                //     $attch_url=""; $attch_file = "NA";
                // }
                    
                }
            }
           

           if($org_expendituredata->attachment!=''){$attch_url1 = "https://dev-test-erp.co.in/basic/expense/panel/uploads/exp_journal/".$org_expendituredata->attachment; $attch_file1 = $org_expendituredata->attachment;  }else{
            $attch_url1="";$attch_file1 = "NA";
          }
            $init_journal_info = array("InitID" => $org_expendituredata->expID, "ExpDate" => $org_expendituredata->exp_dt, "ExpResn" => $org_expendituredata->subtypenm, "ExpResnID" => $org_expendituredata->id, "ResnSubCatID" => $subrsn_id1, "ResnSubCat" =>$subrsn1, "Amount" => $org_expendituredata->amount, "Attachment" =>$response8, "Remark" => utf8_encode($org_expendituredata->remark));
            array_push($response4,$init_journal_info);
        }  


        $expenditure_total = mysqli_query($con,"SELECT sum(`amount`) as ttalamount from exp_journal_expenditure_orginal WHERE journal_id='$jrnlid' ");
        $expendituredata_total = mysqli_fetch_object($expenditure_total);
        $hstry_details=mysqli_query($con,"SELECT * FROM exp_jrnl_hstry WHERE journal_id='$id'");
        $cnthsty=mysqli_num_rows($hstry_details);
        if($cnthsty!=0){ 
        $hstry_details=mysqli_query($con,"SELECT x.*,y.`fullname` from exp_jrnl_hstry x, mstr_emp y WHERE x.`journal_id`='$id' AND x.`modify_by`=y.`id`");
        while($hstydata=mysqli_fetch_object($hstry_details)){
            $hstry_append=mysqli_query($con,"SELECT x.*,y.* FROM exp_journal_append_hstry x,fin_grouping_subtype y WHERE x.`jid`='$id' AND x.`jrnl_hsty_id`='$hstydata->id' AND  x.`rsn`=y.`id`");
            while($appenddata=mysqli_fetch_object($hstry_append)){
            $column=$appenddata->col_nm;
            if($appenddata->sub_rsn==0){ 
                $sub_category_reason = "NA";
            }else{
                $subqry=mysqli_query($con,"SELECT $column  from $appenddata->lnkwith WHERE id='$appenddata->sub_rsn'");
                $submitdt=mysqli_fetch_object($subqry);  
                $sub_category_reason = $submitdt->$column; 
             }
            $expense_info = array("ExpenseInfo" => $appenddata->subtypenm, "SubCategoryReason" => $sub_category_reason, "Amount" => $appenddata->amnt);
            array_push($response6,$expense_info);   
            }
            $modify_info = array("Designation" => $hstydata->designation, "ModifyBy" =>$hstydata->fullname, "ModifyData" => $response6, "TotalAmount" => $hstydata->total_amount, "ModifyOn" => $hstydata->updt_on);
            array_push($response5,$modify_info);
            $response6 = array();
        }
        $modify_status = "Success";
        }
        else{
            $response5 = [];
            $modify_status = "Failed";
         }                  
    $journal_expense = array("RefNo" => $row->ref_no, "CreatedDate" =>$crtd, "EnterBy" => $fetchqwerty->fullname, "EmpCode" =>$emp_code, "ExpenseFor" => $fetchqwerty1->fullname, "ExpenseForEmpCode" =>$expanse_emp_code, "EmpType" =>$empl_type, "ProjectCoordinator" => $prj_codntr, "DeptHead" => $dep_head1, "ProjectID" => $row->project, "PrjName" => $row->pname, "SubProjectID" => $subprojectid, "SubProject" => $sub_project, "BMSID" => $billmilestoneid, "BMS" => $bms_id, "Status" => $status, "OrgID" => $orgisatn, "Org" => $org, "ExpDate" => $row->dt, "ExpSheet" => $row->shtno, "ExpSheetAttachment" =>$attch_file2, "ExpSheetAttachmentPath" =>$attch_url2, "Msg" => $row->msg, "ExpInfo" => $response3, "InitialExpInfo" => $response4, "TotalAmount" => $row->total_amount, "InitialTotalAmount" => $expendituredata_total->ttalamount, "ModifyStatus" => $modify_status, "ModifyInfo" => $response5);
            array_push($response,$journal_expense);
            $response1['status']='success';
            $response1['journal_data']=$response;
    }
    else{
        $response1['status'] = 'failed';
        $response1['message'] = 'Record not found';

 }  
    echo  json_encode($response1);
?>