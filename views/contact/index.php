<!-- ═══════════════════════════════════════
     PAGE : CONTACT
     ═══════════════════════════════════════ -->
<div id="page-contact" class="page">

  <section class="contact-hero" aria-label="En-tête Contact">
    <div class="page-hero-content">
      <div class="page-eyebrow">
        <span class="eyebrow">Parlons-nous</span>
      </div>
      <h1 class="display-hero">Contact</h1>
    </div>
  </section>

  <section class="section">
    <div class="section-inner">
      <div class="contact-layout">

        <!-- Infos -->
        <aside aria-label="Informations de contact">
          <span class="eyebrow">Nous trouver</span>
          <span class="divider" style="margin-top:1rem"></span>
          <h2 class="display-lg" style="margin-bottom:2rem">Toujours à<br><em class="italic gold">votre écoute.</em></h2>

          <div class="contact-info-card">
            <div class="contact-info-icon" aria-hidden="true">✉</div>
            <div>
              <div class="contact-info-label">Email</div>
              <div class="contact-info-value">contact@lumenis-studio.fr</div>
            </div>
          </div>
          <div class="contact-info-card">
            <div class="contact-info-icon" aria-hidden="true">☎</div>
            <div>
              <div class="contact-info-label">Téléphone</div>
              <div class="contact-info-value">+33 6 12 34 56 78</div>
            </div>
          </div>
          <div class="contact-info-card">
            <div class="contact-info-icon" aria-hidden="true">◎</div>
            <div>
              <div class="contact-info-label">Adresse</div>
              <div class="contact-info-value">12 Rue de la Lumière<br>69001 Lyon, France</div>
            </div>
          </div>
          <div class="contact-info-card">
            <div class="contact-info-icon" aria-hidden="true">◷</div>
            <div>
              <div class="contact-info-label">Disponibilités</div>
              <div class="contact-info-value">Lun – Sam : 9h – 18h</div>
            </div>
          </div>

          <div class="social-links" aria-label="Réseaux sociaux">
            <a href="#" class="social-link" aria-label="Instagram">IG</a>
            <a href="#" class="social-link" aria-label="LinkedIn">LI</a>
            <a href="#" class="social-link" aria-label="Behance">BE</a>
            <a href="#" class="social-link" aria-label="Pinterest">PI</a>
          </div>
        </aside>

        <!-- Formulaire -->
        <div class="contact-form-section">
          <span class="eyebrow">Votre projet</span>
          <span class="divider" style="margin-top:1rem"></span>
          <h2 class="display-lg">Décrivez-nous<br><em class="italic gold">votre vision.</em></h2>

          <form aria-label="Formulaire de contact" onsubmit="submitForm(event)">
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label" for="fname">Prénom</label>
                <input class="form-input" type="text" id="fname" name="fname" placeholder="Votre prénom" autocomplete="given-name" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="lname">Nom</label>
                <input class="form-input" type="text" id="lname" name="lname" placeholder="Votre nom" autocomplete="family-name" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-input" type="email" id="email" name="email" placeholder="votre@email.fr" autocomplete="email" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="phone">Téléphone</label>
                <input class="form-input" type="tel" id="phone" name="phone" placeholder="+33 6 00 00 00 00" autocomplete="tel" />
              </div>
              <div class="form-group full">
                <label class="form-label" for="service">Type de prestation</label>
                <select class="form-select" id="service" name="service">
                  <option value="" disabled selected>Sélectionner une prestation</option>
                  <option value="portrait">Portrait & Identité</option>
                  <option value="architecture">Architecture & Espace</option>
                  <option value="event">Reportage & Événement</option>
                  <option value="other">Autre projet</option>
                </select>
              </div>
              <div class="form-group full">
                <label class="form-label" for="budget">Budget estimé</label>
                <select class="form-select" id="budget" name="budget">
                  <option value="" disabled selected>Votre budget</option>
                  <option value="< 500€">Moins de 500 €</option>
                  <option value="500-1000€">500 – 1 000 €</option>
                  <option value="1000-3000€">1 000 – 3 000 €</option>
                  <option value="> 3000€">Plus de 3 000 €</option>
                </select>
              </div>
              <div class="form-group full">
                <label class="form-label" for="message">Votre message</label>
                <textarea class="form-textarea" id="message" name="message" placeholder="Décrivez votre projet, vos attentes, vos contraintes..."></textarea>
              </div>
            </div>
            <div class="form-submit">
              <button type="submit" class="btn btn-gold btn-arrow">Envoyer ma demande</button>
            </div>
          </form>

          <!-- Success message (hidden by default) -->
          <div id="formSuccess" style="display:none;margin-top:2rem;padding:2rem;border:1px solid rgba(201,169,110,0.3);background:var(--color-gold-dim);text-align:center">
            <p class="eyebrow" style="color:var(--color-gold);margin-bottom:0.5rem">Message envoyé !</p>
            <p class="body-text">Merci pour votre message. Nous vous répondrons dans les 24 heures.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>