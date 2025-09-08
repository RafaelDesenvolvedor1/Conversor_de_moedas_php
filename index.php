<html>

<head>
    <title>PHP Starter</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <header>
        <h1>Conversor de Moedas com API</h1>
    </header>
    
    <form action="api.php" method="get" class="container">
        <div class="content">
            <select name="moedaBase" id="" title="Converter de">
                <option value="BRL">BRL - Real Brasileiro</option>
                <option value="USD" selected>USD - Dólar Americano</option>
                <option value="EUR">EUR - Euro</option>
                <option value="JPY">JPY - Iene Japonês</option>
                <option value="GBP">GBP - Libra Esterlina</option>
                <option value="AUD">AUD - Dólar Australiano</option>
                <option value="CAD">CAD - Dólar Canadense</option>
                <option value="CHF">CHF - Franco Suíço</option>
                <option value="CNY">CNY - Yuan Chinês</option>
                <option value="ARS">ARS - Peso Argentino</option>
                <option value="MXN">MXN - Peso Mexicano</option>
                <option value="NZD">NZD - Dólar da Nova Zelândia</option>
            </select>
            &rarr;
            <select name="moedaDestino" id="" title="Para">
                <option value="BRL">BRL - Real Brasileiro</option>
                <option value="USD">USD - Dólar Americano</option>
                <option value="EUR">EUR - Euro</option>
                <option value="JPY">JPY - Iene Japonês</option>
                <option value="GBP">GBP - Libra Esterlina</option>
                <option value="AUD">AUD - Dólar Australiano</option>
                <option value="CAD">CAD - Dólar Canadense</option>
                <option value="CHF">CHF - Franco Suíço</option>
                <option value="CNY">CNY - Yuan Chinês</option>
                <option value="ARS">ARS - Peso Argentino</option>
                <option value="MXN">MXN - Peso Mexicano</option>
                <option value="NZD">NZD - Dólar da Nova Zelândia</option>
            </select>
            <br>
            <label for="valor">Valor a converter</label>
            <input type="number" name="valor" value="1" step="0.01">
            <button type="submit">Enviar</button>
        </div>
        
    </form>
</body>

</html>