$(document).ready(function() {

    if (localStorage.getItem('user_token')) {
        window.location.href = 'profile.html';
    }
    

    $('#loginForm').submit(function(e) {
        e.preventDefault();
        

        const email = $('#email').val();
        const password = $('#password').val();
        

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showMessage('Please enter a valid email address', 'error');
            return;
        }
        

        if (!password || password.length < 1) {
            showMessage('Please enter your password', 'error');
            return;
        }
        

        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            data: {
                email: email,
                password: password
            },
            success: function(response) {
                try {
                    const result = JSON.parse(response);
                    if (result.status === 'success') {

                        localStorage.setItem('user_token', result.data.token);
                        localStorage.setItem('user_id', result.data.user_id);
                        localStorage.setItem('username', result.data.username);
                        localStorage.setItem('email', result.data.email);
                        
                        showMessage(result.message, 'success');

                        setTimeout(function() {
                            window.location.href = 'profile.html';
                        }, 1000);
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

        function clearMessage() {
            messageDiv.removeClass('success-message error-message').html('');
        }

        function displayMessage(message, type) {
            clearMessage();
            messageDiv.addClass(type === 'success' ? 'success-message' : 'error-message').html(message);
        }

        // Clear any existing messages on page load
        clearMessage();
        
        messageDiv.html(message);
    }
});