$(document).ready(function() {

    $('#registerForm').submit(function(e) {
        e.preventDefault();
        

        const username = $('#username').val();
        const email = $('#email').val();
        const password = $('#password').val();
        const confirmPassword = $('#confirmPassword').val();
        

        if (!/^[a-zA-Z0-9_]{3,20}$/.test(username)) {
            showMessage('Username must be 3-20 characters and contain only letters, numbers, and underscores', 'error');
            return;
        }
        

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showMessage('Please enter a valid email address', 'error');
            return;
        }
        

        if (password.length < 8) {
            showMessage('Password must be at least 8 characters long', 'error');
            return;
        }
        
        if (!/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password)) {
            showMessage('Password must include uppercase, lowercase, and numbers', 'error');
            return;
        }
        

        if (password !== confirmPassword) {
            showMessage('Passwords do not match!', 'error');
            return;
        }
        

        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            data: {
                username: username,
                email: email,
                password: password
            },
            success: function(response) {
                try {
                    const result = JSON.parse(response);
                    if (result.status === 'success') {
                        showMessage(result.message, 'success');
                        // Redirect to login page after 2 seconds
                        setTimeout(function() {
                            window.location.href = 'login.html';
                        }, 2000);
                    } else {
                        showMessage(result.message, 'error');
                    }
                } catch (e) {
                    showMessage('An error occurred. Please try again.', 'error');
                    console.error(e);
                }
            },
            error: function(xhr, status, error) {
                showMessage('Server error. Please try again later.', 'error');
                console.error(xhr.responseText);
            }
        });
    });
    

    function showMessage(message, type) {
        const messageDiv = $('#message');
        messageDiv.removeClass('success-message error-message');
        
        if (type === 'success') {
            messageDiv.addClass('success-message');
        } else {
            messageDiv.addClass('error-message');
        }
        
        messageDiv.html(message);
    }
}
)
;