<?php require_once('../../../config.php'); ?>

<?php
include('clsLoan.php');
$objLoan = new clsLoan($con);

if(isset($_GET['orgid']) && $_GET['orgid']!=""){
    $orgzid = $_GET['orgid'];

    $sql = "SELECT flm.*, fled.* FROM fin_loan_master flm, fin_loan_emi_details fled 
            WHERE
            flm.reffno=fled.flmreffno AND
            flm.approvalstatus='2' AND
            flm.status='1' AND
            fled.status='1' AND
            flm.orgid='$orgzid'
            ORDER BY flm.id DESC";

    $result = mysqli_query($con, $sql); 

    $i = 1;
    while($fetchdata = mysqli_fetch_object($result))
    {?>
        <tr class="text-center">
            <td> <?php echo $i; ?> </td>
            <td> <?php echo $fetchdata->reffno; ?> </td>
            <td> <?php echo $fetchdata->loan_type; ?> </td>
            <td> <?php echo $fetchdata->inst_type; ?> </td>
            <td> 
                <?php 
                $insttype = $fetchdata->inst_type;
                if($insttype=='NBFC'){
                    $instName = $objLoan->getNBFCName($fetchdata->nbfcname);
                    echo $instName->nbfcname;
                }
                if($insttype=='BANK'){
                    $instName = $objLoan->getBankName($fetchdata->bankname);
                    echo $instName->bankname;
                }?>
            </td>
            <td> <?php echo $fetchdata->loan_accntno; ?> </td>
            <td> <?php echo $fetchdata->sancdate; ?> </td>
            <td> <?php echo $fetchdata->loanamnt; ?> </td>
            <td> <?php echo $fetchdata->intrst_rate; ?> </td>
            <td> <?php echo $fetchdata->noofemi; ?> </td>
            <td> <?php echo $fetchdata->emi_amount; ?> </td>
            
            <td> <?php echo "--"; ?> </td>
            <td> <?php echo "--"; ?> </td>

            <td> 
                <?php 
                $createdBy = $objLoan->fetchEmpNameById($fetchdata->userid);
                echo $createdBy->fullname;
                ?>
            </td>

            <td class="text-success"> <?php echo "LIVE"; ?> </td>
            <td> <?php echo "--"; ?> </td>

            <td class="dtlsclmn"> <button class="btn btn-xs btn-default" onclick="fetchDetails('<?php echo $fetchdata->reffno;?>','<?php echo $fetchdata->loan_category;?>')"> Details </button> </td>
        </tr>
    <?php
    $i++;
    }
}?>