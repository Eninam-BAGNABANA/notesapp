<h3>Shortened Expression</h3>
<font color="blue">2001:0db8:3c4d:0012:0000:0000:1234:56ab</font><br><br>
<ol>
<li>First, you can drop any leading zeros in each of the individual blocks. After you do that, the sample address from earlier would then look like this:<br>
<font color="blue">2001:db8:3c4d:12:0:0:1234:56ab</font><br><br>

<li>Okay, that’s a definite improvement—at least we don’t have to write all of those extra zeros! <br>
But what about whole blocks that don’t have anything in them except zeros? Well, we can kind of lose those too—at least some of them. <br>
Again referring to our sample address, we can remove the two consecutive blocks of zeros by replacing them with a doubled colon, like this:<br>
<font color="blue">2001:db8:3c4d:12::1234:56ab</font><br><br>

<li>Cool—we replaced the blocks of all zeros with a doubled colon. The rule you have to follow to get away with this is that you can replace <br>
only one contiguous block of such zeros in an address. So if my address has four blocks of zeros and each of them were separated,<br>
I just don’t get to replace them all because I can replace only one contiguous block with a doubled colon. <br><br>
Check out this example:<br>
<font color="blue">2001:0000:0000:0012:0000:0000:1234:56ab</font><br>
And just know that you can’t do this: <font color="blue">2001::12::1234:56ab</font><br>
Instead, the best you can do is this: <font color="blue">2001::12:0:0:1234:56ab</font><br><br>
</ol>

If we have more than one contiguous four blocks we must replace the longest (In the previous example they have the same lenght)

