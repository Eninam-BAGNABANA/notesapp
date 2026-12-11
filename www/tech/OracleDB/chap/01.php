<h1>Chapter 01: Architecture de la base de données Oracle</h1>

<hr><?php  include ($dboracle."DB-Architecture/Architecture.php");  ?>
<hr><?php  include ($dboracle."DB-Architecture/Instance.php");  ?>
<hr><?php  include ($dboracle."DB-Architecture/Database.php");  ?>




<font color="blue">commit;</font> Terminer la transaction<br>
<font color="blue">rollback;</font> annuler la transaction si on n'avait pas encore fait un commit<br><br>

Transaction : une ou plusieurs instructions<br><br>


Large Pool : pour les backup<br>
Stream Pool: pour la réplication des données<br>


Le commit enrégistre les transactions sur la mémoire. tant qu on ne fait pas le commit les transations ne seront pas enrégistrées en mémoire il est possible de les annuler<br><br>

Le checkpoint copie les pages modifiées de la mémoire sur le disque
il analyse s'il ya des pages non modifiées plus la peine de faire la copie intacte sur le disque<br><br>

Lorsque le mémoire est pleine les pages les moins utilisées sont libérées<br><br>

Lorsqu'on arrête Oracle le checkpoint s exécute avant l'arrêt<br><br>


savepoint : section de sauvegarde<br>
rollback to savepoint TATA : annuler toutes les instructions après le savepoint TATA<br><br>


Base de données : ensemble de fichiers sur le disque


Oracle manipule des tablespaces
Un tablespace est composé d'un ensemble de fichiers