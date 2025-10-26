<?=$this->extend("layouts/default")?>

<?=$this->section("title")?>Mi Perfil - TaskApp<?=$this->endSection()?>

<?=$this->section("content")?>
<div class="profile-dashboard">
    <!-- Barra superior -->
    <nav class="top-nav">
        <div class="nav-brand">TASKAPP</div>
        <div class="nav-links">
            <a href="/" class="nav-link">HOME</a>
            <a href="/profile" class="nav-link active">PROFILE</a>
            <a href="/tasks" class="nav-link">TASKS</a>
            <a href="/logout" class="nav-link">LOG OUT</a>
        </div>
    </nav>

    <div class="main-content">
        <div class="profile-header">
            <h1>👤 Mi Perfil</h1>
            <p>Gestiona tu información personal</p>
        </div>

        <div class="profile-card">
            <div class="profile-info">
                <div class="info-group">
                    <label>Nombre de usuario:</label>
                    <span class="info-value"><?= user()->username ?? 'Usuario' ?></span>
                </div>
                <div class="info-group">
                    <label>Email:</label>
                    <span class="info-value"><?= user()->email ?? 'email@ejemplo.com' ?></span>
                </div>
                <div class="info-group">
                    <label>Miembro desde:</label>
                    <span class="info-value"><?= date('d/m/Y') ?></span>
                </div>
            </div>

            <div class="profile-actions">
                <a href="/profile/edit" class="btn btn-edit">✏️ Editar Perfil</a>
                <a href="/" class="btn btn-back">← Volver al Inicio</a>
            </div>
        </div>
    </div>
</div>

<style>
.profile-dashboard {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8f9fa 0%, #f3e8ff 100%);
}

.top-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: linear-gradient(135deg, #6b46c1 0%, #805ad5 100%);
    box-shadow: 0 2px 20px rgba(107, 70, 193, 0.3);
}

.nav-brand {
    font-weight: bold;
    font-size: 18px;
    color: white;
}

.nav-links {
    display: flex;
    gap: 25px;
}

.nav-link {
    text-decoration: none;
    color: rgba(255, 255, 255, 0.8);
    font-weight: 500;
    padding: 8px 0;
    border-bottom: 2px solid transparent;
    transition: all 0.3s;
}

.nav-link:hover,
.nav-link.active {
    color: white;
    border-bottom-color: white;
}

.main-content {
    max-width: 600px;
    margin: 50px auto;
    padding: 20px;
}

.profile-header {
    text-align: center;
    margin-bottom: 40px;
}

.profile-header h1 {
    color: #6b46c1;
    margin-bottom: 10px;
}

.profile-header p {
    color: #718096;
}

.profile-card {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(107, 70, 193, 0.15);
    border: 1px solid #e9d8fd;
}

.profile-info {
    margin-bottom: 30px;
}

.info-group {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
}

.info-group:last-child {
    border-bottom: none;
}

.info-group label {
    font-weight: 600;
    color: #2d3748;
}

.info-value {
    color: #6b46c1;
    font-weight: 500;
}

.profile-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn {
    padding: 12px 25px;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-edit {
    background: linear-gradient(135deg, #6b46c1 0%, #805ad5 100%);
}

.btn-back {
    background: linear-gradient(135deg, #9f7aea 0%, #b794f4 100%);
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(107, 70, 193, 0.3);
}
</style>
<?=$this->endSection()?>