<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// DB connection
include_once '../../../config.php';
$data = json_decode(file_get_contents("php://input"));
// Helper function to fetch a field from a table
function shownamefromidAlt($fieldname, $table, $where) {
    global $con;
    $qry = "SELECT $fieldname FROM $table WHERE $where";
    $result = mysqli_query($con, $qry);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row[$fieldname];
    }
    return '';
}

function getRecordsfromDatabase($fields, $table, $where, $order = "", $limit = "") {
    global $con;
    $sql = "SELECT $fields FROM $table WHERE $where";
    if (!empty($order)) $sql .= " ORDER BY $order";
    if (!empty($limit)) $sql .= " LIMIT $limit";
    return mysqli_query($con, $sql);
}
// Input
$type = $data->type;
$id = $data->id;
$usrtype = $data->value;

// Output response
$response = [];
$response1 = [];
$response4 = [];
    if(($type=="1" || $type=="2") && $usrtype=="4"){
        $oth_data[] = ["Reference No","Exp Sheet No","Expense Date","Entered By","Organisation","Project","Expense For"];
        $row_name[]=["Expense Reason","Amount"];
        $type = $type;
        $expid = $id;
        $usrtype = $usrtype;//2:vendor
        if($usrtype==1)$user_type_name="Supplier";
        else if($usrtype==2)$user_type_name="Vendor";
        else if($usrtype==3)$user_type_name="Transporter";
        else if($usrtype==4)$user_type_name="Employee";
        else if($usrtype==11)$user_type_name="Customer";

        if($usrtype==4 && $type==1)$typee="Invoice";
        else if($usrtype==4 && $type==2)$typee="Payment";
        else $typee="Expense";

        //echo"<br>expid=".$expid;
        $creditqry=getRecordsfromDatabase("*","exp_journal_expenditure","journal_id=$expid","","");
        $crednoteqry=getRecordsfromDatabase("*","exp_journal_entry","id=$expid","","");
        $credcnt=mysqli_num_rows($creditqry);
        if($credcnt>0){
            while($crenoterec=mysqli_fetch_assoc($crednoteqry)){
                $exp_no=$crenoterec['ref_no'];
                if($exp_no=="")$cnno="XXXXXXXXXXXX";
                else $cnno=$exp_no;    		
                $exp_shtno=$crenoterec['shtno'];
                $exp_for_id=$crenoterec['employee_name'];
                $narration=$crenoterec['msg'];				    		
                $narration=ucfirst(strtolower($narration));
                $return_date=$crenoterec['dt'];
                $to_org_id=$crenoterec['organisation'];
                $projectid=$crenoterec['project'];
                //$subproject=$crenoterec['subproject'];
                $status=$crenoterec['finl_aprvl'];
                $created_by=$crenoterec['entered_by'];
                $format_return_date=date("d M Y",strtotime($return_date));
                if($status==1){
                    $stname="Approved";
                    $ststyle="success";
                }else if($status==0){
                    $stname="! Pending";
                    $ststyle="warning";
                }

                $fullname=shownamefromidAlt("fullname","mstr_emp","id=$created_by");
                $exp_for_empname=shownamefromidAlt("fullname","mstr_emp","id=$exp_for_id");
                $organisation=shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
                $pname=shownamefromidAlt("pname","prj_project","id=$projectid");
            }
        }
        $list = array("reference_no"=>$cnno,"exp_sheet_no"=>$exp_shtno,"expense_date"=>$format_return_date,"entered_by"=>$fullname,"organization"=>$organisation,"project"=>$pname,"expense_for"=>$exp_for_empname);
        $sl = 0;
        $tot_qnt=0;

        if($credcnt>0){
            $tot_amnt=0;
            while($creditrec=mysqli_fetch_assoc($creditqry)){
                //print_r($creditrec);
                $id=$creditrec['id'];
                $expense_reasons=$creditrec['expense_reasons'];
                $suppid=$creditrec['expense_reasons_subgroup'];
                $date = $creditrec['exp_dt'];
                //============updated code===========
                $headname=shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$expense_reasons");
                $col_nm=shownamefromidAlt("col_nm","fin_grouping_subtype","id=$expense_reasons");
                if($col_nm!=""){
                    $lnkwith=shownamefromidAlt("lnkwith","fin_grouping_subtype","id=$expense_reasons");
                    $user_name=shownamefromidAlt($col_nm,$lnkwith,"id=$suppid");
                }else{
                    $user_name=$headname;
                }
                $user_name=ucwords(strtolower($user_name));				    		
                $headname=ucwords(strtolower($headname));				    		
                $tot_amnt+=$amount=$creditrec['amount'];
                $amount=number_format((float)$amount, 2, '.', '');
                $sl++;
                $list1 = array("serial_no"=>$sl,"expense_reason"=>$user_name." (".$headname.")","date"=>$date,"amount"=>$amount);
                array_push($response4,$list1);
            }
            //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
            $tot_amnt=number_format((float)$tot_amnt, 2, '.', '');
            $list2 = array("all_list"=>$response4,"total"=>$tot_amnt,"narration"=>$narration,"status"=>$stname);
        }else{ 
            $list2 = [];
        }
        $list_data = array("basic_info"=>$list,"other_info"=>$list2);
        array_push($response,$list_data);
    }else if($type=="1"){
        $response3 = [];
        $dispatchid = $id;
        $usrtype = $usrtype;
        if($usrtype==1)$user_type_name="Supplier";
        else if($usrtype==2)$user_type_name="Vendor";
        else if($usrtype==3)$user_type_name="Transporter";
        else if($usrtype==4)$user_type_name="Employee";
        else if($usrtype==11)$user_type_name="Customer";
        if($usrtype==2){ //Vendor
            $disquery=getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by","fin_voucher","id=$dispatchid","","");
            $disitmqry=getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name","fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id","a.voucher_id=$dispatchid","a.id DESC","");
        }
        else if($usrtype==3){ //transporte AS mat_idr
            $disquery=getRecordsfromDatabase("transporter AS user_id,billstate,org,invno,userdate AS inv_date,cdat AS entry_date,status,empcode AS created_by,project,subproj,descpp,descp_commr,descp_fin","transport_entry","id=$dispatchid","","");
            $disitmqry=getRecordsfromDatabase("a.hsn,a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totalamnt AS tot_amt,b.subtypenm AS mat_name","transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id","a.trans_inv_id=$dispatchid","a.id DESC","");
        }
        
        $disitemcnt=mysqli_num_rows($disitmqry);
        if($disitemcnt>0){
            while($disrec=mysqli_fetch_assoc($disquery)){
                $user_id=$disrec['user_id'];
                $billstate=$disrec['billstate'];
                $org_id=$disrec['org'];
                $invoice_no=$disrec['invno'];
                $invoice_date=$disrec['inv_date'];
                $cdt=$disrec['entry_date'];
                $format_entry_date=date("d M Y",strtotime($cdt));
                $format_invoice_date=date("d M Y",strtotime($invoice_date));
                $status=$disrec['status'];//3:Final Approved
                $created_by=$disrec['created_by'];
                //$approved_by_id=$disrec['approved_by_id'];
                if($status==3){
                    $stname="Approved";
                    $ststyle="success";
                }else{
                    $stname="! Pending";
                    $ststyle="danger";
                }
    
                $compdtlqry=getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no","pur_address","sid=$billstate AND org_id=$org_id AND addrss_type='Billing Address' AND status='1'","","");
                $orgadd=array();
                while($compdtlrec=mysqli_fetch_assoc($compdtlqry)){
                    $org_gst=$compdtlrec['gst_no'];
                    $orgadd[]=$compdtlrec['addrs_1'];
                    $orgadd[]=$compdtlrec['addrs_2'];
                    $orgadd[]=$compdtlrec['addrs_3'];
                }
                $orgadd=array_filter($orgadd);
                $orgaddress=implode(',', $orgadd);
                
                if($usrtype==2){
                    $compdtlqry2=getRecordsfromDatabase("vendor_name,vendor_address,tin_no","prj_vendor","id=$user_id","","");
                    while($compdtlrec2=mysqli_fetch_assoc($compdtlqry2)){
                        $vendor_name=$compdtlrec2['vendor_name'];
                        $vendor_address=$compdtlrec2['vendor_address'];
                        $tin_no=$compdtlrec2['tin_no'];
                    }
                }else if($usrtype==3){
                    $compdtlqry2=getRecordsfromDatabase("transport_name,gstin,transport_person,bilcity,transport_address","prj_transport","id=$user_id","","");
                    while($compdtlrec2=mysqli_fetch_assoc($compdtlqry2)){
                        $vendor_name=$compdtlrec2['transport_name'];
                        $vendor_address=$compdtlrec2['transport_person'].'<br>'.$compdtlrec2['bilcity'].', '.$compdtlrec2['transport_address'];
                        $tin_no=$compdtlrec2['gstin'];
                    }
                    $project=$disrec['project'];
                    $subproj=$disrec['subproj'];
                    $descpp=$disrec['descpp'];
                    $descp_commr=$disrec['descp_commr'];
                    $descp_fin=$disrec['descp_fin'];
                    //$pname=shownamefromidAlt("pname","prj_project","id=$project");
                    $sproname=shownamefromidAlt("spname","prj_subproject","id=$subproj");
                    $sproname=ucwords(strtolower($sproname));
                    //$pname=ucwords(strtolower($pname));
                }
                //$orgstatename=shownamefromidAlt("sname","prj_state","id=$sid");
                $fullname=shownamefromidAlt("fullname","mstr_emp","id=$created_by");
                //$custstname=shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
                $organisation=shownamefromidAlt("organisation","prj_organisation","id=$org_id");
            }
        }
        $list5= array("invoice_no"=>$invoice_no,"invoice_date"=>$format_invoice_date,"entered_by"=>$fullname,"entry_date"=>$format_entry_date,"sub_project"=>$sproname,"organization"=>$organisation.' '.$orgaddress,"gst_no"=>$org_gst,"user_details"=>$user_type_name.' '.$vendor_address,"gst_no"=>$tin_no);
        $sl = 0;
        $tot_inv_val=0;
        if($disitemcnt>0){
            $tot_taxable=0;
            $tot_igst=0;
            $tot_cgst=0;
            $tot_sgst=0;
            $tot_gst=0;
            while($disitemrec=mysqli_fetch_assoc($disitmqry)){
                //echo"<pre>";print_r($disitemrec);echo"</pre>";
                $hsn=$disitemrec['hsn'];
                $spname=$disitemrec['mat_name'];
                $spname=ucwords(strtolower($spname));
                $dispqnty=$disitemrec['qty'];
                //$uom=$disitemrec['uom'];
                $rate_per_qty=$disitemrec['rt'];
                $igst=$disitemrec['igst'];
                $cgst=$disitemrec['cgst'];
                $sgst=$disitemrec['sgst'];
                $tot_taxable+=$disp_qty_amt=$disitemrec['taxable_amt'];

                $tot_igst+=$igst_amnt=$disitemrec['igstamnt'];
                $tot_cgst+=$cgst_amnt=$disitemrec['cgstamnt'];
                $tot_sgst+=$sgst_amnt=$disitemrec['sgstamnt'];
                //$tot_gst+=$disitemrec['gstamnt'];
                $total=$disitemrec['tot_amt'];

                //$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
                //$total=$disp_qty_amt+$tottax;
                $total=number_format((float)$total, 2, '.', '');
                $tot_inv_val+=$total;
                $sl++;
                $list6 = array("serial_no"=>$sl,"particulars"=>$spname,"hsn"=>$hsn,"qty"=>$dispqnty,"rate_per_quantity"=>$rate_per_qty,"taxable_value"=>$disp_qty_amt,"igst"=>($igst > 0) ? $igst_amnt . " @ " . (int)$igst . "%" : $igst,"cgst"=>($cgst > 0) ? $cgst_amnt . " @ " . (int)$cgst . "%" : $cgst,"sgst"=>($sgst > 0) ? $sgst_amnt . " @ " . (int)$sgst . "%" : $sgst,"amount"=>$total);
                array_push($response4,$list6);
            }
            $tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
            $tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
            $tot_igst=number_format((float)$tot_igst, 2, '.', '');
            $tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
            $tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
            //$billed_tcs=number_format((float)$billed_tcs, 2, '.', '');
            $tot_qnt_frmt=number_format((float)$tot_inv_val, 2, '.', '');
            //$tot_inv_val+=$billed_tcs;
            $tot_qnt_frmt2=number_format((float)$tot_inv_val, 2, '.', '');
            $tot_gst=number_format((float)$tot_gst, 2, '.', '');
            $list7 = array("all_list"=>$response4,"total_taxable"=>$tot_taxable,"total_igst"=>$tot_igst,"total_cgst"=>$tot_cgst,"total_sgst"=>$tot_sgst,"total_gst"=>$tot_gst,"tcs"=>$billed_tcs,"total_amt1"=>$tot_qnt_frmt,"total_amt2"=>$tot_qnt_frmt2);
            }else{
                $list7 = [];
            }
        $list8 = array("basic_info"=>$list5,"other_info"=>$list7);
        array_push($response,$list8);
    }else if($type=="2"){
        $dispatchid = $id;
        $usrtype = $usrtype;
        $debid = $id;
        $srch_head =  $usrtype;
        if($srch_head==1)$usertype_name="Supplier";
        else if($srch_head==2)$usertype_name="Vendor";
        else if($srch_head==3)$usertype_name="Transporter";
        $creditqry=getRecordsfromDatabase("*","debit_note_items","debitnote_id=$debid","id DESC","");
        $crednoteqry=getRecordsfromDatabase("*","debit_notes","id=$debid AND user_type=$srch_head","","");
        $credcnt=mysqli_num_rows($creditqry);
    
        if($credcnt>0){
            while($crenoterec=mysqli_fetch_assoc($crednoteqry)){
                $inv_id=$crenoterec['inv_id'];
                $cust_id=$crenoterec['user_id'];
                $prj_id=$crenoterec['prj_id'];
                $sub_prj_id=$crenoterec['sub_prj_id'];
                $creditnote_no=$crenoterec['debit_note_no'];
                if($creditnote_no=="")$cnno="XXXXXXXXXXXX";
                else $cnno=$creditnote_no;
                $total_amt=$crenoterec['total_amt'];
                $total_amt_frmt=number_format((float)$total_amt, 2, '.', '');
                $narration=$crenoterec['narration'];
                $narr2=$crenoterec['narr2'];
                $return_date=$crenoterec['return_date'];
                $to_org_id=$crenoterec['org_id'];
                $head_id=$crenoterec['user_type'];
                $status=$crenoterec['status'];
                $created_by=$crenoterec['created_by'];
                $format_return_date=date("d M Y",strtotime($return_date));
                if($status==1){
                    $stname="Approved";
                    $ststyle="success";
                }else if($status==-1){
                    $stname="! Pending";
                    $ststyle="warning";    			
                }else{
                    $stname="! Rejected";
                    $ststyle="danger";
                }
    
                //==============
                    if($srch_head==1){
                        $compdtlqry2=getRecordsfromDatabase("supplier_name,supplier_address,sup_tin_no,bilstate","prj_supplier","id=$cust_id","","");
                        while($compdtlrec2=mysqli_fetch_assoc($compdtlqry2)){
                            $user_sid=$compdtlrec2['bilstate'];
                            $user_name=$compdtlrec2['supplier_name'];
                            $user_address=$compdtlrec2['supplier_address'];
                            $gstin=$compdtlrec2['sup_tin_no'];
                        }
                        $invoice_no=shownamefromidAlt("challan_no","fin_inv_proc_supplier","id=$inv_id");
                        $po_no=shownamefromidAlt("po_no","fin_inv_proc_supplier","id=$inv_id");
                        $billstate=shownamefromidAlt("sid","pur_address","id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
                        //$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
                    }
                    else if($srch_head==2){
                        $compdtlqry2=getRecordsfromDatabase("vendor_name,vendor_address,tin_no,bilstate","prj_vendor","id=$cust_id","","");
                        while($compdtlrec2=mysqli_fetch_assoc($compdtlqry2)){
                            $user_sid=$compdtlrec2['bilstate'];
                            $user_name=$compdtlrec2['vendor_name'];
                            $user_address=$compdtlrec2['vendor_address'];
                            $gstin=$compdtlrec2['tin_no'];
                        }
                        $invoice_no=shownamefromidAlt("invno","fin_voucher","id=$inv_id");
                        $billstate=shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
                    }
                    else if($srch_head==3){
                        $compdtlqry2=getRecordsfromDatabase("transport_name,transport_address,gstin,bilstate","prj_transport","id=$cust_id","","");
                        while($compdtlrec2=mysqli_fetch_assoc($compdtlqry2)){
                            $user_sid=$compdtlrec2['bilstate'];
                            $user_name=$compdtlrec2['transport_name'];
                            $user_address=$compdtlrec2['transport_address'];
                            $gstin=$compdtlrec2['gstin'];
                        }
                        $invoice_no=shownamefromidAlt("invno","transport_entry","id=$inv_id");
                        $billstate=shownamefromidAlt("billstate","transport_entry","id=$inv_id");
                        //$prjname=$db->shownamefromidAlt("pname","prj_project","id=$prj_id");
                        //$prjname=ucwords(strtolower($prjname));
                        $subprjname=shownamefromidAlt("spname","prj_subproject","id=$sub_prj_id");
                        $subprjname=ucwords(strtolower($subprjname));
                    }
    
                    $compdtlqry=getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no","pur_address","sid=$billstate AND org_id=$to_org_id AND addrss_type='Billing Address' AND status='1'","","");
                    $orgadd=array();
                    while($compdtlrec=mysqli_fetch_assoc($compdtlqry)){
                        $sid=$compdtlrec['sid'];
                        $gst_no=$compdtlrec['gst_no'];
                        $orgadd[]=$compdtlrec['addrs_1'];
                        $orgadd[]=$compdtlrec['addrs_2'];
                        $orgadd[]=$compdtlrec['addrs_3'];
                    }
                    $orgstatename=shownamefromidAlt("sname","prj_state","id=$sid");
                    $orgadd=array_filter($orgadd);
                    $orgaddress=implode(',', $orgadd);    			
    
                    $fullname=shownamefromidAlt("fullname","mstr_emp","id=$created_by");
                    $user_state=shownamefromidAlt("sname","prj_state","id=$user_sid");
                    $organisation=shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
                //==============
            }
        } 
        if($srch_head==3){
            $sub_pro = $subprjname;
        }else{
            $sub_pro = "NA";
        }
        $list9 = array("debit_note_no"=>$cnno,"invoice_no"=>$invoice_no,"return_date"=>format_return_date,"entered_by"=>$fullname,"sub_project"=>$sub_pro,"organization"=>$organisation,"organization_address"=>$orgaddress,"gst_no"=>$gst_no,"usertype_name"=>$usertype_name,"user_name"=>$user_name,"user_addess"=>$user_address,"gstin"=>$gstin);
        if($srch_head==1){
            $field_name = ['Particulars','HSN','UOM','Quantity Returned','Rate per Quantity','Taxable Value','IGST','CGST','SGST','Amount'];
        }else if($srch_head==2){
            $field_name = ['Sub Project','B.M.','Quantity Returned','Rate per Quantity','Taxable Value','IGST','CGST','SGST','Amount'];
        }else if($srch_head==3){
            $field_name = ['Transporting','HSN','Quantity Returned','Rate per Quantity','Taxable Value','IGST','CGST','SGST','Amount'];
        }
        $sl = 0;
        $tot_qnt=0;

        if($credcnt>0){
            $tot_taxable=0;
            $tot_igst=0;
            $tot_cgst=0;
            $tot_sgst=0;
            while($creditrec=mysqli_fetch_assoc($creditqry)){
                $id=$creditrec['id'];
                $creditnote_id=$creditrec['debitnote_id'];
                $mat_id=$creditrec['mat_id'];
                if($srch_head==1){
                    $colsppn=11;
                    $model_name=shownamefromidAlt("descp","fin_inv_proc_meterial","id=$mat_id");
                    $hsn=$creditrec['hsn'];
                    $uom=$creditrec['uom'];
                }
                else if($srch_head==2){
                    $colsppn=10;
                    $sub_mat_id=$creditrec['sub_mat_id'];
                    $model_name=shownamefromidAlt("spname","prj_subproject","id=$mat_id");
                    $sub_model_name=shownamefromidAlt("sub_bms","prj_sub_bms","id=$sub_mat_id");
                }
                else if($srch_head==3){
                    $colsppn=10;
                    $model_name=shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$mat_id");
                    $hsn=$creditrec['hsn'];
                }
                $model_name=ucwords(strtolower($model_name));
                $ret_qty=$creditrec['ret_qty'];
                $rate_per_qty=$creditrec['rate_per_qty'];
                $tot_taxable+=$ret_qty_amt=$creditrec['ret_qty_amt'];
                $igst=$creditrec['igst'];
                if($igst>0){
                    $igst_amnt=($igst/100)*$ret_qty_amt;
                    $tot_igst+=$igst_amnt=number_format((float)$igst_amnt, 2, '.', '');
                }else $igst_amnt='0.00';
                $cgst=$creditrec['cgst'];
                if($cgst>0){
                    $cgst_amnt=($cgst/100)*$ret_qty_amt;
                    $tot_cgst+=$cgst_amnt=number_format((float)$cgst_amnt, 2, '.', '');
                }else $cgst_amnt='0.00';
                $sgst=$creditrec['sgst'];
                if($sgst>0){
                    $sgst_amnt=($sgst/100)*$ret_qty_amt;
                    $tot_sgst+=$sgst_amnt=number_format((float)$sgst_amnt, 2, '.', '');
                }else $sgst_amnt='0.00';
                $total=$creditrec['total'];
                $tot_qnt+=$total;
                $sl++;
                if($srch_head==1){
                    $list10 = array("particular"=>$model_name,"hsn"=>$hsn,"uom"=>$uom,"quantity_return"=>$ret_qty,"rate_per_quantity"=>$rate_per_qty,"taxable_value"=>$ret_qty_amt,"igst"=> ($igst>0) ? $igst_amnt."@".(int)$igst."%":$igst,"cgst"=>($cgst>0) ? $cgst_amnt."@".(int)$cgst."%": $cgst,"sgst"=>($sgst>0) ? $sgst_amnt."@".(int)$sgst."%":$sgst);
                }else if($srch_head==2){
                    $list10 = array("sub_project_name"=>$model_name,"bm"=>$sub_model_name,"uom"=>$uom,"quantity_return"=>$ret_qty,"rate_per_quantity"=>$rate_per_qty,"taxable_value"=>$ret_qty_amt,"igst"=> ($igst>0) ? $igst_amnt."@".(int)$igst."%":$igst,"cgst"=>($cgst>0) ? $cgst_amnt."@".(int)$cgst."%": $cgst,"sgst"=>($sgst>0) ? $sgst_amnt."@".(int)$sgst."%":$sgst);
                }else if($srch_head==3){
                    $list10 = array("transporting"=>$model_name,"hsn"=>$hsn,"uom"=>$uom,"quantity_return"=>$ret_qty,"rate_per_quantity"=>$rate_per_qty,"taxable_value"=>$ret_qty_amt,"igst"=> ($igst>0) ? $igst_amnt."@".(int)$igst."%":$igst,"cgst"=>($cgst>0) ? $cgst_amnt."@".(int)$cgst."%": $cgst,"sgst"=>($sgst>0) ? $sgst_amnt."@".(int)$sgst."%":$sgst);
                }
                array_push($response4,$list10);
            }
            $tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
            $tot_taxable=number_format((float)$tot_taxable, 2, '.', '');
            $tot_igst=number_format((float)$tot_igst, 2, '.', '');
            $tot_cgst=number_format((float)$tot_cgst, 2, '.', '');
            $tot_sgst=number_format((float)$tot_sgst, 2, '.', '');
            $tot_qnt_frmt=number_format((float)$tot_qnt, 2, '.', '');
            $tot_gst=number_format((float)$tot_gst, 2, '.', '');
            $list11 = array("all_list"=>$response4,"total_taxable"=>$tot_taxable,"total_gst"=>$tot_gst,"total_cgst"=>$tot_cgst,"total_sgst"=>$tot_sgst,"total_amount"=>$tot_qnt_frmt,"narration"=>$narration,"narration2"=>$narr2,"status_name"=>$stname);

        }else{
            $list11 = [];
        }
        $list12 = array("basic_info"=>$list9,"other_details"=>$list11);
        array_push($response,$list12);
    }else if($type=="3"){
        $type = $type;
        $expid = $id;
        $usrtype = $usrtype;//2:vendor
        if($usrtype==1)$user_type_name="Supplier";
        else if($usrtype==2)$user_type_name="Vendor";
        else if($usrtype==3)$user_type_name="Transporter";
        else if($usrtype==4)$user_type_name="Employee";
        else if($usrtype==11)$user_type_name="Customer";

        if($usrtype==4 && $type==1)$typee="Invoice";
        else if($usrtype==4 && $type==2)$typee="Payment";
        else $typee="Expense";

        //echo"<br>expid=".$expid;
        $creditqry=getRecordsfromDatabase("*","exp_journal_expenditure","journal_id=$expid","","");
        $crednoteqry=getRecordsfromDatabase("*","exp_journal_entry","id=$expid","","");
        $credcnt=mysqli_num_rows($creditqry);
        if($credcnt>0){
            while($crenoterec = mysqli_fetch_assoc($crednoteqry)){
                $exp_no=$crenoterec['ref_no'];
                if($exp_no=="")$cnno="XXXXXXXXXXXX";
                else $cnno=$exp_no;    		
                $exp_shtno=$crenoterec['shtno'];
                $exp_for_id=$crenoterec['employee_name'];
                $narration=$crenoterec['msg'];				    		
                $narration=ucfirst(strtolower($narration));
                $return_date=$crenoterec['dt'];
                $to_org_id=$crenoterec['organisation'];
                $projectid=$crenoterec['project'];
                //$subproject=$crenoterec['subproject'];
                $status=$crenoterec['finl_aprvl'];
                $created_by=$crenoterec['entered_by'];
                $format_return_date=date("d M Y",strtotime($return_date));
                if($status==1){
                    $stname="Approved";
                    $ststyle="success";
                }else if($status==0){
                    $stname="! Pending";
                    $ststyle="warning";
                }

                $fullname = shownamefromidAlt("fullname","mstr_emp","id=$created_by");
                $exp_for_empname = shownamefromidAlt("fullname","mstr_emp","id=$exp_for_id");
                $organisation = shownamefromidAlt("organisation","prj_organisation","id=$to_org_id");
                $pname = shownamefromidAlt("pname","prj_project","id=$projectid");
            }
        }
        $list = array("reference_no"=>$cnno,"exp_sheet_no"=>$exp_shtno,"expense_date"=>$format_return_date,"entered_by"=>$fullname,"organization"=>$organisation,"project"=>$pname,"expense_for"=>$exp_for_empname);
        $sl = 0;
        $tot_qnt=0;
        if($credcnt>0){
            $tot_amnt=0;
            while($creditrec=mysqli_fetch_assoc($creditqry)){
                //print_r($creditrec);
                $id=$creditrec['id'];
                $expense_reasons=$creditrec['expense_reasons'];
                $suppid=$creditrec['expense_reasons_subgroup'];

                //============updated code===========
                $headname=shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$expense_reasons");
                $col_nm=shownamefromidAlt("col_nm","fin_grouping_subtype","id=$expense_reasons");
                if($col_nm!=""){
                    $lnkwith=shownamefromidAlt("lnkwith","fin_grouping_subtype","id=$expense_reasons");
                    $user_name=shownamefromidAlt($col_nm,$lnkwith,"id=$suppid");
                }else{
                    $user_name=$headname;
                }
                $user_name=ucwords(strtolower($user_name));				    		
                $headname=ucwords(strtolower($headname));				    		
                $tot_amnt+=$amount=$creditrec['amount'];
                $amount=number_format((float)$amount, 2, '.', '');
                $sl++;
                $list1 = array("serial_no"=>$sl,"expense_reason"=>$user_name." (".$headname.")","amount"=>$amount);
                array_push($response4,$list1);
            }
            //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
            $tot_amnt=number_format((float)$tot_amnt, 2, '.', '');
            $list2 = array("all_list"=>$response4,"total"=>$tot_amnt,"narration"=>$narration,"status"=>$stname);
        }else{ 
            $list2 = [];
        }
        $list_data = array("basic_info"=>$list,"other_info"=>$list2);
        array_push($response,$list_data);
    }else if($type=="5"){
            $adjid = $id;
            $usrtype = $usrtype;//2:vendor
            
            if($usrtype==1)$user_type_name="Supplier";
            else if($usrtype==2)$user_type_name="Vendor";
            else if($usrtype==3)$user_type_name="Transporter";
            else if($usrtype==4)$user_type_name="Employee";
            else if($usrtype==11)$user_type_name="Customer";
            
            $creditqry=getRecordsfromDatabase("*","adjustment_entry_details","adj_id=$adjid","","");
            $crednoteqry=getRecordsfromDatabase("*","adjustment_entry","id=$adjid","","");
            $credcnt=mysqli_num_rows($creditqry);
        
            if($credcnt>0){
                while($crenoterec=mysqli_fetch_assoc($crednoteqry)){
                    
                    $adj_no=$crenoterec['adj_no'];
                    if($adj_no=="")$cnno="XXXXXXXXXXXX";
                    else $cnno=$adj_no;    		
                    $enterby=$crenoterec['enterby'];
                    $org_id=$crenoterec['org_id'];
                    $organisation=shownamefromidAlt("organisation","prj_organisation","id=$org_id");
                    $descp=$crenoterec['descp'];
                    $status=$crenoterec['status'];
                    $entry_date=$crenoterec['entry_date'];
                    $format_entry_date=date("d M Y",strtotime($entry_date));    		
                    
                    if($status==1){
                        $stname="Approved";
                        $ststyle="success";
                    }else if($status==0){
                        $stname="! Pending";
                        $ststyle="warning";
                    }
                }
            } 
            $list13 = array("reference_no"=>$cnno,"entry_date"=>$format_entry_date,"entered_by"=>$enterby,"organization"=>$organisation);
            
            $sl = 0;
            $tot_dbt=0;
            $tot_cdt=0;
            if($credcnt>0){
                //$tot_amnt=0;
                while($creditrec=mysqli_fetch_assoc($creditqry)){
                    //$id=$creditrec['id'];
                    
                    $inv_typ=$creditrec['inv_typ'];
                    $nm=$creditrec['nm'];
                    $tot_dbt+=$dbt=$creditrec['dbt'];
                    $tot_cdt+=$crdt=$creditrec['crdt'];
                    //echo"<br>inv_typ=".$inv_typ;
                    $subtypeqry=getRecordsfromDatabase("subtypenm,lnkwith,col_nm","fin_grouping_subtype","id=$inv_typ","","");
                    while($subtyperec=mysqli_fetch_assoc($subtypeqry)){
                        $subtypenm=$subtyperec['subtypenm'];
                        $subtypenm=ucwords(strtolower($subtypenm));
                        $lnkwith=$subtyperec['lnkwith'];
                        $col_nm=$subtyperec['col_nm'];
                    }

                    if($col_nm!='' && $lnkwith!=''){
                        $user_name=shownamefromidAlt($col_nm,$lnkwith,"id=$nm");
                        $user_name=ucwords(strtolower($user_name));
                    }else{
                        $user_name='';
                    }
                    

                    //$tot_amnt+=$amount=$creditrec['amount'];
                    $dbt=number_format((float)$dbt, 2, '.', '');
                    $crdt=number_format((float)$crdt, 2, '.', '');
                    $sl++;
                    $list14 = array("name"=>$user_name,"head"=>$subtypenm,"debit"=>$dbt,"credit"=>$crdt);
                    array_push($response4,$list14);
                }
                //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                $tot_dbt=number_format((float)$tot_dbt, 2, '.', '');
                $tot_cdt=number_format((float)$tot_cdt, 2, '.', '');
                $list15 = array("all_list"=>$response4,"total_debit"=>$tot_dbt,"total_credit"=>$tot_cdt,"description"=>$descp,"status_name"=>$stname);
            }else{ 
                $list15 = [];
            } 
            $list16 = array("basic_details"=>$list13,"other_details"=>$list15);
            array_push($response,$list16);
    }else if($type=="6"){
            $pmtid = $id;
            $usrtype = $usrtype;//2:vendor
            $trnscto=shownamefromidAlt("trnscto","fin_payment_entry","id=$pmtid");
            if($usrtype==1){
                $user_type_name="Supplier";
                if($trnscto=='Others'){
                    $pdtlqry=getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=1","","");
                }
                else if($trnscto=='Supplier'){
                    $pdtlqry=getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm AS userid,b.ponum AS preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
                }
                
            }
            else if($usrtype==2){
                $user_type_name="Vendor";
                if($trnscto=='Others'){
                    $pdtlqry=getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=2","","");
                }
                else if($trnscto=='Vendor'){
                    $pdtlqry=getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.vndrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
                }
                
            }else if($usrtype==3){
                $user_type_name="Transporter";
                if($trnscto=='Others'){
                    $pdtlqry=getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=3","","");
                }
                else if($trnscto=='Transporter'){
                    $pdtlqry=getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.trnsprtrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
                }		
            }else if($usrtype==4){
                $user_type_name="Employee";		
                if($trnscto=='Others'){
                    $pdtlqry=getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,a.payment_mode,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=78","","");
                }
                else if($trnscto=='Expense'){
                    $pdtlqry=getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,a.payment_mode,b.expns_for AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid","","");
                }
                
            }
            else if($usrtype==11)$user_type_name="Customer";
        
            
            //$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
            $pdtcnt=mysqli_num_rows($pdtlqry);
            if($pdtcnt>0){
                while($pdtlrec=mysqli_fetch_assoc($pdtlqry)){
                    //echo"<pre>";print_r($pdtlrec);echo"</pre>";
                    $orgnsn_name=$pdtlrec['orgnsn_name'];
                    $bankacc_id=$pdtlrec['bankacc_id'];
                    $userid=$pdtlrec['userid'];
                    $preqnum=$pdtlrec['preqnum'];
                    $upload_by=$pdtlrec['upload_by'];
                    $upload_dt=$pdtlrec['upload_dt'];
                    $pr_num=$pdtlrec['pr_num'];
                    $account_num=$pdtlrec['account_num'];
                    $transac_type=$pdtlrec['transac_type'];
                    $transac_amt=$pdtlrec['transac_amt'];
                    $payment_mode=$pdtlrec['payment_mode'];
                    $transac_dt=$pdtlrec['transac_dt'];
                    $payee_name=$pdtlrec['payee_name'];
                    $reference=$pdtlrec['pmt_no'];
                    $dscrptn=$pdtlrec['dscrptn'];
                    $transac_dt=date("d-m-Y",strtotime($transac_dt));
                    $upload_dt=date("d-m-Y",strtotime($upload_dt));
        
                    $accnm=shownamefromidAlt("accnm","fin_bankaccount","id=$bankacc_id");
                    $organisation=shownamefromidAlt("organisation","prj_organisation","id=$orgnsn_name");
                    if($usrtype==1)$user_name=shownamefromidAlt("supplier_name","prj_supplier","id=$userid");
                    if($usrtype==2)$user_name=shownamefromidAlt("vendor_name","prj_vendor","id=$userid");
                    if($usrtype==3)$user_name=shownamefromidAlt("transport_name","prj_transport","id=$userid");
                    if($usrtype==4)$user_name=shownamefromidAlt("fullname","mstr_emp","id=$userid");
                    $fullname=shownamefromidAlt("fullname","mstr_emp","id=$upload_by");
                }
            }
            $list17 = array("reference_no"=>$reference,"pr_no"=>"$preqnum","transaction_type"=>"$transac_type","transaction_date"=>$transac_dt,"transaction_amount"=>$transac_amt,"payment_mode"=>$payment_mode,"description"=>$dscrptn,"organization"=>$organisation,"employee_name"=>$user_name,"payee_name"=>$payee_name,"bank_name"=>$accnm,"statement_uploaded_on"=>$upload_dt,"statement_uploaded_by"=>$fullname);
            $list18 = [];
            $list19 = array("basic_info"=>$list17,"other_details"=>$list18);
            array_push($response,$list19);
    }


    $response1['status'] = 'success';
    $response1['my_statement'] = $response;

echo json_encode($response1);
?>
