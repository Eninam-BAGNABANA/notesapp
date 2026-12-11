


Où écrit-on le CSS ?
Vous avez le choix car on peut écrire du code en langage CSS à trois endroits différents :


<font color="green">
<ul>
<li>dans un fchier .css (méthode la plus recommandée ) ;
<li>dans l'en-tête &lthead&gt du fichier HTML;
<li>dans les balises du fichier HTML via un attribut style (méthode la moins recommandée).

</ul></font>



Il existe 3 façons de programmer du CSS (Cascading Style Sheets),: 
<font color="green">
<ul>
<li>la redéfinition des balises, 
<li>la création d’une classe, 
<li>la création d’une ID
 
</ul></font>


<h4>la redéfinition des balises</h4>
Redefine html selector Settings<br><br>
b {<br>
&nbsp; &nbsp;      color:red; /* couleur*/<br>
&nbsp; &nbsp;      font-weight:bold; /* fond */<br>
&nbsp;  }<br>

<h4>Utilisation d'un ID</h4>

<p>Lui, il fonctionne exactement de la même manière que class, à un détail près : il ne peut être utilisé qu'une fois dans le code
Quel intérêt ? Il y en a assez peu pour tout vous dire, cela vous sera utile si vous faites du Javascript plus tard pour reconnaître certaines balises</p>

la création d’une ID<br><br>

#<i>nomID</i>
{
   propriete1 :valeur ;
   propriété n :valeur ;
}
on l’utilise dans une page de cette façon<br>
&ltbalise ID="nomID"&gt contenu &lt/balise&gt<br><br>


on peut aussi créer une ID sous la forme<br><br>
# nomID  balise
{
   propriete1 :valeur ;
   propriété n :valeur ;
} <br><br>
exemple<br>
# journaux  a
{
   display: block;
 } <br><br>
pour dire que toutes les balises a incluses dans la balise parent c’est-à-dire celle qui est associée a l’ID ,adoptent cette propriété



