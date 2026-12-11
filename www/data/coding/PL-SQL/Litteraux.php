<h3>Les littéraux PL / SQL</h3>

Un littéral est un nombre, un caractère, une chaîne ou une valeur booléenne explicite non représenté par un identifiant. Par exemple, VRAI, 786, NULL, 'tutorialspoint' sont tous des littéraux de type booléen, nombre ou chaîne. PL / SQL, les littéraux sont sensibles à la casse. PL / SQL prend en charge les types de littéraux suivants:

<ul>
<li> Littéraux numériques 
<li> Caractères littéraux 
<li> Littéraux de chaîne 
<li> BOOLEAN Littéraux 
<li> Littéraux de date et heure
</ul>

Littéraux numériques
050 78 -14 0 +32767
6.6667 0.0 -12.0 3.14159 +7800.00
6E5 1.0E-8 3.14159e0 -1E38 -9.5e-3

Caractères littéraux
'A' '%' '9' '' 'z' '('

Littéraux de chaîne
'Bonjour le monde!'
"Point de tutoriels"
19 -NOV-12 '

BOOLEAN Littéraux
TRUE, FALSE et NULL.

Littéraux de date et heure
DATE '1978-12-25';
TIMESTAMP '2012-10-29 12:01:01';

Pour incorporer des guillemets simples dans un littéral de chaîne, placez deux guillemets simples l'un à côté de l'autre, comme indiqué dans le programme suivant :

DECLARE
message varchar2(30):= 'That''s tutorialspoint.com!';
BEGIN
dbms_output.put_line(message);
END;