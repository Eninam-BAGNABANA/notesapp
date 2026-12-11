Un opérateur est un symbole qui indique au compilateur d'effectuer une manipulation mathématique ou logique spécifique. Le langage PL / SQL est riche en opérateurs intégrés et fournit les types d’opérateurs suivants:

<ul>
<li>Opérateurs arithmétiques 
<li>Opérateurs relationnels 
<li>Opérateurs de comparaison 
<li>Opérateurs logiques 
<li>Opérateurs de chaîne
</ul>


<h4>Opérateurs arithmétiques </h4>

Supposons que la variable A vaut 10 et la variable B , 5<br><br>

+ Ajoute deux opérandes A + B donnera 15<br>
- Soustrait le deuxième opérande du premier A - B donnera 5<br>
* Multiplie les deux opérandes A * B donnera 50<br>
/ Divise le numérateur par le dénominateur A / B donnera 2<br>
** Exponentiation, élève un opérande au pouvoir de l'autre A ** B donnera 100000<br>


<h4> Opérateurs relationnels </h4>
Les opérateurs relationnels comparent deux expressions ou valeurs et renvoient un résultat booléen.
Supposons que la variable A vaut 10 et la variable B , 20<br><br>

=
Vérifie si les valeurs de deux opérandes sont égales ou non, si oui, la condition devient vraie.
(A = B) n'est pas vrai.<br><br>


! =
<>
~ =
Vérifie si les valeurs de deux opérandes sont égales ou non, si les valeurs ne sont pas égales, alors la condition devient vraie.
(A! = B) est vrai.<br><br>



>
Vérifie si la valeur de l'opérande gauche est supérieure à la valeur de l'opérande droit. Si oui, la condition devient vraie.
(A> B) n'est pas vrai.<br><br>


<
Vérifie si la valeur de l'opérande gauche est inférieure à la valeur de l'opérande droit. Si oui, la condition devient vraie.
(A < B) est vrai.<br><br>



> =
Vérifie si la valeur de l'opérande de gauche est supérieure ou égale à la valeur de l'opérande de droite; si oui, la condition devient vraie.
(A >= B) n'est pas vrai.<br><br>


<=
Vérifie si la valeur de l'opérande gauche est inférieure ou égale à la valeur de l'opérande droit. Si oui, la condition devient vraie.
(A <= B) est vrai<br><br>




<h4> Opérateurs de comparaison </h4>

Les opérateurs de comparaison sont utilisés pour comparer une expression à une autre. Le résultat est toujours soit TRUE, FALSE ou NULL.<br><br>

LIKE
L'opérateur LIKE compare un caractère, une chaîne ou une valeur CLOB à un modèle et renvoie VRAI si la valeur correspond au modèle et FAUX si ce n'est pas le cas.
Si 'Zara Ali' comme 'Z% A_i' renvoie un booléen vrai, alors que 'Nuha Ali' comme 'Z% A_i' renvoie un faux booléen.<br><br>


BETWEEN
L'opérateur BETWEEN teste si une valeur se situe dans une plage spécifiée. x ENTRE a et b signifie que x> = a et x <= b.
Si x = 10, x entre 5 et 20 renvoie true, x entre 5 et 10 renvoie true, mais x entre 11 et 20 renvoie false.<br><br>



IN
L'opérateur IN teste l'appartenance à un ensemble. x IN (set) signifie que x est égal à n’importe quel membre de set.
Si x = 'm', alors x dans ('a', 'b', 'c') renvoie un booléen faux mais x dans ('m', 'n', 'o') renvoie un booléen vrai.<br><br>


IS NULL
L'opérateur IS NULL renvoie la valeur BOOLEAN TRUE si son opérande est NULL ou FALSE s'il n'est pas NULL. Les comparaisons impliquant des valeurs NULL produisent toujours NULL.
Si x = 'm', alors 'x is null' renvoie Boolean false.<br><br>


<h4> Opérateurs logiques </h4>

Tous ces opérateurs travaillent sur des opérandes booléens et produisent des résultats booléens. Supposons que la variable A soit vraie et que la variable B soit fausse<br><br>

AND
Appelé l'opérateur logique AND. Si les deux opérandes sont vrais, alors la condition devient vraie.
(A et B) est faux.<br><br>

OR
Appelé l'opérateur logique OU. Si l'un des deux opérandes est vrai, la condition devient vraie.
(A ou B) est vrai.<br><br>


NOT
Appelé l'opérateur logique NOT. Utilisé pour inverser l'état logique de son opérande. Si une condition est vraie, l'opérateur NOT logique le rendra faux.
non (A et B) est vrai.<br><br>


<h4> Opérateurs de chaîne</h4>



<h4>Priorité des opérateurs PL / SQL</h4>

La priorité des opérateurs détermine le regroupement des termes dans une expression. Cela affecte la manière dont une expression est évaluée. Certains opérateurs ont une priorité plus élevée que d’autres; par exemple, l'opérateur de multiplication a une priorité plus élevée que l'opérateur d'addition.


Par exemple, x = 7 + 3 * 2 ; ici, x est affecté à 13 et non à 20 car l'opérateur * a une priorité supérieure à +, il est donc d'abord multiplié par 3 * 2 puis ajouté à 7 .

Dans une expression, les opérateurs de priorité les plus élevés seront évalués en premier.

La priorité des opérateurs est la suivante: =, <,>, <=,> =, <>,! =, ~ =, ^ =, IS NULL, LIKE, BETWEEN, IN.


<hr>
**
exponentiation
+, -
identité, négation
*, /
multiplication, division
+, -, ||
addition, soustraction, concaténation
Comparison
NOT
négation logique
AND
conjonction
OR
inclusion