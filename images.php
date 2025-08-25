<?php
if(isset($_FILES["Photo"]["type"]) && $_FILES["Photo"]["type"]!= null){
 if($_FILES["Photo"]["type"]=="image/jpeg"|| $_FILES["Photo"]["type"]=="image/png")
 {

 }
 else{
    echo "You have to upload images";
 }
 move_uploaded_file($_FILES["Photo"]["tmp_name"], "uploaded/".$_FILES["Photo"]["name"]);
}
?>

<html>
    <head><style>
        img{
            width: 100px;
            height: 100px;
            border: 1px solid black;
        }
        div{
            width: 100px;
            height: 100px;
            border: 1px solid black;

        }
        
         table{
            border: none;
            text-align: center;
            width: 300;
            margin-left: 70px;
            margin-top: 50px;
            background-color: #eeee77;
        }
    
        th{
            border-bottom: #555555 solid 1px;
        
        }

       
     </style></head><body><center><form method="post" enctype="multipart/form-data">
        <div><?php if(isset($_FILES["Photo"]["name"])){?>
            <img src="uploaded/<?=$_FILES["Photo"]["name"]?>"> <?php }?></div><br><br>
    <input type="file" name="Photo" onchange="document.forms[0].submit();"><br><br>
    <input type="submit" name="up" value="Upload">
    </form><table>
    <tr>
        <th class="toleft">NAME</th>
    </tr>
    <?php
$imgs = scandir("./uploaded");

foreach($imgs as $img){
    echo "<tr><td>". $img."</td></tr>";
}

?>
    </table></center></body>
</html>
