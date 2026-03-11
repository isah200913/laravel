<!doctype html>
<html lang="pt-br">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Faculdade Aurora</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* cores */

:root{
--rosa:#ffd6e7;
--rosa2:#ffeaf4;
--rosa3:#ffb6d5;
--text:#333;
--bg:white;
}

body.dark{
--bg:#1b1b1b;
--text:#f5f5f5;
--rosa:#ff9ec8;
--rosa2:#2a1f27;
--rosa3:#ff7fb8;
}

body{
font-family:Arial;
background:var(--rosa2);
color:var(--text);
transition:0.3s;
}

/* navbar */

.navbar{
background:var(--rosa);
transition:.3s;
}

.navbar-brand{
font-weight:bold;
}

/* hero */

.hero{
height:90vh;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
color:white;
background-image:url("https://images.unsplash.com/photo-1523050854058-8df90110c9f1");
background-size:cover;
background-position:center;
background-attachment:fixed;
}

.hero h1{
font-size:60px;
font-weight:bold;
text-shadow:0 5px 20px rgba(0,0,0,0.3);
}

/* cards */

.card{
border:none;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.15);
transition:.4s;
background:var(--bg);
}

.card:hover{
transform:translateY(-10px) scale(1.02);
}

/* estatisticas */

.stats{
background:var(--rosa);
padding:60px 0;
text-align:center;
}

.numero{
font-size:42px;
font-weight:bold;
}

/* formulario */

.form-box{
max-width:600px;
margin:auto;
padding:40px;
background:var(--bg);
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* admin */

.admin{
background:var(--bg);
margin-top:60px;
padding:40px;
border-radius:20px;
}

/* mobile menu animation */

.navbar-collapse{
transition:0.4s;
}

/* footer */

footer{
margin-top:80px;
background:var(--rosa);
padding:25px;
text-align:center;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg sticky-top">

<div class="container">

<a class="navbar-brand">Faculdade Aurora</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="#home">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#cursos">Cursos</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#inscricao">Inscrição</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#admin">Admin</a>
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

<!-- HERO PARALLAX -->

<section class="hero" id="home">

<div>

<h1>Construa seu futuro</h1>

<p>Educação moderna para o mercado atual</p>

<a href="#cursos" class="btn btn-light mt-3">
Conheça os cursos
</a>

</div>

</section>

<!-- CURSOS -->

<section id="cursos" class="container py-5">

<h2 class="text-center mb-5">Cursos</h2>

<div class="row g-4">

<div class="col-md-4">

<div class="card p-4">

<h4>Desenvolvimento de Sistemas</h4>

<p>Programação, web e aplicativos.</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-4">

<h4>Administração</h4>

<p>Gestão e liderança empresarial.</p>

</div>

</div>

<div class="col-md-4">

<div class="card p-4">

<h4>Nutrição</h4>

<p>Alimentação saudável e qualidade de vida.</p>

</div>

</div>

</div>

</section>

<!-- ESTATISTICAS -->

<section class="stats">

<div class="container">

<div class="row">

<div class="col-md-3">
<div class="numero" id="n1">0</div>
<p>Alunos</p>
</div>

<div class="col-md-3">
<div class="numero" id="n2">0</div>
<p>Cursos</p>
</div>

<div class="col-md-3">
<div class="numero" id="n3">0</div>
<p>Professores</p>
</div>

<div class="col-md-3">
<div class="numero" id="n4">0</div>
<p>Anos de história</p>
</div>

</div>

</div>

</section>

<!-- INSCRIÇÃO -->

<section id="inscricao" class="container py-5">

<h2 class="text-center mb-5">Inscrição</h2>

<div class="form-box">

<form id="form">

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
<option>Nutrição</option>

</select>

</div>

<button class="btn btn-danger w-100">
Enviar inscrição
</button>

</form>

</div>

</section>

<!-- ADMIN -->

<section id="admin" class="container">

<h2 class="text-center">Painel Admin</h2>

<div class="admin">

<button onclick="carregar()" class="btn btn-danger mb-3">
Ver inscrições
</button>

<ul id="lista"></ul>

</div>

</section>

<footer>

<p>© 2026 Faculdade Aurora</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* modo dark */

function modoDark(){
document.body.classList.toggle("dark")
}

/* salvar inscrição */

document.getElementById("form").addEventListener("submit",function(e){

e.preventDefault()

let nome=document.getElementById("nome").value
let email=document.getElementById("email").value
let curso=document.getElementById("curso").value

let dados={nome,email,curso}

let lista=JSON.parse(localStorage.getItem("inscricoes"))||[]

lista.push(dados)

localStorage.setItem("inscricoes",JSON.stringify(lista))

alert("Inscrição salva!")

this.reset()

})

/* carregar admin */

function carregar(){

let lista=JSON.parse(localStorage.getItem("inscricoes"))||[]

let ul=document.getElementById("lista")

ul.innerHTML=""

lista.forEach(i=>{
ul.innerHTML+=`<li>${i.nome} - ${i.email} - ${i.curso}</li>`
})

}

/* estatisticas animadas */

function contador(id,final){

let el=document.getElementById(id)

let i=0

let intervalo=setInterval(()=>{

i+=Math.ceil(final/50)

if(i>=final){
i=final
clearInterval(intervalo)
}

el.innerText=i

},40)

}

contador("n1",1200)
contador("n2",15)
contador("n3",80)
contador("n4",25)

</script>

</body>
</html>