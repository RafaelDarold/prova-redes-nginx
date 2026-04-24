<?php
require_once 'config.php';
require_once 'ClienteDAO.php';

$dao = new ClienteDAO($pdo);
$clientes = $dao->listarTodos();
$mensagem = '';
$tipo_msg = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'criar' || $acao === 'editar') {
        $dados = [
            'nome'     => trim($_POST['nome'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'telefone' => trim($_POST['telefone'] ?? ''),
            'cpf'      => trim($_POST['cpf'] ?? ''),
            'endereco' => trim($_POST['endereco'] ?? ''),
            'cidade'   => trim($_POST['cidade'] ?? ''),
            'estado'   => trim($_POST['estado'] ?? ''),
            'ativo'    => isset($_POST['ativo']) ? 1 : 0,
        ];

        if (empty($dados['nome']) || empty($dados['email'])) {
            $mensagem = 'Nome e e-mail são obrigatórios.';
            $tipo_msg = 'erro';
        } else {
            if ($acao === 'criar') {
                $dao->criar($dados);
                $mensagem = 'Cliente cadastrado com sucesso!';
            } else {
                $id = (int)($_POST['id'] ?? 0);
                $dao->atualizar($id, $dados);
                $mensagem = 'Cliente atualizado com sucesso!';
            }
            $tipo_msg = 'sucesso';
            $clientes = $dao->listarTodos();
        }
    } elseif ($acao === 'deletar') {
        $id = (int)($_POST['id'] ?? 0);
        $dao->deletar($id);
        $mensagem = 'Cliente removido com sucesso!';
        $tipo_msg = 'sucesso';
        $clientes = $dao->listarTodos();
    }
}

// Buscar cliente para edição
$cliente_editar = null;
if (isset($_GET['editar'])) {
    $cliente_editar = $dao->buscarPorId((int)$_GET['editar']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Clientes</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="header-inner">
        <div class="logo">
            <span class="logo-icon">◈</span>
            <span>ClienteBase</span>
        </div>
        <nav class="header-nav">
            <a href="index.php" class="nav-link active">Clientes</a>
        </nav>
    </div>
</header>

<main class="container">

    <?php if ($mensagem): ?>
    <div class="alert alert-<?= $tipo_msg ?>">
        <span><?= htmlspecialchars($mensagem) ?></span>
        <button onclick="this.parentElement.remove()">✕</button>
    </div>
    <?php endif; ?>

    <!-- FORMULÁRIO -->
    <section class="form-section">
        <div class="section-header">
            <h2><?= $cliente_editar ? 'Editar Cliente' : 'Novo Cliente' ?></h2>
            <?php if ($cliente_editar): ?>
            <a href="index.php" class="btn btn-ghost">← Cancelar</a>
            <?php endif; ?>
        </div>

        <form method="POST" class="form-grid" id="formCliente">
            <input type="hidden" name="acao" value="<?= $cliente_editar ? 'editar' : 'criar' ?>">
            <?php if ($cliente_editar): ?>
            <input type="hidden" name="id" value="<?= $cliente_editar['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="nome">Nome completo <span class="required">*</span></label>
                <input type="text" id="nome" name="nome" placeholder="Ex: Maria Silva"
                       value="<?= htmlspecialchars($cliente_editar['nome'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail <span class="required">*</span></label>
                <input type="email" id="email" name="email" placeholder="maria@email.com"
                       value="<?= htmlspecialchars($cliente_editar['email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" placeholder="(69) 99999-9999"
                       value="<?= htmlspecialchars($cliente_editar['telefone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00"
                       value="<?= htmlspecialchars($cliente_editar['cpf'] ?? '') ?>">
            </div>

            <div class="form-group form-group--full">
                <label for="endereco">Endereço</label>
                <input type="text" id="endereco" name="endereco" placeholder="Rua, número, bairro"
                       value="<?= htmlspecialchars($cliente_editar['endereco'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" placeholder="Porto Velho"
                       value="<?= htmlspecialchars($cliente_editar['cidade'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="">Selecione...</option>
                    <?php
                    $estados = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
                    foreach ($estados as $uf):
                        $sel = ($cliente_editar['estado'] ?? '') === $uf ? 'selected' : '';
                    ?>
                    <option value="<?= $uf ?>" <?= $sel ?>><?= $uf ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group form-group--toggle">
                <label class="toggle-label">
                    <input type="checkbox" name="ativo" id="ativo"
                           <?= ($cliente_editar['ativo'] ?? 1) ? 'checked' : '' ?>>
                    <span class="toggle-slider"></span>
                    <span>Cliente ativo</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $cliente_editar ? '💾 Salvar alterações' : '+ Cadastrar cliente' ?>
                </button>
            </div>
        </form>
    </section>

    <!-- TABELA DE CLIENTES -->
    <section class="table-section">
        <div class="section-header">
            <h2>Clientes cadastrados <span class="badge"><?= count($clientes) ?></span></h2>
            <div class="search-wrap">
                <input type="text" id="busca" placeholder="🔍 Buscar cliente..." oninput="filtrarTabela(this.value)">
            </div>
        </div>

        <?php if (empty($clientes)): ?>
        <div class="empty-state">
            <span class="empty-icon">◈</span>
            <p>Nenhum cliente cadastrado ainda.</p>
            <small>Use o formulário acima para adicionar o primeiro.</small>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table id="tabelaClientes">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Cidade/UF</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td class="td-id"><?= $c['id'] ?></td>
                        <td class="td-nome"><strong><?= htmlspecialchars($c['nome']) ?></strong></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td><?= htmlspecialchars($c['telefone'] ?? '—') ?></td>
                        <td><?= htmlspecialchars(($c['cidade'] ?? '') . ($c['estado'] ? '/' . $c['estado'] : '')) ?: '—' ?></td>
                        <td>
                            <span class="status <?= $c['ativo'] ? 'status--ativo' : 'status--inativo' ?>">
                                <?= $c['ativo'] ? 'Ativo' : 'Inativo' ?>
                            </span>
                        </td>
                        <td class="td-acoes">
                            <a href="index.php?editar=<?= $c['id'] ?>" class="btn-acao btn-acao--editar" title="Editar">✏️</a>
                            <form method="POST" style="display:inline" onsubmit="return confirmarDelete('<?= htmlspecialchars($c['nome']) ?>')">
                                <input type="hidden" name="acao" value="deletar">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button type="submit" class="btn-acao btn-acao--deletar" title="Remover">🗑️</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>

</main>

<footer class="footer">
    <p>ClienteBase &copy; <?= date('Y') ?> — Sistema CRUD de Clientes</p>
</footer>

<script src="app.js"></script>
</body>
</html>
