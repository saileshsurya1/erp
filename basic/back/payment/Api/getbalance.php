<?php

    include('function.php');

    $XMLParam = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
           <soapenv:Header/>
           <soapenv:Body>
              <tem:GetAccBalance>
                 <!--Optional:-->
                 <tem:strInput><![CDATA[<CustomerBalEnq><CustomerID>33437458</CustomerID><UserID>tejasi</UserID><AccountNumber>201000553813</AccountNumber></CustomerBalEnq>]]></tem:strInput>
              </tem:GetAccBalance>
           </soapenv:Body>
        </soapenv:Envelope>
    ';   

    $headers = array(
              "IBL-Client-Id: 96a3d2ba01b499636ac6f266e2de443a",
              "IBL-Client-Secret: 4f2c5243ccbdb5ac3f7e27593b9e2228",
              "SoapAction: http://tempuri.org/IDomesticPayService/GetAccBalance",
              "Content-Type: text/xml",
            ); 

    $res = SoapCall($headers,$XMLParam);

    "<pre>";
    if(isset($res['sBody']['GetAccBalanceResponse']['GetAccBalanceResult'])){
        $simple = $res['sBody']['GetAccBalanceResponse']['GetAccBalanceResult'];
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