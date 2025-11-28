<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Funcionario.php';

$database = new Database();
$db = $database->getConnection();
$funcionario = new Funcionario($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Listar funcionários
        if(isset($_GET['id'])) {
            // Buscar um funcionário específico
        } else {
            // Listar todos
            $stmt = $funcionario->read();
            $num = $stmt->rowCount();

            if($num > 0) {
                $funcionarios_arr = array();
                $funcionarios_arr["data"] = array();

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    array_push($funcionarios_arr["data"], $row);
                }

                http_response_code(200);
                echo json_encode($funcionarios_arr);
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "Nenhum funcionário encontrado."));
            }
        }
        break;

    case 'POST':
        // Criar novo funcionário
        $data = json_decode(file_get_contents("php://input"));

        if(
            !empty($data->nome) &&
            !empty($data->cpf) &&
            !empty($data->email)
        ) {
            $funcionario->nome = $data->nome;
            $funcionario->cpf = $data->cpf;
            $funcionario->data_nascimento = $data->data_nascimento;
            $funcionario->genero = $data->genero;
            $funcionario->email = $data->email;
            $funcionario->telefone = $data->telefone;
            $funcionario->cep = $data->cep;
            $funcionario->logradouro = $data->logradouro;
            $funcionario->numero = $data->numero;
            $funcionario->complemento = $data->complemento;
            $funcionario->bairro = $data->bairro;
            $funcionario->cidade = $data->cidade;
            $funcionario->uf = $data->uf;
            $funcionario->cargo = $data->cargo;
            $funcionario->departamento = $data->departamento;
            $funcionario->data_admissao = $data->data_admissao;
            $funcionario->salario = $data->salario;
            $funcionario->tipo_contrato = $data->tipo_contrato;
            $funcionario->jornada = $data->jornada;
            $funcionario->observacoes = $data->observacoes;
            $funcionario->setor_id = $data->setor_id;

            if($funcionario->create()) {
                http_response_code(201);
                echo json_encode(array("message" => "Funcionário criado com sucesso."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Não foi possível criar o funcionário."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Dados incompletos."));
        }
        break;

    case 'PUT':
        // Atualizar funcionário
        $data = json_decode(file_get_contents("php://input"));
        $funcionario->id = $data->id;

        // ... (similar ao POST)
        break;

    case 'DELETE':
        // Deletar funcionário
        $data = json_decode(file_get_contents("php://input"));
        $funcionario->id = $data->id;

        if($funcionario->delete()) {
            http_response_code(200);
            echo json_encode(array("message" => "Funcionário deletado com sucesso."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Não foi possível deletar o funcionário."));
        }
        break;
}
?>
