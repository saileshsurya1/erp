<?php
require_once('../auth.php'); 
require_once('../config.php'); 

 function zipFilesAndDownload($file_names,$archive_file_name,$file_path)
{


    $zip = new ZipArchive();
    //create the file and throw the error if unsuccessful
    if ($zip->open($archive_file_name, ZIPARCHIVE::CREATE | ZIPARCHIVE::OVERWRITE )!==TRUE) {
        exit("cannot open <$archive_file_name>\n");
    } 
   // echo'<pre>';
    //print_r($file_names);
    //add each files of $file_name array to archive
    foreach($file_names as $files)
    {
        $zip->addFile($file_path.$files,$files);

    }
    $zip->close();
    //then send the headers to foce download the zip file
    header("Content-type: application/zip"); 
    header("Content-Disposition: attachment; filename=$archive_file_name"); 
    header("Pragma: no-cache"); 
    header("Expires: 0"); 
    readfile("$archive_file_name"); 
    exit;
}


   if(isset($_GET['doc_id'])) {  
     $doc_id=$_GET['doc_id']; 
     $dep_id=$_GET['dep_id'];  

 $files = mysqli_query($con,"SELECT * FROM `doc_formdata` WHERE `doc_id`= '$doc_id' and `dep_id`= '$dep_id'");
                                              
   while($fetch=mysqli_fetch_object($files)){

      $file_name = $fetch->fields_value;

      $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                                           
     if($ext==''){

       "Invalid download";

      }else{
      
       $file_names[] = $fetch->fields_value;

  }
  
  }

//echo'<pre>';
//print_r($file_names);

    $archive_file_name='zipped.zip';
    $file_path='upload/';
   

 zipFilesAndDownload($file_names,$archive_file_name,$file_path);
 
}





?>