<?php

            $servname = 'localhost';
            $dbname = 'GestionProd';
            $user = 'root';
            $pass = 'root';
            $table = 'user';
 
            $username=$_POST['username'];
            $passe=$_POST['pass'];
        
            
            try{
                $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
                $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $sql = $dbco->query("SELECT  * FROM $table WHERE username = '$username' and passe='$passe'"); 

                $sql->execute();

                if ($rows = $sql->fetch())
                {

                session_start();

                $_SESSION['username']=$username;

                $_SESSION['prenom']=$rows['prenom'];

                header("location:accueil.php");

                }
                else  header("location:connexion.php");


            }
            
            catch(PDOException $e){
              echo "Erreur : " . $e->getMessage();
            }
?>