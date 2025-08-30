<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    echo "<pre>";
    print_r($_GET);
    echo "</pre>";

    echo $_GET['q'] ?? "";
    echo "<hr>";
    echo $_GET['email'] ?? "";
    echo "<hr>";
    echo $_GET['isim'] ?? "";

    // arama.php
    if ($_SERVER['REQUEST_METHOD'] == "GET") {
        $q = $_GET['q'] ?? "";
        echo "Arama terimi: " . htmlspecialchars($q);
    }
    ?>

    <form id="myForm" method="GET">
        <input type="text" name="q">
        <input type="text" name="isim">
        <input type="email" name="email">

        <button type="submit">Gönder</button>
    </form>

<form id="myForm" method="GET">
        <input type="text" name="q">
        <input type="text" name="isim">
        <input type="email" name="email">

        <button type="submit">Gönder</button>
    </form>

    <?php
if (isset($_GET['tema'])) {
    $tema = $_GET['tema'];
    // 1 gün sakla
    setcookie("tema", $tema, time() + 86400);
}

$tema = $_COOKIE['tema'] ?? "dark";


echo "Şu an tema: " . $tema;
?>

</body>

</html>