<h3>Selectors</h3>



<h4>The Universal Selectors</h4>

Rather than selecting elements of a specific type, the universal selector quite simply matches the name of any element type:

* { color: #000000; }

This rule renders the content of every element in our document in black.


<h4>The Descendant Selectors</h4>


Suppose you want to apply a style rule to a particular element only when it lies inside a particular element. As given in the following example, the style rule will apply to &lt;em&gt; element only when it lies inside the &lt;ul&gt; tag.

ul em {
color: #000000;
}

<h4>The Class Selectors</h4>

You can define style rules based on the class attribute of the elements. All the elements having that class will be formatted according to the defined rule.

<pre>
.black {
color: #000000;
}
</pre>

This rule renders the content in black for every element with class attribute set to black in our document. You can make it a bit more particular. For example:

<pre>
h1.black {
color: #000000;
}
</pre>

This rule renders the content in black for only &lt; h1 &gt; elements with class attribute set to black.


	You can apply more than one class selectors to a given element. Consider the following example:

	<p class="center bold">
This para will be styled by the classes center and bold.
</p>