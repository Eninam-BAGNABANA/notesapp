<h3>Troubleshooting</h3>

<h4>Repare corrupted table</h4>

<font color="red">MyISAM Engine</font><br><br>

<text ID="cmd">REPAIR TABLE nom_de_la_table;</text>   <br><br>



<font color="red">InnoDB Engine</font><br><br>
  * un `CHECK TABLE` suivi d’un `OPTIMIZE TABLE`, ou
  * une restauration depuis un dump si corruption avancée.<br><br>

<text ID="cmd">
CHECK TABLE nom_table;<br>
OPTIMIZE TABLE nom_table;<br>
</text><br>

Ou dump + recreate si corruption sévère.