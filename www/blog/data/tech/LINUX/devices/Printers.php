<h3>Printers</h3>

 <p>Just like the video environment in Linux, printing in Linux can be somewhat complex. With a myriad of different types of printers available, trying to install the correct printer drivers as well as using the correct printer protocol to communicate with them can be a nightmare. </p>

 <p>Fortunately, the  Common Unix Printing System (CUPS) solves many of those problems for us. CUPS provides a common interface for working with any type of printer on your Linux system. It accepts print jobs using the PostScript document format and sends them to printers using a  print queue system. </p>

 <p>The print queue is a holding area for files sent to be printed. The print queue is normally confi gured to support not only a specifi c printer but also a specifi c printing format, such as landscape or portrait mode, single-sided or double-sided printing, or even color or blackand-white printing. There can be multiple print queues assigned to a single printer, or multiple printers that can accept jobs assigned to a single print queue.</p>

 <p>The CUPS software uses the Ghostscript program to convert the PostScript document into a format understood by the different printers. The Ghostscript program requires different drivers for the different printer types to know how to convert the document to make it printable on that type of printer. This is done using confi guration fi les and drivers. Fortunately, CUPS installs many different drivers for common printers on the market and automatically sets the confi guration requirements to use them. The confi guration fi les are stored in the  /etc/cups directory. </p>

 <p>To define a new printer on your Linux system, you can use the CUPS web interface. Open your browser and navigate to  http://localhost:631/ . Figure shows the web interface used by CUPS. 
 The CUPS web interface allows you to defi ne new printers, modify existing printers, and check on the status of print jobs sent to each printer. Not only does CUPS recognize directly connected printers, but you can also confi gure network printers using several standard network printing protocols, such as the Internet Printing Protocol (IPP) or the Microsoft Server Message Block (SMB) protocol.</p> 


<img height="600" width="1100" src="/DATA/OS/Linux/Devices/CUPS-01.jpg">