<?php
require_once('../../config.php');
include_once('../mpdf/mpdf/mpdf.php');

$mpdf = new mPDF(
    'c',    // mode - default ''
    '',    // format - A4, for example, default ''
    9,     // font size - default 0
    'Calibri',    // default font family
    15,    // margin_left
    15,    // margin right
    16,    // margin top
    16,    // margin bottom
    9,     // margin header
    9,     // margin footer
    'P'    // L - landscape, P - portrait
);

ob_start();
?>

<style>
    .mt-1 {
        margin-top: 5px !important;
    }

    table {
        border-collapse: collapse;
    }

    table,
    td,
    th {
        border: 1px solid black;
    }

    td,
    th {
        padding: 5px;
    }
</style>

<div id="page_print">
    <div id="print_body">
        <div class="container">

            <table class="table table-bordered" style="width:100%">
                <?php
               $id = $_GET['id'];
               $sql_fetch = mysqli_query($con,"select * from fin_local_supplier where id='$id'");
               
               $fetch = mysqli_fetch_object($sql_fetch);
               
                ?>
                <thead>
                    <tr>
                        <th colspan="12">SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED</th>
                    </tr>
                    <tr>
                        <th colspan="12">LOCAL SUPPLIER DETAILS</th>
                    </tr>
                    <tr>
                        <th colspan="12">DETAILS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Primary Contact</td>
                        <td>Company Name</td>
                        <td>Supplier Email</td>
                        <td>Designation</td>
                        <td>Department</td>
                        <td>Website</td>
                        <td>Supplier Phone</td>
                    </tr>
                    <tr>
                        <td><?php echo $fetch->prmcontnm; ?></td>
                        <td><?php echo $fetch->companynm; ?></td>
                        <td><?php if($fetch->cusmail!=''){ $cusmail=$fetch->cusmail; }else{ $cusmail="NA"; } echo "$cusmail"; ?></td>
                        <td><?php if($fetch->dsgntn!=''){ $dsgntn=$fetch->dsgntn; }else{ $dsgntn="NA"; } echo "$dsgntn"; ?></td>
                        <td><?php if($fetch->dprtmnt!=''){ $dprtmnt=$fetch->dprtmnt; }else{ $dprtmnt="NA"; } echo $dprtmnt; ?></td>
                        <td><?php if($fetch->website!=''){ $website=$fetch->website; }else{ $website="NA"; } echo $website; ?></td>
                        <td>
                            <?php
                            if ($fetch->workph != '') {
                                echo "Work Phone: $fetch->workph";
                            } else {
                                echo "Work Phone: NA";
                            }
                            echo "<br>";
                            if ($fetch->mobileno != '') {
                                echo "Mobile Number: $fetch->mobileno";
                            } else {
                                echo "Mobile Number: NA";
                            }
                            ?>
                        </td>
                    </tr>
                </tbody>

            </table>

            <table class="table table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th colspan="8">Other Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>GST Treatment</td>
                        <td>Place Of Supply</td>
                        <td>Tax Preference</td>
                        <td>Exemption Reason</td>
                        <td>GSTIN / UIN</td>
                        <td>GSTIN Attachment</td>
                        <td>PAN</td>
                        <td>PAN Attach</td>
                    </tr>
                    <tr>
                        <td><?php if($fetch->gsttreat!=''){ $gsttreat=$fetch->gsttreat; }else{ $gsttreat="NA"; } echo $gsttreat; ?></td>
                        <td><?php
                            if($fetch->supplyplace!=''){
                                $querysnm = mysqli_query($con,"select sname from `prj_state` where id=$fetch->supplyplace");
                                
                                $dcnt=mysqli_num_rows($querysnm);

                                if($dcnt>0){
                                $prstate = mysqli_fetch_object($querysnm);
                                $sname=$prstate->sname;
                                }else{ $sname="NA"; }
                            }else{ $sname="NA"; }                            
                            echo $sname; ?>
                        </td>
                        <td><?php if($fetch->taxprefer!=''){ $taxprefer=$fetch->taxprefer; }else{ $taxprefer="NA"; } echo $taxprefer; ?></td>
                        <td><?php if($fetch->exmrsn!=''){ echo $fetch->exmrsn; }else{ echo "NA"; } ?></td>
                        <td><?php if($fetch->gstin!=''){ $gstin=$fetch->gstin; }else{ $gstin="NA"; }; echo $gstin; ?></td>
                        <td><?php if($fetch->gstin_attach!=''){ ?>
                            <a href="downldfiles.php?download_file=<?php echo $fetch->gstin_attach; ?>"><?php  echo $fetch->gstin_attach; ?></a>
                            <?php }else{ echo "NA"; } ?>
                        </td>
                        <td><?php if($fetch->pan!=''){ $pan=$fetch->pan; }else{ $pan="NA"; } echo $pan; ?></td>
                        <td><?php if($fetch->pan_attach!=''){  ?>
                            <a href="downldfiles.php?download_file=<?php echo $fetch->pan_attach; ?>"><?php echo $fetch->pan_attach;?></a>
                            <?php }else{ echo "NA"; } ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <table class="table table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th colspan="16">ADDRESS</th>
                    </tr>
                    <tr>
                        <th colspan="8">BILLING ADDRESS</th>
                        <th colspan="8">SHIPPING ADDRESS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Attention</td>
                        <td>Country</td>
                        <td>Address</td>
                        <td>City</td>
                        <td>State</td>
                        <td>Zip Code</td>
                        <td>Phone</td>
                        <td>Fax</td>
                        <td>Attention</td>
                        <td>Country</td>
                        <td>Address</td>
                        <td>City</td>
                        <td>State</td>
                        <td>Zip Code</td>
                        <td>Phone</td>
                        <td>Fax</td>
                    </tr>
                    <tr>
                        <td><?php if($fetch->bilattn!=''){ $bilattn=$fetch->bilattn; }else{ $bilattn="NA"; } echo $bilattn; ?></td>
                        <td><?php if($fetch->bilcntry!=''){  $bilcntry=$fetch->bilcntry; }else{ $bilcntry="NA"; } echo $bilcntry; ?></td>
                        <td><?php if($fetch->biladd!=''){ $biladd=$fetch->biladd; }else{ $biladd="NA"; } echo "$biladd"; ?></td>
                        <td><?php if($fetch->bilcity!=''){ $bilcity=$fetch->bilcity; }else{ $bilcity="NA"; } echo $bilcity; ?></td>
                        <td><?php
                            if($fetch->bilstate!=0){
                                $querybilst = mysqli_query($con,"select sname from `prj_state` where id=$fetch->bilstate");
                                $dcnt=mysqli_num_rows($querybilst);
                                $prstate = mysqli_fetch_object($querybilst);
                                $sname=$prstate->sname;
                            }else{ $sname="NA"; }
                            echo $sname; ?> 
                        </td>
                        <td><?php if($fetch->bilattn!=''){ $bilattn=$fetch->bilattn; }else{ $bilattn="NA"; } echo $fetch->bilzip; ?></td>
                        <td><?php if($fetch->bilphone!=''){ $bilphone=$fetch->bilphone; }else{ $bilphone="NA"; } echo $bilphone; ?></td>
                        <td><?php if($fetch->bilattn!=''){ $bilattn=$fetch->bilattn; }else{ $bilattn="NA"; } echo $bilattn; ?></td>
                        <td><?php if($fetch->shpattn!=''){ $shpattn=$fetch->shpattn; }else{ $shpattn="NA"; } echo $shpattn;  ?></td>
                        <td><?php if($fetch->shpcntry!=''){ $shpcntry=$fetch->shpcntry; }else{ $shpcntry="NA";  }; echo $shpcntry; ?></td>
                        <td><?php if($fetch->shpadd!=''){ $shpadd=$fetch->shpadd; }else{ $shpadd="NA"; }; echo $shpadd; ?></td>
                        <td><?php if($fetch->shpcity!=''){ $shpcity=$fetch->shpcity; }else{ $shpcity="NA"; };  echo $shpcity; ?></td>
                        <td> <?php if($fetch->shpstate!=0){
                            $queryshpst = mysqli_query($con,"select sname from `prj_state` where id=$fetch->shpstate");
                            $dcnt=mysqli_num_rows($queryshpst);
                            $prstate = mysqli_fetch_object($queryshpst);
                            $sname=$prstate->sname;
                            }else{ $sname="NA"; }
                            echo $sname; ?>
                        </td>
                        <td><?php if($fetch->shpzip!=''){ $shpzip=$fetch->shpzip; }else{ $shpzip="NA"; }; echo $shpzip; ?></td>
                        <td><?php if($fetch->shpphone){ $shpphone=$fetch->shpphone; }else{ $shpphone="NA"; }; echo "NA"; ?></td>
                        <td><?php  if($fetch->shpfax!=''){ $shpfax=$fetch->shpfax; }else{ $shpfax="NA"; } echo $shpfax; ?>
                    </td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
</div>

<?php
function getStateName($con, $stid)
{
  $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
  $fthst = mysqli_fetch_object($splyqr);
  return $fthst->sname;
}

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$mpdf->WriteHTML($html);
$mpdf->Output('Po_No-' . $fetch->po_no . '.pdf', 'I');
exit;
?>
