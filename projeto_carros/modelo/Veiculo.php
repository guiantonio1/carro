<?php
require_once __DIR__ . '/Exibivel.php';

// Classe abstrata (base da herança)
abstract class Veiculo implements Exibivel
{
    protected ?int $id;
    protected string $marca;
    protected string $modelo;
    protected int $ano;

    public function __construct(?int $id, string $marca, string $modelo, int $ano)
    {
        $this->id = $id;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }
    public function getMarca(): string { return $this->marca; }
    public function setMarca(string $marca): void { $this->marca = $marca; }
    public function getModelo(): string { return $this->modelo; }
    public function setModelo(string $modelo): void { $this->modelo = $modelo; }
    public function getAno(): int { return $this->ano; }
    public function setAno(int $ano): void { $this->ano = $ano; }
}
