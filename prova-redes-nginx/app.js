/* app.js — ClienteBase */

// Confirmar exclusão
function confirmarDelete(nome) {
    return confirm(`⚠️ Tem certeza que deseja remover "${nome}"?\n\nEssa ação não pode ser desfeita.`);
}

// Filtro de busca na tabela
function filtrarTabela(termo) {
    const tabela = document.getElementById('tabelaClientes');
    if (!tabela) return;

    const rows = tabela.querySelectorAll('tbody tr');
    const t = termo.toLowerCase().trim();

    rows.forEach(row => {
        const texto = row.textContent.toLowerCase();
        row.style.display = texto.includes(t) ? '' : 'none';
    });

    // Atualizar contador de resultados visíveis
    const visíveis = [...rows].filter(r => r.style.display !== 'none').length;
    const badge = document.querySelector('.badge');
    if (badge) {
        badge.textContent = t ? `${visíveis}/${rows.length}` : rows.length;
    }
}

// Máscara de telefone
const telInput = document.getElementById('telefone');
if (telInput) {
    telInput.addEventListener('input', function () {
        let v = this.value.replace(/\D/g, '');
        if (v.length > 11) v = v.slice(0, 11);
        if (v.length <= 10) {
            v = v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
        } else {
            v = v.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
        }
        this.value = v;
    });
}

// Máscara de CPF
const cpfInput = document.getElementById('cpf');
if (cpfInput) {
    cpfInput.addEventListener('input', function () {
        let v = this.value.replace(/\D/g, '').slice(0, 11);
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        this.value = v;
    });
}

// Auto-fechar alertas após 5s
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity .5s, transform .5s';
        el.style.opacity = '0';
        el.style.transform = 'translateY(-10px)';
        setTimeout(() => el.remove(), 500);
    }, 5000);
});

// Scroll suave até o formulário ao clicar em Editar
const editar = new URLSearchParams(location.search).get('editar');
if (editar) {
    document.querySelector('.form-section')?.scrollIntoView({ behavior: 'smooth' });
}
