<?php
/**
 * Footer Template + Project Inquiry Modal
 */
?>
  <!-- ═══ CONTACT ═══ -->
  <section class="contact-sec rv" id="contact">
    <div class="ab-eyebrow">Contact</div>
    <h2>Let’s <span>talk.</span></h2>
    <p class="contact-sub">Questions about a project or package? Reach out and we’ll get back to you quickly.</p>
    <div class="contact-grid">
      <a class="contact-card" href="https://wa.me/919006231417?text=Hi%20NoobLab%2C%20I%20have%20a%20query" target="_blank" rel="noopener">
        <span class="contact-ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.7-5.2A8.5 8.5 0 1 1 21 11.5z"/></svg></span>
        <span class="contact-lbl">Queries · WhatsApp</span>
        <span class="contact-val">+91 90062 31417</span>
      </a>
      <a class="contact-card" href="tel:+917903261087">
        <span class="contact-ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
        <span class="contact-lbl">Call now</span>
        <span class="contact-val">+91 79032 61087</span>
      </a>
      <a class="contact-card" href="mailto:hello@nooblab.in">
        <span class="contact-ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
        <span class="contact-lbl">Email</span>
        <span class="contact-val">hello@nooblab.in</span>
      </a>
    </div>
  </section>

  <a class="wa-float" href="https://wa.me/919006231417" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.7-5.2A8.5 8.5 0 1 1 21 11.5z"/></svg>
  </a>

  <!-- ═══ FOOTER ═══ -->
  <footer>
    <div class="f-left">
      <div class="f-logo">nooblab<span>.</span></div>
      <div class="f-label">Creative<br/>Technology Lab</div>
    </div>
    <div class="f-motto">Stay curious. Keep <b>building.</b></div>
    <div class="f-links">
      <a href="<?php echo esc_url( home_url( '/#experiments' ) ); ?>" class="f-link">&lt;/&gt; Open Source</a>
      <a href="<?php echo esc_url( home_url( '/#products' ) ); ?>" class="f-link">🧪 Playground</a>
      <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="f-link">📋 Insights</a>
      <a href="#pricing" class="f-link" data-open-inquiry="Collaboration">🤝 Collaborate</a>
    </div>
    <a href="#pricing" class="f-cta" data-open-inquiry="Join the Lab">
      Join the Lab
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
    </a>
    <div class="f-contact">
      <a href="https://wa.me/919006231417" target="_blank" rel="noopener"><b>Queries (WhatsApp):</b> +91 90062 31417</a>
      <a href="tel:+917903261087"><b>Call now:</b> +91 79032 61087</a>
    </div>
  </footer>

  <!-- ═══ PROJECT INQUIRY MODAL (Saves directly to WordPress Admin) ═══ -->
  <div id="inquiryModal" class="nl-modal" hidden aria-hidden="true">
    <div class="nl-modal-backdrop" data-close-inquiry></div>
    <div class="nl-modal-card" role="dialog" aria-modal="true" aria-labelledby="nlModalTitle">
      <button type="button" class="nl-modal-close" data-close-inquiry aria-label="Close">✕</button>
      <div class="ab-eyebrow">START A PROJECT</div>
      <h3 id="nlModalTitle" class="nl-modal-h">Let’s Build Something <span class="grn">Real.</span></h3>
      <p class="nl-modal-sub">Share your idea or selected package and our team will reach out within 24 hours.</p>
      <form id="nlInquiryForm" class="nl-form">
        <input type="text" name="name" placeholder="Your Name *" required/>
        <input type="email" name="email" placeholder="Your Email *" required/>
        <select name="package" id="nlInquiryPackage">
          <option value="Starter (₹19,999)">Starter — Website Package (₹19,999)</option>
          <option value="Growth (₹49,999)">Growth — Business Growth (₹49,999)</option>
          <option value="Pro (₹99,999)">Pro — Complete Digital Growth (₹99,999)</option>
          <option value="Custom Project">Custom Project (Custom Quote)</option>
        </select>
        <textarea name="message" rows="3" placeholder="Tell us about your project, offline business, or idea..."></textarea>
        <button type="submit" class="ab-btn-dark" style="width:100%;justify-content:center;border:none;cursor:pointer;">Send Inquiry ↗</button>
        <div id="nlInquiryStatus" class="nl-form-status" aria-live="polite"></div>
      </form>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>
