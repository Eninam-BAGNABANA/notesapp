<h3>jobs Command</h3>

jobs [OPTIONS] [JOBID]


<h4>Output</h4>
<ol>
<li>Job Number
<li>Current ( + or -)
<li>State
</ol>


<h4>Current</h4>

A plus symbol (+), identifies the job as the current default.<br>
When using commands such as fg or bg, this is the job they will affect when no job id is specified.<br><br>


A minus symbol (-) identifies that the job is next to become the default. <br>
When the current default exits, this will become the default job.<br><br>


If there is only a blank space (), this is just a standard job. <br>
However, it may become the default once a spot becomes available.<br><br>

Only one job can be designated by the plus symbol (+), and only one can be designated by the minus symbol (-).<br>


<h4>State</h4>

Running – This value indicates that the job is currently running and has not been suspended or has exited.<br><br>
Done – The job has been completed and exited with a status of 0.<br><br>
Done (code) – Like the above value, this indicates the job has been completed and exited. However, it has returned a non-zero exit status code. This code is displayed within the status indicator.<br><br>
Stopped – This value indicates that the job has been suspended and not exited. No reason for the suspension is provided with this status.<br><br>
Stopped (SIGTSTP) – This status means that the “SIGTSTP” signal was used to suspend the job.<br><br>
Stopped (SIGSTOP) – This value indicates that the job was suspended using the “SIGSTOP” signal.<br><br>
Stopped (SIGTTIN) – The status used here shows that the “SIGTTIN” signal was used when suspending the job.<br><br>
Stopped (SIGTTOU) – The final value indicates that the “SIGTTOU” signal was used to suspend the job.<br><br>



<h4>Options</h4>

-l : Display the command<br>
-n : Display new jobs<br>
-p : Display PID <br>