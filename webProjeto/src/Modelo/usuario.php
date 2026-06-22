<?php

require_once __DIR__ . '/perfil.php';

class Usuario { 
    private ?int $id;
    private string $nome;
    private string $email;
    private string $senha;
    private ?Perfil $perfil;

    public function __construct(?int $id, string $nome, string $email, string $senha, ?Perfil $perfil = null) {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
        $this->perfil = $perfil;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function setNome(string $nome): void {
        $this->nome = $nome;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function getSenha(): string {
        return $this->senha;
    }

    public function setSenha(string $senha): void {
        $this->senha = $senha;
    }

    public function getPerfil(): ?Perfil {
        return $this->perfil;
    }

    public function setPerfil(?Perfil $perfil): void {
        $this->perfil = $perfil;
    }
}
