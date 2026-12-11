<h3>Interfaces</h3>


<p>Une interface est une classe qui ne contient que des méthodes abstraites (without body). Une interface Java est une entité distincte d’une classe qui contient une liste de méthodes abstraites que doit implémenter une classe pour rendre un service.</p>

<h4>Implémenter une interface</h4>
Pour implémenter une interface on procède comme suit<br>
<i>Nomclass</i> implements <i>nomInterface</i><br>
NB : une classe peut implémenter plusieurs interfaces<br>

Create an interface<br>
<i>Modificator</i> interface <i>name</i><br>
<i>Modificator</i> interface <i>name</i> extends <i>perename</i>: déclarer une interface en héritant  des méthodes d’une autre interface<br>


<h4>Java Interfaces list</h4>
<ul>
<li>ActionListener
<li>ChangeListener
<li>MouseListener
<li>MouseMotionListener
</ul>



Les constantes déclarées dans une interface sont plus pratiques à utiliser que si elles sont
déclarées dans une classe : il suffit qu’une classe implémente une telle interface pour les
utiliser directement sans les préfixer par leur interface (comme si elle héritait de ces constantes)
