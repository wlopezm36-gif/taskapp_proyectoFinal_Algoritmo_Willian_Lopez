<?=$this->extend("layouts/default")?>

<?=$this->section("title")?>Sesión Finalizada - TaskApp<?=$this->endSection()?>

<?=$this->section("content")?>
<div class="logout-container">
    <div class="goodbye-message">
        <h1>👋 Sesión finalizada</h1>
        <p>Has cerrado sesión exitosamente. ¡Vuelve pronto!</p>
       
        <div class="logout-actions">
            <a href="/login" class="btn btn-login">🔄 Iniciar Sesión Nuevamente</a>
            <a href="/" class="btn btn-home">🏠 Ir al Inicio</a>
        </div>
    </div>
</div>

<style>
.logout-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #f3e8ff 100%);
    padding: 20px;
}

.goodbye-message {
    background: white;
    padding: 50px 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(107, 70, 193, 0.2);
    text-align: center;
    border: 1px solid #e9d8fd;
    max-width: 500px;
    width: 100%;
}

.goodbye-message h1 {
    color: #6b46c1;
    margin-bottom: 20px;
    font-size: 2em;
}

.goodbye-message p {
    color: #718096;
    font-size: 1.1em;
    margin-bottom: 30px;
}

.logout-actions {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.btn {
    padding: 15px 25px;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
    text-align: center;
}

.btn-login {
    background: linear-gradient(135deg, #6b46c1 0%, #805ad5 100%);
}

.btn-home {
    background: linear-gradient(135deg, #9f7aea 0%, #b794f4 100%);
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(107, 70, 193, 0.3);
}
</style>
<?=$this->endSection()?>