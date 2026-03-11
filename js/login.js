document.querySelector('#loginUsuario form').addEventListener('submit', function (e) {
    e.preventDefault();

    const email = this.querySelector('input[type="email"]').value;
    const senha = this.querySelector('input[type="password"]').value;

    if (email && senha) {
        // Enviar dados para o PHP via AJAX
        fetch('login_usuario.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                email: email,
                senha: senha
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                localStorage.setItem('logado', 'true');
                localStorage.setItem('tipo', 'usuario');
                alert('Login de usuário realizado!');
                location.reload();
            } else {
                alert('Credenciais inválidas.');
            }
        });
    } else {
        alert('Preencha todos os campos.');
    }
});

// LOGIN INSTRUTOR
document.querySelector('#loginInstrutor form').addEventListener('submit', function (e) {
    e.preventDefault();

    const registro = this.querySelector('input').value;
    const senha = this.querySelector('input[type="password"]').value;

    if (registro && senha) {
        // Enviar dados para o PHP via AJAX
        fetch('login_instrutor.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                registro: registro,
                senha: senha
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                localStorage.setItem('logado', 'true');
                localStorage.setItem('tipo', 'instrutor');
                alert('Login de instrutor realizado!');
                location.reload();
            } else {
                alert('Credenciais inválidas.');
            }
        });
    } else {
        alert('Preencha todos os campos.');
    }
});