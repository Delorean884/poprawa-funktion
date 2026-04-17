<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gry komputerowe</title>
    <link rel="stylesheet" href="styl.css">

</head>
<body>
    
    <header>
        <h1>Ranking gier komputerowych</h1>
    </header>
    
    <?php
    include 'functions.php';
    $conn = polacz();
    ?>

    <?php

                $servwer = "localhost";
                $user = "root";
                $passworld = "";
                $database = "gry";

         $conn = mysqli_connect($servwer, $user, $passworld, $database);
    ?>

    <main class="main">
        <div id="Kontener">
            <section id="lewa">
                <h3>Top 5 gier w tym miesiącu</h3>
                <ul id="lista">
                <?php
                    $sql1 = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5";
                    $wynik1 = mysqli_query($conn, $sql1);
                    while ($row = mysqli_fetch_array($wynik1)) {
 
                        echo "<li>{$row['nazwa']} <span class='punkty'>{$row['punkty']}</span></li>";
                    }
                ?>
                </ul>
                
                <h3>Nasz sklep</h3><br>
                <a href="http://sklep.gry.pl">Tu kupisz gry</a><br>
                <h3>Stronę wykonał:</h3><br>
                <p>Dmytro Dell</p><br> 
                <p>Lubie lekcji pana Jiędrzeja Nowakowskiego.</p><br>
                <h2>C# one love</h2><br>    
                <h1>67</h1>
            </section>
        </div>

        <section id="srodkowa">
            <?php
           
                $sql2 = "SELECT id, nazwa, zdjecie FROM gry";       
                $wynik2 = mysqli_query($conn, $sql2);
                while ($row = mysqli_fetch_array($wynik2)) {
                    echo "<div class='gra'>";
                    echo "<img src='{$row['zdjecie']}' alt='{$row['nazwa']}' title='{$row['id']}'>";
                    echo "<p>{$row['nazwa']}</p>";
                    echo "</div>";
                }
            ?>
        </section>

        <section id="prawa">
            <h3>Dodaj nową grę</h3>
            <form method="POST" action="gry.php">
                <label>Nazwa:</label><br>
                <input type="text" placeholder="Wpisz 67" name="nazwa"><br>
                <label>Opis:</label><br>
                <input type="text" placeholder="Wpisz 67" name="opis"><br>
                <label>Cena:</label><br>
                <input type="number" placeholder="Wpisz 67" name="cena"><br>
                <label>Zdjęcie:</label><br>
                <input type="text" placeholder="Wpisz 67" name="zdjecie"><br>
                <button type="submit" name="dodaj">DODAJ</button>
            </form>

            <?php
             
                if (isset($_POST['dodaj']) && !empty($_POST['nazwa'])) {
                    $nazwa = $_POST['nazwa'];
                    $opis = $_POST['opis'];
                    $cena = $_POST['cena'];
                    $zdjecie = $_POST['zdjecie'];
                    
                    $sql4 = "INSERT INTO gry (nazwa, opis, punkty, cena, zdjecie) VALUES ('$nazwa', '$opis', 0, '$cena', '$zdjecie')";
                    mysqli_query($conn, $sql4);
                }
            ?>
        </section>
    </main>

    <section id="stopka">
        <form method="POST" action="gry.php">
            <input type="number" placeholder="Wpisz 67" name="szukaj">
            <button type="submit" name="przycisk_opis">Pokaż opis</button>
        </form>

        <?php
          
            if (isset($_POST['szukaj']) && $_POST['szukaj'] != "") {
                $id_szukane = intval($_POST['szukaj']);
               
                $sql3 = "SELECT nazwa, LEFT(opis, 100) as skrot, punkty, cena FROM gry WHERE id = $id_szukane";
                $wynik3 = mysqli_query($conn, $sql3);

                if ($row = mysqli_fetch_array($wynik3)) {
                    echo "<h2>{$row['nazwa']}, {$row['punkty']} punktów, {$row['cena']} zł</h2>";
                    echo "<p>{$row['skrot']}</p>";
                }
            }
      
            mysqli_close($conn);
        ?>
    </section>
</body>
</html>