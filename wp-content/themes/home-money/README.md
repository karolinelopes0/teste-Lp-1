# Home Money — Tema WordPress

Tema WordPress moderno e responsivo para apresentação da plataforma Home Money de saúde corporativa.

## Características

✨ **Design Dark Moderno**
- Paleta de cores com verde/azul degradê
- Tipografia display (Space Grotesk)
- Totalmente responsivo

📱 **Seções Incluídas**
- Hero com CTA principal
- Benefícios (3 colunas)
- Como Funciona (3 passos)
- Planos de preço (com destaque para "Popular")
- Prova Social (estatísticas)
- FAQ (accordion interativo)
- Formulário de contato

🎯 **Funcionalidades**
- Menu móvel inteligente
- Scroll suave para âncoras
- FAQ com accordion automático
- Blog integrado com posts
- Suporte a comentários
- SEO-friendly
- LGPD compliant

## Instalação

1. Extraia o arquivo tema em `/wp-content/themes/home-money/`
2. Acesse o WordPress Admin → Aparência → Temas
3. Localize "Home Money" e clique em "Ativar"

## Personalização

### Cores
Edite as variáveis CSS em `assets/css/main.css`:
```css
:root{
  --bg: #0b1220;        /* Fundo principal */
  --primary: #22c55e;   /* Cor primária (verde) */
  --primary-glow: #38bdf8; /* Cor secundária (azul) */
}
```

### Fontes
As fontes são carregadas via Google Fonts em `header.php`:
- **Display**: Space Grotesk (headings)
- **Body**: Inter (texto)

### Menus
Configure os menus em WordPress Admin → Aparência → Menus:
- Menu Principal (Header)
- Menu do Rodapé

## Estrutura de Arquivos

```
home-money/
├── style.css                    # Metadados do tema
├── theme.json                   # Configurações de blocos
├── functions.php                # Funções principais
├── header.php                   # Header e navegação
├── footer.php                   # Footer
├── index.php                    # Homepage/Blog
├── single.php                   # Posts individuais
├── page.php                     # Páginas
├── archive.php                  # Arquivos/Categorias
├── search.php                   # Resultados de busca
├── 404.php                      # Página não encontrada
├── comments.php                 # Seção de comentários
├── template-parts/
│   └── content.php             # Parte de post reutilizável
├── assets/
│   ├── css/
│   │   └── main.css            # Estilos principais
│   └── js/
│       └── main.js             # JavaScript principal
└── README.md                    # Este arquivo
```

## Suporte a Blocos

O tema suporta blocos nativos do WordPress 6.0+:
- Blocos de layout
- Blocos de media
- Blocos de design
- Blocos customizados

## Requisitos

- WordPress 6.0+
- PHP 7.4+
- Navegadores modernos (Chrome, Firefox, Safari, Edge)

## Tecnologias

- HTML5 semântico
- CSS3 com variáveis CSS
- JavaScript vanilla
- Responsive Design (Mobile First)

## Performance

- Lazy loading de imagens
- CSS minificado
- JavaScript minificado
- Otimizado para Core Web Vitals

## Licença

GNU General Public License v2 or later

## Autor

Home Money - https://homemoney.local

---

**Versão**: 1.0.0  
**Data**: 2026-04-23
