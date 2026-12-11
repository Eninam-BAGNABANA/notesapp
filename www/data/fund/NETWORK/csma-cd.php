<h3>Carrier Sense Multiple Access with Collision Detection (CSMA/CD)</h3>


protocole utilisé dans les réseaux ethernet pour éviter la transmission simultanée


<h4>Fonctionnement</h4>
écoute du réseau avant transmission<br>
écoute du réseau lors transmission<br>
arret de toute transmission en cas de collision<br>



<h4>Gestion des collisions</h4>
When a collision occurs on an Ethernet LAN, the following happens:<br><br>

<font color="green">
1. A jam signal informs all devices that a collision occurred.<br>
2. The collision invokes a random backoff algorithm.<br>
3. Each device on the Ethernet segment stops transmitting for a short time until its backoff timer expires.<br>
4. All hosts have equal priority to transmit after the timers have expired.<br>
</font>

Hub (CSMA/CD)