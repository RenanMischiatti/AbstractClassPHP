<?php 

require 'Pessoa.php';
require 'Banco.php';
require 'Pagamento.php';

use www\Caixa;
use www\Pessoa;
use www\Nubank;
use www\Pix;

$pessoa1 = new Pessoa("Renan", 25, new Nubank(), 1000.00);
$pessoa2 = new Pessoa("Ana", 30, new Caixa(), 500.00);

$pessoa1->getBanco()->processarTransacao(
    200.00,
    $pessoa1,
    $pessoa2,
    new Pix()
);