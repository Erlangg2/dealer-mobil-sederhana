<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Register - Sistem Manajemen Dealer Mobil</title>
    <link rel="stylesheet" href="../assets/css/register.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="register-container">
        <div class="register-card">
            <h2>Buat Akun</h2>
            <p class="subtitle">Isi data berikut untuk membuat akun !</p>

            <form action="process_register.php" method="POST" class="register-form">
                <div class="input-group">
                    <input type="text" name="name" required>
                    <label>Nama Lengkap</label>
                </div>

                <div class="input-group">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>

                <div class="input-group">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>

                <button type="submit" class="btn-register">Register</button>
            </form>

            <p class="login-text">
                Sudah punya akun ? <a href="login.php">Login di sini !</a>
            </p>
        </div>
    </div>
</body>

</html>