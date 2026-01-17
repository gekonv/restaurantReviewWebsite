document.getElementById("form_registrace").addEventListener("submit", function (event) {
   validate(event);
});
// validates form from registrace.php
function validate(event) {
    let valid = true;
    let pass = "";
    let nameInput = document.querySelector('input[name="name"]');
    if (nameInput.value.trim().length < 3) {
        valid = false;
        document.querySelector("#name-js").textContent = "Alespoň 3 znaky";
    } else {
        if(nameInput.value.trim().length > 20){
            valid = false;
            document.querySelector("#name-js").textContent = "Moc dlouhé";
        }
        document.querySelector("#name-js").textContent = "";
    }

    if(document.querySelector('input[name="password"]') != null){
        let passwordInput = document.querySelector('input[name="password"]');
        if (passwordInput.value.trim().length < 6) {
            valid = false;
            document.querySelector("#pass-js").textContent = "Alespoň 6 znaků";
        } else {
            document.querySelector("#pass-js").textContent = "";
            pass = passwordInput.value;
        }
    } else {
        let password = document.querySelector('input[name="pass"]');
        if(password.value.trim().length === 0){
            pass = password.value;
        } else if (password.value.trim().length < 6) {
            valid = false;
            document.querySelector("#pass-js").textContent = "Alespoň 6 znaků";
        } else {
            document.querySelector("#pass-js").textContent = "";
            pass = password.value;
        }
    }

    let password2Input = document.querySelector('input[name="password2"]');
    if (password2Input.value !== pass) {
        valid = false;
        document.querySelector("#pass2-js").textContent = "Hesla se neshodují";
    }else {
        document.querySelector("#pass2-js").textContent = "";
    }

    let emailInput = document.querySelector('input[name="email"]');
    if (emailInput.value.trim().length >= 1 && !emailInput.value.includes("@")) {
        valid = false;
        document.querySelector("#email-js").textContent = "Neplatný formát emailu";
    } else{
        document.querySelector("#email-js").textContent = "";
    }

    let foto = document.getElementById("foto");
    if(foto.files[0]){
        if (!foto.files[0].type.match('image/jpg|image/jpeg|image/png')) {
            valid = false;
            document.querySelector("#prof-js").textContent = "Pouze jpg, jpeg, png"
        }
        else if(foto.files[0].size >= 2000000){
            valid = false;
            document.querySelector("#prof-js").textContent = "Moc velký(max 2MB)"
        } else {
            document.querySelector("#prof-js").textContent = ""
        }
    } else {
        document.querySelector("#prof-js").textContent = ""
    }

    if (!valid) {
        event.preventDefault();
    }
}
