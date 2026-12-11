<h4>Variables prédéfinies</h4>
<p>PHP dispose d'un grand nombre de variables prédéfinies. Ces variables sont généralement de type scalaire ou des tableaux. Elles sont souvent de type superglobales, c'est à dire accessible depuis n'importe où sans notion de portée. Voici quelques tableaux prédéfinis (voir au point Tableaux pour comprendre leur utilisation).</p>

• $_GLOBALS : tableau des variables globales. La clé est le nom de la variable.<br>
• $_SERVER : variables fournies par le serveur web, par exemple 'SERVER_NAME'<br>
• $_GET : variables fournies par HTTP par la méthode GET (formulaires)<br>
• $_POST : idem mais pour la méthode POST<br>
• $_COOKIE : les variables fournies par un cookie<br>
• $_FILES : variables sur le téléchargement d'un fichier (upload)<br>
• $_ENV : accès aux variables d'environnement du serveur<br>
• $_SESSION : les variables de session (voir cours sur les sessions)<br>


phpinfo()permet d’afficher une multitude de variables d’environnement ainsi que bien d’autres informations sur la configuration du serveur Apache) 

$PHP_SELF : nom du script en cours􀂃<br>
$HTTP_ACCEPT: liste des types MIME supportés par le client􀂃<br>
$HTTP_USER_AGENT: signature du navigateur du client􀂃<br>
$REMOTE_ADDR: adresse IP du client􀂃<br>
$QUERY_STRING: chaîne au format URL contenant les paramètres passés à la page en cours􀂃<br>
HTTP_HOST   server name<br>
$HTTP_REFERER: URL de la source ayant renvoyée le client sur la page en cours (en l’analysant, on peut connaître le moteur de recherche utilisé ainsi que les mots clés entrés par l’internaute, s’il vient effectivement d’un moteur de recherche; permet d’évaluer la qualité du référencement d’un site web)<br><br>


echo $_SERVER["PHP_SELF"];<br>
echo $_SERVER["HTTP_USER_AGENT"];<br>