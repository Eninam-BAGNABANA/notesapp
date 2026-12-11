<h3>Hashing</h3>

<h4>What is Hashing?</h4>

<p>Users need to know that their data remains unchanged while at rest or in transit. Hashing is a tool that ensures data integrity by taking binary data (the message) and producing a fixed-length representation called the hash value or message digest.</p>


<p>The hash tool uses a cryptographic hashing function to verify and ensure data integrity. It can also verify authentication. Hash functions replace clear text password or encryption keys because hash functions are one-way functions. This means that if a password is hashed with a specific hashing algorithm, it will always result in the same hash digest. It is considered one-way because with hash functions, it is computationally infeasible for two different sets of data to come up with the same hash digest or output.</p>


<p>Every time the data is changed or altered, the hash value also changes. Because of this, cryptographic hash values are often called digital fingerprints. They can detect duplicate data files, file version changes, and similar applications. These values guard against an accidental or intentional change to the data and accidental data corruption. Hashing is also very efficient. A large file or the content of an entire disk drive results in a hash value with the same size.</p>

<h4>Hashing Properties</h4>

<p>Hashing is a one-way mathematical function that is relatively easy to compute, but significantly harder to reverse. Grinding coffee is a good analogy of a one-way function. It is easy to grind coffee beans, but it is almost impossible to put all of the tiny pieces back together to rebuild the original beans.</p>


A cryptographic hash function has the following properties:
<font color="green">
<ul>
<li>	The input can be any length.
<li>	The output has a fixed length.
<li>	The hash function is one way and is not reversible.
<li>	Two different input values will almost never result in the same hash values.
</ul></font>


<h4>Hashing Algorithms</h4>

<font color="green">
<ul>
<li>Simple Hash Algorithm (8-bit Checksum)
<li>Message Digest 5 (MD5) Algorithm
<li>Secure Hash Algorithm (SHA)
</ul></font>

