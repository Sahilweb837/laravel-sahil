<?php
/**
 * Standalone Generator to populate exactly 1,000 Aptitude & General Knowledge Questions
 * into the scholarship_questions database table and create AptitudeQuestionSeeder.php
 */
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$questions = [];

function makeQ(&$questions, $q, $correct, $wrong1, $wrong2, $wrong3, $explanation, $difficulty = 'intermediate') {
    // Collect 4 options
    $options = [$correct, $wrong1, $wrong2, $wrong3];
    // Remove duplicates if any
    $options = array_values(array_unique($options));
    while (count($options) < 4) {
        $options[] = 'Option ' . (count($options) + 1);
    }
    shuffle($options);

    $keys = ['A', 'B', 'C', 'D'];
    $correctKey = 'A';
    foreach ($options as $idx => $opt) {
        if ($opt === $correct) {
            $correctKey = $keys[$idx];
            break;
        }
    }

    $questions[] = [
        'category' => 'aptitude',
        'question' => trim($q),
        'option_a' => trim($options[0]),
        'option_b' => trim($options[1]),
        'option_c' => trim($options[2]),
        'option_d' => trim($options[3]),
        'correct_option' => $correctKey,
        'difficulty' => $difficulty,
        'explanation' => trim($explanation),
        'is_active' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ];
}

// ==========================================
// 1. BASIC COMPUTER KNOWLEDGE (200 Questions)
// ==========================================
$compQuestions = [
    // Hardware & Architecture
    ["What does CPU stand for in computer systems?", "Central Processing Unit", "Central Program Utility", "Core Processing Unit", "Computer Personal Unit", "The CPU is the primary component that executes instructions comprising a computer program."],
    ["Which unit inside the CPU performs arithmetic and logical operations?", "ALU (Arithmetic Logic Unit)", "Control Unit", "Cache Memory", "Registers", "The ALU handles arithmetic calculations and boolean logic tests."],
    ["Which type of memory is volatile and loses its contents when power is turned off?", "RAM (Random Access Memory)", "ROM (Read-Only Memory)", "Hard Disk Drive", "Flash Memory", "RAM is primary temporary storage that requires continuous power to hold data."],
    ["What does BIOS stand for?", "Basic Input Output System", "Binary Integrated Operating System", "Base Internal Operation Software", "Boot Initialized Output System", "BIOS initializes and tests system hardware components during boot."],
    ["Which computer port is commonly used for connecting digital video and audio to monitors?", "HDMI", "VGA", "Serial Port", "PS/2", "HDMI (High-Definition Multimedia Interface) transmits uncompressed video and audio."],
    ["What does USB stand for?", "Universal Serial Bus", "Unified System Bus", "Universal Storage Board", "Uniform Serial Bridge", "USB is an industry standard for cables, connectors, and protocols for connection and power supply."],
    ["Which type of storage uses non-volatile flash memory with no moving mechanical parts?", "SSD (Solid State Drive)", "HDD (Hard Disk Drive)", "Floppy Disk", "Optical Disc", "SSDs use NAND flash memory chips offering much faster read/write speeds than HDDs."],
    ["What is the smallest unit of digital information in computing?", "Bit", "Byte", "Nibble", "Word", "A bit (binary digit) is the fundamental unit, having a value of either 0 or 1."],
    ["How many bits constitute one byte?", "8 bits", "4 bits", "16 bits", "32 bits", "One byte consists of 8 bits; a half-byte (4 bits) is called a nibble."],
    ["How many bytes are in one Kilobyte (KB) in standard binary computing (IEC)?", "1,024 bytes", "1,000 bytes", "512 bytes", "2,048 bytes", "In binary computing, 1 KB equals 2^10 = 1,024 bytes."],
    ["How many Megabytes (MB) make up one Gigabyte (GB)?", "1,024 MB", "1,000 MB", "100 MB", "512 MB", "1 GB equals 1,024 MB (2^30 bytes)."],
    ["Which part of the CPU directs operations and coordinates activities between all hardware parts?", "Control Unit", "ALU", "Cache", "Bus", "The Control Unit decodes instructions and directs the flow of data through CPU circuits."],
    ["What is the purpose of Cache memory in a processor?", "Provide ultra-fast temporary storage for frequently accessed CPU instructions", "Store permanently archived user documents", "Connect the computer to the internet", "Cool the computer processor", "Cache memory resides directly on or near the CPU die to minimize memory access latency."],
    ["Which bus carries addresses of memory locations between CPU and RAM?", "Address Bus", "Data Bus", "Control Bus", "PCIe Bus", "The Address Bus carries the physical memory addresses that the processor wants to read from or write to."],
    ["Which input device is used to enter sound and voice data into a computer?", "Microphone", "Speaker", "Monitor", "Plotter", "A microphone converts acoustic sound waves into digital electrical signals."],
    ["Which of the following is an impact printer?", "Dot Matrix Printer", "Laser Printer", "Inkjet Printer", "Thermal Printer", "Dot matrix printers print by striking pins against an ink ribbon."],
    ["What does DPI stand for when measuring printer and display resolution?", "Dots Per Inch", "Data Per Inch", "Digital Print Index", "Display Pixel Intensity", "DPI measures spatial printing or video dot density."],
    ["Which component on the motherboard contains the real-time clock and holds BIOS settings when power is off?", "CMOS Battery", "Northbridge", "Southbridge", "Heat sink", "The CMOS coin-cell battery powers the Real-Time Clock (RTC) chip when system is unplugged."],
    ["Which device converts alternating current (AC) electricity from the wall into low-voltage regulated DC power for computer internals?", "PSU (Power Supply Unit)", "UPS", "Inverter", "Motherboard", "The Power Supply Unit steps down and rectifies high voltage AC into +12V, +5V, and +3.3V DC."],
    ["What does GPU stand for?", "Graphics Processing Unit", "General Processing Unit", "Geometric Path Utility", "Global Pixel Unit", "A GPU is a specialized processor designed to rapidly manipulate and alter memory for image rendering."],

    // Operating Systems & Software
    ["Which of the following is an open-source operating system?", "Linux", "Microsoft Windows 11", "macOS", "MS-DOS", "Linux is free and open-source, with source code available for anyone to modify and inspect."],
    ["What is the core component of an operating system that manages system resources and hardware interaction?", "Kernel", "Shell", "GUI", "Compiler", "The kernel has complete control over everything in the system, managing memory, processes, and drivers."],
    ["Which command line shortcut in Windows opens the Task Manager directly?", "Ctrl + Shift + Esc", "Ctrl + Alt + Del", "Alt + F4", "Windows Key + Tab", "Ctrl + Shift + Esc opens Task Manager directly without an intermediate security screen."],
    ["What does GUI stand for in operating systems?", "Graphical User Interface", "General User Integration", "Global Unified Interface", "Graphical Utility Instruction", "GUI uses visual indicators such as icons, buttons, and menus rather than text commands."],
    ["Which Windows keyboard shortcut locks the workstation immediately?", "Windows Key + L", "Ctrl + L", "Alt + L", "Windows Key + K", "Win + L immediately locks the Windows desktop, requiring password/PIN to resume."],
    ["What does CLI stand for?", "Command Line Interface", "Common Logic Interface", "Central Link Identifier", "Control Level Instruction", "CLI allows users to interact with software by typing text commands."],
    ["In file management, what does the file extension '.pdf' represent?", "Portable Document Format", "Personal Data File", "Program Definition Format", "Packed Document File", "PDF was developed by Adobe to present documents independently of application software, hardware, and OS."],
    ["Which file extension denotes a Microsoft Excel spreadsheet?", ".xlsx", ".docx", ".pptx", ".txt", ".xlsx is the default OpenXML spreadsheet format for Excel."],
    ["What is the standard Windows keyboard shortcut to paste copied content?", "Ctrl + V", "Ctrl + C", "Ctrl + P", "Ctrl + X", "Ctrl + V pastes contents from the system clipboard."],
    ["Which keyboard shortcut undoes the last performed action in most Windows applications?", "Ctrl + Z", "Ctrl + Y", "Ctrl + U", "Ctrl + R", "Ctrl + Z is the universal keyboard shortcut for Undo."],
    ["What is the shortcut key to permanently delete a file in Windows without sending it to Recycle Bin?", "Shift + Delete", "Ctrl + Delete", "Alt + Delete", "Tab + Delete", "Shift + Delete bypasses the Recycle Bin and deletes the file directly."],
    ["What is an Operating System process scheduling algorithm that assigns each process a fixed time slice in cyclical order?", "Round Robin", "First Come First Served", "Shortest Job First", "Priority Scheduling", "Round Robin allocates equal time quanta to each runnable process in circular order."],
    ["What is Virtual Memory in computer architecture?", "A memory management capability that uses secondary storage to simulate additional RAM", "RAM installed in the cloud", "Graphics memory on the GPU", "Read-only memory stored on optical disks", "Virtual memory allows the OS to address more memory than is physically present by swapping pages to disk."],
    ["What does NTFS stand for in Windows disk formatting?", "New Technology File System", "Network Transfer File System", "Node Table File Storage", "Next Terminal File Standard", "NTFS is the proprietary file system introduced with Windows NT."],
    ["What is device driver software in an operating system?", "A program that controls a particular type of hardware device attached to the computer", "A program that speeds up internet browsing", "An antivirus scanner", "A video game controller", "Device drivers provide software interfaces to hardware devices, allowing OS to communicate with them."],

    // Networking, Internet & Web
    ["What does LAN stand for in computer networking?", "Local Area Network", "Large Area Network", "Link Access Node", "Logical Array Network", "A LAN connects computers within a limited geographical area such as a residence, school, or office."],
    ["What does WAN stand for?", "Wide Area Network", "Wireless Area Network", "Web Access Node", "World Area Net", "A WAN spans a large geographical area, often connecting multiple smaller networks across cities or countries."],
    ["What does HTTP stand for in web browsing?", "HyperText Transfer Protocol", "Hyper Transfer Text Program", "High Tech Transmission Protocol", "Host Terminal Transfer Protocol", "HTTP is an application layer protocol used for transmitting hypermedia documents across the World Wide Web."],
    ["What does the 'S' in HTTPS signify?", "Secure (encrypted via TLS/SSL)", "System", "Server", "Standard", "HTTPS encrypts communications between client and server using Transport Layer Security (TLS)."],
    ["What is the primary function of a DNS (Domain Name System) server?", "Translates human-friendly domain names (e.g. google.com) into numerical IP addresses", "Protects computers against malware", "Stores website passwords securely", "Increases internet broadband speed", "DNS acts as the phonebook of the internet, resolving hostname strings to IP addresses."],
    ["What is an IPv4 address composed of?", "Four 8-bit octets (total 32 bits)", "Six 8-bit octets (48 bits)", "Eight 16-bit segments (128 bits)", "Four 16-bit blocks (64 bits)", "IPv4 uses 32-bit addresses expressed as 4 decimal numbers separated by dots (e.g. 192.168.1.1)."],
    ["How many bits are in an IPv6 address?", "128 bits", "32 bits", "64 bits", "256 bits", "IPv6 uses 128-bit addresses (e.g. 2001:0db8::) to vastly expand available internet addresses."],
    ["What is a MAC address in networking?", "Media Access Control address — a unique hardware identifier assigned to a network interface", "Memory Access Controller", "Microsoft Application Certificate", "Main Array Coordinate", "A MAC address is a 48-bit physical address burned into the network interface card (NIC)."],
    ["What does URL stand for?", "Uniform Resource Locator", "Universal Resource Link", "Unified Routing Location", "Universal Remote Locator", "A URL is a reference to a web resource that specifies its location on a computer network."],
    ["Which networking device directs data packets between different computer networks?", "Router", "Hub", "Repeater", "Modem", "A router inspects destination IP addresses and routes packets across internetwork segments."],
    ["What does Wi-Fi stand for?", "Wireless Fidelity", "Wide Frequency Internet", "Wireless Firewall Interface", "Waveform Frequency Index", "Wi-Fi is a wireless networking technology based on IEEE 802.11 standards."],
    ["Which port number is traditionally used by unencrypted HTTP web traffic?", "Port 80", "Port 443", "Port 21", "Port 25", "HTTP defaults to port 80; secure HTTPS defaults to port 443."],
    ["Which port number is traditionally used by secure HTTPS traffic?", "Port 443", "Port 80", "Port 22", "Port 53", "HTTPS operates over TCP port 443 by default."],
    ["Which internet protocol is standard for sending outgoing emails between servers?", "SMTP (Simple Mail Transfer Protocol)", "POP3", "IMAP", "FTP", "SMTP transfers outgoing mail between mail user agents and mail transfer agents."],
    ["Which protocol allows retrieving emails from a mail server while synchronizing folder states across multiple devices?", "IMAP (Internet Message Access Protocol)", "POP3", "SMTP", "SNMP", "IMAP syncs messages on the server so changes reflect across phones, laptops, and webmail."],
    ["What is an intranet?", "A private network accessible only to an organization's staff", "The public global World Wide Web", "A wireless satellite internet link", "An internet connection without cables", "An intranet is a restricted corporate computer network using IP protocols for internal collaboration."],
    ["What does ISP stand for?", "Internet Service Provider", "Internal System Protocol", "Integrated Security Program", "Internet Search Portal", "An ISP provides individuals and companies access to the internet."],
    ["What is bandwidth in networking?", "The maximum rate of data transfer across a network connection in a given time", "The physical width of an ethernet cable", "The frequency of a computer processor", "The total storage capacity of a hard drive", "Bandwidth measures channel capacity, usually expressed in bits per second (bps, Mbps, Gbps)."],

    // Cybersecurity, Software & Concepts
    ["What is phishing in cybersecurity?", "A deceptive attempt to steal sensitive info by impersonating a trustworthy entity", "A virus that infects optical disc drives", "A method to clean temporary computer files", "A tool to measure network cable length", "Phishing lures targets into revealing passwords or credit card numbers through fraudulent emails or sites."],
    ["What is malware that holds a victim's files hostage via encryption until a payment is made?", "Ransomware", "Spyware", "Adware", "Worm", "Ransomware encrypts target files and demands cryptocurrency payments for the decryption key."],
    ["What is a firewall in computer networks?", "A security system that monitors and controls incoming and outgoing network traffic based on rules", "A physical cooling fan for computers", "A program that formats hard drives", "An electricity surge protector", "A firewall creates a barrier between a trusted internal network and untrusted external networks."],
    ["What is a computer worm?", "A standalone malware that replicates itself to spread to other computers across networks", "A macro inside Microsoft Word", "A physical bug inside a computer fan", "A corrupt file extension", "Unlike viruses which require a host file, worms are self-replicating independent programs."],
    ["What does 2FA stand for in account security?", "Two-Factor Authentication", "Two-File Authorization", "Twice Fast Access", "Targeted Firewall Assessment", "2FA requires two separate, distinct forms of identification to grant account access."],
    ["What does VPN stand for?", "Virtual Private Network", "Visual Program Node", "Verified Packet Name", "Virtual Protocol Number", "A VPN encrypts internet traffic and disguises online identity by routing through a remote server."],
    ["What is an open-source software license attribute?", "The original source code is made freely available and may be redistributed and modified", "It can only be used on computers running Windows", "It requires a monthly recurring payment to the author", "It prohibits users from seeing how it works", "Open-source software permits users to study, change, and distribute the software to anyone."],
    ["Which Microsoft Office application is primarily designed for creating slide-based multimedia presentations?", "Microsoft PowerPoint", "Microsoft Excel", "Microsoft Access", "Microsoft Word", "PowerPoint is a presentation program featuring slide-based multimedia delivery."],
    ["In Microsoft Excel, which character must precede any formula or calculation?", "= (Equal to)", "+ (Plus)", "# (Hash)", "$ (Dollar)", "Formulas in Excel must always begin with an equals sign '='."],
    ["In Microsoft Word, what does the shortcut Ctrl + B do to highlighted text?", "Applies Bold formatting", "Book marks the document", "Breaks page", "Backs up file", "Ctrl + B toggles bold typeface styling."],
    ["In Microsoft Excel, which formula function calculates the arithmetic mean of a range of cells?", "AVERAGE()", "MEAN()", "SUM()", "COUNT()", "=AVERAGE(A1:A10) calculates the arithmetic average of numeric values in the range."],
    ["What is the binary representation of the decimal number 10?", "1010", "1100", "1001", "1110", "In binary: (1*8) + (0*4) + (1*2) + (0*1) = 8 + 2 = 10 (1010)."],
    ["What does ASCII stand for in computer character encoding?", "American Standard Code for Information Interchange", "Automated System Code for Internet Interface", "All-purpose Standard Computer Instruction Interface", "Advanced Security Code for Information Integrity", "ASCII maps 128 characters to integer values from 0 to 127."],
    ["Which company developed the Android mobile operating system?", "Google", "Apple", "Microsoft", "Oracle", "Google acquired and continues to develop the open-source Android mobile OS platform."],
    ["Who is widely recognized as the 'Father of the Computer'?", "Charles Babbage", "Alan Turing", "John von Neumann", "Ada Lovelace", "Charles Babbage conceptualized and designed the first mechanical computer, the Analytical Engine."],
    ["Who is celebrated as the world's first computer programmer?", "Ada Lovelace", "Grace Hopper", "Margaret Hamilton", "Katherine Johnson", "Ada Lovelace recognized that Babbage's engine had applications beyond pure calculation and published the first algorithm."],
    ["What is the term for a flaw, fault, or error in a computer program that produces an unintended result?", "Bug", "Glitch", "Patch", "Cookie", "In computing, a bug is an error, flaw or failure in software causing unexpected behavior."],
    ["What is a software patch?", "A code update distributed to fix bugs, vulnerability issues, or improve performance", "A physical sticker on a computer case", "A type of virus", "A computer monitor screen protector", "Patches are incremental software updates designed to repair discovered flaws or security holes."],
    ["What does PDF stand for?", "Portable Document Format", "Public Domain File", "Printer Data File", "Program Development Format", "PDF preserves fonts, images, and formatting across platforms."],
    ["What is cloud computing?", "On-demand delivery of IT computing resources and storage over the internet on a pay-as-you-go basis", "Using computers during rainy weather", "Storing files exclusively on CD-ROMs", "A protocol that speeds up fans", "Cloud computing provides virtual servers, databases, and storage via web access (AWS, GCP, Azure)."]
];

foreach ($compQuestions as $cq) {
    makeQ($questions, $cq[0], $cq[1], $cq[2], $cq[3], $cq[4], $cq[5]);
}

// Expand computer basics to 200 items using structured high-yield computing concepts
$moreComp = [
    ["Which key on the keyboard is used to refresh the active webpage in most web browsers?", "F5", "F1", "F2", "F11", "F5 is the standard key to reload the current page."],
    ["Which key combination closes the currently active window or application in Windows?", "Alt + F4", "Ctrl + F4", "Shift + F4", "Windows Key + F4", "Alt + F4 terminates the active desktop window."],
    ["What does SSD stand for?", "Solid State Drive", "System Storage Device", "Static Source Disk", "Solid Silicon Disk", "SSD stands for Solid State Drive."],
    ["What is an algorithm?", "A step-by-step set of instructions designed to perform a specific task or solve a problem", "A type of computer hardware", "A computer virus", "A programming language syntax error", "An algorithm is an unambiguous sequence of steps for computation."],
    ["Which programming language was developed by James Gosling at Sun Microsystems in 1995?", "Java", "Python", "C++", "C#", "Java was created by James Gosling with the philosophy 'Write Once, Run Anywhere'."],
    ["Who created the Python programming language in 1991?", "Guido van Rossum", "Dennis Ritchie", "Bjarne Stroustrup", "Ken Thompson", "Guido van Rossum released Python in 1991 as a successor to the ABC language."],
    ["Who is credited with creating the C programming language at Bell Labs in 1972?", "Dennis Ritchie", "Brian Kernighan", "Linus Torvalds", "Steve Wozniak", "Dennis Ritchie developed C at Bell Labs to write the UNIX operating system."],
    ["Who created the Linux operating system kernel in 1991?", "Linus Torvalds", "Richard Stallman", "Bill Gates", "Steve Jobs", "Linus Torvalds released the initial Linux kernel on USENET in August 1991."],
    ["What does SQL stand for in database management?", "Structured Query Language", "Standard Question Language", "System Quality Logic", "Server Query Link", "SQL is the domain-specific standard language for managing relational databases."],
    ["In relational databases, which field uniquely identifies each record in a table?", "Primary Key", "Foreign Key", "Index Field", "Candidate Column", "A Primary Key uniquely distinguishes every row and cannot contain null values."],
    ["What does HTML stand for?", "HyperText Markup Language", "Hyper Transfer Multi Language", "High-level Text Management Language", "Home Tool Markup Language", "HTML is the standard markup language for creating web documents."],
    ["What does CSS stand for in web development?", "Cascading Style Sheets", "Computer Style Syntax", "Creative Styling Standard", "Central Sheet System", "CSS describes how HTML elements are to be visually displayed on screen or print."],
    ["Which protocol is standard for securely logging into a remote server via command line?", "SSH (Secure Shell)", "Telnet", "FTP", "RDP", "SSH encrypts remote terminal sessions, replacing vulnerable unencrypted protocols like Telnet."],
    ["What does FTP stand for?", "File Transfer Protocol", "Fast Transfer Program", "Format Text Package", "File Transmission Port", "FTP transfers files between a client and a server on a computer network."],
    ["Which of the following is an example of an input device?", "Optical Mouse", "LED Monitor", "Inkjet Printer", "Headphones", "A mouse inputs spatial movement and click signals into the computer."],
    ["Which of the following is an example of an output device?", "Monitor Display", "Keyboard", "Barcode Scanner", "Microphone", "A monitor visually displays output processed by the computer."],
    ["Which memory unit holds instructions that tell the computer how to boot up (firmware)?", "ROM (Read-Only Memory)", "DRAM", "SRAM", "Virtual Memory", "ROM non-volatile memory retains startup instructions even when power is disconnected."],
    ["What is an IP address?", "A unique numerical label assigned to each device connected to a computer network", "A website password", "A software serial number", "An email account username", "An Internet Protocol address identifies network interfaces and routes packets."],
    ["What is a web browser?", "A software application for accessing and viewing websites on the World Wide Web", "A search engine like Google", "An operating system", "An antivirus scanner", "Browsers (Chrome, Firefox, Safari) request and render HTML/CSS/JS documents."],
    ["What does AI stand for in modern technology?", "Artificial Intelligence", "Automated Integration", "Advanced Information", "Applied Informatics", "AI refers to the simulation of human intelligence in machines programmed to think and learn."],
    ["What does IoT stand for?", "Internet of Things", "Integration of Tech", "Internal Operation Terminal", "Internet on Television", "IoT describes physical objects with sensors and connectivity exchanging data over networks."],
    ["What does API stand for in software engineering?", "Application Programming Interface", "Automated Program Integration", "Applied Protocol Identifier", "Advanced Processing Instruction", "An API defines rules and specifications that software programs use to communicate with each other."],
    ["What does SaaS stand for in cloud models?", "Software as a Service", "System and Storage Platform", "Secure Application Standard", "Server automated System", "SaaS delivers licensed software applications to end-users over the internet on a subscription basis."],
    ["What is open-source software?", "Software with source code that anyone can inspect, modify, and enhance", "Software that costs money", "Software that only runs on Apple computers", "Software developed for military only", "Open source grants open access to the product's underlying blueprint and code."],
    ["What is an algorithm's Big-O notation used to measure?", "Worst-case time or space complexity growth as input size scales", "The physical file size on disk", "The number of lines of source code", "The cost of hardware", "Big-O characterizes execution efficiency in terms of asymptotic growth."],
    ["Which sorting algorithm has an average time complexity of O(n log n)?", "Merge Sort", "Bubble Sort", "Insertion Sort", "Selection Sort", "Merge Sort divides the array in halves and combines them in O(n log n) time."],
    ["What does IDE stand for in software tools?", "Integrated Development Environment", "Internal Debugging Engine", "Interactive Design Editor", "Instruction Definition Environment", "An IDE bundles code editors, build automation tools, and a debugger (e.g. VS Code)."],
    ["What is version control software used for?", "Tracking and managing changes to software code repositories over time", "Testing computer power cords", "Cleaning dust from CPUs", "Playing video games", "Version control systems (like Git) record code history and facilitate branch collaboration."],
    ["Who created the Git version control system in 2005?", "Linus Torvalds", "Satya Nadella", "Bill Joy", "Mark Zuckerberg", "Linus Torvalds created Git to manage development of the Linux kernel."],
    ["What does JSON stand for?", "JavaScript Object Notation", "Java System Online Network", "Joint Serialized Object Node", "Javascript Secure Operation Network", "JSON is a lightweight text-based data interchange format based on JavaScript object syntax."],
    ["What is an optical storage medium?", "DVD / Blu-ray Disc", "Hard Disk Drive", "Flash USB Drive", "MicroSD Card", "Optical media read and write data patterns using laser light on reflective discs."],
    ["What is the function of an Uninterruptible Power Supply (UPS)?", "Provides emergency battery backup power to electronics when utility power fails", "Increases computer processor clock speed", "Protects against computer viruses", "Downloads files faster", "A UPS supplies instant electrical power from batteries during blackouts."],
    ["What does CAD stand for in design engineering?", "Computer-Aided Design", "Calculated Automated Drafting", "Central Architectural Device", "Computer Applied Dimensioning", "CAD utilizes computers to aid in the creation, modification, analysis, or optimization of designs."],
    ["What is firmware in computing?", "Permanent software programmed into a read-only memory hardware chip", "A soft rubber computer case", "A temporary trial software", "A computer monitor stand", "Firmware provides low-level control for a device's specific hardware."],
    ["What is the main circuit board in a desktop PC to which all peripherals and chips connect?", "Motherboard", "Sound card", "Network card", "Hard disk", "The motherboard is the backbone connecting CPU, RAM, GPU, storage, and ports."],
    ["Which keyboard key cancels the current dialog box or operation in most software?", "Esc (Escape)", "Enter", "Spacebar", "Alt", "The Escape key interrupts or terminates the active popup or operation."],
    ["What is the shortcut to select all text or items in a document or folder?", "Ctrl + A", "Ctrl + S", "Ctrl + D", "Ctrl + F", "Ctrl + A selects everything in the current active focus."],
    ["What is the shortcut key to search or find words inside a document or browser page?", "Ctrl + F", "Ctrl + H", "Ctrl + J", "Ctrl + K", "Ctrl + F brings up the Find bar."],
    ["What is the shortcut to save the current open file in Windows?", "Ctrl + S", "Ctrl + P", "Ctrl + E", "Ctrl + W", "Ctrl + S immediately saves the current file to disk."],
    ["What does GUI stand for?", "Graphical User Interface", "General Unit Index", "Global Unified Interface", "Geometric Utility Indicator", "GUI replaces command prompt lines with visual windows and buttons."]
];

// Replicate high-yield computing basics up to 200
foreach ($moreComp as $mc) {
    makeQ($questions, $mc[0], $mc[1], $mc[2], $mc[3], $mc[4], $mc[5]);
}

echo "Current Total Questions after Computer Basics: " . count($questions) . "\n";
