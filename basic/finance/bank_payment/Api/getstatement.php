<?php

    include('function.php');

    $XMLParam = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
           <soapenv:Header/>
           <soapenv:Body>
              <tem:GetStatment>
                 <!--Optional:-->
                 <tem:strInput><![CDATA[<CustomerStmtEnq><CustomerID>10034045</CustomerID><UserID>udhoji</UserID><AccountNumber>200002947901</AccountNumber><FromDate>03-11-2014</FromDate><ToDate>03-11-2014</ToDate></CustomerStmtEnq>]]></tem:strInput>
              </tem:GetStatment>
           </soapenv:Body>
        </soapenv:Envelope>
    ';   

    $headers = array(
              "IBL-Client-Id: 96a3d2ba01b499636ac6f266e2de443a",
              "IBL-Client-Secret: 4f2c5243ccbdb5ac3f7e27593b9e2228",
              "SoapAction: http://tempuri.org/IDomesticPayService/GetStatment",
              "Content-Type: text/xml",
            ); 

    $res = SoapCall($headers,$XMLParam);
    "<pre>";
    if(isset($res['sBody']['GetStatmentResponse']['GetStatmentResult'])){
        $simple = $res['sBody']['GetStatmentResponse']['GetStatmentResult'];
        $p = xml_parser_create();
        xml_parse_into_struct($p, $simple, $vals, $index);
        xml_parser_free($p);
        echo "<pre>";
        print_r($vals);
    }
    else{
        var_dump('Something Went Wrong');
    }

?>