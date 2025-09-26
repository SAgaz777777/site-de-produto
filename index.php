<?php include "conexao.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Autoestima & Vaidade Masculina</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <img src="img/logo.png" alt="Logo do site" class="logo-site">
        <h1>MafiaMerch</h1>
        <nav>
            <ul>
                <li><a href="#">Início</a></li>
                <li><a href="#descontos">Descontos</a></li>
                <li><a href="#feedbacks">Feedbacks</a></li>
                <li><a href="#produtos">Produtos</a></li>
                <li><a href="#">Contato</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <!-- Seção de Descontos -->
        <section id="descontos" class="descontos">
            <h2>Ofertas Especiais</h2>
            <div class="desconto-banner">
                <img src="img/mafia.jpg" alt="Promoção" class="desconto-img"/>
                <div>
                    <span class="desconto-porcentagem">-30%</span>
                    <h3>Essa semana promete</h3>
                    <p>Descontos exclusivos em produtos masculinos selecionados para elevar sua autoestima.</p>
                    <a href="#produtos" class="desconto-btn">Ver Produtos em Oferta</a>
                </div>
            </div>
            <ul class="descontos-lista">
                <li>
                    <img src="img/perfume-cold-revenge-thegodfather-01.jpg" alt="Perfume Masculino" class="desconto-produto-img"/>
                    <strong>Perfume Premium Masculino</strong> - de R$ 429,00 por <span class="preco-desconto">R$ 300,30</span>
                </li>
                <li>
                    <img src="img/Relógio Capo.png" alt="Relógio Social" class="desconto-produto-img"/>
                    <strong>Relógio Social</strong> - de R$ 799,00 por <span class="preco-desconto">R$ 559,30</span>
                </li>
                <li>
                    <img src="img/carteira.png" alt="Carteira Couro" class="desconto-produto-img"/>
                    <strong>Carteira de Couro</strong> - de R$ 199,00 por <span class="preco-desconto">R$ 139,30</span>
                </li>
            </ul>
        </section>

        <!-- Seção de Feedbacks -->
        <section id="feedbacks" class="feedbacks">
            <h2>O que dizem nossos clientes</h2>
            <div class="feedbacks-container">
                <div class="feedback">
                    <img src="https://randomuser.me/api/portraits/men/41.jpg" alt="Marco A." class="feedback-img">
                    <p class="feedback-text">"O perfume tem uma fixação incrível. Recomendo muito, sinto-me mais confiante no trabalho."</p>
                    <span class="feedback-author">— Marco A.</span>
                </div>
                <div class="feedback">
                    <img src="https://randomuser.me/api/portraits/men/35.jpg" alt="Rafael B." class="feedback-img">
                    <p class="feedback-text">"O relógio chegou perfeito e muito rápido! Excelente atendimento."</p>
                    <span class="feedback-author">— Rafael B.</span>
                </div>
                <div class="feedback">
                    <img src="https://randomuser.me/api/portraits/men/23.jpg" alt="Lucas P." class="feedback-img">
                    <p class="feedback-text">"A carteira é linda e de ótima qualidade. Adorei a experiência de compra."</p>
                    <span class="feedback-author">— Lucas P.</span>
                </div>
            </div>
        </section>

        <!-- Seção de Produtos -->
        <section id="produtos" class="produtos">
            <h2>Kits para HOMENS</h2>
            <article class="produto">
                <img src="img/Terno Don Corleone.png" alt="Terno Don Corleone">
                <h2>Terno Don Corleone</h2>
                <p>Elegância clássica inspirada nos grandes chefes da máfia. Corte impecável e presença marcante.</p>
                <span class="preco"><del>R$ 1.299,00</del> <span class="preco-desconto">R$ 950,00</span></span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/Relógio Capo.png" alt="Relógio Capo">
                <h2>Relógio Capo</h2>
                <p>O relógio preferido dos líderes. Sofisticação e poder em cada detalhe.</p>
                <span class="preco"><del>R$ 2.199,00</del> <span class="preco-desconto">R$ 1.759,00</span></span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/89c1b8c8-1626-47d5-bdcb-c14e4a81291f.png" alt="Carteira Siciliano">
                <h2>Carteira Siciliano</h2>
                <p>Estilo e discrição com couro legítimo, para homens de respeito.</p>
                <span class="preco"><del>R$ 499,00</del> <span class="preco-desconto">R$ 379,00</span></span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/sapato godfather.png" alt="Sapato Godfather">
                <h2>Sapato Godfather</h2>
                <p>Requinte nos mínimos detalhes para quem ocupa o topo da família.</p>
                <span class="preco">R$ 799,00</span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/gravata consigiere.png" alt="Gravata Consigliere">
                <h2>Gravata Consigliere</h2>
                <p>A gravata que transmite confiança e aconselhamento de alto nível.</p>
                <span class="preco">R$ 229,00</span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/oculos.png" alt="Óculos Don Vito">
                <h2>Óculos Don Vito</h2>
                <p>Para esconder as intenções e manter o estilo inabalável da máfia.</p>
                <span class="preco">R$ 349,00</span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/mochila.png" alt="Mochila Cosa Nostra">
                <h2>Mochila Cosa Nostra</h2>
                <p>Praticidade para o dia a dia de quem está sempre no comando.</p>
                <span class="preco">R$ 459,00</span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/barbeador.png" alt="Barbeador Al Capone">
                <h2>Barbeador Al Capone</h2>
                <p>Precisão e respeito até nos detalhes do visual do Don.</p>
                <span class="preco">R$ 299,00</span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/89c1b8c8-1626-47d5-bdcb-c14e4a81291f.png" alt="Camisa Palermo">
                <h2>Camisa Palermo</h2>
                <p>Charme e elegância para impressionar no conselho da família.</p>
                <span class="preco">R$ 159,00</span>
                <button>Comprar</button>
            </article>
            <article class="produto">
                <img src="img/kit.png" alt="Kit Barba Don Salvatore">
                <h2>Kit Barba Don Salvatore</h2>
                <p>Cuidados especiais para a barba de quem impõe respeito.</p>
                <span class="preco">R$ 219,00</span>
                <button>Comprar</button>
            </article>
        </section>
        <section id="contato" class="contato">
    <h2>Fale Conosco</h2>
    <div class="contato-container">
        <div class="contato-info">
            <strong>Email:</strong> contato@mafiashop.com.br<br>
            <strong>Telefone:</strong> (11) 99999-9999<br>
            <strong>WhatsApp:</strong> (11) 98888-8888<br>
            <strong>Endereço:</strong> Av. da Elegância, 777 - Centro, São Paulo/SP
        </div>
        <form class="contato-form" method="post" action="#">
            <label>Nome:</label>
            <input type="text" name="nome" required>
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Mensagem:</label>
            <textarea name="mensagem" required></textarea>
            <button type="submit">Enviar Mensagem</button>
        </form>
    </div>
</section>
    </main>
    <footer>
        <p>&copy; 2025 Autoestima & Vaidade Masculina</p>
    </footer>
</body>
</html>