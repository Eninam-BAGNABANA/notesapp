<text ID="cmd">  
# openssl rsa -noout -modulus -in server.key | openssl md5<br>
# openssl x509 -noout -modulus -in server.crt | openssl md5<br>
</text>
Comparer les 2 Output s'ils sont les memes ca signifie qu' il ya correspondance entre la clef et le certificat<br><br>



<text ID="cmd"> # openssl x509 -in server.crt -text -noout</text> // details on certificate (Validity, algorithm, Issuer, ...)<br>
<text ID="cmd">  # openssl rsa -in private.key -text -noout</text> // details on Key (How many of bits 2048, 4096,...)<br>

<text ID="cmd">  # openssl rsa -in privateKey.key -check</text> // Verifier si la clef est correcte<br><br>


Infos Certificats d' Un site Web<br>
<text ID="cmd">  
# curl -L -v -s https://smtplogs.francechimie.fr 1>/dev/null :<br>
# openssl s_client -connect www.chimie-idf.fr:443 | openssl x509 -noout -dates<br>
</text>








