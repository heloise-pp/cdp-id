<?php
class Funcionario {
    private $conn;
    private $table_name = "funcionarios";

    public $id;
    public $nome;
    public $cpf;
    public $data_nascimento;
    public $genero;
    public $email;
    public $telefone;
    public $cep;
    public $logradouro;
    public $numero;
    public $complemento;
    public $bairro;
    public $cidade;
    public $uf;
    public $cargo;
    public $departamento;
    public $data_admissao;
    public $salario;
    public $tipo_contrato;
    public $jornada;
    public $observacoes;
    public $setor_id;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
        SET nome=:nome, cpf=:cpf, data_nascimento=:data_nascimento,
        genero=:genero, email=:email, telefone=:telefone, cep=:cep,
        logradouro=:logradouro, numero=:numero, complemento=:complemento,
        bairro=:bairro, cidade=:cidade, uf=:uf, cargo=:cargo,
        departamento=:departamento, data_admissao=:data_admissao,
        salario=:salario, tipo_contrato=:tipo_contrato, jornada=:jornada,
        observacoes=:observacoes, setor_id=:setor_id";

        $stmt = $this->conn->prepare($query);

        // Limpar dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->cpf = htmlspecialchars(strip_tags($this->cpf));
        $this->email = htmlspecialchars(strip_tags($this->email));

        // Vincular parâmetros
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":cpf", $this->cpf);
        $stmt->bindParam(":data_nascimento", $this->data_nascimento);
        $stmt->bindParam(":genero", $this->genero);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telefone", $this->telefone);
        $stmt->bindParam(":cep", $this->cep);
        $stmt->bindParam(":logradouro", $this->logradouro);
        $stmt->bindParam(":numero", $this->numero);
        $stmt->bindParam(":complemento", $this->complemento);
        $stmt->bindParam(":bairro", $this->bairro);
        $stmt->bindParam(":cidade", $this->cidade);
        $stmt->bindParam(":uf", $this->uf);
        $stmt->bindParam(":cargo", $this->cargo);
        $stmt->bindParam(":departamento", $this->departamento);
        $stmt->bindParam(":data_admissao", $this->data_admissao);
        $stmt->bindParam(":salario", $this->salario);
        $stmt->bindParam(":tipo_contrato", $this->tipo_contrato);
        $stmt->bindParam(":jornada", $this->jornada);
        $stmt->bindParam(":observacoes", $this->observacoes);
        $stmt->bindParam(":setor_id", $this->setor_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT f.*, s.nome as setor_nome
        FROM " . $this->table_name . " f
        LEFT JOIN setores s ON f.setor_id = s.id
        ORDER BY f.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . "
        SET nome=:nome, cpf=:cpf, data_nascimento=:data_nascimento,
        genero=:genero, email=:email, telefone=:telefone, cep=:cep,
        logradouro=:logradouro, numero=:numero, complemento=:complemento,
        bairro=:bairro, cidade=:cidade, uf=:uf, cargo=:cargo,
        departamento=:departamento, data_admissao=:data_admissao,
        salario=:salario, tipo_contrato=:tipo_contrato, jornada=:jornada,
        observacoes=:observacoes, setor_id=:setor_id
        WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Limpar dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->cpf = htmlspecialchars(strip_tags($this->cpf));
        $this->email = htmlspecialchars(strip_tags($this->email));

        // Vincular parâmetros
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":cpf", $this->cpf);
        $stmt->bindParam(":data_nascimento", $this->data_nascimento);
        $stmt->bindParam(":genero", $this->genero);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telefone", $this->telefone);
        $stmt->bindParam(":cep", $this->cep);
        $stmt->bindParam(":logradouro", $this->logradouro);
        $stmt->bindParam(":numero", $this->numero);
        $stmt->bindParam(":complemento", $this->complemento);
        $stmt->bindParam(":bairro", $this->bairro);
        $stmt->bindParam(":cidade", $this->cidade);
        $stmt->bindParam(":uf", $this->uf);
        $stmt->bindParam(":cargo", $this->cargo);
        $stmt->bindParam(":departamento", $this->departamento);
        $stmt->bindParam(":data_admissao", $this->data_admissao);
        $stmt->bindParam(":salario", $this->salario);
        $stmt->bindParam(":tipo_contrato", $this->tipo_contrato);
        $stmt->bindParam(":jornada", $this->jornada);
        $stmt->bindParam(":observacoes", $this->observacoes);
        $stmt->bindParam(":setor_id", $this->setor_id);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
