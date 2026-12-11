<h3>VI Improved (vim)</h3>


vi stands for Visual Interface.<br>
VI Improved (vim)<br>


<h4>VI IMproved</h4>
<p>The version of vi that is shipped with Red Hat Enterprise Linux 7 is called vim. vim stands for VI IMproved, as vim comes with many features not found in the original vi, while still remaining (mostly) backward-compatible. Among the new features are popular options, such as </p>

<ul>
<li>syntax highlighting, 
<li>completion modes, 
<li>and spell-checking.
</ul>


<h4>Syntax</h4>

<font color="blue">[root@lab ~]# vi <i>file</i> </font><br><br>
<font color="blue">[root@lab ~]# vim <i>options</i> <i>file</i></font><br><br>

■ Open and edit a file. <br>
■ Creates file if it doesn’t exist<br>

<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/Files/cmd-vim"> <button id="morebutton">vim Command</button></a><br>



<h4>Execution modes</h4>
Vim functions in three different modes: 
<font color="green">
<ul>
<li>command mode
<li>insert mode
<li>last line mode. 
</ul>
</font>

<h4>Editing Steps</h4>
<p>When you first start working with a file, you are in command mode. Here, you can issue commands that allow you to move around your file without actually inserting text into the file.</p>

<p>When you’re ready to insert text into the file, you can use i or a  to move into insert mode, enabling you to insert text at the cursor location. To move out of insert mode back into command mode, just press the Esc key.</p>


<p>The last mode you can enter is last line mode, which you enter by typing a colon (:). In this mode, you can issue additional commands to save, quit, and do even more.</p>

esc [key] to quit mode<br>


<h4>Commands mode</h4>
<b>i</b>  insert (insert mode). insert text at the current cursor position<br>
<b>a</b> append (edit at end of line). append text after the current position of the cursor<br>
<b>v</b> (visual) selection<br>
<b>d</b> to cut the selection.<br>
<b>y</b> to copy the selection<br>
<b>yy</b> young (copy a line)<br>
<b>dd</b> delete (cut a line)<br>
<b>p</b> (paste)<br>
<b>P</b> if you want to paste it above the current line<br>
<b>x</b> to delete a single character.<br>
<b>dw</b> to delete the rest of the word. from the current position of the cursor to the end of the word<br>
<b>D</b> to delete from the current cursor position up to the end of the line<br>
<b>o</b> open a new line under the current position of the cursor<br>
<b>O</b> open a new line above the current position of the cursor.<br>
<b>r</b> modify character. put the cursor on the letter and press r. Next type a new letter as a replacement for the letter .<br>
<b>e</b> Moves to the end of a word<br>
<b>b</b> Moves to the beginning of a word<br>
<b>$</b> Moves to the end of a line<br>
<b>H</b> Moves to the first line onscreen<br>
<b>L</b> Moves to the last line onscreen<br>
<b>a</b> Appends after the cursor<br>
<b>o</b> Opens a new line below and inserts<br>
<b>O</b> Opens a new line above and inserts<br>
<b>R</b> Enters insert mode but replaces characters instead of inserting<br>
<b>dd</b> Deletes the current line<br>
<b>x</b> Deletes text under the cursor<br>
<b>yy</b> Yanks (copies) the current line<br>
<b>p</b> Pastes the yanked line<br>
<b>u</b> Undoes the last action<br>

<h4>Last line mode</h4>
<b>:set nonumber</b>     don’t show lines numbers<br>
<b>:set number</b>       show lines numbers<br>
<b>:<i>number</i></b>           go to a line<br>
<b>:q</b>                to quit page<br>
<b>:q!</b>               to quit page without saving<br>
<b>:w</b>                to save page If you want to save it under a new filename, just enter the new name after the w command.<br>
<b>:wq</b>               to save and quit page<br>
<b>:/<i>string</i></b>          search a string in file contains<br>
<b>:%s/<i>oldtext</i>/<i>newtext</i>/g</b> replaces oldtext with newtext in the current file<br>

