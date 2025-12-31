<?php 

namespace www;

abstract class Pagamento {

    public function getType() {
        return get_class($this);
    }
}


Class Pix extends Pagamento 
{
    // Pix specific methods and properties can be added here
}

Class CartaoDeCredito extends Pagamento 
{
    // Credit Card specific methods and properties can be added here
}