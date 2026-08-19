<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../public/css/dashboard.css">

    <title>Dashboard | Vault</title>
</head>

<body>

    <div class="dashboard">

        <!-- MENU LATERAL -->
        <aside class="sidebar">

            <div class="sidebar_logo">
                <h1>VAULT</h1>
            </div>

            <nav class="sidebar_nav">
                <ul>
                    <li>
                        <a href="#" class="active">
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            Histórico
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            Analytics
                        </a>
                    </li>
                </ul>
            </nav>

            <nav class="sidebar_bottom">
                <ul>
                    <li>
                        <a href="#">
                            Configurações
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            Central de ajuda
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            Sair
                        </a>
                    </li>
                </ul>
            </nav>

        </aside>


        <!-- CONTEÚDO PRINCIPAL -->
        <main class="main">

            <!-- CABEÇALHO -->
            <header class="header">

                <div class="header_title">
                    <span>Visão geral</span>
                    <h2>Dashboard</h2>
                </div>

                <div class="period">
                    <button type="button">Dia</button>
                    <button type="button">Mês</button>
                    <button type="button">Ano</button>
                </div>

            </header>


            <!-- CARDS -->
            <section class="cards">

                <!-- SALÁRIO -->
                <article class="card">

                    <div class="card_header">
                        <span>Total do salário</span>
                    </div>

                    <div class="card_content">
                        <h2>R$ 0,00</h2>
                    </div>

                    <div class="card_footer">
                        <span>Este mês</span>
                    </div>

                </article>


                <!-- GASTOS -->
                <article class="card">

                    <div class="card_header">
                        <span>Total gasto</span>
                    </div>

                    <div class="card_content">
                        <h2>R$ 0,00</h2>
                    </div>

                    <div class="card_footer">
                        <span>Este mês</span>
                    </div>

                </article>


                <!-- DÍVIDAS -->
                <article class="card">

                    <div class="card_header">
                        <span>Dívidas</span>
                    </div>

                    <div class="card_content">
                        <h2>R$ 0,00</h2>
                    </div>

                    <div class="card_footer">
                        <span>Pendente</span>
                    </div>

                </article>


                <!-- PRODUTOS -->
                <article class="card">

                    <div class="card_header">
                        <span>Produtos gastos</span>
                    </div>

                    <div class="card_content">
                        <h2>R$ 0,00</h2>
                    </div>

                    <div class="card_footer">
                        <span>Este mês</span>
                    </div>

                </article>

            </section>


            <!-- GRÁFICO -->
            <section class="chart">

                <div class="chart_header">

                    <div>
                        <span>Resumo financeiro</span>
                        <h2>Total</h2>
                    </div>

                </div>

                <div class="chart_content">
                    <!-- Gráfico será colocado aqui futuramente -->
                </div>

            </section>

        </main>

    </div>

</body>

</html>