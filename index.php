<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .app-title {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 2.8rem;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        
        .app-title i {
            margin-right: 15px;
            color: #fdbb2d;
        }
        
        .card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            min-height: 600px;
            display: flex;
            flex-direction: column;
        }
        
        .header {
            background: linear-gradient(to right, #1a2a6c, #b21f1f);
            color: white;
            padding: 25px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h2 {
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .user-status {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .auth-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background-color: #1a2a6c;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #152056;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-secondary {
            background-color: #fdbb2d;
            color: #333;
        }
        
        .btn-secondary:hover {
            background-color: #f5a800;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-danger {
            background-color: #b21f1f;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #8f1919;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .content {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .form-container {
            width: 100%;
            max-width: 500px;
            display: none;
        }
        
        .form-container.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-title {
            font-size: 2rem;
            color: #1a2a6c;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: #1a2a6c;
            outline: none;
        }
        
        .password-container {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 1.2rem;
        }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
            display: none;
        }
        
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }
        
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }
        
        .welcome-container {
            text-align: center;
            display: none;
        }
        
        .welcome-container.active {
            display: block;
            animation: fadeIn 0.8s ease;
        }
        
        .welcome-icon {
            font-size: 6rem;
            color: #1a2a6c;
            margin-bottom: 30px;
        }
        
        .welcome-message {
            font-size: 2.5rem;
            color: #1a2a6c;
            margin-bottom: 20px;
        }
        
        .user-info {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 30px;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            max-width: 600px;
        }
        
        .protected-content {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
            max-width: 800px;
            width: 100%;
        }
        
        .protected-content h3 {
            color: #1a2a6c;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }
        
        .protected-content p {
            line-height: 1.6;
            color: #444;
            margin-bottom: 15px;
        }
        
        .hash-info {
            background-color: #f0f2f5;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            font-family: monospace;
            font-size: 0.9rem;
            color: #333;
            word-break: break-all;
            max-width: 600px;
        }
        
        .hash-info h4 {
            margin-bottom: 10px;
            color: #1a2a6c;
        }
        
        footer {
            text-align: center;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
        
        .info-text {
            font-size: 0.9rem;
            color: #666;
            margin-top: 10px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .auth-buttons {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .content {
                padding: 25px;
            }
            
            .welcome-message {
                font-size: 2rem;
            }
            
            .welcome-icon {
                font-size: 4rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="app-title"><i class="fas fa-lock"></i> Secure Login System</h1>
        
        <div class="card">
            <div class="header">
                <h2>User Authentication Dashboard</h2>
                <div class="user-status">
                    <div class="auth-buttons">
                        <button id="signupBtn" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Sign Up
                        </button>
                        <button id="signinBtn" class="btn btn-secondary">
                            <i class="fas fa-sign-in-alt"></i> Sign In
                        </button>
                        <button id="signoutBtn" class="btn btn-danger" style="display: none;">
                            <i class="fas fa-sign-out-alt"></i> Sign Out
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <!-- Welcome message for authenticated users -->
                <div id="welcomeContainer" class="welcome-container">
                    <div class="welcome-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h2 class="welcome-message" id="welcomeMessage"></h2>
                    <div class="user-info" id="userInfo"></div>
                    
                    <div class="protected-content">
                        <h3><i class="fas fa-shield-alt"></i> Protected Content</h3>
                        <p>This content is only visible to authenticated users. You have successfully logged into the secure system.</p>
                        <p>Your password is securely hashed using SHA-256 algorithm before being stored. This ensures that even if the data is compromised, your actual password remains protected.</p>
                        <p>Try accessing this page without logging in - you won't be able to see this content!</p>
                    </div>
                    
                    <div class="hash-info">
                        <h4><i class="fas fa-code"></i> SHA-256 Hash Information</h4>
                        <p><strong>Original Password:</strong> <span id="originalPassword"></span></p>
                        <p><strong>Hashed Password (SHA-256):</strong> <span id="hashedPassword"></span></p>
                      <p class="info-text">Note: In a real application, this hash would be stored in a database instead of the plain password.</p>
                    </div>
                </div>  
                
                <!-- Sign Up Form -->
                <div id="signupForm" class="form-container">
                    <h2 class="form-title"><i class="fas fa-user-plus"></i> Create Account</h2>
                    <div id="signupMessage" class="message"></div>
                    
                    <form id="signupFormElement">
                        <div class="form-group">
                            <label for="signupName">Full Name</label>
                            <input type="text" id="signupName" class="form-control" placeholder="Enter your full name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="signupEmail">Email Address</label>
                            <input type="email" id="signupEmail" class="form-control" placeholder="Enter your email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="signupPassword">Password</label>
                            <div class="password-container">
                                <input type="password" id="signupPassword" class="form-control" placeholder="Create a password" required minlength="6">
                                <button type="button" class="password-toggle" id="toggleSignupPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password</label>
                            <div class="password-container">
                                <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm your password" required minlength="6">
                                <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-user-plus"></i> Sign Up
                        </button>
                    </form>
                    
                    <p class="info-text">Already have an account? <a href="#" id="switchToSignin">Sign in here</a></p>
                </div>
                
                <!-- Sign In Form -->
                <div id="signinForm" class="form-container">
                    <h2 class="form-title"><i class="fas fa-sign-in-alt"></i> Sign In</h2>
                    <div id="signinMessage" class="message"></div>
                    
                    <form id="signinFormElement">
                        <div class="form-group">
                            <label for="signinEmail">Email Address</label>
                            <input type="email" id="signinEmail" class="form-control" placeholder="Enter your email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="signinPassword">Password</label>
                            <div class="password-container">
                                <input type="password" id="signinPassword" class="form-control" placeholder="Enter your password" required>
                                <button type="button" class="password-toggle" id="toggleSigninPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-sign-in-alt"></i> Sign In
                        </button>
                    </form>
                    
                    <p class="info-text">Don't have an account? <a href="#" id="switchToSignup">Sign up here</a></p>
                </div>
            </div>
        </div>
        
      
    
    <script>
        // User data storage (in a real app, this would be on a server)
        const usersDB = JSON.parse(localStorage.getItem('usersDB')) || [];
        
        // Current user session
        let currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;
        
        // DOM elements
        const signupBtn = document.getElementById('signupBtn');
        const signinBtn = document.getElementById('signinBtn');
        const signoutBtn = document.getElementById('signoutBtn');
        const signupForm = document.getElementById('signupForm');
        const signinForm = document.getElementById('signinForm');
        const welcomeContainer = document.getElementById('welcomeContainer');
        const welcomeMessage = document.getElementById('welcomeMessage');
        const userInfo = document.getElementById('userInfo');
        const originalPassword = document.getElementById('originalPassword');
        const hashedPassword = document.getElementById('hashedPassword');
        
        // Initialize the UI based on authentication status
        function initUI() {
            if (currentUser) {
                // User is logged in
                showWelcomeScreen();
            } else {
                // User is not logged in, show sign in form
                showSigninForm();
            }
        }
        
        // Show the welcome screen for authenticated users
        function showWelcomeScreen() {
            signupForm.classList.remove('active');
            signinForm.classList.remove('active');
            welcomeContainer.classList.add('active');
            signoutBtn.style.display = 'flex';
            signupBtn.style.display = 'none';
            signinBtn.style.display = 'none';
            
            welcomeMessage.textContent = `Welcome back, ${currentUser.name}!`;
            userInfo.innerHTML = `
                <p><strong>Email:</strong> ${currentUser.email}</p>
                <p><strong>Account Created:</strong> ${new Date(currentUser.createdAt).toLocaleDateString()}</p>
            `;
            
            // Show the hashed password (for demonstration)
            originalPassword.textContent = '******** (hidden for security)';
            hashedPassword.textContent = currentUser.password; // This is the SHA-256 hash
        }
        
        // Show the sign up form
        function showSignupForm() {
            signupForm.classList.add('active');
            signinForm.classList.remove('active');
            welcomeContainer.classList.remove('active');
            signoutBtn.style.display = 'none';
            signupBtn.style.display = 'flex';
            signinBtn.style.display = 'flex';
            
            // Clear form messages
            document.getElementById('signupMessage').className = 'message';
        }
        
        // Show the sign in form
        function showSigninForm() {
            signupForm.classList.remove('active');
            signinForm.classList.add('active');
            welcomeContainer.classList.remove('active');
            signoutBtn.style.display = 'none';
            signupBtn.style.display = 'flex';
            signinBtn.style.display = 'flex';
            
            // Clear form messages
            document.getElementById('signinMessage').className = 'message';
        }
        
        // SHA-256 hashing function
        async function sha256(message) {
            // Convert the message to a Uint8Array
            const msgBuffer = new TextEncoder().encode(message);
            
            // Hash the message
            const hashBuffer = await crypto.subtle.digest('SHA-256', msgBuffer);
            
            // Convert the hash to a hex string
            const hashArray = Array.from(new Uint8Array(hashBuffer));
            const hashHex = hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
            
            return hashHex;
        }
        
        // Sign up function
        async function handleSignup(event) {
            event.preventDefault();
            
            const name = document.getElementById('signupName').value;
            const email = document.getElementById('signupEmail').value;
            const password = document.getElementById('signupPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const messageEl = document.getElementById('signupMessage');
            
            // Validate passwords match
            if (password !== confirmPassword) {
                messageEl.textContent = 'Passwords do not match!';
                messageEl.className = 'message error';
                return;
            }
            
            // Check if user already exists
            const existingUser = usersDB.find(user => user.email === email);
            if (existingUser) {
                messageEl.textContent = 'User with this email already exists!';
                messageEl.className = 'message error';
                return;
            }
            
            // Hash the password
            const hashedPasswordValue = await sha256(password);
            
            // Create user object
            const newUser = {
                id: Date.now().toString(),
                name: name,
                email: email,
                password: hashedPasswordValue, // Store only the hash
                createdAt: new Date().toISOString()
            };
            
            // Save to "database"
            usersDB.push(newUser);
            localStorage.setItem('usersDB', JSON.stringify(usersDB));
            
            // Log the user in automatically
            currentUser = newUser;
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
            
            // Show success message and redirect to welcome screen
            messageEl.textContent = 'Account created successfully!';
            messageEl.className = 'message success';
            
            // Clear form
            document.getElementById('signupFormElement').reset();
            
            // Show welcome screen after a brief delay
            setTimeout(() => {
                showWelcomeScreen();
            }, 1500);
        }
        
        // Sign in function
        async function handleSignin(event) {
            event.preventDefault();
            
            const email = document.getElementById('signinEmail').value;
            const password = document.getElementById('signinPassword').value;
            const messageEl = document.getElementById('signinMessage');
            
            // Hash the entered password
            const hashedPasswordValue = await sha256(password);
            
            // Find user in database
            const user = usersDB.find(user => user.email === email && user.password === hashedPasswordValue);
            
            if (user) {
                // Successful login
                currentUser = user;
                localStorage.setItem('currentUser', JSON.stringify(currentUser));
                
                // Show success message
                messageEl.textContent = 'Login successful! Redirecting...';
                messageEl.className = 'message success';
                
                // Clear form
                document.getElementById('signinFormElement').reset();
                
                // Show welcome screen after a brief delay
                setTimeout(() => {
                    showWelcomeScreen();
                }, 1000);
            } else {
                // Failed login
                messageEl.textContent = 'Invalid email or password!';
                messageEl.className = 'message error';
            }
        }
        
        // Sign out function
        function handleSignout() {
            currentUser = null;
            localStorage.removeItem('currentUser');
            showSigninForm();
        }
        
        // Toggle password visibility
        function setupPasswordToggles() {
            // Sign up password toggle
            document.getElementById('toggleSignupPassword').addEventListener('click', function() {
                const passwordInput = document.getElementById('signupPassword');
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.className = 'fas fa-eye-slash';
                } else {
                    passwordInput.type = 'password';
                    icon.className = 'fas fa-eye';
                }
            });
            
            // Confirm password toggle
            document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
                const passwordInput = document.getElementById('confirmPassword');
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.className = 'fas fa-eye-slash';
                } else {
                    passwordInput.type = 'password';
                    icon.className = 'fas fa-eye';
                }
            });
            
            // Sign in password toggle
            document.getElementById('toggleSigninPassword').addEventListener('click', function() {
                const passwordInput = document.getElementById('signinPassword');
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.className = 'fas fa-eye-slash';
                } else {
                    passwordInput.type = 'password';
                    icon.className = 'fas fa-eye';
                }
            });
        }
        
        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize UI
            initUI();
            
            // Setup password toggles
            setupPasswordToggles();
            
            // Button event listeners
            signupBtn.addEventListener('click', showSignupForm);
            signinBtn.addEventListener('click', showSigninForm);
            signoutBtn.addEventListener('click', handleSignout);
            
            // Form submission event listeners
            document.getElementById('signupFormElement').addEventListener('submit', handleSignup);
            document.getElementById('signinFormElement').addEventListener('submit', handleSignin);
            
            // Switch between forms
            document.getElementById('switchToSignin').addEventListener('click', function(e) {
                e.preventDefault();
                showSigninForm();
            });
            
            document.getElementById('switchToSignup').addEventListener('click', function(e) {
                e.preventDefault();
                showSignupForm();
            });
            
            // Display a demo account if no users exist
            if (usersDB.length === 0) {
                // Create a demo account
                sha256('demo123').then(hashedDemoPassword => {
                    const demoUser = {
                        id: 'demo123',
                        name: 'Demo User',
                        email: 'demo@example.com',
                        password: hashedDemoPassword,
                        createdAt: new Date().toISOString()
                    };
                    usersDB.push(demoUser);
                    localStorage.setItem('usersDB', JSON.stringify(usersDB));
                    
                    // Show info about demo account
                    const messageEl = document.getElementById('signinMessage');
                    messageEl.textContent = 'Demo account: demo@example.com / demo123';
                    messageEl.className = 'message success';
                });
            }
        });
    </script>
</body>
</html>