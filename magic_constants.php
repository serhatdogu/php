<?php
namespace Deneme;

trait DenemeTrait {
    public function traitTest() {
        echo "__TRAIT__: " . __TRAIT__ . PHP_EOL;
    }
}

class Ornek {
    use DenemeTrait;

    public function test() {
        echo "__FUNCTION__: " . __FUNCTION__ . PHP_EOL;
        echo "__METHOD__: "   . __METHOD__   . PHP_EOL;
        echo "__CLASS__: "    . __CLASS__    . PHP_EOL;
        echo "__NAMESPACE__: ". __NAMESPACE__ . PHP_EOL;
    }
}

// Ana script çalıştırma
$o = new Ornek();
$o->test();
$o->traitTest();

echo "__FILE__: " . __FILE__ . PHP_EOL;
echo "__DIR__: "  . __DIR__  . PHP_EOL;
echo "__LINE__: " . __LINE__ . PHP_EOL;
?>
