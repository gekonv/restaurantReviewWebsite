document.querySelector("#userInput").addEventListener("keyup", function (event) {
    if (event.keyCode === 8) {
        var input = document.querySelector("#userInput").value;
        if (input === "") {
            clearResults();
            return;
        }
    }
    search();
});
//gives options to showResults function that match with search bar input
function search() {
    var input = document.querySelector("#userInput").value;
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            var results = JSON.parse(this.responseText);
            var ukaz = [];
            for (var i = 0; i < results.length; i++) {
                if(results[i].jmeno.toLowerCase().includes(input) || results[i].adresa.toLowerCase().includes(input)){
                    ukaz.push(results[i]);
                }
            }
            showResults(ukaz);
        }
    };

    request.open("GET", "json/restaurace.json");
    request.send();
}
//shows options in html
function showResults(ukaz) {
    var resContainer = document.getElementById("res");
    // smaze co tam bylo
    resContainer.innerHTML = "";
    ukaz = ukaz.slice(0, 5); //ukaze jen prvnich 5
    if (ukaz.length > 0) {
        for (var i = 0; i < ukaz.length; i++) {
            var resultLink = document.createElement("a");
            resultLink.href = "restaurace.php?id="+ukaz[i].id;
            resultLink.textContent = ukaz[i].jmeno + ", adresa: " + ukaz[i].adresa;
            resContainer.appendChild(resultLink);
        }
        resContainer.style.display = "block";
    } else {
        resContainer.style.display = "none";
    }
}

//deletes options if search bar is empty
function clearResults() {
    var resContainer = document.getElementById("res");
    resContainer.innerHTML = "";
    resContainer.style.display = "none";
}