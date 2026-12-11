<h3>Bash Scripting</h3>



Script files begins with<br>
#!/bin/bash<br>


<h4>Arguments</h4>


Scripts arguments<br>
$1 first argument …. $9 nineth argument<br>
$0 script file name<br>
$? Last command result =0 if its runs correctly =1 in  error case<br>
$# arguments number<br><br>


<h4>Arguments testing</h4>
<h5>Syntax</h5>
<font color="blue">test –<i>option</i> <i>argument</i></font> test argument nature =0 if it’s option nature<br>
options<br>
<font color="red">f</font> file<br>
<font color="red">d</font> directory<br>
<font color="red">b</font> block<br>
<font color="red">x</font> executable<br>
<font color="red">w</font> writable<br>
<font color="red">r</font> readable<br>
<font color="red">e</font> file existence (test if file exists)<br><br>

<h4>Comparison testing</h4>

<b>Syntax</b><br>
<font color="blue"> test <i>arg1</i> -<i>option</i> <i>arg2</i> </font><br>
options<br>
<font color="red">eq</font> equals<br>
<font color="red">ne</font> different<br>
<font color="red">le</font> less than or equals<br>
<font color="red">ge</font> greater than or equals<br>
<font color="red">lt</font> less than<br>
<font color="red">gt</font> greater than<br><br>


<h4>Iterative and Conditional Structures</h4>



<b>Boucle if</b><br>
if condition<br>
    then action<br>
else actionsinon<br>
fi<br><br>

<b>boucle for</b><br>
for var in value1 value2 value3<br>
  do <br>
        action<br>
done<br><br>

<b>boucle while</b><br>
while condition<br>
  do<br>
       action<br>
done<br><br>

<b>case</b><br>
case <i>var</i> in<br>
  <i>value1</i>) <i>command1</i><br>
  <i>value2</i>) <i>command2</i><br>
esac<br><br>

<h4>calculs</h4>
<font color="blue">expr <i>val1</i> <i>op</i> <i>val2</i></font><br>
operandes<br>
+ addition<br>
- substraction<br>
/ division<br>
\* multiplication<br>
exple res =`expr 2 \* 2`<br><br>

functions<br>
<font color="blue">read <i>var</i></font> wait input value and store it in the variable<br>


