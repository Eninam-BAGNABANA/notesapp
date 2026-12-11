<!Doctype html>
<html>
<head>


	<title>Enregistrement du Produit</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="styles/style.css" />
</head>
<body>
        <form method="post" action="verification.php">

        <div class="commande">
            <h2 align="center">CONNEXION</h2>
            
                <table align="center">
                    <tr>
                        <td>Login :</td>
                        <td><input type="username" name="username" size="25" required=""></td>
                    </tr>

                   <tr>
                        <td>Mot de passe:</td>
                        <td><input type="password" name="pass" size="25" required></td>
                    </tr>



                   <tr>
                        <td><input type="submit" name="Connexion"></td>
                    </tr>
                </table>
                
                
        </div>
        <div class="imprime"> 
                    <button class="styled">Connecter</button>
        </div>

         <div class="precedent"> 
            <button class="styled" type="reset">Réinitialiser</button>      
        </div>
      
           
</body>
</html>