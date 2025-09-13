<html>
    <body>
<h1> Gwapile fruit</h1>

<?php

class fruit{

    public $name;
    public $color;

    function set_name($name){
        $this->name=$name;
    }
    function get_name(){
        return $this->name;
    }
}
//to create a new object of a new class
$gwapile_apple = new Fruit();
$gwapile_banana = new Fruit();
$gwapile_apple->set_name('gwapile_apple');
$gwapile_banana->set_name('gwapile_banana');

echo $gwapile_apple->get_name();
    echo  "<br>";
    echo  "<br>";
echo $gwapile_banana->get_name();
?>
    </body>
</html>