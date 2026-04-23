async function postJson(url, data){
  const res = await fetch(url, {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(data || {})
  });
  return await res.json();
}

const loginForm = document.getElementById('loginForm');
if (loginForm) {
  loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = new FormData(loginForm);
    const payload = Object.fromEntries(form.entries());
    const out = document.getElementById('output');
    const data = await postJson('../api/auth.php?action=login', payload);
    out.textContent = JSON.stringify(data, null, 2);
  });
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
  registerForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = new FormData(registerForm);
    const payload = Object.fromEntries(form.entries());
    const out = document.getElementById('output');
    const data = await postJson('../api/auth.php?action=register', payload);
    out.textContent = JSON.stringify(data, null, 2);
  });
}
