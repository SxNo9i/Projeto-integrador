// app.js

const API_BASE_IBGE = 'https://servicodados.ibge.gov.br/api/v1/localidades';

// ========== CARREGAR ESTADOS E CIDADES ==========
const selectEstado = document.getElementById('estado');
const grupoCidade = document.getElementById('grupo-cidade');
const inputCidade = document.getElementById('cidade');
const listaCidades = document.getElementById('lista-cidades');
const loadingCidades = document.getElementById('cidade-loading');

async function carregarEstados() {
    try {
        const res = await fetch(`${API_BASE_IBGE}/estados?orderBy=nome`);
        const estados = await res.json();
        selectEstado.innerHTML = '<option value="" selected>Selecione um estado</option>';
        estados.forEach(uf => {
            const opt = document.createElement('option');
            opt.value = uf.sigla;
            opt.textContent = `${uf.nome} (${uf.sigla})`;
            selectEstado.appendChild(opt);
        });
    } catch (err) {
        selectEstado.innerHTML = '<option>Erro ao carregar estados</option>';
    }
}

async function carregarMunicipios(uf) {
    if (!uf) {
        grupoCidade.style.display = 'none';
        return;
    }
    grupoCidade.style.display = 'block';
    loadingCidades.style.display = 'block';
    inputCidade.value = '';
    listaCidades.innerHTML = '';

    try {
        const res = await fetch(`${API_BASE_IBGE}/estados/${uf}/municipios?orderBy=nome`);
        const municipios = await res.json();
        municipios.forEach(mun => {
            const opt = document.createElement('option');
            opt.value = mun.nome;
            listaCidades.appendChild(opt);
        });
    } catch (err) {
        listaCidades.innerHTML = '<option>Erro ao carregar cidades</option>';
    } finally {
        loadingCidades.style.display = 'none';
    }
}

selectEstado.addEventListener('change', () => carregarMunicipios(selectEstado.value));
carregarEstados();

// ========== BUSCA DE INSTRUTORES ==========
document.getElementById('busca-instrutor-form').addEventListener('submit', async e => {
    e.preventDefault();
    const estado = selectEstado.value.trim();
    const cidade = inputCidade.value.trim();

    if (!estado || !cidade) {
        alert('Selecione estado e cidade.');
        return;
    }

    const container = document.getElementById('lista-instrutores');
    container.innerHTML = '<div class="col-12 text-center py-5"><div class="spinner-border"></div><p>Buscando...</p></div>';

    try {
        const res = await fetch(`buscar_instrutores.php?estado=${encodeURIComponent(estado)}&cidade=${encodeURIComponent(cidade)}`);
        const data = await res.json();

        if (!data.success || !data.instrutores?.length) {
            container.innerHTML = '<p class="text-center text-muted py-5">Nenhum instrutor encontrado na região.</p>';
            return;
        }

        container.innerHTML = '';
        data.instrutores.forEach(instr => {
            const card = document.createElement('div');
            card.className = 'col-12 col-md-6 col-lg-4';
            card.innerHTML = `
                <div class="card shadow-sm h-100 instrutor-card" data-id="${instr.id}">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="${instr.foto_url || 'https://via.placeholder.com/80'}" 
                                 alt="${instr.nome_completo}" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;">
                            <div>
                                <h3 class="h6 mb-0">${instr.nome_completo}</h3>
                                <small class="text-muted">${instr.anos_experiencia} anos de experiência</small>
                            </div>
                        </div>
                        <hr>
                        <ul class="list-unstyled small">
                            <li><strong>Categoria:</strong> ${instr.categorias || 'Não informado'}</li>
                            <li><strong>Local:</strong> ${instr.cidade} - ${instr.estado_sigla}</li>
                            <li><strong>Preço:</strong> R$ ${Number(instr.preco_aula).toFixed(2)} / aula</li>
                        </ul>
                        <div class="mb-2">
                            ${gerarEstrelas(instr.avaliacao_media || 0)}
                            <small class="text-muted">(${Number(instr.avaliacao_media || 0).toFixed(1)} · ${instr.qtd_avaliacoes || 0} avaliações)</small>
                        </div>
                        <button class="btn btn-outline-primary btn-sm w-100 ver-perfil">Ver Perfil</button>
                    </div>
                </div>
            `;
            container.appendChild(card);
        });

        // Re-atribuir eventos aos botões "Ver Perfil"
        document.querySelectorAll('.ver-perfil').forEach(btn => {
            btn.addEventListener('click', abrirPerfil);
        });

    } catch (err) {
        container.innerHTML = '<p class="text-danger text-center py-5">Erro ao buscar instrutores.</p>';
    }
});

function gerarEstrelas(nota) {
    nota = Number(nota) || 0;
    let str = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= nota) str += '★';
        else if (i - 0.5 <= nota) str += '½';
        else str += '☆';
    }
    return str;
}

// ========== ABRIR PERFIL ==========
async function abrirPerfil(e) {
    const card = e.target.closest('.instrutor-card');
    const id = card.dataset.id;

    try {
        const res = await fetch(`perfil_instrutor.php?id=${id}`);
        const data = await res.json();

        if (!data.success) throw new Error(data.message);

        const p = data.perfil;

        document.getElementById('modal-nome').textContent = p.nome_completo;
        document.getElementById('modal-foto').src = p.foto_url || 'https://via.placeholder.com/120';
        document.getElementById('modal-experiencia').textContent = p.anos_experiencia + ' anos';
        document.getElementById('modal-categoria').textContent = p.categorias || 'Não informado';
        document.getElementById('modal-local').textContent = `${p.cidade} - ${p.estado_sigla}`;
        document.getElementById('modal-preco').textContent = `R$ ${Number(p.preco_aula).toFixed(2)} / aula`;
        document.getElementById('contratar-nome').textContent = p.nome_completo;
        document.getElementById('contratar-instrutor-id').value = id;
        document.getElementById('avaliacao-instrutor-id').value = id;

        // Avaliações
        const container = document.getElementById('lista-comentarios');
        container.innerHTML = '';
        if (p.avaliacoes?.length) {
            p.avaliacoes.forEach(av => {
                const div = document.createElement('div');
                div.className = 'border rounded p-3 mb-3';
                div.innerHTML = `
                    <div class="d-flex justify-content-between">
                        <strong>Anônimo</strong>
                        <small>${new Date(av.criado_em).toLocaleDateString('pt-BR')}</small>
                    </div>
                    <div class="text-warning">${gerarEstrelas(av.nota)}</div>
                    <p class="mb-0 small">${av.comentario}</p>
                `;
                container.appendChild(div);
            });
            const media = p.avaliacoes.reduce((s, a) => s + Number(a.nota), 0) / p.avaliacoes.length;
            document.getElementById('modal-avaliacao-media').textContent = gerarEstrelas(media) + ' ' + media.toFixed(1);
            document.getElementById('modal-qtd-avaliacoes').textContent = `(${media.toFixed(1)} · ${p.avaliacoes.length} avaliações)`;
        } else {
            container.innerHTML = '<p class="text-muted">Ainda não há avaliações.</p>';
            document.getElementById('modal-avaliacao-media').textContent = 'Sem avaliações';
            document.getElementById('modal-qtd-avaliacoes').textContent = '';
        }

        new bootstrap.Modal(document.getElementById('perfilInstrutor')).show();
    } catch (err) {
        alert('Erro ao carregar perfil: ' + err.message);
    }
}

// ========== ENVIAR AVALIAÇÃO ==========
document.getElementById('form-avaliacao').addEventListener('submit', async e => {
    e.preventDefault();
    const instrutorId = document.getElementById('avaliacao-instrutor-id').value;
    const nota = document.getElementById('nota').value;
    const comentario = document.getElementById('comentario').value.trim();

    if (!nota || !comentario) return alert('Preencha nota e comentário.');

    try {
        const res = await fetch('enviar_avaliacao.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ instrutor_id: instrutorId, nota, comentario })
        });
        const data = await res.json();

        if (data.success) {
            alert('Avaliação enviada com sucesso!');
            document.getElementById('form-avaliacao').reset();
            // Recarregar perfil para atualizar lista
            document.querySelector(`.instrutor-card[data-id="${instrutorId}"] .ver-perfil`).click();
        } else {
            alert(data.message || 'Erro ao enviar avaliação.');
        }
    } catch (err) {
        alert('Erro de conexão.');
    }
});

// ========== SOLICITAR CONTRATAÇÃO ==========
document.getElementById('btn-contratar').addEventListener('click', () => {
    bootstrap.Modal.getInstance(document.getElementById('perfilInstrutor')).hide();
    new bootstrap.Modal(document.getElementById('modalContratacao')).show();
});

document.getElementById('form-contratacao').addEventListener('submit', async e => {
    e.preventDefault();
    const data = {
        instrutor_id: document.getElementById('contratar-instrutor-id').value,
        categoria: document.getElementById('categoria').value,
        qtd_aulas: document.getElementById('qtd-aulas').value,
        endereco_aulas: document.getElementById('endereco-aulas').value,
        observacoes: document.getElementById('observacoes').value
    };

    try {
        const res = await fetch('solicitar_aula.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const resp = await res.json();

        if (resp.success) {
            alert('Solicitação enviada com sucesso!');
            bootstrap.Modal.getInstance(document.getElementById('modalContratacao')).hide();
            document.getElementById('form-contratacao').reset();
        } else {
            alert(resp.message || 'Erro ao enviar solicitação.');
        }
    } catch (err) {
        alert('Erro de conexão.');
    }
});

// ========== CADASTRO E LOGIN ==========
function setupToggle(btnLogin, btnCad, formLogin, formCad) {
    btnLogin.addEventListener('click', () => {
        btnLogin.classList.add('active');
        btnCad.classList.remove('active');
        formLogin.style.display = 'block';
        formCad.style.display = 'none';
    });
    btnCad.addEventListener('click', () => {
        btnCad.classList.add('active');
        btnLogin.classList.remove('active');
        formCad.style.display = 'block';
        formLogin.style.display = 'none';
    });
}

setupToggle(
    document.getElementById('loginUsuarioBtn'),
    document.getElementById('cadastroUsuarioBtn'),
    document.getElementById('loginUsuarioForm'),
    document.getElementById('cadastroUsuarioForm')
);

setupToggle(
    document.getElementById('loginInstrutorBtn'),
    document.getElementById('cadastroInstrutorBtn'),
    document.getElementById('loginInstrutorForm'),
    document.getElementById('cadastroInstrutorForm')
);

// Login Usuário
document.getElementById('loginUsuarioForm').addEventListener('submit', async e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);

    try {
        const res = await fetch('login_usuario.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const resp = await res.json();

        if (resp.success) {
            localStorage.setItem('logado', 'true');
            localStorage.setItem('tipo', 'usuario');
            localStorage.setItem('user_id', resp.user_id);
            alert('Login realizado!');
            bootstrap.Modal.getInstance(document.getElementById('cadastroModal')).hide();
            atualizarFooter();
        } else {
            alert(resp.message || 'Erro no login.');
        }
    } catch (err) {
        alert('Erro de conexão.');
    }
});

// Cadastro Usuário (similar para instrutor)
document.getElementById('cadastroUsuarioForm').addEventListener('submit', async e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);

    try {
        const res = await fetch('cadastro_usuario.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const resp = await res.json();

        if (resp.success) {
            alert(resp.message);
            document.getElementById('loginUsuarioBtn').click(); // volta pro login
        } else {
            alert(resp.message || 'Erro no cadastro.');
        }
    } catch (err) {
        alert('Erro de conexão.');
    }
});

// Login e Cadastro Instrutor (mesma lógica, só muda endpoint)
document.getElementById('loginInstrutorForm').addEventListener('submit', async e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);

    try {
        const res = await fetch('login_instrutor.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const resp = await res.json();

        if (resp.success) {
            localStorage.setItem('logado', 'true');
            localStorage.setItem('tipo', 'instrutor');
            localStorage.setItem('user_id', resp.user_id);
            alert('Login realizado!');
            bootstrap.Modal.getInstance(document.getElementById('cadastroModal')).hide();
            atualizarFooter();
        } else {
            alert(resp.message || 'Erro no login.');
        }
    } catch (err) {
        alert('Erro de conexão.');
    }
});

document.getElementById('cadastroInstrutorForm').addEventListener('submit', async e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    data.categorias = [...formData.getAll('categorias[]')]; // array

    try {
        const res = await fetch('cadastro_instrutor.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const resp = await res.json();

        if (resp.success) {
            alert(resp.message);
            document.getElementById('loginInstrutorBtn').click();
        } else {
            alert(resp.message || 'Erro no cadastro.');
        }
    } catch (err) {
        alert('Erro de conexão.');
    }
});

function atualizarFooter() {
    const tipo = localStorage.getItem('tipo');
    document.getElementById('instrutorBtn').disabled = (tipo !== 'instrutor');
}

atualizarFooter();

// Carregar busca inicial (opcional: todos instrutores ou últimos adicionados)
window.addEventListener('load', () => {
    // Pode chamar busca com valores default se quiser
});