<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Connexion</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Bootstrap Icons CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    /* Glassmorphism effect */
    .login-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      animation: fadeIn 0.6s ease-out;
    }
    /* Background animation */
    body {
      background: linear-gradient(45deg, #4b6cb7, #182848, #4b6cb7);
      background-size: 200% 200%;
      animation: gradientShift 15s ease infinite;
    }
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    /* Input focus effect */
    .form-control:focus {
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.3);
      border-color: #3b82f6;
    }
    /* Button hover effect */
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center">
  <div class="login-card rounded-2xl p-8 w-full max-w-md text-white">
    <h3 class="text-3xl font-bold text-center mb-6">Connexion</h3>

    <!-- Message d'erreur fictif (à afficher via JS si besoin) -->
    <!-- <div class="bg-red-500/20 text-red-200 text-center p-3 rounded-lg mb-4">Identifiants incorrects.</div> -->

    <form action="" method="POST">
      <div class="mb-4 relative">
        <i class="bi bi-person-fill absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-300"></i>
        <input 
          type="text" 
          name="sai_login" 
          class="form-control w-full pl-10 p-3 bg-white/10 border border-gray-300/30 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-all" 
          placeholder="Login" 
          required
        >
      </div>

      <div class="mb-6 relative">
        <i class="bi bi-lock-fill absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-300"></i>
        <input 
          type="password" 
          name="sai_mdp" 
          id="password" 
          class="form-control w-full pl-10 pr-10 p-3 bg-white/10 border border-gray-300/30 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-all" 
          placeholder="Mot de passe" 
          required
        >
        <i class="bi bi-eye-fill absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-300 cursor-pointer" id="togglePassword"></i>
      </div>

      <button 
        name="btn_connexion" 
        type="submit" 
        class="btn-primary w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700 transition-all duration-300 font-semibold"
      >
        Se connecter
      </button>
    </form>

    <div class="text-center mt-4">
      <p class="text-sm text-gray-300">Vous n'avez pas de compte ?</p>
      <a href="#" class="text-blue-400 hover:text-blue-300 font-medium transition-colors">Créer un compte</a>
    </div>
  </div>

  <script>
    // Password visibility toggle
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', () => {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      togglePassword.classList.toggle('bi-eye-fill');
      togglePassword.classList.toggle('bi-eye-slash-fill');
    });
  </script>
</body>
</html>