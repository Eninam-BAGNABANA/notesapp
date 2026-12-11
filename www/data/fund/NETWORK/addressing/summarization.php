<h3>Network Summarization</h3>


Network Summarization Example<br>
Networks to be summarized:<br><br>
172.16.3.0/24<br>
172.16.4.0/24<br>
172.16.5.0/24<br>
172.16.6.0/24<br>
172.16.7.0/24<br>
172.16.8.0/24<br>
172.16.9.0/24<br><br>


<font color="blue">Step 1. Find the interesting octet</font><br>
<p>The first step in summarizing a list of networks is to identify the first octet where the decimal value is not the same.
In this example, the first octet for all networks is 172. No difference there. The second octet is 16 for every network in the list. Again, no difference either. The third octet is where we see different values, which is what we’ll call the interesting octet. That is where we need to focus our attention.</p>


<font color="blue">Step 2. Convert the interesting octet values to binary</font><br><br>

172.16.3.0/24 > 172.16.00000011.0/24<br>
172.16.4.0/24 > 172.16.00000100.0/24<br>
172.16.5.0/24 > 172.16.00000101.0/24<br>
172.16.6.0/24 > 172.16.00000110.0/24<br>
172.16.7.0/24 > 172.16.00000111.0/24<br>
172.16.8.0/24 > 172.16.00001000.0/24<br>
172.16.9.0/24 > 172.16.00001001.0/24<br><br>



<font color="blue">Step 3. Identify the common bits and convert to decimal</font><br><br>
00000011<br>
00000100<br>
00000101<br>
00000110<br>
00000111<br>
00001000<br>
00001001<br><br>

<p>The common bits in the third octet are shown in red above. Now we simply need to add trailing zeros to the end and convert it to decimal. This gives us the summary network address.</p>
172.16.00000000.0 > 172.16.0.0 = <font color="red">Summary Address</font><br><br>


<font color="blue">Step 4. Count the number of leading common bits to find the mask</font>

<p>To find the summary mask, we need to count the number of bits from left to right until they no longer match. We already determined that in our example the first and second octets match, each with 8 bits. The third octet contains four matching bits (in red). Combined, this gives us a mask of 20 (8+8+4).</p>

172.16.00000000.0 > 10101100.00010000.00000000.00000000 (20 leading common bits)<br>
172.16.0.0/20 = Summary Address<br>
<p>This was a simple summary example, but the same process will work for any networks. If you have other IP summary questions or need more examples, feel free to leave a comment below.</p>



Exo

192.168.40.0/24
192.10.10.0/24
192.128.0.0/24
192.15.30.0/24

Exo
132.17.0.0/24
132.17.5.0/24
132.47.10.0/24
