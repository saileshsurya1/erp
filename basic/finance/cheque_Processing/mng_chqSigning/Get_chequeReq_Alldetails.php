<?php 
    require_once('../../../config.php'); 

    if(isset($_POST['reqnumber'])) {
        $nm = $_POST['reqnumber'];
        $idpass = $_POST['idpass'];
    
        $sql = "SELECT x.*,y.`dept_name` FROM chq_rqentry  x , hr_department y where x.`status`='1' and x.`id`='$nm' and x.`dprtmnt`=y.`id`";
        $res = mysqli_query($con, $sql);
        if(mysqli_num_rows($res) > 0){
            $row         = mysqli_fetch_object($res);
            $dprtmntid   = $row->dprtmnt;
            $dprtmntnm   = $row->dept_name;
            
            //--cheque type For Name
            $chqtype=$row->chqtyp;
    
            if($chqtype =='1'){
                $chqtypDetail = 'Security Deposit';
            }else if($chqtype =='2'){
                $chqtypDetail = 'Current Cheque';
            }else if($chqtype =='3'){
                $chqtypDetail = 'PDC Cheque';
            }else{
                $chqtypDetail = $chqtype;
            }
            $propstyp       = $row->propstyp;
            $rcrdid         = $row->id;
            $purposestoredid= $row->prpsnm;
            $prpsother      = $row->prpsother;
    
            $amount         = $row->amount;
            $orgid          = $row->organisation;
            $chq_request_number = $row->chquniqnm;
    
            $orgnm=mysqli_query($con,"SELECT organisation from prj_organisation where `status`='1' and id='$orgid'");
            $orgdetl    = mysqli_fetch_object($orgnm);
            $orgnm      = $orgdetl->organisation;
    
            if($purposestoredid==0) {
                $purposenm="OTHERS(SPECIFY DETAILS)";
            }else if($purposestoredid==2){  
                $purposenm="Insurance";
            }else if($purposestoredid==3){
                $purposenm="Finance";
            }else if($purposestoredid==4){  
                $purposenm="New account Opening";
            }else if($purposestoredid==5){  
                $purposenm="For Unsecured Loan";
            }else if($purposestoredid==6){  
                $purposenm="DD";                      //show purpose name
            }else if($purposestoredid==7){  
                $purposenm="FD";
            }else if($purposestoredid==8){  
                $purposenm="Vendor";
            }else if($purposestoredid==9){
                $purposenm="Transporter";
            }else if($purposestoredid==10){ 
                $purposenm="Employee";
            }else if($purposestoredid==1){ 
                $purposenm="SUPPLY";
            }
            if($propstyp=='1'){
                $partyoriginalid=$row->prtynm;
                $partyother='';
                    $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$partyoriginalid' ";
                    $res = mysqli_query($con, $sql);
                    $fthsplr = mysqli_fetch_object($res);                
                    $suplrnm=$fthsplr->supplier_name;
    
                $partyoriginalshow=$suplrnm;
            }else if($propstyp=='8'){
                $partyoriginalid=$row->prtynm;
                $partyother='';
                $sql = "SELECT `vendor_name` FROM prj_vendor  where `status`='1' and `id`='$partyoriginalid' ";
                $res = mysqli_query($con, $sql);
                $fthsplr = mysqli_fetch_object($res);                
                $suplrnm=$fthsplr->vendor_name;

                $partyoriginalshow=$suplrnm;
            }else{
                $partyoriginalid=0;
                $partyother=$row->prtyother;
                $suplrnm='';
                $partyoriginalshow=$partyother;   
            }
    
    
            //$deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` WHERE status='1' and orgname='$orgid'");
            $deptmntqry=mysqli_query($con,"SELECT x.*, y.bankname FROM `fin_bank` x, `fin_bankname` y WHERE x.nickname= y.id AND x.orgname='$orgid' AND x.status='1' GROUP BY x.nickname ORDER BY x.nickname ");
            $deptcnt=mysqli_num_rows($deptmntqry);
            if($deptcnt>0){
                $isuebnk="<option value=''>--Select Bank--</option>";
                while($data=mysqli_fetch_object($deptmntqry)){
                    $isuebnk.="<option value='".$data->nickname."'>".$data->bankname."</option>";
                }
            }else{
                $isuebnk="<option value=''>No Records Found</option>";
            }
            //--for project and sub project id
                        $test = "SELECT
                        
                            CASE
                                WHEN x.prjct = 0 AND x.propstyp IN ('1','8') THEN
                                (
                                    SELECT GROUP_CONCAT(y.pname ORDER BY y.pname ASC SEPARATOR ', ')
                                    FROM chq_rqentry_apnd a
                                    INNER JOIN prj_project y ON a.project = y.id
                                    WHERE a.chq_rqentryid = x.id
                                )
                                WHEN x.prjct IS NOT NULL AND x.prjct != 0 THEN p.pname
                                ELSE 'NA'
                            END AS project_names,
                        
                            CASE
                                WHEN x.prjct = 0 AND x.propstyp IN ('1','8') THEN
                                (
                                    SELECT GROUP_CONCAT(y.id ORDER BY y.pname ASC SEPARATOR ', ')
                                    FROM chq_rqentry_apnd a
                                    INNER JOIN prj_project y ON a.project = y.id
                                    WHERE a.chq_rqentryid = x.id
                                )
                                WHEN x.prjct IS NOT NULL AND x.prjct != 0 THEN p.id
                                ELSE NULL
                            END AS project_id,
                        
                            CASE
                                WHEN x.propstyp IN ('1','8') THEN
                                (
                                    SELECT GROUP_CONCAT(s.id ORDER BY s.spname ASC SEPARATOR ', ')
                                    FROM chq_rqentry_apnd b
                                    INNER JOIN prj_subproject s ON b.subprjId = s.id
                                    WHERE b.chq_rqentryid = x.id
                                )
                                WHEN x.subprjct IS NOT NULL AND x.subprjct != 0 THEN sp.id
                                ELSE NULL
                            END AS subproject_id,
                        
                            CASE
                                WHEN x.propstyp IN ('1','8') THEN
                                (
                                    SELECT GROUP_CONCAT(s.spname ORDER BY s.spname ASC SEPARATOR ', ')
                                    FROM chq_rqentry_apnd b
                                    INNER JOIN prj_subproject s ON b.subprjId = s.id
                                    WHERE b.chq_rqentryid = x.id
                                )
                                WHEN x.subprjct IS NOT NULL AND x.subprjct != 0 THEN sp.spname
                                ELSE 'NA'
                            END AS subproject_names
                        
                        FROM chq_rqentry x
                        
                        LEFT JOIN prj_project p
                            ON x.prjct = p.id
                        
                        LEFT JOIN prj_subproject sp
                            ON x.subprjct = sp.id
                        
                        WHERE x.status = '1'
                        AND x.id = '$nm' " ;
            $qry = mysqli_query($con, $test);
            $ftch_p_s = mysqli_fetch_object($qry);
    
            $prj_id               = $ftch_p_s->project_id;
            $subprj_id            = $ftch_p_s->subproject_id; 
            $prj_nm               = $ftch_p_s->project_names;
            $subprj_nm            = $ftch_p_s->subproject_names; 
    
        }else{
            $dprtmntid         = 0;   //deptid store
            $dprtmntnm         = "NA";   //dept name show
            $chqtype           = "NA";   //cheque type store and store
            $propstyp          = '';   // purpose type store 
            $purposenm         = '';     // purpose name store
    
            $amount            = 0;
            $purposestoredid   = '';  //
            $prpsother         = '';
            $suplrnm           = '';
            $partyoriginalid   = '';
            $partyother        = '';
            $partyoriginalshow = '';
            $orgid             = 0;
            $orgnm             = '';
            $isuebnk           = "<option>No Records Found</option>";
            $prj_id            = '';
            $subprj_id         = ''; 
            $prj_nm            = '';
            $subprj_nm         = ''; 
        }
    
        if($idpass !=''){
            $sqlqry = "SELECT sum(amount) as chqisuamnt FROM `chqissueentry` WHERE reqno='$nm' AND id!='$idpass' AND `approvestatus`!='6' ";
            $reslt = mysqli_query($con, $sqlqry);
            if(mysqli_num_rows($reslt) > 0){
                $row = mysqli_fetch_object($reslt);
                if($row->chqisuamnt!=''){
                    $prvchqisuamnt=$row->chqisuamnt;
                }else{
                    $prvchqisuamnt=0;
                }
                
            }else{
                $prvchqisuamnt=0;
            }
    
        }else{
            $sqlqry = "SELECT sum(amount) as chqisuamnt FROM `chqissueentry` WHERE reqno='$nm' AND `approvestatus`!='6'";
            $reslt = mysqli_query($con, $sqlqry);
            if(mysqli_num_rows($reslt) > 0){
                $row = mysqli_fetch_object($reslt);
                if($row->chqisuamnt!=''){
                    $prvchqisuamnt=$row->chqisuamnt;
                }else{
                    $prvchqisuamnt=0;
                }
                
            }else{
                $prvchqisuamnt=0;
            }
        }
    
    
        echo $dprtmntid."*".$dprtmntnm."*".$chqtype."*".$propstyp."*".$purposenm."*".$purposestoredid."*".$prpsother."*".$partyoriginalid."*".$partyoriginalshow."*".$partyother."*".$orgnm."*".$orgid."*".$amount."*".$isuebnk."*".$prvchqisuamnt."*".$chqtypDetail."*".$prj_id."*".$prj_nm."*".$subprj_id."*".$subprj_nm."*".$chq_request_number;
    }
?>