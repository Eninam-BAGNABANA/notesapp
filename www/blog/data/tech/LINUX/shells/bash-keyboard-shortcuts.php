<h3>Bash Keyboard Shortcuts</h3>

<font color="blue">Ctrl+D</font> or the <font color="blue">Delete</font> key deletes the character under the cursor<br>
<font color="blue">Ctrl+K</font> deletes all text from the cursor to the end of the line<br>
<font color="blue">Ctrl+X</font> and then <font color="blue">Backspace</font> deletes all of the text from the cursor to the beginning of the line.<br>
<font color="blue">Esc and then U</font> converts text from the cursor to the end of the word to uppercase<br>
<font color="blue">Esc and then L</font> converts text from the cursor to the end of the word to lowercase<br>
<font color="blue">Esc and then C</font> converts the letter under the cursor (or the first letter of the next word) to uppercase, leaving the rest of the word unaffected.<br>



<p>If the Ctrl+S keystroke causes your terminal to hang, press Ctrl+Q to resume
terminal operations. To keep your terminal from hanging when Ctrl+S is
used, type <font color="blue">[root@lab ~]# stty -ixon</font> at the command line.</p>


<p>In either event, if you can’t find the command you want or if you change your mind and
want to terminate the search, press Ctrl+G to do so.</p>

<p>Frequently, after finding a command in the history, you want to edit it. The bash shell,
like many shells, provides editing features modeled after those of the Emacs editor:</p>

<p>Move within the Line Press Ctrl+A or Ctrl+E to move the cursor to the start or end of
the line, respectively. The Left and Right arrow keys move within the line a character at a
time. Ctrl+B and Ctrl+F do the same, moving backward and forward within a line. Pressing
Ctrl plus the Left or Right arrow key moves backward or forward a word at a time, as does
pressing Esc and then B or F.</p>

<p>Delete Text Pressing Ctrl+D or the Delete key deletes the character under the cursor.
Pressing the Backspace key deletes the character to the left of the cursor. Pressing Ctrl+K
deletes all text from the cursor to the end of the line. Pressing Ctrl+X and then Backspace
deletes all of the text from the cursor to the beginning of the line.</p>

<p>Transpose Text Pressing Ctrl+T transposes the character before the cursor with the
character under the cursor. Pressing Esc and then T transposes the two words immediately
before (or under) the cursor.</p>

<p>Change Case Pressing Esc and then U converts text from the cursor to the end of the word
to uppercase. Pressing Esc and then L converts text from the cursor to the end of the word to
lowercase. Pressing Esc and then C converts the letter under the cursor (or the first letter of
the next word) to uppercase, leaving the rest of the word unaffected.</p>

<p>Invoke an Editor You can launch a full-fl edged editor to edit a command by pressing
Ctrl+X followed by Ctrl+E. The bash shell attempts to launch the editor defi ned by the
$FCEDIT or $EDITOR environment variable, or it launches Emacs as a last resort.</p>
