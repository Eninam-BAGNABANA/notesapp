<h3>Applications Compatibility</h3>
 
De nombreux problèmes peuvent survenir durant l’installation d’une application. Celle-ci peut par exemple essayer de copier des fichiers dans un répertoire appartenant à une ancienne version d’un système d’exploitation Microsoft, mais absent de Windows 10.<br>
Lors du développement le concepteur peut avoir fait appel à une fonction désormais inexistante.<br>
Comme la version du noyau du système d’exploitation Windows 10 est 10.0.10240, une application recherchant un ancien numéro de version pour s’exécuter sera dans l’incapacité d’effectuer cette opération.<br><br>



<b>Quelques méthodes permettant de corriger les problèmes de compatibilité</b><br>
<font color="green">
<ul>
<li>Utiliser les technologies de virtualisation (Hyper-V)<br>
<li>Configurer le programme : L’administrateur peut modifier les paramètres de l’application, comme les droits définis sur les fichiers et dossiers nécessaires à son fonctionnement
<li>Appliquer les mises à jour : les éditeurs de logiciels proposent aux utilisateurs de télécharger les mises à jour assurant ainsi la compatibilité de leurs produits.
<li>Désactiver le contrôle de compte utilisateur : En diminuant la sécurité apportée par le contrôle de compte utilisateur, un programme peut devenir pleinement fonctionnel.
<li>Exécuter Microsoft Application Compatibility Toolkit : ce logiciel regroupe différents outils pour résoudre les problèmes de compatibilité.
</ul>
</font>


<b>Assistant Compatibilité des programmes</b><br>
<font color="blue">
<ul>
<li>Clic droit sur le fichier exécutable<br>
<li>Propriétés<br>
<li>Compatibilité<br>
<li>Choisir le système d’exploitation approprie<br>
</ul>
</font>



<b>Application Compatibility Toolkit</b><br>
ACT est un ensemble d’outils de gestion des applications permettant de créer un inventaire des logiciels installés et de créer des rapports de compatibilité en vue d’une mise a niveau vers Windows 10. Il est fourni avec le kit ADK<br>
La console Microsoft Application Compatibility Manager nécessite <br>
<font color="blue">
<ul>
<li>Une base de données SQL Server
<li>Un dossier partagé pour stocker les journaux lies aux applications.
</ul>
</font>
ACT utilise le composant Framework Microsoft. NET<br><br>



L’outil suit un processus d’atténuation des problèmes de compatibilité applicative en 5 étapes<br>
<font color="blue">
<ul>
<li>Identification des applications installées sur les ordinateurs du parc informatique<br>
<li>Choix des applications à tester<br>
<li>Test des programmes sélectionnés précédemment<br>
<li>Analyse des résultats<br>
<li>Atténuation des problèmes a l’aide des méthodes de résolution fournies avec ACT
</ul>
</font>
<br><br>



L’outil propose aussi de corriger une application à l’aide d’un shim. Un shim est une portion de code injectée qui intercepte l’appel à une API (Application Programming Interface) et renvoie les réponses attendues par l’application cible.<br>
Compatibility Administrator génère les shims pour des applications répertoriées ou non. Utiliser le nœud Compatibility Fixes pour les visualiser.
En cliquant sur le bouton Search, l’administrateur sélectionne le programme qu’il souhaite analyser.<br>
Le bouton Fix sert à choisir les shims à appliquer à l’application préalablement sélectionnée<br><br>



<b>Prise en charge des applications 16 bits</b><br>
Windows 10 fournit un module prenant en charge l’exécution des anciennes applications 16 bits, depuis une version 32 bits du système. <br>
Par défaut cette fonctionnalité est désactivée. En utilisant une ancienne commande, comme <font color="blue">edit.com</font>, l’utilisateur est invité à activer la prise en charge des applications 16 bits. Cette action est à exécuter sous une version 32 bits de Windows 10.<br>
