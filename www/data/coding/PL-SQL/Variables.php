<h3>Data Variables</h3>

<p>Une variable n'est rien d'autre qu'un nom donné à une zone de stockage que nos programmes peuvent manipuler.</p>

<p>Chaque variable dans PL / SQL a un type de données spécifique, qui détermine la taille et la disposition de la mémoire de la variable; la plage de valeurs pouvant être stockées dans cette mémoire et l'ensemble des opérations pouvant être appliquées à la variable.</p>

<p>Le nom d'une variable PL / SQL consiste en une lettre éventuellement suivie de plusieurs lettres, chiffres, signes dollar, traits de soulignement et signes numériques et ne doit pas dépasser 30 caractères.</p>

<p>Par défaut, les noms de variables ne sont pas sensibles à la casse.</p>


<p>Vous ne pouvez pas utiliser un mot clé réservé PL / SQL en tant que nom de variable.</p>


<p>Le langage de programmation PL / SQL permet de définir différents types de variables, telles que les types de données de date / heure, les enregistrements, les collections, etc.</p>



<h4>Déclaration de Variables</h4>

<p>Les variables PL / SQL doivent être déclarées dans la section de déclaration ou dans un package en tant que variable globale. Lorsque vous déclarez une variable, PL / SQL alloue de la mémoire pour la valeur de la variable et l'emplacement de stockage est identifié par le nom de la variable.</p>

<fieldset><legend><font color="red">Syntax</font></legend>

<i>Variable-name</i> <i>Datatype</i>;<br>
<i>Variable-name</i> CONSTANT <i>Datatype</i> := <i>Value</i>; Déclaration d'une constante<br>

</fieldset>


<p>Lorsque vous fournissez une limite de taille, d'échelle ou de précision avec le type de données, cela s'appelle <font color="red">une déclaration contrainte</font>. Les déclarations contraintes nécessitent moins de mémoire que les déclarations non contraintes. Par exemple :</p>

sales number(10, 2);<br>
name varchar2(25);<br>
address varchar2(100);<br>


<h4>Initialisation</h4>

<p>Chaque fois que vous déclarez une variable, PL / SQL lui attribue une valeur par défaut de NULL. Si vous souhaitez initialiser une variable avec une valeur autre que la valeur NULL, vous pouvez le faire lors de la déclaration, en utilisant l'une des méthodes suivantes:</p>

  Le mot clé DEFAULT <br>
  L' opérateur d' affectation (:=) <br>

 <fieldset><legend><font color="red">Example</font></legend>
DECLARE<br><br>
a integer := 10;<br>
b integer := 20;<br>
c integer;<br>
f real;<br><br>
BEGIN<br><br>
c := a + b;<br>
dbms_output.put_line('Value of c: ' || c);<br>
f := 70.0/3.0;<br>
dbms_output.put_line('Value of f: ' || f);<br><br>
END;<br>

 </fieldset>

 <h4>Portée de variable en PL / SQL</h4>

<p>PL / SQL permet l'imbrication de blocs, c'est-à-dire que chaque bloc de programme peut contenir un autre bloc interne. Si une variable est déclarée dans un bloc interne, elle n'est pas accessible au bloc externe. Cependant, si une variable est déclarée et accessible à un bloc externe, elle est également accessible à tous les blocs internes imbriqués. Il existe deux types de portée variable -</p>

<font color="blue">Variables locales</font> - Variables déclarées dans un bloc interne et non accessibles aux blocs externes.<br>
<font color="blue">Variables globales</font> - Variables déclarées dans le bloc le plus externe ou dans un package.<br>

<fieldset><legend><font color="red">Example</font></legend>
DECLARE<br><br>
-- Global variables<br><br>
num1 number := 95;<br>
num2 number := 85;<br><br>

BEGIN<br><br>
dbms_output.put_line('Outer Variable num1: ' || num1);<br>
dbms_output.put_line('Outer Variable num2: ' || num2);<br><br>
<?PHP $f-> space(3);?>		DECLARE<br><br>
<?PHP $f-> space(4);?>		-- Local variables<br><br>
<?PHP $f-> space(4);?>		num1 number := 195;<br>
<?PHP $f-> space(4);?>		num2 number := 185;<br><br>
<?PHP $f-> space(3);?>		BEGIN<br><br>
<?PHP $f-> space(4);?>		dbms_output.put_line('Inner Variable num1: ' || num1);<br>
<?PHP $f-> space(4);?>		dbms_output.put_line('Inner Variable num2: ' || num2);<br><br>
<?PHP $f-> space(3);?>		END;<br><br>
END;<br>

</fieldset>