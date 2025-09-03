<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ"
        crossorigin="anonymous">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>

    <!-- CSS custom -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Fonte Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>


<body>
    <div class="container">
        <h1>Calculadora</h1>
        <div id="calculator">
            <form action="" method="POST">
                <div id="display">
                    <div id="results">
                        <?php
                        if (isset($_POST['acao'])):
                            $n1   = str_replace(',', '.', $_POST['n1']);
                            $n2   = str_replace(',', '.', $_POST['n2']);
                            $tipo = $_POST['tipo'];

                            if ($tipo == ''):
                                $calcular = "Selecione um operador válido!";
                            elseif ($tipo == '+'):
                                $calcular = $n1 + $n2;
                            elseif ($tipo == '-'):
                                $calcular = $n1 - $n2;
                            elseif ($tipo == '/'):
                                if ($n2 == 0):
                                    $calcular = "Erro: divisão por zero!";
                                else:
                                    $calcular = $n1 / $n2;
                                endif;
                            else:
                                $calcular = $n1 * $n2;
                            endif;

                            if (floor($calcular) == $calcular) {
                                // inteiro
                                echo "<h3 class='text-dark'>$calcular</h3>";
                            } else {
                                // decimal (2 casas decimais)
                                echo "<h3 class='text-dark'>" . number_format($calcular, 2, ',', '') . "</h3>";
                            }
                        endif;
                        ?>
                    </div>
                </div>

                <div id="keyboard">
                    <div class="row">
                        <div class="col-12">
                            <input type="number" step="any" name="n1" class="form-control mb-3" placeholder="Digite um número" required>
                        </div>

                        <div class="col-12">
                            <select class="form-select mb-3" name="tipo" required>
                                <option value="" disabled selected>Selecione um operador</option>
                                <option value="+">+</option>
                                <option value="-">-</option>
                                <option value="*">*</option>
                                <option value="/">/</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <input type="number" step="any" name="n2" class="form-control mb-3" placeholder="Digite um número" required>
                        </div>
                        <div class="col-12 d-flex gap-2 justify-content-center">
                            <button type="submit" class="btn btn-danger" name="acao">Confirmar</button>
                            <a href="" class="btn btn-secondary">Limpar</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

</html>