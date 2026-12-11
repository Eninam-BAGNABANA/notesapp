<h3>PHP Functions</h3>

<h4>Arrêt prématuré d'un script</h4>
<font color="blue">die( messageErreur);</font> arrête un script et affiche un message d’erreur dans le navigateur.<br>
<font color="blue">exit();</font> l’arrête aussi mais sans afficher de message d’erreur<br>

<h4>Mailing Functions</h4>
NB: Configure php.ini file before<br><br>

<font color="blue">mail (<i>destinataire</i>, <i>objet</i>, <i>message</i> )<br></font>
<font color="blue">mail (<i>destinataire</i>, <i>objet</i>, <i>message</i>, <i>headers</i> )<br></font><br>


Example<br>
 mail("user1@one.bg", "Test de la commande mail", "Voici le corps du mail") ;<br>

<hr>
<font color="blue">echo 'Text'</font> : Donne en Output le texte intégral<br>
<font color="blue">echo "Text"</font> : Donne en output le texte et les valeurs des variables qui y sont incluses<br>