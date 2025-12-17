// ----------------------
// LOGIN
// ----------------------
// login.html orrian "Hasi" botoia sakatzean:
// 1) erabiltzailea + pasahitza irakurri
// 2) JSON bihurtuta PHP endpoint-era bidali
// 3) erantzuna "success" bada, hasiera.php-ra joan
document.getElementById("loginBotoia")?.addEventListener("click", () => {
    var username = document.getElementById("erabiltzailea").value;
    var password = document.getElementById("pasahitza").value;

    // Parametro-objektua sortzen dugu (gero JSONera bihurtzeko)
    const param = {
        erabiltzailea: username,
        pasahitza: password
    };

    fetch("php/login/index.php", {
        method: "POST",
        credentials: "include", // Saio-cookieak bidali eta gordetzeko
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ param: param })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = "hasiera.php";
        } else {
            alert("Erabiltzailea edo Pasahitza okerra da.");
        }
    })
    .catch(err => console.error(err));
});


// ----------------------
// ERREGISTROA
// ----------------------
// register.html orrian "Erregistratu" botoia sakatzean:
// antzeko prozesua egiten da (erabiltzaile berria sortzeko)
document.getElementById("registerbotoia")?.addEventListener("click", () => {
    var username = document.getElementById("erabBerria").value;
    var password = document.getElementById("pasBerria").value;

    const param = {
        erabiltzailea: username,
        pasahitza: password
    };

    fetch("php/register/index.php", {
        method: "POST",
        credentials: "include", // Saio-cookieak bidali eta gordetzeko
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ param: param })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.success) {
            window.location.href = "login.html";
        }
    })
    .catch(err => console.error(err));
});
