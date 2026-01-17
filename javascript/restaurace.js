document.getElementById("form_nova").addEventListener("submit",function (event) {
   validate(event);
});
//validates form from novaRestaurace.php
function validate(event){
    let valid = true;
    let jmeno = document.querySelector("#name");
    if(jmeno.value.length < 1){
        valid = false;
        document.querySelector("#name-js").textContent = "Moc krátké";
    } else if(jmeno.value.length > 20){
        valid = false;
        document.querySelector("#name-js").textContent = "Moc dlouhé";
    } else {
        document.querySelector("#name-js").textContent = "";
    }
    //this accepts just word space and number or multiple words space and number
    let adresa = document.querySelector("#adres");
    const pattern = /^(\w+\s\d+|\w+\s\w+\s\d+)$;
    if(!pattern.test(adresa.value)){
        valid = false;
        document.querySelector("#adres-js").textContent = "Nevalidní adresaa"
    }

    let web = document.querySelector("#web");
    if(web.value !== "" || web.value != null){
        if(!web.value.includes(".com") || !web.value.includes(".cz")){
            valid = false;
            document.querySelector("#web-js").textContent = "Musí mít .com nebo .cz"
        } else {
            document.querySelector("#web-js").textContent = ""
        }
    } else{
        document.querySelector("#web-js").textContent = ""
    }

    let tel = document.getElementById("tel");
    if(tel.value !== "" || tel.value != null){
        var numbers = /^[0-9 ]+$/;
        if(!tel.value.match(numbers)) {
            document.querySelector("#tel-js").textContent = "Pouze čísla"
            valid = false;
        }
    } else {
        document.querySelector("#tel-js").textContent = ""
    }

    let foto = document.getElementById("foto");
    if(foto.files[0]){
        if (!foto.files[0].type.match('image/jpg|image/jpeg|image/png')) {
            valid = false;
            document.querySelector("#foto-js").textContent = "Pouze jpg, jpeg, png"
        }
        else if(foto.files[0].size >= 2000000){
            valid = false;
            document.querySelector("#foto-js").textContent = "Moc velký(max 2MB)"
        } else {
            document.querySelector("#foto-js").textContent = ""
        }
    } else {
        document.querySelector("#foto-js").textContent = ""
    }
    if (!valid) {
        event.preventDefault();
    }
}