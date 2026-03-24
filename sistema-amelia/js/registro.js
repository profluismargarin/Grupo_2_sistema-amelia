
const form            = document.getElementById('registroForm');
const nombreInput     = document.getElementById('nombreInput');
const emailInput      = document.getElementById('emailInput');
const passInput       = document.getElementById('passInput');
const confirmPassInput= document.getElementById('confirmPassInput');
const generalMessage  = document.getElementById('generalMessage');
const submitBtn       = document.getElementById('submitBtn');

const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;


function setError(input, spanId, msg) {
    const span = document.getElementById(spanId);
    if (msg) {
        span.textContent = msg;
        input.classList.add('is-error');
        input.classList.remove('is-success');
    } else {
        span.textContent = '';
        input.classList.remove('is-error');
        input.classList.add('is-success');
    }
}

function showMessage(msg, tipo) {
    generalMessage.textContent = msg;
    generalMessage.className   = `msg-show msg-${tipo}`;
}

function clearMessage() {
    generalMessage.textContent = '';
    generalMessage.className   = '';
}

nombreInput.addEventListener('input', () => {
    setError(nombreInput, 'nombreError',
        nombreInput.value.trim().length < 3 ? 'Mínimo 3 caracteres' : '');
});

emailInput.addEventListener('input', () => {
    setError(emailInput, 'emailError',
        !emailRegex.test(emailInput.value) ? 'Correo inválido' : '');
});

passInput.addEventListener('input', () => {
    setError(passInput, 'passError',
        passInput.value.length < 6 ? 'Mínimo 6 caracteres' : '');
 
    if (confirmPassInput.value) {
        setError(confirmPassInput, 'confirmPassError',
            confirmPassInput.value !== passInput.value ? 'Las contraseñas no coinciden' : '');
    }
});

confirmPassInput.addEventListener('input', () => {
    setError(confirmPassInput, 'confirmPassError',
        confirmPassInput.value !== passInput.value ? 'Las contraseñas no coinciden' : '');
});

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearMessage();

   
    const esValido =
        nombreInput.value.trim().length >= 3 &&
        emailRegex.test(emailInput.value) &&
        passInput.value.length >= 6 &&
        confirmPassInput.value === passInput.value;

    if (!esValido) {
        showMessage('Por favor, corrige los errores del formulario.', 'error');
        return;
    }

 
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner"></span> Registrando...';


    const formData = new FormData();
    formData.append('nombre',   nombreInput.value.trim());
    formData.append('email',    emailInput.value.trim());
    formData.append('password', passInput.value);
    formData.append('confirm',  confirmPassInput.value);

    try {
        
        const response = await fetch('../includes/registro.php', {
            method: 'POST',   
            body:   formData  
        });

        const data = await response.json(); 

        if (data.exito) {
            showMessage(data.mensaje, 'success');
            setTimeout(() => { window.location.href = 'login.html'; }, 2000);
        } else {
            showMessage(data.mensaje, 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Registrarse';
        }

    } catch (error) {
        showMessage('Error de conexión. ¿Está corriendo el servidor?', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Registrarse';
    }
});
