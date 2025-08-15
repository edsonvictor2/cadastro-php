<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Cadastro Cliente</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <!-- Estrutura da página com o formulário -->
    <main>
        <h1>Cadastro Cliente</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="nomeCliente">Nome:</label>
            <input type="text" name="nomeCliente" id="" placeholder="Digite seu nome" required>
            <label for="idadeCliente">Idade:</label>
            <input type="number" name="idadeCliente" id="" placeholder="Digite sua idade" required>
            <label for="telefoneCliente">Telefone:</label>
            <input type="tel" name="telefoneCliente" id="telefone" placeholder="(99) 99999 9999" required>
            <label for="estado">Estado:</label>
            <select name="estado" id="estado" required>estado
                <option>Acre (AC)</option>
                <option>Alagoas (AL)</option>
                <option>Amapá (AP)</option>
                <option>Amazonas (AM)</option>
                <option>Bahia (BA)</option>
                <option>Ceará (CE)</option>
                <option>Distrito Federal (DF)</option>
                <option>Espírito Santo (ES)</option>
                <option>Goiás (GO)</option>
                <option>Maranhão (MA)</option>
                <option>Mato Grosso (MT)</option>
                <option>Mato Grosso do Sul (MS)</option>
                <option>Minas Gerais (MG)</option>
                <option>Pará (PA)</option>
                <option>Paraíba (PB)</option>
                <option>Paraná (PR)</option>
                <option>Pernambuco (PE)</option>
                <option>Piauí (PI)</option>
                <option>Rio de Janeiro (RJ)</option>
                <option>Rio Grande do Norte (RN)</option>
                <option>Rio Grande do Sul (RS)</option>
                <option>Rondônia (RO)</option>
                <option>Roraima (RR)</option>
                <option>Santa Catarina (SC)</option>
                <option>São Paulo (SP)</option>
                <option>Sergipe (SE)</option>
                <option>Tocantins (TO)</option>
            </select>
            <label for="cidade">Cidade:</label>
            <input type="text" name="cidade" id="cidade" placeholder="Digite sua cidade" required>
            <label for="cpfCliente">CPF:</label>
            <input type="text" name="cpfCliente" id="cpfCliente" placeholder="999.999.99-99" required>
            <label for="cep">CEP:</label>
            <input type="text" name="cep" id="idCep" placeholder="99999-999" required>
            <input type="submit" value="Cadastrar cliente">
        </form>
    </main>
    <!-- Lógica do app -->
    <?php
        $guardarMSGcpf = [];
        $guardarMSGtel = [];
        $guardarMSGcep = [];

        $guardarNumeroTel = [];
        $guardarCEP = [];
        $guardarCPF = [];

        //Verifica se os dados do telefone está correto
        $telefone = preg_replace('/\D/', '', $_POST['telefoneCliente']);
        if(strlen($telefone) === 11) {
            $guardarMSGtel = "Telefone válido ✅";
            $guardarNumeroTel =+ $telefone;
        } else {
            $guardarMSGtel = "Telefone inválido. Deve ter 11 digitos (DDD + número) ❌";
        } 
        //Verifica se os dados do CPF está correto
        $cpfCliente = preg_replace('/\D/', '', $_POST['cpfCliente']);
        if(strlen($cpfCliente) === 11){
            $guardarMSGcpf = "CPF válido ✅";
            $guardarCPF =+ $cpfCliente;
        }else {
            $guardarMSGcpf = "CPF inválido, deve ter 11 digitos (ex: 000.000.000-00)";
        }
        //Verifica se os dados do CEP está correto
        $cep = preg_replace('/\D/', '', $_POST['cep']);
        if(strlen($cep) === 8){
            $guardarMSGcep = "CEP válido ✅";
            $guardarCEP =+ $cep;
        } else {
            $guardarMSGcep = "CEP inválido (ex: 99999-999)";
        }
    ?>

    <section>
        <!-- Saida de dados na tela -->
        <ul>
            <li><?= htmlspecialchars($guardarMSGcpf)?> <?=$guardarCPF?></li>
            <li><?= htmlspecialchars($guardarMSGcep)?> <?=$guardarCEP?></li>
            <li><?= htmlspecialchars($guardarMSGtel)?> <?=$guardarNumeroTel?></li>
        </ul>
    </section>

 <script src="app.js"></script>
</body>
</html>