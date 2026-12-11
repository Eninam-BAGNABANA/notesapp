<h3>Secure Sockets Layer (SSL)</h3>


<h4>Historique</h4>
<p>SSL (pour l’anglais Secure Socket Layer) fut con¸cu par Netscape pour sécuriser les transactions
commerciales sur son navigateur Netscape Navigator 1.1, alors le leader du march´e en 1994,
en rempla¸cant http par https (avec ‘s’ pour secure). La première version, maintenant connue
sous le nom de SSLv1, de 1994 n’a pas été diffusée. La seconde version, SSLv2, a été diffusée en
novembre 1994 [HIC–95] et une implémentation a été intégrée dans le navigateur en mars 1995.
Wagner et Goldberg [GW–96] ont trouvé une faille de sécurité, due au générateur de
nombres pseudo-aléatoires utilisé, qui permettait de casser une connexion SSL en moins d’une heure.</p>

<p>Netscape recruta un consultant en sécurité bien connu, Paul Kocker, pour travailler avec
Allan Freier et Phil Karlton afin de développer une nouvelle version de SSL. Cette troisième
version, SSLv3 [FKK–96], est sortie fin 1995.
Microsoft a con¸cu également un protocole analogue, PCT pour Private Communicatio Technology, également en 1995 [BLSSY–95].
En mai 1996, l’Internet Engineering Task Force (IETF) a mis en place un groupe de travail
Transport Layer Security (TLS) pour standardiser les protocoles du type SSL. TLS a été publié
comme [RFC 2246] en janvier 1999, avec peu de différences par rapport à SSLv3.</p>



<p>SSL repose  sur le  principe théorique suivant : cryptage des données et transmission de la clé à
distance. Nous allons détailler les principes théoriques sur lesquels ces solutions
reposent puis plus en détail un de ces protocoles, à savoir SSL.</p>


Check conformity between Certificate and Key. Outputs must be the same<br><br>
<text ID="cmd">
# openssl rsa -noout -modulus -in <text ID="var1">Private_key.key</text> | openssl md5<br><br>

# openssl x509 -noout -modulus -in <text ID="var1">Certificate.crt</text> | openssl md5<br><br>
</text><br><br>


<hr>
<b>Check SSL Config and Vulnerabilities</b><br><br>

<a target="_blank" href="https://www.ssllabs.com/">https://www.ssllabs.com/</a>  <br><br>
TLS v1.0 Test
<text ID="cmd"># openssl s_client -tls1 -connect <text ID="var1">www.bird.bg</text>:443 &lt;  /dev/null</text> <br><br>

TLS v1.1 Test
<text ID="cmd"># openssl s_client -tls1_1 -connect <text ID="var1">www.bird.bg</text>:443 &lt; /dev/null</text> <br><br>

TLS v 1.2 Test
<text ID="cmd"># openssl s_client -tls1_2 -connect <text ID="var1">www.bird.bg</text>:443 &lt; /dev/null</text> <br><br>

TLS v 1.3 Test
<text ID="cmd"># openssl s_client -tls1_3 -connect <text ID="var1">www.bird.bg</text>:443 &lt; /dev/null</text> <br><br>