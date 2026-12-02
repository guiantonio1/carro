<?php
require_once __DIR__ . '/Veiculo.php';

// Carro herda de Veiculo (marca, modelo, ano) e acrescenta cor, placa e preço
class Carro extends Veiculo
{
    private string $cor;
    private string $placa;
    private float $preco;

    public function __construct(?int $id, string $marca, string $modelo, int $ano,
                                string $cor, string $placa, float $preco)
    {
        parent::__construct($id, $marca, $modelo, $ano);
        $this->cor = $cor;
        $this->placa = $placa;
        $this->preco = $preco;
    }

    public function getCor(): string { return $this->cor; }
    public function setCor(string $cor): void { $this->cor = $cor; }
    public function getPlaca(): string { return $this->placa; }
    public function setPlaca(string $placa): void { $this->placa = $placa; }
    public function getPreco(): float { return $this->preco; }
    public function setPreco(float $preco): void { $this->preco = $preco; }

    // Polimorfismo: implementação própria do método da interface
    public function exibir(): string
    {
        return sprintf(
            "ID: %d | %s %s (%d) | Cor: %s | Placa: %s | Preço: R$ %s",
            $this->id, $this->marca, $this->modelo, $this->ano,
            $this->cor, $this->placa, number_format($this->preco, 2, ',', '.')
        );
    }
}
