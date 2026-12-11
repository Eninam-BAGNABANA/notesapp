Links are managed by <A> </A>
Options
HREF="URL" : ouvre l’URL lors du clic sur le lien
TITLE="titre" : mettre un titre au lien (affiche une infobulle au survol)
target="_blank"    open link in a new window


Modeles
<a href=" page2.html">
<a href="contenu/page2.html">
<a href="contenu/autredossier/page2.html">
<a href="../page2.html">  Si votre fichier cible est placé dans un dossier parent

<a href=" http://www.bridge.tg"> website
<a href=" ftp://www.bridge.tg"> ftp site

Mail client link
<A HREF="mailto:bagnadavid@yahoo.fr">
Open mail client like Outlook To send mail

Phone client link
<A HREF="tel:+22891984807">
Open phone client like Skype To  call



Un lien vers une ancre
Une ancre est une sorte de point de repère que vous pouvez mettre dans vos pages
HTML lorsqu'elles sont très longues. En e_et, il peut alors être utile de faire un lien
amenant plus bas dans la même page pour que le visiteur puisse sauter directement à
la partie qui l'intéresse.
Pour créer une ancre, il su_t de rajouter l'attribut id à une balise qui va alors servir
de repère. Ce peut être n'importe quelle balise, un titre par exemple. Utilisez l'attribut
id pour donner un nom à l'ancre. Cela nous servira ensuite pour faire un lien vers cette
ancre. Par exemple :
1 <h2 id=" mon_ancre ">Titre </h2 >
Ensuite, il su_t de créer un lien comme d'habitude, mais cette fois l'attribut href
contiendra un dièse (#) suivi du nom de l'ancre. Exemple :
1 <a href ="# mon_ancre ">Aller vers l' ancre </a>

Lien vers une ancre située dans une autre page
L'idée, c'est de faire un lien qui ouvre une autre page ET qui amène directement à une
ancre située plus bas sur cette page. En pratique c'est assez simple à faire : il su_t de
taper le nom de la page, suivi d'un dièse (#), suivi du nom de l'ancre.
Par exemple : <a href="ancres.html#rollers">
. . . vous amènera sur la page ancres.html, directement au niveau de l'ancre appelée
rollers.

