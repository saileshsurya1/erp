<?php 
    require_once('../../../config.php'); 
?>
<?php
    
    $lcAsgn_dtls=array();
    $lcAsgn_dtls["lcasign_dtls_arr"]=array();
    $action= $_GET['action'];
    if($action == "lc_dtlsData"){
        
        $lc_no_id = mysqli_real_escape_string($con, $_GET['lc_no_id']);
        
        $res = mysqli_query($con, "SELECT x.*, Lcr.pr_id, Lcr.spr_id, Lcr.purpose, p.pname,sp.spname, y.organisation, z.account_no, z.fin_bankacc_id, a.bank_nbfc_id, a.fin_inst_type, CASE WHEN Lcr.purpose = 'Supplier' THEN s.supplier_name WHEN Lcr.purpose = 'Vendor' THEN v.vendor_name END AS party_name FROM fin_lce x LEFT JOIN fin_lcr Lcr ON x.lcrreqnum = Lcr.id LEFT JOIN prj_organisation y ON x.orgid = y.id LEFT JOIN prj_project p ON Lcr.pr_id = p.id LEFT JOIN prj_subproject sp ON Lcr.spr_id = sp.id LEFT JOIN lclimitentry_type z ON (x.issuebank = z.fin_lclimit_id AND x.limits_type = z.limits) LEFT JOIN fin_loan_sanction a ON z.sanc_id_name = a.sanc_id LEFT JOIN prj_supplier s ON x.partyid = s.id AND Lcr.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.partyid = v.id AND Lcr.purpose = 'Vendor' WHERE x.id = '".$lc_no_id."' AND x.status = '1' AND x.aprv_status = '2' AND a.finaldd_status = '1' ORDER BY x.id DESC");


        if($res->num_rows > 0){
            $row = mysqli_fetch_object($res);
            $partyType = $row->purpose;
            if($partyType == "Supplier"){
                $purpose_id = 1;
            }else if($partyType == "Vendor"){
                $purpose_id = 2;
            }
            if($row->fin_inst_type=='NBFC/Others'){
                $nbfcqr = mysqli_query($con, "SELECT nbfcname FROM `fin_nbfc` WHERE `id`=".$row->bank_nbfc_id." AND `status`='1'");
                $gtnbfc = mysqli_fetch_object($nbfcqr);
                $institutename= $gtnbfc->nbfcname;

            }
            if($row->fin_inst_type=='Bank'){
                $bnknameqry=mysqli_query($con,"SELECT bankname FROM `fin_bankname` WHERE `id`=".$row->bank_nbfc_id);
                $getbnkname = mysqli_fetch_object($bnknameqry);
                $institutename= $getbnkname->bankname;

            }
            if ($row->account_no!=''){
                $account_no=$row->account_no;  
            }else{
                $bank_account = mysqli_query($con,"SELECT accnm,accntnum FROM `fin_bankaccount` WHERE orgid='".$row->orgid."' AND id='".$row->fin_bankacc_id."' AND `status`='1' ORDER BY `accnm` ASC");
                $getbnk_acc = mysqli_fetch_object($bank_account);
                $account_name=$getbnk_acc->accnm;
                $account_no=$getbnk_acc->accntnum. "(".$account_name.")";

            }

         
            $result_data=array(
                "issudt" => $row->issudt,
                "amnt" => $row->amnt,
                "orgnm" => $row->organisation,
                "orgid" => $row->orgid,
                "prj_id" => $row->pr_id,
                "sprj_id" => $row->spr_id,
                "prj_nm" => $row->pname,
                "sprj_nm" => $row->spname,
                "bnknm" => $institutename,

                "bnkid" => $row->issuebank,

                "accunt_no" => $account_no,

                "accunt_id" => $row->accnoid,
                "suplr_nm" => $row->party_name,

                "suplr_id" => $row->partyid,    
                "fin_inst_type" => $row->fin_inst_type,    
                "lcreqID" => $row->lcrreqnum,
                "purpose" => $row->purpose,
                "purpose_id" => $purpose_id,
                /*"lcreqName" => $row->lcrno,*/

                "nody" => "1"

            );

        array_push($lcAsgn_dtls["lcasign_dtls_arr"], $result_data);

        }else{
            $result_data=array(
                "nody" =>"0"

            );

            array_push($lcAsgn_dtls["lcasign_dtls_arr"], $result_data);
        }

        echo json_encode($lcAsgn_dtls);

    }
    

?>