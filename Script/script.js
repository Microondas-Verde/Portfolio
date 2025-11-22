// Função para expandir/recolher o card
function toggleCard(event) {
    event.preventDefault();
    event.stopPropagation();
    
    const card = event.target.closest('.expandable-card');
    const button = event.target;
    
    // Toggle da classe 'expanded'
    card.classList.toggle('expanded');
    
    // Muda o texto do botão
    if (card.classList.contains('expanded')) {
        button.textContent = 'Ver menos';
        
        // Scroll suave até o card expandido
        setTimeout(() => {
            card.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'nearest' 
            });
        }, 100);
    } else {
        button.textContent = 'Ver mais';
    }
}

// Prevenir que o link pai seja acionado quando clicar no card expansível
document.addEventListener('DOMContentLoaded', function() {
    const expandableCards = document.querySelectorAll('.expandable-card');
    
    expandableCards.forEach(card => {
        card.addEventListener('click', function(e) {
            // Se não clicou no botão, não faz nada
            if (!e.target.classList.contains('expand-btn')) {
                e.preventDefault();
            }
        });
    });
});
// Função para destacar a página atual na navegação
function highlightCurrentPage() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('nav a');
    
    navLinks.forEach(link => {
        const linkHref = link.getAttribute('href');
        if (linkHref === currentPage || 
            (currentPage === '' && linkHref === '../index.php') ||
            (currentPage === 'index.php' && linkHref === '../index.php')) {
            link.style.background = 'var(--secondary-color)';
            link.style.fontWeight = 'bold';
        }
    });
}

// Executar quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', function() {
    highlightCurrentPage();
    
    // Adicionar smooth scroll para links internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});