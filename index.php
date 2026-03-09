<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smoki</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <header>
        <h2>Poznaj smoki!</h2>
    </header>

    <section id="vader">
        <nav id="navi">
<section id="blok1"><span onclick="Funkcja1()">Baza</span></section>
<section id="blok2"><span onclick="Funkcja2()">Opisy</span></section>
<section id="blok3"><span onclick="Funkcja3()">Galeria</span></section>

        </nav>
        <main>
            <section id="s1">
                <h3>Baza Smoków</h3>
                <form>
                    <select>
                        <option></option>
                    </select>
                    <input type="submit" value="Szukaj">
                </form>
                <table>
                    <tr><th>Nazwa</th><th>Długość</th><th>Szerokość</th></tr>
                </table>
            </section>
            <section id="s2">
                <h3>Opisy smoków</h3>
                <h3>Smok czerwony</h3>
Pochodzi z Chin. Ma 1000 lat. Żywi się mniejszymi zwierzętami. Posiada łuski cenne na rynkach wschodnich do wyrabiania lekarstw. Jest dziki i groźny.
		
<h3>Smok zielony</h3>
Pochodzi z Bułgarii. Ma 10000 lat. Żywi się mniejszymi zwierzętami, ale tylko w kolorze zielonym. Jest kosmaty. Z sierści zgubionej przez niego, tka się najdroższe materiały.

<h3>Smok niebieski</h3>
Pochodzi z Francji. Ma 100 lat. Żywi się owocami morza. Jest natchnieniem dla najlepszych malarzy. Często im pozuje. Smok ten jest przyjacielem ludzi i czasami im pomaga. Jest jednak próżny i nie lubi się przepracowywać.
            </section>
            <section id="s3">
                <h3>Galeria</h3>
                <img src="smok1.JPG" alt="Smok czerwony">
                <img src="smok2.JPG" alt="Smok zielony">
                <img src="smok3.JPG" alt="Smok niebieski">
            </section>
        </main>
    </section>
    <footer><p>Stronę opracował: Dmytro Shymanskyi</p></footer>

    <script>
    function Funkcja1(){
        document.getElementById("blok1").style.backgroundColor="MistyRose";
        document.getElementById("blok2").style.backgroundColor="#FFAEA5";
        document.getElementById("blok3").style.backgroundColor="#FFAEA5";
        document.getElementById("s1").style.display="block";
        document.getElementById("s2").style.display="none";
        document.getElementById("s3").style.display="none";
    }
    function Funkcja2(){
        document.getElementById("blok1").style.backgroundColor="#FFAEA5";
        document.getElementById("blok2").style.backgroundColor="MistyRose";
        document.getElementById("blok3").style.backgroundColor="#FFAEA5";
        document.getElementById("s1").style.display="none";
        document.getElementById("s2").style.display="block";
        document.getElementById("s3").style.display="none";
    }
    function Funkcja3(){
        document.getElementById("blok1").style.backgroundColor="#FFAEA5";
        document.getElementById("blok2").style.backgroundColor="#FFAEA5";
        document.getElementById("blok3").style.backgroundColor="MistyRose";
        document.getElementById("s1").style.display="none";
        document.getElementById("s2").style.display="none";
        document.getElementById("s3").style.display="block";
    }
</script>
</body>

</html>