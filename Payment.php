<?php 

namespace pbo\marketplace;

interface PaymentInterface {

    public function pay();
}

class Payment implements PaymentInterface {
    public function pay() {
        return "Metode Pembayaran";
    }
}