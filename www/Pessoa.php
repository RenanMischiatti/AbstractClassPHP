<?php

namespace www;

use www\Banco;

class Pessoa {

    private $nome;
    private $idade;
    private $banco;
    private $saldo;

    public function __construct($nome, $idade, Banco $banco, $saldo) {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->banco = $banco;
        $this->saldo = $saldo;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    public function getBanco() {
        return $this->banco;
    }

    public function setSaldo($quantia) {
        $this->saldo = $quantia;
    }   
}