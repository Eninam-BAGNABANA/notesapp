<h3>Streams</h3>

Linux treats the input to and output from programs as a stream, which is a data
entity that can be manipulated.

<p>Ordinarily, input comes from the keyboard and output
goes to the screen. You can redirect these input and output streams to come from or go to
other sources, such as fi les. Similarly, you can pipe the output of one program as input into
another program. These facilities can be great tools to tie together multiple programs.

<p>To begin understanding redirection and pipes, you must fi rst understand the different fi le
descriptors. Linux handles all objects as fi les. This includes a program’s input and output
stream. To identify a particular fi le object, Linux uses fi le descriptors:</p>

<p>Standard Input Programs accept keyboard input via standard input, abbreviated STDIN.
Standard input’s file descriptor is 0 (zero). In most cases, this is the data that comes into the
computer from a keyboard.</p>

<p>Standard Output Text-mode programs send most data to their users via standard output,
abbreviated STDOUT. Standard output is normally displayed on the screen, either in
a full-screen text-mode session or in a GUI terminal emulator, such as an xterm. Standard
output’s fi le descriptor is 1 (one).</p>

<p>Standard Error Linux provides a second type of output stream, known as standard error,
abbreviated STDERR. Standard error’s fi le descriptor is 2 (two). This output stream is
intended to carry high-priority information such as error messages. Ordinarily, standard
error is sent to the same output device as standard output, so you can’t easily tell them
apart. You can redirect one independently of the other, though, which can be handy. For
instance, you can redirect standard error to a fi le while leaving standard output going to
the screen. This allows you to view the error messages at a later time.</p>