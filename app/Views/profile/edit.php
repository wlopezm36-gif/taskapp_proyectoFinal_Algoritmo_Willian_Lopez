<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Editar Perfil - TaskApp<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="profile-dashboard">
    <!-- Barra superior -->
    <nav class="top-nav">
        <div class="nav-brand">TASKAPP</div>
        <div class="nav-links">
            <a href="/" class="nav-link">HOME</a>
            <a href="/profile" class="nav-link">PROFILE</a>
            <a href="/tasks" class="nav-link">TASKS</a>
            <a href="/logout" class="nav-link">LOG OUT</a>
        </div>
    </nav>

    <div class="main-content">
        <div class="profile-header">
            <h1>Editar Perfil</h1>
            <p>Actualiza tu información personal</p>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="profile-card">
            <form action="/profile/update" method="post">
                <?= csrf_field() ?>
               
                <div class="form-group">
                    <label for="username">Nombre de usuario:</label>
                    <input type="text"
                           id="username"
                           name="username"
                           value="<?= old('username', $user->username ?? '') ?>"
                           class="form-control"
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="<?= old('email', $user->email ?? '') ?>"
                           class="form-control"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Nueva Contraseña (dejar en blanco para no cambiar):</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="••••••••">
                    <small>Mínimo 8 caracteres</small>
                </div>

                <div class="form-group">
                    <label for="pass_confirm">Confirmar Nueva Contraseña:</label>
                    <input type="password"
                           id="pass_confirm"
                           name="pass_confirm"
                           class="form-control"
                           placeholder="••••••••">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Actualizar Perfil</button>
                    <a href="/profile" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.profile-dashboard {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.top-nav {
    background: rgba(255, 255, 255, 0.95);
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.nav-brand {
    font-weight: bold;
    font-size: 1.5rem;
    color: #764ba2;
}

.nav-links {
    display: flex;
    gap: 2rem;
}

.nav-link {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: #764ba2;
    color: white;
}

.main-content {
    padding: 2rem;
    max-width: 600px;
    margin: 0 auto;
}

.profile-header {
    text-align: center;
    color: white;
    margin-bottom: 2rem;
}

.profile-header h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
}

.profile-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #e1e1e1;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #764ba2;
}

.form-group small {
    color: #666;
    font-size: 0.875rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 2rem;
}

.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #764ba2;
    color: white;
}

.btn-primary:hover {
    background: #667eea;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
}
</style>

<?= $this->endSection() ?>