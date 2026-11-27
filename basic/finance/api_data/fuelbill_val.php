<!DOCTYPE html>
<html>
    <head>
        <title>Fuel Bill</title>
    </head>
    <body>
    
        <h3>Upload Fuel Bill </h3>
        
        <input type="file" id="bill_image" name="bill_image" >
        <!--accept="image/*"-->
        <div id="response"></div>

        <script>
            document.getElementById("bill_image").addEventListener("change", function(){
                let file = this.files[0];
                if (!file) return;
        
                let formData = new FormData();
                formData.append("image", file);
        
                fetch("https://sieplindia.co.in/test1/validate.php", {
                    method: "POST",
                    headers: {
                        "x-api-key": "fuel_sec_8f9a2b3c4d5e6f7a8b9c0d1e2f3a4b5c"
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById("response").innerHTML =
                        "<pre>" + JSON.stringify(data, null, 2) + "</pre>";
                    //console.log(data);
                    
                    /*let responseDiv = document.getElementById("response");
                    if (data.status === "success" && data.result == 1){
                        responseDiv.innerHTML = "<h2 style='color:green;'> Bill Verified.</h2>";
                    }else{
                        responseDiv.innerHTML = "<h2 style='color:red;'> The bill is invalid. </h2>";
                    }*/
                    
                })
                .catch(error => {
                    console.error("Error:", error);
                    document.getElementById("response").innerHTML =
                        "<h3 style='color:red;'>Error: " + error + "</h3>";
                });
            });
        </script>
    
    </body>
</html>



