document.getElementById('loginForm').addEventListener('submit', async function (e) {

    e.preventDefault();

    const username = document.querySelector('#username').value
    const password = document.querySelector('#password').value

    const response = await fetch('http://localhost/universidades_back/api/login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            username: username,
            password_hash: password
        })
    })

    const data = await response.json()

    if (response.status == 401) {
        alert('Credenciales incorrectas')
        return
    }

    alert("Iniciastes sesion exitosamente")
    window.location.href = "universidades.html";

})