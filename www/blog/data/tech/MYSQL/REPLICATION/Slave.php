<h3>Slave Server</h3>


<text ID="cmd">
STOP SLAVE;<br>
START SLAVE;<br>
</text>




<text ID="cmd">SHOW SLAVE STATUS\G;</text>

<h4>Settings</h4>

<pre>
`Seconds_Behind_Master`                        Nombre de secondes de retard par rapport au master. Si NULL, la réplication est cassée. 
 `Last_IO_Error`                                Montre la dernière erreur d'entrée (lecture) du binaire du master.                      
 `Last_SQL_Error`                               Montre la dernière erreur SQL qui a empêché l’exécution d’un événement.                 
 `Relay_Log_Space`                              Taille du relay log — peut indiquer s’il est en train de s’accumuler.                   
 `Read_Master_Log_Pos` + `Exec_Master_Log_Pos`  Différence entre les deux = décalage de réplication.                                    
 `Slave_IO_Running`  `Slave_SQL_Running`       Doivent être `Yes`. Si l’un est `No`, la réplication est interrompue.                   
 `Retrieved_Gtid_Set`  `Executed_Gtid_Set`     Si vous utilisez GTID, comparez-les.  	
	
</pre>
