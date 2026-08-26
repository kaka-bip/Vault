<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="../public/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../public/css/style.css">
    <title>Dashboard | Vault</title>
</head>
<body>
    <nav class="navbar">
        <a href="">
            <strong>Vault</strong>
        </a>

        <ul class="navlink">
            <li>
                <a href="#" id="active" >
                    <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>
            </li>
                <li>
                    <a href="#">
                        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                        <span>Histórico</span>
                    </a>
                </li>
                <li>
                    <a href="">
                        <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                        <span>Analytics</span>
                    </a>
                </li>
                <li>
                    <a href="" class="nav-link">
                        <i class="fa-solid fa-gear" aria-hidden="true"></i>
                        <span>Configurações</span>
                    </a>
                </li>
        </ul>

        <div class="actions" style="display: flex;">
            <li>
                <a href="#" class="help_link" aria-label="Central de ajuda" title="Central de ajuda">
                <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
        </a>
    </li>

        <li>
            <a href="../views/login.php" class="logout_link">
                <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                <span>Sair</span>
            </a>
        </li>
        </div>
    </nav>

    <section class="cards">
        <div class="card renda">
            <h1>Renda</h1>
            <span>R$ 0,00</span>
        </div>

        <div class="card saldo">
            <h1>Saldo</h1>
            <span>R$ 0,00</span>
        </div>

        <div class="card gasto">
            <h1>Gastos</h1>
            <span>R$ 0,00</span>
        </div>

        <div class="card assinatura">
            <h1>Contas a pagar</h1>
            <div>
                <h2>Contas a pagar</h2>
                <p>Spotify <span>R$ 0,00</span></p>
                <p>Netflix <span>R$ 0,00</span></p>
                <p>Energia <span>R$ 0,00</span></p>

                <p>Total pedente: <span>R$ 0,00</span></p>
            </div>
        </div>

        <div class="card dividas">
            <h1>Dívidas</h1>
            <p>Produtos</p>
            <div class="dividas-card">
                <p>Notebook</p>
                <p>0/00 <span>Parcelas</span></p>
                <span>R$ 0,00</span>
                <p>0/00 <span>Parcelas</span></p>
                <span>R$ 0,00 restantes</span>
            </div>
        </div>

        <div class="card porcento">
            <h1>Gastos por categoria</h1>
            <p>Alimentação <span>00%</span></p>
            <p>Transporte <span>00%</span></p>
            <p>Lazer <span>00%</span></p>
            <p>Outros <span>00%</span></p>
        </div>

        <div class="card grafico">
            <h1>Movimentação</h1>
            <div></div>
        </div>
        
        <div class="card calendario">
            <h1>Calendário</h1>
        </div>
    </section>
</body>
</html>