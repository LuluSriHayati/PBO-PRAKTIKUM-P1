<?php

namespace pbo\marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use pbo\marketplace\Produk;
use pbo\marketplace\Payment;

class Jasa {

    use Produk;

    public function payment(Payment $payment){
        return $payment->pay();
    }
}
