<h3>E-Mails</h3>


Mail
Il existe une méthode PHP permettant d’envoyer un mail directement, sans appeler un quelconque gestionnaire de courrier.
La fonction mail (ou email parfois) permet de réaliser cela. Elle nécessite au moins trois paramètres :
	Le destinataire,
	 L’objet du message,
	Le corps du message.

mail (destinataire, objet, message )
mail (destinataire, objet, message, headers )

example
< ?
mail(‘’dupont@mondomaine.fr’’, ‘’Test de la commande mail’’, ’’Voici le corps du mail’’) ;
?>




<h4>Headers</h4>
Permitts to specify some informations like
<ul>
<li>	Sender address (From: responsable@urssaf.fr)
<li>	Reply address (Reply-to: adresseretour@urssaf.fr)
<li>	MIME Type
<li>	Content type
</ul>

Example<br>
$MLHD = "From: David <b><</b>eninam@one.bg<b>></b>\n"; //l'email de celui qui envoi le message<br><br>


<?php
$destinataires = 'cyril@php.net,ab@anaska.com';
$sujet = 'Vous n\'avez pas réglé vos cotisations';
$entetes = "From: responsable@urssaf.fr \n";
$entetes .= "Reply-to: adresseretour@urssaf.fr\n";
$entetes .= "Cc: secretaire@urssaf.fr \n";
$entetes .= "Bcc: contentieux@urssaf.fr \n";
/* Ici notre message sera envoyé en copie à secretaire@urssaf.fr
et en copie cachée à contentieux@urssaf.fr */
mail($destinataires, $sujet, "Texte\nLigne 2",$entetes);
?>



Envoyer un mail avec l'email de provenance (from)
<?
$to = 'mon@email' ; //l'email du destinataire
$from = 'From: votre@email.com'; //l'email de celui qui envoi le message
$sujet = 'Ceci est un mail de test'; //le sujet
$message = 'Bonjour, ceci est un envoi de mail test'; //le message
//maintenant on envoi le mail avec la fonction php
mail($to,$sujet,$message,$from);
?>




Envoyer un mail au format html
<?
$to = 'monr@email'; // email du destinataire
$sujet ='test mail html'; //le sujet
$from ="From: votre@email.com \r\n"; //votre email
$from .="MIME-Version: 1.0\r\n"; //on défini le type mime pour le message
$from .="Content-Type: text/html; charset=us-ascii\r\n"; //ici on défini le format , soit html
$message = " "; //entrez ici un code html
mail($to,$sujet,$message,$from); // la fonction mail
?>





Vérifier une adresse email
<?
if(!ereg("\.",$email) || !ereg("@",$email)) //on vérifie avec un regex, il y a d'autres
possibilités, mais nous verrons cela dans un cours sur les expressions régulières
{
echo "adresse email non valide"; //le . ou @ ou les 2 ne sont pas dans le champ $email
}
else{
echo "adresse email ok";
}
?>





<?php
$destinataire = 'cyril@php.net,ab@anaska.com';
$sujet = 'Vous n\'avez pas réglé vos cotisations';
$entetes = "From: responsable@urssaf.fr\n";
// On ajoute maintenant à la variable $entete la directive Reply-to
$entetes .= "Reply-to: adresseretour@urssaf.fr\n";
mail($destinataire, $sujet, "Texte\nLigne 2",$entetes);
?>
Ajouter des personnes en copie
Les e-mails disposent de trois modes d’adressage : l’envoi à un destinataire défini,
l’envoi d’une copie carbone (cc, Carbon Copy) et enfin l’envoi d’une copie carbone en
mode caché (bcc, Blind Carbon Copy).


Note
Dans son utilisation normale, la copie indique que la personne n’est pas le destinataire principal, mais
qu’on souhaite le tenir informé. La copie carbone cachée permet de tenir une personne au courant sans
que le destinataire principal en soit informé.


<?php
$destinataires = 'cyril@php.net,ab@anaska.com';
$sujet = 'Vous n\'avez pas réglé vos cotisations';
$entetes = "From: responsable@urssaf.fr \n";
$entetes .= "Reply-to: adresseretour@urssaf.fr\n";
$entetes .= "Cc: secretaire@urssaf.fr \n";
$entetes .= "Bcc: contentieux@urssaf.fr \n";
/* Ici notre message sera envoyé en copie à secretaire@urssaf.fr
et en copie cachée à contentieux@urssaf.fr */
mail($destinataires, $sujet, "Texte\nLigne 2",$entetes);
?>




Note
De la même façon que pour envoyer un e-mail à plusieurs personnes, on utilise une virgule pour séparer
les différentes adresses électroniques des destinataires en copie (Cc) et en copie cachée (Bcc).

