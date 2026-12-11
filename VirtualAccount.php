<?php

namespace pbo\marketplace;

require_once('./Payment.php');

use pbo\marketplace\Payment;

class VirtualAccount extends Payment {
    public function pay(){
        return "Bayar Via VA";
    }
}