// ============================================
// Caça aos Ovos - Sistema de Navegação
// ============================================

(() => {
  'use strict';

  // ============================================
  // Elementos do DOM
  // ============================================
  const viewEl = document.getElementById('view');
  const navBtns = document.querySelectorAll('nav button');

  // ============================================
  // Configuração (IMPORTANTE: Manter sempre!)
  // ============================================
  const SHOPPING_ID = 'shop_99f621208024';
  const CAMPAIGN_ID = 'camp_58ee4abc558f';
  const MAPA_URL = `/mapa.html?shopping_id=${SHOPPING_ID}&campaign_id=${CAMPAIGN_ID}`;

  // Log para debug (pode remover em produção)
  console.log('🐰 App Caça aos Ovos iniciado');
  console.log('📍 Shopping ID:', SHOPPING_ID);
  console.log('🎯 Campaign ID:', CAMPAIGN_ID);
  console.log('🗺️ Mapa URL:', MAPA_URL);

  // ============================================
  // Conteúdo das Views (Telas)
  // ============================================
  const views = {
    // Tela inicial
    home: `
      <div class="card">
        <h2>🐰 Bem-vindo à Caça aos Ovos de Páscoa!</h2>
        <p>Encontre ovos escondidos pelo shopping e ganhe prêmios incríveis!</p>
        <br>
        <button class="btn" onclick="location.href='${MAPA_URL}'">
          🗺️ Abrir Mapa dos Ovos
        </button>
      </div>
      
      <div class="card">
        <h3>📋 Como Funciona</h3>
        <ol style="text-align:left; padding-left:20px; line-height:1.8;">
          <li>📱 Abra o mapa dos ovos</li>
          <li>🚶 Aproxime-se dos ovos no shopping</li>
          <li>🎯 Quando estiver perto (menos de 10m), o alvo vai pulsar</li>
          <li>👆 Toque no alvo para capturar</li>
          <li>🍫 Troque por chocolates de verdade!</li>
        </ol>
      </div>

      <div class="card">
        <h3>🏆 Prêmios</h3>
        <p>Capture ovos e ganhe:</p>
        <ul style="text-align:left; padding-left:20px; line-height:1.8;">
          <li>🥚 Ovos de chocolate</li>
          <li>🎁 Brindes exclusivos</li>
          <li>💰 Descontos nas lojas</li>
          <li>🏅 Pontos no ranking</li>
        </ul>
      </div>
    `,
    
    // Tela de captura
    captura: `
      <div class="card">
        <h2>📷 Capturar Ovo</h2>
        <p>Para capturar um ovo, primeiro você precisa se aproximar de um ovo no mapa.</p>
        <br>
        <button class="btn" onclick="location.href='${MAPA_URL}'">
          🗺️ Abrir Mapa dos Ovos
        </button>
      </div>

      <div class="card">
        <h3>💡 Dica Importante</h3>
        <p style="line-height:1.8;">
          Use o mapa para encontrar ovos próximos de você. 
          Quando estiver a <strong>menos de 10 metros</strong> de um ovo, 
          o alvo no centro da tela vai começar a <strong>pulsar</strong>. 
          Aí é só tocar no alvo para capturar!
        </p>
      </div>

      <div class="card">
        <h3>🎯 Passo a Passo</h3>
        <ol style="text-align:left; padding-left:20px; line-height:1.8;">
          <li>Abra o mapa</li>
          <li>Veja os ovos (🥚) espalhados</li>
          <li>Caminhe até ficar perto de um</li>
          <li>Aguarde o alvo pulsar</li>
          <li>Toque para capturar!</li>
        </ol>
      </div>
    `,
    
    // Tela do mapa (redireciona)
    mapa: `
      <div class="card">
        <h2>🗺️ Mapa dos Ovos</h2>
        <p>Redirecionando para o mapa...</p>
        <div style="margin-top:20px;">
          <div class="spinner" style="
            border: 4px solid #f3f3f3;
            border-top: 4px solid #5b3fd9;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
          "></div>
        </div>
      </div>
    `,
    
    // Tela de perfil
    perfil: `
      <div class="card">
        <h2>👤 Meu Perfil</h2>
        <p><strong>Funcionalidade em desenvolvimento.</strong></p>
        <br>
        <p>Em breve você poderá visualizar:</p>
        <ul style="text-align:left; padding-left:20px; line-height:1.8;">
          <li>🥚 Total de ovos capturados</li>
          <li>⭐ Pontuação acumulada</li>
          <li>🎁 Prêmios conquistados</li>
          <li>🏆 Sua posição no ranking</li>
          <li>📊 Estatísticas detalhadas</li>
          <li>📜 Histórico de capturas</li>
        </ul>
        <br>
        <button class="btn" onclick="location.href='${MAPA_URL}'">
          🗺️ Ir para o Mapa
        </button>
      </div>
    `
  };

  // ============================================
  // Função para trocar de tela
  // ============================================
  function setView(viewName) {
    // Valida se a view existe
    if (!views[viewName]) {
      console.warn(`⚠️ View "${viewName}" não encontrada. Redirecionando para home.`);
      viewName = 'home';
    }

    // Atualiza o conteúdo
    viewEl.innerHTML = views[viewName];
    
    // Atualiza botões do menu (marca o ativo)
    navBtns.forEach(btn => {
      const isActive = btn.dataset.view === viewName;
      btn.classList.toggle('active', isActive);
    });

    // Atualiza URL (sem recarregar a página)
    const newUrl = `?view=${viewName}`;
    history.replaceState({ view: viewName }, '', newUrl);

    // Log para debug
    console.log(`📄 View alterada para: ${viewName}`);

    // Se clicou em "Mapa", redireciona após pequeno delay
    if (viewName === 'mapa') {
      setTimeout(() => {
        console.log(`🗺️ Redirecionando para: ${MAPA_URL}`);
        location.href = MAPA_URL;
      }, 500);
    }
  }

  // ============================================
  // Inicialização
  // ============================================
  function init() {
    // Detecta qual view mostrar ao carregar
    const params = new URLSearchParams(location.search);
    const initialView = params.get('view') || 'home';
    
    console.log(`🚀 Iniciando com view: ${initialView}`);
    setView(initialView);

    // Adiciona eventos de clique nos botões do menu
    navBtns.forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const targetView = btn.dataset.view;
        console.log(`👆 Botão clicado: ${targetView}`);
        setView(targetView);
      });
    });

    console.log('✅ App inicializado com sucesso!');
  }

  // ============================================
  // Inicia o app quando DOM estiver pronto
  // ============================================
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();

// ============================================
// CSS para animação de loading (opcional)
// ============================================
const style = document.createElement('style');
style.textContent = `
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
`;
document.head.appendChild(style);