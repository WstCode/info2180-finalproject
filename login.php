<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dolphin CRM - Login</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <header>
        <h2>🐬 Dolphin CRM</h2>
    </header>

    <main>
        <section class="login-container">

            <h1>Login</h1>

            <form id="login-form" method="POST">

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="Email address"
                       aria-label="Email address"
                       required>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Password"
                       aria-label="Password"
                       required>

                <button type="submit">Login</button>

                <div id="message" role="status"></div>

            </form>

        </section>
    </main>

    <footer>
        <p>Copyright &copy; 2026 Dolphin CRM</p>
    </footer>
    <script src="login.js"></script>
</body>
</html>
