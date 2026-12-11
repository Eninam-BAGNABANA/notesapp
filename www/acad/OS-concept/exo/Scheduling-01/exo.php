<h3>Exercises : Scheduling</h3>
<hr><h4>PART I</h4>
t=0 (Date d'execution des 3 processus)<br><br>
P1 50 ms<br>
P2 17 ms<br>
P3 25 ms<br><br>

Calculer le Temps Moyen d'Attente dans chacun des ordonnancements suivants

<ol>
<li>FIFO
TA P1: 0 ms
TA P2: 50 ms
TA P3: 50+17=67 ms

TMA= (0+50+67)/3 = 39 ms


<li>SJF
TA P1: 17+25=42 ms
TA P2: 0 ms
TA P3: 17 ms

TMA= (42+0+17)/3 = 19,67 ms

<li>Tourniquet + FIFO (Quantum 5 ms)
TA P1: 42 ms
TA P2: 35 ms
TA P3: 42 ms

TMA= (42+35+42)/3 = 39.67 ms


<li>Tourniquet (Quantum 5 ms) + SJF
</ol>


<hr><h4>PART II</h4>
P1 13ms t =5s<br>
P2 29ms t =0ms<br>
P3 33ms t = 2ms<br>
P4 21ms t = 13ms<br>

<ol>
<li>Tourniquet (Quantum 5 ms) + FIFO
</ol>


<hr><hr>
P1 17ms t = 10 ms
P2 9 ms  t= 15ms
P3 21 ms t=0ms
	

Tourniquet + FIFO (Priorites fixe)
Quantum 5ms
P  TE    PR   t
P1 25 ms PR=3 t=0
P2 30ms 2 5
P3 40ms 1 5
P4 25ms 1 10
P5 10 ms 2 0

<hr>
P  TE      PR    t
P1 25 ms   1    10
P2 30ms    1    20
P3 40ms    2    0
P4 25ms    2    40
P5 10 ms   3    5
P6 10ms    3    30

Tourniquet + FIFO (Priorites fixe)
Tourniquet + SJF (Priorites fixe)
Tourniquet + FIFO (Priorites variable) 
Un processus aug de priorite s'il ne s execute pas 5 fois le quantum
Un processus dim de priorite s'il s execute 3 fois durant 5 fois le quantum



