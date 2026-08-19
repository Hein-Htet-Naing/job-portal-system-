  setTimeout(function() {
                  document.querySelectorAll('.alert-success, .alert-error').forEach(alert => {
                        alert.style.transition = 'opacity 0.5s';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                  });
            }, 5000);