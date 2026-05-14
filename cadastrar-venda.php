<h1>Cadastrar Venda</h1>
<form action="?page=salvar-venda" method="POST">
    <input type="hidden" name="acao" value="cadastrar">    
    <div class="mb-3">
        <label>Cliente
            <select name="cliente_id_cliente" class="form-control" required>
                <option value="">-= Escolha o Cliente =-</option>
                <?php
                    $sql_cliente = "SELECT id_cliente, nome_cliente FROM cliente ORDER BY nome_cliente";
                    $res_cliente = $conn->query($sql_cliente);
                    
                    if($res_cliente->num_rows > 0){
                        while($row_cliente = $res_cliente->fetch_object()){
                            print "<option value='{$row_cliente->id_cliente}'>{$row_cliente->nome_cliente}</option>";
                        }
                    } else {
                        print "<option disabled>Não há clientes cadastrados</option>";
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
                    $sql_func = "SELECT id_funcionario, nome_funcionario FROM funcionario ORDER BY nome_funcionario";
                    $res_func = $conn->query($sql_func);
                    
                    if($res_func->num_rows > 0){
                        while($row_func = $res_func->fetch_object()){
                            print "<option value='{$row_func->id_funcionario}'>{$row_func->nome_funcionario}</option>";
                        }
                    } else {
                        print "<option disabled>Não há funcionários cadastrados</option>";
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
                    $sql_modelo = "SELECT m.id_modelo, m.nome_modelo, ma.nome_marca, m.ano_modelo, m.cor_modelo 
                                   FROM modelo m
                                   INNER JOIN marca ma ON m.marca_id_marca = ma.id_marca
                                   ORDER BY ma.nome_marca, m.nome_modelo";
                    $res_modelo = $conn->query($sql_modelo);
                    
                    if($res_modelo->num_rows > 0){
                        while($row_modelo = $res_modelo->fetch_object()){
                            $nome_completo = "{$row_modelo->nome_marca} - {$row_modelo->nome_modelo} ({$row_modelo->ano_modelo}) - Cor: {$row_modelo->cor_modelo}";
                            print "<option value='{$row_modelo->id_modelo}'>{$nome_completo}</option>";
                        }
                    } else {
                        print "<option disabled>Não há modelos cadastrados</option>";
                    }
                ?>
            </select>
        </label>
    </div>

    <div class="mb-3">
        <label>Data da Venda
            <input type="date" name="data_venda" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
        </label>
    </div>

    <div class="mb-3">
        <label>Valor da Venda (R$)
            <input type="number" step="0.01" min="0" name="valor_venda" class="form-control" required>
        </label>
    </div>
    
    <div class="mb-3">
        <button type="submit" class="btn btn-secondary">Registrar Venda</button>
    </div>
</form>