<!-- register.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Register</h2>
            <form id="register-form">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-bold text-slate-900 mb-2">Username</label>
                    <input type="text" id="username" name="username" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="username-error" class="text-red-500 hidden"></div>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-bold text-slate-900 mb-2">Email</label>
                    <input type="email" id="email" name="email" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Email" required>
                    <div id="email-error" class="text-red-500 hidden"></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-bold text-slate-900 mb-2">Password</label>
                    <input type="password" id="password" name="password" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Password" required>
                    <div id="password-error" class="text-red-500 hidden"></div>
                </div>
                <button type="submit" class="w-full px-4 py-2 text-sm font-bold text-white bg-indigo-500 rounded-lg hover:bg-indigo-700 focus:ring-indigo-500 focus:border-indigo-500">Register</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#register-form').submit(function(e) {
                e.preventDefault();
                var username = $('#username').val();
                var email = $('#email').val();
                var password = $('#password').val();
                var errors = 0;

                if (!username.match(pattern)) {
                    $('#username-error').text('Invalid username').removeClass('hidden').addClass('block');
                    errors++;
                } else {
                    $('#username-error').text('').addClass('hidden').removeClass('block');
                }

                if (!email.match(/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)) {
                    $('#email-error').text('Invalid email').removeClass('hidden').addClass('block');
                    errors++;
                } else {
                    $('#email-error').text('').addClass('hidden').removeClass('block');
                }

                if (password.length < 8) {
                    $('#password-error').text('Password must be at least 8 characters').removeClass('hidden').addClass('block');
                    errors++;
                } else {
                    $('#password-error').text('').addClass('hidden').removeClass('block');
                }

                if (errors === 0) {
                    $.ajax({
                        type: 'POST',
                        url: '../backend/auth.php?action=register',
                        data: {
                            username: username,
                            email: email,
                            password: password
                        },
                        success: function(response) {
                            if (response === 'success') {
                                alert('Registration successful!');
                                window.location.href = '../login.php';
                            } else {
                                alert('Registration failed!');
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('Error: ' + error);
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>


Note: The `pattern="[A-Za-z\u0600-\u06FF0-9\s]+"` in the input fields is used to validate the username and password. This pattern allows only alphabets, numbers, and some special characters. You can adjust this pattern according to your requirements.

Also, the `email` input field uses a regular expression to validate the email address. This regular expression allows only valid email addresses.

The JavaScript code uses the jQuery library to handle the form submission and AJAX request. It checks for errors in the form fields and only sends the AJAX request if all fields are valid.