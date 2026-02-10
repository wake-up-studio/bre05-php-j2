<?php
    if($_POST["password"]===$_POST["confirm-password"]){
        echo "Vérification des mots de passe : OK <br>";
    }
    
    else{
        echo "Vérification des mots de passe : NOK";
    }
            
    if(isset($_POST["newsletter"])){
        echo "Email : {$_POST["email"]} | Password : {$_POST["password"]} | Newsletter : Yes";
    }
    else{
        echo "Email : {$_POST["email"]} | Password : {$_POST["password"]} | Newsletter : No";
    }
?>