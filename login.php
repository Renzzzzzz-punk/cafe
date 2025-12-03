<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
    <link rel="stylesheet" href="CSS/login.css" />
    <title>Login Page | Caged coder</title>
  </head>

  <body>
    <div class="container" id="container">
      <div class="form-container sign-up">
        <form>
          <h1>Registrate</h1>
          <div class="social-icons">
            <a href="#" class="icon"
              ><i class="fa-brands fa-google-plus-g"></i
            ></a>
            <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
            <a href="#" class="icon"
              ><i class="fa-brands fa-linkedin-in"></i
            ></a>
          </div>
          <span>o utiliza tu email para registrarte</span>
          <input type="text" placeholder="Name" />
          <input type="email" placeholder="Email" />
          <input type="password" placeholder="Password" />
          <button>Registrar</button>
        </form>
      </div>

      <div class="form-container sign-in">
        <!-- 🔹 INTEGRACIÓN AQUÍ -->
       <form action="config/validate.php" method="POST">
  <h1>Iniciar sesión</h1>
  <div class="social-icons">
    <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
    </div>
    <span>Completa tus datos</span>
    <input type="text" name="username" placeholder="username" required />
    <input type="password" name="password" placeholder="Password" required />
    <a href="#">¿Olvidó su contraseña?</a>
    <button type="submit">Iniciar</button>
    </form>
      </div>
      <div class="toggle-container">
        <div class="toggle">
          <div class="toggle-panel toggle-left">
            <h1>Bienvenido de nuevo!</h1>
            <p>Introduce tus datos personales para usar todas las funciones del sitio</p>
            <button class="hidden" id="login">Iniciar sesion</button>
          </div>
          <div class="toggle-panel toggle-right">
            <h1>Bienvenido amigo!</h1>
            <p>
              Regístrese con sus datos personales para utilizar todas las funciones del sitio
            </p>
            <button class="hidden" id="register">Registrate</button>
          </div>
        </div>
      </div>
    </div>

    <script src="JS/script.js"></script>
  </body>
</html>
