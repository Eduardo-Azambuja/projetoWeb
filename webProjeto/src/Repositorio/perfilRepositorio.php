<?php

require_once __DIR__ . '/../Modelo/perfil.php';

class PerfilRepositorio {

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarPerfis(): array
    {
        $sql = 'SELECT * FROM perfis';
        $statement = $this->pdo->query($sql);
        $perfis = $statement->fetchAll(PDO::FETCH_ASSOC);
        return array_map(function ($perfil) {
            return $this->criarPerfil($perfil);
        }, $perfis);
    }

    public function salvar(Perfil $perfil): void
    {
        if ($perfil->getId() === null) {
            $sql = 'INSERT INTO perfis (nome, descricao) VALUES (:nome, :descricao) RETURNING id';
            $statement = $this->pdo->prepare($sql);
            $statement->bindValue(':nome', $perfil->getNome());
            $statement->bindValue(':descricao', $perfil->getDescricao());
            $statement->execute();
            $perfil->setId((int) $statement->fetchColumn());
            return;
        }

        $sql = 'UPDATE perfis SET nome = :nome, descricao = :descricao WHERE id = :id';
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':nome', $perfil->getNome());
        $statement->bindValue(':descricao', $perfil->getDescricao());
        $statement->bindValue(':id', $perfil->getId(), PDO::PARAM_INT);
        $statement->execute();
    }

    public function deletar(int $id): void
    {
        $sql = 'DELETE FROM perfis WHERE id = :id';
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
    }

    private function criarPerfil(array $dados): Perfil
    {
        return new Perfil(
            (int) $dados['id'], 
            $dados['nome'],
            $dados['descricao'] ?? null
        );
    }
}
?>
