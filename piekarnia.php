<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piekarnia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <nav>
<a href="kw1.png">Kwerenda 1</a>
        <a href="kw2.png">Kwerenda 2</a>
        <a href="kw3.png">Kwerenda 3</a>
        <a href="kw4.png">Kwerenda 4</a>
</nav>
    <header>
        <h1>WITAMY</h1>
        <h4>NA STRONIE PIEKARNI</h4>
        <p>Od 31 lat oferujemy najwyższej jakości pieczywo. Naturalnie świeże, naturalnie smaczne. Pieczemy wyłącznie wypieki na naturalnym zakwasie bez polepszaczy i zagęstników. Korzystamy wyłącznie z najlepszych ziaren pochodzących z ekologicznych upraw położonych w rejonach zgierskim i ozorkowskim.</p>
    </header>
    <main>
    <h4>Wybierz rodzaj wypieków:</h4>
     <select name="wypieki" id="wypieki">
        <option value="$kategoria">Inne</option>
        <?php
        $con = mysqli_connect('localhost', 'root', "", 'piekarnia');
        $zapytanie1 = "SELECT DISTINCT Rodzaj FROM wyroby;";
        $wyniki1 = mysqli_query($con, $zapytanie1);
        while ($wiersz1 = mysqli_fetch_array($wyniki1)) {
            echo "<option>" . $wiersz1[0] . "</option>"; 
        }
        echo "</select>";
        ?>
       <button type="submit">Wybierz</button>
       
         <?php
        $con = mysqli_connect ("localhost", "root", "", "piekarnia");
    $zapytanie ="SELECT * FROM wyroby";
    $wynik = mysqli_query($con, $zapytanie);
    echo '<table>';
    echo '<tr>';
    echo '<th>Rodzaj</th>';
    echo '<th>Nazwa</th>';
    echo '<th>Gramatura</th>';
    echo '<th>Cena</th>';
    echo '</tr>';
    while ($wiersz = mysqli_fetch_array($wynik))
{
    echo '<tr>';
    echo '<td>'.$wiersz[1].'</td>';
    echo '<td>'.$wiersz[2].'</td>';
    echo '<td>'.$wiersz[3].'</td>';
    echo '<td>'.$wiersz[4].'</td>';
    echo '</tr>';
}
echo '</table>';
    mysqli_close($con);
        ?>
</body>
<footer>
    <p>AUTOR : 00000000000</p>
    <p>Data : 2024-06-10</p>
</footer>
</html>