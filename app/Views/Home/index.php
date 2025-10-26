<?=$this->extend("layouts/default")?>

<?=$this->section("title")?>Home - TaskApp<?=$this->endSection()?>

<?=$this->section("content")?>
<div class="simple-dashboard">
    
    <nav class="top-nav">
        <div class="nav-brand">TASKAPP</div>
        <div class="nav-links">
            <a href="/" class="nav-link active">HOME</a>
            <a href="/profile" class="nav-link">PROFILE</a>
            <a href="/tasks" class="nav-link">TASKS</a>
            <a href="/logout" class="nav-link">LOG OUT</a>
        </div>
    </nav>

    
    <div class="main-content">
        <div class="success-message">
            <h1>✅ Inicio de sesión exitoso</h1>
            <p>Bienvenido al sistema de gestión de tareas creada por el alumno Willian Lopez</p>
        </div>

        
        <div class="simple-actions">
            <a href="/profile" class="btn btn-profile">Mi Perfil</a>
            <a href="/tasks" class="btn btn-tasks">Mis Tareas</a>
        </div>
    </div>
</div>

<style>
.simple-dashboard {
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
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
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
    max-width: 500px;
    margin: 80px auto;
    padding: 20px;
    text-align: center;
}

.success-message {
    background: white;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(107, 70, 193, 0.15);
    border: 1px solid #e9d8fd;
    margin-bottom: 40px;
    position: relative;
}

.success-message::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #6b46c1, #9f7aea);
    border-radius: 15px 15px 0 0;
}

.success-message h1 {
    color: #6b46c1;
    margin-bottom: 15px;
    font-size: 1.8em;
}

.success-message p {
    color: #718096;
    margin: 0;
    font-size: 1.1em;
}

.simple-actions {
    display: flex;
    gap: 20px;
    justify-content: center;
}

.btn {
    padding: 14px 30px;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.btn-profile {
    background: linear-gradient(135deg, #6b46c1 0%, #805ad5 100%);
}

.btn-tasks {
    background: linear-gradient(135deg, #9f7aea 0%, #b794f4 100%);
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(107, 70, 193, 0.3);
}

.btn:active {
    transform: translateY(-1px);
}
</style>
<?=$this->endSection()?>