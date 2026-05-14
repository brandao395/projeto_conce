<?php
    include("conexao.php"); 
    $acao = $_REQUEST["acao"]; 
    switch ($acao) {

        case 'cadastrar':
            $cliente_id_cliente = $_POST["cliente_id_cliente"];
            $funcionario_id_funcionario = $_POST["funcionario_id_funcionario"];
            $modelo_id_modelo = $_POST["modelo_id_modelo"];
            $data_venda = $_POST["data_venda"];
            $valor_venda = $_POST["valor_venda"]; 

            $sql = "INSERT INTO venda (data_venda, valor_venda, cliente_id_cliente, funcionario_id_funcionario, modelo_id_modelo)
                    VALUES ('{$data_venda}', '{$valor_venda}', '{$cliente_id_cliente}', '{$funcionario_id_funcionario}', '{$modelo_id_modelo}')";

            $res = $conn->query($sql);

            if ($res == true) {
                print "<script>alert('Venda registrada com sucesso!');</script>";
                print "<script>location.href='?page=listar-vendas';</script>"; 
            } else {
                print "<script>alert('Não foi possível registrar a venda. Erro: {$conn->error}');</script>";
                print "<script>location.href='?page=cadastrar-venda';</script>";
            }
            break;
            
        
        case 'editar':
            $id_venda = $_POST["id_venda"]; 
            $cliente_id_cliente = $_POST["cliente_id_cliente"];
            $funcionario_id_funcionario = $_POST["funcionario_id_funcionario"];
            $modelo_id_modelo = $_POST["modelo_id_modelo"];
            $data_venda = $_POST["data_venda"];
            $valor_venda = $_POST["valor_venda"];
            
            $sql = "UPDATE venda SET
                        data_venda = '{$data_venda}',
                        valor_venda = '{$valor_venda}',
                        cliente_id_cliente = '{$cliente_id_cliente}',
                        funcionario_id_funcionario = '{$funcionario_id_funcionario}',
                        modelo_id_modelo = '{$modelo_id_modelo}'
                    WHERE
                        id_venda = {$id_venda}";

            $res = $conn->query($sql);

            if ($res == true) {
                print "<script>alert('Venda #{$id_venda} editada com sucesso!');</script>";
                print "<script>location.href='?page=listar-vendas';</script>"; 
            } else {
                print "<script>alert('Não foi possível editar a venda. Erro: {$conn->error}');</script>";
                print "<script>location.href='?page=editar-venda&id={$id_venda}';</script>";
            }
            break;

        
        case 'excluir':
            $id_venda = $_REQUEST["id"];

            $sql = "DELETE FROM venda WHERE id_venda = {$id_venda}";

            $res = $conn->query($sql);

            if ($res == true) {
                print "<script>alert('Venda #{$id_venda} excluída com sucesso!');</script>";
                print "<script>location.href='?page=listar-vendas';</script>"; 
            } else {
                print "<script>alert('Não foi possível excluir a venda. Erro: {$conn->error}');</script>";
                print "<script>location.href='?page=listar-vendas';</script>";
            }
            break;

        default:
            print "<script>alert('Ação inválida.');</script>";
            print "<script>location.href='?page=listar-vendas';</script>"; 
            break;
    }
?>