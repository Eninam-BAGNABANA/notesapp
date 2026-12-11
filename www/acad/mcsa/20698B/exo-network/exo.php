<h3>Exercise: Networking</h3>

<ol>
<li>Installer 2 machines virtuelles avec les paramètres suivants<br>

Desktop 1
<ul>
<li>RAM: 2Go
<li>HDD: 40 Go
<li>name: desk-PC1
<li>IP: 192.168.7.10
</ul><br>

Desktop 2
<ul>
<li>RAM: 2Go
<li>HDD: 40 Go
<li>name: desk-PC2
<li>IP: 192.168.7.20
</ul>

<br>VMNet 2: 192.168.7.0/24<br>

<li>Tester la connectivité réseau entre Desktop 1 et Desktop 2
<li>Enrégistrer les machines desk-PC1 et desk-PC2 dans le fichier "hosts" de desk-PC1 puis dans celui de desk-PC2
<li>Depuis le cmd de desk-PC1 taper la commande "ping desk-PC1" puis "ping desk-PC2" 
<li>Ajouter sur desk-PC1 une nouvelle carte reseau placee sur le commutateur en mode bridge de VMWare
<li>Configurer cette nouvelle carte reseau en DHCP puis Verifier la configuration de la carte
<li>Toujours sur desk-PC1 Ouvrir le navigateur web Edge et acceder a la page "https://www.microsoft.com"
<li>Afficher la table de routage
<li>Afficher le liste des équipements traversés par les paquets pour arriver sur "www.google.tg"
</ol>


