<?php
session_start();
include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'] ?? null;
$slides = [];

if ($usuario_id) {
    $stmt = $conn->prepare("SELECT * FROM slides_usuarios WHERE usuario_id = ? ORDER BY ordem ASC");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
      $slides[] = $row;
    }
} else {
    $result = $conn->query("SELECT * FROM slides_usuarios ORDER BY ordem ASC");
    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $slides[] = $row;
      }
    }
}
?>


<?php include 'header.php'; ?>
<div class="pt-20"></div> <!-- espaçamento para o header fixo -->

<section class="relative w-full h-[50vh] md:h-[100vh] overflow-hidden">
  <!-- Slides -->
  <div class="absolute inset-0">
    <!-- Slide 1 -->
    <div class="slide absolute inset-0 w-full h-full opacity-100 transition-opacity duration-1000">
      <img src="img/background/IMG_4260.png" 
           alt="Formação de Professores" 
           class="w-full h-full object-cover object-top" />
      <div class="absolute inset-0 bg-black/40"></div>
      <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
        <h1 class="text-3xl md:text-6xl font-light text-white drop-shadow-md">
          <span class="font-semibold">Fortalecendo</span> a Educação Pública
        </h1>
        <p class="mt-4 text-base md:text-xl text-gray-200 max-w-2xl">
          Parcerias sólidas para garantir qualidade e acesso ao ensino para todos.
        </p>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000">
      <img src="uploads/slides/wallpaper3.jpeg" 
           alt="Apoio às Escolas" 
           class="w-full h-full object-cover object-center" />
      <div class="absolute inset-0 bg-black/40"></div>
      <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
        <h1 class="text-3xl md:text-6xl font-light text-white drop-shadow-md">
          <span class="font-semibold">Capacitando</span> Educadores
        </h1>
        <p class="mt-4 text-base md:text-xl text-gray-200 max-w-2xl">
          Investindo na formação de professores para transformar realidades e comunidades.
        </p>
      </div>
    </div>

    <!-- Slide 3 -->
<div class="slide absolute inset-0 w-full h-full opacity-0 transition-opacity duration-1000">
  <img src="uploads/slides/wallpaper2.jpg" 
       alt="Inovação no Ensino" 
       class="w-full h-full object-cover object-center" />
  <div class="absolute inset-0 bg-black/40"></div>
  <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
    <h1 class="text-3xl md:text-6xl font-light text-white drop-shadow-md">
      <span class="font-semibold">Inovando</span> o Aprendizado
    </h1>
    <p class="mt-4 text-base md:text-xl text-gray-200 max-w-2xl">
      Tecnologia e metodologias modernas para um ensino mais inclusivo e eficaz.
    </p>
  </div>
</div>

  </div>

  <!-- Navegação por bolinhas -->
  <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-3 z-20">
    <button class="dot w-3 h-3 rounded-full bg-white/70 hover:bg-white transition ring-2 ring-white/50"></button>
    <button class="dot w-3 h-3 rounded-full bg-white/40 hover:bg-white transition ring-2 ring-white/30"></button>
    <button class="dot w-3 h-3 rounded-full bg-white/40 hover:bg-white transition ring-2 ring-white/30"></button>
  </div>
</section>

<script>
  const slides = document.querySelectorAll(".slide");
  const dots = document.querySelectorAll(".dot");
  let current = 0;
  let slideInterval;

  function showSlide(index) {
    slides[current].classList.remove("opacity-100");
    slides[current].classList.add("opacity-0");
    dots[current].classList.remove("bg-white");
    dots[current].classList.add("bg-white/40");

    current = index;

    slides[current].classList.remove("opacity-0");
    slides[current].classList.add("opacity-100");
    dots[current].classList.remove("bg-white/40");
    dots[current].classList.add("bg-white");
  }

  function nextSlide() {
    let next = (current + 1) % slides.length;
    showSlide(next);
  }

  dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
      showSlide(index);
      resetInterval();
    });
  });

  function resetInterval() {
    clearInterval(slideInterval);
    slideInterval = setInterval(nextSlide, 6000);
  }

  slideInterval = setInterval(nextSlide, 6000);
</script>



<!-- Fonte moderna -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<section class="w-full bg-white dark:bg-gray-900 py-20 relative overflow-hidden transition-colors duration-500">
  <div class="max-w-6xl mx-auto px-6">
    
    <!-- Título -->
    <h2 class="text-center text-3xl md:text-4xl font-light mb-16">
      <span class="font-bold text-orange-400 dark:text-orange-400">NOSSO</span> IMPACTO EDUCACIONAL
    </h2>

    <!-- Grid de Impactos -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
      
      <!-- Item 1 -->
      <div class="group bg-gray-100 dark:bg-orange-500 text-gray-900 dark:text-white shadow-md rounded-2xl p-8 hover:shadow-xl transition duration-300 flex flex-col items-center">
        <img src="uploads/outras/alunos.png" class="w-20 h-20 object-contain mb-6" alt="Alunos">
        <h3 class="text-2xl font-bold">
          <span class="counter" data-target="5000">0</span> estudantes
        </h3>
        <p class="mt-3 text-gray-600 dark:text-gray-100 text-sm md:text-base">
          beneficiados com nossos programas educacionais em 2024
        </p>
      </div>

      <!-- Item 2 -->
      <div class="group bg-gray-100 dark:bg-orange-500 text-gray-900 dark:text-white shadow-md rounded-2xl p-8 hover:shadow-xl transition duration-300 flex flex-col items-center">
        <img src="uploads/outras/professores.png" class="w-20 h-20 object-contain mb-6" alt="Professores">
        <h3 class="text-2xl font-bold">
          <span class="counter" data-target="500">0</span> professores
        </h3>
        <p class="mt-3 text-gray-600 dark:text-gray-100 text-sm md:text-base">
          capacitados em metodologias inovadoras de ensino
        </p>
      </div>

      <!-- Item 3 -->
      <div class="group bg-gray-100 dark:bg-orange-500 text-gray-900 dark:text-white shadow-md rounded-2xl p-8 hover:shadow-xl transition duration-300 flex flex-col items-center">
        <img src="uploads/outras/escolas.png" class="w-20 h-20 object-contain mb-6" alt="Escolas">
        <h3 class="text-2xl font-bold">
          <span class="counter" data-target="40">0</span> escolas
        </h3>
        <p class="mt-3 text-gray-600 dark:text-gray-100 text-sm md:text-base">
          apoiadas com recursos e infraestrutura tecnológica
        </p>
      </div>

    </div>
  </div>
</section>

<script>
  const counters = document.querySelectorAll('.counter');
  const speed = 50;

  const animateCounters = () => {
    counters.forEach(counter => {
      const target = +counter.getAttribute('data-target');
      let count = 0;
      const increment = Math.max(1, Math.ceil(target / speed));

      const interval = setInterval(() => {
        count += increment;
        if (count >= target) {
          counter.innerText = target.toLocaleString('pt-BR');
          clearInterval(interval);
        } else {
          counter.innerText = count.toLocaleString('pt-BR');
        }
      }, 30);
    });
  };

  const section = document.querySelector('section');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounters();
        observer.disconnect();
      }
    });
  }, { threshold: 0.4 });

  observer.observe(section);
</script>






<section class="max-w-6xl mx-auto px-6 py-16 font-['Inter'] text-gray-900 dark:text-gray-100 space-y-12">

  <!-- Texto introdutório -->
  <div class="space-y-4 text-center md:text-left" id="tecnologia">
<h2 class="text-3xl md:text-4xl font-bold mb-2">
  Transparência é o nosso <span class="text-orange-400 dark:text-orange-400">modelo de gestão</span>
</h2>

    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
      Realizar uma gestão de serviços de saúde pública com transparência e ética é prioridade em nossas gestões.
      Levamos a sério o profissionalismo e compromisso com a população, buscando sempre melhorar e oferecer uma saúde de qualidade.
    </p>
    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
      O Instituto Sollus Ocidental leva toda sua capacidade, experiência, metodologia e soluções às unidades hospitalares onde atua. Com transparência e responsabilidade,
      fortalecemos nossas parcerias, qualificando continuamente os serviços prestados à população.
    </p>
  </div>

  <!-- Boxes de destaques -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
    
    <div class="bg-gray-200 dark:bg-orange-500 text-gray-900 dark:text-white rounded-xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300">
      <h3 class="font-semibold text-lg mb-3">Gestão e Desenvolvimento</h3>
      <p class="text-sm leading-relaxed">
        Administração integral de estabelecimentos de saúde, em parceria com o poder público, respondendo pelo gerenciamento dos recursos físicos, técnicos, financeiros e pessoais das unidades hospitalares, visando prestar serviços de qualidade para a população.
      </p>
    </div>

    <div class="bg-gray-200 dark:bg-orange-500 text-gray-900 dark:text-white rounded-xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300">
      <h3 class="font-semibold text-lg mb-3">Ensino e Pesquisa</h3>
      <p class="text-sm leading-relaxed">
        Desenvolvimento de práticas, tecnologias e conhecimentos que promovam a capacitação de equipes em processos educacionais na saúde como ferramenta para a qualificação dos serviços prestados, servindo de apoio ao trabalho nas unidades de saúde administradas.
      </p>
    </div>

    <div class="bg-gray-200 dark:bg-orange-500 text-gray-900 dark:text-white rounded-xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300">
      <h3 class="font-semibold text-lg mb-3">Assistência à Saúde</h3>
      <p class="text-sm leading-relaxed">
        Oferta de serviços diferenciados reconhecidos nos quesitos de boas práticas na atenção e na assistência à saúde, podendo atuar na assessoria, no gerenciamento ou na execução de projetos e serviços para unidades de saúde.
      </p>
    </div>

  </div>
</section>


<!-- Importar Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">



<script>
  document.addEventListener("DOMContentLoaded", () => {
    lucide.createIcons();
  });
</script>
<!-- Section: Projetos Educação -->
<section id="projetos-educacao" 
         class="relative bg-gradient-to-b from-blue-50 to-white dark:from-gray-900 dark:to-gray-800 py-24 px-6 transition-colors duration-500">
  <div class="max-w-7xl mx-auto text-center">
    
    <!-- Título -->
    <h2 class="text-4xl md:text-5xl font-extrabold text-orange-400 dark:text-orange-400 mb-6 flex justify-center items-center gap-4">
      <i data-lucide="graduation-cap" class="w-12 h-12 text-orange-300 dark:text-orange-300"></i>
      Nossos Projetos Educacionais
    </h2>
    <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto mb-20 text-lg md:text-xl leading-relaxed">
      Promovemos capacitação docente, inclusão digital e fortalecimento de escolas públicas,
      transformando a vida de milhares de alunos e comunidades.
    </p>

    <!-- Grid de Cards -->
    <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
      
      <!-- Card 1 -->
      <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 p-10 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
        <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-300 text-white group-hover:scale-110 transition-transform duration-300">
          <i data-lucide="book-open" class="w-10 h-10"></i>
        </div>
        <h3 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Capacitação de Professores</h3>
        <p class="text-gray-600 dark:text-gray-300 text-base leading-relaxed">
          Programas contínuos de formação para educadores, com metodologias inovadoras e uso de tecnologia educacional.
        </p>
      </div>

      <!-- Card 2 -->
      <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 p-10 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-green-400/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
        <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-green-400 to-green-200 text-white group-hover:scale-110 transition-transform duration-300">
          <i data-lucide="laptop" class="w-10 h-10"></i>
        </div>
        <h3 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Inclusão Digital</h3>
        <p class="text-gray-600 dark:text-gray-300 text-base leading-relaxed">
          Democratizamos o acesso à tecnologia em escolas públicas, preparando os alunos para um mundo digital e inovador.
        </p>
      </div>

      <!-- Card 3 -->
      <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 p-10 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
        <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-purple-500 to-purple-300 text-white group-hover:scale-110 transition-transform duration-300">
          <i data-lucide="users" class="w-10 h-10"></i>
        </div>
        <h3 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Fortalecimento Escolar</h3>
        <p class="text-gray-600 dark:text-gray-300 text-base leading-relaxed">
          Apoio à gestão e processos pedagógicos, fortalecendo estruturas escolares e ampliando a qualidade do aprendizado.
        </p>
      </div>

      <!-- Card 4 -->
      <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-lg hover:shadow-2xl transition duration-300 p-10 text-center relative overflow-hidden lg:col-span-2 xl:col-span-1">
        <div class="absolute inset-0 bg-gradient-to-br from-yellow-400/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
        <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-yellow-400 to-yellow-200 text-white group-hover:scale-110 transition-transform duration-300">
          <i data-lucide="award" class="w-10 h-10"></i>
        </div>
        <h3 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Reconhecimento e Resultados</h3>
        <p class="text-gray-600 dark:text-gray-300 text-base leading-relaxed">
          Projetos premiados e reconhecidos pelo impacto social, com resultados mensuráveis e melhorias contínuas na educação.
        </p>
      </div>
    </div>

    <!-- CTA -->
    <div class="mt-20 text-center">
      <a href="#contato"
         class="inline-block px-10 py-4 bg-blue-700 hover:bg-blue-800 dark:bg-orange-500 dark:hover:bg-orange-600
                text-white font-bold rounded-full shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition">
        Saiba Mais Sobre Nossos Projetos
      </a>
    </div>

  </div>
</section>


<!-- Lucide Icons Script -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    lucide.createIcons();
  });
</script>


  <!-- Tabela de Contato -->


<!-- Section: Contato -->
<section id="contato" class="py-20 px-6 bg-gradient-to-b from-white to-blue-50 dark:from-gray-900 dark:to-gray-800 transition-colors duration-500">
  <div class="max-w-3xl mx-auto text-center mb-12">
    <h2 class="text-4xl md:text-5xl font-extrabold text-blue-800 dark:text-orange-400 mb-4">
      Fale Conosco
    </h2>
    <p class="text-gray-600 dark:text-gray-300 text-lg max-w-2xl mx-auto">
      Tem dúvidas, sugestões ou gostaria de mais informações? Envie-nos uma mensagem e retornaremos o mais rápido possível.
    </p>
  </div>

  <!-- Formulário de Contato -->
  <form action="processa_contato.php" method="POST" class="max-w-2xl mx-auto space-y-6 bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8">
    
    <!-- Nome -->
    <div>
      <label for="nome" class="block mb-2 font-semibold text-gray-800 dark:text-gray-200">Nome</label>
      <div class="relative">
        <i data-lucide="user" class="absolute left-3 top-3 w-5 h-5 text-gray-400"></i>
        <input type="text" id="nome" name="nome" required
          class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 
                 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-gray-100 
                 focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-orange-400 transition" />
      </div>
    </div>

    <!-- Email -->
    <div>
      <label for="email" class="block mb-2 font-semibold text-gray-800 dark:text-gray-200">Email</label>
      <div class="relative">
        <i data-lucide="mail" class="absolute left-3 top-3 w-5 h-5 text-gray-400"></i>
        <input type="email" id="email" name="email" required
          class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 
                 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-gray-100 
                 focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-orange-400 transition" />
      </div>
    </div>

    <!-- Assunto -->
    <div>
      <label for="assunto" class="block mb-2 font-semibold text-gray-800 dark:text-gray-200">Assunto</label>
      <div class="relative">
        <i data-lucide="tag" class="absolute left-3 top-3 w-5 h-5 text-gray-400"></i>
        <input type="text" id="assunto" name="assunto" required
          class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 
                 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-gray-100 
                 focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-orange-400 transition" />
      </div>
    </div>

    <!-- Mensagem -->
    <div>
      <label for="mensagem" class="block mb-2 font-semibold text-gray-800 dark:text-gray-200">Mensagem</label>
      <div class="relative">
        <i data-lucide="message-square" class="absolute left-3 top-3 w-5 h-5 text-gray-400"></i>
        <textarea id="mensagem" name="mensagem" rows="5" required
          class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 
                 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-gray-100 
                 focus:outline-none focus:ring-2 focus:ring-blue-600 dark:focus:ring-orange-400 transition"></textarea>
      </div>
    </div>

    <!-- Botão -->
    <button type="submit"
      class="w-full py-4 bg-blue-700 hover:bg-blue-800 dark:bg-orange-500 dark:hover:bg-orange-600 
             text-white font-bold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition">
      Enviar Mensagem
    </button>
  </form>
</section>


<!-- Certifique-se que os ícones Lucide sejam ativados -->
<script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/lucide.min.js"></script>
<script>
  lucide.createIcons();
</script>






<?php include 'footer.php'; ?>

<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
  /* Oculta bullets padrão */
  .swiper-pagination .swiper-pagination-bullet {
    width: 32px !important;
    height: 32px !important;
    opacity: 1 !important;
    background: transparent !important;
    cursor: pointer;
    position: relative;
  }

  /* Conteúdo vazio para bullets, que serão substituídos pelo SVG via JS */
  .swiper-pagination .swiper-pagination-bullet::before {
    content: "";
    position: absolute;
    inset: 0;
  }

  /* Cor do ícone (para modo claro) */
  body:not(.dark) .swiper-pagination .swiper-pagination-bullet svg path {
    stroke: #4B5563; /* cinza escuro */
  }

  /* Cor do ícone (modo escuro) */
  body.dark .swiper-pagination .swiper-pagination-bullet svg path {
    stroke: #FBBF24; /* amarelo */
  }

  /* Bullet ativo - ícone preenchido */
  .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active svg path {
    stroke-width: 2.5;
    stroke: #2563EB !important; /* azul vibrante ativo */
    fill: #2563EB;
  }

  /* Para o modo escuro bullet ativo */
  body.dark .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active svg path {
    stroke: #F59E0B !important; /* amarelo mais forte */
    fill: #F59E0B;
  }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const swiper = new Swiper('.swiper-container', {
    loop: true,
    autoplay: { delay: 3000 },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      renderBullet: function (index, className) {
        // Usando ícone 'circle' do Lucide como bullet
        // Retornamos um span com o className esperado pelo Swiper e o SVG inline para Lucide
        // Mas para evitar ter que usar SVG inline, criaremos vazio, depois no JS substituímos

        return `<span class="${className}"></span>`;
      }
    },
  });

  // Agora vamos substituir cada bullet por um ícone Lucide customizado
  function renderLucideBullets() {
    const bullets = document.querySelectorAll('.swiper-pagination .swiper-pagination-bullet');
    bullets.forEach((bullet, index) => {
      // Limpa conteúdo anterior
      bullet.innerHTML = '';
      // Cria SVG circle via Lucide API
      const svgIcon = lucide.createIcon('Circle', {
        width: 24,
        height: 24,
        stroke: 'currentColor',
        fill: 'none',
        'stroke-width': 1.5,
      });
      bullet.appendChild(svgIcon);
    });
  }

  // Chama no início e sempre que trocar slide
  renderLucideBullets();

  swiper.on('slideChange', () => {
    renderLucideBullets();
  });

  // Inicializa os ícones Lucide padrão (útil se tiver mais ícones na página)
  lucide.createIcons();
});
</script>