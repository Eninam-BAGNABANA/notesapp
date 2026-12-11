
<h1>Chapter 02 Performing post-installation configuration</h1>

<hr><h2>Sommaire</h2>
<font color="green">
Lesson 1: Overview of management tools<br>
Lesson 2: Customizing the user interface<br>
Lesson 3: Managing devices, device drivers, and services<br>
Lesson 4: Configuring features, mobility, and power options<br>
Lesson 5: Overview of Client Hyper-V<br><br>
</font>


<hr><h2>Lesson 1 Overview of management tools</h2>
<b>Management Tools</b><br>
<ul>
<li>Windows 10 Settings app<br>
<li>Control Panel<br>
<li>Windows PowerShell<br>
<li>Scheduling tasks<br><br>
</ul>


<b>Windows 10 Settings app</b><br>
You can access the Settings app by using any one of the following steps:<br>
Open Action Center, and in the lower portion, click the All settings tile.<br>
Click Start, and then click Settings icon on the menu.<br>
Type Settings in the search box located on the taskbar, and then press the Enter key.<br><br>

<b>Windows PowerShell</b><br>
Windows PowerShell is an integrated shell environment that enables scriptable, flexible, and comprehensive management of Windows 10.<br>
Windows operating-system integration. Windows PowerShell 5.0, the most recent version, is part of Windows 10.<br><br>

<font color="brown">Remote management capability.</font> <br>
You can use Windows PowerShell to manage remote computers, provided remote management is enabled, 
and the user who is performing the remote management has the proper authorization.<br><br>
 
<font color="brown">Script-based execution.</font> <br>
You can use Windows PowerShell scripts to build automation and complex logic into management tasks.<br><br>


<b>Scheduling tasks</b><br>
The ability to schedule tasks can be very useful to administrators who are very busy. <br>
Windows 10 enables you to configure a scheduled event by using the Task Scheduler. <br>
To open Task Scheduler, click Start, and then scroll through the apps list. <br>
In the Windows Administrative Tools folder, click Task Scheduler.<br><br>


<hr><h2>Lesson 2 Customizing the user interface</h2>
Le bureau (affiche dès l’ouverture de session contrairement à Windows 8)<br>
Menu démarrer (Clic droit, Clic gauche) <br>
Epingler une application, <br>
Supprimer du menu, <br>
Redimensionner<br>
Utilisation des vignettes<br>
Avec Windows 10, les vignettes peuvent posséder 4 tailles distinctes (petit, moyen, large, grand)<br>
Visualiser les applications en cours d’exécution<br>
Ajouter un nouveau bureau virtuel<br>

Personnaliser l’interface utilisateur<br><br>


<b>Screen Resolution</b><br>
La résolution maximale gérée par Windows 10 pour un PC est 8K (7680 x 4320) sur un écran externe branche et 4K (3840 x 2160) pour les tablettes/smartphones.<br>
Pour utiliser 2 applications cote a cote, il suffit de glisser sans relâcher la fenêtre de l’application vers la gauche ou la droite de l’écran. <br>
L’application utilisera la moitie de la surface d’affichage.<br>
Il est possible d’afficher une application sur un quart de l’écran en appliquant la même procédure que précédemment. Ce mode d’affichage nécessite une résolution minimale de 1024 x 768 pixels. Pour redimensionner faites glisser le séparateur vertical ou horizontal représenté par la bordure de fenêtre<br>
Si vous exécutez une troisième application, cette dernière s’affichera au-dessus des 2 autres. <br>
Si vous voulez afficher 4 applications cote a cote, faites glisser successivement les applications sur les quarts de l’écran.<br><br>


Zone de recherche<br>
Offre la possibilité de trouver une application, une page web ou encore d’utiliser l’assistant vocal Cortana pour effectuer des actions<br>
Cortana est désactivé par défaut. Pour activer taper cortana dans la zone de recherche, puis cliquer sur le symbole de paramètres puis Activer<br><br>


Bureaux virtuels (Bouton Task View dans la barre des taches juste après la zone de recherche)<br>
La barre des taches (Clic droit puis Settings)<br><br>


<b>Managing connected screen</b><br>
Windows 10 gère les ports
<ul>
<li>VGA (Video Graphics Array), 
<li>DVI (Digital Visual Interface) et 
<li>HDMI (High-Definition Multimedia Interface)
</ul>
<img src="notes/hardware/vga-dvi-hdmi.jpg"><br>
et les écrans connectes via un réseau<br><br>


Paramètres d’affichage<br>
La commande DisplaySwitch.exe permet de changer les paramètres d’affichage dans une invite de commandes<br>
 
<font color="blue">
C:\Users\home>displayswitch<br>
C:\Users\home>displayswitch /clone<br>
C:\Users\home>displayswitch /extend<br><br>
</font>


Ajouter la langue du clavier<br>


<?php include("notes/windows/keyboard-shortcuts.php"); ?><br>

<b>Apps</b><br>
 
Windows Store<br>
 Installation<br>
Le service utilise pour installer les applications est Windows Installer, qui gère le déploiement automatisé 
d’applications au format MSI (Microsoft Software Installer)<br>
La commande msiexec permet d’installer des apps packagées <br>
<font color="blue">msiexec /i skype.msi</font><br>
le paramètre /qn spécifie que l’interface d’installation n’est pas utilisée.<br>
Le paramètre /qb affiche la barre de progression de l’installation<br>
 
En cas de réinstallation du poste Windows 10, les applications téléchargées depuis Windows Store sont automatiquement réinstallées si le type de compte utilisateur est Microsoft<br><br>



Les applications peuvent être installées depuis Windows Store, mais celles-ci doivent être obligatoirement signées par Microsoft car elles sont testées par l’éditeur<br><br>
<font color="blue">SideLoading</font> est le nom de cette fonctionnalité qui nécessite néanmoins que l’application soit signée par une autorité de certification reconnues par les clients et que la version du système soit Windows 10 Entreprise.<br>




Avant d’installer des applications développées par une société, l’administrateur doit activer la fonctionnalité 
SideLoading sur les ordinateurs du domaine, grâce a un objet de stratégie de groupe<br>
<ul>
<li>Windows + R<br>
<li>gpedit.msc<br>
<li>Editeur de stratégie de groupe locale<br>
<li>Configuration ordinateur<br>
<li>Modèles d’administration<br>
<li>Composants Windows et Déploiement de package Appx<br>
<li>Double clic sur Autoriser l’installation des applications approuvées<br>
<li>Sélectionner Active<br>
</ul><br>



<b>Microsoft Edge</b><br>
Dispose du mode Lecture, intègre Cortana et prend en charge le mode d’entrée manuscrite intégrée. 
Ainsi il est possible de prendre des notes, d’écrire ou encore dessiner directement sur une page web en cours de lecture via le bouton Ecrire une note<br>
 
Microsoft Internet Explorer 11 est néanmoins intégré à Windows 10 afin de supporter des technologies d’ancienne génération telles qu’ActiveX<br><br>


<?php include("notes/windows/apps/compatibility.php") ?>


<hr><h2>Lesson 3 Managing devices, device drivers, and services</h2>
<b>Windows 10 architecture</b><br>
It is important to understand the differences between software applications, operating system services, and hardware devices and their associated device drivers in the operating system kernel. 
The Windows 10 operating system architecture comprises of the operating system kernel, system services, and applications.<br><br>


<b>Operating system kernel</b><br>
At the lowest level of the operating system, the core of the operating system consists of the Windows kernel itself and low-level device drivers. The kernel is responsible for taking operating system requests from system services. The kernel then translates those requests into instructions for the computer hardware, including the central processing unit (CPU), memory, and hardware devices. When the operating system starts up, the kernel and its related low-level device drivers initialize first, followed by the operating system services.<br><br>


<b>System services</b><br>
Operating system services are part of the operating system rather than components that you install after the operating system deploys. Additionally, operating system services function with no user action. In fact, they start before a user signs in to the computer.<br><br>


<b>Understanding apps</b><br>
At the upper level of the operating system, apps operate by interacting with the computer user, and at a lower level they integrate with the operating system services. You can install apps only after you install the operating system, and you must start the apps manually to begin using them. Microsoft engineered Windows 8.1 support two different styles of apps: traditional desktop apps and Windows Store apps. <br><br>


<b>Device drivers</b><br>
Device drivers are small, device-specific software packages that control and communicate with devices. 
Device drivers are specific to the family of Windows operating systems. 
You cannot use the hardware devices that you connect to a computer if you do not have device drivers. 
Windows 10 includes device drivers for tens of thousands of devices. 
If Windows 10 does not include the device driver for the device that you want to use, additional device drivers are available online through Windows Update. 
You also can obtain required device drivers on the manufacturer's website for a specific device or on the media that came with the device.<br><br>


<b>Driver packages</b><br>
A driver package is a set of files that make up a device driver. A driver package is device-specific and enables Windows 10 to communicate with the device. A driver package includes:
<ul>
 <li>The device setup information (.inf file).<br>
 <li>Any files that the .inf file references, including dynamic-link libraries (DLLs) with the .sys extensions.<br>
 <li>The driver catalog (.cat) file that contains the digital signature of the device driver.
</ul><br>
 
<b>The driver store</b><br>
The driver store is the Windows 10 driver package repository. Windows 10 installs the driver for the appropriate device automatically from the driver store. Standard users can install any device driver from the driver store.<br>
The driver store is located at: <font color="blue">%SystemRoot%\System32\DriverStore</font>.<br><br>

<b>The Device Manager tool</b><br>
You can open Device Manager in many ways. Mentioned below are three ways:<br>
 <ul>
 <li>Right-clicking the Start icon, and then clicking Device Manager.<br>
 <li>Clicking Start, typing Device Manager or <font color="blue">devmgmt.msc</font>, and then pressing Enter.<br>
 <li>Clicking the Device Manager node in Computer Management.<br>
</ul>


 <?php include ("notes/windows/tools/event-viewer.php"); ?>


<hr><h2>Lesson 4 Configuring features, mobility, and power options</h2>
Adding Windows features<br>
Configuring regional settings<br>
Power plans<br><br>



<b>Configuring regional settings</b><br>
1. Click Settings, click Time & language, and then click the Region & language tab.<br>
2. Under Languages, click Add a language.<br>
3. On the Add a language page, click the language you want to install. 
Windows searches Windows Update for the required language and installs it.<br><br>



<b>Power plans</b><br>


1. Open the Settings app, click System, and then click Power & sleep.<br>
2. Click the Additional power settings hyperlink, or type Power Plans in the Ask me anything text box on the taskbar. <br>
This will open up the Power Options page from Control Panel.<br>


<hr><h2>Lesson 5  Overview of Client Hyper-V</h2>

<?php include ("notes/windows/virtualization/hyper-v.php") ?>





