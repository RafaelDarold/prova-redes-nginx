<?php
class ClienteDAO {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodos(): array {
        $stmt = $this->pdo->query("SELECT * FROM clientes ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function criar(array $dados): int {
        $sql = "INSERT INTO clientes (nome, email, telefone, cpf, endereco, cidade, estado, ativo)
                VALUES (:nome, :email, :telefone, :cpf, :endereco, :cidade, :estado, :ativo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($dados);
        return (int)$this->pdo->lastInsertId();
    }

    public function atualizar(int $id, array $dados): bool {
        $sql = "UPDATE clientes SET
                    nome = :nome,
                    email = :email,
                    telefone = :telefone,
                    cpf = :cpf,
                    endereco = :endereco,
                    cidade = :cidade,
                    estado = :estado,
                    ativo = :ativo
                WHERE id = :id";
        $dados['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($dados);
    }

    public function deletar(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM clientes WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
