<h4>Scalar type hints</h4>
By classification, PHP is a dynamically typed and weakly typed language. These are two
different concepts that often get mixed together. 

<p><font color="blue">Dynamically typed languages</font> do not
require the explicit declaration of a variable before it is used. </p>

<p><font color="blue">Weakly typed languages</font> are
those in which the variable is not of any specific data type, that is, its type can change
through different value-type reassignments.</p>


Let's take a look at the following example:

// dynamic typed (no specific type defined, directly assigning value)
$name = "Branko"; // string
$salary = 4200.00; // float
$age = 33; // int

// weak typed (variable value reassigned into different type)
$salary = 4200.00; // float
$salary = $salary + "USD"; // float
$salary = $salary . "USD"; // string