<h3>MySQL Connection</h3>
<h4>Connexion a la DB</h4>

<h4>Method 1: POO</h4>
<font color="blue">$conn = new mysqli(<i>host</i>,<i>user</i>,<i>pass</i>,<i>database</i>);</font>// Create connection to database<br>
<font color="blue">if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }</font>// Check connection<br><br>

$result = $conn->query($sql); SQL Query Result<br>
$result->fetch_assoc(); <br>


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


$conn = new mysqli(host,user,pass,$db);// Create connection to database
$conn->connect_error : System database connection error message variable in error case


<h4>Queries Errors management</h4>

die("TEXT"); Stop script execution and display texte on page<br>
Examples<br>
die("Database Connection failed");<br>
die("Query failed");<br>