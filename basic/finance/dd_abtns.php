<?php include("../config.php");  ?>

<?php
if(isset($_POST['orgnioprt'])) {

$ddorgan = mysqli_real_escape_string($con, $_POST['orgnioprt']);

?>
     
       <span style="margin-left: 12px;">

       	<button id="ddrlive" class="btn btn-primary btn-md" style="font-weight: bold;">Live</button>

       	<button id="ddrclos" class="btn btn-danger btn-md" style="font-weight: bold;">Close</button>

       </span>

     <br><br>


     <div id="optrtbl"></div>


     <script type="text/javascript">
     	
     	$(document).ready(function(){

     		$("#ddrlive").click(function(){

     			var orgnlv= $("#orgnst").val();


			        if(orgnlv !=''){

			          $.ajax({
			        
			           async: true,  

			            url:"dd_operation.php",

			            data:{orgalive:orgnlv},

			            type:'POST',

			             success:function(data) {


			               $("#optrtbl").html(data);

			                 
			               $('#livedd').DataTable({
			   
			                pagingType: "full_numbers",
			                 stateSave: true
			   
			                    
			                 });

			             getlddTotala();
			           
			             }

			          })
			      

			        }

     		});
     		
     	});

     </script>

     <script type="text/javascript">
          function getlddTotala()
      {
        
        var actctol=0 ;

        
        $( ".ltol" ).each(function() {

               actctol += Number($( this ).text());
              
            });
        $('#totlv').text(actctol.toFixed(2));
      }
  
</script>

     <script type="text/javascript">
     	$(document).ready(function(){

     		$("#ddrclos").click(function(){

     			var orgcls= $("#orgnst").val();

                 
              
     			if(orgcls != ''){
                      
     				$.ajax({

                     async:true,

                     url:"dd_operation.php",

                     data:{orgclose:orgcls},

                     type:'POST',

                     success:function(data){

                         $("#optrtbl").html(data);

			               // alert(data);   
			               $('#closedd').DataTable({
			   
			                pagingType: "full_numbers",
			                 stateSave: true
			   
			                    
			                 });

                       getcddTotala();
                     }

     				})

     			}

     		});

     	});
     </script>

<script type="text/javascript">
          function getcddTotala()
      {
        
        var acttol=0 ;
        $( ".ctol" ).each(function() {

               acttol += Number($( this ).text());
              
            });
        $('#ctol').text(acttol.toFixed(2));
      }
  
</script>

<?php

}

 ?>

