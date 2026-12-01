<?php

namespace App\Model;

use \JsonSerializable;

class Time implements JsonSerializable{

    private ?int $id;
    private ?string $nome;
    private ?string $cidade;
    private ?string $img;
    private ?string $mvp;
    private ?int $championships;
    private ?string $corPrincipal;

    public function __construct() {
        $this->id = 0;
        $this->nome = null;
        $this->cidade = null;
        $this->img = null;
        $this->mvp = null;
        $this->championships = null;
        $this->corPrincipal = null;
    }

    public function jsonSerialize(): array { //fazemos dessa forma para ter um retorno em formato de array
        return array("id" => $this->id,
                     "nome" => $this->nome,
                     "cidade" => $this->cidade,
                     "img" => $this->img,
                     "mvp" => $this->mvp,
                     "championships" => $this->championships,
                     "corPrincipal" => $this->corPrincipal);
    }

   


    /**
     * Get the value of id
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId(?int $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nome
     */
    public function getNome(): ?string
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome(?string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of cidade
     */
    public function getCidade(): ?string
    {
        return $this->cidade;
    }

    /**
     * Set the value of cidade
     */
    public function setCidade(?string $cidade): self
    {
        $this->cidade = $cidade;

        return $this;
    }

    /**
     * Get the value of img
     */
    public function getImg(): ?string
    {
        return $this->img;
    }

    /**
     * Set the value of img
     */
    public function setImg(?string $img): self
    {
        $this->img = $img;

        return $this;
    }

    /**
     * Get the value of mvp
     */
    public function getMvp(): ?string
    {
        return $this->mvp;
    }

    /**
     * Set the value of mvp
     */
    public function setMvp(?string $mvp): self
    {
        $this->mvp = $mvp;

        return $this;
    }

    /**
     * Get the value of championships
     */
    public function getChampionships(): ?int
    {
        return $this->championships;
    }

    /**
     * Set the value of championships
     */
    public function setChampionships(?int $championships): self
    {
        $this->championships = $championships;

        return $this;
    }

    /**
     * Get the value of corPrincipal
     */
    public function getCorPrincipal(): ?string
    {
        return $this->corPrincipal;
    }

    /**
     * Set the value of corPrincipal
     */
    public function setCorPrincipal(?string $corPrincipal): self
    {
        $this->corPrincipal = $corPrincipal;

        return $this;
    }
}