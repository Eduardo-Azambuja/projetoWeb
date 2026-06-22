<?php

require_once __DIR__ . '/../Modelo/usuario.php';
require_once __DIR__ . '/../Modelo/perfil.php';
require_once __DIR__ . '/perfilRepositorio.php';

class UsuarioRepositorio {
    private PDO $pdo;
    private PerfilRepositorio $perfilRepositorio;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->perfilRepositorio = new PerfilRepositorio($pdo);
    }

    public function listarTodos(): array
    {
        $sql = 'SELECT u.id, u.nome, u.email, u.senha, u.perfil_id, p.nome AS perfil_nome, p.descricao AS perfil_descricao
                FROM usuarios u
                LEFT JOIN perfis p ON u.perfil_id = p.id
                ORDER BY u.id';

        $statement = $this->pdo->query($sql);
        $usuarios = $statement->fetchAll(PDO::FETCH_ASSOC);

        return array_map(function ($dados) {
            return $this->criarUsuario($dados);
        }, $usuarios);
    }

    public function buscarPorId(int $id): ?Usuario
    {
        $sql = 'SELECT u.id, u.nome, u.email, u.senha, u.perfil_id, p.nome AS perfil_nome, p.descricao AS perfil_descricao
                FROM usuarios u
                LEFT JOIN perfis p ON u.perfil_id = p.id
                WHERE u.id = :id';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        $dados = $statement->fetch(PDO::FETCH_ASSOC);
        if ($dados === false) {
            return null;
        }

        return $this->criarUsuario($dados);
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        $sql = 'SELECT u.id, u.nome, u.email, u.senha, u.perfil_id, p.nome AS perfil_nome, p.descricao AS perfil_descricao
                FROM usuarios u
                LEFT JOIN perfis p ON u.perfil_id = p.id
                WHERE u.email = :email';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':email', $email);
        $statement->execute();

        $dados = $statement->fetch(PDO::FETCH_ASSOC);
        if ($dados === false) {
            return null;
        }

        return $this->criarUsuario($dados);
    }

    public function salvar(Usuario $usuario): void
    {
        $perfil = $usuario->getPerfil();
        $this->pdo->beginTransaction();
        try {
            if ($perfil !== null && $perfil->getId() === null) {
                $this->perfilRepositorio->salvar($perfil);
            }

            $sql = 'INSERT INTO usuarios (nome, email, senha, perfil_id)
                    VALUES (:nome, :email, :senha, :perfil_id)
                    RETURNING id';

            $statement = $this->pdo->prepare($sql);
            $statement->bindValue(':nome', $usuario->getNome());
            $statement->bindValue(':email', $usuario->getEmail());
            $statement->bindValue(':senha', $usuario->getSenha());
            $statement->bindValue(':perfil_id', $perfil?->getId(), $perfil?->getId() === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $statement->execute();

            $usuario->setId((int) $statement->fetchColumn());
            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function atualizar(Usuario $usuario): void
    {
        $perfil = $usuario->getPerfil();
        $this->pdo->beginTransaction();
        try {
            $sql = 'SELECT perfil_id FROM usuarios WHERE id = :id';
            $statement = $this->pdo->prepare($sql);
            $statement->bindValue(':id', $usuario->getId(), PDO::PARAM_INT);
            $statement->execute();
            $perfilAnteriorId = $statement->fetchColumn();

            if ($perfil !== null) {
                $this->perfilRepositorio->salvar($perfil);
            }

            $sql = 'UPDATE usuarios
                    SET nome = :nome,
                        email = :email,
                        senha = :senha,
                        perfil_id = :perfil_id
                    WHERE id = :id';

            $statement = $this->pdo->prepare($sql);
            $statement->bindValue(':nome', $usuario->getNome());
            $statement->bindValue(':email', $usuario->getEmail());
            $statement->bindValue(':senha', $usuario->getSenha());
            $statement->bindValue(':perfil_id', $perfil?->getId(), $perfil?->getId() === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            $statement->bindValue(':id', $usuario->getId(), PDO::PARAM_INT);
            $statement->execute();

            if ($perfil === null && $perfilAnteriorId !== null) {
                $sql = 'SELECT COUNT(*) FROM usuarios WHERE perfil_id = :perfil_id';
                $statement = $this->pdo->prepare($sql);
                $statement->bindValue(':perfil_id', $perfilAnteriorId, PDO::PARAM_INT);
                $statement->execute();
                if ((int) $statement->fetchColumn() === 0) {
                    $this->perfilRepositorio->deletar((int) $perfilAnteriorId);
                }
            }

            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function deletar(int $id): void
    {
        $usuario = $this->buscarPorId($id);
        if ($usuario === null) {
            return;
        }

        $perfilId = $usuario->getPerfil()?->getId();

        $this->pdo->beginTransaction();
        try {
            $sql = 'DELETE FROM usuarios WHERE id = :id';
            $statement = $this->pdo->prepare($sql);
            $statement->bindValue(':id', $id, PDO::PARAM_INT);
            $statement->execute();

            if ($perfilId !== null) {
                $sql = 'SELECT COUNT(*) FROM usuarios WHERE perfil_id = :perfil_id';
                $statement = $this->pdo->prepare($sql);
                $statement->bindValue(':perfil_id', $perfilId, PDO::PARAM_INT);
                $statement->execute();

                if ((int) $statement->fetchColumn() === 0) {
                    $this->perfilRepositorio->deletar($perfilId);
                }
            }

            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function criarUsuario(array $dados): Usuario
    {
        $perfil = null;
        if (!empty($dados['perfil_id'])) {
            $perfil = new Perfil(
                (int) $dados['perfil_id'],
                $dados['perfil_nome'] ?? '',
                $dados['perfil_descricao'] ?? null
            );
        }

        return new Usuario(
            (int) $dados['id'], 
            $dados['nome'], 
            $dados['email'], 
            $dados['senha'], 
            $perfil
        );
    }
}
