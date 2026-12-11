<h3>MySQL Connection</h3>
Connexion a la DB

<h4>Method 1</h4>

<font color="blue">$c = mysql_connect("localhost", "root", "");</font><br>

<h4>Method 2</h4>
more secure for connexion infos. Connexion infos are in vars-value.inc.php file with define setting and file included
with include_once<br><br>

<b>/model/vars-value.inc.php</b> file<br>
<hr>
<b><</b>?php<br>
define("host","localhost");<br>
define("user","root");<br>
define("pass","");<br>
?><br>
<hr>


<font color="blue">include_once ($_SERVER["DOCUMENT_ROOT"]."/model/vars-value.inc.php");<br>
$c = mysql_connect(host,user,pass);</font><br>
