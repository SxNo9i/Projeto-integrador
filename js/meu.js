var paginacadastro = document.getElementById("paginacadastro");

if (paginacadastro) {


    // Código do cadastro
    var form = document.getElementById("meuformulario");
    var deucerto = document.getElementById("sucesso");
    var deuerro = document.getElementById("fracasso");

    form.addEventListener("submit", function (a) {
        a.preventDefault();

        var email = document.getElementById("exampleInputEmail1").value;
        var senha = document.getElementById("exampleInputPassword1").value;

        if (email && senha) {
            deucerto.innerHTML = `<div class="h1 text-center text-bg-success m-3">
                    Cadastro realizado com sucesso!
                </div>`;
            deuerro.innerHTML = "";
        } else {
            deuerro.innerHTML = `<div class="h1 text-center text-bg-danger m-3">
                    Cadastro nao realizado!
                </div>`;
            deucerto.innerHTML = "";
        }
    });
}

// Código do login
var paginalogin = document.getElementById("paginalogin");
if (paginalogin) {

    var logincorreto = "teste@gmail.com";
    var senhacorreta = "Bolao2025";

    var form = document.getElementById("meuformulario");
    var deucerto = document.getElementById("sucesso");
    var deuerro = document.getElementById("fracasso");

    form.addEventListener("submit", function (a) {
        a.preventDefault();

        var email = document.getElementById("exampleInputEmail1").value;
        var senha = document.getElementById("exampleInputPassword1").value;

        if (email == logincorreto && senha == senhacorreta) {
            deucerto.innerHTML = `<div class="h1 text-center text-bg-success m-3">
                    Login realizado com sucesso!
                </div>`;
            deuerro.innerHTML = "";
        } else {
            deuerro.innerHTML = `<div class="h1 text-center text-bg-danger m-3">
                    Login nao efetuado!
                </div>`;
            deucerto.innerHTML = "";
        }
    });
}
