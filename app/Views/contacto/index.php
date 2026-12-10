<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Contactos</span></div>
            <h2 class="item-title">Para más informaciones Contáctenos</h2>
        </div>

        <div class="contact-cards-grid mt-4">
            <div class="contact-info-card">
                <div class="ci-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h4>Dirección</h4>
                <p><?= e($institucion['direccion_principal']) ?></p>
            </div>
            <div class="contact-info-card">
                <div class="ci-icon"><i class="fas fa-phone-volume"></i></div>
                <h4>Teléfono</h4>
                <p>Teléfono: <?= e($institucion['telefono']) ?></p>
            </div>
            <div class="contact-info-card">
                <div class="ci-icon"><i class="fas fa-envelope-open-text"></i></div>
                <h4>Correo</h4>
                <p><a href="mailto:<?= e($institucion['email_contacto']) ?>"><?= e($institucion['email_contacto']) ?></a></p>
            </div>
        </div>

        <div class="contact-split-grid mt-5">
            <div class="form-panel">
                <h3><i class="fas fa-paper-plane"></i> Envíanos un Mensaje</h3>

                <?php if (!empty($flash)): ?>
                    <div class="alert-box <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= url('contactanos') ?>" class="inst-form">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="nombre_completo">Nombre Completo *</label>
                            <input type="text" id="nombre_completo" name="nombre_completo" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Correo Electrónico *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="telefono">Teléfono / Celular</label>
                            <input type="text" id="telefono" name="telefono">
                        </div>
                        <div class="form-group">
                            <label for="asunto">Asunto *</label>
                            <input type="text" id="asunto" name="asunto" required>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label for="mensaje">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn-gradient mt-3">Enviar Mensaje <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>

            <div class="contact-map-box">
                <iframe
                    src="https://maps.google.com/maps?q=tecnologico%20huanta&t=m&z=15&output=embed&iwloc=near"
                    title="Mapa IESTP Huanta"
                    loading="lazy"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>
