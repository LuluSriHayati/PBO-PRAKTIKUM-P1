<?php

namespace pbo\marketplace;

require_once('./Payment.php');

use pbo\marketplace\Payment;

class Qris extends Payment {
    public function pay(){
        return "Bayar Via Qris";
    }
}