
<h3>Scanstate</h3>
Syntax<br>
<font color="blue">scanstate <i>store-path</i> <i>options</i></font><br><br>


scanstate \\server\share\migration\mystore /i:migapp.xml /i:migdocs.xml /o /config:config.xml /v:13 /encrypt /key:"mykey"<br>

<h4>Options</h4>

<font color="blue">/o</font>  Required to overwrite any existing data in the migration store or Config.xml file. If not specified, the ScanState command will fail if the migration store already contains data. You cannot use this option more than once on a command line.<br><br>


<font color="blue">/i:migapp.xml</font><br><br>

<font color="blue">/i:migdocs.xml</font><br><br>

<font color="blue">/i:miguser.xml</font><br><br>

<font color="blue">/localonly</font>  Migrates only files that are stored on the local computer, regardless of the rules in the .xml files that you specify on the command line. 


