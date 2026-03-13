<?php

// Interface
interface Notifikasi {

    public function kirim();

}

// Implementasi Email
class Email implements Notifikasi {

    public function kirim(){
        echo "Notifikasi dikirim melalui Email";
    }

}

// Implementasi SMS
class SMS implements Notifikasi {

    public function kirim(){
        echo "Notifikasi dikirim melalui SMS";
    }

}

// Implementasi WhatsApp
class WhatsApp implements Notifikasi {

    public function kirim(){
        echo "Notifikasi dikirim melalui WhatsApp";
    }

}

// Pemanggilan
$n1 = new Email();
$n2 = new SMS();
$n3 = new WhatsApp();

$n1->kirim();
echo "<br>";

$n2->kirim();
echo "<br>";

$n3->kirim();

?>