```html
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Tabela Tech</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: 'Courier New', monospace;
    background: #0f172a;
    color: #0ff;
    overflow: hidden;
}

/* Canvas */
#bgCanvas {
    position: fixed;
    top: 0;
    left: 0;
    z-index: 0;
}

/* Grid fundo */
body::before {
    content: "";
    position: fixed;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(0,255,255,0.1) 1px, transparent 1px);
    background-size: 40px 40px;
    animation: moveBg 20s linear infinite;
}

@keyframes moveBg {
    from { transform: translate(0,0); }
    to { transform: translate(-200px, -200px); }
}

/* ROBÔ - E.V.A style */
#robot {
    position: fixed;
    width: 80px;
    z-index: 0;
    pointer-events: none;
    transition: transform 0.2s, filter 0.3s;
}

.blink {
    transform: scaleY(0.2); /* ajustado para oval */
}

.surpresa {
    filter: drop-shadow(0 0 10px #00eaff) brightness(1.8);
}

/* Conteúdo */
.container {
    position: relative;
    z-index: 1;
    padding: 40px;
}

/* Tabela */
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(0,0,0,0.7);
    box-shadow: 0 0 20px #0ff;
}

th, td {
    padding: 10px;
    text-align: center;
}

th {
    background: #020617;
    border-bottom: 1px solid #0ff;
}

tr:hover {
    background: rgba(0,255,255,0.1);
}

/* Botões */
button {
    border: none;
    padding: 8px 12px;
    margin: 2px;
    cursor: pointer;
    color: white;
    border-radius: 5px;
    transition: 0.3s;
}

.btn-remove { background: #ff004c; }
.btn-edit { background: #00c3ff; }

button:hover {
    transform: scale(1.1);
}

/* remover */
.fade-out {
    animation: fadeOut 0.5s forwards;
}

@keyframes fadeOut {
    to {
        opacity: 0;
        transform: scale(0.8);
        height: 0;
    }
}
</style>
</head>

<body>

<canvas id="bgCanvas"></canvas>

<!-- ROBÔ E.V.A -->
<svg id="robot" viewBox="0 0 120 160">

    <!-- corpo oval -->
    <ellipse cx="60" cy="90" rx="35" ry="45" fill="#ffffff" opacity="0.95"/>

    <!-- sombra leve -->
    <ellipse cx="60" cy="100" rx="30" ry="35" fill="#e6f7ff" opacity="0.4"/>

    <!-- cabeça -->
    <ellipse cx="60" cy="45" rx="35" ry="25" fill="#ffffff"/>

    <!-- visor -->
    <ellipse cx="60" cy="45" rx="25" ry="15" fill="#000"/>

    <!-- olhos -->
    <ellipse id="eyeL" cx="50" cy="45" rx="6" ry="4" fill="#00eaff"/>
    <ellipse id="eyeR" cx="70" cy="45" rx="6" ry="4" fill="#00eaff"/>

</svg>

<div class="container">
<table>
<tr>
    <th>id</th>
    <th>nome</th>
    <th>preco</th>
    <th>acoes</th>
</tr>

@foreach ($produtos as $produto)
<tr>
    <td>{{$produto['id'] }}</td>
    <td>{{$produto['nome'] }}</td>
    <td>{{$produto['preco'] }}</td>
    <td>
        <button class="btn-remove" onclick="removerLinha(this)">
            <i class="fa-solid fa-trash"></i>
        </button>
        <button class="btn-edit">
            <i class="fa-solid fa-pen"></i>
        </button>
    </td>
</tr>
@endforeach
</table>
</div>

<script>
// partículas
const canvas = document.getElementById("bgCanvas");
const ctx = canvas.getContext("2d");

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let particles = [];
const mouse = { x: 0, y: 0 };

for (let i = 0; i < 80; i++) {
    particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        vx: Math.random() - 0.5,
        vy: Math.random() - 0.5
    });
}

window.addEventListener("mousemove", e => {
    mouse.x = e.x;
    mouse.y = e.y;
});

function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach(p => {
        p.x += p.vx;
        p.y += p.vy;

        ctx.fillStyle = "#0ff";
        ctx.beginPath();
        ctx.arc(p.x, p.y, 2, 0, Math.PI * 2);
        ctx.fill();
    });

    requestAnimationFrame(animate);
}
animate();

// robô E.V.A
const robot = document.getElementById("robot");
const eyeL = document.getElementById("eyeL");
const eyeR = document.getElementById("eyeR");

let rx = 100, ry = 100;

function followMouse() {
    rx += (mouse.x - rx) * 0.05;
    ry += (mouse.y - ry) * 0.05;

    let float = Math.sin(Date.now() * 0.005) * 5;

    robot.style.transform = `translate(${rx}px, ${ry + float}px)`;

    requestAnimationFrame(followMouse);
}
followMouse();

// olhos seguem mouse
window.addEventListener("mousemove", () => {
    let dx = (mouse.x - rx) * 0.02;
    let dy = (mouse.y - ry) * 0.02;

    eyeL.setAttribute("cx", 50 + dx);
    eyeL.setAttribute("cy", 45 + dy);

    eyeR.setAttribute("cx", 70 + dx);
    eyeR.setAttribute("cy", 45 + dy);
});

// piscar
function blink() {
    eyeL.classList.add("blink");
    eyeR.classList.add("blink");

    setTimeout(() => {
        eyeL.classList.remove("blink");
        eyeR.classList.remove("blink");
    }, 150);
}

setInterval(() => {
    blink();
}, 2000 + Math.random() * 3000);

// clique reação
window.addEventListener("click", () => {
    robot.classList.add("surpresa");

    eyeL.setAttribute("rx", 8);
    eyeR.setAttribute("rx", 8);

    setTimeout(() => {
        robot.classList.remove("surpresa");
        eyeL.setAttribute("rx", 6);
        eyeR.setAttribute("rx", 6);
    }, 300);
});

// remover
function removerLinha(botao) {
    let linha = botao.closest("tr");
    linha.classList.add("fade-out");

    setTimeout(() => {
        linha.remove();
    }, 500);
}
</script>

</body>
</html>
```
