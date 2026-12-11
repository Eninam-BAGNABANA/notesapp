<h3>SELinux context</h3>


<font color="green">
<ul>
<li>Identity : Identité de celui qui lance le processus
<li>Rôle de l’identité
<li>Domaine ou type
</ul>
</font>

NB:<br>	
- Type attribué aux objets (files, program, )<br>
- Domaine attribué aux sujets (processus)<br>


<h4>SELinux Identities</h4>
<font color="blue">guest_u</font> no GUI no networking, no access to su and sudo commands<br>
<font color="blue">xguest_u</font> GUI, networking only via firefox<br>
<font color="blue">user_u</font> GUI and networking available<br>
<font color="blue">unconfined_u</font> full system access<br>





