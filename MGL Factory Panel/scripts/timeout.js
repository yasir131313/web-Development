// Set the timeout in milliseconds (e.g., 30 minutes)
const timeoutMilliseconds = 15 * 60 * 1000; // 30 minutes
const warningMilliseconds = 1 * 60 * 1000; // 2 minutes
// Function to redirect to logout page
function logout() {
    window.location.href = 'logout.php';
  }
  
  // Function to display the warning message using SweetAlert
  function displayWarning() {
    Swal.fire({
      icon: 'warning',
      title: 'Warning',
      text: 'You will be logged out in 2 minutes due to inactivity.',
      timer: warningMilliseconds,
      timerProgressBar: true,
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Continue Session'
    }).then((result) => {
      if (result.isDismissed) {
        // If the user clicks outside the alert to close it,
        // also reset the timeout and warning
        resetTimeout();
      } else if (result.dismiss === Swal.DismissReason.timer) {
        logout();
      }
    });
  }
  
  // Function to start the timeout and display warning
  function startTimeout() {
    logoutTimer = setTimeout(logout, timeoutMilliseconds);
    warningTimer = setTimeout(displayWarning, timeoutMilliseconds - warningMilliseconds);
  }
  
  // Function to reset the timeout and warning on user activity
  function resetTimeout() {
    clearTimeout(logoutTimer);
    clearTimeout(warningTimer);
    startTimeout();
  }
  
  // Start the timeout and warning on page load or user activity
  let logoutTimer, warningTimer;
  document.addEventListener('DOMContentLoaded', startTimeout);
  document.addEventListener('mousemove', resetTimeout);
  document.addEventListener('keypress', resetTimeout);