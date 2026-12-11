<h3>Layer 4: Transport</h3>

<h4>Protocoles de la couche transport</h4>
   
<font color="green">
<ul>
<li>Transmission Control Protocol (TCP)
<li>User Datagram Protocol (UDP)
</ul></font>

<h4>Choix du Protocole de la couche transport</h4>

<p>TFTP (surtout utilisé sur réseaux locaux) utilisera UDP, car on part du principe que les liaisons physiques sont suffisamment fiables et les temps de transmission suffisamment courts pour qu'il n'y ait pas d'inversion de paquets à l'arrivée. Ce choix rend TFTP plus rapide que le protocole FTP qui utilise TCP. A l'inverse, SMTP utilise TCP, car pour la remise du courrier électronique, on veut que tous les messages parviennent intégralement et sans erreurs</p>
