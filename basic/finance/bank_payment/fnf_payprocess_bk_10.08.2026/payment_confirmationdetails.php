<?php
	require_once('../../../config.php');
	require_once('../../../auth.php');
	$orgnist      = $_POST['orgnist'];
	$bankname     = $_POST['bankname']; 
	$debitaccount = $_POST['debitaccount'];
	if($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098'){
		//$customerid = $_POST['customerid'];
		$customerid = '53036446';
	}else{
		$customerid = '0';
	}
	$tobeneficiary = $_POST['tobeneficiary'];
	$toamount = $_POST['toamount'];
	$transfer_type = $_POST['transfer_type'];
	$toaccnumber = $_POST['toaccnumber'];
	$toifsc = $_POST['toifsc'];
	$benecode = $_POST['benecode'];
	$remark = $_POST['remark'];
	// get organization name 
	$getorgdetails = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id = '".$orgnist."'");
	$getorgname = mysqli_fetch_object($getorgdetails);
	$organizationname = $getorgname->organisation;
	// get bank name 
	$getbnkdetails = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE id = '".$bankname."'");
	$getbnkname = mysqli_fetch_object($getbnkdetails);
	$bankname = $getbnkname->bankname;
	function generateCustomerReference($con) {
        $attempt = 0;
        $maxAttempts = 15;
        $custUniqRef = '';
    
        do {
            // Generate a 12-digit random number (improved)
            $custUniqRef = str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
    
            // Check if it already exists
            $checkSql = "SELECT COUNT(*) AS cnt 
                         FROM fin_online_payment_details 
                         WHERE customer_refnum = '$custUniqRef'";
            $result = mysqli_query($con, $checkSql);
    
            if (!$result) {
                // Query failed – break and log error
                error_log("MySQL error: " . mysqli_error($con));
                break;
            }
    
            $row = mysqli_fetch_assoc($result);
            $count = isset($row['cnt']) ? (int)$row['cnt'] : 0;
    
            $attempt++;
        } while ($count > 0 && $attempt < $maxAttempts);
    
        // Fallback if still duplicate after max attempts
        if ($count > 0) {
            $custUniqRef = substr(time() . mt_rand(100, 999), 0, 12);
        }
    
        return $custUniqRef;
    }
	//$customerrefnum = substr(str_shuffle("89745632145632145632"), 0, 12);
	$beneLEI = substr(str_shuffle("89745632145632145632"), 0, 20);
	$recordid = $_POST['paymentid'];// request_num
	$lastinsertid = $_POST['lastinsertid'];// request_num
	$date = date('d-m-Y');
	$tablename = $_POST['tablename'];
	$modulename = $_POST['modulename'];
	$banknm = $_POST['bankname'];
	
	if($debitaccount == '920030057733759'){
        if($transfer_type == 'NEFT'){
          $txnPaymode = "NE";
          $custUniqRef = generateReferenceNumber($con);// unique
        }else if($transfer_type == 'IFTO'){
          $txnPaymode = "FT";
          $custUniqRef = generateiftReferenceNumber($con);
        }else if($transfer_type == 'IMPS'){
          $txnPaymode = "PA";
          $custUniqRef = generateIMPSReferenceNumber($con);
        }else if($transfer_type == 'RTGS'){
          $txnPaymode = "RT";
          $custUniqRef = generatertgsReferenceNumber($con);
        }
        $date = date('d-m-Y');
    }else if($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098'){
        //$custUniqRef = $customerrefnum;
        $custUniqRef = generateCustomerReference($con);
        $txnPaymode = '';
        $date = date('d-m-Y');
    }else if($debitaccount == '61500200000013' || $debitaccount == '61500500000028'){
        if ($transfer_type == 'NEFT') {
        $txnPaymode = "NEFT";
        } else if ($transfer_type == 'IFTO') {
          $txnPaymode = "IFT";
        } else if ($transfer_type == 'IMPS') {
          $txnPaymode = "IMPS";
        } else if ($transfer_type == 'RTGS') {
          $txnPaymode = "RTGS";
        }
        $custUniqRef = generateRandomStringBob($txnPaymode, $con);
        $date = date("Y-m-d");
    }
    function generateReferenceNumber($con, $prefix = "NEFTTESTTXNS") {
        $attempt = 0;         // track how many tries
        $maxAttempts = 2;    // after 50 duplicates, expand range
        $range = 9999;        // initial range (4 digits)
        do {
            if ($attempt > $maxAttempts) {
                // expand range after too many collisions
                $range = 99999;  
            }
            // Generate padded random number based on range
            $randomSuffix = mt_rand(1, $range);
            $code = $prefix . $randomSuffix;
            // check if already exists in DB
            $checkSql = "SELECT COUNT(id) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
            $result   = mysqli_query($con, $checkSql);
            $row      = mysqli_fetch_assoc($result);

            $attempt++;
        } while ($row['cnt'] > 0);
        return $code;
    }
    function generatertgsReferenceNumber($con, $prefix = "RTGSTRANSACTION") {
        $attempt = 0;         // track how many tries
        $maxAttempts = 2;    // after 50 duplicates, expand range
        $range = 9999;        // initial range (4 digits)
        do {
            if ($attempt > $maxAttempts) {
                // expand range after too many collisions
                $range = 99999;  
            }
            // Generate padded random number based on range
            $randomSuffix = mt_rand(1, $range);
            $code = $prefix . $randomSuffix;
            // check if already exists in DB
            $checkSql = "SELECT COUNT(id) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
            $result = mysqli_query($con, $checkSql);
            $row = mysqli_fetch_assoc($result);

            $attempt++;
        } while ($row['cnt'] > 0);
        return $code;
    }
    function generateiftReferenceNumber($con, $prefix = "IFTTESTTXNS") {
        $attempt = 0;         // track how many tries
        $maxAttempts = 2;    // after 50 duplicates, expand range
        $range = 9999;        // initial range (4 digits)
        do {
            if ($attempt > $maxAttempts) {
                // expand range after too many collisions
                $range = 99999;  
            }
            // Generate padded random number based on range
            $randomSuffix = mt_rand(1, $range);
            $code = $prefix . $randomSuffix;
            // check if already exists in DB
            $checkSql = "SELECT COUNT(id) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
            $result = mysqli_query($con, $checkSql);
            $row = mysqli_fetch_assoc($result);

            $attempt++;
        } while ($row['cnt'] > 0);
        return $code;
    }
    function generateIMPSReferenceNumber($con, $prefix = "IMPSTRANSACTION") {
        $attempt = 0;         // track how many tries
        $maxAttempts = 2;    // after 50 duplicates, expand range
        $range = 9999;        // initial range (4 digits)
        do {
            if ($attempt > $maxAttempts) {
                // expand range after too many collisions
                $range = 99999;  
            }
            // Generate padded random number based on range
            $randomSuffix = mt_rand(1, $range);
            $code = $prefix . $randomSuffix;
            // check if already exists in DB
            $checkSql = "SELECT COUNT(id) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
            $result = mysqli_query($con, $checkSql);
            $row = mysqli_fetch_assoc($result);

            $attempt++;
        } while ($row['cnt'] > 0);
        return $code;
    }
    function generateRandomStringBob($txnPaymode, $con)//bob customer reference generation
    {
      do {
        $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
        $code = $txnPaymode . "BOB" . $randomNumber;
        // check if already exists in DB
        $checkSql = "SELECT COUNT(*) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
        $result = mysqli_query($con, $checkSql);
        $row = mysqli_fetch_assoc($result);
      } while ($row['cnt'] > 0); // repeat if duplicate found

      return $code;
    }
?>
<div class="row">
	<div class="col-lg-6">
		<div class="heading-cls">
			<h5 class="fw-bolder">From :</h5>
			<h5 class="fw-bolder">Bank Name :</h5>
			<h5 class="fw-bolder">Account Number :</h5>
			<h5 class="fw-bolder">Transaction type :</h5>
			<h5 class="fw-bolder">To Account :</h5>
			<h5 class="fw-bolder">Amount :</h5>
			<h5 class="fw-bolder">Account Number :</h5>
			<h5 class="fw-bolder">Ifsc Code :</h5>
		</div>
	</div>
	<div class="col-lg-6">
		<div class="heading-cls">
			<h5><?php echo $organizationname; ?></h5>
			<h5><?php echo $bankname; ?></h5>
			<h5><?php echo $debitaccount; ?></h5>
			<h5><?php echo $transfer_type; ?></h5>
			<h5><?php echo $tobeneficiary; ?></h5>
			<h5><?php echo $toamount ? $toamount:'NA'; ?></h5>
			<h5><?php echo $toaccnumber ? $toaccnumber:'NA'; ?></h5>
			<h5><?php echo $toifsc ? $toifsc:'NA'; ?></h5>
		</div>
	</div>
    <div class="col-lg-12">
		<div class="confirmation text-center">
			<?php if($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098'){?>
			<button type="button" class="btn btn-outline btn-primary" onclick="transactionfunction('<?php echo $debitaccount;?>','<?php echo $customerid;?>','<?php echo $toaccnumber;?>','<?php echo $toifsc;?>','<?php echo $custUniqRef;?>','<?php echo $toamount ?>','<?php echo $bankname ?>','<?php echo $recordid ?>','<?php echo $lastinsertid ?>','<?php echo $date ?>','<?php echo $tobeneficiary ?>','<?php echo $transfer_type;?>');">Confirmation & proceed</button>
			<?php }else if($debitaccount == '920030057733759'){?>
			<button type="button" class="btn btn-outline btn-primary" onclick="axistransactionfunction('<?php echo $transfer_type;?>','<?php echo $debitaccount;?>','<?php echo $toamount ?>','<?php echo $beneLEI;?>','<?php echo $tobeneficiary;?>','<?php echo $toaccnumber;?>','<?php echo $toifsc;?>','<?php echo $benecode;?>','<?php echo $custUniqRef;?>','<?php echo $txnPaymode;?>','<?php echo $lastinsertid ?>','<?php echo $recordid ?>');">Confirmation & proceed2</button>
			<?php } else if ($debitaccount == '61500200000013' || $debitaccount == '61500500000028') { ?>
			<button type="button" class="btn btn-outline btn-primary" onclick="bobtransactionfunction('<?php echo $debitaccount; ?>','<?php echo $toamount ?>','<?php echo $tobeneficiary; ?>','<?php echo $toaccnumber; ?>','<?php echo $toifsc; ?>','<?php echo $benecode; ?>','<?php echo $custUniqRef; ?>','<?php echo $txnPaymode; ?>','<?php echo $lastinsertid ?>','<?php echo $recordid ?>','<?php echo $date ?>','<?php echo $remark ?>');">Confirmation & proceed3</button>
		    <?php } ?>
		</div>
    </div>
</div>
       
<script>
	$('#confirmCloseBtn').on('click', function() {
		if (!confirm('Are you sure you want to close this? This action cannot be undone.')) {
			return; // user cancelled, do nothing
		}
		let modal = $('#confirmationModal');
		$.ajax({
			type: 'POST',
			url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/fnf_payprocess/after_confirmation_close.php",
			data: {
				lastinsertid: "<?php echo $lastinsertid; ?>",
				paymentid: "<?php echo $recordid; ?>",
				modulename: "<?php echo $modulename; ?>",
				tablename: "<?php echo $tablename; ?>",
				bankname: "<?php echo $banknm; ?>",
				debitaccount: "<?php echo $debitaccount; ?>"
			},
			success: function(resp) {
				//alert(res);
				if (resp == 0) {
					alert("Close action failed. Please try again.");
					// keep modal open
				} else if(resp == 1){
					modal.modal('hide'); // close only on success
					//alert("Cancelled");
				}else{
					alert("Close action failed. Please try again.");  
				}
			}
		});
	});
	/*
	debitac : debit account from which amount is deducted
	customerid :  Customer ID shared by company
	toaccnumber : Account number to which money will be shared 
	toifsc :  beneficiary Ifsc code
	customerrefnum : random number
	amount : Amount 
	benbankname : Beneficaiary Bank Name
	recordid : record id 
	lastinsertid :  last insert id 
	currentdate : Current Date
	transfer_type : transfer type (imps/rtgs)
	*/
	//========== For IndusInd Bank ============
	function transactionfunction(debitac,customerid,toaccnumber,toifsc,customerrefnum,amount,benbankname,recordid,lastinsertid,currentdate,benename,transfer_type){
    $.ajax({
       type: 'POST',
       url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Api/transaction.php",
       data: { debitac : debitac,customerid:customerid,toaccnumber:toaccnumber,toifsc:toifsc,customerrefnum:customerrefnum,amount:amount,benbankname:benbankname,recordid:recordid,lastinsertid:lastinsertid,currentdate:currentdate,benename:benename,transfer_type:transfer_type},
       cache: false,
       beforeSend: function() {
          $('.loader').show(); // Assuming that you have some loader defined
       },
       success: function(response){
        var data = jQuery.parseJSON(response);
        if(data['STATUSCODE'] == 'R000'){
          var iblrefno = data['IBLREFNO'];
          var recordid = data['recordid'];
          var lastinsertid = data['lastinsertid'];
          var statuscode = data['STATUSCODE'];
          var statusdesc = data['STATUSDESC'];
          var customerrefnum = data['customerrefnum'];
          var MakerId = data['MakerId'];
          var CheckerId = data['CheckerId'];
          var transaction_date = data['transaction_date'];
          $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_update.php",
            type: "POST",
            data: {
                iblrefno:iblrefno,recordid:recordid,lastinsertid:lastinsertid,statuscode:statuscode,statusdesc:statusdesc,customerrefnum:customerrefnum,MakerId:MakerId,CheckerId:CheckerId,transaction_date:transaction_date,
            },
            success: function (response) {
              if(response == '1'){
                setTimeout(function () {
                    window.location.reload(1);
                }, 1000);
              }else{
                setTimeout(function () {
                    window.location.reload(1);
                }, 1000);
              }
            }
          });
        }else if(data['STATUSCODE'] == 'R005'){
          alert('please try again!');
        }
      },
    });
  }
	//========== For Axis Bank ============
	function axistransactionfunction(transfer_type,debitac,amount,beneLEI,tobeneficiary,toaccnumber,toifsc,benecode,custUniqRef,txnPaymode,lastid,recordid){
    var channelId = "SURYAMIPL";
    var corpCode = "SURYAM";
    // if(transfer_type == 'NEFT'){
    //   var txnPaymode = "NE";
    //   var custUniqRef = "NEFTTESTTXNS2";// unique
    // }else if(transfer_type == 'RTGS'){
    //   var txnPaymode = "";
    //   var custUniqRef = "";
    // }
    var txnPaymode = txnPaymode;
    var custUniqRef = custUniqRef;
    var corpAccNum = debitac;
    var currentDate = new Date(); // Define currentDate as a new Date object
    var transactiondate = currentDate.toISOString().split('T')[0];//YYYY-MM-DD
    var txnAmount = amount; 
    var beneLEI = beneLEI;
    var beneName = tobeneficiary;
    var beneCode = benecode;// should fetech from beneficiary details 
    var beneAccNum = toaccnumber;
    var beneAcType = '11';
    var beneCity = '';
    var beneState = '';
    var benePincode = '';
    var beneIfscCode = toifsc;
    var beneBankName = '';
    var txnType = '';
    var lastid = lastid;
    var recordid = recordid;
    $.ajax({
      type: 'POST',
      url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/axisbank/transaction.php",
      data: { channelId : channelId,corpCode:corpCode,txnPaymode:txnPaymode,custUniqRef:custUniqRef,corpAccNum:corpAccNum,transactiondate:transactiondate,txnAmount:txnAmount,beneLEI:beneLEI,beneName:beneName,beneCode:beneCode,beneAccNum:beneAccNum,beneAcType:beneAcType,beneCity:beneCity,beneState:beneState,benePincode:benePincode,beneIfscCode:beneIfscCode,beneBankName:beneBankName,txnType:txnType,lastid:lastid,recordid:recordid},
      cache: false,
      beforeSend: function() {
          $('.loader').show(); // Assuming that you have some loader defined
      },
      success: function(response){
        setTimeout(function () {
            window.location.reload(1);
        }, 1000);
      },
    });
}
    //========== For Bank Of Baroda ============
	function bobtransactionfunction(debitac, amount , tobeneficiary, toaccnumber, toifsc, benecode, custUniqRef, txnPaymode, lastid, recordid, date,remarks) {
    var paymentType = txnPaymode;
    var custTxnRef = custUniqRef;
    var debitAcNo = debitac;
    var tranAmount = amount;
    var remitInfo1 = '';
    var beneAccType = '';
    var beneMail= ''
    var beneName = tobeneficiary;
    var beneCode = ''; // should fetech from beneficiary details 
    var beneAccNo = toaccnumber;
    var IFSC = toifsc;
    var lastid = lastid;
    var recordid = recordid;
    var beneID = '';
    var remarks = remarks;
    var isSubmbr = "N";
    var valueDate = date;
    var invDtlReq = 'N';
    var beneAddr1 = '';
    var beneAddr2 = '';
    var beneAddr3 = '';
    var beneMobile = '';
    var enrichment1 = '';
    var enrichment2 = '';
    var enrichment3 = '';
    var enrichment4 = '';
    var enrichment5 = '';
    var reservedfield1 = '';
    var reservedfield2 = '';
    var reservedfield3 = '';
    var reservedfield4 = '';
    var reservedfield5 = '';
    var submbr_Rmtr_Name = '';
    var submbr_Rmtr_Acctype = '';
    var submbr_Rmtr_Purpcd = '';
    var submbr_Rmtr_Accno = '';
    var submbr_Rmtr_Addfld = '';
    var invAmount = '';
    var invDate = '';
    var invDesc = '';
    var invNumber = '';
    var payAmount = '';
    var additionalInvInfo = '';
    var checksum = '';
    var digiSign = '';
    var digiSign2 = '';
    var digiSign3 = '';
    $.ajax({
      type: 'POST',
      url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/transaction.php",
      data: {
        custTxnRef: custUniqRef,
        beneAccNo: beneAccNo,
        beneID: beneID,
        beneName: beneName,
        beneAddr1: beneAddr1,
        beneAddr2: beneAddr2,
        beneAddr3: beneAddr3,
        IFSC: IFSC,
        valueDate: valueDate,
        txnDate: valueDate,
        tranAmount: tranAmount,
        remitInfo1: remitInfo1,
        paymentType: txnPaymode,
        beneAccType: beneAccType,
        remarks: remarks,
        beneMail: beneMail,
        beneMobile: beneMobile,
        enrichment1: enrichment1,
        enrichment2: enrichment2,
        enrichment3: enrichment3,
        enrichment4: enrichment4,
        enrichment5: enrichment5,
        reservedfield1: reservedfield1,
        reservedfield2: reservedfield2,
        reservedfield3: reservedfield3,
        reservedfield4: reservedfield4,
        reservedfield5: reservedfield5,
        debitAcNo: debitAcNo,
        isSubmbr: isSubmbr,
        submbr_Rmtr_Name: submbr_Rmtr_Name,
        submbr_Rmtr_Acctype: submbr_Rmtr_Acctype,
        submbr_Rmtr_Purpcd: submbr_Rmtr_Purpcd,
        submbr_Rmtr_Accno: submbr_Rmtr_Accno,
        submbr_Rmtr_Addfld: submbr_Rmtr_Addfld,
        invDtlReq: invDtlReq,
        invAmount: invAmount,
        invDate: invDate,
        invDesc: invDesc,
        invNumber: invNumber,
        payAmount: payAmount,
        additionalInvInfo: additionalInvInfo,
        checksum: checksum,
        digiSign: digiSign,
        digiSign2: digiSign2,
        digiSign3: digiSign3,
        beneCode: beneCode,
        lastid: lastid,
        recordid: recordid
      },
      cache: false,
      beforeSend: function() {
        $('.loader').show(); // Assuming that you have some loader defined
      },
      success: function(response) {
        var data = jQuery.parseJSON(response);
        var dateTime = data.dateTime;
        var statusDesc = data.statusDesc;
        var errorDesc = data.errorDesc;
        var clientCode = data.clientCode;
        var errorCode = data.errorCode;
        var custRef = data.custRef;
        var status = data.status;
        var cmsRef = data.cmsRef;
        var action = "bob_action";
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_bob_update.php",
            type: "POST",
            data: {
                dateTime:dateTime,statusDesc:statusDesc,errorDesc:errorDesc,clientCode:clientCode,errorCode:errorCode,custRef:custRef,status:status,action:action,cmsRef: cmsRef,recordid: recordid,
            },
            success: function (response) {
              if(response == '1'){
                setTimeout(function () {
                    window.location.reload(1);
                }, 1000);
              }else{
                setTimeout(function () {
                    window.location.reload(1);
                }, 1000);
              }
            }
        });
      },
    });
  }
</script>


