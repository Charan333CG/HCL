$(document).ready(function() {

    if (!localStorage.getItem('user_token')) {
        window.location.href = 'login.html';
        return;
    }
    

    const username = localStorage.getItem('username');
    const email = localStorage.getItem('email');
    
    console.log("Profile page loaded with username:", username, "and email:", email);
    
    if (username) {
        $('#username').text(username);
    } else {
        $('#username').text('User');
    }
    
    if (email) {
        $('#email').text(email);
    } else {
        $('#email').text('No email available');
    }
    

    loadProfileData();
    

    $('#profileForm').submit(function(e) {
        e.preventDefault();
        

        const formData = {
            user_id: localStorage.getItem('user_id'),
            token: localStorage.getItem('user_token'),
            fullName: $('#fullName').val(),
            dob: $('#dob').val(),
            age: $('#age').val(),
            contact: $('#contact').val(),
            address: $('#address').val()
        };
        

        $.ajax({
            url: 'php/profile.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                try {
                    const result = JSON.parse(response);
                    if (result.status === 'success') {
                        showMessage(result.message, 'success');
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
    

    $('#logoutBtn').click(function() {

        $.ajax({
            url: 'php/logout.php',
            type: 'POST',
            data: {
                token: localStorage.getItem('user_token')
            },
            success: function(response) {

                localStorage.removeItem('user_token');
                localStorage.removeItem('user_id');
                localStorage.removeItem('username');
                localStorage.removeItem('email');
                

                window.location.href = 'login.html';
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);

                localStorage.clear();
                window.location.href = 'login.html';
            }
        });
    });
    

    function loadProfileData() {
        const token = localStorage.getItem('user_token');
        if (!token) {
            showMessage('Authentication token missing. Please login again.', 'error');
            setTimeout(() => { window.location.href = 'login.html'; }, 2000);
            return;
        }
        
        $.ajax({
            url: 'php/profile.php',
            type: 'GET',
            data: {
                user_id: localStorage.getItem('user_id'),
                token: token
            },
            success: function(response) {
                try {
                    const result = JSON.parse(response);
                    if (result.status === 'success') {
                        // Fill form with profile data
                        $('#fullName').val(result.data.fullName || '');
                        $('#dob').val(result.data.dob || '');
                        $('#age').val(result.data.age || '');
                        $('#contact').val(result.data.contact || '');
                        $('#address').val(result.data.address || '');
                    } else {
                        showMessage(result.message, 'error');
                    }
                } catch (e) {
                    showMessage('An error occurred while loading profile data.', 'error');
                    console.error(e);
                }
            },
            error: function(xhr, status, error) {
                showMessage('Server error. Please try again later.', 'error');
                console.error(xhr.responseText);
            }
        });
    }
    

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
});