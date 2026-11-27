<?php include("../../config.php");  ?>

<?php
if(isset($_POST['orgnbg'])) {

$bgorgan = mysqli_real_escape_string($con, $_POST['orgnbg']);

?>
     
       <span style="margin-left: 12px;">

       	<button id="bglive" class="btn btn-primary btn-md" style="font-weight: bold;">Live</button>

       	<button id="bgclos" class="btn btn-danger btn-md" style="font-weight: bold;">Close</button>

       </span>

     <br><br>


     <div id="chktbl"></div>


     <script type="text/javascript">
     	
     	$(document).ready(function(){

     		$("#bglive").click(function(){

     			var orgnlv= $("#orgns_bg").val();


			        if(orgnlv !=''){

			          $.ajax({
			        
			           async: true,  

			            url:"bg_operatntbl.php",

			            data:{orgalive:orgnlv},

			            type:'POST',

			             success:function(data) {


			               $("#chktbl").html(data);

			                 
			               $('#livebg').DataTable({
			   
			                pagingType: "full_numbers",
			                 stateSave: true
			   
			                    
			                 });

			             getlbgTotala();
			           
			             }

			          })
			      

			        }

     		});
     		
     	});

     </script>

     <script type="text/javascript">
          function getlbgTotala()
      {
        
        var actctol=0 ;

        
        $( ".lvtol" ).each(function() {

               actctol += Number($( this ).text());
              
            });
        $('#totlv').text(actctol.toFixed(2));
      }
  
</script>

     <script type="text/javascript">
     	$(document).ready(function(){

     		$("#bgclos").click(function(){

     			var orgncls= $("#orgns_bg").val();

                 
              
     			if(orgncls != ''){
                      
     				$.ajax({

                     async:true,

                     url:"bg_operatntbl.php",

                     data:{orgclose:orgncls},

                     type:'POST',

                     success:function(data){

                         $("#chktbl").html(data);

			               // alert(data);   
			               $('#closebg').DataTable({
			   
			                pagingType: "full_numbers",
			                 stateSave: true
			   
			                    
			                 });

                       getcbgTotala();
                     }

     				})

     			}

     		});

     	});
     </script>

<script type="text/javascript">
          function getcbgTotala()
      {
        
        var acttol=0 ;
        $( ".clstol" ).each(function() {

               acttol += Number($( this ).text());
              
            });
        $('#ctotal').text(acttol.toFixed(2));
      }
  
</script>

<?php

}

 ?>

