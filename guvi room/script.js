$(function () {
  if (window.location.pathname.endsWith('profile.html')) {
    const token = localStorage.getItem('sessionToken');
    if (!token) window.location.href = 'index.html';
    else loadProfile(token);
  }

  $('#registerBtn').click(() => {
    const username = $('#registerUsername').val().trim();
    const email = $('#registerEmail').val().trim();
    const password = $('#registerPassword').val().trim();

    if (!username || !email || !password) {
      $('#registerMsg').text('Please fill all fields').css('color', 'red');
      return;
    }

    $.post('register.php', { username, email, password }, (res) => {
      if (res.success) {
        $('#registerMsg').text('Registration successful. Please login.').css('color', 'green');
        $('#registerForm')[0].reset();
      } else {
        $('#registerMsg').text(res.message).css('color', 'red');
      }
    }, 'json').fail(() => {
      $('#registerMsg').text('Registration failed. Try again.').css('color', 'red');
    });
  });

  $('#loginBtn').click(() => {
    const email = $('#loginEmail').val().trim();
    const password = $('#loginPassword').val().trim();

    if (!email || !password) {
      $('#loginMsg').text('Please fill all fields').css('color', 'red');
      return;
    }

    $.post('login.php', { email, password }, (res) => {
      if (res.success) {
        localStorage.setItem('sessionToken', res.sessionToken);
        window.location.href = 'profile.html';
      } else {
        $('#loginMsg').text(res.message).css('color', 'red');
      }
    }, 'json').fail(() => {
      $('#loginMsg').text('Login failed. Try again.').css('color', 'red');
    });
  });

  $('#updateProfileBtn').click(() => {
    const token = localStorage.getItem('sessionToken');
    const age = $('#profileAge').val();
    const dob = $('#profileDOB').val();
    const contact = $('#profileContact').val();

    $.post('profile.php', { sessionToken: token, action: 'update', age, dob, contact }, (res) => {
      $('#profileMsg').text(res.message).css('color', res.success ? 'green' : 'red');
    }, 'json').fail(() => {
      $('#profileMsg').text('Profile update failed').css('color', 'red');
    });
  });

  $('#logoutBtn').click(() => {
    const token = localStorage.getItem('sessionToken');
    if (token) {
      $.post('profile.php', { sessionToken: token, action: 'logout' }).always(() => {
        localStorage.removeItem('sessionToken');
        window.location.href = 'index.html';
      });
    } else {
      localStorage.removeItem('sessionToken');
      window.location.href = 'index.html';
    }
  });

  function loadProfile(token) {
    $.post('profile.php', { sessionToken: token, action: 'fetch' }, (res) => {
      if (res.success) {
        $('#profileUsername').val(res.data.username);
        $('#profileAge').val(res.data.age || '');
        $('#profileDOB').val(res.data.dob || '');
        $('#profileContact').val(res.data.contact || '');
      } else {
        alert('Session invalid or expired.');
        localStorage.removeItem('sessionToken');
        window.location.href = 'index.html';
      }
    }, 'json').fail(() => {
      alert('Failed to load profile.');
      localStorage.removeItem('sessionToken');
      window.location.href = 'index.html';
    });
  }
});
