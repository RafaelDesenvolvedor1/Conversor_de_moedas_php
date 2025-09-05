<html>

<head>
    <title>PHP Starter</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <header>
        <h1>Resultado do processamento</h1>
    </header>
        <div class="container">
             <?php

             $valor = $_GET["valor"];
             
             $chaveAPI = '4c7df973f39bcc5f55c58f55';
             
             $moedaBase = $_GET['moedaBase'];
             $moedaDestino = $_GET['moedaDestino'];
             
             $apiURL = "https://v6.exchangerate-api.com/v6/{$chaveAPI}/latest/{$moedaBase}";
             
             //Inicializa a sessão cURL
             $ch = curl_init();
             
             //Configure  as opções da requisição 
             curl_setopt($ch, CURLOPT_URL, $apiURL);
             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); //Retorna a resposta como uma string em vez, de exibi-la diretamente
             
             //executa a requisição e obtenha a resposta 
             $response = curl_exec($ch);
             
             if(curl_errno($ch)){
                 echo 'Erro cURL'.curl_error($ch);
             }else{
                 $data= json_decode($response);
             
                 $taxa = $data->conversion_rates->$moedaDestino;
             
                $valorFinal = $valor * $taxa;
             
                 if($data && $data->result==='success'){
                    // echo "Taxa de câmbio em relação a ".$data->base_code;
                     echo "Valor convertido é: <strong>" . number_format($valorFinal, 2)."</strong> em $moedaDestino.";
                     echo "<br> <a href='./index.php'>Voltar</a>";
             
             
             
                    // echo $data->base_code." = ". $brlRate. " BRL";
                 }else {
                     echo "Erro na API ". $data->result;
                     echo "Mensagem de erro: ".$data->error_type;
                 }
             }
             
             //Fecha a sessão cURL
             curl_close($ch);
            ?>
        </div>
    </body>

</html>


