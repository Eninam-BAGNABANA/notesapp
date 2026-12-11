<h1>Chapter 04: Document Object Model</h1>

L'accès aux éléments HTML via le DOM est assez simple mais demeure actuellement plutôt limité. L'objet document possède
trois méthodes principales : 

<font color="green">
<ul>
<li>getElementById(), 
<li>getElementsByTagName()
<li>getElementsByName()
</ul></font>


Avec le DOM, l'ajout d'un élément HTML se fait en trois temps :

<ol>
<li> On crée l'élément ;
<li> On lui affecte des attributs ;
<li> On l'insère dans le document, et ce n'est qu'à ce moment-là qu'il sera « ajouté ».
</ol>


<h4>Création de l'élément</h4>
var newLink = document.createElement('a');

<h4>Affectation des Attributs</h4>
newLink.id = 'sdz_link';<br>
newLink.href = 'http://www.siteduzero.com';<br>
newLink.title = 'Découvrez le Site du Zéro !';<br>
newLink.setAttribute('tabindex', '10');<br>

<h4>Insertion dans le document</h4>

leg.appendChild(legtext);
    fid.appendChild(leg);
    bmed.appendChild(bmedtext)
    fid.appendChild(bmed);
    form.appendChild(fid);