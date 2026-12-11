<h3>The Symmetrical Encryption Process</h3>

<p>Symmetric algorithms use the same pre-shared key to encrypt and decrypt data, a method also known as   <font color="blue">Secret-key encryption</font>.</p>


<p>For example, Alice and Bob live in different locations and want to exchange secret messages with one another through the mail system. Alice wants to send a secret message to Bob.</p>

<p>Secret-key encryption uses a symmetric algorithm. As illustrated by the keys in the figure, Alice and Bob have identical keys to a single padlock. The key exchange happened prior to sending any secret messages. Alice writes a secret message and puts it in a small box that she locks using the padlock. She mails the box to Bob. The message is safe inside the box as the box makes its way through the post office system. When Bob receives the box, he uses his key to unlock the padlock and retrieve the message. Bob can use the same box and padlock to send a secret reply back to Alice.</p>

<p>If Bob wants to talk to Carol, he needs a new pre-shared key for that communication to keep it secret from Alice. The more people Bob wants to communicate with securely, the more keys he will need to manage.</p>


<h4>Symmetric Encryption Algorithms</h4>


<font color="green">
<ul>
<li>3DES (Triple DES): Digital Encryption Standard (DES)
<li>International Data Encryption Algorithm (IDEA) 
<li>Advanced Encryption Standard (AES) 
</ul></font>

<h3>The Asymmetrical Encryption Process</h3>

<p>Asymmetric encryption, also called <font color="blue">public-key encryption</font>, uses one key for encryption that is different from the key used for decryption. A criminal cannot calculate the decryption key based on knowledge of the encryption key, and vice versa, in any reasonable amount of time.</p>

<h4>Asymmetric Encryption Algorithms</h4>

<p>Asymmetric algorithms use formulas that anyone can look up. The pair of unrelated keys is what makes these algorithms secure. The asymmetric algorithms include:</p>

<font color="green">
<ul>
<li>RSA (Rivest-Shamir-Adleman) 
<li>Diffie-Hellman 
<li>ElGamal 
<li>Elliptic Curve Cryptography (ECC) 
</ul></font>


<p><font color="red">RSA (Rivest-Shamir-Adleman)</font> - uses the product of two very large prime numbers with an equal length of between 100 and 200 digits. Browsers use RSA to establish a secure connection.</p>

<p><font color="red">Diffie-Hellman</font> - provides an electronic exchange method to share the secret key. Secure protocols, such as Secure Sockets Layer (SSL), Transport Layer Security (TLS), Secure Shell (SSH), and Internet Protocol Security (IPsec), use Diffie-Hellman.</p>

<p><font color="red">ElGamal</font> - uses the U.S. government standard for digital signatures. This algorithm is free for use because no one holds the patent.</p>

<p><font color="red">Elliptic Curve Cryptography (ECC)</font> - uses elliptic curves as part of the algorithm. In the U.S., the National Security Agency uses ECC for digital signature generation and key exchange.</p>
