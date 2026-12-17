
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b1020">
<meta name="description" content="Adrian's developer portfolio. Projects, programming skills, and software development.">
<title>Adrian | Developer Portfolio</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Mono&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@2.16.0/devicon.min.css">

<style>
:root {
  --bg:#0b1020;
  --surface:#111a2e;
  --surface2:#16223a;
  --text:#f1f5ff;
  --muted:#9ba9c1;
  --line:#263650;
  --accent:#7c9cff;
  --accent2:#55dfbd;
  --radius:18px;
  --max:1120px;
}

body.light {
  --bg:#f5f7fc;
  --surface:#ffffff;
  --surface2:#edf1fa;
  --text:#17233b;
  --muted:#66748b;
  --line:#dce3ef;
  --accent:#4268df;
  --accent2:#008d70;
}

* {box-sizing:border-box;margin:0;padding:0}

html {scroll-behavior:smooth;scroll-padding-top:90px}

body {
  background:var(--bg);
  color:var(--text);
  font-family:Manrope,sans-serif;
  line-height:1.7;
  transition:background .25s,color .25s;
}

a {color:inherit;text-decoration:none}
button {font:inherit}
.container {width:min(var(--max),calc(100% - 40px));margin:auto}

header {
  position:sticky;
  top:0;
  z-index:100;
  background:color-mix(in srgb,var(--bg) 90%,transparent);
  backdrop-filter:blur(16px);
  border-bottom:1px solid var(--line);
}

.nav {
  min-height:76px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:20px;
}

.logo {
  font-size:1.25rem;
  font-weight:800;
  letter-spacing:-1px;
}

.logo span {color:var(--accent)}

.nav-links {
  display:flex;
  align-items:center;
  gap:28px;
}

.nav-links a {
  color:var(--muted);
  font-size:.87rem;
  font-weight:700;
  transition:.2s;
}

.nav-links a:hover {color:var(--accent)}

.theme-btn,.menu-btn {
  width:40px;height:40px;
  border:1px solid var(--line);
  border-radius:12px;
  background:var(--surface);
  color:var(--text);
  cursor:pointer;
  font-size:1.1rem;
}

.menu-btn {display:none}

.hero {
  padding:110px 0 95px;
  position:relative;
  overflow:hidden;
}

.hero:before {
  content:"";
  position:absolute;
  width:500px;height:500px;
  background:radial-gradient(circle,var(--accent) 0%,transparent 68%);
  opacity:.12;
  top:-200px;right:-100px;
  pointer-events:none;
}

.eyebrow {
  display:inline-flex;
  align-items:center;
  gap:9px;
  padding:7px 13px;
  border:1px solid var(--line);
  border-radius:30px;
  color:var(--accent2);
  font-size:.78rem;
  font-weight:800;
  letter-spacing:.5px;
}

.dot {
  width:8px;height:8px;
  background:var(--accent2);
  border-radius:50%;
  box-shadow:0 0 12px var(--accent2);
}

.hero h1 {
  font-size:clamp(3rem,8vw,6rem);
  line-height:1.08;
  letter-spacing:-5px;
  margin:28px 0 22px;
  font-weight:800;
}

.gradient {
  background:linear-gradient(100deg,var(--accent),var(--accent2));
  -webkit-background-clip:text;
  background-clip:text;
  color:transparent;
}

.hero p {
  max-width:650px;
  color:var(--muted);
  font-size:1.08rem;
}

.hero-actions {
  display:flex;
  flex-wrap:wrap;
  gap:13px;
  margin-top:32px;
}

.btn {
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:9px;
  padding:13px 21px;
  border-radius:12px;
  font-weight:800;
  font-size:.9rem;
  transition:transform .2s,opacity .2s;
}

.btn:hover {transform:translateY(-3px)}

.btn-primary {
  background:var(--accent);
  color:#fff;
}

.btn-secondary {
  border:1px solid var(--line);
  background:var(--surface);
}

.hero-code {
  margin-top:55px;
  max-width:760px;
  background:var(--surface);
  border:1px solid var(--line);
  border-radius:var(--radius);
  overflow:hidden;
}

.code-top {
  display:flex;
  align-items:center;
  gap:7px;
  padding:13px 17px;
  border-bottom:1px solid var(--line);
}

.circle {width:10px;height:10px;border-radius:50%;background:#ff6b6b}
.circle:nth-child(2){background:#ffc45b}
.circle:nth-child(3){background:#55dfbd}

.code-title {
  margin-left:auto;
  color:var(--muted);
  font: .72rem "DM Mono",monospace;
}

pre {
  overflow-x:auto;
  padding:23px;
  color:var(--accent2);
  font: .84rem/1.9 "DM Mono",monospace;
}

section {padding:75px 0}

.section-heading {
  display:flex;
  align-items:end;
  justify-content:space-between;
  gap:20px;
  margin-bottom:32px;
}

.section-heading h2 {
  font-size:clamp(1.8rem,4vw,2.6rem);
  letter-spacing:-1.5px;
}

.section-heading p {
  color:var(--muted);
  font-size:.88rem;
}

.section-label {
  color:var(--accent);
  font: .75rem "DM Mono",monospace;
  text-transform:uppercase;
  letter-spacing:2px;
  margin-bottom:8px;
}

.projects {
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:20px;
}

.project {
  background:var(--surface);
  border:1px solid var(--line);
  border-radius:var(--radius);
  padding:25px;
  display:flex;
  flex-direction:column;
  min-height:275px;
  transition:border-color .2s,transform .2s;
}

.project:hover {
  border-color:var(--accent);
  transform:translateY(-5px);
}

.project-top {
  display:flex;
  align-items:center;
  justify-content:space-between;
  margin-bottom:25px;
}

.project-icon {
  width:51px;height:51px;
  display:grid;
  place-items:center;
  border-radius:15px;
  background:var(--surface2);
  font-size:1.55rem;
}

.project-number {
  color:var(--muted);
  font: .75rem "DM Mono",monospace;
}

.project h3 {
  font-size:1.3rem;
  margin-bottom:9px;
  letter-spacing:-.5px;
}

.project p {
  color:var(--muted);
  font-size:.88rem;
  margin-bottom:22px;
}

.tags {
  display:flex;
  flex-wrap:wrap;
  gap:8px;
  margin-top:auto;
}

.tag {
  padding:5px 10px;
  border:1px solid var(--line);
  background:var(--surface2);
  color:var(--muted);
  border-radius:7px;
  font: .7rem "DM Mono",monospace;
}

.featured {
  border-color:color-mix(in srgb,var(--accent) 60%,var(--line));
  background:linear-gradient(145deg,var(--surface),var(--surface2));
}

.featured .project-icon {background:color-mix(in srgb,var(--accent) 15%,var(--surface2))}

.stack-groups {
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:18px;
}

.stack-group {
  padding:24px;
  background:var(--surface);
  border:1px solid var(--line);
  border-radius:var(--radius);
}

.stack-group h3 {
  font-size:1rem;
  margin-bottom:19px;
}

.tech-list {
  display:flex;
  flex-wrap:wrap;
  gap:11px;
}

.tech {
  display:flex;
  align-items:center;
  gap:9px;
  padding:9px 12px;
  border:1px solid var(--line);
  background:var(--surface2);
  border-radius:10px;
  font-size:.79rem;
  font-weight:700;
}

.tech i {font-size:21px}

.tech .plain-icon {
  font-size:19px;
  color:var(--accent);
}

.about-grid {
  display:grid;
  grid-template-columns:1.1fr .9fr;
  gap:30px;
}

.about-card,.contact-card {
  background:var(--surface);
  border:1px solid var(--line);
  border-radius:var(--radius);
  padding:30px;
}

.about-card p {
  color:var(--muted);
  margin-top:15px;
  font-size:.94rem;
}

.interests {
  display:grid;
  gap:13px;
}

.interest {
  padding:15px;
  background:var(--surface2);
  border-radius:12px;
  display:flex;
  align-items:center;
  gap:12px;
  font-size:.88rem;
  font-weight:700;
}

.interest span {font-size:1.3rem}

.contact-card {
  text-align:center;
  padding:55px 25px;
}

.contact-card h2 {
  font-size:clamp(2rem,5vw,3.1rem);
  letter-spacing:-2px;
}

.contact-card p {
  color:var(--muted);
  max-width:530px;
  margin:15px auto 27px;
}

footer {
  padding:25px 0;
  border-top:1px solid var(--line);
  color:var(--muted);
  font-size:.8rem;
}

.footer-inner {
  display:flex;
  justify-content:space-between;
  gap:15px;
  flex-wrap:wrap;
}

@media(max-width:760px) {
  .menu-btn {display:block}
  .nav-links {
    display:none;
    position:absolute;
    top:76px;left:0;right:0;
    background:var(--surface);
    padding:22px;
    border-bottom:1px solid var(--line);
    flex-direction:column;
    align-items:stretch;
    gap:17px;
  }
  .nav-links.open {display:flex}
  .nav-links a {padding:8px}
  .hero {padding:80px 0 60px}
  .hero h1 {letter-spacing:-2px}
  .projects,.stack-groups,.about-grid {grid-template-columns:1fr}
  section {padding:55px 0}
  .section-heading {align-items:start;flex-direction:column}
}

@media(max-width:420px) {
  .container {width:calc(100% - 28px)}
  .hero h1 {font-size:3rem}
  .project,.stack-group {padding:19px}
  pre {font-size:.73rem;padding:17px}
}
</style>
</head>

<body>

<header>
  <div class="container nav">
    <a class="logo" href="#">adrian<span>.</span>dev</a>

    <nav class="nav-links" id="navLinks">
      <a href="#home">Home</a>
      <a href="#projects">Projects</a>
      <a href="#stack">Tech Stack</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
    </nav>

    <div style="display:flex;gap:9px">
      <button class="theme-btn" id="themeBtn" aria-label="Toggle theme">☀</button>
      <button class="menu-btn" id="menuBtn" aria-label="Open navigation">☰</button>
    </div>
  </div>
</header>

<main>

<!-- HERO -->
<section class="hero" id="home">
  <div class="container">
    <div class="eyebrow">
      <span class="dot"></span>
      DEVELOPER FROM THE PHILIPPINES
    </div>

    <h1>
      Hi, I'm Adrian.<br>
      I build <span class="gradient">digital solutions.</span>
    </h1>

    <p>
      A self-taught developer passionate about building useful
      applications, web systems, and technology-driven solutions.
      I work with PHP, C, Python, and other technologies to turn
      ideas into working software.
    </p>

    <div class="hero-actions">
      <a href="#projects" class="btn btn-primary">Explore my projects ↗</a>
      <a href="#contact" class="btn btn-secondary">Get in touch</a>
    </div>

    <div class="hero-code">
      <div class="code-top">
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="circle"></span>
        <span class="code-title">developer.c</span>
      </div>
<pre><code>struct developer adrian = {
    .languages = {
        "C", "C++", "C#", "PHP",
        "Python", "JavaScript", "Kotlin"
    },
    .interests = {
        "systems programming",
        "web development",
        "networking",
        "software engineering"
    },
    .location = "Philippines"
};</code></pre>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects">
  <div class="container">
    <div class="section-heading">
      <div>
        <div class="section-label">01 / What I've built</div>
        <h2>Featured Projects</h2>
      </div>
      <p>Some of my development work and experiments.</p>
    </div>

    <div class="projects">

      <article class="project featured">
        <div class="project-top">
          <div class="project-icon">☀️</div>
          <span class="project-number">PROJECT / 01</span>
        </div>
        <h3>SunergyHub</h3>
        <p>
         sunergy hub is an arduino charging station for mobile phones with php integration with maya and gcasg,
          payement with qrcode, and activate the load in rfid to charge
          <!-- Replace with the actual project description. -->
        </p>
        <div class="tags">
          <span class="tag">Web Development</span>
          <span class="tag">Energy</span>
          <span class="tag">Arduino C/C++</span>
          <span class="tag">PHP</span>
          <span class="tag">JS</span>
          <span class="tag">CSS</span>
        </div>
      </article>

      <article class="project featured">
        <div class="project-top">
          <div class="project-icon">🏠</div>
          <span class="project-number">PROJECT / 02</span>
        </div>
        <h3>RentSafe</h3>
        <p>
          A rental management system for managing tenants,
          rental bills, payment records, security deposits,
          receipts, and property-related transactions.
        </p>
        <div class="tags">
          <span class="tag">PHP</span>
          <span class="tag">MySQL</span>
          <span class="tag">CSS</span>
          <span class="tag">JavaScript</span>
        </div>
      </article>


      

      <article class="project">
        <div class="project-top">
          <div class="project-icon">📚</div>
          <span class="project-number">PROJECT / 03</span>
        </div>
        <h3>BSED-Lib</h3>
        <p>
          A library management system developed with PHP
          and custom CSS theming.
        </p>
        <div class="tags">
          <span class="tag">PHP</span>
          <span class="tag">CSS</span>
        </div>
      </article>

      <article class="project">
        <div class="project-top">
          <div class="project-icon">🌤️</div>
          <span class="project-number">PROJECT / 04</span>
        </div>
        <h3>MiniStation</h3>
        <p>
          A lightweight weather web application deployed
          using Vercel.
        </p>
        <div class="tags">
          <span class="tag">PHP</span>
          <span class="tag">Weather</span>
          <span class="tag">Vercel</span>
        </div>
      </article>

      <article class="project">
        <div class="project-top">
          <div class="project-icon">📡</div>
          <span class="project-number">PROJECT / 05</span>
        </div>
        <h3>ESP32 OTA Updater</h3>
        <p>
          Wireless firmware updates for an ESP32-WROVER
          through its own Wi-Fi access point.
        </p>
        <div class="tags">
          <span class="tag">C++</span>
          <span class="tag">ESP32</span>
          <span class="tag">Arduino</span>
        </div>
      </article>

      <article class="project">
        <div class="project-top">
          <div class="project-icon">🖨️</div>
          <span class="project-number">PROJECT / 06</span>
        </div>
        <h3>LAN Print Server</h3>
        <p>
          A PHP-based printing solution that lets devices
          on a local network print using a USB-connected
          Canon G1010 printer.
        </p>
        <div class="tags">
          <span class="tag">PHP</span>
          <span class="tag">Networking</span>
          <span class="tag">LAN</span>
        </div>
      </article>

   
<article class="project">
  <div class="project-top">
    <div class="project-icon">🖨️</div>
    <span class="project-number">PROJECT / 07</span>
  </div>
  <h3>Auto Print System</h3>
  <p>
    A Windows desktop application built with C# and Windows Forms
    for automating document printing and managing print operations.
  </p>
  <div class="tags">
    <span class="tag">C#</span>
    <span class="tag">Windows Forms</span>
    <span class="tag">.NET</span>
    <span class="tag">Printing</span>
     <span class="tag">PHP</span>
  </div>
</article>


<article class="project featured">
  <div class="project-top">
    <div class="project-icon">📢</div>
    <span class="project-number">PROJECT / 08</span>
  </div>
  <h3>Submit – Community Feedback System</h3>
  <p>
    A web-based community feedback and response management
    system that enables community members to submit feedback,
    concerns, and suggestions while allowing administrators
    to review, manage, and provide responses.
  </p>
  <div class="tags">
    <span class="tag">PHP</span>
    <span class="tag">MySQL</span>
    <span class="tag">HTML</span>
    <span class="tag">CSS</span>
    <span class="tag">JavaScript</span>
    <span class="tag">Community Management</span>
  </div>
</article>

<article class="project">
  <div class="project-top">
    <div class="project-icon">🩺</div>
    <span class="project-number">PROJECT / 09</span>
  </div>
  <h3>SMC – Student Medical Records System</h3>
  <p>
    A web-based system for managing student records and medical
    documents, with 3D body model views, messaging, calls,
    announcements, and activity logs.
  </p>
  <div class="tags">
    <span class="tag">PHP</span>
    <span class="tag">MySQL</span>
    <span class="tag">JavaScript</span>
    <span class="tag">Bootstrap</span>
    <span class="tag">PeerJS</span>
  </div>
</article>

<article class="project">
  <div class="project-top">
    <div class="project-icon">🛡️</div>
    <span class="project-number">PROJECT / 10</span>
  </div>
  <h3>Windows Network Monitor</h3>
  <p>
    A monitoring tool that collects live connections, running
    processes, and Sysmon network events using Python agents,
    then shows them on a PHP web dashboard.
  </p>
  <div class="tags">
    <span class="tag">Python</span>
    <span class="tag">Sysmon</span>
    <span class="tag">PHP</span>
    <span class="tag">MySQL</span>
    <span class="tag">Networking</span>
  </div>
</article>

<article class="project">
  <div class="project-top">
    <div class="project-icon">🏋️</div>
    <span class="project-number">PROJECT / 11</span>
  </div>
  <h3>EPR – Exercise Progress Report</h3>
  <p>
    A Laravel web app for tracking and documenting workout
    progress, with daily logs for exercises, session times,
    weight, meals, and photos.
  </p>
  <div class="tags">
    <span class="tag">Laravel</span>
    <span class="tag">PHP</span>
    <span class="tag">Blade</span>
    <span class="tag">Tailwind CSS</span>
    <span class="tag">Vite</span>
  </div>
</article>
    </div>
  </div>
</section>

<!-- TECH STACK -->
<section id="stack">
  <div class="container">
    <div class="section-heading">
      <div>
        <div class="section-label">02 / My toolkit</div>
        <h2>Technology Stack</h2>
      </div>
      <p>Languages, tools, and platforms I work with.</p>
    </div>

    <div class="stack-groups">

      <div class="stack-group">
        <h3>Programming Languages</h3>
        <div class="tech-list">
          <span class="tech"><i class="devicon-c-plain colored"></i>C</span>
          <span class="tech"><i class="devicon-cplusplus-plain colored"></i>C++</span>
          <span class="tech"><i class="devicon-csharp-plain colored"></i>C#</span>
          <span class="tech"><i class="devicon-php-plain colored"></i>PHP</span>
          <span class="tech"><i class="devicon-python-plain colored"></i>Python</span>
          <span class="tech"><i class="devicon-javascript-plain colored"></i>JavaScript</span>
          <span class="tech"><i class="devicon-kotlin-plain colored"></i>Kotlin</span>
        </div>
      </div>

      <div class="stack-group">
        <h3>Web Development</h3>
        <div class="tech-list">
          <span class="tech"><i class="devicon-html5-plain colored"></i>HTML5</span>
          <span class="tech"><i class="devicon-css3-plain colored"></i>CSS3</span>
          <span class="tech"><i class="devicon-react-original colored"></i>React</span>
          <span class="tech"><i class="devicon-laravel-plain colored"></i>Laravel</span>
          <span class="tech"><i class="devicon-laravel-plain colored"></i>Blade</span>
<span class="tech"><i class="devicon-tailwindcss-original colored"></i>Tailwind CSS</span>
<span class="tech"><i class="devicon-vitejs-plain colored"></i>Vite</span>
          <span class="tech"><i class="devicon-mysql-original colored"></i>MySQL</span>
        </div>
      </div>

      <div class="stack-group">
        <h3>Servers & Infrastructure</h3>
        <div class="tech-list">
          <span class="tech"><i class="devicon-docker-plain colored"></i>Docker</span>
          <span class="tech"><i class="devicon-linux-plain"></i>Linux</span>
          <span class="tech"><i class="devicon-ubuntu-plain colored"></i>Ubuntu</span>
          <span class="tech"><i class="devicon-apache-plain colored"></i>Apache</span>
          <span class="tech"><span class="plain-icon">▣</span>WampServer</span>
          <span class="tech"><span class="plain-icon">▣</span>XAMPP</span>
          <span class="tech"><span class="plain-icon">▣</span>IIS</span>
          <span class="tech"><span class="plain-icon">◈</span>WireGuard</span>
          <span class="tech"><span class="plain-icon">◈</span>OpenVPN</span>
        </div>
      </div>

      <div class="stack-group">
        <h3>Development Tools</h3>
        <div class="tech-list">
          <span class="tech"><i class="devicon-git-plain colored"></i>Git</span>
          <span class="tech"><i class="devicon-github-original"></i>GitHub</span>
          <span class="tech"><i class="devicon-vscode-plain colored"></i>VS Code</span>
          <span class="tech"><i class="devicon-arduino-plain colored"></i>Arduino IDE</span>
          <span class="tech"><i class="devicon-vercel-original"></i>Vercel</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <div class="container">
    <div class="section-heading">
      <div>
        <div class="section-label">03 / A little about me</div>
        <h2>Beyond the Code</h2>
      </div>
    </div>

    <div class="about-grid">
      <div class="about-card">
        <h3>Building. Learning. Improving.</h3>
        <p>
          I'm a self-taught developer from the Philippines
          who enjoys exploring how software and hardware work.
        </p>
        <p>
          My interests range from web application development
          and database systems to networking, embedded devices,
          and low-level programming.
        </p>
        <p>
          I enjoy solving practical problems and continuously
          improving my skills by building real-world projects.
        </p>
      </div>

      <div class="about-card">
        <h3>Areas of Interest</h3>
        <div class="interests" style="margin-top:20px">
          <div class="interest"><span>⚙️</span> Systems Programming</div>
          <div class="interest"><span>🌐</span> Web Development</div>
          <div class="interest"><span>🔌</span> Networking & Infrastructure</div>
          <div class="interest"><span>🤖</span> Embedded Systems & IoT</div>
          <div class="interest"><span>🧩</span> Software Engineering</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="container">
    <div class="contact-card">
      <div class="section-label">04 / Let's connect</div>
      <h2>Have an idea?<br><span class="gradient">Let's build it.</span></h2>
      <p>
        Interested in working together, discussing technology,
        or exploring a project? Feel free to reach out.
      </p>

      <!-- Replace with your actual email -->
      <a href="mailto:barangankimadrian@gmail.com" class="btn btn-primary">
        ✉ Contact Me
      </a>

      <!-- Replace with your actual GitHub profile -->
      <a href="https://github.com/Kimboy271"
         target="_blank" rel="noopener noreferrer"
         class="btn btn-secondary">
        GitHub ↗
      </a>
    </div>
  </div>
</section>

</main>

<footer>
  <div class="container footer-inner">
    <span>© <span id="year"></span> Adrian. Built with curiosity.</span>
    <span>Designed & developed with passion.</span>
  </div>
</footer>

<script>
const themeBtn = document.getElementById('themeBtn');
const menuBtn = document.getElementById('menuBtn');
const navLinks = document.getElementById('navLinks');

themeBtn.addEventListener('click', () => {
  document.body.classList.toggle('light');

  const light = document.body.classList.contains('light');
  themeBtn.textContent = light ? '☾' : '☀';
  document.querySelector('meta[name="theme-color"]')
    .setAttribute('content', light ? '#f5f7fc' : '#0b1020');

  try {
    localStorage.setItem('portfolio-theme', light ? 'light' : 'dark');
  } catch(e) {}
});

try {
  if (localStorage.getItem('portfolio-theme') === 'light') {
    document.body.classList.add('light');
    themeBtn.textContent = '☾';
    document.querySelector('meta[name="theme-color"]')
      .setAttribute('content', '#f5f7fc');
  }
} catch(e) {}

menuBtn.addEventListener('click', () => {
  const open = navLinks.classList.toggle('open');
  menuBtn.textContent = open ? '✕' : '☰';
  menuBtn.setAttribute('aria-expanded', String(open));
});

navLinks.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('open');
    menuBtn.textContent = '☰';
    menuBtn.setAttribute('aria-expanded', 'false');
  });
});

document.getElementById('year').textContent = new Date().getFullYear();
</script>

</body>
</html>
