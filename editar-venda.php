<h1>Editar venda</h1>
<?php
    if (!isset($_REQUEST["id"]) || empty($_REQUEST["id"])) {
        print "<script>alert('Venda não especificada para edição.');</script>";
        print "<script>location.href='?page=listar-vendas';</script>"; 
        exit;
    }

    $id_venda = $_REQUEST["id"];

    $sql_venda = "SELECT * FROM venda WHERE id_venda = " . $id_venda;
    $res_venda = $conn->query($sql_venda);
    
    if($res_venda->num_rows == 0){
        print "<script>alert('Venda não encontrada.');</script>";
        print "<script>location.href='?page=listar-vendas';</script>"; 
        exit;
    }
    $dados_venda = $res_venda->fetch_object();

    $sql_cliente = "SELECT id_cliente, nome_cliente FROM cliente ORDER BY nome_cliente";
    $res_cliente = $conn->query($sql_cliente);

    $sql_func = "SELECT id_funcionario, nome_funcionario FROM funcionario ORDER BY nome_funcionario";
    $res_func = $conn->query($sql_func);
    
    $sql_modelo = "SELECT m.id_modelo, m.nome_modelo, ma.nome_marca, m.ano_modelo, m.cor_modelo 
                   FROM modelo m
                   INNER JOIN marca ma ON m.marca_id_marca = ma.id_marca
                   ORDER BY ma.nome_marca, m.nome_modelo";
    $res_modelo = $conn->query($sql_modelo);
?>

<h1>Editar Venda #<?php echo $id_venda; ?></h1>
<form action="?page=salvar-venda" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_venda" value="<?php echo $dados_venda->id_venda; ?>">
    
    <div class="mb-3">
        <label>Cliente
            <select name="cliente_id_cliente" class="form-control" required>
                <option value="">-= Escolha o Cliente =-</option>
                <?php
                    while($row_cliente = $res_cliente->fetch_object()){
                        $selected = ($row_cliente->id_cliente == $dados_venda->cliente_id_cliente) ? 'selected' : '';
                        print "<option value='{$row_cliente->id_cliente}' {$selected}>{$row_cliente->nome_cliente}</option>";
                    }
                ?>
            </select>
        </label>
    </div>

    <div class="mb-3">
        <label>Funcionário
            <select name="funcionario_id_funcionario" class="form-control" required>
                <option value="">-= Escolha o Funcionário =-</option>
                <?php
                    while($row_func = $res_func->fetch_object()){
                        $selected = ($row_func->id_funcionario == $dados_venda->funcionario_id_funcionario) ? 'selected' : '';
                        print "<option value='{$row_func->id_funcionario}' {$selected}>{$row_func->nome_funcionario}</option>";
                    }
                ?>
            </select>
        </label>
    </div>

    <div class="mb-3">
        <label>Modelo do Carro
            <select name="modelo_id_modelo" class="form-control" required>
                <option value="">-= Escolha o Modelo =-</option>
                <?php
                    while($row_modelo = $res_modelo->fetch_object()){
                        $nome_completo = "{$row_modelo->nome_marca} - {$row_modelo->nome_modelo} ({$row_modelo->ano_modelo}) - Cor: {$row_modelo->cor_modelo}";
                        $selected = ($row_modelo->id_modelo == $dados_venda->modelo_id_modelo) ? 'selected' : '';
                        print "<option value='{$row_modelo->id_modelo}' {$selected}>{$nome_completo}</option>";
                    }
                ?>
            </select>
        </label>
    </div>

    <div class="mb-3">
        <label>Data da Venda
            <input type="date" name="data_venda" class="form-control" value="<?php echo $dados_venda->data_venda; ?>" required>
        </label>
    </div>

    <div class="mb-3">
        <label>Valor da Venda (R$)
            <input type="number" step="0.01" min="0" name="valor_venda" class="form-control" value="<?php echo $dados_venda->valor_venda; ?>" required>
        </label>
    </div>
    
    <div class="mb-3">
        <button type="submit" class="btn btn-secondary">Salvar Edição</button>
    </div>
</form>