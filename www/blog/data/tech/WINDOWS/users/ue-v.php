
<h3>Microsoft User Experience Virtualization (UE-V)</h3>


<p>UE-V est une solution de virtualisation de l’état utilisateur à l’échelle de l’entreprise qui synchronise les paramètres d’application et système sur de nombreux périphériques dans un environnement de domaine</p>


Installer les agents UE-V  <br>
Prerequis<br>

<p>Outre les exigences pour les systèmes d’exploitation pris en charge, il n’y a pas d’exigences de mémoire à accès aléatoire (RAM - Random Access Memory) pour UE-V. Une fois l’agent UE-V installé, vous devez redémarrer l’ordinateur pour rendre l’agent UE-V opérationnel.</p>


Conditions préalables relatives à UE-V Windows PowerShell<br> 
Avant de pouvoir installer l’agent UE-V, vous devez installer <br>
<font color="green">
<ul>
<li>.NET Framework 4 ou une version ultérieure et 
<li>Windows PowerShell 3.0 ou version ultérieure.
</ul>
</font>


 <p>Une installation par défaut de Windows 10 et Windows 8.1 répond à ces exigences. Toutefois, sur Windows 7 SP1, vous devez d’abord installer Windows PowerShell 3.0 avant de pouvoir installer l’agent UE-V.</p> 



<h4>Synchronisation de l’horloge de l’ordinateur </h4>
<p>UE-V compare le temps local sur un ordinateur client avec l’horodatage des paramètres stockés dans un emplacement réseau pour décider si la synchronisation des paramètres est nécessaire. À cause de cela, les horloges des ordinateurs sur les ordinateurs clients UE-V doivent être synchronisées, ce qui est le comportement par défaut dans un environnement AD DS. Si les horloges des ordinateurs ne sont pas synchronisées, des paramètres plus anciens peuvent remplacer les paramètres les plus récents, ou bien des paramètres plus récents peuvent ne pas être stockés dans l’emplacement réseau. </p>



<h4>Services UE-V </h4>
<p>L’agent UE-V analyse les modifications apportées aux paramètres et les synchronise entre les ordinateurs. Il stocke les paramètres sur un emplacement réseau appelé emplacement de stockage des paramètres, et il synchronise périodiquement le cache local avec l’emplacement de stockage des paramètres. Lorsque vous démarrez une application, le service UE-V applique les paramètres de la mémoire cache locale et lorsque vous fermez une application, le service UE-V stocke les paramètres de l’application à l’emplacement de stockage des paramètres. </p>