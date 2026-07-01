<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body{
            font-family:Arial;
            background:#f5f5f5;
            margin:30px;
        }

        .cards{
            display:flex;
            gap:20px;
        }

        .card{

            background:white;
            padding:20px;
            width:220px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);

        }

        h1{

            margin-bottom:30px;

        }

        canvas{

            margin-top:50px;
            background:white;
            padding:20px;
            border-radius:10px;

        }

    </style>

</head>

<body>

<h1>Dashboard Laravel</h1>

<div class="cards">

<div class="card">

<h3>Usuários</h3>

<h1>{{ $usuarios }}</h1>

</div>

<div class="card">

<h3>Produtos</h3>

<h1>{{ $produtos }}</h1>

</div>

<div class="card">

<h3>Vendas</h3>

<h1>{{ $vendas }}</h1>

</div>

</div>

<canvas id="grafico"></canvas>

<script>

new Chart(document.getElementById('grafico'),{

type:'bar',

data:{

labels:['Janeiro','Fevereiro','Março'],

datasets:[{

label:'Vendas',

data:[20,45,60],

backgroundColor:[
'blue',
'green',
'red'
]

}]

}

});

</script>

</body>

</html>