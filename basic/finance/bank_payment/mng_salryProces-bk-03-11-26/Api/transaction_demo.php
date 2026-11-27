<?php
    include('function.php');
    $debitac = $_POST['debitac'];
    $customerid = $_POST['customerid'];
    $toaccnumber = $_POST['toaccnumber'];
    $toifsc = $_POST['toifsc'];
    $customerrefnum = $_POST['customerrefnum'];
    $amount = $_POST['amount'];
    $benbankname = $_POST['benbankname'] ? $_POST['benbankname']:'';
    $recordid = $_POST['recordid'];
    $lastinsertid = $_POST['lastinsertid'];
    $currentdate = $_POST['currentdate'];
    $beneficiaryname = $_POST['benename'];
    $transfer_type = $_POST['transfer_type'];
    if($debitac == '259692205054' || $debitac == '650014140074'){
         $MakerId = 'ROHITAM';
    }else if($debitac == '650014137098'){
         $MakerId = 'UMESHCR';
    }
$XMLParam = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
           <soapenv:Header/>
           <soapenv:Body>
              <tem:ProcessTxnInXml>
                 <tem:strCustId>'.$customerid.'</tem:strCustId>
                 <tem:strInputTxn><![CDATA[<PaymentRequest><Transaction><TranType>'.$transfer_type.'</TranType><CustomerRefNum>'.$customerrefnum.'</CustomerRefNum><DebitAccount>'.$debitac.'</DebitAccount><Amount>'.$amount.'</Amount><ValueDate>'.$currentdate.'</ValueDate><BenName>'.$beneficiaryname.'</BenName><BENE_ACNO>'.$toaccnumber.'</BENE_ACNO><BENE_IFSC_CODE>'.$toifsc.'</BENE_IFSC_CODE><BENE_BRANCH></BENE_BRANCH><BENE_BANK>'.$benbankname.'</BENE_BANK><Bene_MobileNo></Bene_MobileNo><Bene_EmailId></Bene_EmailId><Bene_MMId>></Bene_MMId><MakerId>'.$MakerId.'</MakerId><CheckerId>SSINGH</CheckerId><Reserve1></Reserve1><Reserve2></Reserve2><Reserve3></Reserve3></Transaction></PaymentRequest>]]></tem:strInputTxn>
              </tem:ProcessTxnInXml>
           </soapenv:Body>
        </soapenv:Envelope>
    ';  
    $headers = array(
              "IBL-Client-Id: 203fd432ff4c1cdd8645cecd5a21eac2",
              "IBL-Client-Secret: 0b864337a82fd74db73cf8d3516f287e",
              "SoapAction: http://tempuri.org/IDomesticPayService/ProcessTxnInXml",
              "Content-Type: text/xml",
            ); 

    $res = SoapCall($headers,$XMLParam);
    if(isset($res['sBody']['ProcessTxnInXmlResponse']['ProcessTxnInXmlResult'])){
        $simple = $res['sBody']['ProcessTxnInXmlResponse']['ProcessTxnInXmlResult'];
        $p = xml_parser_create();
        xml_parse_into_struct($p, $simple, $vals, $index);
        xml_parser_free($p);
        $data = array();
        $data[$vals[2]['tag']] = $vals[2]['value'];
        $data[$vals[6]['tag']] = $vals[6]['value'];
        $data[$vals[7]['tag']] = $vals[7]['value'];
        $data['recordid'] = $recordid;
        $data['lastinsertid'] = $lastinsertid;
        $data['customerrefnum'] = $customerrefnum;
        /*  $data['MakerId'] = 'SSINGH';
        $data['CheckerId'] = 'SPARIDA';*/
         //$data['MakerId'] = 'ROHITAM';
         $data['MakerId'] = $MakerId;
        $data['CheckerId'] = 'SSINGH';
        $data['transaction_date'] = $currentdate;
        echo json_encode($data);
    }elseif(isset($res['httpCode']) && isset($res['httpMessage'])){
        echo $res['httpCode'];
    }else{
        var_dump('Something Went Wrong');
    }
?>