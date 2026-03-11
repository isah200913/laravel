<!doctype html>
<html lang="pt-br">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Faculdade Aurora</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

/* fundo pastel */

body{
font-family:Arial;
background:linear-gradient(135deg,#ffe6f0,#fff5f9,#ffeaf4);
scroll-behavior:smooth;
}

/* navbar */

.navbar{
background:#ffd6e7;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

/* hero */

.hero{
padding:120px 20px;
text-align:center;
}

.hero h1{
font-size:48px;
font-weight:bold;
color:#cc4c84;
}

/* cursos */

.card{
border:none;
border-radius:20px;
overflow:hidden;
transition:0.4s;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.card img{
height:200px;
object-fit:cover;
}

.card:hover{
transform:translateY(-12px) scale(1.02);
box-shadow:0 20px 30px rgba(0,0,0,0.15);
}

/* animação scroll */

.animar{
opacity:0;
transform:translateY(40px);
transition:0.8s;
}

.animar.ativo{
opacity:1;
transform:translateY(0);
}

/* formulario */

.form-box{
background:white;
padding:40px;
border-radius:20px;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
max-width:600px;
margin:auto;
}

/* footer */

footer{
margin-top:80px;
background:#ffd6e7;
padding:30px;
text-align:center;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg sticky-top">

<div class="container">

<a class="navbar-brand fw-bold">Faculdade Aurora</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="#home">Home</a>
</li>

<li class="nav-item dropdown">

<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
Cursos
</a>

<ul class="dropdown-menu">

<li><a class="dropdown-item" href="#ds">Desenvolvimento de Sistemas</a></li>
<li><a class="dropdown-item" href="#adm">Administração</a></li>
<li><a class="dropdown-item" href="#amb">Meio Ambiente</a></li>
<li><a class="dropdown-item" href="#farm">Farmácia</a></li>
<li><a class="dropdown-item" href="#nut">Nutrição</a></li>

</ul>

</li>

<li class="nav-item">
<a class="nav-link" href="#inscricao">Inscrição</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#contato">Contato</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- HERO -->

<section id="home" class="hero">

<h1 class="animar">Construa seu futuro</h1>

<p class="animar">
Cursos modernos preparados para o mercado de trabalho.
</p>

<a class="btn btn-danger animar" href="#cursos">
Conheça os cursos
</a>

</section>

<!-- CURSOS -->

<section id="cursos" class="container py-5">

<h2 class="text-center mb-5 animar">Nossos Cursos</h2>

<div class="row g-4">

<!-- DS -->

<div class="col-md-4 animar" id="ds">

<div class="card">

<img src="https://images.unsplash.com/photo-1518770660439-4636190af475">

<div class="card-body">

<h5>Desenvolvimento de Sistemas</h5>

<p>
Programação, criação de sites, aplicativos e banco de dados.
</p>

</div>

</div>

</div>

<!-- ADM -->

<div class="col-md-4 animar" id="adm">

<div class="card">

<img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40">

<div class="card-body">

<h5>Administração</h5>

<p>
Gestão empresarial, liderança e organização financeira.
</p>

</div>

</div>

</div>

<!-- MEIO AMBIENTE -->

<div class="col-md-4 animar" id="amb">

<div class="card">

<img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6">

<div class="card-body">

<h5>Meio Ambiente</h5>

<p>
Sustentabilidade, ecologia e preservação ambiental.
</p>

</div>

</div>

</div>

<!-- FARMÁCIA -->

<div class="col-md-6 animar" id="farm">

<div class="card">

<img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88">

<div class="card-body">

<h5>Farmácia</h5>

<p>
Manipulação de medicamentos e atendimento farmacêutico.
</p>

</div>

</div>

</div>

<!-- NUTRIÇÃO -->

<div class="col-md-6 animar" id="nut">

<div class="card">

<img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061">

<div class="card-body">

<h5>Nutrição</h5>

<p>
Alimentação saudável e planejamento nutricional.
</p>

</div>

</div>

</div>

</div>

</section>

<!-- INSCRIÇÃO -->

<section id="inscricao" class="py-5">

<div class="container">

<h2 class="text-center mb-5 animar">
Inscreva-se
</h2>

<div class="form-box animar">

<form id="formInscricao">

<div class="mb-3">

<label>Nome</label>

<input class="form-control" id="nome" required>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email" class="form-control" id="email" required>

</div>

<div class="mb-3">

<label>Curso</label>

<select class="form-control" id="curso">

<option>Desenvolvimento de Sistemas</option>
<option>Administração</option>
<option>Meio Ambiente</option>
<option>Farmácia</option>
<option>Nutrição</option>

</select>

</div>

<button class="btn btn-danger w-100">
Enviar inscrição
</button>

</form>

</div>

</div>

</section>

<!-- CONTATO -->

<section id="contato" class="container py-5">

<h2 class="text-center mb-4 animar">Contato</h2>

<p class="text-center animar">

Email: contato@faculdadeaurora.com  
Telefone: (11) 99999-9999  
Endereço: São Paulo - Brasil

</p>

</section>

<footer>

<p>© 2026 Faculdade Aurora</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>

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

/* salvar inscrição */

document.getElementById("formInscricao").addEventListener("submit",function(e){

e.preventDefault()

let nome=document.getElementById("nome").value
let email=document.getElementById("email").value
let curso=document.getElementById("curso").value

let dados={
nome,
email,
curso
}

let lista=JSON.parse(localStorage.getItem("inscricoes"))||[]

lista.push(dados)

localStorage.setItem("inscricoes",JSON.stringify(lista))

alert("Inscrição enviada com sucesso!")

this.reset()

})

</script>

</body>
</html>