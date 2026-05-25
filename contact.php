<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact | Dell Tech</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, sans-serif;
}

body{
background:linear-gradient(135deg,#001b44,#0066cc,#00aaff);
color:white;
overflow-x:hidden;
position:relative;
}

/* mouse glow */
.glow{
position:fixed;
width:200px;
height:200px;
background:radial-gradient(circle, rgba(255,255,255,0.2), transparent 60%);
border-radius:50%;
pointer-events:none;
transform:translate(-50%,-50%);
z-index:0;
}

/* bubbles */
.bubble{
position:absolute;
bottom:-100px;
background:rgba(255,255,255,0.15);
border-radius:50%;
animation:rise linear infinite;
}

@keyframes rise{
0%{transform:translateY(0) scale(1);opacity:0;}
50%{opacity:1;}
100%{transform:translateY(-120vh) scale(1.4);opacity:0;}
}

/* particles */
.particle{
position:absolute;
width:6px;
height:6px;
background:white;
opacity:0.4;
border-radius:50%;
animation:floatUp 10s linear infinite;
}

@keyframes floatUp{
0%{transform:translateY(100vh);opacity:0;}
50%{opacity:1;}
100%{transform:translateY(-10vh);opacity:0;}
}

/* NAVBAR */
.navbar{
position:fixed;
top:0;
width:100%;
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 50px;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
z-index:1000;
transition:0.4s;
}

.navbar:hover{
background:rgba(255,255,255,0.15);
}

.logo img{
height:45px;
transition:0.4s;
}

.logo img:hover{
transform:scale(1.2) rotate(5deg);
}

.nav-links{
display:flex;
list-style:none;
}

.nav-links li{
margin-left:25px;
}

.nav-links a{
color:white;
text-decoration:none;
font-weight:bold;
transition:0.4s;
position:relative;
}

.nav-links a:hover{
color:#00eaff;
}

.nav-links a::after{
content:"";
position:absolute;
left:0;
bottom:-5px;
width:0%;
height:2px;
background:white;
transition:0.4s;
}

.nav-links a:hover::after{
width:100%;
}

/* HEADER */
.header{
height:40vh;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
text-align:center;
animation:fadeIn 1.5s;
position:relative;
z-index:2;
}

.header h1{
font-size:55px;
text-shadow:0 0 20px rgba(255,255,255,0.4);
animation:glowText 3s infinite alternate;
}

.header p{
margin-top:10px;
opacity:0.85;
animation:slideUp 1.5s;
}

@keyframes glowText{
from{text-shadow:0 0 10px white;}
to{text-shadow:0 0 25px #00eaff;}
}

@keyframes slideUp{
from{transform:translateY(30px);opacity:0;}
to{transform:translateY(0);opacity:1;}
}

/* CONTACT */
.contact-section{
padding:60px 50px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:30px;
background:rgba(0,0,0,0.15);
animation:fadeIn 2s;
}

/* FORM */
form{
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
padding:25px;
border-radius:15px;
transition:0.4s;
position:relative;
overflow:hidden;
}

form:hover{
transform:translateY(-10px);
}

input, textarea{
width:100%;
padding:12px;
margin:10px 0;
border:none;
border-radius:10px;
outline:none;
transition:0.3s;
background:rgba(255,255,255,0.8);
}

input:focus, textarea:focus{
transform:scale(1.03);
box-shadow:0 0 15px white;
}

button{
width:100%;
padding:12px;
border:none;
border-radius:30px;
background:white;
color:#0077cc;
font-weight:bold;
cursor:pointer;
transition:0.4s;
}

button:hover{
transform:scale(1.05);
box-shadow:0 0 20px white;
}

/* INFO BOX */
.info-box{
display:flex;
flex-direction:column;
gap:20px;
}

.card{
background:rgba(255,255,255,0.1);
backdrop-filter:blur(10px);
padding:20px;
border-radius:15px;
transition:0.4s;
animation:floatCard 6s infinite ease-in-out;
}

@keyframes floatCard{
0%,100%{transform:translateY(0);}
50%{transform:translateY(-10px);}
}

.card:hover{
transform:translateY(-15px) scale(1.05);
box-shadow:0 0 25px rgba(255,255,255,0.4);
}

/* FOOTER */
.footer{
margin-top:60px;
padding:50px;
background:rgba(0,0,0,0.25);
backdrop-filter:blur(12px);
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
}

.footer h3{
margin-bottom:10px;
}

.footer p, .footer a{
font-size:14px;
opacity:0.85;
color:white;
text-decoration:none;
display:block;
margin:5px 0;
transition:0.3s;
}

.footer a:hover{
color:#00eaff;
transform:translateX(5px);
}

.bottom-bar{
text-align:center;
padding:15px;
background:rgba(0,0,0,0.4);
font-size:13px;
opacity:0.8;
}

</style>
</head>

<body>

<div class="glow" id="glow"></div>

<div class="navbar">

<div class="logo">
<img src="https://upload.wikimedia.org/wikipedia/commons/4/48/Dell_Logo.svg">
</div>

<ul class="nav-links">
<li><a href="home.html">Home</a></li>
<li><a href="service.html">Services</a></li>
<li><a href="location.html">Location</a></li>
<li><a href="contact.php">Contact</a></li>
</ul>

</div>

<section class="header">
<h1>CONTACT US</h1>
<p>We are here to help you anytime</p>
</section>

<section class="contact-section">

<form action="save_contact.php" method="POST">

<h2>Send Message</h2>

<input type="text"
name="name"
placeholder="Name"
required>

<input type="email"
name="email"
placeholder="Email"
required>

<textarea
name="message"
placeholder="Message"
required></textarea>

<button type="submit">
Send
</button>

</form>

<div class="info-box">

<div class="card">
<h3>Office</h3>
<p>Financial District, Hyderabad</p>
</div>

<div class="card">
<h3>Phone</h3>
<p>+91 98765 43210</p>
</div>

<div class="card">
<h3>Email</h3>
<p>dell@support.com</p>
</div>

</div>

</section>

<footer class="footer">

<div>
<h3>About</h3>
<p>Dell Tech provides modern IT solutions and services.</p>
</div>

<div>
<h3>Links</h3>
<a href="home.html">Home</a>
<a href="service.html">Services</a>
<a href="location.html">Location</a>
<a href="contact.php">Contact</a>
</div>

<div>
<h3>Support</h3>
<a href="#">Help Center</a>
<a href="#">Privacy Policy</a>
<a href="#">Terms</a>
</div>

<div>
<h3>Contact</h3>
<p>support@delltech.com</p>
<p>+91 98765 43210</p>
</div>

</footer>

<div class="bottom-bar">
© 2026 Dell Tech. All Rights Reserved.
</div>

<script>

const glow = document.getElementById("glow");

document.addEventListener("mousemove",(e)=>{
glow.style.left = e.clientX + "px";
glow.style.top = e.clientY + "px";
});

for(let i=0;i<30;i++){
let p=document.createElement("div");
p.className="particle";
p.style.left=Math.random()*100+"vw";
p.style.animationDuration=(Math.random()*5+5)+"s";
document.body.appendChild(p);
}

for(let i=0;i<20;i++){
let b=document.createElement("div");
b.className="bubble";
b.style.left=Math.random()*100+"vw";
b.style.width=(Math.random()*60+20)+"px";
b.style.height=b.style.width;
b.style.animationDuration=(Math.random()*10+8)+"s";
document.body.appendChild(b);
}

</script>

</body>
</html>