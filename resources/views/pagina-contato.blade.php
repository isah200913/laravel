<!doctype html>
<html lang="pt-br">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Contato - Universidade Aurora</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* cores rosa pastel */

:root{
--rosa:#ffd6ec;
--rosa2:#fff0f7;
--rosa3:#ffb6df;
--texto:#333;
--bg:white;
}

body.dark{
--bg:#2a1d27;
--texto:#f5f5f5;
--rosa:#d67ab1;
--rosa2:#3a2a36;
--rosa3:#ff9bd3;
}

body{
font-family:Arial;
background:var(--rosa2);
color:var(--texto);
transition:.3s;
}

/* navbar */

.navbar{
background:var(--rosa);
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* hero */

.hero{
padding:100px 20px;
text-align:center;
background:linear-gradient(135deg,#ffd6ec,#fff0f7);
}

.hero h1{
font-size:48px;
font-weight:bold;
}

/* cards */

.card{
border:none;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
background:var(--bg);
}

/* form */

.form-control{
border-radius:10px;
}

.btn-rosa{
background:var(--rosa3);
border:none;
}

/* animação */

.animar{
opacity:0;
transform:translateY(40px);
transition:.8s;
}

.animar.ativo{
opacity:1;
transform:translateY(0);
}

/* footer */

footer{
margin-top:80px;
background:var(--rosa);
padding:30px;
text-align:center;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg sticky-top">

<div class="container">

<a class="navbar-brand fw-bold" href="index.html">
Universidade Aurora
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.html">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="sobre.html">Sobre</a>
</li>

<li class="nav-item">
<a class="nav-link" href="index.html#cursos">Cursos</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="contato.html">Contato</a>
</li>

<li class="nav-item">
<button onclick="modoDark()" class="btn btn-sm btn-dark ms-3">
🌙
</button>
</li>

</ul>

</div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<h1 class="animar">Entre em Contato</h1>

<p class="animar">
Fale com a equipe da Universidade Aurora.
</p>

</section>

<!-- CONTATO -->

<section class="container py-5">

<div class="row g-5">

<!-- Informações -->

<div class="col-md-5 animar">

<div class="card p-4">

<h4>Informações</h4>

<p><strong>📍 Endereço:</strong><br>
Av. Aurora, 500 - Centro</p>

<p><strong>📞 Telefone:</strong><br>
(11) 99999-9999</p>

<p><strong>📧 Email:</strong><br>
contato@aurora.edu.br</p>

<p><strong>⏰ Horário:</strong><br>
Seg - Sex | 08h às 18h</p>

</div>

</div>

<!-- Formulário -->

<div class="col-md-7 animar">

<div class="card p-4">

<h4 class="mb-3">Envie uma mensagem</h4>

<form>

<div class="mb-3">
<input type="text" class="form-control" placeholder="Seu nome">
</div>

<div class="mb-3">
<input type="email" class="form-control" placeholder="Seu email">
</div>

<div class="mb-3">
<textarea class="form-control" rows="4" placeholder="Sua mensagem"></textarea>
</div>

<button class="btn btn-rosa w-100">
Enviar mensagem
</button>

</form>

</div>

</div>

</div>

</section>

<!-- MAPA -->

<section class="container pb-5 animar">

<h3 class="text-center mb-4">Nossa Localização</h3>

<iframe
src="https://maps.google.com/maps?q=sao%20paulo&t=&z=13&ie=UTF8&iwloc=&output=embed"
width="100%"
height="350"
style="border-radius:20px;border:0;">
</iframe>

</section>

<footer>

<p>© 2026 Universidade Aurora</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* dark mode */

function modoDark(){
document.body.classList.toggle("dark")
}

/* animação scroll */

const elementos=document.querySelectorAll(".animar")

const observer=new IntersectionObserver((entries)=>{
entries.forEach(entry=>{
if(entry.isIntersecting){
entry.target.classList.add("ativo")
}
})
})

elementos.forEach(el=>observer.observe(el))

</script>

</body>
</html>