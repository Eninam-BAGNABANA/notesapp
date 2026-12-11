<h4>SSL Certificate file content</h4>
In order<br><br>

- Your site Certificate<br>
- CA Certificate Authority (intermediary)<br>
- CAA Root Certificate<br>



<h4>Convert pk12 file (passphrase needed)</h4>

<text ID="cmd">
# openssl pkcs12 -in www-notes-bg.p12 -nocerts -nodes -out www-notes-bg.key<br>
# openssl pkcs12 -in www-notes-bg.p12 -clcerts -nokeys -out www-notes-bg.crt<br>
# openssl pkcs12 -in www-notes-bg.p12 -cacerts -nokeys -chain -out www-notes-bg-ca-chain.crt<br>
</text>



<h4>Convert certificate and key to pfx format</h4>

<text ID="cmd"># openssl pkcs12 -export -out www-notes-bg.pfx -inkey www-notes-bg.key -in www-notes-bg.crt</text><br><br>

Put passphrase
