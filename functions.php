<?php

    function polacz() {
    return mysqli_connect("localhost", "root", "", "gry");
    }

    function top5($conn) {
    $sql = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5";
    return mysqli_query($conn, $sql);
    }

    function wszystkieGry($conn) {
    $sql = "SELECT id, nazwa, zdjecie FROM gry";
    return mysqli_query($conn, $sql);
    }

    function dodajGre($conn, $nazwa, $opis, $cena, $zdjecie) {
    $nazwa = mysqli_real_escape_string($conn, $nazwa);
    $opis = mysqli_real_escape_string($conn, $opis);
    $cena = mysqli_real_escape_string($conn, $cena);
    $zdjecie = mysqli_real_escape_string($conn, $zdjecie);
    $sql = "INSERT INTO gry (nazwa, opis, punkty, cena, zdjecie) VALUES ('$nazwa', '$opis', 0, '$cena', '$zdjecie')";
    return mysqli_query($conn, $sql);
    }

    function opisGry($conn, $id) {
    $id = (int) $id;
    $sql = "SELECT nazwa, LEFT(opis, 100) as skrot, punkty, cena FROM gry WHERE id = $id";
    return mysqli_query($conn, $sql);
    }
