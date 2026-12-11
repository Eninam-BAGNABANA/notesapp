<?php
session_start();
if(!isset($_SESSION['username']))
{
   header("location:connexion.php"); 
}


?>

<!Doctype html>
<html>
<head>
	<title>Enregistrement du Produit</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="styles/style.css" />
</head>
<body>



        <form method="post" action="produit.php">

        <div class="commande">
            <h2 align="center">INFORMATIONS DU PRODUIT</h2>
            <table align="center">
                <tr bgcolor="teal">
                    <th>ID</th><th>Designation</th><th>Quantite</th><th>Prix Unitaire</th>
                </tr>
                    <td><input type="text" name="id" size="6"></td>
                    <td><input type="text" name="lib" size="60" required></td>
                    <td><input type="number" name="qt" size="10" required></td>
                    <td><input type="number" name="pu" size="12" required></td>

                    <td><a href="deconnexion.php">Deconnexion</a></td>



            </table>
        </div>
        <div class="imprime"> 
                    <button class="styled">Ajouter</button>
        </div>

         <div class="precedent"> 
            <button class="styled" type="submit">Deconnexion</button>      
        </div>
      
           
</body>
</html>