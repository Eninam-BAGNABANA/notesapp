<h4>Use pfx format Certificate</h4>


<ol>
	<li>Extraire la clef du fichier pfx<br>
<text ID="cmd"># openssl pkcs12 -in <text ID="var1">certificate.pfx</text> -nocerts -out <text ID="var1">www.bird.bg.key</text></text><br><br>

<li>Extraire le fichier crt du fichier pfx<br>
<text ID="cmd"># openssl pkcs12 -in <text ID="var1">www.bird.bg.pfx</text> -clcerts -nokeys -out <text ID="var1">www.bird.bg.crt</text></text><br><br>

<li>Si vous souhaitez supprimer le mot de passe de la clé privée, utilisez la commande suivante :<br>
<text ID="cmd"># openssl rsa -in <text ID="var1">fichier-cle-privee.key</text> -out <text ID="var1">fichier-cle-privee-sans-mot-de-passe</text>.key</text><br><br>

<li>Entrez le mot de passe configuré lors de l’extraction de la clé privée.<br><br>

</ol>

<hr>
<h4>Check Your Website  SSL Certificate Infos</h4>
<text ID="cmd"># curl -L -v -s https://<text ID="var1">www.bird.bg</text> 1>/dev/null</text>   <br>
<text ID="cmd"># openssl s_client -connect <text ID="var1">www.bird.bg</text>:443  | openssl x509 -noout -dates</text> <br><br>

Details on certificate (Validity, algorithm, Issuer, ...)<br>
<text ID="cmd"># openssl x509 -in <text ID="var1">server.crt</text> -text -noout</text>   <br><br> 

Details on Key (How many of bits 2048, 4096,...)<br>
<text ID="cmd"># openssl rsa -in <text ID="var1">private.key</text> -text -noout</text>    <br><br>

Verifier si la clef est correcte<br>
<text ID="cmd"># openssl rsa -in <text ID="var1">privateKey.key</text> -check </text>   <br><br>