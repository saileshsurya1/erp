<?php
    require_once('../../../config.php');

    if(isset($_POST['chqbk_no_id'])){
        $chqbk_no_id = $_POST['chqbk_no_id'];
        $arrayName = array();
        $find=mysqli_query($con, "SELECT issudt,no_of_leaf,fst_chqkno,lst_chkbkno FROM `chq_bkentry` WHERE `id`='$chqbk_no_id' AND `apvl_status`='1'");
        if(mysqli_num_rows($find) > 0){   
            while($row=mysqli_fetch_object($find)){
                $arrayName['issudate'] = ($row->issudt !='') ? date('d/m/Y', strtotime($row->issudt)) : '';;
                $arrayName['leaf_no'] = $row->no_of_leaf;
                $arrayName['chqkno_1st'] = $row->fst_chqkno;
                $arrayName['lstchqno'] = $row->lst_chkbkno;

            }
            $chqnoqry=mysqli_query($con,"SELECT id,no_ofchq FROM `chq_bkno_list` WHERE `chqbkenty_id`='$chqbk_no_id' AND `status`='1' ");
            if(mysqli_num_rows($chqnoqry) > 0){
                $arrayName['chq_no']="<option value=''>--Select Cheque Number--</option>";
                while($data=mysqli_fetch_object($chqnoqry)){
                    $arrayName['chq_no'].="<option value='".$data->id."'>".$data->no_ofchq."</option>";
                }
            }else{
                $arrayName['chq_no']="<option value=''>No Records Found</option>";
            }

        }
        // echo "<pre>";
        // print_r($arrayName);
        echo json_encode($arrayName);
    }
?>