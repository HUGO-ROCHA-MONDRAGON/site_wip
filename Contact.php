<!DOCTYPE html>
<html lang="fr">
<head>
  <?php include("Documents/Param.php"); ?>
</head>
<body>

<?php include("Documents/Banniere.php"); ?>
<?php include("Documents/Menu.php"); ?>

<section class="hero-sm">
  <h1>Contact</h1>
  <p>Secretariat, responsables de formation & acces</p>
</section>

<div class="page-body no-sidebar">
  <article class="page-article">

    <h1>Contacts</h1>

    <div class="contact-grid">
      <div class="contact-info-block">
        <h3>Secretariat du Master 272</h3>
        <div class="contact-detail">
          <span class="icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
          <span class="val"><strong>Mme Laure LEVENT</strong><br>Secretariat du master 272 EIF</span>
        </div>
        <div class="contact-detail">
          <span class="icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
          <span class="val">Master 272 EIF<br>Place du Marechal de Lattre de Tassigny<br>75016 Paris</span>
        </div>
        <div class="contact-detail">
          <span class="icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 7L2 7"/></svg></span>
          <span class="val"><a href="mailto:laure.levent@dauphine.psl.eu">laure.levent@dauphine.psl.eu</a></span>
        </div>
        <div class="contact-detail">
          <span class="icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg></span>
          <span class="val">+33 (0)1 44 05 47 88</span>
        </div>
        <div class="contact-detail">
          <span class="icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M8 10h.01M16 10h.01M12 10h.01M8 14h.01M16 14h.01M12 14h.01"/></svg></span>
          <span class="val">Bureau D405</span>
        </div>
      </div>

      <div class="contact-info-block">
        <h3>Responsable de formation</h3>
        <div class="contact-detail">
          <span class="icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
          <span class="val"><strong>M. Philippe BERNARD</strong><br>Maitre de Conferences</span>
        </div>
        <div class="contact-detail" style="margin-top:2rem;">
          <span class="icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 7L2 7"/></svg></span>
          <span class="val"><strong>Association RELIEF</strong><br><a href="mailto:association.master272@gmail.com">association.master272@gmail.com</a></span>
        </div>
      </div>
    </div>

    <h1 style="margin-top:3rem;">Formulaire de contact</h1>
    <p>Vous pouvez nous contacter directement via le formulaire ci-dessous :</p>

    <form class="contact-form" action="#" method="post">
      <div class="form-group">
        <label for="contact-name">Votre nom</label>
        <input type="text" id="contact-name" name="name" required placeholder="Nom et prenom" />
      </div>
      <div class="form-group">
        <label for="contact-email">Votre e-mail</label>
        <input type="email" id="contact-email" name="email" required placeholder="votre@email.com" />
      </div>
      <div class="form-group">
        <label for="contact-subject">Objet</label>
        <input type="text" id="contact-subject" name="subject" required placeholder="Objet de votre message" />
      </div>
      <div class="form-group">
        <label for="contact-message">Votre message</label>
        <textarea id="contact-message" name="message" rows="7" required placeholder="Votre message..."></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>

    <h1 style="margin-top:3rem;">Venir a Dauphine</h1>
    <p><strong>Campus Porte Dauphine</strong> -- Acces principal : Boulevard Lannes</p>
    <ul>
      <li><strong>En voiture :</strong> Peripherique &rarr; sortie Porte Dauphine &rarr; Place du Marechal de Lattre de Tassigny</li>
      <li><strong>Bus :</strong> Ligne petite ceinture PC1, arret Porte Dauphine</li>
      <li><strong>Metro :</strong> Ligne 2 (Nation / Porte Dauphine), station Porte Dauphine, sortie Avenue Bugeaud</li>
      <li><strong>RER :</strong> Ligne C, station Avenue Foch</li>
    </ul>

    <div class="map-container" style="margin-top:2rem;">
      <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=2.265%2C48.864%2C2.282%2C48.876&layer=mapnik&marker=48.870036%2C2.273419" loading="lazy"></iframe>
    </div>

  </article>
</div>

<?php include("Documents/Pied_page.php"); ?>
</body>
</html>
