<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

    <h1>Dashboard</h1>

    <div>
        Clientes: <span id="clientes">0</span>
    </div>

    <div>
        Pedidos: <span id="pedidos">0</span>
    </div>

    <script>
    function atualizarDashboard() {
        fetch('/dashboard/dados')
            .then(response => response.json())
            .then(data => {
                document.getElementById('clientes').textContent = data.clientes;
                document.getElementById('pedidos').textContent = data.pedidos;
            });
    }

    // Atualiza quando a página abre
    atualizarDashboard();

    // Atualiza a cada 10 segundos
    setInterval(atualizarDashboard, 10000);
    </script>

</body>
</html>