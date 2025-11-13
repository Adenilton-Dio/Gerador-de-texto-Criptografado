<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Hash (BCRYPT)</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            background-color: #000;
            color: #0f0;
        }
        .container-form {
            max-width: 400px;
            margin: 80px auto;
            text-align: center;
        }
        .resultado {
            max-width: 600px;
            margin: 20px auto;
            text-align: left;
            word-wrap: break-word; /* quebra linhas longas */
        }
    </style>
</head>
<body>

    <div class="container-form w3-card-4 w3-black w3-text-green w3-round-large w3-padding">
        <form action="" method="post">
            <input type="hidden" name="nome_form" value="frmPasswordHash" />

            <div class="w3-row w3-section">
                <div class="w3-col" style="width:11%">
                    <i class="w3-xxlarge fa fa-lock"></i>
                </div>
                <div class="w3-rest">
                    <input class="w3-input w3-border w3-round-large" 
                           type="text" 
                           name="txtTexto" 
                           placeholder="Insira o texto">
                </div>
            </div>

            <div class="w3-row w3-section">
                <button name="btnCrip" 
                        class="w3-button w3-block w3-margin w3-green w3-round-large">
                    Criptografar
                </button>
            </div>
        </form>
    </div>

    <?php
    if (isset($_POST["btnCrip"])) {
        $texto = trim($_POST["txtTexto"]);

        if (!empty($texto)) {
            $codificado = password_hash($texto, PASSWORD_DEFAULT);
            ?>
            <div class="resultado w3-card w3-green w3-padding w3-round-large">
                <p><strong>Texto:</strong> <?= htmlspecialchars($texto) ?></p>
                <p><strong>Password Hash (BCRYPT):</strong> <?= $codificado ?></p>
            </div>
            <?php
        } else {
            ?>
            <div class="resultado w3-card w3-red w3-padding w3-round-large">
                <p>⚠️ Por favor, insira um texto antes de criptografar.</p>
            </div>
            <?php
        }
    }
    ?>

</body>
</html>
