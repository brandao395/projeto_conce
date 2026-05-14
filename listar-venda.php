<h1>listar venda</h1>
<?php

    $sql = "SELECT 
                v.id_venda, 
                v.data_venda, 
                v.valor_venda, 
                c.nome_cliente,
                f.nome_funcionario,
                mo.nome_modelo,
                ma.nome_marca
            FROM 
                venda v
            INNER JOIN 
                cliente c ON v.cliente_id_cliente = c.id_cliente
            INNER JOIN 
                funcionario f ON v.funcionario_id_funcionario = f.id_funcionario
            INNER JOIN 
                modelo mo ON v.modelo_id_modelo = mo.id_modelo
            INNER JOIN
                marca ma ON mo.marca_id_marca = ma.id_marca
            ORDER BY 
                v.data_venda DESC, v.id_venda DESC";

    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if ($qtd > 0) {
        print "<table class='table table-bordered table-striped'>";
        print "<thead>";
        print "<tr>";
        print "<th>ID</th>";
        print "<th>Data</th>";
        print "<th>Valor (R$)</th>";
        print "<th>Cliente</th>";
        print "<th>Funcionário</th>";
        print "<th>Carro Vendido</th>";
        print "<th>Ações</th>";
        print "</tr>";
        print "</thead>";
        print "<tbody>";

        while ($row = $res->fetch_object()) {
            $data_formatada = date('d/m/Y', strtotime($row->data_venda));
            $valor_formatado = number_format($row->valor_venda, 2, ',', '.');
            
            print "<tr>";
            print "<td>{$row->id_venda}</td>";
            print "<td>{$data_formatada}</td>";
            print "<td>R$ {$valor_formatado}</td>";
            print "<td>{$row->nome_cliente}</td>";
            print "<td>{$row->nome_funcionario}</td>";
            print "<td>{$row->nome_marca} - {$row->nome_modelo}</td>";
            print "<td>
                        <button onclick=\"location.href='?page=editar-venda&id={$row->id_venda}';\" class='btn btn-warning btn-sm'>Editar</button>
                        <button onclick=\"if(confirm('Tem certeza que deseja excluir esta venda?')){location.href='?page=salvar-venda&acao=excluir&id={$row->id_venda}';}else{false;}\" class='btn btn-danger btn-sm'>Excluir</button>
                    </td>";
            print "</tr>";
        }

        print "</tbody>";
        print "</table>";
    } else {
        print "<p class='alert alert-info'>Não há vendas registradas no momento.</p>";
    }
?>