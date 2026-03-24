
const form           = document.getElementById('loginForm');
const emailInput     = document.getElementById('emailInput');
const passwordInput  = document.getElementById('passwordInput');
const generalMessage = document.getElementById('generalMessage');
const submitBtn      = document.getElementById('submitBtn');

function showMessage(msg, tipo) {
    generalMessage.textContent = msg;
    generalMessage.className   = `msg-show msg-${tipo}`;
}

function clearMessage() {
    generalMessage.textContent = '';
    generalMessage.className   = '';
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearMessage();

    const email    = emailInput.value.trim();
    const password = passwordInput.value.trim();

    if (!email || !password) {
        showMessage('Por favor, completa todos los campos.', 'error');
        return;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner"></span> Verificando...';

    const formData = new FormData();
    formData.append('email',    email);
    formData.append('password', password);

    try {
      
        const response = await fetch('../includes/login.php', {
            method: 'POST',
            body:   formData
        });

        const data = await response.json();

        if (data.exito) {
            showMessage(`¡Bienvenido, ${data.nombre}! Redirigiendo...`, 'success');
           
            setTimeout(() => { window.location.href = 'dashboard.php'; }, 1200);
        } else {
            showMessage(data.mensaje, 'error');
            emailInput.classList.add('is-error');
            passwordInput.classList.add('is-error');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Entrar al Sistema';
        }

    } catch (error) {
        showMessage('Error de conexión. ¿Está corriendo el servidor?', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Entrar al Sistema';
    }
});


[emailInput, passwordInput].forEach(input => {
    input.addEventListener('input', () => {
        input.classList.remove('is-error');
        clearMessage();
    });
});
