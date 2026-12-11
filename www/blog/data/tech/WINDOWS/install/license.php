<h3>Windows 10 Activation</h3>

Activation methods<br>
There are three main methods for activation:<br>

<p><font color="blue">• Retail</font>. Any Windows 10 product purchased at a retail store comes with one unique product key that you type in during product installation. Use the product key to complete activation after installing the operating system.</p>

<p><font color="blue">• OEM.</font> OEM system builders typically sell computer systems that include a customized build of Windows 10. You can perform OEM activation by associating the operating system to the computer system.</p>

<p><font color="blue">• Microsoft Volume Licensing (volume activation).</font> Microsoft Volume Licensing is a series of software licensing programs that are tailored to the size and purchasing methods of your organization. Volume customers set up volume licensing agreements with Microsoft. These agreements include Windows upgrade benefits and other benefits related to value-added software and services. Microsoft Volume Licensing customers use Volume Activation Services to assist with activation tasks, which consist of Active Directory–based activation, Key Management Service (KMS), and multiple activation key (MAK) models.</p>


You can view the Windows 10 activation status on the System properties page or by running the following command:<br>
cscript 

<font color="blue">C:\windows\system32\slmgr.vbs -dli</font><br>


<h3>Modes d’activation</h3>
<font color="green">
<ul>
<li>Activation en ligne
<li>Activation par téléphone
<li>Activation via Key Management Server (KMS)
<li>Activation via Active Directory Domain Services (Nouveauté Windows 10)
</ul>
</font>

<p>En Entreprise, l’activation en volume permet de procéder aux activations de postes de façon simple et sécurisée au travers d’une clé de licence en volume nommée VLK pour Volume Licence Key. L’utilisation de VLK permet aux administrateurs de ne pas diffuser la clé d’activation de l’entreprise mais de conserver celle-ci dans un emplacement fiable.</p>

<h3>Méthodes d’activation</h3>
<font color="green">
<ul>
<li>Activation via un serveur KMS
<li>Activation basée sur Active Directory
<li>Activation basée a activations multiples dites clés MAK (Multiple Activation Key)
</ul>
</font>

<h3>Gestion des activations</h3>
<p>L’outil VAMT (Volume Activation Management Tool) permet la gestion et l’automatisation d’actions concernant la gestion des activations de Microsoft Office, de Microsoft Windows et d’autres produits Microsoft s’appuyant sur une méthode d’activation en volume.</p>


VAMT est disponible avec l’ADK Windows 10 et permet d’effectuer des taches d’administration telles que:
<font color="green">
<ul>
<li>L’ajout et la suppression de machines
<li>La découverte des produits installés sur les postes de travail et les serveurs
<li>Le suivi de l’état des activations
<li>La gestion des clés produits
</ul>
</font>



<font color="blue">slmgr /xpr</font> : durée de validité restante sur la licence d'evaluation