<?php 
    require_once('../auth.php'); 
    require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
    require_once('../config.php'); 
?>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Master Finanace Module <Listing Page>
    # Page Name: fetchbank.php <self page name>
    # About Page: This page is used for autosearch bank name from database.
    # Creation By: Gayatri Gochhayat <who modify the page>
    # Creation Date: 2022-09-05 <page modification date>
    
    # Linked Page(s): add_banknm.php <pages name that link with this page>
    # Database Tables: mst_fin_bankname.
     <tables name that link with this page>
    -->
    <?php 
       function bankname($con , $term){   
        $query = "SELECT * FROM fin_bankname WHERE bankname LIKE '%".$term."%' ORDER BY bankname ASC";
        $result = mysqli_query($con, $query);  
        //$data = mysqli_fetch_all($result,MYSQLI_ASSOC);
        $data = mysqli_fetch_object($result);
        return $data;   
    }

    if (isset($_GET['term'])) {
        $term = $_GET['term'];
        $query = "SELECT * FROM fin_bankname WHERE bankname LIKE '%".$term."%' ORDER BY bankname ASC";
        $fetdptqry = mysqli_query($con, $query);
          $skillData = array();
        while ($getdptj = mysqli_fetch_assoc($fetdptqry)) {
            $data['id'] = $getdptj['id']; 
            array_push($skillData, $data); 
        }
    }
     echo json_encode($skillData);
    /*$searchTerm = $_GET['term']; 
    $query = $db->query("SELECT * FROM fin_bankname WHERE bankname LIKE '%".$searchTerm."%' AND status = 1 ORDER BY bankname ASC"); 
    $skillData = array();
    if($query->num_rows > 0){ 
        while($row = $query->fetch_assoc()){ 
            $data['id'] = $row['id']; 
            $data['value'] = $row['bankname']; 
            array_push($skillData, $data); 
        } 
    } 
    echo json_encode($skillData); */
    ?>
