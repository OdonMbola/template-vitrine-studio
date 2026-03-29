<!-- ═══════════════════════════════════════
     PAGE : GALERIE
     ═══════════════════════════════════════ -->
<div id="page-gallery" class="page">

  <section class="gallery-hero" aria-label="En-tête Galerie">
    <div class="page-hero-content">
      <div class="page-eyebrow">
        <span class="eyebrow">Nos réalisations</span>
      </div>
      <h1 class="display-hero">Galerie</h1>
    </div>
  </section>

  <section class="section">
    <div class="section-inner">

      <!-- Filtres -->
      <div class="filter-bar" role="tablist" aria-label="Filtrer par catégorie">
        <button class="filter-btn active" onclick="filterGallery('all')" role="tab" aria-selected="true">Tout voir</button>
        <button class="filter-btn" onclick="filterGallery('portrait')" role="tab" aria-selected="false">Portrait</button>
        <button class="filter-btn" onclick="filterGallery('architecture')" role="tab" aria-selected="false">Architecture</button>
        <button class="filter-btn" onclick="filterGallery('event')" role="tab" aria-selected="false">Événement</button>
        <button class="filter-btn" onclick="filterGallery('art')" role="tab" aria-selected="false">Art</button>
      </div>

      <!-- Masonry Grid -->
      <div class="masonry-grid" id="masonryGrid" role="list">

        <!-- Items portrait -->
        <div class="masonry-item" data-cat="portrait" role="listitem" onclick="openLightbox(0)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:380px;background:linear-gradient(160deg,#2a1a08 0%,#150d04 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 40% 30%,rgba(201,169,110,0.2) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Portrait</div>
                <div class="masonry-name">Élise, artiste</div>
              </div>
            </div>
          </div>
        </div>

        <div class="masonry-item" data-cat="architecture" role="listitem" onclick="openLightbox(1)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:260px;background:linear-gradient(135deg,#0d1825 0%,#060f18 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 70% 40%,rgba(100,150,200,0.12) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Architecture</div>
                <div class="masonry-name">Pavillon de Verre</div>
              </div>
            </div>
          </div>
        </div>

        <div class="masonry-item" data-cat="art" role="listitem" onclick="openLightbox(2)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:320px;background:linear-gradient(180deg,#1a1a1a 0%,#0d0d0d 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 50% 50%,rgba(201,169,110,0.1) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Art</div>
                <div class="masonry-name">Ombres & Lumières</div>
              </div>
            </div>
          </div>
        </div>

        <div class="masonry-item" data-cat="event" role="listitem" onclick="openLightbox(3)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:290px;background:linear-gradient(135deg,#1e1510 0%,#0f0b06 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 30% 60%,rgba(201,169,110,0.15) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Événement</div>
                <div class="masonry-name">Gala Prestige 2024</div>
              </div>
            </div>
          </div>
        </div>

        <div class="masonry-item" data-cat="portrait" role="listitem" onclick="openLightbox(4)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:420px;background:linear-gradient(160deg,#1a0a0a 0%,#0d0505 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 60% 35%,rgba(180,60,60,0.08) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Portrait</div>
                <div class="masonry-name">Thomas, CEO</div>
              </div>
            </div>
          </div>
        </div>

        <div class="masonry-item" data-cat="architecture" role="listitem" onclick="openLightbox(5)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:350px;background:linear-gradient(160deg,#0a1520 0%,#060c14 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 40% 70%,rgba(80,120,160,0.1) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Architecture</div>
                <div class="masonry-name">Tour Lumineuse</div>
              </div>
            </div>
          </div>
        </div>

        <div class="masonry-item" data-cat="art" role="listitem" onclick="openLightbox(6)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:280px;background:linear-gradient(135deg,#12101a 0%,#0a0810 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 50% 40%,rgba(120,80,200,0.08) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Art</div>
                <div class="masonry-name">Série Nocturne</div>
              </div>
            </div>
          </div>
        </div>

        <div class="masonry-item" data-cat="event" role="listitem" onclick="openLightbox(7)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:360px;background:linear-gradient(160deg,#1a1208 0%,#0f0c05 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 70% 30%,rgba(201,169,110,0.1) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Événement</div>
                <div class="masonry-name">Conférence TED Lyon</div>
              </div>
            </div>
          </div>
        </div>

        <div class="masonry-item" data-cat="portrait" role="listitem" onclick="openLightbox(8)">
          <div class="masonry-item-inner">
            <div class="masonry-img" style="height:300px;background:linear-gradient(135deg,#141a0a 0%,#0c1005 100%);position:relative;">
              <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 40% 50%,rgba(100,140,60,0.08) 0%,transparent 60%)"></div>
            </div>
            <div class="masonry-overlay">
              <div class="masonry-info">
                <div class="masonry-cat">Portrait</div>
                <div class="masonry-name">Camille, créatrice</div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Lightbox -->
  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Visionneuse d'image">
    <button class="lightbox-close" onclick="closeLightbox()" aria-label="Fermer">✕</button>
    <div class="lightbox-content">
      <button class="lightbox-nav lightbox-prev" onclick="navLightbox(-1)" aria-label="Image précédente">‹</button>
      <div class="lightbox-img" id="lightboxImg" style="width:600px;max-width:80vw;aspect-ratio:4/3;background:var(--color-surface)"></div>
      <button class="lightbox-nav lightbox-next" onclick="navLightbox(1)" aria-label="Image suivante">›</button>
    </div>
  </div>

</div>