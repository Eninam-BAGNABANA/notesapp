<h3>Quality of service (QoS)</h3>

<p>Quality of service (QoS) se réfère à la façon dont les ressources sont contrôlées afin de maintenir la qualité des services. Il s'agit essentiellement de donner une priorité différente à un ou plusieurs types de trafic pour différentes applications, flux de données ou utilisateurs afin de leur garantir un certain niveau de performance.</p>

Les méthodes QoS se concentrent sur les problèmes pouvant affecter les données lors de leur passage sur un câble réseau:<br><br>

<font color="blue">Delay</font> Les données peuvent rencontrer des congestions sur des lignes ou prendre une route moins idéale vers la destination. Ces retards peuvent faire échouer certaines applications, telles que la VoIP. C'est la meilleure raison de mettre en œuvre la qualité de service (QOS) lorsque des applications en temps réel sont utilisées dans le réseau, afin de prioriser le trafic sensible au délai.<br><br>

<font color="blue">Dropped Packets</font> Certains routeurs rejettent des paquets s'ils reçoivent un paquet alors que leur mémoire tampon est pleine. Si l'application attend les paquets mais ne les reçoit pas, elle demandera généralement que les paquets soient retransmis, ce qui est une autre cause fréquente de retard des services. Avec la qualité de service, en cas de conflit sur un lien, le trafic moins important est retardé ou abandonné en faveur d'un trafic important sensible aux délais.<br><br>

<font color="blue">Error</font> Les paquets peuvent être corrompus en transit et arriver à la destination dans un format inacceptable, nécessitant à nouveau la retransmission et entraînant des retards tels que la vidéo et la voix.<br><br>

<font color="blue">Out-of-Order Delivery</font> c´est également le résultat de paquets prenant des chemins différents à travers le réseau vers leurs destinations. L'application à la réception doit les rassembler dans le bon ordre pour que le message soit compréhensible. Donc, s'il y a des retards importants ou si les paquets sont réassemblés dans le désordre, les utilisateurs remarqueront probablement une dégradation de la qualité de leur application.<br><br>

QoS peut garantir que les applications avec un niveau de prévisibilité requis recevront la bande passante nécessaire pour fonctionner correctement.<br><br>

