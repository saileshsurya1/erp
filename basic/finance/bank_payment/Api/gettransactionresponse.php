<?php
    include('function.php');
    $customerid = $_POST['customer_id'];
    $iblrefno = $_POST['iblrefno'];
    $XMLParam = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
           <soapenv:Header/>
           <soapenv:Body>
              <tem:GetTxnResponseInXml>
                 <!--Optional:-->
                 <tem:strInput><![CDATA[<PaymentEnquiry><CustomerId>'.$customerid.'</CustomerId><IBLRefNo>'.$iblrefno.'</IBLRefNo></PaymentEnquiry>]]></tem:strInput>
              </tem:GetTxnResponseInXml>
           </soapenv:Body>
        </soapenv:Envelope>
    ';   

    $headers = array(
              "IBL-Client-Id: 203fd432ff4c1cdd8645cecd5a21eac2",
              "IBL-Client-Secret: 0b864337a82fd74db73cf8d3516f287e",
              "SoapAction: http://tempuri.org/IDomesticPayService/GetTxnResponseInXml",
              "Content-Type: text/xml",
            ); 

    $res = SoapCall($headers,$XMLParam);
    if(isset($res['sBody']['GetTxnResponseInXmlResponse']['GetTxnResponseInXmlResult'])){
        $simple = $res['sBody']['GetTxnResponseInXmlResponse']['GetTxnResponseInXmlResult'];
        $p = xml_parser_create();
        xml_parse_into_struct($p, $simple, $vals, $index);
        xml_parser_free($p);
        //echo "<pre>";print_r($vals);
        $data = array();
        $data[$vals[2]['tag']] = $vals[2]['value'];
        $data[$vals[3]['tag']] = $vals[3]['value'];
        $data[$vals[4]['tag']] = $vals[4]['value'];
        $data[$vals[5]['tag']] = $vals[5]['value'];
        echo json_encode($data);
    }elseif(isset($res['httpCode']) && isset($res['httpMessage'])){
        echo $res['httpCode'];
    }
    else{
        var_dump('Something Went Wrong');
    }

?>