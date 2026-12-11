<h3>Get Free SSL Certificate</h3>
Let's Encrypt <a target="_blank" href="https://letsencrypt.org/" >https://letsencrypt.org/</a><br><br>
Methods<br>
- acme<br>
- certbot<br><br>

<hr><h4>acme Tool</h4>
Renouvellement<br>
Renouvellement du certificat<br>
<text ID="cmd"># /root/.acme.sh/acme.sh --renew -d <text ID="var1">www.bird.bg</text></text> <br><br>          


Renouvellement du certificat plus de 30 jours avant la fin (delay for Auto-renewal)<br>
<text ID="cmd"># /root/.acme.sh/acme.sh --renew -d <text ID="var1">www.bird.bg</text> --force</text>    <br>


<hr><h4>certbot Tool</h4>
Vhosts Keys Directory : /etc/letsencrypt/live/<br><br>

Modes<br>
-Standalone<br>
-Webroot<br><br>

Standalone : Ideal when there's **no existing web server** or you can **stop it**<br>
<text ID="cmd"># certbot certonly --standalone -d <text ID="var1">yourdomain.com</text></text><br><br>

Webroot : Ideal when the web server is **always running**<br>
<text ID="cmd"># certbot certonly --webroot -w /var/www/html -d <text ID="var1">yourdomain.com</text></text><br><br>

Certbot uses the **existing web server** (Apache, Nginx, etc.) to place the challenge files in the `.well-known/acme-challenge/` directory within the web root (`docroot`). <br>
Let's Encrypt then accesses this directory over HTTP to verify domain ownership.<br><br>


Renew certificates<br>
<text ID="cmd"># certbot renew</text><br><br>



Force Renewal before delay : <br>
<text ID="cmd"># certbot renew --force-renewal</text><br>
<text ID="cmd"># certbot renew --dry-run</text> (--dry-run option to test actions effects)<br>