<?php 
    include("../../../config.php"); 


    $action = $_REQUEST['action'];
    if($action == "get_po_usedamnt") { 
        //print_r($_POST);exit;
        //$po_unique_id = $_POST['po_Id'];  //--po unique id
        $po_num       = trim($_POST['po_num']); 
        $prj_id       = $_POST['prj_id'];
        $party_nm     = $_POST['party_nm'];
        $subprjId     = $_POST['subprjId'];
        $org          = $_POST['org'];

        if(!empty($_POST['edit_id'])){
            $whercon = "AND x.id!='".$_POST['edit_id']."'";
        }

        //$po_details = mysqli_query($con,"SELECT * FROM `pur_po_terms` WHERE `status`='1' AND `unique_id`='$po_unique_id'");
        //- old 
        // $po_details = mysqli_query($con,"SELECT prj_pord.id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
        //     LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id 
        //     WHERE prj_pord.unique_id='$po_unique_id' ");

        //- new 
        $po_details = mysqli_query($con,"SELECT prj_pord.id,prj_pord.po_no,prj_pord.unique_id, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id 
            WHERE prj_pord.po_no='$po_num' ");
        
        
        if($po_details->num_rows > 0){
            $pr_ftch= mysqli_fetch_object($po_details);
            
            $po_no_unqId_actual = $pr_ftch->unique_id;

            $chque_amnt = $pr_ftch->chque_amnt;
            $chque_amnt1 = number_format((float)$chque_amnt, 2, '.', '');
        }
        //- get used ammount of chequest request
        //- old
        //$get_chq_usdamt = mysqli_query($con, "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='6' AND x.`prpsnm`='1' AND x.`prtynm`='$party_nm' AND y.project='$prj_id' AND y.subprjId='$subprjId' AND y.prj_po_order_pounid='$po_unique_id' $whercon");
        //- new
        $get_chq_usdamt = mysqli_query($con, "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='6' AND x.`prpsnm`='1' AND x.`prtynm`='$party_nm' AND y.project='$prj_id' AND y.subprjId='$subprjId' AND y.pono='$po_num' $whercon");

        if($get_chq_usdamt->num_rows > 0){
            $ftch_chq_usdamt = $get_chq_usdamt->fetch_object();
            if($ftch_chq_usdamt->allamount !='')$used_amnt = $ftch_chq_usdamt->allamount;
            else $used_amnt = '0'; 
        }else{
           $used_amnt = '0'; 
        }

        echo $chque_amnt1."*".$po_no_unqId_actual."*".$used_amnt;
    }
    
    /* if(isset($_POST['po_nm'])) { 
        $po_nm_unique_id = $_POST['po_nm'];
        //$prjnm = $_POST['prjnm'];

        $po_details = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
      
        $alltotal = 0;
        while($pr_ftch= mysqli_fetch_object($po_details)) 
        {
            $getprojectdtls = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");
            $fetchprojectdetails = mysqli_fetch_object($getprojectdtls);
            $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '".$po_nm."'");
            $processamt = mysqli_fetch_object($inprocessamount);

            // $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '".$po_nm."'");
            // $paidamt = mysqli_fetch_object($paidamount);

            $balanceamount = $pr_ftch->total_sum_all-$processamt->sum_pay;
            echo number_format((float)$balanceamount, 2, '.', '');
        }
    } */
  ?>