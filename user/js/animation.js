 // Password Toggle Functionality
        document.getElementById('passwordToggle').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });

        // Form Validation and Submission
        document.getElementById('loginButton').addEventListener('click', function() {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            if (!username || !password) {
                alert('Please fill in all fields');
                return;
            }
            
            // Add loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
            this.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                // Reset button
                this.innerHTML = '<span>Sign In</span><i class="fas fa-arrow-right button-icon"></i>';
                this.disabled = false;
                
                // Here you would typically handle the login response
                console.log('Login attempted with:', { username, password });
            }, 2000);
        });

        // Enhanced input interactions
        document.querySelectorAll('.input-field').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Social login handlers
        document.querySelectorAll('.social-button').forEach(button => {
            button.addEventListener('click', function() {
                const platform = this.classList.contains('google') ? 'Google' : 'Microsoft';
                alert(`${platform} login would be implemented here`);
            });
        });

         // Set current date
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('en-US', options);
            const parts = dateString.split(', ');
            
            document.querySelector('.date-display .day').textContent = parts[0];
            document.querySelector('.date-display .date').textContent = `${parts[1]}, ${parts[2]}`;
            
            // Add hover effects to cards
            const cards = document.querySelectorAll('.stat-card, .result-card, .link-card, .datesheet-item');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });