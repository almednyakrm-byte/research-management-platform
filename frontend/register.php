<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-slate-900 flex justify-center items-center">
    <div class="bg-indigo-500 p-10 rounded-lg shadow-lg">
        <h1 class="text-3xl text-white font-bold mb-4">Register</h1>
        <form id="register-form">
            <div class="mb-4">
                <label for="username" class="block text-white text-sm font-bold mb-2">Username</label>
                <input type="text" id="username" name="username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-lg shadow-sm border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                <span class="text-red-500 text-xs" id="username-error"></span>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-white text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" required class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-lg shadow-sm border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                <span class="text-red-500 text-xs" id="email-error"></span>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-white text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" required class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-lg shadow-sm border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                <span class="text-red-500 text-xs" id="password-error"></span>
            </div>
            <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Register</button>
        </form>
        <div id="register-message" class="text-white text-sm mt-4"></div>
    </div>

    <script>
        const registerForm = document.getElementById('register-form');
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Validation
            let valid = true;
            if (!username.match(/[A-Za-z\u0600-\u06FF0-9\s]+/)) {
                document.getElementById('username-error').innerText = 'Invalid username';
                valid = false;
            } else {
                document.getElementById('username-error').innerText = '';
            }
            if (!email.match(/[^@]+@[^@]+\.[^@]+/)) {
                document.getElementById('email-error').innerText = 'Invalid email';
                valid = false;
            } else {
                document.getElementById('email-error').innerText = '';
            }
            if (password.length < 8) {
                document.getElementById('password-error').innerText = 'Password must be at least 8 characters';
                valid = false;
            } else {
                document.getElementById('password-error').innerText = '';
            }

            if (valid) {
                const formData = new FormData();
                formData.append('username', username);
                formData.append('email', email);
                formData.append('password', password);

                fetch('../backend/auth.php?action=register', {
                    method: 'POST',
                    body: formData
                })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        document.getElementById('register-message').innerText = 'Registration successful';
                    } else {
                        document.getElementById('register-message').innerText = data.message;
                    }
                })
                .catch((error) => {
                    console.error(error);
                });
            }
        });
    </script>
</body>
</html>