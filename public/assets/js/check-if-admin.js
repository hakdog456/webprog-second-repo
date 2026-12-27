// Page guard for admin screens. The old version checked a forgeable
// localStorage value; now the server is asked who the visitor is
// (../check-admin.php reads the PHP session, which clients cannot edit).

document.documentElement.style.display = 'none';

function checkIfAdmin() {
  fetch('../check-admin.php', { credentials: 'same-origin' })
    .then(r => r.json())
    .then(session => {
      if (session.loggedIn && session.isAdmin) {
        // Show page only if the SERVER says this is an admin
        document.documentElement.style.display = '';
      } else {
        showToast('Access Denied', "info");
        window.location.href = '../index.php';
      }
    })
    .catch(() => {
      showToast('Access Denied', "info");
      window.location.href = '../index.php';
    });
}

checkIfAdmin();
