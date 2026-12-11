
<?php
require_once "redirection.php";
            $servname = 'localhost';
            $dbname = 'GestionProd';
            $user = 'root';
            $pass = 'root';
            $table = 'produit';
 
            $idp=$_POST['id'];
            $lib=$_POST['lib'];
            $qt=$_POST['qt'];
            $pu=$_POST['pu'];
            
            try{
                $dbco = new PDO("mysql:host=$servname;dbname=$dbname", $user, $pass);
                $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $sql = $dbco->query ("INSERT INTO $table (id, designation, stock, prix) VALUES ($idp,'$lib',$qt,$pu)");
                
                  $sql->execute();
                echo 'SUCCES:Produit ajoutée dans la table';
            }
            
            catch(PDOException $e){
              echo "Erreur : " . $e->getMessage();
            }
        ?>