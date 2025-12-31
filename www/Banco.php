<?php

namespace www;

use www\Pessoa;
use www\Pagamento;

abstract class Banco
{
    protected float $taxa;

    public function __construct(float $taxa)
    {
        $this->taxa = $taxa;
    }

    public function getType() {
        return get_class($this);
    }

    public function processarTransacao(
        float $quantia,
        Pessoa $remetente,
        Pessoa $destinatario,
        Pagamento $metodoDePagamento
    ): void {
        echo "$quantia está sendo enviada por {$remetente->getNome()} \n";
        $quantia = $this->aplicarTaxa($quantia);


        $remetente->getBanco()->enviarDe($remetente, $quantia);
        $destinatario->getBanco()->receberValorPra($destinatario, $quantia);

        echo "Transação de R$ {$quantia} processada por {$metodoDePagamento->getType()}.\n";
    }

    public function enviarDe(Pessoa $remetente, float $quantia): void
    {
        $remetente->setSaldo(
            $remetente->getSaldo() - $quantia
        );

        echo "{$remetente->getNome()} está enviando R$ {$quantia}. do banco {$this->getType()} \n";
    }

    public function receberValorPra(Pessoa $destinatario, float $quantia): void
    {
        $destinatario->setSaldo(
            $destinatario->getSaldo() + $quantia
        );

        echo "{$destinatario->getNome()} está recebendo R$ {$quantia}.\n";
    }

    public function aplicarTaxa(float $quantia): float
    {
        $novoValor = $quantia * $this->taxa;

        echo "Após aplicação da taxa do banco {$this->getType()}, o valor é R$ {$novoValor} \n";
        return $novoValor;
    }
}

class Nubank extends Banco
{
    protected float $taxa = 0.95;

    public function __construct()
    {
        parent::__construct($this->taxa);
    }
}

class Caixa extends Banco
{
    protected float $taxa = 0.50;

    public function __construct()
    {
        parent::__construct($this->taxa);
    }
}
