


<!-- ═══════════════════════════════════════
     PAGE : ACCUEIL
     ═══════════════════════════════════════ -->
<main id="page-home" class="page active">

  <!-- HERO -->
  <section class="hero" aria-label="Présentation principale">
    <div class="hero-bg"></div>
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>

    <div class="hero-grid" aria-hidden="true">
      <div class="hero-grid-cell hgc-1"><div></div></div>
      <div class="hero-grid-cell hgc-2"><div></div></div>
      <div class="hero-grid-cell hgc-3"><div></div></div>
      <div class="hero-grid-cell hgc-4"><div></div></div>
    </div>

    <div class="container">
      <div class="hero-content">
        <div class="hero-eyebrow">
          <span class="eyebrow">Studio de création visuelle</span>
        </div>
        <h1 class="display-hero hero-title">
          
          révéler<br>l'essentiel.
        </h1>
        <p class="hero-sub">
          Photographie professionnelle d'art et de reportage. 
          Une vision singulière au service de vos projets.
        </p>
        <div class="hero-actions">
          <a class="btn btn-gold btn-arrow" href="#" onclick="showPage('gallery')">Voir la galerie</a>
          <a class="btn btn-outline btn-arrow" href="#" onclick="showPage('contact')">Discutons projet</a>
        </div>
      </div>
    </div>

    <div class="hero-scroll" aria-hidden="true">
      <span>Défiler</span>
      <div class="scroll-line"></div>
    </div>
  </section>

  <!-- STATS -->
  <div class="stats-band" aria-label="Chiffres clés">
    <div class="stats-grid">
      <div class="stat-item">
        <div class="stat-number">8+</div>
        <div class="stat-label">Années d'expérience</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">320</div>
        <div class="stat-label">Projets réalisés</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">45</div>
        <div class="stat-label">Clients fidèles</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">12</div>
        <div class="stat-label">Prix & distinctions</div>
      </div>
    </div>
  </div>

  <!-- ABOUT TEASER -->
  <section class="section" aria-label="Présentation du studio">
    <div class="section-inner">
      <div class="about-teaser">
        <div class="about-visual">
          <div class="about-img-main" role="img" aria-label="Portrait photographe"></div>
          <div class="about-img-float" role="img" aria-label="Équipement photo"></div>
          <div class="about-badge">
            <strong>8</strong>
            <span>ans d'art</span>
          </div>
        </div>
        <div class="about-text">
          <span class="eyebrow">Le studio</span>
          <span class="divider" style="margin-top:1rem"></span>
          <h2 class="display-xl">Une vision au-delà<br>de l'objectif.</h2>
          <p class="lead">"La lumière n'est pas seulement ce qui éclaire — c'est ce qui révèle."</p>
          <p class="body-text">
            LUMENIS est un studio de photographie professionnelle fondé sur une conviction : chaque image doit raconter une histoire. 
            Spécialisé en portrait d'artiste, photographie d'architecture et reportage événementiel, le studio combine technique rigoureuse et sensibilité artistique.
          </p>
          <p class="body-text" style="margin-top:1rem">
            Chaque collaboration est unique. Chaque projet commence par une écoute, pour comprendre votre vision et la traduire en images qui durent.
          </p>
          <div style="margin-top:2rem">
            <a class="btn btn-outline btn-arrow" href="#" onclick="showPage('about')">Découvrir l'histoire</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES PREVIEW -->
  <section class="services-preview" aria-label="Nos services">
    <div class="services-header">
      <div>
        <span class="eyebrow">Ce que nous faisons</span>
        <span class="divider" style="margin-top:1rem"></span>
        <h2 class="display-xl">Services<br><em class="italic gold">sur mesure.</em></h2>
      </div>
      <a class="btn btn-outline btn-arrow" href="#" onclick="showPage('services')">Tous les services</a>
    </div>
    <div class="services-grid" role="list">
      <article class="service-card" role="listitem">
        <span class="service-num">01</span>
        <div class="service-icon" aria-hidden="true">◎</div>
        <h3 class="service-title">Portrait & Identité</h3>
        <p class="body-text">Portraits professionnels qui expriment votre personnalité et renforcent votre image de marque personnelle.</p>
      </article>
      <article class="service-card" role="listitem">
        <span class="service-num">02</span>
        <div class="service-icon" aria-hidden="true">⬡</div>
        <h3 class="service-title">Architecture & Espace</h3>
        <p class="body-text">Valorisation de vos créations architecturales avec une approche lumineuse et compositionnelle soignée.</p>
      </article>
      <article class="service-card" role="listitem">
        <span class="service-num">03</span>
        <div class="service-icon" aria-hidden="true">◈</div>
        <h3 class="service-title">Reportage & Événement</h3>
        <p class="body-text">Couverture de vos événements professionnels, conférences, lancements de produit et cérémonies.</p>
      </article>
    </div>
  </section>

  <!-- GALLERY PREVIEW -->
  <section class="gallery-preview" aria-label="Aperçu de la galerie">
    <div class="gallery-preview-header">
      <span class="eyebrow">Réalisations récentes</span>
      <span class="divider divider-center"></span>
      <h2 class="display-xl">La galerie.</h2>
    </div>
    <div class="preview-grid" role="list">
      <div class="preview-cell pc-1" role="listitem" onclick="showPage('gallery')" tabindex="0" aria-label="Voir galerie - Portrait">
        <div class="preview-cell-inner"></div>
        <div class="preview-overlay">
          <div class="preview-overlay-icon">+</div>
        </div>
      </div>
      <div class="preview-cell pc-2" role="listitem" onclick="showPage('gallery')" tabindex="0" aria-label="Voir galerie - Architecture">
        <div class="preview-cell-inner"></div>
        <div class="preview-overlay"><div class="preview-overlay-icon">+</div></div>
      </div>
      <div class="preview-cell pc-3" role="listitem" onclick="showPage('gallery')" tabindex="0" aria-label="Voir galerie - Reportage">
        <div class="preview-cell-inner"></div>
        <div class="preview-overlay"><div class="preview-overlay-icon">+</div></div>
      </div>
      <div class="preview-cell pc-4" role="listitem" onclick="showPage('gallery')" tabindex="0" aria-label="Voir galerie - Nature">
        <div class="preview-cell-inner"></div>
        <div class="preview-overlay"><div class="preview-overlay-icon">+</div></div>
      </div>
      <div class="preview-cell pc-5" role="listitem" onclick="showPage('gallery')" tabindex="0" aria-label="Voir galerie - Événement">
        <div class="preview-cell-inner"></div>
        <div class="preview-overlay"><div class="preview-overlay-icon">+</div></div>
      </div>
    </div>
    <div class="gallery-cta">
      <a class="btn btn-gold btn-arrow" href="#" onclick="showPage('gallery')">Explorer la galerie complète</a>
    </div>
  </section>

  <!-- CTA BANNER -->
  <section class="cta-banner" aria-label="Appel à l'action">
    <span class="eyebrow">Votre projet nous attend</span>
    <span class="divider divider-center" style="margin-top:1rem"></span>
    <h2 class="display-xl">Donnons vie à votre<br><em class="italic gold">vision ensemble.</em></h2>
    <p class="body-text" style="max-width:500px;margin:1.5rem auto 0">
      Chaque grand projet commence par une conversation. Partagez votre vision, nous vous proposons une approche sur mesure.
    </p>
    <div class="cta-actions">
      <a class="btn btn-gold btn-arrow" href="#" onclick="showPage('contact')">Commencer maintenant</a>
      <a class="btn btn-outline btn-arrow" href="#" onclick="showPage('services')">Voir les tarifs</a>
    </div>
  </section>

</main>












